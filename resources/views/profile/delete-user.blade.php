@push('script')
<script src="{{ asset('js/elementi/dropdown_bootstrap.js') }}"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dropdown_menu.css') }}">
@endpush

@extends('layouts.base')
@section('base')

<x-guest-layout>
    <div style="text-align: center; font-weight: bolder; font-size: larger; margin-bottom: 20px">
        ELIMINA UTENTE
    </div>

    <form method="get" action="{{ route('profile.destroy') }}">
        @csrf

    <div style="position: relative;" class="dropdown">
        <button type="button"
                class="dropdown-toggle"
                data-bs-toggle="dropdown"
                style="width:100%; padding:6px; border:1px solid #aaa; border-radius:4px;
                       background:white; text-align:center;">
            <span class="selected-text">Seleziona Utente</span>
        </button>

        <ul class="dropdown-menu" style="list-style:none; padding: 0;
                   position:absolute; width:100%; background:white;
                   border:1px solid #aaa; z-index:10;">
            @foreach($users as $user)
                <li><a class="dropdown-item" style="display:inline-block; text-align: center; cursor: pointer;
                       --bs-dropdown-link-hover-bg: none; --bs-dropdown-link-hover-color: green; width:100%; line-height: 35px;
                       border-radius: 5px; "
                       data-id="{{ $user->id }};">
                        {{ $user->nome_cognome }} - {{ $user->username }} </a></li>
                @if(!$loop->last) <li><hr class="dropdown-divider"></li>@endif
            @endforeach
        </ul>

        <input type="hidden" name="user_id" value="{{ old('user_id') }}">
    </div>

    <div style="margin-top: 20px; display: flex; justify-content: space-between">
        <x-back-button onclick="window.location='{{ route('profile.gestione') }}'">ANNULLA</x-back-button>

        <x-primary-button type="submit">
        CONFERMA</x-primary-button>
    </div>
    </form>
</x-guest-layout>

@endsection
