@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 py-10">

    <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-8">

    
        <div class="bg-white p-6 rounded-xl shadow">

            <h2 class="text-2xl font-bold mb-4">
                Booking Summary 📦
            </h2>

            <div class="space-y-3 text-sm">

                <p><strong>Package:</strong> {{ $booking->package->title }}</p>
                <p><strong>Location:</strong> {{ $booking->package->location }}</p>
                <p><strong>Travel Date:</strong> {{ $booking->travel_date }}</p>
                <p><strong>Persons:</strong> {{ $booking->persons }}</p>

            </div>

            <hr class="my-4">

            @php
                $subtotal = $booking->package->price * $booking->persons;
                $gst = round($subtotal * 0.05);
            @endphp

            <div class="space-y-2 text-sm">

                <div class="flex justify-between">
                    <span>Price (₹{{ $booking->package->price }} × {{ $booking->persons }})</span>
                    <span>₹{{ $subtotal }}</span>
                </div>

                <div class="flex justify-between">
                    <span>GST (5%)</span>
                    <span>₹{{ $gst }}</span>
                </div>

                <div class="flex justify-between font-bold text-lg border-t pt-2">
                    <span>Total</span>
                    <span class="text-orange-500">₹{{ $booking->total_price }}</span>
                </div>

            </div>

        </div>


        <div class="bg-white p-6 rounded-xl shadow">

            <h2 class="text-2xl font-bold mb-4">
                Secure Payment 🔒
            </h2>

            <p class="text-sm text-gray-500 mb-6">
                Your payment is protected with industry-level encryption.
            </p>

            
             <form method="POST" action="/payment-success/{{ $booking->id }}">
                @csrf
            <button class="w-full bg-blue-600 text-white py-3 rounded-lg mb-3 hover:bg-blue-700 transition">
                💳 Pay with Card
            </button>

            
             <form method="POST" action="/payment-success/{{ $booking->id }}">
                @csrf
            <button class="w-full bg-purple-600 text-white py-3 rounded-lg mb-3 hover:bg-purple-700 transition">
                📲 Pay via UPI
            </button>

            
            <form method="POST" action="/payment-success/{{ $booking->id }}">
                @csrf
                <button class="w-full bg-green-500 text-white py-3 rounded-lg hover:bg-green-600 transition">
                    ✔ Pay Now 
                </button>
            </form>

      
            <div class="mt-6 text-center text-xs text-gray-500">
                🔒 100% Secure Payment • SSL Protected
            </div>

        </div>

    </div>

</div>

@endsection