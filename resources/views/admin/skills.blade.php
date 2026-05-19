<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Skills - Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e293b, #020617);
    color: white;
}

/* Layout */
.container {
    display: flex;
}

/* Sidebar */
.sidebar {
    width: 250px;
    height: 100vh;
    padding: 25px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(12px);

    display: flex;
    flex-direction: column; /* 🔥 important */
}
.menu {
    flex: 1; /* pushes logout down */
}

.sidebar h2 {
    color: #a78bfa;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 10px;
    color: #cbd5e1;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #7c3aed;
    transform: translateX(6px);
}

.sidebar a.active {
    background: linear-gradient(135deg, #7c3aed, #a78bfa);
}

/* Main */
.main {
    flex: 1;
    padding: 30px;
}

/* Top */
.top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.top h1 {
    font-size: 28px;
}

/* 🔥 Better Search */
.search-box {
    margin-bottom: 25px;
    position: relative;
    width: 320px;
}

.search-box input {
    width: 100%;
    padding: 14px 45px 14px 15px; /* space for icon */
    border-radius: 30px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.08);
    color: white;
    font-size: 14px;
}

.search-box input::placeholder {
    color: #cbd5e1;
}

.search-box span {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #a78bfa;
    pointer-events: none; /* 🔥 important */
}

/* Grid */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
}

/* Card */
.card {
    background: rgba(255,255,255,0.05);
    padding: 20px;
    border-radius: 16px;
    backdrop-filter: blur(10px);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-6px);
}

.card h3 {
    color: #a78bfa;
    margin-bottom: 10px;
}

.card p {
    font-size: 13px;
    color: #cbd5e1;
}

/* Empty */
.empty {
    margin-top: 20px;
    color: #94a3b8;
}
</style>
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">

    <h2>SkillSwap</h2>

    <!-- TOP MENU -->
    <div class="menu">
        <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('admin.users') }}">👥 Users</a>
        <a href="{{ route('admin.skills') }}">🧠 Skills</a>
        <a href="{{ route('admin.requests') }}">📩 Requests</a>
        <a href="{{ route('admin.certificates') }}">🏅 Certificates</a>
        <a href="{{ route('admin.export') }}">📥 Export Sheet</a>
    </div>

    <!-- 🔥 BOTTOM LOGOUT -->
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        🚪 Logout
    </a>

    <form id="logout-form" method="POST" action="{{ route('logout') }}">
        @csrf
    </form>

</div>

    <!-- Main -->
    <div class="main">

        <div class="top">
            <h1>All Skills</h1>
        </div>

        <!-- 🔍 Search -->
        <div class="search-box">
            <input type="text" id="search" placeholder="Search skills or users...">
            <span>🔍</span>
        </div>

        <!-- Skills Grid -->
        <div class="grid" id="skillsContainer">

            @forelse($skills as $skill)
    <div class="card">
        <!-- SKILL NAME -->
        <h3 class="title">{{ $skill->name }}</h3>

        <!-- USER -->
        <p class="user">👤 {{ optional($skill->user)->name ?? 'Deleted User' }}</p>

        <!-- CATEGORY -->
        <p>📂 {{ $skill->category ?? 'General' }}</p>
    </div>
@empty
    <p class="empty">No skills found</p>
@endforelse

        </div>

    </div>

</div>

<!-- 🔥 SEARCH SCRIPT -->
<script>
document.getElementById("search").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        card.style.display = text.includes(value) ? "" : "none";
    });
});
</script>

</body>
</html>