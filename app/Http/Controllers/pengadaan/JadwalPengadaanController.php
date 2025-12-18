<?php

namespace App\Http\Controllers\pengadaan;

use App\Http\Controllers\Controller;
use App\Models\JadwalPengadaan;
use App\Models\Pengadaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class JadwalPengadaanController extends Controller
{
    /**
     * Menampilkan halaman index Jadwal Pengadaan.
     * DAN
     * Menyediakan data untuk DataTables (AJAX).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = JadwalPengadaan::with('pengadaan.masterKebutuhan');

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->addColumn('pengadaan_info', function ($j) {
                    // ... (logika ini sudah benar)
                    $pengadaan = $j->pengadaan;
                    if (!$pengadaan) {
                        return '<span class="text-danger fst-italic">Pengadaan Dihapus</span>';
                    }
                    $kebutuhan = $pengadaan->masterKebutuhan->penjelasan ?? 'N/A';
                    if ($j->kegiatan === 'Draft') {
                        return "<span class=\"text-muted fst-italic\">(Draft untuk ID: {$pengadaan->id})</span>";
                    }
                    return "ID: <strong>{$pengadaan->id}</strong><br><small>{$kebutuhan}</small>";
                })
                ->addColumn('kegiatan_formatted', function ($j) {
                    // ... (logika ini sudah benar)
                    $badge = match ($j->kegiatan) {
                        'Draft' => '<span class="badge bg-secondary">Draft</span>',
                        'Pengumuman' => '<span class="badge bg-info">Pengumuman</span>',
                        'Pemberian Penjelasan' => '<span class="badge bg-primary">Pemberian Penjelasan</span>',
                        'Pemasukan Penawaran' => '<span class="badge bg-success">Pemasukan Penawaran</span>',
                        'Evaluasi Penawaran' => '<span class="badge bg-warning text-dark">Evaluasi Penawaran</span>',
                        'Penetapan Pemenang' => '<span class="badge bg-danger">Penetapan Pemenang</span>',
                        default => '<span class="badge bg-light text-dark">' . e($j->kegiatan) . '</span>',
                    };
                    return $badge;
                })

                // Kolom 3: Format Waktu Mulai
                ->addColumn('waktu_mulai_formatted', function ($j) {
                    // $j->timestamp_start sudah jadi objek Carbon karena $casts di Model
                    return $j->timestamp_start->isoFormat('DD MMM YYYY, HH:mm');
                })

                // Kolom 4: Format Waktu Selesai
                ->addColumn('waktu_selesai_formatted', function ($j) {
                    if (!$j->timestamp_end) {
                        return '<span class="text-muted fst-italic">Belum diatur</span>';
                    }
                    // $j->timestamp_end sudah jadi objek Carbon
                    return $j->timestamp_end->isoFormat('DD MMM YYYY, HH:mm');
                })

                // Kolom 5: Tombol Aksi (Edit & Delete)
                ->addColumn('action', function ($j) {
                    // (Logika aksi ini dari saran sebelumnya, yang sudah SINKRON dengan JS Anda)

                    $editUrl = route('jadwal-pengadaan.edit', $j->id);
                    $editBtn =
                        '<button type="button" class="btn btn-sm btn-outline-success me-1" 
                                onclick="openEditModal(\'' .
                        $editUrl .
                        '\')"
                                title="Edit Jadwal">
                                <i class="bi bi-pencil"></i>
                            </button>';

                    $deleteUrl = route('jadwal-pengadaan.destroy', $j->id);
                    $deleteName = e($j->kegiatan . ' (ID Pengadaan: ' . $j->pengadaan_id . ')');
                    $deleteBtn =
                        '<button type="button" class="btn btn-sm btn-outline-danger" 
                                data-url="' .
                        $deleteUrl .
                        '"
                                data-name="' .
                        $deleteName .
                        '"
                                onclick="showDeleteModal(this)"
                                title="Hapus Jadwal">
                                <i class="bi bi-trash"></i>
                            </button>';

                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })

                // Tentukan kolom mana yang mengandung HTML
                ->rawColumns([
                    'pengadaan_info',
                    'kegiatan_formatted',
                    'waktu_selesai_formatted',
                    'action',
                ])
                ->make(true);
        }

        // Jika bukan request AJAX, kembalikan view seperti biasa
        return view('pengadaans.jadwal.index');
    }

    /**
     * Menyimpan Jadwal Pengadaan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengadaan_id' => 'required|exists:pengadaan,id',
            'kegiatan' => 'required|string|max:255',
            'timestamp_start' => 'required|date_format:Y-m-d\TH:i', // Diubah jadi required
            'timestamp_end' => 'nullable|date_format:Y-m-d\TH:i|after_or_equal:timestamp_start',
            'urutan' => 'required|integer|min:1', // Ubah min jadi 1
        ]);

        DB::beginTransaction();
        try {
            // Langsung buat data baru. Tidak perlu cek "Draft" lagi.
            JadwalPengadaan::create($validated);
            DB::commit();
            return response()->json(['success' => 'Tahapan jadwal baru berhasil ditambahkan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menyimpan jadwal pengadaan: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal menyimpan jadwal pengadaan.'], 500);
        }
    }

    /**
     * Mengambil data Jadwal untuk form edit (AJAX).
     */
    public function edit(JadwalPengadaan $jadwalPengadaan)
    {
        $jadwalPengadaan->load('pengadaan.masterKebutuhan');
        $pengadaan = $jadwalPengadaan->pengadaan;
        $select2Data = null;

        if ($pengadaan) {
            $kebutuhan = $pengadaan->masterKebutuhan->penjelasan ?? 'N/A';
            $status = match ((int) $pengadaan->status) {
                3 => 'Disetujui',
                4 => 'BAST-0',
                5 => 'BAST',
                6 => 'Selesai',
                default => 'Unknown',
            };
            $text = "ID: {$pengadaan->id} | Kebutuhan: {$kebutuhan} | Status: {$status}";
            $select2Data = ['id' => $pengadaan->id, 'text' => $text];
        }

        return response()->json([
            'jadwal' => $jadwalPengadaan,
            'pengadaan_select2' => $select2Data,
            'start_formatted' => $jadwalPengadaan->timestamp_start?->format('Y-m-d\TH:i'),
            'end_formatted' => $jadwalPengadaan->timestamp_end?->format('Y-m-d\TH:i'),
            'update_url' => route('jadwal-pengadaan.update', $jadwalPengadaan->id),
        ]);
    }

    /**
     * Memperbarui Jadwal Pengadaan.
     */
    public function update(Request $request, JadwalPengadaan $jadwalPengadaan)
    {
        $validated = $request->validate([
            // pengadaan_id tidak divalidasi karena disabled (tidak dikirim oleh form)
            'kegiatan' => 'required|string|max:255',
            'timestamp_start' => 'required|date_format:Y-m-d\TH:i',
            'timestamp_end' => 'nullable|date_format:Y-m-d\TH:i|after_or_equal:timestamp_start',
            'urutan' => 'required|integer|min:1',
        ]);

        // Tambahkan pengadaan_id secara manual dari data yang ada
        $validated['pengadaan_id'] = $jadwalPengadaan->pengadaan_id;

        DB::beginTransaction();
        try {
            $jadwalPengadaan->update($validated);
            DB::commit();
            return response()->json(['success' => 'Jadwal Pengadaan berhasil diperbarui.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal memperbarui jadwal pengadaan: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal memperbarui jadwal pengadaan.'], 500);
        }
    }

    /**
     * Menghapus Jadwal Pengadaan (AJAX).
     */
    public function destroy(JadwalPengadaan $jadwalPengadaan)
    {
        try {
            // Cek jika ini adalah 'Draft', beri pesan khusus
            if ($jadwalPengadaan->kegiatan === 'Draft') {
                return response()->json(['error' => 'Data "Draft" tidak dapat dihapus, hanya bisa diperbarui.'], 422);
            }

            $jadwalPengadaan->delete();
            return response()->json(['success' => 'Jadwal Pengadaan berhasil dihapus.']);
        } catch (\Exception $e) {
            Log::error('Gagal menghapus jadwal pengadaan: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal menghapus jadwal pengadaan.'], 500);
        }
    }

    /**
     * [BARU] Menyediakan data Pengadaan untuk Select2 AJAX.
     * (Dipanggil dari modal create jadwal)
     */
    public function searchPengadaan(Request $request)
    {
        $search = $request->input('search', '');

        // Query awal: Hanya Pengadaan yang 'aktif' (belum selesai)
        // (Anda bisa sesuaikan filter status ini sesuai kebutuhan)
        $query = Pengadaan::with('masterKebutuhan')->where('status', '>=', 3);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                // Cari berdasarkan ID Pengadaan
                $q->where('id', 'LIKE', "%{$search}%")
                    // ATAU cari berdasarkan penjelasan di MasterKebutuhan
                    ->orWhereHas('masterKebutuhan', function ($mq) use ($search) {
                        $mq->where('penjelasan', 'LIKE', "%{$search}%");
                    });
            });
        }

        $pengadaans = $query->limit(10)->get(); // Ambil 10 hasil teratas

        $results = $pengadaans->map(function ($p) {
            $kebutuhan = $p->masterKebutuhan->penjelasan ?? 'N/A';
            return [
                'id' => $p->id,
                'text' => "ID: {$p->id} | Kebutuhan: {$kebutuhan}",
            ];
        });

        // Format yang diharapkan Select2 di JS: { "items": [...] }
        // (Ini harus cocok dengan 'processResults' di JS Anda)
        return response()->json(['items' => $results]);
    }
}
