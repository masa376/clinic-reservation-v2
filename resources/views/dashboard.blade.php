<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ダッシュボード</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8">
    <p>{{ auth()->user()->name }} さんがログイン中です。</p>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="text-blue-600 underline">ログアウト</button>
    </form>
</body>
</html>