<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit User</title>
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
    padding: 40px;
}

/* Card */
.card {
    max-width: 500px;
    margin: auto;
    background: rgba(255,255,255,0.05);
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

/* Title */
.card h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 26px;
}

/* Input Group */
.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    color: #cbd5e1;
    font-size: 14px;
}

.form-group input {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.08);
    color: white;
    font-size: 14px;
}

/* Button */
.btn {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #7c3aed, #a78bfa);
    color: white;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    transform: scale(1.03);
}
</style>
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>SkillSwap</h2>

        <a href="{{ url('/admin/dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('admin.users') }}" class="active">👥 Users</a>
        <a href="{{ route('admin.skills') }}">🧠 Skills</a>
        <a href="{{ route('admin.requests') }}">📩 Requests</a>
    </div>

    <!-- Main -->
    <div class="main">

        <div class="card">
            <h2>✏️ Edit User</h2>

            <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                @csrf

                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" value="{{ $user->name }}" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ $user->email }}" required>
                </div>

                <button type="submit" class="btn">Update User</button>
            </form>

        </div>

    </div>

</div>

</body>
</html>