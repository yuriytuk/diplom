@php
    $today = now();
    $days = [];
    for ($i = 0; $i < 7; $i++) {
        $date = $today->copy()->addDays($i);
        $days[] = [
            'date' => $date->format('Y-m-d'),
            'day_name' => mb_ucfirst($date->locale('ru')->shortDayName),
            'day_number' => $date->format('d'),
            'is_today' => $i === 0,
            'is_weekend' => $date->isWeekend(),
        ];
    }
@endphp

<nav class="page-nav">
    @foreach($days as $day)
        <a class="page-nav__day 
            {{ $day['is_today'] ? 'page-nav__day_today' : '' }}
            {{ $day['is_weekend'] ? 'page-nav__day_weekend' : '' }}
            {{ $day['is_today'] ? 'page-nav__day_chosen' : '' }}" 
           href="#" 
           data-date="{{ $day['date'] }}">
            <span class="page-nav__day-week">{{ mb_substr($day['day_name'], 0, 2) }}</span>
            <span class="page-nav__day-number">{{ $day['day_number'] }}</span>
        </a>
    @endforeach
</nav>

<script>
    function initDayClickHandlers() {
        const days = document.querySelectorAll('.page-nav__day');
        
        days.forEach(day => {
            day.removeEventListener('click', day._clickHandler);
            
            const handler = function(e) {
                e.preventDefault();
                const date = this.dataset.date;                
                days.forEach(d => d.classList.remove('page-nav__day_chosen'));
                this.classList.add('page-nav__day_chosen');            
                if (typeof Livewire !== 'undefined' && Livewire) {
                    Livewire.dispatchTo('film-session-date', 'update-date', date);
                }
            };
            day._clickHandler = handler;
            day.addEventListener('click', handler);
        });
    }

    document.addEventListener('livewire:init', function() {
        initDayClickHandlers();
    });
    
    document.addEventListener('livewire:navigated', function() {
        initDayClickHandlers();
    });
</script>