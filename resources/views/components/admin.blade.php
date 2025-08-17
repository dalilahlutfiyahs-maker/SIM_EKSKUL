<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .sidebar-edu {
        background: linear-gradient(180deg, #1E3A8A, #4F46E5, #6D28D9); /* Gradasi biru ke ungu */
        color: white;
        width: 250px;
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 1.5rem;
        font-family: 'Segoe UI', sans-serif;
        box-shadow: 2px 0 8px rgba(0, 0, 0, 0.2);
    }

    .sidebar-edu h4 {
        font-weight: bold;
        display: flex;
        align-items: center;
        margin-bottom: 2rem;
    }

    .sidebar-edu h4 i {
        margin-right: 10px;
        color: #FBBF24; /* Kuning emas */
    }

    .sidebar-edu .nav-link {
        color: white;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 10px;
        transition: background 0.3s ease;
    }

    .sidebar-edu .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.15);
        text-decoration: none;
    }

    .sidebar-edu .btn-logout {
        border-radius: 8px;
        font-weight: 500;
        background-color: #FBBF24;
        color: #1E293B;
        border: none;
    }

    .sidebar-edu .btn-logout:hover {
        background-color: #facc15;
    }
</style>

<div class="sidebar-edu">
    <!-- Atas: Judul + Menu -->
    <div>
        <h4><i class="bi bi-mortarboard-fill"></i> SIM Ekskul</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('admin.index') }}" class="nav-link">
                    <i class="bi bi-house-door me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.ekskul') }}" class="nav-link">
                    <i class="bi bi-people-fill me-2"></i> Ekskul
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.user') }}" class="nav-link">
                    <i class="bi bi-person-badge-fill me-2"></i> Manajemen User
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.laporan') }}" class="nav-link">
                    <i class="bi bi-journal-text me-2"></i> Laporan
                </a>
            </li>
        </ul>
    </div>

    <!-- Bawah: Tombol Logout -->
    <div>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn btn-logout w-100">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </div>
</div>
