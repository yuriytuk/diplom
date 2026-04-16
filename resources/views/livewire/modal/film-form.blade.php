<div>
    @if($showModal)
        <div class="popup active" wire:click.self="closeModal" wire:keydown.escape.window="closeModal">
            <div class="popup__container">
                <div class="popup__content">
                    <div class="popup__header">
                        <h2 class="popup__title">
                            Добавление фильма
                            <a class="popup__dismiss" href="#" wire:click.prevent="closeModal">
                                <img src="{{ asset('i/close.png') }}" alt="Закрыть">
                            </a>
                        </h2>
                    </div>
                    
                    <div class="popup__wrapper">
                        <form wire:submit.prevent="saveFilm">
                            <label class="conf-step__label conf-step__label-fullsize" for="name">
                                Название фильма
                                <input class="conf-step__input"
                                    id="title"
                                    type="text" 
                                    placeholder="Например, &laquo;Гражданин Кейн&raquo;" 
                                    wire:model="title"
                                    required
                                    @if($errors->has('name')) aria-invalid="true" @endif>
                            </label>

                            <label class="conf-step__label conf-step__label-fullsize" for="name">
                                Продолжительность фильма (мин.)
                                <input class="conf-step__input"
                                    id="number"
                                    type="number" 
                                    name="duration" 
                                    wire:model="duration" 
                                    min="1"
                                    max="999"
                                    inputmode="numeric"
                                    required
                                    @if($errors->has('duration')) aria-invalid="true" @endif
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3)"
                                    ondrop="return false"
                                    onpaste="return false">
                            </label>

                            <label class="conf-step__label conf-step__label-fullsize" for="name">
                                Описание фильма
                                <textarea class="conf-step__input"
                                    id="description" 
                                    name="description"
                                    wire:model="description"
                                    rows="4"
                                    required>
                                </textarea>
                            </label>

                            <label class="conf-step__label conf-step__label-fullsize" for="name">
                                Страна
                                <input class="conf-step__input" 
                                    id="country"     
                                    type="text" 
                                    name="country" 
                                    wire:model="country"
                                    data-last-value required
                                    @if($errors->has('name')) aria-invalid="true" @endif>
                            </label>
                            
                            <div class="conf-step__buttons text-center">
                                <input class="conf-step__button conf-step__button-accent"
                                    type="submit" 
                                    value="Добавить фильм"  
                                    data-event="film_add">
                                
                                <input class="conf-step__button conf-step__button-accent"
                                    id="input"
                                    type="file"
                                    accept="image/*"
                                    wire:model="poster" 
                                    value="Загрузить постер"
                                    required>
                                
                                <button type="button" 
                                    class="conf-step__button conf-step__button-regular" 
                                    wire:click="closeModal">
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