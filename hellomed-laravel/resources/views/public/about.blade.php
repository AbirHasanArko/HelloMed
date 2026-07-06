@extends('layouts.app')
@section('title', 'About')

@section('content')
    <section class="section">
        <div class="about-hero fade-in">
            <div class="about-hero-pattern"></div>
            <div style="position:relative;z-index:1;">
                <div class="tag" style="background:rgba(255,255,255,0.2);color:white;margin:0 auto 16px;display:inline-flex;">About HelloMed Hospital</div>
                <h1>Integrated hospital care for patients, doctors, and departments</h1>
                <p style="max-width:650px;margin:0 auto;">HelloMed is designed as a complete digital hospital platform for online and offline appointments, medicine access, professional prescriptions, and patient communication.</p>
            </div>
        </div>
    </section>

    <section class="section fade-in">
        <div class="grid cols-3">
            <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </div>
                <h3>Patient-first service</h3>
                <p>From booking to follow-up, each step is streamlined for transparent and reliable care.</p>
            </div>
            <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14,2 14,8 20,8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                        <polyline points="10,9 9,9 8,9"/>
                    </svg>
                </div>
                <h3>Doctor productivity</h3>
                <p>Doctors can manage schedules, publish articles, write structured prescriptions, and continue care through appointment chat.</p>
            </div>
            <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
                        <line x1="8" y1="21" x2="16" y2="21"/>
                        <line x1="12" y1="17" x2="12" y2="21"/>
                    </svg>
                </div>
                <h3>Hospital operations</h3>
                <p>Admin and staff teams manage departments, doctors, and publication workflows while pharmacist teams maintain medicine operations.</p>
            </div>
        </div>
    </section>

    <section class="section fade-in">
        <h2 style="margin-bottom:24px;">State-of-the-Art Features</h2>
        <div class="grid cols-3">
            <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="4" width="16" height="16" rx="2" ry="2"/>
                        <rect x="9" y="9" width="6" height="6"/>
                        <line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/>
                        <line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/>
                        <line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/>
                        <line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/>
                    </svg>
                </div>
                <h3>Secured AI Health Assistant</h3>
                <p>A privacy-first chatbot powered by Ollama and Mistral that analyzes your symptoms, suggests the right doctors and departments, and helps with website navigation.</p>
            </div>
            
            <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2v6l-2 3.5a1 1 0 0 0 .85 1.5h10.3A1 1 0 0 0 16 11.5L14 8V2"/><path d="M6 2h8M5 8h14"/>
                    </svg>
                </div>
                <h3>Diagnostic Services &amp; Reports</h3>
                <p>Easily browse lab tests, book diagnostics, and receive medical reports online without visiting the hospital.</p>
            </div>

            <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <path d="M16 13H8M16 17H8M10 9H8"/>
                    </svg>
                </div>
                <h3>Digital Prescriptions</h3>
                <p>Doctors securely create structured online prescriptions, and patients can view or download them as PDFs anytime.</p>
            </div>

            <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                        <path d="M3 6h18"></path>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </div>
                <h3>E-Pharmacy &amp; One-Click Orders</h3>
                <p>Order medicines online with GPS delivery routing. Purchase all prescribed medicines directly from your digital prescription with a single click.</p>
            </div>

            <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 10H6"/><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11h2"/>
                        <path d="M19 18h2v-6l-2.32-3.48A2 2 0 0 0 17 6h-3v12h1"/><path d="M8 10h4"/>
                        <circle cx="17" cy="18" r="2"/><circle cx="6" cy="18" r="2"/>
                    </svg>
                </div>
                <h3>Real-time Emergency Dispatch</h3>
                <p>Request an emergency ambulance instantly with live staff dispatch tracking, GPS location sharing, and absolutely no login barriers.</p>
            </div>

        <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                </div>
                <h3>Comprehensive Notifications</h3>
                <p>Stay informed with real-time, interactive notifications for appointment updates, live chat messages, lab results, and pharmacy orders.</p>
            </div>

            <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <h3>Google Calendar Integration</h3>
                <p>Link your Google Account via secure OAuth to automatically sync your HelloMed appointments directly to your primary Google Calendar with automated reminders.</p>
            </div>

            <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23"></line>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                </div>
                <h3>Automated Financial Payout Engine</h3>
                <p>A centralized financial engine that dynamically calculates Doctor commission cuts and Hospital profit shares instantly upon appointment completion.</p>
            </div>

            <div class="card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <h3>Comprehensive Role-Based Workflows</h3>
                <p>End-to-end tailored experiences for Patients, Doctors, Pharmacists, Staff, and Admins to seamlessly collaborate on one unified digital platform.</p>
            </div>
        </div>
    </section>

    <section class="section fade-in">
        <h2 style="margin-bottom:20px;">Our Platform</h2>
        <p style="margin-bottom:20px;">HelloMed connects care teams across departments so patients can book consultations, get verified doctor guidance, receive structured prescriptions, and purchase medicines from the hospital pharmacy with confidence.</p>
        <div class="photo-gallery">
            <img src="{{ asset('images/hospital-exterior.png') }}" alt="Modern hospital facility" loading="lazy">
            <img src="{{ asset('images/doctor-consultation.png') }}" alt="Doctor-patient consultation" loading="lazy">
            <img src="{{ asset('images/digital-health.png') }}" alt="Digital health platform" loading="lazy">
        </div>
    </section>

    <section class="section fade-in">
        <div class="card" style="background:linear-gradient(135deg, var(--gradient-start), var(--gradient-end));color:white;text-align:center;padding:40px;">
            <h2 style="color:white;-webkit-text-fill-color:white;background:none;">Our Mission</h2>
            <p style="color:rgba(255,255,255,0.9);max-width:600px;margin:0 auto;font-size:1.05rem;line-height:1.8;">
                To deliver seamless, transparent, and accessible healthcare through technology - bridging the gap between patients, doctors, and hospital operations in one unified digital platform.
            </p>
        </div>
    </section>
@endsection


