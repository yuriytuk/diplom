<div>
    @if($showModal)
        <div class="popup active" wire:click.self="closeModal" wire:keydown.escape.window="closeModal">
            <div class="popup__container">
                <div class="popup__content">
                    <div class="popup__header">
                        <h2 class="popup__title">
                            {{ $modalType === 'hall' ? 'Удаление зала' : ($modalType === 'film' ? 'Удаление фильма' : 'Снятие с сеанса') }}
                            <a class="popup__dismiss" href="#" wire:click.prevent="closeModal">
                                <img src="{{ asset('i/close.png') }}" alt="Закрыть">
                            </a>
                        </h2>
                    </div>
                    <div class="popup__wrapper">
                        <form wire:submit.prevent="deleteItem">
                            <p class="conf-step__paragraph">
                                Вы действительно хотите удалить 
                                {{ $modalType === 'hall' ? 'зал "' : ($modalType === 'film' ? 'фильм "' : 'сеанс "') }}
                                <span>{{ $itemName }}"</span>?
                            </p>
                            <div class="conf-step__buttons text-center">
                                <button type="submit" class="conf-step__button conf-step__button-accent">
                                    Удалить
                                </button>
                                <button type="button" class="conf-step__button conf-step__button-regular" wire:click="closeModal">
                                    Отменить
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>