@extends('layouts.app')
@section('title', 'Medicine Shop')

@section('content')
<section class="section">
    <div class="nav-inner fade-in" style="padding:0 0 20px;">
        <div>
            <h1>Medicine shop</h1>
            <p>Order pharmacy items online and receive delivery updates from the hospital pharmacy team.</p>
        </div>
        <a class="button" href="{{ route('shop.cart') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            View cart
        </a>
    </div>

    <div class="panel fade-in" style="margin-bottom: 24px; padding: 16px; overflow: visible; position: relative; z-index: 20;">
        <form method="GET" action="{{ route('medicines.index') }}" style="display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 250px; position: relative;" class="autocomplete-wrapper" id="public-med-search-wrapper">
                <label for="search" style="margin-bottom: 6px;">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Start typing to search medicines (auto-suggest)..." style="margin-top: 0; padding: 10px 14px;" autocomplete="off">
                <div class="autocomplete-dropdown" id="public-med-dropdown" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: var(--surface-raised, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: 8px; margin-top: 4px; box-shadow: var(--shadow-lg, 0 10px 15px -3px rgba(0, 0, 0, 0.1)); z-index: 50; max-height: 250px; overflow-y: auto;">
                    <div class="autocomplete-results"></div>
                </div>
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label for="group" style="margin-bottom: 6px;">Filter by Group</label>
                <select id="group" name="group" style="margin-top: 0;">
                    <option value="">All Groups</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group }}" @selected(request('group') === $group)>{{ $group }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 8px; margin-bottom: 2px;">
                <button type="submit" class="button">Search</button>
                @if(request()->hasAny(['search', 'group']) && (request('search') || request('group')))
                    <a href="{{ route('medicines.index') }}" class="ghost-button">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <div class="grid cols-4">
        @foreach ($medicines as $medicine)
            <div class="card photo-card fade-in">
                <div class="medicine-icon-placeholder" style="overflow: hidden; position: relative;">
                    @if ($medicine->image_path)
                        <img src="{{ Storage::url($medicine->image_path) }}" alt="{{ $medicine->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        <div class="photo-card-overlay"></div>
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-6 9h9m-9 4.5h6"/>
                        </svg>
                    @endif
                    <span class="photo-card-badge tag" style="margin-bottom:0;">{{ $medicine->power ?: $medicine->strength ?: 'General use' }}</span>
                </div>
                <div class="photo-card-body">
                    <h3>{{ $medicine->name }}</h3>
                    <p style="margin-bottom:6px;"><strong>Group:</strong> {{ $medicine->medicine_group ?: 'N/A' }}</p>
                    <p style="margin-bottom:6px;"><strong>Amount:</strong> {{ $medicine->amount ?: 'N/A' }}</p>
                    <p style="margin-bottom:6px;">{{ $medicine->manufacturer }}</p>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                        <span class="price">BDT {{ number_format((float) $medicine->price, 2) }}</span>
                        @if ($medicine->stock_quantity > 10)
                            <span class="stock-badge in-stock">In stock</span>
                        @elseif ($medicine->stock_quantity > 0)
                            <span class="stock-badge low-stock">{{ $medicine->stock_quantity }} left</span>
                        @else
                            <span class="stock-badge out-of-stock">Out of stock</span>
                        @endif
                    </div>
                    <div class="pill-row">
                        <a class="ghost-button" href="{{ route('medicines.show', $medicine) }}">Details</a>
                        <form method="POST" action="{{ route('shop.cart.add', $medicine) }}">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button class="button" type="submit" @disabled($medicine->stock_quantity < 1)>Add</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div style="margin-top:24px;">{{ $medicines->links() }}</div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search');
        const dropdown = document.getElementById('public-med-dropdown');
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
                                searchInput.value = med.name;
                                dropdown.style.display = 'none';
                                searchInput.closest('form').submit();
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

        document.addEventListener('click', function(e) {
            if (!document.getElementById('public-med-search-wrapper').contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });
    });
</script>
@endsection
