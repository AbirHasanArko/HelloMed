<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\User;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;
use Google_Service_Calendar_EventDateTime;

class GoogleCalendarService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(config('services.google.redirect'));
        $this->client->addScope(Google_Service_Calendar::CALENDAR_EVENTS);
        $this->client->setAccessType('offline');
        
        $guzzleClient = new \GuzzleHttp\Client(['verify' => false]);
        $this->client->setHttpClient($guzzleClient);
    }

    /**
     * Set the user's token and refresh if necessary.
     */
    protected function setUser(User $user)
    {
        if (!$user->google_token) {
            throw new \Exception("User has no Google token.");
        }

        $this->client->setAccessToken($user->google_token);

        if ($this->client->isAccessTokenExpired()) {
            if ($user->google_refresh_token) {
                $this->client->fetchAccessTokenWithRefreshToken($user->google_refresh_token);
                $newAccessToken = $this->client->getAccessToken();
                
                // Update user with new access token
                $user->update([
                    'google_token' => $newAccessToken['access_token'] ?? json_encode($newAccessToken),
                ]);
            } else {
                throw new \Exception("User Google token expired and no refresh token available.");
            }
        }
    }

    /**
     * Create an event for the appointment.
     */
    public function createAppointmentEvent(User $user, Appointment $appointment)
    {
        if (!$user->hasGoogleLinked() || !$user->add_appointments_to_calendar) {
            return; // Calendar integration is disabled for this user
        }

        try {
            $this->setUser($user);
            $service = new Google_Service_Calendar($this->client);

            $event = new Google_Service_Calendar_Event([
                'summary' => "Appointment with {$appointment->doctor->name}",
                'description' => "Patient: {$appointment->patient_name}\nMode: {$appointment->service_mode}\nStatus: {$appointment->status}",
                'start' => new Google_Service_Calendar_EventDateTime([
                    'dateTime' => $appointment->scheduled_for->toRfc3339String(),
                    'timeZone' => config('app.timezone'),
                ]),
                'end' => new Google_Service_Calendar_EventDateTime([
                    'dateTime' => $appointment->scheduled_end 
                                    ? $appointment->scheduled_end->toRfc3339String() 
                                    : $appointment->scheduled_for->addMinutes(30)->toRfc3339String(),
                    'timeZone' => config('app.timezone'),
                ]),
            ]);

            // If the user has email notifications turned on, we can add attendees or reminders
            if ($user->allow_email_notification) {
                // Add reminders (email)
                $event->setReminders(new \Google_Service_Calendar_EventReminders([
                    'useDefault' => false,
                    'overrides' => [
                        ['method' => 'email', 'minutes' => 24 * 60],
                        ['method' => 'email', 'minutes' => 60],
                    ],
                ]));
            }

            // Insert event into primary calendar
            $service->events->insert('primary', $event);
        } catch (\Exception $e) {
            \Log::error("Failed to add appointment to Google Calendar for User ID {$user->id}: " . $e->getMessage());
        }
    }
}
