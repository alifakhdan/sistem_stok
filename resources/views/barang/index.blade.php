<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Stok Barang</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; color: #333; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { font-size: 24px; margin-bottom: 20px; color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .btn-tambah { display: inline-block; background-color: #3498db; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-bottom: 15px; font-weight: bold; }
        .btn-tambah:hover { background-color: #2980b9; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; color: #333; }
        tr:hover { background-color: #f5f5f5; }
        .badge-stok { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .stok-aman { background-color: #2ecc71; color: white; }
        .stok-tipis { background-color: #e74c3c; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📦 Daftar Stok Barang</h1>
        
        <a href="/barang/create" class="btn-tambah">+ Tambah Stok Baru</a>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Harga Satuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barang as $brg)
                <tr>
                    <td>{{ $brg->kode_barang }}</td>
                    <td>{{ $brg->nama_barang }}</td>
                    <td>{{ $brg->kategori }}</td>
                    <td>
                        <span class="badge-stok {{ $brg->stok < 10 ? 'stok-tipis' : 'stok-aman' }}">
                            {{ $brg->stok }}
                        </span>
                    </td>
                    <td>Rp {{ number_format($brg->harga_satuan, 0, ',', '.') }}</td>
                    <td>
                        <a href="/barang/{{ $brg->id }}/edit" style="color: #f39c12; text-decoration: none; margin-right: 10px; font-weight: bold;">Edit</a>
    
                            <form action="/barang/{{ $brg->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                        <button type="submit" style="background: none; border: none; color: #e74c3c; cursor: pointer; text-decoration: none; font-weight: bold; font-size: 16px; padding: 0;" onclick="return confirm('Yakin ingin menghapus bahan ini dari sistem?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px; color: #7f8c8d;">
                        Belum ada data stok barang. Silakan tambahkan data baru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>