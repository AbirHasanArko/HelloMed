@extends('layouts.app')

@section('content')
<section class="section">
    <div class="card">
        <div class="tag">Doctor consultation panel</div>
        <h1>{{ $appointment->patient_name }}</h1>
        <p><strong>Mode:</strong> {{ ucfirst($appointment->service_mode) }}</p>
        <p><strong>When:</strong> {{ $appointment->scheduled_for?->format('M d, Y h:i A') }}</p>
        <p><strong>Patient email:</strong> {{ $appointment->patient_email }}</p>
        <p><strong>Patient phone:</strong> {{ $appointment->patient_phone }}</p>
        <p><strong>Reason:</strong> {{ $appointment->reason }}</p>
        <p><strong>Status:</strong> <span class="tag" style="margin: 0; padding: 2px 8px;">{{ ucfirst($appointment->status) }}</span></p>

        @if(in_array($appointment->status, ['pending', 'confirmed']))
            <form method="POST" action="{{ route('doctor.appointments.complete', $appointment) }}" style="margin-top: 16px;">
                @csrf
                @method('PATCH')
                <button type="submit" class="button" style="padding: 6px 14px; font-size: 13px;">Mark Appointment as Complete</button>
            </form>
        @endif
    </div>

    @if ($appointment->service_mode === 'online')
        <div class="card" style="margin-top:20px;">
            <h3>Online meeting link</h3>
            @if ($appointment->online_meeting_link)
                <p><a href="{{ $appointment->online_meeting_link }}" target="_blank">Current meeting link</a></p>
            @endif
            <form method="POST" action="{{ route('doctor.appointments.meeting-link.update', $appointment) }}">
                @csrf
                @method('PATCH')
                <label>
                    Meeting URL
                    <input type="url" name="online_meeting_link" value="{{ old('online_meeting_link', $appointment->online_meeting_link) }}" required>
                </label>
                <button class="button" type="submit">Save meeting link</button>
            </form>
        </div>
    @endif

    <div class="card" style="margin-top:20px;">
        <h3>Write professional prescription</h3>
        @if ($appointment->user)
            @php $p = $appointment->user->patientProfile; @endphp
            <div class="notice" style="margin-bottom: 16px;">
                <strong>Patient Medical Profile:</strong>
                <form method="POST" action="{{ route('doctor.appointments.patient-profile.update', $appointment) }}" style="margin-top: 8px;">
                    @csrf
                    @method('PATCH')
                    <div class="grid cols-2" style="font-size: 14px; align-items: end; gap: 8px;">
                        <label>DOB <span id="age-display" style="font-weight: bold; font-size: 12px; color: var(--primary); margin-left: 4px;"></span>
                            <input type="date" id="dob-input" name="date_of_birth" value="{{ old('date_of_birth', $p?->date_of_birth?->format('Y-m-d')) }}">
                        </label>
                        <label>Gender <select name="gender">
                            <option value="">--</option>
                            <option value="Male" @selected(old('gender', $p?->gender) === 'Male')>Male</option>
                            <option value="Female" @selected(old('gender', $p?->gender) === 'Female')>Female</option>
                            <option value="Other" @selected(old('gender', $p?->gender) === 'Other')>Other</option>
                        </select></label>
                        <label>Height <input type="text" name="height" value="{{ old('height', $p?->height) }}"></label>
                        <label>Weight <input type="text" name="weight" value="{{ old('weight', $p?->weight) }}"></label>
                        <label style="grid-column: span 2;">Conditions <input type="text" name="known_conditions" value="{{ old('known_conditions', $p?->known_conditions) }}"></label>
                        <label style="grid-column: span 2; color:var(--error-text);">Allergies <input type="text" name="allergies" value="{{ old('allergies', $p?->allergies) }}"></label>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                            const dobInput = document.getElementById('dob-input');
                            const ageDisplay = document.getElementById('age-display');
                            const updateAge = () => {
                                if (!dobInput.value) {
                                    ageDisplay.innerText = '';
                                    return;
                                }
                                const dob = new Date(dobInput.value);
                                const diff = Date.now() - dob.getTime();
                                const age = Math.abs(new Date(diff).getUTCFullYear() - 1970);
                                ageDisplay.innerText = `(${age} yrs)`;
                            };
                            if (dobInput) {
                                dobInput.addEventListener('change', updateAge);
                                updateAge();
                            }
                        });
                    </script>
                    <div style="text-align: right; margin-top: 8px;">
                        <button class="button" type="submit" style="padding: 4px 10px; font-size: 12px;">Update Patient Profile</button>
                    </div>
                </form>
            </div>
        @endif
        @if ($appointment->prescription_safety_notes)
            <p style="white-space: pre-wrap; color:#9f1239;"><strong>Previous safety notes:</strong> {{ $appointment->prescription_safety_notes }}</p>
        @endif
        <form method="POST" action="{{ route('doctor.appointments.prescription.update', $appointment) }}">
            @csrf
            @method('PATCH')
            <label>
                Clinical diagnosis
                <textarea name="prescription_diagnosis" required>{{ old('prescription_diagnosis', $appointment->prescription_diagnosis) }}</textarea>
            </label>

            <div style="margin-bottom: 14px;">
                <strong>Medicine plan</strong>
                <p class="muted" style="margin-top: 6px;">Add medicine name, amount, dosage, and intake time. Patients will see buy links when medicine is mapped.</p>
                <div id="prescription-items"></div>
                <button id="add-prescription-item" class="ghost-button" type="button" style="margin-top: 8px;">Add medicine line</button>
            </div>

            <label>
                Extra medicine notes (optional)
                <textarea name="prescription_medicines">{{ old('prescription_medicines', $appointment->prescription_medicines) }}</textarea>
            </label>
            <label>
                Additional advice
                <textarea name="prescription_advice">{{ old('prescription_advice', $appointment->prescription_advice) }}</textarea>
            </label>
            <div class="grid cols-2" style="gap: 16px;">
                <label>
                    Follow-up date
                    <input type="date" id="follow-up-date" name="prescription_follow_up_date" value="{{ old('prescription_follow_up_date', optional($appointment->prescription_follow_up_date)->format('Y-m-d')) }}">
                </label>
                <label id="follow-up-fee-container" style="display: {{ old('prescription_follow_up_date', $appointment->prescription_follow_up_date) ? 'block' : 'none' }};">
                    Follow-up fee (Optional, leave blank for standard fee)
                    <input type="number" step="0.01" min="0" name="prescription_follow_up_fee" value="{{ old('prescription_follow_up_fee', $appointment->prescription_follow_up_fee) }}" placeholder="e.g. 0 for free">
                </label>
            </div>
            
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const dateInput = document.getElementById('follow-up-date');
                    const feeContainer = document.getElementById('follow-up-fee-container');
                    if(dateInput && feeContainer) {
                        dateInput.addEventListener('change', () => {
                            if(dateInput.value) {
                                feeContainer.style.display = 'block';
                            } else {
                                feeContainer.style.display = 'none';
                                feeContainer.querySelector('input').value = '';
                            }
                        });
                    }
                });
            </script>
            <button class="button" type="submit">Save prescription</button>
        </form>
    </div>

    <script>
        (() => {
            const container = document.getElementById('prescription-items');
            const addBtn = document.getElementById('add-prescription-item');

            if (!container || !addBtn) {
                return;
            }

            const existingItems = @json($existingPrescriptionItemsForJs ?? []);
            let index = 0;

            const buildItemRow = (item = {}) => {
                const row = document.createElement('div');
                row.className = 'card';
                row.style.marginTop = '10px';
                row.style.padding = '14px';
                const currentIndex = index++;

                row.innerHTML = `
                    <div class="grid cols-2">
                        <div style="position: relative; grid-column: span 2;" class="autocomplete-wrapper" id="med-search-wrapper-${currentIndex}">
                            <label style="display:block; margin-bottom:8px; font-weight:600;">Search & Select Medicine (Shop Catalog)</label>
                            <input type="text" class="input med-search-input" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 8px; background: var(--input-bg); color: var(--text);" id="med-input-${currentIndex}" placeholder="Search medicine by name or generic name..." autocomplete="off">
                            <input type="hidden" name="prescription_items[${currentIndex}][medicine_id]" id="med-id-${currentIndex}">
                            <div class="autocomplete-dropdown" id="med-dropdown-${currentIndex}" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: var(--surface-raised, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 8px; margin-top: 4px; box-shadow: var(--shadow-lg, 0 10px 15px -3px rgba(0, 0, 0, 0.1)); z-index: 50; max-height: 250px; overflow-y: auto;">
                                <div class="autocomplete-results"></div>
                            </div>
                        </div>
                        <label style="position: relative;">
                            Medicine name <span id="med-link-badge-${currentIndex}" style="display:none; font-size:12px; color:var(--success-color); font-weight:bold; margin-left:8px; background: rgba(16, 185, 129, 0.1); padding: 2px 6px; border-radius: 4px;">✓ Linked for Patient to Buy</span>
                            <input type="text" name="prescription_items[${currentIndex}][medicine_name]" id="med-name-${currentIndex}">
                        </label>
                        <label>
                            Amount
                            <input type="text" name="prescription_items[${currentIndex}][amount]" placeholder="1 tablet / 5ml / 1 strip">
                        </label>
                        <label>
                            Dosage
                            <input type="text" name="prescription_items[${currentIndex}][dosage]" placeholder="1+0+1 for 5 days">
                        </label>
                        <label>
                            Intake time
                            <input type="text" name="prescription_items[${currentIndex}][intake_time]" placeholder="After meal / Before sleep">
                        </label>
                        <label style="grid-column: span 2;">
                            Instructions
                            <input type="text" name="prescription_items[${currentIndex}][instructions]" placeholder="With water">
                        </label>
                    </div>
                    <button class="ghost-button remove-item" type="button" style="margin-top: 12px; color: var(--error-text);">Remove</button>
                `;

                const idEl = row.querySelector(`#med-id-${currentIndex}`);
                const nameEl = row.querySelector(`#med-name-${currentIndex}`);
                const amountEl = row.querySelector(`input[name="prescription_items[${currentIndex}][amount]"]`);
                const dosageEl = row.querySelector(`input[name="prescription_items[${currentIndex}][dosage]"]`);
                const intakeEl = row.querySelector(`input[name="prescription_items[${currentIndex}][intake_time]"]`);
                const notesEl = row.querySelector(`input[name="prescription_items[${currentIndex}][instructions]"]`);

                if (item.medicine_id) {
                    idEl.value = String(item.medicine_id);
                    const badge = row.querySelector(`#med-link-badge-${currentIndex}`);
                    if (badge) badge.style.display = 'inline-block';
                }
                nameEl.value = item.medicine_name || '';
                amountEl.value = item.amount || '';
                dosageEl.value = item.dosage || '';
                intakeEl.value = item.intake_time || '';
                notesEl.value = item.instructions || '';

                nameEl.addEventListener('input', () => {
                    idEl.value = '';
                    const badge = row.querySelector(`#med-link-badge-${currentIndex}`);
                    if (badge) badge.style.display = 'none';
                });

                const searchInput = row.querySelector(`#med-input-${currentIndex}`);
                const dropdown = row.querySelector(`#med-dropdown-${currentIndex}`);
                const results = dropdown.querySelector('.autocomplete-results');
                let timer;

                searchInput.addEventListener('input', function() {
                    clearTimeout(timer);
                    const query = this.value.trim();
                    if (query.length < 2) {
                        dropdown.style.display = 'none';
                        return;
                    }
                    timer = setTimeout(() => {
                        fetch(`/api/medicines/search?query=${encodeURIComponent(query)}`, {
                            headers: { 'Accept': 'application/json' }
                        })
                        .then(res => res.json())
                        .then(data => {
                            results.innerHTML = '';
                            if (data.length === 0) {
                                results.innerHTML = '<div style="padding: 12px 16px; color: var(--muted);">No matches found.</div>';
                            } else {
                                data.forEach(med => {
                                    const div = document.createElement('div');
                                    div.className = 'autocomplete-item';
                                    div.style.cssText = 'padding: 12px 16px; cursor: pointer; border-bottom: 1px solid var(--border-light);';
                                    let stockLabel = med.stock_quantity > 0 ? `<span style="color:var(--success-color);">In Stock: ${med.stock_quantity}</span>` : `<span style="color:var(--error-text);">Out of Stock</span>`;
                                    div.innerHTML = `
                                        <div style="display:flex; justify-content:space-between; align-items:center;">
                                            <strong>${med.name}</strong>
                                            <strong>BDT ${med.price}</strong>
                                        </div>
                                        <div style="font-size: 12px; color: var(--muted); margin-top:4px; display:flex; justify-content:space-between;">
                                            <span>${med.medicine_group || 'N/A'}</span>
                                            ${stockLabel}
                                        </div>
                                    `;
                                    div.addEventListener('click', () => {
                                        idEl.value = med.id;
                                        nameEl.value = med.name;
                                        if (!amountEl.value.trim() && med.amount) {
                                            amountEl.value = med.amount;
                                        }
                                        searchInput.value = '';
                                        dropdown.style.display = 'none';
                                        const badge = row.querySelector(`#med-link-badge-${currentIndex}`);
                                        if (badge) badge.style.display = 'inline-block';
                                    });
                                    div.addEventListener('mouseover', () => div.style.background = 'var(--surface-hover)');
                                    div.addEventListener('mouseout', () => div.style.background = '');
                                    results.appendChild(div);
                                });
                            }
                            dropdown.style.display = 'block';
                        });
                    }, 300);
                });

                document.addEventListener('click', (e) => {
                    if (!row.querySelector(`#med-search-wrapper-${currentIndex}`).contains(e.target)) {
                        dropdown.style.display = 'none';
                    }
                });

                row.querySelector('.remove-item').addEventListener('click', () => {
                    row.remove();
                });

                return row;
            };

            addBtn.addEventListener('click', () => {
                container.appendChild(buildItemRow());
            });

            if (existingItems.length) {
                existingItems.forEach((item) => container.appendChild(buildItemRow(item)));
            } else {
                container.appendChild(buildItemRow());
            }
        })();
    </script>

    <div class="card" style="margin-top:20px;">
        <h3>Diagnostics Service Requests</h3>
        <p class="muted" style="margin-bottom: 12px;">Request diagnostics services for the patient. Staff will process these and upload results.</p>
        
        @if($appointment->labTests && $appointment->labTests->isNotEmpty())
            <div style="margin-bottom: 16px; border: 1px solid var(--border-color); border-radius: 4px; padding: 8px;">
                <table style="width: 100%; text-align: left; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <th style="padding: 8px;">Test Name</th>
                            <th style="padding: 8px;">Notes</th>
                            <th style="padding: 8px;">Status</th>
                            <th style="padding: 8px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appointment->labTests as $test)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 8px;">{{ $test->test_name }}</td>
                            <td style="padding: 8px;">{{ $test->notes ?: '-' }}</td>
                            <td style="padding: 8px;">
                                @if($test->status === 'completed')
                                    <span style="color: green; font-weight: bold;">Completed</span>
                                @else
                                    <span style="color: orange; font-weight: bold;">Pending</span>
                                @endif
                            </td>
                            <td style="padding: 8px;">
                                @if($test->status === 'completed')
                                    <a href="{{ route('diagnostic-services.download', $test) }}" target="_blank" class="button" style="padding: 4px 8px; font-size: 12px;">Download Result</a>
                                @else
                                    <form method="POST" action="{{ route('doctor.diagnostic-services.destroy', $test) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ghost-button" style="color: var(--error-text); padding: 4px 8px; font-size: 12px;" onclick="return confirm('Delete this diagnostics service request?')">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <form id="lab-test-form" method="POST" action="{{ route('doctor.appointments.diagnostic-services.store', $appointment) }}">
            @csrf
            <div id="lab-test-items"></div>
            <div style="display: flex; gap: 12px; margin-top: 12px;">
                <button type="button" id="add-lab-test-btn" class="ghost-button">Add diagnostics service</button>
                <button class="button" type="submit">Submit Requests</button>
            </div>
        </form>

        <datalist id="available-tests-list">
            @foreach($availableTests as $test)
                <option value="{{ $test->name }}">{{ $test->name }} (BDT {{ $test->fee_bdt }})</option>
            @endforeach
        </datalist>

        <script>
            (() => {
                const container = document.getElementById('lab-test-items');
                const addBtn = document.getElementById('add-lab-test-btn');
                let index = 0;

                const buildRow = () => {
                    const row = document.createElement('div');
                    row.className = 'grid cols-2';
                    row.style.gap = '16px';
                    row.style.alignItems = 'end';
                    row.style.marginBottom = '12px';
                    row.style.padding = '12px';
                    row.style.border = '1px solid var(--border-color)';
                    row.style.borderRadius = '4px';
                    row.style.background = '#f8fafc';
                    
                    row.innerHTML = `
                        <label style="margin-bottom: 0;">
                            Test Name
                            <input type="text" name="test_names[]" list="available-tests-list" placeholder="Type to search available tests..." required>
                        </label>
                        <div style="display: flex; gap: 16px; align-items: flex-end;">
                            <label style="flex: 1; margin-bottom: 0;">
                                Notes (Optional)
                                <input type="text" name="notes[]" placeholder="Instructions for staff/patient">
                            </label>
                            <button class="ghost-button remove-test" type="button" style="color: var(--error-text); margin-bottom: 4px;">Remove</button>
                        </div>
                    `;

                    row.querySelector('.remove-test').addEventListener('click', () => {
                        row.remove();
                    });
                    return row;
                };

                addBtn.addEventListener('click', () => container.appendChild(buildRow()));
                
                // Add one row initially to encourage input, but they can remove it
                container.appendChild(buildRow());

                document.getElementById('lab-test-form').addEventListener('submit', (e) => {
                    // Filter out empty rows before submitting if they just pressed submit on a half-filled form
                    const inputs = container.querySelectorAll('input[name="test_names[]"]');
                    let hasValue = false;
                    inputs.forEach(input => {
                        if (input.value.trim() !== '') hasValue = true;
                    });
                    
                    if (!hasValue && container.children.length > 0) {
                        e.preventDefault();
                        alert('Please fill out the test name or remove the empty row.');
                    }
                });
            })();
        </script>
    </div>

    <div class="card" style="margin-top:20px;">
        <h3>Chat with patient</h3>
        @if ($appointment->status !== 'confirmed')
            <p class="muted">Chat becomes available after appointment is confirmed.</p>
        @else
            <div id="chat-messages" class="list" style="margin-bottom: 16px; max-height: 360px; overflow: auto;"></div>

            <form id="chat-form" method="POST" action="{{ route('appointments.chat.store', $appointment) }}" enctype="multipart/form-data">
                @csrf
                <label>
                    Message
                    <textarea name="message"></textarea>
                </label>
                <label>
                    Attachment (optional)
                    <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                </label>
                <button class="button" type="submit">Send message</button>
            </form>

            <script>
                (() => {
                    const listEl = document.getElementById('chat-messages');
                    const formEl = document.getElementById('chat-form');
                    const messagesUrl = "{{ route('appointments.chat.messages', $appointment) }}";
                    const storeUrl = "{{ route('appointments.chat.store', $appointment) }}";
                    const readUrl = "{{ route('appointments.chat.read', $appointment) }}";

                    const escapeHtml = (value) => {
                        const div = document.createElement('div');
                        div.textContent = value ?? '';
                        return div.innerHTML;
                    };

                    const render = (messages) => {
                        if (!messages.length) {
                            listEl.innerHTML = '<div class="list-item">No messages yet.</div>';
                            return;
                        }

                        listEl.innerHTML = messages.map((msg) => {
                            const who = msg.is_mine ? 'You' : 'Patient';
                            const status = msg.is_mine ? (msg.read_at ? 'Read' : 'Unread') : 'Received';
                            const attachment = msg.attachment_url
                                ? `<p><a href="${msg.attachment_url}" target="_blank">${escapeHtml(msg.attachment_name || 'Attachment')}</a></p>`
                                : '';

                            return `<div class="list-item">
                                <strong>${escapeHtml(msg.sender_name || 'User')} (${who})</strong>
                                ${msg.message ? `<p style="white-space: pre-wrap;">${escapeHtml(msg.message)}</p>` : ''}
                                ${attachment}
                                <p class="muted">${escapeHtml(msg.created_at || '')} · ${status}</p>
                            </div>`;
                        }).join('');

                        listEl.scrollTop = listEl.scrollHeight;
                    };

                    const syncMessages = async () => {
                        const res = await fetch(messagesUrl, { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (!data.enabled) return;
                        render(data.messages || []);

                        await fetch(readUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': formEl.querySelector('input[name="_token"]').value,
                            },
                        });
                    };

                    formEl.addEventListener('submit', async (event) => {
                        event.preventDefault();

                        const formData = new FormData(formEl);
                        const message = (formData.get('message') || '').toString().trim();
                        const attachment = formData.get('attachment');
                        const hasFile = attachment && attachment instanceof File && attachment.size > 0;
                        if (!message && !hasFile) {
                            return;
                        }

                        const res = await fetch(storeUrl, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'Accept': 'application/json',
                            },
                        });

                        if (res.ok || res.redirected) {
                            formEl.reset();
                            await syncMessages();
                        }
                    });

                    syncMessages();
                    setInterval(syncMessages, 5000);
                })();
            </script>
        @endif
    </div>
</section>
@endsection
