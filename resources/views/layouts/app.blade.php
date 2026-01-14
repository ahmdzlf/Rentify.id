<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rentify.id - Cari Kost')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }

        /* Header Styles */
        .header {
            background: white;
            padding: 20px 50px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #2196F3;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            color: #999;
            text-decoration: none;
            font-size: 18px;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #2196F3;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 80px 50px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 600px;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 30px;
        }

        .search-box {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .search-box input {
            flex: 1;
            padding: 15px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }

        .btn-primary {
            padding: 15px 40px;
            background: #2196F3;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }

        .btn-primary:hover {
            background: #1976D2;
        }

        /* Kost Grid */
        .container {
            max-width: 1400px;
            margin: 50px auto;
            padding: 0 50px;
        }

        .kost-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .kost-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .kost-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .kost-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .kost-info {
            padding: 20px;
        }

        .kost-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        .kost-address {
            color: #E53935;
            font-size: 14px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .kost-facilities {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .kost-price {
            font-size: 22px;
            color: #2196F3;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .btn-detail {
            width: 100%;
            padding: 12px;
            background: #64B5F6;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        .btn-detail:hover {
            background: #42A5F5;
        }

        /* Footer */
        .footer {
            background: #5c6f8c;
            color: white;
            padding: 50px;
            margin-top: 80px;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 50px;
        }

        .footer h3 {
            margin-bottom: 20px;
            font-size: 24px;
        }

        .footer p {
            line-height: 1.8;
            color: #ddd;
        }

        .newsletter input {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 5px;
            margin-top: 10px;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #5c6f8c;
            text-decoration: none;
            transition: transform 0.3s;
        }

        .social-icon:hover {
            transform: scale(1.1);
        }

        .quick-links {
            list-style: none;
        }

        .quick-links li {
            margin-bottom: 10px;
        }

        .quick-links a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }

        .quick-links a:hover {
            color: #64B5F6;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Header -->
    <div class="header">
        <a href="{{ route('home') }}" class="logo">Rentify.id</a>
        <div class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #999; font-size: 18px; cursor: pointer;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login/Daftar</a>
            @endauth
        </div>
    </div>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <div class="footer">
        <div class="footer-content">
            <div>
                <h3>Rentify.Id</h3>
                <p>Lorem Ipsum Dolor Sit Amet, Consectetur Adipiscing Elit, Sed Do Eiusmod Tempor Incididunt Ut Labore Et Dolore Magna Aliqua.</p>
                <div class="social-icons">
                    <a href="#" class="social-icon">f</a>
                    <a href="#" class="social-icon">ig</a>
                </div>
            </div>
            <div class="newsletter">
                <h3>Subscribe to our news latter</h3>
                <input type="email" placeholder="Enter Email...">
            </div>
            <div>
                <h3>Quick Link's</h3>
                <ul class="quick-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="#">Shop</a></li>
                    <li><a href="#">Collection</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Privacy</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>rentify.id@devcodel.co</p>
        </div>
    </div>

    @stack('scripts')
</body>
</html>