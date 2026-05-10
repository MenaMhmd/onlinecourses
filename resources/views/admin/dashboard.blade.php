<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard — Online Courses Admin</title>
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

        /* SIDEBAR */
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

        /* TOPBAR */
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
            width: 240px;
            transition: border-color .2s
        }

        .tb-search:focus-within {
            border-color: var(--primary)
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

        .tb-search svg {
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

        /* CONTENT */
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

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 22px
        }

        .sc {
            background: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--r);
            padding: 20px 18px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, border-color .2s;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .06)
        }

        .sc:hover {
            transform: translateY(-3px);
            border-color: rgba(14, 124, 134, .2);
            box-shadow: 0 4px 16px rgba(0, 0, 0, .09)
        }

        .sc::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px
        }

        .sc.s1::after {
            background: linear-gradient(90deg, var(--primary), #18b4c0)
        }

        .sc.s2::after {
            background: linear-gradient(90deg, var(--gold), #d4a840)
        }

        .sc.s3::after {
            background: linear-gradient(90deg, var(--success), #2ab87a)
        }

        .sc.s4::after {
            background: linear-gradient(90deg, var(--danger), #e06070)
        }

        .sc-ico {
            font-size: 1.5rem;
            margin-bottom: 10px
        }

        .sc-lbl {
            font-size: .66rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--muted);
            margin-bottom: 5px
        }

        .sc-val {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 900;
            line-height: 1;
            color: var(--text)
        }

        .sc-ch {
            font-size: .7rem;
            margin-top: 6px
        }

        .sc-ch.up {
            color: var(--success)
        }

        .sc-ch.dn {
            color: var(--danger)
        }

        .two {
            display: grid;
            grid-template-columns: 1fr 310px;
            gap: 16px
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--r);
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .06)
        }

        .ch {
            padding: 15px 19px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .ch h3 {
            font-family: 'Playfair Display', serif;
            font-size: .94rem;
            font-weight: 700;
            color: var(--text)
        }

        .ch a {
            font-size: .73rem;
            color: var(--primary);
            text-decoration: none
        }

        .ch a:hover {
            text-decoration: underline
        }

        .cb {
            padding: 18px
        }

        .ct {
            width: 100%;
            border-collapse: collapse
        }

        .ct th {
            font-size: .64rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--muted);
            padding: 7px 0;
            text-align: left;
            border-bottom: 1px solid var(--border-soft)
        }

        .ct td {
            padding: 12px 0;
            border-bottom: 1px solid var(--border-soft);
            font-size: .81rem;
            color: var(--text)
        }

        .ct tr:last-child td {
            border-bottom: none
        }

        .cn {
            display: flex;
            align-items: center;
            gap: 10px
        }

        .cth {
            width: 34px;
            height: 27px;
            border-radius: 6px;
            background: var(--surface2);
            display: grid;
            place-items: center;
            font-size: .78rem;
            border: 1px solid var(--border-soft)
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

        .al {
            list-style: none
        }

        .al li {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 10px 0;
            border-bottom: 1px solid var(--border-soft);
            font-size: .8rem;
            color: var(--text)
        }

        .al li:last-child {
            border-bottom: none
        }

        .ad {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 5px
        }

        .ad.t {
            background: var(--primary)
        }

        .ad.g {
            background: var(--gold)
        }

        .ad.s {
            background: var(--success)
        }

        .ad.r {
            background: var(--danger)
        }

        .at {
            font-size: .68rem;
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
            .stats {
                grid-template-columns: 1fr 1fr
            }

            .two {
                grid-template-columns: 1fr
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
        }

        @media(max-width:520px) {
            .stats {
                grid-template-columns: 1fr
            }

            .content {
                padding: 15px
            }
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
            <a class="ni active" href="{{route('admin.dashboard')}}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                </svg>
                Dashboard
            </a>
            <a class="ni" href="{{route('addcourses')}}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="16" />
                    <line x1="8" y1="12" x2="16" y2="12" />
                </svg>
                Add Course
            </a>
            <a class="ni" href="{{ route('managecourse', ['page' => 'manage']) }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 016.5 17H20" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z" />
                </svg>
                Manage Courses
                <span class="nb">12</span>
            </a>
            <a class="ni" href="{{route('student')}}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 00-3-3.87" />
                    <path d="M16 3.13a4 4 0 010 7.75" />
                </svg>
                Students
            </a>
            <div class="nav-lbl">Content</div>
            <a class="ni" href="#">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="23 7 16 12 23 17 23 7" />
                    <rect x="1" y="5" width="15" height="14" rx="2" />
                </svg>
                Videos
            </a>
            <a class="ni" href="#">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14.5 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V7.5L14.5 2z" />
                    <polyline points="14 2 14 8 20 8" />
                </svg>
                Resources
            </a>
            <a class="ni" href="#">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" />
                </svg>
                Reviews
                <span class="nb">3</span>
            </a>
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
            <div class="tb-title">Dashboard Overview</div>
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
            <div class="ph">
                <div>
                    <h2>Welcome Back, <em>Admin</em></h2>
                    <p>Here's what's happening with your platform today.</p>
                </div>
                <a href="add-course.html" class="btn btn-p">+ Add New Course</a>
            </div>
            <div class="stats">
                <div class="sc s1">
                    <div class="sc-ico">📚</div>
                    <div class="sc-lbl">Total Courses</div>
                    <div class="sc-val">{{ $courses->count() }}</div>
                    <div class="sc-ch up">▲ {{ $courses->where('created_at', '>=', now()->startOfMonth())->count() }} added this month</div>
                </div>
                <div class="sc s2">
                    <div class="sc-ico">🎓</div>
                    <div class="sc-lbl">Total Students</div>
                    <div class="sc-val">{{ $students->count() }}</div>
                    <div class="sc-ch up">▲ +{{ $studentsThisWeek }} this week</div>
                </div>
                <div class="sc s3">
                    <div class="sc-ico">💰</div>
                    <div class="sc-lbl">Total Revenue</div>
                    <div class="sc-val">$48.2K</div>
                    <div class="sc-ch up">▲ 18% vs last month</div>
                </div>
                <div class="sc s4">
                    <div class="sc-ico">📊</div>
                    <div class="sc-lbl">Completion Rate</div>
                    <div class="sc-val">73%</div>
                    <div class="sc-ch dn">▼ -2% vs last month</div>
                </div>
            </div>
            <div class="two">
                <div class="card">
                    <div class="ch">
                        <h3>Recent Courses</h3><a href="manage-courses.html">View All →</a>
                    </div>
                    <div class="cb">
                        <table class="ct">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Category</th>
                                    <th>Students</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($courses as $course)
                                <tr>
                                    <td>
                                        <div class="cn">
                                            <div class="cth">🎯</div>
                                            {{ $course->Course_Title }}
                                        </div>
                                    </td>
                                    <td style="color:var(--muted)">{{ $course->Category }}</td>
                                    <td>—</td>
                                    <td>
                                        <span class="badge {{ $course->STATUS == 'Published' ? 'pub' : ($course->STATUS == 'Draft' ? 'drft' : 'rev') }}">
                                            {{ $course->STATUS }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card">
                    <div class="ch">
                        <h3>Recent Activity</h3>
                    </div>
                    <div class="cb">
                        <ul class="al">
                            <li>
                                <div class="ad t"></div>
                                <div>
                                    <div>Enrolled in <strong>Flutter Masterclass</strong></div>
                                    <div class="at">2 minutes ago</div>
                                </div>
                            </li>
                            <li>
                                <div class="ad g"></div>
                                <div>
                                    <div><strong>Laravel Full Stack</strong> lesson updated</div>
                                    <div class="at">1 hour ago</div>
                                </div>
                            </li>
                            <li>
                                <div class="ad s"></div>
                                <div>
                                    <div>New ⭐5 review on <strong>Python & AI</strong></div>
                                    <div class="at">3 hours ago</div>
                                </div>
                            </li>
                            <li>
                                <div class="ad r"></div>
                                <div>
                                    <div>Refund request — <strong>AWS Cloud Pro</strong></div>
                                    <div class="at">5 hours ago</div>
                                </div>
                            </li>
                            <li>
                                <div class="ad t"></div>
                                <div>
                                    <div><strong>UI/UX Fundamentals</strong> in review</div>
                                    <div class="at">Yesterday</div>
                                </div>
                            </li>
                            <li>
                                <div class="ad g"></div>
                                <div>
                                    <div>42 new enrollments today</div>
                                    <div class="at">9:00 AM</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        function openSB() {
            document.getElementById('sb').classList.add('open');
            document.getElementById('ov').classList.add('show')
        }

        function closeSB() {
            document.getElementById('sb').classList.remove('open');
            document.getElementById('ov').classList.remove('show')
        }

        // Check for success message and show SweetAlert
        document.addEventListener('DOMContentLoaded', function() {
            // Check if there's a success message in session
            @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session("success") }}',
                confirmButtonColor: '#18c0cc',
                timer: 3000,
                timerProgressBar: true
            });
            @endif

            // Check if there's an error message in session
            @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '{{ session("error") }}',
                confirmButtonColor: '#18c0cc'
            });
            @endif
        });
    </script>
</body>

</html>