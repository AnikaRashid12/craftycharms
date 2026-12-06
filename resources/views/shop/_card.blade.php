@php
    $saved = auth()->check() && auth()->user()->wishlistProducts->contains('id', $product->id);
@endphp

<div class="cc-card relative overflow-hidden hover:shadow-lg transition">
    <a href="{{ route('shop.product', $product) }}" class="block">
        @if ($product->cover)
            <img src="{{ asset($product->cover) }}" alt="{{ $product->name }}" class="h-52 w-full object-cover">
        @else
            <div class="h-52 w-full bg-[#FDE8EC] flex items-center justify-center text-4xl">✿</div>
        @endif

        <div class="p-4">
            <h3 class="font-semibold">{{ $product->name }}</h3>
            <div class="mt-1 flex items-center justify-between gap-2">
                <span class="whitespace-nowrap">@money($product->price)</span>
                @unless ($product->in_stock)
                    <span class="rounded-full bg-[#FDE8EC] px-2 py-1 text-xs">Out of stock</span>
                @endunless
            </div>
        </div>
    </a>

    @auth
        <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="absolute top-3 right-3">
            @csrf
            <button type="submit"
                    title="{{ $saved ? 'Remove from wishlist' : 'Save to wishlist' }}"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-lg text-[#E88CA0] shadow hover:scale-110 transition">
                {{ $saved ? '♥' : '♡' }}
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" title="Log in to save items"
           class="absolute top-3 right-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-lg text-[#E88CA0] shadow hover:scale-110 transition">
            ♡
        </a>
    @endauth
</div>