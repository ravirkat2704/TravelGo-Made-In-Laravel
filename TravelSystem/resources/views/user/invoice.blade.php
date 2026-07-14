@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 py-10">

    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-xl p-8">

        <!-- HEADER -->
        <div class="flex justify-between items-center border-b pb-4">
            <div>
                <h1 class="text-2xl font-bold text-orange-500">TravelGo ✈️</h1>
                <p class="text-gray-500 text-sm">Your Travel Partner</p>
            </div>

            <div class="text-right">
                <p class="text-sm text-gray-500">Invoice ID</p>
                <p class="font-bold">INV{{ $booking->id }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ date('d M Y') }}</p>
            </div>
        </div>

        <!-- USER + BOOKING -->
        <div class="grid md:grid-cols-2 gap-6 mt-6">

            <div>
                <h2 class="text-lg font-semibold mb-2">Customer Details</h2>
                <p><strong>Name:</strong> {{ $booking->user->name }}</p>
                <p><strong>Email:</strong> {{ $booking->user->email }}</p>
                <p><strong>Phone:</strong> {{ $booking->user->phone ?? 'Not Provided' }}</p>
                <p><strong>Address:</strong> {{ $booking->user->address ?? 'Not Provided' }}</p>
            </div>

            <div>
                <h2 class="text-lg font-semibold mb-2">Booking Info</h2>

                <p>
                    <strong>Status:</strong>
                    <span class="font-semibold
                        {{ $booking->status == 'Confirmed' ? 'text-green-600' :
                           ($booking->status == 'Cancelled' ? 'text-red-600' : 'text-yellow-600') }}">
                        {{ $booking->status }}
                    </span>
                </p>

                <p><strong>Travel Date:</strong> {{ $booking->travel_date }}</p>
            </div>

        </div>

        <!-- PACKAGE -->
        <div class="mt-8">

            <h2 class="text-lg font-semibold mb-3">Package Details</h2>

            <div class="border rounded-lg overflow-hidden">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Package</th>
                            <th>Location</th>
                            <th>Persons</th>
                            <th>Price / Person</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr class="border-t">
                            <td class="p-3">{{ $booking->package->title }}</td>
                            <td>{{ $booking->package->location }}</td>
                            <td>{{ $booking->persons }}</td>
                            <td>₹{{ $booking->package->price }}</td>
                            <td class="font-bold text-orange-500">
                                ₹{{ $booking->total_price }}
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </div>

        
        <div class="mt-6 flex justify-end">

            <div class="w-72 bg-gray-50 p-4 rounded">

                <div class="flex justify-between font-bold text-lg">
                    <span>Total Paid</span>
                    <span class="text-orange-500">
                        ₹{{ $booking->total_price }}
                    </span>
                </div>

            </div>

        </div>

       
       @if($booking->status == 'Cancelled')

<div class="bg-red-100 border border-red-300 p-5 rounded mt-6">

    <h3 class="text-red-600 font-bold text-lg mb-2">
        Booking Cancelled ❌
    </h3>

    <p class="text-sm">
        ₹600 per person deducted
    </p>

    <p class="font-semibold text-lg mt-1">
        Refund Amount: ₹{{ $booking->refund_amount }}
    </p>

    <p class="text-xs text-gray-600 mt-2">
        Refund will be processed within 7 days
    </p>

</div>

@endif

       
        <div class="mt-10 border-t pt-4 text-center">

            <p class="text-gray-500 text-sm">
                Thank you for booking with TravelGo ✈️
            </p>

            <button onclick="window.print()"
                class="mt-4 bg-orange-500 text-white px-6 py-2 rounded hover:bg-orange-600 transition">
                Print Invoice
            </button>

        </div>

    </div>

</div>

@endsection