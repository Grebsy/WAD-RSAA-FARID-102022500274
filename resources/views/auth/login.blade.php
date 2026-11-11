<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Operasional Laundry</title>
    <!-- Memanggil CSS eksternal yang sama -->
    <link rel="stylesheet" href="{{ asset('week1style.css') }}">
</head>
<body>

    <!-- Header & Navigasi Sesuai Style Lama -->
    <header>
        <h1>Sistem Operasional Laundry</h1>
    </header>

    <!-- Container Utama -->
    <main>
        <div style="max-width: 450px; margin: 0 auto;">
            <div class="card">
                <h2 style="margin-top: 0; color: #0284c7; text-align: center; margin-bottom: 20px;">Login Sistem</h2>

                @if($errors->any())
                    <div style="background-color: #fee2e2; border: 1px solid #ef4444; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 0.9rem;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Input Username -->
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus placeholder="Masukkan username">
                    </div>

                    <!-- Input Password -->
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="Masukkan password">
                    </div>

                    <!-- Tombol Submit -->
                    <div class="form-actions" style="text-align: center; margin-top: 20px;">
                        <button type="submit" class="btn-primary" style="width: 100%; padding: 10px; font-size: 1rem;">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer Sesuai Style Lama -->
    <footer>
        <p>&copy; Sistem Operasional Laundry.</p>
    </footer>

</body>
</html>