<div>
  @if($savedReels->isEmpty())
    <div class="text-center py-12 text-gray-400">You have not saved any reels yet.</div>
  @else
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      @foreach($savedReels as $save)
        @php $r = $save->reel; @endphp
        <div class="bg-neutral-800 rounded overflow-hidden border border-neutral-700">
          <a href="/reels?reel={{ $r->id }}" class="block w-full text-left" aria-label="Open reel">
            <img src="{{ $r->thumbnail_url ?? ($r->thumbnail ?? '/ui-assets/default-reel.png') }}" alt="{{ $r->title }}" class="w-full h-32 object-cover">
            <div class="p-2 text-sm">
              <div class="font-medium text-gray-100 truncate">{{ $r->title }}</div>
              <div class="text-xs text-gray-500">{{ $r->likes_count ?? 0 }} likes</div>
            </div>
          </a>
        </div>
      @endforeach
    </div>
    <div class="mt-4">{{ $savedReels->links() }}</div>
  @endif
</div>
