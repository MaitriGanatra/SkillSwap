<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate – {{ $req->skill->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #0a0f1e;
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .page-actions {
            display: flex; gap: 12px; margin-bottom: 28px;
        }
        .btn-print, .btn-back {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 10px 22px; border-radius: 10px; font-size: 13px; font-weight: 600;
            cursor: pointer; border: none; font-family: 'DM Sans', sans-serif;
            text-decoration: none; transition: all .2s;
        }
        .btn-print {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff; box-shadow: 0 4px 14px rgba(99,102,241,.4);
        }
        .btn-print:hover { transform: translateY(-2px); box-shadow: 0 7px 20px rgba(99,102,241,.5); }
        .btn-back {
            background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); color: #94a3b8;
        }
        .btn-back:hover { background: rgba(255,255,255,.1); color: #f1f5f9; }

        /* ── Certificate paper ── */
        .certificate {
            width: 860px;
            max-width: 100%;
            background: #fff;
            position: relative;
            overflow: hidden;
            border-radius: 6px;
            box-shadow: 0 30px 80px rgba(0,0,0,.6);
        }

        /* Outer decorative border */
        .cert-outer-border {
            position: absolute; inset: 14px;
            border: 2px solid #b8a46a;
            border-radius: 4px;
            pointer-events: none;
            z-index: 5;
        }
        .cert-inner-border {
            position: absolute; inset: 20px;
            border: 1px solid rgba(184,164,106,.4);
            border-radius: 2px;
            pointer-events: none;
            z-index: 5;
        }

        /* Corner ornaments */
        .corner {
            position: absolute; width: 60px; height: 60px; z-index: 6; pointer-events: none;
        }
        .corner svg { width: 60px; height: 60px; }
        .corner.tl { top: 10px; left: 10px; }
        .corner.tr { top: 10px; right: 10px; transform: scaleX(-1); }
        .corner.bl { bottom: 10px; left: 10px; transform: scaleY(-1); }
        .corner.br { bottom: 10px; right: 10px; transform: scale(-1,-1); }

        /* Background watermark / geometric */
        .cert-bg {
            position: absolute; inset: 0; z-index: 0; overflow: hidden;
        }
        .cert-bg-circle {
            position: absolute;
            border-radius: 50%;
            opacity: .04;
        }
        .cert-bg-circle.c1 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, #6366f1, transparent);
            top: -150px; right: -100px;
        }
        .cert-bg-circle.c2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, #b8a46a, transparent);
            bottom: -150px; left: -80px;
        }

        /* Content wrapper */
        .cert-content {
            position: relative; z-index: 2;
            padding: 52px 72px;
            text-align: center;
        }

        /* Header */
        .cert-org {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            margin-bottom: 8px;
        }
        .cert-org-logo {
            width: 34px; height: 34px; border-radius: 8px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; font-weight: 800; color: #fff;
            font-family: 'Syne', sans-serif;
        }
        .cert-org-name {
            font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 800;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            letter-spacing: -0.3px;
        }

        .cert-tagline {
            font-size: 10px; color: #94a3b8; letter-spacing: 2px; text-transform: uppercase;
            margin-bottom: 28px;
        }

        /* Gold divider */
        .gold-divider {
            display: flex; align-items: center; justify-content: center; gap: 12px;
            margin-bottom: 28px;
        }
        .gold-line { flex: 1; max-width: 140px; height: 1px; background: linear-gradient(90deg, transparent, #b8a46a, transparent); }
        .gold-diamond {
            width: 8px; height: 8px;
            background: #b8a46a;
            transform: rotate(45deg);
            flex-shrink: 0;
        }

        /* Certificate of completion text */
        .cert-of {
            font-size: 11px; letter-spacing: 4px; text-transform: uppercase;
            color: #b8a46a; font-weight: 600; margin-bottom: 6px;
        }
        .cert-title {
            font-family: 'Playfair Display', serif;
            font-size: 42px; font-weight: 700;
            color: #1e1e2e; line-height: 1.1;
            margin-bottom: 28px;
        }

        /* Presented to */
        .presented-to {
            font-size: 13px; color: #64748b; letter-spacing: 1px; text-transform: uppercase;
            margin-bottom: 8px;
        }
        .recipient-name {
            font-family: 'Playfair Display', serif;
            font-size: 48px; font-weight: 400; font-style: italic;
            color: #1a1a2e;
            line-height: 1;
            margin-bottom: 24px;
            position: relative; display: inline-block;
        }
        .recipient-name::after {
            content: '';
            display: block;
            margin: 8px auto 0;
            width: 80%;
            height: 1.5px;
            background: linear-gradient(90deg, transparent, #b8a46a 30%, #b8a46a 70%, transparent);
        }

        /* Body text */
        .cert-body {
            font-size: 14px; color: #475569; line-height: 1.8;
            max-width: 540px; margin: 0 auto 28px;
        }
        .cert-body strong {
            color: #1e1e2e; font-weight: 600;
        }

        /* Skill badge */
        .skill-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 24px; border-radius: 999px;
            background: linear-gradient(135deg, rgba(99,102,241,.1), rgba(139,92,246,.08));
            border: 1.5px solid rgba(99,102,241,.25);
            font-size: 15px; font-weight: 700; color: #4f46e5;
            margin-bottom: 36px; letter-spacing: -0.2px;
        }

        /* Bottom section */
        .cert-bottom {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            padding-top: 24px;
            border-top: 1px solid rgba(184,164,106,.25);
        }

        .sig-block { text-align: center; }
        .sig-name {
            font-family: 'Playfair Display', serif;
            font-size: 18px; font-weight: 600; font-style: italic;
            color: #1e1e2e; margin-bottom: 4px;
        }
        .sig-line {
            width: 140px; height: 1px;
            background: #b8a46a; margin: 0 auto 6px;
        }
        .sig-title { font-size: 10px; color: #94a3b8; letter-spacing: 1.5px; text-transform: uppercase; }

        .cert-seal {
            width: 90px; height: 90px; border-radius: 50%;
            border: 3px solid #b8a46a;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-align: center; position: relative;
            background: linear-gradient(135deg, rgba(184,164,106,.08), rgba(99,102,241,.05));
            flex-shrink: 0;
        }
        .cert-seal::before {
            content: '';
            position: absolute; inset: 5px;
            border: 1px dashed rgba(184,164,106,.5);
            border-radius: 50%;
        }
        .cert-seal-icon { font-size: 22px; line-height: 1; }
        .cert-seal-text { font-size: 8px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #b8a46a; margin-top: 3px; }

        .cert-id-block { text-align: right; }
        .cert-date-label { font-size: 10px; color: #94a3b8; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 3px; }
        .cert-date-value { font-family: 'Playfair Display', serif; font-size: 14px; color: #1e1e2e; font-weight: 600; margin-bottom: 10px; }
        .cert-id-label { font-size: 9px; color: #b0bec5; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 2px; }
        .cert-id-value { font-size: 10px; color: #64748b; font-family: 'DM Sans', sans-serif; letter-spacing: 0.5px; }

        @media print {
            body { background: #fff; padding: 0; }
            .page-actions { display: none; }
            .certificate { box-shadow: none; border-radius: 0; }
        }
    </style>
</head>
<body>

<div class="page-actions">
    <a href="{{ auth()->user()->role === 'admin' ? route('admin.certificates') : route('user.requests') }}" class="btn-back">← Back</a>
    <button class="btn-print" onclick="window.print()">🖨 Print / Save PDF</button>
</div>

<div class="certificate" id="cert">

    <!-- Decorative borders -->
    <div class="cert-outer-border"></div>
    <div class="cert-inner-border"></div>

    <!-- Corner ornaments -->
    @foreach(['tl','tr','bl','br'] as $c)
    <div class="corner {{ $c }}">
        <svg viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4 56 L4 4 L56 4" stroke="#b8a46a" stroke-width="1.5" fill="none" stroke-linecap="round"/>
            <path d="M4 4 L18 4" stroke="#b8a46a" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M4 4 L4 18" stroke="#b8a46a" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="4" cy="4" r="3" fill="#b8a46a"/>
            <circle cx="4" cy="4" r="1.2" fill="#fff"/>
            <path d="M10 20 Q4 12 12 10" stroke="rgba(184,164,106,.4)" stroke-width="1" fill="none"/>
        </svg>
    </div>
    @endforeach

    <!-- BG -->
    <div class="cert-bg">
        <div class="cert-bg-circle c1"></div>
        <div class="cert-bg-circle c2"></div>
    </div>

    <!-- Content -->
    <div class="cert-content">

        <!-- Org header -->
        <div class="cert-org">
            <div class="cert-org-logo">S</div>
            <div class="cert-org-name">SkillSwap</div>
        </div>
        <div class="cert-tagline">Learn · Connect · Grow</div>

        <!-- Divider -->
        <div class="gold-divider">
            <div class="gold-line"></div>
            <div class="gold-diamond"></div>
            <div class="gold-line"></div>
        </div>

        <div class="cert-of">Certificate of Completion</div>
        <div class="cert-title">Skill Achievement<br>Award</div>

        <div class="presented-to">Proudly Presented To</div>
        <div class="recipient-name">{{ $req->sender->name }}</div>

        <div class="cert-body">
            This certificate is awarded in recognition of successfully completing
            a skill swap on the <strong>SkillSwap</strong> platform.
            Under the guidance of <strong>{{ $req->receiver->name }}</strong>,
            the recipient has demonstrated dedication, curiosity, and commitment to
            learning the skill of
        </div>

        <div class="skill-badge">
            ◈ &nbsp;{{ $req->skill->name }}
        </div>

        <!-- Bottom row -->
        <div class="cert-bottom">

            <!-- Instructor signature -->
            <div class="sig-block">
                <div class="sig-name">{{ $req->receiver->name }}</div>
                <div class="sig-line"></div>
                <div class="sig-title">Instructor / Skill Provider</div>
            </div>

            <!-- Seal -->
            <div class="cert-seal">
                <div class="cert-seal-icon">🏅</div>
                <div class="cert-seal-text">Verified</div>
            </div>

            <!-- Date & ID -->
            <div class="cert-id-block">
                <div class="cert-date-label">Date of Completion</div>
                <div class="cert-date-value">{{ $req->updated_at->format('F j, Y') }}</div>
                <div class="cert-id-label">Certificate ID</div>
                <div class="cert-id-value">SS-{{ strtoupper(substr(md5($req->id . $req->sender_id . $req->skill_id), 0, 12)) }}</div>
            </div>

        </div>

    </div>
</div>

</body>
</html>
