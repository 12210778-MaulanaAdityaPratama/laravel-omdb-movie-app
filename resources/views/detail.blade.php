@extends('layouts.app')

@section('content')

{{-- ─── BLURRED HERO BACKGROUND ──────────────────────────────────────── --}}
@if($movie['Poster'] !== 'N/A')
<div class="detail-bg" style="background-image: url('{{ $movie['Poster'] }}')"></div>
@endif

<div class="container detail-container">

    {{-- ─── BACK BUTTON ───────────────────────────────────────────────── --}}
    <a href="{{ url('/home') }}" class="back-btn mb-4 d-inline-flex">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        {{ __('messages.home') }}
    </a>

    <div class="detail-layout">

        {{-- ─── POSTER ─────────────────────────────────────────────────── --}}
        <div class="detail-poster-col">
            <div class="detail-poster-wrap">
                @if($movie['Poster'] !== 'N/A')
                    <img
                        src="{{ $movie['Poster'] }}"
                        class="detail-poster"
                        alt="{{ $movie['Title'] }}"
                        loading="lazy"
                    >
                @else
                    <div class="detail-poster-placeholder">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                            <rect x="2" y="2" width="20" height="20" rx="2"/>
                            <line x1="7" y1="2" x2="7" y2="22"/>
                            <line x1="17" y1="2" x2="17" y2="22"/>
                            <line x1="2" y1="12" x2="22" y2="12"/>
                        </svg>
                        <span>No Poster</span>
                    </div>
                @endif

                {{-- IMDb Rating Badge --}}
                @if(isset($movie['imdbRating']) && $movie['imdbRating'] !== 'N/A')
                <div class="rating-badge">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="#f0c040" stroke="none">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                    {{ $movie['imdbRating'] }}
                </div>
                @endif
            </div>
        </div>

        {{-- ─── INFO ───────────────────────────────────────────────────── --}}
        <div class="detail-info-col">

            {{-- Type tag + Year --}}
            <div class="detail-tags mb-2">
                @if(isset($movie['Type']) && $movie['Type'] !== 'N/A')
                    <span class="tag tag--type">{{ ucfirst($movie['Type']) }}</span>
                @endif
                @if(isset($movie['Year']) && $movie['Year'] !== 'N/A')
                    <span class="tag tag--year">{{ $movie['Year'] }}</span>
                @endif
                @if(isset($movie['Runtime']) && $movie['Runtime'] !== 'N/A')
                    <span class="tag tag--runtime">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        {{ $movie['Runtime'] }}
                    </span>
                @endif
                @if(isset($movie['Rated']) && $movie['Rated'] !== 'N/A')
                    <span class="tag tag--rated">{{ $movie['Rated'] }}</span>
                @endif
            </div>

            {{-- Title --}}
            <h1 class="detail-title">{{ $movie['Title'] }}</h1>

            {{-- Genre pills --}}
            @if(isset($movie['Genre']) && $movie['Genre'] !== 'N/A')
            <div class="genre-list mb-3">
                @foreach(explode(', ', $movie['Genre']) as $genre)
                    <span class="genre-pill">{{ trim($genre) }}</span>
                @endforeach
            </div>
            @endif

            {{-- Plot --}}
            @if(isset($movie['Plot']) && $movie['Plot'] !== 'N/A')
            <p class="detail-plot">{{ $movie['Plot'] }}</p>
            @endif

            {{-- ─── FAVORITE BUTTON ─────────────────────────────────── --}}
            <div class="fav-action mb-4">
                @if($favorite)
                    {{-- Already favorited → show remove button --}}
                    <form method="POST" action="{{ route('favorites.destroy', $favorite->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-detail-fav btn-detail-fav--remove">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                            {{ __('messages.unfavorite') }}
                        </button>
                    </form>
                @else
                    {{-- Not favorited → show add button --}}
                    <form method="POST" action="{{ route('favorites.store') }}">
                        @csrf
                        <input type="hidden" name="imdb_id" value="{{ $movie['imdbID'] }}">
                        <input type="hidden" name="title"   value="{{ $movie['Title'] }}">
                        <input type="hidden" name="poster"  value="{{ $movie['Poster'] !== 'N/A' ? $movie['Poster'] : '' }}">
                        <input type="hidden" name="year"    value="{{ $movie['Year'] ?? '' }}">
                        <button type="submit" class="btn-detail-fav btn-detail-fav--add">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                            {{ __('messages.add_favorite') }}
                        </button>
                    </form>
                @endif
            </div>

            {{-- ─── META TABLE ──────────────────────────────────────── --}}
            <div class="meta-table">

                @if(isset($movie['Director']) && $movie['Director'] !== 'N/A')
                <div class="meta-row">
                    <span class="meta-label">{{ __('messages.director') }}</span>
                    <span class="meta-value">{{ $movie['Director'] }}</span>
                </div>
                @endif

                @if(isset($movie['Actors']) && $movie['Actors'] !== 'N/A')
                <div class="meta-row">
                    <span class="meta-label">{{ __('messages.actors') }}</span>
                    <span class="meta-value">{{ $movie['Actors'] }}</span>
                </div>
                @endif

                @if(isset($movie['Language']) && $movie['Language'] !== 'N/A')
                <div class="meta-row">
                    <span class="meta-label">{{ __('messages.language') ?? 'Language' }}</span>
                    <span class="meta-value">{{ $movie['Language'] }}</span>
                </div>
                @endif

                @if(isset($movie['Country']) && $movie['Country'] !== 'N/A')
                <div class="meta-row">
                    <span class="meta-label">{{ __('messages.country') ?? 'Country' }}</span>
                    <span class="meta-value">{{ $movie['Country'] }}</span>
                </div>
                @endif

                @if(isset($movie['Awards']) && $movie['Awards'] !== 'N/A')
                <div class="meta-row">
                    <span class="meta-label">{{ __('messages.awards') ?? 'Awards' }}</span>
                    <span class="meta-value">{{ $movie['Awards'] }}</span>
                </div>
                @endif

                @if(isset($movie['BoxOffice']) && $movie['BoxOffice'] !== 'N/A')
                <div class="meta-row">
                    <span class="meta-label">{{ __('messages.box_office') ?? 'Box Office' }}</span>
                    <span class="meta-value">{{ $movie['BoxOffice'] }}</span>
                </div>
                @endif

                @if(isset($movie['imdbVotes']) && $movie['imdbVotes'] !== 'N/A')
                <div class="meta-row">
                    <span class="meta-label">{{ __('messages.rating') }}</span>
                    <span class="meta-value">
                        <span class="imdb-rating">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="#f0c040"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            {{ $movie['imdbRating'] }}
                        </span>
                        <span class="imdb-votes">{{ $movie['imdbVotes'] }} votes</span>
                    </span>
                </div>
                @endif

            </div>

            {{-- ─── RATINGS FROM OTHER SOURCES ─────────────────────── --}}
            @if(isset($movie['Ratings']) && count($movie['Ratings']) > 0)
            <div class="other-ratings mt-3">
                @foreach($movie['Ratings'] as $rating)
                <div class="other-rating-pill">
                    <span class="other-rating-source">{{ $rating['Source'] }}</span>
                    <span class="other-rating-value">{{ $rating['Value'] }}</span>
                </div>
                @endforeach
            </div>
            @endif

        </div>
    </div>
</div>

{{-- ─── SweetAlert --}}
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



@endsection