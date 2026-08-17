<!doctype html>
<html lang='ja'>
    <head>
        <meta charset='UTF-8'>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="viewport" content="width=device-width initial-scale=1.0">
        <title>@yield('title','EC')</title>
        <link rel='stylesheet' href="{{ asset('css/products_app.css') }}" crossorigin="anonymous">
        <link rel='stylesheet' href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    </head>

    <body>
        <header class="site-header">
            <div class="header-container">
                    <a href="{{ route('products')}}" class="nav-link" id="logo">
                        <h2>ECサイト</h2>
                    </a>
                <nav class="header-nav">
                    <a href="{{ route('products_mypage')}}" id="mypage" class="nav-link">マイページ</a>
                </nav>
            
                <div class="user-info">
                    {{ Auth::user()?->name }} さん
                </div>
                <div class="logout-btn">
                    <form id=logout-form method='POST' action="{{ route('logout') }}">
                        @csrf
                    </form>
                    <a class="" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    ログアウト
                    </a>
                </div>
            </div>
        </header>

        <div class="container">
            <div class="">
                @if(session('success'))
                <div class="">
                    {{session('success')}}
                </div>
                @endif

                <div class="">
                    @yield('content')
                </div>
            </div>
        </div>
        <footer class='site-footer'>
            <div class="contact-area">
                <a href="{{ route('products_contact') }}" class="contact-link">お問い合わせに進む</a>
            </div>
            <a href="{{ route('products_mypage')}}" class="footer-link">マイページ</a>
            <div class="copyright-area">
                <p class="copyright">&copy 2026 All Right Reserved.</p>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap.bundle.min.js"></script>
    </body>
</html>