<div>
    <main>
        <section class="ticket">
            <header class="tichet__check">
                <h2 class="ticket__check-title">Вы выбрали билеты:</h2>
            </header>
            @if($bookingData)
                <div class="ticket__info-wrapper">
                    <p class="ticket__info">На фильм: <span class="ticket__details ticket__title"> {{ $bookingData['film_title'] ?? '' }} </span></p>
                    <p class="ticket__info">Места:<span class="ticket__details ticket__chairs">
                            @foreach($bookingData['selected_seats'] ?? [] as $seat)
                                {{ $seat['row'] }}-{{ $seat['seat'] }}{{ !$loop->last ? ', ' : '' }}
                            @endforeach                                                                         
                        </span></p>
                    <p class="ticket__info">Зал:<span class="ticket__details ticket__hall"> {{ $bookingData['hall_title'] ?? '' }} </span></p>
                    <p class="ticket__info">Начало сеанса: <span class="ticket__details ticket__start"> {{ $bookingData['start_time'] ?? '' }} </span></p>
                    <p class="ticket__info">Стоимость: <span class="ticket__details ticket__cost"> {{ $bookingData['total_price'] ?? 0 }} </span> руб</p>

                    <button class="acceptin-button" wire:click="getTicket">Получить код бронирования</button>

                    <p class="ticket__hint">После оплаты билет будет доступен в этом окне, а также придёт вам на почту. Покажите QR-код нашему контроллёру у входа в зал.</p>
                    <p class="ticket__hint">Приятного просмотра!</p>
                </div>
            @else
                <p class="ticket__info">Нет данных о бронировании.</p>
            @endif
        </section>
    </main>   
</div>