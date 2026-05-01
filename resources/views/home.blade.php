@extends('layouts.app')

@section('content')
<div class="container">

    <form method="GET" action="{{ url('/home') }}" class="search-form mb-4">

    {{-- Search bar utama --}}
    <div class="search-main">
        <div class="search-input-wrap">
            <span class="search-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </span>
            <input
                type="text"
                name="search"
                id="searchInput"
                class="search-input"
                placeholder="{{ __('messages.search_placeholder') }}"
                value="{{ request('search') }}"
                autocomplete="off"
            >
            @if(request('search'))
            <a href="{{ url('/home') }}" class="search-clear" title="Clear">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </a>
            @endif
        </div>

        <button type="submit" class="search-btn">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <span>{{ __('messages.search') }}</span>
        </button>
    </div>

    {{-- Filter row --}}
    <div class="filter-row">
        <span class="filter-label">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
            </svg>
            Filter:
        </span>

        {{-- Year --}}
        <div class="filter-field">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <input
                type="text"
                name="year"
                class="filter-input"
                placeholder="{{ __('messages.year') }}"
                value="{{ request('year') }}"
                maxlength="4"
                pattern="\d{4}"
            >
        </div>

        <div class="filter-divider"></div>

        {{-- Type --}}
        <div class="filter-chips">
            <label class="filter-chip {{ !request('type') ? 'active' : '' }}">
                <input type="radio" name="type" value="" {{ !request('type') ? 'checked' : '' }}>
                {{ __('messages.all') }}
            </label>
            <label class="filter-chip {{ request('type') === 'movie' ? 'active' : '' }}">
                <input type="radio" name="type" value="movie" {{ request('type') === 'movie' ? 'checked' : '' }}>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="2" width="20" height="20" rx="2"/><line x1="7" y1="2" x2="7" y2="22"/>
                    <line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/>
                </svg>
                {{ __('messages.movie') }}
            </label>
            <label class="filter-chip {{ request('type') === 'series' ? 'active' : '' }}">
                <input type="radio" name="type" value="series" {{ request('type') === 'series' ? 'checked' : '' }}>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="7" width="20" height="15" rx="2"/><polyline points="17 2 12 7 7 2"/>
                </svg>
                {{ __('messages.series') }}
            </label>
            <label class="filter-chip {{ request('type') === 'episode' ? 'active' : '' }}">
                <input type="radio" name="type" value="episode" {{ request('type') === 'episode' ? 'checked' : '' }}>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/>
                </svg>
                {{ __('messages.episode') }}
            </label>
        </div>

        <div class="filter-divider"></div>

        {{-- Plot --}}
        <div class="filter-chips">
            <label class="filter-chip {{ !request('plot') ? 'active' : '' }}">
                <input type="radio" name="plot" value="" {{ !request('plot') ? 'checked' : '' }}>
                {{ __('messages.plot_short') }}
            </label>
            <label class="filter-chip {{ request('plot') === 'full' ? 'active' : '' }}">
                <input type="radio" name="plot" value="full" {{ request('plot') === 'full' ? 'checked' : '' }}>
                {{ __('messages.plot_full') }}
            </label>
        </div>
    </div>

</form>


    <h3>{{ __('messages.movie_list') }}</h3>

    <div class="row" id="movie-container">
        @foreach($movies as $movie)
            <div class="col-md-3 mb-3">
                <a href="{{ route('movie.show', $movie['imdbID']) }}">
                <div class="card">
                    <img src="{{ $movie['Poster'] !== 'N/A' ? $movie['Poster'] : 'https://via.placeholder.com/300x450?text=No+Image' }}" class="card-img-top" alt="{{ $movie['Title'] }}" loading="lazy">
                    <div class="card-body">
                        <h5>{{ $movie['Title'] }}</h5>
                        <p>{{ $movie['Year'] }}</p>
                        @if(in_array($movie['imdbID'], $favoriteIds))
    <form method="POST" action="{{ route('favorites.destroy', 
        \App\favoriteModel::where('imdb_id',$movie['imdbID'])
        ->where('user_id',Auth::id())->first()->id ) }}">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger btn-sm">{{ __('messages.unfavorite') }}</button>
    </form>
@else
    <form method="POST" action="{{ route('favorites.store') }}">
        @csrf
        <input type="hidden" name="imdb_id" value="{{ $movie['imdbID'] }}">
        <input type="hidden" name="title" value="{{ $movie['Title'] }}">
        <input type="hidden" name="poster" value="{{ $movie['Poster'] }}">
        <input type="hidden" name="year" value="{{ $movie['Year'] }}">
        <button class="btn btn-warning btn-sm">{{ __('messages.add_favorite') }}</button>
    </form>
@endif
                    </div>
                </div>
                </a>
            </div>
        @endforeach
    </div>

    @if(empty($movies))
<div class="empty-state">
    <div class="empty-state-icon">🎬</div>
    <h3>{{ __('messages.no_movies') }}</h3>
    <p>{{ __('messages.nothing') }}</p>
    <a href="{{ url('/home') }}" class="empty-state-btn">{{ __('messages.reset_search') }}</a>
</div>
@endif
    @if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        timer: 2500,
        timerProgressBar: true,
        showConfirmButton: false
    });
</script>
@endif

</div>

<script>
let page = 1;
let loading = false;
let keyword = "{{ $keyword }}";

window.addEventListener('scroll', () => {
    if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 200) {

        if (!loading) {
            loading = true;
            page++;

            fetch('/movies/fetch?page=' + page + '&search=' + keyword)
                .then(res => res.json())
                .then(data => {

                    if (data.length === 0) {
                        return;
                    }

                    let container = document.getElementById('movie-container');

                    data.forEach(movie => {

                        let poster = movie.Poster !== "N/A"
                            ? movie.Poster
                            : "https://via.placeholder.com/300x450?text=No+Image";

                        let html = `
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <img src="${poster}" class="card-img-top">
                                    <div class="card-body">
                                        <h5>${movie.Title}</h5>
                                        <p>${movie.Year}</p>
                                    </div>
                                </div>
                            </div>
                        `;

                        container.insertAdjacentHTML('beforeend', html);
                    });

                    loading = false;
                });
        }
    }
});
</script>
<script>
// Auto-submit saat klik chip (opsional — comment jika tidak ingin auto-submit)
document.querySelectorAll('.filter-chip input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', () => {
        // Sync active class
        document.querySelectorAll('.filter-chip').forEach(chip => {
            chip.classList.toggle('active', chip.querySelector('input')?.checked);
        });
    });
});
</script>
@endsection