
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasiswa</title>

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
            width: 400px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px #00000015;
        }

        h2 {
            color: #243b53;
            text-align: center;
        }

        p {
            color: #64748b;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            border: none;
            border-radius: 7px;
            background: #2563eb;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Data Mahasiswa</h2>
        <p>Silakan masukkan identitas mahasiswa.</p>

        <form action="{{ route('mahasiswa.simpan') }}"
              method="POST">

            @csrf

            <label>Nama Lengkap</label>
            <input type="text"
                   name="nama"
                   value="{{ old('nama') }}"
                   placeholder="Masukkan nama lengkap">

            @error('nama')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>NIM</label>
            <input type="text"
                   name="nim"
                   value="{{ old('nim') }}"
                   placeholder="Masukkan NIM">

            @error('nim')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Simpan Data</button>
        </form>
    </div>
</body>
</html>
