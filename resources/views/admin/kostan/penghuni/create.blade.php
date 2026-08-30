<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Penghuni - Hanlyga Kost</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        .header {
            background: #111827;
            color: white;
            padding: 25px 50px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
        }

        .header p {
            margin: 6px 0 0;
            color: #d1d5db;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.07);
        }

        .title {
            margin-bottom: 30px;
        }

        .title h2 {
            margin: 0;
            font-size: 26px;
        }

        .title p {
            color: #6b7280;
            margin-top: 8px;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin: 30px 0 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #111827;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .required {
            color: #dc2626;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .error ul {
            margin: 0;
            padding-left: 20px;
        }

        .info {
            background: #eff6ff;
            color: #1e40af;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 13px 22px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        .btn-back {
            background: #e5e7eb;
            color: #111827;
        }

        .btn-save {
            background: #111827;
            color: white;
        }

        .btn-save:hover {
            background: #374151;
        }

        .file-info {
            margin-top: 7px;
            font-size: 13px;
            color: #6b7280;
        }

        @media (max-width: 700px) {

            .header {
                padding: 22px 20px;
            }

            .container {
                margin-top: 20px;
            }

            .card {
                padding: 20px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>


<body>

    <!-- HEADER -->

    <div class="header">

        <h1>HANLYGA KOST</h1>

        <p>
            Sistem Pengelolaan Kost
        </p>

    </div>


    <!-- CONTENT -->

    <div class="container">

        <div class="card">

            <div class="title">

                <h2>
                    Tambah Penghuni
                </h2>

                <p>
                    Masukkan data penghuni baru
                </p>

            </div>


            {{-- ERROR VALIDASI --}}

            @if ($errors->any())

                <div class="error">

                    <strong>
                        Terdapat kesalahan:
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


            <div class="info">

                KTP hanya dapat diakses oleh administrator.

                Pastikan data yang dimasukkan sudah benar.

            </div>


            <form
                action="{{ route('penghuni.store', $id_kostan) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf


                <!-- ============================= -->
                <!-- DATA PRIBADI -->
                <!-- ============================= -->

                <div class="section-title">
                    Data Pribadi
                </div>


                <div class="form-group">

                    <label>
                        Nama Lengkap
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_lengkap"
                        value="{{ old('nama_lengkap') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >

                </div>


                <div class="row">

                    <div class="form-group">

                        <label>
                            Jenis Kelamin
                            <span class="required">*</span>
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


                    <div class="form-group">

                        <label>
                            Tanggal Lahir
                        </label>

                        <input
                            type="date"
                            name="tanggal_lahir"
                            value="{{ old('tanggal_lahir') }}"
                        >

                    </div>

                </div>


                <div class="row">

                    <div class="form-group">

                        <label>
                            Pekerjaan
                        </label>

                        <input
                            type="text"
                            name="pekerjaan"
                            value="{{ old('pekerjaan') }}"
                            placeholder="Contoh: Karyawan"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            No. HP
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="no_hp"
                            value="{{ old('no_hp') }}"
                            placeholder="Contoh: 081234567890"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label>
                        Alamat
                    </label>

                    <textarea
                        name="alamat"
                        placeholder="Masukkan alamat lengkap"
                    >{{ old('alamat') }}</textarea>

                </div>


                <!-- ============================= -->
                <!-- KTP -->
                <!-- ============================= -->

                <div class="section-title">
                    Dokumen KTP
                </div>


                <div class="form-group">

                    <label>
                        Foto KTP
                    </label>

                    <input
                        type="file"
                        name="foto_ktp"
                        accept=".jpg,.jpeg,.png"
                    >

                    <div class="file-info">

                        Format JPG, JPEG atau PNG.
                        Maksimal 2 MB.

                    </div>

                </div>


                <!-- ============================= -->
                <!-- DATA SEWA -->
                <!-- ============================= -->

                <div class="section-title">
                    Data Sewa
                </div>


                <div class="form-group">

                    <label>
                        Pilih Kamar
                        <span class="required">*</span>
                    </label>

                    <select
                        name="id_kamar"
                        required
                    >

                        <option value="">
                            -- Pilih Kamar --
                        </option>

                        @forelse ($kamar as $item)

                            <option
                                value="{{ $item->id_kamar }}"
                                {{ old('id_kamar') == $item->id_kamar ? 'selected' : '' }}
                            >

                                {{ $item->nomor_kamar }}

                                -
                                Rp
                                {{ number_format($item->harga_per_bulan, 0, ',', '.') }}

                            </option>

                        @empty

                            <option value="" disabled>

                                Tidak ada kamar tersedia

                            </option>

                        @endforelse

                    </select>

                </div>


                <div class="row">

                    <div class="form-group">

                        <label>
                            Tanggal Mulai
                            <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="tanggal_mulai"
                            value="{{ old('tanggal_mulai') }}"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Tanggal Akhir
                            <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="tanggal_akhir"
                            value="{{ old('tanggal_akhir') }}"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label>
                        Harga Bulanan
                        <span class="required">*</span>
                    </label>

                    <input
                        type="number"
                        name="harga_bulanan"
                        value="{{ old('harga_bulanan') }}"
                        placeholder="Contoh: 800000"
                        min="0"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Catatan
                    </label>

                    <textarea
                        name="catatan"
                        placeholder="Catatan tambahan..."
                    >{{ old('catatan') }}</textarea>

                </div>


                <!-- BUTTON -->

                <div class="buttons">

                    <a
                        href="{{ route('kostan.penghuni', $id_kostan) }}"
                        class="btn btn-back"
                    >
                        ← Kembali
                    </a>


                    <button
                        type="submit"
                        class="btn btn-save"
                    >
                        Simpan Penghuni
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>

</html>