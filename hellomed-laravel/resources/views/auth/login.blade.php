@extends('layouts.app')
@section('title', 'Login')

@section('content')
    <section class="section">
        <div class="grid cols-2 fade-in">
            <div class="auth-sidebar">
                <div class="auth-pattern"></div>
                <div style="position:relative;z-index:1;">
                    <div class="tag">Account access</div>
                    <h1 style="font-size:2rem;">Welcome back</h1>
                    <p>Sign in to manage appointments and hospital operations based on your role.</p>
                    <svg width="120" height="120" viewBox="0 0 120 120" fill="none" style="margin-top:20px;opacity:0.3;">
                        <rect x="42" y="15" width="36" height="90" rx="8" fill="white"/>
                        <rect x="15" y="42" width="90" height="36" rx="8" fill="white"/>
                    </svg>
                </div>
            </div>
            <div class="card">
                <h2 style="margin-bottom:24px;">Login</h2>
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <label>
                        Email
                        <input type="email" name="email" value="{{ old('email') }}" required>
                    </label>
                    <label>
                        Password
                        <input type="password" name="password" required>
                    </label>
                    <label style="display:flex;align-items:center;gap:8px;font-weight:400;cursor:pointer;">
                        <input type="checkbox" name="remember" value="1"> Remember me
                    </label>
                    <button class="button" type="submit" style="width:100%;justify-content:center;">Login</button>
                    <p class="muted" style="margin-top: 16px; text-align:center;">No account? <a href="{{ route('register') }}">Register here</a>.</p>
                </form>

                <div style="margin-top: 24px; border-top: 1px solid var(--border); padding-top: 24px;">
                    <a href="{{ route('google.redirect') }}" class="button" style="width:100%; justify-content:center; background: #fff; color: #757575; border: 1px solid #ddd;">
                        <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" style="margin-right: 8px;">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"></path>
                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"></path>
                            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"></path>
                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"></path>
                        </svg>
                        Continue with Google
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
