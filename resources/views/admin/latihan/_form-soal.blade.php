{{-- Isian soal latihan pilihan ganda, dipakai untuk tambah ($soal = null) dan edit --}}
<div class="space-y-3">
    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pertanyaan <span class="text-rose-500">*</span></label>
        <textarea name="pertanyaan" rows="3" required
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ $soal->pertanyaan ?? '' }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        @foreach (['a', 'b', 'c', 'd'] as $huruf)
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pilihan {{ strtoupper($huruf) }} <span class="text-rose-500">*</span></label>
                <input type="text" name="pilihan_{{ $huruf }}" required maxlength="255" value="{{ $soal ? $soal->{'pilihan_' . $huruf} : '' }}"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kunci <span class="text-rose-500">*</span></label>
            <select name="kunci_jawaban" required class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                @foreach (['A', 'B', 'C', 'D'] as $huruf)
                    <option value="{{ $huruf }}" {{ ($soal->kunci_jawaban ?? 'A') === $huruf ? 'selected' : '' }}>{{ $huruf }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">XP <span class="text-rose-500">*</span></label>
            <input type="number" name="xp" required min="1" max="100" value="{{ $soal->xp ?? 10 }}"
                class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Urutan <span class="text-rose-500">*</span></label>
            <input type="number" name="urutan" required min="1" value="{{ $soal->urutan ?? $urutanBaru }}"
                class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
        </div>
        <label class="flex items-center gap-2 self-end pb-2.5 text-sm font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_pengayaan" value="1" {{ $soal && $soal->is_pengayaan ? 'checked' : '' }} class="w-4 h-4 accent-violet-600">
            Pengayaan
        </label>
    </div>
    <p class="text-[11px] text-slate-400 -mt-1">Soal pengayaan boleh dilewati siswa: tidak menahan tahap berikutnya, tapi XP-nya tetap masuk peringkat.</p>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Hint</label>
        <textarea name="hint" rows="2" placeholder="Petunjuk tanpa membocorkan jawaban (opsional). Siswa yang membuka hint hanya mendapat setengah XP."
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ $soal->hint ?? '' }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pembahasan</label>
        <textarea name="pembahasan" rows="2" placeholder="Ditampilkan ke siswa setelah menjawab benar atau membuka solusi (opsional)"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ $soal->pembahasan ?? '' }}</textarea>
    </div>
</div>
