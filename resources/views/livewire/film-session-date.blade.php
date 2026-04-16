<div>
    <div wire:key="date-{{ $selectedDate }}">
        @if($films->isEmpty())
            <div>
                <h2 class="movie__title">Нет фильмов с сеансами на выбранную дату.</h2>
            </div>
        @else
            @foreach($films as $film)
                <section class="movie" wire:key="film-{{ $film->id }}-{{ $selectedDate }}">
                    <div class="movie__info">
                        <div class="movie__poster">
                            <img class="movie__poster-image" 
                                alt="{{ $film->title }}" 
                                src="{{ $film->poster ? asset('storage/' . $film->poster) : asset('poster/poster1.jpg') }}">
                        </div>
                        <div class="movie__description">
                            <h2 class="movie__title">{{ $film->title }}</h2>
                            @if($film->description)
                                <p class="movie__synopsis">{{ Str::limit($film->description, 200) }}</p>
                            @endif
                            <p class="movie__data">
                                <span class="movie__data-duration">{{ $film->duration }} мин</span>
                                <span class="movie__data-origin">{{ $film->country }}</span>
                            </p>
                        </div>
                    </div>

                    @php
                        $sessionsGrouped = $film->sessions->groupBy('hall_id')->sortKeys();
                    @endphp

                    @foreach($sessionsGrouped as $hallId => $sessions)
                        @php $hall = $sessions->first()->hall; @endphp
                        @if($hall && $hall->is_active)
                            <div class="movie-seances__hall" wire:key="hall-{{ $hallId }}-film-{{ $film->id }}-{{ $selectedDate }}">
                                <h3 class="movie-seances__hall-title">
                                    Зал {{ $hall->title_hall ?? 'Зал #' . $hallId }}
                                </h3>
                                <ul class="movie-seances__list">
                                    @foreach($sessions as $session)
                                        <li class="movie-seances__time-block" wire:key="session-{{ $session->id }}-{{ $selectedDate }}">
                                            <a class="movie-seances__time" 
                                            href="{{ route('hall', ['sessionId' => $session->id]) }}">
                                                {{ $session->start_time->format('H:i') }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endforeach
                </section>
            @endforeach
        @endif
    </div>
</div>