<x-app-layout>
    <!-- Wrapper Alpine.js untuk mengatur modal & nomor pertemuan otomatis -->
    <div x-data="{
            openCourseModal: false,
            openNoteModal: false,
            hasTask: false,
            selectedCourseId: '{{ $courses->first()->id ?? '' }}',
            nextMeetings: @js($courses->mapWithKeys(fn($c) => [$c->id => $c->notes_count + 1])),
            get autoMeetingNumber() {
                return this.nextMeetings[this.selectedCourseId] || 1;
            }
        }">

        <!-- Notifikasi Sukses / Error Validasi -->
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between">
                <span>✅ {{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                <p class="font-semibold mb-1">Ada sedikit yang perlu dicek:</p>
                <ul class="list-disc list-inside text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Header Sapaan & Tombol Aksi Utama -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Halo, {{ Auth::user()->name }}! 👋 Siap catat materi hari ini?
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Santai aja, titip 2–3 poin inti biar nggak lupa sebelum pertemuan berikutnya.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <button @click="openCourseModal = true" type="button"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium text-sm transition">
                    + Mata Kuliah
                </button>

                @if ($courses->isNotEmpty())
                    <button @click="openNoteModal = true" type="button"
                        class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm shadow-sm transition">
                        + Catat Cepat
                    </button>
                @endif
            </div>
        </div>

        <!-- ZONA ATAS: Kartu Kilas Balik Pertemuan Lalu -->
        <div class="mb-8">
            @if ($latestNote)
                <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">💡</span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-amber-800">
                                Kilas Balik Pertemuan Lalu
                            </span>
                        </div>

                        @php
                            $badgeStyle = match($latestNote->understanding_level) {
                                'paham' => 'bg-emerald-100 text-emerald-800',
                                'lumayan' => 'bg-amber-100 text-amber-800',
                                'review' => 'bg-orange-100 text-orange-800',
                            };
                            $badgeLabel = match($latestNote->understanding_level) {
                                'paham' => '😊 Paham',
                                'lumayan' => '🤔 Lumayan',
                                'review' => '📌 Perlu Review',
                            };
                        @endphp
                        <span class="text-xs font-medium px-3 py-1 rounded-full {{ $badgeStyle }}">
                            {{ $badgeLabel }}
                        </span>
                    </div>

                    <p class="text-xs text-slate-500 mb-1">
                        {{ $latestNote->course->name }} • Pertemuan ke-{{ $latestNote->meeting_number }}
                    </p>
                    <h2 class="text-lg font-bold text-slate-900 mb-3">{{ $latestNote->title }}</h2>

                    <ul class="space-y-1.5 text-sm text-slate-700">
                        @foreach ($latestNote->key_points as $point)
                            <li class="flex items-start gap-2">
                                <span class="text-amber-500 font-bold">•</span>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-6 text-center">
                    <p class="text-sm text-slate-500">
                        Belum ada catatan untuk ditampilkan di <strong>Kilas Balik</strong>. Tambahkan mata kuliah lalu buat catatan pertamamu!
                    </p>
                </div>
            @endif
        </div>

        <!-- ZONA BAWAH: Katalog Mata Kuliah (Kiri) & Pengingat Tugas (Kanan) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Katalog Mata Kuliah (2 Kolom) -->
            <div class="lg:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">📚 Katalog Mata Kuliah</h2>
                    <span class="text-xs text-slate-400">Progress santai, tanpa streak</span>
                </div>

                @if ($courses->isEmpty())
                    <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center">
                        <p class="text-slate-600 font-medium mb-1">Katalog mata kuliahmu masih kosong</p>
                        <p class="text-sm text-slate-400 mb-4">Mulai dengan menambahkan 1 mata kuliah semester ini.</p>
                        <button @click="openCourseModal = true" type="button"
                            class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                            + Tambah Mata Kuliah Pertama
                        </button>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($courses as $course)
                            @php
                                $percent = min(100, round(($course->notes_count / max(1, $course->total_meetings)) * 100));
                            @endphp
                            <div class="rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col justify-between transition hover:shadow-md"
                                 style="background-color: {{ $course->color_tag }}40;">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-bold text-slate-900 text-base">{{ $course->name }}</h3>
                                        <span class="w-3 h-3 rounded-full shrink-0 mt-1.5 border border-black/10"
                                              style="background-color: {{ $course->color_tag }};"></span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $course->lecturer ?: 'Dosen belum diisi' }}
                                    </p>
                                </div>

                                <div class="mt-5">
                                    <div class="flex justify-between text-xs font-medium text-slate-600 mb-1.5">
                                        <span>{{ $course->notes_count }} / {{ $course->total_meetings }} Pertemuan</span>
                                        <span>{{ $percent }}%</span>
                                    </div>
                                    <div class="w-full bg-white/80 rounded-full h-2 overflow-hidden">
                                        <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $percent }}%"></div>
                                    </div>

                                    <div class="mt-4 pt-3 border-t border-slate-200/60 flex items-center justify-between">
                                        <button @click="selectedCourseId = '{{ $course->id }}'; openNoteModal = true" type="button"
                                            class="text-xs font-semibold text-blue-700 hover:underline">
                                            + Catat Pertemuan {{ $course->notes_count + 1 }}
                                        </button>
                                        <span class="text-xs text-slate-400">Detail (Tahap 2.4)</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Pengingat Tugas Menyatu (1 Kolom) -->
            <div>
                <h2 class="text-lg font-bold text-slate-900 mb-4">📝 Pengingat Tugas</h2>

                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    @if ($tasks->isEmpty())
                        <p class="text-sm text-slate-400 text-center py-6">
                            Belum ada tanggungan tugas. Santai dulu! ☕
                        </p>
                    @else
                        <div class="space-y-3">
                            @foreach ($tasks as $task)
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                                    <p class="text-sm font-semibold text-slate-800">{{ $task->title }}</p>
                                    <div class="flex items-center justify-between mt-2 text-xs text-slate-500">
                                        <span>{{ $task->course->name }} (P{{ $task->note->meeting_number }})</span>
                                        @if ($task->due_date)
                                            <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 font-medium">
                                                {{ $task->due_date->format('d M') }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">Tanpa deadline</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <!-- MODAL 1: Tambah Mata Kuliah -->
        <div x-show="openCourseModal" style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.away="openCourseModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Tambah Mata Kuliah</h3>
                    <button @click="openCourseModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>

                <form method="POST" action="{{ route('courses.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nama Mata Kuliah *</label>
                        <input type="text" name="name" required placeholder="Contoh: Pemrograman Web"
                            class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nama Dosen (Opsional)</label>
                        <input type="text" name="lecturer" placeholder="Boleh dikosongkan"
                            class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Target Pertemuan</label>
                            <input type="number" name="total_meetings" value="14" min="1" max="32" required
                                class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Warna Kartu</label>
                            <select name="color_tag" class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="#DBEAFE">Biru Lembut</option>
                                <option value="#DCFCE7">Hijau Sage</option>
                                <option value="#FEF3C7">Kuning Hangat</option>
                                <option value="#F3E8FF">Ungu Pastel</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end gap-2">
                        <button @click="openCourseModal = false" type="button"
                            class="px-4 py-2 rounded-xl text-sm text-slate-600 hover:bg-slate-100">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium">Simpan ke Katalog</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 2: Form Catat Cepat (Micro-Note) -->
        <div x-show="openNoteModal" style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4 overflow-y-auto">
            <div @click.away="openNoteModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl my-8">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">⚡ Catat Cepat Materi</h3>
                        <p class="text-xs text-slate-500">Cukup poin intinya aja, nggak perlu panjang-panjang.</p>
                    </div>
                    <button @click="openNoteModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>

                <form method="POST" action="{{ route('notes.store') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-slate-700">Mata Kuliah</label>
                            <select name="course_id" x-model="selectedCourseId" required
                                class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-700">Pertemuan ke-</label>
                            <input type="number" name="meeting_number" :value="autoMeetingNumber" min="1" required
                                class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700">Judul Topik Hari Ini *</label>
                        <input type="text" name="title" required placeholder="Contoh: Konsep MVC & Routing Laravel"
                            class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1.5">2–3 Poin Inti Materi *</label>
                        <div class="space-y-2">
                            <input type="text" name="key_points[]" required placeholder="Poin 1 (wajib)"
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <input type="text" name="key_points[]" placeholder="Poin 2 (opsional)"
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <input type="text" name="key_points[]" placeholder="Poin 3 (opsional)"
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1.5">Seberapa Paham Hari Ini?</label>
                        <div class="grid grid-cols-3 gap-2 text-xs font-medium">
                            <label class="cursor-pointer">
                                <input type="radio" name="understanding_level" value="paham" class="peer sr-only">
                                <div class="text-center py-2 px-3 rounded-xl border border-slate-200 peer-checked:bg-emerald-50 peer-checked:border-emerald-500 peer-checked:text-emerald-800">
                                    😊 Paham
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="understanding_level" value="lumayan" checked class="peer sr-only">
                                <div class="text-center py-2 px-3 rounded-xl border border-slate-200 peer-checked:bg-amber-50 peer-checked:border-amber-500 peer-checked:text-amber-800">
                                    🤔 Lumayan
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="understanding_level" value="review" class="peer sr-only">
                                <div class="text-center py-2 px-3 rounded-xl border border-slate-200 peer-checked:bg-orange-50 peer-checked:border-orange-500 peer-checked:text-orange-800">
                                    📌 Perlu Review
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Toggle Tugas Menyatu -->
                    <div class="pt-2 border-t border-slate-100">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="has_task" value="1" x-model="hasTask"
                                class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm font-medium text-slate-700">Ada tugas dari pertemuan ini?</span>
                        </label>

                        <div x-show="hasTask" x-transition class="mt-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-700">Nama / Deskripsi Tugas *</label>
                                <input type="text" name="task_title" placeholder="Contoh: Buat migration tabel mahasiswa"
                                    class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700">Deadline (Opsional)</label>
                                <input type="date" name="due_date"
                                    class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end gap-2">
                        <button @click="openNoteModal = false" type="button"
                            class="px-4 py-2 rounded-xl text-sm text-slate-600 hover:bg-slate-100">Batal</button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium shadow-sm">Simpan Catatan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>