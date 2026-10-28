<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mesin - Sistem Operasional Laundry</title>
    <link rel="stylesheet" href="{{ asset('week1style.css') }}">
</head>
<body>
    <header>
        <h1>Edit Mesin</h1>
        <nav>
            <ul>
                <li><a href="{{ route('mesin.index') }}">Data Mesin</a></li>
                <li><a href="{{ route('mesin.create') }}">Tambah Mesin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="card">
            <h2>Form Edit Inventaris Mesin</h2>
            
            <form method="POST" action="{{ route('mesin.update', $m->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="kode">Kode Mesin</label>
                    <input type="text" id="kode" name="kode" value="{{ old('kode', $m->kode) }}" required>
                </div>

                <div class="form-group">
                    <label for="jenis">Jenis Mesin</label>
                    <input type="text" id="jenis" name="jenis" value="{{ old('jenis', $m->jenis) }}" required>
                </div>

                <div class="form-group">
                    <label for="merek">Merek</label>
                    <input type="text" id="merek" name="merek" value="{{ old('merek', $m->merek) }}" required>
                </div>

                <div class="form-group">
                    <label for="kapasitas">Kapasitas (kg)</label>
                    <input type="number" step="0.1" id="kapasitas" name="kapasitas" value="{{ old('kapasitas', $m->kapasitas) }}" required>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Siap Gunakan" {{ $m->status === 'Siap Gunakan' ? 'selected' : '' }}>Siap Gunakan</option>
                        <option value="Sedang Digunakan" {{ $m->status === 'Sedang Digunakan' ? 'selected' : '' }}>Sedang Digunakan</option>
                        <option value="Dalam Perawatan" {{ $m->status === 'Dalam Perawatan' ? 'selected' : '' }}>Dalam Perawatan</option>
                        <option value="Rusak" {{ $m->status === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">Simpan Perubahan</button>
                <a href="{{ route('mesin.index') }}" class="btn-delete" style="line-height: normal; display: inline-block; text-decoration: none;">Batal</a>
            </form>
        </div>
    </main>

    <footer>
        <p>2026 Sistem Operasional Laundry - Individu B (Modul Mesin & Peralatan)</p>
    </footer>
</body>
</html>