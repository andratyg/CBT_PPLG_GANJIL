<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bab;
use App\Models\Materi;
use App\Models\Pertemuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MateriAdminController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['materi', 'bab']) ? $request->query('tab') : 'materi';

        $materiList = Materi::with(['bab', 'pertemuan'])->orderBy('id', 'desc')->get();
        $daftarBab = Bab::withCount('materi')->orderBy('id', 'asc')->get();
        $daftarPertemuan = Pertemuan::orderBy('pertemuan_ke')->get();

        return view('admin.materi.index', [
            'tab'             => $tab,
            'materiList'      => $materiList,
            'daftarBab'       => $daftarBab,
            'daftarPertemuan' => $daftarPertemuan,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bab_id'         => 'required|exists:bab,id',
            'pertemuan_id'   => 'nullable|exists:pertemuan,id',
            'judul'          => 'required|string|max:200',
            'deskripsi'      => 'nullable|string|max:2000',
            'jenis_file'     => 'required|string|in:PDF,Video,PPT,Word,Link',
            'berkas'         => 'nullable|file|max:51200', // 50MB
            'url_eksternal'  => 'nullable|url|max:255',
        ], [
            'bab_id.required'     => 'Silakan pilih BAB atau Elemen terlebih dahulu.',
            'judul.required'      => 'Judul materi pembelajaran wajib diisi.',
            'jenis_file.required' => 'Jenis berkas materi wajib dipilih.',
            'berkas.max'          => 'Ukuran berkas maksimal adalah 50MB.',
            'url_eksternal.url'   => 'Format tautan eksternal tidak valid.',
        ]);

        $pathFile = null;
        if ($request->hasFile('berkas')) {
            $pathFile = $request->file('berkas')->store('materi', 'public');
        }

        Materi::create([
            'bab_id'        => $validated['bab_id'],
            'pertemuan_id'  => $validated['pertemuan_id'] ?? null,
            'judul'         => $validated['judul'],
            'deskripsi'     => $validated['deskripsi'] ?? null,
            'jenis_file'    => $validated['jenis_file'],
            'path_file'     => $pathFile,
            'url_eksternal' => $validated['url_eksternal'] ?? null,
        ]);

        return redirect()->route('admin.materi', ['tab' => 'materi'])->with('success', 'Materi pembelajaran berhasil ditambahkan!');
    }

    public function update(Request $request, int $id)
    {
        $materi = Materi::findOrFail($id);

        $validated = $request->validate([
            'bab_id'         => 'required|exists:bab,id',
            'pertemuan_id'   => 'nullable|exists:pertemuan,id',
            'judul'          => 'required|string|max:200',
            'deskripsi'      => 'nullable|string|max:2000',
            'jenis_file'     => 'required|string|in:PDF,Video,PPT,Word,Link',
            'berkas'         => 'nullable|file|max:51200', // 50MB
            'url_eksternal'  => 'nullable|url|max:255',
        ], [
            'bab_id.required'     => 'Silakan pilih BAB atau Elemen terlebih dahulu.',
            'judul.required'      => 'Judul materi pembelajaran wajib diisi.',
            'jenis_file.required' => 'Jenis berkas materi wajib dipilih.',
            'berkas.max'          => 'Ukuran berkas maksimal adalah 50MB.',
            'url_eksternal.url'   => 'Format tautan eksternal tidak valid.',
        ]);

        $dataUpdate = [
            'bab_id'        => $validated['bab_id'],
            'pertemuan_id'  => $validated['pertemuan_id'] ?? null,
            'judul'         => $validated['judul'],
            'deskripsi'     => $validated['deskripsi'] ?? null,
            'jenis_file'    => $validated['jenis_file'],
        ];

        if ($validated['jenis_file'] === 'Link') {
            $dataUpdate['url_eksternal'] = $validated['url_eksternal'] ?? null;
            if ($materi->path_file) {
                Storage::disk('public')->delete($materi->path_file);
                $dataUpdate['path_file'] = null;
            }
        } else {
            $dataUpdate['url_eksternal'] = null;
            if ($request->hasFile('berkas')) {
                if ($materi->path_file) {
                    Storage::disk('public')->delete($materi->path_file);
                }
                $dataUpdate['path_file'] = $request->file('berkas')->store('materi', 'public');
            }
        }

        $materi->update($dataUpdate);

        return redirect()->route('admin.materi', ['tab' => 'materi'])->with('success', 'Materi pembelajaran berhasil diperbarui!');
    }

    public function destroy(int $id)
    {
        $materi = Materi::findOrFail($id);
        if ($materi->path_file) {
            Storage::disk('public')->delete($materi->path_file);
        }
        $materi->delete();

        return redirect()->route('admin.materi', ['tab' => 'materi'])->with('success', 'Materi berhasil dihapus.');
    }

    // ==========================================
    // CRUD DATA BAB / ELEMEN PEMBELAJARAN
    // ==========================================

    public function storeBab(Request $request)
    {
        $validated = $request->validate([
            'nama_bab' => 'required|string|max:150',
        ], [
            'nama_bab.required' => 'Nama atau judul BAB pembelajaran wajib diisi.',
        ]);

        $bab = Bab::create([
            'nama_bab' => trim($validated['nama_bab']),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "BAB '{$bab->nama_bab}' berhasil ditambahkan!",
                'data'    => $bab,
            ]);
        }

        return redirect()->route('admin.materi', ['tab' => 'bab'])->with('success', "BAB '{$bab->nama_bab}' berhasil ditambahkan!");
    }

    public function updateBab(Request $request, int $id)
    {
        $bab = Bab::findOrFail($id);

        $validated = $request->validate([
            'nama_bab' => 'required|string|max:150',
        ], [
            'nama_bab.required' => 'Nama atau judul BAB pembelajaran wajib diisi.',
        ]);

        $bab->update([
            'nama_bab' => trim($validated['nama_bab']),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'BAB berhasil diperbarui!',
                'data'    => $bab,
            ]);
        }

        return redirect()->route('admin.materi', ['tab' => 'bab'])->with('success', "BAB berhasil diperbarui!");
    }

    public function destroyBab(int $id)
    {
        $bab = Bab::findOrFail($id);
        $nama = $bab->nama_bab;

        // Materi dan pertemuan tidak ikut terhapus; relasinya dikosongkan dalam satu transaksi
        DB::transaction(function () use ($bab) {
            Materi::where('bab_id', $bab->id)->update(['bab_id' => null]);
            Pertemuan::where('bab_id', $bab->id)->update(['bab_id' => null]);
            $bab->delete();
        });

        return redirect()->route('admin.materi', ['tab' => 'bab'])->with('success', "BAB '{$nama}' berhasil dihapus.");
    }
}

