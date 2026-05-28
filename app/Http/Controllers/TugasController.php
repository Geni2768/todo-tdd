<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $tugas = Tugas::latest()->get();

        $selesai = [];

        if($request->tanggal_awal && $request->tanggal_akhir){

            $selesai = Tugas::where('selesai', true)
                ->whereBetween('selesai_pada', [
                    $request->tanggal_awal,
                    $request->tanggal_akhir
                ])
                ->get();
        }

        $laporan = Tugas::select(
                'deadline',
                DB::raw('count(*) as jumlah')
            )
            ->groupBy('deadline')
            ->orderBy('deadline')
            ->get();

        return view('tugas.index', compact(
            'tugas',
            'selesai',
            'laporan'
        ));
    }

    public function store(Request $request)
    {
        Tugas::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
        ]);

        return redirect('/');
    }

    public function selesai($id)
    {
        $tugas = Tugas::findOrFail($id);

        $tugas->update([
            'selesai' => true,
            'selesai_pada' => now()
        ]);

        return redirect('/');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);

        if(!$tugas->selesai){

            $tugas->delete();
        }

        return redirect('/');
    }

    public function update(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);

        if(!$tugas->selesai){

            $tugas->update([

                'judul' => $request->judul,

                'deskripsi' => $request->deskripsi,

                'deadline' => $request->deadline

            ]);
        }

        return redirect('/');
    }
}
