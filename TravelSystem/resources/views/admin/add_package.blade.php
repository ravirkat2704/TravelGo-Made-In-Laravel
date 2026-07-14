@extends('admin.layout')

@section('content')

<div class="min-h-screen bg-gray-100 py-10">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">
            Add New Package ✈️
        </h1>
        <div class="bg-white shadow-xl rounded-2xl p-8">

            <form method="POST" action="/admin/add-package" enctype="multipart/form-data">
                @csrf
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Title</label>
                        <input type="text" name="title"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 outline-none"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Location</label>
                        <input type="text" name="location"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 outline-none"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Price (₹)</label>
                        <input type="number" name="price"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 outline-none"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Duration (Days)</label>
                        <input type="number" name="duration"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 outline-none"
                            required>
                    </div>
                </div>
                <div class="mt-6">
                    <label class="block text-sm font-semibold mb-1">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 outline-none"
                        required></textarea>
                </div>
                <div class="mt-6">
                    <label class="block text-sm font-semibold mb-1">Itinerary</label>
                    <textarea name="itinerary" rows="4"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 outline-none"
                        placeholder="Day 1: ...&#10;Day 2: ..."
                        required></textarea>
                </div>
                <div class="mt-6">
                    <label class="block text-sm font-semibold mb-2">
                        Upload Images (Max 2)
                    </label>
                    <img id="preview" class="mt-3 w-40 hidden rounded">

                    <input type="file" name="images[]" multiple
                        class="block w-full text-sm border p-2 rounded-lg cursor-pointer">
                </div>

                <div class="mt-8">
                    <button type="submit"
                        class="bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 transition w-full md:w-auto">
                        Add Package
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>
<script>
document.querySelector('input[type="file"]').onchange = function(e){
    let file = e.target.files[0];
    if(file){
        let reader = new FileReader();
        reader.onload = function(){
            let img = document.getElementById('preview');
            img.src = reader.result;
            img.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}
</script>

@endsection