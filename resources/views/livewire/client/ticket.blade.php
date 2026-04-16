<div>
    <main>
        <section class="ticket">
            <header class="tichet__check">
                <h2 class="ticket__check-title">Электронный билет</h2>
            </header>
            
            @if($ticketData)
                <div class="ticket__info-wrapper">
                    <p class="ticket__info">На фильм: 
                        <span class="ticket__details ticket__title">{{ $ticketData['film_title'] ?? '' }}</span>
                    </p>
                    <p class="ticket__info">Места: 
                        <span class="ticket__details ticket__chairs">
                            @foreach($ticketData['selected_seats'] ?? [] as $seat)
                                {{ $seat['row'] }}-{{ $seat['seat'] }}{{ !$loop->last ? ', ' : '' }}
                            @endforeach
                        </span>
                    </p>
                    <p class="ticket__info">В зале: 
                        <span class="ticket__details ticket__hall">{{ $ticketData['hall_title'] ?? '' }}</span>
                    </p>
                    <p class="ticket__info">Начало сеанса: 
                        <span class="ticket__details ticket__start">{{ $ticketData['start_time'] ?? '' }}</span>
                    </p>

                    @if($qrCode)
                        <img class="ticket__info-qr" src="data:image/png;base64,{{ $qrCode }}" alt="QR-код">
                    @endif
                    
                    <p class="ticket__hint">Покажите QR-код нашему контроллеру для подтверждения бронирования.</p>
                    <p class="ticket__hint">Приятного просмотра!</p>
                </div>
            @endif
        </section>
    </main>
</div>