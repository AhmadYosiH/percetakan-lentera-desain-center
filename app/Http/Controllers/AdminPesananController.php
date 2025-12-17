<?php

    namespace App\Http\Controllers;

    use Carbon\Carbon;
    use App\Models\Pesanan;
    use App\Models\DetailPesanan;
    use App\Models\Notifikasi;
    use Illuminate\Http\Request;

    class AdminPesananController extends Controller
    {
        public function index(Request $request)
        {
            $search = $request->input('search');

            $pesanans = Pesanan::with(['layanan', 'user'])
                ->when($search, function ($query, $search) {
                    return $query->whereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('layanan', function ($q) use ($search) {
                        $q->where('nama_layanan', 'like', "%{$search}%");
                    });
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('admin.pesanan', compact('pesanans', 'search'));
        }

        public function ubahStatus($id)
        {
        $pesanan = Pesanan::findOrFail($id);

        switch ($pesanan->status_pesanan) {
            case 'pending':
                $pesanan->status_pesanan = 'dalam pengerjaan';
                $pesan = "Pesanan anda dengan kode pesanan {$pesanan->id_pesanan} sudah dalam tahap pengerjaan.";
                break;

            case 'dalam pengerjaan':
                $pesanan->status_pesanan = 'selesai';
                $pesan = "Pesanan anda dengan kode pesanan {$pesanan->id_pesanan} telah selesai dikerjakan.";
                break;

            default:
                return redirect()->back()->with('info', 'Pesanan sudah selesai dan tidak dapat diubah lagi.');
        }

        $pesanan->save();

        Notifikasi::create([
            'pesanan_id' => $pesanan->id_pesanan,
            'user_id' => $pesanan->user_id,
            'isi_notifikasi' => $pesan,
            'status_baca' => 0,
            'waktu_kirim' => now(),
        ]);

        return redirect()->back()->with('success', "Status pesanan berhasil diubah menjadi {$pesanan->status_pesanan} dan notifikasi telah dikirim.");
        }

        public function edit($id)
        {
            $pesanan = Pesanan::with(['user', 'layanan'])->findOrFail($id);
            return view('admin.pesanan-edit', compact('pesanan'));
        }

        public function updateDetail(Request $request, $id)
        {
            $detail = DetailPesanan::findOrFail($id);

            $fillable = [
                'nama', 'jenis', 'ukuran', 'font', 'warna', 'alamat', 'custom',
                'no_telp', 'keterangan', 'upload_file'
            ];

            $data = $request->only($fillable);

            if ($request->hasFile('upload_file')) {
                $file = $request->file('upload_file');
                $path = $file->store('uploads', 'public');
                $data['upload_file'] = 'storage/' . $path;
            }

            session(['detail_update_data' => $data, 'detail_update_id' => $id]);

            return redirect()->route('admin.pesanan.notifikasi.form', ['id' => $detail->pesanan_id]);
        }


        public function notifikasiForm($id)
        {
        $pesanan = Pesanan::findOrFail($id);
        return view('admin.notifikasi', compact('pesanan'));
        }

        public function kirimNotifikasi(Request $request, $id)
        {
        $request->validate([
            'pilihan' => 'required|in:ya,tidak',
            'isi_notifikasi' => 'nullable|string|max:255',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        $data = session('detail_update_data');
        $detailId = session('detail_update_id');

        if ($data && $detailId) {
            $detail = DetailPesanan::findOrFail($detailId);
            $detail->update($data);

            session()->forget(['detail_update_data', 'detail_update_id']);
        }

        if ($request->pilihan === 'ya') {
            Notifikasi::create([
                'pesanan_id' => $pesanan->id_pesanan,
                'user_id' => $pesanan->user_id,
                'isi_notifikasi' => $request->isi_notifikasi ?? 'Perubahan pada pesanan Anda telah diperbarui.',
                'status_baca' => 0,
                'waktu_kirim' => Carbon::now(),
            ]);

            return redirect()->route('admin.pesanan.index')
                ->with('success', 'Perubahan pesanan berhasil diperbaharui.');
        }

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Perubahan pesanan berhasil diperbaharui.');
        }

        public function destroy($id)
        {
            $pesanan = Pesanan::findOrFail($id);
            $pesanan->delete();

            return redirect()->route('admin.pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
        }

        public function pesananPending(Request $request)
        {
            $search = $request->input('search');

            $pesanans = Pesanan::with(['user', 'layanan'])
                ->whereNotNull('status_pembayaran')
                ->where('status_pesanan', 'pending')
                ->when($search, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('id_pesanan', 'like', "%{$search}%")
                        ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('layanan', fn($q) => $q->where('nama_layanan', 'like', "%{$search}%"));
                    });
                })
                ->latest()
                ->paginate(10);

            return view('admin.pesanan-pending', compact('pesanans', 'search'));
        }

        public function pesananDalamPengerjaan(Request $request)
        {
            $search = $request->input('search');

            $pesanans = Pesanan::with(['user', 'layanan'])
                ->where('status_pesanan', 'dalam pengerjaan')
                ->when($search, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('id_pesanan', 'like', "%{$search}%")
                        ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('layanan', fn($q) => $q->where('nama_layanan', 'like', "%{$search}%"));
                    });
                })
                ->latest()
                ->paginate(10);

            return view('admin.pesanan-dalam-pengerjaan', compact('pesanans', 'search'));
        }

        public function pesananSelesai(Request $request)
        {
            $search = $request->input('search');

            $pesanans = Pesanan::with(['user', 'layanan'])
                ->where('status_pesanan', 'selesai')
                ->when($search, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('id_pesanan', 'like', "%{$search}%")
                        ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('layanan', fn($q) => $q->where('nama_layanan', 'like', "%{$search}%"));
                    });
                })
                ->latest()
                ->paginate(10);

            return view('admin.pesanan-selesai', compact('pesanans', 'search'));
        }
    }
