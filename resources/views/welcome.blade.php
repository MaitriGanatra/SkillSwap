<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SkillSwap</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background: #0f172a;
    color: white;
}

/* NAVBAR */
.navbar {
    display: flex;
    justify-content: space-between;
    padding: 20px 60px;
    align-items: center;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    color: #a78bfa;
}

.nav-links a {
    margin-left: 20px;
    text-decoration: none;
    color: white;
}

.btn-nav {
    padding: 8px 18px;
    border-radius: 8px;
    background: #7c3aed;
}

/* HERO */
.hero {
    text-align: center;
    padding: 100px 20px;
    background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
}

.hero h1 {
    font-size: 56px;
    margin-bottom: 20px;
}

.hero span {
    color: #a78bfa;
}

.hero p {
    max-width: 700px;
    margin: auto;
    color: #cbd5e1;
    margin-bottom: 30px;
}

.hero-btns {
    margin-top: 20px;
}

.hero-btns a {
    padding: 12px 25px;
    border-radius: 10px;
    text-decoration: none;
    margin: 10px;
    display: inline-block;
}

.btn-primary {
    background: linear-gradient(135deg, #7c3aed, #6366f1);
    color: white;
}

.btn-outline {
    border: 1px solid #a78bfa;
    color: white;
}

/* FEATURES */
.features {
    padding: 80px 20px;
    text-align: center;
}

.features h2 {
    margin-bottom: 40px;
    font-size: 32px;
}

.cards {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.card {
    background: rgba(255,255,255,0.05);
    padding: 25px;
    border-radius: 15px;
    width: 250px;
    backdrop-filter: blur(10px);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-10px);
}

.card h3 {
    margin-bottom: 10px;
}

/* HOW IT WORKS */
.how {
    padding: 80px 20px;
    text-align: center;
}

.steps {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
}

.step {
    max-width: 250px;
}

.step h3 {
    color: #a78bfa;
}

/* FOOTER */
.footer {
    text-align: center;
    padding: 20px;
    background: #020617;
    margin-top: 50px;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">SkillSwap</div>

    <div class="nav-links">
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}" class="btn-nav">Register</a>
    </div>
</div>

<!-- HERO -->
<section class="hero">
    <h1>Exchange Skills, <span>Grow Together</span></h1>
    <p>
        A platform where you can teach what you know, learn what you love,
        and connect with people around the world.
    </p>

    <div class="hero-btns">
        <a href="{{ route('register') }}" class="btn-primary">Get Started</a>
        <a href="{{ route('login') }}" class="btn-outline">Login</a>
    </div>
</section>

<!-- FEATURES -->
<section class="features">
    <h2>Why Choose SkillSwap?</h2>

    <div class="cards">
        <div class="card">
            <h3>🎓 Learn Anything</h3>
            <p>Explore new skills from real people.</p>
        </div>

        <div class="card">
            <h3>🧑‍🏫 Teach Others</h3>
            <p>Share your knowledge and grow.</p>
        </div>

        <div class="card">
            <h3>🌍 Connect</h3>
            <p>Meet like-minded learners worldwide.</p>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="how">
    <h2>How It Works</h2>

    <div class="steps">
        <div class="step">
            <h3>1. Register</h3>
            <p>Create your account and join.</p>
        </div>

        <div class="step">
            <h3>2. Explore</h3>
            <p>Find skills you want to learn.</p>
        </div>

        <div class="step">
            <h3>3. Connect</h3>
            <p>Start exchanging knowledge.</p>
        </div>
    </div>
</section>

<!-- FOOTER -->
<div class="footer">
    © 2026 SkillSwap. All rights reserved.
</div>

{{-- ══════════ ACCOUNT SCHEDULED DELETION POPUP ══════════ --}}
@if(session('account_scheduled_deleted'))
<div id="deletionNoticeOverlay" style="
    position:fixed; inset:0; background:rgba(0,0,0,0.80);
    display:flex; align-items:center; justify-content:center; z-index:9999;
    backdrop-filter:blur(6px);
">
    <div style="
        background:#0e1629; border:1px solid rgba(244,63,94,.35);
        border-radius:20px; padding:40px 36px; max-width:460px; width:90%;
        text-align:center; box-shadow:0 24px 80px rgba(0,0,0,.7);
        animation: popIn .35s cubic-bezier(.34,1.56,.64,1);
    ">
        <div style="font-size:52px; margin-bottom:18px;">🗑️</div>

        <h2 style="
            font-size:22px; font-weight:800; color:#fb7185;
            margin-bottom:12px; font-family:'Segoe UI',sans-serif;
        ">
            Account Scheduled for Deletion
        </h2>

        <p style="font-size:14px; color:#94a3b8; line-height:1.8; margin-bottom:10px;">
            Your account has been <strong style="color:#fb7185;">successfully scheduled for deletion</strong>.
        </p>

        <div style="
            background:rgba(245,158,11,.08); border:1px solid rgba(245,158,11,.25);
            border-radius:12px; padding:16px 20px; margin-bottom:20px;
        ">
            <p style="font-size:13px; color:#fbbf24; line-height:1.7; margin:0;">
                ⏳ You have <strong>15 days</strong> to recover your account.<br>
                Simply log in and choose <strong>"Yes, Recover"</strong> when prompted.<br><br>
                <span style="color:#94a3b8; font-size:12px;">
                    After 15 days, your account, skills, and swap history will be
                    <strong style="color:#fb7185;">permanently erased</strong> and cannot be recovered.
                </span>
            </p>
        </div>

        <button onclick="document.getElementById('deletionNoticeOverlay').remove()" style="
            padding:12px 32px; border-radius:12px; border:none; cursor:pointer;
            background:linear-gradient(135deg,#6366f1,#8b5cf6);
            color:white; font-size:14px; font-weight:700;
            box-shadow:0 4px 20px rgba(99,102,241,.4);
            font-family:'Segoe UI',sans-serif;
        ">
            Okay, I understand
        </button>
    </div>
</div>

<style>
@keyframes popIn {
    from { opacity:0; transform:scale(.85); }
    to   { opacity:1; transform:scale(1); }
}
</style>
@endif

</body>
</html>