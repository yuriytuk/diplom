@extends('layouts.app')

@section('content')
    @include('auth.login_website')
    <div class="container">
        @include('partials.navigation_day')
        <div id="films-container">
            @livewire('film-session-date')
        </div>
    </div>
@endsection