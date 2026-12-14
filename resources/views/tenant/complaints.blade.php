@extends('layouts.tenant')

@section('title', 'Keluhan & Perbaikan Fasilitas')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-kostay-primary/15 border border-kostay-primary/30 text-kostay-primary flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">Keluhan &amp; Perbaikan Fasilitas</h1>
                <p class="text-xs sm:text-sm text-kostay-subtext mt-0.5">
                    Laporkan kendala fasilitas kamar Anda dan pantau status penanganannya secara langsung.
                </p>
            </div>
        </div>

        @if ($room)
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-kostay-card border border-kostay-cardBorder text-xs font-semibold text-kostay-tertiary shrink-0 self-start sm:self-center shadow-sm">
                <svg class="w-4 h-4 text-kostay-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Kamar {{ $room->room_number }} &middot; {{ $room->room_type }}</span>
            </span>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column: Buat Tiket Keluhan Baru -->
        <section class="lg:col-span-5 bg-kostay-card border border-kostay-cardBorder rounded-2xl p-6 shadow-lg shadow-black/20">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-kostay-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                </svg>
                <h2 class="text-base font-bold text-white">Buat Tiket Keluhan Baru</h2>
            </div>
            <p class="text-xs text-kostay-subtext mt-1">Isi form berikut untuk melaporkan keluhan Anda.</p>

            @if ($activeContract)
                <form action="{{ route('tenant.complaints.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    <!-- 1. Kategori Keluhan -->
                    <div>
                        <label for="category" class="flex items-center gap-2 text-xs font-semibold text-kostay-tertiary mb-2">
                            <svg class="w-4 h-4 text-kostay-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                            <span>Kategori Keluhan <span class="text-kostay-primary">*</span></span>
                        </label>
                        <div class="relative">
                            <select
                                id="category"
                                name="category"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white focus:outline-none focus:border-kostay-primary focus:ring-1 focus:ring-kostay-primary transition-colors cursor-pointer"
                            >
                                <option value="" disabled @selected(! old('category'))>Pilih kategori keluhan</option>
                                @foreach ($complaintCategories as $category)
                                    <option value="{{ $category }}" @selected(old('category') === $category)>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="w-4 h-4 text-kostay-subtext pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    <!-- 2. Deskripsi Keluhan -->
                    <div>
                        <label for="description" class="flex items-center gap-2 text-xs font-semibold text-kostay-tertiary mb-2">
                            <svg class="w-4 h-4 text-kostay-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Deskripsi Keluhan <span class="text-kostay-primary">*</span></span>
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            required
                            placeholder="Jelaskan detail keluhan Anda di sini..."
                            class="w-full px-4 py-3 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder-kostay-subtext/55 focus:outline-none focus:border-kostay-primary focus:ring-1 focus:ring-kostay-primary transition-colors"
                        >{{ old('description') }}</textarea>
                    </div>

                    <!-- 3. Foto Kondisi (Dashed Dropzone) -->
                    <div>
                        <label class="flex items-center gap-2 text-xs font-semibold text-kostay-tertiary mb-2">
                            <svg class="w-4 h-4 text-kostay-subtext shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Foto Kondisi (Opsional, JPG/PNG maks. 4MB)</span>
                        </label>

                        <label
                            id="complaintPhotoDropzone"
                            for="photo"
                            class="block border-2 border-dashed border-kostay-cardBorder hover:border-kostay-primary/65 rounded-2xl bg-kostay-neutral/50 px-5 py-6 text-center cursor-pointer transition-all"
                        >
                            <input
                                id="photo"
                                name="photo"
                                type="file"
                                accept=".jpg,.jpeg,.png"
                                class="sr-only"
                                onchange="handleComplaintPhotoChange(this)"
                            >

                            <div class="flex flex-col items-center justify-center space-y-1.5">
                                <svg class="w-7 h-7 text-kostay-subtext" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p id="complaintPhotoLabel" class="text-xs sm:text-sm font-semibold text-white">
                                    Klik untuk mengunggah foto
                                </p>
                                <p id="complaintPhotoSublabel" class="text-[11px] text-kostay-subtext">
                                    atau seret file ke sini
                                </p>
                            </div>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-1">
                        <button type="submit" class="w-full py-3 rounded-xl text-sm font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-lg shadow-kostay-primary/20 transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            <span>Kirim Keluhan</span>
                        </button>
                    </div>
                </form>
            @else
                <div class="mt-5 p-4 rounded-xl bg-kostay-surface border border-kostay-cardBorder text-xs text-kostay-subtext">
                    Anda harus memiliki kontrak sewa kamar aktif terlebih dahulu untuk mengajukan tiket keluhan.
                </div>
            @endif
        </section>

        <!-- Right Column: Riwayat Keluhan Anda -->
        <section class="lg:col-span-7 bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-6 shadow-lg shadow-black/20 space-y-5">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-full bg-kostay-primary/15 text-kostay-primary flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-base font-bold text-white">Riwayat Keluhan Anda</h2>
                </div>

                @if ($totalComplaintsCount > 5)
                    <a
                        href="{{ $showAll ? route('tenant.complaints.index') : route('tenant.complaints.index', ['semua' => 1]) }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-kostay-surface hover:bg-kostay-cardHover text-kostay-tertiary border border-kostay-cardBorder transition-colors shrink-0"
                    >
                        <span>{{ $showAll ? 'Tampilkan Terbaru' : 'Lihat Semua' }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                @else
                    <a
                        href="{{ route('tenant.complaints.index', ['semua' => 1]) }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-kostay-surface hover:bg-kostay-cardHover text-kostay-tertiary border border-kostay-cardBorder transition-colors shrink-0"
                    >
                        <span>Lihat Semua</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                @endif
            </div>

            @if ($complaints->isEmpty())
                <div class="p-10 rounded-xl bg-kostay-neutral/45 border border-kostay-cardBorder/80 text-center space-y-2">
                    <p class="text-sm font-bold text-white">Belum ada tiket keluhan</p>
                    <p class="text-xs text-kostay-subtext">Jika ada fasilitas kamar yang bermasalah, silakan kirim laporan melalui formulir di samping.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($complaints as $complaint)
                        @php
                            $statusLabel = $complaint->status === 'Diajukan' ? 'Menunggu' : $complaint->status;

                            $statusPillClass = match ($complaint->status) {
                                'Diajukan' => 'bg-kostay-primary/15 text-kostay-primary border-kostay-primary/30',
                                'Diproses' => 'bg-kostay-secondary/20 text-kostay-secondaryLight border-kostay-secondary/40',
                                default => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
                            };

                            $statusDotClass = match ($complaint->status) {
                                'Diajukan' => 'bg-kostay-primary',
                                'Diproses' => 'bg-kostay-secondaryLight',
                                default => 'bg-emerald-400',
                            };

                            $ticketCode = '#TK-' . $complaint->created_at->format('Ym') . '-' . str_pad((string) $complaint->id, 3, '0', STR_PAD_LEFT);
                            $titleLower = mb_strtolower($complaint->title);
                        @endphp

                        <article class="bg-kostay-neutral/55 border border-kostay-cardBorder rounded-xl p-4 space-y-2.5 hover:border-kostay-secondary/50 transition-colors">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    <!-- Circular Status/Category Icon -->
                                    @if ($complaint->status === 'Selesai')
                                        <div class="w-10 h-10 rounded-full bg-emerald-400/20 border border-emerald-400/35 text-emerald-300 flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-kostay-primary/20 border border-kostay-primary/35 text-kostay-primary flex items-center justify-center shrink-0">
                                            @if (str_contains($titleLower, 'air') || str_contains($titleLower, 'mandi'))
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3.25C12 3.25 6 10 6 14.25a6 6 0 1012 0C18 10 12 3.25 12 3.25z"/>
                                                </svg>
                                            @elseif (str_contains($titleLower, 'listrik') || str_contains($titleLower, 'lampu'))
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                                </svg>
                                            @elseif (str_contains($titleLower, 'wi-fi') || str_contains($titleLower, 'wifi') || str_contains($titleLower, 'internet'))
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.14 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
                                                </svg>
                                            @elseif (str_contains($titleLower, 'keamanan') || str_contains($titleLower, 'ketertiban'))
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <h3 class="text-sm font-bold text-white truncate">{{ $complaint->title }}</h3>
                                        <p class="text-xs font-mono text-kostay-subtext mt-0.5">{{ $ticketCode }}</p>
                                        <p class="text-[11px] text-kostay-subtext mt-1 inline-flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-kostay-subtext shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span>{{ $complaint->created_at->locale('id')->translatedFormat('j M Y') }} &middot; {{ $complaint->created_at->format('H:i') }}</span>
                                        </p>
                                    </div>
                                </div>

                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $statusPillClass }} shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusDotClass }}"></span>
                                    <span>{{ $statusLabel }}</span>
                                </span>
                            </div>

                            <p class="text-xs text-kostay-subtext leading-relaxed pl-14">
                                {{ $complaint->description }}
                            </p>

                            @if ($complaint->photo_path)
                                <div class="pl-14">
                                    @if (str_ends_with(strtolower($complaint->photo_path), '.pdf'))
                                        <a
                                            href="{{ asset('storage/' . $complaint->photo_path) }}"
                                            target="_blank"
                                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-kostay-surface border border-kostay-cardBorder hover:border-kostay-primary text-xs font-semibold text-kostay-tertiary transition-colors"
                                        >
                                            <svg class="w-3.5 h-3.5 text-kostay-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                            <span>Lihat Lampiran Bukti (PDF)</span>
                                        </a>
                                    @else
                                        <a href="{{ asset('storage/' . $complaint->photo_path) }}" target="_blank" class="inline-block">
                                            <img
                                                src="{{ asset('storage/' . $complaint->photo_path) }}"
                                                alt="Lampiran keluhan {{ $complaint->title }}"
                                                class="h-20 w-32 object-cover rounded-lg border border-kostay-cardBorder hover:border-kostay-primary transition-colors"
                                            >
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        function handleComplaintPhotoChange(input) {
            const label = document.getElementById('complaintPhotoLabel');
            const sublabel = document.getElementById('complaintPhotoSublabel');
            const dropzone = document.getElementById('complaintPhotoDropzone');

            if (input.files && input.files.length > 0) {
                const file = input.files[0];
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                label.textContent = file.name;
                sublabel.textContent = `Ukuran: ${sizeMb} MB — siap dikirim`;
                dropzone.classList.add('border-kostay-primary/70', 'bg-kostay-surface/60');
            } else {
                label.textContent = 'Klik untuk mengunggah foto';
                sublabel.textContent = 'atau seret file ke sini';
                dropzone.classList.remove('border-kostay-primary/70', 'bg-kostay-surface/60');
            }
        }

        const complaintDropzone = document.getElementById('complaintPhotoDropzone');
        const complaintPhotoInput = document.getElementById('photo');

        if (complaintDropzone && complaintPhotoInput) {
            ['dragenter', 'dragover'].forEach((evt) => {
                complaintDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    complaintDropzone.classList.add('border-kostay-primary', 'bg-kostay-surface/70');
                });
            });

            ['dragleave', 'drop'].forEach((evt) => {
                complaintDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    complaintDropzone.classList.remove('border-kostay-primary', 'bg-kostay-surface/70');
                });
            });

            complaintDropzone.addEventListener('drop', (e) => {
                if (e.dataTransfer && e.dataTransfer.files.length > 0) {
                    complaintPhotoInput.files = e.dataTransfer.files;
                    handleComplaintPhotoChange(complaintPhotoInput);
                }
            });
        }
    </script>
@endpush
