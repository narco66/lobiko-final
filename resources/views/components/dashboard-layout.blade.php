@props(['title' => config('app.name', 'LOBIKO'), 'pageTitle' => null])
@php
    // Support both x-slot and @section usage
    $resolvedTitle = isset($attributes['title']) ? $attributes['title'] : config('app.name');
@endphp
@include('layouts.dashboard')
