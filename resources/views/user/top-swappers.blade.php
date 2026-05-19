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
    --gold:      #fbbf24;
    --silver:    #94a3b8;
    --bronze:    #c2845a;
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

.divider {
    border: none;
    border-top: 1px solid var(--border);
    margin: 16px 0;
}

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
.topbar-sub { font-size: 13px; color: var(--text-3); margin-top: 6px; }

/* ── STATS ROW ─────────────────────────────── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 32px;
}
.stat-card {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px 22px;
    position: relative;
    overflow: hidden;
    transition: transform .2s, border-color .2s;
}
.stat-card:hover { transform: translateY(-2px); border-color: rgba(99,102,241,.3); }
.stat-card::before {
    content: '';
    position: absolute;
    top: 0; right: 0;
    width: 60px; height: 60px;
    border-radius: 0 var(--radius) 0 60px;
    opacity: .08;
}
.stat-card.indigo::before { background: var(--indigo); }
.stat-card.violet::before { background: var(--violet); }
.stat-card.emerald::before { background: var(--emerald); }

.stat-icon { font-size: 22px; margin-bottom: 10px; }
.stat-value {
    font-family: 'Syne', sans-serif;
    font-size: 30px;
    font-weight: 800;
    color: var(--text-1);
    line-height: 1;
    margin-bottom: 4px;
}
.stat-label { font-size: 12px; color: var(--text-3); font-weight: 500; }

/* ── MAIN GRID ─────────────────────────────── */
.content-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 24px;
    align-items: start;
}

/* ── LEADERBOARD TABLE ──────────────────────── */
.leaderboard-card {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
}
.card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px 16px;
    border-bottom: 1px solid var(--border);
}
.card-title {
    font-family: 'Syne', sans-serif;
    font-size: 16px;
    font-weight: 800;
    color: var(--text-1);
}
.card-subtitle { font-size: 12px; color: var(--text-3); margin-top: 2px; }
.card-badge {
    background: linear-gradient(135deg, rgba(99,102,241,.2), rgba(139,92,246,.2));
    border: 1px solid rgba(99,102,241,.3);
    color: #a5b4fc;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
    letter-spacing: .3px;
}

/* Podium top 3 */
.podium {
    display: flex;
    align-items: flex-end;
    justify-content: center;
    gap: 12px;
    padding: 32px 24px 0;
    background: linear-gradient(180deg, rgba(99,102,241,.04) 0%, transparent 100%);
}
.podium-slot {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    flex: 1;
    max-width: 140px;
    animation: podiumRise .6s ease both;
}
.podium-slot:nth-child(1) { animation-delay: .2s; }
.podium-slot:nth-child(2) { animation-delay: 0s; }
.podium-slot:nth-child(3) { animation-delay: .35s; }

@keyframes podiumRise {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}

.podium-crown { font-size: 22px; line-height: 1; }

.podium-avatar {
    width: 54px; height: 54px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; font-weight: 800;
    position: relative;
    border: 2px solid transparent;
}
.podium-slot.rank-1 .podium-avatar {
    width: 66px; height: 66px;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    border-color: rgba(251,191,36,.4);
    box-shadow: 0 0 28px rgba(251,191,36,.3);
    font-size: 22px;
}
.podium-slot.rank-2 .podium-avatar {
    background: linear-gradient(135deg, #94a3b8, #64748b);
    border-color: rgba(148,163,184,.3);
}
.podium-slot.rank-3 .podium-avatar {
    background: linear-gradient(135deg, #c2845a, #a0522d);
    border-color: rgba(194,132,90,.3);
}

.podium-name {
    font-size: 13px;
    font-weight: 700;
    color: var(--text-1);
    text-align: center;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.podium-swaps {
    font-size: 11px;
    color: var(--text-3);
    text-align: center;
}
.podium-count {
    font-family: 'Syne', sans-serif;
    font-size: 20px;
    font-weight: 800;
    text-align: center;
}
.rank-1 .podium-count { color: var(--gold); }
.rank-2 .podium-count { color: var(--silver); }
.rank-3 .podium-count { color: var(--bronze); }

.podium-base {
    width: 100%;
    border-radius: 10px 10px 0 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 8px 0;
    font-family: 'Syne', sans-serif;
    font-size: 18px;
    font-weight: 800;
}
.rank-1 .podium-base { height: 72px; background: linear-gradient(180deg, rgba(251,191,36,.18), rgba(251,191,36,.07)); color: #fbbf24; }
.rank-2 .podium-base { height: 52px; background: linear-gradient(180deg, rgba(148,163,184,.15), rgba(148,163,184,.05)); color: #94a3b8; }
.rank-3 .podium-base { height: 40px; background: linear-gradient(180deg, rgba(194,132,90,.15), rgba(194,132,90,.05)); color: #c2845a; }

/* Full leaderboard table */
.leaderboard-table { padding: 16px 24px 24px; }

.lb-row {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 13px 16px;
    border-radius: 10px;
    margin-bottom: 6px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    transition: all .2s;
    animation: rowFade .5s ease both;
}
.lb-row:hover {
    border-color: rgba(99,102,241,.25);
    background: rgba(99,102,241,.06);
    transform: translateX(3px);
}

@keyframes rowFade {
    from { opacity: 0; transform: translateX(-12px); }
    to   { opacity: 1; transform: translateX(0); }
}
.lb-row:nth-child(1) { animation-delay: .05s; }
.lb-row:nth-child(2) { animation-delay: .1s; }
.lb-row:nth-child(3) { animation-delay: .15s; }
.lb-row:nth-child(4) { animation-delay: .2s; }
.lb-row:nth-child(5) { animation-delay: .25s; }

/* highlight current user */
.lb-row.is-me {
    background: linear-gradient(90deg, rgba(99,102,241,.15), rgba(139,92,246,.08));
    border-color: rgba(99,102,241,.3);
}

.lb-rank {
    width: 28px;
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 800;
    color: var(--text-3);
    text-align: center;
    flex-shrink: 0;
}
.lb-rank.gold   { color: var(--gold); }
.lb-rank.silver { color: var(--silver); }
.lb-rank.bronze { color: var(--bronze); }

.lb-avatar {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700;
    flex-shrink: 0;
}
.lb-info { flex: 1; min-width: 0; }
.lb-name {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-1);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.lb-meta { font-size: 11px; color: var(--text-3); margin-top: 1px; }

.lb-bar-wrap { flex: 1; max-width: 120px; }
.lb-bar-track {
    height: 5px;
    background: var(--surface-3);
    border-radius: 99px;
    overflow: hidden;
}
.lb-bar-fill {
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, var(--indigo), var(--violet));
    transition: width .8s ease;
}

.lb-count {
    font-family: 'Syne', sans-serif;
    font-size: 18px;
    font-weight: 800;
    color: var(--text-1);
    min-width: 36px;
    text-align: right;
    flex-shrink: 0;
}
.lb-unit { font-size: 10px; color: var(--text-3); text-align: right; font-weight: 500; }

/* me badge */
.me-tag {
    font-size: 9px;
    font-weight: 700;
    background: rgba(99,102,241,.25);
    color: #a5b4fc;
    padding: 2px 7px;
    border-radius: 20px;
    letter-spacing: .5px;
    flex-shrink: 0;
}

/* ── SIDEBAR RIGHT PANEL ────────────────────── */
.right-panel { display: flex; flex-direction: column; gap: 20px; }

.side-card {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px;
}
.side-card-title {
    font-family: 'Syne', sans-serif;
    font-size: 14px;
    font-weight: 800;
    color: var(--text-1);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Your rank card */
.your-rank-display {
    text-align: center;
    padding: 8px 0 16px;
}
.your-rank-number {
    font-family: 'Syne', sans-serif;
    font-size: 56px;
    font-weight: 800;
    background: linear-gradient(135deg, #818cf8, #c084fc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    line-height: 1;
}
.your-rank-label { font-size: 12px; color: var(--text-3); margin-top: 4px; }
.your-rank-swaps {
    margin-top: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 10px 16px;
}
.your-rank-swaps-count {
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 800;
    color: var(--text-1);
}
.your-rank-swaps-label { font-size: 11px; color: var(--text-3); }

.rank-progress-label {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: var(--text-3);
    margin-bottom: 6px;
}
.rank-progress-track {
    height: 6px;
    background: var(--surface-3);
    border-radius: 99px;
    overflow: hidden;
    margin-bottom: 8px;
}
.rank-progress-fill {
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, var(--indigo), var(--violet));
}
.rank-progress-hint { font-size: 11px; color: var(--text-3); text-align: center; }

/* Category breakdown */
.cat-item {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
}
.cat-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}
.cat-name { font-size: 13px; color: var(--text-2); flex: 1; }
.cat-count { font-size: 13px; font-weight: 700; color: var(--text-1); }

/* Achievement badges */
.badge-grid { display: flex; flex-wrap: wrap; gap: 8px; }
.badge-pill {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid;
}
.badge-pill.locked { color: var(--text-3); border-color: var(--border); background: rgba(255,255,255,.02); }
.badge-pill.unlocked { color: #a5b4fc; border-color: rgba(99,102,241,.3); background: rgba(99,102,241,.1); }
.badge-pill.gold-badge { color: #fbbf24; border-color: rgba(251,191,36,.3); background: rgba(251,191,36,.08); }

/* empty state */
.empty-state {
    text-align: center;
    padding: 60px 24px;
    color: var(--text-3);
}
.empty-state .empty-icon { font-size: 40px; margin-bottom: 12px; }
.empty-state .empty-title { font-size: 16px; font-weight: 600; color: var(--text-2); margin-bottom: 6px; }
.empty-state .empty-sub { font-size: 13px; }

/* scrollbar */
::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--surface-3); border-radius: 4px; }

@media (max-width: 900px) {
    .sidebar { display: none; }
    .main { padding: 20px 16px; }
    .content-grid { grid-template-columns: 1fr; }
    .stats-row { grid-template-columns: 1fr 1fr; }
    .podium { gap: 6px; padding: 24px 12px 0; }
}
</style>


<div class="layout">

    {{-- ══════════════ SIDEBAR ══════════════ --}}
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-name">SkillSwap</div>
            <div class="brand-sub">Learn · Connect · Grow</div>
        </div>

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
            <a href="{{ route('user.dashboard') }}" class="nav-item">
                <span class="nav-icon">⊞</span> Dashboard
            </a>
            <a href="{{ route('user.skills') }}" class="nav-item">
                <span class="nav-icon">◈</span> My Skills
            </a>
            <a href="{{ route('user.requests') }}" class="nav-item">
                <span class="nav-icon">⇌</span> Requests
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
            <a href="{{ route('user.top-swappers') }}" class="nav-item active">
                <span class="nav-icon">★</span> Top Swappers
            </a>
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
                <div class="topbar-greeting">{{ now()->format('l, F j') }}</div>
                <div class="topbar-title">Top <span>Swappers</span></div>
                <div class="topbar-sub">The most active skill exchangers on the platform</div>
            </div>
        </div>

        {{-- STATS ROW --}}
        <div class="stats-row">
            <div class="stat-card indigo">
                <div class="stat-icon">🏆</div>
                <div class="stat-value">{{ $totalSwappers }}</div>
                <div class="stat-label">Active Swappers</div>
            </div>
            <div class="stat-card violet">
                <div class="stat-icon">⇌</div>
                <div class="stat-value">{{ $totalAcceptedSwaps }}</div>
                <div class="stat-label">Total Successful Swaps</div>
            </div>
            <div class="stat-card emerald">
                <div class="stat-icon">◈</div>
                <div class="stat-value">{{ $totalSkills }}</div>
                <div class="stat-label">Skills on Platform</div>
            </div>
        </div>


        {{-- MAIN CONTENT GRID --}}
        <div class="content-grid">

            {{-- LEADERBOARD --}}
            <div class="leaderboard-card">

                <div class="card-header">
                    <div>
                        <div class="card-title">Leaderboard</div>
                        <div class="card-subtitle">Ranked by accepted swaps</div>
                    </div>
                    <div class="card-badge">All Time</div>
                </div>

                @if($topSwappers->count() > 0)

                {{-- PODIUM — top 3 --}}
                <div class="podium">

                    {{-- 2nd place --}}
                    @if($topSwappers->count() >= 2)
                    @php $s2 = $topSwappers[1]; @endphp
                    <div class="podium-slot rank-2">
                        <div class="podium-crown">🥈</div>
                        <div class="podium-avatar">{{ strtoupper(substr($s2->name, 0, 2)) }}</div>
                        <div class="podium-name">{{ $s2->name }}</div>
                        <div class="podium-count">{{ $s2->accepted_count }}</div>
                        <div class="podium-swaps">swaps</div>
                        <div class="podium-base">#2</div>
                    </div>
                    @endif

                    {{-- 1st place --}}
                    @php $s1 = $topSwappers[0]; @endphp
                    <div class="podium-slot rank-1">
                        <div class="podium-crown">🥇</div>
                        <div class="podium-avatar">{{ strtoupper(substr($s1->name, 0, 2)) }}</div>
                        <div class="podium-name">{{ $s1->name }}</div>
                        <div class="podium-count">{{ $s1->accepted_count }}</div>
                        <div class="podium-swaps">swaps</div>
                        <div class="podium-base">#1</div>
                    </div>

                    {{-- 3rd place --}}
                    @if($topSwappers->count() >= 3)
                    @php $s3 = $topSwappers[2]; @endphp
                    <div class="podium-slot rank-3">
                        <div class="podium-crown">🥉</div>
                        <div class="podium-avatar">{{ strtoupper(substr($s3->name, 0, 2)) }}</div>
                        <div class="podium-name">{{ $s3->name }}</div>
                        <div class="podium-count">{{ $s3->accepted_count }}</div>
                        <div class="podium-swaps">swaps</div>
                        <div class="podium-base">#3</div>
                    </div>
                    @endif

                </div>
                {{-- end podium --}}

                {{-- FULL TABLE --}}
                <div class="leaderboard-table">
                    @php $maxCount = $topSwappers->max('accepted_count') ?: 1; @endphp

                    @foreach($topSwappers as $i => $swapper)
                    @php
                        $rank      = $i + 1;
                        $isMe      = $swapper->id === auth()->id();
                        $rankClass = $rank === 1 ? 'gold' : ($rank === 2 ? 'silver' : ($rank === 3 ? 'bronze' : ''));
                        $rankIcon  = $rank === 1 ? '🥇' : ($rank === 2 ? '🥈' : ($rank === 3 ? '🥉' : '#'.$rank));
                        $barPct    = $maxCount > 0 ? round(($swapper->accepted_count / $maxCount) * 100) : 0;
                    @endphp
                    <div class="lb-row {{ $isMe ? 'is-me' : '' }}" style="animation-delay: {{ $i * 0.06 }}s">
                        <div class="lb-rank {{ $rankClass }}">{{ $rankIcon }}</div>
                        <div class="lb-avatar">{{ strtoupper(substr($swapper->name, 0, 2)) }}</div>
                        <div class="lb-info">
                            <div class="lb-name">{{ $swapper->name }}</div>
                            <div class="lb-meta">{{ $swapper->skills_count ?? 0 }} skills listed</div>
                        </div>
                        <div class="lb-bar-wrap">
                            <div class="lb-bar-track">
                                <div class="lb-bar-fill" style="width:{{ $barPct }}%"></div>
                            </div>
                        </div>
                        <div style="text-align:right">
                            <div class="lb-count">{{ $swapper->accepted_count }}</div>
                            <div class="lb-unit">swaps</div>
                        </div>
                        @if($isMe)
                            <div class="me-tag">YOU</div>
                        @endif
                    </div>
                    @endforeach
                </div>

                @else
                <div class="empty-state">
                    <div class="empty-icon">🏆</div>
                    <div class="empty-title">No swaps yet</div>
                    <div class="empty-sub">Be the first to complete a swap and claim the top spot!</div>
                </div>
                @endif

            </div>
            {{-- end leaderboard --}}


            {{-- RIGHT PANEL --}}
            <div class="right-panel">

                {{-- YOUR RANK --}}
                <div class="side-card">
                    <div class="side-card-title">◎ Your Ranking</div>

                    <div class="your-rank-display">
                        @if($myRank)
                            <div class="your-rank-number">#{{ $myRank }}</div>
                            <div class="your-rank-label">out of {{ $totalSwappers }} active swappers</div>
                        @else
                            <div class="your-rank-number" style="font-size:36px;">–</div>
                            <div class="your-rank-label">Complete a swap to get ranked</div>
                        @endif
                    </div>

                    <div class="your-rank-swaps">
                        <div>
                            <div class="your-rank-swaps-count">{{ $mySwapCount }}</div>
                            <div class="your-rank-swaps-label">your swaps</div>
                        </div>
                        <div style="color:var(--text-3); font-size:22px; padding: 0 8px;">·</div>
                        <div>
                            <div class="your-rank-swaps-count">{{ $mySkillCount }}</div>
                            <div class="your-rank-swaps-label">your skills</div>
                        </div>
                    </div>

                    @if($myRank && $myRank > 1)
                    @php
                        $nextUser    = $topSwappers->where('id', '!=', auth()->id())->sortBy(function($u) use ($myRank) {
                            // find the person just above the current user
                            return $u->accepted_count;
                        })->values()->filter(fn($u) => $u->accepted_count > $mySwapCount)->first();
                        $nextTarget  = $nextUser ? $nextUser->accepted_count : null;
                        $progressPct = $nextTarget ? min(100, round(($mySwapCount / $nextTarget) * 100)) : 100;
                        $swapsNeeded = $nextTarget ? ($nextTarget - $mySwapCount + 1) : 0;
                    @endphp
                    <div style="margin-top:16px;">
                        <div class="rank-progress-label">
                            <span>Progress to #{{ $myRank - 1 }}</span>
                            <span>{{ $progressPct }}%</span>
                        </div>
                        <div class="rank-progress-track">
                            <div class="rank-progress-fill" style="width:{{ $progressPct }}%"></div>
                        </div>
                        @if($swapsNeeded > 0)
                        <div class="rank-progress-hint">{{ $swapsNeeded }} more swap{{ $swapsNeeded > 1 ? 's' : '' }} to move up</div>
                        @endif
                    </div>
                    @elseif($myRank === 1)
                    <div style="margin-top:16px; text-align:center; font-size:12px; color:#fbbf24; font-weight:600;">
                        🏆 You're #1 — keep it up!
                    </div>
                    @endif
                </div>

                {{-- ACHIEVEMENTS --}}
                <div class="side-card">
                    <div class="side-card-title">★ Achievements</div>
                    <div class="badge-grid">
                        <div class="badge-pill {{ $mySwapCount >= 1  ? 'unlocked' : 'locked' }}">
                            <span>⇌</span> First Swap
                        </div>
                        <div class="badge-pill {{ $mySwapCount >= 5  ? 'unlocked' : 'locked' }}">
                            <span>🔥</span> 5 Swaps
                        </div>
                        <div class="badge-pill {{ $mySwapCount >= 10 ? 'unlocked' : 'locked' }}">
                            <span>⚡</span> 10 Swaps
                        </div>
                        <div class="badge-pill {{ $mySwapCount >= 25 ? 'gold-badge' : 'locked' }}">
                            <span>🏆</span> 25 Swaps
                        </div>
                        <div class="badge-pill {{ $mySkillCount >= 3 ? 'unlocked' : 'locked' }}">
                            <span>◈</span> 3 Skills
                        </div>
                        <div class="badge-pill {{ $myRank === 1 ? 'gold-badge' : 'locked' }}">
                            <span>👑</span> #1 Swapper
                        </div>
                    </div>
                </div>

                {{-- HOW IT WORKS --}}
                <div class="side-card">
                    <div class="side-card-title">⊕ How to Climb</div>
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div style="display:flex; gap:10px; align-items:flex-start;">
                            <div style="width:24px; height:24px; border-radius:50%; background:rgba(99,102,241,.2); border:1px solid rgba(99,102,241,.3); display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:800; color:#818cf8; flex-shrink:0;">1</div>
                            <div>
                                <div style="font-size:13px; font-weight:600; color:var(--text-1);">Add your skills</div>
                                <div style="font-size:11px; color:var(--text-3); margin-top:2px;">List what you can teach others</div>
                            </div>
                        </div>
                        <div style="display:flex; gap:10px; align-items:flex-start;">
                            <div style="width:24px; height:24px; border-radius:50%; background:rgba(99,102,241,.2); border:1px solid rgba(99,102,241,.3); display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:800; color:#818cf8; flex-shrink:0;">2</div>
                            <div>
                                <div style="font-size:13px; font-weight:600; color:var(--text-1);">Browse & request</div>
                                <div style="font-size:11px; color:var(--text-3); margin-top:2px;">Find skills you want to learn</div>
                            </div>
                        </div>
                        <div style="display:flex; gap:10px; align-items:flex-start;">
                            <div style="width:24px; height:24px; border-radius:50%; background:rgba(99,102,241,.2); border:1px solid rgba(99,102,241,.3); display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:800; color:#818cf8; flex-shrink:0;">3</div>
                            <div>
                                <div style="font-size:13px; font-weight:600; color:var(--text-1);">Accept requests</div>
                                <div style="font-size:11px; color:var(--text-3); margin-top:2px;">Each accepted swap boosts your rank</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            {{-- end right panel --}}

        </div>
        {{-- end content grid --}}

    </main>

</div>

@endsection
