<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'save') {
    header('Content-Type: application/json');
    require_once 'db.php';

    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);

    if (!$data) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
        exit;
    }

    $summary = sprintf(
        "Place: %s | Date: %s | Time: %s | Transpo: %s",
        $data['place'] ?? 'Not specified',
        $data['date'] ?? 'Not specified',
        $data['time'] ?? 'Not specified',
        $data['transpo'] ?? 'Not specified'
    );

    $invitation_id = 1;

    try {
        $stmt = $conn->prepare("INSERT INTO response (invitation_id, response) VALUES (?, ?)");
        $stmt->bind_param("is", $invitation_id, $summary);
        $stmt->execute();
        $stmt->close();
        echo json_encode(['status' => 'ok']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>date invitation para sau buseng ♡</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400;1,600&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Parisienne&family=Playfair+Display:ital,wght@0,500;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --deep-burgundy: #722F37;
            --wine-red: #800020;
            --dark-merlot: #4A1728;
            --champagne: #C6A46A;
            --dusty-rose: #d9a7a0;
            --warm-ivory: #F7EBDD;
            --parchment: #EAD8B5;
            --parchment-edge: #c7a97b;
            --warm-brown: #76543A;
            --dark-walnut: #4A3025;
            --seal-red: #7d171c;
            --glass: rgba(74, 23, 40, 0.84);
            --border: rgba(198, 164, 106, 0.45);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Libre Baskerville', 'Cormorant Garamond', serif;
            background:
                radial-gradient(ellipse at 50% 35%, rgba(128, 0, 32, 0.42), rgba(42, 8, 19, 0.92) 78%),
                linear-gradient(180deg, var(--deep-burgundy) 0%, var(--wine-red) 48%, var(--dark-merlot) 100%);
            color: var(--warm-ivory);
            min-height: 100dvh;
            overflow-x: hidden;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: clamp(20px, 5vw, 44px) clamp(16px, 4vw, 36px);
            position: relative;
        }

        .theater-curtains {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background:
                radial-gradient(circle at 50% 52%, rgba(114, 47, 55, 0.35), rgba(26, 5, 12, 0.86) 72%),
                repeating-linear-gradient(
                    90deg,
                    rgba(74, 23, 40, 0.35) 0px,
                    rgba(128, 0, 32, 0.18) 32px,
                    rgba(34, 6, 15, 0.45) 64px
                );
        }

        .cream-stage-frame {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            filter: drop-shadow(0 14px 28px rgba(14, 3, 7, 0.55));
        }

        #fireflyCanvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 2;
        }

        .lower-decor {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            height: 105px;
            pointer-events: none;
            z-index: 2;
            overflow: hidden;
        }

        .petal {
            position: absolute;
            bottom: 14px;
            width: 14px;
            height: 9px;
            border-radius: 100% 0 100% 0;
            background: radial-gradient(circle at 30% 30%, #a53846, var(--wine-red));
            border: 1px solid rgba(198, 164, 106, 0.25);
            opacity: 0.65;
        }

        .floral-ornament {
            position: absolute;
            bottom: 14px;
            left: 50%;
            transform: translateX(-50%);
            width: min(320px, 78vw);
            opacity: 0.45;
        }

        .page-shell {
            position: relative;
            z-index: 3;
            width: 100%;
            max-width: 550px;
            transition: opacity 1.1s ease, transform 1.1s ease;
        }

        .page-shell.fading-out {
            opacity: 0;
            transform: scale(0.97) translateY(10px);
            pointer-events: none;
        }

        .stage {
            position: relative;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .screen {
            display: none;
            width: 100%;
            background: var(--glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: clamp(1.5rem, 5vw, 2.4rem) clamp(1.25rem, 4.5vw, 2rem);
            text-align: center;
            box-shadow:
                0 25px 60px rgba(18, 4, 9, 0.65),
                inset 0 0 0 6px rgba(234, 216, 181, 0.05),
                inset 0 0 0 7px rgba(198, 164, 106, 0.2);
            opacity: 0;
            transform: translateY(16px) scale(0.98);
            transition: opacity 0.55s ease, transform 0.55s ease;
        }

        .screen.active {
            display: block;
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* NEW: dahan-dahang fade out ng envelope screen bago lumipat */
        .screen.active.leaving {
            opacity: 0;
            transform: translateY(-10px) scale(0.98);
            transition: opacity 1.6s ease, transform 1.6s ease;
            pointer-events: none;
        }

        h2 {
            font-family: 'Playfair Display', 'Cormorant Garamond', serif;
            color: var(--parchment);
            font-weight: 500;
            line-height: 1.3;
        }

        p.message {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.18rem, 3.1vw, 1.38rem);
            line-height: 1.72;
            color: var(--warm-ivory);
            margin-bottom: 1.6rem;
        }

        .italic-soft {
            font-family: 'Parisienne', 'Cormorant Garamond', cursive;
            font-size: clamp(1.65rem, 4.5vw, 2.15rem);
            color: var(--parchment);
        }

        .btn {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            font-style: italic;
            font-size: 1.12rem;
            padding: 0.78rem 1.75rem;
            border-radius: 8px;
            border: 1px solid var(--champagne);
            background: linear-gradient(155deg, var(--warm-ivory), var(--parchment));
            color: var(--dark-walnut);
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            box-shadow: 0 8px 20px rgba(18, 4, 9, 0.38);
            max-width: 100%;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(198, 164, 106, 0.25);
        }

        .btn-outline {
            background: rgba(74, 23, 40, 0.45);
            color: var(--parchment);
            border: 1px solid rgba(198, 164, 106, 0.55);
            box-shadow: none;
        }

        .btn-group {
            display: flex;
            gap: 0.85rem;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            min-height: 58px;
        }

        #noBtn {
            position: relative;
            transition: transform 0.18s ease;
        }

        .heartbeat {
            display: inline-block;
            font-size: 2.1rem;
            margin-bottom: 0.85rem;
            animation: beat 1.1s infinite;
        }

        @keyframes beat {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.18); }
            45% { transform: scale(1); }
            65% { transform: scale(1.14); }
        }

        .typing-cursor::after {
            content: '|';
            animation: blink 0.8s infinite;
            color: var(--champagne);
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }

        .big-heart {
            font-size: 3.6rem;
            display: inline-block;
            animation: growHeart 1.2s ease forwards;
            margin-bottom: 0.7rem;
        }

        @keyframes growHeart {
            0% { transform: scale(0.3); opacity: 0; }
            60% { transform: scale(1.3); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* ==========================================================
           CREAM SAMPLE ENVELOPE + SLANTED CRUMPLED LETTER OVERLAY
           ========================================================== */
        .envelope-stage {
            position: relative;
            width: min(335px, 88vw);
            height: 320px;
            margin: 0.75rem auto 1.1rem;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            cursor: pointer;
            perspective: 1200px;
        }

        .envelope-back-tilt {
            position: absolute;
            bottom: 18px;
            width: 92%;
            height: 192px;
            background: linear-gradient(160deg, #d7be94, #b59668);
            border: 1px solid rgba(118, 84, 58, 0.35);
            border-radius: 6px;
            transform: rotate(-3.5deg) translateX(-4px);
            box-shadow: 0 14px 30px rgba(18, 4, 9, 0.5);
            z-index: 1;
        }

        .envelope-top-peak {
            position: absolute;
            bottom: 145px;
            width: 82%;
            height: 92px;
            background: linear-gradient(180deg, #f3e6cc, #d5ba8f);
            clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
            transform: translateY(28px);
            opacity: 0.35;
            z-index: 2;
            transition: transform 0.8s ease, opacity 0.6s ease;
        }

        .envelope-stage.opening .envelope-top-peak {
            transform: translateY(-20px);
            opacity: 1;
        }

        /* Crumpled Cream Letter Rising & Resting Slanted On Top of Envelope */
        .letter-sheet {
            position: absolute;
            bottom: 34px;
            width: 84%;
            height: 174px;
            background:
                repeating-linear-gradient(
                    132deg,
                    rgba(118, 84, 58, 0.08) 0px,
                    rgba(255, 252, 246, 0.38) 14px,
                    rgba(74, 48, 37, 0.12) 24px,
                    transparent 38px
                ),
                radial-gradient(circle at 22% 25%, rgba(118, 84, 58, 0.16), transparent 48%),
                linear-gradient(160deg, #fcf4e6, var(--warm-ivory) 60%, #e1cba6);
            color: var(--dark-walnut);
            padding: 1.15rem 1rem;
            border-radius: 3px;
            border: 1px solid rgba(118, 84, 58, 0.36);
            box-shadow:
                0 14px 30px rgba(18, 4, 9, 0.45),
                inset 0 0 24px rgba(118, 84, 58, 0.22);
            z-index: 3;
            transform: translateY(16px) rotate(-1.5deg);
            opacity: 0.5;
            transition: transform 1.2s cubic-bezier(0.22, 1, 0.36, 1) 0.4s, opacity 0.85s ease 0.4s;
        }

        .envelope-stage.opening .letter-sheet {
            transform: translateY(-84px) translateX(8px) rotate(-6.5deg);
            opacity: 1;
            z-index: 6;
        }

        .envelope-stage.closing .letter-sheet {
            transform: translateY(18px) rotate(-1.5deg);
            opacity: 0.2;
            z-index: 3;
            transition: transform 1s ease, opacity 0.75s ease;
        }

        .cream-envelope {
            position: relative;
            width: 100%;
            height: 192px;
            background:
                radial-gradient(circle at 25% 22%, rgba(255, 252, 246, 0.45), transparent 52%),
                linear-gradient(165deg, #f5e8cf, var(--parchment) 56%, #cfb286);
            border: 1px solid rgba(118, 84, 58, 0.34);
            border-radius: 6px;
            box-shadow: 0 20px 44px rgba(18, 4, 9, 0.62);
            z-index: 5;
        }

        .cream-flap-left {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 252, 246, 0.35), rgba(118, 84, 58, 0.16));
            clip-path: polygon(0 0, 56% 56%, 0 100%);
        }

        .cream-flap-right {
            position: absolute;
            inset: 0;
            background: linear-gradient(-135deg, rgba(255, 252, 246, 0.25), rgba(118, 84, 58, 0.22));
            clip-path: polygon(100% 0, 44% 56%, 100% 100%);
        }

        .cream-pocket {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, #ead7b5, #ccb084);
            clip-path: polygon(0 100%, 50% 42%, 100% 100%);
            border-radius: 0 0 6px 6px;
        }

        .wax-seal-wrap {
            position: absolute;
            top: 86px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 7;
            transition: opacity 0.45s ease, transform 0.5s ease;
        }

        .wax-seal-svg {
            width: 74px;
            height: 74px;
            filter: drop-shadow(0 8px 14px rgba(18, 4, 9, 0.5));
        }

        .envelope-stage.opening .wax-seal-wrap {
            opacity: 0;
            transform: translateX(-50%) scale(0.6);
            pointer-events: none;
        }

        .envelope-stage.closing .wax-seal-wrap {
            opacity: 1;
            transform: translateX(-50%) scale(1);
            transition: opacity 0.5s ease 1.2s, transform 0.5s ease 1.2s;
        }

        .reveal-stack {
            position: relative;
            width: min(360px, 90vw);
            margin: 0.4rem auto 1.35rem;
            padding-top: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .parchment-card {
            position: relative;
            z-index: 4;
            width: 100%;
            background:
                repeating-linear-gradient(
                    128deg,
                    rgba(118, 84, 58, 0.07) 0px,
                    rgba(255, 252, 246, 0.35) 18px,
                    rgba(74, 48, 37, 0.1) 30px,
                    transparent 46px
                ),
                radial-gradient(circle at 18% 20%, rgba(118, 84, 58, 0.15), transparent 45%),
                radial-gradient(circle at 85% 78%, rgba(74, 48, 37, 0.18), transparent 50%),
                linear-gradient(160deg, #f7ecd9, var(--parchment) 56%, #dcc59f);
            color: var(--dark-walnut);
            padding: 1.65rem 1.35rem 1.8rem;
            border: 1px solid var(--parchment-edge);
            box-shadow: 0 18px 38px rgba(18, 4, 9, 0.52);
            transform: rotate(-3.5deg);
            clip-path: polygon(
                0% 2%, 6% 0%, 14% 3%, 24% 1%, 36% 3%, 49% 0%, 62% 3%, 75% 1%, 88% 3%, 100% 1%,
                99% 97%, 88% 100%, 74% 97%, 60% 100%, 46% 97%, 32% 100%, 18% 97%, 7% 100%, 0% 98%
            );
            transition: transform 1.05s ease, opacity 0.85s ease;
        }

        .note-tag {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            font-size: 0.98rem;
            color: var(--warm-brown);
            margin-bottom: 0.35rem;
        }

        .parchment-card h2 {
            font-family: 'Playfair Display', serif;
            color: var(--deep-burgundy);
            font-size: clamp(1.22rem, 3.8vw, 1.5rem);
            margin-bottom: 0.45rem;
        }

        .parchment-sub {
            font-size: 0.92rem;
            color: var(--warm-brown);
            margin-bottom: 0.75rem;
            font-weight: 600;
        }

        .parchment-caption {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.18rem;
            font-style: italic;
            color: var(--dark-walnut);
            line-height: 1.48;
        }

        .envelope-base-peek {
            width: min(300px, 84vw);
            height: 72px;
            margin-top: -24px;
            background: linear-gradient(180deg, #ead7b5, #b59668);
            border: 1px solid rgba(118, 84, 58, 0.35);
            border-radius: 0 0 10px 10px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding-bottom: 10px;
        }

        .mini-seal-dot {
            width: 24px;
            height: 24px;
            border-radius: 48% 52% 46% 54%;
            background: radial-gradient(circle at 35% 30%, #c73b42, #7a1419);
            border: 1px solid rgba(247, 235, 221, 0.35);
        }

        .reveal-stack.sealing .parchment-card {
            transform: translateY(68px) scale(0.86) rotate(0deg);
            opacity: 0;
        }

        .options-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.7rem;
            margin: 1.15rem 0;
        }

        @media (max-width: 420px) {
            .options-grid { grid-template-columns: 1fr; }
        }

        .option-card {
            background: rgba(234, 216, 181, 0.08);
            border: 1px solid rgba(198, 164, 106, 0.42);
            color: var(--warm-ivory);
            padding: 0.85rem 0.65rem;
            border-radius: 10px;
            cursor: pointer;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.12rem;
            transition: all 0.25s ease;
        }

        .option-card:hover, .option-card.selected {
            background: rgba(234, 216, 181, 0.22);
            border-color: var(--parchment);
            color: var(--parchment);
            transform: translateY(-2px);
        }

        .input-field {
            width: 100%;
            padding: 0.82rem 0.95rem;
            border-radius: 10px;
            border: 1px solid rgba(198, 164, 106, 0.55);
            background: rgba(42, 8, 19, 0.75);
            color: var(--warm-ivory);
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.12rem;
            margin-top: 0.5rem;
            outline: none;
        }

        .hidden { display: none !important; }

        .summary-box {
            background:
                repeating-linear-gradient(
                    132deg,
                    rgba(118, 84, 58, 0.06) 0px,
                    rgba(255, 252, 246, 0.3) 18px,
                    transparent 36px
                ),
                linear-gradient(160deg, #f7ecd9, var(--parchment) 60%, #dcc59f);
            color: var(--dark-walnut);
            border-radius: 10px;
            padding: 1.1rem 1.25rem;
            text-align: left;
            margin: 0.9rem 0 1.1rem;
            border-left: 5px solid var(--seal-red);
        }

        .summary-item {
            margin-bottom: 0.42rem;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.14rem;
            word-break: break-word;
        }

        .summary-item strong { color: var(--deep-burgundy); }

        .closing-note {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            font-size: clamp(1.12rem, 3.2vw, 1.28rem);
            line-height: 1.58;
            color: var(--parchment);
            margin-bottom: 1.1rem;
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 1s ease, transform 1s ease;
        }

        .closing-note.show {
            opacity: 1;
            transform: translateY(0);
        }

        .goodbye-screen {
            position: fixed;
            inset: 0;
            z-index: 5;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 1.2s ease;
        }

        .goodbye-screen.active {
            opacity: 1;
            pointer-events: auto;
        }

        .burst-particle {
            position: fixed;
            pointer-events: none;
            z-index: 99;
            font-size: 1.2rem;
            animation: burstOut 1.15s ease-out forwards;
        }

        @keyframes burstOut {
            0% { transform: translate(0, 0) scale(0.5); opacity: 1; }
            100% { transform: translate(var(--tx), var(--ty)) scale(1.25); opacity: 0; }
        }
    </style>
</head>
<body>

    <div class="theater-curtains" aria-hidden="true"></div>

    <svg class="cream-stage-frame" viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="creamFabric" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#fbf3e6"/>
                <stop offset="52%" stop-color="#EAD8B5"/>
                <stop offset="100%" stop-color="#bfa174"/>
            </linearGradient>
            <linearGradient id="goldTie" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#9e7b45"/>
                <stop offset="50%" stop-color="#e5cb9b"/>
                <stop offset="100%" stop-color="#8b6935"/>
            </linearGradient>
        </defs>

        <path d="M0 0 L280 0 Q190 360 115 475 Q225 650 305 900 L0 900 Z" fill="url(#creamFabric)" opacity="0.93"/>
        <path d="M72 0 Q60 450 54 900 M142 0 Q118 450 132 900 M210 0 Q155 445 212 900" stroke="rgba(118,84,58,0.28)" stroke-width="5" fill="none"/>
        <rect x="86" y="458" width="112" height="26" rx="12" transform="rotate(-12 142 471)" fill="url(#goldTie)"/>

        <path d="M1440 0 L1160 0 Q1250 360 1325 475 Q1215 650 1135 900 L1440 900 Z" fill="url(#creamFabric)" opacity="0.93"/>
        <path d="M1368 0 Q1380 450 1386 900 M1298 0 Q1322 450 1308 900 M1230 0 Q1285 445 1228 900" stroke="rgba(118,84,58,0.28)" stroke-width="5" fill="none"/>
        <rect x="1242" y="458" width="112" height="26" rx="12" transform="rotate(12 1298 471)" fill="url(#goldTie)"/>

        <path d="M0 0 L1440 0 L1440 82 Q1260 220 1080 68 Q900 232 720 72 Q540 232 360 68 Q180 220 0 82 Z" fill="url(#creamFabric)" opacity="0.96"/>
        <path d="M0 82 Q180 220 360 68 Q540 232 720 72 Q900 232 1080 68 Q1260 220 1440 82" stroke="#C6A46A" stroke-width="4" fill="none"/>
    </svg>

    <canvas id="fireflyCanvas"></canvas>

    <div class="lower-decor" aria-hidden="true">
        <div class="petal" style="left: 14%; transform: rotate(-18deg);"></div>
        <div class="petal" style="left: 25%; bottom: 22px; transform: rotate(28deg);"></div>
        <div class="petal" style="left: 74%; bottom: 18px; transform: rotate(-32deg);"></div>
        <div class="petal" style="left: 86%; transform: rotate(15deg);"></div>
        <svg class="floral-ornament" viewBox="0 0 320 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 20 Q88 8 160 20 Q232 32 304 20" stroke="#C6A46A" stroke-width="1.2"/>
            <circle cx="160" cy="20" r="4" fill="#C6A46A"/>
            <path d="M144 20 Q152 10 160 20 Q168 30 176 20" stroke="#C6A46A" stroke-width="1.1"/>
        </svg>
    </div>

    <div class="page-shell" id="mainShell">
        <div class="stage" id="mainStage">
            <!-- 1. Landing Page -->
            <div class="screen active" id="screen-landing">
                <p class="message">
                    hiii! so, uhm... HAHAHA. it took me a while to do this kasi sobrang nahihiya ako, but here i am. 😭
                </p>
                <button class="btn" onclick="goToScreen('screen-intro')">may sasabihin ako...</button>
            </div>

            <!-- 2. First Interaction -->
            <div class="screen" id="screen-intro">
                <p class="italic-soft" style="margin-bottom: 1.8rem;">anooo kasiiii...</p>
                <button class="btn" onclick="startQuestion()">wait lang, kinakabahan ako huhu</button>
            </div>

            <!-- 3. Typing + Heartbeat + Question -->
            <div class="screen" id="screen-question">
                <div class="heartbeat">🤍</div>
                <p class="message typing-cursor" id="questionText" style="min-height: 3.5rem;"></p>
                <div class="btn-group hidden" id="questionButtons">
                    <button class="btn" id="yesBtn" onclick="sayYes()">yes na yes 4 u!</button>
                    <button class="btn btn-outline" id="noBtn">ayoko nga</button>
                </div>
            </div>

            <!-- 4. The Yes Moment -->
            <div class="screen" id="screen-yes">
                <div class="big-heart">💖</div>
                <p class="message" style="margin-bottom: 0.8rem;">dapat lang! (kasi iiyak aq kapag hindi)</p>
                <p class="italic-soft" id="yesFollowup" style="opacity: 0; transition: opacity 1s ease; margin-bottom: 1.8rem;">
                    (sheeeeeet! pumayag sha omg lang!)
                </p>
                <button class="btn" onclick="goToScreen('screen-envelope')">YOWN!</button>
            </div>

            <!-- 5. Cream Vintage Envelope + Slanted Crumpled Letter -->
            <div class="screen" id="screen-envelope">
                <p class="italic-soft" style="margin-bottom: 0.45rem;">open mo na, baby</p>
                <div class="envelope-stage" id="envelopeStage" onclick="openVintageEnvelope()">
                    <div class="envelope-back-tilt"></div>
                    <div class="envelope-top-peak"></div>
                    <div class="letter-sheet">
                        <div class="italic-soft" style="color: var(--deep-burgundy); font-size: 1.45rem;">daaaaarling,</div>
                        <div class="parchment-caption" style="font-size: 0.98rem;">isang lakas ng loob mula sa'kin, at isang date sana from u</div>
                    </div>
                    <div class="cream-envelope">
                        <div class="cream-flap-left"></div>
                        <div class="cream-flap-right"></div>
                        <div class="cream-pocket"></div>
                        <div class="wax-seal-wrap">
                            <svg class="wax-seal-svg" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <radialGradient id="waxGloss" cx="35%" cy="30%" r="68%">
                                        <stop offset="0%" stop-color="#c93e45"/>
                                        <stop offset="55%" stop-color="#8b1b21"/>
                                        <stop offset="100%" stop-color="#490a0e"/>
                                    </radialGradient>
                                </defs>
                                <path d="M50 8 C61 7 69 13 77 16 C86 20 91 29 92 39 C93 50 96 59 90 68 C85 77 79 86 69 90 C60 94 52 95 42 92 C32 89 22 86 16 77 C10 68 7 58 9 48 C11 37 11 26 20 19 C28 13 39 9 50 8 Z" fill="url(#waxGloss)" stroke="#4c090d" stroke-width="2"/>
                                <circle cx="50" cy="50" r="26" stroke="rgba(247,235,221,0.34)" stroke-width="1.6" stroke-dasharray="3 3"/>
                                <path d="M50 34 C56 34 61 39 61 45 C61 54 50 63 50 63 C50 63 39 54 39 45 C39 39 44 34 50 34 Z" fill="rgba(247,235,221,0.72)"/>
                                <circle cx="34" cy="30" r="2.2" fill="rgba(247,235,221,0.45)"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 6. Slanted Crumpled Parchment Card Resting On Top of Envelope -->
            <div class="screen" id="screen-polaroid">
                <div class="reveal-stack">
                    <div class="parchment-card">
                        <div class="note-tag">for u</div>
                        <h2>an invitation to landi u (respectfully)</h2>
                        <p class="parchment-sub">para sau my crushiecakes! <3 </p>
                        <p class="parchment-caption">so ayun, officially invited ka na to spend a little time w me. AHAHAHAHA sana bukal sa loob mo 'to ha!</p>
                    </div>
                    <div class="envelope-base-peek">
                        <div class="mini-seal-dot"></div>
                    </div>
                </div>
                <button class="btn" onclick="goToScreen('screen-plan-1')">planuhin mo na</button>
            </div>

            <!-- 7. Date Planner Q1 -->
            <div class="screen" id="screen-plan-1">
                <h2 style="font-size: clamp(1.18rem, 3.6vw, 1.4rem); margin-bottom: 0.4rem;">so, saan mo gusto? pili ka na. 👀</h2>
                <div class="options-grid">
                    <div class="option-card" onclick="selectPlace(this, 'Binondo date')">binondo date</div>
                    <div class="option-card" onclick="selectPlace(this, 'Museum date')">museum date</div>
                    <div class="option-card" onclick="selectPlace(this, 'Surprise me!')">surprise me!</div>
                    <div class="option-card" onclick="selectPlace(this, 'Custom')">may naisip me!</div>
                </div>
                <input type="text" id="customPlaceInput" class="input-field hidden" placeholder="spill! saan mo gusto?">
                <div style="margin-top: 1.3rem;">
                    <button class="btn" onclick="nextToTime()">next mo na baby</button>
                </div>
            </div>

            <!-- 8. Date Planner Q2 -->
            <div class="screen" id="screen-plan-2">
                <h2 style="font-size: clamp(1.18rem, 3.6vw, 1.4rem); margin-bottom: 0.4rem;">pick a time that works for u, baby. 😉</h2>
                <p style="font-size: 0.9rem; color: var(--dusty-rose); margin-bottom: 1rem;">walang pressure, ikaw bahala sa schedule mo!</p>
                <div style="text-align: left; margin-bottom: 0.8rem;">
                    <label style="font-size: 0.9rem; color: var(--parchment);">Preferred Date</label>
                    <input type="date" id="datePicker" class="input-field">
                </div>
                <div style="text-align: left;">
                    <label style="font-size: 0.9rem; color: var(--parchment);">Preferred Time</label>
                    <input type="time" id="timePicker" class="input-field">
                </div>
                <div style="margin-top: 1.4rem;">
                    <button class="btn" onclick="nextToTranspo()">next ulit hihi</button>
                </div>
            </div>

            <!-- 9. Date Planner Q3 -->
            <div class="screen" id="screen-plan-3">
                <h2 style="font-size: clamp(1.22rem, 3.8vw, 1.45rem); margin-bottom: 0.4rem;">watchu like?</h2>
                <p style="font-size: 0.9rem; color: var(--dusty-rose); margin-bottom: 1rem;">anong trip mong transpo natin?</p>
                <div class="options-grid">
                    <div class="option-card" onclick="selectTranspo(this, 'Commute together')">commute</div>
                    <div class="option-card" onclick="selectTranspo(this, 'Grab')">take a grab</div>
                </div>
                <div style="margin-top: 1.4rem;">
                    <button class="btn" onclick="submitPlan()">sure na talaga 'to</button>
                </div>
            </div>

            <!-- 10. Final Summary + Closing Remarks -->
            <div class="screen" id="screen-final">
                <p class="italic-soft typing-cursor" id="finalTyping" style="margin-bottom: 0.6rem; min-height: 2.2rem;"></p>

                <div class="hidden" id="finalSummaryWrap">
                    <div class="summary-box">
                        <div class="summary-item"><strong>Destination:</strong> <span id="sumPlace"></span></div>
                        <div class="summary-item"><strong>Date:</strong> <span id="sumDate"></span></div>
                        <div class="summary-item"><strong>Time:</strong> <span id="sumTime"></span></div>
                        <div class="summary-item"><strong>Transportation:</strong> <span id="sumTranspo"></span></div>
                    </div>

                    <p class="closing-note" id="closingNote">
                        "well, that's settled! HAHAHA. i guess we're really doing this. thank you for saying yes and making time for me. looking forward to seeing u, so bawal na mag-back out ha? charot. see u soon! ♡"
                    </p>

                    <div class="reveal-stack" id="closingStack" style="margin-top: 0;">
                        <div class="parchment-card" style="padding: 0.85rem 1rem;">
                            <div class="note-tag" style="margin-bottom: 0;">date confirmed</div>
                        </div>
                        <div class="envelope-base-peek">
                            <div class="mini-seal-dot"></div>
                        </div>
                    </div>

                    <button class="btn" onclick="sealAndClose()">fold &amp; close mo na lang ulit hihi</button>
                </div>
            </div>
        </div>
    </div>

    <div class="goodbye-screen" id="goodbyeScreen">
        <div class="mini-seal-dot" style="width: 34px; height: 34px; margin-bottom: 0.9rem;"></div>
        <p class="italic-soft" style="font-size: 2.1rem; margin-bottom: 0.5rem;">sealed na, bawal na bawiin! ♡</p>
        <p class="message" style="font-size: 1.12rem; margin-bottom: 1.6rem;">see u soon! xoxo </p>
        <button class="btn btn-outline" onclick="reopenInvite()">open mo na lang ulit, baby</button>
    </div>

    <script>
        const canvas = document.getElementById('fireflyCanvas');
        const ctx = canvas.getContext('2d');
        let w, h, fireflies = [];

        function resizeCanvas() {
            w = canvas.width = window.innerWidth;
            h = canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        class Firefly {
            constructor() { this.reset(true); }
            reset(initial = false) {
                this.x = Math.random() * w;
                this.y = initial ? Math.random() * h : h + 20;
                this.vx = (Math.random() - 0.5) * 0.65;
                this.vy = -(0.25 + Math.random() * 0.55);
                this.phase = Math.random() * Math.PI * 2;
                this.speed = 0.02 + Math.random() * 0.03;
                this.trail = [];
            }
            update() {
                this.phase += this.speed;
                this.x += this.vx + Math.cos(this.phase) * 0.35;
                this.y += this.vy + Math.sin(this.phase * 0.7) * 0.25;
                this.trail.push({ x: this.x, y: this.y });
                if (this.trail.length > 10) this.trail.shift();
                if (this.y < -30 || this.x < -40 || this.x > w + 40) this.reset(false);
            }
            draw() {
                const glow = 0.45 + 0.55 * Math.sin(this.phase * 2.2);
                for (let i = 0; i < this.trail.length; i++) {
                    const pt = this.trail[i];
                    const ratio = (i + 1) / this.trail.length;
                    ctx.beginPath();
                    ctx.arc(pt.x, pt.y, ratio * 2.6, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(234, 213, 181, ${ratio * 0.24 * glow})`;
                    ctx.fill();
                }
                const grad = ctx.createRadialGradient(this.x, this.y, 0.5, this.x, this.y, 12);
                grad.addColorStop(0, `rgba(247, 235, 221, ${0.95 * glow})`);
                grad.addColorStop(0.45, `rgba(198, 164, 106, ${0.42 * glow})`);
                grad.addColorStop(1, 'rgba(198, 164, 106, 0)');
                ctx.beginPath();
                ctx.arc(this.x, this.y, 12, 0, Math.PI * 2);
                ctx.fillStyle = grad;
                ctx.fill();
            }
        }

        const fireflyCount = window.innerWidth < 600 ? 18 : 30;
        for (let i = 0; i < fireflyCount; i++) fireflies.push(new Firefly());

        function animateFireflies() {
            ctx.clearRect(0, 0, w, h);
            fireflies.forEach(f => { f.update(); f.draw(); });
            requestAnimationFrame(animateFireflies);
        }
        animateFireflies();

        const state = { place: '', date: '', time: '', transpo: '' };

        // UPDATED: tinanggal din yung 'leaving' class para malinis sa susunod na screen
        function goToScreen(id) {
            document.querySelectorAll('.screen').forEach(s => s.classList.remove('active', 'leaving'));
            document.getElementById(id).classList.add('active');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function typeText(el, text, speed, callback) {
            el.textContent = '';
            let i = 0;
            const timer = setInterval(() => {
                el.textContent += text.charAt(i);
                i++;
                if (i >= text.length) {
                    clearInterval(timer);
                    el.classList.remove('typing-cursor');
                    if (callback) callback();
                }
            }, speed);
        }

        function startQuestion() {
            goToScreen('screen-question');
            const qEl = document.getElementById('questionText');
            qEl.classList.add('typing-cursor');
            document.getElementById('questionButtons').classList.add('hidden');
            setTimeout(() => {
                typeText(qEl, 'so, pwede ba kitang ayain on a date? 🥹', 55, () => {
                    document.getElementById('questionButtons').classList.remove('hidden');
                });
            }, 600);
        }

        const noBtn = document.getElementById('noBtn');
        const noMessages = [
            "sure ka na?",
            "hala, bawal yan",
            "think again 😭",
            "nope, try again",
            "hindi pwede yan!",
            "pindutin mo na yung yes"
        ];
        function moveNoButton() {
            const x = (Math.random() - 0.5) * 140;
            const y = (Math.random() - 0.5) * 90;
            noBtn.style.transform = `translate(${x}px, ${y}px)`;
            noBtn.textContent = noMessages[Math.floor(Math.random() * noMessages.length)];
        }
        noBtn.addEventListener('mouseover', moveNoButton);
        noBtn.addEventListener('touchstart', (e) => { e.preventDefault(); moveNoButton(); });

        function sparkleBurst(symbols = ['✦', '♡', '✧', '🤍']) {
            for (let i = 0; i < 28; i++) {
                const p = document.createElement('div');
                p.className = 'burst-particle';
                p.textContent = symbols[Math.floor(Math.random() * symbols.length)];
                p.style.left = '50vw';
                p.style.top = '50vh';
                p.style.setProperty('--tx', (Math.random() - 0.5) * 80 + 'vw');
                p.style.setProperty('--ty', (Math.random() - 0.5) * 80 + 'vh');
                document.body.appendChild(p);
                setTimeout(() => p.remove(), 1250);
            }
        }

        function sayYes() {
            sparkleBurst();
            goToScreen('screen-yes');
            setTimeout(() => {
                document.getElementById('yesFollowup').style.opacity = '1';
            }, 900);
        }

        // UPDATED: mas matagal ang pagbabasa, tapos dahan-dahang fade out
        let envelopeOpened = false;
        function openVintageEnvelope() {
            if (envelopeOpened) return; // para hindi mag-double click
            envelopeOpened = true;

            const stage = document.getElementById('envelopeStage');
            stage.classList.remove('closing');
            stage.classList.add('opening');
            sparkleBurst(['♡', '✦', '🤍']);

            // 4.8s: tapos na mabasa, simulang mag-fade out (1.6s na smooth fade)
            setTimeout(() => {
                document.getElementById('screen-envelope').classList.add('leaving');
            }, 4800);

            // 6.4s: lipat na sa next screen
            setTimeout(() => goToScreen('screen-polaroid'), 6400);
        }

        function selectPlace(el, val) {
            document.querySelectorAll('#screen-plan-1 .option-card').forEach(c => c.classList.remove('selected'));
            el.classList.add('selected');
            state.place = val;
            const customInput = document.getElementById('customPlaceInput');
            if (val === 'Custom') {
                customInput.classList.remove('hidden');
                customInput.focus();
            } else {
                customInput.classList.add('hidden');
            }
        }

        function nextToTime() {
            if (!state.place) return alert('pili ka muna ng gusto mong place 👀');
            if (state.place === 'Custom') {
                const v = document.getElementById('customPlaceInput').value.trim();
                if (!v) return alert('lagay mo muna kung saan mo gusto! 💭');
                state.place = v;
            }
            goToScreen('screen-plan-2');
        }

        function nextToTranspo() {
            const d = document.getElementById('datePicker').value;
            const t = document.getElementById('timePicker').value;
            if (!d || !t) return alert('pili ka muna ng date at time mo 😉');
            state.date = d;
            state.time = t;
            goToScreen('screen-plan-3');
        }

        function selectTranspo(el, val) {
            document.querySelectorAll('#screen-plan-3 .option-card').forEach(c => c.classList.remove('selected'));
            el.classList.add('selected');
            state.transpo = val;
        }

        function submitPlan() {
            if (!state.transpo) return alert('pili ka muna ng preferred transpo mo!');

            fetch('index.php?action=save', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(state)
            }).catch(() => {});

            const [hr, min] = state.time.split(':');
            const hNum = parseInt(hr, 10);
            const ampm = hNum >= 12 ? 'PM' : 'AM';
            const h12 = hNum % 12 || 12;

            document.getElementById('sumPlace').textContent = state.place;
            document.getElementById('sumDate').textContent = state.date;
            document.getElementById('sumTime').textContent = `${h12}:${min} ${ampm}`;
            document.getElementById('sumTranspo').textContent = state.transpo;

            goToScreen('screen-final');
            const ft = document.getElementById('finalTyping');
            ft.classList.add('typing-cursor');

            setTimeout(() => {
                typeText(ft, "totoo na 'to. omg! 😭", 75, () => {
                    document.getElementById('finalSummaryWrap').classList.remove('hidden');
                    sparkleBurst(['♡', '✦', '🤍']);
                    setTimeout(() => {
                        document.getElementById('closingNote').classList.add('show');
                    }, 350);
                });
            }, 500);
        }

        function sealAndClose() {
            const stack = document.getElementById('closingStack');
            stack.classList.add('sealing');

            setTimeout(() => {
                document.getElementById('mainShell').classList.add('fading-out');
                document.getElementById('goodbyeScreen').classList.add('active');
            }, 1450);
        }

        function reopenInvite() {
            document.getElementById('goodbyeScreen').classList.remove('active');
            document.getElementById('closingStack').classList.remove('sealing');
            document.getElementById('mainShell').classList.remove('fading-out');
        }
    </script>
</body>
</html>