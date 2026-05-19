@extends('layouts.app')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --indigo:    #6366f1;
    --indigo-dk: #4338ca;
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
    --sidebar-w: 260px;
    --radius:    14px;
}

body {
    background: var(--surface-0);
    font-family: 'DM Sans', sans-serif;
    color: var(--text-1);
    min-height: 100vh;
}

/* ── LAYOUT ─────────────────────────────────── */
.layout { display: flex; min-height: 100vh; }

/* ── SIDEBAR ─────────────────────────────────── */
.sidebar {
    width: var(--sidebar-w);
    background: var(--surface-1);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    padding: 28px 18px;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
    flex-shrink: 0;
}

.brand { margin-bottom: 36px; padding: 0 6px; }
.brand-name {
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 800;
    background: linear-gradient(135deg, #818cf8, #c084fc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    letter-spacing: -0.5px;
}
.brand-sub { font-size: 11px; color: var(--text-3); margin-top: 2px; letter-spacing: 0.5px; text-transform: uppercase; }

/* Avatar */
.sidebar-user {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 10px;
    background: var(--surface-2);
    border-radius: 12px;
    margin-bottom: 28px;
    border: 1px solid var(--border);
}
.avatar-circle {
    width: 38px; height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 700; flex-shrink: 0;
}
.sidebar-user-name { font-size: 13px; font-weight: 600; color: var(--text-1); }
.sidebar-user-email { font-size: 11px; color: var(--text-3); }

/* Nav */
.nav-section-label {
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--text-3);
    padding: 0 10px;
    margin-bottom: 8px;
    margin-top: 8px;
}
.nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    color: var(--text-2);
    text-decoration: none;
    transition: all 0.2s;
    margin-bottom: 2px;
    position: relative;
}
.nav-item:hover { background: rgba(99,102,241,.1); color: #a5b4fc; }
.nav-item.active {
    background: linear-gradient(90deg, rgba(99,102,241,.25), rgba(139,92,246,.15));
    color: #c4b5fd;
    border: 1px solid rgba(99,102,241,.2);
}
.nav-item.active::before {
    content: '';
    position: absolute;
    left: 0; top: 50%;
    transform: translateY(-50%);
    width: 3px; height: 20px;
    background: linear-gradient(180deg, var(--indigo), var(--violet));
    border-radius: 0 3px 3px 0;
}
.nav-icon { width: 18px; font-size: 15px; text-align: center; }
.nav-badge {
    margin-left: auto;
    background: rgba(99,102,241,.25);
    color: #818cf8;
    font-size: 10px;
    padding: 2px 7px;
    border-radius: 20px;
    font-weight: 600;
}

/* Sidebar bottom */
.sidebar-footer { margin-top: auto; padding-top: 16px; }
.logout-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 10px 14px;
    border-radius: 10px;
    background: rgba(244,63,94,.08);
    border: 1px solid rgba(244,63,94,.2);
    color: #fb7185;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
    font-family: 'DM Sans', sans-serif;
}
.logout-btn:hover { background: rgba(244,63,94,.15); }

/* ── MAIN ─────────────────────────────────── */
.main {
    flex: 1;
    padding: 32px 36px;
    overflow-x: hidden;
    background:
        radial-gradient(ellipse 60% 40% at 90% 0%, rgba(99,102,241,.12), transparent),
        radial-gradient(ellipse 40% 50% at 0% 100%, rgba(139,92,246,.08), transparent),
        var(--surface-0);
}

/* Top bar */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 32px;
}
.topbar-greeting { font-size: 13px; color: var(--text-3); margin-bottom: 4px; }
.topbar-title {
    font-family: 'Syne', sans-serif;
    font-size: 28px;
    font-weight: 800;
    color: var(--text-1);
    letter-spacing: -0.5px;
}
.topbar-title span {
    background: linear-gradient(135deg, #818cf8, #c084fc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.topbar-right { display: flex; align-items: center; gap: 12px; }

/* Quick actions row */
.quick-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.qa-btn {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 9px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: 1px solid transparent;
    transition: all .2s;
    text-decoration: none;
    font-family: 'DM Sans', sans-serif;
}
.qa-btn-primary {
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    color: #fff;
    box-shadow: 0 4px 15px rgba(99,102,241,.35);
}
.qa-btn-primary:hover { box-shadow: 0 6px 20px rgba(99,102,241,.5); transform: translateY(-1px); }
.qa-btn-ghost {
    background: var(--surface-2);
    border-color: var(--border);
    color: var(--text-2);
}
.qa-btn-ghost:hover { border-color: rgba(99,102,241,.35); color: #a5b4fc; }

/* ── STAT CARDS ─────────────────────────────────── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}
.stat-card {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px;
    position: relative;
    overflow: hidden;
    transition: .25s;
}
.stat-card:hover { transform: translateY(-3px); border-color: rgba(99,102,241,.3); }
.stat-card::before {
    content: '';
    position: absolute;
    top: 0; right: 0;
    width: 80px; height: 80px;
    border-radius: 50%;
    opacity: .07;
    transform: translate(30%, -30%);
}
.stat-card.indigo::before { background: var(--indigo); }
.stat-card.sky::before    { background: var(--sky); }
.stat-card.emerald::before{ background: var(--emerald); }
.stat-card.violet::before { background: var(--violet); }

.stat-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    margin-bottom: 14px;
}
.stat-icon.indigo { background: rgba(99,102,241,.15); }
.stat-icon.sky    { background: rgba(56,189,248,.15); }
.stat-icon.emerald{ background: rgba(16,185,129,.15); }
.stat-icon.violet { background: rgba(139,92,246,.15); }
.stat-label { font-size: 12px; color: var(--text-3); margin-bottom: 6px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.4px; }
.stat-value { font-size: 32px; font-weight: 700; font-family: 'Syne', sans-serif; }
.stat-value.indigo { color: #818cf8; }
.stat-value.sky    { color: var(--sky); }
.stat-value.emerald{ color: var(--emerald); }
.stat-value.violet { color: #a78bfa; }
.stat-delta { font-size: 11px; color: var(--text-3); margin-top: 4px; }
.stat-delta span { color: var(--emerald); font-weight: 600; }

/* ── MAIN GRID ─────────────────────────────────── */
.main-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 18px;
    margin-bottom: 18px;
}
.main-grid-3 {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 18px;
    margin-bottom: 18px;
}

/* ── PANEL ─────────────────────────────────── */
.panel {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 22px;
}
.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}
.panel-title { font-size: 15px; font-weight: 600; color: var(--text-1); }
.panel-action { font-size: 12px; color: #818cf8; text-decoration: none; font-weight: 600; }
.panel-action:hover { color: #c4b5fd; }

/* ── SKILLS ─────────────────────────────────── */
.skill-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    background: rgba(99,102,241,.1);
    border: 1px solid rgba(99,102,241,.2);
    color: #a5b4fc;
    margin: 0 5px 8px 0;
}
.skill-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--indigo); }

/* ── REQUESTS ─────────────────────────────────── */
.req-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 14px;
    border-radius: 10px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    margin-bottom: 8px;
    transition: .2s;
}
.req-item:hover { border-color: rgba(99,102,241,.25); }
.req-person { display: flex; align-items: center; gap: 10px; }
.req-avatar {
    width: 32px; height: 32px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700;
    flex-shrink: 0;
}
.req-avatar.sent   { background: rgba(56,189,248,.15); color: var(--sky); }
.req-avatar.recv   { background: rgba(16,185,129,.15); color: var(--emerald); }
.req-name { font-size: 13px; font-weight: 500; color: var(--text-1); }
.req-sub  { font-size: 11px; color: var(--text-3); }
.req-actions { display: flex; gap: 6px; }
.req-btn {
    padding: 5px 12px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: .2s;
}
.req-btn.accept { background: rgba(16,185,129,.15); color: var(--emerald); border: 1px solid rgba(16,185,129,.25); }
.req-btn.accept:hover { background: rgba(16,185,129,.25); }
.req-btn.reject { background: rgba(244,63,94,.1); color: #fb7185; border: 1px solid rgba(244,63,94,.2); }
.req-btn.reject:hover { background: rgba(244,63,94,.18); }

/* Status badges */
.badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}
.badge.pending  { background: rgba(245,158,11,.15); color: var(--amber); }
.badge.accepted { background: rgba(16,185,129,.15);  color: var(--emerald); }
.badge.rejected { background: rgba(244,63,94,.12);   color: #fb7185; }

/* ── PROFILE COMPLETENESS ─────────────────────── */
.progress-bar-track {
    height: 7px;
    background: var(--surface-3);
    border-radius: 99px;
    overflow: hidden;
    margin: 8px 0 6px;
}
.progress-bar-fill {
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, var(--indigo), var(--violet));
    transition: width 1s ease;
}

.checklist-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 7px 0;
    font-size: 13px;
    color: var(--text-2);
    border-bottom: 1px solid var(--border);
}
.checklist-item:last-child { border-bottom: none; }
.check-icon { width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; flex-shrink: 0; }
.check-icon.done { background: rgba(16,185,129,.15); color: var(--emerald); }
.check-icon.todo { background: var(--surface-3); border: 1px dashed var(--text-3); }

/* ── ACTIVITY FEED ─────────────────────────────── */
.feed-item {
    display: flex;
    gap: 12px;
    padding: 11px 0;
    border-bottom: 1px solid var(--border);
}
.feed-item:last-child { border-bottom: none; }
.feed-dot {
    width: 32px; height: 32px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
}
.feed-dot.swap    { background: rgba(99,102,241,.15); }
.feed-dot.join    { background: rgba(16,185,129,.15); }
.feed-dot.request { background: rgba(245,158,11,.15); }
.feed-text { font-size: 13px; color: var(--text-2); line-height: 1.5; }
.feed-text strong { color: var(--text-1); font-weight: 600; }
.feed-time { font-size: 11px; color: var(--text-3); margin-top: 2px; }

/* ── CHART BARS ─────────────────────────────────── */
.mini-bars { display: flex; align-items: flex-end; gap: 5px; height: 60px; }
.mini-bar {
    flex: 1;
    border-radius: 5px 5px 0 0;
    background: rgba(99,102,241,.3);
    transition: background .2s;
    cursor: default;
    position: relative;
}
.mini-bar.active { background: linear-gradient(180deg, var(--violet), var(--indigo)); }
.mini-bar:hover { background: rgba(99,102,241,.55); }

/* ── TIPS ─────────────────────────────────── */
.tip-card {
    background: linear-gradient(135deg, rgba(99,102,241,.12), rgba(139,92,246,.08));
    border: 1px solid rgba(99,102,241,.2);
    border-radius: var(--radius);
    padding: 18px 20px;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 14px;
}
.tip-icon { font-size: 24px; flex-shrink: 0; }
.tip-title { font-size: 13px; font-weight: 600; color: var(--text-1); margin-bottom: 3px; }
.tip-desc { font-size: 12px; color: var(--text-2); }

/* ── TOP SWAPPERS ─────────────────────────────── */
.swapper-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 0;
    border-bottom: 1px solid var(--border);
}
.swapper-item:last-child { border-bottom: none; }
.swapper-left { display: flex; align-items: center; gap: 10px; }
.swapper-av {
    width: 30px; height: 30px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700;
}
.swapper-name { font-size: 13px; font-weight: 500; }
.swapper-skill { font-size: 11px; color: var(--text-3); }
.swapper-rating { font-size: 12px; color: var(--amber); font-weight: 600; }

/* divider */
.divider { border: none; border-top: 1px solid var(--border); margin: 18px 0; }

/* empty state */
.empty { text-align: center; padding: 24px 0; color: var(--text-3); font-size: 13px; }
.empty-icon { font-size: 28px; margin-bottom: 6px; }

/* notification dot */
.notif-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: var(--rose);
    position: absolute; top: 8px; right: 8px;
}

/* scrollbar */
::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--surface-3); border-radius: 4px; }
</style>


<div class="layout">

    {{-- ══════════════ SIDEBAR ══════════════ --}}
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-name">SkillSwap</div>
            <div class="brand-sub">Learn · Connect · Grow</div>
        </div>

        {{-- User mini profile --}}
        <div class="sidebar-user">
            <div class="avatar-circle">
                {{ strtoupper(substr(auth()->user()->name ?? '', 0, 2)) }}
            </div>
            <div>
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-email">{{ \Illuminate\Support\Str::limit(auth()->user()->email, 22) }}</div>
            </div>
        </div>

        <div class="nav-section-label">Main Menu</div>
        <nav>
            <a href="{{ route('user.dashboard') }}" class="nav-item active">
                <span class="nav-icon">⊞</span> Dashboard
            </a>
            <a href="{{ route('user.skills') }}" class="nav-item">
                <span class="nav-icon">◈</span> My Skills
                <span class="nav-badge">{{ $skills->count() }}</span>
            </a>
            <a href="{{ route('user.requests') }}" class="nav-item">
                <span class="nav-icon">⇌</span> Requests
                @if($receivedRequests->where('status','pending')->count() > 0)
                    <span class="nav-badge">{{ $receivedRequests->where('status','pending')->count() }}</span>
                @endif
            </a>
        <a href="{{ route('user.messages') }}" class="nav-item">
            <span class="nav-icon">✉</span> Messages
        </a>
            <a href="{{ route('user.profile') }}" class="nav-item">
                <span class="nav-icon">◎</span> Profile
            </a>
        </nav>

        <div class="nav-section-label" style="margin-top: 20px;">Discover</div>
        <nav>
            <a href="{{ route('user.browse') }}" class="nav-item">
                <span class="nav-icon">⊕</span> Browse Skills
            </a>
            <a href="{{ route('user.top-swappers') }}" class="nav-item"><span class="nav-icon">★</span> Top Swappers</a>
        </nav>

        <div class="sidebar-footer">
            <hr class="divider">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <span>↩</span> Sign Out
                </button>
            </form>
        </div>

    </aside>


    {{-- ══════════════ MAIN ══════════════ --}}
    <main class="main">

        {{-- TOP BAR --}}
        <div class="topbar">
            <div>
                <div class="topbar-greeting">{{ now()->format('l, d M Y') }}</div>
                <h1 class="topbar-title">
                    Hello, <span>{{ auth()->user()->name }}</span> 👋
                </h1>
            </div>
            <div class="topbar-right">
                <div class="quick-actions">
                    <a href="{{ route('user.skills') }}" class="qa-btn qa-btn-primary">
                        + Add Skill
                    </a>
                    <a href="{{ route('user.requests') }}" class="qa-btn qa-btn-ghost">
                        View All Requests
                    </a>
                    <a href="{{ route('user.profile') }}" class="qa-btn qa-btn-ghost">
                        Edit Profile
                    </a>
                </div>
            </div>
        </div>


        {{-- ── STAT CARDS ── --}}
        <div class="stats-grid">

            <div class="stat-card indigo">
                <div class="stat-icon indigo">◈</div>
                <div class="stat-label">Total Skills</div>
                <div class="stat-value indigo">{{ $skills->count() }}</div>
                <div class="stat-delta">Skills you offer</div>
            </div>

            <div class="stat-card sky">
                <div class="stat-icon sky">↗</div>
                <div class="stat-label">Sent Requests</div>
                <div class="stat-value sky">{{ $sentRequests->count() }}</div>
                <div class="stat-delta">
                    <span>{{ $sentRequests->where('status','accepted')->count() }}</span> accepted
                </div>
            </div>

            <div class="stat-card emerald">
                <div class="stat-icon emerald">↙</div>
                <div class="stat-label">Received Requests</div>
                <div class="stat-value emerald">{{ $receivedRequests->count() }}</div>
                <div class="stat-delta">
                    <span>{{ $receivedRequests->where('status','pending')->count() }}</span> pending
                </div>
            </div>

            <div class="stat-card violet">
                <div class="stat-icon violet">⬡</div>
                <div class="stat-label">Connections Made</div>
                <div class="stat-value violet">
                    {{ $sentRequests->where('status','accepted')->count() + $receivedRequests->where('status','accepted')->count() }}
                </div>
                <div class="stat-delta">Total successful swaps</div>
            </div>

        </div>


        {{-- Tip banner --}}
        @if($receivedRequests->where('status','pending')->count() > 0)
        <div class="tip-card">
            <div class="tip-icon">🔔</div>
            <div>
                <div class="tip-title">You have {{ $receivedRequests->where('status','pending')->count() }} pending request(s) waiting!</div>
                <div class="tip-desc">Review and respond to incoming skill requests to grow your network.</div>
            </div>
            <a href="{{ route('user.requests') }}" class="qa-btn qa-btn-ghost" style="margin-left:auto; white-space:nowrap;">Review →</a>
        </div>
        @else
        <div class="tip-card">
            <div class="tip-icon">💡</div>
            <div>
                <div class="tip-title">Pro tip: Add more skills to get discovered faster!</div>
                <div class="tip-desc">Users with 3+ skills get 5× more swap requests on average.</div>
            </div>
            <a href="{{ route('user.skills') }}" class="qa-btn qa-btn-ghost" style="margin-left:auto; white-space:nowrap;">Add Skills →</a>
        </div>
        @endif


        {{-- ── MAIN 2-COL GRID ── --}}
        <div class="main-grid">

            {{-- REQUESTS CENTER --}}
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">🔁 Requests Center</span>
                    <a href="{{ route('user.requests') }}" class="panel-action">View all →</a>
                </div>

                {{-- TABS simulated via sections --}}
                <div style="margin-bottom:14px;">
                    <span style="font-size:12px; font-weight:600; color:var(--sky); margin-right:18px;">
                        ↗ Sent ({{ $sentRequests->count() }})
                    </span>
                    <span style="font-size:12px; font-weight:600; color:var(--emerald);">
                        ↙ Incoming ({{ $receivedRequests->count() }})
                    </span>
                </div>

                {{-- Sent --}}
                @forelse($sentRequests->take(3) as $req)
                <div class="req-item">
                    <div class="req-person">
                        <div class="req-avatar sent">
                            {{ strtoupper(substr($swapper->name ?? '', 0, 2)) }}
                        </div>
                        <div>
                            <div class="req-name">{{ optional($req->skill)->name ?? '—' }}</div>
                            <div class="req-sub">To {{ optional($req->receiver)->name ?? 'Unknown' }}</div>
                        </div>
                    </div>
                    <span class="badge {{ $req->status }}">{{ ucfirst($req->status) }}</span>
                </div>
                @empty
                <div class="empty"><div class="empty-icon">📤</div>No sent requests yet.</div>
                @endforelse

                <hr class="divider">

                {{-- Received --}}
                @forelse($receivedRequests->take(3) as $req)
                <div class="req-item">
                    <div class="req-person">
                        <div class="req-avatar recv">
                            {{ strtoupper(substr(optional($req->sender)->name ?? 'U', 0, 2)) }}
                        </div>
                        <div>
                            <div class="req-name">{{ optional($req->sender)->name ?? 'Someone' }}</div>
                            <div class="req-sub">Wants: {{ optional($req->skill)->name ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="req-actions">
                        @if($req->status === 'pending')
                            <form method="POST" action="{{ route('user.request.accept', $req->id) }}" style="display:inline">
                                @csrf
                                <button type="submit" class="req-btn accept">✓ Accept</button>
                            </form>
                            <form method="POST" action="{{ route('user.request.reject', $req->id) }}" style="display:inline">
                                @csrf
                                <button type="submit" class="req-btn reject">✕ Reject</button>
                            </form>
                        @else
                            <span class="badge {{ $req->status }}">{{ ucfirst($req->status) }}</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="empty"><div class="empty-icon">📥</div>No incoming requests.</div>
                @endforelse

            </div>


            {{-- RIGHT COL: Skills + Profile --}}
            <div style="display:flex; flex-direction:column; gap:18px;">

                {{-- MY SKILLS --}}
                <div class="panel">
                    <div class="panel-header">
                        <span class="panel-title">◈ My Skills</span>
                        <a href="{{ route('user.skills') }}" class="panel-action">Manage →</a>
                    </div>
                    <div>
                        @forelse($skills as $skill)
                            <span class="skill-tag">
                                <span class="skill-dot"></span>
                                {{ $skill->name }}
                            </span>
                        @empty
                            <div class="empty">
                                <div class="empty-icon">🌱</div>
                                No skills yet. <a href="{{ route('user.skills') }}" style="color:#818cf8;">Add one!</a>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- PROFILE COMPLETENESS --}}
                @php
                    $user = auth()->user();
                    $checks = [
                        'Name set'    => !empty($user->name),
                        'Email verified' => !empty($user->email_verified_at),
                        'Skill added' => $skills->count() > 0,
                        'Request sent' => $sentRequests->count() > 0,
                        'Connection made' => ($sentRequests->where('status','accepted')->count() + $receivedRequests->where('status','accepted')->count()) > 0,
                    ];
                    $done = collect($checks)->filter()->count();
                    $pct  = intval(($done / count($checks)) * 100);
                @endphp
                <div class="panel">
                    <div class="panel-header">
                        <span class="panel-title">⬡ Profile Strength</span>
                        <span style="font-size:13px; font-weight:700; color:#818cf8;">{{ $pct }}%</span>
                    </div>
                    <div class="progress-bar-track">
                        <div class="progress-bar-fill" style="width:{{ $pct }}%"></div>
                    </div>
                    <div style="font-size:11px; color:var(--text-3); margin-bottom:12px;">
                        {{ $done }} of {{ count($checks) }} steps complete
                    </div>
                    @foreach($checks as $label => $isDone)
                    <div class="checklist-item">
                        <div class="check-icon {{ $isDone ? 'done' : 'todo' }}">
                            {{ $isDone ? '✓' : '' }}
                        </div>
                        <span style="{{ $isDone ? 'color:var(--text-2)' : 'color:var(--text-3)' }}">{{ $label }}</span>
                        @if(!$isDone)
                            <span style="margin-left:auto; font-size:11px; color:#818cf8;">To do</span>
                        @endif
                    </div>
                    @endforeach
                </div>

            </div>
        </div>


        {{-- ── BOTTOM 3-COL GRID ── --}}
        <div class="main-grid-3">

            {{-- ACTIVITY SUMMARY --}}
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">📊 Activity Summary</span>
                </div>

                {{-- Mini bar chart --}}
                @php
    $maxWeekly = max($weeklyActivity) ?: 1;

    $bars = collect($weeklyActivity)->map(function ($count) use ($maxWeekly) {
        return max(10, ($count / $maxWeekly) * 100);
    });
@endphp
                <div class="mini-bars" style="margin-bottom:8px;">
                    @foreach($bars as $i => $h)
                    <div class="mini-bar {{ $i === 6 ? 'active' : '' }}" style="height:{{ $h }}%"
                         title="{{ $days[$i] }}"></div>
                    @endforeach
                </div>
                <div style="display:flex; justify-content:space-between; font-size:10px; color:var(--text-3); margin-bottom:16px;">
                    @foreach($days as $d)<span>{{ $d }}</span>@endforeach
                </div>

                <hr class="divider">

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                    <div style="background:var(--surface-2); border-radius:10px; padding:12px;">
                        <div style="font-size:10px; color:var(--text-3); margin-bottom:4px; text-transform:uppercase; letter-spacing:.4px;">Accepted</div>
                        <div style="font-size:22px; font-weight:700; color:var(--emerald);">{{ $receivedRequests->where('status','accepted')->count() }}</div>
                    </div>
                    <div style="background:var(--surface-2); border-radius:10px; padding:12px;">
                        <div style="font-size:10px; color:var(--text-3); margin-bottom:4px; text-transform:uppercase; letter-spacing:.4px;">Pending</div>
                        <div style="font-size:22px; font-weight:700; color:var(--amber);">{{ $receivedRequests->where('status','pending')->count() }}</div>
                    </div>
                    <div style="background:var(--surface-2); border-radius:10px; padding:12px;">
                        <div style="font-size:10px; color:var(--text-3); margin-bottom:4px; text-transform:uppercase; letter-spacing:.4px;">Rejected</div>
                        <div style="font-size:22px; font-weight:700; color:#fb7185;">{{ $receivedRequests->where('status','rejected')->count() }}</div>
                    </div>
                    <div style="background:var(--surface-2); border-radius:10px; padding:12px;">
                        <div style="font-size:10px; color:var(--text-3); margin-bottom:4px; text-transform:uppercase; letter-spacing:.4px;">Connections</div>
                        <div style="font-size:22px; font-weight:700; color:#818cf8;">{{ $sentRequests->where('status','accepted')->count() }}</div>
                    </div>
                </div>
            </div>


            {{-- RECENT ACTIVITY FEED --}}
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">⚡ Recent Activity</span>
                </div>

                @if($sentRequests->count() === 0 && $receivedRequests->count() === 0)
                    <div class="empty"><div class="empty-icon">🌙</div>No activity yet. Start swapping!</div>
                @else
                    @foreach($receivedRequests->sortByDesc('created_at')->take(2) as $req)
                    <div class="feed-item">
                        <div class="feed-dot request">📩</div>
                        <div>
                            <div class="feed-text">
                                <strong>{{ optional($req->sender)->name ?? 'Someone' }}</strong>
                                requested your <strong>{{ optional($req->skill)->name ?? 'skill' }}</strong>
                            </div>
                            <div class="feed-time">{{ $req->created_at ? $req->created_at->diffForHumans() : 'Recently' }}</div>
                        </div>
                    </div>
                    @endforeach

                    @foreach($sentRequests->sortByDesc('created_at')->take(2) as $req)
                    <div class="feed-item">
                        <div class="feed-dot swap">📤</div>
                        <div>
                            <div class="feed-text">
                                You requested <strong>{{ optional($req->skill)->name ?? 'a skill' }}</strong>
                                from <strong>{{ optional($req->receiver)->name ?? 'someone' }}</strong>
                            </div>
                            <div class="feed-time">{{ $req->created_at ? $req->created_at->diffForHumans() : 'Recently' }}</div>
                        </div>
                    </div>
                    @endforeach

                    @foreach($sentRequests->where('status','accepted')->take(1) as $req)
                    <div class="feed-item">
                        <div class="feed-dot join">🤝</div>
                        <div>
                            <div class="feed-text">
                                Connection made with <strong>{{ optional($req->receiver)->name ?? 'someone' }}</strong>!
                            </div>
                            <div class="feed-time">Skill swap successful</div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>


            {{-- QUICK TIPS / TOP SWAPPERS --}}
<div class="panel">
    <div class="panel-header">
        <span class="panel-title">🌟 Tips & Insights</span>
    </div>

    <div>
        <div style="background:rgba(16,185,129,.06); border:1px solid rgba(16,185,129,.15); border-radius:10px; padding:12px; margin-bottom:10px;">
            <div style="font-size:12px; font-weight:600; color:var(--emerald); margin-bottom:4px;">🎯 Be Specific</div>
            <div style="font-size:12px; color:var(--text-3);">Add detailed skill descriptions to attract better swap partners.</div>
        </div>

        <div style="background:rgba(99,102,241,.06); border:1px solid rgba(99,102,241,.15); border-radius:10px; padding:12px; margin-bottom:10px;">
            <div style="font-size:12px; font-weight:600; color:#818cf8; margin-bottom:4px;">⚡ Respond Fast</div>
            <div style="font-size:12px; color:var(--text-3);">Fast responders get 3× more repeat swap requests.</div>
        </div>

        <div style="background:rgba(245,158,11,.06); border:1px solid rgba(245,158,11,.15); border-radius:10px; padding:12px;">
            <div style="font-size:12px; font-weight:600; color:var(--amber); margin-bottom:4px;">🌐 Diversify</div>
            <div style="font-size:12px; color:var(--text-3);">Add skills from different domains to broaden your network.</div>
        </div>
    </div>

    <hr class="divider">

    {{-- SWAP SCORE --}}
    <div style="font-size:12px; font-weight:600; color:var(--text-2); margin-bottom:10px;">
        Your Swap Score
    </div>

    @php
        $score = min(
            100,
            ($skills->count() * 15) +
            ($sentRequests->count() * 8) +
            ($receivedRequests->count() * 10) +
            (($sentRequests->where('status','accepted')->count() + $receivedRequests->where('status','accepted')->count()) * 20)
        );
    @endphp

    <div style="display:flex; align-items:center; gap:12px;">
        <div style="font-size:36px; font-weight:800; font-family:'Syne',sans-serif; background:linear-gradient(135deg,#818cf8,#c084fc); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">
            {{ $score }}
        </div>

        <div>
            <div style="font-size:12px; color:var(--text-2);">
                @if($score < 30)
                    Beginner
                @elseif($score < 60)
                    Intermediate
                @elseif($score < 85)
                    Advanced
                @else
                    Expert
                @endif
            </div>
            <div style="font-size:11px; color:var(--text-3);">Based on your activity</div>
        </div>
    </div>

    <div class="progress-bar-track" style="margin-top:8px;">
        <div class="progress-bar-fill" style="width:{{ $score }}%"></div>
    </div>

    <hr class="divider">

    {{-- TOP SWAPPERS --}}
    <div id="top-swappers" style="font-size:12px; font-weight:600; color:var(--text-2); margin-bottom:10px;">
        Top Swappers
    </div>

    @forelse($topSwappers as $swapper)
        <div class="swapper-item">
            <div class="swapper-left">
                <div class="swapper-av" style="background:rgba(99,102,241,.15); color:#818cf8;">
                    {{ strtoupper(substr($swapper->name, 0, 2)) }}
                </div>

                <div>
                    <div class="swapper-name">{{ $swapper->name }}</div>
                    <div class="swapper-skill">
                        {{ $swapper->accepted_count }} successful swaps
                    </div>
                </div>
            </div>

            <div class="swapper-rating">★</div>
        </div>
    @empty
        <div class="empty">
            No top swappers yet.
        </div>
    @endforelse
</div>

        </div>

    </main>

</div>

@endsection