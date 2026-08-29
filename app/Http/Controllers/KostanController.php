<?php

namespace App\Http\Controllers;

use App\Models\Kostan;
use Illuminate\Support\Facades\DB;

class KostanController extends Controller
{
    public function index()
    {
        $kostan = Kostan::where('aktif', true)
            ->orderBy('id_kostan')
            ->get();

        return view('admin.kostan.index', compact('kostan'));
    }

    public function show($id)
    {
        $kostan = Kostan::where('id_kostan', $id)
            ->where('aktif', true)
            ->firstOrFail();

        $kamar = DB::table('kamar')
            ->where('id_kostan', $id)
            ->orderBy('nomor_kamar')
            ->get();

        return view(
            'admin.kostan.show',
            compact('kostan', 'kamar')
        );
    }

    public function penghuni($id)
    {
        $kostan = Kostan::where('id_kostan', $id)
            ->where('aktif', true)
            ->firstOrFail();

        $kamar = DB::table('kamar')
            ->leftJoin('sewa', function ($join) {
                $join->on(
                    'kamar.id_kamar',
                    '=',
                    'sewa.id_kamar'
                )->where(
                    'sewa.status',
                    '=',
                    'aktif'
                );
            })
            ->leftJoin(
                'penghuni',
                'sewa.id_penghuni',
                '=',
                'penghuni.id_penghuni'
            )
            ->where(
                'kamar.id_kostan',
                $id
            )
            ->select(
                'kamar.id_kamar',
                'kamar.nomor_kamar',
                'kamar.harga_per_bulan',
                'kamar.status as status_kamar',

                'sewa.id_sewa',
                'sewa.tanggal_mulai',
                'sewa.tanggal_akhir',

                'penghuni.id_penghuni',
                'penghuni.nama_lengkap',
                'penghuni.jenis_kelamin',
                'penghuni.pekerjaan',
                'penghuni.no_hp',
                'penghuni.alamat',
                'penghuni.foto_ktp'
            )
            ->orderBy('kamar.nomor_kamar')
            ->get();

        return view(
            'admin.kostan.penghuni',
            compact('kostan', 'kamar')
        );
    }
}