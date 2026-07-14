@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-cover bg-center"
     style="background-image: url('{{ asset('images/login-bg.jpg') }}');">

    
    <div class="absolute inset-0 bg-black opacity-50"></div>

   
    <div class="relative bg-white/90 backdrop-blur-md shadow-xl rounded-2xl p-8 w-full max-w-md">

        
        <h1 class="text-3xl font-bold text-center text-orange-500 mb-2">
            TravelGo ✈️
        </h1>

        <p class="text-center text-gray-600 mb-6">
            Explore the world with us
        </p>

        
        @if(session('error'))
        <div class="bg-red-100 text-red-600 p-2 rounded mb-3 text-sm">
            {{ session('error') }}
        </div>
        @endif

        
        <form method="POST" action="{{ route('login') }}">
            @csrf

            
            <div class="mb-4">
                <label class="text-sm font-semibold">Email</label>
                <input type="email" name="email"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400"
                    required>
            </div>

            
            <div class="mb-4">
                <label class="text-sm font-semibold">Password</label>
                <input type="password" name="password"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400"
                    required>
            </div>

            
            <div class="flex justify-between items-center mb-4 text-sm">
                <label>
                    <input type="checkbox" name="remember"> Remember me
                </label>
            </div>

            
            <button class="w-full bg-orange-500 text-white py-3 rounded-lg hover:bg-orange-600 transition">
                Login
            </button>

            
            <p class="text-center text-sm mt-4">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-orange-500 font-semibold">
                    Register
                </a>
            </p>

        </form>

    </div>

</div>

@endsection