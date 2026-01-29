<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Ngekos</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <h1 class="text-xl font-bold text-primary">
                Ngekos
            </h1>

            <a
                href="{{ url('/administrator/login') }}"
                class="inline-flex items-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary/90 transition"
            >
                Login Admin
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="text-4xl font-bold leading-tight">
                Cari Kos Nyaman <br>
                dengan Mudah & Cepat
            </h2>

            <p class="mt-4 text-gray-600 leading-5">
                Temukan kos terbaik di berbagai kota dengan fasilitas lengkap
                dan harga terjangkau.
            </p>

            <a
                href="#"
                class="inline-block mt-6 rounded-md bg-primary px-6 py-3 text-white font-semibold hover:bg-primary/90 transition"
            >
                Jelajahi Sekarang
            </a>
        </div>

        <!-- Placeholder Image -->
        <div class="flex justify-center">
            <div class="w-md h-64 rounded-xl bg-gray-200 flex items-center justify-center text-gray-500 text-sm shadow">
                Gambar Kos
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t bg-white">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center text-sm text-gray-500">
            © {{ date('Y') }} Ngekos. All rights reserved.
        </div>
    </footer>

</body>
</html>
