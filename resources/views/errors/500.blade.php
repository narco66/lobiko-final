@extends('errors.layout')

@section('title', 'Erreur serveur — LOBIKO')
@section('message')
<div>
    <div style="font-size: 72px; font-weight: 700; color: #dc2626;">500</div>
    <div style="font-size: 24px; font-weight: 600; margin-bottom: 8px;">Erreur serveur</div>
    <p style="font-size: 14px; color: #6b7280; margin-bottom: 20px;">Une erreur inattendue s'est produite. Notre équipe a été notifiée.</p>
    @auth<a href="{{ route('dashboard') }}" style="background: #0284c7; color: white; padding: 8px 20px; border-radius: 6px; text-decoration: none;">Tableau de bord</a>@endauth
</div>
@endsection
