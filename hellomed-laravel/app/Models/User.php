<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Traits\Searchable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, Searchable;

    protected array $searchableFields = ['name', 'email', 'phone'];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'monthly_payment',
        'password',
        'role',
        'is_active',
        'google_id',
        'google_token',
        'google_refresh_token',
        'google_email',
        'allow_email_notification',
        'add_appointments_to_calendar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'google_token',
        'google_refresh_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
        'monthly_payment' => 'decimal:2',
        'allow_email_notification' => 'boolean',
        'add_appointments_to_calendar' => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isAdminOrStaff(): bool
    {
        return in_array($this->role, ['admin', 'staff'], true);
    }

    public function isPharmacist(): bool
    {
        return $this->role === 'pharmacist';
    }

    public function isDoctor(): bool
    {
        return $this->role === 'doctor';
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function medicineOrders(): HasMany
    {
        return $this->hasMany(MedicineOrder::class);
    }

    public function doctorProfile(): HasOne
    {
        return $this->hasOne(Doctor::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'actor_user_id');
    }

    public function patientProfile(): HasOne
    {
        return $this->hasOne(PatientProfile::class);
    }

    public function doctorReviews(): HasMany
    {
        return $this->hasMany(DoctorReview::class);
    }

    public function articleComments(): HasMany
    {
        return $this->hasMany(ArticleComment::class);
    }

    public function qnaQuestions(): HasMany
    {
        return $this->hasMany(QnaQuestion::class);
    }

    public function qnaAnswers(): HasMany
    {
        return $this->hasMany(QnaAnswer::class);
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(EmployeePayout::class);
    }

    public function hasGoogleLinked(): bool
    {
        return !empty($this->google_id);
    }
}
