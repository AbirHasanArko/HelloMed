<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Payment;
use App\Models\User;
use App\Support\AuditLogger;
use App\Support\NotificationService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    public function create(\Illuminate\Http\Request $request, Doctor $doctor)
    {
        $upcomingAppointments = Appointment::query()
            ->where('doctor_id', $doctor->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('scheduled_for', '>=', now())
            ->where('scheduled_for', '<', now()->addDays(14))
            ->orderBy('scheduled_for')
            ->get(['scheduled_for', 'scheduled_end']);

        $followUpFee = null;
        $followUpDate = null;
        $followUpParentId = null;

        if ($request->has('follow_up_for') && $request->user()) {
            $parent = Appointment::query()
                ->where('user_id', $request->user()->id)
                ->where('doctor_id', $doctor->id)
                ->find($request->input('follow_up_for'));

            if ($parent && $parent->prescription_follow_up_date) {
                $followUpFee = $parent->prescription_follow_up_fee;
                $followUpDate = $parent->prescription_follow_up_date->format('Y-m-d');
                $followUpParentId = $parent->id;
            }
        }

        return view('appointments.create', compact('doctor', 'upcomingAppointments', 'followUpFee', 'followUpDate', 'followUpParentId'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        $validated = $request->validated();

        $appointment = DB::transaction(function () use ($request, $validated) {
            $doctor = Doctor::query()->lockForUpdate()->findOrFail($validated['doctor_id']);
            $scheduledFor = Carbon::parse($validated['scheduled_for']);

            $alreadyBooked = Appointment::query()
                ->where('doctor_id', $doctor->id)
                ->where('scheduled_for', $scheduledFor)
                ->whereIn('status', ['pending', 'confirmed'])
                ->exists();

            if ($alreadyBooked) {
                throw ValidationException::withMessages([
                    'scheduled_for' => 'The selected time slot is already booked.',
                ]);
            }

            $appointment = Appointment::query()->create([
                ...$validated,
                'scheduled_for' => $scheduledFor,
                'user_id' => $request->user()?->id,
                'payment_status' => 'pending',
                'online_meeting_link' => null,
                'doctor_prescription' => null,
                'prescription_diagnosis' => null,
                'prescription_medicines' => null,
                'prescription_advice' => null,
                'prescription_follow_up_date' => null,
                'prescription_written_at' => null,
            ]);

            if ($request->filled('payment_method') && $request->input('payment_method') !== 'none') {
                $amount = $request->input('service_mode') === 'online'
                    ? ($appointment->doctor->online_fee ?? $appointment->doctor->consultation_fee)
                    : ($appointment->doctor->offline_fee ?? $appointment->doctor->consultation_fee);

                if ($request->has('follow_up_for') && $request->user()) {
                    $parent = Appointment::query()
                        ->where('user_id', $request->user()->id)
                        ->where('doctor_id', $doctor->id)
                        ->find($request->input('follow_up_for'));
                    
                    if ($parent && $parent->prescription_follow_up_date && $parent->prescription_follow_up_fee !== null) {
                        $amount = $parent->prescription_follow_up_fee;
                    }
                }

                Payment::query()->create([
                    'appointment_id' => $appointment->id,
                    'user_id' => $request->user()?->id,
                    'method' => $request->input('payment_method'),
                    'amount' => $amount,
                    'status' => 'pending',
                    'sender_number' => in_array($request->input('payment_method'), ['bkash', 'nagad']) ? $request->input('sender_number') : null,
                    'transaction_id' => in_array($request->input('payment_method'), ['bkash', 'nagad']) ? $request->input('transaction_id') : null,
                ]);
            }

            return $appointment;
        });

        NotificationService::sendEmail(
            $appointment->patient_email,
            'HelloMed Appointment Request Submitted',
            "Hello {$appointment->patient_name}, your appointment request with {$appointment->doctor->name} on {$appointment->scheduled_for?->format('M d, Y h:i A')} has been submitted.",
            'appointment.request.submitted',
            $request->user(),
            $appointment
        );

        $adminRecipients = User::query()
            ->whereIn('role', ['admin', 'staff'])
            ->pluck('email')
            ->all();

        if ($adminRecipients !== []) {
            foreach ($adminRecipients as $recipient) {
                NotificationService::sendEmail(
                    $recipient,
                    'New Appointment Request',
                    "New appointment request: {$appointment->patient_name} with {$appointment->doctor->name} on {$appointment->scheduled_for?->format('M d, Y h:i A')}.",
                    'appointment.request.admin_alert',
                    null,
                    $appointment
                );
            }
        }

        AuditLogger::log('appointment.created', $appointment, [], [
            'status' => $appointment->status,
            'service_mode' => $appointment->service_mode,
        ]);
        if ($appointment->doctor && $appointment->doctor->user) {
            $appointment->doctor->user->notify(new \App\Notifications\SystemNotification(
                'New Appointment Request',
                "{$appointment->patient_name} has requested an appointment on {$appointment->scheduled_for?->format('M d, Y h:i A')}.",
                'important',
                route('doctor.appointments.show', $appointment)
            ));
        }

        $adminStaff = User::whereIn('role', ['admin', 'staff'])->get();
        foreach ($adminStaff as $staff) {
            $staff->notify(new \App\Notifications\SystemNotification(
                'New Appointment Needs Approval',
                "{$appointment->patient_name} requested an appointment with {$appointment->doctor->name}.",
                'normal',
                route('admin.appointments.index')
            ));
        }

        // Trigger Google Calendar integration
        try {
            $calendarService = app(\App\Services\GoogleCalendarService::class);
            if ($request->user() && $request->user()->hasGoogleLinked() && $request->user()->add_appointments_to_calendar) {
                $calendarService->createAppointmentEvent($request->user(), $appointment);
            }

            if ($appointment->doctor && $appointment->doctor->user && $appointment->doctor->user->hasGoogleLinked() && $appointment->doctor->user->add_appointments_to_calendar) {
                $calendarService->createAppointmentEvent($appointment->doctor->user, $appointment);
            }
        } catch (\Exception $e) {
            \Log::error('Calendar integration error: ' . $e->getMessage());
        }

        return redirect()
            ->route('home')
            ->with('status', 'Appointment request submitted successfully.');
    }
}
