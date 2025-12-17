<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Layanan;
use App\Models\FormLayanan;
use App\Models\HistoryHarga;
use App\Models\LayananDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminLayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::with(['formLayanans', 'layananDetails'])->get();
        return view('admin.layanan', compact('layanans'));
    }

    public function create()
    {
        $forms = [
            ['nama_form' => 'Nama', 'tipe_form' => 'text'],
            ['nama_form' => 'Judul', 'tipe_form' => 'text'],
            ['nama_form' => 'Email', 'tipe_form' => 'text'],
            ['nama_form' => 'Warna', 'tipe_form' => 'text'],
            ['nama_form' => 'Ukuran', 'tipe_form' => 'ukuran'],
            ['nama_form' => 'Upload', 'tipe_form' => 'file'],
            ['nama_form' => 'Custom', 'tipe_form' => 'checkbox'],
            ['nama_form' => 'Keterangan', 'tipe_form' => 'textarea'],
            ['nama_form' => 'Jumlah', 'tipe_form' => 'number'],
            ['nama_form' => 'Instansi', 'tipe_form' => 'text'],
            ['nama_form' => 'Alamat', 'tipe_form' => 'text'],
            ['nama_form' => 'No-Telp', 'tipe_form' => 'text'],
            ['nama_form' => 'Jenis', 'tipe_form' => 'select'],
            ['nama_form' => 'Pesan-Antar', 'tipe_form' => 'checkbox'],
            ['nama_form' => 'Font', 'tipe_form' => 'select'],
        ];
        return view('admin.layanan-create', compact('forms'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'nama_layanan' => 'required|string|max:255|unique:layanan,nama_layanan',
            'gambar'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_layanan.unique' => 'Nama layanan sudah terdaftar, silakan gunakan nama lain.',
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'gambar.required' => 'Gambar layanan wajib diunggah.',
        ]);
        
        try {
            $filename = null;
            DB::beginTransaction();

            // === Upload gambar utama layanan ===
            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $filename = uniqid('layanan_', true) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/layanan'), $filename);
            }

            // === Validasi detail layanan minimal 1 harga ===
            if (empty($request->details) || !collect($request->details)->where('harga', '>', 0)->count()) {
                return back()->with('error', 'Setiap layanan harus memiliki minimal satu detail dengan harga.');
            }

            // === Simpan layanan utama ===
            $layanan = Layanan::create([
                'nama_layanan'      => $request->nama_layanan,
                'deskripsi'         => $request->deskripsi,
                'jenis_perhitungan' => $request->jenis_perhitungan ?? 'per_item',
                'gambar'            => $filename,
            ]);

            // === Simpan detail harga ===
            foreach ($request->details as $detail) {
                if (!empty($detail['nama_detail']) && isset($detail['harga'])) {
                    LayananDetail::create([
                        'layanan_id'  => $layanan->id_layanan,
                        'nama_detail' => $detail['nama_detail'],
                        'harga'       => $detail['harga'],
                        'tersedia'    => isset($detail['tersedia']) ? (int)$detail['tersedia'] : 1,
                    ]);
                }
            }

            // === Simpan form tambahan ===
            foreach ($request->forms ?? [] as $i => $form) {
                if (!empty($form['nama_form'])) {
                    $options = null;

                    // === Form "Jumlah" ===
                    if (strtolower($form['nama_form']) === 'jumlah') {
                        $min = isset($form['min']) ? (int) $form['min'] : 1;
                        $default = isset($form['default']) ? (int) $form['default'] : $min;
                        $satuan = $form['satuan_jumlah'] ?? 'pcs'; // nilai default pcs jika tidak diisi

                        $options = [
                            'min' => $min,
                            'default' => $default,
                            'satuan_jumlah' => $satuan,
                        ];
                    }

                    // === Form "Ukuran" ===
                    elseif (strtolower($form['nama_form']) === 'ukuran') {
                        $satuan = $form['satuan'] ?? 'cm';
                        $options = ['satuan' => $satuan];
                    }

                    // === Form "Custom Upload" (multi file upload) ===
                    elseif (isset($form['tipe_form']) && $form['tipe_form'] === 'custom' && $request->hasFile("forms.$i.files")) {
                        $files = $request->file("forms.$i.files");
                        $fileNames = [];

                        foreach ($files as $idx => $file) {
                            $customName = ($idx + 1) . '_' . time() . '.' . $file->getClientOriginalExtension();
                            $file->move(public_path('uploads/custom'), $customName);
                            $fileNames[] = $customName;
                        }

                        // Simpan daftar file ke dalam JSON options
                        $options = ['files' => $fileNames];
                    }

                    // === Simpan ke tabel FormLayanan ===
                    FormLayanan::create([
                        'layanan_id' => $layanan->id_layanan,
                        'nama_form'  => $form['nama_form'],
                        'tipe_form'  => $form['tipe_form'] ?? 'text',
                        'options'    => $options ?? null,
                        'urutan'     => $form['urutan'] ?? 0,
                        'required'   => 1,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.layanan.index')
                ->with('success', 'Layanan berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan layanan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan_details = LayananDetail::where('layanan_id', $id)->get();
        $layanan_forms = FormLayanan::where('layanan_id', $id)
            ->orderBy('urutan', 'asc')
            ->get();
        $forms = [
            ['nama_form' => 'Nama', 'tipe_form' => 'text'],
            ['nama_form' => 'Judul', 'tipe_form' => 'text'],
            ['nama_form' => 'Email', 'tipe_form' => 'text'],
            ['nama_form' => 'Warna', 'tipe_form' => 'text'],
            ['nama_form' => 'Ukuran', 'tipe_form' => 'ukuran'],
            ['nama_form' => 'Upload', 'tipe_form' => 'file'],
            ['nama_form' => 'Custom', 'tipe_form' => 'checkbox'],
            ['nama_form' => 'Keterangan', 'tipe_form' => 'textarea'],
            ['nama_form' => 'Jumlah', 'tipe_form' => 'number'],
            ['nama_form' => 'Instansi', 'tipe_form' => 'text'],
            ['nama_form' => 'Alamat', 'tipe_form' => 'ukuran'],
            ['nama_form' => 'No-Telp', 'tipe_form' => 'text'],
            ['nama_form' => 'Jenis', 'tipe_form' => 'select'],
            ['nama_form' => 'Pesan-Antar', 'tipe_form' => 'checkbox'],
            ['nama_form' => 'Font', 'tipe_form' => 'select'],
        ];

        return view('admin.layanan-edit', compact('layanan', 'layanan_details', 'layanan_forms', 'forms'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_layanan'     => 'required|string|max:255',
            'gambar'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'forms.*.files.*'  => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $layanan = Layanan::findOrFail($id);

                // 🔹 Update gambar utama
                if ($request->hasFile('gambar')) {
                    if ($layanan->gambar) {
                        $oldPath = public_path('uploads/layanan/' . $layanan->gambar);
                        if (file_exists($oldPath)) unlink($oldPath);
                    }

                    $file = $request->file('gambar');
                    $filename = uniqid('layanan_', true) . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/layanan'), $filename);
                    $layanan->gambar = $filename;
                }

                // 🔹 Update data utama
                $layanan->update([
                    'nama_layanan'      => $request->nama_layanan,
                    'deskripsi'         => $request->deskripsi,
                    'jenis_perhitungan' => $request->jenis_perhitungan ?? 'per_item',
                    'gambar'            => $layanan->gambar,
                ]);

                $layananId = $layanan->id_layanan ?? $layanan->id;

                // 🔹 Update detail harga
                if ($request->has('details')) {
                    $existingDetailIds = [];

                    foreach ($request->details as $detail) {
                        $hargaBaru = $detail['harga'] ?? 0;

                        if (!empty($detail['id'])) {
                            $detailModel = LayananDetail::find($detail['id']);
                            $hargaLama = $detailModel->harga;

                            if ($hargaLama != $hargaBaru) {
                                HistoryHarga::create([
                                    'layanan_id' => $layananId,
                                    'detail_id'  => $detail['id'],
                                    'harga_lama' => $hargaLama,
                                    'harga_baru' => $hargaBaru,
                                    'created_at' => now(),
                                ]);
                            }

                            $detailModel->update([
                                'layanan_id'  => $layananId,
                                'nama_detail' => $detail['nama_detail'] ?? '',
                                'harga'       => $hargaBaru,
                                'tersedia'    => isset($detail['tersedia']) ? (int)$detail['tersedia'] : 1,
                            ]);

                            $existingDetailIds[] = $detail['id'];
                        } else {
                            $record = LayananDetail::create([
                                'layanan_id'  => $layananId,
                                'nama_detail' => $detail['nama_detail'] ?? '',
                                'harga'       => $hargaBaru,
                                'tersedia'    => isset($detail['tersedia']) ? (int)$detail['tersedia'] : 1,
                            ]);

                            HistoryHarga::create([
                                'layanan_id' => $layananId,
                                'detail_id'  => $record->id_detail,
                                'harga_lama' => null,
                                'harga_baru' => $hargaBaru,
                                'created_at' => now(),
                            ]);

                            $existingDetailIds[] = $record->id_detail;
                        }
                    }

                    LayananDetail::where('layanan_id', $layananId)
                        ->whereNotIn('id_detail', $existingDetailIds)
                        ->delete();
                }

                // 🔹 Update FormLayanan
                if ($request->has('forms')) {
                    $existingFormIds = [];

                    foreach ($request->forms as $i => $form) {
                        $optionsData = [];

                        // === Form Jumlah ===
                        if (($form['tipe_form'] ?? '') === 'number') {
                            $optionsData = [
                                'min'            => $form['min'] ?? 1,
                                'default'        => $form['default'] ?? ($form['min'] ?? 1),
                                'satuan_jumlah'  => $form['satuan_jumlah'] ?? 'pcs',
                            ];
                        }
                        // === Form Ukuran ===
                        elseif (($form['tipe_form'] ?? '') === 'ukuran') {
                            $optionsData = ['satuan' => $form['satuan'] ?? 'cm'];
                        }
                        // === Form Custom Upload ===
                        elseif (($form['tipe_form'] ?? '') === 'custom') {
                            $existingOptions = [];
                            if (!empty($form['id'])) {
                                $existing = FormLayanan::find($form['id']);
                                $existingOptions = $existing->options ?? [];
                            }

                            $fileList = $existingOptions['files'] ?? [];

                            if ($request->hasFile("forms.$i.files")) {
                                $files = $request->file("forms.$i.files");
                                foreach ($files as $idx => $file) {
                                    // 🔒 Validasi manual ukuran
                                    if ($file->getSize() > 2 * 1024 * 1024) {
                                        throw new \Exception("Ukuran file '{$file->getClientOriginalName()}' melebihi batas 2MB.");
                                    }

                                    $filename = ($idx + 1) . '_' . time() . '.' . $file->getClientOriginalExtension();
                                    $file->move(public_path('uploads/custom'), $filename);
                                    $fileList[] = $filename;
                                }
                            }

                            $optionsData['files'] = $fileList;
                        }

                        $optionsJson = !empty($optionsData) ? json_encode($optionsData) : null;

                        // Update / Tambah Baru
                        if (!empty($form['id'])) {
                            FormLayanan::where('id', $form['id'])->update([
                                'layanan_id' => $layananId,
                                'nama_form'  => $form['nama_form'] ?? '',
                                'tipe_form'  => $form['tipe_form'] ?? 'text',
                                'options'    => $optionsJson,
                                'urutan'     => $form['urutan'] ?? 0,
                                'required'   => isset($form['required']) ? (int)$form['required'] : 1,
                            ]);

                            $existingFormIds[] = $form['id'];
                        } else {
                            $record = FormLayanan::create([
                                'layanan_id' => $layananId,
                                'nama_form'  => $form['nama_form'] ?? '',
                                'tipe_form'  => $form['tipe_form'] ?? 'text',
                                'options'    => $optionsJson,
                                'urutan'     => $form['urutan'] ?? 0,
                                'required'   => isset($form['required']) ? (int)$form['required'] : 1,
                            ]);

                            $existingFormIds[] = $record->id;
                        }
                    }

                    FormLayanan::where('layanan_id', $layananId)
                        ->whereNotIn('id', $existingFormIds)
                        ->delete();
                }
            });

            return redirect()->route('admin.layanan.index')
                ->with('success', 'Layanan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui layanan: ' . $e->getMessage());
        }
    }

    public function toggle($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->tersedia = $layanan->tersedia ? 0 : 1;
        $layanan->save();

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Status layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
