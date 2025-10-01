<style>
/* --- DEFAULT SIDEBAR (DESKTOP) --- */
.sidebar {
    width: 220px;
    background-color: #1f2937;
    color: #fff;
    padding: 30px 20px;
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    border-top-right-radius: 20px;
    border-bottom-right-radius: 20px;
    transition: transform 0.3s ease-in-out;
    z-index: 999;
}

    .sidebar h2 { font-size: 20px; margin-bottom: 20px; text-align: center; } 
    .sidebar a { display: block; color: #fff; margin: 15px 0; text-decoration: none; transition: 0.2s; } 
    .sidebar a:hover { color: #38bdf8; } 
    .sidebar { position: fixed; left: 0; top: 0; height: 100vh; width: 220px; background-color: #2c3e50; color: white; padding-top: 30px; } 
    .logo-container { text-align: center; padding: 10px 0; } 
    .logo { max-width: 80px; margin-bottom: 20px; } 
    .menu { margin-top: 70px; padding: 0 20px; } 
    .menu h2 { font-size: 18px; margin-bottom: 15px; text-align: left; } 
    .menu a { display: block; color: white; text-decoration: none; padding: 10px 0; font-size: 15px; transition: 0.2s; } 
    .menu a:hover { background-color: #34495e; padding-left: 10px; } 
    .user-profile { position: absolute; bottom: 20px; left: 20px; right: 20px; padding: 10px 0; border-top: 1px solid #34495e; } 
    .user-profile a { display: block; color: white; text-decoration: none; font-size: 15px; transition: 0.2s; } 
    .user-profile a:hover { background-color: #34495e; padding-left: 10px; border-radius: 8px; }

/* --- MOBILE --- */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%); /* sembunyi default */
        width: 200px;
        border-radius: 0;
    }

    /* kalau ditambah class .active, sidebar muncul */
    .sidebar.active {
        transform: translateX(0);
    }

    /* tombol hamburger */
    .menu-toggle {
        position: fixed;
        top: 15px;
        left: 15px;
        background: #1f2937;
        color: #fff;
        border: none;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: 20px;
        cursor: pointer;
        z-index: 1000;
    }

    /* dashboard container supaya full di mobile */
    .dashboard-container {
        margin-left: 0 !important;
        width: 100% !important;
    }
}
</style>

<!-- Tombol hamburger (muncul hanya di mobile) -->
<button class="menu-toggle" onclick="toggleSidebar()">
    <i class="bi bi-list"></i>
</button>

<div class="sidebar" id="sidebar">
    <!-- Menu -->
    <div class="menu">
        <h2>Menu</h2>
        <a href="/dashboard"><i class="bi bi-house-door"></i> Dashboard</a>

        {{-- Role: ADMIN --}}
        @if(Auth::user()->role === 'admin')
            <a href="/barang"><i class="bi bi-box-seam"></i> Kelola Inventaris</a>
            <a href="{{ route('mutasi.index') }}"><i class="bi bi-journal-arrow-up"></i> Mutasi Barang</a>
            <a href="{{ route('hibah.index') }}"><i class="bi bi-journal-arrow-down"></i> Hibah</a>
            <a href="/laporan"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
        @endif

        {{-- Role: PIMPINAN --}}
        @if(Auth::user()->role === 'pimpinan')
            <a href="{{ route('pimpinan.barang') }}"><i class="bi bi-box"></i> Data Barang</a>
            <a href="{{ route('pimpinan.laporanRusak') }}"><i class="bi bi-box-seam"></i> Barang Rusak</a>
            <a href="{{ route('pimpinan.mutasi.index') }}"><i class="bi bi-journal-arrow-up"></i> Approve Mutasi</a>
            <a href="/laporan"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
        @endif

        {{-- Role: SUPER ADMIN --}}
        @if(Auth::user()->role === 'superadmin')
            <a href="{{ route('superadmin.barang') }}"><i class="bi bi-box"></i> Data Barang</a>
            <a href="{{ route('mutasi.index') }}"><i class="bi bi-journal-arrow-up"></i> Mutasi Barang</a>
            <a href="/barang"><i class="bi bi-box-seam"></i> Kelola Inventaris</a>
            <a href="{{ route('users.index') }}"><i class="bi bi-box-seam"></i> Kelola User</a>
            <a href="{{ route('superadmin.hibah.index') }}"><i class="bi bi-box-seam"></i> Hibah</a>
            <a href="{{ route('superadmin.laporan') }}"><i class="bi bi-journal-arrow-up"></i> Laporan</a>
        @endif

        <!-- Logout -->
        <a href="#"
            onclick="event.preventDefault(); 
                     if(confirm('Apakah Anda yakin ingin logout?')) { 
                        document.getElementById('logout-form').submit(); 
                     }">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>

    <!-- Profil User -->
    <div class="user-profile">
        <a href="{{ route('profile') }}">
            <i class="bi bi-person-circle"></i> Profil Saya
        </a>
    </div>
</div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("active");
}
</script>
