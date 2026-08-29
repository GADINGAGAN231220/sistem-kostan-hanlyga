<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>{{ $kostan->nama_kostan }} - Penghuni</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #111827;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 35px 20px;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            text-decoration: none;
            color: #374151;
        }

        h1 {
            margin-bottom: 5px;
        }

        .alamat {
            color: #6b7280;
            margin-bottom: 30px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        }

        .card h2 {
            margin-top: 0;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .kosong {
            color: #6b7280;
        }

        .data {
            line-height: 1.8;
        }

        @media (max-width: 900px) {
            .grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a
        href="{{ route('kostan.index') }}"
        class="back"
    >
        ← Kembali
    </a>

    <h1>
        {{ $kostan->nama_kostan }}
    </h1>

    <div class="alamat">
        {{ $kostan->alamat }}
    </div>

    <div class="grid">

        @foreach ($kamar as $item)

            <div class="card">

                <h2>
                    Kamar {{ $item->nomor_kamar }}
                </h2>

                @if ($item->sewa->isNotEmpty())

                    @php
                        $sewaAktif = $item->sewa->first();
                    @endphp

                    @if ($sewaAktif->penghuni)

                        <div class="status">
                            {{ ucfirst($sewaAktif->status) }}
                        </div>

                        <div class="data">

                            <strong>
                                {{ $sewaAktif->penghuni->nama_lengkap }}
                            </strong>

                            <br>

                            Jenis Kelamin:
                            {{ $sewaAktif->penghuni->jenis_kelamin }}

                            <br>

                            Pekerjaan:
                            {{ $sewaAktif->penghuni->pekerjaan ?? '-' }}

                            <br>

                            No. HP:
                            {{ $sewaAktif->penghuni->no_hp }}

                            <br>

                            Mulai:
                            {{ $sewaAktif->tanggal_mulai->format('d-m-Y') }}

                            <br>

                            Berakhir:
                            {{ $sewaAktif->tanggal_akhir->format('d-m-Y') }}

                        </div>

                    @else

                        <div class="kosong">
                            Belum ada data penghuni.
                        </div>

                    @endif

                @else

                    <div class="kosong">
                        Kamar masih kosong.
                    </div>

                @endif

            </div>

        @endforeach

    </div>

</div>

</body>
</html>