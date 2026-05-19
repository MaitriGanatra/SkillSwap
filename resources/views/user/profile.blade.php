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
    width: 260px; background: var(--surface-1); border-right: 1px solid var(--border);
    display: flex; flex-direction: column; padding: 28px 18px;
    position: sticky; top: 0; height: 100vh; overflow-y: auto; flex-shrink: 0;
}
.brand { margin-bottom: 36px; padding: 0 6px; }
.brand-name {
    font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 800;
    background: linear-gradient(135deg, #818cf8, #c084fc);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
}
.brand-sub { font-size: 11px; color: var(--text-3); margin-top: 2px; letter-spacing: .5px; text-transform: uppercase; }

.sidebar-user {
    display: flex; align-items: center; gap: 10px; padding: 12px 10px;
    background: var(--surface-2); border-radius: 12px; margin-bottom: 28px; border: 1px solid var(--border);
}
.avatar-circle {
    width: 38px; height: 38px; border-radius: 50%;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 700; flex-shrink: 0;
}
.sidebar-user-name { font-size: 13px; font-weight: 600; color: var(--text-1); }
.sidebar-user-email { font-size: 11px; color: var(--text-3); }

.nav-section-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-3); padding: 0 10px; margin-bottom: 8px; margin-top: 8px; }
.nav-item {
    display: flex; align-items: center; gap: 10px; padding: 10px 14px;
    border-radius: 10px; font-size: 14px; font-weight: 500; color: var(--text-2);
    text-decoration: none; transition: all .2s; margin-bottom: 2px; position: relative;
}
.nav-item:hover { background: rgba(99,102,241,.1); color: #a5b4fc; }
.nav-item.active {
    background: linear-gradient(90deg, rgba(99,102,241,.25), rgba(139,92,246,.15));
    color: #c4b5fd; border: 1px solid rgba(99,102,241,.2);
}
.nav-item.active::before {
    content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%);
    width: 3px; height: 20px; background: linear-gradient(180deg, var(--indigo), var(--violet));
    border-radius: 0 3px 3px 0;
}
.nav-icon { width: 18px; font-size: 15px; text-align: center; }
.nav-badge { margin-left: auto; background: rgba(99,102,241,.25); color: #818cf8; font-size: 10px; padding: 2px 7px; border-radius: 20px; font-weight: 600; }

.sidebar-footer { margin-top: auto; padding-top: 16px; }
.logout-btn {
    display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 14px;
    border-radius: 10px; background: rgba(244,63,94,.08); border: 1px solid rgba(244,63,94,.2);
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

/* Profile hero card */
.profile-hero {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 28px;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
}
.profile-hero::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 4px;
    background: linear-gradient(90deg, var(--indigo), var(--violet), var(--sky));
}
.profile-hero-inner { display: flex; align-items: center; gap: 22px; }
.profile-avatar-lg {
    width: 72px; height: 72px; border-radius: 50%;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    display: flex; align-items: center; justify-content: center;
    font-size: 26px; font-weight: 800; flex-shrink: 0;
    box-shadow: 0 0 0 4px rgba(99,102,241,.2);
}
.profile-name { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 800; margin-bottom: 3px; }
.profile-email { font-size: 13px; color: var(--text-3); margin-bottom: 8px; }
.profile-bio { font-size: 13px; color: var(--text-2); line-height: 1.6; max-width: 500px; }
.status-pill {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 13px; border-radius: 20px; font-size: 12px; font-weight: 600;
    background: rgba(16,185,129,.12); border: 1px solid rgba(16,185,129,.25); color: var(--emerald);
}
.status-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--emerald); animation: pulse 2s infinite; }
@keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:.4;} }

/* Stats */
.stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
.stat-card { background: var(--surface-1); border: 1px solid var(--border); border-radius: var(--radius); padding: 18px 20px; transition: .25s; }
.stat-card:hover { transform: translateY(-3px); border-color: rgba(99,102,241,.3); }
.stat-icon { width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 15px; margin-bottom: 12px; }
.stat-icon.indigo  { background: rgba(99,102,241,.15); }
.stat-icon.sky     { background: rgba(56,189,248,.15); }
.stat-icon.emerald { background: rgba(16,185,129,.15); }
.stat-icon.violet  { background: rgba(139,92,246,.15); }
.stat-label { font-size: 11px; color: var(--text-3); margin-bottom: 4px; text-transform: uppercase; letter-spacing: .4px; font-weight: 500; }
.stat-value { font-size: 28px; font-weight: 700; font-family: 'Syne', sans-serif; }
.stat-value.indigo  { color: #818cf8; }
.stat-value.sky     { color: var(--sky); }
.stat-value.emerald { color: var(--emerald); }
.stat-value.violet  { color: #a78bfa; }

/* Panel */
.panel { background: var(--surface-1); border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; }
.panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; padding-bottom: 16px; border-bottom: 1px solid var(--border); }
.panel-title { font-size: 15px; font-weight: 600; color: var(--text-1); display: flex; align-items: center; gap: 8px; }
.panel-title-icon { width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px; }
.panel-title-icon.indigo { background: rgba(99,102,241,.15); }
.panel-title-icon.violet { background: rgba(139,92,246,.15); }
.panel-title-icon.rose   { background: rgba(244,63,94,.1); }

/* Form elements */
.form-section-label {
    font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;
    color: var(--text-3); margin-bottom: 14px; padding-bottom: 8px;
    border-bottom: 1px solid var(--border);
}
.form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-group { margin-bottom: 16px; }
.form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text-2); margin-bottom: 7px; }
.form-input, .form-textarea {
    width: 100%; padding: 11px 14px;
    background: var(--surface-2); border: 1px solid var(--border);
    border-radius: 10px; color: var(--text-1); font-size: 14px;
    font-family: 'DM Sans', sans-serif; outline: none; transition: border-color .2s, box-shadow .2s;
}
.form-input:focus, .form-textarea:focus {
    border-color: rgba(99,102,241,.5);
    box-shadow: 0 0 0 3px rgba(99,102,241,.1);
}
.form-input::placeholder, .form-textarea::placeholder { color: var(--text-3); }
.form-textarea { resize: vertical; min-height: 90px; }
.form-input.is-invalid { border-color: rgba(244,63,94,.5) !important; box-shadow: 0 0 0 3px rgba(244,63,94,.1) !important; }
.field-error { font-size: 11px; color: #fb7185; margin-top: 5px; }

/* Password strength */
.pwd-strength-bar { height: 4px; border-radius: 99px; background: var(--surface-3); margin-top: 6px; overflow: hidden; }
.pwd-strength-fill { height: 100%; border-radius: 99px; transition: width .4s, background .4s; width: 0%; }
.pwd-hint { font-size: 11px; color: var(--text-3); margin-top: 5px; }

/* Input with icon */
.input-wrap { position: relative; }
.input-icon { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 14px; color: var(--text-3); cursor: pointer; user-select: none; }

/* Char counter */
.char-counter { font-size: 11px; color: var(--text-3); margin-top: 5px; text-align: right; }
.char-counter.near { color: var(--amber); }
.char-counter.over  { color: #fb7185; }

/* Buttons */
.btn-primary {
    display: inline-flex; align-items: center; gap: 8px; padding: 11px 24px;
    border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; border: none;
    background: linear-gradient(135deg, var(--indigo), var(--violet)); color: #fff;
    box-shadow: 0 4px 15px rgba(99,102,241,.35); transition: all .2s; font-family: 'DM Sans', sans-serif;
}
.btn-primary:hover { box-shadow: 0 6px 22px rgba(99,102,241,.5); transform: translateY(-1px); }
.btn-primary:disabled { opacity: .5; cursor: not-allowed; transform: none; }
.btn-primary.loading { pointer-events: none; opacity: .8; }
.btn-ghost {
    display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px;
    border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer;
    background: var(--surface-2); border: 1px solid var(--border); color: var(--text-2);
    transition: all .2s; font-family: 'DM Sans', sans-serif;
}
.btn-ghost:hover { border-color: rgba(99,102,241,.35); color: #a5b4fc; }
.btn-danger {
    display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px;
    border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer;
    background: rgba(244,63,94,.08); border: 1px solid rgba(244,63,94,.2); color: #fb7185;
    transition: all .2s; font-family: 'DM Sans', sans-serif;
}
.btn-danger:hover { background: rgba(244,63,94,.15); }

/* Alerts */
.alert-success {
    display: flex; align-items: center; gap: 10px;
    background: rgba(16,185,129,.08); border: 1px solid rgba(16,185,129,.25);
    border-radius: 10px; padding: 12px 16px; font-size: 13px;
    color: var(--emerald); margin-bottom: 20px; animation: slideIn .3s ease;
}
.alert-error {
    display: flex; align-items: center; gap: 10px;
    background: rgba(244,63,94,.08); border: 1px solid rgba(244,63,94,.2);
    border-radius: 10px; padding: 12px 16px; font-size: 13px;
    color: #fb7185; margin-bottom: 20px; animation: slideIn .3s ease;
}
@keyframes slideIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }

/* Toast */
.toast-container { position: fixed; bottom: 28px; right: 28px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; }
.toast {
    display: flex; align-items: center; gap: 10px;
    padding: 14px 20px; border-radius: 12px; font-size: 13px; font-weight: 500;
    box-shadow: 0 8px 32px rgba(0,0,0,.4); min-width: 260px;
    animation: toastIn .35s cubic-bezier(.34,1.56,.64,1);
    backdrop-filter: blur(10px);
}
.toast.success { background: rgba(16,185,129,.15); border: 1px solid rgba(16,185,129,.3); color: var(--emerald); }
.toast.error   { background: rgba(244,63,94,.12); border: 1px solid rgba(244,63,94,.25); color: #fb7185; }
.toast.info    { background: rgba(99,102,241,.15); border: 1px solid rgba(99,102,241,.3); color: #a5b4fc; }
@keyframes toastIn { from{opacity:0;transform:translateX(60px);} to{opacity:1;transform:translateX(0);} }
.toast-close { margin-left: auto; cursor: pointer; opacity: .6; font-size: 16px; }
.toast-close:hover { opacity: 1; }

/* Danger zone */
.danger-zone {
    background: rgba(244,63,94,.04);
    border: 1px solid rgba(244,63,94,.15);
    border-radius: var(--radius);
    padding: 22px 24px;
}
.danger-title { font-size: 14px; font-weight: 600; color: #fb7185; margin-bottom: 6px; }
.danger-desc  { font-size: 12px; color: var(--text-3); margin-bottom: 14px; }

/* Skill tags */
.skill-tag {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 12px; border-radius: 8px; font-size: 12px; font-weight: 500;
    background: rgba(99,102,241,.1); border: 1px solid rgba(99,102,241,.2); color: #a5b4fc;
    margin: 0 5px 6px 0;
}

/* Member since badge */
.member-badge {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 12px; border-radius: 20px; font-size: 12px;
    background: var(--surface-2); border: 1px solid var(--border); color: var(--text-3);
}

/* Profile completion bar */
.completion-wrap { margin-top: 14px; }
.completion-label { font-size: 11px; color: var(--text-3); margin-bottom: 6px; display: flex; justify-content: space-between; }
.completion-bar { height: 5px; background: var(--surface-3); border-radius: 99px; overflow: hidden; }
.completion-fill { height: 100%; border-radius: 99px; background: linear-gradient(90deg, var(--indigo), var(--violet)); transition: width .6s ease; }

/* Delete confirm modal */
.modal-overlay {
    position: fixed; inset: 0; background: rgba(0,0,0,.7); backdrop-filter: blur(4px);
    z-index: 1000; display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none; transition: opacity .25s;
}
.modal-overlay.open { opacity: 1; pointer-events: all; }
.modal-box {
    background: var(--surface-1); border: 1px solid rgba(244,63,94,.2);
    border-radius: 18px; padding: 32px; max-width: 420px; width: 90%;
    transform: scale(.95); transition: transform .25s;
}
.modal-overlay.open .modal-box { transform: scale(1); }
.modal-icon { font-size: 42px; text-align: center; margin-bottom: 16px; }
.modal-title { font-family: 'Syne', sans-serif; font-size: 20px; font-weight: 800; text-align: center; margin-bottom: 8px; color: #fb7185; }
.modal-desc { font-size: 13px; color: var(--text-3); text-align: center; line-height: 1.7; margin-bottom: 24px; }
.modal-confirm-input { margin-bottom: 20px; }
.modal-actions { display: flex; gap: 10px; }
.modal-actions .btn-danger, .modal-actions .btn-ghost { flex: 1; justify-content: center; }

/* Export modal */
.export-modal .modal-box { border-color: rgba(99,102,241,.2); }
.export-option {
    display: flex; align-items: center; gap: 14px; padding: 14px 16px;
    background: var(--surface-2); border: 1px solid var(--border); border-radius: 10px;
    margin-bottom: 10px; cursor: pointer; transition: all .2s;
}
.export-option:hover { border-color: rgba(99,102,241,.3); }
.export-option-icon { font-size: 24px; }
.export-option-title { font-size: 13px; font-weight: 600; color: var(--text-1); }
.export-option-desc { font-size: 11px; color: var(--text-3); }

::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--surface-3); border-radius: 4px; }

/* Responsive */
@media (max-width: 1024px) {
    .stats-row { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 768px) {
    .sidebar { display: none; }
    .main { padding: 20px 16px; }
    .profile-hero-inner { flex-direction: column; text-align: center; }
    .stats-row { grid-template-columns: repeat(2,1fr); }
    div[style*="grid-template-columns:1fr 1fr"] { display: block !important; }
    div[style*="grid-template-columns:1fr 1fr"] > * { margin-bottom: 18px; }
}
</style>


<div class="layout">

    {{-- ══════════ SIDEBAR ══════════ --}}
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-name">SkillSwap</div>
            <div class="brand-sub">Learn · Connect · Grow</div>
        </div>

        <div class="sidebar-user">
            <div class="avatar-circle" id="sidebarAvatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div>
                <div class="sidebar-user-name" id="sidebarName">{{ auth()->user()->name }}</div>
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
                <span class="nav-badge">{{ auth()->user()->skills()->count() }}</span>
            </a>
            <a href="{{ route('user.requests') }}" class="nav-item">
                <span class="nav-icon">⇌</span> Requests
            </a>
        <a href="{{ route('user.messages') }}" class="nav-item">
            <span class="nav-icon">✉</span> Messages
        </a>
            <a href="{{ route('user.profile') }}" class="nav-item active">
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
                <button type="submit" class="logout-btn"><span>↩</span> Sign Out</button>
            </form>
        </div>
    </aside>


    {{-- ══════════ MAIN ══════════ --}}
    <main class="main">

        {{-- Topbar --}}
        <div class="topbar">
            <div>
                <h1 class="topbar-title">My <span>Profile</span></h1>
                <p class="topbar-sub">Manage your account and preferences</p>
            </div>
            <div class="member-badge">
                📅 Member since {{ auth()->user()->created_at ? auth()->user()->created_at->format('M Y') : 'N/A' }}
            </div>
        </div>

        {{-- Server-side Alerts --}}
        @if(session('success'))
    <div class="alert-success" id="serverAlert">✓ {{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert-error" id="serverAlert">⚠ {{ session('error') }}</div>
@endif
        @if($errors->any())
            <div class="alert-error">⚠ {{ $errors->first() }}</div>
        @endif

        {{-- Profile Hero --}}
        <div class="profile-hero">
            <div class="profile-hero-inner">
                <div class="profile-avatar-lg" id="heroAvatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div style="flex:1;">
                    <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:6px;">
                        <div class="profile-name" id="heroName">{{ auth()->user()->name }}</div>
                        <span class="status-pill">
                            <span class="status-dot"></span> Active
                        </span>
                    </div>
                    <div class="profile-email" id="heroEmail">
                        {{ auth()->user()->email }}
                        @if(auth()->user()->phone)
                            &nbsp;·&nbsp; <span id="heroPhone">{{ auth()->user()->phone }}</span>
                        @endif
                    </div>
                    <div class="profile-bio" id="heroBio">
                        {{ auth()->user()->bio ?? 'No bio added yet. Tell others about yourself and the skills you love to share!' }}
                    </div>

                    {{-- Profile Completion --}}
                    <div class="completion-wrap">
                        @php
                            $u = auth()->user();
                            $fields = [
                                (bool)$u->name,
                                (bool)$u->email,
                                (bool)$u->phone,
                                (bool)$u->bio,
                                $u->skills()->count() > 0,
                                (bool)$u->email_verified_at,
                            ];
                            $completionPct = round((count(array_filter($fields)) / count($fields)) * 100);
                        @endphp
                        <div class="completion-label">
                            <span>Profile Completion</span>
                            <span id="completionPct">{{ $completionPct }}%</span>
                        </div>
                        <div class="completion-bar">
                            <div class="completion-fill" id="completionFill" style="width:{{ $completionPct }}%"></div>
                        </div>
                    </div>
                </div>
                <div style="text-align:right; flex-shrink:0;">
                    @php $skillList = auth()->user()->skills()->take(3)->get(); @endphp
                    @foreach($skillList as $s)
                        <span class="skill-tag">◈ {{ $s->name }}</span><br>
                    @endforeach
                    @if(auth()->user()->skills()->count() > 3)
                        <span style="font-size:11px; color:var(--text-3);">+{{ auth()->user()->skills()->count() - 3 }} more</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon indigo">◈</div>
                <div class="stat-label">Skills</div>
                <div class="stat-value indigo">{{ auth()->user()->skills()->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon sky">↗</div>
                <div class="stat-label">Requests Sent</div>
                <div class="stat-value sky">{{ auth()->user()->sentRequests()->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon emerald">↙</div>
                <div class="stat-label">Requests Received</div>
                <div class="stat-value emerald">{{ auth()->user()->receivedRequests()->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon violet">🤝</div>
                <div class="stat-label">Connections</div>
                <div class="stat-value violet">
                    {{ auth()->user()->sentRequests()->where('status','accepted')->count() + auth()->user()->receivedRequests()->where('status','accepted')->count() }}
                </div>
            </div>
        </div>


        {{-- Main 2-col --}}
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:18px;">

            {{-- ── Personal Info ── --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">
                        <div class="panel-title-icon indigo">◎</div>
                        Personal Info
                    </div>
                    <span style="font-size:11px; color:var(--text-3);" id="personalSavedAt">
                        @if(auth()->user()->updated_at)
                            Last saved {{ auth()->user()->updated_at->diffForHumans() }}
                        @endif
                    </span>
                </div>

                <form method="POST" action="{{ route('user.profile.full.update') }}" id="personalForm" novalidate>
                    @csrf

                    <div class="form-section-label">Basic Details</div>

                    <div class="form-group">
                        <label class="form-label">Full Name <span style="color:#fb7185;">*</span></label>
                        <input type="text" name="name" id="nameInput"
                               value="{{ old('name', auth()->user()->name) }}"
                               class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                               placeholder="Your full name" maxlength="100" required
                               oninput="syncHero()">
                        @error('name')<div class="field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address <span style="color:#fb7185;">*</span></label>
                        <input type="email" name="email" id="emailInput"
                               value="{{ old('email', auth()->user()->email) }}"
                               class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               placeholder="your@email.com" required>
                        @error('email')<div class="field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone <span style="color:var(--text-3); font-weight:400;">(optional)</span></label>
                        <input type="text" name="phone" id="phoneInput"
                               value="{{ old('phone', auth()->user()->phone) }}"
                               class="form-input {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                               placeholder="+91 98765 43210" maxlength="20"
                               oninput="this.value=this.value.replace(/[^0-9+\-\s()]/g,'')">
                        @error('phone')<div class="field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-section-label" style="margin-top:20px;">About You</div>

                    <div class="form-group">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" id="bioInput"
                                  class="form-input form-textarea {{ $errors->has('bio') ? 'is-invalid' : '' }}"
                                  placeholder="Tell others what you're good at, what you want to learn…"
                                  maxlength="500"
                                  oninput="updateCharCount(this, 'bioCount', 500); syncHeroBio()">{{ old('bio', auth()->user()->bio) }}</textarea>
                        <div class="char-counter" id="bioCount">
                            {{ strlen(old('bio', auth()->user()->bio ?? '')) }} / 500
                        </div>
                        <div style="font-size:11px; color:var(--text-3); margin-top:4px;">A good bio gets you 2× more swap requests.</div>
                        @error('bio')<div class="field-error">{{ $message }}</div>@enderror
                    </div>

                    <div style="display:flex; justify-content:flex-end; gap:10px;">
                        <button type="button" class="btn-ghost" onclick="resetPersonalForm()">Reset</button>
                        <button type="submit" name="section" value="personal" class="btn-primary" id="personalSaveBtn">
                            <span id="personalBtnText">Save Info</span>
                            <span id="personalBtnIcon">→</span>
                        </button>
                    </div>
                </form>
            </div>


            {{-- ── Right Column ── --}}
            <div style="display:flex; flex-direction:column; gap:18px;">

                {{-- Change Password --}}
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">
                            <div class="panel-title-icon violet">🔑</div>
                            Change Password
                        </div>
                    </div>

                    <form method="POST" action="{{ route('user.password.update') }}" id="passwordForm" novalidate>
                        @csrf

                        <div class="form-group">
                            <label class="form-label">Current Password <span style="color:#fb7185;">*</span></label>
                            <div class="input-wrap">
                                <input type="password" name="current_password" id="cur_pwd"
                                       class="form-input {{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                                       placeholder="Enter current password" autocomplete="current-password">
                                <span class="input-icon" onclick="togglePwd('cur_pwd', this)">👁</span>
                            </div>
                            @error('current_password')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">New Password <span style="color:#fb7185;">*</span></label>
                            <div class="input-wrap">
                                <input type="password" name="new_password" id="new_pwd"
                                       class="form-input {{ $errors->has('new_password') ? 'is-invalid' : '' }}"
                                       placeholder="Min 8 characters"
                                       oninput="checkStrength(this.value)"
                                       autocomplete="new-password">
                                <span class="input-icon" onclick="togglePwd('new_pwd', this)">👁</span>
                            </div>
                            <div class="pwd-strength-bar">
                                <div class="pwd-strength-fill" id="strengthFill"></div>
                            </div>
                            <div class="pwd-hint" id="strengthLabel">Enter a new password</div>
                            @error('new_password')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Confirm New Password <span style="color:#fb7185;">*</span></label>
                            <div class="input-wrap">
                                <input type="password" name="new_password_confirmation" id="conf_pwd"
                                       class="form-input"
                                       placeholder="Repeat new password"
                                       oninput="checkMatch()"
                                       autocomplete="new-password">
                                <span class="input-icon" onclick="togglePwd('conf_pwd', this)">👁</span>
                            </div>
                            <div class="pwd-hint" id="matchLabel"></div>
                        </div>

                        <div style="display:flex; justify-content:flex-end; gap:10px;">
                            <button type="button" class="btn-ghost" onclick="resetPasswordForm()">Clear</button>
                            <button type="submit" name="section" value="password" class="btn-primary" id="pwdSaveBtn">
                                Update Password →
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Account Info --}}
                
<div class="panel" style="padding:18px 22px;">
    <div style="font-size:13px; font-weight:600; color:var(--text-1); margin-bottom:14px;">
        ⚙ Account Info
    </div>

    <div style="display:flex; flex-direction:column; gap:10px;">

        {{-- Status --}}
        <div style="display:flex; justify-content:space-between; font-size:13px;">
            <span style="color:var(--text-3);">Status</span>

            <span style="color:var(--emerald); font-weight:600;">
                ● Active
            </span>
        </div>

        {{-- Email Verification --}}
        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; font-size:13px; border-top:1px solid var(--border); padding-top:10px;">

            <span style="color:var(--text-3);">
                Email Verification
            </span>

            @if(auth()->user()->email_verified_at)

                <span style="color:var(--emerald); font-weight:600;">
                    ✓ Verified
                </span>

            @else

                <div style="display:flex; align-items:center; gap:10px;">

                    <span style="color:var(--amber); font-weight:600;">
                        ⚠ Unverified
                    </span>

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf

                        <button type="submit"
                            style="
                                background: linear-gradient(135deg, #6366f1, #8b5cf6);
                                border: none;
                                color: white;
                                padding: 6px 12px;
                                border-radius: 8px;
                                cursor: pointer;
                                font-size: 12px;
                                font-weight: 600;
                            ">
                            Verify Email
                        </button>
                    </form>

                </div>

            @endif

        </div>

        {{-- Member Since --}}
        <div style="display:flex; justify-content:space-between; font-size:13px; border-top:1px solid var(--border); padding-top:10px;">

            <span style="color:var(--text-3);">
                Member Since
            </span>

            <span style="color:var(--text-2);">
                {{ auth()->user()->created_at ? auth()->user()->created_at->format('d M Y') : '—' }}
            </span>

        </div>

        {{-- Last Updated --}}
        <div style="display:flex; justify-content:space-between; font-size:13px; border-top:1px solid var(--border); padding-top:10px;">

            <span style="color:var(--text-3);">
                Last Updated
            </span>

            <span style="color:var(--text-2);" id="lastUpdated">
                {{ auth()->user()->updated_at ? auth()->user()->updated_at->diffForHumans() : '—' }}
            </span>

        </div>

        {{-- Profile Completion --}}
        <div style="display:flex; justify-content:space-between; font-size:13px; border-top:1px solid var(--border); padding-top:10px;">

            <span style="color:var(--text-3);">
                Profile Completion
            </span>

            <span style="color:var(--indigo); font-weight:600;" id="completionPctSmall">
                {{ $completionPct }}%
            </span>

        </div>

    </div>
</div>

        {{-- Danger Zone --}}
        <div class="danger-zone">
            <div class="danger-title">⚠ Danger Zone</div>
            <div class="danger-desc">These actions are irreversible. Please proceed with caution.</div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="button" class="btn-danger" onclick="openDeleteModal()">
                    🗑 Delete Account
                </button>
                <button type="button" class="btn-ghost" onclick="openExportModal()">
                    📦 Export My Data
                </button>
            </div>
        </div>

        {{-- Hidden delete form --}}
        <form id="deleteAccountForm" method="POST" action="{{ route('user.profile.delete') }}" style="display:none;">
            @csrf
            @method('DELETE')
        </form>

    </main>
</div>


{{-- ══════════ DELETE CONFIRM MODAL — Step 1: warn about 15-day schedule ══════════ --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon">🗑️</div>
        <div class="modal-title">Delete Account</div>
        <div class="modal-desc">
            Your account will be <strong style="color:#fb7185;">scheduled for permanent deletion in 15 days</strong>.<br><br>
            During this period you can log in and choose to recover your account.
            After 15 days, everything — your skills, swap history, and profile — will be
            <strong>permanently erased</strong> and cannot be recovered.<br><br>
            Type <strong style="color:#fb7185;">DELETE</strong> to confirm.
        </div>
        <div class="modal-confirm-input">
            <input type="text" id="deleteConfirmInput" class="form-input"
                   placeholder="Type DELETE to confirm"
                   oninput="validateDeleteInput(this.value)">
        </div>
        <div class="modal-actions">
            <button class="btn-ghost" onclick="closeDeleteModal()">Cancel</button>
            <button class="btn-danger" id="confirmDeleteBtn" disabled onclick="submitDelete()">
                Schedule Deletion →
            </button>
        </div>
    </div>
</div>

{{-- ══════════ EXPORT MODAL ══════════ --}}
<div class="modal-overlay export-modal" id="exportModal">
    <div class="modal-box">
        <div class="modal-icon">📦</div>
        <div class="modal-title" style="color:var(--text-1);">Export My Data</div>
        <div class="modal-desc">Choose what you'd like to export. Your file will download instantly.</div>

        <a class="export-option" href="{{ route('user.profile.export', ['type' => 'profile']) }}"
           onclick="showToast('Downloading profile data…', 'success'); setTimeout(closeExportModal, 800);"
           style="text-decoration:none;">
            <div class="export-option-icon">👤</div>
            <div>
                <div class="export-option-title">Profile &amp; Account Info</div>
                <div class="export-option-desc">Your name, email, bio, phone — exported as JSON</div>
            </div>
        </a>
        <a class="export-option" href="{{ route('user.profile.export', ['type' => 'skills']) }}"
           onclick="showToast('Downloading skills…', 'success'); setTimeout(closeExportModal, 800);"
           style="text-decoration:none;">
            <div class="export-option-icon">◈</div>
            <div>
                <div class="export-option-title">My Skills</div>
                <div class="export-option-desc">All skills you've added — exported as CSV</div>
            </div>
        </a>
        <a class="export-option" href="{{ route('user.profile.export', ['type' => 'requests']) }}"
           onclick="showToast('Downloading swap requests…', 'success'); setTimeout(closeExportModal, 800);"
           style="text-decoration:none;">
            <div class="export-option-icon">⇌</div>
            <div>
                <div class="export-option-title">Swap Requests History</div>
                <div class="export-option-desc">All sent &amp; received requests — exported as CSV</div>
            </div>
        </a>

        <div style="display:flex; justify-content:flex-end; margin-top:6px;">
            <button class="btn-ghost" onclick="closeExportModal()">Close</button>
        </div>
    </div>
</div>

{{-- Toast container --}}
<div class="toast-container" id="toastContainer"></div>


<script>
/* ── Live hero sync ── */
function syncHero() {
    const name = document.getElementById('nameInput').value.trim();
    if (name) {
        document.getElementById('heroName').textContent = name;
        document.getElementById('sidebarName').textContent = name;
        const initials = name.split(' ').map(w => w[0]).join('').substring(0,2).toUpperCase();
        document.getElementById('heroAvatar').textContent = initials;
        document.getElementById('sidebarAvatar').textContent = initials;
    }
}
function syncHeroBio() {
    const bio = document.getElementById('bioInput').value.trim();
    document.getElementById('heroBio').textContent = bio || 'No bio added yet. Tell others about yourself and the skills you love to share!';
}

/* ── Char counter ── */
function updateCharCount(el, counterId, max) {
    const len = el.value.length;
    const counter = document.getElementById(counterId);
    counter.textContent = len + ' / ' + max;
    counter.className = 'char-counter' + (len > max * 0.9 ? ' near' : '') + (len >= max ? ' over' : '');
}

/* ── Password toggle ── */
function togglePwd(id, icon) {
    const el = document.getElementById(id);
    if (el.type === 'password') { el.type = 'text'; icon.textContent = '🙈'; }
    else { el.type = 'password'; icon.textContent = '👁'; }
}

/* ── Password strength ── */
function checkStrength(val) {
    const fill  = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');
    let score = 0;
    if (val.length >= 8)            score++;
    if (/[A-Z]/.test(val))          score++;
    if (/[0-9]/.test(val))          score++;
    if (/[^A-Za-z0-9]/.test(val))   score++;

    const levels = [
        { w: '0%',   bg: 'transparent',  text: 'Enter a new password' },
        { w: '25%',  bg: '#ef4444',       text: 'Weak — too short' },
        { w: '50%',  bg: '#f59e0b',       text: 'Fair — add numbers or symbols' },
        { w: '75%',  bg: '#6366f1',       text: 'Good password' },
        { w: '100%', bg: '#10b981',       text: 'Strong password ✓' },
    ];
    const l = levels[score];
    fill.style.width      = l.w;
    fill.style.background = l.bg;
    label.textContent     = l.text;
    label.style.color     = l.bg === 'transparent' ? 'var(--text-3)' : l.bg;
    checkMatch();
}

/* ── Password match ── */
function checkMatch() {
    const np = document.getElementById('new_pwd').value;
    const cp = document.getElementById('conf_pwd').value;
    const el = document.getElementById('matchLabel');
    if (!cp) { el.textContent = ''; return; }
    if (np === cp) { el.textContent = '✓ Passwords match'; el.style.color = 'var(--emerald)'; }
    else           { el.textContent = '✕ Passwords do not match'; el.style.color = '#fb7185'; }
}

/* ── Form validation ── */
document.getElementById('personalForm').addEventListener('submit', function(e) {
    const name  = document.getElementById('nameInput').value.trim();
    const email = document.getElementById('emailInput').value.trim();
    if (!name) { e.preventDefault(); showToast('Name is required.', 'error'); return; }
    if (!email || !email.includes('@')) { e.preventDefault(); showToast('A valid email is required.', 'error'); return; }
    const btn = document.getElementById('personalSaveBtn');
    btn.classList.add('loading');
    document.getElementById('personalBtnText').textContent = 'Saving…';
    document.getElementById('personalBtnIcon').textContent = '⏳';
});

document.getElementById('passwordForm').addEventListener('submit', function(e) {
    const cur  = document.getElementById('cur_pwd').value;
    const np   = document.getElementById('new_pwd').value;
    const conf = document.getElementById('conf_pwd').value;
    if (!cur)  { e.preventDefault(); showToast('Enter your current password.', 'error'); return; }
    if (np.length < 8) { e.preventDefault(); showToast('New password must be at least 8 characters.', 'error'); return; }
    if (np !== conf) { e.preventDefault(); showToast('Passwords do not match.', 'error'); return; }
    const btn = document.getElementById('pwdSaveBtn');
    btn.textContent = 'Updating… ⏳';
    btn.classList.add('loading');
});

/* ── Reset helpers ── */
function resetPersonalForm() {
    document.getElementById('personalForm').reset();
    syncHero(); syncHeroBio();
    updateCharCount(document.getElementById('bioInput'), 'bioCount', 500);
    showToast('Form reset to last saved values.', 'info');
}
function resetPasswordForm() {
    document.getElementById('passwordForm').reset();
    document.getElementById('strengthFill').style.width = '0%';
    document.getElementById('strengthLabel').textContent = 'Enter a new password';
    document.getElementById('matchLabel').textContent = '';
}

/* ── Delete Modal ── */
function openDeleteModal() {
    document.getElementById('deleteModal').classList.add('open');
    setTimeout(() => document.getElementById('deleteConfirmInput').focus(), 200);
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
    document.getElementById('deleteConfirmInput').value = '';
    document.getElementById('confirmDeleteBtn').disabled = true;
}
function validateDeleteInput(val) {
    document.getElementById('confirmDeleteBtn').disabled = (val.trim() !== 'DELETE');
}
function submitDelete() {
    document.getElementById('deleteAccountForm').submit();
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

/* ── Export Modal ── */
function openExportModal()  { document.getElementById('exportModal').classList.add('open'); }
function closeExportModal() { document.getElementById('exportModal').classList.remove('open'); }
document.getElementById('exportModal').addEventListener('click', function(e) {
    if (e.target === this) closeExportModal();
});

/* ── Toast ── */
function showToast(message, type = 'success', duration = 3500) {
    const container = document.getElementById('toastContainer');
    const icons = { success: '✓', error: '⚠', info: 'ℹ' };
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span>${icons[type] || '✓'}</span><span>${message}</span><span class="toast-close" onclick="this.parentElement.remove()">✕</span>`;
    container.appendChild(toast);
    setTimeout(() => {
        toast.style.transition = 'opacity .4s, transform .4s';
        toast.style.opacity    = '0';
        toast.style.transform  = 'translateX(60px)';
        setTimeout(() => toast.remove(), 400);
    }, duration);
}

/* ── Auto-dismiss server alert ── */
const serverAlert = document.getElementById('serverAlert');
if (serverAlert) {
    setTimeout(() => {
        serverAlert.style.transition = 'opacity .5s';
        serverAlert.style.opacity = '0';
        setTimeout(() => serverAlert.remove(), 500);
    }, 4000);
}

/* ── Show success toast if session has success ── */
@if(session('success'))
    window.addEventListener('DOMContentLoaded', () => showToast("{{ session('success') }}", 'success'));
@endif
@if(session('error'))
    window.addEventListener('DOMContentLoaded', () => showToast("{{ session('error') }}", 'error'));
@endif
@if (session('status') == 'verification-link-sent')
    <div class="alert-success">
        ✓ Verification email sent successfully! Please check your inbox.
    </div>
@endif
/* ── Keyboard shortcuts ── */
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') { closeDeleteModal(); closeExportModal(); }
});

/* ── Init char counter on load ── */
document.addEventListener('DOMContentLoaded', function() {
    const bio = document.getElementById('bioInput');
    if (bio) updateCharCount(bio, 'bioCount', 500);
});
</script>

@endsection