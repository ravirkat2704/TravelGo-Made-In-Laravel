@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto py-10">

<h1 class="text-3xl font-bold mb-6">Explore Packages ✈️</h1>

<div class="grid md:grid-cols-3 gap-6">

@foreach($packages as $p)

<div class="bg-white rounded-xl shadow p-4">

    
    @if($p->image1)
        <img src="{{ asset($p->image1) }}"
             class="w-full h-40 object-cover rounded mb-3">
    @endif

    <h2 class="font-bold text-lg">{{ $p->title }}</h2>

    <p class="text-gray-500 text-sm">{{ $p->location }}</p>

    <div class="flex justify-between mt-3">
        <span class="text-orange-500 font-bold">
            ₹{{ $p->price }} / per person
        </span>
        <span class="text-sm text-gray-400">
            {{ $p->duration }} Days
        </span>
    </div>

    <a href="/package/{{ $p->id }}"
       class="block bg-orange-500 text-white text-center py-2 mt-4 rounded">
        View Details
    </a>

</div>

@endforeach

</div>

</div>

@endsection