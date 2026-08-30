<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penghuni - Hanlyga</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            margin-top: 0;
        }

        .info {
            background: #eff6ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 7px;
        }

        textarea {
            height: 100px;
        }

        button {
            background: #111827;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        a {
            display: inline-block;
            margin-right: 10px;
            padding: 12px 20px;
            background: #e5e7eb;
            color: #111827;
            text-decoration: none;
            border-radius: 7px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Penghuni</h1>

    <div class="info">
        <strong>ID Kostan:</strong> {{ $id_kostan }}

        <br><br>

        <strong>Kamar tersedia:</strong> {{ $kamar->count() }}
    </div>

    @if ($errors->any())
        <div class="error">
            <strong>Terjadi kesalahan:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('penghuni.store', $id_kostan) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>

            <input
                type="text"
                name="nama_lengkap"
                value="{{ old('nama_lengkap') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>

            <select name="jenis_kelamin" required>
                <option value="">-- Pilih --</option>

                <option value="Laki-laki">
                    Laki-laki
                </option>

                <option value="Perempuan">
                    Perempuan
                </option>
            </select>
        </div>

        <div class="form-group">
            <label>Pekerjaan</label>

            <input
                type="text"
                name="pekerjaan"
                value="{{ old('pekerjaan') }}"
            >
        </div>

        <div class="form-group">
            <label>No. HP</label>

            <input
                type="text"
                name="no_hp"
                value="{{ old('no_hp') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Alamat</label>

            <textarea name="alamat">{{ old('alamat') }}</textarea>
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>

            <input
                type="date"
                name="tanggal_lahir"
                value="{{ old('tanggal_lahir') }}"
            >
        </div>

        <div class="form-group">
            <label>Foto KTP</label>

            <input
                type="file"
                name="foto_ktp"
                accept=".jpg,.jpeg,.png"
            >
        </div>

        <div class="form-group">
            <label>Pilih Kamar</label>

            <select name="id_kamar" required>
                <option value="">-- Pilih Kamar --</option>

                @foreach ($kamar as $item)

                    <option value="{{ $item->id_kamar }}">

                        {{ $item->nomor_kamar }}

                        -
                        Rp{{ number_format($item->harga_per_bulan, 0, ',', '.') }}

                    </option>

                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Mulai</label>

            <input
                type="date"
                name="tanggal_mulai"
                value="{{ old('tanggal_mulai') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Tanggal Akhir</label>

            <input
                type="date"
                name="tanggal_akhir"
                value="{{ old('tanggal_akhir') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Harga Bulanan</label>

            <input
                type="number"
                name="harga_bulanan"
                value="{{ old('harga_bulanan') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Catatan</label>

            <textarea name="catatan">{{ old('catatan') }}</textarea>
        </div>

        <a href="{{ route('kostan.penghuni', $id_kostan) }}">
            ← Kembali
        </a>

        <button type="submit">
            Simpan Penghuni
        </button>

    </form>

</div>

</body>
</html>