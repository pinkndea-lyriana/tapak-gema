<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — TapakGema</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        
        <!-- Sisi Kiri: Pengenalan Ringkas & Filosofi Anti-Mengekang -->
        <div class="md:w-1/2 bg-blue-50/70 border-b md:border-b-0 md:border-r border-slate-200 p-8 md:p-14 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 text-blue-600 font-bold text-xl">
                    <span>📝 TapakGema</span>
                </div>
                <span class="inline-block mt-3 text-xs font-medium bg-white text-slate-600 px-3 py-1 rounded-full border border-slate-200">
                    Catatan Kuliah Minimalis
                </span>

                <h1 class="mt-8 text-2xl md:text-3xl font-bold text-slate-900 leading-snug">
                    Titip 2–3 poin materi kuliahmu hari ini, tanpa beban streak.
                </h1>
                <p class="mt-3 text-slate-600 text-sm md:text-base leading-relaxed">
                    Dirancang ringan untuk mahasiswa yang malas menulis catatan panjang atau sering lupa membaca ulang materi sebelum pertemuan berikutnya.
                </p>

                <!-- 3 Nilai Utama -->
                <div class="mt-8 space-y-4 text-sm text-slate-700">
                    <div class="flex items-start gap-3">
                        <span class="bg-white p-1.5 rounded-lg border border-slate-200">⚡</span>
                        <div>
                            <p class="font-semibold text-slate-900">Micro-Note di Bawah 1 Menit</p>
                            <p class="text-slate-500">Cukup judul topik, 3 poin inti, dan indikator tingkat paham.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="bg-white p-1.5 rounded-lg border border-slate-200">💡</span>
                        <div>
                            <p class="font-semibold text-slate-900">Kartu Kilas Balik Otomatis</p>
                            <p class="text-slate-500">Mengingatkan materi pertemuan lalu begitu beranda dibuka.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="bg-white p-1.5 rounded-lg border border-slate-200">🔗</span>
                        <div>
                            <p class="font-semibold text-slate-900">Tugas Menyatu & Share Link</p>
                            <p class="text-slate-500">Tugas otomatis tercatat dan ringkasan bisa dibagikan ke teman kelas.</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="mt-10 text-xs text-slate-400">
                Catat pelan-pelan, biar ilmunya tetap bergema.
            </p>
        </div>

        <!-- Sisi Kanan: Form Login -->
        <div class="md:w-1/2 flex items-center justify-center p-8 md:p-14 bg-white">
            <div class="w-full max-w-md">
                <h2 class="text-2xl font-bold text-slate-900">Selamat datang kembali</h2>
                <p class="text-sm text-slate-500 mt-1">Masuk untuk melanjutkan catatan perkuliahanmu.</p>

                <!-- Pesan Status Session (misal setelah reset password) -->
                @if (session('status'))
                    <div class="mt-4 p-3 rounded-lg bg-emerald-50 text-emerald-700 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
                    @csrf

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email Kampus / Pribadi</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="mt-1.5 w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-4 py-2.5"
                            placeholder="nama@mahasiswa.ac.id">
                        @error('email')
                            <p class="mt-1 text-xs text-amber-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Input Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                        <input id="password" type="password" name="password" required
                            class="mt-1.5 w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-4 py-2.5"
                            placeholder="••••••••">
                        @error('password')
                            <p class="mt-1 text-xs text-amber-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span>Ingat perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-xl transition shadow-sm text-sm">
                        Masuk ke Ruang Catatan
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:underline">Daftar sekarang</a>
                </p>
            </div>
        </div>

    </div>
</body>
</html>