<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Sarana Prasarana</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0; }
        .header p { margin: 5px 0 0 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
        .img-pdf { width: 60px; height: auto; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN INVENTARIS SARANA & PRASARANA</h2>
        <p>Laboratorium Komputer Kampus - Universitas Pamulang</p>
        <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>ID Sarana</th>
                <th width="15%">Gambar</th> <!-- Kolom Gambar Ditambahkan -->
                <th>Nama Sarana</th>
                <th>Jenis</th>
                <th>Kondisi</th>
                <th>Lokasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sarana as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">SRN-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td class="text-center">
                    @if ($item->gambar)
                        @php
                            // Trik Membaca Gambar untuk DomPDF
                            $path = public_path($item->gambar);
                            if (file_exists($path)) {
                                $type = pathinfo($path, PATHINFO_EXTENSION);
                                $data = file_get_contents($path);
                                $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                            } else {
                                $base64 = null;
                            }
                        @endphp

                        @if ($base64)
                            <img src="{{ $base64 }}" class="img-pdf" alt="Foto">
                        @else
                            <span style="font-size: 10px; color: #888;">File hilang</span>
                        @endif
                    @else
                        <span style="font-size: 10px; color: #888;">-</span>
                    @endif
                </td>
                <td>{{ $item->nama_sarana }}</td>
                <td>{{ $item->jenis }}</td>
                <td>{{ $item->kondisi }}</td>
                <td>{{ $item->lokasi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Tangerang Selatan, {{ date('d F Y') }}</p>
        <br><br><br>
        <p><b>( Ifolala Halawa )</b></p>
    </div>

</body>
</html>