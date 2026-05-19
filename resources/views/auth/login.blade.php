<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SkillSwap</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Segoe UI',sans-serif;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#0f172a,#1e293b,#334155);
            color:white;
        }

        .container{
            display:flex;
            width:900px;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 20px 60px rgba(0,0,0,0.4);
        }

        .left{
            flex:1;
            background:linear-gradient(135deg,#7c3aed,#6366f1);
            padding:50px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .left h1{
            font-size:36px;
            margin-bottom:20px;
        }

        .left p{
            color:#e0e7ff;
            line-height:1.6;
        }

        .right{
            flex:1;
            background:rgba(255,255,255,0.05);
            backdrop-filter:blur(15px);
            padding:40px;
        }

        .right h2{
            text-align:center;
            margin-bottom:25px;
        }

        .form-group{
            margin-bottom:18px;
        }

        .form-group label{
            font-size:14px;
            display:block;
            margin-bottom:6px;
        }

        .form-group input{
            width:100%;
            padding:12px;
            border-radius:10px;
            border:none;
            outline:none;
            background:rgba(255,255,255,0.1);
            color:white;
        }

        .btn{
            width:100%;
            padding:12px;
            border-radius:10px;
            border:none;
            background:linear-gradient(135deg,#7c3aed,#6366f1);
            color:white;
            font-weight:bold;
            cursor:pointer;
        }

        .error{
            background:rgba(239,68,68,0.2);
            color:#fecaca;
            padding:10px;
            border-radius:8px;
            margin-bottom:15px;
        }

        .bottom-text{
            text-align:center;
            margin-top:15px;
            font-size:14px;
        }

        .bottom-text a{
            color:#a78bfa;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="left">
        <h1>Welcome Back 👋</h1>
        <p>
            Login to SkillSwap and continue your journey of learning, teaching,
            and connecting with amazing people.
        </p>
    </div>

    <div class="right">
        <h2>Login</h2>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Recovery popup: shown when a soft-deleted user tries to log in --}}
        @if(session('deleted_account_email'))
        <div id="recoveryOverlay" style="
            position:fixed; inset:0; background:rgba(0,0,0,0.75);
            display:flex; align-items:center; justify-content:center; z-index:999;
            backdrop-filter:blur(4px);
        ">
            <div style="
                background:#0e1629; border:1px solid rgba(244,63,94,.3);
                border-radius:18px; padding:36px 32px; max-width:420px; width:90%;
                text-align:center; box-shadow:0 20px 60px rgba(0,0,0,.6);
            ">
                <div style="font-size:48px; margin-bottom:16px;">⚠️</div>
                <h2 style="font-size:20px; font-weight:800; color:#fb7185; margin-bottom:10px;">
                    Account Deleted
                </h2>
                <p style="font-size:13px; color:#94a3b8; line-height:1.7; margin-bottom:6px;">
                    This account has been scheduled for permanent deletion.<br>
                    You have <strong style="color:#f59e0b;">{{ session('days_left', 15) }} day(s)</strong> left to recover it.
                </p>
                <p style="font-size:12px; color:#64748b; margin-bottom:24px;">
                    Would you like to recover your account?
                </p>

                {{-- Recovery form --}}
                <form method="POST" action="{{ route('account.recover') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ session('deleted_account_email') }}">

                    <div style="margin-bottom:14px; text-align:left;">
                        <label style="font-size:12px; color:#94a3b8; display:block; margin-bottom:6px;">
                            Enter your password to confirm recovery
                        </label>
                        <input type="password" name="password" required
                               placeholder="Your password"
                               style="
                                   width:100%; padding:11px 14px;
                                   background:rgba(255,255,255,0.07); border:1px solid rgba(255,255,255,0.1);
                                   border-radius:10px; color:white; font-size:14px; outline:none;
                               ">
                        @error('password')
                            <div style="font-size:11px; color:#fb7185; margin-top:5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div style="display:flex; gap:10px;">
                        <button type="button" onclick="document.getElementById('recoveryOverlay').remove()"
                                style="
                                    flex:1; padding:11px; border-radius:10px; cursor:pointer;
                                    background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);
                                    color:#94a3b8; font-size:13px; font-weight:600;
                                ">
                            No, Cancel
                        </button>
                        <button type="submit"
                                style="
                                    flex:1; padding:11px; border-radius:10px; cursor:pointer; border:none;
                                    background:linear-gradient(135deg,#6366f1,#8b5cf6);
                                    color:white; font-size:13px; font-weight:700;
                                    box-shadow:0 4px 15px rgba(99,102,241,.4);
                                ">
                            Yes, Recover ✓
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button class="btn">Login</button>

            <div class="bottom-text">
                Don't have an account?
                <a href="{{ route('register') }}">Register</a>
            </div>
        </form>
    </div>

</div>

</body>
</html>