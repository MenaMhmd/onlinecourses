<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Courses — Clickmartx</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;0,9..144,900;1,9..144,400&family=Cabinet+Grotesk:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --navy: #0a0f1e;
            --navy-2: #121929;
            --navy-3: #1c2840;
            --teal: #0d8a8a;
            --teal-light: #12b5b5;
            --teal-pale: #e4f6f6;
            --gold: #e0a030;
            --gold-pale: #fdf4e0;
            --red: #e03030;
            --green: #18a060;
            --white: #ffffff;
            --smoke: #f8f6f1;
            --paper: #faf9f6;
            --ink: #0f1117;
            --text-mid: #4a5568;
            --text-muted: #8a96a8;
            --border: #e8e4dc;
            --radius-sm: 8px;
            --radius: 14px;
            --radius-lg: 20px;
            --shadow: 0 4px 20px rgba(10, 15, 30, 0.08);
            --shadow-lg: 0 16px 48px rgba(10, 15, 30, 0.16);
            --ease: cubic-bezier(0.4, 0, 0.2, 1);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }

        body {
            font-family: 'Cabinet Grotesk', sans-serif;
            background: var(--smoke);
            color: var(--ink);
            overflow-x: hidden;
        }

        /* ══ NAVBAR ══ */
        .navbar {
            position: fixed;
            inset: 0 0 auto;
            z-index: 1000;
            background: rgba(10, 15, 30, 0.97);
            backdrop-filter: blur(16px);
            padding: 0 5%;
            height: 68px;
            display: flex;
            align-items: center;
        }

        .nav-inner {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--gold), #f0c060);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fraunces', serif;
            font-size: 1rem;
            font-weight: 900;
            color: var(--navy);
        }

        .brand-name {
            font-family: 'Fraunces', serif;
            font-size: 1.25rem;
            font-weight: 900;
            color: #fff;
            letter-spacing: -0.5px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            padding: 7px 13px;
            border-radius: var(--radius-sm);
            transition: all 0.2s var(--ease);
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-sep {
            width: 1px;
            height: 22px;
            background: rgba(255, 255, 255, 0.15);
            margin: 0 6px;
        }

        .nav-ghost {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 0.86rem;
            font-weight: 600;
            padding: 7px 16px;
            border: 1.5px solid rgba(255, 255, 255, 0.25);
            border-radius: var(--radius-sm);
            transition: all 0.2s var(--ease);
            white-space: nowrap;
        }

        .nav-ghost:hover {
            border-color: #fff;
            color: #fff;
        }

        .nav-filled {
            color: var(--navy);
            text-decoration: none;
            font-size: 0.86rem;
            font-weight: 700;
            padding: 8px 18px;
            background: var(--gold);
            border-radius: var(--radius-sm);
            transition: all 0.2s var(--ease);
            white-space: nowrap;
        }

        .nav-filled:hover {
            background: #f0b840;
            transform: translateY(-1px);
        }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 6px;
            background: none;
            border: none;
            z-index: 1001;
        }

        .hamburger span {
            display: block;
            width: 24px;
            height: 2px;
            background: #fff;
            border-radius: 2px;
            transition: all 0.3s var(--ease);
        }

        .hamburger.open span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .hamburger.open span:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }

        .hamburger.open span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        /* Mobile nav drawer */
        .mobile-nav {
            display: none;
            position: fixed;
            top: 68px;
            left: 0;
            right: 0;
            background: var(--navy-2);
            z-index: 999;
            padding: 20px 5% 28px;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            flex-direction: column;
            gap: 6px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .mobile-nav.open {
            display: flex;
        }

        .mobile-nav a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 1rem;
            font-weight: 500;
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            transition: all 0.2s;
        }

        .mobile-nav a:hover,
        .mobile-nav a.active {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .mobile-nav-actions {
            display: flex;
            gap: 10px;
            margin-top: 12px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .mobile-nav-actions a {
            flex: 1;
            text-align: center;
            padding: 11px;
        }

        .mobile-nav-actions .m-ghost {
            border: 1.5px solid rgba(255, 255, 255, 0.25);
            border-radius: var(--radius-sm);
        }

        .mobile-nav-actions .m-filled {
            background: var(--gold);
            color: var(--navy) !important;
            font-weight: 700;
            border-radius: var(--radius-sm);
        }

        /* ══ PAGE HERO ══ */
        .page-hero {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-3) 55%, rgba(13, 138, 138, 0.4) 100%);
            padding: 110px 5% 56px;
            position: relative;
            overflow: hidden;
        }

        .hero-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.18;
            pointer-events: none;
        }

        .hs1 {
            width: 500px;
            height: 500px;
            background: var(--teal);
            top: -150px;
            right: -80px;
        }

        .hs2 {
            width: 300px;
            height: 300px;
            background: var(--gold);
            bottom: -80px;
            left: 8%;
        }

        .hero-inner {
            max-width: 1280px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.45);
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .breadcrumb a {
            color: var(--gold);
            text-decoration: none;
        }

        .breadcrumb i {
            font-size: 0.55rem;
        }

        .hero-inner h1 {
            font-family: 'Fraunces', serif;
            font-size: clamp(2rem, 5vw, 3.6rem);
            font-weight: 900;
            color: #fff;
            line-height: 1.1;
            letter-spacing: -1.5px;
            margin-bottom: 14px;
        }

        .hero-inner h1 em {
            font-style: italic;
            color: var(--gold);
            font-weight: 400;
        }

        .hero-inner p {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.55);
            max-width: 480px;
            line-height: 1.75;
            font-weight: 300;
        }

        .hero-pills {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .hero-pill {
            display: flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 100px;
            padding: 7px 16px;
            font-size: 0.78rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.75);
        }

        .hero-pill i {
            color: var(--gold);
            font-size: 0.75rem;
        }

        /* ══ PAGE LAYOUT ══ */
        .page-wrap {
            max-width: 1280px;
            margin: 0 auto;
            padding: 44px 5% 80px;
            display: grid;
            grid-template-columns: 268px 1fr;
            gap: 32px;
            align-items: start;
        }

        /* ══ SIDEBAR ══ */
        .sidebar {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            padding: 24px 20px;
            position: sticky;
            top: 84px;
        }

        .sidebar-title {
            font-family: 'Fraunces', serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sidebar-title i {
            color: var(--teal);
            font-size: 0.9rem;
        }

        /* Filter toggle for mobile */
        .filter-toggle-btn {
            display: none;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            padding: 13px 18px;
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ink);
            cursor: pointer;
            margin-bottom: 16px;
        }

        .filter-toggle-btn i {
            color: var(--teal);
        }

        .filter-section {
            margin-bottom: 22px;
        }

        .filter-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--text-muted);
            margin-bottom: 12px;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 10px 14px 10px 36px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.86rem;
            color: var(--ink);
            outline: none;
            background: var(--smoke);
            transition: all 0.2s;
        }

        .search-box input:focus {
            border-color: var(--teal);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(13, 138, 138, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.78rem;
        }

        .sep {
            height: 1px;
            background: var(--border);
            margin: 4px 0 20px;
        }

        .check-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .check-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 8px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-size: 0.86rem;
            color: var(--text-mid);
            transition: all 0.15s;
            user-select: none;
        }

        .check-item:hover {
            background: var(--teal-pale);
            color: var(--ink);
        }

        .check-item input[type="checkbox"] {
            display: none;
        }

        .check-box {
            width: 17px;
            height: 17px;
            border: 2px solid #cdd5de;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.15s;
        }

        .check-item input:checked~.check-box {
            background: var(--teal);
            border-color: var(--teal);
        }

        .check-item input:checked~.check-box::after {
            content: '✓';
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
        }

        .count {
            margin-left: auto;
            font-size: 0.7rem;
            background: #eef0f3;
            color: var(--text-muted);
            padding: 2px 7px;
            border-radius: 8px;
        }

        /* Price range */
        .range-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--text-mid);
            margin-bottom: 10px;
        }

        .range-row strong {
            color: var(--teal);
            font-weight: 700;
        }

        input[type="range"] {
            width: 100%;
            -webkit-appearance: none;
            height: 4px;
            background: linear-gradient(to right, var(--teal) 60%, #dde2ea 60%);
            border-radius: 2px;
            cursor: pointer;
            accent-color: var(--teal);
        }

        /* Rating */
        .rating-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .rating-row {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 8px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-size: 0.82rem;
            color: var(--text-mid);
            transition: background 0.15s;
        }

        .rating-row:hover {
            background: var(--teal-pale);
            color: var(--ink);
        }

        .stars {
            color: var(--gold);
            font-size: 0.78rem;
            letter-spacing: 1px;
        }

        .btn-apply {
            width: 100%;
            background: var(--navy);
            color: #fff;
            border: none;
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            padding: 12px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s var(--ease);
            margin-top: 4px;
        }

        .btn-apply:hover {
            background: var(--teal);
            transform: translateY(-1px);
        }

        .btn-reset {
            width: 100%;
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.78rem;
            cursor: pointer;
            padding: 7px;
            margin-top: 6px;
            transition: color 0.15s;
        }

        .btn-reset:hover {
            color: var(--red);
        }

        /* ══ MAIN AREA ══ */
        .main-area {}

        /* Promo banner */
        .promo {
            background: linear-gradient(120deg, var(--navy) 0%, var(--navy-3) 100%);
            border-radius: var(--radius);
            padding: 24px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
            flex-wrap: wrap;
        }

        .promo::before {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(13, 138, 138, 0.18);
        }

        .promo-text {
            position: relative;
            z-index: 1;
        }

        .promo-text h3 {
            font-family: 'Fraunces', serif;
            font-size: 1.2rem;
            color: #fff;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .promo-text p {
            font-size: 0.84rem;
            color: rgba(255, 255, 255, 0.55);
        }

        .promo-text strong {
            color: var(--gold);
        }

        .btn-promo {
            background: var(--gold);
            color: var(--navy);
            font-weight: 700;
            font-size: 0.86rem;
            padding: 10px 22px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.2s;
            position: relative;
            z-index: 1;
            flex-shrink: 0;
        }

        .btn-promo:hover {
            background: #f0c040;
            transform: translateY(-1px);
        }

        /* Category tabs */
        .cat-tabs {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 4px;
            margin-bottom: 22px;
            scrollbar-width: none;
        }

        .cat-tabs::-webkit-scrollbar {
            display: none;
        }

        .cat-tab {
            white-space: nowrap;
            padding: 8px 17px;
            border: 1.5px solid var(--border);
            border-radius: 100px;
            background: var(--white);
            color: var(--text-mid);
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.82rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .cat-tab:hover {
            border-color: var(--teal);
            color: var(--teal);
        }

        .cat-tab.active {
            background: var(--navy);
            color: #fff;
            border-color: var(--navy);
        }

        /* Toolbar */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .count-label {
            font-size: 0.88rem;
            color: var(--text-mid);
        }

        .count-label strong {
            color: var(--ink);
            font-weight: 700;
        }

        .active-tags {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--teal-pale);
            border: 1px solid rgba(13, 138, 138, 0.2);
            color: var(--teal);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 4px 11px;
            border-radius: 100px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tag:hover {
            background: #fee;
            border-color: rgba(224, 48, 48, 0.2);
            color: var(--red);
        }

        .tag i {
            font-size: 0.6rem;
        }

        .toolbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sort-select {
            padding: 9px 32px 9px 13px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.84rem;
            color: var(--ink);
            background: var(--white);
            cursor: pointer;
            outline: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 10 10'%3E%3Cpath fill='%238a96a8' d='M5 7L1 3h8z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            transition: border-color 0.2s;
        }

        .sort-select:focus {
            border-color: var(--teal);
        }

        .view-toggle {
            display: flex;
            gap: 4px;
        }

        .view-btn {
            width: 36px;
            height: 36px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--white);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 0.82rem;
            transition: all 0.2s;
        }

        .view-btn.active,
        .view-btn:hover {
            border-color: var(--teal);
            color: var(--teal);
            background: var(--teal-pale);
        }

        /* ══ COURSES GRID ══ */
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(268px, 1fr));
            gap: 22px;
        }

        .course-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s var(--ease), box-shadow 0.3s var(--ease);
            position: relative;
        }

        .course-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
        }

        .course-card.featured {
            border: 2px solid var(--teal);
        }

        .card-img {
            position: relative;
            height: 185px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .course-card:hover .card-img img {
            transform: scale(1.07);
        }

        .card-overlay {
            position: absolute;
            inset: 0;
            background: rgba(10, 15, 30, 0.75);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s var(--ease);
        }

        .course-card:hover .card-overlay {
            opacity: 1;
        }

        .enroll-btn {
            background: var(--gold);
            color: var(--navy);
            font-weight: 700;
            font-size: 0.84rem;
            padding: 10px 24px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            transform: translateY(8px);
            transition: all 0.3s var(--ease);
            display: inline-block;
        }

        .course-card:hover .enroll-btn {
            transform: translateY(0);
        }

        .enroll-btn:hover {
            background: #f0c040;
        }

        .badge {
            position: absolute;
            top: 12px;
            left: 12px;
            font-size: 0.64rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 9px;
            border-radius: 100px;
            z-index: 1;
        }

        .badge-gold {
            background: var(--gold);
            color: var(--navy);
        }

        .badge-teal {
            background: var(--teal);
            color: #fff;
        }

        .badge-red {
            background: var(--red);
            color: #fff;
        }

        .badge-green {
            background: var(--green);
            color: #fff;
        }

        .wish-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
            width: 30px;
            height: 30px;
            background: rgba(255, 255, 255, 0.92);
            border-radius: 50%;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.76rem;
            color: var(--text-muted);
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }

        .wish-btn:hover,
        .wish-btn.active {
            color: var(--red);
        }

        .level-tag {
            position: absolute;
            bottom: 10px;
            right: 10px;
            z-index: 1;
            font-size: 0.62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: rgba(10, 15, 30, 0.7);
            color: rgba(255, 255, 255, 0.9);
            padding: 3px 8px;
            border-radius: var(--radius-sm);
        }

        .card-body {
            padding: 16px 18px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 7px;
        }

        .cat-pill {
            font-size: 0.66rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--teal);
            background: var(--teal-pale);
            padding: 3px 9px;
            border-radius: var(--radius-sm);
        }

        .rating {
            font-size: 0.76rem;
            color: var(--text-mid);
        }

        .rating .star {
            color: var(--gold);
        }

        .card-title {
            font-family: 'Fraunces', serif;
            font-size: 1rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.3;
            margin-bottom: 6px;
        }

        .card-desc {
            font-size: 0.78rem;
            color: var(--text-mid);
            line-height: 1.6;
            margin-bottom: 12px;
            flex: 1;
        }

        .instructor {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.75rem;
            color: var(--text-mid);
            margin-bottom: 12px;
        }

        .avatar {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--navy-3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.6rem;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 600;
            flex-shrink: 0;
        }

        .card-stats {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .card-stat {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 0.72rem;
            color: var(--text-mid);
        }

        .card-stat i {
            color: var(--teal);
            font-size: 0.65rem;
        }

        .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid #f0f0ee;
            padding-top: 12px;
            margin-top: auto;
        }

        .price del {
            font-size: 0.72rem;
            color: var(--text-muted);
            display: block;
        }

        .price strong {
            font-size: 1.15rem;
            color: var(--red);
            font-family: 'Fraunces', serif;
        }

        .free-tag {
            font-size: 1.05rem;
            color: var(--green);
            font-weight: 700;
            font-family: 'Fraunces', serif;
        }

        .students {
            font-size: 0.72rem;
            color: var(--text-mid);
        }

        .students i {
            color: var(--teal);
            margin-right: 3px;
        }

        /* ══ PAGINATION ══ */
        .pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 44px;
            flex-wrap: wrap;
        }

        .page-btn {
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--white);
            color: var(--text-mid);
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.86rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s;
            gap: 5px;
        }

        .page-btn:hover {
            border-color: var(--teal);
            color: var(--teal);
        }

        .page-btn.active {
            background: var(--navy);
            color: #fff;
            border-color: var(--navy);
        }

        .page-dot {
            border: none;
            color: var(--text-muted);
            cursor: default;
            background: transparent;
        }

        /* ══ REVEAL ANIMATION ══ */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.55s ease, transform 0.55s ease;
        }

        .reveal.in {
            opacity: 1;
            transform: translateY(0);
        }

        /* ══ RESPONSIVE BREAKPOINTS ══ */

        /* Tablet */
        @media (max-width: 1080px) {
            .page-wrap {
                grid-template-columns: 240px 1fr;
                gap: 24px;
            }
        }

        /* Small tablet / large mobile */
        @media (max-width: 860px) {

            .nav-links,
            .nav-sep,
            .nav-ghost,
            .nav-filled {
                display: none;
            }

            .hamburger {
                display: flex;
            }

            .page-wrap {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
                display: none;
            }

            .sidebar.mobile-open {
                display: block;
            }

            .filter-toggle-btn {
                display: flex;
            }

            .courses-grid {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            }
        }

        /* Mobile */
        @media (max-width: 560px) {
            .page-hero {
                padding: 96px 5% 44px;
            }

            .page-wrap {
                padding: 28px 4% 60px;
            }

            .courses-grid {
                grid-template-columns: 1fr;
            }

            .promo {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }

            .promo::before {
                display: none;
            }

            .btn-promo {
                width: 100%;
                text-align: center;
            }

            .toolbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .toolbar-right {
                width: 100%;
                justify-content: space-between;
            }

            .sort-select {
                flex: 1;
            }

            .pagination {
                gap: 4px;
            }

            .page-btn {
                min-width: 34px;
                height: 34px;
                font-size: 0.8rem;
            }
        }

        /* XS */
        @media (max-width: 380px) {
            .brand-name {
                display: none;
            }

            .hero-pills {
                gap: 7px;
            }

            .hero-pill {
                font-size: 0.72rem;
                padding: 5px 12px;
            }
        }
    </style>
</head>

<body>

    <!-- ══ NAVBAR ══ -->
    <nav class="navbar">
        <div class="nav-inner">
            <a href="#" class="nav-brand">
                <div class="brand-mark">EN</div>
                <span class="brand-name">Clickmartx</span>
            </a>

            <ul class="nav-links" style="list-style:none;display:flex;align-items:center;gap:2px;">
                <li><a href="#" class="nav-link">Home</a></li>
                <li><a href="#" class="nav-link active">Courses</a></li>
                <li><a href="#" class="nav-link">About</a></li>
                <li><a href="#" class="nav-link">Contact</a></li>
                <li>
                    <div class="nav-sep"></div>
                </li>
                <li><a href="#" class="nav-ghost">Login</a></li>
                <li style="margin-left:6px"><a href="#" class="nav-filled">Sign Up</a></li>
            </ul>

            <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- Mobile Nav -->
    <div class="mobile-nav" id="mobileNav">
        <a href="#" class="nav-link">Home</a>
        <a href="#" class="nav-link active">Courses</a>
        <a href="#" class="nav-link">About</a>
        <a href="#" class="nav-link">Contact</a>
        <div class="mobile-nav-actions">
            <a href="#" class="nav-link m-ghost">Login</a>
            <a href="#" class="nav-link m-filled">Sign Up</a>
        </div>
    </div>

    <!-- ══ HERO ══ -->
    <div class="page-hero">
        <div class="hero-shape hs1"></div>
        <div class="hero-shape hs2"></div>
        <div class="hero-inner">
            <nav class="breadcrumb">
                <a href="#">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span>All Courses</span>
            </nav>
            <h1>Explore All <em>Courses</em></h1>
            <p>Browse our full library of expert-led courses. Filter by category, level, or price to find your perfect match.</p>
            <div class="hero-pills">
                <div class="hero-pill"><i class="fas fa-book-open"></i> 120+ Courses</div>
                <div class="hero-pill"><i class="fas fa-chalkboard-teacher"></i> 40+ Instructors</div>
                <div class="hero-pill"><i class="fas fa-user-graduate"></i> 12K+ Students</div>
                <div class="hero-pill"><i class="fas fa-certificate"></i> Certified</div>
            </div>
        </div>
    </div>

    <!-- ══ PAGE BODY ══ -->
    <div class="page-wrap">

        <!-- ===== SIDEBAR ===== -->
        <aside>
            <button class="filter-toggle-btn" id="filterToggle">
                <span><i class="fas fa-sliders-h" style="color:var(--teal);margin-right:8px"></i>Filter Courses</span>
                <i class="fas fa-chevron-down" id="filterArrow"></i>
            </button>

            <div class="sidebar" id="sidebarEl">
                <div class="sidebar-title"><i class="fas fa-sliders-h"></i> Filter Courses</div>

                <!-- Search -->
                <div class="filter-section">
                    <span class="filter-label">Search</span>
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search courses…">
                    </div>
                </div>
                <div class="sep"></div>

                <!-- Category -->
                <div class="filter-section">
                    <span class="filter-label">Category</span>
                    <div class="check-list">
                        <label class="check-item"><input type="checkbox" checked>
                            <div class="check-box"></div>All Categories<span class="count">120</span>
                        </label>
                        <label class="check-item"><input type="checkbox">
                            <div class="check-box"></div>Web Development<span class="count">34</span>
                        </label>
                        <label class="check-item"><input type="checkbox">
                            <div class="check-box"></div>Mobile Dev<span class="count">18</span>
                        </label>
                        <label class="check-item"><input type="checkbox">
                            <div class="check-box"></div>Data Science & AI<span class="count">22</span>
                        </label>
                        <label class="check-item"><input type="checkbox">
                            <div class="check-box"></div>UI/UX Design<span class="count">16</span>
                        </label>
                        <label class="check-item"><input type="checkbox">
                            <div class="check-box"></div>Business<span class="count">20</span>
                        </label>
                        <label class="check-item"><input type="checkbox">
                            <div class="check-box"></div>Cybersecurity<span class="count">10</span>
                        </label>
                    </div>
                </div>
                <div class="sep"></div>

                <!-- Level -->
                <div class="filter-section">
                    <span class="filter-label">Level</span>
                    <div class="check-list">
                        <label class="check-item"><input type="checkbox">
                            <div class="check-box"></div>Beginner<span class="count">48</span>
                        </label>
                        <label class="check-item"><input type="checkbox">
                            <div class="check-box"></div>Intermediate<span class="count">44</span>
                        </label>
                        <label class="check-item"><input type="checkbox">
                            <div class="check-box"></div>Advanced<span class="count">28</span>
                        </label>
                    </div>
                </div>
                <div class="sep"></div>

                <!-- Price -->
                <div class="filter-section">
                    <span class="filter-label">Price Range</span>
                    <div class="range-row">
                        <span>$0</span>
                        <strong id="priceVal">up to $600</strong>
                    </div>
                    <input type="range" min="0" max="1000" value="600" id="priceRange">
                </div>
                <div class="sep"></div>

                <!-- Rating -->
                <div class="filter-section">
                    <span class="filter-label">Rating</span>
                    <div class="rating-list">
                        <div class="rating-row"><span class="stars">★★★★★</span> 5.0</div>
                        <div class="rating-row"><span class="stars">★★★★☆</span> 4.0 & up</div>
                        <div class="rating-row"><span class="stars">★★★☆☆</span> 3.0 & up</div>
                    </div>
                </div>
                <div class="sep"></div>

                <!-- Language -->
                <div class="filter-section">
                    <span class="filter-label">Language</span>
                    <div class="check-list">
                        <label class="check-item"><input type="checkbox" checked>
                            <div class="check-box"></div>English<span class="count">90</span>
                        </label>
                        <label class="check-item"><input type="checkbox">
                            <div class="check-box"></div>Arabic<span class="count">22</span>
                        </label>
                        <label class="check-item"><input type="checkbox">
                            <div class="check-box"></div>French<span class="count">8</span>
                        </label>
                    </div>
                </div>

                <button class="btn-apply"><i class="fas fa-filter"></i> Apply Filters</button>
                <button class="btn-reset">↺ Reset All</button>
            </div>
        </aside>

        <!-- ===== MAIN ===== -->
        <main class="main-area">

            <!-- Promo -->
            <div class="promo reveal">
                <div class="promo-text">
                    <h3>🎓 Limited Time Offer</h3>
                    <p>Get <strong>50% off</strong> on all courses this week. Use code <strong>EDUNOVA50</strong></p>
                </div>
                <a href="#" class="btn-promo">Claim Offer</a>
            </div>

            <!-- Category tabs -->
            <div class="cat-tabs">
                <button class="cat-tab active">All</button>
                <button class="cat-tab">Web Dev</button>
                <button class="cat-tab">Mobile</button>
                <button class="cat-tab">Data Science</button>
                <button class="cat-tab">UI/UX</button>
                <button class="cat-tab">Business</button>
                <button class="cat-tab">Cybersecurity</button>
                <button class="cat-tab">DevOps</button>
                <button class="cat-tab">Blockchain</button>
            </div>

            <!-- Toolbar -->
            <div class="toolbar">
                <div class="toolbar-left">
                    <span class="count-label">Showing <strong>24</strong> of <strong>120</strong> courses</span>
                    <div class="active-tags">
                        <span class="tag">Web Dev <i class="fas fa-times"></i></span>
                        <span class="tag">Beginner <i class="fas fa-times"></i></span>
                    </div>
                </div>
                <div class="toolbar-right">
                    <select class="sort-select">
                        <option>Most Popular</option>
                        <option>Newest First</option>
                        <option>Highest Rated</option>
                        <option>Price: Low–High</option>
                        <option>Price: High–Low</option>
                    </select>
                    <div class="view-toggle">
                        <button class="view-btn active" title="Grid"><i class="fas fa-th"></i></button>
                        <button class="view-btn" title="List"><i class="fas fa-list"></i></button>
                    </div>
                </div>
            </div>

            <!-- Courses grid -->
            <div class="courses-grid">

                <!-- Card 1 -->
                <div class="course-card reveal">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?w=400&q=80" alt="Flutter">
                        <div class="badge badge-gold">Bestseller</div>
                        <button class="wish-btn"><i class="far fa-heart"></i></button>
                        <div class="level-tag">Intermediate</div>
                        <div class="card-overlay"><a href="{{ route('coursedetails') }}" class="enroll-btn">Enroll Now</a></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta"><span class="cat-pill">Mobile Dev</span><span class="rating"><span class="star">★</span> 4.9 (1.2k)</span></div>
                        <h3 class="card-title">Flutter & Dart Masterclass</h3>
                        <p class="card-desc">Build stunning cross-platform apps from scratch with Flutter.</p>
                        <div class="instructor">
                            <div class="avatar">SA</div><span>by <strong>Sarah Ahmed</strong></span>
                        </div>
                        <div class="card-stats">
                            <span class="card-stat"><i class="fas fa-clock"></i> 28h</span>
                            <span class="card-stat"><i class="fas fa-play-circle"></i> 120 lessons</span>
                            <span class="card-stat"><i class="fas fa-certificate"></i> Cert</span>
                        </div>
                        <div class="card-footer">
                            <div class="price"><del>$2,000</del><strong>$200</strong></div>
                            <div class="students"><i class="fas fa-user-graduate"></i> 3.2k</div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 featured -->
                <div class="course-card featured reveal">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1593720213428-28a5b9e94613?w=400&q=80" alt="Laravel">
                        <div class="badge badge-teal">New</div>
                        <button class="wish-btn active"><i class="fas fa-heart"></i></button>
                        <div class="level-tag">Advanced</div>
                        <div class="card-overlay"><a href="{{ route('coursedetails') }}"  class="enroll-btn">Enroll Now</a></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta"><span class="cat-pill">Backend</span><span class="rating"><span class="star">★</span> 4.8 (2.1k)</span></div>
                        <h3 class="card-title">Laravel Full Stack Development</h3>
                        <p class="card-desc">Master Laravel — the most elegant PHP framework for modern web apps.</p>
                        <div class="instructor">
                            <div class="avatar">MK</div><span>by <strong>Mohamed Khalil</strong></span>
                        </div>
                        <div class="card-stats">
                            <span class="card-stat"><i class="fas fa-clock"></i> 36h</span>
                            <span class="card-stat"><i class="fas fa-play-circle"></i> 180 lessons</span>
                            <span class="card-stat"><i class="fas fa-certificate"></i> Cert</span>
                        </div>
                        <div class="card-footer">
                            <div class="price"><del>$2,000</del><strong>$200</strong></div>
                            <div class="students"><i class="fas fa-user-graduate"></i> 5.1k</div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="course-card reveal">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1526379095098-d400fd0bf935?w=400&q=80" alt="Python">
                        <div class="badge badge-red">🔥 Hot</div>
                        <button class="wish-btn"><i class="far fa-heart"></i></button>
                        <div class="level-tag">Beginner</div>
                        <div class="card-overlay"><a href="#" class="enroll-btn">Enroll Now</a></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta"><span class="cat-pill">Data Science</span><span class="rating"><span class="star">★</span> 4.7 (3.8k)</span></div>
                        <h3 class="card-title">Python for Data Science & AI</h3>
                        <p class="card-desc">From basics to machine learning — a complete Python roadmap.</p>
                        <div class="instructor">
                            <div class="avatar">LR</div><span>by <strong>Layla Rashid</strong></span>
                        </div>
                        <div class="card-stats">
                            <span class="card-stat"><i class="fas fa-clock"></i> 42h</span>
                            <span class="card-stat"><i class="fas fa-play-circle"></i> 210 lessons</span>
                            <span class="card-stat"><i class="fas fa-certificate"></i> Cert</span>
                        </div>
                        <div class="card-footer">
                            <div class="price"><del>$2,000</del><strong>$200</strong></div>
                            <div class="students"><i class="fas fa-user-graduate"></i> 7.8k</div>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="course-card reveal">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1561070791-2526d30994b5?w=400&q=80" alt="UI UX">
                        <div class="badge badge-gold">Popular</div>
                        <button class="wish-btn"><i class="far fa-heart"></i></button>
                        <div class="level-tag">Beginner</div>
                        <div class="card-overlay"><a href="{{ route('coursedetails') }}"  class="enroll-btn">Enroll Now</a></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta"><span class="cat-pill">UI/UX</span><span class="rating"><span class="star">★</span> 4.9 (890)</span></div>
                        <h3 class="card-title">UI/UX Design with Figma</h3>
                        <p class="card-desc">Design beautiful interfaces and user experiences using Figma from scratch.</p>
                        <div class="instructor">
                            <div class="avatar">DF</div><span>by <strong>Dana Farouq</strong></span>
                        </div>
                        <div class="card-stats">
                            <span class="card-stat"><i class="fas fa-clock"></i> 22h</span>
                            <span class="card-stat"><i class="fas fa-play-circle"></i> 95 lessons</span>
                            <span class="card-stat"><i class="fas fa-certificate"></i> Cert</span>
                        </div>
                        <div class="card-footer">
                            <div class="price"><del>$1,500</del><strong>$149</strong></div>
                            <div class="students"><i class="fas fa-user-graduate"></i> 2.4k</div>
                        </div>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="course-card reveal">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1614741118887-7a4ee193a5fa?w=400&q=80" alt="React">
                        <div class="badge badge-teal">New</div>
                        <button class="wish-btn"><i class="far fa-heart"></i></button>
                        <div class="level-tag">Intermediate</div>
                        <div class="card-overlay"><a href="{{ route('coursedetails') }}"  class="enroll-btn">Enroll Now</a></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta"><span class="cat-pill">Web Dev</span><span class="rating"><span class="star">★</span> 4.8 (1.5k)</span></div>
                        <h3 class="card-title">React.js — The Complete Guide</h3>
                        <p class="card-desc">Build modern React applications with hooks, context, and Redux.</p>
                        <div class="instructor">
                            <div class="avatar">AT</div><span>by <strong>Adam Tarek</strong></span>
                        </div>
                        <div class="card-stats">
                            <span class="card-stat"><i class="fas fa-clock"></i> 31h</span>
                            <span class="card-stat"><i class="fas fa-play-circle"></i> 145 lessons</span>
                            <span class="card-stat"><i class="fas fa-certificate"></i> Cert</span>
                        </div>
                        <div class="card-footer">
                            <div class="price"><del>$1,800</del><strong>$180</strong></div>
                            <div class="students"><i class="fas fa-user-graduate"></i> 4.3k</div>
                        </div>
                    </div>
                </div>

                <!-- Card 6 Free -->
                <div class="course-card reveal">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1618477388954-7852f32655ec?w=400&q=80" alt="Git">
                        <div class="badge badge-green">Free</div>
                        <button class="wish-btn"><i class="far fa-heart"></i></button>
                        <div class="level-tag">Beginner</div>
                        <div class="card-overlay"><a href="{{ route('coursedetails') }}"  class="enroll-btn">Enroll Free</a></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta"><span class="cat-pill">DevOps</span><span class="rating"><span class="star">★</span> 4.6 (3.1k)</span></div>
                        <h3 class="card-title">Git & GitHub — Full Bootcamp</h3>
                        <p class="card-desc">Master version control with Git and collaborate on GitHub like a pro.</p>
                        <div class="instructor">
                            <div class="avatar">HN</div><span>by <strong>Hana Nouri</strong></span>
                        </div>
                        <div class="card-stats">
                            <span class="card-stat"><i class="fas fa-clock"></i> 10h</span>
                            <span class="card-stat"><i class="fas fa-play-circle"></i> 58 lessons</span>
                            <span class="card-stat"><i class="fas fa-certificate"></i> Cert</span>
                        </div>
                        <div class="card-footer">
                            <div class="price"><span class="free-tag">Free</span></div>
                            <div class="students"><i class="fas fa-user-graduate"></i> 9.2k</div>
                        </div>
                    </div>
                </div>

                <!-- Card 7 -->
                <div class="course-card reveal">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?w=400&q=80" alt="Node.js">
                        <div class="badge badge-red">🔥 Hot</div>
                        <button class="wish-btn"><i class="far fa-heart"></i></button>
                        <div class="level-tag">Intermediate</div>
                        <div class="card-overlay"><a href="{{ route('coursedetails') }}"  class="enroll-btn">Enroll Now</a></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta"><span class="cat-pill">Backend</span><span class="rating"><span class="star">★</span> 4.7 (2.9k)</span></div>
                        <h3 class="card-title">Node.js & Express API Development</h3>
                        <p class="card-desc">Build scalable REST APIs with Node.js, Express, and MongoDB.</p>
                        <div class="instructor">
                            <div class="avatar">JM</div><span>by <strong>James Moore</strong></span>
                        </div>
                        <div class="card-stats">
                            <span class="card-stat"><i class="fas fa-clock"></i> 25h</span>
                            <span class="card-stat"><i class="fas fa-play-circle"></i> 112 lessons</span>
                            <span class="card-stat"><i class="fas fa-certificate"></i> Cert</span>
                        </div>
                        <div class="card-footer">
                            <div class="price"><del>$1,600</del><strong>$160</strong></div>
                            <div class="students"><i class="fas fa-user-graduate"></i> 6.1k</div>
                        </div>
                    </div>
                </div>

                <!-- Card 8 -->
                <div class="course-card reveal">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?w=400&q=80" alt="Cybersecurity">
                        <div class="badge badge-gold">Trending</div>
                        <button class="wish-btn"><i class="far fa-heart"></i></button>
                        <div class="level-tag">Advanced</div>
                        <div class="card-overlay"><a href="{{ route('coursedetails') }}"  class="enroll-btn">Enroll Now</a></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta"><span class="cat-pill">Cybersecurity</span><span class="rating"><span class="star">★</span> 4.9 (740)</span></div>
                        <h3 class="card-title">Ethical Hacking & Penetration Testing</h3>
                        <p class="card-desc">Learn ethical hacking from scratch and protect digital systems.</p>
                        <div class="instructor">
                            <div class="avatar">KW</div><span>by <strong>Karim Wahab</strong></span>
                        </div>
                        <div class="card-stats">
                            <span class="card-stat"><i class="fas fa-clock"></i> 38h</span>
                            <span class="card-stat"><i class="fas fa-play-circle"></i> 165 lessons</span>
                            <span class="card-stat"><i class="fas fa-certificate"></i> Cert</span>
                        </div>
                        <div class="card-footer">
                            <div class="price"><del>$2,500</del><strong>$249</strong></div>
                            <div class="students"><i class="fas fa-user-graduate"></i> 1.8k</div>
                        </div>
                    </div>
                </div>

                <!-- Card 9 -->
                <div class="course-card reveal">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=400&q=80" alt="iOS">
                        <div class="badge badge-teal">New</div>
                        <button class="wish-btn"><i class="far fa-heart"></i></button>
                        <div class="level-tag">Intermediate</div>
                        <div class="card-overlay"><a href="{{ route('coursedetails') }}"  class="enroll-btn">Enroll Now</a></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta"><span class="cat-pill">Mobile Dev</span><span class="rating"><span class="star">★</span> 4.8 (620)</span></div>
                        <h3 class="card-title">iOS Development with Swift & SwiftUI</h3>
                        <p class="card-desc">Create professional iOS apps using Swift and the SwiftUI framework.</p>
                        <div class="instructor">
                            <div class="avatar">NS</div><span>by <strong>Nour Said</strong></span>
                        </div>
                        <div class="card-stats">
                            <span class="card-stat"><i class="fas fa-clock"></i> 33h</span>
                            <span class="card-stat"><i class="fas fa-play-circle"></i> 138 lessons</span>
                            <span class="card-stat"><i class="fas fa-certificate"></i> Cert</span>
                        </div>
                        <div class="card-footer">
                            <div class="price"><del>$1,900</del><strong>$190</strong></div>
                            <div class="students"><i class="fas fa-user-graduate"></i> 2.1k</div>
                        </div>
                    </div>
                </div>

            </div><!-- /courses-grid -->

            <!-- Pagination -->
            <div class="pagination">
                <a href="#" class="page-btn"><i class="fas fa-chevron-left"></i> Prev</a>
                <a href="#" class="page-btn active">1</a>
                <a href="#" class="page-btn">2</a>
                <a href="#" class="page-btn">3</a>
                <span class="page-btn page-dot">…</span>
                <a href="#" class="page-btn">10</a>
                <a href="#" class="page-btn">Next <i class="fas fa-chevron-right"></i></a>
            </div>

        </main>
    </div><!-- /page-wrap -->

    <script>
        // Hamburger
        const ham = document.getElementById('hamburger');
        const mNav = document.getElementById('mobileNav');
        ham.addEventListener('click', () => {
            ham.classList.toggle('open');
            mNav.classList.toggle('open');
        });

        // Filter toggle (mobile)
        const filterToggle = document.getElementById('filterToggle');
        const sidebarEl = document.getElementById('sidebarEl');
        const filterArrow = document.getElementById('filterArrow');
        if (filterToggle) {
            filterToggle.addEventListener('click', () => {
                sidebarEl.classList.toggle('mobile-open');
                filterArrow.style.transform = sidebarEl.classList.contains('mobile-open') ? 'rotate(180deg)' : '';
            });
        }

        // Price range
        const pr = document.getElementById('priceRange');
        const pv = document.getElementById('priceVal');
        if (pr) pr.addEventListener('input', () => {
            pv.textContent = 'up to $' + pr.value;
            const pct = (pr.value / pr.max) * 100;
            pr.style.background = `linear-gradient(to right, var(--teal) ${pct}%, #dde2ea ${pct}%)`;
        });

        // Category tabs
        document.querySelectorAll('.cat-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.cat-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // View toggle
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Wishlist
        document.querySelectorAll('.wish-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                this.classList.toggle('active');
                const i = this.querySelector('i');
                i.classList.toggle('far');
                i.classList.toggle('fas');
            });
        });

        // Tag remove
        document.querySelectorAll('.tag').forEach(tag => {
            tag.addEventListener('click', function() {
                this.style.opacity = '0';
                this.style.transform = 'scale(0.8)';
                this.style.transition = 'all 0.2s';
                setTimeout(() => this.remove(), 200);
            });
        });

        // Scroll reveal
        const obs = new IntersectionObserver((entries) => {
            entries.forEach((e, i) => {
                if (e.isIntersecting) {
                    setTimeout(() => e.target.classList.add('in'), i * 70);
                    obs.unobserve(e.target);
                }
            });
        }, {
            threshold: 0.07
        });

        document.querySelectorAll('.reveal').forEach(el => obs.observe(el));
    </script>
</body>

</html>