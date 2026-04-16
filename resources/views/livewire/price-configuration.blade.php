<div class="conf-step__wrapper">
    <p class="conf-step__paragraph">Выберите зал для конфигурации:</p>
    <ul class="conf-step__selectors-box">
        @foreach($halls as $hall)
            <li>
                <input type="radio" class="conf-step__radio" 
                       wire:model.live="selectedHallId"
                       value="{{ $hall->id }}"
                       id="price-hall-{{ $hall->id }}">
                <label class="conf-step__selector" for="price-hall-{{ $hall->id }}">
                    Зал {{ $hall->title_hall }}
                </label>
            </li>
        @endforeach
    </ul>
    
    @if($selectedHallId)        
        @if($successMessage)
            <p class="conf-step__paragraph"
            x-data="{ show: true }" 
            x-init="setTimeout(() => show = false, 2000)" 
            x-show="show"
            style="color: green; margin-top: 10px;">
                {{ $successMessage }}
            </p>
        @else
            <p class="conf-step__paragraph">Установите цены для типов кресел:</p>
        @endif
        <div class="conf-step__legend">
            <label class="conf-step__label">Цена, рублей
                <input type="text" class="conf-step__input" wire:model="primePrice" placeholder="0">
            </label>
            за <span class="conf-step__chair conf-step__chair_standart"></span> обычные кресла
        </div>  
        <div class="conf-step__legend">
            <label class="conf-step__label">Цена, рублей
                <input type="text" class="conf-step__input" wire:model="vipPrice" placeholder="0">
            </label>
            за <span class="conf-step__chair conf-step__chair_vip"></span> VIP кресла
        </div>  
        
        <fieldset class="conf-step__buttons text-center">
            <button class="conf-step__button conf-step__button-regular" wire:click="loadHallPrices" type="button">
                Отмена
            </button>
            <button class="conf-step__button conf-step__button-accent" wire:click="updatePrices" type="button">
                Сохранить
            </button>
        </fieldset>
    @endif
</div>