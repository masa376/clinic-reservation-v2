<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')| クリニック予約システム</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
    <nav class="bg-white border-b">
        <div class="max-w-6xl mx-auto px-4 h-14 flex items-center gap-6">
            <a href="{{ route('dashboard') }}" class="font-bold">クリニック予約システム</a>
            <a href="{{ route('reservations.index') }}">予約</a>
            <a href="{{ route('patients.index') }}">患者</a>
            @can('admin')
                <a href="{{ route('admin.users.index') }}">職員管理</a>
            @endcan

            <div class="ml-auto flex items-center gap-4 text-sm">
                <span>{{ auth()->user()->name }} ({{ auth()->user()->job_title }})</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="text-blue-600 hover:underline">ログアウト</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @yield('content')
    </main>
</body>
</html>