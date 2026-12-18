<?php

namespace App\Http\Controllers;

use App\Models\AgendaAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaAkademikController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:120',
            'jenis' => 'required|in:kegiatan,ujian,rapat,libur',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'catatan' => 'nullable|string|max:500',
        ]);

        $data['guru_id'] = Auth::id();

        AgendaAkademik::create($data);

        return redirect()->route('guru.dashboard')->with('success', 'Agenda berhasil ditambahkan ke kalender.');
    }

    public function destroy(AgendaAkademik $agenda)
    {
        abort_unless($agenda->guru_id === Auth::id(), 403);

        $agenda->delete();

        return redirect()->route('guru.dashboard')->with('success', 'Agenda dihapus dari kalender.');
    }
}
