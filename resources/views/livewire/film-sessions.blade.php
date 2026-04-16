<div>
    @if(session()->has('message'))
        <div class="conf-step__paragraph" style="color: green;">{{ session('message') }}</div>
    @endif
    @if(session()->has('error'))
        <div class="conf-step__paragraph" style="color: red;">{{ session('error') }}</div>
    @endif

    @if($halls->isNotEmpty())
        <div class="conf-step__seances">
            @foreach($halls as $hall)
                <div class="conf-step__seances-hall"
                    ondragover="event.preventDefault();"
                    ondrop="handleDrop(event, {{ $hall->id }}, '{{ $hall->title_hall }}')">
                    <h3 class="conf-step__seances-title">Зал {{ $hall->title_hall }}</h3>
                    <div class="conf-step__seances-timeline">
                        @php
                            $hallSessions = $displaySessions[$hall->id] ?? [];
                        @endphp
                        @foreach($hallSessions as $session)                            
                            @php
                                $startTime = \Carbon\Carbon::parse($session['start_time']);
                                $blockWidth = ($loop->iteration - 1) * 65;
                                $isDraft = isset($session['is_draft']) && $session['is_draft'] === true;
                            @endphp
                            <div class="conf-step__seances-movie {{ $isDraft ? 'draft-session' : '' }}"
                                style="left: {{ $blockWidth }}px; cursor: pointer;"
                                onclick="confirmDeleteSession({{ $session['id'] }}, '{{ addslashes($session['film']['title']) }}', '{{ $startTime->format('H:i') }}')">
                                <p class="conf-step__seances-movie-title">{{ $session['film']['title'] }}</p>
                                <p class="conf-step__seances-movie-start">{{ $startTime->format('H:i') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <fieldset class="conf-step__buttons text-center">
        <button 
            class="conf-step__button conf-step__button-regular" 
            wire:click="cancelAllSessions"
            {{ !$this->hasChanges() ? 'disabled' : '' }}>
            Отмена
        </button>
        <button 
            class="conf-step__button conf-step__button-accent" 
            wire:click="saveAllSessions"
            {{ !$this->hasChanges() ? 'disabled' : '' }}>
            Сохранить
        </button>
    </fieldset>

    @push('scripts')
    <script>
        function handleDrop(event, hallId, hallName) {
            event.preventDefault();
            const filmId = event.dataTransfer.getData('filmId');
            const filmTitle = event.dataTransfer.getData('filmTitle');
            if (filmId && filmTitle) {
                Livewire.dispatch('openCreateSessionDraft', {
                    filmId: filmId,
                    filmTitle: filmTitle,
                    hallId: hallId,
                    hallName: hallName
                });
            }
        }
        function confirmDeleteSession(sessionId, filmTitle, startTime) {
            Livewire.dispatch('openDeleteSessionDraft', {
                sessionId: sessionId,
                filmTitle: filmTitle,
                sessionTime: startTime
            });
        }
        function hideMessages() {
            const messages = document.querySelectorAll('.conf-step__paragraph[style*="color: green"], .conf-step__paragraph[style*="color: red"]');
            messages.forEach(msg => {
                setTimeout(() => msg.remove(), 1000);
            });
        }
        Livewire.on('hideMessage', () => {
            hideMessages();
        });
    </script>
    @endpush
</div>