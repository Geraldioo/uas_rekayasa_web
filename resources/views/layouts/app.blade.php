<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SeminarKu') | SeminarKu</title>
    <script>
        (function () {
            try {
                var t = localStorage.getItem('sk-theme');
                if (!t) {
                    t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-bs-theme', t);
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --btn: #3b3bf5;
            --btn-d: #2424b8;
            --brand: #3b3bf5;
            --brand-soft: #e6e6ff;
            --sun: #ffc83d;
            --coral: #ff5a7a;
            --mint: #12b886;
            --bg: #f6f4ff;
            --surface: #ffffff;
            --surface-2: #efedfb;
            --ink: #12122b;
            --muted: #666685;
            --line: rgba(18, 18, 43, .11);
            --dot: rgba(59, 59, 245, .13);
            --shadow: 0 1px 0 rgba(18, 18, 43, .05), 0 22px 32px -26px rgba(18, 18, 43, .55);
            --ease: cubic-bezier(.2, .8, .2, 1);
            --display: 'Bricolage Grotesque', 'Figtree', system-ui, sans-serif;
            --bs-body-font-family: 'Figtree', system-ui, sans-serif;
            --bs-body-color: var(--ink);
            --bs-body-bg: var(--bg);
            --bs-border-color: var(--line);
            --bs-primary: #3b3bf5;
            --bs-primary-rgb: 59, 59, 245;
            --bs-link-color: #3b3bf5;
            --bs-link-hover-color: #2424b8;
        }

        [data-bs-theme=dark] {
            --brand: #8b8bff;
            --brand-soft: #25255c;
            --bg: #0d0d21;
            --surface: #171739;
            --surface-2: #202048;
            --ink: #efefff;
            --muted: #a4a4cb;
            --line: rgba(255, 255, 255, .11);
            --dot: rgba(255, 255, 255, .06);
            --shadow: 0 1px 0 rgba(255, 255, 255, .03), 0 22px 32px -26px rgba(0, 0, 0, .9);
            --bs-link-color: #9a9aff;
            --bs-link-hover-color: #b9b9ff;
        }

        body {
            font-family: var(--bs-body-font-family);
            background-color: var(--bg);
            background-image: radial-gradient(var(--dot) 1.1px, transparent 1.5px);
            background-size: 24px 24px;
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4, h5 {
            font-family: var(--display);
            letter-spacing: -.02em;
            font-weight: 700;
        }

        a { text-decoration: none; }

        :focus-visible {
            outline: 3px solid var(--sun);
            outline-offset: 2px;
        }

        #sk-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0;
            background: var(--sun);
            z-index: 3000;
            opacity: 0;
        }

        #sk-bar.run {
            opacity: 1;
            width: 86%;
            transition: width 8s cubic-bezier(.1, .7, .2, 1);
        }

        .sk-nav {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: color-mix(in srgb, var(--bg) 84%, transparent);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line);
        }

        .sk-nav-inner {
            max-width: 1180px;
            margin: 0 auto;
            padding: .7rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .sk-brand {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-family: var(--display);
            font-weight: 800;
            font-size: 1.35rem;
            color: var(--ink);
            letter-spacing: -.03em;
        }

        .sk-brand:hover { color: var(--ink); }

        .sk-brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: var(--btn);
            color: var(--sun);
            display: grid;
            place-items: center;
            transform: rotate(-8deg);
            transition: transform .45s var(--ease);
        }

        .sk-brand:hover .sk-brand-mark { transform: rotate(8deg) scale(1.1); }

        .sk-menu {
            display: flex;
            gap: .25rem;
            flex-wrap: wrap;
        }

        .sk-link {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .45rem .9rem;
            border-radius: 999px;
            color: var(--muted);
            font-weight: 700;
            font-size: .93rem;
            transition: background-color .2s, color .2s, transform .2s var(--ease);
        }

        .sk-link:hover {
            background: var(--surface-2);
            color: var(--ink);
            transform: translateY(-1px);
        }

        .sk-link.active {
            background: var(--ink);
            color: var(--bg);
        }

        .sk-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .sk-user {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .25rem .8rem .25rem .25rem;
            border-radius: 999px;
            background: var(--surface);
            border: 1px solid var(--line);
        }

        .sk-user small {
            display: block;
            color: var(--muted);
            line-height: 1;
            font-size: .72rem;
        }

        .sk-user strong {
            display: block;
            line-height: 1.15;
            font-size: .88rem;
            max-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            background: var(--sun);
            color: #12122b;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-family: var(--display);
            flex-shrink: 0;
        }

        .icon-btn {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--ink);
            display: grid;
            place-items: center;
            transition: transform .3s var(--ease), background-color .2s;
        }

        .icon-btn:hover { transform: rotate(18deg) scale(1.06); background: var(--surface-2); }

        .sk-main {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 2rem 1.25rem 4rem;
            flex: 1;
            min-width: 0;
        }

        .sk-footer {
            text-align: center;
            color: var(--muted);
            font-size: .85rem;
            padding: 1.5rem 1rem 2rem;
        }

        @keyframes enter {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: none; }
        }

        .enter {
            opacity: 0;
            animation: enter .65s var(--ease) forwards;
            animation-delay: calc(var(--i, 0) * 90ms);
        }

        @keyframes drift {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-22px, 18px) rotate(8deg); }
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        @keyframes shimmer {
            0% { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }

        @keyframes fill {
            from { width: 0; }
            to { width: var(--w, 0%); }
        }

        @keyframes bob {
            0%, 100% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-12px) rotate(-1deg); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-7px); }
            40% { transform: translateX(6px); }
            60% { transform: translateX(-4px); }
            80% { transform: translateX(3px); }
        }

        @keyframes toastIn {
            from { opacity: 0; transform: translateX(40px) scale(.96); }
            to { opacity: 1; transform: none; }
        }

        @keyframes toastOut {
            to { opacity: 0; transform: translateX(40px) scale(.96); }
        }

        @keyframes timer {
            from { transform: scaleX(1); }
            to { transform: scaleX(0); }
        }

        @keyframes ripple {
            to { transform: scale(2.6); opacity: 0; }
        }

        .btn {
            position: relative;
            overflow: hidden;
            font-weight: 700;
            border-radius: 12px;
            padding: .6rem 1.15rem;
            transition: transform .18s var(--ease), box-shadow .2s, background-color .2s, color .2s;
        }

        .btn-sm { padding: .4rem .8rem; border-radius: 10px; font-size: .85rem; }

        .btn-primary {
            --bs-btn-bg: var(--btn);
            --bs-btn-border-color: var(--btn-d);
            --bs-btn-hover-bg: var(--btn);
            --bs-btn-hover-border-color: var(--btn-d);
            --bs-btn-active-bg: var(--btn-d);
            --bs-btn-active-border-color: var(--btn-d);
            --bs-btn-color: #fff;
            --bs-btn-hover-color: #fff;
            --bs-btn-active-color: #fff;
            --bs-btn-focus-shadow-rgb: 59, 59, 245;
            box-shadow: 0 4px 0 var(--btn-d);
        }

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 0 var(--btn-d); }
        .btn-primary:active { transform: translateY(3px); box-shadow: 0 1px 0 var(--btn-d); }

        .btn-sun {
            background: var(--sun);
            border: 1px solid #d9a21a;
            color: #12122b;
            box-shadow: 0 4px 0 #c99400;
        }

        .btn-sun:hover { background: #ffd05c; color: #12122b; transform: translateY(-2px); box-shadow: 0 6px 0 #c99400; }
        .btn-sun:active { transform: translateY(3px); box-shadow: 0 1px 0 #c99400; }

        .btn-ghost {
            background: transparent;
            border: 1.5px solid var(--line);
            color: var(--ink);
        }

        .btn-ghost:hover { background: var(--surface-2); color: var(--ink); transform: translateY(-1px); }

        .btn-soft {
            --tone: #3b3bf5;
            --tint: rgba(59, 59, 245, .12);
            border: 0;
            background: var(--tint);
            color: var(--tone);
        }

        .btn-soft:hover { background: var(--tone); color: #fff; transform: translateY(-2px); }
        .btn-soft.s-warn { --tone: #b07a00; --tint: rgba(255, 200, 61, .26); }
        .btn-soft.s-warn:hover { background: #e6a900; color: #12122b; }
        .btn-soft.s-danger { --tone: #e0345a; --tint: rgba(255, 90, 122, .16); }
        .btn-soft.s-success { --tone: #0c8f69; --tint: rgba(18, 184, 134, .16); }

        [data-bs-theme=dark] .btn-soft { --tone: #9a9aff; }
        [data-bs-theme=dark] .btn-soft.s-warn { --tone: #ffd25e; }
        [data-bs-theme=dark] .btn-soft.s-danger { --tone: #ff8aa1; }
        [data-bs-theme=dark] .btn-soft.s-success { --tone: #4fd6aa; }

        .btn-icon {
            width: 34px;
            height: 34px;
            padding: 0;
            display: inline-grid;
            place-items: center;
            border-radius: 10px;
        }

        .btn.is-loading { pointer-events: none; opacity: .85; }

        .btn.is-loading::after {
            content: "";
            display: inline-block;
            width: 14px;
            height: 14px;
            margin-left: .55rem;
            border: 2px solid currentColor;
            border-right-color: transparent;
            border-radius: 50%;
            vertical-align: -2px;
            animation: spin .7s linear infinite;
        }

        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .5);
            transform: scale(0);
            animation: ripple .65s linear;
            pointer-events: none;
        }

        .card {
            --bs-card-bg: var(--surface);
            --bs-card-border-color: var(--line);
            --bs-card-border-radius: 20px;
            --bs-card-inner-border-radius: 19px;
            box-shadow: var(--shadow);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--line);
            font-family: var(--display);
            font-weight: 700;
            font-size: 1.05rem;
            padding: 1rem 1.25rem;
        }

        .form-control, .form-select {
            border: 1.5px solid var(--line);
            background-color: var(--surface);
            color: var(--ink);
            border-radius: 12px;
            padding: .72rem .95rem;
            transition: border-color .2s, box-shadow .2s, transform .2s var(--ease);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--brand);
            background-color: var(--surface);
            color: var(--ink);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--brand) 22%, transparent);
        }

        .form-control::placeholder { color: var(--muted); opacity: .7; }
        .form-label { font-weight: 700; font-size: .9rem; margin-bottom: .4rem; }

        .field-wrap { position: relative; }

        .field-wrap > .field-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            pointer-events: none;
            transition: color .2s;
        }

        .field-wrap .form-control.has-icon { padding-left: 2.6rem; }
        .field-wrap:focus-within > .field-icon { color: var(--brand); }

        .pass-toggle {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--muted);
            width: 34px;
            height: 34px;
            border-radius: 10px;
        }

        .pass-toggle:hover { background: var(--surface-2); color: var(--ink); }

        .field-wrap .form-control.is-invalid,
        .field-wrap .form-control.is-invalid:focus { background-image: none; }

        .invalid-feedback { font-weight: 600; }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--ink);
            --bs-table-border-color: var(--line);
            margin-bottom: 0;
        }

        .table thead th {
            font-size: .8rem;
            font-weight: 700;
            color: var(--muted);
            background: var(--surface-2);
            border-bottom: 1px solid var(--line);
            padding: .85rem 1rem;
            white-space: nowrap;
        }

        .table thead th:first-child { border-top-left-radius: 14px; }
        .table thead th:last-child { border-top-right-radius: 14px; }
        .table tbody td { padding: .95rem 1rem; vertical-align: middle; }

        .table tbody tr { transition: background-color .2s; }
        .table-hover > tbody > tr:hover > * { --bs-table-bg-state: color-mix(in srgb, var(--brand) 7%, transparent); }

        .table-card { padding: .5rem; overflow-x: auto; }

        .pagination {
            --bs-pagination-color: var(--brand);
            --bs-pagination-bg: var(--surface);
            --bs-pagination-border-color: var(--line);
            --bs-pagination-hover-bg: var(--surface-2);
            --bs-pagination-hover-color: var(--brand);
            --bs-pagination-active-bg: var(--btn);
            --bs-pagination-active-border-color: var(--btn);
            --bs-pagination-border-radius: 12px;
            gap: .3rem;
            flex-wrap: wrap;
        }

        .page-link { border-radius: 12px !important; font-weight: 700; }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .22rem .7rem;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 700;
            white-space: nowrap;
            --c: #666685;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 14%, transparent);
        }

        .pill-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--c);
        }

        [data-bs-theme=dark] .pill { --c: #a4a4cb; }
        .pill-success { --c: #0c8f69; }
        .pill-warning { --c: #a87400; }
        .pill-danger { --c: #e0345a; }
        .pill-info { --c: #3b3bf5; }

        [data-bs-theme=dark] .pill-success { --c: #4fd6aa; }
        [data-bs-theme=dark] .pill-warning { --c: #ffd25e; }
        [data-bs-theme=dark] .pill-danger { --c: #ff8aa1; }
        [data-bs-theme=dark] .pill-info { --c: #9a9aff; }

        .pill-warning .pill-dot { animation: pulse 1.6s ease-in-out infinite; }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 color-mix(in srgb, var(--c) 55%, transparent); }
            50% { box-shadow: 0 0 0 6px transparent; }
        }

        .cat-chip {
            --h: 250;
            display: inline-block;
            padding: .2rem .7rem;
            border-radius: 8px;
            font-size: .78rem;
            font-weight: 700;
            background: hsl(var(--h) 90% 93%);
            color: hsl(var(--h) 65% 28%);
        }

        [data-bs-theme=dark] .cat-chip {
            background: hsl(var(--h) 45% 24%);
            color: hsl(var(--h) 95% 84%);
        }

        .meter {
            height: 8px;
            border-radius: 99px;
            background: var(--surface-2);
            overflow: hidden;
        }

        .meter > span {
            display: block;
            height: 100%;
            width: 0;
            border-radius: inherit;
            background: var(--btn);
            animation: fill 1.1s var(--ease) .25s forwards;
        }

        .meter.warn > span { background: var(--sun); }
        .meter.full > span { background: var(--coral); }

        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .page-head h1 {
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 800;
            margin: 0;
        }

        .page-head p { margin: .25rem 0 0; color: var(--muted); }
        .page-actions { display: flex; gap: .6rem; flex-wrap: wrap; }

        .toolbar {
            display: flex;
            gap: .6rem;
            flex-wrap: wrap;
            margin-bottom: 1.25rem;
        }

        .toolbar .field-wrap { flex: 1 1 260px; }
        .toolbar select { flex: 0 1 200px; }

        .empty {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--muted);
        }

        .empty-mark {
            width: 76px;
            height: 76px;
            margin: 0 auto 1rem;
            border-radius: 50%;
            border: 2px dashed var(--line);
            display: grid;
            place-items: center;
            font-size: 1.8rem;
            color: var(--brand);
            animation: bob 4s ease-in-out infinite;
        }

        .empty h3 { font-size: 1.1rem; color: var(--ink); margin-bottom: .3rem; }
        .empty p { margin: 0 auto; max-width: 38ch; }

        .skel {
            display: block;
            height: 14px;
            border-radius: 8px;
            background: linear-gradient(90deg, var(--surface-2) 30%, var(--line) 50%, var(--surface-2) 70%);
            background-size: 300% 100%;
            animation: shimmer 1.5s linear infinite;
        }

        .toast-stack {
            position: fixed;
            top: 76px;
            right: 18px;
            z-index: 2000;
            display: grid;
            gap: 10px;
            width: min(390px, calc(100vw - 36px));
        }

        .sk-toast {
            position: relative;
            overflow: hidden;
            display: flex;
            gap: .75rem;
            align-items: flex-start;
            background: var(--surface);
            color: var(--ink);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: .9rem 1rem 1rem;
            box-shadow: 0 24px 40px -22px rgba(18, 18, 43, .55);
            animation: toastIn .55s var(--ease) both;
            --c: var(--mint);
        }

        .sk-toast.err { --c: var(--coral); }
        .sk-toast.hide { animation: toastOut .4s var(--ease) forwards; }
        .sk-toast > i { color: var(--c); font-size: 1.25rem; line-height: 1.2; }
        .sk-toast > div { flex: 1; font-weight: 600; line-height: 1.4; }

        .sk-toast::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            height: 3px;
            width: 100%;
            background: var(--c);
            transform-origin: left;
            animation: timer 5.2s linear forwards;
        }

        .toast-close {
            border: 0;
            background: transparent;
            color: var(--muted);
            font-size: 1.3rem;
            line-height: 1;
            padding: 0 .2rem;
        }

        .sk-errors {
            display: flex;
            gap: .8rem;
            padding: 1rem 1.2rem;
            border-radius: 16px;
            margin-bottom: 1.25rem;
            background: color-mix(in srgb, var(--coral) 12%, var(--surface));
            border: 1.5px solid color-mix(in srgb, var(--coral) 55%, transparent);
            animation: shake .5s ease;
        }

        .sk-errors > i { color: var(--coral); font-size: 1.3rem; }
        .sk-errors ul { margin: 0; padding-left: 1.1rem; font-weight: 600; }

        .poster {
            position: relative;
            overflow: hidden;
            isolation: isolate;
            border-radius: 28px;
            background: var(--btn);
            color: #fff;
            padding: clamp(1.6rem, 4vw, 2.8rem);
            margin-bottom: 1.5rem;
        }

        .poster h1 {
            font-size: clamp(2rem, 4.6vw, 3.4rem);
            line-height: 1.02;
            font-weight: 800;
            max-width: 15ch;
            margin: 1rem 0 .8rem;
        }

        .poster p { color: rgba(255, 255, 255, .82); max-width: 48ch; margin-bottom: 1.4rem; }

        .poster .shape { position: absolute; z-index: -1; border-radius: 50%; }
        .poster .s1 { width: 280px; height: 280px; background: var(--sun); right: -70px; top: -90px; animation: drift 15s ease-in-out infinite; }
        .poster .s2 { width: 160px; height: 160px; background: var(--coral); right: 190px; bottom: -80px; animation: drift 11s ease-in-out infinite reverse; }
        .poster .s3 { width: 210px; height: 210px; border: 24px solid rgba(255, 255, 255, .16); right: 38%; top: -130px; animation: drift 19s ease-in-out infinite; }

        .sticker {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: var(--sun);
            color: #12122b;
            font-weight: 800;
            padding: .3rem .8rem;
            border-radius: 10px;
            transform: rotate(-3deg);
            box-shadow: 0 3px 0 #c99400;
        }

        .stat {
            position: relative;
            padding: 1.2rem 1.25rem;
            height: 100%;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 1.2rem;
            margin-bottom: 1rem;
            background: var(--c);
            color: #12122b;
            transition: transform .4s var(--ease);
        }

        .stat:hover .stat-icon { transform: rotate(-10deg) scale(1.1); }
        .stat-num { font-family: var(--display); font-size: 2.4rem; font-weight: 800; line-height: 1; letter-spacing: -.03em; }
        .stat-label { color: var(--muted); font-weight: 600; margin-top: .35rem; }

        .ticket-wrap { filter: drop-shadow(0 16px 14px rgba(18, 18, 43, .13)); }
        [data-bs-theme=dark] .ticket-wrap { filter: drop-shadow(0 16px 14px rgba(0, 0, 0, .45)); }

        .ticket-v {
            --h: 250;
            --tear: 128px;
            background: var(--surface);
            border-radius: 22px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            -webkit-mask: radial-gradient(circle 12px at 0 var(--tear), #0000 97%, #000) left / 51% 100% no-repeat, radial-gradient(circle 12px at 100% var(--tear), #0000 97%, #000) right / 51% 100% no-repeat;
            mask: radial-gradient(circle 12px at 0 var(--tear), #0000 97%, #000) left / 51% 100% no-repeat, radial-gradient(circle 12px at 100% var(--tear), #0000 97%, #000) right / 51% 100% no-repeat;
        }

        .tv-wrap { transition: transform .35s var(--ease); height: 100%; }
        .tv-wrap:hover { transform: translateY(-6px) rotate(-.6deg); }

        .tv-cover {
            height: var(--tear);
            padding: 1rem 1.2rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            background-color: hsl(var(--h) 78% 56%);
            background-image: radial-gradient(circle at 88% 22%, rgba(255, 255, 255, .28) 0 34px, transparent 35px), radial-gradient(circle at 70% 110%, rgba(0, 0, 0, .14) 0 64px, transparent 65px);
        }

        .tv-date {
            background: #fff;
            color: #12122b;
            border-radius: 14px;
            padding: .4rem .8rem;
            text-align: center;
            line-height: 1;
            box-shadow: 0 4px 0 rgba(0, 0, 0, .18);
        }

        .tv-date strong { display: block; font-family: var(--display); font-size: 1.75rem; font-weight: 800; }
        .tv-date span { font-size: .78rem; font-weight: 700; color: #666685; }
        .tv-cover .cat-chip { background: #fff; color: #12122b; }

        .tv-body {
            border-top: 2px dashed var(--line);
            padding: 1.15rem 1.25rem 1.25rem;
            display: flex;
            flex-direction: column;
            gap: .5rem;
            flex: 1;
        }

        .tv-title { font-size: 1.15rem; font-weight: 700; margin: 0; line-height: 1.25; }
        .tv-meta { margin: 0; color: var(--muted); font-size: .88rem; display: flex; gap: .45rem; align-items: center; }
        .tv-foot { margin-top: auto; padding-top: .8rem; display: flex; justify-content: space-between; align-items: center; gap: .5rem; flex-wrap: wrap; }
        .price { font-family: var(--display); font-weight: 800; font-size: 1.15rem; }

        .ticket-h {
            --h: 250;
            --stub: 210px;
            display: grid;
            grid-template-columns: var(--stub) 1fr;
            background: var(--surface);
            border-radius: 22px;
            -webkit-mask: radial-gradient(circle 12px at var(--stub) 0, #0000 97%, #000) top / 100% 51% no-repeat, radial-gradient(circle 12px at var(--stub) 100%, #0000 97%, #000) bottom / 100% 51% no-repeat;
            mask: radial-gradient(circle 12px at var(--stub) 0, #0000 97%, #000) top / 100% 51% no-repeat, radial-gradient(circle 12px at var(--stub) 100%, #0000 97%, #000) bottom / 100% 51% no-repeat;
        }

        .th-wrap { transition: transform .35s var(--ease); }
        .th-wrap:hover { transform: translateX(6px); }

        .th-stub {
            padding: 1.2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: .55rem;
            align-items: flex-start;
            color: #fff;
            background-color: hsl(var(--h) 78% 52%);
            background-image: radial-gradient(circle at 90% 8%, rgba(255, 255, 255, .24) 0 40px, transparent 41px);
            border-right: 2px dashed rgba(255, 255, 255, .55);
        }

        .th-stub small { opacity: .85; font-weight: 600; }
        .th-code { font-family: var(--display); font-size: 1.25rem; font-weight: 800; letter-spacing: .01em; word-break: break-all; line-height: 1.15; }
        .th-stub .pill { background: #fff; --c: #12122b; }
        .th-main { padding: 1.2rem 1.4rem; display: flex; flex-direction: column; gap: .5rem; min-width: 0; }
        .th-main h2 { font-size: 1.2rem; margin: 0; font-weight: 700; }
        .th-row { display: flex; flex-wrap: wrap; gap: .4rem 1.2rem; color: var(--muted); font-size: .9rem; }
        .th-row span { display: inline-flex; gap: .4rem; align-items: center; }
        .th-actions { display: flex; gap: .5rem; flex-wrap: wrap; align-items: center; margin-top: .3rem; }
        .th-actions form { display: inline-flex; gap: .4rem; align-items: center; }
        .th-actions input[type=file] { max-width: 230px; padding: .35rem .6rem; font-size: .85rem; }

        @media (max-width: 700px) {
            .ticket-h { grid-template-columns: 1fr; -webkit-mask: none; mask: none; border: 1px solid var(--line); }
            .th-stub { border-right: 0; border-bottom: 2px dashed rgba(255, 255, 255, .55); flex-direction: row; flex-wrap: wrap; align-items: center; justify-content: space-between; }
            .th-wrap:hover { transform: translateY(-4px); }
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: .9rem;
        }

        .info-tile {
            padding: 1rem 1.1rem;
            border-radius: 16px;
            background: var(--surface-2);
            display: flex;
            gap: .8rem;
            align-items: center;
        }

        .info-tile > i {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--surface);
            color: var(--brand);
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .info-tile small { display: block; color: var(--muted); font-weight: 600; font-size: .78rem; }
        .info-tile strong { font-weight: 700; }

        .cat-card { transition: transform .3s var(--ease), box-shadow .3s; height: 100%; }
        .cat-card:hover { transform: translateY(-5px); }

        .cat-badge {
            --h: 250;
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 1.3rem;
            color: #fff;
            background: hsl(var(--h) 75% 55%);
            transform: rotate(-6deg);
            transition: transform .35s var(--ease);
        }

        .cat-card:hover .cat-badge { transform: rotate(6deg) scale(1.08); }

        .auth {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            min-height: 100vh;
            width: 100%;
        }

        .auth-art {
            position: relative;
            overflow: hidden;
            isolation: isolate;
            background: var(--btn);
            color: #fff;
            padding: clamp(2rem, 5vw, 4rem);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .auth-art .shape { position: absolute; z-index: -1; border-radius: 50%; }
        .auth-art .s1 { width: 360px; height: 360px; background: var(--sun); right: -120px; top: -100px; animation: drift 16s ease-in-out infinite; }
        .auth-art .s2 { width: 220px; height: 220px; background: var(--coral); left: -70px; bottom: 90px; animation: drift 12s ease-in-out infinite reverse; }
        .auth-art .s3 { width: 260px; height: 260px; border: 28px solid rgba(255, 255, 255, .15); right: 12%; bottom: -120px; animation: drift 20s ease-in-out infinite; }

        .auth-art h1 {
            font-size: clamp(2.2rem, 4.6vw, 3.8rem);
            line-height: 1;
            font-weight: 800;
            max-width: 12ch;
            margin: 2rem 0 1rem;
        }

        .auth-art p { color: rgba(255, 255, 255, .82); max-width: 40ch; font-size: 1.05rem; }

        .demo-ticket {
            width: min(340px, 100%);
            animation: bob 6s ease-in-out infinite;
        }

        .demo-ticket .ticket-v { --tear: 92px; --h: 335; }
        .demo-ticket .tv-cover { padding: .8rem 1rem; }
        .demo-ticket .tv-body { color: var(--ink); }

        .auth-form {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
        }

        .auth-card { width: 100%; max-width: 440px; }
        .auth-card h2 { font-size: 2rem; font-weight: 800; margin-bottom: .3rem; }
        .auth-card > p { color: var(--muted); margin-bottom: 1.6rem; }
        .auth-top { position: absolute; top: 1rem; right: 1rem; }

        @media (max-width: 900px) {
            .auth { grid-template-columns: 1fr; }
            .auth-art { padding: 1.6rem; min-height: 0; }
            .auth-art h1 { margin: 1rem 0 .5rem; font-size: 2rem; }
            .auth-art p, .demo-ticket { display: none; }
        }

        .modal-content {
            background: var(--surface);
            color: var(--ink);
            border: 1px solid var(--line);
            border-radius: 24px;
            box-shadow: 0 40px 70px -30px rgba(18, 18, 43, .7);
        }

        .confirm-mark {
            width: 62px;
            height: 62px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            margin: 0 auto 1rem;
            font-size: 1.7rem;
            background: color-mix(in srgb, var(--coral) 18%, transparent);
            color: var(--coral);
            transform: rotate(-6deg);
        }

        .modal.fade .modal-dialog { transform: translateY(24px) scale(.96); transition: transform .35s var(--ease); }
        .modal.show .modal-dialog { transform: none; }

        .detail-text { color: var(--muted); line-height: 1.7; max-width: 70ch; }


        .sk-bottom { display: none; }

        @keyframes pop {
            0% { transform: scale(.55); }
            60% { transform: scale(1.35); }
            100% { transform: scale(1); }
        }

        @keyframes swing {
            0%, 100% { transform: rotate(-8deg); }
            50% { transform: rotate(8deg); }
        }

        @keyframes twinkle {
            0%, 100% { opacity: .35; transform: scale(.8) rotate(0deg); }
            50% { opacity: 1; transform: scale(1.2) rotate(18deg); }
        }

        @keyframes marquee {
            to { transform: translateX(-50%); }
        }

        @keyframes wiggle {
            0%, 100% { transform: rotate(-3deg); }
            50% { transform: rotate(3deg) scale(1.06); }
        }

        .poster {
            padding-top: clamp(3.6rem, 7vw, 4.6rem);
        }

        .poster > .sticker,
        .poster > h1,
        .poster > p,
        .poster > div {
            position: relative;
            z-index: 1;
        }

        .sticker { animation: wiggle 3.2s ease-in-out infinite; }

        .bunting {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 52px;
            display: flex;
            justify-content: space-around;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .bunting::before {
            content: "";
            position: absolute;
            top: 7px;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(255, 255, 255, .6);
        }

        .bunting span {
            width: 30px;
            height: 38px;
            margin-top: 8px;
            clip-path: polygon(0 0, 100% 0, 50% 100%);
            transform-origin: 50% 0;
            animation: swing 3.2s ease-in-out infinite;
            animation-delay: calc(var(--i) * -.45s);
            background: var(--sun);
        }

        .bunting span:nth-child(4n+2) { background: var(--coral); }
        .bunting span:nth-child(4n+3) { background: #ffffff; }
        .bunting span:nth-child(4n) { background: #35c7ff; }

        .spark {
            position: absolute;
            z-index: 0;
            color: var(--sun);
            pointer-events: none;
            animation: twinkle 2.6s ease-in-out infinite;
        }

        .spark.sp1 { right: 22%; top: 38%; font-size: 1.6rem; }
        .spark.sp2 { right: 9%; bottom: 14%; font-size: 1.2rem; color: #fff; animation-delay: -.9s; }
        .spark.sp3 { right: 36%; bottom: 12%; font-size: 1.5rem; color: var(--coral); animation-delay: -1.6s; }

        .ribbon-wrap {
            overflow: hidden;
            padding: .9rem 0;
            margin: .6rem 0 1.4rem;
        }

        .ribbon {
            background: var(--sun);
            color: #12122b;
            transform: rotate(-1.3deg);
            margin: 0 -2rem;
            padding: .7rem 0;
            border-top: 2px solid #12122b;
            border-bottom: 2px solid #12122b;
            font-family: var(--display);
            font-weight: 800;
            font-size: 1.15rem;
            overflow: hidden;
            white-space: nowrap;
        }

        .ribbon-track {
            display: flex;
            width: max-content;
            animation: marquee 28s linear infinite;
        }

        .ribbon:hover .ribbon-track { animation-play-state: paused; }
        .ribbon-track span, .ribbon-track i { margin-right: 1.4rem; }
        .ribbon-track i { color: var(--coral); font-size: .9rem; }

        .stat { overflow: hidden; }

        .stat::after {
            content: "";
            position: absolute;
            right: -26px;
            top: -26px;
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: var(--c);
            opacity: .28;
            transition: transform .5s var(--ease);
        }

        .stat:hover::after { transform: scale(1.4); }

        .th-code-wrap { display: flex; flex-direction: column; gap: .2rem; min-width: 0; }

        .table-stack tbody td.cell-block { min-width: 170px; }

        .info-grid { grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); }

        @media (max-width: 880px) {
            .sk-menu { display: none; }
            .sk-nav-inner { padding: .6rem 1rem; flex-wrap: nowrap; }
            .sk-right { gap: .45rem; }
            .sk-main { padding: 1.25rem .9rem 2rem; }
            .sk-footer { display: none; }

            body.has-bottom { padding-bottom: calc(92px + env(safe-area-inset-bottom)); }

            .sk-bottom {
                display: flex;
                gap: .2rem;
                position: fixed;
                left: 12px;
                right: 12px;
                bottom: calc(10px + env(safe-area-inset-bottom));
                z-index: 1040;
                padding: .4rem;
                border-radius: 24px;
                background: color-mix(in srgb, var(--surface) 90%, transparent);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid var(--line);
                box-shadow: 0 22px 40px -16px rgba(18, 18, 43, .6);
            }

            .sk-bottom a {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: .15rem;
                padding: .5rem .2rem;
                border-radius: 18px;
                color: var(--muted);
                font-size: .68rem;
                font-weight: 700;
                transition: background-color .25s, color .25s;
            }

            .sk-bottom a i { font-size: 1.3rem; line-height: 1; }
            .sk-bottom a.active { background: var(--ink); color: var(--bg); }
            .sk-bottom a.active i { color: var(--sun); animation: pop .5s var(--ease); }

            .toast-stack { top: 64px; right: 12px; left: 12px; width: auto; }

            .page-actions { width: 100%; }
            .page-actions .btn { flex: 1; text-align: center; }

            .toolbar > * { flex: 1 1 100% !important; }
            .toolbar select { flex-basis: 100%; }

            .poster { border-radius: 24px; padding: 3.6rem 1.3rem 1.6rem; }
            .poster h1 { font-size: 2.1rem; }
            .poster .s1 { width: 190px; height: 190px; right: -70px; top: -70px; }
            .poster .s2 { width: 110px; height: 110px; right: 60px; bottom: -60px; }
            .poster .s3 { display: none; }
            .spark { display: none; }
            .bunting span:nth-child(n+11) { display: none; }

            .stat { padding: 1rem; }
            .stat-num { font-size: 2rem; }

            .ribbon { margin: 0 -1rem; font-size: 1rem; }

            .btn-icon { width: 40px; height: 40px; }

            .th-actions form { flex-wrap: wrap; width: 100%; }
            .th-actions input[type=file] { flex: 1 1 100%; max-width: none; }
            .th-actions .btn { flex: 1; }

            .card:has(.table-stack) { background: transparent; border: 0; box-shadow: none; }
            .card:has(.table-stack) > .card-header { padding: .2rem .2rem .8rem; }
            .card:has(.table-stack) .table-card { padding: 0; overflow: visible; }

            .table-stack, .table-stack tbody, .table-stack tr, .table-stack td { display: block; width: 100%; }
            .table-stack thead { display: none; }

            .table-stack tbody tr {
                background: var(--surface);
                border: 1px solid var(--line);
                border-radius: 20px;
                padding: .45rem 1rem;
                margin-bottom: .8rem;
                box-shadow: var(--shadow);
            }

            .table-stack > tbody > tr > * { box-shadow: none; background: transparent; }

            .table-stack tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                padding: .6rem 0;
                border: 0;
                border-bottom: 1px dashed var(--line);
                text-align: right;
            }

            .table-stack tbody td:last-child { border-bottom: 0; }

            .table-stack tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                color: var(--muted);
                font-size: .8rem;
                text-align: left;
                flex-shrink: 0;
            }

            .table-stack tbody td:first-child { display: block; text-align: left; padding-top: .8rem; }
            .table-stack tbody td:first-child::before { display: none; }
            .table-stack tbody td.cell-block { display: block; text-align: left; min-width: 0; }
            .table-stack tbody td.cell-block::before { display: block; margin-bottom: .4rem; }
            .table-stack tbody td[colspan] { display: block; text-align: center; border: 0; }
            .table-stack tbody td[colspan]::before { display: none; }
            .table-stack tbody td.text-end { justify-content: flex-end; flex-wrap: wrap; }
            .table-stack tbody td.text-end::before { margin-right: auto; }
        }

        @media (max-width: 640px) {
            .sk-user { padding: .2rem; }
            .sk-user > span:last-child { display: none; }
            .logout-text { display: none; }
            .sk-brand { font-size: 1.2rem; }
            .auth-card h2 { font-size: 1.7rem; }
        }

        @media (max-width: 700px) {
            .ticket-h {
                --tear: 100px;
                grid-template-columns: 1fr;
                border: 0;
                -webkit-mask: radial-gradient(circle 12px at 0 var(--tear), #0000 97%, #000) left / 51% 100% no-repeat, radial-gradient(circle 12px at 100% var(--tear), #0000 97%, #000) right / 51% 100% no-repeat;
                mask: radial-gradient(circle 12px at 0 var(--tear), #0000 97%, #000) left / 51% 100% no-repeat, radial-gradient(circle 12px at 100% var(--tear), #0000 97%, #000) right / 51% 100% no-repeat;
            }

            .th-stub {
                height: var(--tear);
                flex-wrap: nowrap;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                gap: .6rem;
                border-right: 0;
                border-bottom: 2px dashed rgba(255, 255, 255, .6);
                padding: 1rem 1.2rem;
            }

            .th-code { font-size: 1.05rem; }
            .th-main { padding: 1.1rem 1.2rem 1.3rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
            .enter { opacity: 1; transform: none; }
            .meter > span { width: var(--w, 0%); }
        }
    </style>
    <noscript>
        <style>
            .enter { opacity: 1; animation: none; }
            .meter > span { width: var(--w, 0%); animation: none; }
        </style>
    </noscript>
</head>
<body class="{{ auth()->check() && ! $__env->hasSection('guest-page') ? 'has-bottom' : '' }}">
<div id="sk-bar"></div>

@if (! $__env->hasSection('guest-page'))
    <header class="sk-nav">
        <div class="sk-nav-inner">
            <a class="sk-brand" href="{{ route('dashboard') }}">
                <span class="sk-brand-mark"><i class="bi bi-ticket-perforated-fill"></i></span>
                SeminarKu
            </a>
            <nav class="sk-menu">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a class="sk-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a>
                        <a class="sk-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}" href="{{ route('admin.events.index') }}"><i class="bi bi-calendar-event-fill"></i>Event</a>
                        <a class="sk-link {{ request()->routeIs('admin.kategori-event.*') ? 'active' : '' }}" href="{{ route('admin.kategori-event.index') }}"><i class="bi bi-tags-fill"></i>Kategori</a>
                        <a class="sk-link {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}" href="{{ route('admin.pendaftaran.index') }}"><i class="bi bi-people-fill"></i>Pendaftaran</a>
                    @else
                        <a class="sk-link {{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}" href="{{ route('peserta.dashboard') }}"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a>
                        <a class="sk-link {{ request()->routeIs('peserta.events.*') ? 'active' : '' }}" href="{{ route('peserta.events.index') }}"><i class="bi bi-search"></i>Cari event</a>
                        <a class="sk-link {{ request()->routeIs('peserta.pendaftaran.*') ? 'active' : '' }}" href="{{ route('peserta.pendaftaran.index') }}"><i class="bi bi-ticket-perforated-fill"></i>Tiket saya</a>
                    @endif
                @endauth
            </nav>
            <div class="sk-right">
                <button type="button" class="icon-btn" id="theme-toggle" aria-label="Ganti tema"><i class="bi bi-moon-stars-fill"></i></button>
                @auth
                    <div class="sk-user">
                        <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span>
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ auth()->user()->isAdmin() ? 'Panitia' : 'Peserta' }}</small>
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm" data-no-load="1" aria-label="Keluar"><i class="bi bi-box-arrow-right me-1"></i><span class="logout-text">Keluar</span></button>
                    </form>
                @else
                    <a class="btn btn-ghost btn-sm" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </header>
    @auth
        <nav class="sk-bottom" aria-label="Navigasi utama">
            @if (auth()->user()->isAdmin())
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2-fill"></i>Beranda</a>
                <a class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}" href="{{ route('admin.events.index') }}"><i class="bi bi-calendar-event-fill"></i>Event</a>
                <a class="{{ request()->routeIs('admin.kategori-event.*') ? 'active' : '' }}" href="{{ route('admin.kategori-event.index') }}"><i class="bi bi-tags-fill"></i>Kategori</a>
                <a class="{{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}" href="{{ route('admin.pendaftaran.index') }}"><i class="bi bi-people-fill"></i>Peserta</a>
            @else
                <a class="{{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}" href="{{ route('peserta.dashboard') }}"><i class="bi bi-grid-1x2-fill"></i>Beranda</a>
                <a class="{{ request()->routeIs('peserta.events.*') ? 'active' : '' }}" href="{{ route('peserta.events.index') }}"><i class="bi bi-search"></i>Cari</a>
                <a class="{{ request()->routeIs('peserta.pendaftaran.*') ? 'active' : '' }}" href="{{ route('peserta.pendaftaran.index') }}"><i class="bi bi-ticket-perforated-fill"></i>Tiket</a>
            @endif
        </nav>
    @endauth
@endif

<main class="@yield('main-class', 'sk-main')">
    @include('partials.alert')
    @yield('content')
</main>

@if (! $__env->hasSection('guest-page'))
    <footer class="sk-footer">SeminarKu. Kelola event dan tiket seminar dalam satu tempat.</footer>
@endif

<div class="modal fade" id="confirm-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="confirm-mark"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <h3 class="h5 mb-2" data-confirm-title>Konfirmasi tindakan</h3>
                <p class="text-secondary mb-4" data-confirm-text></p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="confirm-yes">Ya, lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        var root = document.documentElement;
        var themeBtn = document.getElementById('theme-toggle');
        var bar = document.getElementById('sk-bar');

        function paint(theme) {
            root.setAttribute('data-bs-theme', theme);
            if (themeBtn) {
                themeBtn.querySelector('i').className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
            }
        }

        paint(root.getAttribute('data-bs-theme'));

        if (themeBtn) {
            themeBtn.addEventListener('click', function () {
                var next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                try { localStorage.setItem('sk-theme', next); } catch (e) {}
                paint(next);
            });
        }

        document.querySelectorAll('.sk-toast').forEach(function (toast) {
            var close = function () {
                toast.classList.add('hide');
                setTimeout(function () { toast.remove(); }, 420);
            };
            var timer = setTimeout(close, 5200);
            var btn = toast.querySelector('.toast-close');
            if (btn) {
                btn.addEventListener('click', function () {
                    clearTimeout(timer);
                    close();
                });
            }
        });

        function confetti() {
            var canvas = document.createElement('canvas');
            canvas.style.cssText = 'position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:4000';
            document.body.appendChild(canvas);
            var ctx = canvas.getContext('2d');
            var w = canvas.width = window.innerWidth;
            var h = canvas.height = window.innerHeight;
            var colors = ['#ffc83d', '#ff5a7a', '#3b3bf5', '#12b886', '#35c7ff', '#ffffff'];
            var parts = [];
            for (var i = 0; i < 150; i++) {
                parts.push({
                    x: w / 2 + (Math.random() - .5) * w * .3,
                    y: h * .38,
                    vx: (Math.random() - .5) * 15,
                    vy: Math.random() * -15 - 4,
                    s: Math.random() * 8 + 5,
                    r: Math.random() * 6,
                    vr: (Math.random() - .5) * .45,
                    c: colors[Math.floor(Math.random() * colors.length)],
                    bar: Math.random() < .55
                });
            }
            var start = performance.now();
            function frame(now) {
                ctx.clearRect(0, 0, w, h);
                var alive = false;
                parts.forEach(function (p) {
                    p.vy += .36;
                    p.vx *= .99;
                    p.x += p.vx;
                    p.y += p.vy;
                    p.r += p.vr;
                    if (p.y < h + 30) { alive = true; }
                    ctx.save();
                    ctx.translate(p.x, p.y);
                    ctx.rotate(p.r);
                    ctx.fillStyle = p.c;
                    if (p.bar) {
                        ctx.fillRect(-p.s / 2, -p.s / 4, p.s, p.s / 2);
                    } else {
                        ctx.beginPath();
                        ctx.arc(0, 0, p.s / 2.5, 0, 7);
                        ctx.fill();
                    }
                    ctx.restore();
                });
                if (alive && now - start < 5200) {
                    requestAnimationFrame(frame);
                } else {
                    canvas.remove();
                }
            }
            requestAnimationFrame(frame);
        }

        window.confetti = confetti;

        if (document.querySelector('.sk-toast[data-confetti]') && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            setTimeout(confetti, 380);
        }

        document.addEventListener('click', function (e) {
            var pass = e.target.closest('.pass-toggle');
            if (pass) {
                var input = pass.parentElement.querySelector('input');
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                pass.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
                return;
            }

            var btn = e.target.closest('.btn');
            if (btn && !btn.classList.contains('is-loading')) {
                var rect = btn.getBoundingClientRect();
                var size = Math.max(rect.width, rect.height);
                var dot = document.createElement('span');
                dot.className = 'ripple';
                dot.style.width = dot.style.height = size + 'px';
                dot.style.left = (e.clientX - rect.left - size / 2) + 'px';
                dot.style.top = (e.clientY - rect.top - size / 2) + 'px';
                btn.appendChild(dot);
                setTimeout(function () { dot.remove(); }, 700);
            }

            var link = e.target.closest('a[href]');
            if (link && bar && !link.target && !link.hasAttribute('download') && !link.hasAttribute('data-no-bar')
                && link.origin === location.origin && link.getAttribute('href').charAt(0) !== '#'
                && !e.ctrlKey && !e.metaKey && !e.shiftKey) {
                bar.classList.add('run');
            }
        });

        var modalEl = document.getElementById('confirm-modal');
        var modal = modalEl ? new bootstrap.Modal(modalEl) : null;
        var pending = null;

        document.addEventListener('submit', function (e) {
            var form = e.target;
            var message = form.getAttribute('data-confirm');

            if (message && modal) {
                e.preventDefault();
                pending = form;
                modalEl.querySelector('[data-confirm-text]').textContent = message;
                modalEl.querySelector('[data-confirm-title]').textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi tindakan';
                modal.show();
                return;
            }

            var submit = form.querySelector('button[type=submit]:not([data-no-load])');
            if (submit) {
                submit.classList.add('is-loading');
            }
            if (bar) {
                bar.classList.add('run');
            }
        });

        var yes = document.getElementById('confirm-yes');
        if (yes) {
            yes.addEventListener('click', function () {
                if (pending) {
                    var form = pending;
                    pending = null;
                    modal.hide();
                    var submit = form.querySelector('button[type=submit]');
                    if (submit) { submit.classList.add('is-loading'); }
                    if (bar) { bar.classList.add('run'); }
                    form.submit();
                }
            });
        }

        window.addEventListener('pageshow', function () {
            if (bar) { bar.classList.remove('run'); }
            document.querySelectorAll('.is-loading').forEach(function (b) { b.classList.remove('is-loading'); });
        });
    })();
</script>
@stack('scripts')
</body>
</html>
