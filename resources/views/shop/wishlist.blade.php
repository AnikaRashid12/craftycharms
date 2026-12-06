<x-shop-layout title="My Wishlist">
    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
        <h1 class="cc-script text-5xl font-bold text-center">My Wishlist ♡</h1>

        @if ($products->isEmpty())
            <div class="cc-card mt-8 p-10 text-center">
                <p class="opacity-80">You haven't saved anything yet. Tap the ♡ on any item to keep it here.</p>
                <a href="{{ route('home') }}" class="cc-btn cc-btn-solid mt-5">Browse the shop</a>
            </div>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($products as $product)
                    @include('shop._card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </main>
</x-shop-layout>