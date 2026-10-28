<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mesin - Sistem Operasional Laundry</title>
    <link rel="stylesheet" href="{{ asset('week1style.css') }}">
</head>
<body>
    <header>
        <h1>Tambah Mesin</h1>
        <nav>
            <ul>
                <li><a href="{{ route('mesin.index') }}">Data Mesin</a></li>
                <li><a href="{{ route('mesin.create') }}" class="active">Tambah Mesin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="card">
            <h2>Form Tambah Inventaris Mesin</h2>
            
            <form method="POST" action="{{ route('mesin.store') }}">
                @csrf

                <div class="form-group">
                    <label for="kode">Kode Mesin</label>
                    <input type="text" id="kode" name="kode" required placeholder="Contoh: MC-004">
                </div>

                <div class="form-group">
                    <label for="jenis">Jenis Mesin</label>
                    <input type="text" id="jenis" name="jenis" required placeholder="Contoh: Mesin Cuci Top Load">
                </div>

                <div class="form-group">
                    <label for="merek">Merek</label>
                    <input type="text" id="merek" name="merek" required placeholder="Contoh: Sharp">
                </div>

                <div class="form-group">
                    <label for="kapasitas">Kapasitas (kg)</label>
                    <input type="number" step="0.1" id="kapasitas" name="kapasitas" required placeholder="Contoh: 10.5">
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Siap Gunakan">Siap Gunakan</option>
                        <option value="Sedang Digunakan">Sedang Digunakan</option>
                        <option value="Dalam Perawatan">Dalam Perawatan</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">Simpan Mesin</button>
                <a href="{{ route('mesin.index') }}" class="btn-delete" style="line-height: normal; display: inline-block; text-decoration: none;">Batal</a>
            </form>
        </div>
    </main>

    <footer>
        <p>2026 Sistem Operasional Laundry - Individu B (Modul Mesin & Peralatan)</p>
    </footer>
</body>
</html>