<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Mesin & Peralatan - Sistem Operasional Laundry</title>
    <!-- Memanggil CSS eksternal -->
    <link rel="stylesheet" href="{{ asset('week1style.css') }}">
</head>
<body>

    <!-- Header & Navigasi Utama -->
    <header>
        <h1>FreshClean - Sistem Operasional Laundry</h1>
        <nav style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            <ul>
                <li><a href="{{ route('mesin.index') }}" class="active">Daftar Mesin</a></li>
                @auth
                    <!-- Hanya tampil jika sudah login (Admin / Petugas) -->
                    <li><a href="{{ route('mesin.create') }}">Tambah Mesin Baru</a></li>
                @endauth
            </ul>
            
            <!-- Info User & Tombol Login/Logout di Navigasi -->
            <div style="font-size: 0.9rem; color: #fff; display: flex; align-items: center; gap: 15px;">
                @auth
                    <span>Halo, <strong>{{ auth()->user()->username }}</strong> ({{ auth()->user()->role }})</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline; margin: 0;">
                        @csrf
                        <button type="submit" style="background: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: bold;">Logout</button>
                    </form>
                @else
                    <span>Status: <strong>Guest (Belum Login)</strong></span>
                    <a href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main>
        <section class="banner" style="margin-bottom: 20px; padding: 20px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0;">
            <h2>Modul Mesin & Peralatan</h2>
            <p>Pengelolaan inventaris mesin cuci dan mesin pengering, merek, kapasitas (kg), serta status operasional.</p>
        </section>

        @if(session('success'))
            <div style="background-color: #d1fae5; border: 1px solid #34d399; color: #065f46; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Inventaris Mesin -->
        <section class="content-section card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3>Daftar Inventaris Mesin</h3>
                
                <!-- Tombol Tambah Mesin Baru (Hanya muncul jika sudah login) -->
                @auth
                    <a href="{{ route('mesin.create') }}" class="btn-primary" style="text-decoration: none; padding: 8px 14px; background: #2563eb; color: white; border-radius: 4px; font-weight: bold;">+ Tambah Mesin Baru</a>
                @endauth
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Kode Mesin</th>
                        <th>Jenis Mesin</th>
                        <th>Merek / Tipe</th>
                        <th>Kapasitas</th>
                        <th>Status Operasional</th>
                        @auth
                            <th style="text-align: center;">Aksi</th>
                        @endauth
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
                            
                            <!-- Kolom Aksi Hanya Muncul Jika User Sudah Login -->
                            @auth
                                <td style="text-align: center;">
                                    <!-- Tombol Edit (Bisa diakses Admin & Petugas) -->
                                    <a href="{{ route('mesin.edit', $m->id) }}" class="btn-edit" style="text-decoration: none; padding: 4px 8px; background: #eab308; color: white; border-radius: 3px; margin-right: 5px;">Edit</a>
                                    
                                    <!-- Tombol Hapus (KHUSUS ADMIN SAJA) -->
                                    @if(auth()->user()->role === 'admin')
                                        <form action="{{ route('mesin.destroy', $m->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mesin ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" style="background: #ef4444; color: white; border: none; padding: 5px 8px; border-radius: 3px; cursor: pointer;">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            @endauth
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->check() ? '6' : '5' }}" style="text-align: center; color: #64748b; padding: 20px;">Belum ada data mesin di database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>

    <!-- Footer Identitas Mahasiswa -->
    <footer>
        <p><strong>Identitas Pengembang:</strong></p>
        <p>Nama: Muhammad Farid Pasha | NIM: 102022500274 | Kelas: SI-49-XX</p>
        <p>Kelompok: Kelompok 09 | Modul: Individu B - Modul Mesin & Peralatan</p>
    </footer>

</body>
</html>