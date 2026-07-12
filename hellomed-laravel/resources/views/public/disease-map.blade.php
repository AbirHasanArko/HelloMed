@extends('layouts.app')
@section('title', 'Disease Outbreak Map — Bangladesh')

@section('content')
<style>
    /* ── Disease Map Page ──────────────────────────────────────── */
    .dm-hero {
        padding: 36px 0 20px;
    }
    .dm-hero-inner {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }
    .dm-hero-title {
        font-size: clamp(1.6rem, 3vw, 2.2rem);
        font-weight: 800;
        background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.2;
        margin-bottom: 6px;
    }
    .dm-hero-sub {
        font-size: 0.93rem;
        color: var(--muted);
        max-width: 500px;
        line-height: 1.6;
    }
    .dm-disclaimer {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        color: var(--muted);
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 6px 12px;
        margin-top: 12px;
    }
    .dm-disclaimer svg { flex-shrink: 0; color: #f59e0b; }

    /* ── Disease Selector ─────────────────────────────────────── */
    .dm-selector {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin: 20px 0;
    }
    .dm-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 999px;
        border: 1.5px solid var(--border);
        font-size: 13px;
        font-weight: 600;
        background: var(--surface);
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        user-select: none;
    }
    .dm-pill:hover {
        border-color: var(--primary);
        color: var(--primary);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(13,148,136,0.15);
    }
    .dm-pill.active {
        background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
        color: white;
        border-color: transparent;
        box-shadow: 0 4px 14px rgba(13,148,136,0.35);
    }
    .dm-pill-emoji { font-size: 14px; line-height: 1; }

    /* ── Main Layout ───────────────────────────────────────────── */
    .dm-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 20px;
        align-items: start;
        margin-bottom: 40px;
    }
    @media (max-width: 900px) {
        .dm-layout { grid-template-columns: 1fr; }
    }

    /* ── Map Container ────────────────────────────────────────── */
    .dm-map-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
        position: relative;
        box-shadow: var(--shadow-md);
    }
    .dm-map-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        border-bottom: 1px solid var(--border-light);
        background: var(--surface-hover);
    }
    .dm-map-header-left {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
    }
    .dm-map-header-left svg { color: var(--primary); }
    .dm-map-source {
        font-size: 11px;
        color: var(--muted);
        font-weight: 400;
    }
    .dm-map-loading {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: var(--surface);
        z-index: 500;
        gap: 12px;
        transition: opacity 0.4s ease;
    }
    .dm-map-loading.hidden {
        opacity: 0;
        pointer-events: none;
    }
    .dm-spinner {
        width: 44px;
        height: 44px;
        border: 3px solid var(--border);
        border-top-color: var(--primary);
        border-radius: 50%;
        animation: dmSpin 0.8s linear infinite;
    }
    @keyframes dmSpin { to { transform: rotate(360deg); } }
    .dm-spinner-text {
        font-size: 13px;
        color: var(--muted);
        font-weight: 500;
    }
    #dm-map {
        height: 520px;
        width: 100%;
        background: var(--bg);
    }
    @media (max-width: 600px) { #dm-map { height: 360px; } }

    /* ── Legend ───────────────────────────────────────────────── */
    .dm-legend {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 12px 18px;
        border-top: 1px solid var(--border-light);
        flex-wrap: wrap;
        font-size: 11px;
        color: var(--muted);
        background: var(--surface-hover);
    }
    .dm-legend-label { font-weight: 600; margin-right: 6px; }
    .dm-legend-scale {
        display: flex;
        align-items: center;
        gap: 2px;
        flex: 1;
        min-width: 160px;
    }
    .dm-legend-dot {
        width: 18px;
        height: 12px;
        border-radius: 3px;
        flex: 1;
    }
    .dm-legend-ends {
        display: flex;
        justify-content: space-between;
        width: 100%;
        font-size: 10px;
        color: var(--muted);
        margin-top: 3px;
    }

    /* ── Sidebar ──────────────────────────────────────────────── */
    .dm-sidebar { display: flex; flex-direction: column; gap: 16px; }

    /* Stats summary */
    .dm-stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .dm-stat {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 14px 16px;
        transition: box-shadow 0.2s;
    }
    .dm-stat:hover { box-shadow: var(--shadow-md); }
    .dm-stat-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 6px;
    }
    .dm-stat-value {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--text);
        line-height: 1.1;
    }
    .dm-stat-sub {
        font-size: 11px;
        color: var(--muted);
        margin-top: 3px;
    }
    .dm-stat-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        margin-top: 4px;
    }
    .dm-stat-badge.critical { background: #fef2f2; color: #dc2626; }
    .dm-stat-badge.high     { background: #fff7ed; color: #ea580c; }
    .dm-stat-badge.moderate { background: #fefce8; color: #ca8a04; }
    .dm-stat-badge.low      { background: #f0fdf4; color: #16a34a; }
    .dm-stat-badge.minimal  { background: #eff6ff; color: #2563eb; }
    [data-theme="dark"] .dm-stat-badge.critical { background: #450a0a; color: #fca5a5; }
    [data-theme="dark"] .dm-stat-badge.high     { background: #431407; color: #fdba74; }
    [data-theme="dark"] .dm-stat-badge.moderate { background: #422006; color: #fde047; }
    [data-theme="dark"] .dm-stat-badge.low      { background: #052e16; color: #86efac; }
    [data-theme="dark"] .dm-stat-badge.minimal  { background: #172554; color: #93c5fd; }

    /* District rankings */
    .dm-rankings-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }
    .dm-rankings-header {
        padding: 12px 16px;
        border-bottom: 1px solid var(--border-light);
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 6px;
        background: var(--surface-hover);
    }
    .dm-rankings-header svg { color: var(--primary); }
    .dm-rankings-body { max-height: 340px; overflow-y: auto; }
    .dm-rank-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 14px;
        border-bottom: 1px solid var(--border-light);
        transition: background 0.15s;
    }
    .dm-rank-item:last-child { border-bottom: none; }
    .dm-rank-item:hover { background: var(--surface-hover); }
    .dm-rank-num {
        width: 20px;
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
        text-align: center;
        flex-shrink: 0;
    }
    .dm-rank-name { font-size: 12px; font-weight: 600; flex: 1; min-width: 0; color: var(--text); }
    .dm-rank-div  { font-size: 10px; color: var(--muted); }
    .dm-rank-bar-wrap { width: 60px; flex-shrink: 0; }
    .dm-rank-bar-track {
        height: 6px;
        background: var(--border);
        border-radius: 3px;
        overflow: hidden;
    }
    .dm-rank-bar-fill {
        height: 100%;
        border-radius: 3px;
        background: linear-gradient(90deg, var(--gradient-start), var(--gradient-end));
        transition: width 0.8s cubic-bezier(0.4,0,0.2,1);
    }
    .dm-rank-count {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-secondary);
        width: 56px;
        text-align: right;
        flex-shrink: 0;
    }

    /* Division breakdown */
    .dm-divisions-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }
    .dm-divisions-header {
        padding: 12px 16px;
        border-bottom: 1px solid var(--border-light);
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 6px;
        background: var(--surface-hover);
    }
    .dm-div-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-bottom: 1px solid var(--border-light);
    }
    .dm-div-item:last-child { border-bottom: none; }
    .dm-div-name { font-size: 12px; font-weight: 600; width: 90px; flex-shrink: 0; color: var(--text); }
    .dm-div-bar-wrap { flex: 1; }
    .dm-div-count { font-size: 11px; font-weight: 700; color: var(--muted); width: 52px; text-align: right; flex-shrink: 0; }

    /* Error state */
    .dm-error {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 48px 24px;
        text-align: center;
        gap: 12px;
        color: var(--muted);
        font-size: 14px;
    }
    .dm-error svg { width: 40px; height: 40px; opacity: 0.4; }
    .dm-error-title { font-size: 16px; font-weight: 700; color: var(--text); }

    /* Tooltip overrides */
    .leaflet-popup-content-wrapper {
        background: var(--surface) !important;
        color: var(--text) !important;
        border: 1px solid var(--border) !important;
        border-radius: 12px !important;
        box-shadow: var(--shadow-md) !important;
    }
    .leaflet-popup-tip { background: var(--surface) !important; }
    .dm-tooltip-name { font-size: 14px; font-weight: 700; margin-bottom: 6px; }
    .dm-tooltip-row { display: flex; justify-content: space-between; gap: 20px; font-size: 12px; }
    .dm-tooltip-label { color: var(--muted); }
    .dm-tooltip-val { font-weight: 700; }

    /* Pulse animation for critical districts */
    @keyframes dmPulse {
        0% { stroke-width: 2; stroke-opacity: 0.8; }
        50% { stroke-width: 4; stroke-opacity: 0.4; }
        100% { stroke-width: 2; stroke-opacity: 0.8; }
    }
    .dm-critical path { animation: dmPulse 2s ease-in-out infinite; }

    /* Skeleton loader for sidebar */
    .dm-skeleton {
        background: linear-gradient(90deg, var(--border) 25%, var(--border-light) 50%, var(--border) 75%);
        background-size: 200% 100%;
        animation: dmShimmer 1.5s infinite;
        border-radius: 8px;
    }
    @keyframes dmShimmer {
        0%   { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* Leaflet Dark Mode Overrides */
    [data-theme="dark"] .leaflet-control-zoom a {
        background-color: var(--surface) !important;
        color: var(--text) !important;
        border-color: var(--border) !important;
    }
    [data-theme="dark"] .leaflet-control-zoom a:hover {
        background-color: var(--surface-hover) !important;
    }
    [data-theme="dark"] .leaflet-control-zoom {
        border-color: var(--border) !important;
    }
    [data-theme="dark"] .leaflet-control-attribution {
        background-color: rgba(31, 41, 55, 0.8) !important;
        color: var(--muted) !important;
    }
    [data-theme="dark"] .leaflet-control-attribution a {
        color: var(--primary) !important;
    }

    /* Make the dark map tiles lighter */
    [data-theme="dark"] .leaflet-tile-pane {
        filter: brightness(2.0) contrast(0.8);
    }
</style>

{{-- Leaflet.js CSS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>

<div class="container">
    {{-- Hero --}}
    <div class="dm-hero">
        <div class="dm-hero-inner fade-in">
            <div>
                <h1 class="dm-hero-title">🗺️ Disease Outbreak Map</h1>
                <p class="dm-hero-sub">Real-time disease surveillance across Bangladesh's 64 districts. Data sourced from the WHO Global Health Observatory and modelled at district level by population density.</p>
            </div>
            <div style="text-align:right;">
                <div class="dm-disclaimer">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    District data uses WHO country totals distributed by population model
                </div>
            </div>
        </div>

        {{-- Disease Selector --}}
        <div class="dm-selector fade-in fade-in-delay-1" id="dm-selector">
            @foreach($diseases as $key => $disease)
            <button
                class="dm-pill {{ $loop->first ? 'active' : '' }}"
                data-disease="{{ $key }}"
                id="dm-pill-{{ $key }}"
                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
            >
                <span class="dm-pill-emoji">{{ $disease['icon'] }}</span>
                {{ $disease['label'] }}
            </button>
            @endforeach
        </div>
    </div>

    {{-- Main layout --}}
    <div class="dm-layout">

        {{-- Map Card --}}
        <div class="dm-map-card fade-in">
            <div class="dm-map-header">
                <div class="dm-map-header-left">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
                    Bangladesh Districts
                    <span class="dm-map-source" id="dm-source-text">Loading...</span>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <span style="font-size:11px;color:var(--muted);" id="dm-year-text"></span>
                    <span id="dm-disease-badge" style="font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;background:var(--accent);color:var(--primary)"></span>
                </div>
            </div>

            {{-- Loading overlay --}}
            <div class="dm-map-loading" id="dm-map-loading">
                <div class="dm-spinner"></div>
                <div class="dm-spinner-text">Loading disease data…</div>
            </div>

            <div id="dm-map"></div>

            {{-- Legend --}}
            <div class="dm-legend">
                <span class="dm-legend-label">Severity:</span>
                <div>
                    <div class="dm-legend-scale">
                        <div class="dm-legend-dot" style="background:#bfdbfe;"></div>
                        <div class="dm-legend-dot" style="background:#6ee7b7;"></div>
                        <div class="dm-legend-dot" style="background:#fde68a;"></div>
                        <div class="dm-legend-dot" style="background:#fed7aa;"></div>
                        <div class="dm-legend-dot" style="background:#fca5a5;"></div>
                        <div class="dm-legend-dot" style="background:#ef4444;"></div>
                    </div>
                    <div class="dm-legend-ends">
                        <span>Minimal</span>
                        <span>Critical</span>
                    </div>
                </div>
                <div style="margin-left:auto;font-size:11px;color:var(--muted);">Hover over a district for details</div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="dm-sidebar fade-in fade-in-delay-1">

            {{-- Stats Grid --}}
            <div class="dm-stats-grid" id="dm-stats">
                <div class="dm-stat">
                    <div class="dm-stat-label">Total Cases</div>
                    <div class="dm-stat-value dm-skeleton" style="height:28px;width:80px;">&nbsp;</div>
                    <div class="dm-stat-sub">Nationwide estimate</div>
                </div>
                <div class="dm-stat">
                    <div class="dm-stat-label">Most Affected</div>
                    <div class="dm-stat-value dm-skeleton" style="height:28px;width:90px;">&nbsp;</div>
                    <div class="dm-stat-sub">Highest case load</div>
                </div>
                <div class="dm-stat">
                    <div class="dm-stat-label">Districts</div>
                    <div class="dm-stat-value" style="color:var(--primary);">64</div>
                    <div class="dm-stat-sub">All districts tracked</div>
                </div>
                <div class="dm-stat">
                    <div class="dm-stat-label">Data Year</div>
                    <div class="dm-stat-value dm-skeleton" style="height:28px;width:50px;">&nbsp;</div>
                    <div class="dm-stat-sub">Latest WHO data</div>
                </div>
            </div>

            {{-- Top District Rankings --}}
            <div class="dm-rankings-card">
                <div class="dm-rankings-header">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    Top Affected Districts
                </div>
                <div class="dm-rankings-body" id="dm-rankings-body">
                    {{-- Skeleton --}}
                    @for($i = 0; $i < 8; $i++)
                    <div class="dm-rank-item">
                        <div class="dm-rank-num">{{ $i+1 }}</div>
                        <div style="flex:1;">
                            <div class="dm-skeleton" style="height:12px;width:80px;margin-bottom:4px;"></div>
                            <div class="dm-skeleton" style="height:8px;width:50px;"></div>
                        </div>
                        <div class="dm-rank-bar-wrap"><div class="dm-skeleton" style="height:6px;"></div></div>
                        <div class="dm-skeleton" style="height:12px;width:48px;border-radius:4px;"></div>
                    </div>
                    @endfor
                </div>
            </div>

            {{-- Division Breakdown --}}
            <div class="dm-divisions-card">
                <div class="dm-divisions-header">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M15 3v18"/></svg>
                    Cases by Division
                </div>
                <div id="dm-divisions-body">
                    {{-- Populated by JS --}}
                    @foreach(['Dhaka','Chittagong','Rajshahi','Khulna','Barisal','Sylhet','Rangpur','Mymensingh'] as $div)
                    <div class="dm-div-item">
                        <div class="dm-div-name">{{ $div }}</div>
                        <div class="dm-div-bar-wrap"><div class="dm-skeleton" style="height:6px;border-radius:3px;"></div></div>
                        <div class="dm-div-count dm-skeleton" style="height:12px;width:40px;border-radius:4px;"></div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Attribution card --}}
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:14px 16px;font-size:12px;color:var(--muted);line-height:1.6;">
                <div style="font-weight:700;color:var(--text);margin-bottom:6px;display:flex;align-items:center;gap:6px;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    Data Sources
                </div>
                <p style="margin:0 0 4px;">
                    Country-level data from <a href="https://www.who.int/data/gho" target="_blank" rel="noopener" style="color:var(--primary);font-weight:600;">WHO Global Health Observatory</a>.
                    District figures are modelled estimates based on population density, urbanisation, and epidemiological risk factors.
                </p>
                <p style="margin:0;font-size:11px;">
                    For official reports, visit <a href="https://www.iedcr.gov.bd" target="_blank" rel="noopener" style="color:var(--primary);">IEDCR Bangladesh</a>.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Leaflet.js --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

<script>
(function() {
    'use strict';

    /* ── State ──────────────────────────────────────────────── */
    let map, geojsonLayer, currentDisease = 'dengue';
    let districtDataMap = {};   // district name -> data object
    let maxCases = 1;
    let currentColor = '#ef4444';
    let geojsonReady = false;   // true once GeoJSON features are loaded
    let diseaseDataReady = false; // true once API data is loaded

    /* ── Severity color scale ───────────────────────────────── */
    function intensityToColor(intensity) {
        const steps = [
            { t: 0.00, s: '#bfdbfe' },
            { t: 0.10, s: '#86efac' },
            { t: 0.25, s: '#fde68a' },
            { t: 0.50, s: '#fed7aa' },
            { t: 0.75, s: '#fca5a5' },
            { t: 1.00, s: '#dc2626' },
        ];
        for (let i = 1; i < steps.length; i++) {
            if (intensity <= steps[i].t) {
                const prev = steps[i - 1];
                const curr = steps[i];
                const t = (intensity - prev.t) / (curr.t - prev.t);
                return interpolateHex(prev.s, curr.s, t);
            }
        }
        return '#dc2626';
    }

    function interpolateHex(a, b, t) {
        const ra = parseInt(a.slice(1,3),16), ga = parseInt(a.slice(3,5),16), ba2 = parseInt(a.slice(5,7),16);
        const rb = parseInt(b.slice(1,3),16), gb = parseInt(b.slice(3,5),16), bb2 = parseInt(b.slice(5,7),16);
        const r  = Math.round(ra + (rb-ra)*t).toString(16).padStart(2,'0');
        const g  = Math.round(ga + (gb-ga)*t).toString(16).padStart(2,'0');
        const bl = Math.round(ba2 + (bb2-ba2)*t).toString(16).padStart(2,'0');
        return `#${r}${g}${bl}`;
    }

    function severityLabel(intensity) {
        if (intensity >= 0.75) return 'critical';
        if (intensity >= 0.50) return 'high';
        if (intensity >= 0.25) return 'moderate';
        if (intensity >= 0.10) return 'low';
        return 'minimal';
    }

    function severityText(sev) {
        return { critical:'Critical', high:'High', moderate:'Moderate', low:'Low', minimal:'Minimal' }[sev] || sev;
    }

    /* ── Number formatting ──────────────────────────────────── */
    function fmt(n) {
        if (n >= 1000000) return (n/1000000).toFixed(1).replace(/\.0$/,'') + 'M';
        if (n >= 1000)    return (n/1000).toFixed(1).replace(/\.0$/,'') + 'k';
        return Number(n).toLocaleString();
    }

    /* ── Init Leaflet map ───────────────────────────────────── */
    function initMap() {
        map = L.map('dm-map', {
            center: [23.6850, 90.3563],
            zoom: 7,
            zoomControl: true,
            scrollWheelZoom: false,
            attributionControl: true,
        });

        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        addTileLayer(isDark);

        // Watch for theme changes
        const observer = new MutationObserver(function() {
            const dark = document.documentElement.getAttribute('data-theme') === 'dark';
            map.eachLayer(function(l) { if (l._url) map.removeLayer(l); });
            addTileLayer(dark);
            if (geojsonLayer) geojsonLayer.bringToFront();
            if (diseaseDataReady) applyDistrictColors(); // Update dot borders for dark mode
        });
        observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
    }

    function addTileLayer(isDark) {
        const base = isDark
            ? 'https://{s}.basemaps.cartocdn.com/dark_nolabels/{z}/{x}/{y}{r}.png'
            : 'https://{s}.basemaps.cartocdn.com/light_nolabels/{z}/{x}/{y}{r}.png';
        const labels = isDark
            ? 'https://{s}.basemaps.cartocdn.com/dark_only_labels/{z}/{x}/{y}{r}.png'
            : 'https://{s}.basemaps.cartocdn.com/light_only_labels/{z}/{x}/{y}{r}.png';

        L.tileLayer(base,   { maxZoom: 19, subdomains: 'abcd' }).addTo(map);
        L.tileLayer(labels, { maxZoom: 19, subdomains: 'abcd', pane: 'overlayPane' }).addTo(map);
    }

    /* ── Load GeoJSON districts ─────────────────────────────── */
    function loadGeoJSON() {
        fetch('/data/bangladesh-districts.json')
            .then(function(r) {
                if (!r.ok) throw new Error('GeoJSON HTTP ' + r.status);
                return r.json();
            })
            .then(function(geojson) {
                // Convert polygon bounding boxes to centroid points for dot map
                geojson.features.forEach(function(f) {
                    if (f.geometry.type === 'Polygon') {
                        let lats = 0, lngs = 0, count = 0;
                        const coords = f.geometry.coordinates[0];
                        for(let i = 0; i < coords.length - 1; i++) {
                            lngs += coords[i][0];
                            lats += coords[i][1];
                            count++;
                        }
                        f.geometry.type = 'Point';
                        f.geometry.coordinates = [lngs / count, lats / count];
                    }
                });

                if (geojsonLayer) map.removeLayer(geojsonLayer);

                geojsonLayer = L.geoJSON(geojson, {
                    pointToLayer: function(feature, latlng) {
                        return L.circleMarker(latlng, getMarkerStyle(feature));
                    },
                    onEachFeature: onEachFeature,
                }).addTo(map);

                geojsonReady = true;
                // If disease data already loaded, paint now
                if (diseaseDataReady) applyDistrictColors();
            })
            .catch(function(err) {
                console.error('GeoJSON load failed:', err);
                showMapError('Could not load district boundaries.');
            });
    }

    function getMarkerStyle(feature) {
        const name = feature.properties.district;
        const d = districtDataMap[name];
        
        const intensity = d ? d.intensity : 0;
        const minRadius = 6;
        const maxRadius = 40;
        const radius = minRadius + (intensity * (maxRadius - minRadius));
        
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const strokeColor = isDark ? '#000000' : '#ffffff';

        if (!d) {
            return {
                fillColor: '#9ca3af',
                radius: 4,
                weight: 1,
                opacity: 0.5,
                color: strokeColor,
                fillOpacity: 0.3
            };
        }

        return {
            fillColor: intensityToColor(intensity),
            radius: radius,
            weight: 1.5,
            opacity: 0.9,
            color: strokeColor,
            fillOpacity: 0.75,
        };
    }

    function onEachFeature(feature, layer) {
        layer.on({
            mouseover: function(e) {
                const l = e.target;
                const baseStyle = getMarkerStyle(feature);
                l.setStyle({ 
                    weight: 3, 
                    color: currentColor, 
                    fillOpacity: 0.95,
                    radius: baseStyle.radius + 3
                });
                l.bringToFront();
                showTooltip(feature, l);
            },
            mouseout: function(e) {
                const l = e.target;
                const baseStyle = getMarkerStyle(feature);
                l.setStyle(baseStyle);
                l.setRadius(baseStyle.radius);
            },
            click: function(e) {
                map.setView(e.target.getLatLng(), 9, { animate: true });
            }
        });
    }

    function showTooltip(feature, layer) {
        const name = feature.properties.district;
        const d = districtDataMap[name];
        if (!d) return;
        const sev = severityLabel(d.intensity);
        layer.bindPopup(`
            <div style="min-width:160px;padding:4px;">
                <div class="dm-tooltip-name">${name}</div>
                <div class="dm-tooltip-row"><span class="dm-tooltip-label">Division</span><span class="dm-tooltip-val">${feature.properties.division}</span></div>
                <div class="dm-tooltip-row"><span class="dm-tooltip-label">Cases</span><span class="dm-tooltip-val">${fmt(d.cases)}</span></div>
                <div class="dm-tooltip-row"><span class="dm-tooltip-label">Share</span><span class="dm-tooltip-val">${d.share}%</span></div>
                <div style="margin-top:8px;"><span class="dm-stat-badge ${sev}">${severityText(sev)}</span></div>
            </div>
        `, { closeButton: false, maxWidth: 220 }).openPopup();
    }

    function applyDistrictColors() {
        if (!geojsonLayer) return;
        geojsonLayer.eachLayer(function(layer) {
            if (layer.setRadius) {
                const style = getMarkerStyle(layer.feature);
                layer.setStyle(style);
                layer.setRadius(style.radius);
            }
        });
    }

    /* ── Fetch disease data ─────────────────────────────────── */
    function loadDisease(disease) {
        setLoading(true, 'Loading disease data…');
        diseaseDataReady = false;

        fetch(`/api/disease-outbreak?disease=${encodeURIComponent(disease)}`)
            .then(function(r) {
                if (!r.ok) throw new Error('API HTTP ' + r.status);
                return r.json();
            })
            .then(function(data) {
                if (data.error) throw new Error(data.error);

                districtDataMap = {};
                maxCases = 0;
                currentColor = data.color;

                data.districts.forEach(function(d) {
                    districtDataMap[d.district] = d;
                    if (d.cases > maxCases) maxCases = d.cases;
                });

                updateHeader(data);
                updateStats(data);
                updateRankings(data.districts.slice(0, 15));
                updateDivisions(data.districts);

                diseaseDataReady = true;
                // Paint only if GeoJSON is also ready
                if (geojsonReady) applyDistrictColors();

                setLoading(false);
            })
            .catch(function(err) {
                console.error('Disease API error:', err);
                showLoadingError('Could not load disease data. Please try again.');
            });
    }

    function setLoading(show, msg) {
        const el = document.getElementById('dm-map-loading');
        if (!el) return;
        if (show) {
            el.classList.remove('hidden');
            const txt = el.querySelector('.dm-spinner-text');
            if (txt && msg) txt.textContent = msg;
        } else {
            el.classList.add('hidden');
        }
    }

    function showLoadingError(msg) {
        const el = document.getElementById('dm-map-loading');
        if (!el) return;
        el.innerHTML = `
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--muted)"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div style="font-size:14px;font-weight:700;color:var(--text);">Data unavailable</div>
            <div style="font-size:12px;color:var(--muted);text-align:center;max-width:220px;">${msg}</div>
            <button onclick="window.location.reload()" style="margin-top:8px;padding:8px 18px;border-radius:999px;border:1px solid var(--primary);background:none;color:var(--primary);font-size:13px;font-weight:600;cursor:pointer;">Retry</button>
        `;
        el.classList.remove('hidden');
        el.style.flexDirection = 'column';
        el.style.gap = '10px';
    }

    function showMapError(msg) {
        console.warn(msg);
    }

    /* ── Update UI ──────────────────────────────────────────── */
    function updateHeader(data) {
        const src   = document.getElementById('dm-source-text');
        const yr    = document.getElementById('dm-year-text');
        const badge = document.getElementById('dm-disease-badge');
        if (src)   src.textContent  = '— ' + data.source;
        if (yr)    yr.textContent   = data.year;
        if (badge) badge.textContent = data.icon + ' ' + data.label;
    }

    function updateStats(data) {
        const top = data.districts[0] || {};
        document.getElementById('dm-stats').innerHTML = `
            <div class="dm-stat">
                <div class="dm-stat-label">Total Cases</div>
                <div class="dm-stat-value">${fmt(data.total)}</div>
                <div class="dm-stat-sub">Nationwide estimate</div>
            </div>
            <div class="dm-stat">
                <div class="dm-stat-label">Most Affected</div>
                <div class="dm-stat-value" style="font-size:1rem;">${top.district || '—'}</div>
                <div class="dm-stat-badge ${top.severity || ''}">${severityText(top.severity || '')}</div>
            </div>
            <div class="dm-stat">
                <div class="dm-stat-label">Districts</div>
                <div class="dm-stat-value" style="color:var(--primary);">64</div>
                <div class="dm-stat-sub">All districts tracked</div>
            </div>
            <div class="dm-stat">
                <div class="dm-stat-label">Data Year</div>
                <div class="dm-stat-value">${data.year}</div>
                <div class="dm-stat-sub">Latest WHO data</div>
            </div>
        `;
    }

    function updateRankings(districts) {
        const max = (districts[0] && districts[0].cases) ? districts[0].cases : 1;
        document.getElementById('dm-rankings-body').innerHTML = districts.map(function(d, i) {
            const pct = Math.round(d.cases / max * 100);
            return `
                <div class="dm-rank-item">
                    <div class="dm-rank-num">${i+1}</div>
                    <div style="flex:1;min-width:0;">
                        <div class="dm-rank-name">${d.district}</div>
                        <div class="dm-rank-div">${d.division}</div>
                    </div>
                    <div class="dm-rank-bar-wrap">
                        <div class="dm-rank-bar-track">
                            <div class="dm-rank-bar-fill" style="width:${pct}%;"></div>
                        </div>
                    </div>
                    <div class="dm-rank-count">${fmt(d.cases)}</div>
                </div>
            `;
        }).join('');
    }

    function updateDivisions(districts) {
        const divTotals = {};
        districts.forEach(function(d) {
            divTotals[d.division] = (divTotals[d.division] || 0) + d.cases;
        });
        const sorted = Object.entries(divTotals).sort(function(a, b) { return b[1] - a[1]; });
        const maxVal = sorted[0] ? sorted[0][1] : 1;
        document.getElementById('dm-divisions-body').innerHTML = sorted.map(function(e) {
            const div = e[0], cases = e[1];
            const pct = Math.round(cases / maxVal * 100);
            return `
                <div class="dm-div-item">
                    <div class="dm-div-name">${div}</div>
                    <div class="dm-div-bar-wrap">
                        <div class="dm-rank-bar-track">
                            <div class="dm-rank-bar-fill" style="width:${pct}%;"></div>
                        </div>
                    </div>
                    <div class="dm-div-count">${fmt(cases)}</div>
                </div>
            `;
        }).join('');
    }

    /* ── Disease selector ───────────────────────────────────── */
    document.getElementById('dm-selector').addEventListener('click', function(e) {
        const btn = e.target.closest('.dm-pill');
        if (!btn) return;
        const disease = btn.dataset.disease;
        if (disease === currentDisease) return;

        document.querySelectorAll('.dm-pill').forEach(function(p) {
            p.classList.remove('active');
            p.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('active');
        btn.setAttribute('aria-pressed', 'true');

        currentDisease = disease;
        loadDisease(disease);
    });

    /* ── Bootstrap ──────────────────────────────────────────── */
    document.addEventListener('DOMContentLoaded', function() {
        // Wait for Leaflet (window.L) to be available
        let attempts = 0;
        const checkLeaflet = setInterval(function() {
            if (typeof window.L !== 'undefined') {
                clearInterval(checkLeaflet);
                initMap();
                loadGeoJSON();
                loadDisease('dengue');
            } else {
                attempts++;
                if (attempts > 50) { // 5 seconds timeout
                    clearInterval(checkLeaflet);
                    showLoadingError('Could not load map library. Please check your network connection.');
                }
            }
        }, 100);
    });
})();
</script>
@endsection
