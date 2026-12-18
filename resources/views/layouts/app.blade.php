<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ShopSphere')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family:
                Inter,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                Roboto,
                Arial,
                sans-serif;

            background: #f5f7fb;
            color: #111827;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        button,
        input {
            font-family: inherit;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;

            background: rgba(15, 23, 42, 0.96);
            backdrop-filter: blur(12px);

            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .nav-container {
            max-width: 1280px;
            margin: auto;

            min-height: 72px;
            padding: 0 28px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 30px;
        }

        .logo {
            color: #ffffff;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .logo span {
            color: #818cf8;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s ease;
        }

        .nav-links a:hover {
            color: white;
        }

        .nav-user {
            color: #94a3b8;
            font-size: 13px;
        }

        .nav-logout {
            border: 0;
            background: transparent;
            color: #cbd5e1;
            font-size: 14px;
            cursor: pointer;
        }

        .nav-logout:hover {
            color: #f87171;
        }

        .nav-button {
            background: #6366f1 !important;
            color: white !important;

            padding: 9px 17px;
            border-radius: 8px;

            font-weight: 600 !important;
        }

        .nav-button:hover {
            background: #4f46e5 !important;
        }

        /* =========================
           MAIN
        ========================= */

        main {
            min-height: calc(100vh - 145px);
        }

        /* =========================
           HERO
        ========================= */

        .hero {
            max-width: 1280px;
            margin: 0 auto;

            padding: 75px 28px 55px;
        }

        .hero-inner {
            min-height: 470px;

            border-radius: 24px;

            padding: 60px;

            display: flex;
            align-items: center;

            background:
                radial-gradient(circle at 80% 20%, rgba(99,102,241,0.35), transparent 35%),
                radial-gradient(circle at 20% 80%, rgba(139,92,246,0.25), transparent 35%),
                linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);

            position: relative;
            overflow: hidden;

            box-shadow: 0 25px 60px rgba(15,23,42,0.18);
        }

        .hero-inner::after {
            content: "";
            position: absolute;

            width: 400px;
            height: 400px;

            right: -160px;
            bottom: -180px;

            border-radius: 50%;

            border: 1px solid rgba(255,255,255,0.1);
            box-shadow:
                0 0 0 50px rgba(255,255,255,0.02),
                0 0 0 100px rgba(255,255,255,0.02);
        }

        .hero-content {
            max-width: 650px;
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;

            background: rgba(129,140,248,0.15);
            color: #c7d2fe;

            border: 1px solid rgba(129,140,248,0.25);

            padding: 7px 14px;
            border-radius: 999px;

            font-size: 13px;
            font-weight: 600;

            margin-bottom: 20px;
        }

        .hero h1 {
            color: white;

            font-size: clamp(40px, 6vw, 68px);

            line-height: 1.05;
            letter-spacing: -2px;

            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #818cf8;
        }

        .hero p {
            color: #cbd5e1;

            font-size: 17px;
            max-width: 570px;

            margin-bottom: 32px;
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            background: #6366f1;
            color: white;

            padding: 13px 22px;
            border-radius: 9px;

            font-size: 14px;
            font-weight: 700;

            transition: 0.2s ease;
        }

        .primary-button:hover {
            background: #4f46e5;
            transform: translateY(-2px);
        }

        .secondary-button {
            display: inline-flex;
            align-items: center;

            background: rgba(255,255,255,0.08);
            color: white;

            border: 1px solid rgba(255,255,255,0.15);

            padding: 13px 22px;
            border-radius: 9px;

            font-size: 14px;
            font-weight: 600;
        }

        .secondary-button:hover {
            background: rgba(255,255,255,0.13);
        }

        /* =========================
           SECTION
        ========================= */

        .section {
            max-width: 1280px;
            margin: auto;
            padding: 30px 28px 70px;
        }

        .section-header {
            display: flex;
            align-items: end;
            justify-content: space-between;

            gap: 20px;

            margin-bottom: 28px;
        }

        .section-title {
            font-size: 30px;
            letter-spacing: -0.8px;
            color: #111827;
        }

        .section-subtitle {
            color: #64748b;
            margin-top: 5px;
            font-size: 14px;
        }

        .view-all {
            color: #4f46e5;
            font-size: 14px;
            font-weight: 700;
        }

        .view-all:hover {
            text-decoration: underline;
        }

        /* =========================
           CATEGORY CARDS
        ========================= */

        .categories {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;

            margin-bottom: 70px;
        }

        .category-card {
            min-height: 160px;

            padding: 28px;

            border-radius: 18px;

            background: white;

            border: 1px solid #e5e7eb;

            display: flex;
            flex-direction: column;
            justify-content: space-between;

            transition: 0.25s ease;
        }

        .category-card:hover {
            transform: translateY(-5px);

            border-color: #c7d2fe;

            box-shadow: 0 18px 40px rgba(15,23,42,0.08);
        }

        .category-icon {
            width: 48px;
            height: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 12px;

            background: #eef2ff;

            font-size: 21px;
        }

        .category-card h3 {
            font-size: 17px;
            margin-top: 18px;
        }

        .category-card p {
            color: #64748b;
            font-size: 13px;
        }

        /* =========================
           PRODUCT GRID
        ========================= */

        .products-grid {
            display: grid;

            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            gap: 22px;
        }

        .product-card {
            background: white;

            border: 1px solid #e5e7eb;

            border-radius: 16px;

            overflow: hidden;

            transition: 0.25s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);

            box-shadow:
                0 20px 45px rgba(15,23,42,0.1);

            border-color: #dbeafe;
        }

        .product-image {
            height: 210px;

            background:
                linear-gradient(135deg, #eef2ff, #f8fafc);

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;

            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;

            object-fit: cover;

            transition: 0.35s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-placeholder {
            color: #94a3b8;
            font-size: 13px;
            font-weight: 600;
        }

        .product-info {
            padding: 19px;
        }

        .product-category {
            color: #6366f1;

            font-size: 11px;
            font-weight: 800;

            text-transform: uppercase;
            letter-spacing: 0.6px;

            margin-bottom: 7px;
        }

        .product-name {
            color: #111827;

            font-size: 17px;
            font-weight: 700;

            margin-bottom: 6px;
        }

        .product-description {
            color: #64748b;

            font-size: 13px;

            min-height: 40px;

            margin-bottom: 15px;
        }

        .product-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 10px;
        }

        .product-price {
            color: #111827;
            font-size: 17px;
            font-weight: 800;
        }

        .stock {
            color: #16a34a;
            font-size: 11px;
            font-weight: 600;
        }

        .product-button {
            display: inline-flex;

            background: #111827;
            color: white;

            padding: 9px 14px;

            border-radius: 7px;

            font-size: 12px;
            font-weight: 700;

            transition: 0.2s ease;
        }

        .product-button:hover {
            background: #6366f1;
        }

        /* =========================
           FOOTER
        ========================= */

        footer {
            background: #0f172a;
            color: #94a3b8;

            padding: 35px 25px;

            margin-top: 20px;

            text-align: center;

            font-size: 13px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1000px) {
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 800px) {
            .nav-container {
                min-height: auto;
                padding: 18px 20px;

                flex-direction: column;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 17px;
            }

            .hero {
                padding: 30px 18px;
            }

            .hero-inner {
                padding: 40px 28px;
                min-height: 420px;
            }

            .categories {
                grid-template-columns: 1fr;
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .section {
                padding-left: 18px;
                padding-right: 18px;
            }
        }

        @media (max-width: 520px) {
            .hero h1 {
                font-size: 40px;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .product-image {
                height: 240px;
            }
        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
    @stack('styles')
</head>

<body>

<nav class="navbar">

    <div class="nav-container">

        <a href="{{ route('home') }}" class="logo">
            Shop<span>Sphere</span>
        </a>

        <form class="nav-search" action="{{ route('products.index') }}" method="GET" role="search">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products…" aria-label="Search products">
            <button type="submit">Search</button>
        </form>

        <div class="nav-links">

            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}">Products</a>

            <a href="{{ route('cart.index') }}" class="nav-cart">
                Cart @if(($cartCount ?? 0) > 0)<span class="nav-badge">{{ $cartCount }}</span>@endif
            </a>

            @guest

                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}" class="nav-button">Register</a>

            @else

                <a href="{{ route('wishlist.index') }}">Wishlist</a>
                <a href="{{ route('orders.index') }}">My Orders</a>
                <a href="{{ route('profile.edit') }}" class="nav-user">Hi, {{ Auth::user()->name }}</a>

                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="nav-logout">Logout</button>
                </form>

            @endguest

        </div>

    </div>

</nav>


<main>
    @include('partials.flash')
    @yield('content')
</main>


<footer>
    <p>
        © {{ date('Y') }} ShopSphere · Modern shopping, simplified.
    </p>
</footer>

@stack('scripts')

</body>
</html>