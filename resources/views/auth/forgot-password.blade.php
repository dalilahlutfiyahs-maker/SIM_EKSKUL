<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">

    <div class="flex w-4/5 max-w-6xl h-[650px] shadow-2xl rounded-2xl overflow-hidden">
        <!-- Bagian Kiri (Gambar) -->
        <div class="hidden md:flex w-1/2 bg-cover bg-center" style="background-image: url('{{ asset('img/ekskul.jpeg') }}');">
            <div class="h-full w-full bg-black bg-opacity-40 flex items-center justify-center">
                <h1 class="text-white text-4xl font-bold px-8 text-center">
                    Reset Password<br>Manajemen Ekstrakurikuler
                </h1>
            </div>
        </div>

        <!-- Bagian Kanan (Form Forgot Password) -->
        <div class="w-full md:w-1/2 bg-gray-800 bg-opacity-95 p-12 flex flex-col justify-center">
            <h1 class="text-3xl text-white mb-4 font-semibold text-center">Forgot Password</h1>
            <p class="text-white mb-6 text-center text-sm">Please enter your email address to receive a password reset link.</p>

            @if (session('status'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-6">
                    <input type="email" name="email" placeholder="Email"
                        class="w-full p-3 rounded-full border border-blue-400 bg-transparent text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required autofocus>
                </div>
                <button type="submit"
                    class="w-full p-3 rounded-full border border-blue-400 text-white hover:bg-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 text-lg">
                    Send Password Reset Link
                </button>
            </form>

            <div class="flex justify-between mt-6 text-sm text-white">
                <a href="{{ route('login') }}" class="hover:underline">Login</a>
                <a href="{{ route('register') }}" class="hover:underline">Register</a>
            </div>
        </div>
    </div>

</body>
</html>
