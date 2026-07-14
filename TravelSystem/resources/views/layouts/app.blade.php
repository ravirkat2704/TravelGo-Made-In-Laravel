<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelGo</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine JS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

</head>

<body class="bg-gray-100 text-gray-800">
@if(session('success'))
<div id="successBox"
     class="fixed top-5 right-5 bg-green-500 text-white px-6 py-3 rounded shadow-lg z-50">

    {{ session('success') }}

</div>

<script>
    setTimeout(() => {
        document.getElementById('successBox').style.display = 'none';
    }, 2000);
</script>
@endif
<!-- 🔥 NAVBAR -->
<nav class="bg-white shadow-md">

    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- LOGO -->
        <a href="/" class="text-2xl font-bold text-orange-500">
            TravelGo
        </a>

        <!-- MENU -->
        <div class="hidden md:flex space-x-6 items-center">

            <a href="/" class="hover:text-orange-500 transition">Home</a>
            <a href="/packages" class="hover:text-orange-500 transition">Packages</a>
            <a href="/my-bookings" class="hover:text-orange-500 transition">My Bookings</a>

            @auth
            <!-- PROFILE DROPDOWN -->
            <div x-data="{ open:false }" class="relative">

                <button @click="open = !open"
                    class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600 transition">
                    {{ auth()->user()->name }}
                </button>

                <div x-show="open" @click.outside="open=false"
                    class="absolute right-0 mt-2 bg-white shadow-lg rounded w-44">

                    <a href="/profile"
                       class="block px-4 py-2 hover:bg-gray-100">
                       Profile
                    </a>

                    <form method="POST" action="/logout">
                        @csrf
                        <button class="w-full text-left px-4 py-2 hover:bg-gray-100">
                            Logout
                        </button>
                    </form>

                </div>
            </div>
            @else
            <div class="flex items-center gap-3">

                <a href="/login"
                class="px-4 py-2 border border-orange-500 text-orange-500 rounded hover:bg-orange-500 hover:text-white transition">
                    Login
                </a>

                <a href="/register"
                class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600 transition">
                    Register
                </a>

            </div>
            @endauth

        </div>

    </div>

</nav>


<!-- 🔥 SUCCESS TOAST -->
@if(session('success'))
<div x-data="{ show:true }"
     x-show="show"
     x-init="setTimeout(()=>show=false,3000)"
     class="fixed top-5 right-5 bg-green-500 text-white px-6 py-3 rounded shadow-lg z-50">

    {{ session('success') }}

</div>
@endif


<!-- 🔥 MAIN CONTENT (FADE-IN) -->
<div x-data x-init="$el.classList.add('opacity-100')" 
     class="opacity-0 transition duration-700">

    @yield('content')

</div>


<!-- 🔥 FOOTER -->
<footer class="bg-black text-white py-10 mt-10">

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-8">

        <!-- BRAND -->
        <div>
            <h3 class="font-bold text-xl mb-2">TravelGo</h3>
            <p class="text-gray-400 text-sm">
                Explore the world with comfort and ease.
            </p>
        </div>

        <!-- LINKS -->
        <div>
            <h3 class="font-semibold mb-2">Quick Links</h3>
            <ul class="text-gray-400 text-sm space-y-1">
                <li><a href="/" class="hover:text-white">Home</a></li>
                <li><a href="/packages" class="hover:text-white">Packages</a></li>
                <li><a href="/my-bookings" class="hover:text-white">My Bookings</a></li>
            </ul>
        </div>

        <!-- CONTACT -->
        <div>
            <h3 class="font-semibold mb-2">Contact</h3>
            <p class="text-gray-400 text-sm">
                support@travelgo.com <br>
                +91 9265150356 <br>
                Anand, Gujarat, India
            </p>
        </div>

    </div>

    <p class="text-center text-gray-500 text-sm mt-8">
        © 2026 TravelGo. All rights reserved.
    </p>

</footer>

</body>
</html>