<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hanlyga Kost</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #1f2937;
        }

        .header {
            background: #111827;
            color: white;
            padding: 25px 50px;
        }

        .header h1 {
            font-size: 28px;
        }

        .header p {
            margin-top: 5px;
            color: #cbd5e1;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .judul {
            margin-bottom: 30px;
        }

        .judul h2 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .judul p {
            color: #64748b;
        }

        .kost-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .kost-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .kost-image {
            width: 100%;
            height: 230px;
            object-fit: cover;
            background: #e5e7eb;
        }

        .kost-content {
            padding: 22px;
        }

        .kost-content h3 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .alamat {
            color: #64748b;
            margin-bottom: 15px;
        }

        .jumlah {
            font-weight: bold;
            margin-bottom: 15px;
        }

        .button {
            display: inline-block;
            padding: 12px 20px;
            background: #111827;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .button:hover {
            background: #374151;
        }

        @media (max-width: 700px) {
            .kost-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h1>HANLYGA KOST</h1>
    <p>Sistem Pengelolaan Kost</p>
</header>

<main class="container">

    <div class="judul">
        <h2>Daftar Kost</h2>
        <p>Pilih kost yang ingin dikelola.</p>
    </div>

    <div class="kost-container">

        @foreach ($kostan as $kost)

            <div class="kost-card">

                @if ($kost->foto)

                    <img
                        src="{{ asset('images/kostan/' . $kost->foto) }}"
                        alt="{{ $kost->nama_kostan }}"
                        class="kost-image"
                    >

                @else

                    <div class="kost-image"></div>

                @endif

                <div class="kost-content">

                    <h3>
                        {{ $kost->nama_kostan }}
                    </h3>

                    <p class="alamat">
                        {{ $kost->alamat }}
                    </p>

                    <p class="jumlah">
                        ID Kostan: {{ $kost->id_kostan }}
                    </p>

                    <a
                        href="{{ route('kostan.show', $kost->id_kostan) }}"
                        class="button"
                    >
                        Lihat Kamar
                    </a>

                </div>

            </div>

        @endforeach

    </div>

</main>

</body>
</html>