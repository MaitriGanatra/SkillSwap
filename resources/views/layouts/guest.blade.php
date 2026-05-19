<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSwap</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #0d0f14;
            color: #fff;
        }

        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at top right, rgba(124,106,247,.2), transparent);
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background: #13161e;
            border-radius: 16px;
            padding: 30px;
            border: 1px solid #252a38;
            box-shadow: 0 0 40px rgba(124,106,247,.15);
        }

        .logo {
            text-align: center;
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .logo span {
            color: #7c6af7;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border-radius: 10px;
            border: 1px solid #252a38;
            background: #181c27;
            color: #fff;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #7c6af7;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            border-radius: 10px;
            border: none;
            background: #7c6af7;
            color: white;
            font-weight: 500;
            cursor: pointer;
        }

        button:hover {
            background: #6a59e8;
        }

        a {
            color: #7c6af7;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="auth-container">
    <div class="auth-card">
        <div class="logo">Skill<span>Swap</span></div>

        {{ $slot }}

    </div>
</div>

</body>
</html>