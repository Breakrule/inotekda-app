<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Inovasi Daerah</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 10px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }

        .table th {
            background-color: #f2f2f2;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }

        .header p {
            margin: 5px 0;
        }

        a {
            color: #000;
            text-decoration: none;
        }

        /* (BARU) Style untuk link */
    </style>
</head>

<body>
    <div class="header">
        <h2>Laporan Inovasi Daerah</h2>
        <p>Inotekda Kabupaten Kotabaru - Per Tanggal: {{ now()->format('d F Y') }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>OPD</th>
                <th>Inovasi / Inisiator</th>
                <th>Tgl. Input</th>
                <th>Status Data Dukung</th>
                <th>Status Persetujuan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inovasis as $inovasi)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $inovasi->nama_opd }}</td>
                    <td>
                        <a href="{{ route('portal.show', $inovasi) }}" target="_blank">
                            <strong>{{ $inovasi->nama_inovasi }}</strong>
                        </a>
                        <br>
                        <small>oleh: {{ $inovasi->inisiator }}</small>
                    </td>
                    <td>{{ $inovasi->created_at->format('d-m-Y') }}</td>
                    <td>{{ $inovasi->hasAllMandatoryDocuments() ? 'Wajib Terpenuhi' : 'Wajib Belum Lengkap' }}</td>
                    <td>{{ $inovasi->approved_at ? 'Approved' : 'Belum di ACC' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data yang sesuai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
