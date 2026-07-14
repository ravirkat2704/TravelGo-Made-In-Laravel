@extends('admin.layout')

@section('content')

<div class="min-h-screen bg-gray-100 py-10">

    <div class="max-w-4xl mx-auto">

        <h1 class="text-3xl font-bold mb-6">
            Edit Package ✏️
        </h1>

        <div class="bg-white shadow-xl rounded-2xl p-8">

            <form method="POST" action="/admin/update-package/{{ $package->id }}" enctype="multipart/form-data">
                @csrf

                <div class="grid md:grid-cols-2 gap-6">

                    <div>
                        <label class="text-sm font-semibold">Title</label>
                        <input type="text" name="title" value="{{ $package->title }}"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">
                    </div>
                    
                    <div>
                        <label class="text-sm font-semibold">Location</label>
                        <input type="text" name="location" value="{{ $package->location }}"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">
                    </div>

                    <div>
                        <label class="text-sm font-semibold">Price (₹ / person)</label>
                        <input type="number" name="price" value="{{ $package->price }}"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Duration (Days)</label>
                        <input type="number" name="duration" value="{{ $package->duration }}"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">
                    </div>

                </div>
          
                <div class="mt-6">
                    <label class="text-sm font-semibold">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">{{ $package->description }}</textarea>
                </div>
               
                <div class="mt-6">
                    <label class="text-sm font-semibold">Itinerary</label>
                    <textarea name="itinerary" rows="4"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">{{ $package->itinerary }}</textarea>
                </div>

                <div class="mt-6">
                    <label class="text-sm font-semibold mb-2 block">Existing Images</label>

                    <div class="flex gap-4">
                        @if($package->image1)
                        <img src="{{ asset($package->image1) }}" class="w-32 h-24 object-cover rounded">
                        @endif

                        @if($package->image2)
                        <img src="{{ asset($package->image2) }}" class="w-32 h-24 object-cover rounded">
                        @endif
                    </div>
                </div>

               
                <div class="mt-6">
                    <label class="text-sm font-semibold">Replace Images</label>
                    <input type="file" name="images[]" multiple
                        class="w-full border p-2 rounded-lg">
                </div>

                
                <div class="mt-8">
                    <button class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition">
                        Update Package
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection