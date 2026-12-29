<!DOCTYPE html>
<html lang="id" class="h-full bg-green-800">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – LAZ Persis KLP Banjaran</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/lazpersis-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased bg-gradient-to-br from-green-900 via-green-800 to-green-700 flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        {{-- Logo / Brand --}}
        <div class="text-center mb-8">
            <div class="inline-block rounded-2xl overflow-hidden bg-black px-4 py-2.5 shadow-xl ring-2 ring-yellow-400/70 mb-4">
                <img src="{{ asset('images/lazpersis-logo.jpg') }}" alt="Logo LAZ Persis" class="h-14 w-auto object-contain mx-auto">
            </div>
            <h1 class="text-2xl font-bold text-white">LAZ Persis KLP Banjaran</h1>
            <p class="text-yellow-300 text-sm font-medium mt-1">Sistem Pengelolaan Zakat, Infaq, &amp; Sedekah</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Masuk ke Sistem</h2>

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition text-sm">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-green-600">
                    <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
                </div>

                <button type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-2.5 rounded-xl transition-colors duration-150 text-sm shadow">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-green-400 text-xs mt-6">
            &copy; {{ date('Y') }} LAZ Persis KLP Banjaran. Hak cipta dilindungi.
        </p>
    </div>
</body>
</html>
