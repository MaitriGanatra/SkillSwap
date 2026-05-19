<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Export - SkillSwap</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e293b, #020617);
    color: white;
}

.container { display: flex; }

/* ── Sidebar (matches existing admin style) ── */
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
.sidebar h2 { color: #a78bfa; margin-bottom: 30px; }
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
.sidebar a.active {
    background: linear-gradient(135deg, #7c3aed, #a78bfa);
    color: white;
}

/* ── Main ── */
.main { flex: 1; padding: 30px; overflow-y: auto; }

.top { margin-bottom: 30px; }
.top h1 { font-size: 28px; margin-bottom: 6px; }
.top p  { color: #94a3b8; font-size: 14px; }

/* ── Export Card ── */
.export-card {
    background: rgba(255,255,255,0.05);
    border-radius: 20px;
    padding: 32px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.08);
}

/* ── Search row ── */
.search-row {
    display: flex;
    gap: 12px;
    margin-bottom: 28px;
}
.search-wrap {
    position: relative;
    flex: 1;
}
.search-wrap svg {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.5;
}
.search-input {
    width: 100%;
    padding: 12px 12px 12px 42px;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 10px;
    color: white;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
}
.search-input::placeholder { color: #64748b; }
.search-input:focus { border-color: #7c3aed; }

/* ── Date range ── */
.date-section {
    margin-bottom: 28px;
}
.section-label {
    font-size: 13px;
    font-weight: 600;
    color: #a78bfa;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.date-row {
    display: flex;
    gap: 16px;
    align-items: center;
}
.date-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex: 1;
}
.date-field label { font-size: 12px; color: #94a3b8; }
.date-field input[type="date"] {
    padding: 11px 14px;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 10px;
    color: white;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
    width: 100%;
}
.date-field input[type="date"]:focus { border-color: #7c3aed; }
.date-field input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1) opacity(0.5);
    cursor: pointer;
}
.date-sep { color: #475569; font-size: 20px; margin-top: 22px; }

/* ── Sections grid ── */
.sections-section { margin-bottom: 32px; }
.sections-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 14px;
}
.section-card {
    position: relative;
    cursor: pointer;
}
.section-card input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}
.section-card label {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    border-radius: 14px;
    border: 1.5px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.04);
    cursor: pointer;
    transition: all 0.2s;
    user-select: none;
}
.section-card input:checked + label {
    border-color: #7c3aed;
    background: rgba(124, 58, 237, 0.18);
}
.section-card label:hover {
    border-color: rgba(167, 139, 250, 0.5);
    background: rgba(255,255,255,0.07);
}
.section-icon {
    font-size: 22px;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: rgba(255,255,255,0.06);
    flex-shrink: 0;
}
.section-info { flex: 1; }
.section-name { font-size: 14px; font-weight: 600; color: #e2e8f0; }
.section-desc { font-size: 11px; color: #64748b; margin-top: 2px; }
.section-check {
    width: 18px;
    height: 18px;
    border-radius: 5px;
    border: 2px solid rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.2s;
}
.section-card input:checked + label .section-check {
    background: #7c3aed;
    border-color: #7c3aed;
}
.section-card input:checked + label .section-check::after {
    content: '✓';
    font-size: 11px;
    color: white;
    font-weight: bold;
}

/* Select-all row */
.select-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.selected-count { font-size: 12px; color: #64748b; }

/* ── Divider ── */
.divider {
    border: none;
    border-top: 1px solid rgba(255,255,255,0.07);
    margin: 0 0 28px;
}

/* ── Action row ── */
.action-row {
    display: flex;
    gap: 14px;
    align-items: center;
    justify-content: flex-end;
}
.preview-info {
    flex: 1;
    font-size: 13px;
    color: #64748b;
}
.preview-info span { color: #a78bfa; font-weight: 600; }

.btn-reset {
    padding: 12px 24px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.12);
    background: rgba(255,255,255,0.05);
    color: #94a3b8;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-reset:hover { background: rgba(255,255,255,0.1); color: white; }

.btn-export {
    padding: 12px 28px;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, #7c3aed, #a78bfa);
    color: white;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
    box-shadow: 0 4px 20px rgba(124, 58, 237, 0.35);
}
.btn-export:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(124, 58, 237, 0.5);
}
.btn-export:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* ── Flash message ── */
.flash {
    padding: 14px 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.flash-success { background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16,185,129,0.3); color: #34d399; }
.flash-error   { background: rgba(239, 68,  68,  0.15); border: 1px solid rgba(239,68,68,0.3);  color: #f87171; }

/* ── Responsive ── */
@media (max-width: 768px) {
    .sections-grid { grid-template-columns: 1fr 1fr; }
    .date-row      { flex-direction: column; }
    .date-sep      { display: none; }
}
</style>
</head>
<body>

<div class="container">

    {{-- ── Sidebar ── --}}
    <div class="sidebar">
        <h2>SkillSwap</h2>
        <div class="menu">
            <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
            <a href="{{ route('admin.users') }}">👥 Users</a>
            <a href="{{ route('admin.skills') }}">🧠 Skills</a>
            <a href="{{ route('admin.requests') }}">📩 Requests</a>
            <a href="{{ route('admin.certificates') }}">🏅 Certificates</a>
            <a href="{{ route('admin.export') }}" class="active">📥 Export Sheet</a>
        </div>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            🚪 Logout
        </a>
        <form id="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
        </form>
    </div>

    {{-- ── Main Content ── --}}
    <div class="main">

        <div class="top">
            <h1>📥 Export Sheet</h1>
            <p>Download data as an Excel file — filter by keyword, date range, and sections.</p>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="flash flash-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash flash-error">❌ {{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.export.download') }}" id="exportForm">
            @csrf

            <div class="export-card">

                {{-- ── Search ── --}}
                <div class="date-section">
                    <div class="section-label">🔍 Search / Filter</div>
                    <div class="search-row">
                        <div class="search-wrap">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                            </svg>
                            <input
                                type="text"
                                name="search"
                                class="search-input"
                                placeholder="Search by name, email, skill, category…"
                                value="{{ old('search') }}"
                                id="searchInput"
                            >
                        </div>
                    </div>
                </div>

                {{-- ── Date Range ── --}}
                <div class="date-section">
                    <div class="section-label">📅 Date Range</div>
                    <div class="date-row">
                        <div class="date-field">
                            <label>From Date</label>
                            <input type="date" name="date_from" value="{{ old('date_from') }}" id="dateFrom">
                        </div>
                        <div class="date-sep">→</div>
                        <div class="date-field">
                            <label>To Date</label>
                            <input type="date" name="date_to" value="{{ old('date_to') }}" id="dateTo">
                        </div>
                    </div>
                </div>

                <hr class="divider">

                {{-- ── Sections ── --}}
                <div class="sections-section">
                    <div class="select-row">
                        <div class="section-label" style="margin-bottom:0">📂 Select One Section to Export</div>
                        <span class="selected-count" id="selectedCount">None selected</span>
                    </div>

                    <div class="sections-grid">

                        <div class="section-card">
                            <input type="radio" name="sections[]" value="users" id="sec_users" onclick="updateCount()">
                            <label for="sec_users">
                                <div class="section-icon">👥</div>
                                <div class="section-info">
                                    <div class="section-name">Users</div>
                                    <div class="section-desc">Name, email, role, status, joined date</div>
                                </div>
                                <div class="section-check"></div>
                            </label>
                        </div>

                        <div class="section-card">
                            <input type="radio" name="sections[]" value="skills" id="sec_skills" onclick="updateCount()">
                            <label for="sec_skills">
                                <div class="section-icon">🧠</div>
                                <div class="section-info">
                                    <div class="section-name">Skills</div>
                                    <div class="section-desc">Skill name, category, owner, added date</div>
                                </div>
                                <div class="section-check"></div>
                            </label>
                        </div>

                        <div class="section-card">
                            <input type="radio" name="sections[]" value="requests" id="sec_requests" onclick="updateCount()">
                            <label for="sec_requests">
                                <div class="section-icon">📩</div>
                                <div class="section-info">
                                    <div class="section-name">Requests</div>
                                    <div class="section-desc">Sender, receiver, skill, status, date</div>
                                </div>
                                <div class="section-check"></div>
                            </label>
                        </div>

                        <div class="section-card">
                            <input type="radio" name="sections[]" value="certificates" id="sec_certs" onclick="updateCount()">
                            <label for="sec_certs">
                                <div class="section-icon">🏅</div>
                                <div class="section-info">
                                    <div class="section-name">Certificates</div>
                                    <div class="section-desc">User, skill swapped, issued date</div>
                                </div>
                                <div class="section-check"></div>
                            </label>
                        </div>

                        <div class="section-card">
                            <input type="radio" name="sections[]" value="conversations" id="sec_conv" onclick="updateCount()">
                            <label for="sec_conv">
                                <div class="section-icon">💬</div>
                                <div class="section-info">
                                    <div class="section-name">Conversations</div>
                                    <div class="section-desc">Participants, message count, last active</div>
                                </div>
                                <div class="section-check"></div>
                            </label>
                        </div>

                        <div class="section-card">
                            <input type="radio" name="sections[]" value="admins" id="sec_admins" onclick="updateCount()">
                            <label for="sec_admins">
                                <div class="section-icon">🛡️</div>
                                <div class="section-info">
                                    <div class="section-name">Admins</div>
                                    <div class="section-desc">Admin accounts and joined dates</div>
                                </div>
                                <div class="section-check"></div>
                            </label>
                        </div>

                    </div>
                </div>

                <hr class="divider">

                {{-- ── Actions ── --}}
                <div class="action-row">
                    <div class="preview-info" id="previewInfo">
                        Select sections to export.
                    </div>
                    <button type="button" class="btn-reset" onclick="resetForm()">↺ Reset</button>
                    <button type="submit" class="btn-export" id="exportBtn" disabled>
                        ⬇ Download Excel
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>

<script>
const radios   = document.querySelectorAll('input[name="sections[]"]');
const exportBtn = document.getElementById('exportBtn');
const countEl   = document.getElementById('selectedCount');
const previewEl = document.getElementById('previewInfo');

const sectionNames = {
    users: 'Users', skills: 'Skills', requests: 'Requests',
    certificates: 'Certificates', conversations: 'Conversations', admins: 'Admins'
};

function updateCount() {
    const selected = [...radios].find(r => r.checked);
    if (selected) {
        countEl.textContent = '1 selected';
        exportBtn.disabled  = false;
        previewEl.innerHTML = 'Will export: <span>' + sectionNames[selected.value] + '</span>';
    } else {
        countEl.textContent = 'None selected';
        exportBtn.disabled  = true;
        previewEl.innerHTML = 'Select a section to export.';
    }
}

function resetForm() {
    document.getElementById('searchInput').value = '';
    document.getElementById('dateFrom').value    = '';
    document.getElementById('dateTo').value      = '';
    radios.forEach(r => r.checked = false);
    updateCount();
}

document.getElementById('exportForm').addEventListener('submit', function(e) {
    const from     = document.getElementById('dateFrom').value;
    const to       = document.getElementById('dateTo').value;
    if (from && to && to < from) {
        e.preventDefault();
        alert('"To Date" must be on or after "From Date".');
        return;
    }
    const selected = [...radios].find(r => r.checked);
    if (!selected) {
        e.preventDefault();
        alert('Please select a section to export.');
    }
});

updateCount();
</script>

</body>
</html>