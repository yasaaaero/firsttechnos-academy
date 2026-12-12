
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin Panel') - FirstTechnos Academy</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #eaf3fc;
            font-family: Arial, sans-serif;
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
            padding: 18px;
            gap: 18px;
        }

        .admin-content {
            flex: 1;
            min-width: 0;
            min-height: calc(100vh - 36px);
            padding: 28px;
            border-radius: 18px;
            background: linear-gradient(
                180deg,
                #dcecff 0%,
                #eaf4ff 100%
            );
        }

        .admin-sidebar {
            width: 265px;
            min-width: 265px;
            min-height: calc(100vh - 36px);
            padding: 22px 16px;
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(35, 75, 130, 0.10);
        }

        .admin-brand {
            padding: 8px 10px 22px;
            margin-bottom: 18px;
            border-bottom: 1px solid #edf2f8;
        }

        .admin-brand h5 {
            margin: 0;
            color: #173b91;
            font-size: 17px;
            font-weight: 800;
        }

        .admin-brand p {
            margin: 5px 0 0;
            color: #8292aa;
            font-size: 12px;
        }

        .admin-user {
            margin-top: 12px;
            color: #52627a;
            font-size: 12px;
        }

        .admin-menu-title {
            padding: 0 12px;
            margin-bottom: 10px;
            color: #9aa8ba;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .admin-sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .admin-sidebar nav a {
            display: flex;
            align-items: center;
            min-height: 44px;
            padding: 11px 14px;
            border-radius: 11px;
            color: #52627a;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .admin-sidebar nav a:hover {
            background: #edf5ff;
            color: #245bd0;
            transform: translateX(-3px);
        }

        .admin-sidebar nav a.active {
            background: #dcecff;
            color: #245bd0;
            font-weight: 700;
        }

        .admin-logout {
            width: 100%;
            margin-top: 12px;
            padding: 11px 14px;
            border: none;
            border-radius: 11px;
            background: #edf2ff;
            color: #245bd0;
            font-size: 14px;
            font-weight: 700;
            text-align: left;
            transition: all 0.2s ease;
        }

        .admin-logout:hover {
            background: #245bd0;
            color: #ffffff;
        }

        .admin-website {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #edf2f8;
        }

        .admin-website a {
            display: block;
            padding: 12px 14px;
            border-radius: 11px;
            background: #edf5ff;
            color: #245bd0;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .admin-website a:hover {
            background: #dcecff;
        }

        .admin-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 5px 18px rgba(35, 75, 130, 0.08);
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .thumb {
            width: 68px;
            height: 48px;
            object-fit: cover;
            border-radius: 7px;
        }

        @media (max-width: 900px) {
            .admin-shell {
                flex-direction: column;
            }

            .admin-sidebar {
                width: 100%;
                min-width: 100%;
                min-height: auto;
            }

            .admin-sidebar nav {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .admin-content {
                min-height: auto;
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .admin-sidebar nav {
                grid-template-columns: 1fr;
            }

            .admin-shell {
                padding: 10px;
                gap: 10px;
            }

            .admin-content {
                padding: 15px;
            }
        }

        .admin-brand {
            padding: 15px 5px 25px;
            margin-bottom: 18px;
            border-bottom: 1px solid #edf2f8;
            text-align: center;
        }

        .admin-logo {
            display: block;
            width: 100%;
            max-width: 225px;
            height: auto;
            object-fit: contain;
            margin: 0 auto;
        }
    </style>
</head>

<body>

    <div class="admin-shell">

        <main class="admin-content admin-main">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('admin.content')

        </main>

        <aside class="admin-sidebar">

            <div class="admin-brand">
                <a href="{{ url('/') }}">
                    <img
                        src="{{ asset('images/logo-fta.png') }}"
                        alt="FirstTechnos Academy"
                        class="admin-logo"
                    >
                </a>
            </div>

            <div class="admin-menu-title">
                Menu Utama
            </div>

            <nav>
                <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.articles.index') }}"
                    class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                    Artikel / Berita
                </a>

                <a href="{{ route('admin.profile.edit') }}"
                    class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    Profil Perusahaan
                </a>

                <a href="{{ route('admin.products.index') }}"
                    class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    Produk / Layanan
                </a>

                <a href="{{ route('admin.galleries.index') }}"
                    class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                    Galeri
                </a>
            </nav>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf

                <button type="submit" class="admin-logout">
                    Logout
                </button>
            </form>

            <div class="admin-website">
                <a href="{{ route('admin.reports.products') }}">
                    Laporan PDF
                </a>

                <a href="{{ url('/') }}" target="_blank" class="mt-2">
                    Lihat Website
                </a>
            </div>

        </aside>

    </div>

</body>

</html>
