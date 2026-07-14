@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 py-10">

    <div class="max-w-6xl mx-auto">

        <h1 class="text-3xl font-bold mb-8">My Bookings 📦</h1>

        @foreach($bookings as $booking)

        <div class="bg-white p-6 rounded-xl shadow mb-6 flex justify-between items-center">

            
            <div>
                <h2 class="text-xl font-bold">
                    {{ $booking->package->title }}
                </h2>

                <p class="text-gray-500">
                    {{ $booking->travel_date }} • {{ $booking->persons }} Persons
                </p>

                <p class="text-orange-500 font-bold">
                    ₹{{ $booking->total_price }}
                </p>

                
                <p class="text-sm mt-2">
                    Status:
                    <span class="px-2 py-1 rounded text-white text-xs
                        {{ $booking->status == 'Confirmed' ? 'bg-green-500' :
                           ($booking->status == 'Cancelled' ? 'bg-red-500' : 'bg-yellow-500') }}">
                        {{ $booking->status }}
                    </span>
                </p>
            </div>

            
            <div class="space-y-2">

                <a href="/invoice/{{ $booking->id }}"
                    class="block bg-blue-500 text-white px-4 py-2 rounded text-center">
                    Invoice
                </a>

                
                @if($booking->status == 'Pending')
                <a href="/cancel-booking/{{ $booking->id }}"
                    class="block bg-red-500 text-white px-4 py-2 rounded text-center"
                    onclick="return confirm('₹600 cancellation charges will apply. Continue?')">
                    Cancel
                </a>
                @endif

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection