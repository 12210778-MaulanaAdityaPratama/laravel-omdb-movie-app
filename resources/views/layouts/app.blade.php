<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CineVault</title>

    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        /* ─── Design Tokens ──────────────────────────────────────── */
        :root {
            --bg:        #0b0c10;
            --surface:   #13141a;
            --surface2:  #1c1e27;
            --border:    rgba(255,255,255,0.07);
            --accent:    #e83a3a;
            --accent2:   #ff6b35;
            --gold:      #f0c040;
            --text:      #f0eff4;
            --muted:     #7a7d8f;
            --nav-h:     68px;

            --font-display: 'Bebas Neue', sans-serif;
            --font-body:    'DM Sans', sans-serif;

            --ease-out-expo: cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* ─── Reset & Base ───────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-body);
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        a { text-decoration: none; color: inherit; }

        /* ─── Animated background texture ───────────────────────── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 50% at 20% -10%, rgba(232, 58, 58, 0.12) 0%, transparent 60%),
                radial-gradient(ellipse 60% 40% at 80% 110%, rgba(255, 107, 53, 0.08) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        /* Noise grain */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.035'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
            opacity: 0.6;
        }

        /* ─── Navbar ─────────────────────────────────────────────── */
        #app { position: relative; z-index: 1; display: flex; flex-direction: column; min-height: 100vh; }

        .navbar {
            height: var(--nav-h);
            background: rgba(11, 12, 16, 0.85) !important;
            backdrop-filter: blur(20px) saturate(1.4);
            -webkit-backdrop-filter: blur(20px) saturate(1.4);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 0 !important;
            box-shadow: 0 1px 40px rgba(0,0,0,0.5);
        }
        .empty-state {
    text-align: center;
    padding: 5rem 2rem;
    color: var(--muted);
}

.empty-state-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    filter: grayscale(1);
    opacity: 0.4;
}

.empty-state h3 {
    font-family: var(--font-display);
    font-size: 1.8rem;
    color: rgba(255,255,255,0.5);
    letter-spacing: 0.05em;
    margin-bottom: 0.5rem;
}

/* Section header */
.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 0.75rem;
}

.section-title {
    font-family: var(--font-display);
    font-size: 1.6rem;
    letter-spacing: 0.04em;
    color: var(--text);
    font-weight: 400;
    display: inline;
    margin-right: 0.5rem;
}

.result-count {
    font-size: 0.75rem;
    color: var(--muted);
    background: var(--surface2);
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    border: 1px solid var(--border);
    vertical-align: middle;
}

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.8rem;
    color: var(--muted) !important;
    padding: 0.4rem 0.85rem;
    border-radius: 50px;
    border: 1px solid var(--border);
    background: var(--surface);
    transition: color 0.2s, border-color 0.2s;
    text-decoration: none !important;
}

.back-btn:hover {
    color: var(--text) !important;
    border-color: rgba(255,255,255,0.15);
}

/* Movie grid — sama seperti home.blade */
.movie-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 1.2rem;
}

.movie-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
    transition: transform 0.25s var(--ease-out-expo), box-shadow 0.25s, border-color 0.25s;
    position: relative;
    text-decoration: none !important;
    color: var(--text) !important;
    display: block;
}

.movie-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.6);
    border-color: rgba(232,58,58,0.35);
}

.movie-card__poster-wrap {
    position: relative;
    aspect-ratio: 2/3;
    overflow: hidden;
    background: var(--surface2);
}

.movie-card__poster {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s var(--ease-out-expo);
    display: block;
}

.movie-card:hover .movie-card__poster { transform: scale(1.06); }

.movie-card__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(11,12,16,0.95) 0%, rgba(11,12,16,0) 55%);
    opacity: 0;
    transition: opacity 0.3s;
}

.movie-card:hover .movie-card__overlay { opacity: 1; }

/* Heart badge on poster */
.fav-badge-icon {
    position: absolute;
    top: 0.6rem;
    right: 0.6rem;
    background: rgba(232,58,58,0.85);
    color: #fff;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.4);
}

.movie-card__body {
    padding: 0.75rem 0.85rem 0.85rem;
}

.movie-card__title {
    font-size: 0.83rem;
    font-weight: 500;
    line-height: 1.35;
    margin-bottom: 0.2rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.movie-card__year {
    font-size: 0.72rem;
    color: var(--muted);
    margin-bottom: 0.65rem;
}

.btn-fav {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.72rem;
    font-weight: 500;
    padding: 0.35rem 0.75rem;
    border-radius: 50px;
    border: none;
    cursor: pointer;
    font-family: var(--font-body);
    transition: opacity 0.2s, transform 0.15s;
    width: 100%;
    justify-content: center;
}

.btn-fav:hover { opacity: 0.85; transform: scale(0.97); }

.btn-fav--remove {
    background: rgba(232,58,58,0.12);
    color: var(--accent);
    border: 1px solid rgba(232,58,58,0.25);
}

/* Poster placeholder */
.poster-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: var(--surface2);
    color: var(--muted);
    font-size: 0.7rem;
    gap: 0.4rem;
    opacity: 0.5;
}

/* ─── Empty State ───────────────────────────────────────────────────── */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 5rem 2rem;
    text-align: center;
    animation: fade-up 0.5s var(--ease-out-expo) both;
}

.empty-state__icon-wrap {
    position: relative;
    width: 110px;
    height: 110px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 2rem;
}

/* Outer ring */
.empty-state__icon-wrap::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 1px dashed rgba(232,58,58,0.2);
    animation: spin-slow 12s linear infinite;
}

/* Inner ring */
.empty-state__icon-wrap::after {
    content: '';
    position: absolute;
    inset: 16px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(232,58,58,0.08) 0%, transparent 70%);
}

.empty-state__icon {
    color: var(--accent);
    opacity: 0.3;
    position: relative;
    z-index: 1;
}

/* Decorative floating dots */
.empty-state__dot {
    position: absolute;
    border-radius: 50%;
    background: var(--accent);
    opacity: 0.5;
}

.empty-state__dot--1 {
    width: 5px; height: 5px;
    top: 8px; right: 22px;
    animation: float 3s ease-in-out infinite;
}

.empty-state__dot--2 {
    width: 3px; height: 3px;
    bottom: 14px; left: 18px;
    animation: float 3.8s ease-in-out infinite reverse;
}

.empty-state__dot--3 {
    width: 4px; height: 4px;
    top: 30px; left: 6px;
    animation: float 2.5s ease-in-out infinite 0.5s;
}

@keyframes spin-slow { to { transform: rotate(360deg); } }

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-6px); }
}

.empty-state__title {
    font-family: var(--font-display);
    font-size: 2rem;
    letter-spacing: 0.05em;
    color: rgba(240,239,244,0.4);
    margin-bottom: 0.6rem;
    font-weight: 400;
}

.empty-state__desc {
    font-size: 0.875rem;
    color: var(--muted);
    max-width: 320px;
    line-height: 1.65;
    margin-bottom: 2rem;
}

.empty-state__btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.65rem 1.6rem;
    background: var(--accent);
    color: #fff !important;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 500;
    text-decoration: none !important;
    transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
    box-shadow: 0 6px 20px rgba(232,58,58,0.35);
}

.empty-state__btn:hover {
    opacity: 0.88;
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(232,58,58,0.45);
}
/* Blurred background */
.detail-bg {
    position: fixed;
    inset: 0;
    background-size: cover;
    background-position: center top;
    filter: blur(60px) saturate(0.5);
    opacity: 0.12;
    z-index: 0;
    pointer-events: none;
    transform: scale(1.1);
}

.detail-container {
    position: relative;
    z-index: 1;
    padding-top: 2rem;
    padding-bottom: 4rem;
}

/* Back button */
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.8rem;
    color: var(--muted) !important;
    padding: 0.4rem 0.85rem;
    border-radius: 50px;
    border: 1px solid var(--border);
    background: var(--surface);
    transition: color 0.2s, border-color 0.2s;
    text-decoration: none !important;
}

.back-btn:hover {
    color: var(--text) !important;
    border-color: rgba(255,255,255,0.15);
}

/* Layout */
.detail-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 3rem;
    align-items: start;
    animation: fade-up 0.5s var(--ease-out-expo) both;
}

@media (max-width: 768px) {
    .detail-layout {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
}

/* Poster */
.detail-poster-wrap {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 30px 70px rgba(0,0,0,0.7);
    background: var(--surface2);
    aspect-ratio: 2/3;
}

.detail-poster {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.detail-poster-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--muted);
    gap: 0.6rem;
    font-size: 0.75rem;
    opacity: 0.4;
}

/* IMDb rating badge on poster */
.rating-badge {
    position: absolute;
    bottom: 0.75rem;
    left: 0.75rem;
    background: rgba(11,12,16,0.85);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(240,192,64,0.3);
    color: var(--gold);
    font-size: 0.85rem;
    font-weight: 700;
    padding: 0.3rem 0.65rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 0.35rem;
    letter-spacing: 0.02em;
}

/* Tags row */
.detail-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
}

.tag {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.2rem 0.65rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.tag--type   { background: rgba(232,58,58,0.12); color: var(--accent); border: 1px solid rgba(232,58,58,0.25); }
.tag--year   { background: var(--surface2); color: var(--muted); border: 1px solid var(--border); }
.tag--runtime{ background: var(--surface2); color: var(--muted); border: 1px solid var(--border); }
.tag--rated  { background: rgba(240,192,64,0.1); color: var(--gold); border: 1px solid rgba(240,192,64,0.2); }

/* Title */
.detail-title {
    font-family: var(--font-display);
    font-size: clamp(2rem, 4vw, 3rem);
    letter-spacing: 0.03em;
    line-height: 1.1;
    margin-bottom: 0.75rem;
    font-weight: 400;
}

/* Genre pills */
.genre-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
}

.genre-pill {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 50px;
    font-size: 0.72rem;
    color: var(--muted);
    transition: color 0.2s, border-color 0.2s;
}

.genre-pill:hover {
    color: var(--text);
    border-color: rgba(255,255,255,0.15);
}

/* Plot */
.detail-plot {
    font-size: 0.9rem;
    color: rgba(240,239,244,0.75);
    line-height: 1.75;
    margin-bottom: 1.5rem;
    max-width: 580px;
}

/* ─── Favorite buttons ───────────────────────────────────────────────── */
.fav-action { display: flex; }

.btn-detail-fav {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.65rem 1.6rem;
    border-radius: 50px;
    font-family: var(--font-body);
    font-size: 0.88rem;
    font-weight: 500;
    border: none;
    cursor: pointer;
    transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
}

.btn-detail-fav:hover { opacity: 0.88; transform: translateY(-2px); }

.btn-detail-fav--add {
    background: var(--accent);
    color: #fff;
    box-shadow: 0 6px 20px rgba(232,58,58,0.35);
}

.btn-detail-fav--add:hover {
    box-shadow: 0 10px 28px rgba(232,58,58,0.45);
}

.btn-detail-fav--remove {
    background: rgba(232,58,58,0.1);
    color: var(--accent);
    border: 1px solid rgba(232,58,58,0.3);
    box-shadow: none;
}

.btn-detail-fav--remove:hover {
    background: rgba(232,58,58,0.18);
}

/* ─── Meta table ─────────────────────────────────────────────────────── */
.meta-table {
    display: flex;
    flex-direction: column;
    gap: 0;
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    background: var(--surface);
}

.meta-row {
    display: grid;
    grid-template-columns: 110px 1fr;
    align-items: baseline;
    padding: 0.65rem 1rem;
    border-bottom: 1px solid var(--border);
    gap: 1rem;
    transition: background 0.15s;
}

.meta-row:last-child { border-bottom: none; }
.meta-row:hover { background: var(--surface2); }

.meta-label {
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    white-space: nowrap;
}

.meta-value {
    font-size: 0.85rem;
    color: var(--text);
    line-height: 1.5;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.imdb-rating {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-weight: 700;
    color: var(--gold);
}

.imdb-votes {
    font-size: 0.75rem;
    color: var(--muted);
}

/* Other ratings pills */
.other-ratings {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
}

.other-rating-pill {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0.5rem 1rem;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    min-width: 110px;
    transition: border-color 0.2s;
}

.other-rating-pill:hover { border-color: rgba(255,255,255,0.12); }

.other-rating-source {
    font-size: 0.65rem;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 0.2rem;
    text-align: center;
}

.search-form {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    transition: border-color 0.25s, box-shadow 0.25s;
}

.search-form:focus-within {
    border-color: rgba(232,58,58,0.35);
    box-shadow: 0 0 0 4px rgba(232,58,58,0.07);
}

/* Main search bar */
.search-main {
    display: flex;
    gap: 0.6rem;
    align-items: center;
}

.search-input-wrap {
    flex: 1;
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 0.9rem;
    color: var(--muted);
    display: flex;
    pointer-events: none;
    transition: color 0.2s;
}

.search-input-wrap:focus-within .search-icon {
    color: var(--accent);
}

.search-input {
    width: 100%;
    background: var(--bg);
    border: 1px solid var(--border);
    color: var(--text);
    border-radius: 12px;
    padding: 0.72rem 2.5rem 0.72rem 2.6rem;
    font-family: var(--font-body);
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.search-input::placeholder { color: var(--muted); }

.search-input:focus {
    border-color: rgba(232,58,58,0.4);
    box-shadow: 0 0 0 3px rgba(232,58,58,0.1);
}

/* Clear button */
.search-clear {
    position: absolute;
    right: 0.75rem;
    color: var(--muted);
    display: flex;
    align-items: center;
    padding: 0.2rem;
    border-radius: 50%;
    transition: color 0.2s, background 0.2s;
}

.search-clear:hover {
    color: var(--text);
    background: var(--surface2);
}

/* Submit button */
.search-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.72rem 1.4rem;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-family: var(--font-body);
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
    box-shadow: 0 4px 18px rgba(232,58,58,0.35);
    letter-spacing: 0.01em;
}

.search-btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(232,58,58,0.45);
}

.search-btn:active {
    transform: scale(0.97);
    box-shadow: 0 2px 10px rgba(232,58,58,0.3);
}

/* ─── Filter row ──────────────────────────────────────────────────────── */
.filter-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.6rem;
    padding: 0 0.2rem;
}

.filter-label {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.07em;
    white-space: nowrap;
}

.filter-divider {
    width: 1px;
    height: 16px;
    background: var(--border);
    flex-shrink: 0;
}

/* Year input */
.filter-field {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 50px;
    padding: 0.28rem 0.75rem;
    color: var(--muted);
    transition: border-color 0.2s;
}

.filter-field:focus-within {
    border-color: rgba(232,58,58,0.4);
    color: var(--accent);
}

.filter-input {
    background: transparent;
    border: none;
    color: var(--text);
    font-family: var(--font-body);
    font-size: 0.78rem;
    width: 54px;
    outline: none;
}

.filter-input::placeholder { color: var(--muted); }

/* Filter chip group */
.filter-chips {
    display: flex;
    gap: 0.3rem;
    flex-wrap: wrap;
}

/* Radio chip — visually looks like a toggle button */
.filter-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.28rem 0.75rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--muted);
    background: var(--bg);
    border: 1px solid var(--border);
    cursor: pointer;
    transition: color 0.18s, background 0.18s, border-color 0.18s, box-shadow 0.18s;
    user-select: none;
    white-space: nowrap;
}

/* Hide the actual radio input */
.filter-chip input[type="radio"] {
    display: none;
}

.filter-chip:hover {
    color: var(--text);
    border-color: rgba(255,255,255,0.15);
}
.login-wrapper {
    min-height: calc(100vh - 68px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
    position: relative;
    overflow: hidden;
}

/* Decorative background orbs */
.orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 0;
    filter: blur(80px);
}

.orb--1 {
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(232,58,58,0.12) 0%, transparent 70%);
    top: -100px; left: -100px;
    animation: orb-drift 8s ease-in-out infinite alternate;
}

.orb--2 {
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(255,107,53,0.08) 0%, transparent 70%);
    bottom: -80px; right: -80px;
    animation: orb-drift 10s ease-in-out infinite alternate-reverse;
}

.orb--3 {
    width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(232,58,58,0.06) 0%, transparent 70%);
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
}

@keyframes orb-drift {
    from { transform: translate(0, 0); }
    to   { transform: translate(30px, 20px); }
}

/* ─── Card ────────────────────────────────────────────────────────────── */
.login-card {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 420px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 22px;
    padding: 2.5rem 2rem;
    box-shadow: 0 30px 80px rgba(0,0,0,0.5);
    animation: fade-up 0.5s var(--ease-out-expo) both;
}

/* ─── Logo ────────────────────────────────────────────────────────────── */
.login-logo {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    margin-bottom: 1.75rem;
}

.login-logo__icon {
    width: 44px; height: 44px;
    background: rgba(232,58,58,0.12);
    border: 1px solid rgba(232,58,58,0.25);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--accent);
    flex-shrink: 0;
}

.login-logo__text {
    font-family: var(--font-display);
    font-size: 1.6rem;
    letter-spacing: 0.05em;
    color: var(--text);
    line-height: 1;
}

.login-logo__text span {
    color: var(--accent);
}

/* ─── Heading ─────────────────────────────────────────────────────────── */
.login-heading {
    font-family: var(--font-display);
    font-size: 1.9rem;
    letter-spacing: 0.03em;
    font-weight: 400;
    color: var(--text);
    margin-bottom: 0.35rem;
}

.login-subheading {
    font-size: 0.83rem;
    color: var(--muted);
    margin-bottom: 2rem;
    line-height: 1.5;
}

/* ─── Form ────────────────────────────────────────────────────────────── */
.login-form {
    display: flex;
    flex-direction: column;
    gap: 1.1rem;
}

.field-group {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.field-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

/* Input wrap */
.field-wrap {
    position: relative;
    display: flex;
    align-items: center;
}

.field-icon {
    position: absolute;
    left: 0.9rem;
    color: var(--muted);
    display: flex;
    pointer-events: none;
    transition: color 0.2s;
}

.field-wrap:focus-within .field-icon {
    color: var(--accent);
}

.field-input {
    width: 100%;
    background: var(--bg);
    border: 1px solid var(--border);
    color: var(--text);
    border-radius: 12px;
    padding: 0.75rem 2.8rem 0.75rem 2.6rem;
    font-family: var(--font-body);
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.field-input::placeholder { color: #3d3f50; }

.field-input:focus {
    border-color: rgba(232,58,58,0.45);
    box-shadow: 0 0 0 3px rgba(232,58,58,0.1);
}

.field-wrap.has-error .field-input {
    border-color: rgba(232,58,58,0.6);
    box-shadow: 0 0 0 3px rgba(232,58,58,0.1);
}

/* Eye toggle */
.field-eye {
    position: absolute;
    right: 0.85rem;
    background: transparent;
    border: none;
    color: var(--muted);
    display: flex;
    align-items: center;
    cursor: pointer;
    padding: 0.2rem;
    border-radius: 6px;
    transition: color 0.2s;
}

.field-eye:hover { color: var(--text); }

/* Error message */
.field-error {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.75rem;
    color: var(--accent);
    padding-left: 0.1rem;
}

/* ─── Submit button ───────────────────────────────────────────────────── */
.login-btn {
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    width: 100%;
    padding: 0.85rem 1.5rem;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-family: var(--font-body);
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    letter-spacing: 0.02em;
    transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
    box-shadow: 0 6px 24px rgba(232,58,58,0.38);
    position: relative;
    overflow: hidden;
}

/* Shimmer effect on hover */
.login-btn::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(105deg, transparent 40%, rgba(255,255,255,0.12) 50%, transparent 60%);
    transform: translateX(-100%);
    transition: transform 0.5s;
}

.login-btn:hover::after { transform: translateX(100%); }

.login-btn:hover {
    opacity: 0.92;
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(232,58,58,0.45);
}

.login-btn:active {
    transform: scale(0.98);
    box-shadow: 0 4px 12px rgba(232,58,58,0.3);
}

.login-btn__icon {
    display: flex;
    transition: transform 0.2s;
}

.login-btn:hover .login-btn__icon {
    transform: translateX(3px);
}

/* ─── Responsive ──────────────────────────────────────────────────────── */
@media (max-width: 480px) {
    .login-card { padding: 1.75rem 1.25rem; }
    .login-heading { font-size: 1.6rem; }
}

/* Active / selected chip */
.filter-chip.active,
.filter-chip:has(input:checked) {
    background: rgba(232,58,58,0.12);
    color: var(--accent);
    border-color: rgba(232,58,58,0.3);
    box-shadow: 0 0 0 2px rgba(232,58,58,0.08);
}

/* ─── Responsive ──────────────────────────────────────────────────────── */
@media (max-width: 640px) {
    .search-btn span { display: none; }
    .search-btn { padding: 0.72rem 1rem; }
    .filter-divider { display: none; }
    .filter-row { gap: 0.4rem; }
}

.other-rating-value {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--text);
}

.empty-state p {
    font-size: 0.875rem;
    margin-bottom: 1.5rem;
}

.empty-state-btn {
    display: inline-block;
    padding: 0.5rem 1.5rem;
    background: var(--accent);
    color: #fff;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 500;
    transition: opacity 0.2s;
}

.empty-state-btn:hover { opacity: 0.8; color: #fff; }

        .navbar .container {
            height: 100%;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Logo */
        .navbar-brand {
            font-family: var(--font-display);
            font-size: 1.85rem;
            letter-spacing: 0.04em;
            color: var(--text) !important;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            line-height: 1;
            padding: 0 !important;
            margin-right: 2rem !important;
            transition: opacity 0.2s;
        }

        .navbar-brand:hover { opacity: 0.85; }

        .brand-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent);
            display: inline-block;
            position: relative;
            top: -4px;
            box-shadow: 0 0 12px var(--accent);
            animation: pulse-dot 2.5s ease-in-out infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; box-shadow: 0 0 12px var(--accent); }
            50%       { opacity: 0.5; box-shadow: 0 0 4px var(--accent); }
        }

        /* Nav links */
        .nav-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.42rem 0.9rem;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--muted);
            letter-spacing: 0.01em;
            transition: color 0.2s, background 0.2s;
            white-space: nowrap;
        }

        .nav-pill:hover, .nav-pill.active {
            color: var(--text);
            background: var(--surface2);
        }

        .nav-pill svg {
            flex-shrink: 0;
            opacity: 0.7;
        }

        .nav-pill:hover svg, .nav-pill.active svg { opacity: 1; }

        /* Fav badge */
        .fav-badge {
            background: var(--accent);
            color: #fff;
            font-size: 0.6rem;
            font-weight: 700;
            padding: 0.1rem 0.4rem;
            border-radius: 50px;
            line-height: 1.4;
        }

        /* Language switcher */
        .lang-switcher {
            display: flex;
            align-items: center;
            gap: 0.15rem;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: 0.18rem;
            margin-left: auto;
        }

        .lang-btn {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            padding: 0.3rem 0.65rem;
            border-radius: 50px;
            color: var(--muted);
            transition: all 0.2s;
            text-transform: uppercase;
        }

        .lang-btn:hover { color: var(--text); }

        .lang-btn.active {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 2px 8px rgba(232,58,58,0.4);
        }

        /* Divider */
        .nav-vr {
            width: 1px;
            height: 22px;
            background: var(--border);
            margin: 0 0.5rem;
            flex-shrink: 0;
        }

        /* User dropdown */
        .user-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.75rem 0.35rem 0.35rem;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 50px;
            font-size: 0.82rem;
            color: var(--text) !important;
            transition: border-color 0.2s, background 0.2s;
        }

        .user-btn:hover {
            border-color: rgba(255,255,255,0.15);
            background: var(--surface);
        }

        .user-avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        /* Dropdown menu */
        .dropdown-menu {
            background: var(--surface) !important;
            border: 1px solid var(--border) !important;
            border-radius: 14px !important;
            box-shadow: 0 20px 60px rgba(0,0,0,0.6) !important;
            padding: 0.4rem !important;
            margin-top: 0.6rem !important;
            min-width: 160px;
        }

        .dropdown-item {
            color: var(--muted) !important;
            border-radius: 9px !important;
            padding: 0.5rem 0.85rem !important;
            font-size: 0.82rem !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.15s, color 0.15s !important;
        }

        .dropdown-item:hover {
            background: var(--surface2) !important;
            color: var(--text) !important;
        }

        .dropdown-item.logout {
            color: rgba(232,58,58,0.8) !important;
        }

        .dropdown-item.logout:hover {
            background: rgba(232,58,58,0.1) !important;
            color: var(--accent) !important;
        }

        /* Login link */
        .login-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.42rem 1rem;
            background: var(--accent);
            color: #fff !important;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 500;
            transition: opacity 0.2s, transform 0.15s;
            box-shadow: 0 4px 16px rgba(232,58,58,0.35);
        }

        .login-pill:hover { opacity: 0.88; transform: translateY(-1px); }

        /* ─── Mobile toggle ───────────────────────────────────────── */
        .navbar-toggler {
            border: 1px solid var(--border) !important;
            border-radius: 10px !important;
            padding: 0.4rem 0.6rem !important;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(240,239,244,0.75)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
        }

        /* ─── Main content ────────────────────────────────────────── */
        main.py-4 {
            flex: 1;
            padding-top: 2.5rem !important;
            padding-bottom: 3rem !important;
        }

        /* Page heading */
        main > h1.text-center {
            font-family: var(--font-display);
            font-size: clamp(2.2rem, 5vw, 3.5rem);
            letter-spacing: 0.06em;
            background: linear-gradient(135deg, var(--text) 0%, var(--muted) 120%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 2rem !important;
            animation: fade-up 0.6s var(--ease-out-expo) both;
        }

        @keyframes fade-up {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── Scrollbar ───────────────────────────────────────────── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--surface2); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #2a2c38; }

        /* ─── Sweetalert2 theme overrides ─────────────────────────── */
        .swal2-popup {
            background: var(--surface) !important;
            color: var(--text) !important;
            border: 1px solid var(--border) !important;
            border-radius: 20px !important;
            font-family: var(--font-body) !important;
        }

        .swal2-title { color: var(--text) !important; }
        .swal2-html-container { color: var(--muted) !important; }

        .swal2-confirm {
            background: var(--accent) !important;
            border-radius: 50px !important;
        }

        .swal2-cancel {
            background: var(--surface2) !important;
            border-radius: 50px !important;
            color: var(--muted) !important;
        }

        /* ─── General cards (for child views) ────────────────────── */
        .card {
            background: var(--surface) !important;
            border: 1px solid var(--border) !important;
            border-radius: 16px !important;
            color: var(--text) !important;
        }

        .card-header {
            background: var(--surface2) !important;
            border-bottom: 1px solid var(--border) !important;
            border-radius: 16px 16px 0 0 !important;
        }

        /* ─── Responsive collapse ─────────────────────────────────── */
        @media (max-width: 767px) {
            .navbar-collapse {
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: 16px;
                margin-top: 0.6rem;
                padding: 1rem;
            }

            .lang-switcher { margin-left: 0; }

            .nav-vr { display: none; }
        }
    </style>
</head>
<body>
<div id="app">

    {{-- ─── NAVBAR ───────────────────────────────────────────────────── --}}
    <nav class="navbar navbar-expand-md">
        <div class="container">

            {{-- Logo --}}
            <a class="navbar-brand" href="{{ url('/home') }}">
                CINE<span style="color:var(--accent)">VAULT</span><span class="brand-dot"></span>
            </a>

            {{-- Mobile toggle --}}
            <button class="navbar-toggler" type="button"
                    data-toggle="collapse"
                    data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent"
                    aria-expanded="false">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">

                {{-- Left nav links --}}
                <div class="d-flex align-items-center" style="gap:0.2rem">
                    <a class="nav-pill {{ request()->is('home*') ? 'active' : '' }}"
                       href="{{ url('/home') }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        {{ __('messages.home') }}
                    </a>
                    <a class="nav-pill {{ request()->is('favorites*') ? 'active' : '' }}"
                       href="{{ url('/favorites') }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        {{ __('messages.favorite_movies') }}
                    </a>
                </div>

                {{-- Right side --}}
                <div class="d-flex align-items-center ml-auto" style="gap:0.5rem">

                    {{-- Language switcher --}}
                    <div class="lang-switcher">
                        <a href="{{ route('lang.switch', 'en') }}"
                           class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                        <a href="{{ route('lang.switch', 'id') }}"
                           class="lang-btn {{ app()->getLocale() === 'id' ? 'active' : '' }}">ID</a>
                    </div>

                    <div class="nav-vr"></div>

                    {{-- Auth --}}
                    @guest
                        <a class="login-pill" href="{{ route('login') }}">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                            {{ __('messages.login') }}
                        </a>
                    @else
                        <div class="dropdown">
                            <a class="user-btn dropdown-toggle" href="#"
                               id="navbarDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="user-avatar">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-right"
                                 aria-labelledby="navbarDropdown">
                                <a class="dropdown-item logout" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    {{ __('messages.logout') }}
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}"
                                      method="POST" style="display:none">@csrf</form>
                            </div>
                        </div>
                    @endguest

                </div>
            </div>
        </div>
    </nav>

    {{-- ─── MAIN CONTENT ──────────────────────────────────────────────── --}}
    <main class="py-4">
        <h1 class="text-center mb-4">{{ __('messages.welcome') }}</h1>
        @yield('content')
    </main>

</div>
</body>
</html>