@php
    $saved = auth()->check() && auth()->user()->wishlistProducts->contains('id', $product->id);
@endphp
<x-shop-layout :title="$product->name">
    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-10">

        <a href="{{ route('home') }}" class="text-sm underline">← Back to shop</a>

        <div class="mt-6 grid gap-10 md:grid-cols-2">

            <!-- Photos -->
            <div>
                @if ($product->images->isNotEmpty())
                    <div x-data="{ active: '{{ asset($product->images->first()->path) }}' }">
                        <img :src="active" alt="{{ $product->name }}"
                             class="w-full aspect-square rounded-2xl object-cover border border-[#F4B6C2]">

                        @if ($product->images->count() > 1)
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($product->images as $image)
                                    <button type="button" @click="active = '{{ asset($image->path) }}'">
                                        <img src="{{ asset($image->path) }}" alt=""
                                             class="h-16 w-16 rounded-lg object-cover border-2 border-[#F4B6C2]">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="w-full aspect-square rounded-2xl bg-[#FDE8EC] flex items-center justify-center text-6xl">✿</div>
                @endif
            </div>

            <!-- Details -->
            <div>
                <p class="text-sm opacity-70">{{ \App\Models\Product::CATEGORIES[$product->category] ?? '' }}</p>
                <h1 class="cc-script text-5xl font-bold mt-1">{{ $product->name }}</h1>

                <p class="mt-4 text-2xl font-semibold">@money($product->price)</p>

                <p class="mt-2">
                    <span class="rounded-full px-3 py-1 text-xs {{ $product->in_stock ? 'bg-[#E4F5E9]' : 'bg-[#FDE8EC]' }}">
                        {{ $product->in_stock ? 'In stock' : 'Out of stock' }}
                    </span>
                </p>

                @if ($product->description)
                    <div class="mt-6 leading-relaxed">{!! nl2br(e($product->description)) !!}</div>
                @endif

                <div class="mt-8 flex flex-wrap gap-3">
                    <button type="button" disabled class="cc-btn cc-btn-solid opacity-60 cursor-not-allowed">
                        Order (coming soon)
                    </button>
                    <a href="{{ config('shop.facebook_url') }}" target="_blank" rel="noopener" class="cc-btn cc-btn-lav">
                        ✿ Customize this item
                    </a>

                    @auth
                        <form method="POST" action="{{ route('wishlist.toggle', $product) }}">
                            @csrf
                            <button type="submit" class="cc-btn cc-btn-soft">
                                {{ $saved ? '♥ Saved to wishlist' : '♡ Save to wishlist' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="cc-btn cc-btn-soft">♡ Log in to save</a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Reviews (built in the next steps) -->
        <section class="mt-14">
            <h2 class="cc-script text-3xl font-bold">Reviews</h2>
            <div class="cc-card mt-4 p-6 opacity-80">Star ratings and comments are coming soon.</div>
        </section>

        <!-- More items -->
        @if ($related->isNotEmpty())
            <section class="mt-14">
                <h2 class="cc-script text-3xl font-bold">You may also like</h2>
                <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($related as $item)
                        @include('shop._card', ['product' => $item])
                    @endforeach
                </div>
            </section>
        @endif
    </main>
</x-shop-layout>