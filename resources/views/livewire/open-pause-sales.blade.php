<div>
    @if($errorMessage)
        <p style="color: red; margin-bottom: 10px;">{{ $errorMessage }}</p>
    @endif

    <button class="conf-step__button conf-step__button-accent"
            wire:click="toggleSales"
            @if(!$hasHalls) disabled @endif>
        {{ $isActive ? 'Приостановить продажу билетов' : 'Открыть продажу билетов' }}
    </button>
</div>