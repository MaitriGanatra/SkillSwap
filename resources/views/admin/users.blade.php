<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Users - Admin</title>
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
    margin-bottom: 25px;
}

.top h1 {
    font-size: 28px;
}

/* Search */
.search-box {
    position: relative;
}

.search-box input {
    width: 280px;
    padding: 12px 45px 12px 15px;
    border-radius: 14px;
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
}

/* Table Card */
.table-card {
    background: rgba(255,255,255,0.05);
    border-radius: 16px;
    padding: 20px;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px;
    text-align: left;
}

th {
    color: #cbd5e1;
}

tr {
    transition: 0.3s;
}

tr:hover {
    background: rgba(255,255,255,0.05);
}

/* Highlight */
.highlight {
    background: rgba(255,255,0,0.2);
}

/* Buttons */
.btn {
    padding: 6px 12px;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    cursor: pointer;
    margin-right: 5px;
}

.edit { background: #3b82f6; }
.delete { background: #ef4444; }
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
            <h1>All Users</h1>

            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search users...">
                <span>🔍</span>
            </div>
        </div>

        <div class="table-card">

            <table id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td class="name">{{ $user->name }}</td>
                        <td class="email">{{ $user->email }}</td>
                        <td class="role">{{ $user->role }}</td>

                        <td>
    <a href="{{ route('admin.users.edit', $user->id) }}">
        <button class="btn edit">Edit</button>
    </a>

    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button class="btn delete" onclick="return confirm('Delete this user?')">
            Delete
        </button>
    </form>

    <form action="{{ route('admin.users.block', $user->id) }}" method="POST" style="display:inline;">
        @csrf
        <button 
            class="btn {{ $user->is_blocked ? 'edit' : 'delete' }}"
            onclick="return confirm('{{ $user->is_blocked ? 'Unblock' : 'Block' }} this user?')">
            {{ $user->is_blocked ? 'Unblock' : 'Block' }}
        </button>
    </form>
</td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- SEARCH SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const input = document.getElementById("searchInput");
    const rows = document.querySelectorAll("#usersTable tbody tr");

    input.addEventListener("input", function () {

        let value = input.value.toLowerCase();

        rows.forEach(row => {

            row.classList.remove("highlight");

            let name = row.querySelector(".name").textContent.toLowerCase();
            let email = row.querySelector(".email").textContent.toLowerCase();
            let role = row.querySelector(".role").textContent.toLowerCase();

            if (name.includes(value) || email.includes(value) || role.includes(value)) {
                row.style.display = "";

                if (value !== "") {
                    row.classList.add("highlight");
                }

            } else {
                row.style.display = "none";
            }

        });

    });

});
</script>

</body>
</html>