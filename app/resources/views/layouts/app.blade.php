<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Collector')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f6f7f9; color: #1f2430; font: 15px/1.5 -apple-system, "Segoe UI", Roboto, Arial, sans-serif; }
        .container { max-width: 960px; margin: 0 auto; padding: 24px 16px 48px; }
        .header { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-bottom: 16px; border-bottom: 1px solid #e3e6eb; margin-bottom: 24px; }
        .brand { font-weight: 700; font-size: 18px; color: #1f2430; text-decoration: none; }
        .user { display: flex; align-items: center; gap: 12px; color: #5b6473; font-size: 14px; }
        .user form { margin: 0; }
        .link { background: none; border: 0; padding: 0; color: #2563eb; cursor: pointer; font: inherit; }
        h1 { font-size: 22px; margin: 0 0 16px; }
        h2 { font-size: 18px; margin: 32px 0 12px; }
        .card { background: #fff; border: 1px solid #e3e6eb; border-radius: 10px; padding: 16px; margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        textarea, input[type="email"], input[type="password"] { width: 100%; padding: 10px 12px; border: 1px solid #cfd4dc; border-radius: 8px; font: inherit; background: #fff; }
        textarea { resize: vertical; min-height: 180px; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 13px; }
        input[type="email"], input[type="password"] { margin-bottom: 12px; }
        .checkbox { display: flex; align-items: center; gap: 8px; font-weight: 400; margin: 12px 0; }
        .button { margin-top: 12px; padding: 10px 18px; border: 0; border-radius: 8px; background: #2563eb; color: #fff; font: inherit; font-weight: 600; cursor: pointer; }
        .button:hover { background: #1d4ed8; }
        .error { color: #b91c1c; background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 8px 12px; margin: 12px 0 0; font-size: 14px; }
        .flash { color: #065f46; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 10px 14px; margin-bottom: 20px; }
        .badge { display: inline-block; padding: 2px 10px; border-radius: 999px; background: #eef2ff; color: #3730a3; font-size: 12px; font-weight: 600; }
        .task-row { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
        .task-row a { color: #2563eb; font-weight: 600; text-decoration: none; }
        .muted { color: #6b7280; font-size: 14px; }
        .table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid #e3e6eb; border-radius: 10px; overflow: hidden; font-size: 14px; }
        .table th, .table td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #eef1f5; vertical-align: top; }
        .table th { background: #f9fafb; font-size: 12px; text-transform: uppercase; letter-spacing: .04em; color: #6b7280; }
        .table tr:last-child td { border-bottom: 0; }
        .table .url { word-break: break-all; }
        .meta { display: grid; grid-template-columns: max-content 1fr; gap: 8px 16px; margin: 0 0 24px; }
        .meta dt { font-weight: 600; color: #6b7280; }
        .meta dd { margin: 0; }
        .pagination { margin-top: 20px; }
        .pagination svg { width: 16px; height: 16px; }
    </style>
</head>
<body>
<div class="container">
    <header class="header">
        <a class="brand" href="{{ route('tasks.index') }}">Collector</a>

        @auth
            <div class="user">
                <span>{{ auth()->user()->email }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link">Выйти</button>
                </form>
            </div>
        @endauth
    </header>

    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
