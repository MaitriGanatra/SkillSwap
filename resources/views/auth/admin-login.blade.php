<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    overflow: hidden;
    background: linear-gradient(270deg, #020617, #0f172a, #1e293b);
    background-size: 600% 600%;
    animation: gradientMove 10s ease infinite;
}

/* 🔥 Animated Background */
@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Glow circles */
.bg-circle {
    position: absolute;
    border-radius: 50%;
    filter: blur(120px);
    opacity: 0.25;
}

.bg1 {
    width: 400px;
    height: 400px;
    background: #7c3aed;
    top: -100px;
    left: -100px;
}

.bg2 {
    width: 400px;
    height: 400px;
    background: #ef4444;
    bottom: -100px;
    right: -100px;
}

/* Card */
.card {
    width: 380px;
    padding: 35px;
    border-radius: 20px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(18px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    text-align: center;
    z-index: 1;
    animation: fadeIn 1s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Heading */
.card h1 {
    font-size: 28px;
    margin-bottom: 8px;
    color: #f87171;
}

.card p {
    font-size: 13px;
    color: #cbd5e1;
    margin-bottom: 25px;
}

/* Input Group */
.input-group {
    position: relative;
    margin-bottom: 18px;
}

.input-group input {
    width: 100%;
    padding: 12px 40px 12px 14px;
    border-radius: 12px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.08);
    color: white;
    font-size: 14px;
    transition: 0.3s;
}

.input-group input:focus {
    background: rgba(255,255,255,0.12);
    box-shadow: 0 0 0 2px #7c3aed;
}

/* Icons */
.input-group span {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #a78bfa;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, #ef4444, #f87171);
    color: white;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(239,68,68,0.5);
}

/* Error */
.error {
    background: rgba(239,68,68,0.15);
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 13px;
    color: #fca5a5;
}
</style>
</head>

<body>

<!-- 🔥 Background Glow -->
<div class="bg-circle bg1"></div>
<div class="bg-circle bg2"></div>

<div class="card">

    <h1>Admin Panel</h1>
    <p>Authorized access only</p>

    <!-- Errors -->
    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf

        <!-- Email -->
        <div class="input-group">
            <input type="email" name="email" placeholder="Enter email" required>
            <span>📧</span>
        </div>

        <!-- Password -->
        <div class="input-group">
            <input type="password" name="password" placeholder="Enter password" required>
            <span>🔒</span>
        </div>

        <button type="submit">Login as Admin</button>
    </form>

</div>

</body>
</html>