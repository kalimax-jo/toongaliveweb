@php($favicon = $siteSettings['favicon'] ?? null)
@if(!empty($favicon))
  <link rel="icon" type="image/png" href="/storage/{{ $favicon }}">
  <link rel="shortcut icon" type="image/png" href="/storage/{{ $favicon }}">
  <link rel="apple-touch-icon" href="/storage/{{ $favicon }}">
@else
  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
@endif
