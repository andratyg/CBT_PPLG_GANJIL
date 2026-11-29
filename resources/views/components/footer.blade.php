<footer class="w-full bg-[#F5E7CC] text-[#243642] border-t border-[#DFCEB2] py-7">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs sm:text-sm">
        <p class="text-center sm:text-left font-medium text-[#374B58]">
            &copy; {{ date('Y') }} Aksara Wikrama - Web Pembelajaran Bahasa Indonesia SMK Wikrama Bogor.
        </p>
        <div class="flex items-center gap-2">
            <a href="{{ route('siswa.materi') }}" title="Materi" aria-label="Materi"
               class="w-8 h-8 rounded bg-[#243642] text-[#F5E7CC] inline-flex items-center justify-center text-sm hover:opacity-90 transition">
                <i class="ri-book-open-line" aria-hidden="true"></i>
            </a>
            <a href="{{ route('siswa.tugas') }}" title="Tugas" aria-label="Tugas"
               class="w-8 h-8 rounded bg-[#C94A38] text-white inline-flex items-center justify-center text-sm hover:opacity-90 transition">
                <i class="ri-edit-box-line" aria-hidden="true"></i>
            </a>
            <a href="{{ route('siswa.kuis.index') }}" title="Kuis" aria-label="Kuis"
               class="w-8 h-8 rounded bg-[#4E7B7D] text-white inline-flex items-center justify-center text-sm hover:opacity-90 transition">
                <i class="ri-file-list-3-line" aria-hidden="true"></i>
            </a>
            <a href="{{ route('siswa.nilai.index') }}" title="Nilai" aria-label="Nilai"
               class="w-8 h-8 rounded bg-[#9BB7B0] text-[#17242C] inline-flex items-center justify-center text-sm hover:opacity-90 transition">
                <i class="ri-bar-chart-box-line" aria-hidden="true"></i>
            </a>
            <a href="https://www.naraandratyaga.my.id/" class="ml-2 text-xs font-semibold text-[#243642] hover:underline">
                Nara Andra Tyaga
            </a>
        </div>
    </div>
</footer>
