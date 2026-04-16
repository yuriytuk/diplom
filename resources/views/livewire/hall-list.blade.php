<div>
    @if($halls->isNotEmpty())
        <p class="conf-step__paragraph">Доступные залы:</p>
        <ul class="conf-step__list">
            @foreach($halls as $hall)
                <li>
                    Зал {{ $hall->title_hall }}
                    <button class="conf-step__button conf-step__button-trash"
                        wire:click="$dispatch('openDeleteHallModal', [{{ $hall->id }}, '{{ $hall->title_hall }}'])"
                        title="Удалить зал {{ $hall->title_hall }}">
                    </button>
                </li>
            @endforeach
        </ul>
    @else
        <p class="conf-step__paragraph">Нет созданных залов</p>
    @endif
</div>