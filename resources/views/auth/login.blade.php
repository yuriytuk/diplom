@extends('layouts.settings_app')

@section('content')
<main>
    <section class="login">
        <header class="login__header">
            <h2 class="login__title">Авторизация</h2>
        </header>

        <div class="login__wrapper">
            <form class="login__form" 
                action="{{ route('login') }}" 
                method="POST" 
                accept-charset="utf-8">
                @csrf
                <label class="login__label" for="email">
                    {{ __('Email') }}
                    <input class="login__input" 
                    type="email" 
                    placeholder="example@domain.xyz" 
                    name="email" 
                    required autocomplete="email"
                    value="{{ old('email') }}"
                    autofocus>
                </label>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
                <label class="login__label" for="password">
                    {{ __('Пароль') }}
                    <input class="login__input" 
                    type="password" 
                    placeholder="" 
                    name="password" 
                    required autocomplete="current-password">
                </label>
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
                <div class="text-center">
                    <input value="Авторизоваться" 
                    type="submit" 
                    class="login__button">
                </div>
            </form>
        </div>
    </section>
</main>
@endsection
