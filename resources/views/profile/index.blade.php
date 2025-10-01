<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts dan Icons -->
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

        /* Card Profil */
        .dashboard-container {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 600px;
            text-align: center;
        }

        /* Avatar User */
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: #e5e7eb;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px auto;
            font-size: 40px;
            color: #6b7280;
        }

        h2 { font-size: 24px; color: #1f2937; margin-bottom: 30px; font-weight: 700; }

        /* Biodata */
        .profile-info { text-align: left; margin-bottom: 24px; }
        .profile-item { margin-bottom: 14px; }
        .profile-label { font-weight: 600; color: #374151; font-size: 14px; }
        .profile-value { color: #111827; font-size: 15px; margin-top: 4px; }

        /* Tombol aksi - stacked & full width */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 6px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
            cursor: pointer;
            width: 100%;
            border: none;
        }

        .btn:active { transform: translateY(1px); }
        .btn-edit {
            background: #2563eb;
            color: #fff;
        }
        .btn-edit:hover { background: #1e40af; box-shadow: 0 6px 18px rgba(37,99,235,0.12); }

        .btn-password {
            background: #10b981;
            color: #fff;
        }
        .btn-password:hover { background: #059669; box-shadow: 0 6px 18px rgba(16,185,129,0.12); }

        @media (max-width: 768px) {
            .dashboard-container { padding: 20px; }
        }
    </style>
</head>

<body>
    @section('content')
    @include('layouts.sidebar')

    <div class="dashboard-container">
        <!-- Avatar -->
        <div class="profile-avatar">
            <i class="bi bi-person"></i>
        </div>

        <h2>Profil User</h2>

        <!-- Biodata -->
        <div class="profile-info">

            <div class="profile-item">
                <div class="profile-label">NIPP</div>
                <div class="profile-value">{{ $user->nipp }}</div>
            </div>

            <div class="profile-item">
                <div class="profile-label">Nama</div>
                <div class="profile-value">{{ $user->nama }}</div>
            </div>

            <div class="profile-item">
                <div class="profile-label">Role</div>
                <div class="profile-value">{{ $user->role }}</div>
            </div>

            <div class="profile-item">
                <div class="profile-label">Alamat</div>
                <div class="profile-value">{{ $user->alamat }}</div>
            </div>

            <div class="profile-item">
                <div class="profile-label">Email</div>
                <div class="profile-value">{{ $user->email }}</div>
            </div>
        </div>

        <!-- Tombol aksi (sejajar ke bawah) -->
        <div class="action-buttons">
            <a href="{{ route('user.edit', $user->id) }}" class="btn btn-edit" role="button" aria-label="Edit Data">
                <i class="bi bi-pencil-square"></i> Edit Data
            </a>
            <a href="{{ route('user.password', $user->id) }}" class="btn btn-password" role="button" aria-label="Ubah Password">
                <i class="bi bi-key"></i> Ubah Password
            </a>
        </div>
    </div>
</body>
</html>
