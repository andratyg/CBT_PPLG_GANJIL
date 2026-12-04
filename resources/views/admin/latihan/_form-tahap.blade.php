{{-- Isian tahap latihan, dipakai untuk tambah ($tahap = null) dan edit --}}
<div class="space-y-3">
    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Judul Tahap <span class="text-rose-500">*</span></label>
        <input type="text" name="judul" required maxlength="200" value="{{ $tahap->judul ?? '' }}"
            placeholder="Contoh: Teks Eksplanasi"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Deskripsi</label>
        <textarea name="deskripsi" rows="2" placeholder="Apa yang dilatih di tahap ini?"
            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ $tahap->deskripsi ?? '' }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">BAB Materi</label>
        <select name="bab_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            <option value="">Tidak ditautkan</option>
            @foreach ($daftarBab as $bab)
                <option value="{{ $bab->id }}" {{ ($tahap->bab_id ?? null) === $bab->id ? 'selected' : '' }}>{{ $bab->nama_bab }}</option>
            @endforeach
        </select>
        <p class="text-[11px] text-slate-400 mt-1">Siswa melihat tautan "Baca materi" ke BAB ini di setiap soal tahap.</p>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Urutan <span class="text-rose-500">*</span></label>
        <input type="number" name="urutan" required min="1" value="{{ $tahap->urutan ?? $urutanBaru }}"
            class="w-28 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
        <p class="text-[11px] text-slate-400 mt-1">Tahap dibuka untuk siswa sesuai urutan ini, dari yang terkecil.</p>
    </div>
</div>
