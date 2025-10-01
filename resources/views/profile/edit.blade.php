<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0; padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f9fafb;
            min-height: 100vh;
            display: flex;
        }

        .dashboard-container {
            margin-left: 350px;
            margin-top: 60px;
            margin-right: 20px;
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .card-form {
            background: #ffffff;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 650px;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(15px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .card-form h2 {
            font-size: 26px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            font-size: 14px;
            color: #374151;
            margin-bottom: 6px;
            display: inline-block;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #d1d5db;
            border-radius: 10px;
            font-size: 15px;
            transition: 0.2s ease;
            outline: none;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }

        input.readonly {
            background: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        .btn-submit {
            background: #2563eb;
            color: #fff;
            font-weight: 600;
            padding: 12px 20px;
            font-size: 15px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.25s ease;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background: #1e40af;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .dashboard-container {
                margin: 90px auto 20px auto;
                width: 95%;
            }
            .card-form {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    @section('content')
    @include('layouts.sidebar')

    <div class="dashboard-container">
        <div class="card-form">
            <h2><i class="bi bi-person-circle"></i> Edit Profil</h2>

            <form action="{{ route('user.update', $user->id) }}" method="POST">
                @method('PUT')
                @csrf

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ $user->nama }}" required>
                </div>

                <div class="form-group">
                    <label for="nipp">NIPP</label>
                    <input type="text" name="nipp" value="{{ $user->nipp }}" required>
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <input type="text" class="readonly" value="{{ $user->role }}" readonly>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="text" name="alamat" value="{{ $user->alamat }}">
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" name="email" value="{{ $user->email }}">
                </div>

                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-circle"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</body>
</html>
