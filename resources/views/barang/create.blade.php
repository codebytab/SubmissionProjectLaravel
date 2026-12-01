<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Barang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 250px; padding: 6px; margin-top: 4px; }
        button {
            margin-top: 15px;
            padding: 8px 16px;
            background-color: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }
        .error { color: red; margin-top: 10px; }
    </style>
</head>
<body>

    <h2>Tambah Data Barang</h2>
    <a href="{{ route('barang.index') }}">← Kembali</a>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barang.store') }}" method="POST">
        @csrf

        <label>Kode Barang</label>
        <input type="text" name="kode_barang" placeholder="Contoh: BRG-001" value="{{ old('kode_barang') }}" required>

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required>

        <label>Kategori Barang</label>
        <select name="kategori_barang" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="Elektronik" {{ old('kategori_barang') == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
            <option value="Alat Tulis" {{ old('kategori_barang') == 'Alat Tulis' ? 'selected' : '' }}>Alat Tulis</option>
            <option value="Perabot" {{ old('kategori_barang') == 'Perabot' ? 'selected' : '' }}>Perabot</option>
            <option value="Pakaian" {{ old('kategori_barang') == 'Pakaian' ? 'selected' : '' }}>Pakaian</option>
            <option value="Lainnya" {{ old('kategori_barang') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>

        <label>Status</label>
        <select name="status" required>
            <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="tidak aktif" {{ old('status') == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>

        <br>
        <button type="submit">Simpan</button>
    </form>

</body>
</html>