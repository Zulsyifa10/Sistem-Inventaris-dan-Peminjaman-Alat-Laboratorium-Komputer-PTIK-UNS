<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-uns.png') }}">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 1.5rem;
               font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; color: #0f172a;
               background: linear-gradient(140deg, #eef2ff, #f5f3ff 50%, #fdf4ff); }
        .box { width: 100%; max-width: 28rem; padding: 2.5rem 2rem; text-align: center; background: #fff;
               border: 1px solid #e5e9f2; border-radius: 1.25rem; box-shadow: 0 12px 32px rgba(15, 23, 42, .08); }
        .code { font-size: 4.5rem; font-weight: 800; line-height: 1;
                background: linear-gradient(135deg, #4f46e5, #c026d3); -webkit-background-clip: text; background-clip: text; color: transparent; }
        h1 { margin: .75rem 0 .5rem; font-size: 1.25rem; }
        p { margin: 0 0 1.5rem; color: #64748b; line-height: 1.6; font-size: .92rem; }
        a { display: inline-block; padding: .65rem 1.25rem; border-radius: .75rem; color: #fff; font-weight: 600; font-size: .9rem; text-decoration: none;
            background: linear-gradient(135deg, #4f46e5, #7c3aed); box-shadow: 0 6px 16px rgba(79, 70, 229, .3); }
    </style>
</head>
<body>
    <div class="box">
        <div class="code">403</div>
        <h1>Akses Ditolak</h1>
        <p>Role akun Anda tidak memiliki izin untuk membuka halaman ini. Hubungi admin jika Anda merasa ini keliru.</p>
        <a href="{{ url('/') }}">Kembali ke Beranda</a>
    </div>
</body>
</html>
