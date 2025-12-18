<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Ganti RkaService dengan Helpers atau Service Class yang sesuai
use App\Services\RkaService; 
use Illuminate\Validation\ValidationException;

class SipepengController extends Controller
{
    protected $rkaService;

    public function __construct(RkaService $rkaService)
    {
        // Dependency Injection
        $this->rkaService = $rkaService;
    }

    /**
     * Metode untuk mengambil data RKA
     * URL API Sipepeng: [GET] /v2/rka/sistemlain/latest/{tahun_anggaran}/{unitkerja_source_key}
     */
    public function getLatestRka(Request $request)
    {
        try {
            // Validasi Input
            $validated = $request->validate([
                'tahun_anggaran' => 'required|integer|digits:4', 
                'unitkerja_source_key' => 'required|string|max:10', 
            ]);

            $rkaData = $this->rkaService->getLatestRka(
                $validated['tahun_anggaran'], 
                $validated['unitkerja_source_key']
            );

            return response()->json([
                'status' => 'success',
                'data' => $rkaData,
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Input permintaan tidak valid.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            // Error dari Service Class (gagal Auth/koneksi API)
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal terhubung atau mengambil data dari Sipepeng.',
                'details' => $e->getMessage(),
            ], 500);
        }
    }
    
    // Metode lain terkait Sipepeng bisa ditambahkan di sini di masa depan
    // public function getPegawaiData() { ... }
}