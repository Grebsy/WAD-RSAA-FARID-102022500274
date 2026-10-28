<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mesin - Sistem Operasional Laundry</title>
    <link rel="stylesheet" href="{{ asset('week1style.css') }}">
</head>
<body>
    <header>
        <h1>Data Mesin & Peralatan</h1>
        <nav>
            <ul>
                <li><a href="{{ route('mesin.index') }}" class="active">Data Mesin</a></li>
                <li><a href="{{ route('mesin.create') }}">Tambah Mesin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="card">
            <h2>Daftar Inventaris Mesin Laundry</h2>
            <a href="{{ route('mesin.create') }}" class="btn-primary" style="margin-bottom: 15px; display: inline-block;">+ Tambah Mesin Baru</a>
            
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Jenis Mesin</th>
                        <th>Merek</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftar as $m)
                        @php 
                            $badgeClass = "badge-success";
                            if ($m->status === "Dalam Perawatan" || $m->status === "Sedang Digunakan") $badgeClass = "badge-warning";
                            if ($m->status === "Rusak" || $m->status === "Rusak / Non-Aktif") $badgeClass = "badge-danger";
                        @endphp
                        <tr>
                            <td>{{ $m->kode }}</td>
                            <td>{{ $m->jenis }}</td>
                            <td>{{ $m->merek }}</td>
                            <td>{{ $m->kapasitas }} kg</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $m->status }}</span></td>
                            <td>
                                <a href="{{ route('mesin.edit', $m->id) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('mesin.destroy', $m->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data mesin ini?');">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada data mesin di database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        <p>2026 Sistem Operasional Laundry - Individu B (Modul Mesin & Peralatan)</p>
    </footer>
</body>
</html>