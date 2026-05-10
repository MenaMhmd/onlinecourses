
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Privacy Policy & Terms of Service — Clickmartx</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

<style>
/* ── Base ───────────────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --navy:    #0a0f1e;
  --navy-2:  #121929;
  --navy-3:  #1c2840;
  --teal:    #0d8a8a;
  --teal-l:  #12b5b5;
  --teal-pale: #e4f6f6;
  --gold:    #e0a030;
  --smoke:   #f8f6f1;
  --paper:   #faf9f6;
  --white:   #ffffff;
  --ink:     #0f1117;
  --mid:     #4a5568;
  --muted:   #8a96a8;
  --border:  #e8e4dc;
  --radius:  14px;
  --ease:    cubic-bezier(0.4,0,0.2,1);
}
html { scroll-behavior: smooth; }
body { font-family: 'DM Sans', sans-serif; background: var(--smoke); color: var(--ink); overflow-x: hidden; padding-top: 68px; }

/* ── Navbar (reused from project) ───────────────────────────────── */
.site-navbar {
  position: fixed; inset: 0 0 auto; z-index: 1000;
  background: rgba(10,15,30,0.97); backdrop-filter: blur(16px);
  padding: 0 5%; height: 68px; display: flex; align-items: center;
  transition: box-shadow .3s;
}
.site-navbar.scrolled { box-shadow: 0 4px 24px rgba(0,0,0,.3); }
.nav-inner { width: 100%; max-width: 1280px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
.nav-brand { display: flex; align-items: center; gap: 8px; text-decoration: none; }
.brand-icon { color: var(--gold); font-size: 1.3rem; }
.nav-brand span { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 900; color: #fff; letter-spacing: -0.5px; }
.nav-links { list-style: none; display: flex; align-items: center; gap: 2px; }
.nav-link-item { color: rgba(255,255,255,.75); text-decoration: none; font-size: .88rem; font-weight: 500; padding: 7px 13px; border-radius: 8px; transition: all .2s; }
.nav-link-item:hover, .nav-link-item.active { color: #fff; background: rgba(255,255,255,.1); }
.nav-divider { width: 1px; height: 22px; background: rgba(255,255,255,.15); margin: 0 6px; }
.nav-btn-ghost { color: rgba(255,255,255,.8); text-decoration: none; font-size: .86rem; font-weight: 600; padding: 7px 16px; border: 1.5px solid rgba(255,255,255,.25); border-radius: 8px; transition: all .2s; }
.nav-btn-ghost:hover { border-color: #fff; color: #fff; }
.nav-btn-filled { color: var(--navy); text-decoration: none; font-size: .86rem; font-weight: 700; padding: 8px 18px; background: var(--gold); border-radius: 8px; transition: all .2s; }
.nav-btn-filled:hover { background: #f0b840; transform: translateY(-1px); }
.nav-hamburger { display: none; flex-direction: column; gap: 5px; cursor: pointer; padding: 6px; background: none; border: none; }
.nav-hamburger span { display: block; width: 24px; height: 2px; background: #fff; border-radius: 2px; transition: all .3s var(--ease); }

/* ── Legal Hero ─────────────────────────────────────────────────── */
.legal-hero {
  background: linear-gradient(135deg, var(--navy) 0%, var(--navy-3) 60%, rgba(13,138,138,.3) 100%);
  padding: 72px 5% 56px;
  position: relative; overflow: hidden;
  text-align: center;
}
.legal-hero::before {
  content: '';
  position: absolute; inset: 0;
  background: radial-gradient(circle at 70% 40%, rgba(13,138,138,.18) 0%, transparent 60%);
  pointer-events: none;
}
.legal-hero-inner { max-width: 720px; margin: 0 auto; position: relative; z-index: 1; }
.legal-badge {
  display: inline-flex; align-items: center; gap: 7px;
  font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;
  background: rgba(224,160,48,.18); color: var(--gold);
  border: 1px solid rgba(224,160,48,.3); border-radius: 100px;
  padding: 5px 14px; margin-bottom: 20px;
}
.legal-hero h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(2rem,4vw,3rem); font-weight: 900; color: #fff;
  letter-spacing: -1.5px; line-height: 1.12; margin-bottom: 14px;
}
.legal-hero h1 em { font-style: italic; color: var(--gold); font-weight: 400; }
.legal-hero p { font-size: .95rem; color: rgba(255,255,255,.55); line-height: 1.75; margin-bottom: 28px; }
.legal-meta {
  display: inline-flex; align-items: center; gap: 6px;
  font-size: .78rem; color: rgba(255,255,255,.4);
  background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1);
  border-radius: 100px; padding: 6px 16px;
}
.legal-meta i { color: var(--teal-l); }

/* ── Layout ─────────────────────────────────────────────────────── */
.legal-layout {
  max-width: 1160px; margin: 0 auto;
  display: grid; grid-template-columns: 260px 1fr; gap: 40px;
  padding: 52px 5% 100px; align-items: start;
}

/* ── Sticky Sidebar ─────────────────────────────────────────────── */
.legal-sidebar { position: sticky; top: 84px; }
.sidebar-card {
  background: var(--white); border: 1px solid var(--border);
  border-radius: var(--radius); overflow: hidden;
}
.sidebar-header {
  background: var(--navy); color: rgba(255,255,255,.7);
  font-size: .7rem; font-weight: 700; text-transform: uppercase;
  letter-spacing: 1px; padding: 12px 18px;
}
.sidebar-nav { padding: 8px 0; }
.sidebar-nav a {
  display: flex; align-items: center; gap: 9px;
  font-size: .84rem; color: var(--mid); text-decoration: none;
  padding: 9px 18px; transition: all .18s; border-left: 2px solid transparent;
}
.sidebar-nav a:hover { color: var(--teal); background: var(--teal-pale); border-left-color: var(--teal); }
.sidebar-nav a.active { color: var(--teal); background: var(--teal-pale); border-left-color: var(--teal); font-weight: 600; }
.sidebar-nav a i { font-size: .72rem; width: 14px; color: var(--teal); }
.sidebar-sep { height: 1px; background: var(--border); margin: 6px 0; }
.sidebar-section-label {
  font-size: .65rem; font-weight: 700; text-transform: uppercase;
  letter-spacing: 1px; color: var(--muted); padding: 10px 18px 4px;
}

.legal-notice {
  margin-top: 16px; background: var(--teal-pale);
  border: 1px solid rgba(13,138,138,.2); border-radius: 10px;
  padding: 14px 16px; font-size: .78rem; color: var(--teal); line-height: 1.6;
}
.legal-notice i { margin-right: 5px; }

/* ── Main Content ───────────────────────────────────────────────── */
.legal-main { min-width: 0; }

/* Tab switcher */
.doc-tabs {
  display: flex; gap: 0; border-bottom: 2px solid var(--border);
  margin-bottom: 40px;
}
.doc-tab {
  padding: 12px 24px; background: none; border: none;
  font-family: 'DM Sans', sans-serif; font-size: .88rem; font-weight: 600;
  color: var(--muted); cursor: pointer; border-bottom: 2px solid transparent;
  margin-bottom: -2px; transition: all .2s; white-space: nowrap;
}
.doc-tab.active { color: var(--teal); border-bottom-color: var(--teal); }
.doc-tab:hover:not(.active) { color: var(--ink); }

.doc-panel { display: none; }
.doc-panel.active { display: block; }

/* Section anchor */
.legal-section { margin-bottom: 48px; scroll-margin-top: 100px; }

/* Section heading */
.legal-section-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.35rem; font-weight: 700; color: var(--ink);
  letter-spacing: -.3px; margin-bottom: 16px;
  display: flex; align-items: center; gap: 12px;
  padding-bottom: 12px; border-bottom: 1px solid var(--border);
}
.legal-section-title .sec-num {
  display: inline-flex; align-items: center; justify-content: center;
  width: 30px; height: 30px; border-radius: 50%;
  background: var(--navy); color: rgba(255,255,255,.8);
  font-family: 'DM Sans', sans-serif; font-size: .72rem; font-weight: 700;
  flex-shrink: 0;
}

/* Subsection heading */
.legal-sub-title {
  font-size: 1rem; font-weight: 600; color: var(--ink);
  margin: 24px 0 10px;
}

/* Body text */
.legal-text {
  font-size: .9rem; color: var(--mid); line-height: 1.8; margin-bottom: 14px;
}

/* Highlight box */
.legal-highlight {
  background: var(--teal-pale); border-left: 3px solid var(--teal);
  border-radius: 0 8px 8px 0; padding: 14px 18px;
  font-size: .86rem; color: var(--teal); line-height: 1.7; margin: 18px 0;
}
.legal-highlight i { margin-right: 6px; }

.legal-warning {
  background: #fffbeb; border-left: 3px solid var(--gold);
  border-radius: 0 8px 8px 0; padding: 14px 18px;
  font-size: .86rem; color: #92600a; line-height: 1.7; margin: 18px 0;
}
.legal-warning i { margin-right: 6px; }

/* Ordered / unordered lists */
.legal-list {
  margin: 10px 0 16px 0; padding-left: 0;
  display: flex; flex-direction: column; gap: 8px; list-style: none;
}
.legal-list li {
  display: flex; align-items: flex-start; gap: 10px;
  font-size: .88rem; color: var(--mid); line-height: 1.65;
}
.legal-list li::before {
  content: '◆';
  color: var(--teal); font-size: .45rem; margin-top: 6px; flex-shrink: 0;
}
.legal-list.num { counter-reset: legal-cnt; }
.legal-list.num li::before {
  content: counter(legal-cnt) '.';
  counter-increment: legal-cnt;
  color: var(--teal); font-size: .8rem; font-weight: 700;
  margin-top: 1px; min-width: 20px;
}

/* Rights grid */
.rights-grid {
  display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 18px 0;
}
.right-item {
  background: var(--white); border: 1px solid var(--border);
  border-radius: 10px; padding: 14px 16px;
  display: flex; align-items: flex-start; gap: 12px;
}
.right-icon {
  width: 34px; height: 34px; border-radius: 8px;
  background: var(--teal-pale); color: var(--teal);
  display: flex; align-items: center; justify-content: center;
  font-size: .8rem; flex-shrink: 0; margin-top: 1px;
}
.right-label { font-size: .85rem; font-weight: 600; color: var(--ink); margin-bottom: 4px; }
.right-desc { font-size: .78rem; color: var(--muted); line-height: 1.5; }

/* Data table */
.legal-table-wrap { overflow-x: auto; margin: 18px 0; border-radius: 10px; border: 1px solid var(--border); }
.legal-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
.legal-table thead th {
  background: var(--navy); color: rgba(255,255,255,.8);
  padding: 11px 16px; text-align: left; font-weight: 600; font-size: .78rem;
  white-space: nowrap;
}
.legal-table tbody td { padding: 10px 16px; border-bottom: 1px solid var(--border); color: var(--mid); line-height: 1.5; vertical-align: top; }
.legal-table tbody tr:last-child td { border-bottom: none; }
.legal-table tbody tr:nth-child(even) td { background: var(--smoke); }

/* Contact card */
.contact-card {
  background: var(--navy); border-radius: var(--radius);
  padding: 28px; display: flex; align-items: center; gap: 20px;
  flex-wrap: wrap; margin-top: 18px;
}
.contact-card-icon {
  width: 52px; height: 52px; border-radius: 12px;
  background: rgba(13,138,138,.25); color: var(--teal-l);
  display: flex; align-items: center; justify-content: center;
  font-size: 1.3rem; flex-shrink: 0;
}
.contact-card-text .label { font-size: .72rem; color: rgba(255,255,255,.4); text-transform: uppercase; letter-spacing: .8px; margin-bottom: 4px; }
.contact-card-text .val { font-size: 1rem; font-weight: 600; color: #fff; }
.contact-card-text .sub { font-size: .8rem; color: rgba(255,255,255,.45); margin-top: 3px; }
.btn-contact-email {
  margin-left: auto; background: var(--gold); color: var(--navy);
  text-decoration: none; font-size: .88rem; font-weight: 700;
  padding: 11px 22px; border-radius: 9px; transition: all .2s;
}
.btn-contact-email:hover { background: #f0b840; transform: translateY(-1px); }

/* Last updated ribbon */
.updated-ribbon {
  display: flex; align-items: center; gap: 8px;
  background: var(--smoke); border: 1px solid var(--border);
  border-radius: 8px; padding: 9px 14px;
  font-size: .78rem; color: var(--muted); margin-bottom: 36px;
}
.updated-ribbon i { color: var(--teal); }

/* Scroll-to-top */
.scroll-top-btn {
  position: fixed; bottom: 32px; right: 32px; z-index: 800;
  width: 44px; height: 44px; border-radius: 50%;
  background: var(--navy); color: rgba(255,255,255,.8);
  border: none; cursor: pointer; font-size: .9rem;
  display: flex; align-items: center; justify-content: center;
  opacity: 0; pointer-events: none; transition: all .25s var(--ease);
  box-shadow: 0 4px 16px rgba(0,0,0,.2);
}
.scroll-top-btn.visible { opacity: 1; pointer-events: all; }
.scroll-top-btn:hover { background: var(--teal); color: #fff; transform: translateY(-2px); }

/* ── Footer (reused) ────────────────────────────────────────────── */
.site-footer { background: var(--navy-2); border-top: 1px solid rgba(255,255,255,.06); }
.footer-top {
  max-width: 1280px; margin: 0 auto;
  display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 2fr;
  gap: 40px; padding: 60px 5% 40px;
}
.footer-brand { display: flex; align-items: center; gap: 8px; text-decoration: none; margin-bottom: 14px; }
.footer-brand span { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 900; color: #fff; }
.footer-tagline { font-size: .84rem; color: rgba(255,255,255,.4); line-height: 1.7; margin-bottom: 20px; }
.footer-socials { display: flex; gap: 10px; }
.footer-socials a { width: 34px; height: 34px; border-radius: 8px; background: rgba(255,255,255,.07); color: rgba(255,255,255,.6); display: flex; align-items: center; justify-content: center; font-size: .8rem; text-decoration: none; transition: all .2s; }
.footer-socials a:hover { background: var(--teal); color: #fff; }
.footer-links-col h4 { font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: rgba(255,255,255,.5); margin-bottom: 16px; }
.footer-links-col ul { list-style: none; display: flex; flex-direction: column; gap: 8px; }
.footer-links-col ul a { font-size: .84rem; color: rgba(255,255,255,.45); text-decoration: none; transition: color .2s; }
.footer-links-col ul a:hover { color: var(--gold); }
.footer-newsletter-col h4 { font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: rgba(255,255,255,.5); margin-bottom: 12px; }
.footer-newsletter-col > p { font-size: .82rem; color: rgba(255,255,255,.35); margin-bottom: 14px; line-height: 1.6; }
.footer-newsletter { display: flex; }
.footer-newsletter input { flex: 1; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); border-right: none; color: #fff; font-family: 'DM Sans', sans-serif; font-size: .84rem; padding: 10px 14px; border-radius: 8px 0 0 8px; outline: none; }
.footer-newsletter input::placeholder { color: rgba(255,255,255,.3); }
.footer-newsletter button { background: var(--teal); border: none; color: #fff; padding: 10px 16px; border-radius: 0 8px 8px 0; cursor: pointer; transition: background .2s; }
.footer-newsletter button:hover { background: var(--teal-l); }
.footer-bottom { max-width: 1280px; margin: 0 auto; padding: 20px 5%; display: flex; align-items: center; justify-content: space-between; gap: 14px; border-top: 1px solid rgba(255,255,255,.07); flex-wrap: wrap; }
.footer-bottom p { font-size: .8rem; color: rgba(255,255,255,.3); }
.footer-bottom-links { display: flex; gap: 18px; }
.footer-bottom-links a { font-size: .78rem; color: rgba(255,255,255,.3); text-decoration: none; transition: color .2s; }
.footer-bottom-links a:hover { color: var(--gold); }

/* ── Responsive ─────────────────────────────────────────────────── */
@media (max-width: 960px) {
  .legal-layout { grid-template-columns: 1fr; }
  .legal-sidebar { position: static; }
  .footer-top { grid-template-columns: 1fr 1fr; }
  .footer-newsletter-col { grid-column: 1 / -1; }
}
@media (max-width: 640px) {
  .rights-grid { grid-template-columns: 1fr; }
  .nav-links { display: none; }
  .nav-hamburger { display: flex; }
  .nav-links.open { display: flex; flex-direction: column; position: fixed; top: 68px; left: 0; right: 0; background: var(--navy-2); padding: 20px 5%; gap: 6px; z-index: 999; }
  .nav-links.open li a { padding: 11px 14px; border-radius: 8px; display: block; color: rgba(255,255,255,.8); text-decoration: none; }
  .nav-links.open .nav-divider { display: none; }
  .doc-tabs { overflow-x: auto; }
  .doc-tab { padding: 11px 16px; font-size: .82rem; }
  .footer-top { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

{{-- ══ NAVBAR ══ --}}
<nav class="site-navbar" id="siteNavbar">
  <div class="nav-inner">
    <a class="nav-brand" href="{{ url('/') }}">
      <span class="brand-icon">◈</span>
      <span>Clickmartx</span>
    </a>
    <button class="nav-hamburger" id="navToggle" aria-label="Toggle navigation">
      <span></span><span></span><span></span>
    </button>
    <ul class="nav-links" id="navLinks">
      <li><a href="{{ url('/') }}" class="nav-link-item">Home</a></li>
      <li><a href="{{ url('/#courses') }}" class="nav-link-item">Courses</a></li>
      <li><a href="{{ url('/#about') }}" class="nav-link-item">About</a></li>
      <li><a href="{{ url('/#contact') }}" class="nav-link-item">Contact</a></li>
      <li class="nav-divider"></li>
      <li><a href="{{ route('login') }}" class="nav-btn-ghost">Login</a></li>
      <li><a href="{{ route('register') }}" class="nav-btn-filled">Sign Up</a></li>
    </ul>
  </div>
</nav>

{{-- ══ HERO ══ --}}
<div class="legal-hero">
  <div class="legal-hero-inner">
    <div class="legal-badge"><i class="fas fa-shield-alt"></i> Legal Documents</div>
    <h1>Privacy &amp; <em>Legal</em> Center</h1>
    <p>Everything you need to know about how Clickmartx collects, uses, and protects your data — and the terms that govern your use of our platform.</p>
    <div class="legal-meta">
      <i class="far fa-calendar-alt"></i>
      Last updated: {{ date('F d, Y') }}
    </div>
  </div>
</div>

{{-- ══ LAYOUT ══ --}}
<div class="legal-layout">

  {{-- ── Sidebar ── --}}
  <aside class="legal-sidebar">
    <div class="sidebar-card">
      <div class="sidebar-header">Documents</div>
      <nav class="sidebar-nav" id="sidebarNav">
        <div class="sidebar-section-label">Privacy Policy</div>
        <a href="#introduction" class="active"><i class="fas fa-circle-dot"></i> Introduction</a>
        <a href="#principles"><i class="fas fa-circle-dot"></i> General Principles</a>
        <a href="#information-collected"><i class="fas fa-circle-dot"></i> Information We Collect</a>
        <a href="#how-we-use"><i class="fas fa-circle-dot"></i> How We Use Your Data</a>
        <a href="#data-sharing"><i class="fas fa-circle-dot"></i> Data Sharing</a>
        <a href="#retention"><i class="fas fa-circle-dot"></i> Retention &amp; Deletion</a>
        <a href="#your-rights"><i class="fas fa-circle-dot"></i> Your Rights</a>
        <a href="#security"><i class="fas fa-circle-dot"></i> Security</a>
        <a href="#cookies"><i class="fas fa-circle-dot"></i> Cookies</a>
        <div class="sidebar-sep"></div>
        <div class="sidebar-section-label">Terms of Service</div>
        <a href="#tos-acceptance"><i class="fas fa-circle-dot"></i> Acceptance</a>
        <a href="#tos-account"><i class="fas fa-circle-dot"></i> Your Account</a>
        <a href="#tos-courses"><i class="fas fa-circle-dot"></i> Courses &amp; Content</a>
        <a href="#tos-payments"><i class="fas fa-circle-dot"></i> Payments &amp; Refunds</a>
        <a href="#tos-conduct"><i class="fas fa-circle-dot"></i> Prohibited Conduct</a>
        <a href="#tos-ip"><i class="fas fa-circle-dot"></i> Intellectual Property</a>
        <a href="#tos-liability"><i class="fas fa-circle-dot"></i> Limitation of Liability</a>
        <a href="#tos-termination"><i class="fas fa-circle-dot"></i> Termination</a>
        <a href="#tos-governing"><i class="fas fa-circle-dot"></i> Governing Law</a>
        <div class="sidebar-sep"></div>
        <div class="sidebar-section-label">Other Policies</div>
        <a href="#refund-policy"><i class="fas fa-circle-dot"></i> Refund Policy</a>
        <a href="#contact-dpo"><i class="fas fa-circle-dot"></i> Contact Us</a>
      </nav>
    </div>
    <div class="legal-notice">
      <i class="fas fa-info-circle"></i>
      The English version of these documents is the only legally binding version. Any translations are provided for convenience only.
    </div>
  </aside>

  {{-- ── Main ── --}}
  <main class="legal-main">

    {{-- Tab switcher --}}
    <div class="doc-tabs" role="tablist">
      <button class="doc-tab active" data-panel="privacy">
        <i class="fas fa-user-shield" style="margin-right:6px"></i> Privacy Policy
      </button>
      <button class="doc-tab" data-panel="tos">
        <i class="fas fa-file-contract" style="margin-right:6px"></i> Terms of Service
      </button>
      <button class="doc-tab" data-panel="refund">
        <i class="fas fa-undo-alt" style="margin-right:6px"></i> Refund Policy
      </button>
    </div>

    {{-- ════════════════════════════════════
         PRIVACY POLICY PANEL
    ════════════════════════════════════ --}}
    <div class="doc-panel active" id="panel-privacy">

      <div class="updated-ribbon">
        <i class="far fa-clock"></i>
        Last revised: {{ date('Y-m-d') }} &nbsp;·&nbsp; This policy applies to all Clickmartx services, platforms and mobile applications.
      </div>

      {{-- 1. Introduction --}}
      <div class="legal-section" id="introduction">
        <h2 class="legal-section-title"><span class="sec-num">1</span> Introduction</h2>
        <p class="legal-text">
          Clickmartx ("Clickmartx", "we", "us", or "our") provides online education services, including courses, learning tools, and related digital products. We are committed to protecting the privacy and security of our users, students, and visitors ("you" or "users").
        </p>
        <p class="legal-text">
          This Privacy Policy ("Policy") explains how Clickmartx collects, uses, stores, shares, and protects information that can directly or indirectly identify an individual ("Personal Data") when you use our website, services, or mobile applications (collectively, the "Platform").
        </p>
        <div class="legal-highlight">
          <i class="fas fa-shield-alt"></i>
          All personal data is processed in accordance with the General Data Protection Regulation (EU) 2016/679 ("GDPR") and applicable local data protection laws. For questions about this Policy, please contact: <strong>privacy@clickmartx.com</strong>
        </div>
      </div>

      {{-- 2. General Principles --}}
      <div class="legal-section" id="principles">
        <h2 class="legal-section-title"><span class="sec-num">2</span> General Principles &amp; Confidentiality</h2>
        <p class="legal-text">Clickmartx processes all Personal Data in accordance with the following principles:</p>
        <ul class="legal-list num">
          <li><strong>Lawfulness, fairness, and transparency</strong> — we process data in a lawful, fair, and transparent manner.</li>
          <li><strong>Purpose limitation</strong> — data is collected only for specified, explicit, and legitimate purposes and is not further processed in a manner incompatible with those purposes.</li>
          <li><strong>Data minimisation</strong> — we only collect data that is adequate, relevant, and limited to what is necessary for the stated purposes.</li>
          <li><strong>Accuracy</strong> — we ensure that personal data is accurate and, where necessary, kept up to date.</li>
          <li><strong>Storage limitation</strong> — we retain personal data only as long as necessary for the purposes for which it was collected.</li>
          <li><strong>Integrity and confidentiality</strong> — we process data in a manner that ensures appropriate security, including protection against unauthorised or unlawful processing and against accidental loss, destruction, or damage.</li>
        </ul>
        <p class="legal-text">All information stored on the Clickmartx Platform is treated as strictly confidential, is stored securely, and is accessed only by qualified and authorised personnel.</p>
      </div>

      {{-- 3. Information We Collect --}}
      <div class="legal-section" id="information-collected">
        <h2 class="legal-section-title"><span class="sec-num">3</span> Information We Collect</h2>

        <h3 class="legal-sub-title">3.1 Information You Provide to Us</h3>
        <p class="legal-text">When you use the Clickmartx Platform, we ask for and collect the following personal information necessary for the performance of our service:</p>
        <ul class="legal-list">
          <li><strong>Account registration.</strong> When you sign up, we require a minimum of your email address and password. If you register with Google or Facebook (Meta), we receive your login scope, email, and optionally your name.</li>
          <li><strong>Profile information.</strong> First and last name, profile picture, and any additional details you choose to add to your learner profile.</li>
          <li><strong>Payment information.</strong> To process course purchases, we collect billing information. We use third-party payment processors (Stripe, PayPal) and do not store full card numbers — only the last 4 digits and payment status are retained.</li>
          <li><strong>Communications.</strong> When you contact our support team via chat, email, or contact forms, we retain those communications and any information you provide.</li>
          <li><strong>Course activity.</strong> Progress, quiz scores, completion certificates, and learning history.</li>
          <li><strong>Job applicants.</strong> If you apply for a position at Clickmartx, we collect your CV, cover letter, and contact details solely for recruitment purposes.</li>
        </ul>

        <h3 class="legal-sub-title">3.2 Information Collected Automatically</h3>
        <ul class="legal-list">
          <li><strong>Log data.</strong> IP addresses, browser type, ISP, referring/exit pages, operating system, date/time stamps, and clickstream data.</li>
          <li><strong>Device information.</strong> Device type, model, operating system version, and unique device identifiers.</li>
          <li><strong>Cookies &amp; tracking.</strong> We use cookies, pixel tags, and analytics tools (including Google Analytics) to understand how users interact with our Platform. See <a href="#cookies" style="color:var(--teal)">Section 9 — Cookies</a>.</li>
          <li><strong>Location data.</strong> Approximate location inferred from your IP address, used for pricing, tax compliance, and content localisation.</li>
        </ul>

        <div class="legal-warning">
          <i class="fas fa-exclamation-triangle"></i>
          <strong>Disclaimer:</strong> When contacting us, please avoid including sensitive personal information such as national ID numbers, full payment card numbers, health data, or other sensitive details in the body of emails or requests unless specifically required.
        </div>
      </div>

      {{-- 4. How We Use Your Data --}}
      <div class="legal-section" id="how-we-use">
        <h2 class="legal-section-title"><span class="sec-num">4</span> How We Use Your Data</h2>
        <p class="legal-text">We use, store, and process your information for the following purposes:</p>

        <div class="legal-table-wrap">
          <table class="legal-table">
            <thead>
              <tr>
                <th>Purpose</th>
                <th>Description</th>
                <th>Legal Basis</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>Account management</strong></td>
                <td>Create and maintain your learner account, enable login, and verify identity.</td>
                <td>Contract performance</td>
              </tr>
              <tr>
                <td><strong>Service delivery</strong></td>
                <td>Provide access to courses, track progress, issue certificates.</td>
                <td>Contract performance</td>
              </tr>
              <tr>
                <td><strong>Payments</strong></td>
                <td>Process transactions, issue invoices, manage refunds.</td>
                <td>Contract performance</td>
              </tr>
              <tr>
                <td><strong>Customer support</strong></td>
                <td>Respond to inquiries, resolve disputes, troubleshoot issues.</td>
                <td>Legitimate interest / Contract</td>
              </tr>
              <tr>
                <td><strong>Marketing</strong></td>
                <td>Send newsletters, course recommendations, and promotional offers (opt-out available).</td>
                <td>Legitimate interest / Consent</td>
              </tr>
              <tr>
                <td><strong>Analytics &amp; improvement</strong></td>
                <td>Understand usage patterns, improve platform features and content.</td>
                <td>Legitimate interest</td>
              </tr>
              <tr>
                <td><strong>Security &amp; fraud prevention</strong></td>
                <td>Detect and prevent fraudulent transactions, unauthorised access, and abuse.</td>
                <td>Legitimate interest / Legal obligation</td>
              </tr>
              <tr>
                <td><strong>Legal compliance</strong></td>
                <td>Comply with applicable laws, tax obligations, and regulatory requirements.</td>
                <td>Legal obligation</td>
              </tr>
            </tbody>
          </table>
        </div>

        <p class="legal-text">
          <strong>Marketing communications:</strong> We may send you marketing emails about our courses, offers, and platform updates based on our legitimate interest, provided you have used or signed up for a service. You may opt out at any time via the unsubscribe link in any email or through your account settings.
        </p>
      </div>

      {{-- 5. Data Sharing --}}
      <div class="legal-section" id="data-sharing">
        <h2 class="legal-section-title"><span class="sec-num">5</span> Data Sharing &amp; Third Parties</h2>
        <p class="legal-text">We do not sell your personal data. We share your data only in the following circumstances:</p>
        <ul class="legal-list">
          <li><strong>Service providers.</strong> We engage trusted third-party companies (payment processors, analytics providers, email delivery, cloud infrastructure, and customer support tools) who process data on our behalf under strict data processing agreements.</li>
          <li><strong>Payment processors.</strong> Stripe and PayPal process payment transactions. Their privacy policies govern how they handle your payment data.</li>
          <li><strong>Analytics.</strong> Google Analytics is used to understand Platform usage. Data shared with Google is governed by Google's Privacy Policy.</li>
          <li><strong>Fraud prevention.</strong> We may share transaction and device data with fraud prevention partners to protect our Platform and users.</li>
          <li><strong>Legal obligations.</strong> We may disclose your data to law enforcement, regulators, or courts when required by applicable law or to protect our rights.</li>
          <li><strong>Business transfers.</strong> In the event of a merger, acquisition, or sale of assets, your data may be transferred as part of that transaction. We will notify you in advance.</li>
          <li><strong>With your consent.</strong> We share data with third parties when you have given us explicit consent to do so.</li>
        </ul>
        <div class="legal-highlight">
          <i class="fas fa-globe"></i>
          <strong>International transfers:</strong> Some of our service providers are located outside the EU/EEA. Where data is transferred internationally, we ensure appropriate safeguards are in place (e.g., Standard Contractual Clauses approved by the European Commission).
        </div>
      </div>

      {{-- 6. Retention --}}
      <div class="legal-section" id="retention">
        <h2 class="legal-section-title"><span class="sec-num">6</span> Data Retention &amp; Deletion</h2>
        <p class="legal-text">
          We retain your personal data for as long as your account is active or as needed to provide our services and comply with legal obligations. Where your data is no longer required, we ensure it is securely deleted or anonymised.
        </p>
        <ul class="legal-list">
          <li><strong>Active accounts:</strong> Data is retained throughout the duration of your account and for a reasonable period after account closure for legal and business purposes.</li>
          <li><strong>Financial records:</strong> Transaction and billing data is retained for up to 7 years to comply with tax and accounting laws.</li>
          <li><strong>Support communications:</strong> Chat and email records are retained for up to 2 years.</li>
          <li><strong>Call recordings:</strong> If you contact us by phone or video, recordings are retained for up to 30 days.</li>
          <li><strong>Marketing data:</strong> Retained until you opt out or for 90 days after your last interaction with us, whichever comes first.</li>
          <li><strong>Job applications:</strong> Applicant information is retained for up to 1 year after the position is filled or closed.</li>
        </ul>
        <p class="legal-text">
          To request deletion of your account and personal data, please contact us at <strong>privacy@clickmartx.com</strong>. Note that some data may be retained after account closure where required by law.
        </p>
      </div>

      {{-- 7. Your Rights --}}
      <div class="legal-section" id="your-rights">
        <h2 class="legal-section-title"><span class="sec-num">7</span> Your Rights</h2>
        <p class="legal-text">Under the GDPR and applicable data protection laws, you have the following rights regarding your personal data:</p>
        <div class="rights-grid">
          <div class="right-item">
            <div class="right-icon"><i class="fas fa-eye"></i></div>
            <div>
              <div class="right-label">Right of Access</div>
              <div class="right-desc">Request a copy of the personal data we hold about you.</div>
            </div>
          </div>
          <div class="right-item">
            <div class="right-icon"><i class="fas fa-pen"></i></div>
            <div>
              <div class="right-label">Right to Rectification</div>
              <div class="right-desc">Correct inaccurate or incomplete personal data.</div>
            </div>
          </div>
          <div class="right-item">
            <div class="right-icon"><i class="fas fa-trash-alt"></i></div>
            <div>
              <div class="right-label">Right to Erasure</div>
              <div class="right-desc">Request deletion of your personal data ("right to be forgotten").</div>
            </div>
          </div>
          <div class="right-item">
            <div class="right-icon"><i class="fas fa-pause-circle"></i></div>
            <div>
              <div class="right-label">Right to Restriction</div>
              <div class="right-desc">Request that we limit how we process your data in certain circumstances.</div>
            </div>
          </div>
          <div class="right-item">
            <div class="right-icon"><i class="fas fa-download"></i></div>
            <div>
              <div class="right-label">Data Portability</div>
              <div class="right-desc">Receive your data in a structured, machine-readable format.</div>
            </div>
          </div>
          <div class="right-item">
            <div class="right-icon"><i class="fas fa-hand-paper"></i></div>
            <div>
              <div class="right-label">Right to Object</div>
              <div class="right-desc">Object to processing based on legitimate interest, including direct marketing.</div>
            </div>
          </div>
          <div class="right-item">
            <div class="right-icon"><i class="fas fa-robot"></i></div>
            <div>
              <div class="right-label">Automated Decisions</div>
              <div class="right-desc">Request human review of decisions made solely by automated processing.</div>
            </div>
          </div>
          <div class="right-item">
            <div class="right-icon"><i class="fas fa-undo"></i></div>
            <div>
              <div class="right-label">Withdraw Consent</div>
              <div class="right-desc">Withdraw consent at any time where processing is based on your consent.</div>
            </div>
          </div>
        </div>
        <p class="legal-text" style="margin-top:18px">
          To exercise any of these rights, contact us at <strong>privacy@clickmartx.com</strong>. We will respond within 30 days. You also have the right to lodge a complaint with your national Data Protection Authority.
        </p>
      </div>

      {{-- 8. Security --}}
      <div class="legal-section" id="security">
        <h2 class="legal-section-title"><span class="sec-num">8</span> Security</h2>
        <p class="legal-text">
          Clickmartx implements industry-standard security measures to protect your personal data, including HTTPS encryption for all Platform communications, secure password hashing, role-based access controls, and regular security audits.
        </p>
        <p class="legal-text">
          While we take every reasonable precaution, no method of data transmission or storage is 100% secure. We encourage you to use a strong, unique password for your account and to notify us immediately at <strong>security@clickmartx.com</strong> if you suspect unauthorised access to your account.
        </p>
      </div>

      {{-- 9. Cookies --}}
      <div class="legal-section" id="cookies">
        <h2 class="legal-section-title"><span class="sec-num">9</span> Cookies</h2>
        <p class="legal-text">We use cookies and similar technologies to operate and improve our Platform. Cookies are small text files stored on your device.</p>
        <div class="legal-table-wrap">
          <table class="legal-table">
            <thead>
              <tr><th>Cookie Type</th><th>Purpose</th><th>Duration</th></tr>
            </thead>
            <tbody>
              <tr><td><strong>Essential</strong></td><td>Required for login, session management, and security. Cannot be disabled.</td><td>Session / 1 year</td></tr>
              <tr><td><strong>Analytics</strong></td><td>Google Analytics — page views, traffic sources, and usage patterns.</td><td>Up to 2 years</td></tr>
              <tr><td><strong>Functional</strong></td><td>Remember your preferences (language, timezone, UI settings).</td><td>1 year</td></tr>
              <tr><td><strong>Marketing</strong></td><td>Targeted advertising via Facebook Pixel and Google Ads.</td><td>Up to 2 years</td></tr>
            </tbody>
          </table>
        </div>
        <p class="legal-text">You can manage or disable non-essential cookies through your browser settings or via our cookie consent banner. Note that disabling certain cookies may affect Platform functionality.</p>
      </div>

    </div>{{-- /panel-privacy --}}

    {{-- ════════════════════════════════════
         TERMS OF SERVICE PANEL
    ════════════════════════════════════ --}}
    <div class="doc-panel" id="panel-tos">

      <div class="updated-ribbon">
        <i class="far fa-clock"></i>
        Last revised: {{ date('Y-m-d') }} &nbsp;·&nbsp; By using Clickmartx, you agree to these Terms of Service.
      </div>

      <div class="legal-section" id="tos-acceptance">
        <h2 class="legal-section-title"><span class="sec-num">1</span> Acceptance of Terms</h2>
        <p class="legal-text">
          By accessing or using the Clickmartx website, mobile application, or any related service (collectively, the "Platform"), you agree to be bound by these Terms of Service ("Terms") and our Privacy Policy. If you do not agree to these Terms, you must not use our Platform.
        </p>
        <p class="legal-text">
          We reserve the right to modify these Terms at any time. We will notify you of significant changes via email or a prominent notice on the Platform. Your continued use of the Platform after such changes constitutes your acceptance of the revised Terms.
        </p>
        <div class="legal-highlight">
          <i class="fas fa-info-circle"></i>
          These Terms constitute a legally binding agreement between you and Clickmartx. Please read them carefully before creating an account or purchasing a course.
        </div>
      </div>

      <div class="legal-section" id="tos-account">
        <h2 class="legal-section-title"><span class="sec-num">2</span> Your Account</h2>
        <p class="legal-text">To access most features of our Platform, you must create an account. You agree to:</p>
        <ul class="legal-list">
          <li>Provide accurate, current, and complete information during registration.</li>
          <li>Maintain the security of your account credentials and not share them with any third party.</li>
          <li>Notify us immediately of any unauthorised access to or use of your account.</li>
          <li>Accept responsibility for all activities that occur under your account.</li>
          <li>Not create multiple accounts, use another person's account, or create accounts for deceptive purposes.</li>
        </ul>
        <p class="legal-text">
          You must be at least 16 years old to create an account. Users under 18 must have parental or guardian consent. We reserve the right to terminate accounts that violate these Terms.
        </p>
      </div>

      <div class="legal-section" id="tos-courses">
        <h2 class="legal-section-title"><span class="sec-num">3</span> Courses &amp; Content</h2>
        <h3 class="legal-sub-title">3.1 License</h3>
        <p class="legal-text">
          Upon purchase of a course, Clickmartx grants you a limited, non-exclusive, non-transferable, personal license to access and view the course content for your own personal, non-commercial educational use. This license does not include any right to resell, share, sublicense, or otherwise distribute the content.
        </p>
        <h3 class="legal-sub-title">3.2 Content Availability</h3>
        <p class="legal-text">
          Clickmartx reserves the right to update, modify, or remove course content at any time for quality, accuracy, or compliance reasons. Where material changes are made to a course you have purchased, we will notify you and, where appropriate, provide access to updated materials.
        </p>
        <h3 class="legal-sub-title">3.3 Certificates</h3>
        <p class="legal-text">
          Completion certificates are issued upon successful completion of course requirements (as defined per course). Certificates are for personal recognition only and do not constitute an academic qualification unless otherwise stated.
        </p>
        <div class="legal-warning">
          <i class="fas fa-ban"></i>
          <strong>Prohibited:</strong> Recording, downloading (except where expressly permitted), screen-capturing, reproducing, or distributing course content in any form is strictly prohibited and may result in account termination and legal action.
        </div>
      </div>

      <div class="legal-section" id="tos-payments">
        <h2 class="legal-section-title"><span class="sec-num">4</span> Payments &amp; Pricing</h2>
        <ul class="legal-list">
          <li>All prices are displayed in USD. Applicable taxes may be added at checkout depending on your location.</li>
          <li>Payments are processed securely via Stripe or PayPal. By providing payment details, you authorise Clickmartx to charge the applicable fees.</li>
          <li>Course prices are subject to change. Promotional or discounted prices apply only at the time of purchase.</li>
          <li>If a payment fails, we will notify you and your access to purchased content may be suspended until payment is resolved.</li>
        </ul>
      </div>

      <div class="legal-section" id="tos-conduct">
        <h2 class="legal-section-title"><span class="sec-num">5</span> Prohibited Conduct</h2>
        <p class="legal-text">You agree not to engage in any of the following activities on or through our Platform:</p>
        <ul class="legal-list">
          <li>Violating any applicable local, national, or international law or regulation.</li>
          <li>Uploading, posting, or transmitting any content that is harmful, offensive, defamatory, abusive, or violates any third party's rights.</li>
          <li>Attempting to gain unauthorised access to any part of the Platform or its related systems.</li>
          <li>Using automated tools, bots, or scrapers to access, collect, or index data from the Platform without our prior written consent.</li>
          <li>Reverse engineering, decompiling, or otherwise attempting to extract source code from our Platform.</li>
          <li>Using the Platform for any commercial purpose without our prior written consent.</li>
          <li>Impersonating any person or entity, or misrepresenting your affiliation with any person or entity.</li>
          <li>Distributing unsolicited commercial communications (spam) through the Platform.</li>
        </ul>
        <p class="legal-text">Violations may result in immediate account suspension or termination and, where appropriate, reporting to law enforcement authorities.</p>
      </div>

      <div class="legal-section" id="tos-ip">
        <h2 class="legal-section-title"><span class="sec-num">6</span> Intellectual Property</h2>
        <p class="legal-text">
          All content on the Clickmartx Platform — including but not limited to course videos, audio, text, graphics, logos, and software — is the exclusive property of Clickmartx or its content licensors and is protected by international copyright, trademark, and other intellectual property laws.
        </p>
        <p class="legal-text">
          You retain ownership of any content you submit, post, or display on the Platform (e.g., forum posts, course reviews). By submitting content, you grant Clickmartx a worldwide, royalty-free, non-exclusive license to use, reproduce, modify, and display such content in connection with the operation of the Platform.
        </p>
        <p class="legal-text">
          If you believe any content on the Platform infringes your intellectual property rights, please notify us at <strong>legal@clickmartx.com</strong> with full details of the alleged infringement.
        </p>
      </div>

      <div class="legal-section" id="tos-liability">
        <h2 class="legal-section-title"><span class="sec-num">7</span> Disclaimers &amp; Limitation of Liability</h2>
        <p class="legal-text">
          The Platform and its content are provided "as is" and "as available" without warranties of any kind, either express or implied, including but not limited to warranties of merchantability, fitness for a particular purpose, or non-infringement.
        </p>
        <p class="legal-text">
          Clickmartx does not guarantee that the Platform will be uninterrupted, error-free, or free from viruses or other harmful components. We are not responsible for any career outcomes, employment, or professional results from the use of our courses.
        </p>
        <div class="legal-warning">
          <i class="fas fa-exclamation-circle"></i>
          To the maximum extent permitted by law, Clickmartx's total liability to you for any claims arising out of or related to these Terms or the Platform shall not exceed the amount paid by you to Clickmartx in the 12 months preceding the claim.
        </div>
      </div>

      <div class="legal-section" id="tos-termination">
        <h2 class="legal-section-title"><span class="sec-num">8</span> Termination</h2>
        <p class="legal-text">
          Either party may terminate the agreement at any time. You may close your account by contacting us at <strong>support@clickmartx.com</strong>. We reserve the right to suspend or terminate your account immediately and without notice if you breach these Terms or engage in conduct that we reasonably determine to be harmful to the Platform, other users, or third parties.
        </p>
        <p class="legal-text">
          Upon termination, your right to access the Platform and any course content will cease. Provisions of these Terms that by their nature should survive termination (including intellectual property, disclaimers, and limitation of liability) will remain in effect.
        </p>
      </div>

      <div class="legal-section" id="tos-governing">
        <h2 class="legal-section-title"><span class="sec-num">9</span> Governing Law &amp; Disputes</h2>
        <p class="legal-text">
          These Terms are governed by and construed in accordance with the laws of Qatar (the State of Qatar), without regard to conflict of law principles. Any disputes arising from or relating to these Terms or the Platform shall be resolved in the competent courts of Doha, Qatar.
        </p>
        <p class="legal-text">
          Before initiating any formal legal proceedings, we encourage you to contact us directly at <strong>legal@clickmartx.com</strong> to seek an amicable resolution.
        </p>
      </div>

    </div>{{-- /panel-tos --}}

    {{-- ════════════════════════════════════
         REFUND POLICY PANEL
    ════════════════════════════════════ --}}
    <div class="doc-panel" id="panel-refund">

      <div class="updated-ribbon">
        <i class="far fa-clock"></i>
        Last revised: {{ date('Y-m-d') }} &nbsp;·&nbsp; Our 30-day satisfaction guarantee.
      </div>

      <div class="legal-section" id="refund-policy">
        <h2 class="legal-section-title"><span class="sec-num">1</span> Our 30-Day Guarantee</h2>
        <div class="legal-highlight">
          <i class="fas fa-award"></i>
          Clickmartx offers a <strong>30-day money-back guarantee</strong> on all course purchases. If you are not satisfied with a course for any reason, you may request a full refund within 30 days of your original purchase date.
        </div>
        <p class="legal-text">
          We believe in the quality of our courses and want every learner to feel confident in their purchase. Our refund policy is designed to be fair to both students and instructors.
        </p>
      </div>

      <div class="legal-section">
        <h2 class="legal-section-title"><span class="sec-num">2</span> Eligibility for Refund</h2>
        <p class="legal-text">You are eligible for a refund if:</p>
        <ul class="legal-list">
          <li>Your refund request is submitted within <strong>30 calendar days</strong> of the original purchase date.</li>
          <li>You have not completed more than <strong>30% of the course content</strong>.</li>
          <li>The course has not been completed and a certificate has not been issued.</li>
          <li>The request is submitted to <strong>support@clickmartx.com</strong> with your order reference number.</li>
        </ul>
        <h3 class="legal-sub-title">Exceptions — Refunds are not available for:</h3>
        <ul class="legal-list">
          <li>Courses where more than 30% of the content has been accessed.</li>
          <li>Completed courses for which a certificate has been issued.</li>
          <li>Courses purchased as part of a bundle or promotional package (unless the entire bundle is returned).</li>
          <li>Subscription fees after the billing period has commenced.</li>
          <li>Requests submitted more than 30 days after the purchase date.</li>
        </ul>
      </div>

      <div class="legal-section">
        <h2 class="legal-section-title"><span class="sec-num">3</span> How to Request a Refund</h2>
        <ul class="legal-list num">
          <li>Email <strong>support@clickmartx.com</strong> with the subject line "Refund Request — [Order Number]".</li>
          <li>Include your full name, registered email address, order reference number, and a brief reason for your refund request.</li>
          <li>Our team will review your request within <strong>2–3 business days</strong> and notify you of the decision by email.</li>
          <li>Approved refunds are processed within <strong>5–10 business days</strong> to your original payment method.</li>
        </ul>
        <div class="legal-warning">
          <i class="fas fa-info-circle"></i>
          Refund processing times may vary depending on your bank or payment provider. Clickmartx is not responsible for delays caused by third-party financial institutions.
        </div>
      </div>

      <div class="legal-section">
        <h2 class="legal-section-title"><span class="sec-num">4</span> Course Cancellation by Clickmartx</h2>
        <p class="legal-text">
          In the rare event that Clickmartx discontinues or substantially changes a course you have purchased, we will notify you via email and offer either a full refund or access to a comparable replacement course at no additional charge, at your discretion.
        </p>
      </div>

      {{-- Contact DPO --}}
      <div class="legal-section" id="contact-dpo">
        <h2 class="legal-section-title"><span class="sec-num">5</span> Contact Us</h2>
        <p class="legal-text">For all privacy, legal, or refund enquiries, please reach out through the channels below. We aim to respond to all requests within 2–5 business days.</p>
        <div class="contact-card">
          <div class="contact-card-icon"><i class="fas fa-envelope-open-text"></i></div>
          <div class="contact-card-text">
            <div class="label">Privacy &amp; Legal Enquiries</div>
            <div class="val">privacy@clickmartx.com</div>
            <div class="sub">Data Protection Officer — response within 5 business days</div>
          </div>
          <a href="mailto:privacy@clickmartx.com" class="btn-contact-email">Send Email</a>
        </div>
        <div class="contact-card" style="margin-top:12px">
          <div class="contact-card-icon"><i class="fas fa-headset"></i></div>
          <div class="contact-card-text">
            <div class="label">Customer Support &amp; Refunds</div>
            <div class="val">support@clickmartx.com</div>
            <div class="sub">Sun – Thu, 9:00 AM – 6:00 PM (AST) · Qatar, Doha</div>
          </div>
          <a href="mailto:support@clickmartx.com" class="btn-contact-email">Send Email</a>
        </div>
      </div>

    </div>{{-- /panel-refund --}}

  </main>
</div>

{{-- ══ FOOTER ══ --}}
<footer class="site-footer">
  <div class="footer-top">
    <div class="footer-brand-col">
      <a class="footer-brand" href="{{ url('/') }}">
        <span class="brand-icon" style="color:var(--gold)">◈</span>
        <span>Clickmartx</span>
      </a>
      <p class="footer-tagline">Transforming ambition into achievement through world-class online education.</p>
      <div class="footer-socials">
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
        <a href="#"><i class="fab fa-facebook-f"></i></a>
      </div>
    </div>
    <div class="footer-links-col">
      <h4>Legal</h4>
      <ul>
        <li><a href="#introduction">Privacy Policy</a></li>
        <li><a href="#tos-acceptance">Terms of Service</a></li>
        <li><a href="#refund-policy">Refund Policy</a></li>
        <li><a href="#cookies">Cookie Policy</a></li>
      </ul>
    </div>
    <div class="footer-links-col">
      <h4>Platform</h4>
      <ul>
        <li><a href="{{ url('/#courses') }}">Courses</a></li>
        <li><a href="{{ url('/#about') }}">About Us</a></li>
        <li><a href="{{ url('/#contact') }}">Contact</a></li>
        <li><a href="#">Careers</a></li>
      </ul>
    </div>
    <div class="footer-links-col">
      <h4>Support</h4>
      <ul>
        <li><a href="#">Help Center</a></li>
        <li><a href="#">System Status</a></li>
        <li><a href="#">Report Abuse</a></li>
        <li><a href="mailto:support@clickmartx.com">Email Support</a></li>
      </ul>
    </div>
    <div class="footer-newsletter-col">
      <h4>Stay Updated</h4>
      <p>Get the latest courses and learning tips in your inbox.</p>
      <form class="footer-newsletter" onsubmit="return false">
        <input type="email" placeholder="Your email address">
        <button type="submit"><i class="fas fa-arrow-right"></i></button>
      </form>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© {{ date('Y') }} Clickmartx. All rights reserved. Made with <span style="color:#e74c3c">♥</span> in Qatar.</p>
    <div class="footer-bottom-links">
      <a href="#introduction">Privacy</a>
      <a href="#tos-acceptance">Terms</a>
      <a href="#cookies">Cookies</a>
      <a href="#refund-policy">Refunds</a>
    </div>
  </div>
</footer>

{{-- Scroll to top --}}
<button class="scroll-top-btn" id="scrollTopBtn" aria-label="Back to top">
  <i class="fas fa-arrow-up"></i>
</button>

<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script>
/* ── Navbar scroll ── */
const navbar = document.getElementById('siteNavbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 60);
});

/* ── Mobile nav toggle ── */
document.getElementById('navToggle').addEventListener('click', function () {
  document.getElementById('navLinks').classList.toggle('open');
  this.classList.toggle('active');
});

/* ── Doc tab switcher ── */
document.querySelectorAll('.doc-tab').forEach(tab => {
  tab.addEventListener('click', function () {
    document.querySelectorAll('.doc-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.doc-panel').forEach(p => p.classList.remove('active'));
    this.classList.add('active');
    document.getElementById('panel-' + this.dataset.panel).classList.add('active');
    window.scrollTo({ top: document.querySelector('.legal-layout').offsetTop - 84, behavior: 'smooth' });
  });
});

/* ── Sidebar active link on scroll ── */
const sections = document.querySelectorAll('.legal-section[id]');
const sidebarLinks = document.querySelectorAll('.sidebar-nav a');

const sectionObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const id = entry.target.getAttribute('id');
      sidebarLinks.forEach(link => {
        link.classList.toggle('active', link.getAttribute('href') === '#' + id);
      });
    }
  });
}, { rootMargin: '-20% 0px -70% 0px' });

sections.forEach(sec => sectionObserver.observe(sec));

/* ── Smooth scroll for sidebar links ── */
sidebarLinks.forEach(link => {
  link.addEventListener('click', function (e) {
    const href = this.getAttribute('href');
    if (href.startsWith('#')) {
      e.preventDefault();
      const target = document.querySelector(href);
      if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }
  });
});

/* ── Scroll to top button ── */
const scrollTopBtn = document.getElementById('scrollTopBtn');
window.addEventListener('scroll', () => {
  scrollTopBtn.classList.toggle('visible', window.scrollY > 400);
});
scrollTopBtn.addEventListener('click', () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>

</body>
</html>
