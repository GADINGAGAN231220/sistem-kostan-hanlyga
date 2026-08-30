<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Penghuni</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            color: #111827;
        }

        .header {
            background: #111827;
            color: white;
            padding: 25px 40px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
        }

        .header p {
            margin: 7px 0 0;
            color: #d1d5db;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .title {
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 26px;
        }

        .kostan-info {
            background: #f3f4f6;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .required {
            color: #dc2626;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #111827;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info {
            font-size: 13px;
            color: #6b7280;
            margin-top: 6px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error ul {
            margin: 0;
            padding-left: 20px;
        }

        .button-area {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .button {
            display: inline-block;
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        .button-primary {
            background: #111827;
            color: white;
        }

        .button-primary:hover {
            background: #1f2937;
        }

        .button-secondary {
            background: #e5e7eb;
            color: #111827;
        }

        .button-secondary:hover {
            background: #d1d5db;
        }

        .readonly {
            background: #f3f4f6;
            cursor: not-allowed;
        }

        .empty-room {
            padding: 12px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 8px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 650px) {

            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .header {
                padding: 20px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>


<body>

    <!-- HEADER -->

    <div class="header">

        <h1>HANLYGA KOST</h1>

        <p>Sistem Pengelolaan Kost</p>

    </div>


    <!-- CONTAINER -->

    <div class="container">

        <div class="card">

            <h2 class="title">
                Tambah Penghuni
            </h2>


            <!-- INFO KOSTAN -->

            <div class="kostan-info">

                <strong>
                    Menambahkan penghuni ke Kostan ID:
                </strong>

                {{ $id_kostan }}

            </div>


            <!-- PESAN ERROR -->

            @if ($errors->any())

                <div class="error">

                    <strong>
                        Terjadi kesalahan:
                    </strong>

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- FORM -->

            <form
                action="{{ route('penghuni.store', $id_kostan) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf


                <!-- NAMA LENGKAP -->

                <div class="form-group">

                    <label>

                        Nama Lengkap

                        <span class="required">
                            *
                        </span>

                    </label>

                    <input
                        type="text"
                        name="nama_lengkap"
                        value="{{ old('nama_lengkap') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >

                </div>


                <!-- JENIS KELAMIN -->

                <div class="form-group">

                    <label>

                        Jenis Kelamin

                        <span class="required">
                            *
                        </span>

                    </label>

                    <select
                        name="jenis_kelamin"
                        required
                    >

                        <option value="">
                            -- Pilih Jenis Kelamin --
                        </option>

                        <option
                            value="Laki-laki"
                            {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}
                        >
                            Laki-laki
                        </option>

                        <option
                            value="Perempuan"
                            {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}
                        >
                            Perempuan
                        </option>

                    </select>

                </div>


                <!-- KERJA / MAGANG -->

                <div class="form-group">

                    <label for="kerja_magang_dimana">

                        Kerja/Magang Dimana

                        <span class="required">
                            *
                        </span>

                    </label>

                    <input
                        type="text"
                        id="kerja_magang_dimana"
                        name="kerja_magang_dimana"
                        value="{{ old('kerja_magang_dimana') }}"
                        placeholder="Contoh: PT. ABC / Universitas / Toko XYZ"
                        maxlength="150"
                        required
                    >

                    <div class="info">

                        Wajib diisi karena kostan diperuntukkan
                        bagi pekerja dan mahasiswa.

                    </div>

                    @error('kerja_magang_dimana')

                        <small style="color:red;">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <!-- NO HP PENYEWA -->

                <div class="form-group">

                    <label for="no_hp_penyewa">

                        No. HP Penyewa

                        <span class="required">
                            *
                        </span>

                    </label>

                    <input
                        type="text"
                        id="no_hp_penyewa"
                        name="no_hp_penyewa"
                        value="{{ old('no_hp_penyewa') }}"
                        placeholder="08xxxxxxxxxx"
                        maxlength="30"
                        required
                    >

                </div>


                <!-- NO HP KELUARGA -->

                <div class="form-group">

                    <label for="no_hp_keluarga">

                        No. HP Keluarga

                        <span class="required">
                            *
                        </span>

                    </label>

                    <input
                        type="text"
                        id="no_hp_keluarga"
                        name="no_hp_keluarga"
                        value="{{ old('no_hp_keluarga') }}"
                        placeholder="08xxxxxxxxxx"
                        maxlength="30"
                        required
                    >

                    <div class="info">

                        Digunakan sebagai kontak darurat.

                    </div>

                </div>


                <!-- KAMAR -->

                <div class="form-group">

                    <label for="id_kamar">

                        Kamar

                        <span class="required">
                            *
                        </span>

                    </label>


                    @if ($kamar->count() > 0)

                        <select
                            name="id_kamar"
                            id="id_kamar"
                            required
                        >

                            <option value="">

                                -- Pilih Kamar Kosong --

                            </option>


                            @foreach ($kamar as $item)

                                <option
                                    value="{{ $item->id_kamar }}"
                                    data-harga="{{ $item->harga_per_bulan }}"
                                    {{ old('id_kamar') == $item->id_kamar ? 'selected' : '' }}
                                >

                                    {{ $item->nomor_kamar }}

                                    -
                                    
                                    Rp
                                    {{ number_format($item->harga_per_bulan, 0, ',', '.') }}

                                </option>

                            @endforeach

                        </select>


                        <div class="info">

                            Hanya kamar yang berstatus tersedia
                            yang dapat dipilih.

                        </div>

                    @else

                        <div class="empty-room">

                            ⚠️ Tidak ada kamar kosong
                            untuk kostan ini.

                        </div>

                    @endif

                </div>


                <!-- HARGA BULANAN -->

                <div class="form-group">

                    <label for="harga_bulanan">

                        Harga Bulanan

                        <span class="required">
                            *
                        </span>

                    </label>

                    <input
                        type="number"
                        name="harga_bulanan"
                        id="harga_bulanan"
                        value="{{ old('harga_bulanan') }}"
                        placeholder="Harga otomatis mengikuti kamar"
                        readonly
                        class="readonly"
                        required
                    >

                    <div class="info">

                        Harga otomatis mengikuti kamar
                        yang dipilih.

                    </div>

                </div>


                <!-- TANGGAL MULAI -->

                <div class="form-group">

                    <label for="tanggal_mulai">

                        Tanggal Mulai

                        <span class="required">
                            *
                        </span>

                    </label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggal_mulai"
                        value="{{ old('tanggal_mulai') }}"
                        required
                    >

                    <div class="info">

                        Masa sewa selalu dimulai
                        pada tanggal 1.

                    </div>

                    @error('tanggal_mulai')

                        <small style="color:red;">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <!-- TANGGAL AKHIR -->

                <div class="form-group">

                    <label for="tanggal_akhir">

                        Tanggal Akhir

                    </label>

                    <input
                        type="date"
                        id="tanggal_akhir"
                        readonly
                        class="readonly"
                    >

                    <div class="info">

                        Otomatis menjadi hari terakhir
                        pada bulan tersebut.

                    </div>

                </div>


                <!-- FOTO KTP -->

                <div class="form-group">

                    <label for="foto_ktp">

                        Foto KTP

                        <span class="required">
                            *
                        </span>

                    </label>

                    <input
                        type="file"
                        id="foto_ktp"
                        name="foto_ktp"
                        accept=".jpg,.jpeg,.png"
                        required
                    >

                    <div class="info">

                        Format JPG/JPEG/PNG.
                        Maksimal 2 MB.

                    </div>

                </div>


                <!-- CATATAN -->

                <div class="form-group">

                    <label for="catatan">

                        Catatan

                    </label>

                    <textarea
                        id="catatan"
                        name="catatan"
                        placeholder="Catatan tambahan jika diperlukan..."
                    >{{ old('catatan') }}</textarea>

                </div>


                <!-- BUTTON -->

                <div class="button-area">

                    <button
                        type="submit"
                        class="button button-primary"
                        @if($kamar->count() == 0)
                            disabled
                        @endif
                    >

                        Simpan Penghuni

                    </button>


                    <a
                        href="{{ route('kostan.penghuni', $id_kostan) }}"
                        class="button button-secondary"
                    >

                        Kembali

                    </a>

                </div>


            </form>

        </div>

    </div>


    <!-- JAVASCRIPT -->

    <script>

        /*
        |--------------------------------------------------------------------------
        | HARGA OTOMATIS SESUAI KAMAR
        |--------------------------------------------------------------------------
        */

        const kamarSelect =
            document.getElementById('id_kamar');

        const hargaInput =
            document.getElementById('harga_bulanan');


        if (kamarSelect) {

            kamarSelect.addEventListener(
                'change',
                function () {

                    const selected =
                        this.options[
                            this.selectedIndex
                        ];

                    const harga =
                        selected.getAttribute(
                            'data-harga'
                        );

                    if (harga) {

                        hargaInput.value = harga;

                    } else {

                        hargaInput.value = '';

                    }

                }
            );


            /*
            |----------------------------------------------------------------------
            | Jika ada old value setelah validasi gagal
            |---------------------------------------------------------------------- 
            */

            const selectedAwal =
                kamarSelect.options[
                    kamarSelect.selectedIndex
                ];

            if (selectedAwal) {

                const hargaAwal =
                    selectedAwal.getAttribute(
                        'data-harga'
                    );

                if (hargaAwal) {

                    hargaInput.value =
                        hargaAwal;

                }

            }

        }


        /*
        |--------------------------------------------------------------------------
        | TANGGAL MULAI & TANGGAL AKHIR
        |--------------------------------------------------------------------------
        |
        | Contoh:
        |
        | 01-08-2026
        |       ↓
        | 31-08-2026
        |
        | 01-09-2026
        |       ↓
        | 30-09-2026
        |
        | 01-02-2027
        |       ↓
        | 28-02-2027
        |
        */

        const tanggalMulai =
            document.getElementById(
                'tanggal_mulai'
            );

        const tanggalAkhir =
            document.getElementById(
                'tanggal_akhir'
            );


        function updateTanggalAkhir() {

            if (!tanggalMulai.value) {

                tanggalAkhir.value = '';

                return;

            }


            /*
            |----------------------------------------------------------------------
            | Ambil tanggal
            |---------------------------------------------------------------------- 
            */

            const tanggal =
                new Date(
                    tanggalMulai.value +
                    'T00:00:00'
                );


            /*
            |----------------------------------------------------------------------
            | Paksa tanggal menjadi tanggal 1
            |---------------------------------------------------------------------- 
            */

            if (tanggal.getDate() !== 1) {

                tanggal.setDate(1);


                const tahun =
                    tanggal.getFullYear();

                const bulan =
                    String(
                        tanggal.getMonth() + 1
                    ).padStart(2, '0');


                tanggalMulai.value =
                    tahun +
                    '-' +
                    bulan +
                    '-01';

            }


            /*
            |----------------------------------------------------------------------
            | Cari hari terakhir bulan
            |---------------------------------------------------------------------- 
            */

            const tahun =
                tanggal.getFullYear();

            const bulan =
                tanggal.getMonth();


            const akhir =
                new Date(
                    tahun,
                    bulan + 1,
                    0
                );


            const tahunAkhir =
                akhir.getFullYear();

            const bulanAkhir =
                String(
                    akhir.getMonth() + 1
                ).padStart(2, '0');

            const hariAkhir =
                String(
                    akhir.getDate()
                ).padStart(2, '0');


            /*
            |----------------------------------------------------------------------
            | Masukkan tanggal akhir otomatis
            |---------------------------------------------------------------------- 
            */

            tanggalAkhir.value =
                tahunAkhir +
                '-' +
                bulanAkhir +
                '-' +
                hariAkhir;

        }


        if (tanggalMulai) {

            tanggalMulai.addEventListener(
                'change',
                updateTanggalAkhir
            );

            updateTanggalAkhir();

        }

    </script>

</body>

</html>