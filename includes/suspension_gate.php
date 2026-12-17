<?php
$siteSuspended = true;
if (!$siteSuspended) {
    return;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Suspended</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            overflow: hidden;
        }

        .suspension-gate {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: grid;
            place-items: center;
            padding: 24px;
            background: rgba(8, 24, 21, .78);
            backdrop-filter: blur(7px);
            -webkit-backdrop-filter: blur(7px);
        }

        .suspension-message {
            width: min(100%, 480px);
            padding: 42px 32px;
            border: 1px solid rgba(255, 255, 255, .7);
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 24px 80px rgba(0, 0, 0, .28);
            text-align: center;
        }

        .suspension-icon {
            display: grid;
            width: 64px;
            height: 64px;
            place-items: center;
            margin: 0 auto 20px;
            border-radius: 50%;
            color: #8a641c;
            background: #fbf3df;
            font-size: 1.65rem;
        }

        .suspension-message h1 {
            margin: 0;
            color: #173c34;
            font-size: clamp(1.25rem, 4vw, 1.65rem);
            font-weight: 700;
            line-height: 1.4;
        }
    </style>
</head>
<body>
    <div class="suspension-gate" role="dialog" aria-modal="true" aria-labelledby="suspension-title">
        <div class="suspension-message" tabindex="-1" autofocus>
            <div class="suspension-icon" aria-hidden="true">
                <i class="bi bi-lock-fill"></i>
            </div>
            <h1 id="suspension-title">Website is suspended untill next activation</h1>
        </div>
    </div>
</body>
</html>
<?php
exit;
