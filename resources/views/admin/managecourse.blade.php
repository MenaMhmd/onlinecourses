<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Courses — Online Courses Admin</title>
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

        .badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .65rem;
            font-weight: 600
        }

        .badge.pub {
            background: rgba(14, 124, 134, .10);
            color: #0a5f68
        }

        .badge.drft {
            background: rgba(184, 146, 42, .10);
            color: #8a6010
        }

        .badge.rev {
            background: rgba(208, 48, 80, .10);
            color: #a02040
        }

        .fr {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 18px;
            flex-wrap: wrap
        }

        .fp {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: .75rem;
            cursor: pointer;
            border: 1px solid var(--border-soft);
            background: none;
            color: var(--muted);
            transition: all .2s;
            font-family: 'DM Sans', sans-serif
        }

        .fp.active,
        .fp:hover {
            background: var(--primary-light);
            border-color: rgba(14, 124, 134, .35);
            color: var(--primary)
        }

        .cg {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px
        }

        .cc {
            background: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--r);
            overflow: hidden;
            transition: transform .2s, border-color .2s, box-shadow .2s;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .06)
        }

        .cc:hover {
            transform: translateY(-4px);
            border-color: rgba(14, 124, 134, .25);
            box-shadow: 0 6px 20px rgba(0, 0, 0, .10)
        }

        .ci {
            height: 124px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            font-size: 2.8rem
        }

        .ci .cbp {
            position: absolute;
            top: 10px;
            right: 10px
        }

        .ccb {
            padding: 14px
        }

        .cct {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: .88rem;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: var(--text)
        }

        .ccs {
            font-size: .71rem;
            color: var(--muted);
            margin-bottom: 10px
        }

        .ccn {
            display: flex;
            gap: 11px;
            font-size: .7rem;
            color: var(--muted)
        }

        .ccf {
            display: flex;
            gap: 6px;
            padding: 11px 14px;
            border-top: 1px solid var(--border-soft)
        }

        .cca {
            flex: 1;
            padding: 6px;
            border-radius: 7px;
            font-size: .71rem;
            cursor: pointer;
            border: 1px solid var(--border-soft);
            background: none;
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            transition: all .2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px
        }

        .cca.e:hover {
            color: var(--primary);
            border-color: rgba(14, 124, 134, .35);
            background: var(--primary-light)
        }

        .cca.d:hover {
            color: var(--danger);
            border-color: rgba(208, 48, 80, .25);
            background: rgba(208, 48, 80, .05)
        }

        .cca.v:hover {
            color: var(--gold);
            border-color: rgba(184, 146, 42, .3);
            background: var(--gold-light)
        }

        .ac {
            background: var(--surface);
            border: 2px dashed var(--border-soft);
            border-radius: var(--r);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 218px;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none
        }

        .ac:hover {
            border-color: var(--primary);
            background: var(--primary-light)
        }

        .ac p {
            font-family: 'Playfair Display', serif;
            font-size: .88rem;
            margin-top: 9px;
            color: var(--text)
        }

        .ac small {
            font-size: .7rem;
            color: var(--muted);
            margin-top: 2px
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

        @media(max-width:1100px) {
            .cg {
                grid-template-columns: 1fr 1fr
            }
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

            .cg {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:520px) {
            .content {
                padding: 15px
            }
        }
    </style>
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
            <a class="ni" href="add-course.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="16" />
                    <line x1="8" y1="12" x2="16" y2="12" />
                </svg>Add Course</a>
            <a class="ni active" href="manage-courses.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
            <div class="tb-title">Manage Courses</div>
            <div class="tb-search"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg><input type="text" placeholder="Search courses…" oninput="filterCourses(this.value)"></div>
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
            <div class="ph">
                <div>
                    <h2>Manage <em>Courses</em></h2>
                    <p id="countLabel">12 courses total</p>
                </div>
                <a href="add-course.html" class="btn btn-p">+ Add New Course</a>
            </div>
            <div class="fr">
                <button class="fp active" onclick="filterTab(this,'all')">All (12)</button>
                <button class="fp" onclick="filterTab(this,'pub')">Published (9)</button>
                <button class="fp" onclick="filterTab(this,'drft')">Draft (2)</button>
                <button class="fp" onclick="filterTab(this,'rev')">In Review (1)</button>
            </div>
            <div class="cg" id="courseGrid">
                @foreach($courses as $course)
                <div class="cc" data-status="pub">
                    <div class="ci" style="background:linear-gradient(135deg,#e8f4f6,#d0eaee)">🎯<div class="cbp"><span class="badge pub">Published</span></div>
                    </div>
                    <div class="ccb">
                        <div class="cct">{{$course->Course_Title}}</div>
                        <div class="ccs">{{$course->Short_Description}}</div>
                        <div class="ccn"><span>🎓 3,200</span><span>⭐ 4.9</span><span>💲 {{$course->Price}}</span></div>
                    </div>
                    <div class="ccf"><a class="cca v" href="{{ route('coursedetails', ['course' => $course->id]) }}">👁 View</a><button class="cca e" onclick="toast('✏️ Editing {{ $course->Course_Title }}')">✏️ Edit</button><button class="cca d" onclick="delCourse(this)">🗑</button></div>
                </div>
                @endforeach
         
                <a href="add-course.html" class="ac"><span style="font-size:2.5rem">➕</span>
                    <p>Create New Course</p><small>Click to get started</small>
                </a>
            </div>
        </div>
    </main>

    <div class="toast" id="toastEl"><span class="tico">✅</span><span id="tmsg">Done!</span></div>

    <script>
        function openSB() {
            document.getElementById('sb').classList.add('open');
            document.getElementById('ov').classList.add('show')
        }

        function closeSB() {
            document.getElementById('sb').classList.remove('open');
            document.getElementById('ov').classList.remove('show')
        }

        function toast(msg) {
            const t = document.getElementById('toastEl');
            document.getElementById('tmsg').textContent = msg;
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 3000)
        }

        let activeFilter = 'all';

        function filterTab(btn, type) {
            document.querySelectorAll('.fp').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeFilter = type;
            applyFilter();
        }

        function filterCourses(val) {
            applyFilter(val)
        }

        function applyFilter(search = '') {
            const cards = document.querySelectorAll('.cc[data-status]');
            let visible = 0;
            cards.forEach(c => {
                const statusMatch = activeFilter === 'all' || c.dataset.status === activeFilter;
                const title = c.querySelector('.cct').textContent.toLowerCase();
                const searchMatch = !search || title.includes(search.toLowerCase());
                const show = statusMatch && searchMatch;
                c.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            document.getElementById('countLabel').textContent = visible + ' course' + (visible !== 1 ? 's' : '') + ' shown';
        }

        function delCourse(btn) {
            const card = btn.closest('.cc');
            const name = card.querySelector('.cct').textContent;
            if (confirm('Delete "' + name.trim() + '"?')) {
                card.style.opacity = '0';
                card.style.transform = 'scale(.95)';
                card.style.transition = 'all .3s';
                setTimeout(() => {
                    card.remove();
                    toast('🗑 Course deleted')
                }, 300);
            }
        }
        document.querySelectorAll('.fp').forEach(b => b.addEventListener('click', function() {
            document.querySelectorAll('.fp').forEach(x => x.classList.remove('active'));
            this.classList.add('active')
        }));
    </script>
</body>

</html>