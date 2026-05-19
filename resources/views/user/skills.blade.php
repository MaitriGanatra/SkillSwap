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

.layout { display: flex; min-height: 100vh; }

/* ── SIDEBAR ── */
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
.divider { border: none; border-top: 1px solid var(--border); margin: 18px 0; }

/* ── MAIN ── */
.main {
    flex: 1;
    padding: 32px 36px;
    overflow-x: hidden;
    background:
        radial-gradient(ellipse 60% 40% at 90% 0%, rgba(99,102,241,.12), transparent),
        radial-gradient(ellipse 40% 50% at 0% 100%, rgba(139,92,246,.08), transparent),
        var(--surface-0);
}

/* Topbar */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 32px;
}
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
.topbar-sub { font-size: 13px; color: var(--text-3); margin-top: 4px; }

/* Buttons */
.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 20px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    color: #fff;
    box-shadow: 0 4px 15px rgba(99,102,241,.35);
    transition: all .2s;
    font-family: 'DM Sans', sans-serif;
    text-decoration: none;
}
.btn-primary:hover { box-shadow: 0 6px 22px rgba(99,102,241,.5); transform: translateY(-1px); }

.btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    background: var(--surface-2);
    border: 1px solid var(--border);
    color: var(--text-2);
    transition: all .2s;
    font-family: 'DM Sans', sans-serif;
}
.btn-ghost:hover { border-color: rgba(99,102,241,.35); color: #a5b4fc; }

/* Alert */
.alert-success {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(16,185,129,.08);
    border: 1px solid rgba(16,185,129,.25);
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: var(--emerald);
    margin-bottom: 20px;
}

/* Stats row */
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}
.stat-card {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px 20px;
    position: relative;
    overflow: hidden;
    transition: .25s;
}
.stat-card:hover { transform: translateY(-3px); border-color: rgba(99,102,241,.3); }
.stat-icon {
    width: 34px; height: 34px;
    border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
    margin-bottom: 12px;
}
.stat-icon.indigo  { background: rgba(99,102,241,.15); }
.stat-icon.emerald { background: rgba(16,185,129,.15); }
.stat-icon.amber   { background: rgba(245,158,11,.15); }
.stat-icon.violet  { background: rgba(139,92,246,.15); }
.stat-label { font-size: 11px; color: var(--text-3); margin-bottom: 4px; text-transform: uppercase; letter-spacing: .4px; font-weight: 500; }
.stat-value { font-size: 28px; font-weight: 700; font-family: 'Syne', sans-serif; }
.stat-value.indigo  { color: #818cf8; }
.stat-value.emerald { color: var(--emerald); }
.stat-value.amber   { color: var(--amber); }
.stat-value.violet  { color: #a78bfa; }

/* Panel */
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
    margin-bottom: 20px;
}
.panel-title { font-size: 15px; font-weight: 600; color: var(--text-1); }

/* Search/filter bar */
.filter-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}
.search-wrap {
    position: relative;
    flex: 1;
    min-width: 200px;
}
.search-icon {
    position: absolute;
    left: 12px; top: 50%;
    transform: translateY(-50%);
    font-size: 14px;
    color: var(--text-3);
    pointer-events: none;
}
.search-input {
    width: 100%;
    padding: 9px 12px 9px 36px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: var(--text-1);
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: border-color .2s;
}
.search-input:focus { border-color: rgba(99,102,241,.4); }
.search-input::placeholder { color: var(--text-3); }

.filter-select {
    padding: 9px 14px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: var(--text-2);
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    cursor: pointer;
    transition: border-color .2s;
}
.filter-select:focus { border-color: rgba(99,102,241,.4); }

/* Category badge */
.cat-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}
.cat-badge.programming  { background: rgba(99,102,241,.15); color: #818cf8; }
.cat-badge.design       { background: rgba(139,92,246,.15); color: #a78bfa; }
.cat-badge.marketing    { background: rgba(245,158,11,.15); color: var(--amber); }
.cat-badge.language     { background: rgba(16,185,129,.15); color: var(--emerald); }
.cat-badge.business     { background: rgba(56,189,248,.15); color: var(--sky); }
.cat-badge.music        { background: rgba(244,63,94,.12);  color: #fb7185; }
.cat-badge.default      { background: rgba(99,102,241,.1);  color: #a5b4fc; }

/* Skill grid */
.skills-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 14px;
}

.skill-card {
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 18px;
    transition: all .25s;
    position: relative;
    overflow: hidden;
}
.skill-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--indigo), var(--violet));
    opacity: 0;
    transition: opacity .25s;
}
.skill-card:hover {
    transform: translateY(-3px);
    border-color: rgba(99,102,241,.3);
    box-shadow: 0 8px 25px rgba(99,102,241,.1);
}
.skill-card:hover::before { opacity: 1; }

.skill-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 10px;
}
.skill-card-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, rgba(99,102,241,.2), rgba(139,92,246,.15));
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
}
.skill-card-name {
    font-size: 15px;
    font-weight: 600;
    color: var(--text-1);
    margin-bottom: 4px;
}
.skill-card-category {
    font-size: 12px;
    color: var(--text-3);
}
.skill-card-actions {
    display: flex;
    gap: 6px;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid var(--border);
}
.skill-action-btn {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: .2s;
    font-family: 'DM Sans', sans-serif;
}
.skill-action-btn.edit   { background: rgba(99,102,241,.12); color: #818cf8; border: 1px solid rgba(99,102,241,.2); }
.skill-action-btn.edit:hover { background: rgba(99,102,241,.22); }
.skill-action-btn.delete { background: rgba(244,63,94,.08); color: #fb7185; border: 1px solid rgba(244,63,94,.18); }
.skill-action-btn.delete:hover { background: rgba(244,63,94,.16); }

/* Empty state */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: var(--text-3);
}
.empty-state-icon { font-size: 48px; margin-bottom: 12px; opacity: .6; }
.empty-state-title { font-size: 16px; font-weight: 600; color: var(--text-2); margin-bottom: 6px; }
.empty-state-sub { font-size: 13px; margin-bottom: 20px; }

/* Category cloud sidebar */
.cat-cloud { display: flex; flex-wrap: wrap; gap: 7px; }
.cat-pill {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    background: var(--surface-2);
    border: 1px solid var(--border);
    color: var(--text-2);
    cursor: pointer;
    transition: .2s;
}
.cat-pill:hover, .cat-pill.active {
    background: rgba(99,102,241,.15);
    border-color: rgba(99,102,241,.3);
    color: #a5b4fc;
}
.cat-pill .count {
    margin-left: 4px;
    font-size: 10px;
    color: var(--text-3);
}

/* Tips */
.tip-box {
    background: linear-gradient(135deg, rgba(99,102,241,.1), rgba(139,92,246,.07));
    border: 1px solid rgba(99,102,241,.18);
    border-radius: 12px;
    padding: 16px;
    margin-top: 16px;
}
.tip-box-title { font-size: 12px; font-weight: 600; color: #818cf8; margin-bottom: 6px; }
.tip-box-text  { font-size: 12px; color: var(--text-3); line-height: 1.6; }

/* ── MODAL ── */
.modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.65);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 50;
}
.modal-backdrop.open { display: flex; }

.modal {
    background: var(--surface-1);
    border: 1px solid rgba(99,102,241,.25);
    border-radius: 18px;
    padding: 28px;
    width: 440px;
    max-width: 95vw;
    box-shadow: 0 20px 60px rgba(0,0,0,.5);
    animation: modalIn .25s ease;
}
@keyframes modalIn {
    from { opacity: 0; transform: scale(.95) translateY(10px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}
.modal-title {
    font-family: 'Syne', sans-serif;
    font-size: 20px;
    font-weight: 800;
    background: linear-gradient(135deg, #818cf8, #c084fc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.modal-close {
    width: 30px; height: 30px;
    border-radius: 8px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    color: var(--text-2);
    font-size: 16px;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: .2s;
    font-family: 'DM Sans', sans-serif;
}
.modal-close:hover { background: var(--surface-3); color: var(--text-1); }

.form-group { margin-bottom: 16px; }
.form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text-2); margin-bottom: 7px; text-transform: uppercase; letter-spacing: .5px; }
.form-input, .form-select {
    width: 100%;
    padding: 11px 14px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: var(--text-1);
    font-size: 14px;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: border-color .2s;
}
.form-input:focus, .form-select:focus { border-color: rgba(99,102,241,.5); box-shadow: 0 0 0 3px rgba(99,102,241,.1); }
.form-input::placeholder { color: var(--text-3); }
.form-textarea {
    resize: vertical;
    min-height: 80px;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 22px;
    padding-top: 18px;
    border-top: 1px solid var(--border);
}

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
            <div class="avatar-circle">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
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
            <a href="{{ route('user.skills') }}" class="nav-item active">
                <span class="nav-icon">◈</span> My Skills
                <span class="nav-badge">{{ $skills->count() }}</span>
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

        <div class="nav-section-label" style="margin-top:20px;">Discover</div>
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


    {{-- ══════════ MAIN ══════════ --}}
    <main class="main">

        {{-- Top Bar --}}
        <div class="topbar">
            <div>
                <h1 class="topbar-title">My <span>Skills</span></h1>
                <p class="topbar-sub">Manage the skills you offer to the community</p>
            </div>
            <button onclick="openModal()" class="btn-primary">
                + Add New Skill
            </button>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        {{-- Stats Row --}}
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon indigo">◈</div>
                <div class="stat-label">Total Skills</div>
                <div class="stat-value indigo">{{ $skills->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon emerald">⬡</div>
                <div class="stat-label">Categories</div>
                <div class="stat-value emerald">{{ $skills->pluck('category')->filter()->unique()->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon amber">↗</div>
                <div class="stat-label">Swap Requests</div>
                <div class="stat-value amber">{{ isset($requestCount) ? $requestCount : '—' }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon violet">★</div>
                <div class="stat-label">Skill Strength</div>
                <div class="stat-value violet">{{ min(100, $skills->count() * 20) }}%</div>
            </div>
        </div>


        {{-- Main 2-col layout --}}
        <div style="display:grid; grid-template-columns: 1fr 280px; gap:18px; align-items:start;">

            {{-- Skills Panel --}}
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">◈ Your Skill Library</span>
                    <span style="font-size:12px; color:var(--text-3);">{{ $skills->count() }} skill{{ $skills->count() !== 1 ? 's' : '' }}</span>
                </div>

                {{-- Filter Bar --}}
                <div class="filter-bar">
                    <div class="search-wrap">
                        <span class="search-icon">🔍</span>
                        <input type="text" id="skillSearch" class="search-input" placeholder="Search your skills..." oninput="filterSkills()">
                    </div>
                    <select class="filter-select" id="catFilter" onchange="filterSkills()">
                        <option value="">All Categories</option>
                        @foreach($skills->pluck('category')->filter()->unique()->sort() as $cat)
                            <option value="{{ strtolower($cat) }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Skills Grid --}}
                @if($skills->count() > 0)
                    <div class="skills-grid" id="skillsGrid">
                        @foreach($skills as $skill)
                        @php
                            $catClass = match(strtolower($skill->category ?? '')) {
                                'programming', 'coding', 'tech', 'development' => 'programming',
                                'design', 'ui', 'ux', 'graphic'               => 'design',
                                'marketing', 'seo', 'social media'            => 'marketing',
                                'language', 'english', 'spanish', 'french'    => 'language',
                                'business', 'finance', 'management'           => 'business',
                                'music', 'art', 'creative'                    => 'music',
                                default                                        => 'default',
                            };
                            $icons = ['programming'=>'💻','design'=>'🎨','marketing'=>'📢','language'=>'🌐','business'=>'💼','music'=>'🎵','default'=>'⚡'];
                        @endphp
                        <div class="skill-card"
                             data-name="{{ strtolower($skill->name) }}"
                             data-category="{{ strtolower($skill->category ?? '') }}">
                            <div class="skill-card-top">
                                <div class="skill-card-icon">{{ $icons[$catClass] }}</div>
                                @if($skill->category)
                                    <span class="cat-badge {{ $catClass }}">{{ $skill->category }}</span>
                                @endif
                            </div>
                            <div class="skill-card-name">{{ $skill->name }}</div>
                            @if(isset($skill->description) && $skill->description)
                                <div style="font-size:12px; color:var(--text-3); margin-top:5px; line-height:1.5;">
                                    {{ Str::limit($skill->description, 70) }}
                                </div>
                            @else
                                <div style="font-size:12px; color:var(--text-3); margin-top:5px;">No description added</div>
                            @endif
                            <div class="skill-card-actions">
                                <button onclick="openEditModal({{ $skill->id }}, '{{ addslashes($skill->name) }}', '{{ addslashes($skill->category ?? '') }}')"
                                        class="skill-action-btn edit">
                                    ✎ Edit
                                </button>
                                <form method="POST" action="{{ route('user.skill.delete', $skill->id) }}" style="display:inline"
                                      onsubmit="return confirm('Remove this skill?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="skill-action-btn delete">✕ Remove</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- No results after filter --}}
                    <div id="noResults" style="display:none;" class="empty-state">
                        <div class="empty-state-icon">🔍</div>
                        <div class="empty-state-title">No skills match your search</div>
                        <div class="empty-state-sub">Try a different keyword or category</div>
                    </div>

                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">🌱</div>
                        <div class="empty-state-title">No skills yet</div>
                        <div class="empty-state-sub">Add your first skill to start swapping with others</div>
                        <button onclick="openModal()" class="btn-primary" style="margin:0 auto;">+ Add Your First Skill</button>
                    </div>
                @endif
            </div>


            {{-- Right Sidebar --}}
            <div style="display:flex; flex-direction:column; gap:16px;">

                {{-- Category Filter Cloud --}}
                @if($skills->pluck('category')->filter()->unique()->count() > 0)
                <div class="panel">
                    <div class="panel-header" style="margin-bottom:14px;">
                        <span class="panel-title" style="font-size:14px;">Browse by Category</span>
                    </div>
                    <div class="cat-cloud">
                        <span class="cat-pill active" onclick="filterByCategory('')" id="pill-all">
                            All <span class="count">{{ $skills->count() }}</span>
                        </span>
                        @foreach($skills->groupBy('category') as $cat => $group)
                            @if($cat)
                            <span class="cat-pill" onclick="filterByCategory('{{ strtolower($cat) }}')" id="pill-{{ Str::slug($cat) }}">
                                {{ $cat }} <span class="count">{{ $group->count() }}</span>
                            </span>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Quick Add Suggestions --}}
                <div class="panel">
                    <div class="panel-header" style="margin-bottom:14px;">
                        <span class="panel-title" style="font-size:14px;">💡 Popular to Add</span>
                    </div>
                    @php
                        $suggestions = ['Python', 'Figma', 'Excel', 'Public Speaking', 'Video Editing', 'Content Writing', 'Data Analysis', 'React'];
                    @endphp
                    <div style="display:flex; flex-wrap:wrap; gap:7px;">
                        @foreach($suggestions as $sug)
                            @if(!$skills->pluck('name')->contains($sug))
                            <span onclick="quickAdd('{{ $sug }}')"
                                  style="padding:5px 11px; border-radius:20px; font-size:12px; font-weight:500;
                                         background:var(--surface-2); border:1px dashed var(--border);
                                         color:var(--text-2); cursor:pointer; transition:.2s;"
                                  onmouseover="this.style.borderColor='rgba(99,102,241,.4)';this.style.color='#a5b4fc'"
                                  onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-2)'">
                                + {{ $sug }}
                            </span>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Tips --}}
                <div class="panel">
                    <div class="panel-header" style="margin-bottom:14px;">
                        <span class="panel-title" style="font-size:14px;">🎯 Skill Tips</span>
                    </div>
                    <div style="font-size:12px; color:var(--text-3); line-height:1.7;">
                        <div style="padding:9px 0; border-bottom:1px solid var(--border);">
                            <span style="color:var(--emerald); font-weight:600;">✓ Be specific</span><br>
                            "React.js" attracts better matches than just "Programming"
                        </div>
                        <div style="padding:9px 0; border-bottom:1px solid var(--border);">
                            <span style="color:#818cf8; font-weight:600;">✓ Add categories</span><br>
                            Categorised skills get 2× more discovery
                        </div>
                        <div style="padding:9px 0;">
                            <span style="color:var(--amber); font-weight:600;">✓ 3+ skills</span><br>
                            Users with 3+ skills get far more swap requests
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </main>
</div>


{{-- ══════════ ADD MODAL ══════════ --}}
<div class="modal-backdrop" id="addModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Add New Skill</span>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>

        <form method="POST" action="{{ route('user.skill.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Skill Name *</label>
                <input type="text" name="name" id="addSkillName" class="form-input" placeholder="e.g. React.js, Graphic Design…" required>
            </div>

            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category" class="form-select form-input">
                    <option value="">Select a category</option>
                    <option value="Programming">Programming</option>
                    <option value="Design">Design</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Language">Language</option>
                    <option value="Business">Business</option>
                    <option value="Music">Music</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            @if(\Schema::hasColumn('skills', 'description'))
            <div class="form-group">
                <label class="form-label">Description <span style="color:var(--text-3); font-weight:400; text-transform:none;">(optional)</span></label>
                <textarea name="description" class="form-input form-textarea" placeholder="Briefly describe your experience with this skill…"></textarea>
            </div>
            @endif

            <div class="modal-footer">
                <button type="button" onclick="closeModal()" class="btn-ghost">Cancel</button>
                <button type="submit" class="btn-primary">Add Skill →</button>
            </div>
        </form>
    </div>
</div>


{{-- ══════════ EDIT MODAL ══════════ --}}
<div class="modal-backdrop" id="editModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Edit Skill</span>
            <button class="modal-close" onclick="closeEditModal()">✕</button>
        </div>

        <form method="POST" id="editForm" action="">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Skill Name *</label>
                <input type="text" name="name" id="editSkillName" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category" id="editSkillCategory" class="form-select form-input">
                    <option value="">Select a category</option>
                    <option value="Programming">Programming</option>
                    <option value="Design">Design</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Language">Language</option>
                    <option value="Business">Business</option>
                    <option value="Music">Music</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="closeEditModal()" class="btn-ghost">Cancel</button>
                <button type="submit" class="btn-primary">Save Changes →</button>
            </div>
        </form>
    </div>
</div>


<script>
function openModal() {
    document.getElementById('addModal').classList.add('open');
    setTimeout(() => document.getElementById('addSkillName').focus(), 100);
}
function closeModal() {
    document.getElementById('addModal').classList.remove('open');
}

function openEditModal(id, name, category) {
    document.getElementById('editSkillName').value = name;
    document.getElementById('editSkillCategory').value = category;
    document.getElementById('editForm').action = `/user/skills/${id}`;
    document.getElementById('editModal').classList.add('open');
}
function closeEditModal() {
    document.getElementById('editModal').classList.remove('open');
}

// Close on backdrop click
['addModal','editModal'].forEach(id => {
    document.getElementById(id).addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('open');
        }
    });
});

// Escape key
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-backdrop').forEach(m => m.classList.remove('open'));
    }
});

// Quick add from suggestions
function quickAdd(name) {
    document.getElementById('addSkillName').value = name;
    openModal();
}

// Live search + category filter
function filterSkills() {
    const q   = document.getElementById('skillSearch').value.toLowerCase();
    const cat = document.getElementById('catFilter').value.toLowerCase();
    const cards = document.querySelectorAll('#skillsGrid .skill-card');
    let visible = 0;

    cards.forEach(card => {
        const nameMatch = card.dataset.name.includes(q);
        const catMatch  = !cat || card.dataset.category.includes(cat);
        const show = nameMatch && catMatch;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
}

function filterByCategory(cat) {
    document.getElementById('catFilter').value = cat;
    document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
    const target = cat ? document.getElementById('pill-' + cat.replace(/\s+/g,'-')) : document.getElementById('pill-all');
    if (target) target.classList.add('active');
    filterSkills();
}
</script>

@endsection