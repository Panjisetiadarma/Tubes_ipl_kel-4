@extends('layouts.tenant')

@section('title', 'Ajukan Pengajuan')

@section('content')
    <!-- Back Button & Page Heading -->
    <div class="space-y-4">
        <a
            href="{{ route('tenant.dashboard') }}"
            class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-kostay-card hover:bg-kostay-cardHover border border-kostay-cardBorder text-xs font-semibold text-kostay-subtext hover:text-kostay-tertiary transition-colors"
        >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>

        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-kostay-primary/15 border border-kostay-primary/30 text-kostay-primary flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">Ajukan Pengajuan</h1>
                <p class="text-xs sm:text-sm text-kostay-subtext mt-0.5">
                    Isi form berikut untuk mengajukan permintaan dan lampirkan bukti yang diperlukan.
                </p>
            </div>
        </div>
    </div>

    <!-- Main 2-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column: Form Pengajuan -->
        <section class="lg:col-span-8 bg-kostay-card border border-kostay-cardBorder rounded-2xl p-5 sm:p-7 shadow-lg shadow-black/20">
            @if ($activeContract)
                <form action="{{ route('tenant.requests.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Step 1: Detail Pengajuan -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-kostay-secondary text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                                1
                            </span>
                            <h2 class="text-sm sm:text-base font-bold text-white">Detail Pengajuan</h2>
                        </div>

                        <!-- 1. Jenis Pengajuan -->
                        <div>
                            <label for="submission_type" class="block text-xs font-semibold text-kostay-tertiary mb-2">
                                Jenis Pengajuan <span class="text-kostay-primary">*</span>
                            </label>
                            <div class="relative">
                                <select
                                    id="submission_type"
                                    name="submission_type"
                                    required
                                    class="w-full appearance-none px-4 py-3 pr-10 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white focus:outline-none focus:border-kostay-primary focus:ring-1 focus:ring-kostay-primary transition-colors cursor-pointer"
                                >
                                    <option value="" disabled @selected(! old('submission_type'))>Pilih jenis pengajuan</option>
                                    @foreach ($submissionTypes as $type)
                                        <option value="{{ $type }}" @selected(old('submission_type') === $type)>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                                <svg class="w-4 h-4 text-kostay-subtext pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>

                        <!-- 2. Deskripsi Pengajuan -->
                        <div>
                            <label for="description" class="block text-xs font-semibold text-kostay-tertiary mb-2">
                                Deskripsi Pengajuan <span class="text-kostay-primary">*</span>
                            </label>
                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                required
                                placeholder="Tuliskan detail pengajuan Anda..."
                                class="w-full px-4 py-3 rounded-xl bg-kostay-neutral border border-kostay-cardBorder text-sm text-white placeholder-kostay-subtext/55 focus:outline-none focus:border-kostay-primary focus:ring-1 focus:ring-kostay-primary transition-colors"
                            >{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <!-- Step 2: Upload Bukti -->
                    <div class="space-y-3 pt-1">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-kostay-secondary text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                                2
                            </span>
                            <h2 class="text-sm sm:text-base font-bold text-white">Upload Bukti</h2>
                        </div>

                        <label
                            id="proofDropzone"
                            for="request_proof_file"
                            class="block border-2 border-dashed border-kostay-cardBorder hover:border-kostay-primary/70 rounded-2xl bg-kostay-neutral/60 px-6 py-8 text-center cursor-pointer transition-all"
                        >
                            <input
                                id="request_proof_file"
                                name="proof_file"
                                type="file"
                                accept=".jpg,.jpeg,.png,.pdf"
                                required
                                class="sr-only"
                                onchange="handleRequestProofChange(this)"
                            >

                            <div class="flex flex-col items-center justify-center space-y-2">
                                <div class="w-11 h-11 rounded-full bg-kostay-surface border border-kostay-cardBorder text-kostay-subtext flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                </div>

                                <p id="proofFileLabel" class="text-sm font-semibold text-white">
                                    Klik untuk mengunggah bukti
                                </p>
                                <p id="proofFileSublabel" class="text-xs text-kostay-subtext">
                                    Format: JPG, PNG, PDF (Max 5MB)
                                </p>
                            </div>
                        </label>
                    </div>

                    <!-- 4. Tombol Batal dan Ajukan Pengajuan -->
                    <div class="pt-3 border-t border-kostay-cardBorder flex flex-wrap items-center justify-between gap-3">
                        <a
                            href="{{ route('tenant.dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold bg-kostay-surface hover:bg-kostay-cardHover text-kostay-subtext hover:text-white border border-kostay-cardBorder transition-colors"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>Batal</span>
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold bg-kostay-primary hover:bg-kostay-primaryHover text-kostay-neutral shadow-lg shadow-kostay-primary/20 transition-all cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            <span>Ajukan Pengajuan</span>
                        </button>
                    </div>
                </form>
            @else
                <div class="py-10 text-center space-y-3">
                    <p class="text-base font-bold text-white">Belum Ada Kontrak Kamar Aktif</p>
                    <p class="text-xs text-kostay-subtext max-w-md mx-auto">
                        Anda memerlukan kontrak sewa kamar aktif terlebih dahulu sebelum dapat mengirimkan pengajuan ke pengelola kost.
                    </p>
                    <a
                        href="{{ route('tenant.dashboard') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-kostay-surface text-kostay-tertiary border border-kostay-cardBorder hover:border-kostay-primary/50"
                    >
                        &larr; Kembali ke Beranda
                    </a>
                </div>
            @endif
        </section>

        <!-- Right Column: Informasi Penting -->
        <aside class="lg:col-span-4 bg-kostay-card border border-kostay-cardBorder rounded-2xl p-6 shadow-lg shadow-black/20 space-y-6">
            <div class="flex items-center gap-2.5">
                <div class="w-6 h-6 rounded-full bg-kostay-surface border border-kostay-cardBorder text-kostay-secondaryLight flex items-center justify-center text-xs font-extrabold">
                    i
                </div>
                <h2 class="text-base font-bold text-white">Informasi Penting</h2>
            </div>

            <ul class="space-y-4 text-xs sm:text-sm text-kostay-subtext leading-relaxed">
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-kostay-primary text-kostay-neutral flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <span>Pengajuan akan diproses oleh pihak kost dalam 1&ndash;3 hari kerja.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-kostay-primary text-kostay-neutral flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <span>Pastikan bukti yang diunggah jelas dan valid.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-kostay-primary text-kostay-neutral flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <span>Anda dapat memantau status pengajuan di menu <a href="{{ route('tenant.complaints.index') }}" class="text-kostay-tertiary font-semibold hover:text-kostay-primary transition-colors">Keluhan</a>.</span>
                </li>
            </ul>

            <!-- Decorative Clipboard Illustration -->
            <div class="pt-3 flex justify-center">
                <svg class="w-44 h-36" viewBox="0 0 200 160" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <ellipse cx="98" cy="96" rx="72" ry="42" fill="#1F3438"/>
                    <rect x="64" y="34" width="66" height="84" rx="10" fill="#FBE6CD" transform="rotate(-6 64 34)"/>
                    <rect x="82" y="24" width="30" height="12" rx="4" fill="#EAA75D" transform="rotate(-6 82 24)"/>
                    <path d="M80 62L84 66L92 56" stroke="#EAA75D" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="98" y="57" width="24" height="4" rx="2" fill="#C7B49E" transform="rotate(-6 98 57)"/>
                    <rect x="82" y="76" width="38" height="4" rx="2" fill="#9DB2B5" transform="rotate(-6 82 76)"/>
                    <rect x="84" y="88" width="30" height="4" rx="2" fill="#9DB2B5" transform="rotate(-6 84 88)"/>
                    <circle cx="132" cy="108" r="21" fill="#EAA75D"/>
                    <path d="M132 117V99M132 99L125 106M132 99L139 106" stroke="#FBE6CD" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M150 40L158 34M154 52L164 50M144 31L146 22" stroke="#FBE6CD" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        function handleRequestProofChange(input) {
            const label = document.getElementById('proofFileLabel');
            const sublabel = document.getElementById('proofFileSublabel');
            const dropzone = document.getElementById('proofDropzone');

            if (input.files && input.files.length > 0) {
                const file = input.files[0];
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                label.textContent = file.name;
                sublabel.textContent = `Ukuran: ${sizeMb} MB — siap dikirim`;
                dropzone.classList.add('border-kostay-primary/70', 'bg-kostay-surface/60');
            } else {
                label.textContent = 'Klik untuk mengunggah bukti';
                sublabel.textContent = 'Format: JPG, PNG, PDF (Max 5MB)';
                dropzone.classList.remove('border-kostay-primary/70', 'bg-kostay-surface/60');
            }
        }
    </script>
@endpush
