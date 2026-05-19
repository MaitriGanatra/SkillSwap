<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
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
    color: white;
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
    margin-bottom: 30px;
}

.top h1 {
    font-size: 28px;
}

/* Cards */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: rgba(255,255,255,0.05);
    padding: 25px;
    border-radius: 16px;
    backdrop-filter: blur(10px);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-6px);
}

.card h3 {
    font-size: 14px;
    color: #cbd5e1;
}

.card p {
    font-size: 28px;
    font-weight: bold;
    margin-top: 10px;
}

/* Colors */
.users { border-left: 4px solid #3b82f6; }
.admins { border-left: 4px solid #7c3aed; }
.skills { border-left: 4px solid #10b981; }
.requests { border-left: 4px solid #f59e0b; }

/* Activity */
.activity {
    margin-top: 30px;
    background: rgba(255,255,255,0.05);
    padding: 20px;
    border-radius: 16px;
    backdrop-filter: blur(10px);
}

.activity h2 {
    margin-bottom: 15px;
}

.activity ul {
    list-style: none;
}

.activity li {
    padding: 10px 0;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    font-size: 14px;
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
            <h1>Admin Dashboard</h1>
        </div>

        <!-- Stats Cards -->
        <div class="cards">

            <div class="card users">
                <h3>Total Users</h3>
                <p>{{ $totalUsers }}</p>
            </div>

            <div class="card admins">
                <h3>Total Admins</h3>
                <p>{{ $totalAdmins }}</p>
            </div>

            <div class="card skills">
                <h3>Total Skills</h3>
                <p>{{ $totalSkills }}</p>
            </div>

            <div class="card requests">
                <h3>Total Requests</h3>
                <p>{{ $totalRequests }}</p>
            </div>

        </div>

        <!-- 🔥 REAL RECENT ACTIVITY -->
        <div class="activity">
            <h2>Recent Activity</h2>

            <ul>
                @forelse($users as $user)
                    <li>
                        👤 <strong>{{ $user->name }}</strong> registered 
                        ({{ $user->created_at->diffForHumans() }})
                    </li>
                @empty
                    <li>No recent activity</li>
                @endforelse
            </ul>
        </div>

    </div>

</div>

</body>
</html>