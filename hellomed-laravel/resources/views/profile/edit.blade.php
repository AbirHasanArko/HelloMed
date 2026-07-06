@extends('layouts.app')
@section('title', 'Account Settings')

@section('content')
<section class="section">
    <div style="margin-bottom: 24px;">
        <h1 style="margin-bottom: 4px;">Hello, {{ $user->name }}!</h1>
        <p class="muted">Manage your account settings below.</p>
    </div>
    
    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="max-width: 600px;">
        <form method="POST" action="{{ route('settings.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            @if ($user->role === 'doctor')
                <div style="margin-bottom: 24px;">
                    <label>Profile Picture</label>
                    @if ($user->doctorProfile?->photo_path)
                        <div style="margin-bottom: 12px;">
                            <img src="{{ Storage::url($user->doctorProfile->photo_path) }}" alt="{{ $user->name }}" style="width: 120px; height: 120px; object-fit: cover; border-radius: 14px; border: 1px solid var(--border);">
                        </div>
                    @endif
                    <input type="file" name="photo" accept="image/*">
                </div>
            @endif

            <label>
                Full Name
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </label>

            <label>
                Email Address
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </label>

            <label>
                Phone Number
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
            </label>

            <label>
                Current Password <span class="muted">(required to change password)</span>
                <input type="password" name="current_password" autocomplete="current-password">
            </label>

            <label>
                New Password <span class="muted">(leave blank to keep current)</span>
                <input type="password" name="password" autocomplete="new-password">
            </label>

            <div style="margin-top: 24px; padding: 16px; border: 1px solid var(--border); border-radius: 8px;">
                <h3 style="margin-top: 0; margin-bottom: 12px;">Google Integration</h3>
                @if ($user->hasGoogleLinked())
                    <p style="margin-bottom: 12px;">
                        <strong>Connected Account:</strong> {{ $user->google_email }}
                    </p>
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; font-weight: normal;">
                        <input type="checkbox" name="allow_email_notification" value="1" {{ $user->allow_email_notification ? 'checked' : '' }} style="width: auto;">
                        Allow Google Calendar Email Notifications
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px; font-weight: normal;">
                        <input type="checkbox" name="add_appointments_to_calendar" value="1" {{ $user->add_appointments_to_calendar ? 'checked' : '' }} style="width: auto;">
                        Auto add appointments to Google Calendar
                    </label>
                    
                    <button type="button" class="button button-danger" style="background: #dc3545; color: white;" onclick="event.preventDefault(); document.getElementById('unlink-google-form').submit();">
                        Disconnect Google Account
                    </button>
                @else
                    <p style="margin-bottom: 12px; color: var(--muted);">Connect your Google Account to automatically add appointments to your Google Calendar.</p>
                    <a href="{{ route('google.link') }}" class="button" style="background: #4285F4; color: white; border: none;">Connect Google Account</a>
                @endif
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="button">Save Account Settings</button>
            </div>
        </form>
        
        @if ($user->hasGoogleLinked())
            <form id="unlink-google-form" action="{{ route('google.unlink') }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        @endif
    </div>
</section>
@endsection
