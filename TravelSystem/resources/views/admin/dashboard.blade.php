@extends('admin.layout')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                TravelGo Admin Dashboard 🚀
            </h1>
            <p class="text-gray-500">
                Welcome back, Admin
            </p>
        </div>

        <div class="bg-white px-4 py-2 rounded shadow text-sm">
            {{ \Carbon\Carbon::now()->format('d M Y') }}
        </div>

    </div>

    <!-- STATS CARDS -->
    <div class="grid md:grid-cols-3 gap-6 mb-10">

        <!-- BOOKINGS -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow hover:scale-105 transition">

            <p class="text-sm">Total Bookings</p>
            <h2 class="text-3xl font-bold mt-2">{{ $totalBookings }}</h2>

        </div>

        <!-- REVENUE -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-xl shadow hover:scale-105 transition">

            <p class="text-sm">Total Revenue</p>
            <h2 class="text-3xl font-bold mt-2">₹{{ $revenue }}</h2>

        </div>

        <!-- USERS -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6 rounded-xl shadow hover:scale-105 transition">

            <p class="text-sm">Total Users</p>
            <h2 class="text-3xl font-bold mt-2">{{ $users }}</h2>

        </div>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="bg-white p-6 rounded-xl shadow mb-8">

        <h2 class="text-xl font-semibold mb-4">Quick Actions ⚡</h2>

        <div class="flex gap-4 flex-wrap">

            <a href="/admin/add-package"
               class="bg-black text-white px-5 py-2 rounded hover:bg-gray-800 transition">
               + Add Package
            </a>

            <a href="/admin/packages"
               class="bg-blue-500 text-white px-5 py-2 rounded hover:bg-blue-600 transition">
               Manage Packages
            </a>

            <a href="/admin/bookings"
               class="bg-green-500 text-white px-5 py-2 rounded hover:bg-green-600 transition">
               View Bookings
            </a>

        </div>

    </div>

    <!-- EXTRA SECTION (OPTIONAL BUT GOOD LOOK) -->
    <div class="bg-white p-6 rounded-xl shadow">

        <h2 class="text-xl font-semibold mb-4">System Overview</h2>

        <p class="text-gray-600 text-sm leading-relaxed">
            TravelGo Admin Panel allows you to manage packages, bookings, and users efficiently.
            Monitor your business performance, track revenue, and handle customer bookings
            seamlessly through this dashboard.
        </p>

    </div>

</div>

@endsection