<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - MKP</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans antialiased min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">

    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-2xl border-t-4 border-mkp-blue">
        <div class="text-center">
            <!-- Logo Sederhana MKP -->
            <div class="w-16 h-16 bg-mkp-blue rounded-full flex items-center justify-center text-white font-extrabold text-2xl mx-auto mb-3 shadow-inner border-2 border-mkp-pink">
                MKP
            </div>
            <h2 class="text-2xl font-extrabold text-mkp-black">Portal Pengurus MKP</h2>
            <p class="mt-1 text-sm text-gray-500">Silakan login untuk mengakses Dashboard Admin</p>
        </div>

        <!-- Notifikasi Error -->
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative text-sm" role="alert">
                <strong class="font-bold">Login Gagal!</strong>
                <span class="block sm:inline">{{ $errors->first() }}</span>
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative text-sm" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <form class="mt-8 space-y-6" action="/login" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Admin</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="admin@mkp.com" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-mkp-blue focus:border-mkp-blue sm:text-sm">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" name="password" type="password" required placeholder="••••••••" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-mkp-blue focus:border-mkp-blue sm:text-sm">
                </div>
            </div>

            <div>
                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-md text-sm font-bold text-white bg-mkp-blue hover:bg-blue-700 focus:outline-none transition duration-150">
                    Masuk ke Sistem
                </button>
            </div>
        </form>
    </div>

</body>
</html>
