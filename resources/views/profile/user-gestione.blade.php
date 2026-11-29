@push('script')
    <script src="{{ asset('js/elementi/dropdown_bootstrap.js') }}"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dropdown_menu.css') }}">
@endpush

@extends('layouts.app')

@section('content')

    <h1 style="font-size:28px; font-weight:800; margin-top: 30px; text-align: center; margin-bottom:30px">
        GESTIONE UTENTI
    </h1>

    <x-guest-layout>
        <div style="display: flex; flex-direction: column; gap: 30px">
            <x-gestione-button href="{{ route('register') }}" class="primary">
                <i class="fa-solid fa-user-plus"> </i>
                Crea utente
            </x-gestione-button>

            <div style="position: relative;" class="dropdown">
                <x-gestione-button class="dropdown-toggle secondary">
                    <i class="fa-solid fa-users"></i>
                    Modifica/Elimina
                </x-gestione-button>

                <ul class="dropdown-menu" style="list-style:none; padding: 0;
                   position:absolute; width:100%; background:white;
                   border:1px solid #aaa; z-index:10; border-top: none;
                   border-bottom-left-radius: 14px; border-bottom-right-radius: 14px; overflow-y: auto;">
                    @foreach($users as $user)
                        @if($user->ruolo != 4)
                            <li style="display: flex; justify-content: space-between; align-items: center; padding: 5px;">
                                <span style="flex-grow: 1; padding: 0.25rem 1rem; line-height: 35px; border-radius: 5px; margin-right: 10px; cursor: default; color: inherit;
                                      overflow: hidden; text-overflow: ellipsis; white-space: nowrap; min-width: 0;">
                                    {{-- {{ Str::limit( $user->nome_cognome.' - '.$user->username, 20) }} --}}
                                    {{ $user->nome_cognome }} - {{ $user->username }}
                                </span>
                                <div style="display: flex; gap: 5px;">
                                    <a class="btn btn-sm btn-warning" href="{{ route('profile.edit', $user->id) }}" style="color: black; text-decoration: none">Modifica</a>

                                    <form method="post" action="{{ route('profile.destroy', $user->id) }}">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Sicuro di voler eliminare {{ $user->username }}?')" type="submit"
                                               style="color: black;">
                                            Elimina
                                        </button>
                                    </form>
                                </div>
                            </li>
                            @if(!$loop->last) <li><hr class="dropdown-divider" style="margin: 0"></li>@endif
                        @endif
                    @endforeach
                </ul>

                <input type="hidden" name="user_id" value="{{ old('user_id') }}">
            </div>
        </div>
    </x-guest-layout>
@endsection

@push('styles')
    <style>
        /* menu dropdown bordi superiori a 90 gradi primo elemento */
        .dropdown-menu {
            border-radius: 0 0 14px 14px !important;
            margin-top: 0 !important;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
            border:2px solid #41AB5D !important;
            border-top: none !important;
        }
    </style>
@endpush
