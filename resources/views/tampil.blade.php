<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        body { font-family: Arial; background: #f0f4f8; display: flex; justify-content: center; padding-top: 80px; }
        .card { background: white; padding: 30px; border-radius: 10px; width: 350px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        a { display: inline-block; margin-top: 15px; color: #2563eb; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Data dari Session</h2>

        @if ($nama && $nim)
            <p><b>Nama:</b> {{ $nama }}</p>
            <p><b>NIM:</b> {{ $nim }}</p>
        @else
            <p>Belum ada data di session.</p>
        @endif

        <a href="{{ route('form') }}">← Kembali ke Form</a>
    </div>
</body>
</html>