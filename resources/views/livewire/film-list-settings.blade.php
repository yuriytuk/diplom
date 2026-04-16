<div>
    @if($films->isNotEmpty())
        <div class="conf-step__movies">
            @foreach($films as $film)
                <div class="conf-step__movie"
                    draggable="true"
                    wire:click="$dispatch('openDeleteFilmModal', [{{ $film->id }}, '{{ addslashes($film->title) }}'])"
                    ondragstart="event.dataTransfer.setData('filmId', '{{ $film->id }}'); event.dataTransfer.setData('filmTitle', '{{ addslashes($film->title) }}');">
                    <img 
                        class="conf-step__movie-poster" 
                        alt="poster" 
                        src="{{ $film->poster 
                            ? asset('storage/' . $film->poster) 
                            : asset('poster/no-poster.png') }}"
                    >
                    <h3 class="conf-step__movie-title">{{ $film->title }}</h3>
                    <p class="conf-step__movie-duration">{{ $film->duration }} минут</p>
                </div>
            @endforeach
        </div>
    @endif
</div>