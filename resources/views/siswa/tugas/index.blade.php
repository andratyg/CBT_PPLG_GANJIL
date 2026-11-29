@extends('layouts.app')

@section('title', 'Latihan & Tugas | Aksara Wikrama')
@section('active_nav', 'tugas')

@section('content')
    <section class="bg-[#243642] text-[#F5E7CC] border-b border-[#17242C]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#354E5D] border border-[#4E7B7D]/50 text-[#D4E6DF] text-xs font-semibold tracking-wide mb-3">
                        <i class="ri-task-line text-sm" aria-hidden="true"></i>
                        <span>Daftar Tugas Praktik</span>
                    </span>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#F5E7CC] tracking-tight">
                        Latihan &amp; <span class="italic text-[#F2B5A7]">Tugas</span>
                    </h1>
                    <p class="mt-2 text-sm text-[#DCE6EA] max-w-2xl leading-relaxed">
                        Unggah berkas jawabanmu sebelum tenggat waktu berakhir, saring tugas yang belum dikumpulkan, dan pantau penilaian guru secara langsung.
                    </p>
                </div>

                <div class="w-full md:w-auto">
                    <button type="button" onclick="openIdentityModal()" class="w-full md:w-auto bg-[#F7EEDB] hover:bg-[#EFE1C9] border border-[#DFCEB2] rounded-2xl px-4 py-3 flex items-center justify-between gap-4 transition group cursor-pointer text-left min-h-[56px]">
                        <div class="flex items-center gap-3 min-w-0">
                            <div id="top-student-initial" class="w-10 h-10 rounded-full bg-[#B83B2A] text-white font-bold text-xs flex items-center justify-center shrink-0">
                                {{ $activeSiswa ? strtoupper(substr($activeSiswa->nama, 0, 2)) : 'SW' }}
                            </div>
                            <div class="min-w-0">
                                <span id="top-student-name" class="text-sm font-bold text-[#17242C] group-hover:text-[#9C3022] transition block leading-snug truncate">
                                    {{ $activeSiswa ? $activeSiswa->nama : 'Pilih Siswa' }}
                                </span>
                                <span id="top-student-sub" class="text-xs text-[#374B58] font-medium block mt-0.5 truncate">
                                    {{ $activeSiswa ? ($activeSiswa->rombel ?? 'Kelas X') . ' • NIS ' . ($activeSiswa->nis ?? '-') : 'Belum dipilih' }}
                                </span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-[#9C3022] bg-[#EFE1C9] border border-[#DFCEB2] px-2.5 py-1 rounded-lg shrink-0">
                            Ganti Nama
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        @if($daftarTugas->isNotEmpty())
            <div class="bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl p-4 sm:p-5 mb-6 space-y-4 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#374B58] block">Progres Pengumpulan Tugas</span>
                        <p id="tugas-progress-label" class="text-sm font-bold text-[#17242C] mt-0.5">Memuat status tugas siswa...</p>
                    </div>
                    <div class="w-full sm:w-64">
                        <div class="flex justify-between text-[11px] font-bold text-[#374B58] mb-1">
                            <span>Persentase Selesai</span>
                            <span id="tugas-progress-pct">0%</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-[#EFE1C9] border border-[#DFCEB2] overflow-hidden">
                            <div id="tugas-progress-bar" class="h-full bg-[#3F6769] rounded-full transition-all duration-300" style="width: 0%;"></div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pt-3 border-t border-[#DFCEB2]">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" onclick="setTugasFilter('all')" data-tugas-filter="all" class="tugas-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-[#243642] text-[#F5E7CC] cursor-pointer min-h-[38px]">
                            Semua (<span id="tugas-count-all">{{ $daftarTugas->count() }}</span>)
                        </button>
                        <button type="button" onclick="setTugasFilter('belum')" data-tugas-filter="belum" class="tugas-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-[#EFE1C9] border border-[#DFCEB2] text-[#17242C] hover:bg-[#E4D1B1] cursor-pointer min-h-[38px]">
                            Belum Dikumpul (<span id="tugas-count-belum">0</span>)
                        </button>
                        <button type="button" onclick="setTugasFilter('sudah')" data-tugas-filter="sudah" class="tugas-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-[#EFE1C9] border border-[#DFCEB2] text-[#17242C] hover:bg-[#E4D1B1] cursor-pointer min-h-[38px]">
                            Sudah Dikumpul (<span id="tugas-count-sudah">0</span>)
                        </button>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <label for="tugas-sort-select" class="sr-only">Urutkan tugas</label>
                        <select id="tugas-sort-select" onchange="sortTugasCards()" class="px-3 py-1.5 rounded-xl bg-white/85 border border-[#DFCEB2] text-xs font-semibold text-[#17242C] min-h-[38px] focus:outline-none focus:ring-2 focus:ring-[#B83B2A]/25">
                            <option value="default">Urutan Terbaru</option>
                            <option value="belum_first">Belum Dikumpul Duluan</option>
                            <option value="judul_asc">Judul A-Z</option>
                        </select>

                        <div class="flex items-center gap-2 px-3 py-1.5 bg-white/85 border border-[#DFCEB2] rounded-xl focus-within:ring-2 focus-within:ring-[#B83B2A]/25">
                            <i class="ri-search-line text-[#9C3022]" aria-hidden="true"></i>
                            <label for="tugas-search-input" class="sr-only">Cari tugas</label>
                            <input type="text" id="tugas-search-input" placeholder="Cari judul tugas..." oninput="applyTugasFilters()" class="bg-transparent text-xs sm:text-sm text-[#17242C] placeholder-[#6B5D47] focus:outline-none w-full sm:w-44 min-h-[28px]" />
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="space-y-6" id="tasks-list-container">
            @forelse ($daftarTugas as $index => $tugas)
                @php
                    $isLate = false;
                    $badgeText = 'Aktif';
                    $formattedDeadline = 'Tidak ada tenggat';
                    if ($tugas->deadline) {
                        $deadlineTime = \Carbon\Carbon::parse($tugas->deadline);
                        $formattedDeadline = $deadlineTime->isoFormat('D MMM Y, HH:mm') . ' WIB';
                        if (now()->greaterThan($deadlineTime)) {
                            $isLate = true;
                            $diffDays = now()->diffInDays($deadlineTime);
                            $badgeText = $diffDays > 0 ? "Terlambat {$diffDays} Hari" : "Terlambat";
                        } else {
                            $diffDays = now()->diffInDays($deadlineTime);
                            if ($diffDays == 0) {
                                $badgeText = 'Hari ini, ' . $deadlineTime->format('H:i') . ' WIB';
                            } elseif ($diffDays == 1) {
                                $badgeText = 'Besok, ' . $deadlineTime->format('H:i') . ' WIB';
                            } else {
                                $badgeText = "{$diffDays} Hari Lagi";
                            }
                        }
                    }
                @endphp

                <div id="card-tugas-{{ $tugas->id }}"
                     data-tugas-id="{{ $tugas->id }}"
                     data-order="{{ $index }}"
                     data-judul="{{ strtolower($tugas->judul) }}"
                     data-is-late="{{ $isLate ? '1' : '0' }}"
                     data-submitted="0"
                     data-search="{{ strtolower($tugas->judul . ' ' . ($tugas->instruksi ?? '')) }}"
                     class="bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] p-6 sm:p-7 shadow-sm hover:border-[#C9B38F] transition-all duration-300">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span id="badge-status-{{ $tugas->id }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $isLate ? 'bg-rose-100 border border-rose-300 text-rose-900' : 'bg-emerald-100 border border-emerald-300 text-emerald-900' }}">
                                @if ($isLate)
                                    <i class="ri-error-warning-line text-sm" aria-hidden="true"></i>
                                    <span>Terlambat</span>
                                @else
                                    <i class="ri-time-line text-sm" aria-hidden="true"></i>
                                    <span>{{ $badgeText }}</span>
                                @endif
                            </span>
                            <span class="text-xs font-bold text-[#9C3022] uppercase tracking-wider">
                                Tugas Mandiri
                            </span>
                        </div>
                        <span class="text-xs sm:text-sm text-[#374B58] font-medium">
                            Tenggat: {{ $formattedDeadline }}
                        </span>
                    </div>

                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#17242C] mt-4 leading-snug">
                        {{ $tugas->judul }}
                    </h2>

                    @if (!empty($tugas->instruksi))
                        <p class="text-xs sm:text-sm text-[#374B58] mt-2 leading-relaxed">
                            {{ $tugas->instruksi }}
                        </p>
                    @endif

                    <div id="card-{{ $tugas->id }}-initial-action" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mt-7 pt-4 border-t border-[#DFCEB2]">
                        @if ($isLate)
                            <p class="text-xs sm:text-sm text-rose-800 font-medium">
                                Pengumpulan setelah deadline akan ditandai terlambat.
                            </p>
                            <button type="button" onclick="handleStartSubmission({{ $tugas->id }})" class="px-5 py-2.5 border border-rose-700 bg-rose-100 text-rose-900 hover:bg-rose-200 text-sm font-bold rounded-xl transition cursor-pointer min-h-[44px]">
                                Kumpulkan Terlambat
                            </button>
                        @else
                            <div class="text-xs text-[#374B58]">Format didukung: PDF, DOCX, ZIP (maks. 10MB)</div>
                            <button type="button" onclick="handleStartSubmission({{ $tugas->id }})" class="px-6 py-2.5 bg-[#B83B2A] hover:bg-[#9C3022] text-white text-sm font-bold rounded-xl shadow-sm transition cursor-pointer min-h-[44px]">
                                Kumpulkan Tugas
                            </button>
                        @endif
                    </div>

                    <div id="card-{{ $tugas->id }}-upload-section" class="hidden mt-5">
                        <div class="px-4 py-3 bg-[#EFE1C9] border border-[#DFCEB2] rounded-xl flex flex-wrap items-center justify-between gap-3 text-xs sm:text-sm text-[#17242C]">
                            <div class="flex items-center gap-2 min-w-0">
                                <i class="ri-user-line text-base text-[#3F6769] shrink-0" aria-hidden="true"></i>
                                <span>Kamu mengumpulkan sebagai: <strong id="card-{{ $tugas->id }}-student-name" class="text-[#9C3022] font-bold">{{ $activeSiswa ? $activeSiswa->nama . ($activeSiswa->nis ? ' (NIS ' . $activeSiswa->nis . ')' : '') : 'Pilih Siswa' }}</strong> &bull; Rombel <strong id="card-{{ $tugas->id }}-student-rombel" class="text-[#9C3022] font-bold">{{ $activeSiswa ? ($activeSiswa->rombel ?? 'KELAS X') : '-' }}</strong></span>
                            </div>
                            <button type="button" onclick="openIdentityModal({{ $tugas->id }})" class="text-[#9C3022] hover:underline text-xs sm:text-sm font-bold cursor-pointer">
                                Ganti Siswa
                            </button>
                        </div>

                        <div id="card-{{ $tugas->id }}-dropzone" onclick="triggerFileInput({{ $tugas->id }})" ondragover="handleDragOver(event, {{ $tugas->id }})" ondragleave="handleDragLeave(event, {{ $tugas->id }})" ondrop="handleDrop(event, {{ $tugas->id }})" class="mt-4 border-2 border-dashed border-[#4E7B7D] bg-[#EFE1C9]/60 rounded-2xl py-10 px-6 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-[#EFE1C9] transition group select-none relative">
                            <input type="file" id="file-input-{{ $tugas->id }}" class="hidden" accept=".pdf,.docx,.zip" onchange="handleFileSelected({{ $tugas->id }})" />

                            <div id="card-{{ $tugas->id }}-dropzone-content" class="flex flex-col items-center">
                                <div id="card-{{ $tugas->id }}-dropzone-icon" class="w-11 h-11 rounded-full bg-[#243642] text-[#F5E7CC] flex items-center justify-center text-xl mb-3 transition group-hover:scale-105">
                                    <i class="ri-upload-cloud-2-line" aria-hidden="true"></i>
                                </div>
                                <p id="card-{{ $tugas->id }}-dropzone-text" class="text-sm font-bold text-[#17242C]">
                                    Tarik file jawaban ke sini atau klik untuk pilih
                                </p>
                                <p class="text-xs text-[#374B58] mt-1">
                                    Format yang didukung: PDF, DOCX, atau ZIP hingga 10MB
                                </p>
                            </div>

                            <div id="card-{{ $tugas->id }}-file-preview" class="hidden flex items-center gap-3 bg-[#F7EEDB] border border-emerald-300 py-2.5 px-4 rounded-xl shadow-xs">
                                <i class="ri-checkbox-circle-fill text-xl text-emerald-700 shrink-0" aria-hidden="true"></i>
                                <div class="text-left">
                                    <p id="card-{{ $tugas->id }}-file-name" class="text-xs sm:text-sm font-bold text-[#17242C] truncate max-w-xs sm:max-w-md"></p>
                                    <p id="card-{{ $tugas->id }}-file-size" class="text-[11px] text-[#374B58]"></p>
                                </div>
                                <button type="button" aria-label="Hapus berkas" onclick="event.stopPropagation(); resetFileUpload({{ $tugas->id }});" class="ml-2 text-[#374B58] hover:text-rose-700 p-1.5 rounded-lg cursor-pointer">
                                    <i class="ri-close-line text-base" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-4">
                            <div>
                                <p id="card-{{ $tugas->id }}-hint-text" class="text-xs text-[#374B58]">
                                    Pastikan nama dan berkas Anda sudah benar sebelum mengumpulkan.
                                </p>
                                <p id="card-{{ $tugas->id }}-error-text" class="hidden text-xs sm:text-sm text-rose-800 font-semibold flex items-center gap-1.5">
                                    <i class="ri-error-warning-fill text-base shrink-0" aria-hidden="true"></i>
                                    <span id="card-{{ $tugas->id }}-error-msg">Berkas wajib diunggah sebelum mengumpulkan</span>
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button" onclick="cancelUpload({{ $tugas->id }})" class="px-4 py-2.5 text-xs font-bold text-[#17242C] rounded-xl bg-[#EFE1C9] hover:bg-[#DFCEB2] transition cursor-pointer min-h-[44px]">
                                    Batal
                                </button>
                                <button type="button" id="card-{{ $tugas->id }}-submit-btn" onclick="submitTugas({{ $tugas->id }})" class="px-6 py-2.5 {{ $isLate ? 'bg-rose-700 hover:bg-rose-800 text-white' : 'bg-[#B83B2A] hover:bg-[#9C3022] text-white' }} text-sm font-bold rounded-xl shadow-sm transition cursor-pointer min-h-[44px]">
                                    {{ $isLate ? 'Kumpulkan Terlambat' : 'Kumpulkan Tugas' }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="card-{{ $tugas->id }}-submitted-action" class="hidden flex items-center justify-end mt-7 pt-4 border-t border-[#DFCEB2]">
                        <button type="button" onclick="viewSubmission({{ $tugas->id }}, '{{ addslashes($tugas->judul) }}')" class="px-5 py-2.5 bg-[#243642] hover:bg-[#17242C] text-[#F5E7CC] text-sm font-bold rounded-xl transition cursor-pointer min-h-[44px] inline-flex items-center gap-2">
                            <i class="ri-file-search-line" aria-hidden="true"></i>
                            <span>Lihat Pengumpulan</span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] p-12 text-center shadow-sm">
                    <div class="w-16 h-16 bg-[#EFE1C9] border border-[#DFCEB2] text-[#243642] rounded-2xl flex items-center justify-center mx-auto mb-4 text-3xl">
                        <i class="ri-task-line" aria-hidden="true"></i>
                    </div>
                    <h2 class="font-display text-xl font-bold text-[#17242C]">Belum Ada Tugas Aktif</h2>
                    <p class="text-sm text-[#374B58] mt-1 max-w-md mx-auto">Semua latihan &amp; tugas mandiri yang diberikan oleh gurumu akan tampil secara otomatis di halaman ini.</p>
                </div>
            @endforelse
        </div>

        <div id="tugas-empty-filter" class="hidden mt-6 bg-[#F7EEDB] rounded-2xl border border-[#DFCEB2] p-10 text-center">
            <i class="ri-filter-off-line text-3xl text-[#9C3022] mb-2 inline-block" aria-hidden="true"></i>
            <h3 class="font-display text-lg font-bold text-[#17242C]">Tidak Ada Tugas Cocok</h3>
            <p class="text-sm text-[#374B58] mt-1">Tidak ada tugas yang sesuai dengan filter status atau kata kunci saat ini.</p>
            <button type="button" onclick="resetTugasFilters()" class="mt-4 px-5 py-2.5 rounded-xl bg-[#B83B2A] hover:bg-[#9C3022] text-white text-xs font-bold cursor-pointer min-h-[42px]">
                Reset Filter
            </button>
        </div>
    </div>

    <div id="identity-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#17242C]/65 backdrop-blur-xs hidden transition-opacity">
        <div class="relative w-full max-w-lg bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl shadow-2xl p-6 sm:p-8 animate-modal-pop max-h-[92vh] overflow-y-auto">
            <button type="button" onclick="closeIdentityModal()" aria-label="Tutup dialog" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] flex items-center justify-center transition cursor-pointer">
                <i class="ri-close-line text-lg" aria-hidden="true"></i>
            </button>

            <h2 class="font-display text-xl sm:text-2xl font-bold text-[#17242C] tracking-tight pr-8">
                Pilih rombel &amp; identitas
            </h2>
            <p class="text-xs sm:text-sm text-[#374B58] mt-1 leading-relaxed">
                Pilih rombel terlebih dahulu, lalu pilih siapa dirimu untuk memulai pengumpulan.
            </p>

            <div class="mt-5">
                <label class="block text-[11px] font-bold text-[#374B58] uppercase tracking-wider mb-2">
                    Langkah 1 - Pilih Rombel
                </label>

                <div class="border border-[#DFCEB2] rounded-xl overflow-hidden bg-white/75 focus-within:ring-2 focus-within:ring-[#B83B2A]/25 focus-within:border-[#B83B2A] transition">
                    <div class="flex items-center px-3.5 py-2.5 bg-[#EFE1C9]/70 border-b border-[#DFCEB2]">
                        <i class="ri-search-line text-[#9C3022] mr-2.5 shrink-0" aria-hidden="true"></i>
                        <input type="text" id="rombel-search-input" placeholder="Cari rombel..." oninput="debouncedFilterRombel()" class="w-full text-sm font-medium text-[#17242C] placeholder-[#7A6D5B] bg-transparent focus:outline-none" />
                    </div>
                    <div id="rombel-options-list" class="max-h-36 overflow-y-auto divide-y divide-[#EFE1C9] text-sm">
                        @foreach ($daftarRombel as $rombel)
                            <button type="button" onclick="selectRombel('{{ $rombel }}')" data-rombel="{{ $rombel }}" class="rombel-item w-full px-4 py-2.5 text-left font-medium text-[#17242C] hover:bg-[#EFE1C9] hover:text-[#9C3022] transition flex items-center justify-between cursor-pointer min-h-[42px]">
                                <span>{{ $rombel }}</span>
                                <span class="selected-indicator hidden text-[#9C3022]"><i class="ri-check-line text-base font-bold" aria-hidden="true"></i></span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <label class="block text-[11px] font-bold text-[#374B58] uppercase tracking-wider mb-2">
                    Langkah 2 - Kamu Siapa?
                </label>

                <div class="border border-[#DFCEB2] rounded-xl overflow-hidden bg-white/75 focus-within:ring-2 focus-within:ring-[#B83B2A]/25 focus-within:border-[#B83B2A] transition">
                    <div class="flex items-center px-3.5 py-2.5 bg-[#EFE1C9]/70 border-b border-[#DFCEB2]">
                        <i class="ri-search-line text-[#9C3022] mr-2.5 shrink-0" aria-hidden="true"></i>
                        <input type="text" id="student-search-input" placeholder="Ketik nama kamu atau NIS..." oninput="debouncedFilterStudent()" onkeydown="handleStudentSearchKeydown(event)" class="w-full text-sm font-medium text-[#17242C] placeholder-[#7A6D5B] bg-transparent focus:outline-none" />
                    </div>
                    <div id="student-options-list" class="max-h-56 overflow-y-auto divide-y divide-[#EFE1C9] text-sm">
                        <div class="px-4 py-8 text-center text-xs text-[#374B58]">
                            Pilih rombel terlebih dahulu di atas
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-[#DFCEB2] flex items-center justify-end">
                <button type="button" id="confirm-identity-btn" disabled onclick="confirmSelectedIdentity()" class="w-full sm:w-auto px-8 py-3 rounded-xl font-bold text-sm transition-all duration-200 cursor-not-allowed bg-[#DFCEB2] text-[#6B5D47] flex items-center justify-center gap-2 min-h-[46px]">
                    <span>Pilih Nama Kamu Terlebih Dahulu</span>
                </button>
            </div>
        </div>
    </div>

    <div id="detail-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#17242C]/65 backdrop-blur-xs hidden transition-opacity">
        <div class="relative w-full max-w-md bg-[#F7EEDB] border border-[#DFCEB2] rounded-2xl shadow-2xl p-6 sm:p-7 animate-modal-pop text-left">
            <button type="button" onclick="closeDetailModal()" aria-label="Tutup detail" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#EFE1C9] hover:bg-[#DFCEB2] text-[#17242C] flex items-center justify-center transition cursor-pointer">
                <i class="ri-close-line text-lg" aria-hidden="true"></i>
            </button>
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 border border-emerald-300 text-emerald-800 flex items-center justify-center mb-4 text-2xl">
                <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
            </div>
            <h3 class="font-display text-xl font-bold text-[#17242C]" id="detail-modal-title">Pengumpulan Tugas</h3>
            <p class="text-xs text-[#374B58] mt-1" id="detail-modal-sub">Informasi berkas yang telah dikumpulkan.</p>

            <div class="mt-4 p-4 bg-[#EFE1C9] rounded-xl border border-[#DFCEB2] space-y-2.5 text-xs sm:text-sm">
                <div class="flex justify-between gap-2">
                    <span class="text-[#374B58]">Nama Siswa:</span>
                    <span class="font-bold text-[#17242C]" id="detail-nama">-</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-[#374B58]">Waktu Kumpul:</span>
                    <span class="font-semibold text-[#17242C]" id="detail-waktu">-</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-[#374B58]">Status:</span>
                    <span class="font-bold px-2 py-0.5 rounded-md text-xs" id="detail-status">-</span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-[#DFCEB2]">
                    <span class="text-[#374B58]">Nilai / Skor:</span>
                    <span class="font-extrabold text-base text-[#9C3022]" id="detail-skor">Menunggu Penilaian</span>
                </div>
                <div id="detail-catatan-container" class="pt-2 border-t border-[#DFCEB2] hidden">
                    <span class="text-[#374B58] block text-xs">Catatan Guru:</span>
                    <p class="font-medium text-[#17242C] italic mt-0.5" id="detail-catatan">-</p>
                </div>
            </div>

            <div class="mt-5 flex items-center justify-end gap-3">
                <a id="detail-download-link" href="#" target="_blank" download class="w-full py-3 px-4 bg-[#B83B2A] hover:bg-[#9C3022] text-white font-bold text-xs rounded-xl text-center shadow-sm transition min-h-[44px] flex items-center justify-center gap-2">
                    <i class="ri-download-2-line text-sm" aria-hidden="true"></i>
                    <span>Unduh Berkas yang Dikumpulkan</span>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const allStudents = @json($daftarSiswa);
        let selectedRombel = '';
        let selectedStudent = null;
        let pendingTaskTarget = null;
        let selectedFiles = {};
        let studentSubmissions = {};
        let tempSelectedStudent = null;

        document.addEventListener('DOMContentLoaded', () => {
            initStudentIdentity();
        });

        function initStudentIdentity() {
            @if(isset($activeSiswa) && $activeSiswa)
                const serverStudent = allStudents.find(s => String(s.id) === String('{{ $activeSiswa->id }}'));
                if (serverStudent) {
                    setStudentIdentity(serverStudent);
                    return;
                }
            @endif

            const savedId = localStorage.getItem('cbt_student_id');
            if (savedId) {
                const found = allStudents.find(s => String(s.id) === String(savedId));
                if (found) {
                    setStudentIdentity(found);
                    return;
                }
            }

            if (allStudents.length > 0) {
                setStudentIdentity(allStudents[0]);
            }
        }

        function setStudentIdentity(student) {
            selectedStudent = student;
            selectedRombel = student.rombel || '';
            localStorage.setItem('cbt_student_id', student.id);
            localStorage.setItem('cbt_student_name', student.nama);
            localStorage.setItem('cbt_student_rombel', student.rombel || '');

            const navText = document.getElementById('nav-active-student-text');
            const navPill = document.getElementById('nav-active-student-pill');
            if (navText && navPill) {
                navText.textContent = (student.nama || '').trim().split(/\s+/).slice(0, 2).join(' ');
                navPill.classList.remove('hidden');
            }

            const syncData = new FormData();
            syncData.append('siswa_id', student.id);
            fetch("{{ route('siswa.session.setActiveSiswa') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: syncData
            }).catch(() => {});

            const initials = (student.nama || '').trim().split(/\s+/).filter(Boolean).map(n => n[0]).slice(0, 2).join('').toUpperCase() || 'SW';
            const initialEl = document.getElementById('top-student-initial');
            if (initialEl) initialEl.textContent = initials;

            const nameEl = document.getElementById('top-student-name');
            if (nameEl) nameEl.textContent = student.nama;

            const subEl = document.getElementById('top-student-sub');
            if (subEl) {
                const rombel = student.rombel || 'Kelas X';
                const nis = student.nis ? ' \u2022 NIS ' + student.nis : '';
                subEl.textContent = rombel + nis;
            }

            document.querySelectorAll('[id^="card-"][id$="-student-name"]').forEach(el => {
                el.textContent = student.nama + (student.nis ? ' (NIS ' + student.nis + ')' : '');
            });
            document.querySelectorAll('[id^="card-"][id$="-student-rombel"]').forEach(el => {
                el.textContent = student.rombel || 'KELAS X';
            });

            fetchSubmissionsForStudent(student.id);
        }

        function fetchSubmissionsForStudent(studentId) {
            fetch(`/tugas/status?siswa_id=${studentId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                studentSubmissions = data.submissions || {};
                updateAllCardStatuses();
            })
            .catch(err => {
                console.error("Gagal memuat status pengumpulan:", err);
            });
        }

        function updateAllCardStatuses() {
            let countAll = 0;
            let countSudah = 0;
            let countBelum = 0;

            document.querySelectorAll('[id^="card-tugas-"]').forEach(card => {
                countAll++;
                const taskId = card.getAttribute('data-tugas-id');
                const submission = studentSubmissions[taskId];

                const badgeEl = document.getElementById(`badge-status-${taskId}`);
                const initialAction = document.getElementById(`card-${taskId}-initial-action`);
                const uploadSection = document.getElementById(`card-${taskId}-upload-section`);
                const submittedAction = document.getElementById(`card-${taskId}-submitted-action`);

                if (submission && (submission.status === 'Sudah' || submission.status === 'Terlambat' || submission.path_file)) {
                    countSudah++;
                    card.setAttribute('data-submitted', '1');
                    if (badgeEl) {
                        badgeEl.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#DDEAE6] border border-[#9BB7B0] text-[#17242C] text-xs font-bold';
                        badgeEl.innerHTML = '<i class="ri-checkbox-circle-line text-sm text-[#3F6769]" aria-hidden="true"></i><span>Sudah Dikumpulkan</span>';
                    }
                    if (initialAction) initialAction.classList.add('hidden');
                    if (uploadSection) uploadSection.classList.add('hidden');
                    if (submittedAction) submittedAction.classList.remove('hidden');
                } else {
                    countBelum++;
                    card.setAttribute('data-submitted', '0');
                    if (submittedAction) submittedAction.classList.add('hidden');
                    if (initialAction) initialAction.classList.remove('hidden');
                    if (uploadSection) uploadSection.classList.add('hidden');
                }
            });

            const cAllEl = document.getElementById('tugas-count-all');
            const cBelumEl = document.getElementById('tugas-count-belum');
            const cSudahEl = document.getElementById('tugas-count-sudah');
            const pLabelEl = document.getElementById('tugas-progress-label');
            const pBarEl = document.getElementById('tugas-progress-bar');
            const pPctEl = document.getElementById('tugas-progress-pct');

            const pct = countAll > 0 ? Math.round((countSudah / countAll) * 100) : 0;
            if (cAllEl) cAllEl.textContent = countAll;
            if (cBelumEl) cBelumEl.textContent = countBelum;
            if (cSudahEl) cSudahEl.textContent = countSudah;
            if (pLabelEl) pLabelEl.textContent = `${countSudah} dari ${countAll} tugas telah dikumpulkan`;
            if (pBarEl) pBarEl.style.width = pct + '%';
            if (pPctEl) pPctEl.textContent = pct + '%';

            sortTugasCards();
        }

        function sortTugasCards() {
            const container = document.getElementById('tasks-list-container');
            const sortVal = document.getElementById('tugas-sort-select')?.value || 'default';
            if (!container) return;
            const cards = Array.from(container.querySelectorAll('[id^="card-tugas-"]'));
            if (cards.length > 0) {
                cards.sort((a, b) => {
                    if (sortVal === 'belum_first') {
                        const sa = Number(a.getAttribute('data-submitted'));
                        const sb = Number(b.getAttribute('data-submitted'));
                        if (sa !== sb) return sa - sb;
                    } else if (sortVal === 'judul_asc') {
                        return (a.getAttribute('data-judul') || '').localeCompare(b.getAttribute('data-judul') || '');
                    }
                    return Number(a.getAttribute('data-order')) - Number(b.getAttribute('data-order'));
                });
                cards.forEach(c => container.appendChild(c));
            }
            applyTugasFilters();
        }

        let currentTugasFilter = 'all';
        function setTugasFilter(mode) {
            currentTugasFilter = mode;
            document.querySelectorAll('.tugas-filter-btn').forEach(btn => {
                const active = btn.getAttribute('data-tugas-filter') === mode;
                btn.className = active
                    ? 'tugas-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-[#243642] text-[#F5E7CC] cursor-pointer min-h-[38px]'
                    : 'tugas-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-[#EFE1C9] border border-[#DFCEB2] text-[#17242C] hover:bg-[#E4D1B1] cursor-pointer min-h-[38px]';
            });
            applyTugasFilters();
        }

        function applyTugasFilters() {
            const q = (document.getElementById('tugas-search-input')?.value || '').trim().toLowerCase();
            const cards = document.querySelectorAll('[id^="card-tugas-"]');
            if (cards.length === 0) return;

            let visible = 0;
            cards.forEach(card => {
                const isSub = card.getAttribute('data-submitted') === '1';
                const text = card.getAttribute('data-search') || '';
                const matchStatus = currentTugasFilter === 'all'
                    || (currentTugasFilter === 'sudah' && isSub)
                    || (currentTugasFilter === 'belum' && !isSub);
                const matchQ = !q || text.includes(q);
                const show = matchStatus && matchQ;
                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            const emptyEl = document.getElementById('tugas-empty-filter');
            if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
        }

        function resetTugasFilters() {
            const input = document.getElementById('tugas-search-input');
            const sortSel = document.getElementById('tugas-sort-select');
            if (input) input.value = '';
            if (sortSel) sortSel.value = 'default';
            setTugasFilter('all');
            sortTugasCards();
        }

        function openIdentityModal(taskId = null) {
            pendingTaskTarget = taskId;
            tempSelectedStudent = selectedStudent ? { ...selectedStudent } : null;

            const rombelSearch = document.getElementById('rombel-search-input');
            if (rombelSearch) {
                rombelSearch.value = '';
                filterRombelList();
            }
            const studentSearch = document.getElementById('student-search-input');
            if (studentSearch) studentSearch.value = '';

            document.getElementById('identity-modal').classList.remove('hidden');

            if (selectedRombel) {
                highlightSelectedRombel(selectedRombel);
                renderStudentsForRombel(selectedRombel);
            }
            checkConfirmButtonState();
        }

        function closeIdentityModal() {
            document.getElementById('identity-modal').classList.add('hidden');
            pendingTaskTarget = null;
        }

        function selectRombel(rombel) {
            selectedRombel = rombel;
            highlightSelectedRombel(rombel);

            const studentSearch = document.getElementById('student-search-input');
            if (studentSearch) studentSearch.value = '';

            const cleanRombel = (rombel || '').trim().toLowerCase();
            if (tempSelectedStudent && (tempSelectedStudent.rombel || '').trim().toLowerCase() !== cleanRombel) {
                tempSelectedStudent = null;
            } else if (!tempSelectedStudent && selectedStudent && (selectedStudent.rombel || '').trim().toLowerCase() !== cleanRombel) {
                tempSelectedStudent = null;
            }

            renderStudentsForRombel(rombel);
            checkConfirmButtonState();
        }

        function highlightSelectedRombel(rombel) {
            const cleanTarget = (rombel || '').trim().toLowerCase();
            document.querySelectorAll('.rombel-item').forEach(el => {
                const elRombel = (el.getAttribute('data-rombel') || '').trim().toLowerCase();
                const isMatch = elRombel === cleanTarget;
                el.classList.toggle('bg-[#EFE1C9]', isMatch);
                el.classList.toggle('text-[#9C3022]', isMatch);
                el.classList.toggle('font-bold', isMatch);
                const ind = el.querySelector('.selected-indicator');
                if (ind) ind.classList.toggle('hidden', !isMatch);
            });
        }

        function renderStudentsForRombel(rombel) {
            const listEl = document.getElementById('student-options-list');
            const searchVal = document.getElementById('student-search-input')?.value.toLowerCase().trim() || '';

            if (!rombel) {
                listEl.innerHTML = `<div class="px-4 py-8 text-center text-xs text-[#374B58]">Pilih rombel terlebih dahulu di atas</div>`;
                return;
            }

            const cleanRombel = (rombel || '').trim().toLowerCase();
            const filtered = allStudents.filter(s => {
                const studentRombel = (s.rombel || '').trim().toLowerCase();
                const matchRombel = !cleanRombel || (studentRombel === cleanRombel);
                const matchSearch = !searchVal ||
                    (s.nama || '').toLowerCase().includes(searchVal) ||
                    (s.nis || '').toLowerCase().includes(searchVal);
                return matchRombel && matchSearch;
            });

            if (filtered.length === 0) {
                listEl.innerHTML = `<div class="px-4 py-8 text-center text-xs text-[#374B58]">Tidak ada siswa ditemukan di rombel ini</div>`;
                return;
            }

            const activeCandidate = tempSelectedStudent || (selectedStudent && (selectedStudent.rombel || '').trim().toLowerCase() === cleanRombel ? selectedStudent : null);

            listEl.innerHTML = filtered.map(s => {
                const isSelected = activeCandidate && String(activeCandidate.id) === String(s.id);
                const initials = (s.nama || '').trim().split(/\s+/).filter(Boolean).map(n => n[0]).slice(0, 2).join('').toUpperCase() || 'SW';

                return `
                    <button type="button"
                        onclick="selectStudentCandidate('${s.id}')"
                        ondblclick="confirmSelectedIdentityDirectly('${s.id}')"
                        data-id="${s.id}"
                        class="student-item w-full px-4 py-3 text-left transition-all flex items-center justify-between cursor-pointer ${isSelected ? 'bg-[#EFE1C9] text-[#9C3022] font-bold border-l-4 border-l-[#B83B2A]' : 'text-[#17242C] font-medium hover:bg-[#EFE1C9]/60'}"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full ${isSelected ? 'bg-[#B83B2A] text-white' : 'bg-[#243642] text-[#F5E7CC]'} flex items-center justify-center text-xs font-bold shrink-0 transition-colors">
                                ${initials}
                            </div>
                            <div>
                                <p class="text-sm font-bold leading-tight ${isSelected ? 'text-[#9C3022]' : 'text-[#17242C]'}">${s.nama}</p>
                                <p class="text-xs text-[#374B58] font-normal">NIS: ${s.nis || '-'} \u2022 Rayon: ${s.rayon || '-'}</p>
                            </div>
                        </div>
                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all ${isSelected ? 'border-[#B83B2A] bg-[#B83B2A] text-white' : 'border-[#C9B38F] bg-white'}">
                            ${isSelected ? '<i class="ri-check-line text-xs font-bold"></i>' : ''}
                        </div>
                    </button>
                `;
            }).join('');
        }

        function selectStudentCandidate(studentId) {
            const student = allStudents.find(s => String(s.id) === String(studentId));
            if (student) {
                tempSelectedStudent = student;
                renderStudentsForRombel(selectedRombel);
                checkConfirmButtonState();
            }
        }

        function confirmSelectedIdentityDirectly(studentId) {
            selectStudentCandidate(studentId);
            confirmSelectedIdentity();
        }

        function checkConfirmButtonState() {
            const btn = document.getElementById('confirm-identity-btn');
            if (!btn) return;

            const cleanRombel = (selectedRombel || '').trim().toLowerCase();
            const activeCandidate = tempSelectedStudent || (selectedStudent && (selectedStudent.rombel || '').trim().toLowerCase() === cleanRombel ? selectedStudent : null);

            if (activeCandidate) {
                btn.disabled = false;
                btn.className = 'w-full sm:w-auto px-8 py-3 rounded-xl font-bold text-sm transition-all duration-200 cursor-pointer bg-[#B83B2A] hover:bg-[#9C3022] text-white shadow-sm flex items-center justify-center gap-2 min-h-[46px]';
                const nick = activeCandidate.nama.trim().split(/\s+/)[0];
                btn.innerHTML = `<span>Lanjut sebagai <strong>${nick}</strong></span><i class="ri-arrow-right-line"></i>`;
            } else {
                btn.disabled = true;
                btn.className = 'w-full sm:w-auto px-8 py-3 rounded-xl font-bold text-sm transition-all duration-200 cursor-not-allowed bg-[#DFCEB2] text-[#6B5D47] flex items-center justify-center min-h-[46px]';
                btn.innerHTML = `<span>Pilih Nama Kamu Terlebih Dahulu</span>`;
            }
        }

        function confirmSelectedIdentity() {
            const cleanRombel = (selectedRombel || '').trim().toLowerCase();
            const candidate = tempSelectedStudent || (selectedStudent && (selectedStudent.rombel || '').trim().toLowerCase() === cleanRombel ? selectedStudent : null);

            if (candidate) {
                setStudentIdentity(candidate);
                showStudentToast(`Identitas aktif: ${candidate.nama} (${candidate.rombel || 'Kelas X'})`);
            }
            closeIdentityModal();
            if (pendingTaskTarget) {
                handleStartSubmission(pendingTaskTarget);
            }
        }

        function handleStudentSearchKeydown(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const firstBtn = document.querySelector('#student-options-list .student-item');
                if (firstBtn) {
                    const id = firstBtn.getAttribute('data-id');
                    selectStudentCandidate(id);
                    confirmSelectedIdentity();
                } else if (tempSelectedStudent) {
                    confirmSelectedIdentity();
                }
            }
        }

        function showStudentToast(message, tone = 'success') {
            if (window.showPortalToast) {
                window.showPortalToast(message, tone);
                return;
            }
        }

        let filterRombelTimer = null;
        let filterStudentTimer = null;

        function debouncedFilterRombel() {
            clearTimeout(filterRombelTimer);
            filterRombelTimer = setTimeout(() => {
                filterRombelList();
            }, 250);
        }

        function filterRombelList() {
            const query = document.getElementById('rombel-search-input').value.toLowerCase().trim();
            document.querySelectorAll('.rombel-item').forEach(el => {
                const text = el.getAttribute('data-rombel').toLowerCase();
                el.classList.toggle('hidden', !text.includes(query));
            });
        }

        function debouncedFilterStudent() {
            clearTimeout(filterStudentTimer);
            filterStudentTimer = setTimeout(() => {
                filterStudentList();
            }, 250);
        }

        function filterStudentList() {
            renderStudentsForRombel(selectedRombel);
        }

        function handleStartSubmission(taskId) {
            if (!selectedStudent) {
                openIdentityModal(taskId);
                return;
            }
            const initialAction = document.getElementById(`card-${taskId}-initial-action`);
            const uploadSection = document.getElementById(`card-${taskId}-upload-section`);
            if (initialAction) initialAction.classList.add('hidden');
            if (uploadSection) uploadSection.classList.remove('hidden');
        }

        function cancelUpload(taskId) {
            const initialAction = document.getElementById(`card-${taskId}-initial-action`);
            const uploadSection = document.getElementById(`card-${taskId}-upload-section`);
            if (initialAction) initialAction.classList.remove('hidden');
            if (uploadSection) uploadSection.classList.add('hidden');
            resetFileUpload(taskId);
        }

        function triggerFileInput(taskId) {
            const input = document.getElementById(`file-input-${taskId}`);
            if (input) input.click();
        }

        function handleDragOver(e, taskId) {
            e.preventDefault();
            e.stopPropagation();
            const dropzone = document.getElementById(`card-${taskId}-dropzone`);
            dropzone.classList.add('border-[#B83B2A]', 'bg-[#EFE1C9]');
        }

        function handleDragLeave(e, taskId) {
            e.preventDefault();
            e.stopPropagation();
            const dropzone = document.getElementById(`card-${taskId}-dropzone`);
            dropzone.classList.remove('border-[#B83B2A]', 'bg-[#EFE1C9]');
        }

        function handleDrop(e, taskId) {
            e.preventDefault();
            e.stopPropagation();
            const dropzone = document.getElementById(`card-${taskId}-dropzone`);
            dropzone.classList.remove('border-[#B83B2A]', 'bg-[#EFE1C9]');
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                processFile(taskId, e.dataTransfer.files[0]);
            }
        }

        function handleFileSelected(taskId) {
            const input = document.getElementById(`file-input-${taskId}`);
            if (input.files && input.files.length > 0) {
                processFile(taskId, input.files[0]);
            }
        }

        function showDropzoneError(taskId, message) {
            const dropzone = document.getElementById(`card-${taskId}-dropzone`);
            const icon = document.getElementById(`card-${taskId}-dropzone-icon`);
            const text = document.getElementById(`card-${taskId}-dropzone-text`);
            const errText = document.getElementById(`card-${taskId}-error-text`);
            const errMsg = document.getElementById(`card-${taskId}-error-msg`);
            const hintText = document.getElementById(`card-${taskId}-hint-text`);

            dropzone.className = "mt-4 border-2 border-dashed border-rose-600 bg-rose-50/70 rounded-2xl py-10 px-6 flex flex-col items-center justify-center text-center cursor-pointer transition select-none relative";
            if (icon) {
                icon.className = "w-11 h-11 rounded-full bg-rose-700 text-white flex items-center justify-center text-xl mb-3";
                icon.innerHTML = '<i class="ri-error-warning-line"></i>';
            }
            if (text) text.className = "text-sm font-bold text-rose-800";
            if (errMsg) errMsg.textContent = message;
            if (errText) errText.classList.remove('hidden');
            if (hintText) hintText.classList.add('hidden');
        }

        function processFile(taskId, file) {
            const maxBytes = 10 * 1024 * 1024;
            if (file.size > maxBytes) {
                resetFileUpload(taskId);
                showDropzoneError(taskId, 'Ukuran berkas melebihi batas maksimal 10MB.');
                return;
            }
            const ext = (file.name.split('.').pop() || '').toLowerCase();
            if (!['pdf', 'docx', 'zip'].includes(ext)) {
                resetFileUpload(taskId);
                showDropzoneError(taskId, 'Format berkas harus PDF, DOCX, atau ZIP.');
                return;
            }

            selectedFiles[taskId] = file;

            const dropzone = document.getElementById(`card-${taskId}-dropzone`);
            const errText = document.getElementById(`card-${taskId}-error-text`);
            const hintText = document.getElementById(`card-${taskId}-hint-text`);

            dropzone.className = "mt-4 border-2 border-dashed border-emerald-600 bg-emerald-50/60 rounded-2xl py-10 px-6 flex flex-col items-center justify-center text-center cursor-pointer transition select-none relative";
            if (errText) errText.classList.add('hidden');
            if (hintText) hintText.classList.remove('hidden');

            const content = document.getElementById(`card-${taskId}-dropzone-content`);
            const preview = document.getElementById(`card-${taskId}-file-preview`);
            const nameEl = document.getElementById(`card-${taskId}-file-name`);
            const sizeEl = document.getElementById(`card-${taskId}-file-size`);

            if (content) content.classList.add('hidden');
            if (preview) preview.classList.remove('hidden');
            if (nameEl) nameEl.textContent = file.name;
            if (sizeEl) sizeEl.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
        }

        function resetFileUpload(taskId) {
            delete selectedFiles[taskId];
            const input = document.getElementById(`file-input-${taskId}`);
            if (input) input.value = '';

            const dropzone = document.getElementById(`card-${taskId}-dropzone`);
            const content = document.getElementById(`card-${taskId}-dropzone-content`);
            const preview = document.getElementById(`card-${taskId}-file-preview`);
            const errText = document.getElementById(`card-${taskId}-error-text`);
            const hintText = document.getElementById(`card-${taskId}-hint-text`);
            const icon = document.getElementById(`card-${taskId}-dropzone-icon`);
            const text = document.getElementById(`card-${taskId}-dropzone-text`);

            dropzone.className = "mt-4 border-2 border-dashed border-[#4E7B7D] bg-[#EFE1C9]/60 rounded-2xl py-10 px-6 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-[#EFE1C9] transition group select-none relative";
            if (icon) {
                icon.className = "w-11 h-11 rounded-full bg-[#243642] text-[#F5E7CC] flex items-center justify-center text-xl mb-3 transition group-hover:scale-105";
                icon.innerHTML = '<i class="ri-upload-cloud-2-line"></i>';
            }
            if (text) text.className = "text-sm font-bold text-[#17242C]";
            if (content) content.classList.remove('hidden');
            if (preview) preview.classList.add('hidden');
            if (errText) errText.classList.add('hidden');
            if (hintText) hintText.classList.remove('hidden');
        }

        function submitTugas(taskId) {
            const file = selectedFiles[taskId];

            if (!file) {
                showDropzoneError(taskId, 'Berkas wajib diunggah sebelum mengumpulkan');
                return;
            }

            const btn = document.getElementById(`card-${taskId}-submit-btn`);
            const originalText = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Mengunggah...';

            const formData = new FormData();
            formData.append('tugas_id', taskId);
            formData.append('siswa_id', selectedStudent.id);
            formData.append('berkas', file);

            fetch("{{ route('siswa.tugas.kumpul') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    studentSubmissions[taskId] = data.submission;
                    updateAllCardStatuses();
                    showStudentToast('Berkas tugas berhasil dikirim');
                } else {
                    showStudentToast(data.message || 'Terjadi kesalahan saat mengumpulkan tugas.', 'error');
                    btn.disabled = false;
                    btn.textContent = originalText;
                }
            })
            .catch(err => {
                console.error(err);
                showStudentToast('Gagal mengirim berkas tugas ke server.', 'error');
                btn.disabled = false;
                btn.textContent = originalText;
            });
        }

        function viewSubmission(taskId, taskTitle) {
            const sub = studentSubmissions[taskId];
            document.getElementById('detail-modal-title').textContent = taskTitle;
            document.getElementById('detail-nama').textContent = selectedStudent ? selectedStudent.nama : '-';
            document.getElementById('detail-waktu').textContent = sub && sub.waktu_kumpul ? sub.waktu_kumpul : 'Baru saja';

            const statusEl = document.getElementById('detail-status');
            if (sub && sub.status === 'Terlambat') {
                statusEl.textContent = 'Terlambat';
                statusEl.className = 'font-bold px-2.5 py-0.5 rounded-md text-xs bg-rose-100 text-rose-900 border border-rose-300';
            } else {
                statusEl.textContent = 'Tepat Waktu';
                statusEl.className = 'font-bold px-2.5 py-0.5 rounded-md text-xs bg-emerald-100 text-emerald-900 border border-emerald-300';
            }

            const skorEl = document.getElementById('detail-skor');
            if (sub && sub.skor !== null && sub.skor !== undefined) {
                skorEl.textContent = sub.skor + ' / 100';
                skorEl.className = 'font-extrabold text-lg ' + (sub.skor >= 75 ? 'text-emerald-800' : 'text-rose-800');
            } else {
                skorEl.textContent = 'Menunggu Penilaian';
                skorEl.className = 'font-semibold text-sm text-[#374B58]';
            }

            const catatanContainer = document.getElementById('detail-catatan-container');
            const catatanEl = document.getElementById('detail-catatan');
            if (sub && sub.catatan) {
                catatanEl.textContent = `"${sub.catatan}"`;
                catatanContainer.classList.remove('hidden');
            } else {
                catatanContainer.classList.add('hidden');
            }

            const downloadLink = document.getElementById('detail-download-link');
            if (sub && sub.path_file) {
                downloadLink.href = `/storage/${sub.path_file}`;
                downloadLink.classList.remove('hidden');
            } else {
                downloadLink.classList.add('hidden');
            }

            document.getElementById('detail-modal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detail-modal').classList.add('hidden');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeIdentityModal();
                closeDetailModal();
            }
        });
        document.getElementById('identity-modal').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeIdentityModal();
        });
        document.getElementById('detail-modal').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeDetailModal();
        });
    </script>
@endpush
