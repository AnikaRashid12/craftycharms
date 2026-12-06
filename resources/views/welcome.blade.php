<x-shop-layout>

    <!-- Hero -->
    <section class="cc-hero">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-14 sm:py-20 text-center">
            <img src="{{ asset('images/crafty-charms-logo.jpg') }}" alt="Crafty Charms" class="cc-logo-hero mx-auto">
            <h1 class="cc-script text-5xl sm:text-6xl font-bold mt-6">Crafty Charms</h1>
            <p class="mt-3 text-lg tracking-wide opacity-80">Handmade with love, made for you ♡</p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="#handcrafts" class="cc-btn cc-btn-solid">Shop Handcrafts</a>
                <a href="#imported" class="cc-btn cc-btn-soft">Shop Imported Items</a>
                <a href="{{ config('shop.facebook_url') }}" target="_blank" rel="noopener" class="cc-btn cc-btn-lav">
                    ✿ Customize your order
                </a>
            </div>
            <p class="mt-3 text-xs opacity-70">Customizing opens our Facebook page, where you can message us.</p>
        </div>
    </section>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-12 space-y-14">

        <!-- Most loved -->
        <section>
            <h2 class="cc-script text-4xl font-bold text-center">Most loved</h2>
            @if ($popular->isEmpty())
                <div class="cc-card mt-6 p-8 text-center opacity-80">Our most popular items will appear here soon.</div>
            @else
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($popular as $product)
                        @include('shop._card', ['product' => $product])
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Handcrafts -->
        <section id="handcrafts" class="scroll-mt-24">
            <h2 class="cc-script text-4xl font-bold text-center">Handcrafts</h2>
            <p class="text-center mt-1 opacity-80">Resin art, pipe cleaner bouquets and more, made by hand.</p>
            @if ($handcrafts->isEmpty())
                <div class="cc-card mt-6 p-8 text-center opacity-80">Items coming soon.</div>
            @else
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($handcrafts as $product)
                        @include('shop._card', ['product' => $product])
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Imported -->
        <section id="imported" class="scroll-mt-24">
            <h2 class="cc-script text-4xl font-bold text-center">Imported Items</h2>
            <p class="text-center mt-1 opacity-80">Carefully chosen products brought in for you.</p>
            @if ($imported->isEmpty())
                <div class="cc-card mt-6 p-8 text-center opacity-80">Items coming soon.</div>
            @else
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($imported as $product)
                        @include('shop._card', ['product' => $product])
                    @endforeach
                </div>
            @endif
        </section>
    </main>
</x-shop-layout>