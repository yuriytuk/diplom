<div class="conf-step__wrapper">
    <p class="conf-step__paragraph">
        <button class="conf-step__button conf-step__button-accent"
            onclick="Livewire.dispatch('openCreateFilmModal')">
            Добавить фильм
        </button>
        @livewire('film-form')
    </p>
    @livewire('film-list-settings')
    @livewire('film-sessions')
    @livewire('create-session-modal')
    @livewire('delete-modal')
</div>