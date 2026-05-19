<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Requests - Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {margin:0;padding:0;box-sizing:border-box;}

body {
    font-family: 'Segoe UI';
    background: linear-gradient(135deg,#020617,#0f172a,#1e293b);
    color:white;
}

/* Layout */
.container { display:flex; }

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
    color:#a78bfa;
    margin-bottom:30px;
}

.sidebar a {
    display:block;
    padding:12px;
    margin-bottom:10px;
    border-radius:10px;
    color:#cbd5e1;
    text-decoration:none;
    transition:0.3s;
}

.sidebar a:hover {
    background:#7c3aed;
    transform:translateX(6px);
}

.sidebar a.active {
    background:linear-gradient(135deg,#7c3aed,#a78bfa);
}

/* Main */
.main { flex:1; padding:30px; }

/* Top */
.top {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

/* Search */
.search {
    position:relative;
}

.search input {
    width:300px;
    padding:12px 40px 12px 15px;
    border-radius:25px;
    border:none;
    background:rgba(255,255,255,0.08);
    color:white;
}

.search span {
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
}

/* Cards */
.grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:20px;
}

.card {
    background:rgba(255,255,255,0.05);
    padding:20px;
    border-radius:16px;
    transition:0.3s;
}

.card:hover {
    transform:translateY(-6px);
}

.card h3 {
    margin-bottom:8px;
}

.card p {
    font-size:13px;
    color:#cbd5e1;
}

/* Time */
.time {
    font-size:12px;
    margin-top:10px;
    color:#94a3b8;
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
    <h1>Live User Requests</h1>
    

    <div class="search">
        <input type="text" id="search" placeholder="Search requests...">
        <span>🔍</span>
    </div>
</div>

<div class="grid" id="requestGrid">

@forelse($requests as $req)
<div class="card">

    <h3>{{ $req->sender->name ?? 'Unknown User' }}</h3>

    <p>💡 Skill: <b>{{ $req->skill->name ?? 'N/A' }}</b></p>
<p>👤 To: <b>{{ $req->receiver->name ?? 'N/A' }}</b></p>

    <div class="time">
        Requested {{ $req->created_at->diffForHumans() }}
    </div>

</div>
@empty
<p>No requests found</p>
@endforelse

</div>

</div>
</div>

<!-- SEARCH -->
<script>
document.getElementById("search").addEventListener("keyup", function () {
    let val = this.value.toLowerCase();
    let cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        card.style.display = text.includes(val) ? "" : "none";
    });
});
</script>

</body>
</html>