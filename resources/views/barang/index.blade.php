<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Data Barang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
        }
        .notif {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-top: 15px;
            border: 1px solid #c3e6cb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #2c3e50;
            color: white;
        }
        .status-aktif {
            background-color: green;
            color: white;
            padding: 4px 8px;
            font-size: 13px;
        }
        .status-nonaktif {
            background-color: red;
            color: white;
            padding: 4px 8px;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <h2>Daftar Data Barang</h2>
    <a href="{{ route('barang.create') }}" class="btn">+ Tambah Barang</a>

    @if (session('success'))
        <div class="notif">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori Barang</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barangs as $barang)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $barang->kode_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->kategori_barang }}</td>
                    <td>
                        @if ($barang->status == 'aktif')
                            <span class="status-aktif">Aktif</span>
                        @else
                            <span class="status-nonaktif">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>{{ $barang->created_at }}</td>
                    <td>{{ $barang->updated_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>