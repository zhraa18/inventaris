<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body {
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 40px 20px;
        }

        /* Container */
        .dashboard-container {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 600px;
        }

        h2 {
            font-size: 24px;
            color: #1f2937;
            margin-bottom: 25px;
            font-weight: 700;
            text-align: center;
        }

        /* Form */
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        label {
            font-weight: 600;
            color: #374151;
            font-size: 14px;
            margin-bottom: 6px;
            display: block;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-size: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
        }

        /* Tombol */
        .btn-add {
            background: #2563eb;
            color: #fff;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 15px;
        }
        .btn-add:hover {
            background: #1e40af;
            box-shadow: 0 6px 18px rgba(37,99,235,0.15);
        }

        @media (max-width: 768px) {
            .dashboard-container { padding: 20px; }
        }

        /* Style untuk tombol batal */
.btn-cancel {
    background: #6b7280;
    color: #fff;
    font-weight: 600;
    padding: 12px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 15px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    margin-top: 10px;
}

.btn-cancel:hover {
    background: #4b5563;
    box-shadow: 0 6px 18px rgba(107, 114, 128, 0.15);
}

/* Update style untuk tombol simpan agar konsisten */
.btn-add {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
    </style>
</head>

<body>
    @section('content')
    @include('layouts.sidebar')

    <div class="dashboard-container">
        <h2>Tambah User</h2>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div>
                <label for="nipp">NIPP</label>
                <input type="text" id="nipp" name="nipp" required>
            </div>

            <div>
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" required>
            </div>

            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div>
                <label for="password">Password</label>
                <input type="text" id="password" name="password" required>
            </div>

            <div>
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="admin">Admin</option>
                    <option value="pimpinan">Pimpinan</option>
                    <option value="superadmin">Super Admin</option>
                </select>
            </div>

            <div>
                <label for="alamat">Alamat</label>
                <input type="text" id="alamat" name="alamat">
            </div>

            <button type="submit" class="btn-add">
                <i class="bi bi-save"></i> Simpan
            </button>

            <!-- Tambahkan setelah tombol Simpan, sebelum penutup </form> -->
            <a href="{{ route('users.index') }}" class="btn-cancel">
                <i class="bi bi-x-circle"></i> Batal
            </a>
        </form>
    </div>
</body>
</html>
