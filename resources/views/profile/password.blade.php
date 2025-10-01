<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts dan Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
        background: #f3f4f6;
        font-family: 'Inter', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center; /* biar form ketengah vertikal */
        padding: 20px;
        min-height: 100vh;
        margin: 0;
    }

    .form-container {
        background: #fff;
        padding: 28px;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        width: 100%;
        max-width: 420px;
    }

    h2 {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 25px;
        text-align: center;
        color: #1f2937;
    }

    .mb-3 {
        margin-bottom: 18px;
    }

    label {
        font-weight: 600;
        display: block;
        margin-bottom: 6px;
        color: #374151;
        font-size: 14px;
    }

    input {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        outline: none;
        font-size: 15px;
        background: #fafafa;
        transition: all 0.2s ease;
        box-sizing: border-box; /* biar gak keluar div */
    }

    input:focus {
        border-color: #2563eb;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .btn {
        display: block;
        width: 100%;
        background: #2563eb;
        color: #fff;
        padding: 12px;
        border-radius: 10px;
        border: none;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.25s ease;
    }

    .btn:hover {
        background: #1e40af;
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 18px;
        color: #2563eb;
        font-size: 14px;
        text-decoration: none;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .form-container {
            padding: 20px;
            border-radius: 12px;
        }

        h2 {
            font-size: 20px;
        }

        input, .btn {
            font-size: 14px;
            padding: 10px;
        }
    }
</style>

</head>
<body>
    <div class="form-container">
        <h2><i class="bi bi-key-fill"></i> Ubah Password</h2>

        @if ($errors->any())
            <div style="color: red; margin-bottom: 15px; font-size: 14px;">
                <ul style="margin-left: 15px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.password.update', $user->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="password">Password Baru</label>
                <input type="password" name="password" required>
            </div>

            <div class="mb-3">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn">
                <i class="bi bi-check-circle"></i> Simpan Password
            </button>
        </form>

        <a href="{{ route('profile') }}" class="back-link">← Kembali ke Profil</a>
    </div>
</body>
</html>
