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

/* LAYOUT */
.layout { display: flex; min-height: 100vh; }

/* SIDEBAR */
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
.nav-badge.urgent { background: rgba(244,63,94,.2); color: #fb7185; }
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

/* MAIN */
.main {
    flex: 1;
    padding: 32px 36px;
    overflow-x: hidden;
    background:
        radial-gradient(ellipse 60% 40% at 90% 0%, rgba(99,102,241,.12), transparent),
        radial-gradient(ellipse 40% 50% at 0% 100%, rgba(139,92,246,.08), transparent),
        var(--surface-0);
}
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

.divider { border: none; border-top: 1px solid var(--border); margin: 18px 0; }

::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--surface-3); border-radius: 4px; }

/* MESSAGE CENTER */
.msg-grid {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 18px;
    height: calc(100vh - 170px);
    min-height: 500px;
}

/* Conversation list */
.conv-list {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
.conv-list-header {
    padding: 16px 18px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}
.conv-list-title { font-size: 14px; font-weight: 600; color: var(--text-1); }
.conv-list-count {
    font-size: 10px;
    background: rgba(99,102,241,.2);
    color: #818cf8;
    padding: 2px 8px;
    border-radius: 20px;
    font-weight: 600;
}
.conv-search-wrap {
    padding: 12px 14px;
    border-bottom: 1px solid var(--border);
    flex-shrink: 0;
    position: relative;
}
.conv-search-icon {
    position: absolute;
    left: 26px; top: 50%;
    transform: translateY(-50%);
    font-size: 12px;
    color: var(--text-3);
    pointer-events: none;
}
.conv-search-input {
    width: 100%;
    padding: 8px 10px 8px 30px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 8px;
    color: var(--text-1);
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: border-color .2s;
}
.conv-search-input:focus { border-color: rgba(99,102,241,.4); }
.conv-search-input::placeholder { color: var(--text-3); }
.conv-items { overflow-y: auto; flex: 1; }
.conv-item {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 13px 16px;
    border-bottom: 1px solid var(--border);
    cursor: pointer;
    transition: background .2s;
    text-decoration: none;
}
.conv-item:hover { background: rgba(99,102,241,.07); }
.conv-item.active {
    background: linear-gradient(90deg, rgba(99,102,241,.15), rgba(139,92,246,.08));
    border-left: 3px solid var(--indigo);
}
.conv-item.has-unread { background: rgba(99,102,241,.05); }
.conv-avatar {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 700;
    color: #fff; flex-shrink: 0;
}
.conv-info { flex: 1; min-width: 0; }
.conv-name {
    font-size: 13px; font-weight: 600; color: var(--text-1);
    margin-bottom: 3px;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.conv-preview {
    font-size: 12px; color: var(--text-3);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.conv-item.has-unread .conv-preview { color: var(--text-2); font-weight: 500; }
.conv-skill-tag {
    display: inline-block;
    font-size: 10px; padding: 2px 7px; border-radius: 6px;
    background: rgba(99,102,241,.12); color: #a5b4fc;
    margin-top: 4px;
    max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}
.conv-meta {
    display: flex; flex-direction: column; align-items: flex-end; gap: 5px; flex-shrink: 0;
}
.conv-time { font-size: 10px; color: var(--text-3); }
.conv-unread-badge {
    width: 18px; height: 18px; border-radius: 50%;
    background: var(--indigo); color: #fff;
    font-size: 10px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
}
.conv-empty {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    height: 100%; padding: 32px 20px; text-align: center; gap: 10px;
}
.conv-empty-icon { font-size: 36px; opacity: .3; }
.conv-empty-title { font-size: 14px; font-weight: 600; color: var(--text-2); }
.conv-empty-sub { font-size: 12px; color: var(--text-3); line-height: 1.6; }

/* Chat panel */
.chat-panel {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    display: flex; flex-direction: column;
    overflow: hidden;
}
.chat-placeholder {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    gap: 14px; padding: 40px;
    background: radial-gradient(ellipse 50% 50% at 50% 50%, rgba(99,102,241,.06), transparent);
}
.chat-placeholder-icon { font-size: 48px; opacity: .2; }
.chat-placeholder-title {
    font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 700; color: var(--text-2);
}
.chat-placeholder-sub {
    font-size: 13px; color: var(--text-3); text-align: center; max-width: 260px; line-height: 1.6;
}
.chat-header {
    padding: 14px 20px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 12px;
    background: var(--surface-2); flex-shrink: 0;
}
.chat-header-avatar {
    width: 38px; height: 38px; border-radius: 50%;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 700; color: #fff; flex-shrink: 0;
}
.chat-header-name { font-size: 14px; font-weight: 700; color: var(--text-1); }
.chat-header-skill { font-size: 11px; color: var(--text-3); margin-top: 2px; }
.chat-status {
    margin-left: auto; display: flex; align-items: center; gap: 6px;
    font-size: 11px; color: var(--emerald); font-weight: 500;
}
.status-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--emerald); }
.chat-messages {
    flex: 1; overflow-y: auto; padding: 20px;
    display: flex; flex-direction: column; gap: 14px;
    scroll-behavior: smooth;
}
.day-divider {
    display: flex; align-items: center; gap: 10px; margin: 4px 0;
}
.day-line { flex: 1; border: none; border-top: 1px solid var(--border); }
.day-label { font-size: 11px; color: var(--text-3); white-space: nowrap; }
.msg-row { display: flex; align-items: flex-end; gap: 8px; }
.msg-row.mine { flex-direction: row-reverse; }
.msg-avatar-sm {
    width: 26px; height: 26px; border-radius: 50%;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    display: flex; align-items: center; justify-content: center;
    font-size: 9px; font-weight: 700; color: #fff;
    flex-shrink: 0; align-self: flex-end;
}
.msg-avatar-sm.theirs { background: linear-gradient(135deg, #0e7490, var(--emerald)); }
.msg-block { display: flex; flex-direction: column; max-width: 70%; }
.msg-row.mine .msg-block { align-items: flex-end; }
.bubble {
    padding: 10px 14px; border-radius: 14px;
    font-size: 13px; line-height: 1.55; word-break: break-word;
}
.bubble.mine {
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    color: #fff; border-radius: 14px 14px 4px 14px;
    box-shadow: 0 3px 12px rgba(99,102,241,.3);
}
.bubble.theirs {
    background: var(--surface-2); color: var(--text-1);
    border: 1px solid var(--border); border-radius: 14px 14px 14px 4px;
}
.msg-time { font-size: 10px; color: var(--text-3); margin-top: 3px; padding: 0 2px; }
.chat-input-area {
    padding: 14px 20px; border-top: 1px solid var(--border);
    background: var(--surface-2); flex-shrink: 0;
}
.chat-form { display: flex; gap: 10px; align-items: flex-end; }
.chat-textarea {
    flex: 1; padding: 10px 14px;
    background: var(--surface-1); border: 1px solid var(--border);
    border-radius: 10px; color: var(--text-1); font-size: 13px;
    font-family: 'DM Sans', sans-serif; outline: none;
    resize: none; min-height: 42px; max-height: 110px;
    line-height: 1.5; transition: border-color .2s;
}
.chat-textarea:focus { border-color: rgba(99,102,241,.45); }
.chat-textarea::placeholder { color: var(--text-3); }
.send-btn {
    width: 42px; height: 42px; border-radius: 10px;
    background: linear-gradient(135deg, var(--indigo), var(--violet));
    border: none; color: #fff; font-size: 16px; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all .2s; flex-shrink: 0;
    box-shadow: 0 3px 10px rgba(99,102,241,.35);
}
.send-btn:hover { transform: scale(1.05); box-shadow: 0 5px 16px rgba(99,102,241,.45); }
.send-btn:active { transform: scale(.97); }

.empty { text-align: center; padding: 24px 0; color: var(--text-3); font-size: 13px; }
.empty-icon { font-size: 28px; margin-bottom: 6px; }
</style>


<div class="layout">

    {{-- SIDEBAR --}}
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
            <a href="{{ route('user.messages') }}" class="nav-item active">
                <span class="nav-icon">✉</span> Messages
                @if($totalUnread > 0)
                    <span class="nav-badge urgent">{{ $totalUnread }}</span>
                @endif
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
            <a href="{{ route('user.top-swappers') }}" class="nav-item">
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


    {{-- MAIN --}}
    <main class="main">

        <div class="topbar">
            <div>
                <h1 class="topbar-title">Message <span>Center</span></h1>
                <div class="topbar-sub">Chat with users you've swapped skills with</div>
            </div>
        </div>

        <div class="msg-grid">

            {{-- Conversation List --}}
            <div class="conv-list">
                <div class="conv-list-header">
                    <span class="conv-list-title">💬 Conversations</span>
                    <span class="conv-list-count">
                        {{ isset($conversations) ? $conversations->count() : (isset($allConversations) ? $allConversations->count() : 0) }}
                    </span>
                </div>

                <div class="conv-search-wrap">
                    <span class="conv-search-icon">🔍</span>
                    <input type="text" id="convSearch" class="conv-search-input" placeholder="Search…">
                </div>

                <div class="conv-items" id="convItems">
                    @php
                        $convList = isset($conversations) ? $conversations : (isset($allConversations) ? $allConversations : collect());
                        $activeId = isset($conversation) ? $conversation->id : null;
                    @endphp

                    @forelse($convList as $conv)
                        @php
                            $other     = $conv->otherUser(auth()->id());
                            $latest    = $conv->latestMessage;
                            $unread    = $conv->unreadCountFor(auth()->id());
                            $skillName = optional(optional($conv->skillRequest)->skill)->name ?? 'Skill Swap';
                        @endphp
                        <a href="{{ route('user.messages.show', $conv->id) }}"
                           class="conv-item {{ $activeId == $conv->id ? 'active' : '' }} {{ $unread > 0 ? 'has-unread' : '' }}"
                           data-name="{{ strtolower($other->name) }}">
                            <div class="conv-avatar">{{ strtoupper(substr($other->name, 0, 1)) }}</div>
                            <div class="conv-info">
                                <div class="conv-name">{{ $other->name }}</div>
                                <div class="conv-preview">
                                    @if($latest)
                                        @if($latest->sender_id === auth()->id()) You: @endif
                                        {{ \Illuminate\Support\Str::limit($latest->body, 38) }}
                                    @else
                                        <em>No messages yet</em>
                                    @endif
                                </div>
                                <div class="conv-skill-tag">{{ $skillName }}</div>
                            </div>
                            <div class="conv-meta">
                                <span class="conv-time">
                                    @if($latest) {{ $latest->created_at->diffForHumans(null, true) }}
                                    @else — @endif
                                </span>
                                @if($unread > 0)
                                    <span class="conv-unread-badge">{{ $unread }}</span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="conv-empty">
                            <div class="conv-empty-icon">💬</div>
                            <div class="conv-empty-title">No chats yet</div>
                            <div class="conv-empty-sub">Conversations appear automatically once a skill swap is accepted.</div>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Chat Panel --}}
            <div class="chat-panel">

                @if(isset($conversation))
                    @php
                        $partner   = $conversation->otherUser(auth()->id());
                        $skillName = optional(optional($conversation->skillRequest)->skill)->name ?? 'Skill Swap';
                    @endphp

                    <div class="chat-header">
                        <div class="chat-header-avatar">{{ strtoupper(substr($partner->name, 0, 1)) }}</div>
                        <div>
                            <div class="chat-header-name">{{ $partner->name }}</div>
                            <div class="chat-header-skill">🔁 {{ $skillName }}</div>
                        </div>
                        <div class="chat-status">
                            <span class="status-dot"></span> Swap Active
                        </div>
                    </div>

                    <div class="chat-messages" id="chatMessages">
                        @php
                            $grouped  = $conversation->messages->groupBy(fn($m) => $m->created_at->format('Y-m-d'));
                            $todayKey = now()->format('Y-m-d');
                            $yestKey  = now()->subDay()->format('Y-m-d');
                        @endphp

                        @forelse($grouped as $date => $msgs)
                            <div class="day-divider">
                                <hr class="day-line">
                                <span class="day-label">
                                    @if($date === $todayKey) Today
                                    @elseif($date === $yestKey) Yesterday
                                    @else {{ \Carbon\Carbon::parse($date)->format('M j, Y') }}
                                    @endif
                                </span>
                                <hr class="day-line">
                            </div>

                            @foreach($msgs as $msg)
                                @php $isMine = $msg->sender_id === auth()->id(); @endphp
                                <div class="msg-row {{ $isMine ? 'mine' : '' }}">
                                    @if(!$isMine)
                                        <div class="msg-avatar-sm theirs">{{ strtoupper(substr($partner->name, 0, 1)) }}</div>
                                    @endif
                                    <div class="msg-block">
                                        <div class="bubble {{ $isMine ? 'mine' : 'theirs' }}">{{ $msg->body }}</div>
                                        <div class="msg-time">{{ $msg->created_at->format('g:i A') }}</div>
                                    </div>
                                    @if($isMine)
                                        <div class="msg-avatar-sm">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                                    @endif
                                </div>
                            @endforeach

                        @empty
                            <div class="empty" style="margin: auto;">
                                <div class="empty-icon">👋</div>
                                No messages yet — say hello!
                            </div>
                        @endforelse
                    </div>

                    <div class="chat-input-area">
                        <form method="POST" action="{{ route('user.messages.send', $conversation->id) }}" class="chat-form">
                            @csrf
                            <textarea
                                name="body"
                                id="msgInput"
                                class="chat-textarea"
                                placeholder="Type a message… (Enter to send)"
                                rows="1"
                                required
                                onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();this.form.submit();}"
                            ></textarea>
                            <button type="submit" class="send-btn" title="Send">➤</button>
                        </form>
                    </div>

                @else
                    <div class="chat-placeholder">
                        <div class="chat-placeholder-icon">💬</div>
                        <div class="chat-placeholder-title">Pick a conversation</div>
                        <div class="chat-placeholder-sub">
                            Select a chat from the left to start messaging.<br>
                            Only users with an <strong style="color:var(--emerald)">accepted</strong> swap can message each other.
                        </div>
                    </div>
                @endif

            </div>

        </div>{{-- end msg-grid --}}

    </main>
</div>

<script>
    const chatMsgs = document.getElementById('chatMessages');
    if (chatMsgs) chatMsgs.scrollTop = chatMsgs.scrollHeight;

    document.getElementById('convSearch')?.addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.conv-item[data-name]').forEach(el => {
            el.style.display = el.dataset.name.includes(q) ? '' : 'none';
        });
    });

    const msgInput = document.getElementById('msgInput');
    if (msgInput) {
        msgInput.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 110) + 'px';
        });
    }
</script>

@endsection