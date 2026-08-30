<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Penghuni {{ $kostan->nama_kostan }}</title>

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
            padding: 30px 50px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 32px;
        }

        .header p {
            margin: 0;
            color: #d1d5db;
            font-size: 16px;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 20px;
        }

        .top h2 {
            margin: 0;
            font-size: 28px;
        }

        .alamat {
            margin-top: 8px;
            color: #6b7280;
        }

        .btn-kembali {
            display: inline-block;
            background: #111827;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
        }

        .btn-kembali:hover {
            background: #374151;
        }

        .info {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .info strong {
            font-size: 18px;
        }

        .table-wrapper {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th {
            background: #111827;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        tr:hover {
            background: #f9fafb;
        }

        .kosong {
            color: #6b7280;
            font-style: italic;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .status-terisi {
            background: #dcfce7;
            color: #166534;
        }

        .status-kosong {
            background: #fee2e2;
            color: #991b1b;
        }

        .nomor-kamar {
            font-weight: bold;
            font-size: 16px;
        }

        .harga {
            font-weight: bold;
        }

        .foto {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
        }

        .footer {
            text-align: center;
            color: #6b7280;
            padding: 30px;
            font-size: 14px;
        }

        @media (max-width: 700px) {

            .header {
                padding: 25px 20px;
            }

            .header h1 {
                font-size: 25px;
            }

            .top {
                flex-direction: column;
                align-items: flex-start;
            }

            .container {
                margin-top: 25px;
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

        <!-- JUDUL -->
        <div class="top">

            <div>

                <h2>
                    {{ $kostan->nama_kostan }}
                </h2>

                <div class="alamat">
                    {{ $kostan->alamat }}
                </div>

            </div>


            <a
                href="{{ route('kostan.index') }}"
                class="btn-kembali"
            >
                ← Kembali
            </a>

        </div>


        <!-- INFORMASI -->
        <div class="info">

            <strong>
                Daftar Kamar & Penghuni
            </strong>

            <p>
                Total kamar:
                <strong>{{ $kamar->count() }}</strong>
            </p>

        </div>


        <!-- TABEL -->
        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Kamar</th>

                        <th>Harga / Bulan</th>

                        <th>Nama Penghuni</th>

                        <th>Jenis Kelamin</th>

                        <th>Pekerjaan</th>

                        <th>No HP</th>

                        <th>Status</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($kamar as $item)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>


                            <td>

                                <span class="nomor-kamar">

                                    {{ $item->nomor_kamar }}

                                </span>

                            </td>


                            <td>

                                <span class="harga">

                                    Rp
                                    {{ number_format($item->harga_per_bulan, 0, ',', '.') }}

                                </span>

                            </td>


                            <td>

                                @if ($item->nama_lengkap)

                                    {{ $item->nama_lengkap }}

                                @else

                                    <span class="kosong">
                                        Belum ada penghuni
                                    </span>

                                @endif

                            </td>


                            <td>

                                {{ $item->jenis_kelamin ?? '-' }}

                            </td>


                            <td>

                                {{ $item->pekerjaan ?? '-' }}

                            </td>


                            <td>

                                {{ $item->no_hp ?? '-' }}

                            </td>


                            <td>

                                @if ($item->id_penghuni)

                                    <span class="status status-terisi">

                                        Terisi

                                    </span>

                                @else

                                    <span class="status status-kosong">

                                        Kosong

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" style="text-align:center; padding:40px;">

                                Tidak ada data kamar.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <!-- FOOTER -->
    <div class="footer">

        Hanlyga Kost © {{ date('Y') }}

    </div>

</body>
</html>