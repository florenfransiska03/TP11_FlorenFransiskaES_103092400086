
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Data Mahasiswa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            width: 420px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px #00000015;
        }

        h2 {
            text-align: center;
            color: #243b53;
        }

        .data {
            background: #f1f5f9;
            padding: 15px;
            margin-top: 15px;
            border-radius: 8px;
        }

        .data p {
            margin: 8px 0;
            color: #334155;
        }

        .success {
            color: #15803d;
            text-align: center;
        }

        a {
            display: block;
            text-align: center;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 12px;
            margin-top: 25px;
            border-radius: 7px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Data Berhasil Disimpan!</h2>

        <p class="success">
            Data mahasiswa berhasil diambil dari Session.
        </p>

        <div class="data">
            <p><strong>Nama:</strong> {{ $nama }}</p>
            <p><strong>NIM:</strong> {{ $nim }}</p>
        </div>

        <a href="{{ route('mahasiswa.form') }}">
            Kembali ke Form
        </a>
    </div>
</body>
</html>
