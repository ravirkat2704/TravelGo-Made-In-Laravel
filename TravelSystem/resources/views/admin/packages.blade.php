@extends('admin.layout')

@section('content')

@if(session('success'))
<div class="bg-green-100 text-green-700 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<div class="p-6">

    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">Packages Management ✈️</h1>

        <a href="/admin/add-package"
           class="bg-black text-white px-4 py-2 rounded">
            + Add Package
        </a>
    </div>

    <div class="grid md:grid-cols-2 gap-6">

        @foreach($packages as $p)

        <div class="bg-white p-5 rounded-xl shadow">

            
            @if($p->image1)
                <img src="{{ asset($p->image1) }}"
                     class="w-full h-40 object-cover rounded mb-3">
            @endif

            <h2 class="font-bold text-lg">{{ $p->title }}</h2>

            <p class="text-gray-500 text-sm">
                {{ $p->location }}
            </p>

            <div class="flex justify-between mt-2">
                <span class="text-orange-500 font-bold">
                    ₹{{ $p->price }}
                </span>
                <span class="text-sm text-gray-400">
                    {{ $p->duration }} Days
                </span>
            </div>

            <div class="flex gap-2 mt-4">

                <a href="/admin/edit-package/{{ $p->id }}"
                   class="bg-blue-500 text-white px-3 py-1 rounded w-full text-center">
                   Edit
                </a>

                <a href="/admin/delete-package/{{ $p->id }}"
                   class="bg-red-500 text-white px-3 py-1 rounded w-full text-center"
                   onclick="return confirm('Delete?')">
                   Delete
                </a>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection