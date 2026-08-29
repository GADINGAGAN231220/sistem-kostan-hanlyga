<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hanlyga Kost</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        .header {
            background: #111827;
            color: white;
            padding: 28px 5%;
        }

        .header h1 {
            margin: 0;
            font-size: 32px;
        }

        .header p {
            margin: 8px 0 0;
            font-size: 18px;
            color: #d1d5db;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 45px auto;
        }

        .title {
            margin-bottom: 30px;
        }

        .title h2 {
            font-size: 32px;
            margin: 0 0 8px;
        }

        .title p {
            color: #64748b;
            font-size: 18px;
            margin: 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .foto {
            width: 100%;
            height: 260px;
            object-fit: cover;
            display: block;
        }

        .content {
            padding: 25px;
        }

        .content h3 {
            margin: 0 0 10px;
            font-size: 28px;
        }

        .alamat {
            color: #64748b;
            font-size: 17px;
            margin-bottom: 15px;
        }

        .id {
            font-weight: bold;
            margin-bottom: 20px;
        }

        .button {
            display: inline-block;
            background: #111827;
            color: white;
            text-decoration: none;
            padding: 13px 22px;
            border-radius: 8px;
            font-weight: bold;
        }

        .button:hover {
            background: #374151;
        }

        @media (max-width: 768px) {

            .grid {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>

    <div class="header">

        <h1>HANLYGA KOST</h1>

        <p>Sistem Pengelolaan Kost</p>

    </div>


    <div class="container">

        <div class="title">

            <h2>Daftar Kost</h2>

            <p>
                Pilih kost yang ingin dikelola.
            </p>

        </div>


        <div class="grid">

            @foreach ($kostan as $item)

                <div class="card">

                    {{-- FOTO KOST --}}

                    <img
                        src="{{ asset('images/kostan/' . $item->foto) }}"
                        alt="{{ $item->nama_kostan }}"
                        class="foto"
                    >


                    <div class="content">

                        <h3>
                            {{ $item->nama_kostan }}
                        </h3>

                        <div class="alamat">
                            {{ $item->alamat }}
                        </div>

                        <div class="id">
                            ID Kostan: {{ $item->id_kostan }}
                        </div>


                        {{-- TOMBOL LIHAT PENGHUNI --}}

                        <a
                            href="{{ route('kostan.penghuni', $item->id_kostan) }}"
                            class="button"
                        >
                            Lihat Penghuni
                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</body>

</html>