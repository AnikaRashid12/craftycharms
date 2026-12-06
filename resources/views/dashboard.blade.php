<x-app-layout>
    <x-slot name="header">
        <h2 class="cc-script text-3xl font-bold">My Account</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="cc-card p-6">
                <p class="cc-script text-2xl">Hello, {{ auth()->user()->name }} ♡</p>
                <p class="mt-1 text-sm opacity-80">Welcome to your Crafty Charms account.</p>
                <a href="{{ route('home') }}" class="cc-btn cc-btn-sm cc-btn-solid mt-4">Continue shopping</a>
            </div>

            <div class="grid gap-6 sm:grid-cols-3">
                <div class="cc-card p-6">
                    <h3 class="font-semibold text-lg">My orders</h3>
                    <p class="mt-1 text-sm opacity-80">Track your orders from request to delivery.</p>
                    <span class="inline-block mt-3 text-xs rounded-full px-3 py-1 bg-[#FDE8EC]">Coming soon</span>
                </div>

                <a href="{{ route('wishlist.index') }}" class="cc-card p-6 hover:bg-[#FDE8EC] transition">
                    <h3 class="font-semibold text-lg">My wishlist ♡</h3>
                    <p class="mt-1 text-sm opacity-80">
                        {{ auth()->user()->wishlistProducts->count() }}
                        {{ \Illuminate\Support\Str::plural('item', auth()->user()->wishlistProducts->count()) }} saved
                    </p>
                </a>

                <div class="cc-card p-6">
                    <h3 class="font-semibold text-lg">My reviews</h3>
                    <p class="mt-1 text-sm opacity-80">See what you've said about our items.</p>
                    <span class="inline-block mt-3 text-xs rounded-full px-3 py-1 bg-[#FDE8EC]">Coming soon</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>