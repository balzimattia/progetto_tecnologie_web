<!-- STYLES -->
<style>
    .page-wrapper {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding-top: 0;
        padding-bottom: 0;
    }
    .card {
        width: 100%;
        max-width: 420px;
        background: white;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-radius: 8px;
    }
</style>

<div class="page-wrapper">
    <div class="card">
        {{ $slot }}
    </div>
</div>


