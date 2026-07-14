@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-cover bg-center"
     style="background-image: url('{{ asset('images/login-bg.jpg') }}');">

    <!-- DARK OVERLAY -->
    <div class="absolute inset-0 bg-black/60"></div>

    <!-- CARD -->
    <div class="relative bg-white/90 backdrop-blur-md shadow-xl rounded-2xl p-8 w-full max-w-md">

        <!-- LOGO -->
        <h1 class="text-3xl font-bold text-center text-orange-500 mb-2">
            TravelGo ✈️
        </h1>

        <p class="text-center text-gray-600 mb-6">
            Create your travel account
        </p>

        <!-- VALIDATION ERRORS -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4 text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- NAME -->
            <div class="mb-4">
                <label class="text-sm font-semibold">Full Name</label>
                <input type="text" name="name"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400"
                    required>
            </div>

            <!-- EMAIL -->
            <div class="mb-4">
                <label class="text-sm font-semibold">Email</label>
                <input type="email" name="email"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400"
                    required>
            </div>

            <!-- PASSWORD -->
            <div class="mb-4">
                <label class="text-sm font-semibold">Password</label>
                <input type="password" name="password"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400"
                    required>
            </div>

            <!-- CONFIRM PASSWORD -->
            <div class="mb-4">
                <label class="text-sm font-semibold">Confirm Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400"
                    required>
            </div>

            <!-- BUTTON -->
            <button class="w-full bg-orange-500 text-white py-3 rounded-lg hover:bg-orange-600 transition">
                Create Account
            </button>

            <!-- LOGIN LINK -->
            <p class="text-center text-sm mt-4">
                Already have an account?
                <a href="{{ route('login') }}" class="text-orange-500 font-semibold">
                    Login
                </a>
            </p>

        </form>

    </div>

</div>

@endsection