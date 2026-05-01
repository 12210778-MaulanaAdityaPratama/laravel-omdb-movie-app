@extends('layouts.app')

@section('content')
<div class="container">

    {{-- ─── SECTION HEADER ───────────────────────────────────────────── --}}
    <div class="section-header mb-4">
        <div>
            <h3 class="section-title">{{ __('messages.favorite_movies') }}</h3>
            @if($favorites && $favorites->count())
                <span class="result-count">{{ $favorites->count() }} titles</span>
            @endif
        </div>
        <a href="{{ url('/home') }}" class="back-btn">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            {{ __('messages.home') }}
        </a>
    </div>

    {{-- ─── SweetAlert: success session ─────────────────────────────── --}}
    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                timer: 2500,
                timerProgressBar: true,
                showConfirmButton: false
            });
        });
    </script>
    @endif

    {{-- ─── FAVORITES GRID / EMPTY STATE ────────────────────────────── --}}
    @if($favorites && $favorites->count())

        <div class="movie-grid">
            @foreach($favorites as $movie)
                <a href="{{ route('movie.show', $movie->imdb_id) }}" class="movie-card">

                    <div class="movie-card__poster-wrap">
                        @if($movie->poster && $movie->poster !== 'N/A')
                            <img
                                src="{{ $movie->poster }}"
                                class="movie-card__poster"
                                alt="{{ $movie->title }}"
                                loading="lazy"
                            >
                        @else
                            <div class="poster-placeholder">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <rect x="2" y="2" width="20" height="20" rx="2"/>
                                    <line x1="7" y1="2" x2="7" y2="22"/>
                                    <line x1="17" y1="2" x2="17" y2="22"/>
                                    <line x1="2" y1="12" x2="22" y2="12"/>
                                </svg>
                                <span>No Poster</span>
                            </div>
                        @endif

                        {{-- Heart badge --}}
                        <div class="fav-badge-icon">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                        </div>

                        <div class="movie-card__overlay"></div>
                    </div>

                    <div class="movie-card__body">
                        <div class="movie-card__title" title="{{ $movie->title }}">
                            {{ $movie->title }}
                        </div>
                        <div class="movie-card__year">{{ $movie->year ?? 'N/A' }}</div>

                        <form method="POST"
                              action="{{ route('favorites.destroy', $movie->id) }}"
                              onclick="event.stopPropagation()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-fav btn-fav--remove">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                    <path d="M10 11v6M14 11v6"/>
                                </svg>
                                {{ __('messages.unfavorite') }}
                            </button>
                        </form>
                    </div>

                </a>
            @endforeach
        </div>

    @else

        {{-- ─── EMPTY STATE ───────────────────────────────────────────── --}}
        <div class="empty-state">
            <div class="empty-state__icon-wrap">
                <div class="empty-state__icon">
                    <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </div>
                {{-- Decorative dots --}}
                <div class="empty-state__dot empty-state__dot--1"></div>
                <div class="empty-state__dot empty-state__dot--2"></div>
                <div class="empty-state__dot empty-state__dot--3"></div>
            </div>

            <h3 class="empty-state__title">{{ __('messages.no_favorites') ?? 'No Favorites Yet' }}</h3>
            <p class="empty-state__desc">
                {{ __('messages.no_favorites_desc') ?? 'Movies you love will appear here. Start exploring and add some!' }}
            </p>

            <a href="{{ url('/home') }}" class="empty-state__btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                {{ __('messages.browse_movies') ?? 'Browse Movies' }}
            </a>
        </div>

    @endif

</div>




@endsection