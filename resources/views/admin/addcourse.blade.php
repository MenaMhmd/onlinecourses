<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Add Course — Online Courses Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>

        *,

        *::before,

        *::after {

            box-sizing: border-box;

            margin: 0;

            padding: 0

        }



        :root {

            --primary: #e0a030;

            --primary-dark: #c09020;

            --primary-light: rgba(224, 160, 48, .10);

            --primary-glow: rgba(224, 160, 48, .22);

            --gold: #b8922a;

            --gold-light: rgba(184, 146, 42, .10);

            --bg: #f4f6f8;

            --surface: #ffffff;

            --surface2: #f0f3f6;

            --surface3: #e8ecf0;

            --text: #1a2733;

            --muted: #6a8099;

            --border: rgba(14, 124, 134, .15);

            --border-soft: rgba(0, 0, 0, .08);

            --danger: #d03050;

            --warn: #c07a10;

            --success: #1a9a60;

            --sidebar-w: 265px;

            --r: 12px;

        }



        body {

            font-family: 'DM Sans', sans-serif;

            background: var(--bg);

            color: var(--text);

            min-height: 100vh;

            display: flex;

            overflow-x: hidden

        }



        ::-webkit-scrollbar {

            width: 4px

        }



        ::-webkit-scrollbar-track {

            background: var(--bg)

        }



        ::-webkit-scrollbar-thumb {

            background: var(--primary);

            border-radius: 99px

        }



        .sidebar {

            width: var(--sidebar-w);

            background: #0d1117;

            border-right: 1px solid rgba(14, 124, 134, .2);

            display: flex;

            flex-direction: column;

            position: fixed;

            top: 0;

            left: 0;

            bottom: 0;

            z-index: 200;

            transition: transform .3s ease

        }



        .sb-logo {

            padding: 24px 22px 20px;

            border-bottom: 1px solid rgba(14, 124, 134, .2);

            display: flex;

            align-items: center;

            gap: 11px

        }



        .sb-icon {

            width: 38px;

            height: 38px;

            border-radius: 10px;

            background: linear-gradient(135deg, var(--primary), var(--primary-dark));

            display: grid;

            place-items: center;

            font-size: 1.1rem;

            color: #fff;

            box-shadow: 0 4px 16px var(--primary-glow)

        }



        .sb-brand {

            font-family: 'Playfair Display', serif;

            font-weight: 700;

            font-size: 1.05rem;

            line-height: 1.2;

            color: #edf0f4

        }



        .sb-brand em {

            color: #18c0cc;

            font-style: italic

        }



        .sb-nav {

            flex: 1;

            padding: 14px 0;

            overflow-y: auto

        }



        .nav-lbl {

            font-size: .62rem;

            letter-spacing: .13em;

            text-transform: uppercase;

            color: #4a6a80;

            padding: 14px 22px 5px;

            opacity: .9

        }



        .ni {

            display: flex;

            align-items: center;

            gap: 11px;

            padding: 10px 20px;

            cursor: pointer;

            font-size: .855rem;

            color: #7a93a6;

            border-left: 3px solid transparent;

            transition: all .2s;

            margin: 1px 0;

            text-decoration: none

        }



        .ni:hover {

            color: #edf0f4;

            background: rgba(14, 124, 134, .08)

        }



        .ni.active {

            color: #18c0cc;

            background: rgba(14, 124, 134, .13);

            border-left-color: #18c0cc;

            font-weight: 500

        }



        .ni svg {

            width: 17px;

            height: 17px;

            flex-shrink: 0

        }



        .nb {

            margin-left: auto;

            background: var(--primary);

            color: #fff;

            font-size: .62rem;

            padding: 2px 8px;

            border-radius: 20px;

            font-weight: 600

        }



        .sb-user {

            padding: 14px 18px;

            border-top: 1px solid rgba(14, 124, 134, .2);

            display: flex;

            align-items: center;

            gap: 10px

        }



        .u-av {

            width: 36px;

            height: 36px;

            border-radius: 50%;

            background: linear-gradient(135deg, var(--primary), #b8922a);

            display: grid;

            place-items: center;

            font-family: 'Playfair Display', serif;

            font-weight: 700;

            font-size: .88rem;

            color: #fff;

            border: 2px solid rgba(14, 124, 134, .4)

        }



        .u-info {

            flex: 1

        }



        .u-info strong {

            display: block;

            font-size: .81rem;

            color: #edf0f4

        }



        .u-info small {

            font-size: .7rem;

            color: #4a6a80

        }



        .logout {

            background: none;

            border: none;

            cursor: pointer;

            color: #4a6a80;

            transition: color .2s;

            padding: 4px

        }



        .logout:hover {

            color: #e05266

        }



        .main {

            margin-left: var(--sidebar-w);

            flex: 1;

            display: flex;

            flex-direction: column

        }



        .topbar {

            background: #0d1117;

            border-bottom: 1px solid rgba(14, 124, 134, .2);

            padding: 13px 30px;

            display: flex;

            align-items: center;

            gap: 13px;

            position: sticky;

            top: 0;

            z-index: 50

        }



        .hbg {

            display: none;

            background: rgba(14, 124, 134, .12);

            border: 1px solid rgba(14, 124, 134, .25);

            border-radius: 8px;

            padding: 7px;

            cursor: pointer;

            color: #edf0f4

        }



        .tb-title {

            font-family: 'Playfair Display', serif;

            font-weight: 700;

            font-size: 1.05rem;

            flex: 1;

            color: #edf0f4

        }



        .tb-search {

            display: flex;

            align-items: center;

            gap: 8px;

            background: rgba(255, 255, 255, .07);

            border: 1px solid rgba(255, 255, 255, .1);

            border-radius: 9px;

            padding: 8px 13px;

            width: 240px

        }



        .tb-search input {

            background: none;

            border: none;

            outline: none;

            color: #edf0f4;

            font-size: .81rem;

            width: 100%;

            font-family: 'DM Sans', sans-serif

        }



        .tb-search input::placeholder {

            color: #4a6a80

        }



        .tb-acts {

            display: flex;

            align-items: center;

            gap: 8px

        }



        .tb-btn {

            width: 35px;

            height: 35px;

            border-radius: 9px;

            background: rgba(255, 255, 255, .07);

            border: 1px solid rgba(255, 255, 255, .1);

            display: grid;

            place-items: center;

            cursor: pointer;

            color: #7a93a6;

            transition: all .2s;

            position: relative

        }



        .tb-btn:hover {

            color: #18c0cc;

            border-color: rgba(14, 124, 134, .35)

        }



        .tb-btn .dot {

            position: absolute;

            top: 7px;

            right: 7px;

            width: 7px;

            height: 7px;

            border-radius: 50%;

            background: #e05266;

            border: 2px solid #0d1117

        }



        .content {

            padding: 28px 30px;

            flex: 1;

            animation: fadeUp .3s ease

        }



        @keyframes fadeUp {

            from {

                opacity: 0;

                transform: translateY(12px)

            }



            to {

                opacity: 1;

                transform: translateY(0)

            }

        }



        .ph {

            display: flex;

            align-items: flex-start;

            justify-content: space-between;

            margin-bottom: 24px;

            flex-wrap: wrap;

            gap: 12px

        }



        .ph h2 {

            font-family: 'Playfair Display', serif;

            font-size: 1.6rem;

            font-weight: 700;

            color: var(--text)

        }



        .ph h2 em {

            color: var(--primary);

            font-style: italic

        }



        .ph p {

            font-size: .81rem;

            color: var(--muted);

            margin-top: 3px

        }



        .stag {

            display: inline-block;

            font-size: .68rem;

            letter-spacing: .11em;

            text-transform: uppercase;

            color: var(--primary);

            background: var(--primary-light);

            padding: 4px 12px;

            border-radius: 20px;

            margin-bottom: 5px

        }



        .fb {

            background: var(--surface);

            border: 1px solid var(--border-soft);

            border-radius: var(--r);

            padding: 24px 26px;

            margin-bottom: 16px;

            box-shadow: 0 1px 4px rgba(0, 0, 0, .05)

        }



        .fbt {

            font-family: 'Playfair Display', serif;

            font-size: .98rem;

            font-weight: 700;

            margin-bottom: 18px;

            display: flex;

            align-items: center;

            gap: 10px;

            color: var(--text)

        }



        .sn {

            width: 26px;

            height: 26px;

            border-radius: 50%;

            background: var(--primary-light);

            color: var(--primary);

            font-size: .71rem;

            display: grid;

            place-items: center;

            font-family: 'DM Sans', sans-serif;

            font-weight: 600;

            border: 1px solid rgba(14, 124, 134, .28)

        }



        .fg {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 14px

        }



        .fg.t3 {

            grid-template-columns: 1fr 1fr 1fr

        }



        .fgrp {

            display: flex;

            flex-direction: column;

            gap: 6px

        }



        .fgrp.full {

            grid-column: 1/-1

        }



        .fgrp label {

            font-size: .68rem;

            font-weight: 500;

            text-transform: uppercase;

            letter-spacing: .08em;

            color: var(--muted)

        }



        .fc {

            background: var(--surface2);

            border: 1px solid var(--border-soft);

            border-radius: 9px;

            padding: 10px 13px;

            color: var(--text);

            font-family: 'DM Sans', sans-serif;

            font-size: .875rem;

            outline: none;

            transition: border-color .2s;

            width: 100%

        }



        .fc:focus {

            border-color: var(--primary);

            background: var(--surface)

        }



        textarea.fc {

            resize: vertical;

            min-height: 90px

        }



        select.fc {

            cursor: pointer

        }



        .idr {

            border: 2px dashed rgba(14, 124, 134, .28);

            border-radius: 10px;

            padding: 32px;

            text-align: center;

            cursor: pointer;

            transition: all .2s;

            position: relative;

            overflow: hidden

        }



        .idr:hover {

            border-color: var(--primary);

            background: var(--primary-light)

        }



        .idr input {

            position: absolute;

            inset: 0;

            opacity: 0;

            cursor: pointer

        }



        .idr .iico {

            font-size: 2rem;

            margin-bottom: 9px

        }



        .idr p {

            font-size: .8rem;

            color: var(--muted)

        }



        .idr strong {

            color: var(--primary)

        }



        #tp {

            display: none;

            width: 100%;

            height: 168px;

            object-fit: cover;

            border-radius: 9px;

            margin-top: 13px

        }



        .lr {

            background: var(--surface2);

            border: 1px solid var(--border-soft);

            border-radius: 10px;

            padding: 13px 15px;

            display: grid;

            grid-template-columns: 22px 1fr 1fr 122px 75px 32px;

            gap: 9px;

            align-items: center;

            margin-bottom: 9px;

            animation: fadeUp .25s ease;

            transition: border-color .2s

        }



        .lr:hover {

            border-color: rgba(14, 124, 134, .22)

        }



        .dh {

            color: var(--muted);

            cursor: grab;

            font-size: .9rem

        }



        .vb {

            display: flex;

            align-items: center;

            gap: 7px;

            background: rgba(14, 124, 134, .07);

            border: 1px dashed rgba(14, 124, 134, .3);

            border-radius: 7px;

            padding: 7px 11px;

            color: var(--primary);

            font-size: .75rem;

            cursor: pointer;

            transition: all .2s;

            position: relative;

            overflow: hidden;

            white-space: nowrap

        }



        .vb input {

            position: absolute;

            inset: 0;

            opacity: 0;

            cursor: pointer

        }



        .vb:hover {

            background: rgba(14, 124, 134, .14)

        }



        .vb.done {

            background: rgba(26, 154, 96, .07);

            border-color: rgba(26, 154, 96, .3);

            color: var(--success)

        }



        .dw {

            display: flex;

            align-items: center;

            gap: 5px;

            font-size: .71rem;

            color: var(--muted)

        }



        .db {

            width: 30px;

            height: 30px;

            border-radius: 7px;

            background: rgba(208, 48, 80, .07);

            border: 1px solid rgba(208, 48, 80, .15);

            color: var(--danger);

            cursor: pointer;

            display: grid;

            place-items: center;

            transition: all .2s

        }



        .db:hover {

            background: rgba(208, 48, 80, .14)

        }



        .alb {

            display: flex;

            align-items: center;

            gap: 7px;

            justify-content: center;

            background: none;

            border: 2px dashed var(--border-soft);

            border-radius: 10px;

            padding: 11px;

            width: 100%;

            color: var(--muted);

            cursor: pointer;

            font-family: 'DM Sans', sans-serif;

            font-size: .81rem;

            transition: all .2s;

            margin-top: 2px

        }



        .alb:hover {

            border-color: var(--primary);

            color: var(--primary)

        }



        .up {

            background: var(--surface3);

            border-radius: 3px;

            height: 3px;

            overflow: hidden;

            margin-top: 3px;

            display: none

        }



        .upb {

            height: 100%;

            background: linear-gradient(90deg, var(--primary), var(--gold));

            width: 0;

            transition: width .3s

        }



        .btn {

            padding: 10px 22px;

            border-radius: 9px;

            font-size: .85rem;

            font-weight: 500;

            cursor: pointer;

            font-family: 'DM Sans', sans-serif;

            transition: all .2s;

            border: none;

            outline: none;

            text-decoration: none;

            display: inline-block

        }



        .btn-o {

            background: none;

            border: 1px solid var(--border-soft);

            color: var(--text)

        }



        .btn-o:hover {

            border-color: rgba(0, 0, 0, .18);

            background: var(--surface2)

        }



        .btn-p {

            background: linear-gradient(135deg, var(--primary), var(--primary-dark));

            color: #fff;

            font-weight: 600;

            box-shadow: 0 4px 16px var(--primary-glow)

        }



        .btn-p:hover {

            opacity: .9;

            transform: translateY(-1px)

        }



        .btn-g {

            background: var(--gold-light);

            color: var(--gold);

            border: 1px solid rgba(184, 146, 42, .22)

        }



        .btn-g:hover {

            background: rgba(184, 146, 42, .18)

        }



        .fa2 {

            display: flex;

            align-items: center;

            justify-content: flex-end;

            gap: 9px;

            margin-top: 22px

        }



        .toast {

            position: fixed;

            bottom: 26px;

            right: 26px;

            z-index: 9999;

            background: var(--surface);

            border: 1px solid var(--primary);

            border-radius: 11px;

            padding: 13px 19px;

            display: flex;

            align-items: center;

            gap: 11px;

            font-size: .83rem;

            box-shadow: 0 8px 30px rgba(0, 0, 0, .15);

            transform: translateY(80px);

            opacity: 0;

            transition: all .4s cubic-bezier(.34, 1.56, .64, 1);

            color: var(--text)

        }



        .toast.show {

            transform: translateY(0);

            opacity: 1

        }



        .tico {

            color: var(--primary);

            font-size: 1.05rem

        }



        .ov {

            display: none;

            position: fixed;

            inset: 0;

            background: rgba(0, 0, 0, .5);

            z-index: 150

        }



        .ov.show {

            display: block

        }



        @media(max-width:800px) {

            .sidebar {

                transform: translateX(-100%)

            }



            .sidebar.open {

                transform: translateX(0)

            }



            .main {

                margin-left: 0

            }



            .hbg {

                display: flex

            }



            .tb-search {

                display: none

            }



            .fg {

                grid-template-columns: 1fr

            }



            .lr {

                grid-template-columns: 1fr 1fr

            }

        }



        @media(max-width:520px) {

            .content {

                padding: 15px

            }



            .fg.t3 {

                grid-template-columns: 1fr

            }

        }

        /* ============================================================
           Visual refresh — more attractive Add Course page
           ============================================================ */
        .content {
            position: relative;
        }

        .content::before {
            content: "";
            position: fixed;
            top: 68px;
            right: 0;
            bottom: 0;
            left: var(--sidebar-w);
            background:
                radial-gradient(900px 380px at 100% -5%, rgba(224, 160, 48, .10), transparent 60%),
                radial-gradient(700px 360px at -5% 110%, rgba(14, 124, 134, .08), transparent 55%);
            pointer-events: none;
            z-index: 0;
        }

        .content > form {
            position: relative;
            z-index: 1;
        }

        /* ── Hero header banner ── */
        .ph {
            position: relative;
            overflow: hidden;
            background: linear-gradient(125deg, #0f1b2d 0%, #16263d 55%, #1d3550 100%);
            border-radius: 18px;
            padding: 30px 34px;
            box-shadow: 0 18px 40px -18px rgba(15, 27, 45, .55);
        }

        .ph::after {
            content: "";
            position: absolute;
            top: -60px;
            right: -40px;
            width: 240px;
            height: 240px;
            background: radial-gradient(circle, var(--primary-glow), transparent 70%);
            pointer-events: none;
        }

        .ph > div {
            position: relative;
            z-index: 1;
        }

        .ph .stag {
            color: #ffd98a;
            background: rgba(255, 255, 255, .10);
            border: 1px solid rgba(255, 217, 138, .35);
            backdrop-filter: blur(4px);
        }

        .ph h2 {
            color: #fff;
            font-size: 1.85rem;
            letter-spacing: -.3px;
        }

        .ph h2 em {
            background: linear-gradient(120deg, var(--primary), #f2c879);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .ph p {
            color: rgba(255, 255, 255, .72);
            font-size: .9rem;
        }

        /* ── Step cards ── */
        .fb {
            position: relative;
            border: 1px solid rgba(14, 124, 134, .10);
            border-radius: 16px;
            padding: 26px 28px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px -22px rgba(15, 27, 45, .45);
            transition: transform .25s var(--ease, ease), box-shadow .25s ease, border-color .25s ease;
        }

        .fb::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            border-radius: 16px 0 0 16px;
            background: linear-gradient(180deg, var(--primary), var(--gold));
            opacity: 0;
            transition: opacity .25s ease;
        }

        .fb:hover {
            transform: translateY(-3px);
            box-shadow: 0 22px 44px -24px rgba(15, 27, 45, .5);
            border-color: rgba(224, 160, 48, .35);
        }

        .fb:hover::before {
            opacity: 1;
        }

        .fbt {
            font-size: 1.05rem;
            padding-bottom: 14px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border-soft);
        }

        /* ── Step number badge ── */
        .sn {
            width: 30px;
            height: 30px;
            font-size: .8rem;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            box-shadow: 0 4px 12px var(--primary-glow);
        }

        /* ── Inputs ── */
        .fc {
            background: var(--surface);
            border: 1.5px solid var(--border-soft);
            border-radius: 10px;
            padding: 11px 14px;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .fc:focus {
            border-color: var(--primary);
            background: var(--surface);
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        .fgrp label {
            color: var(--text);
            opacity: .72;
        }

        /* ── Upload / drop zones ── */
        .idr {
            border: 2px dashed rgba(14, 124, 134, .28);
            border-radius: 14px;
            background: linear-gradient(180deg, var(--surface2), var(--surface));
            transition: border-color .2s ease, background .2s ease, transform .2s ease;
        }

        .idr:hover {
            border-color: var(--primary);
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        .idr .iico {
            font-size: 2.4rem;
        }

        /* ── Lesson rows ── */
        .lr {
            background: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            padding: 14px 16px;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .lr:hover {
            transform: translateY(-2px);
            border-color: rgba(224, 160, 48, .4);
            box-shadow: 0 12px 26px -20px rgba(15, 27, 45, .5);
        }

        .alb {
            border-radius: 12px;
            padding: 13px;
            font-weight: 500;
        }

        .alb:hover {
            background: var(--primary-light);
            border-color: var(--primary);
        }

        /* ── Buttons ── */
        .btn {
            padding: 11px 24px;
            border-radius: 11px;
            font-weight: 600;
        }

        .btn-p {
            box-shadow: 0 8px 22px -6px var(--primary-glow);
        }

        .btn-p:hover {
            opacity: 1;
            transform: translateY(-2px);
            box-shadow: 0 14px 30px -8px var(--primary-glow);
        }

        /* ── Sticky action bar ── */
        .fa2 {
            position: sticky;
            bottom: 18px;
            margin-top: 26px;
            padding: 14px 18px;
            background: rgba(255, 255, 255, .82);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            box-shadow: 0 12px 30px -18px rgba(15, 27, 45, .5);
        }

        @media (max-width: 720px) {
            .content::before { left: 0; }
            .ph { padding: 24px; }
            .ph h2 { font-size: 1.5rem; }
        }
    </style>

    <!-- SweetAlert2 CDN -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>



<body>

    <div class="ov" id="ov" onclick="closeSB()"></div>

    <aside class="sidebar" id="sb">

        <div class="sb-logo">

            <div class="sb-icon">◈</div>

            <div class="sb-brand">Online <em>Courses</em></div>

        </div>

        <nav class="sb-nav">

            <div class="nav-lbl">Main</div>

            <a class="ni" href="dashboard.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <rect x="3" y="3" width="7" height="7" />

                    <rect x="14" y="3" width="7" height="7" />

                    <rect x="3" y="14" width="7" height="7" />

                    <rect x="14" y="14" width="7" height="7" />

                </svg>Dashboard</a>

            <a class="ni active" href="add-course.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <circle cx="12" cy="12" r="10" />

                    <line x1="12" y1="8" x2="12" y2="16" />

                    <line x1="8" y1="12" x2="16" y2="12" />

                </svg>Add Course</a>

            <a class="ni" href="manage-courses.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <path d="M4 19.5A2.5 2.5 0 016.5 17H20" />

                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z" />

                </svg>Manage Courses<span class="nb">12</span></a>

            <a class="ni" href="students.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />

                    <circle cx="9" cy="7" r="4" />

                    <path d="M23 21v-2a4 4 0 00-3-3.87" />

                    <path d="M16 3.13a4 4 0 010 7.75" />

                </svg>Students</a>

            <div class="nav-lbl">Content</div>

            <a class="ni" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <polygon points="23 7 16 12 23 17 23 7" />

                    <rect x="1" y="5" width="15" height="14" rx="2" />

                </svg>Videos</a>

            <a class="ni" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <path d="M14.5 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V7.5L14.5 2z" />

                    <polyline points="14 2 14 8 20 8" />

                </svg>Resources</a>

            <a class="ni" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" />

                </svg>Reviews<span class="nb">3</span></a>

            <div class="nav-lbl">System</div>

            <a class="ni" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <circle cx="12" cy="12" r="3" />

                    <path d="M19.07 4.93a10 10 0 010 14.14M4.93 4.93a10 10 0 000 14.14" />

                </svg>Settings</a>

            <a class="ni" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <path d="M18 20V10" />

                    <path d="M12 20V4" />

                    <path d="M6 20v-6" />

                </svg>Analytics</a>

        </nav>

        <div class="sb-user">

            <div class="u-av">A</div>

            <div class="u-info"><strong>Admin</strong><small>admin@courses.com</small></div>

            <button class="logout" title="Logout"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4" />

                    <polyline points="16 17 21 12 16 7" />

                    <line x1="21" y1="12" x2="9" y2="12" />

                </svg></button>

        </div>

    </aside>



    <main class="main">

        <header class="topbar">

            <button class="hbg" onclick="openSB()"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <line x1="3" y1="6" x2="21" y2="6" />

                    <line x1="3" y1="12" x2="21" y2="12" />

                    <line x1="3" y1="18" x2="21" y2="18" />

                </svg></button>

            <div class="tb-title">Add New Course</div>

            <div class="tb-search"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                    <circle cx="11" cy="11" r="8" />

                    <line x1="21" y1="21" x2="16.65" y2="16.65" />

                </svg><input type="text" placeholder="Search courses, students…"></div>

            <div class="tb-acts">

                <div class="tb-btn"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                        <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9" />

                        <path d="M13.73 21a2 2 0 01-3.46 0" />

                    </svg>

                    <div class="dot"></div>

                </div>

                <div class="tb-btn"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                        <circle cx="12" cy="8" r="4" />

                        <path d="M20 21a8 8 0 10-16 0" />

                    </svg></div>

            </div>

        </header>

        <div class="content">

            <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" id="courseForm">

                @csrf



                <div class="ph">

                    <div>

                        <span class="stag">New Course</span>

                        <h2>Add a <em>New Course</em></h2>

                        <p>Complete the steps below and upload your lessons</p>

                    </div>

                </div>



                <!-- STEP 1 -->

                <div class="fb">

                    <div class="fbt"><span class="sn">1</span> Course Information</div>

                    <div class="fg">

                        <div class="fgrp full"><label>Course Title *</label><input type="text" name="Course_Title" class="fc" placeholder="e.g. Complete React Developer Bootcamp" id="ct"></div>

                        <div class="fgrp"><label>Category *</label>

                            <select class="fc" name="Category" id="cc">

                                <option value="">— Select Category —</option>

                                <option>Web Development</option>

                                <option>Mobile Development</option>

                                <option>Data Science & AI</option>

                                <option>UI/UX Design</option>

                                <option>DevOps & Cloud</option>

                                <option>Business & Finance</option>

                            </select>

                        </div>

                        <div class="fgrp"><label>Level</label>

                            <select class="fc" name="Level">

                                <option>All Levels</option>

                                <option>Beginner</option>

                                <option>Intermediate</option>

                                <option>Advanced</option>

                            </select>

                        </div>

                        <div class="fgrp"><label>Price ($) *</label><input type="number" class="fc" name="Price" placeholder="200" id="cp" min="0" step="0.01"></div>

                        <div class="fgrp"><label>Original Price ($)</label><input type="number" name="Original Price" class="fc" placeholder="2000" min="0" step="0.01"></div>

                        <div class="fgrp full"><label>Short Description *</label><textarea class="fc" rows="3" name="Short Description" placeholder="A compelling overview of what students will learn…"></textarea></div>

                        <div class="fgrp full"><label>What Students Will Learn</label><textarea class="fc" rows="3" name="What Students Will Learn" placeholder="• Build real-world projects&#10;• Master core concepts&#10;• Get job-ready skills"></textarea></div>

                    </div>

                </div>



                <!-- STEP 2 -->

                <div class="fb">

                    <div class="fbt"><span class="sn">2</span> Course Thumbnail</div>

                    <div class="idr" id="dropZone">

                        <input type="file" name="Course Thumbnail" accept="image/*" onchange="prevImg(this)">

                        <div class="iico">🖼️</div>

                        <p><strong>Click to upload</strong> or drag &amp; drop here</p>

                        <p style="font-size:.7rem;margin-top:5px">1280×720 recommended · JPG, PNG · Max 5MB</p>

                        <img id="tp" alt="Preview">

                    </div>

                </div>



                <!-- STEP 3 -->

                <div class="fb">

                    <div class="fbt"><span class="sn">3</span> Lessons &amp; Video Upload</div>

                    <div id="ll"></div>

                    <button type="button" class="alb" onclick="addL()">

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                            <circle cx="12" cy="12" r="10" />

                            <line x1="12" y1="8" x2="12" y2="16" />

                            <line x1="8" y1="12" x2="16" y2="12" />

                        </svg>

                        Add Lesson

                    </button>

                </div>



                <!-- STEP 4 -->

                <div class="fb">

                    <div class="fbt"><span class="sn">4</span> Publishing Settings</div>

                    <div class="fg t3">

                        <div class="fgrp"><label>Language</label><select class="fc" name="Language">

                                <option>English</option>

                                <option>Arabic</option>

                                <option>French</option>

                            </select></div>

                        <div class="fgrp"><label>Certificate</label><select class="fc" name="Certificate">

                                <option value="Yes">Yes — Issue Certificate</option>

                                <option value="No" selected>No</option>

                            </select></div>

                        <div class="fgrp"><label>Visibility</label><select class="fc" name="Visibility">

                                <option selected>Public</option>

                                <option>Private</option>

                                <option>Unlisted</option>

                            </select></div>

                        <div class="fgrp"><label>Instructor Name *</label><input type="text" class="fc" name="Instructor Name" placeholder="Your Name"></div>

                        <div class="fgrp"><label>Duration (hours)</label><input type="number" class="fc" name="Duration" placeholder="12" min="0"></div>

                        <div class="fgrp"><label>Status</label><select class="fc" name="STATUS" id="statusSel">

                                <option selected>Draft</option>

                                <option>Published</option>

                                <option>Scheduled</option>

                            </select></div>

                    </div>

                </div>



                <div class="fa2">

                    <a href="dashboard.html" class="btn btn-o">Cancel</a>

                    <button type="button" class="btn btn-g" onclick="saveDraft()">Save as Draft</button>

                    <button type="button" class="btn btn-p" onclick="pub()">🚀 Publish Course</button>

                </div>

            </form>

        </div>

    </main>



    <div class="toast" id="toastEl"><span class="tico">✅</span><span id="tmsg">Done!</span></div>



    <script>

        let ln = 0;



        function openSB() {

            document.getElementById('sb').classList.add('open');

            document.getElementById('ov').classList.add('show')

        }



        function closeSB() {

            document.getElementById('sb').classList.remove('open');

            document.getElementById('ov').classList.remove('show')

        }



        function prevImg(inp) {

            if (inp.files && inp.files[0]) {

                const r = new FileReader();

                r.onload = e => {

                    const i = document.getElementById('tp');

                    i.src = e.target.result;

                    i.style.display = 'block'

                };

                r.readAsDataURL(inp.files[0])

            }

        }


function addL() {
    ln++;
    const n = ln - 1; // 0-based index for PHP array
    const d = document.createElement('div');
    d.className = 'lr';
    d.id = 'l-' + ln;
    d.innerHTML = `
        <span class="dh">⠿</span>
        <input class="fc" name="lessons[${n}][title]" placeholder="Lesson ${ln} — Title…" style="padding:8px 11px;font-size:.81rem">
        <div class="vb" id="vb-${ln}">
            <svg ...></svg>
            <span id="vl-${ln}">Upload Video</span>
            <input type="file" name="lessons[${n}][video]" accept="video/*" onchange="onVid(this,${ln})">
        </div>
        <div class="dw">
            <input class="fc" name="lessons[${n}][duration]" placeholder="00:00" style="width:65px;padding:8px 9px;font-size:.78rem">
            <span>min</span>
        </div>
        <select class="fc" name="lessons[${n}][access]" style="padding:8px 9px;font-size:.78rem">
            <option>Free</option><option>Paid</option>
        </select>
        <button class="db" type="button" onclick="rmL(${ln})">...</button>`;
    document.getElementById('ll').appendChild(d);
}

        function rmL(n) {

            const e = document.getElementById('l-' + n);

            if (e) {

                e.style.opacity = '0';

                e.style.transform = 'translateX(14px)';

                setTimeout(() => e.remove(), 200)

            }

        }



        function onVid(inp, n) {

            const b = document.getElementById('vb-' + n),

                l = document.getElementById('vl-' + n);

            if (inp.files && inp.files[0]) {

                const nm = inp.files[0].name;

                l.textContent = nm.length > 18 ? nm.slice(0, 16) + '…' : nm;

                b.classList.add('done');

                fakeUp(n)

            }

        }



        function fakeUp(n) {

            const row = document.getElementById('l-' + n);

            let bar = row.querySelector('.up');

            if (!bar) {

                bar = document.createElement('div');

                bar.className = 'up';

                bar.innerHTML = '<div class="upb" id="ub-' + n + '"></div>';

                row.appendChild(bar)

            }

            bar.style.display = 'block';

            const f = document.getElementById('ub-' + n);

            let w = 0;

            const iv = setInterval(() => {

                w += Math.random() * 16;

                if (w >= 100) {

                    w = 100;

                    clearInterval(iv);

                    setTimeout(() => bar.style.display = 'none', 700)

                }

                f.style.width = w + '%'

            }, 130)

        }



        function toast(msg) {

            const t = document.getElementById('toastEl');

            document.getElementById('tmsg').textContent = msg;

            t.classList.add('show');

            setTimeout(() => t.classList.remove('show'), 3000)

        }



        function pub() {

            const titleEl = document.getElementById('ct');

            const categoryEl = document.getElementById('cc');

            const priceEl = document.getElementById('cp');

            const shortDescEl = document.querySelector('textarea[name="Short Description"]');

            const instructorNameEl = document.querySelector('input[name="Instructor Name"]');

            

            const title = titleEl ? titleEl.value.trim() : '';

            const category = categoryEl ? categoryEl.value : '';

            const price = priceEl ? priceEl.value.trim() : '';

            const shortDesc = shortDescEl ? shortDescEl.value.trim() : '';

            const instructorName = instructorNameEl ? instructorNameEl.value.trim() : '';



            // Validation

            if (!title) {

                Swal.fire({

                    icon: 'error',

                    title: 'Validation Error',

                    text: 'Course title is required',

                    confirmButtonColor: '#18c0cc'

                });

                document.getElementById('ct').focus();

                return;

            }

            if (!category) {

                Swal.fire({

                    icon: 'error',

                    title: 'Validation Error',

                    text: 'Please select a category',

                    confirmButtonColor: '#18c0cc'

                });

                return;

            }

            if (!price) {

                Swal.fire({

                    icon: 'error',

                    title: 'Validation Error',

                    text: 'Price is required',

                    confirmButtonColor: '#18c0cc'

                });

                return;

            }

            if (!shortDesc) {

                Swal.fire({

                    icon: 'error',

                    title: 'Validation Error',

                    text: 'Short description is required',

                    confirmButtonColor: '#18c0cc'

                });

                return;

            }

            if (!instructorName) {

                Swal.fire({

                    icon: 'error',

                    title: 'Validation Error',

                    text: 'Instructor name is required',

                    confirmButtonColor: '#18c0cc'

                });

                return;

            }



            // Show loading

            Swal.fire({

                title: 'Publishing Course...',

                text: 'Please wait while we publish your course',

                allowOutsideClick: false,

                didOpen: () => {

                    Swal.showLoading();

                }

            });



            // Submit form

            document.getElementById('statusSel').value = 'Published';

            document.getElementById('courseForm').submit();

        }

        addL();

        addL();

        addL();

    </script>

</body>



</html>