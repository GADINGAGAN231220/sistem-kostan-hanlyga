<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $kostan->nama_kostan }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
        }

        .header {
            background: #111827;
            color: white;
            padding: 25px 50px;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #374151;
        }

        .title {
            margin-bottom: 25px;
        }

        .title h1 {
            margin-bottom: 8px;
        }

        .title p {
            color: #64748b;
        }

        .kamar-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .kamar {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.07);
        }

        .kamar h3 {
            margin-top: 0;
            font-size: 22px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 6px;
            background: #dcfce7;
            color: #166534;
            font-size: 13px;
        }

        .status.terisi {
            background: #fee2e2;
            color: #991b1b;
        }

        .button {
            display: block;
            text-align: center;
            margin-top: 15px;
            padding: 10px;
            background: #111827;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        @media (max-width: 800px) {
            .kamar-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .kamar-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>HANLYGA KOST</h2>
</header>

<main class="container">

    <a href="{{ url('/') }}" class="back">
        ← Kembali
    </a>

    <div class="title">
        <h1>{{ $kostan->nama_kostan }}</h1>
        <p>{{ $kostan->alamat }}</p>
    </div>

    <div class="kamar-container">

        @forelse ($kamar as $item)

            <div class="kamar">

                <h3>
                    Kamar {{ $item->nomor_kamar }}
                </h3>

                <p>
                    Rp {{ number_format($item->harga_per_bulan, 0, ',', '.') }}
                    / bulan
                </p>

                <span class="status {{ $item->status }}">
                    {{ ucfirst($item->status) }}
                </span>

                @if ($item->status === 'terisi')

                    <a href="#" class="button">
                        Lihat Penghuni
                    </a>

                @endif

            </div>

        @empty

            <p>Belum ada kamar.</p>

        @endforelse

    </div>

</main>

</body>
</html>