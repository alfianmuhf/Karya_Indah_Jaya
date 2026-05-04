<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Karya Indah Jaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0f172a; /* Slate darker */
            --sidebar-active: #3b82f6;
            --bg-light: #f1f5f9;
            --white: #ffffff;
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --btn-red: #ef4444;
            --btn-blue: #3b82f6;
            --btn-purple: #8b5cf6;
            --btn-orange: #f97316;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-light);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: var(--white);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
        }

        .sidebar-header {
            padding: 25px 20px;
            font-size: 1.25rem;
            font-weight: 700;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 20px;
            letter-spacing: 1px;
            color: #f8fafc;
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 0 15px;
        }

        .sidebar-menu li a {
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar-menu li a:hover {
            background-color: rgba(255,255,255,0.05);
            color: var(--white);
            transform: translateX(5px);
        }
        
        .sidebar-menu li a.active {
            background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
        }

        .header {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 20px 35px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .header h1 {
            font-size: 1.5rem;
            color: var(--text-dark);
            font-weight: 700;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-dark);
            font-weight: 600;
        }

        .user-profile i {
            background: #e2e8f0;
            padding: 10px;
            border-radius: 50%;
            color: var(--primary);
        }

        .btn-logout {
            background: #fee2e2;
            color: #ef4444;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: white;
        }

        .content {
            padding: 35px;
            flex: 1;
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .btn-red { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; }
        .btn-blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; }
        .btn-purple { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; }
        .btn-orange { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color: white; }

        .btn:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }

        /* Cards Grid */
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        /* Card List styling based on user request */
        .product-card {
            background: white;
            border-radius: 16px;
            padding: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03);
            display: flex;
            flex-direction: column;
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(0,0,0,0.02);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        }

        .product-card.not-ready::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.4);
            border-radius: 16px;
            z-index: 10;
            pointer-events: none;
        }

        .product-card .img-wrapper {
            width: 100%;
            height: 150px;
            background-color: #000;
            border: 2px solid #a855f7; /* Purple border from example */
            border-radius: 12px;
            margin-bottom: 15px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .product-card .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-card h3 {
            font-size: 1.1rem;
            color: #000;
            margin-bottom: 5px;
        }

        .product-card p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
            flex: 1;
        }

        .product-card .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            position: relative;
            z-index: 20; /* To be clickable even if not ready overlay is somewhat present (though overlay is pointer-events: none, buttons need to be clickable) */
        }

        .product-card .actions.single {
            grid-template-columns: 1fr;
        }

        .btn-card-edit {
            background-color: #9333ea; /* Purple/Blue */
            color: white;
            padding: 10px;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-card-delete {
            background-color: #ef4444; /* Red */
            color: white;
            padding: 10px;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: none;
            cursor: pointer;
        }

        /* Custom Modal */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: 0.3s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            padding: 30px;
            transform: scale(0.9);
            transition: 0.3s ease;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            position: relative;
        }

        .modal-overlay.active .modal-content {
            transform: scale(1);
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }

        .modal-title {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--text-dark);
            font-weight: 700;
        }

    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            KARYA INDAH JAYA
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.barang.index') }}" class="{{ request()->routeIs('admin.barang.*') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> Barang
                </a>
            </li>
            <li>
                <a href="{{ route('admin.transaksi.create') }}" class="{{ request()->routeIs('admin.transaksi.create') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart"></i> Transaksi
                </a>
            </li>
            <li>
                <a href="{{ route('admin.transaksi.index') }}" class="{{ request()->routeIs('admin.transaksi.index') || request()->routeIs('admin.transaksi.show') ? 'active' : '' }}">
                    <i class="fas fa-list"></i> Daftar Transaksi
                </a>
            </li>
            <li style="margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1);">
                 <a href="{{ route('home') }}" target="_blank">
                    <i class="fas fa-external-link-alt"></i> Lihat Toko
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>@yield('header_title')</h1>
            <div class="header-right">
                <div class="user-profile">
                    <i class="fas fa-user"></i>
                    {{ Auth::user()->name ?? 'Admin' }}
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        <div class="content">
            @if(session('success'))
                <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('warning'))
                <div style="background: #fef08a; color: #854d0e; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
