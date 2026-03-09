<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Stok Barang</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; color: #333; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { font-size: 24px; margin-bottom: 20px; color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-simpan { background-color: #2ecc71; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; }
        .btn-simpan:hover { background-color: #27ae60; }
        .btn-kembali { display: inline-block; margin-top: 15px; text-decoration: none; color: #7f8c8d; }
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ Tambah Stok Baru</h1>
        
        <form action="/barang" method="POST">
            @csrf <div class="form-group">
                <label>Kode Barang</label>
                <input type="text" name="kode_barang" placeholder="Contoh: BRG-001" required>
            </div>
            
            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" placeholder="Contoh: Mangga Alpukat / Cup Plastik" required>
            </div>
            
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Buah">Buah</option>
                    <option value="Sirup & Gula">Sirup & Gula</option>
                    <option value="Kemasan">Kemasan</option>
                    <option value="Lain-lain">Lain-lain</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="stok" placeholder="Contoh: 50" required>
            </div>

            <div class="form-group">
                <label>Harga Satuan (Rp)</label>
                <input type="number" name="harga_satuan" placeholder="Contoh: 15000" required>
            </div>

            <button type="submit" class="btn-simpan">Simpan Data</button>
        </form>

        <a href="/barang" class="btn-kembali">← Kembali ke Daftar Stok</a>
    </div>
</body>
</html>