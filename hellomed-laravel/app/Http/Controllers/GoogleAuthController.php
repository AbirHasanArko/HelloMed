<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirect()
    {
        $guzzle = new \GuzzleHttp\Client(['verify' => false]);
        return Socialite::driver('google')
            ->setHttpClient($guzzle)
            ->scopes(['https://www.googleapis.com/auth/calendar.events'])
            ->with(['access_type' => 'offline', 'prompt' => 'consent'])
            ->redirect();
    }

    /**
     * Obtain the user information from Google.
     */
    public function callback(Request $request)
    {
        try {
            $guzzle = new \GuzzleHttp\Client(['verify' => false]);
            $googleUser = Socialite::driver('google')->setHttpClient($guzzle)->user();
        } catch (\Exception $e) {
            \Log::error('Google Auth Error: ' . $e->getMessage());
            return redirect()->route('login')->withErrors(['email' => 'Failed to authenticate with Google: ' . $e->getMessage()]);
        }

        $user = Auth::user();

        if ($user) {
            // User is already logged in, so we are linking the account
            $user->update([
                'google_id' => $googleUser->getId(),
                'google_email' => $googleUser->getEmail(),
                'google_token' => $googleUser->token,
                'google_refresh_token' => $googleUser->refreshToken ?? $user->google_refresh_token,
            ]);

            return redirect()->route('settings.profile')->with('status', 'Google account linked successfully.');
        }

        // Guest user trying to log in
        $existingUser = User::where('google_id', $googleUser->getId())->first();

        if ($existingUser) {
            // Update tokens on login
            $existingUser->update([
                'google_token' => $googleUser->token,
                'google_refresh_token' => $googleUser->refreshToken ?? $existingUser->google_refresh_token,
            ]);
            
            Auth::login($existingUser);
            return $this->redirectBasedOnRole($existingUser);
        }

        // Check if a user with this email already exists
        $userWithEmail = User::where('email', $googleUser->getEmail())->first();

        if ($userWithEmail) {
            // Link account automatically and log in
            $userWithEmail->update([
                'google_id' => $googleUser->getId(),
                'google_email' => $googleUser->getEmail(),
                'google_token' => $googleUser->token,
                'google_refresh_token' => $googleUser->refreshToken ?? $userWithEmail->google_refresh_token,
            ]);

            Auth::login($userWithEmail);
            return $this->redirectBasedOnRole($userWithEmail);
        }

        // Otherwise create a new patient account
        $newUser = User::create([
            'name' => $googleUser->getName(),
            'email' => $googleUser->getEmail(),
            'password' => bcrypt(\Illuminate\Support\Str::random(16)), // random password
            'role' => 'patient',
            'is_active' => true,
            'google_id' => $googleUser->getId(),
            'google_email' => $googleUser->getEmail(),
            'google_token' => $googleUser->token,
            'google_refresh_token' => $googleUser->refreshToken,
        ]);

        Auth::login($newUser);
        return redirect()->route('home')->with('status', 'Account created and logged in with Google.');
    }

    /**
     * Unlink the Google account from the currently logged-in user.
     */
    public function unlink(Request $request)
    {
        $user = $request->user();
        
        $user->update([
            'google_id' => null,
            'google_email' => null,
            'google_token' => null,
            'google_refresh_token' => null,
            'allow_email_notification' => false,
            'add_appointments_to_calendar' => false,
        ]);

        return redirect()->route('settings.profile')->with('status', 'Google account unlinked successfully.');
    }

    private function redirectBasedOnRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isDoctor()) {
            return redirect()->route('doctor.dashboard');
        } elseif ($user->isPharmacist()) {
            return redirect()->route('pharmacist.dashboard');
        } elseif ($user->isStaff()) {
            return redirect()->route('staff.dashboard');
        }
        
        return redirect()->route('home');
    }
}
