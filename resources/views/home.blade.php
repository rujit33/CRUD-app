<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal</title>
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
            --danger: #EF4444;
            --danger-bg: #FEF2F2;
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
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .nav-user {
            font-size: 13px;
            color: var(--text-muted);
        }

        .nav-user strong {
            color: var(--text);
            font-weight: 600;
        }

        /* ── Buttons ─────────────────────────────────────── */

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 500;
            padding: 7px 16px;
            border-radius: var(--radius);
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.12s ease, border-color 0.12s ease, color 0.12s ease;
            line-height: 1.2;
            white-space: nowrap;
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
            background: var(--surface);
            color: var(--text);
        }

        .btn-edit {
            font-size: 12.5px;
            font-weight: 500;
            padding: 5px 12px;
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--accent-bg);
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.12s ease;
            display: inline-block;
        }
        .btn-edit:hover {
            background: var(--accent-bg);
        }

        .btn-delete {
            font-size: 12.5px;
            font-weight: 500;
            padding: 5px 12px;
            background: transparent;
            color: var(--text-muted);
            border: 1px solid transparent;
            border-radius: 6px;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: background 0.12s ease, color 0.12s ease, border-color 0.12s ease;
        }
        .btn-delete:hover {
            background: var(--danger-bg);
            color: var(--danger);
            border-color: #FCA5A5;
        }

        /* ── Layout ──────────────────────────────────────── */

        .container {
            max-width: 780px;
            margin: 0 auto;
            padding: 44px 24px 100px;
        }

        /* ── Form fields ──────────────────────────────────── */

        .field {
            margin-bottom: 14px;
        }

        .field-label {
            display: block;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .field-input {
            width: 100%;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--text);
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 10px 13px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }
        .field-input::placeholder {
            color: var(--text-muted);
            opacity: 0.55;
        }
        .field-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: var(--surface);
        }

        textarea.field-input {
            resize: vertical;
            min-height: 96px;
            line-height: 1.65;
        }

        /* ── Create post card ─────────────────────────────── */

        .create-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px 28px;
            margin-bottom: 44px;
        }

        .create-card-label {
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text);
            margin-bottom: 20px;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 18px;
        }

        /* ── Post feed ───────────────────────────────────── */

        .feed-header {
            display: flex;
            align-items: baseline;
            gap: 10px;
            margin-bottom: 16px;
        }

        .feed-title {
            font-family: 'Syne', sans-serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.035em;
        }

        /* Post list: one bordered group, hairline dividers */
        .post-list {
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            background: var(--border); /* gap between items */
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .post-item {
            background: var(--surface);
            padding: 20px 24px;
            position: relative;
            transition: background 0.1s ease;
        }

        /* Accent left stripe on hover */
        .post-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--accent);
            opacity: 0;
            transition: opacity 0.15s ease;
        }
        .post-item:hover {
            background: #FAFAF7;
        }
        .post-item:hover::before {
            opacity: 1;
        }

        .post-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 7px;
        }

        .post-avatar {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--accent-bg);
            color: var(--accent);
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            letter-spacing: 0;
        }

        .post-author-name {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .post-title {
            font-family: 'Syne', sans-serif;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.025em;
            color: var(--text);
            line-height: 1.3;
            margin-bottom: 6px;
        }

        .post-body {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .post-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ── Empty state ──────────────────────────────────── */

        .empty-state {
            text-align: center;
            padding: 64px 24px;
            border: 1px dashed var(--border-strong);
            border-radius: 12px;
        }

        .empty-icon {
            font-size: 28px;
            margin-bottom: 12px;
            opacity: 0.4;
        }

        .empty-text {
            font-size: 14.5px;
            color: var(--text-muted);
        }

        /* ── Auth page ───────────────────────────────────── */

        .auth-layout {
            display: flex;
            min-height: 100vh;
        }

        .auth-panel {
            flex: 0 0 40%;
            background: #0B1220;
            padding: 52px 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        /* Subtle glow in top-right of dark panel */
        .auth-panel::after {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.2) 0%, transparent 65%);
            pointer-events: none;
        }

        .auth-panel-logo {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.04em;
            color: #fff;
        }

        .auth-panel-body {
            padding: 40px 0;
        }

        .auth-panel-headline {
            font-family: 'Syne', sans-serif;
            font-size: clamp(30px, 3.2vw, 44px);
            font-weight: 800;
            color: #fff;
            line-height: 1.1;
            letter-spacing: -0.045em;
            margin-bottom: 18px;
        }

        .auth-panel-sub {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.45);
            line-height: 1.65;
            max-width: 270px;
        }

        .auth-panel-footer {
            font-size: 11px;
            letter-spacing: 0.12em;
            color: rgba(255, 255, 255, 0.2);
            text-transform: uppercase;
        }

        .auth-forms {
            flex: 1;
            background: var(--surface);
            display: flex;
            align-items: center;
            padding: 60px 64px;
            overflow-y: auto;
        }

        .auth-forms-inner {
            width: 100%;
            max-width: 360px;
        }

        .auth-block + .auth-block {
            margin-top: 44px;
            padding-top: 44px;
            border-top: 1px solid var(--border);
        }

        .auth-block-title {
            font-family: 'Syne', sans-serif;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--text);
            margin-bottom: 22px;
        }

        .auth-tag {
            display: inline-flex;
            align-items: center;
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: var(--accent-bg);
            color: var(--accent);
            padding: 2px 8px;
            border-radius: 4px;
            vertical-align: middle;
            margin-left: 10px;
            line-height: 18px;
        }

        .auth-submit {
            margin-top: 22px;
        }

        /* ── Utilities ───────────────────────────────────── */

        .logout-form { display: inline; }

        @media (max-width: 700px) {
            .auth-panel { display: none; }
            .auth-forms { padding: 36px 24px; align-items: flex-start; padding-top: 48px; }
        }

        @media (max-width: 600px) {
            .container { padding: 28px 16px 80px; }
            .nav { padding: 0 16px; }
            .nav-user { display: none; }
            .create-card { padding: 18px 20px; }
            .post-item { padding: 16px 18px; }
        }
    </style>
</head>
<body>

@auth

{{-- ─── Authenticated: Nav + App ─────────────────────────────── --}}

<nav class="nav">
    <span class="nav-logo">Journal</span>
    <div class="nav-right">
        <span class="nav-user">Signed in as <strong>{{ auth()->user()->name }}</strong></span>
        <form action="/logout" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="btn btn-ghost">Sign out</button>
        </form>
    </div>
</nav>

<div class="container">

    {{-- Create post --}}
    <div class="create-card">
        <div class="create-card-label">New post</div>
        <form action="/create-post" method="POST">
            @csrf
            <div class="field">
                <label class="field-label" for="title">Title</label>
                <input class="field-input" type="text" id="title" name="title" placeholder="Give your post a title…">
            </div>
            <div class="field">
                <label class="field-label" for="body">Body</label>
                <textarea class="field-input" id="body" name="body" placeholder="What's on your mind?"></textarea>
            </div>
            <div class="form-footer">
                <button type="submit" class="btn btn-primary">Publish post →</button>
            </div>
        </form>
    </div>

    {{-- Post feed --}}
    <div class="feed-header">
        <h2 class="feed-title">All posts</h2>
    </div>

    @if(count($posts) > 0)
        <div class="post-list">
            @foreach($posts as $post)
                <article class="post-item">
                    <div class="post-meta">
                        <span class="post-avatar">{{ strtoupper(substr($post->user->name, 0, 1)) }}</span>
                        <span class="post-author-name">{{ $post->user->name }}</span>
                    </div>
                    <h3 class="post-title">{{ $post['title'] }}</h3>
                    <p class="post-body">{{ $post['body'] }}</p>
                    <div class="post-actions">
                        <a href="/edit-post/{{ $post['id'] }}" class="btn-edit">Edit</a>
                        <form action="/delete-post/{{ $post['id'] }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">✦</div>
            <p class="empty-text">No posts yet — write something above.</p>
        </div>
    @endif

</div>

@else

{{-- ─── Unauthenticated: Auth Page ────────────────────────────── --}}

<div class="auth-layout">

    <aside class="auth-panel">
        <div class="auth-panel-logo">Journal</div>
        <div class="auth-panel-body">
            <h1 class="auth-panel-headline">Your thoughts,<br>your space.</h1>
            <p class="auth-panel-sub">A quiet place to write, share, and revisit the things that matter to you.</p>
        </div>
        <div class="auth-panel-footer">Journal · Write freely</div>
    </aside>

    <main class="auth-forms">
        <div class="auth-forms-inner">

            {{-- Register --}}
            <div class="auth-block">
                <h2 class="auth-block-title">Create account <span class="auth-tag">New</span></h2>
                <form action="/register" method="POST">
                    @csrf
                    <div class="field">
                        <label class="field-label" for="name">Name</label>
                        <input class="field-input" type="text" id="name" name="name" placeholder="Your name">
                    </div>
                    <div class="field">
                        <label class="field-label" for="email">Email</label>
                        <input class="field-input" type="email" id="email" name="email" placeholder="you@example.com">
                    </div>
                    <div class="field">
                        <label class="field-label" for="password">Password</label>
                        <input class="field-input" type="password" id="password" name="password" placeholder="Choose a password">
                    </div>
                    <div class="auth-submit">
                        <button type="submit" class="btn btn-primary">Create account →</button>
                    </div>
                </form>
            </div>

            {{-- Login --}}
            <div class="auth-block">
                <h2 class="auth-block-title">Welcome back</h2>
                <form action="/login" method="POST">
                    @csrf
                    <div class="field">
                        <label class="field-label" for="lemail">Email</label>
                        <input class="field-input" type="email" id="lemail" name="lemail" placeholder="you@example.com">
                    </div>
                    <div class="field">
                        <label class="field-label" for="lpassword">Password</label>
                        <input class="field-input" type="password" id="lpassword" name="lpassword" placeholder="Your password">
                    </div>
                    <div class="auth-submit">
                        <button type="submit" class="btn btn-primary">Sign in →</button>
                    </div>
                </form>
            </div>

        </div>
    </main>

</div>

@endauth

</body>
</html>