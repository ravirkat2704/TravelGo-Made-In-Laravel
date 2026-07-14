<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

<div class="min-h-screen flex items-center justify-center bg-cover bg-center"
     style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');">

    <div class="absolute inset-0 bg-black/70"></div>
    <div class="relative bg-white/90 backdrop-blur-md p-8 rounded-2xl shadow-xl w-full max-w-md">
      <h2 class="text-3xl font-bold text-center text-black mb-2">
            Admin Panel 🔐
        </h2>
        <p class="text-center text-gray-600 mb-6">
            Secure access only
        </p>

        @if(session('error'))
        <div class="bg-red-100 text-red-600 p-2 rounded mb-3 text-sm">
            {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="/admin-login">
            @csrf

            <div class="mb-4">
                <label class="text-sm font-semibold">Email</label>
                <input type="email" name="email"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-black"
                    required>
            </div>

            <div class="mb-4 relative">
                <label class="text-sm font-semibold">Password</label>

                <input type="password" id="password" name="password"
                    class="w-full border rounded-lg px-3 py-2 pr-10 focus:ring-2 focus:ring-black"
                    required>

                <span onclick="togglePassword()"
                      class="absolute right-3 top-9 cursor-pointer text-gray-600">
                    👁️
                </span>
            </div>

            <button class="w-full bg-black text-white py-3 rounded-lg hover:bg-gray-800 transition">
                Login as Admin
            </button>
        </form>
    </div>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById('password');

    if (pass.type === "password") {
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}
</script>

</body>
</html>