<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン | クリニック予約システム</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">
    <form action="{{ route('login') }}" method="POST" class="bg-white p-8 rounded-lg shadow w-full max-w-sm space-y-4">
        @csrf
        <h1 class="text-xl font-bold">職員ログイン</h1>

        <div>
            <label for="email" class="block text-sm">メールアドレス</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2">
            @error('email')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm">パスワード</label>
            <input id="password" type="password" name="password" required class="w-full border rounded px-3 py-2">
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white rounded py-2">ログイン</button>
    </form>
</body>
</html>