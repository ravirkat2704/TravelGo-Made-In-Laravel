@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 py-10">

    <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-6">

       
        <div class="bg-white p-6 rounded-xl shadow">

            <h2 class="text-xl font-bold mb-4">Profile Details 👤</h2>

            @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            <form method="POST" action="/profile/update">
                @csrf

                
                <div class="mb-4">
                    <label class="text-sm font-semibold">Full Name</label>
                    <input type="text" name="name"
                        value="{{ auth()->user()->name }}"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">
                </div>

                
                <div class="mb-4">
                    <label class="text-sm font-semibold">Email</label>
                    <input type="email" name="email"
                        value="{{ auth()->user()->email }}"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">
                </div>

                
                <div class="mb-4">
                    <label class="text-sm font-semibold">Phone</label>
                    <input type="text" name="phone"
                        value="{{ auth()->user()->phone }}"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">
                </div>

               
                <div class="mb-4">
                    <label class="text-sm font-semibold">Address</label>
                    <textarea name="address"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">{{ auth()->user()->address }}</textarea>
                </div>

                <button class="bg-orange-500 text-white px-6 py-2 rounded hover:bg-orange-600">
                    Update Profile
                </button>

            </form>

        </div>

        
        <div class="bg-white p-6 rounded-xl shadow">

            <h2 class="text-xl font-bold mb-4">Change Password 🔐</h2>

            <form method="POST" action="/profile/password">
                @csrf

               
                <div class="mb-4">
                    <label class="text-sm font-semibold">New Password</label>
                    <input type="password" id="password" name="password"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">
                </div>

                
                <div class="mb-2">
                    <label class="text-sm font-semibold">Confirm Password</label>
                    <input type="password" id="confirm_password"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400">
                </div>

               
                <p id="pass_msg" class="text-sm font-semibold mb-3"></p>

                <button id="submitBtn"
                    class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                    Update Password
                </button>

            </form>

        </div>

    </div>

</div>


<script>
const pass = document.getElementById('password');
const confirmPass = document.getElementById('confirm_password');
const msg = document.getElementById('pass_msg');
const btn = document.getElementById('submitBtn');

function checkPassword() {
    if (confirmPass.value === "") {
        msg.innerHTML = "";
        btn.disabled = true;
        return;
    }

    if (pass.value === confirmPass.value) {
        msg.innerHTML = "✅ Password Matched";
        msg.style.color = "green";
        btn.disabled = false;
    } else {
        msg.innerHTML = "❌ Password Not Matching";
        msg.style.color = "red";
        btn.disabled = true;
    }
}

pass.addEventListener('keyup', checkPassword);
confirmPass.addEventListener('keyup', checkPassword);
</script>

@endsection