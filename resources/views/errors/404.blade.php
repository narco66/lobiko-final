@extends('errors.layout')

@section('title', 'Page introuvable — LOBIKO')
@section('message')
<div>
    <div style="font-size: 72px; font-weight: 700; color: #0284c7;">404</div>
    <div style="font-size: 24px; font-weight: 600; margin-bottom: 8px;">Page introuvable</div>
    <p style="font-size: 14px; color: #6b7280; margin-bottom: 20px;">La page que vous cherchez n'existe pas ou a été déplacée.</p>
    @auth<a href="{{ route('dashboard') }}" style="background: #0284c7; color: white; padding: 8px 20px; border-radius: 6px; text-decoration: none;">Tableau de bord</a>@endauth
    @guest<a href="{{ route('login') }}" style="background: #0284c7; color: white; padding: 8px 20px; border-radius: 6px; text-decoration: none;">Accueil</a>@endguest
</div>
@endsection
