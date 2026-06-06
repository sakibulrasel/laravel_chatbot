<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Chatbot Admin' }}</title>
    <style>
        :root {
            --chatbot-primary: #2563eb;
            --chatbot-bg: #f8fafc;
            --chatbot-text: #0f172a;
            --chatbot-muted: #64748b;
            --chatbot-border: #dbe2ea;
            --chatbot-card: #ffffff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, sans-serif;
            background: var(--chatbot-bg);
            color: var(--chatbot-text);
        }
        .shell {
            max-width: 1100px;
            margin: 0 auto;
            padding: 24px;
        }
        .topbar, .card {
            background: var(--chatbot-card);
            border: 1px solid var(--chatbot-border);
            border-radius: 16px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            padding: 16px 20px;
            margin-bottom: 24px;
        }
        .nav { display: flex; gap: 12px; flex-wrap: wrap; }
        .nav a, .button {
            text-decoration: none;
            color: white;
            background: var(--chatbot-primary);
            padding: 10px 14px;
            border-radius: 10px;
            border: 0;
            cursor: pointer;
        }
        .nav a.secondary, .button.secondary {
            background: white;
            color: var(--chatbot-text);
            border: 1px solid var(--chatbot-border);
        }
        .card { padding: 20px; margin-bottom: 20px; }
        .grid { display: grid; gap: 16px; }
        .grid.stats { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
        .stat strong { display: block; font-size: 28px; }
        .muted { color: var(--chatbot-muted); }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid var(--chatbot-border); }
        input, textarea, select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid var(--chatbot-border);
            margin-top: 6px;
        }
        label { display: block; font-weight: 600; margin-bottom: 14px; }
        .row { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            background: #ecfeff;
            color: #155e75;
        }
        .error { color: #b91c1c; font-size: 14px; }
        form.inline { display: inline; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            border: 1px solid var(--chatbot-border);
            background: #fff;
        }
    </style>
</head>
<body>
    <div class="shell">
        @if (! request()->routeIs('chatbot.admin.login'))
            <div class="topbar">
                <div>
                    <strong>Laravel Chatbot</strong>
                    <div class="muted">Package admin panel</div>
                </div>
                <div class="nav">
                    <a class="secondary" href="{{ route('chatbot.admin.dashboard') }}">Dashboard</a>
                    <a class="secondary" href="{{ route('chatbot.admin.analytics') }}">Analytics</a>
                    <a class="secondary" href="{{ route('chatbot.admin.categories.index') }}">Categories</a>
                    <a class="secondary" href="{{ route('chatbot.admin.questionnaires.index') }}">Questionnaires</a>
                    <a class="secondary" href="{{ route('chatbot.admin.unanswered.index') }}">Unanswered</a>
                    <a class="secondary" href="{{ route('chatbot.admin.settings.edit') }}">Settings</a>
                    <form class="inline" method="POST" action="{{ route('chatbot.admin.logout') }}">
                        @csrf
                        <button class="button" type="submit">Logout</button>
                    </form>
                </div>
            </div>
        @endif

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
