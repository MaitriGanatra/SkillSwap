<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - SkillSwap</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family: 'Segoe UI', sans-serif;
    background: radial-gradient(circle at bottom, #1e293b, #020617);
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
}

.card{
    width:100%;
    max-width:450px;
    padding:40px;
    border-radius:18px;
    background:rgba(255,255,255,0.06);
    backdrop-filter:blur(14px);
    border:1px solid rgba(255,255,255,0.08);
    box-shadow:0 20px 50px rgba(0,0,0,0.5);
}

.title{
    text-align:center;
    font-size:32px;
    font-weight:bold;
    margin-bottom:5px;
    background:linear-gradient(90deg,#22c55e,#7c3aed);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.subtitle{
    text-align:center;
    color:#94a3b8;
    margin-bottom:25px;
}

.input-group{
    margin-bottom:16px;
}

label{
    font-size:13px;
    color:#cbd5f5;
}

input{
    width:100%;
    padding:12px;
    margin-top:6px;
    border-radius:10px;
    border:none;
    outline:none;
    background:#f1f5f9;
}

.btn{
    width:100%;
    padding:13px;
    border:none;
    border-radius:10px;
    background:linear-gradient(90deg,#22c55e,#16a34a);
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(34,197,94,0.4);
}

.bottom{
    text-align:center;
    margin-top:20px;
    font-size:14px;
    color:#94a3b8;
}

.bottom a{
    color:#4ade80;
    text-decoration:none;
}

.error{
    color:#f87171;
    font-size:12px;
    margin-top:4px;
}
</style>
</head>

<body>

<div class="card">

<div class="title">SkillSwap</div>
<div class="subtitle">Create your account</div>

<form method="POST" action="{{ route('register') }}">
@csrf

<div class="input-group">
<label>Name</label>
<input type="text" name="name" value="{{ old('name') }}" required>
@error('name') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="input-group">
<label>Email</label>
<input type="email" name="email" value="{{ old('email') }}" required>
@error('email') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" required>
@error('password') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="input-group">
<label>Confirm Password</label>
<input type="password" name="password_confirmation" required>
</div>

<button class="btn">Register</button>

<div class="bottom">
Already have account? <a href="{{ route('login') }}">Login</a>
</div>

</form>

</div>

</body>
</html>