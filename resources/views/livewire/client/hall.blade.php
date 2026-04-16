<div>
    <main>
        <section class="buying">
            <div class="buying__info">
                <div class="buying__info-description">
                    <h2 class="buying__info-title">{{ $film->title ?? '' }}</h2>
                    <p class="buying__info-start">Начало сеанса: {{ \Carbon\Carbon::parse($session->start_time)->format('H:i') }}</p>
                    <p class="buying__info-hall">Зал {{ $hall->title_hall ?? '' }}</p>          
                </div>
                <div class="buying__info-hint">
                    <p>Тапните дважды,<br>чтобы увеличить</p>
                </div>
            </div>
            
            <div class="buying-scheme">
                <div class="buying-scheme__wrapper">
                    @foreach($seatsByRow as $rowNumber => $seats)
                        <div class="buying-scheme__row">
                            @foreach($seats as $seat)
                                @php
                                    $statusClass = 'buying-scheme__chair_standart';
                                    if($seat['is_reserved']) {
                                        $statusClass = 'buying-scheme__chair_taken';
                                    } elseif($seat['is_selected']) {
                                        $statusClass = 'buying-scheme__chair_selected';
                                    } elseif($seat['type'] === 'vip') {
                                        $statusClass = 'buying-scheme__chair_vip';
                                    } elseif($seat['type'] === 'no_chair') {
                                        $statusClass = 'buying-scheme__chair_disabled';
                                    }
                                @endphp
                                
                                <span 
                                    wire:click="toggleSeat({{ $seat['id'] }})"
                                    class="buying-scheme__chair {{ $statusClass }}"
                                    @if($seat['is_reserved'] || $seat['type'] === 'no_chair') 
                                        style="cursor: not-allowed;" 
                                    @endif
                                    title="Ряд {{ $seat['row'] }}, Место {{ $seat['number'] }}, Цена: {{ $seat['price'] }} руб."
                                ></span>
                            @endforeach
                        </div>
                    @endforeach
                </div>
                
                <div class="buying-scheme__legend">
                    <div class="col">
                        <p class="buying-scheme__legend-price">
                            <span class="buying-scheme__chair buying-scheme__chair_standart"></span> 
                            Свободно (<span class="buying-scheme__legend-value">{{ $primePrice }}</span> руб)
                        </p>
                        <p class="buying-scheme__legend-price">
                            <span class="buying-scheme__chair buying-scheme__chair_vip"></span> 
                            Свободно VIP (<span class="buying-scheme__legend-value">{{ $vipPrice }}</span> руб)
                        </p>            
                    </div>
                    <div class="col">
                        <p class="buying-scheme__legend-price">
                            <span class="buying-scheme__chair buying-scheme__chair_taken"></span> 
                            Занято
                        </p>
                        <p class="buying-scheme__legend-price">
                            <span class="buying-scheme__chair buying-scheme__chair_selected"></span> 
                            Выбрано
                        </p>                    
                    </div>
                </div>
            </div>            
            <button 
                class="acceptin-button" 
                wire:click="goToPayment"
                @if(count($selectedSeats) === 0) 
                    disabled 
                    style="opacity: 0.5; cursor: not-allowed;"
                @endif>
                Забронировать
            </button>
        </section>
    </main>
</div>