@once
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endonce

@include('partials.favicon')

@php($manifestPath = public_path("build/manifest.json"))
@if (file_exists($manifestPath))
    @php($manifest = json_decode(file_get_contents($manifestPath), true))
    @foreach ($assets as $asset)
        @php($entry = $manifest[$asset] ?? null)
        @if ($entry && (str_ends_with($asset, ".js") || str_ends_with($asset, ".vue")))
            <script type="module" src="/build/{{ $entry["file"] }}"></script>
            @if (!empty($entry["css"]))
                @foreach ($entry["css"] as $css)
                    <link rel="stylesheet" href="/build/{{ $css }}" />
                @endforeach
            @endif
        @elseif ($entry && str_ends_with($asset, ".css"))
            <link rel="stylesheet" href="/build/{{ $entry["file"] }}" />
        @endif
    @endforeach
@else
    <script type="module" src="http://localhost:5173/@@vite/client"></script>
    @foreach ($assets as $asset)
        @if (str_ends_with($asset, ".js") || str_ends_with($asset, ".vue"))
            <script type="module" src="http://localhost:5173/{{ $asset }}"></script>
        @elseif (str_ends_with($asset, ".css"))
            <link rel="stylesheet" href="http://localhost:5173/{{ $asset }}" />
        @endif
    @endforeach
@endif
