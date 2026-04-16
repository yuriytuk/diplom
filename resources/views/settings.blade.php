@extends('layouts.settings_app')

@section('content')
<main class="conf-steps">
    <!-- Управление залами -->
    <section class="conf-step">
        <header class="conf-step__header conf-step__header_opened">
            <h2 class="conf-step__title">Управление залами</h2>
        </header>
        <div class="conf-step__wrapper">
            @livewire('create-hall')
            @livewire('hall-list')
            <button class="conf-step__button conf-step__button-accent" 
                    onclick="Livewire.dispatch('openCreateHallModal')">
                Создать зал
            </button>           
        </div>
    </section>

    <!-- Конфигурация залов -->
    <section class="conf-step">
        <header class="conf-step__header conf-step__header_opened">
            <h2 class="conf-step__title">Конфигурация залов</h2>
        </header>
        @livewire('hall-configuration')
    </section>

    <!-- Конфигурация цен -->
    <section class="conf-step">
        <header class="conf-step__header conf-step__header_opened">
            <h2 class="conf-step__title">Конфигурация цен</h2>
        </header>
        @livewire('price-configuration')
    </section>

    <!-- Сетка сеансов -->
    <section class="conf-step">
        <header class="conf-step__header conf-step__header_opened">
            <h2 class="conf-step__title">Сетка сеансов</h2>
        </header>
        @include('partials.session_grid')
    </section>

    <section class="conf-step">
        <header class="conf-step__header conf-step__header_opened">
            <h2 class="conf-step__title">Открыть продажи</h2>
        </header>
        <div class="conf-step__wrapper text-center">
            <p class="conf-step__paragraph">Всё готово, теперь можно:</p>
            @livewire('open-pause-sales')
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const headers = Array.from(document.querySelectorAll('.conf-step__header'));
        headers.forEach(header => header.addEventListener('click', () => {
            header.classList.toggle('conf-step__header_closed');
            header.classList.toggle('conf-step__header_opened');
        }));
    });
    
    document.addEventListener('livewire:init', () => {
        Livewire.on('showMessage', (event) => {
            console.log('showMessage получено:', event);
        });
        
        Livewire.on('clearSuccessMessage', () => {
            setTimeout(() => {
                Livewire.dispatch('clearSuccessMessage');
            }, 2000);
        });
        
        Livewire.dispatch('requestSelectedHall');
    });
</script>
@endpush