<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Full Stack Development — Clickmartx</title>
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
            --teal-l: #12b5b5;
            --teal-pale: #e4f6f6;
            --gold: #e0a030;
            --gold-pale: #fdf4e0;
            --red: #e03030;
            --green: #18a060;
            --smoke: #f8f6f1;
            --paper: #faf9f6;
            --white: #ffffff;
            --ink: #0f1117;
            --mid: #4a5568;
            --muted: #8a96a8;
            --border: #e8e4dc;
            --radius: 14px;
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
            border-radius: 8px;
            transition: all 0.2s;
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
            border-radius: 8px;
            transition: all 0.2s;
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
            border-radius: 8px;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .nav-filled:hover {
            background: #f0b840;
            transform: translateY(-1px);
        }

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
            border-radius: 8px;
            transition: all 0.2s;
        }

        .mobile-nav a:hover {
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

        .m-ghost {
            border: 1.5px solid rgba(255, 255, 255, 0.25);
            border-radius: 8px;
        }

        .m-filled {
            background: var(--gold);
            color: var(--navy) !important;
            font-weight: 700;
            border-radius: 8px;
        }

        /* ══ HERO BANNER ══ */
        .course-hero {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-3) 55%, rgba(13, 138, 138, 0.35) 100%);
            padding: 88px 5% 0;
            position: relative;
            overflow: hidden;
        }

        .hero-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.18;
            pointer-events: none;
        }

        .hb1 {
            width: 500px;
            height: 500px;
            background: var(--teal);
            top: -180px;
            right: -60px;
        }

        .hb2 {
            width: 280px;
            height: 280px;
            background: var(--gold);
            bottom: -80px;
            left: 5%;
        }

        .hero-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 48px;
            align-items: end;
            position: relative;
            z-index: 1;
            padding-bottom: 0;
        }

        .hero-left {
            padding-bottom: 48px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.76rem;
            color: rgba(255, 255, 255, 0.4);
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .breadcrumb a {
            color: var(--gold);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb i {
            font-size: 0.5rem;
        }

        .hero-badges {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .hbadge {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 4px 12px;
            border-radius: 100px;
        }

        .hbadge-teal {
            background: rgba(13, 138, 138, 0.25);
            color: #4dd8d8;
            border: 1px solid rgba(13, 138, 138, 0.4);
        }

        .hbadge-gold {
            background: rgba(224, 160, 48, 0.2);
            color: var(--gold);
            border: 1px solid rgba(224, 160, 48, 0.35);
        }

        .hbadge-red {
            background: rgba(224, 48, 48, 0.2);
            color: #f06060;
            border: 1px solid rgba(224, 48, 48, 0.35);
        }

        .hero-title {
            font-family: 'Fraunces', serif;
            font-size: clamp(1.9rem, 3.5vw, 3rem);
            font-weight: 900;
            color: #fff;
            line-height: 1.1;
            letter-spacing: -1.5px;
            margin-bottom: 16px;
        }

        .hero-title em {
            font-style: italic;
            color: var(--gold);
            font-weight: 400;
        }

        .hero-desc {
            font-size: 0.97rem;
            color: rgba(255, 255, 255, 0.55);
            line-height: 1.75;
            font-weight: 300;
            max-width: 560px;
            margin-bottom: 28px;
        }

        .hero-meta {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .hmeta {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.65);
        }

        .hmeta i {
            color: var(--gold);
            font-size: 0.78rem;
        }

        .hmeta .stars {
            color: var(--gold);
            letter-spacing: 1px;
            font-size: 0.75rem;
        }

        .hero-instructor {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 12px 16px;
            width: fit-content;
        }

        .instr-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal), #0aa0c0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fraunces', serif;
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .instr-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #fff;
        }

        .instr-role {
            font-size: 0.73rem;
            color: rgba(255, 255, 255, 0.45);
            margin-top: 2px;
        }

        /* ══ STICKY ENROLL CARD ══ */
        .enroll-card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 24px 64px rgba(10, 15, 30, 0.3);
            position: relative;
            align-self: end;
            margin-bottom: -1px;
        }

        .card-preview {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .card-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-preview-overlay {
            position: absolute;
            inset: 0;
            background: rgba(10, 15, 30, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .play-btn {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: none;
            font-size: 1.1rem;
            color: var(--navy);
            transition: all 0.2s var(--ease);
            padding-left: 4px;
        }

        .play-btn:hover {
            transform: scale(1.1);
            background: #fff;
        }

        .card-body {
            padding: 22px 22px 26px;
        }

        .price-row {
            display: flex;
            align-items: baseline;
            gap: 10px;
            margin-bottom: 6px;
        }

        .price-now {
            font-family: 'Fraunces', serif;
            font-size: 2rem;
            font-weight: 900;
            color: var(--ink);
            letter-spacing: -1px;
        }

        .price-old {
            font-size: 0.95rem;
            color: var(--muted);
            text-decoration: line-through;
        }

        .price-off {
            font-size: 0.72rem;
            font-weight: 700;
            background: #fff0e0;
            color: var(--gold);
            border: 1px solid rgba(224, 160, 48, 0.3);
            padding: 2px 8px;
            border-radius: 100px;
        }

        .price-note {
            font-size: 0.76rem;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .btn-enroll {
            width: 100%;
            background: var(--navy);
            color: #fff;
            border: none;
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.97rem;
            font-weight: 700;
            padding: 15px;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: all 0.25s var(--ease);
            margin-bottom: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-enroll::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.07), transparent);
            transform: translateX(-100%);
            transition: transform 0.5s var(--ease);
        }

        .btn-enroll:hover::before {
            transform: translateX(100%);
        }

        .btn-enroll:hover {
            background: var(--teal);
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(13, 138, 138, 0.3);
        }

        .btn-wish {
            width: 100%;
            background: transparent;
            color: var(--mid);
            border: 1.5px solid var(--border);
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            margin-bottom: 20px;
        }

        .btn-wish:hover {
            border-color: var(--red);
            color: var(--red);
            background: #fff5f5;
        }

        .card-includes {
            border-top: 1px solid var(--border);
            padding-top: 18px;
        }

        .includes-title {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .include-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.83rem;
            color: var(--mid);
            padding: 5px 0;
        }

        .include-item i {
            color: var(--teal);
            font-size: 0.78rem;
            width: 14px;
            text-align: center;
            flex-shrink: 0;
        }

        .card-guarantee {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--teal-pale);
            border: 1px solid rgba(13, 138, 138, 0.15);
            border-radius: 10px;
            padding: 11px 14px;
            margin-top: 16px;
            font-size: 0.78rem;
            color: var(--teal);
        }

        .card-guarantee i {
            flex-shrink: 0;
        }

        /* ══ MAIN CONTENT ══ */
        .page-body {
            max-width: 1280px;
            margin: 0 auto;
            padding: 44px 5% 80px;
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 48px;
            align-items: start;
        }

        .sticky-card-wrap {
            position: sticky;
            top: 84px;
        }

        /* Floating enroll (desktop sidebar) */
        .sidebar-enroll-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: var(--shadow-lg, 0 16px 48px rgba(10, 15, 30, 0.12));
        }

        .sec-preview {
            position: relative;
            height: 180px;
            overflow: hidden;
        }

        .sec-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sec-overlay {
            position: absolute;
            inset: 0;
            background: rgba(10, 15, 30, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sec-body {
            padding: 20px 20px 24px;
        }

        /* ══ SECTION BLOCKS ══ */
        .section {
            margin-bottom: 44px;
        }

        .section-title {
            font-family: 'Fraunces', serif;
            font-size: 1.5rem;
            font-weight: 900;
            color: var(--ink);
            letter-spacing: -0.5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        /* What you'll learn */
        .learn-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .learn-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 0.85rem;
            color: var(--mid);
            line-height: 1.5;
        }

        .learn-item i {
            color: var(--teal);
            margin-top: 2px;
            flex-shrink: 0;
            font-size: 0.78rem;
        }

        /* Requirements */
        .req-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .req-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.88rem;
            color: var(--mid);
            line-height: 1.5;
        }

        .req-item::before {
            content: '◆';
            color: var(--teal);
            font-size: 0.5rem;
            margin-top: 5px;
            flex-shrink: 0;
        }

        /* Curriculum */
        .curriculum {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }

        .curr-section {
            border-bottom: 1px solid var(--border);
        }

        .curr-section:last-child {
            border-bottom: none;
        }

        .curr-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            cursor: pointer;
            background: var(--white);
            transition: background 0.15s;
            gap: 12px;
        }

        .curr-header:hover {
            background: var(--smoke);
        }

        .curr-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            min-width: 0;
        }

        .curr-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--navy-3);
            color: rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .curr-title-text {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ink);
        }

        .curr-meta {
            font-size: 0.75rem;
            color: var(--muted);
            margin-top: 2px;
        }

        .curr-header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .curr-count {
            font-size: 0.75rem;
            color: var(--muted);
            white-space: nowrap;
        }

        .curr-arrow {
            color: var(--muted);
            font-size: 0.75rem;
            transition: transform 0.25s;
        }

        .curr-section.open .curr-arrow {
            transform: rotate(180deg);
        }

        .curr-lessons {
            display: none;
            border-top: 1px solid var(--border);
        }

        .curr-section.open .curr-lessons {
            display: block;
        }

        .lesson {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 20px 11px 28px;
            border-bottom: 1px solid #f4f2ee;
            transition: background 0.15s;
        }

        .lesson:last-child {
            border-bottom: none;
        }

        .lesson:hover {
            background: var(--smoke);
        }

        .lesson-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.7rem;
        }

        .l-video {
            background: var(--teal-pale);
            color: var(--teal);
        }

        .l-doc {
            background: var(--gold-pale);
            color: var(--gold);
        }

        .l-quiz {
            background: #f0e8ff;
            color: #7c3aed;
        }

        .lesson-title {
            flex: 1;
            font-size: 0.84rem;
            color: var(--mid);
            min-width: 0;
        }

        .lesson-free {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            background: var(--teal-pale);
            color: var(--teal);
            padding: 2px 7px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .lesson-dur {
            font-size: 0.76rem;
            color: var(--muted);
            white-space: nowrap;
            margin-left: 8px;
        }

        .lesson-playable {
            cursor: pointer;
        }

        .lesson-video-wrap {
            display: none;
            padding: 0 20px 16px 52px;
            background: var(--white);
        }

        .lesson-video-wrap.open {
            display: block;
        }

        .lesson-video {
            width: 100%;
            max-width: 720px;
            border-radius: 10px;
            background: #000;
            display: block;
        }

        /* Reviews */
        .review-summary {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 32px;
            align-items: center;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px;
            margin-bottom: 24px;
        }

        .big-score {
            text-align: center;
        }

        .big-score .num {
            font-family: 'Fraunces', serif;
            font-size: 4rem;
            font-weight: 900;
            color: var(--ink);
            line-height: 1;
            letter-spacing: -2px;
        }

        .big-score .stars {
            color: var(--gold);
            font-size: 1rem;
            letter-spacing: 2px;
            margin: 6px 0;
        }

        .big-score .label {
            font-size: 0.76rem;
            color: var(--muted);
        }

        .score-bars {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .bar-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.78rem;
        }

        .bar-label {
            color: var(--muted);
            width: 14px;
            text-align: right;
            flex-shrink: 0;
        }

        .bar-track {
            flex: 1;
            height: 7px;
            background: #eee;
            border-radius: 4px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            border-radius: 4px;
            background: linear-gradient(90deg, var(--gold), #f0c060);
        }

        .bar-pct {
            color: var(--muted);
            width: 30px;
            flex-shrink: 0;
        }

        .reviews-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .review-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 22px;
        }

        .review-top {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 12px;
        }

        .rav {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--navy-3), #2a3a5e);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fraunces', serif;
            font-size: 0.88rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.8);
            flex-shrink: 0;
        }

        .rname {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--ink);
        }

        .rdate {
            font-size: 0.73rem;
            color: var(--muted);
            margin-top: 2px;
        }

        .rstars {
            color: var(--gold);
            font-size: 0.8rem;
            margin-left: auto;
            letter-spacing: 1px;
        }

        .rbody {
            font-size: 0.86rem;
            color: var(--mid);
            line-height: 1.7;
        }

        /* Instructor section */
        .instructor-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px;
        }

        .instr-top {
            display: flex;
            gap: 20px;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .instr-big-av {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal), #0aa0c0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fraunces', serif;
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
            flex-shrink: 0;
        }

        .instr-info-name {
            font-family: 'Fraunces', serif;
            font-size: 1.4rem;
            font-weight: 900;
            color: var(--ink);
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }

        .instr-info-role {
            font-size: 0.86rem;
            color: var(--muted);
        }

        .instr-stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .istat {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            color: var(--mid);
        }

        .istat i {
            color: var(--teal);
            font-size: 0.78rem;
        }

        .instr-bio {
            font-size: 0.88rem;
            color: var(--mid);
            line-height: 1.75;
        }

        /* Related courses */
        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 16px;
        }

        .rel-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.25s var(--ease), box-shadow 0.25s var(--ease);
            text-decoration: none;
        }

        .rel-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 36px rgba(10, 15, 30, 0.12);
        }

        .rel-img {
            height: 130px;
            overflow: hidden;
        }

        .rel-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .rel-card:hover .rel-img img {
            transform: scale(1.05);
        }

        .rel-body {
            padding: 12px 14px;
        }

        .rel-cat {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--teal);
            margin-bottom: 5px;
        }

        .rel-title {
            font-family: 'Fraunces', serif;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.3;
            margin-bottom: 8px;
        }

        .rel-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .rel-rating {
            font-size: 0.73rem;
            color: var(--mid);
        }

        .rel-rating .s {
            color: var(--gold);
        }

        .rel-price {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--red);
            font-family: 'Fraunces', serif;
        }

        /* Stats strip */
        .stats-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            background: var(--white);
            margin-bottom: 44px;
        }

        .stat-box {
            padding: 20px 16px;
            border-right: 1px solid var(--border);
            text-align: center;
        }

        .stat-box:last-child {
            border-right: none;
        }

        .stat-val {
            font-family: 'Fraunces', serif;
            font-size: 1.6rem;
            font-weight: 900;
            color: var(--ink);
            letter-spacing: -0.5px;
            display: block;
        }

        .stat-lbl {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--muted);
            margin-top: 3px;
            display: block;
        }

        /* Mobile enroll bar */
        .mobile-enroll-bar {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--white);
            border-top: 1px solid var(--border);
            padding: 14px 5%;
            gap: 12px;
            z-index: 900;
            align-items: center;
            box-shadow: 0 -8px 24px rgba(10, 15, 30, 0.1);
        }

        .mb-price {
            display: flex;
            flex-direction: column;
        }

        .mb-now {
            font-family: 'Fraunces', serif;
            font-size: 1.4rem;
            font-weight: 900;
            color: var(--ink);
            line-height: 1;
            letter-spacing: -0.5px;
        }

        .mb-old {
            font-size: 0.75rem;
            color: var(--muted);
            text-decoration: line-through;
        }

        .mb-enroll {
            flex: 1;
            background: var(--navy);
            color: #fff;
            border: none;
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.94rem;
            font-weight: 700;
            padding: 13px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }

        .mb-enroll:hover {
            background: var(--teal);
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 0;
            border-bottom: 2px solid var(--border);
            margin-bottom: 32px;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .tabs::-webkit-scrollbar {
            display: none;
        }

        .tab-btn {
            padding: 12px 20px;
            background: none;
            border: none;
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--muted);
            cursor: pointer;
            white-space: nowrap;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            transition: all 0.2s;
        }

        .tab-btn.active {
            color: var(--teal);
            border-bottom-color: var(--teal);
        }

        .tab-btn:hover {
            color: var(--ink);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Reveal */
        .reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .reveal.in {
            opacity: 1;
            transform: translateY(0);
        }

        /* ══ RESPONSIVE ══ */
        @media (max-width: 1080px) {
            .hero-inner {
                grid-template-columns: 1fr 340px;
                gap: 32px;
            }

            .page-body {
                grid-template-columns: 1fr 340px;
                gap: 32px;
            }
        }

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

            .hero-inner {
                grid-template-columns: 1fr;
            }

            .enroll-card {
                display: none;
            }

            /* hide hero card on mobile */

            .page-body {
                grid-template-columns: 1fr;
            }

            .sticky-card-wrap {
                display: none;
            }

            /* sidebar card hidden, use bottom bar */
            .mobile-enroll-bar {
                display: flex;
            }

            body {
                padding-bottom: 80px;
            }

            .stats-strip {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats-strip .stat-box:nth-child(2) {
                border-right: none;
            }

            .stats-strip .stat-box:nth-child(3) {
                border-top: 1px solid var(--border);
            }

            .stats-strip .stat-box:nth-child(4) {
                border-top: 1px solid var(--border);
                border-right: none;
            }

            .learn-grid {
                grid-template-columns: 1fr;
            }

            .review-summary {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        @media (max-width: 560px) {
            .course-hero {
                padding: 80px 4% 0;
            }

            .page-body {
                padding: 28px 4% 90px;
            }

            .hero-left {
                padding-bottom: 32px;
            }

            .hero-meta {
                gap: 14px;
            }

            .related-grid {
                grid-template-columns: 1fr 1fr;
            }

            .tab-btn {
                padding: 10px 14px;
                font-size: 0.82rem;
            }
        }

        @media (max-width: 380px) {
            .brand-name {
                display: none;
            }

            .related-grid {
                grid-template-columns: 1fr;
            }

            .hero-title {
                font-size: 1.7rem;
            }
        }
    </style>
</head>

<body>

    <!-- ══ NAVBAR ══ -->
    <nav class="navbar">
        <div class="nav-inner">
            <a href="courses.html" class="nav-brand">
                <div class="brand-mark">EN</div>
                <span class="brand-name">Clickmartx</span>
            </a>
            <ul class="nav-links">
                <li><a href="#" class="nav-link">Home</a></li>
                <li><a href="courses.html" class="nav-link active">Courses</a></li>
                <li><a href="#" class="nav-link">About</a></li>
                <li><a href="#" class="nav-link">Contact</a></li>
                <li>
                    <div class="nav-sep"></div>
                </li>
                <li><a href="#" class="nav-ghost">Login</a></li>
                <li style="margin-left:6px"><a href="#" class="nav-filled">Sign Up</a></li>
            </ul>
            <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
        </div>
    </nav>

    <div class="mobile-nav" id="mobileNav">
        <a href="#">Home</a>
        <a href="courses.html" class="active">Courses</a>
        <a href="#">About</a>
        <a href="#">Contact</a>
        <div class="mobile-nav-actions">
            <a href="#" class="m-ghost">Login</a>
            <a href="#" class="m-filled">Sign Up</a>
        </div>
    </div>

    <!-- ══ HERO ══ -->
    <div class="course-hero">
        <div class="hero-blob hb1"></div>
        <div class="hero-blob hb2"></div>

        <div class="hero-inner">
            <div class="hero-left">
                <nav class="breadcrumb">
                    <a href="#">Home</a><i class="fas fa-chevron-right"></i>
                    <a href="courses.html">Courses</a><i class="fas fa-chevron-right"></i>
                    <span>Laravel Full Stack</span>
                </nav>

                <div class="hero-badges">
                    <span class="hbadge hbadge-teal">Backend</span>
                    <span class="hbadge hbadge-gold">Bestseller</span>
                    <span class="hbadge hbadge-red">Advanced</span>
                </div>

                <h1 class="hero-title">Laravel Full Stack<br><em>Development</em> Masterclass</h1>

                <p class="hero-desc">
                    Master the most elegant PHP framework for modern web apps. Build full-featured applications with auth, queues, APIs, Livewire, and deployment — from zero to production.
                </p>

                <div class="hero-meta">
                    <div class="hmeta"><span class="stars">★★★★★</span>&nbsp; <strong style="color:#fff">4.8</strong>&nbsp;<span style="color:rgba(255,255,255,0.4)">(2,134 reviews)</span></div>
                    <div class="hmeta"><i class="fas fa-user-graduate"></i> 5,120 students</div>
                    <div class="hmeta"><i class="fas fa-clock"></i> Last updated Apr 2025</div>
                    <div class="hmeta"><i class="fas fa-language"></i> English, Arabic</div>
                </div>

                <div class="hero-instructor">
                    <div class="instr-avatar">MK</div>
                    <div>
                        <div class="instr-name">Mohamed Khalil</div>
                        <div class="instr-role">Senior Laravel Developer · 4.9 ★ instructor</div>
                    </div>
                </div>
            </div>

            <!-- Enroll card (desktop hero, hides on mobile) -->
            <div class="enroll-card">
                <div class="card-preview">
                    <img src="https://images.unsplash.com/photo-1593720213428-28a5b9e94613?w=600&q=80" alt="Course preview">
                    <div class="card-preview-overlay">
                        <button class="play-btn"><i class="fas fa-play"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="price-row">
                        <span class="price-now">$200</span>
                        <span class="price-old">$2,000</span>
                        <span class="price-off">90% OFF</span>
                    </div>
                    <p class="price-note">⏰ <strong>2 days</strong> left at this price!</p>
                    <a class="btn-enroll" href="{{ route('managecourse', ['page' => 'payment']) }}"><i class="fas fa-bolt"></i> Enroll Now</a>
                    <button class="btn-wish"><i class="far fa-heart"></i> Add to Wishlist</button>
                    <div class="card-includes">
                        <div class="includes-title">This course includes</div>
                        <div class="include-item"><i class="fas fa-video"></i> 36h on-demand video</div>
                        <div class="include-item"><i class="fas fa-file-code"></i> 48 downloadable resources</div>
                        <div class="include-item"><i class="fas fa-infinity"></i> Full lifetime access</div>
                        <div class="include-item"><i class="fas fa-mobile-alt"></i> Access on mobile & desktop</div>
                        <div class="include-item"><i class="fas fa-certificate"></i> Certificate of completion</div>
                    </div>
                    <div class="card-guarantee">
                        <i class="fas fa-shield-alt"></i>
                        <span>30-Day Money-Back Guarantee — full refund, no questions asked.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══ PAGE BODY ══ -->
    <div class="page-body">
        <main>

            <!-- Stats strip -->
            <div class="stats-strip reveal">
                <div class="stat-box"><span class="stat-val">180</span><span class="stat-lbl">Lessons</span></div>
                <div class="stat-box"><span class="stat-val">36h</span><span class="stat-lbl">Video Content</span></div>
                <div class="stat-box"><span class="stat-val">5.1K</span><span class="stat-lbl">Students</span></div>
                <div class="stat-box"><span class="stat-val">4.8★</span><span class="stat-lbl">Rating</span></div>
            </div>

            <!-- Tabs -->
            <div class="tabs" role="tablist">
                <button class="tab-btn active" data-tab="overview">Overview</button>
                <button class="tab-btn" data-tab="curriculum">Curriculum</button>
                <button class="tab-btn" data-tab="instructor">Instructor</button>
                <button class="tab-btn" data-tab="reviews">Reviews</button>
                <button class="tab-btn" data-tab="related">Related</button>
            </div>

            <!-- ── OVERVIEW ── -->
            <div class="tab-content active" id="tab-overview">

                <div class="section reveal">
                    <h2 class="section-title">What you'll learn</h2>
                    <div class="learn-grid">
                        <div class="learn-item"><i class="fas fa-check-circle"></i> Build complete Laravel applications from scratch</div>
                        <div class="learn-item"><i class="fas fa-check-circle"></i> Master Eloquent ORM and database relationships</div>
                        <div class="learn-item"><i class="fas fa-check-circle"></i> Implement authentication with Laravel Breeze & Sanctum</div>
                        <div class="learn-item"><i class="fas fa-check-circle"></i> Create RESTful APIs consumed by Vue.js & React</div>
                        <div class="learn-item"><i class="fas fa-check-circle"></i> Use Livewire for reactive UIs without writing JavaScript</div>
                        <div class="learn-item"><i class="fas fa-check-circle"></i> Deploy to production with Laravel Forge & Envoyer</div>
                        <div class="learn-item"><i class="fas fa-check-circle"></i> Write automated tests with PHPUnit & Pest</div>
                        <div class="learn-item"><i class="fas fa-check-circle"></i> Manage queues, events, and background jobs</div>
                        <div class="learn-item"><i class="fas fa-check-circle"></i> Integrate payment gateways (Stripe & PayPal)</div>
                        <div class="learn-item"><i class="fas fa-check-circle"></i> Optimize performance with caching & indexing</div>
                    </div>
                </div>

                <div class="section reveal">
                    <h2 class="section-title">Requirements</h2>
                    <div class="req-list">
                        <div class="req-item">Solid understanding of PHP fundamentals (variables, functions, OOP)</div>
                        <div class="req-item">Basic knowledge of HTML, CSS, and JavaScript</div>
                        <div class="req-item">Familiarity with MySQL or any relational database</div>
                        <div class="req-item">A computer with PHP 8.2+ and Composer installed (setup guide included)</div>
                        <div class="req-item">No prior Laravel experience needed — we start from zero</div>
                    </div>
                </div>

                <div class="section reveal">
                    <h2 class="section-title">Course Description</h2>
                    <p style="font-size:0.92rem;color:var(--mid);line-height:1.8;margin-bottom:14px">
                        This is the most comprehensive Laravel course available online. With <strong>36 hours</strong> of HD video content, real-world projects, and hands-on exercises, you'll go from PHP developer to confident full-stack engineer.
                    </p>
                    <p style="font-size:0.92rem;color:var(--mid);line-height:1.8;margin-bottom:14px">
                        We cover everything you need: routing, middleware, Blade templates, Eloquent ORM, form validation, file uploads, email, notifications, queues, events, and so much more. Every concept is reinforced with a project you can add to your portfolio.
                    </p>
                    <p style="font-size:0.92rem;color:var(--mid);line-height:1.8">
                        By the end of this course you'll have built three full production-ready apps: a multi-tenant SaaS, a REST API with mobile client, and a real-time chat app using Laravel Echo and Pusher.
                    </p>
                </div>

            </div>

            <!-- ── CURRICULUM ── -->
            <div class="tab-content" id="tab-curriculum">
                <div class="section reveal">
                    @if(!empty($course) && $course->lessons->count())
                        @php $videoCount = $course->lessons->whereNotNull('video_path')->count(); @endphp
                        <p style="font-size:0.86rem;color:var(--muted);margin-bottom:20px">{{ $course->lessons->count() }} {{ \Illuminate\Support\Str::plural('lesson', $course->lessons->count()) }} · {{ $videoCount }} {{ \Illuminate\Support\Str::plural('video', $videoCount) }}</p>

                        <div class="curriculum">
                            <div class="curr-section open">
                                <div class="curr-header" onclick="toggleSection(this)">
                                    <div class="curr-header-left">
                                        <div class="curr-num">1</div>
                                        <div>
                                            <div class="curr-title-text">{{ $course->Course_Title ?: 'Course Curriculum' }}</div>
                                            <div class="curr-meta">{{ $course->Category ?: 'All lessons in this course' }}</div>
                                        </div>
                                    </div>
                                    <div class="curr-header-right">
                                        <span class="curr-count">{{ $course->lessons->count() }} {{ \Illuminate\Support\Str::plural('lesson', $course->lessons->count()) }}</span>
                                        <i class="fas fa-chevron-down curr-arrow"></i>
                                    </div>
                                </div>
                                <div class="curr-lessons">
                                    @foreach($course->lessons as $lesson)
                                        @php $hasVideo = !empty($lesson->video_path); @endphp
                                        <div class="lesson @if($hasVideo)lesson-playable @endif" @if($hasVideo)onclick="toggleLessonVideo(this)"@endif>
                                            <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">{{ $lesson->title ?: 'Lesson '.$loop->iteration }}</span>@if(($lesson->access ?? '') === 'Free')<span class="lesson-free">Free</span>@endif<span class="lesson-dur" style="margin-left:auto">{{ $lesson->duration ?: ($hasVideo ? 'Video' : '—') }}</span>
                                        </div>
                                        @if($hasVideo)
                                        <div class="lesson-video-wrap">
                                            <video class="lesson-video" controls preload="none" src="{{ asset('storage/'.$lesson->video_path) }}">
                                                Your browser does not support the video tag.
                                            </video>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @elseif(!empty($course))
                        <p style="font-size:0.86rem;color:var(--muted);margin-bottom:20px">No lessons have been added to this course yet.</p>
                    @else
                    <p style="font-size:0.86rem;color:var(--muted);margin-bottom:20px">12 sections · 180 lessons · 36h 14m total length</p>

                    <div class="curriculum">

                        <!-- Section 1 -->
                        <div class="curr-section open">
                            <div class="curr-header" onclick="toggleSection(this)">
                                <div class="curr-header-left">
                                    <div class="curr-num">1</div>
                                    <div>
                                        <div class="curr-title-text">Getting Started with Laravel</div>
                                        <div class="curr-meta">Introduction & environment setup</div>
                                    </div>
                                </div>
                                <div class="curr-header-right">
                                    <span class="curr-count">8 lessons · 1h 20m</span>
                                    <i class="fas fa-chevron-down curr-arrow"></i>
                                </div>
                            </div>
                            <div class="curr-lessons">
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Welcome & Course Overview</span><span class="lesson-free">Free</span><span class="lesson-dur">5:00</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Installing PHP, Composer & Laravel</span><span class="lesson-free">Free</span><span class="lesson-dur">12:30</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Laravel Project Structure Deep Dive</span><span class="lesson-dur" style="margin-left:auto">18:15</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Routing Fundamentals</span><span class="lesson-dur" style="margin-left:auto">14:00</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-doc"><i class="fas fa-file-alt"></i></div><span class="lesson-title">Section 1 — Cheat Sheet (PDF)</span><span class="lesson-dur" style="margin-left:auto">Resource</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-quiz"><i class="fas fa-question"></i></div><span class="lesson-title">Quiz: Laravel Basics</span><span class="lesson-dur" style="margin-left:auto">10 Qs</span>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2 -->
                        <div class="curr-section">
                            <div class="curr-header" onclick="toggleSection(this)">
                                <div class="curr-header-left">
                                    <div class="curr-num">2</div>
                                    <div>
                                        <div class="curr-title-text">Blade Templating Engine</div>
                                        <div class="curr-meta">Layouts, components, and directives</div>
                                    </div>
                                </div>
                                <div class="curr-header-right">
                                    <span class="curr-count">14 lessons · 2h 45m</span>
                                    <i class="fas fa-chevron-down curr-arrow"></i>
                                </div>
                            </div>
                            <div class="curr-lessons">
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Introduction to Blade</span><span class="lesson-dur" style="margin-left:auto">10:20</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Layouts & Sections</span><span class="lesson-dur" style="margin-left:auto">16:00</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Blade Components</span><span class="lesson-dur" style="margin-left:auto">22:40</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-quiz"><i class="fas fa-question"></i></div><span class="lesson-title">Quiz: Blade Mastery</span><span class="lesson-dur" style="margin-left:auto">8 Qs</span>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3 -->
                        <div class="curr-section">
                            <div class="curr-header" onclick="toggleSection(this)">
                                <div class="curr-header-left">
                                    <div class="curr-num">3</div>
                                    <div>
                                        <div class="curr-title-text">Eloquent ORM & Migrations</div>
                                        <div class="curr-meta">Models, relationships, and query builder</div>
                                    </div>
                                </div>
                                <div class="curr-header-right">
                                    <span class="curr-count">20 lessons · 4h 10m</span>
                                    <i class="fas fa-chevron-down curr-arrow"></i>
                                </div>
                            </div>
                            <div class="curr-lessons">
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Database Migrations & Seeders</span><span class="lesson-dur" style="margin-left:auto">18:00</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Eloquent Models & CRUD</span><span class="lesson-dur" style="margin-left:auto">24:30</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Relationships: HasOne, HasMany, BelongsTo</span><span class="lesson-dur" style="margin-left:auto">32:15</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Many-to-Many & Polymorphic</span><span class="lesson-dur" style="margin-left:auto">28:00</span>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4-12 collapsed placeholder -->
                        <div class="curr-section">
                            <div class="curr-header" onclick="toggleSection(this)">
                                <div class="curr-header-left">
                                    <div class="curr-num">4</div>
                                    <div>
                                        <div class="curr-title-text">Authentication & Authorization</div>
                                        <div class="curr-meta">Breeze, Sanctum, Gates & Policies</div>
                                    </div>
                                </div>
                                <div class="curr-header-right">
                                    <span class="curr-count">16 lessons · 3h 20m</span>
                                    <i class="fas fa-chevron-down curr-arrow"></i>
                                </div>
                            </div>
                            <div class="curr-lessons">
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">Laravel Breeze Setup</span><span class="lesson-free">Free</span><span class="lesson-dur">14:00</span>
                                </div>
                                <div class="lesson">
                                    <div class="lesson-icon l-video"><i class="fas fa-play"></i></div><span class="lesson-title">API Auth with Sanctum</span><span class="lesson-dur" style="margin-left:auto">22:00</span>
                                </div>
                            </div>
                        </div>

                        <div class="curr-section">
                            <div class="curr-header" onclick="toggleSection(this)">
                                <div class="curr-header-left">
                                    <div class="curr-num">5–12</div>
                                    <div>
                                        <div class="curr-title-text">APIs, Livewire, Queues, Testing & Deployment</div>
                                        <div class="curr-meta">Advanced topics — fully unlocked on enrollment</div>
                                    </div>
                                </div>
                                <div class="curr-header-right">
                                    <span class="curr-count">122 lessons · 24h 39m</span>
                                    <i class="fas fa-chevron-down curr-arrow"></i>
                                </div>
                            </div>
                            <div class="curr-lessons">
                                <div class="lesson" style="padding:18px 20px 18px 28px;font-size:0.84rem;color:var(--muted)"><i class="fas fa-lock" style="margin-right:10px;color:var(--muted)"></i> Enroll to unlock all remaining lessons</div>
                            </div>
                        </div>

                    </div>
                    @endif
                </div>
            </div>

            <!-- ── INSTRUCTOR ── -->
            <div class="tab-content" id="tab-instructor">
                <div class="section reveal">
                    <div class="instructor-card">
                        <div class="instr-top">
                            <div class="instr-big-av">MK</div>
                            <div>
                                <div class="instr-info-name">Mohamed Khalil</div>
                                <div class="instr-info-role">Senior Laravel Developer & Full Stack Engineer</div>
                            </div>
                        </div>
                        <div class="instr-stats">
                            <div class="istat"><i class="fas fa-star"></i> 4.9 Instructor Rating</div>
                            <div class="istat"><i class="fas fa-comment"></i> 8,240 Reviews</div>
                            <div class="istat"><i class="fas fa-user-graduate"></i> 22K+ Students</div>
                            <div class="istat"><i class="fas fa-play-circle"></i> 6 Courses</div>
                        </div>
                        <p class="instr-bio">
                            Mohamed is a Senior Laravel Developer with 10+ years of professional experience building SaaS platforms and enterprise web applications. He has worked with companies across Egypt, the UAE, and Europe, and is a regular contributor to the Laravel open-source ecosystem.<br><br>
                            He brings his real-world engineering experience into every lesson — no fluff, no copy-pasted documentation. Just practical, production-grade code you can actually use. His teaching style is clear, structured, and project-driven.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ── REVIEWS ── -->
            <div class="tab-content" id="tab-reviews">
                <div class="section reveal">
                    <div class="review-summary">
                        <div class="big-score">
                            <div class="num">4.8</div>
                            <div class="stars">★★★★★</div>
                            <div class="label">Course Rating</div>
                        </div>
                        <div class="score-bars">
                            <div class="bar-row"><span class="bar-label">5</span>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width:72%"></div>
                                </div><span class="bar-pct" style="color:var(--mid)">72%</span>
                            </div>
                            <div class="bar-row"><span class="bar-label">4</span>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width:20%;background:linear-gradient(90deg,#c8c060,#e0d070)"></div>
                                </div><span class="bar-pct" style="color:var(--mid)">20%</span>
                            </div>
                            <div class="bar-row"><span class="bar-label">3</span>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width:5%;background:linear-gradient(90deg,#aaa,#ccc)"></div>
                                </div><span class="bar-pct" style="color:var(--mid)">5%</span>
                            </div>
                            <div class="bar-row"><span class="bar-label">2</span>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width:2%;background:#ddd"></div>
                                </div><span class="bar-pct" style="color:var(--mid)">2%</span>
                            </div>
                            <div class="bar-row"><span class="bar-label">1</span>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width:1%;background:#eee"></div>
                                </div><span class="bar-pct" style="color:var(--mid)">1%</span>
                            </div>
                        </div>
                    </div>

                    <div class="reviews-list">
                        <div class="review-card">
                            <div class="review-top">
                                <div class="rav">AA</div>
                                <div>
                                    <div class="rname">Ahmed Al-Rashidi</div>
                                    <div class="rdate">March 2025</div>
                                </div>
                                <div class="rstars">★★★★★</div>
                            </div>
                            <p class="rbody">Absolutely the best Laravel course I've found. Mohamed explains complex topics in a way that finally clicked for me after months of struggling. The real-world projects are the highlight — I built a full SaaS app and immediately got a job offer using it as my portfolio.</p>
                        </div>
                        <div class="review-card">
                            <div class="review-top">
                                <div class="rav" style="background:linear-gradient(135deg,#1a5060,#0a8070)">SR</div>
                                <div>
                                    <div class="rname">Sara Rizk</div>
                                    <div class="rdate">February 2025</div>
                                </div>
                                <div class="rstars">★★★★★</div>
                            </div>
                            <p class="rbody">Coming from a Python/Django background I was worried Laravel would feel foreign. This course made the transition smooth and enjoyable. The section on Eloquent ORM alone was worth the price. Highly recommend to any backend developer.</p>
                        </div>
                        <div class="review-card">
                            <div class="review-top">
                                <div class="rav" style="background:linear-gradient(135deg,#502a10,#804020)">KM</div>
                                <div>
                                    <div class="rname">Karim Mansour</div>
                                    <div class="rdate">January 2025</div>
                                </div>
                                <div class="rstars" style="color:var(--gold)">★★★★☆</div>
                            </div>
                            <p class="rbody">Great course overall. The Livewire and testing sections are particularly strong. I'd love to see more on Docker and containerized deployment, but the existing deployment section is solid. Mohamed responds to questions quickly in the Q&A.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── RELATED ── -->
            <div class="tab-content" id="tab-related">
                <div class="section reveal">
                    <div class="related-grid">
                        <a href="course-detail.html" class="rel-card">
                            <div class="rel-img"><img src="https://images.unsplash.com/photo-1614741118887-7a4ee193a5fa?w=400&q=80" alt="React"></div>
                            <div class="rel-body">
                                <div class="rel-cat">Web Dev</div>
                                <div class="rel-title">React.js — The Complete Guide</div>
                                <div class="rel-meta"><span class="rel-rating"><span class="s">★</span> 4.8 (1.5k)</span><span class="rel-price">$180</span></div>
                            </div>
                        </a>
                        <a href="course-detail.html" class="rel-card">
                            <div class="rel-img"><img src="https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?w=400&q=80" alt="Node"></div>
                            <div class="rel-body">
                                <div class="rel-cat">Backend</div>
                                <div class="rel-title">Node.js & Express API Development</div>
                                <div class="rel-meta"><span class="rel-rating"><span class="s">★</span> 4.7 (2.9k)</span><span class="rel-price">$160</span></div>
                            </div>
                        </a>
                        <a href="course-detail.html" class="rel-card">
                            <div class="rel-img"><img src="https://images.unsplash.com/photo-1526379095098-d400fd0bf935?w=400&q=80" alt="Python"></div>
                            <div class="rel-body">
                                <div class="rel-cat">Data Science</div>
                                <div class="rel-title">Python for Data Science & AI</div>
                                <div class="rel-meta"><span class="rel-rating"><span class="s">★</span> 4.7 (3.8k)</span><span class="rel-price">$200</span></div>
                            </div>
                        </a>
                        <a href="course-detail.html" class="rel-card">
                            <div class="rel-img"><img src="https://images.unsplash.com/photo-1618477388954-7852f32655ec?w=400&q=80" alt="Git"></div>
                            <div class="rel-body">
                                <div class="rel-cat">DevOps</div>
                                <div class="rel-title">Git & GitHub — Full Bootcamp</div>
                                <div class="rel-meta"><span class="rel-rating"><span class="s">★</span> 4.6 (3.1k)</span><span class="rel-price" style="color:var(--green)">Free</span></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </main>

        <!-- Sidebar enroll card (desktop) -->
    
    </div>

    <!-- Mobile enroll bar -->
    <div class="mobile-enroll-bar">
        <div class="mb-price">
            <span class="mb-now">$200</span>
            <span class="mb-old">$2,000</span>
        </div>
        <a class="mb-enroll" href="{{ route('managecourse', ['page' => 'payment']) }}"><i class="fas fa-bolt"></i> Enroll Now</a>
    </div>

    <script>
        // Hamburger
        const ham = document.getElementById('hamburger');
        const mNav = document.getElementById('mobileNav');
        ham.addEventListener('click', () => {
            ham.classList.toggle('open');
            mNav.classList.toggle('open');
        });

        // Tabs
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('tab-' + this.dataset.tab).classList.add('active');
                // Re-trigger reveals
                document.querySelectorAll('#tab-' + this.dataset.tab + ' .reveal').forEach((el, i) => {
                    el.classList.remove('in');
                    setTimeout(() => el.classList.add('in'), i * 80 + 50);
                });
            });
        });

        // Curriculum accordion
        function toggleSection(header) {
            const section = header.parentElement;
            section.classList.toggle('open');
        }

        // Inline lesson video player
        function toggleLessonVideo(row) {
            const wrap = row.nextElementSibling;
            if (!wrap || !wrap.classList.contains('lesson-video-wrap')) return;
            const isOpen = wrap.classList.toggle('open');
            const video = wrap.querySelector('video');
            if (!isOpen && video) {
                video.pause();
            }
        }

        // Wishlist toggle
        document.querySelectorAll('.btn-wish').forEach(btn => {
            btn.addEventListener('click', function() {
                const i = this.querySelector('i');
                if (i.classList.contains('far')) {
                    i.className = 'fas fa-heart';
                    this.style.color = 'var(--red)';
                } else {
                    i.className = 'far fa-heart';
                    this.style.color = '';
                }
            });
        });

        // Scroll reveal
        const obs = new IntersectionObserver((entries) => {
            entries.forEach((e, i) => {
                if (e.isIntersecting) {
                    setTimeout(() => e.target.classList.add('in'), i * 80);
                    obs.unobserve(e.target);
                }
            });
        }, {
            threshold: 0.06
        });
        document.querySelectorAll('.reveal').forEach(el => obs.observe(el));
    </script>
</body>

</html>