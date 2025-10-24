@php($manifest = public_path('build/manifest.json'))
@if (file_exists($manifest))
    @vite($assets)
@else
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    @foreach ($assets as $asset)
        @if (str_ends_with($asset, '.js'))
            <script type="module" src="http://localhost:5173/{{ $asset }}"></script>
        @elseif (str_ends_with($asset, '.css'))
            <link rel="stylesheet" href="http://localhost:5173/{{ $asset }}" />
        @endif
    @endforeach
@endif

