<?php

namespace App\Http\Controllers;

use App\Services\BantuanBot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BantuanController extends Controller
{
    /**
     * Jawab pertanyaan pengguna lewat chatbot bantuan.
     * Berlaku untuk siswa dan guru; isi jawaban menyesuaikan peran akun.
     */
    public function tanya(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pesan' => 'required|string|max:300',
        ], [
            'pesan.required' => 'Tulis pertanyaanmu dulu ya.',
            'pesan.max' => 'Pertanyaannya terlalu panjang, maksimal 300 karakter.',
        ]);

        $role = $request->user()->role === 'guru' ? 'guru' : 'siswa';
        $hasil = BantuanBot::jawab($validated['pesan'], $role);

        // Pertanyaan yang belum bisa dijawab dicatat (tanpa identitas pengguna)
        // supaya bisa dilihat di storage/logs lalu ditambahkan ke BantuanBot.
        if (! $hasil['dikenali']) {
            Log::info('Bantuan bot: pertanyaan belum terjawab', [
                'role' => $role,
                'pesan' => $validated['pesan'],
            ]);
        }

        return response()->json($hasil);
    }
}
