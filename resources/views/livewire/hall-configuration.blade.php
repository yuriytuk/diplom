<div class="conf-step__wrapper">
    @if($halls->isNotEmpty())
        <p class="conf-step__paragraph">Выберите зал для конфигурации:</p>
        <ul class="conf-step__selectors-box">
            @foreach($halls as $hall)
                <li>
                    <input type="radio" class="conf-step__radio" 
                           wire:model="selectedHallId"
                           wire:change="loadHallData"
                           value="{{ $hall->id }}"
                           id="hall-{{ $hall->id }}">
                    <label class="conf-step__selector" for="hall-{{ $hall->id }}">
                        Зал {{ $hall->title_hall }}
                    </label>
                </li>
            @endforeach
        </ul>
        
        @if($selectedHallId)
            <div class="conf-step__configuration-section">
                <p class="conf-step__paragraph">Укажите количество рядов и максимальное количество кресел в ряду:</p>
                <div class="conf-step__legend">
                    <label class="conf-step__label">Рядов, шт
                        <input type="text" class="conf-step__input" 
                               wire:model.live="draftRows"
                               wire:change="regenerateDraftLayout"
                               placeholder="10">
                    </label>
                    <span class="multiplier">x</span>
                    <label class="conf-step__label">Мест в ряду, шт
                        <input type="text" class="conf-step__input" 
                               wire:model.live="draftSeatsPerRow"
                               wire:change="regenerateDraftLayout"
                               placeholder="8">
                    </label>
                </div>
                
                <div class="conf-step__seating-section">
                    <p class="conf-step__paragraph">Теперь вы можете указать типы кресел на схеме зала:</p>
                    <div class="conf-step__legend">
                        <span class="conf-step__chair conf-step__chair_standart"></span> — обычные кресла
                        <span class="conf-step__chair conf-step__chair_vip"></span> — VIP кресла
                        <span class="conf-step__chair conf-step__chair_disabled"></span> — заблокированные (нет кресла)
                        <p class="conf-step__hint">Чтобы изменить вид кресла, нажмите по нему левой кнопкой мыши</p>
                    </div>
                    
                    <div class="conf-step__hall">
                        <div class="conf-step__hall-wrapper">
                            @if(count($draftLayout) > 0)
                                @foreach($draftLayout as $row => $seats)
                                    <div class="conf-step__row" wire:key="row-{{ $row }}-{{ $selectedHallId }}">
                                        <span class="row-number">{{ $row }}</span>
                                        @foreach($seats as $seatNumber => $type)
                                            @php
                                                $cssClass = match($type) {
                                                    'prime' => 'standart',
                                                    'vip' => 'vip',
                                                    'no_chair' => 'disabled',
                                                    default => 'standart'
                                                };
                                            @endphp
                                            <span class="conf-step__chair conf-step__chair_{{ $cssClass }}" 
                                                  wire:click="toggleSeatType({{ $row }}, {{ $seatNumber }})"
                                                  title="Ряд {{ $row }}, Место {{ $seatNumber }} ({{ $type }})"></span>
                                        @endforeach
                                    </div>
                                @endforeach
                            @else
                                <p class="conf-step__paragraph">Нет данных о местах</p>
                            @endif
                        </div>
                    </div>
                </div>
                
                <fieldset class="conf-step__buttons text-center">
                    <button type="button" class="conf-step__button conf-step__button-regular" wire:click="cancelChanges">
                        Отмена
                    </button>
                    <button type="button" class="conf-step__button conf-step__button-accent" wire:click="saveChanges">
                        Сохранить
                    </button>
                </fieldset>
            </div>
        @else
            <p class="conf-step__paragraph">Выберите зал для конфигурации</p>
        @endif
    @else
        <p class="conf-step__paragraph">Создайте зал в разделе "Управление залами".</p>
    @endif
</div>