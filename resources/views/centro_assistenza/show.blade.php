<h1 style="font-size:28px; font-weight:bold; margin-bottom: 20px; text-align: center">{{ $centro->nome }}</h1>
<div style="display: flex; flex-direction: column; flex-wrap: wrap; text-align: center">
        <h2 style="font-size: 24px; font-weight: bold;  text-align: center">Contatti:</h2>
        <div style=" display: flex; align-items: flex-start; justify-content: center; ">
            <h3 style="font-size: 20px; margin: 0;">Telefono:</h3>
            <a href="tel:{{ $centro->telefono }}">{{ $centro->telefono }}</a>
        </div>
        <div style=" display: flex; align-items: flex-start; justify-content: center; ">
            <h3 style="font-size: 20px; margin: 0;">Email:</h3>
            <a href="mailto:{{ $centro->email }}">{{ $centro->email }}</a>
        </div>
        <div style="margin: 20px; display: flex; align-items: flex-start; justify-content: center; gap: 10px;">
            <h3 style="font-size: 20px; margin: 0;">Indirizzo:</h3>
            <h4 style="font-size: 16px; margin: 0; text-align: left;">{{ $centro->indirizzo }}</h4>
        </div>

    <div style="flex-grow: 1; min-width: 300px;">
        <div id="map" data-indirizzo="{{ $centro->indirizzo }}" data-nome="{{ $centro->nome }}" style="height: 300px; width: 100%; border-radius: 8px; border: 1px solid #ddd;"></div>
    </div>
</div>

