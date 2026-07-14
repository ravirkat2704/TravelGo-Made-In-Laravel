@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 py-10">

    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow">

        <h1 class="text-3xl font-bold mb-6 text-center">
            Complete Your Booking ✈️
        </h1>

        
        <div class="flex gap-6 mb-6">
            <img src="/{{ $package->image1 }}" class="w-32 h-24 object-cover rounded">

            <div>
                <h2 class="text-xl font-bold">{{ $package->title }}</h2>
                <p class="text-gray-500">{{ $package->duration }} Days • {{ $package->location }}</p>
                <p class="text-orange-500 font-bold">₹{{ $package->price }} / person</p>
            </div>
        </div>

        <form method="POST" action="/book" x-data="{ persons:1 }">
            @csrf

            <input type="hidden" name="package_id" value="{{ $package->id }}">

           
            <label class="block mb-2 font-semibold">Travel Date</label>
            <input type="date" name="travel_date" required
                class="w-full border p-3 rounded mb-4">

 
            <label class="block mb-2 font-semibold">Number of Travelers</label>
            <input type="number" name="persons" min="1" max="5" x-model="persons"
                class="w-full border p-3 rounded mb-4">

           
            <div class="mb-4">
                <label class="font-semibold block mb-2">Traveler Names</label>

                <template x-for="i in persons">
                    <input type="text" :name="'traveler_'+i"
                        class="w-full border p-2 rounded mb-2"
                        placeholder="Traveler Name">
                </template>
            </div>

            
            <div class="bg-gray-50 p-4 rounded mb-6">
                <p>Price per person: ₹{{ $package->price }}</p>
                <p>Total: ₹<span x-text="persons * {{ $package->price }}"></span></p>
                <p class="text-sm text-gray-500">+ 5% GST will be added</p>
            </div>

            <button class="w-full bg-orange-500 text-white py-3 rounded hover:bg-orange-600">
                Proceed to Payment
            </button>

        </form>

    </div>

</div>

@endsection