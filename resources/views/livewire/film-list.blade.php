<div>
    <div class="conf-step__wrapper">
        <div class="conf-step__header">
            <h2 class="conf-step__title">Список фильмов</h2>
        </div>
        
        <div class="conf-step__wrapper">
            <div class="conf-step__legend">
                <input type="text" 
                       class="conf-step__input" 
                       placeholder="Поиск фильмов..." 
                       wire:model.live.debounce.300ms="search">
            </div>
            
            @if(session()->has('message'))
                <div class="conf-step__paragraph" style="color: green;">
                    {{ session('message') }}
                </div>
            @endif
            
            <div class="conf-step__legend">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: #63536C; color: white;">
                            <th style="padding: 10px; text-align: left;">
                                <button wire:click="sortBy('title')" style="background: none; border: none; color: white; cursor: pointer;">
                                    Название 
                                    @if($sortField === 'title')
                                        {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                                    @endif
                                </button>
                            </th>
                            <th style="padding: 10px; text-align: left;">Страна</th>
                            <th style="padding: 10px; text-align: left;">Длительность</th>
                            <th style="padding: 10px; text-align: left;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($films as $film)
                            <tr style="border-bottom: 1px solid #ddd;">
                                <td style="padding: 10px;">{{ $film->title }}</td>
                                <td style="padding: 10px;">{{ $film->country }}</td>
                                <td style="padding: 10px;">{{ $film->duration }} мин.</td>
                                <td style="padding: 10px;">
                                    <button class="conf-step__button conf-step__button-regular"
                                            wire:click="$dispatch('editFilm', { id: {{ $film->id }} })">
                                        Редактировать
                                    </button>
                                    <button class="conf-step__button conf-step__button-regular"
                                            wire:click="deleteFilm({{ $film->id }})"
                                            onclick="return confirm('Удалить фильм?')">
                                        Удалить
                                    </button>
                                </td>
                            \) 
                        @endforeach
                    </tbody>
                </table>
                
                <div class="conf-step__buttons text-center" style="margin-top: 20px;">
                    {{ $films->links() }}
                </div>
            </div>
        </div>
    </div>
</div>