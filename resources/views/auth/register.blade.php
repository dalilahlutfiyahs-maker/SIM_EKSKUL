<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">

    <div class="flex w-4/5 max-w-6xl h-[650px] shadow-2xl rounded-2xl overflow-hidden">
        <!-- Bagian Kiri (Gambar) -->
        <div class="hidden md:flex w-1/2 bg-cover bg-center" style="background-image: url('{{ asset('img/ekskul.jpeg') }}');">
            <div class="h-full w-full bg-black bg-opacity-40 flex items-center justify-center">
                <h1 class="text-white text-4xl font-bold px-8 text-center">Daftar Akun<br>Manajemen Ekstrakurikuler</h1>
            </div>
        </div>

        <!-- Bagian Kanan (Form Register) -->
        <div class="w-full md:w-1/2 bg-gray-800 bg-opacity-95 p-12 flex flex-col justify-center">
            <h1 class="text-3xl text-white mb-6 font-semibold text-center">REGISTER</h1>

            <!-- Tampilkan Error -->
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-600 rounded">
                    <ul class="text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-4">
                    <input type="text" name="name" placeholder="Name" value="{{ old('name') }}"
                        class="w-full p-3 rounded-full border border-blue-400 bg-transparent text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required autofocus>
                </div>
                <div class="mb-4">
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                        class="w-full p-3 rounded-full border border-blue-400 bg-transparent text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required>
                </div>
                <div class="mb-4">
                    <select name="role" required
                        class="w-full p-3 rounded-full border border-blue-400 bg-gray-900 text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="" disabled selected class="text-gray-400">Pilih Role</option>
                        <option value="admin" class="text-gray-800">Admin</option>
                        <option value="guru" class="text-gray-800">Guru</option>
                        <option value="siswa" class="text-gray-800">Siswa</option>
                    </select>
                </div>
                <div class="mb-4">
                    <input type="password" name="password" placeholder="Password"
                        class="w-full p-3 rounded-full border border-blue-400 bg-transparent text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required>
                </div>
                <div class="mb-8">
                    <input type="password" name="password_confirmation" placeholder="Confirm Password"
                        class="w-full p-3 rounded-full border border-blue-400 bg-transparent text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required>
                </div>
                <button type="submit"
                    class="w-full p-3 rounded-full border border-blue-400 text-white hover:bg-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 text-lg">
                    Register
                </button>
            </form>

            <div class="flex justify-between mt-5 text-sm text-white">
                <a href="{{ route('login') }}" class="hover:underline">Login</a>
                <a href="{{ route('password.request') }}" class="hover:underline">Forgot password?</a>
            </div>
        </div>
    </div>

</body>
</html>
