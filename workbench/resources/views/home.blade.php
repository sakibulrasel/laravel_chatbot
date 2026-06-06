<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel Chatbot Workbench</title>
    <style>
        :root {
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --line: #dbe2ea;
            --primary: #2563eb;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, sans-serif;
            background:
                radial-gradient(circle at top right, rgba(37,99,235,.10), transparent 28%),
                linear-gradient(180deg, #ffffff 0%, var(--bg) 100%);
            color: var(--text);
        }
        .wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 20px 80px;
        }
        .hero, .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 20px;
        }
        .hero {
            padding: 28px;
            margin-bottom: 20px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
        }
        .card {
            padding: 20px;
        }
        h1, h2, p {
            margin-top: 0;
        }
        .muted {
            color: var(--muted);
        }
        .button {
            display: inline-block;
            text-decoration: none;
            background: var(--primary);
            color: #fff;
            padding: 11px 16px;
            border-radius: 12px;
            margin-right: 10px;
        }
        code, pre {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        }
        pre {
            white-space: pre-wrap;
            padding: 14px;
            background: #f8fafc;
            border: 1px solid var(--line);
            border-radius: 14px;
            margin-bottom: 0;
        }
        ul {
            padding-left: 18px;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="hero">
            <h1>Laravel Chatbot Workbench</h1>
            <p class="muted">This local host app exists to exercise the package end-to-end: admin login, questionnaire management, analytics, unanswered review, import/export, and the widget itself.</p>
            <p>
                <a class="button" href="{{ url('/chatbot-admin/login') }}">Open Admin</a>
                <a class="button" href="{{ url('/chatbot/config') }}">View Chatbot Config</a>
            </p>
        </div>

        <div class="grid">
            <div class="card">
                <h2>Admin Credentials</h2>
                <pre>Username: admin
Password: password</pre>
            </div>

            <div class="card">
                <h2>Seeded Demo Topics</h2>
                <ul>
                    <li>Working hours</li>
                    <li>Support contact</li>
                    <li>Custom pricing</li>
                </ul>
            </div>

            <div class="card">
                <h2>Suggested Checks</h2>
                <ul>
                    <li>Log in at `/chatbot-admin/login`</li>
                    <li>Ask the widget about hours or pricing</li>
                    <li>Send an unknown prompt, then review it under unanswered questions</li>
                    <li>Export and re-import questionnaires from the admin list</li>
                </ul>
            </div>
        </div>
    </div>

    <x-chatbot-widget />
</body>
</html>
