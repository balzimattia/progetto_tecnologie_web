@push('script')
    <script src="{{ asset('js/elementi/slideShow.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/slideShow.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
@endpush

@extends('layouts.app')

@section('content')
    <!-- slideshow -->
    <div class="slideshow-container">
        <div class="slides-wrapper">
            <div class="mySlides">
                <img src="{{ asset('img/home/elettrodomestici_1.jpg') }}" class="pics">
                <div class="text">PER I TUOI ELETTRODOMESTICI</div>
            </div>

            <div class="mySlides">
                <img src="{{ asset('img/home/elettrodomestici_2.jpg') }}" class="pics">
                <div class="text">PER LA TUA CUCINA</div>
            </div>

            <div class="mySlides">
                <img src="{{ asset('img/home/elettrodomestici_3.webp') }}" class="pics">
                <div class="text">ANCHE PER I PICCOLI ELETTRODOMESTICI</div>
            </div>
        </div>

        <a class="prev" onclick="plusSlides(-1)">❮</a>
        <a class="next" onclick="plusSlides(1)">❯</a>
    </div>
    <br>


    <div style="display: flex; justify-content: center">
        <img src="{{ asset('img/logo_azienda.png') }}" style="width: 50%">
    </div>


    <div style="width:100%; display:flex; align-items:center;">
        <div data-aos="zoom-in-up" data-aos-duration="1000" style="width:50%; text-align: center;">
            <h1>ElettroService</h1>
            <p style="margin: 0 50px">Il tuo servizio di assistenza affidabile per la manutenzione e la riparazione dei tuoi elettrodomestici.</p>
        </div>
        <div data-aos="zoom-in-down" data-aos-duration="1000" style="width:50%; display:flex; justify-content:center; padding: 30px;">
            <img src="{{ asset('img/home/img_home.jpg') }}" style="width:100%; height:auto;">
        </div>
    </div>


    <div style="width:100%; display:flex; align-items:center;">
        <div data-aos="zoom-in-down" data-aos-duration="1000" style="width:50%; display:flex; justify-content:center; margin:30px">
            <img src="{{ asset('img/home/img_riparazione.jpg') }}" style="width:100%; height:auto;">
        </div>
        <div data-aos="zoom-in-up" data-aos-duration="1000" style="width:50%;  text-align: center">
            <h2>I Nostri Servizi:</h2>
            <p style="margin: 0 50px">Offriamo una vasta gamma di servizi per soddisfare le tue esigenze:</p>
            <ul style="display:table; margin:0 auto; text-align: left; " class="list">
                <li class="list-item">Installazione di elettrodomestici</li>
                <li class="list-item">Manutenzione e riparazione di elettrodomestici</li>
                <li class="list-item">Assistenza tecnica</li>
            </ul>
        </div>
    </div>


    <div style="width:100%; display:flex; align-items:center;">
        <div data-aos="zoom-in-up" data-aos-duration="1000" style="width:50%;  text-align: center">
            <h2>PERCHÉ SCEGLIERCI?</h2>
            <p style="margin: 0 50px">Con noi i tuoi problemi verranno risolti in maniera veloce ed efficiente, grazie al nostro team di esperti nel
            settore preparati ad ogni evenienza, pronti ad aiutarti qualunque sia il tuo problema</p>
        </div>

        <div data-aos="zoom-in-down" data-aos-duration="1000" style="width:50%; display:flex; justify-content:center; margin:30px">
            <img src="{{ asset('img/home/elettricista_pollice.webp') }}" style="width:100%; height:auto;">
        </div>
    </div>



    <h3 style="font-size: 1.2em; font-weight: bold; margin-bottom: 10px; margin-top: 30px; text-align: center">COSA PUOI TROVARE ALL'INTERNO DEL SITO?</h3>
    <div style="display: flex; flex-wrap: wrap; width: 70%; text-align: center; margin: 40px auto; align-items: stretch;">
        <div style="flex: 1; padding: 0 30px;">
            <i class="fa-solid fa-blender" style="color: rgb(58, 151, 20); font-size: 40px; margin-bottom: 15px; display: block;"></i>
            <div data-aos="fade-right" data-aos-duration="1200" style="line-height: 1.6;">
                All'interno del sito potrai trovare il catalogo dei prodotti per i quali i nostri esperti potranno aiutarti nel
                migliore dei modi, assieme alla loro modalità di installazione ed alle note tecniche utili per l'utente.
            </div>
        </div>

        <div style="flex: 1; padding: 0 30px; border-left: 1px solid black; border-right: 1px solid black;">
            <i class="fa-solid fa-shop" style="color: rgb(0, 215, 255); font-size: 40px; margin-bottom: 15px; display: block;"></i>
            <div data-aos="zoom-in-down" data-aos-duration="1200" style="line-height: 1.6;">
                E se questo non bastasse, nella sezione dedicata, puoi trovare il centro di assistenza più vicino a te,
                con tutte le informazioni utili per raggiungerlo o metterti in contatto con i tecnici.
            </div>
        </div>

        <div style="flex: 1; padding: 0 30px; border-right: 1px solid black;">
            <i class="fa-solid fa-address-book" style="color: rgb(255, 0, 0); font-size: 40px; margin-bottom: 15px; display: block;"></i>
            <div data-aos="zoom-in-up" data-aos-duration="2200" style="line-height: 1.6; white-space: pre-line">Hai bisogno di supporto?
                Puoi contattarci via email o telefonicamente tramite il nostro servizio clienti.
            </div>
        </div>

        <div style="flex: 1; padding: 0 30px">
            <i class="fa-solid fa-lightbulb" style="color: rgb(246, 255, 0); font-size: 40px; margin-bottom: 15px; display: block;"></i>
            <div data-aos="fade-left" data-aos-duration="4200" style="line-height: 1.6; white-space: pre-line">Sei un nostro operatore?
                Accedi al tuo account personale tramite l'apposito menù dedicato in alto a destra.
            </div>
        </div>
    </div>



    <div style="display: flex; flex-direction: column; align-items: center; width:100%; padding: 20px; gap: 15px; margin-top: 100px">
        <h3 style="font-size: 1.2em; font-weight: bold; margin-bottom: 10px;">ESPLORA O CONTATTACI:</h3>
        <div style="display: flex; gap: 100px; justify-content: center; flex-wrap: wrap; margin-top: 30px; margin-bottom: 50px">
            <a href="{{ route('prodotto.index') }}">
                <x-secondary-button style="width: 220px; height: 70px; text-align: center; justify-content: center;
                                    font-size: 18px">
                    <span>I NOSTRI PRODOTTI </span>
                </x-secondary-button>
            </a>

            <a href="{{ route('centro_assistenza.index') }}">
                <x-secondary-button style="width: 220px; height: 70px; text-align: center; justify-content: center;
                                    font-size: 18px">
                    <span>I NOSTRI CENTRI </span>
                </x-secondary-button>
            </a>

            <a href="mailto:info@elettroservice.it">
                <x-secondary-button style="width: 220px; height: 70px; text-align: center; justify-content: center;
                                    font-size: 18px">
                    <span> CONTATTACI VIA EMAIL </span>
                </x-secondary-button>
            </a>
        </div>
    </div>
@endsection


<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init();
    });
</script>
