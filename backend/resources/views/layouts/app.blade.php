<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KejaFinder — Kenya Property Listings</title>
    <link rel="stylesheet" href="{{ asset('leaflet.css') }}" />
    <script src="{{ asset('leaflet.js') }}"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        body { background: #f8fafc; color: #1e293b; line-height: 1.5; min-height: 100vh; display: flex; flex-direction: column; }
        a { text-decoration: none; color: inherit; }
        nav { background: #ffffff; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1000; }
        .nav-inner { max-width: 1100px; margin: 0 auto; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; }
        .brand { font-size: 1.35rem; font-weight: 800; color: #047857; }
        .nav-links { display: flex; align-items: center; gap: 16px; font-size: 0.92rem; flex-wrap: wrap; }
        .btn-primary { background: #059669; color: #ffffff !important; padding: 9px 16px; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; display: inline-block; }
        .btn-primary:hover { background: #047857; }
        .btn-link { color: #334155; font-weight: 600; }
        .btn-link:hover { color: #059669; }
        .btn-danger { background: none; border: none; color: #dc2626; font-weight: 600; cursor: pointer; }
        main { max-width: 1100px; width: 100%; margin: 0 auto; padding: 32px 20px; flex: 1; }
        .alert-success { background: #d1fae5; border: 1px solid #34d399; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; }
        h1 { font-size: 1.9rem; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
        .subtitle { color: #64748b; margin-bottom: 24px; }
        .search-bar { background: #ffffff; padding: 16px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 32px; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; background: #fff; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #059669; }
        .grid-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap: 24px; }
        .card { background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: transform 0.15s; }
        .card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.08); }
        .card img { width: 100%; height: 200px; object-fit: cover; display: block; }
        .no-photo { width: 100%; height: 200px; background: #e2e8f0; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; font-weight: 500; }
        .card-body { padding: 18px; }
        .card-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .badge { background: #ecfdf5; color: #047857; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; padding: 4px 10px; border-radius: 999px; }
        .price { font-size: 1.15rem; font-weight: 800; color: #047857; }
        .card-title { font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
        .card-loc { font-size: 0.9rem; color: #64748b; margin-bottom: 14px; }
        .card-footer { border-top: 1px solid #f1f5f9; padding-top: 12px; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; color: #475569; }
        .details-link { color: #059669; font-weight: 700; }
        .form-box { max-width: 540px; margin: 0 auto; background: #ffffff; padding: 28px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 0.9rem; font-weight: 600; margin-bottom: 6px; color: #334155; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .error-text { color: #dc2626; font-size: 0.85rem; margin-top: 4px; }
        footer { background: #0f172a; color: #cbd5e1; margin-top: 48px; padding: 36px 20px 24px; }
        .footer-inner { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 28px; }
        .footer-title { color: #ffffff; font-size: 1.05rem; font-weight: 700; margin-bottom: 10px; }
        .footer-links { display: flex; flex-direction: column; gap: 8px; font-size: 0.9rem; }
        .footer-links a:hover { color: #34d399; }
        .footer-bottom { max-width: 1100px; margin: 24px auto 0; padding-top: 16px; border-top: 1px solid #1e293b; text-align: center; font-size: 0.82rem; color: #94a3b8; }
    </style>
</head>
<body>
    <nav>
        <div class="nav-inner">
            <a href="{{ route('home') }}" class="brand">KejaFinder</a>
            <div class="nav-links">
                <a href="{{ route('faqs') }}" class="btn-link">FAQs</a>
                @auth
                    <a href="{{ route('properties.mine') }}" class="btn-link">My Properties</a>
                    <a href="{{ route('bookings.mine') }}" class="btn-link">Bookings</a>
                    <a href="{{ route('properties.create') }}" class="btn-primary">+ Post Property</a>
                    <a href="{{ route('profile.edit') }}" class="btn-link">Contact Settings</a>
                    <a href="{{ route('inquiries.index') }}" class="btn-link">Inquaries</a>
                    <a href="{{ route('properties.saved') }}" class="btn-link">Saved Homes</a>
                    
                    <span>Hi, {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-danger">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-link">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>
        <div class="footer-inner">
            <div>
                <div class="footer-title" style="color:#34d399; font-size:1.25rem;">KejaFinder</div>
                <p style="font-size:0.9rem; color:#94a3b8;">Verified rentals, homes for sale, and Airbnbs across Nakuru and Kenya.</p>
            </div>
            <div>
                <div class="footer-title">Platform Support</div>
                <div class="footer-links">
                    <a href="{{ route('faqs') }}">FAQs & Help Center</a>
                    <a href="tel:+254736775839">Phone: +254 712 345 678</a>
                    <a href="https://wa.me/254736775839" target="_blank" rel="noopener noreferrer">WhatsApp:+254 712 345 678</a>
                </div>
            </div>
            <div>
                <div class="footer-title">Follow Us</div>
                <div class="footer-links">
                    <a href="https://facebook.com" target="_blank">Facebook (@kejafinder254)</a>
                    <a href="https://instagram.com" target="_blank">Instagram (@kejafinder254)</a>
                    <a href="https://x.com" target="_blank">X (Twitter) (@kejafinder254)</a>
                    <a href="https://tiktok.com" target="_blank">TikTok (@kejafinder254)</a>
                </div>
            </div>
        </div>
        <div style="text-align:center; padding-top:16px; border-top:1px solid #1e293b; margin-top:20px; color:#94a3b8; font-size:0.85rem;">
            @ 2026 KejaFinder Kenya. All rights reserved.
        </div>
    </footer>
</body>
</html>