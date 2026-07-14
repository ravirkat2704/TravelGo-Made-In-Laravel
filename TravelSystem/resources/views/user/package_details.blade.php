@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto py-10">

    <div class="grid md:grid-cols-2 gap-10">

        <!-- IMAGE SECTION -->
        <div>
            <img src="{{ asset($package->image1) }}"
                 class="w-full h-80 object-cover rounded-xl shadow">

            @if($package->image2)
            <img src="{{ asset($package->image2) }}"
                 class="w-full h-40 object-cover rounded-xl mt-4">
            @endif
        </div>

        <!-- DETAILS -->
        <div>

            <h1 class="text-3xl font-bold mb-2">
                {{ $package->title }}
            </h1>

            <p class="text-gray-500 mb-3">
                📍 {{ $package->location }}
            </p>

            <!-- PRICE FIX -->
            <div class="mb-4">
                <span class="text-2xl font-bold text-orange-500">
                    ₹{{ $package->price }}
                </span>
                <span class="text-sm text-gray-500">
                    / per person
                </span>
            </div>

            <p class="text-sm text-gray-600 mb-4">
                {{ $package->duration }} Days Package
            </p>

            <!-- DESCRIPTION -->
            <div class="mb-6">
                <h2 class="font-semibold mb-2">About Package</h2>
                <p class="text-gray-600 text-sm">
                    {{ $package->description }}
                </p>
            </div>

            <!-- ITINERARY FIX -->
            <div class="mb-6">
                <h2 class="font-semibold mb-2">Itinerary</h2>

                <div class="bg-gray-100 p-4 rounded-lg">

                    @php
                        $days = explode("\n", $package->itinerary);
                    @endphp

                    @foreach($days as $day)
                        @if(trim($day))
                        <div class="flex items-start mb-2">
                            <span class="text-orange-500 mr-2">✔</span>
                            <p class="text-sm text-gray-700">{{ $day }}</p>
                        </div>
                        @endif
                    @endforeach

                </div>
            </div>

            <!-- BUTTON -->
            <a href="/book/{{ $package->id }}"
               class="block bg-orange-500 text-white text-center py-3 rounded-lg hover:bg-orange-600 transition">
                Book Now
            </a>

        </div>

    </div>

</div>

@endsection