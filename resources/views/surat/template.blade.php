<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 13px; line-height: 1.6; }
        .kop { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 25px; }
        .kop h2 { margin: 0; font-size: 16px; }
        .kop p { margin: 0; font-size: 12px; }
        .judul { text-align: center; text-decoration: underline; font-weight: bold; margin-bottom: 5px; }
        .nomor { text-align: center; margin-bottom: 25px; }
        table.data td { padding: 3px 0; vertical-align: top; }
        .ttd { margin-top: 60px; width: 250px; float: right; text-align: center; }
    </style>
</head>
<body>

    <div class="kop">
        <h2>UNIVERSITAS CONTOH</h2>
        <p>Fakultas Ilmu Komputer</p>
        <p>Jl. Contoh No. 123, Kota Contoh</p>
    </div>

    <p class="judul">{{ strtoupper($pengajuan->jenisSurat->nama) }}</p>
    <p class="nomor">Nomor: {{ $pengajuan->nomor_surat }}</p>

    <p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>

    <table class="data" width="100%">
        <tr><td width="150">Nama</td><td>: {{ $pengajuan->student->nama }}</td></tr>
        <tr><td>NPM</td><td>: {{ $pengajuan->student->npm }}</td></tr>
        <tr><td>Jurusan</td><td>: {{ $pengajuan->student->jurusan }}</td></tr>
        <tr><td>Angkatan</td><td>: {{ $pengajuan->student->angkatan }}</td></tr>
    </table>

    <p>
        adalah benar mahasiswa aktif pada Fakultas Ilmu Komputer, Universitas Contoh.
        Surat ini diajukan untuk keperluan:
    </p>

    <p style="margin-left: 20px; font-style: italic;">{{ $pengajuan->keperluan }}</p>

    <p>Demikian surat ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>

    <div class="ttd">
        <p>{{ now()->translatedFormat('d F Y') }}</p>
        <p>Kepala Program Studi,</p>
        <br><br><br>
        <p><u>Dr. Contoh Nama, S.Kom., M.Kom.</u></p>
        <p>NIP. 123456789</p>
    </div>

</body>
</html>