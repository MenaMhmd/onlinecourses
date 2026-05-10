<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Students — Online Courses Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{
            --primary:#e0a030;--primary-dark:#c09020;--primary-light:rgba(224,160,48,.10);--primary-glow:rgba(224,160,48,.22);
            --gold:#b8922a;--gold-light:rgba(184,146,42,.10);--bg:#f4f6f8;--surface:#ffffff;--surface2:#f0f3f6;--surface3:#e8ecf0;
            --text:#1a2733;--muted:#6a8099;--border:rgba(14,124,134,.15);--border-soft:rgba(0,0,0,.08);
            --danger:#d03050;--warn:#c07a10;--success:#1a9a60;--sidebar-w:265px;--r:12px;
        }
        body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;overflow-x:hidden}
        ::-webkit-scrollbar{width:4px}::-webkit-scrollbar-track{background:var(--bg)}::-webkit-scrollbar-thumb{background:var(--primary);border-radius:99px}

        .sidebar{width:var(--sidebar-w);background:#0d1117;border-right:1px solid rgba(14,124,134,.2);display:flex;flex-direction:column;position:fixed;top:0;left:0;bottom:0;z-index:200;transition:transform .3s ease}
        .sb-logo{padding:24px 22px 20px;border-bottom:1px solid rgba(14,124,134,.2);display:flex;align-items:center;gap:11px}
        .sb-icon{width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));display:grid;place-items:center;font-size:1.1rem;color:#fff;box-shadow:0 4px 16px var(--primary-glow)}
        .sb-brand{font-family:'Playfair Display',serif;font-weight:700;font-size:1.05rem;line-height:1.2;color:#edf0f4}
        .sb-brand em{color:#18c0cc;font-style:italic}
        .sb-nav{flex:1;padding:14px 0;overflow-y:auto}
        .nav-lbl{font-size:.62rem;letter-spacing:.13em;text-transform:uppercase;color:#4a6a80;padding:14px 22px 5px;opacity:.9}
        .ni{display:flex;align-items:center;gap:11px;padding:10px 20px;cursor:pointer;font-size:.855rem;color:#7a93a6;border-left:3px solid transparent;transition:all .2s;margin:1px 0;text-decoration:none}
        .ni:hover{color:#edf0f4;background:rgba(14,124,134,.08)}
        .ni.active{color:#18c0cc;background:rgba(14,124,134,.13);border-left-color:#18c0cc;font-weight:500}
        .ni svg{width:17px;height:17px;flex-shrink:0}
        .nb{margin-left:auto;background:var(--primary);color:#fff;font-size:.62rem;padding:2px 8px;border-radius:20px;font-weight:600}
        .sb-user{padding:14px 18px;border-top:1px solid rgba(14,124,134,.2);display:flex;align-items:center;gap:10px}
        .u-av{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),#b8922a);display:grid;place-items:center;font-family:'Playfair Display',serif;font-weight:700;font-size:.88rem;color:#fff;border:2px solid rgba(14,124,134,.4)}
        .u-info{flex:1}.u-info strong{display:block;font-size:.81rem;color:#edf0f4}.u-info small{font-size:.7rem;color:#4a6a80}
        .logout{background:none;border:none;cursor:pointer;color:#4a6a80;transition:color .2s;padding:4px}.logout:hover{color:#e05266}

        .main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column}
        .topbar{background:#0d1117;border-bottom:1px solid rgba(14,124,134,.2);padding:13px 30px;display:flex;align-items:center;gap:13px;position:sticky;top:0;z-index:50}
        .hbg{display:none;background:rgba(14,124,134,.12);border:1px solid rgba(14,124,134,.25);border-radius:8px;padding:7px;cursor:pointer;color:#edf0f4}
        .tb-title{font-family:'Playfair Display',serif;font-weight:700;font-size:1.05rem;flex:1;color:#edf0f4}
        .tb-search{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);border-radius:9px;padding:8px 13px;width:240px}
        .tb-search input{background:none;border:none;outline:none;color:#edf0f4;font-size:.81rem;width:100%;font-family:'DM Sans',sans-serif}
        .tb-search input::placeholder{color:#4a6a80}
        .tb-acts{display:flex;align-items:center;gap:8px}
        .tb-btn{width:35px;height:35px;border-radius:9px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);display:grid;place-items:center;cursor:pointer;color:#7a93a6;transition:all .2s;position:relative}
        .tb-btn:hover{color:#18c0cc;border-color:rgba(14,124,134,.35)}
        .tb-btn .dot{position:absolute;top:7px;right:7px;width:7px;height:7px;border-radius:50%;background:#e05266;border:2px solid #0d1117}

        .content{padding:28px 30px;flex:1;animation:fadeUp .3s ease}
        @keyframes fadeUp{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}

        .ph{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px}
        .ph h2{font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:var(--text)}
        .ph h2 em{color:var(--primary);font-style:italic}
        .ph p{font-size:.81rem;color:var(--muted);margin-top:3px}

        .badge{padding:3px 10px;border-radius:20px;font-size:.65rem;font-weight:600}
        .badge.pub{background:rgba(14,124,134,.10);color:#0a5f68}
        .badge.drft{background:rgba(184,146,42,.10);color:#8a6010}
        .badge.rev{background:rgba(208,48,80,.10);color:#a02040}

        .card{background:var(--surface);border:1px solid var(--border-soft);border-radius:var(--r);overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.06)}
        .st{width:100%;border-collapse:collapse}
        .st th{font-size:.63rem;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);padding:9px 13px;text-align:left;background:var(--surface2);border-bottom:1px solid var(--border-soft)}
        .st td{padding:11px 13px;border-bottom:1px solid var(--border-soft);font-size:.81rem;color:var(--text);vertical-align:middle}
        .st tr:hover td{background:var(--surface2)}
        .st tr:last-child td{border-bottom:none}
        .sav{width:31px;height:31px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:.7rem;font-weight:700;color:#fff;flex-shrink:0}
        .sc2{display:flex;align-items:center;gap:9px}
        .pw{background:var(--surface2);border-radius:20px;height:5px;width:88px}
        .pf{height:100%;border-radius:20px;background:linear-gradient(90deg,var(--primary),#b8922a)}

        .tb-search2{display:flex;align-items:center;gap:8px;background:var(--surface2);border:1px solid var(--border-soft);border-radius:9px;padding:8px 13px;width:220px}
        .tb-search2 input{background:none;border:none;outline:none;color:var(--text);font-size:.81rem;width:100%;font-family:'DM Sans',sans-serif}
        .tb-search2 input::placeholder{color:var(--muted)}

        .tb-btn2{padding:8px 16px;border-radius:9px;background:none;border:1px solid var(--border-soft);color:var(--muted);font-family:'DM Sans',sans-serif;font-size:.78rem;cursor:pointer;transition:all .2s}
        .tb-btn2:hover{border-color:rgba(14,124,134,.35);color:var(--primary);background:var(--primary-light)}

        .stats-mini{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px}
        .smc{background:var(--surface);border:1px solid var(--border-soft);border-radius:var(--r);padding:16px 18px;display:flex;align-items:center;gap:14px;box-shadow:0 1px 4px rgba(0,0,0,.06)}
        .smc-ico{font-size:1.6rem}
        .smc-lbl{font-size:.66rem;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);margin-bottom:3px}
        .smc-val{font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:900;color:var(--text)}

        .toast{position:fixed;bottom:26px;right:26px;z-index:9999;background:var(--surface);border:1px solid var(--primary);border-radius:11px;padding:13px 19px;display:flex;align-items:center;gap:11px;font-size:.83rem;box-shadow:0 8px 30px rgba(0,0,0,.15);transform:translateY(80px);opacity:0;transition:all .4s cubic-bezier(.34,1.56,.64,1);color:var(--text)}
        .toast.show{transform:translateY(0);opacity:1}
        .tico{color:var(--primary);font-size:1.05rem}

        .act-btn{background:none;border:none;cursor:pointer;padding:4px 7px;border-radius:6px;font-size:.75rem;color:var(--muted);transition:all .2s}
        .act-btn:hover{background:var(--primary-light);color:var(--primary)}

        .ov{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:150}.ov.show{display:block}

        @media(max-width:1100px){.stats-mini{grid-template-columns:1fr 1fr}}
        @media(max-width:800px){.sidebar{transform:translateX(-100%)}.sidebar.open{transform:translateX(0)}.main{margin-left:0}.hbg{display:flex}.tb-search{display:none}.st th:nth-child(2),.st td:nth-child(2),.st th:nth-child(5),.st td:nth-child(5){display:none}}
        @media(max-width:520px){.content{padding:15px}.stats-mini{grid-template-columns:1fr}}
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
        <a class="ni" href="dashboard.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>Dashboard</a>
        <a class="ni" href="add-course.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>Add Course</a>
        <a class="ni" href="manage-courses.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>Manage Courses<span class="nb">12</span></a>
        <a class="ni active" href="students.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>Students</a>
        <div class="nav-lbl">Content</div>
        <a class="ni" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>Videos</a>
        <a class="ni" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>Resources</a>
        <a class="ni" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>Reviews<span class="nb">3</span></a>
        <div class="nav-lbl">System</div>
        <a class="ni" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 010 14.14M4.93 4.93a10 10 0 000 14.14"/></svg>Settings</a>
        <a class="ni" href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 20V10"/><path d="M12 20V4"/><path d="M6 20v-6"/></svg>Analytics</a>
    </nav>
    <div class="sb-user">
        <div class="u-av">A</div>
        <div class="u-info"><strong>Admin</strong><small>admin@courses.com</small></div>
        <button class="logout" title="Logout"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></button>
    </div>
</aside>

<main class="main">
    <header class="topbar">
        <button class="hbg" onclick="openSB()"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
        <div class="tb-title">Students</div>
        <div class="tb-search"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg><input type="text" placeholder="Search students…"></div>
        <div class="tb-acts">
            <div class="tb-btn"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg><div class="dot"></div></div>
            <div class="tb-btn"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 10-16 0"/></svg></div>
        </div>
    </header>
    <div class="content">
        <div class="ph">
            <div>
                <h2>All <em>Students</em></h2>
                <p>12,480 enrolled across all courses</p>
            </div>
            <div style="display:flex;gap:9px;align-items:center;flex-wrap:wrap">
                <div class="tb-search2"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--muted)"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg><input type="text" placeholder="Search students…" oninput="filterStudents(this.value)"></div>
                <button class="tb-btn2" onclick="toast('📤 Export CSV coming soon')">⬇ Export CSV</button>
            </div>
        </div>

        <div class="stats-mini">
            <div class="smc"><div class="smc-ico">🎓</div><div><div class="smc-lbl">Total Enrolled</div><div class="smc-val">12,480</div></div></div>
            <div class="smc"><div class="smc-ico">✅</div><div><div class="smc-lbl">Active Students</div><div class="smc-val">9,840</div></div></div>
            <div class="smc"><div class="smc-ico">📈</div><div><div class="smc-lbl">Avg. Progress</div><div class="smc-val">58%</div></div></div>
        </div>

        <div class="card">
            <table class="st" id="studentTable">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Progress</th>
                        <th>Joined</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="studentBody">
                    <tr>
                        <td><div class="sc2"><div class="sav" style="background:linear-gradient(135deg,var(--primary),#b8922a)">AH</div><strong>Ahmed Hassan</strong></div></td>
                        <td style="color:var(--muted)">ahmed@gmail.com</td>
                        <td>Flutter Masterclass</td>
                        <td><div class="pw"><div class="pf" style="width:72%"></div></div><small style="color:var(--muted);font-size:.68rem">72%</small></td>
                        <td style="color:var(--muted)">Jan 12, 2024</td>
                        <td><span class="badge pub">Active</span></td>
                        <td><button class="act-btn" onclick="toast('📧 Email sent to Ahmed')">✉</button><button class="act-btn" onclick="toast('👁 Viewing Ahmed\'s profile')">👁</button></td>
                    </tr>
                    <tr>
                        <td><div class="sc2"><div class="sav" style="background:linear-gradient(135deg,var(--gold),#d4a840)">SM</div><strong>Sara Mohamed</strong></div></td>
                        <td style="color:var(--muted)">sara@hotmail.com</td>
                        <td>Python & AI</td>
                        <td><div class="pw"><div class="pf" style="width:45%"></div></div><small style="color:var(--muted);font-size:.68rem">45%</small></td>
                        <td style="color:var(--muted)">Feb 3, 2024</td>
                        <td><span class="badge pub">Active</span></td>
                        <td><button class="act-btn" onclick="toast('📧 Email sent to Sara')">✉</button><button class="act-btn" onclick="toast('👁 Viewing Sara\'s profile')">👁</button></td>
                    </tr>
                    <tr>
                        <td><div class="sc2"><div class="sav" style="background:linear-gradient(135deg,var(--danger),#e06070)">KA</div><strong>Khalid Al-Rashid</strong></div></td>
                        <td style="color:var(--muted)">khalid@example.qa</td>
                        <td>Laravel Full Stack</td>
                        <td><div class="pw"><div class="pf" style="width:90%"></div></div><small style="color:var(--muted);font-size:.68rem">90%</small></td>
                        <td style="color:var(--muted)">Dec 20, 2023</td>
                        <td><span class="badge drft">Reviewing</span></td>
                        <td><button class="act-btn" onclick="toast('📧 Email sent to Khalid')">✉</button><button class="act-btn" onclick="toast('👁 Viewing Khalid\'s profile')">👁</button></td>
                    </tr>
                    <tr>
                        <td><div class="sc2"><div class="sav" style="background:linear-gradient(135deg,#1aa88a,#0e7c86)">LW</div><strong>Lara Williams</strong></div></td>
                        <td style="color:var(--muted)">lara@email.com</td>
                        <td>UI/UX Fundamentals</td>
                        <td><div class="pw"><div class="pf" style="width:30%"></div></div><small style="color:var(--muted);font-size:.68rem">30%</small></td>
                        <td style="color:var(--muted)">Mar 8, 2024</td>
                        <td><span class="badge pub">Active</span></td>
                        <td><button class="act-btn" onclick="toast('📧 Email sent to Lara')">✉</button><button class="act-btn" onclick="toast('👁 Viewing Lara\'s profile')">👁</button></td>
                    </tr>
                    <tr>
                        <td><div class="sc2"><div class="sav" style="background:linear-gradient(135deg,#2ab87a,#1a8a5a)">MN</div><strong>Mohammed Nasser</strong></div></td>
                        <td style="color:var(--muted)">m.nasser@work.qa</td>
                        <td>AWS Cloud Pro</td>
                        <td><div class="pw"><div class="pf" style="width:15%"></div></div><small style="color:var(--muted);font-size:.68rem">15%</small></td>
                        <td style="color:var(--muted)">Apr 1, 2024</td>
                        <td><span class="badge rev">Inactive</span></td>
                        <td><button class="act-btn" onclick="toast('📧 Email sent to Mohammed')">✉</button><button class="act-btn" onclick="toast('👁 Viewing Mohammed\'s profile')">👁</button></td>
                    </tr>
                    <tr>
                        <td><div class="sc2"><div class="sav" style="background:linear-gradient(135deg,#5a6aff,#3040cc)">OB</div><strong>Omar Basil</strong></div></td>
                        <td style="color:var(--muted)">omar.b@uni.edu</td>
                        <td>React & Next.js</td>
                        <td><div class="pw"><div class="pf" style="width:63%"></div></div><small style="color:var(--muted);font-size:.68rem">63%</small></td>
                        <td style="color:var(--muted)">Mar 22, 2024</td>
                        <td><span class="badge pub">Active</span></td>
                        <td><button class="act-btn" onclick="toast('📧 Email sent to Omar')">✉</button><button class="act-btn" onclick="toast('👁 Viewing Omar\'s profile')">👁</button></td>
                    </tr>
                    <tr>
                        <td><div class="sc2"><div class="sav" style="background:linear-gradient(135deg,#cc4488,#993366)">NF</div><strong>Nour Farouk</strong></div></td>
                        <td style="color:var(--muted)">nour.f@gmail.com</td>
                        <td>JavaScript Mastery</td>
                        <td><div class="pw"><div class="pf" style="width:82%"></div></div><small style="color:var(--muted);font-size:.68rem">82%</small></td>
                        <td style="color:var(--muted)">Feb 14, 2024</td>
                        <td><span class="badge pub">Active</span></td>
                        <td><button class="act-btn" onclick="toast('📧 Email sent to Nour')">✉</button><button class="act-btn" onclick="toast('👁 Viewing Nour\'s profile')">👁</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div class="toast" id="toastEl"><span class="tico">✅</span><span id="tmsg">Done!</span></div>

<script>
function openSB(){document.getElementById('sb').classList.add('open');document.getElementById('ov').classList.add('show')}
function closeSB(){document.getElementById('sb').classList.remove('open');document.getElementById('ov').classList.remove('show')}
function toast(msg){const t=document.getElementById('toastEl');document.getElementById('tmsg').textContent=msg;t.classList.add('show');setTimeout(()=>t.classList.remove('show'),3000)}
function filterStudents(val){
    const rows=document.querySelectorAll('#studentBody tr');
    rows.forEach(r=>{
        const text=r.textContent.toLowerCase();
        r.style.display=!val||text.includes(val.toLowerCase())?'':'none';
    });
}
</script>
</body>
</html>