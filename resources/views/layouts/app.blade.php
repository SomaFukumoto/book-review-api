<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Book Review App')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav>
        <!-- ナビゲーションバー（ログイン/ログアウトリンクなど） -->
        @auth
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit">ログアウト</button>
            </form>
        @else
            <a href="{{ route('login') }}">ログイン</a>
        @endauth
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>
