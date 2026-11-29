@extends('layouts.app')

@section('content')

    {{-- Header --}}
    <div style="display: flex; justify-content: center; align-items: center; padding:16px 0; border-bottom:1px solid #e5e7eb; margin-bottom:24px; position: relative;">
        <a href="{{ route('profile.gestione') }}" style="position: absolute; left: 25px;">
            <i class="fa-solid fa-arrow-left" style="color: rgb(12, 11, 12); font-size: 40px"></i>
        </a>
        <h2 style="font-weight:600; font-size:20px; color:#1f2937; line-height:1.4; margin: 0; text-transform:uppercase;">
            {{ $user->nome_cognome }}
        </h2>
    </div>

    {{-- Contenuto --}}
    <div style="padding:48px 0;">
        <div style="max-width:1280px; margin:0 auto; padding:0 24px; display:flex; flex-direction:column; gap:24px; align-items: center">

            {{-- Update profile --}}
            <div style="padding:32px; background:white; box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:8px; width: 50%; min-width: 500px;">
                <div style="max-width:640px;">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Update password --}}
            <div style="padding:32px; background:white; box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:8px; width: 50%; min-width: 500px">
                <div style="max-width:640px;">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

        </div>
    </div>

@endsection

