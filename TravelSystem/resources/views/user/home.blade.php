@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="bg-gradient-to-r from-orange-500 to-red-500 text-white py-20">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-5xl font-bold mb-4">
            Discover Your Next Journey 🌍
        </h1>

        <p class="text-lg mb-6">
            Explore India’s best destinations at unbeatable prices
        </p>

        <a href="/packages"
           class="bg-white text-orange-500 px-6 py-3 rounded-lg font-semibold hover:bg-gray-200">
           Explore Packages
        </a>
    </div>
</section>

<!-- PACKAGES -->
<section class="max-w-7xl mx-auto px-6 py-16">

    <div class="flex justify-between items-center mb-10">
        <h2 class="text-3xl font-bold">Popular Packages ✈️</h2>

        <a href="/packages" class="text-orange-500 font-semibold hover:underline">
            View More →
        </a>
    </div>

    <div class="grid md:grid-cols-3 gap-8">

        <!-- GOA -->
        <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden"
             x-data="{ open: false, active: 0 }">

            <div class="relative">
                <img x-show="active === 0"
                     src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e"
                     class="w-full h-52 object-cover">

                <img x-show="active === 1"
                     src="https://images.unsplash.com/photo-1512343879784-a960bf40e7f2"
                     class="w-full h-52 object-cover">

                <button @click="active = active === 0 ? 1 : 0"
                    class="absolute left-2 top-1/2 -translate-y-1/2 bg-black/50 text-white px-2 py-1 rounded">
                    ◀
                </button>

                <button @click="active = active === 1 ? 0 : 1"
                    class="absolute right-2 top-1/2 -translate-y-1/2 bg-black/50 text-white px-2 py-1 rounded">
                    ▶
                </button>
            </div>

            <div class="p-5">
                <h3 class="text-xl font-bold">Goa Escape</h3>
                <p class="text-gray-500 text-sm">3 Days • Beach Experience</p>

                <p class="text-orange-500 font-bold mt-2 text-lg">
                    ₹7,999 <span class="text-sm text-gray-500">/ person</span>
                </p>

                <button @click="open = !open"
                    class="w-full mt-4 bg-orange-500 text-white py-2 rounded">
                    View Details
                </button>
            </div>

            <div x-show="open" class="px-5 pb-5 text-sm text-gray-600">
                <ul class="space-y-2">
                    <li>✔ Beachside Hotel Stay</li>
                    <li>✔ Breakfast Included</li>
                    <li>✔ Water Sports</li>
                    <li>✔ Airport Pickup</li>
                </ul>
            </div>
        </div>

        <!-- KASHMIR -->
        <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden"
             x-data="{ open: false, active: 0 }">

            <div class="relative">
                <img x-show="active === 0"
                     src="https://images.unsplash.com/photo-1609947017136-9daf32a5eb16"
                     class="w-full h-52 object-cover">

                <img x-show="active === 1"
                     src="https://images.unsplash.com/photo-1595815771614-ade9d652a65d"
                     class="w-full h-52 object-cover">

                <button @click="active = active === 0 ? 1 : 0"
                    class="absolute left-2 top-1/2 -translate-y-1/2 bg-black/50 text-white px-2 py-1 rounded">
                    ◀
                </button>

                <button @click="active = active === 1 ? 0 : 1"
                    class="absolute right-2 top-1/2 -translate-y-1/2 bg-black/50 text-white px-2 py-1 rounded">
                    ▶
                </button>
            </div>

            <div class="p-5">
                <h3 class="text-xl font-bold">Kashmir Paradise</h3>
                <p class="text-gray-500 text-sm">5 Days • Snow & Valleys</p>

                <p class="text-orange-500 font-bold mt-2 text-lg">
                    ₹12,999 <span class="text-sm text-gray-500">/ person</span>
                </p>

                <button @click="open = !open"
                    class="w-full mt-4 bg-orange-500 text-white py-2 rounded">
                    View Details
                </button>
            </div>

            <div x-show="open" class="px-5 pb-5 text-sm text-gray-600">
                <ul class="space-y-2">
                    <li>✔ Houseboat Stay</li>
                    <li>✔ Shikara Ride</li>
                    <li>✔ Snow Activities</li>
                    <li>✔ Sightseeing Tours</li>
                </ul>
            </div>
        </div>

        <!-- KARNATAKA -->
        <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden"
             x-data="{ open: false, active: 0 }">

            <div class="relative">
                <img x-show="active === 0"
                     src="https://images.unsplash.com/photo-1593693411515-c20261bcad6e"
                     class="w-full h-52 object-cover">

                <img x-show="active === 1"
                     src="https://images.unsplash.com/photo-1582510003544-4d00b7f74220"
                     class="w-full h-52 object-cover">

                <button @click="active = active === 0 ? 1 : 0"
                    class="absolute left-2 top-1/2 -translate-y-1/2 bg-black/50 text-white px-2 py-1 rounded">
                    ◀
                </button>

                <button @click="active = active === 1 ? 0 : 1"
                    class="absolute right-2 top-1/2 -translate-y-1/2 bg-black/50 text-white px-2 py-1 rounded">
                    ▶
                </button>
            </div>

            <div class="p-5">
                <h3 class="text-xl font-bold">Karnataka Explorer</h3>
                <p class="text-gray-500 text-sm">4 Days • Nature & Hills</p>

                <p class="text-orange-500 font-bold mt-2 text-lg">
                    ₹9,999 <span class="text-sm text-gray-500">/ person</span>
                </p>

                <button @click="open = !open"
                    class="w-full mt-4 bg-orange-500 text-white py-2 rounded">
                    View Details
                </button>
            </div>

            <div x-show="open" class="px-5 pb-5 text-sm text-gray-600">
                <ul class="space-y-2">
                    <li>✔ Coorg Stay</li>
                    <li>✔ Waterfalls Visit</li>
                    <li>✔ Coffee Plantation Tour</li>
                    <li>✔ Wildlife Safari</li>
                </ul>
            </div>
        </div>

    </div>

</section>

<!-- QUOTE -->
<section class="bg-gray-100 py-12 text-center">
    <h2 class="text-2xl font-semibold">
        "Travel is the only thing you buy that makes you richer"
    </h2>
</section>

@endsection