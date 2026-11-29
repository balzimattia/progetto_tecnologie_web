@push('script')
    <script src="{{ asset('js/centri_assistenza/blur_popup.js') }}"></script>
    <script src="{{ asset('js/maps/load_position.js') }}"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/behind_card_hover.css') }}">
@endpush


@extends('layouts.app')

@section('content')
    <div id="main-content">
        <div style="display: flex; justify-content: center; align-items: center; position: relative;">
            <h1 style="font-size:28px; font-weight:800; margin:24px; text-align: center">
                Centri Assistenza</h1>

            @can('isAdmin')
                <a href="{{ route('centro_assistenza.create') }}" class="create-btn">
                    CREA
                    <i class="fa-solid fa-plus" style="color: black"></i>
                </a>
            @endcan
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:20px; justify-content: center; padding: 20px;">
            @foreach($centri_assistenza as $centro)
                <div class="container">
                    <div class="card card-trigger" data-id="{{ $centro->id }}" style="cursor: pointer">
                        <div class="slide slide1">
                            <div class="content">
                                <div class="icon">
                                    <i class="fa-solid fa-store"></i>
                                    <h3>{{ $centro->nome }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="slide slide2">
                            <div class="content">
                                @can('isAdmin')
                                    <div style="display: flex; gap: 5px; justify-content: center; align-items: center;">
                                        <a class="btn btn-sm btn-warning" href="{{ route('centro_assistenza.edit', $centro->id) }}" style="color: black; text-decoration: none">
                                            Modifica
                                        </a>
                                        <form method="post" action="{{ route('centro_assistenza.destroy', $centro->id) }}">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Sicuro di voler eliminare {{ $centro->nome }}?')" type="submit"
                                                    style="color: black;">
                                                Elimina
                                            </button>
                                        </form>
                                    </div>
                                @endcan
                                    <p>{{ Str::limit($centro->indirizzo, 80) }}</p>
                                    <a href="tel:{{ $centro->telefono  }}">{{ $centro->telefono }}</a>
                                    <a href="mailto:{{ $centro->email }}">{{ $centro->email }}</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="popup-container" data-id="{{ $centro->id }}">
                    <i class="fa-solid fa-xmark close-icon" style="position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer;"></i>
                    <div id="popup-content">
                        @include('centro_assistenza.show', $centro)
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection


@push('styles')
    <style>
        .container {
            transition: filter 0.7s;
        }

        .main-blurred .container {
            filter: blur(5px) brightness(0.7);
            pointer-events: none;
        }

        .popup-container {
            position: fixed;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            width: 40%;
            min-width: 400px;
            height: 50%;
            min-height: 300px;
            display: flex;
            flex-direction: column;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            visibility: hidden;
            opacity: 0;
            transition: all 0.5s ease;
            z-index: 10000;
            overflow-y: auto;
        }

        .popup-container.active {
            visibility: visible;
            opacity: 1;
        }

        /*puksante crea*/
        .create-btn{
            text-decoration: none;
            border: 2px solid orange;
            background: #ffb74d;
            position: absolute;
            right: 20px;
            font-size: 22px;
            border-radius: 3px;
            color: black;
            padding: 3px 7px;
        }
        .create-btn:hover{
            background: #f57c00;
            transition: 0.3s;
        }
    </style>
@endpush
