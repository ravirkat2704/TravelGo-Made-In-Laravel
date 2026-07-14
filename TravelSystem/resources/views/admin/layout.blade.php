<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    @vite(['resources/css/app.css'])
</head>

<body class="flex">

<!-- SIDEBAR -->
<div class="w-64 bg-black text-white min-h-screen p-5">

    <h2 class="text-xl font-bold mb-6 text-orange-400">
        TravelGo Admin
    </h2>

    <nav class="space-y-2">

        <a href="/admin/dashboard"
           class="block px-3 py-2 rounded hover:bg-gray-800 hover:text-orange-400">
            Dashboard
        </a>

        <a href="/admin/packages"
           class="block px-3 py-2 rounded hover:bg-gray-800 hover:text-orange-400">
            Packages
        </a>

        <a href="/admin/bookings"
           class="block px-3 py-2 rounded hover:bg-gray-800 hover:text-orange-400">
            Bookings
        </a>

        <a href="/admin/users"
           class="block px-3 py-2 rounded hover:bg-gray-800 hover:text-orange-400">
            Users
        </a>

        <a href="/admin-logout"
           class="block px-3 py-2 text-red-400 hover:text-red-500">
            Logout
        </a>

    </nav>

</div>

<!-- MAIN -->
<div class="flex-1">
    @yield('content')
</div>

</body>
</html>