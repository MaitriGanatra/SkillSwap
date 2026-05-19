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

.main {
    flex: 1; padding: 32px 36px; overflow-x: hidden;
    background:
        radial-gradient(ellipse 60% 40% at 90% 0%, rgba(99,102,241,.12), transparent),
        radial-gradient(ellipse 40% 50% at 0% 100%, rgba(139,92,246,.08), transparent),
        var(--surface-0);
}
.topbar { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 28px; }
.topbar-title { font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 800; letter-spacing: -.5px; }
.topbar-title span { background: linear-gradient(135deg, #818cf8, #c084fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.topbar-sub { font-size: 13px; color: var(--text-3); margin-top: 4px; }

.stats-bar { display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap; }
.stat-pill {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600;
    background: var(--surface-1); border: 1px solid var(--border); color: var(--text-2);
}
.stat-pill span { color: #818cf8; }

.filter-bar { display: flex; gap: 12px; margin-bottom: 28px; flex-wrap: wrap; }
.search-wrap { flex: 1; min-width: 220px; position: relative; }
.search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-size: 15px; color: var(--text-3); pointer-events: none; }
.search-input {
    width: 100%; padding: 11px 14px 11px 40px;
    background: var(--surface-1); border: 1px solid var(--border);
    border-radius: 10px; color: var(--text-1); font-size: 14px;
    font-family: 'DM Sans', sans-serif; outline: none; transition: border-color .2s;
}
.search-input:focus { border-color: rgba(99,102,241,.5); box-shadow: 0 0 0 3px rgba(99,102,241,.1); }
.search-input::placeholder { color: var(--text-3); }
.filter-select {
    padding: 11px 16px;
    background: var(--surface-1); border: 1px solid var(--border);
    border-radius: 10px; color: var(--text-1); font-size: 14px;
    font-family: 'DM Sans', sans-serif; outline: none; cursor: pointer; min-width: 160px;
}
.filter-select option { background: var(--surface-2); }

.skills-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 18px; }

.skill-card {
    background: var(--surface-1); border: 1px solid var(--border);
    border-radius: var(--radius); padding: 22px;
    transition: transform .25s, border-color .25s, box-shadow .25s;
    position: relative; overflow: hidden;
    display: flex; flex-direction: column; gap: 12px;
}
.skill-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, var(--indigo), var(--violet));
    opacity: 0; transition: opacity .25s;
}
.skill-card:hover { transform: translateY(-4px); border-color: rgba(99,102,241,.3); box-shadow: 0 12px 40px rgba(0,0,0,.3); }
.skill-card:hover::before { opacity: 1; }

.skill-card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
.skill-name { font-family: 'Syne', sans-serif; font-size: 17px; font-weight: 800; color: var(--text-1); line-height: 1.3; }
.category-badge {
    display: inline-flex; align-items: center;
    padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; white-space: nowrap;
    background: rgba(99,102,241,.12); border: 1px solid rgba(99,102,241,.2); color: #a5b4fc;
}
.skill-owner { display: flex; align-items: center; gap: 8px; }
.owner-avatar {
    width: 28px; height: 28px; border-radius: 50%;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700; flex-shrink: 0;
}
.owner-name { font-size: 13px; color: var(--text-2); font-weight: 500; }
.skill-meta { display: flex; gap: 10px; }
.meta-chip { font-size: 11px; color: var(--text-3); display: flex; align-items: center; gap: 4px; }

.btn-request {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700;
    cursor: pointer; border: none; width: 100%; margin-top: auto;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    color: #fff; box-shadow: 0 4px 15px rgba(99,102,241,.3);
    transition: all .2s; font-family: 'DM Sans', sans-serif;
}
.btn-request:hover:not(:disabled) { box-shadow: 0 6px 22px rgba(99,102,241,.5); transform: translateY(-1px); }
.btn-request:disabled {
    background: rgba(16,185,129,.12); border: 1px solid rgba(16,185,129,.25);
    color: var(--emerald); box-shadow: none; cursor: default; transform: none;
}
.btn-request.loading { opacity: .7; pointer-events: none; }

.empty-state { grid-column: 1 / -1; text-align: center; padding: 80px 20px; }
.empty-icon { font-size: 64px; margin-bottom: 16px; }
.empty-title { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 800; margin-bottom: 8px; color: var(--text-1); }
.empty-desc { font-size: 14px; color: var(--text-3); }

.no-results { display: none; grid-column: 1 / -1; text-align: center; padding: 60px 20px; color: var(--text-3); font-size: 14px; }

.toast-container { position: fixed; bottom: 28px; right: 28px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; }
.toast {
    display: flex; align-items: center; gap: 10px;
    padding: 14px 20px; border-radius: 12px; font-size: 13px; font-weight: 500;
    box-shadow: 0 8px 32px rgba(0,0,0,.4); min-width: 260px;
    animation: toastIn .35s cubic-bezier(.34,1.56,.64,1);
}
.toast.success { background: rgba(16,185,129,.15); border: 1px solid rgba(16,185,129,.3); color: var(--emerald); }
.toast.error   { background: rgba(244,63,94,.12);  border: 1px solid rgba(244,63,94,.25);  color: #fb7185; }
.toast.info    { background: rgba(99,102,241,.15);  border: 1px solid rgba(99,102,241,.3);  color: #a5b4fc; }
@keyframes toastIn { from{opacity:0;transform:translateX(60px);} to{opacity:1;transform:translateX(0);} }
.toast-close { margin-left: auto; cursor: pointer; opacity: .6; font-size: 16px; }
.toast-close:hover { opacity: 1; }

@media (max-width: 768px) {
    .sidebar { display: none; }
    .main { padding: 20px 16px; }
    .skills-grid { grid-template-columns: 1fr; }
}
</style>


<div class="layout">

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
            <a href="{{ route('user.dashboard') }}" class="nav-item"><span class="nav-icon">⊞</span> Dashboard</a>
            <a href="{{ route('user.skills') }}" class="nav-item">
                <span class="nav-icon">◈</span> My Skills
                <span class="nav-badge">{{ auth()->user()->skills()->count() }}</span>
            </a>
            <a href="{{ route('user.requests') }}" class="nav-item"><span class="nav-icon">⇌</span> Requests</a>
        <a href="{{ route('user.messages') }}" class="nav-item">
            <span class="nav-icon">✉</span> Messages
        </a>
            <a href="{{ route('user.profile') }}" class="nav-item"><span class="nav-icon">◎</span> Profile</a>
        </nav>

        <div class="nav-section-label" style="margin-top:20px;">Discover</div>
        <nav>
            <a href="{{ route('user.browse') }}" class="nav-item active"><span class="nav-icon">⊕</span> Browse Skills</a>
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


    <main class="main">

        <div class="topbar">
            <div>
                <h1 class="topbar-title">Browse <span>Skills</span></h1>
                <p class="topbar-sub">Discover skills from the community and send a swap request</p>
            </div>
        </div>

        <div class="stats-bar">
            <div class="stat-pill">⊕ <span>{{ $skills->count() }}</span> skills available</div>
            <div class="stat-pill">📂 <span>{{ $categories->count() }}</span> categories</div>
            <div class="stat-pill">✓ <span>{{ $skills->where('already_requested', true)->count() }}</span> already requested</div>
        </div>

        <div class="filter-bar">
            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" class="search-input"
                       placeholder="Search by skill name or owner…"
                       oninput="filterCards()">
            </div>

            <select id="categoryFilter" class="filter-select" onchange="filterCards()">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ strtolower($cat) }}">{{ $cat }}</option>
                @endforeach
            </select>

            <select id="statusFilter" class="filter-select" onchange="filterCards()">
                <option value="">All Status</option>
                <option value="available">Available</option>
                <option value="requested">Already Requested</option>
            </select>
        </div>

        <div class="skills-grid" id="skillsGrid">

            @forelse($skills as $skill)
            <div class="skill-card"
                 data-name="{{ strtolower($skill->name) }}"
                 data-owner="{{ strtolower(optional($skill->user)->name ?? '') }}"
                 data-category="{{ strtolower($skill->category ?? '') }}"
                 data-requested="{{ $skill->already_requested ? 'requested' : 'available' }}">

                <div class="skill-card-header">
                    <div class="skill-name">{{ $skill->name }}</div>
                    @if($skill->category)
                        <div class="category-badge">{{ $skill->category }}</div>
                    @endif
                </div>

                <div class="skill-owner">
                    <div class="owner-avatar">{{ strtoupper(substr(optional($skill->user)->name ?? 'U', 0, 2)) }}</div>
                    <div>
                        <div class="owner-name">{{ optional($skill->user)->name ?? 'Unknown User' }}</div>
                        <div style="font-size:11px; color:var(--text-3);">Skill owner</div>
                    </div>
                </div>

                <div class="skill-meta">
                    <div class="meta-chip">🗓 {{ $skill->created_at->diffForHumans() }}</div>
                    @if($skill->category)
                        <div class="meta-chip">📂 {{ $skill->category }}</div>
                    @endif
                </div>

                <button
                    class="btn-request"
                    id="btn-{{ $skill->id }}"
                    onclick="sendRequest({{ $skill->id }}, this)"
                    {{ $skill->already_requested ? 'disabled' : '' }}>
                    {{ $skill->already_requested ? '✓ Already Requested' : '⇌ Request Skill Swap' }}
                </button>

            </div>
            @empty
            <div class="empty-state">
                <div class="empty-icon">🔍</div>
                <div class="empty-title">No Skills Yet</div>
                <div class="empty-desc">No other users have added skills yet. Check back soon!</div>
            </div>
            @endforelse

            <div class="no-results" id="noResults">
                <div style="font-size:48px; margin-bottom:12px;">😕</div>
                <div style="font-size:16px; font-weight:700; color:var(--text-2); margin-bottom:6px;">No skills match your search</div>
                <div>Try a different keyword or category</div>
            </div>

        </div>

    </main>
</div>

<div class="toast-container" id="toastContainer"></div>

<script>
function filterCards() {
    const search   = document.getElementById('searchInput').value.toLowerCase().trim();
    const category = document.getElementById('categoryFilter').value.toLowerCase();
    const status   = document.getElementById('statusFilter').value;
    const cards    = document.querySelectorAll('.skill-card');
    let visible    = 0;

    cards.forEach(card => {
        const matchSearch   = !search   || card.dataset.name.includes(search) || card.dataset.owner.includes(search);
        const matchCategory = !category || card.dataset.category === category;
        const matchStatus   = !status   || card.dataset.requested === status;
        const show = matchSearch && matchCategory && matchStatus;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
}

function sendRequest(skillId, btn) {
    btn.classList.add('loading');
    btn.innerHTML = '⏳ Sending…';

    fetch(`/user/request/send/${skillId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        }
    })
    .then(res => res.json())
    .then(data => {
        btn.classList.remove('loading');
        if (data.success) {
            btn.innerHTML = '✓ Already Requested';
            btn.disabled  = true;
            btn.closest('.skill-card').dataset.requested = 'requested';
            showToast('Swap request sent successfully!', 'success');
        } else {
            btn.innerHTML = '⇌ Request Skill Swap';
            showToast(data.message || 'Something went wrong.', 'error');
        }
    })
    .catch(() => {
        btn.classList.remove('loading');
        btn.innerHTML = '⇌ Request Skill Swap';
        showToast('Network error. Please try again.', 'error');
    });
}

function showToast(message, type = 'success', duration = 3500) {
    const icons   = { success: '✓', error: '⚠', info: 'ℹ' };
    const toast   = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span>${icons[type]}</span><span>${message}</span><span class="toast-close" onclick="this.parentElement.remove()">✕</span>`;
    document.getElementById('toastContainer').appendChild(toast);
    setTimeout(() => {
        toast.style.transition = 'opacity .4s, transform .4s';
        toast.style.opacity    = '0';
        toast.style.transform  = 'translateX(60px)';
        setTimeout(() => toast.remove(), 400);
    }, duration);
}
</script>

@endsection