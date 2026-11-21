<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; color: #1f2937; display: flex; min-height: 100vh; align-items: center; justify-content: center; margin: 0; }
        .box { background: #fff; padding: 2rem 2.5rem; border-radius: .5rem; box-shadow: 0 1px 3px rgba(0,0,0,.1); text-align: center; max-width: 28rem; }
        h1 { font-size: 3rem; margin: 0; color: #dc2626; }
        a { color: #4f46e5; }
    </style>
</head>
<body>
    <div class="box">
        <h1>403</h1>
        <p><strong>Akses ditolak.</strong></p>
        <p>Role akun Anda tidak memiliki izin untuk membuka halaman ini.</p>
        <p><a href="{{ url('/dashboard') }}">Kembali ke dashboard</a></p>
    </div>
</body>
</html>
