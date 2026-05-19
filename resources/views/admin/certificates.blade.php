<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Certificates – Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">

<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'DM Sans', 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #020617, #0f172a, #1e293b);
    color: white;
    min-height: 100vh;
}

/* Layout */
.container { display: flex; }

/* Sidebar */
.sidebar {
    width: 250px;
    height: 100vh;
    padding: 25px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(12px);
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
}
.menu { flex: 1; }
.sidebar h2 { color: #a78bfa; margin-bottom: 30px; font-family: 'Syne', sans-serif; font-size: 20px; }
.sidebar a {
    display: block;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 10px;
    color: #cbd5e1;
    text-decoration: none;
    transition: 0.3s;
}
.sidebar a:hover { background: #7c3aed; transform: translateX(6px); }
.sidebar a.active { background: linear-gradient(135deg, #7c3aed, #a78bfa); color: white; }

/* Main */
.main { flex: 1; padding: 30px; overflow-x: hidden; }

/* Top bar */
.top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 28px;
    flex-wrap: wrap;
    gap: 14px;
}
.top-left h1 { font-family: 'Syne', sans-serif; font-size: 26px; font-weight: 800; }
.top-left h1 span { background: linear-gradient(135deg, #d4ac3a, #f0c040); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.top-left p { font-size: 13px; color: #64748b; margin-top: 4px; }

/* Stats strip */
.stats { display: flex; gap: 14px; margin-bottom: 24px; flex-wrap: wrap; }
.stat {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    padding: 16px 22px;
    min-width: 150px;
    flex: 1;
}
.stat-val { font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 800; margin-bottom: 4px; }
.stat-val.gold  { background: linear-gradient(135deg, #d4ac3a, #f0c040); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.stat-val.indigo { color: #818cf8; }
.stat-val.emerald { color: #34d399; }
.stat-label { font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 500; }

/* Search & filters */
.toolbar {
    display: flex;
    gap: 10px;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
}
.search-wrap { position: relative; flex: 1; min-width: 220px; }
.search-wrap span { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); font-size: 13px; pointer-events: none; }
.search-wrap input {
    width: 100%;
    padding: 10px 14px 10px 36px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.08);
    background: rgba(255,255,255,0.06);
    color: white;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: border-color .2s;
}
.search-wrap input:focus { border-color: rgba(167,139,250,.4); }
.search-wrap input::placeholder { color: #475569; }
.filter-select {
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.08);
    background: rgba(255,255,255,0.06);
    color: #cbd5e1;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    cursor: pointer;
}
.filter-select option { background: #1e293b; }

/* Table */
.table-wrap {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 16px;
    overflow: hidden;
}
table {
    width: 100%;
    border-collapse: collapse;
}
thead tr {
    background: rgba(124,58,237,0.15);
    border-bottom: 1px solid rgba(255,255,255,0.07);
}
thead th {
    padding: 13px 18px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    color: #94a3b8;
    white-space: nowrap;
}
tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.05);
    transition: background .18s;
}
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: rgba(124,58,237,0.08); }
td {
    padding: 14px 18px;
    font-size: 13px;
    vertical-align: middle;
    color: #cbd5e1;
}

/* Avatar chip */
.user-chip { display: flex; align-items: center; gap: 9px; }
.avatar {
    width: 32px; height: 32px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; flex-shrink: 0;
    color: #fff;
}
.avatar.learner  { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
.avatar.teacher  { background: linear-gradient(135deg, #0e7490, #10b981); }
.user-name { font-weight: 600; color: #f1f5f9; font-size: 13px; }
.user-email { font-size: 11px; color: #64748b; }

/* Skill pill */
.skill-pill {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 12px; border-radius: 20px;
    background: rgba(99,102,241,.14);
    border: 1px solid rgba(99,102,241,.25);
    color: #a5b4fc; font-size: 12px; font-weight: 600;
    white-space: nowrap;
}

/* Date */
.date-cell { font-size: 12px; color: #64748b; white-space: nowrap; }
.date-main { color: #94a3b8; font-weight: 500; }

/* Cert ID */
.cert-id {
    font-family: 'DM Sans', monospace;
    font-size: 11px;
    color: #d4ac3a;
    background: rgba(212,172,58,.1);
    padding: 3px 9px;
    border-radius: 6px;
    border: 1px solid rgba(212,172,58,.2);
    letter-spacing: 0.5px;
    white-space: nowrap;
}

/* View cert btn */
.btn-view-cert {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 600;
    background: linear-gradient(135deg, rgba(212,172,58,.18), rgba(245,158,11,.1));
    border: 1px solid rgba(212,172,58,.35);
    color: #d4ac3a; text-decoration: none;
    transition: .2s; white-space: nowrap;
}
.btn-view-cert:hover { background: linear-gradient(135deg, rgba(212,172,58,.3), rgba(245,158,11,.2)); color: #f0c040; }

/* Empty */
.empty-state {
    text-align: center; padding: 60px 20px;
    color: #475569;
}
.empty-state .empty-icon { font-size: 44px; margin-bottom: 12px; opacity: .4; }
.empty-state .empty-title { font-size: 16px; font-weight: 600; margin-bottom: 5px; }
.empty-state .empty-sub { font-size: 13px; }

/* Row count badge */
.row-count {
    font-size: 12px; color: #64748b;
    margin-top: 12px;
    padding: 0 4px;
}
</style>
</head>

<body>
<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>SkillSwap</h2>
        <div class="menu">
            <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
            <a href="{{ route('admin.users') }}">👥 Users</a>
            <a href="{{ route('admin.skills') }}">🧠 Skills</a>
            <a href="{{ route('admin.requests') }}">📩 Requests</a>
            <a href="{{ route('admin.certificates') }}" class="active">🏅 Certificates</a>
            <a href="{{ route('admin.export') }}">📥 Export Sheet</a>
        </div>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">🚪 Logout</a>
        <form id="logout-form" method="POST" action="{{ route('logout') }}">@csrf</form>
    </div>

    <!-- Main -->
    <div class="main">

        <div class="top">
            <div class="top-left">
                <h1>🏅 <span>Certificates</span> Issued</h1>
                <p>All skill-swap completions that have earned a certificate</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats">
            <div class="stat">
                <div class="stat-val gold">{{ $certificates->count() }}</div>
                <div class="stat-label">Total Certificates</div>
            </div>
            <div class="stat">
                <div class="stat-val indigo">{{ $certificates->pluck('sender_id')->unique()->count() }}</div>
                <div class="stat-label">Unique Learners</div>
            </div>
            <div class="stat">
                <div class="stat-val emerald">{{ $certificates->pluck('receiver_id')->unique()->count() }}</div>
                <div class="stat-label">Instructors</div>
            </div>
            <div class="stat">
                <div class="stat-val" style="color:#c084fc;">{{ $certificates->pluck('skill_id')->unique()->count() }}</div>
                <div class="stat-label">Unique Skills</div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="toolbar">
            <div class="search-wrap">
                <span>🔍</span>
                <input type="text" id="certSearch" placeholder="Search by learner, instructor, or skill…">
            </div>
            <select class="filter-select" id="skillFilter">
                <option value="">All Skills</option>
                @foreach($certificates->pluck('skill.name')->unique()->filter()->sort() as $skillName)
                    <option value="{{ strtolower($skillName) }}">{{ $skillName }}</option>
                @endforeach
            </select>
        </div>

        <!-- Table -->
        <div class="table-wrap">
            @if($certificates->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">🏅</div>
                    <div class="empty-title">No certificates yet</div>
                    <div class="empty-sub">Certificates appear once a learner marks their swap as completed.</div>
                </div>
            @else
            <table id="certTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Learner</th>
                        <th>Skill Learned</th>
                        <th>Instructor</th>
                        <th>Completed On</th>
                        <th>Certificate ID</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($certificates as $i => $req)
                    @php
                        $certId = 'SS-' . strtoupper(substr(md5($req->id . $req->sender_id . $req->skill_id), 0, 12));
                    @endphp
                    <tr class="cert-row"
                        data-search="{{ strtolower($req->sender->name . ' ' . $req->receiver->name . ' ' . optional($req->skill)->name) }}"
                        data-skill="{{ strtolower(optional($req->skill)->name) }}">
                        <td style="color:#475569; font-size:12px;">{{ $i + 1 }}</td>

                        {{-- Learner --}}
                        <td>
                            <div class="user-chip">
                                <div class="avatar learner">{{ strtoupper(substr($req->sender->name, 0, 1)) }}</div>
                                <div>
                                    <div class="user-name">{{ $req->sender->name }}</div>
                                    <div class="user-email">{{ $req->sender->email }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Skill --}}
                        <td><span class="skill-pill">◈ {{ optional($req->skill)->name ?? 'N/A' }}</span></td>

                        {{-- Instructor --}}
                        <td>
                            <div class="user-chip">
                                <div class="avatar teacher">{{ strtoupper(substr($req->receiver->name, 0, 1)) }}</div>
                                <div>
                                    <div class="user-name">{{ $req->receiver->name }}</div>
                                    <div class="user-email">{{ $req->receiver->email }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Date --}}
                        <td class="date-cell">
                            <div class="date-main">{{ $req->updated_at->format('d M Y') }}</div>
                            <div>{{ $req->updated_at->diffForHumans() }}</div>
                        </td>

                        {{-- Cert ID --}}
                        <td><span class="cert-id">{{ $certId }}</span></td>

                        {{-- Action --}}
                        <td>
                            <a href="{{ route('user.certificate', $req->id) }}" target="_blank" class="btn-view-cert">
                                🏅 View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="row-count" id="rowCount">Showing {{ $certificates->count() }} certificate(s)</div>
            @endif
        </div>

    </div>
</div>

<script>
    const searchInput  = document.getElementById('certSearch');
    const skillFilter  = document.getElementById('skillFilter');
    const rows         = document.querySelectorAll('.cert-row');
    const rowCount     = document.getElementById('rowCount');

    function applyFilters() {
        const q     = searchInput ? searchInput.value.toLowerCase() : '';
        const skill = skillFilter ? skillFilter.value.toLowerCase() : '';
        let visible = 0;

        rows.forEach(row => {
            const matchSearch = !q     || row.dataset.search.includes(q);
            const matchSkill  = !skill || row.dataset.skill === skill;
            const show        = matchSearch && matchSkill;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (rowCount) rowCount.textContent = `Showing ${visible} certificate(s)`;
    }

    searchInput && searchInput.addEventListener('input', applyFilters);
    skillFilter && skillFilter.addEventListener('change', applyFilters);
</script>

</body>
</html>
