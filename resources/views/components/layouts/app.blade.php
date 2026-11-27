@props([
    'restaurant' => null,
    'title' => null,
    'metaDescription' => null,
    'workingHours' => null,
])

@php
    $brand = $restaurant?->name ?? config('app.name', 'مطعم أصالة اليمن');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title.' — '.$brand : $brand }}</title>
    <meta name="description" content="{{ $metaDescription ?? $restaurant?->meta_description ?? '' }}">

    <meta property="og:title" content="{{ $title ?? $brand }}">
    <meta property="og:description" content="{{ $metaDescription ?? $restaurant?->meta_description ?? '' }}">
    <meta property="og:image" content="{{ $restaurant?->og_image_url ?? asset('media/defaults/og-image.svg') }}">
    <meta property="og:type" content="website">

    <link rel="icon" href="{{ $restaurant?->favicon_url ?? asset('media/defaults/favicon.svg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="bg-surface text-ink font-sans antialiased">
    <x-layouts.navbar :restaurant="$restaurant" />

    {{ $slot }}

    <x-layouts.footer :restaurant="$restaurant" :working-hours="$workingHours" />

    @stack('scripts')
</body>
</html>
