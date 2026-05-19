@extends('layouts.app')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --indigo:    #6366f1;
    --violet:    #8b5cf6;
    --emerald:   #10b981;
    --sky:       #38bdf8;
    --rose:      #f43f5e;
    --amber:     #f59e0b;
    --surface-0: #080d1a;
    --surface-1: #0e1629;
    --surface-2: #141e35;
    --surface-3: #1a2540;
    --border:    rgba(255,255,255,0.07);
    --text-1:    #f1f5f9;
    --text-2:    #94a3b8;
    --text-3:    #64748b;
    --radius:    14px;
}

body { background: var(--surface-0); font-family: 'DM Sans', sans-serif; color: var(--text-1); min-height: 100vh; }
.layout { display: flex; min-height: 100vh; }

/* ── SIDEBAR ── */
.sidebar {
    width: 260px;
    background: var(--surface-1);
    border-right: 1px solid var(--border);
    display: flex; flex-direction: column;
    padding: 28px 18px;
    position: sticky; top: 0; height: 100vh;
    overflow-y: auto; flex-shrink: 0;
}
.brand { margin-bottom: 36px; padding: 0 6px; }
.brand-name {
    font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 800;
    background: linear-gradient(135deg, #818cf8, #c084fc);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
}
.brand-sub { font-size: 11px; color: var(--text-3); margin-top: 2px; letter-spacing: .5px; text-transform: uppercase; }

.sidebar-user {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 10px; background: var(--surface-2);
    border-radius: 12px; margin-bottom: 28px; border: 1px solid var(--border);
}
.avatar-circle {
    width: 38px; height: 38px; border-radius: 50%;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 700; flex-shrink: 0;
}
.sidebar-user-name { font-size: 13px; font-weight: 600; color: var(--text-1); }
.sidebar-user-email { font-size: 11px; color: var(--text-3); }

.nav-section-label {
    font-size: 10px; text-transform: uppercase; letter-spacing: 1px;
    color: var(--text-3); padding: 0 10px; margin-bottom: 8px; margin-top: 8px;
}
.nav-item {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 14px; border-radius: 10px;
    font-size: 14px; font-weight: 500; color: var(--text-2);
    text-decoration: none; transition: all .2s; margin-bottom: 2px; position: relative;
}
.nav-item:hover { background: rgba(99,102,241,.1); color: #a5b4fc; }
.nav-item.active {
    background: linear-gradient(90deg, rgba(99,102,241,.25), rgba(139,92,246,.15));
    color: #c4b5fd; border: 1px solid rgba(99,102,241,.2);
}
.nav-item.active::before {
    content: ''; position: absolute; left: 0; top: 50%;
    transform: translateY(-50%); width: 3px; height: 20px;
    background: linear-gradient(180deg, var(--indigo), var(--violet));
    border-radius: 0 3px 3px 0;
}
.nav-icon { width: 18px; font-size: 15px; text-align: center; }
.nav-badge {
    margin-left: auto; background: rgba(99,102,241,.25); color: #818cf8;
    font-size: 10px; padding: 2px 7px; border-radius: 20px; font-weight: 600;
}
.nav-badge.urgent { background: rgba(244,63,94,.2); color: #fb7185; }

.sidebar-footer { margin-top: auto; padding-top: 16px; }
.logout-btn {
    display: flex; align-items: center; gap: 10px; width: 100%;
    padding: 10px 14px; border-radius: 10px;
    background: rgba(244,63,94,.08); border: 1px solid rgba(244,63,94,.2);
    color: #fb7185; font-size: 13px; font-weight: 600; cursor: pointer;
    transition: all .2s; font-family: 'DM Sans', sans-serif;
}
.logout-btn:hover { background: rgba(244,63,94,.15); }
.divider { border: none; border-top: 1px solid var(--border); margin: 16px 0; }

/* ── MAIN ── */
.main {
    flex: 1; padding: 32px 36px; overflow-x: hidden;
    background:
        radial-gradient(ellipse 60% 40% at 90% 0%, rgba(99,102,241,.12), transparent),
        radial-gradient(ellipse 40% 50% at 0% 100%, rgba(139,92,246,.08), transparent),
        var(--surface-0);
}

/* Topbar */
.topbar { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px; }
.topbar-title { font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 800; letter-spacing: -.5px; }
.topbar-title span { background: linear-gradient(135deg, #818cf8, #c084fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.topbar-sub { font-size: 13px; color: var(--text-3); margin-top: 4px; }

/* Stats */
.stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 24px; }
.stat-card {
    background: var(--surface-1); border: 1px solid var(--border);
    border-radius: var(--radius); padding: 18px 20px; transition: .25s;
}
.stat-card:hover { transform: translateY(-3px); border-color: rgba(99,102,241,.3); }
.stat-icon { width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 15px; margin-bottom: 12px; }
.stat-icon.sky     { background: rgba(56,189,248,.15); }
.stat-icon.emerald { background: rgba(16,185,129,.15); }
.stat-icon.amber   { background: rgba(245,158,11,.15); }
.stat-icon.violet  { background: rgba(139,92,246,.15); }
.stat-label { font-size: 11px; color: var(--text-3); margin-bottom: 4px; text-transform: uppercase; letter-spacing: .4px; font-weight: 500; }
.stat-value { font-size: 28px; font-weight: 700; font-family: 'Syne', sans-serif; }
.stat-value.sky     { color: var(--sky); }
.stat-value.emerald { color: var(--emerald); }
.stat-value.amber   { color: var(--amber); }
.stat-value.violet  { color: #a78bfa; }
.stat-sub { font-size: 11px; color: var(--text-3); margin-top: 3px; }

/* Tabs */
.tabs-bar {
    display: flex; gap: 4px;
    background: var(--surface-1); border: 1px solid var(--border);
    border-radius: 12px; padding: 5px; margin-bottom: 20px;
    width: fit-content;
}
.tab-btn {
    padding: 9px 22px; border-radius: 9px; font-size: 13px; font-weight: 600;
    cursor: pointer; border: none; transition: all .2s; font-family: 'DM Sans', sans-serif;
    color: var(--text-2); background: transparent;
    display: flex; align-items: center; gap: 7px;
}
.tab-btn.active { background: linear-gradient(135deg, var(--indigo), var(--violet)); color: #fff; box-shadow: 0 4px 12px rgba(99,102,241,.3); }
.tab-btn:not(.active):hover { background: rgba(99,102,241,.1); color: #a5b4fc; }
.tab-count {
    font-size: 10px; padding: 1px 6px; border-radius: 10px; font-weight: 700;
}
.tab-btn.active .tab-count { background: rgba(255,255,255,.25); color: #fff; }
.tab-btn:not(.active) .tab-count { background: var(--surface-2); color: var(--text-3); }

/* Filter bar */
.filter-bar { display: flex; gap: 10px; align-items: center; margin-bottom: 18px; flex-wrap: wrap; }
.search-wrap { position: relative; flex: 1; min-width: 200px; }
.search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 13px; color: var(--text-3); pointer-events: none; }
.search-input {
    width: 100%; padding: 9px 12px 9px 36px;
    background: var(--surface-2); border: 1px solid var(--border);
    border-radius: 10px; color: var(--text-1); font-size: 13px;
    font-family: 'DM Sans', sans-serif; outline: none; transition: border-color .2s;
}
.search-input:focus { border-color: rgba(99,102,241,.4); }
.search-input::placeholder { color: var(--text-3); }
.filter-select {
    padding: 9px 14px; background: var(--surface-2); border: 1px solid var(--border);
    border-radius: 10px; color: var(--text-2); font-size: 13px;
    font-family: 'DM Sans', sans-serif; outline: none; cursor: pointer;
}
.filter-select:focus { border-color: rgba(99,102,241,.35); }

/* Panel */
.panel { background: var(--surface-1); border: 1px solid var(--border); border-radius: var(--radius); padding: 22px; }
.panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
.panel-title { font-size: 15px; font-weight: 600; color: var(--text-1); }

/* Request card */
.req-card {
    background: var(--surface-2); border: 1px solid var(--border);
    border-radius: 12px; padding: 16px 18px; margin-bottom: 10px;
    transition: all .2s; position: relative; overflow: hidden;
}
.req-card::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0;
    width: 3px; border-radius: 3px 0 0 3px;
}
.req-card.sent::before    { background: var(--sky); }
.req-card.received::before{ background: var(--emerald); }
.req-card:hover { border-color: rgba(99,102,241,.25); transform: translateX(3px); }

.req-card-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
.req-person { display: flex; align-items: center; gap: 10px; }
.req-avatar {
    width: 36px; height: 36px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; flex-shrink: 0;
}
.req-avatar.sent     { background: rgba(56,189,248,.15); color: var(--sky); }
.req-avatar.received { background: rgba(16,185,129,.15); color: var(--emerald); }
.req-name { font-size: 14px; font-weight: 600; color: var(--text-1); }
.req-meta { font-size: 11px; color: var(--text-3); margin-top: 1px; }

.req-card-body { padding-left: 46px; }
.req-skill-name {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 4px 11px; border-radius: 8px; font-size: 12px; font-weight: 600;
    background: rgba(99,102,241,.1); border: 1px solid rgba(99,102,241,.2); color: #a5b4fc;
    margin-bottom: 10px;
}

/* Status badges */
.badge { padding: 4px 11px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.badge.pending  { background: rgba(245,158,11,.15); color: var(--amber); }
.badge.accepted { background: rgba(16,185,129,.15);  color: var(--emerald); }
.badge.completed { background: rgba(99,102,241,.15); color: #818cf8; }

.badge.rejected { background: rgba(244,63,94,.12);   color: #fb7185; }

/* Action buttons */
.action-row { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
.btn-accept {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 16px; border-radius: 8px; font-size: 12px; font-weight: 600;
    background: rgba(16,185,129,.12); border: 1px solid rgba(16,185,129,.3);
    color: var(--emerald); cursor: pointer; transition: .2s; font-family: 'DM Sans', sans-serif;
}
.btn-accept:hover { background: rgba(16,185,129,.22); }
.btn-reject {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 16px; border-radius: 8px; font-size: 12px; font-weight: 600;
    background: rgba(244,63,94,.08); border: 1px solid rgba(244,63,94,.2);
    color: #fb7185; cursor: pointer; transition: .2s; font-family: 'DM Sans', sans-serif;
}
.btn-reject:hover { background: rgba(244,63,94,.16); }
.btn-meet {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 16px; border-radius: 8px; font-size: 12px; font-weight: 600;
    background: rgba(16,185,129,.12); border: 1px solid rgba(16,185,129,.3);
    color: var(--emerald); text-decoration: none; transition: .2s;
}
.btn-meet:hover { background: rgba(16,185,129,.22); }

.btn-complete {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 16px; border-radius: 8px; font-size: 12px; font-weight: 600;
    background: rgba(99,102,241,.12); border: 1px solid rgba(99,102,241,.3);
    color: #818cf8; cursor: pointer; transition: .2s;
    font-family: 'DM Sans', sans-serif;
}
.btn-complete:hover { background: rgba(99,102,241,.22); }
.btn-complete-done {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 16px; border-radius: 8px; font-size: 12px; font-weight: 600;
    background: rgba(99,102,241,.07); border: 1px solid rgba(99,102,241,.15);
    color: #64748b; cursor: default;
}
.btn-complete-disabled {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 16px; border-radius: 8px; font-size: 12px; font-weight: 600;
    background: rgba(255,255,255,.03); border: 1px solid rgba(255,255,255,.07);
    color: var(--text-3); cursor: not-allowed; opacity: 0.5;
    font-family: 'DM Sans', sans-serif;
}
.btn-certificate {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 16px; border-radius: 8px; font-size: 12px; font-weight: 600;
    background: linear-gradient(135deg, rgba(184,164,106,.18), rgba(245,158,11,.12));
    border: 1px solid rgba(184,164,106,.45);
    color: #d4ac3a; cursor: pointer; transition: .2s;
    font-family: 'DM Sans', sans-serif; text-decoration: none;
}
.btn-certificate:hover { background: linear-gradient(135deg, rgba(184,164,106,.3), rgba(245,158,11,.2)); color: #f0c040; }

/* Tab panels */
.tab-panel { display: none; }
.tab-panel.active { display: block; }

/* Empty */
.empty-state { text-align: center; padding: 50px 20px; color: var(--text-3); }
.empty-icon  { font-size: 42px; margin-bottom: 10px; opacity: .6; }
.empty-title { font-size: 15px; font-weight: 600; color: var(--text-2); margin-bottom: 5px; }
.empty-sub   { font-size: 13px; }

/* Timeline dot for sent (right sidebar) */
.timeline-dot {
    width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; margin-top: 5px;
}
.timeline-item { display: flex; gap: 10px; padding: 9px 0; border-bottom: 1px solid var(--border); }
.timeline-item:last-child { border-bottom: none; }
.timeline-text { font-size: 12px; color: var(--text-2); line-height: 1.5; }
.timeline-text strong { color: var(--text-1); font-weight: 600; }
.timeline-time { font-size: 10px; color: var(--text-3); margin-top: 2px; }

::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--surface-3); border-radius: 4px; }
</style>


<div class="layout">

    {{-- ══════════ SIDEBAR ══════════ --}}
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-name">SkillSwap</div>
            <div class="brand-sub">Learn · Connect · Grow</div>
        </div>

        <div class="sidebar-user">
            <div class="avatar-circle">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div>
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-email">{{ Str::limit(auth()->user()->email, 22) }}</div>
            </div>
        </div>

        <div class="nav-section-label">Main Menu</div>
        <nav>
            <a href="{{ route('user.dashboard') }}" class="nav-item">
                <span class="nav-icon">⊞</span> Dashboard
            </a>
            <a href="{{ route('user.skills') }}" class="nav-item">
                <span class="nav-icon">◈</span> My Skills
            </a>
            <a href="{{ route('user.requests') }}" class="nav-item active">
                <span class="nav-icon">⇌</span> Requests
                @php $pending = $receivedRequests->where('status','pending')->count(); @endphp
                @if($pending > 0)
                    <span class="nav-badge urgent">{{ $pending }}</span>
                @endif
            </a>
            <a href="{{ route('user.messages') }}" class="nav-item">
                <span class="nav-icon">✉</span> Messages
            </a>
            <a href="{{ route('user.profile') }}" class="nav-item">
                <span class="nav-icon">◎</span> Profile
            </a>
        </nav>

        <div class="nav-section-label" style="margin-top:20px;">Discover</div>
        <nav>
            <a href="{{ route('user.browse') }}" class="nav-item">
                <span class="nav-icon">⊕</span> Browse Skills
            </a>
            <a href="{{ route('user.top-swappers') }}" class="nav-item">
                <span class="nav-icon">★</span> Top Swappers
            </a>
        </nav>

        <div class="sidebar-footer">
            <hr class="divider">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn"><span>↩</span> Sign Out</button>
            </form>
        </div>
    </aside>


    {{-- ══════════ MAIN ══════════ --}}
    <main class="main">

        {{-- Topbar --}}
        <div class="topbar">
            <div>
                <h1 class="topbar-title">My <span>Requests</span></h1>
                <p class="topbar-sub">Manage your sent and incoming skill swap requests</p>
            </div>
            @if($pending > 0)
            <div style="display:flex; align-items:center; gap:10px; background:rgba(245,158,11,.08); border:1px solid rgba(245,158,11,.2); border-radius:12px; padding:10px 16px;">
                <span style="font-size:18px;">🔔</span>
                <div>
                    <div style="font-size:13px; font-weight:600; color:var(--amber);">{{ $pending }} pending action{{ $pending > 1 ? 's' : '' }}</div>
                    <div style="font-size:11px; color:var(--text-3);">Respond to incoming requests</div>
                </div>
            </div>
            @endif
        </div>


        {{-- Stats --}}
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon sky">↗</div>
                <div class="stat-label">Sent</div>
                <div class="stat-value sky">{{ $sentRequests->count() }}</div>
                <div class="stat-sub">total sent</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon emerald">↙</div>
                <div class="stat-label">Received</div>
                <div class="stat-value emerald">{{ $receivedRequests->count() }}</div>
                <div class="stat-sub">total received</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon amber">⏳</div>
                <div class="stat-label">Pending</div>
                <div class="stat-value amber">{{ $receivedRequests->where('status','pending')->count() }}</div>
                <div class="stat-sub">awaiting your response</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon violet">🤝</div>
                <div class="stat-label">Accepted</div>
                <div class="stat-value violet">{{ $sentRequests->where('status','accepted')->count() + $receivedRequests->where('status','accepted')->count() }}</div>
                <div class="stat-sub">total connections</div>
            </div>
        </div>


        {{-- Main 2-col --}}
        <div style="display:grid; grid-template-columns: 1fr 280px; gap:18px; align-items:start;">

            {{-- Left: Tabbed panels --}}
            <div>
                {{-- Tabs --}}
                <div class="tabs-bar">
                    <button class="tab-btn active" onclick="switchTab('received', this)">
                        ↙ Incoming
                        <span class="tab-count">{{ $receivedRequests->count() }}</span>
                    </button>
                    <button class="tab-btn" onclick="switchTab('sent', this)">
                        ↗ Sent
                        <span class="tab-count">{{ $sentRequests->count() }}</span>
                    </button>
                </div>

                {{-- Filter bar --}}
                <div class="filter-bar">
                    <div class="search-wrap">
                        <span class="search-icon">🔍</span>
                        <input type="text" class="search-input" id="reqSearch" placeholder="Search by name or skill…" oninput="filterRequests()">
                    </div>
                    <select class="filter-select" id="statusFilter" onchange="filterRequests()">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="accepted">Accepted</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>

                {{-- RECEIVED PANEL --}}
                <div class="tab-panel active" id="panel-received">
                    <div id="received-list">
                        @forelse($receivedRequests as $req)
                        <div class="req-card received"
                             data-name="{{ strtolower(optional($req->sender)->name ?? '') }}"
                             data-skill="{{ strtolower(optional($req->skill)->name ?? '') }}"
                             data-status="{{ $req->status }}">

                            <div class="req-card-top">
                                <div class="req-person">
                                    <div class="req-avatar received">
                                        {{ strtoupper(substr(optional($req->sender)->name ?? 'U', 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="req-name">{{ optional($req->sender)->name ?? 'Unknown' }}</div>
                                        <div class="req-meta">{{ $req->created_at ? $req->created_at->diffForHumans() : '' }}</div>
                                    </div>
                                </div>
                                <span class="badge {{ $req->status }}">{{ ucfirst($req->status) }}</span>
                            </div>

                            <div class="req-card-body">
                                <div class="req-skill-name">
                                    ◈ {{ optional($req->skill)->name ?? '—' }}
                                </div>

                                <div class="action-row">
                                    @if($req->status === 'pending')
                                        <form method="POST" action="{{ route('user.request.accept', $req->id) }}" style="display:inline">
                                            @csrf
                                            <button type="submit" class="btn-accept">✓ Accept</button>
                                        </form>
                                        <form method="POST" action="{{ route('user.request.reject', $req->id) }}" style="display:inline">
                                            @csrf
                                            <button type="submit" class="btn-reject">✕ Reject</button>
                                        </form>
                                    @elseif($req->status === 'accepted')
                                        @if($req->meeting_link)
                                            <a href="{{ $req->meeting_link }}" target="_blank" class="btn-meet">🎥 Join Meeting</a>
                                        @else
                                            <span style="font-size:12px; color:var(--text-3);">No meeting link yet</span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <div class="empty-icon">📥</div>
                            <div class="empty-title">No incoming requests</div>
                            <div class="empty-sub">When others request your skills, they'll appear here</div>
                        </div>
                        @endforelse
                    </div>
                    <div class="empty-state" id="received-empty" style="display:none;">
                        <div class="empty-icon">🔍</div>
                        <div class="empty-title">No matching requests</div>
                        <div class="empty-sub">Try a different search or filter</div>
                    </div>
                </div>

                {{-- SENT PANEL --}}
                <div class="tab-panel" id="panel-sent">
                    <div id="sent-list">
                        @forelse($sentRequests as $req)
                        <div class="req-card sent"
                             data-name="{{ strtolower(optional($req->receiver)->name ?? '') }}"
                             data-skill="{{ strtolower(optional($req->skill)->name ?? '') }}"
                             data-status="{{ $req->status }}">

                            <div class="req-card-top">
                                <div class="req-person">
                                    <div class="req-avatar sent">
                                        {{ strtoupper(substr(optional($req->receiver)->name ?? 'U', 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="req-name">{{ optional($req->receiver)->name ?? 'Unknown' }}</div>
                                        <div class="req-meta">{{ $req->created_at ? $req->created_at->diffForHumans() : '' }}</div>
                                    </div>
                                </div>
                                <span class="badge {{ $req->status }}">{{ ucfirst($req->status) }}</span>
                            </div>

                            <div class="req-card-body">
                                <div class="req-skill-name">
                                    ◈ {{ optional($req->skill)->name ?? '—' }}
                                </div>
                                @if($req->status === 'accepted' && $req->meeting_link)
                                <div class="action-row">
                                    <a href="{{ $req->meeting_link }}" target="_blank" class="btn-meet">🎥 Join Meeting</a>
                                </div>
                                @endif

                                {{-- Mark Complete — always visible, state changes with status --}}
                                <div class="action-row" style="margin-top: 8px;">
                                    @if($req->status === 'completed')
                                        <span class="btn-complete-done">✔ Swap Completed</span>
                                        <a href="{{ route('user.certificate', $req->id) }}" class="btn-certificate" style="margin-left:8px;">🏅 Get Certificate</a>
                                    @elseif($req->status === 'accepted')
                                        <form method="POST" action="{{ route('user.request.complete', $req->id) }}">
                                            @csrf
                                            <button type="submit" class="btn-complete">✔ Mark Complete</button>
                                        </form>
                                    @else
                                        {{-- pending or rejected — show disabled button --}}
                                        <button type="button" class="btn-complete-disabled" disabled title="Waiting for the request to be accepted first">🔒 Mark Complete</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <div class="empty-icon">📤</div>
                            <div class="empty-title">No sent requests</div>
                            <div class="empty-sub">Browse skills and send your first swap request</div>
                        </div>
                        @endforelse
                    </div>
                    <div class="empty-state" id="sent-empty" style="display:none;">
                        <div class="empty-icon">🔍</div>
                        <div class="empty-title">No matching requests</div>
                        <div class="empty-sub">Try a different search or filter</div>
                    </div>
                </div>
            </div>


            {{-- Right: Summary sidebar --}}
            <div style="display:flex; flex-direction:column; gap:16px;">

                {{-- Status Breakdown --}}
                <div class="panel">
                    <div class="panel-header" style="margin-bottom:14px;">
                        <span class="panel-title" style="font-size:14px;">📊 Status Breakdown</span>
                    </div>

                    @php
                        $totalR  = $receivedRequests->count() ?: 1;
                        $accPct  = intval(($receivedRequests->where('status','accepted')->count() / $totalR) * 100);
                        $penPct  = intval(($receivedRequests->where('status','pending')->count()  / $totalR) * 100);
                        $rejPct  = intval(($receivedRequests->where('status','rejected')->count() / $totalR) * 100);
                    @endphp

                    <div style="margin-bottom:10px;">
                        <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:5px;">
                            <span style="color:var(--emerald);">Accepted</span>
                            <span style="color:var(--text-2);">{{ $receivedRequests->where('status','accepted')->count() }}</span>
                        </div>
                        <div style="height:6px; background:var(--surface-3); border-radius:99px; overflow:hidden;">
                            <div style="height:100%; width:{{ $accPct }}%; background:var(--emerald); border-radius:99px; transition:width 1s;"></div>
                        </div>
                    </div>
                    <div style="margin-bottom:10px;">
                        <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:5px;">
                            <span style="color:var(--amber);">Pending</span>
                            <span style="color:var(--text-2);">{{ $receivedRequests->where('status','pending')->count() }}</span>
                        </div>
                        <div style="height:6px; background:var(--surface-3); border-radius:99px; overflow:hidden;">
                            <div style="height:100%; width:{{ $penPct }}%; background:var(--amber); border-radius:99px; transition:width 1s;"></div>
                        </div>
                    </div>
                    <div>
                        <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:5px;">
                            <span style="color:#fb7185;">Rejected</span>
                            <span style="color:var(--text-2);">{{ $receivedRequests->where('status','rejected')->count() }}</span>
                        </div>
                        <div style="height:6px; background:var(--surface-3); border-radius:99px; overflow:hidden;">
                            <div style="height:100%; width:{{ $rejPct }}%; background:#fb7185; border-radius:99px; transition:width 1s;"></div>
                        </div>
                    </div>
                </div>

                {{-- Recent Activity --}}
                <div class="panel">
                    <div class="panel-header" style="margin-bottom:14px;">
                        <span class="panel-title" style="font-size:14px;">⚡ Recent Activity</span>
                    </div>
                    @if($sentRequests->count() === 0 && $receivedRequests->count() === 0)
                        <div style="font-size:13px; color:var(--text-3); text-align:center; padding:16px 0;">No activity yet</div>
                    @else
                        @foreach($receivedRequests->sortByDesc('created_at')->take(3) as $req)
                        <div class="timeline-item">
                            <div class="timeline-dot" style="background:var(--emerald);"></div>
                            <div>
                                <div class="timeline-text">
                                    <strong>{{ optional($req->sender)->name ?? 'Someone' }}</strong> requested
                                    <strong>{{ optional($req->skill)->name ?? 'a skill' }}</strong>
                                </div>
                                <div class="timeline-time">{{ $req->created_at ? $req->created_at->diffForHumans() : '' }}</div>
                            </div>
                        </div>
                        @endforeach
                        @foreach($sentRequests->sortByDesc('created_at')->take(2) as $req)
                        <div class="timeline-item">
                            <div class="timeline-dot" style="background:var(--sky);"></div>
                            <div>
                                <div class="timeline-text">
                                    You sent a request to <strong>{{ optional($req->receiver)->name ?? 'someone' }}</strong>
                                </div>
                                <div class="timeline-time">{{ $req->created_at ? $req->created_at->diffForHumans() : '' }}</div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>

                {{-- Quick tip --}}
                <div style="background:linear-gradient(135deg,rgba(99,102,241,.1),rgba(139,92,246,.07)); border:1px solid rgba(99,102,241,.18); border-radius:12px; padding:16px;">
                    <div style="font-size:12px; font-weight:600; color:#818cf8; margin-bottom:6px;">💬 Respond Quickly</div>
                    <div style="font-size:12px; color:var(--text-3); line-height:1.6;">
                        Users who respond within 24 hours have a 3× higher connection rate. Don't leave requests waiting!
                    </div>
                    @if($pending > 0)
                    <div style="margin-top:10px; font-size:12px; color:var(--amber); font-weight:600;">
                        ⏳ You have {{ $pending }} pending request{{ $pending > 1 ? 's' : '' }} right now
                    </div>
                    @endif
                </div>

            </div>

        </div>

    </main>
</div>


<script>
function switchTab(tab, btn) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('panel-' + tab).classList.add('active');
    btn.classList.add('active');
    filterRequests();
}

function filterRequests() {
    const q      = document.getElementById('reqSearch').value.toLowerCase();
    const status = document.getElementById('statusFilter').value.toLowerCase();

    const activePanel = document.querySelector('.tab-panel.active');
    const type = activePanel.id === 'panel-received' ? 'received' : 'sent';
    const cards = activePanel.querySelectorAll('.req-card');
    const emptyEl = document.getElementById(type + '-empty');

    let visible = 0;
    cards.forEach(card => {
        const nameMatch   = card.dataset.name.includes(q) || card.dataset.skill.includes(q);
        const statusMatch = !status || card.dataset.status === status;
        const show = nameMatch && statusMatch;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    if (emptyEl) emptyEl.style.display = (visible === 0 && cards.length > 0) ? 'block' : 'none';
}
</script>

@endsection