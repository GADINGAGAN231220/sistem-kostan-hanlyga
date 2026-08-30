<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenghuniController extends Controller
{
    /**
     * Menampilkan form tambah penghuni
     */
    public function create($id_kostan)
    {
        // Ambil kamar yang masih tersedia
        $kamar = Kamar::where('id_kostan', $id_kostan)
            ->where('status', 'tersedia')
            ->orderBy('nomor_kamar', 'asc')
            ->get();

        // Tampilkan halaman form
        return view(
            'admin.penghuni.create',
            compact('kamar', 'id_kostan')
        );
    }


    /**
     * Menyimpan data penghuni
     */
    public function store(Request $request, $id_kostan)
    {
        // Validasi data
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:150',

            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',

            'pekerjaan' => 'nullable|string|max:150',

            'no_hp' => 'required|string|max:30',

            'alamat' => 'nullable|string',

            'tanggal_lahir' => 'nullable|date',

            'foto_ktp' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'id_kamar' => 'required|exists:kamar,id_kamar',

            'tanggal_mulai' => 'required|date',

            'tanggal_akhir' => 'required|date|after:tanggal_mulai',

            'harga_bulanan' => 'required|numeric|min:0',

            'catatan' => 'nullable|string',
        ]);


        DB::transaction(function () use (
            $request,
            $validated
        ) {

            /*
             * Cek kamar
             */
            $kamar = Kamar::where(
                'id_kamar',
                $validated['id_kamar']
            )
                ->where('status', 'tersedia')
                ->lockForUpdate()
                ->firstOrFail();


            /*
             * Buat penghuni
             */
            $penghuni = new Penghuni();

            $penghuni->nama_lengkap =
                $validated['nama_lengkap'];

            $penghuni->jenis_kelamin =
                $validated['jenis_kelamin'];

            $penghuni->pekerjaan =
                $validated['pekerjaan'] ?? null;

            $penghuni->no_hp =
                $validated['no_hp'];

            $penghuni->alamat =
                $validated['alamat'] ?? null;

            $penghuni->tanggal_lahir =
                $validated['tanggal_lahir'] ?? null;

            $penghuni->status = 'aktif';


            /*
             * Upload KTP
             */
            if ($request->hasFile('foto_ktp')) {

                $folder = public_path('uploads/ktp');

                if (!is_dir($folder)) {
                    mkdir($folder, 0755, true);
                }

                $file = $request->file('foto_ktp');

                $namaFile =
                    time()
                    . '_'
                    . uniqid()
                    . '.'
                    . $file->getClientOriginalExtension();

                $file->move(
                    $folder,
                    $namaFile
                );

                $penghuni->foto_ktp = $namaFile;
            }


            // Simpan penghuni
            $penghuni->save();


            /*
             * Buat data sewa
             */
            Sewa::create([
                'id_penghuni' =>
                    $penghuni->id_penghuni,

                'id_kamar' =>
                    $validated['id_kamar'],

                'tanggal_mulai' =>
                    $validated['tanggal_mulai'],

                'tanggal_akhir' =>
                    $validated['tanggal_akhir'],

                'harga_bulanan' =>
                    $validated['harga_bulanan'],

                'status' =>
                    'aktif',

                'catatan' =>
                    $validated['catatan'] ?? null,
            ]);


            /*
             * Ubah kamar menjadi terisi
             */
            $kamar->update([
                'status' => 'terisi'
            ]);
        });


        /*
         * Kembali ke halaman penghuni
         */
        return redirect()
            ->route(
                'kostan.penghuni',
                $id_kostan
            )
            ->with(
                'success',
                'Penghuni berhasil ditambahkan.'
            );
    }
}