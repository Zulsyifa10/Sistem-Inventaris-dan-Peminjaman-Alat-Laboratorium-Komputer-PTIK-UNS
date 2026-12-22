<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Keterangan Bebas Laboratorium - {{ $letter->nim }}</title>
    <style>
        @page { margin: 2cm 2.2cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; color: #000; }
        table { border-collapse: collapse; }
        .kop { width: 100%; }
        .kop td { vertical-align: middle; }
        .kop .logo { width: 80px; }
        .kop .teks { text-align: center; line-height: 1.3; }
        .kop .univ { font-size: 14pt; font-weight: bold; }
        .kop .unit { font-size: 12pt; font-weight: bold; }
        .kop .alamat { font-size: 9.5pt; margin-top: 3px; }
        .garis { border-top: 3px solid #000; border-bottom: 1px solid #000; height: 2px; margin: 8px 0 18px; }
        .judul { text-align: center; margin: 0; font-size: 13pt; font-weight: bold; text-decoration: underline; }
        .nomor { text-align: center; margin: 2px 0 18px; }
        p { text-align: justify; margin: 0 0 12px; }
        table.data { margin: 4px 0 14px 36px; }
        table.data td { padding: 2px 4px; vertical-align: top; }
        table.ttd { width: 100%; margin-top: 28px; }
        table.ttd td { vertical-align: top; }
        .footer { margin-top: 36px; font-size: 9pt; color: #444; border-top: 1px solid #999; padding-top: 4px; }
    </style>
</head>
<body>
    {{-- DomPDF: pakai tabel untuk tata letak, jangan flexbox atau grid. --}}
    <table class="kop">
        <tr>
            <td class="logo">
                @if (file_exists(public_path('images/logo-uns.png')))
                    <img src="{{ public_path('images/logo-uns.png') }}" width="72" alt="Logo UNS">
                @endif
            </td>
            <td class="teks">
                <div class="univ">UNIVERSITAS SEBELAS MARET</div>
                <div class="unit">PROGRAM STUDI PENDIDIKAN TEKNIK INFORMATIKA DAN KOMPUTER</div>
                <div class="unit">LABORATORIUM KOMPUTER</div>
                <div class="alamat">
                    Kampus V JPTK UNS, Jl. A. Yani No. 200, Dusun II, Pabelan,<br>
                    Kec. Kartasura, Kabupaten Sukoharjo, Jawa Tengah 57161
                </div>
            </td>
            <td class="logo"></td>
        </tr>
    </table>
    <div class="garis"></div>

    <p class="judul">SURAT KETERANGAN BEBAS LABORATORIUM</p>
    <div class="nomor">Nomor: {{ $letter->letter_number }}</div>

    <p>
        Yang bertanda tangan di bawah ini, Petugas Laboratorium Komputer Program Studi
        Pendidikan Teknik Informatika dan Komputer, Universitas Sebelas Maret, menerangkan bahwa:
    </p>

    <table class="data">
        <tr><td width="80">Nama</td><td>:</td><td>{{ $letter->student_name }}</td></tr>
        <tr><td>NIM</td><td>:</td><td>{{ $letter->nim }}</td></tr>
    </table>

    <p>
        Berdasarkan hasil pemeriksaan data peminjaman pada Sistem Inventaris Laboratorium
        Komputer PTIK, mahasiswa tersebut <strong>tidak memiliki tanggungan peminjaman</strong>
        alat maupun kewajiban lain di Laboratorium Komputer PTIK, sehingga dinyatakan
        <strong>BEBAS LABORATORIUM</strong>.
    </p>

    <p>Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>

    <table class="ttd">
        <tr>
            <td width="52%"></td>
            <td>
                Surakarta, {{ $letter->issued_at->locale('id')->translatedFormat('d F Y') }}<br>
                Petugas Laboratorium,<br><br><br><br><br>
                <strong><u>{{ $letter->issuer->name ?? '......................' }}</u></strong>
            </td>
        </tr>
    </table>

    <div class="footer">
        Diterbitkan melalui Sistem Inventaris Lab PTIK UNS. Nomor surat: {{ $letter->letter_number }}
    </div>
</body>
</html>
