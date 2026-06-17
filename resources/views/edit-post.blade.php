<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post — Journal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F4F3EF;
            --surface: #FEFEFE;
            --border: #E5E3DD;
            --border-strong: #C8C6BE;
            --text: #0B1220;
            --text-muted: #64645E;
            --accent: #2563EB;
            --accent-hover: #1D4ED8;
            --accent-bg: #EFF6FF;
            --radius: 8px;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Nav ─────────────────────────────────────────── */

        .nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(244, 243, 239, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
            height: 56px;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.04em;
            color: var(--text);
            text-decoration: none;
        }

        .nav-back {
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius);
            transition: background 0.12s, color 0.12s;
        }
        .nav-back:hover {
            background: var(--surface);
            color: var(--text);
        }

        /* ── Layout ──────────────────────────────────────── */

        .container {
            max-width: 680px;
            margin: 0 auto;
            padding: 52px 24px 100px;
        }

        /* ── Page header ─────────────────────────────────── */

        .page-eyebrow {
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.045em;
            color: var(--text);
            margin-bottom: 36px;
        }

        /* ── Card ────────────────────────────────────────── */

        .edit-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 32px 36px;
        }

        /* ── Form fields ──────────────────────────────────── */

        .field {
            margin-bottom: 20px;
        }

        .field-label {
            display: block;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 7px;
        }

        .field-input {
            width: 100%;
            font-family: 'DM Sans', sans-serif;
            font-size: 14.5px;
            color: var(--text);
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 11px 14px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }
        .field-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: var(--surface);
        }

        textarea.field-input {
            resize: vertical;
            min-height: 240px;
            line-height: 1.7;
        }

        /* ── Form footer ─────────────────────────────────── */

        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 500;
            padding: 9px 18px;
            border-radius: var(--radius);
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.12s ease, border-color 0.12s ease, color 0.12s ease;
            line-height: 1.2;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
        }
        .btn-primary:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
        }

        .btn-ghost {
            background: transparent;
            color: var(--text-muted);
            border-color: var(--border-strong);
        }
        .btn-ghost:hover {
            background: var(--bg);
            color: var(--text);
        }

        @media (max-width: 600px) {
            .container { padding: 28px 16px 80px; }
            .nav { padding: 0 16px; }
            .edit-card { padding: 22px 20px; }
            .form-footer { flex-direction: column-reverse; gap: 10px; }
            .form-footer .btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

<nav class="nav">
    <a href="/" class="nav-logo">Journal</a>
    <a href="/" class="nav-back">← Back</a>
</nav>

<div class="container">

    <p class="page-eyebrow">Editing post</p>
    <h1 class="page-title">Update your post</h1>

    <div class="edit-card">
        <form action="/edit-post/{{ $post['id'] }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label class="field-label" for="title">Title</label>
                <input class="field-input" type="text" id="title" name="title" value="{{ $post['title'] }}">
            </div>

            <div class="field">
                <label class="field-label" for="body">Body</label>
                <textarea class="field-input" id="body" name="body">{{ $post['body'] }}</textarea>
            </div>

            <div class="form-footer">
                <a href="/" class="btn btn-ghost">← Discard</a>
                <button type="submit" class="btn btn-primary">Save changes →</button>
            </div>
        </form>
    </div>

</div>

</body>
</html>