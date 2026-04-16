<div>
    @if($showModal)
        <div class="popup active" wire:click.self="closeModal" wire:keydown.escape.window="closeModal">
            <div class="popup__container">
                <div class="popup__content">
                    <div class="popup__header">
                        <h2 class="popup__title">
                            Добавление сеанса
                            <a class="popup__dismiss" href="#" wire:click.prevent="closeModal">
                                <img src="{{ asset('i/close.png') }}" alt="Закрыть">
                            </a>
                        </h2>
                    </div>
                    <div class="popup__wrapper">
                        <form wire:submit.prevent="addSeanseDraft">
                            <!-- Выбор зала -->
                            <label class="conf-step__label conf-step__label-fullsize">
                                Название зала
                                <select class="conf-step__input" wire:model="hallId" required>
                                    <option value="">Выберите зал</option>
                                    @foreach($halls as $hall)
                                        <option value="{{ $hall->id }}">Зал {{ $hall->title_hall }}</option>
                                    @endforeach
                                </select>
                            </label>

                            <!-- Выбор фильма -->
                            <label class="conf-step__label conf-step__label-fullsize">
                                Название фильма
                                <select class="conf-step__input" wire:model="filmId" required>
                                    <option value="">Выберите фильм</option>
                                    @foreach($filmList as $filmItem)
                                        <option value="{{ $filmItem->id }}">{{ $filmItem->title }}</option>
                                    @endforeach
                                </select>
                            </label>

                            <!-- Время начала -->
                            <label class="conf-step__label conf-step__label-fullsize">
                                Время начала
                                <input class="conf-step__input" type="time" wire:model="startTime" required>
                            </label>

                            @error('startTime')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror

                            <div class="conf-step__buttons text-center">
                                <button type="submit" class="conf-step__button conf-step__button-accent">
                                    Добавить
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