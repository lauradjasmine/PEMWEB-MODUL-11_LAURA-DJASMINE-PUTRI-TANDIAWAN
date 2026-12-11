<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
    <style>
        body { font-family: Arial; background: #f0f4f8; display: flex; justify-content: center; padding-top: 80px; }
        .card { background: white; padding: 30px; border-radius: 10px; width: 350px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 8px; margin: 6px 0 15px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Input Data Mahasiswa</h2>

        @if ($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif

        <form action="{{ route('simpan') }}" method="POST">
            @csrf
            <label>Nama</label>
            <input type="text" name="nama">

            <label>NIM</label>
            <input type="text" name="nim">

            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>