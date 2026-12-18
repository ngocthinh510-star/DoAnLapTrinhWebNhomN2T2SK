<?php
declare(strict_types=1);

$baseUrl   = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$error     = $error ?? null;
$username  = $username ?? '';
$csrfField = class_exists('CsrfMiddleware') && method_exists('CsrfMiddleware', 'field')
    ? CsrfMiddleware::field()
    : '<input type="hidden" name="csrf_token" value="' . htmlspecialchars((string) ($_SESSION['csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8') . '>';

$homeUrl = $baseUrl . 'index.php?controller=home&action=index';
$loginAction = $baseUrl . 'index.php?controller=auth&action=login';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#20382d">
    <meta name="description" content="Đăng nhập hệ thống Trung tâm Ngoại ngữ THỦ KHOA.">
    <title>Đăng nhập | THỦ KHOA English</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --forest: #20382d;
            --forest-deep: #172d23;
            --forest-soft: #304e3e;
            --sage: #c5d3c1;
            --sage-light: #e7eee4;
            --cream: #f7f3eb;
            --paper: #fffdf8;
            --sand: #eee7da;
            --gold: #e5c77e;
            --clay: #a77a5c;
            --ink: #26352c;
            --muted: #718076;
            --line: #e6dfd3;
            --danger-bg: #fff0ed;
            --danger: #9f3f32;
            --shadow: 0 28px 80px rgba(24, 48, 36, .13);
        }

        * { box-sizing: border-box; }
        html { min-height: 100%; }
        body {
            margin: 0;
            min-height: 100vh;
            padding: 28px;
            display: grid;
            place-items: center;
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 12%, rgba(197,211,193,.42), transparent 27%),
                radial-gradient(circle at 94% 88%, rgba(229,199,126,.17), transparent 25%),
                var(--cream);
            font-family: "Be Vietnam Pro", "Segoe UI", Tahoma, Arial, sans-serif;
        }

        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }

        .login-shell {
            width: min(1120px, 100%);
            min-height: 660px;
            display: grid;
            grid-template-columns: 1.04fr .96fr;
            overflow: hidden;
            border: 1px solid rgba(230,223,211,.9);
            border-radius: 30px;
            background: var(--paper);
            box-shadow: var(--shadow);
            animation: appear .65s ease both;
        }

        .visual-panel {
            position: relative;
            min-height: 660px;
            overflow: hidden;
            isolation: isolate;
            background: var(--forest);
            color: white;
        }

        .visual-panel::before {
            content: "";
            position: absolute;
            z-index: -1;
            width: 570px;
            height: 570px;
            right: -245px;
            top: -250px;
            border: 1px solid rgba(255,255,255,.17);
            border-radius: 50%;
            box-shadow: 0 0 0 55px rgba(255,255,255,.035), 0 0 0 110px rgba(255,255,255,.025);
        }

        .visual-photo {
            position: absolute;
            inset: 0;
            z-index: -2;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: .57;
        }

        .visual-overlay {
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(180deg, rgba(20,42,31,.28) 0%, rgba(20,42,31,.55) 43%, #172d23 100%);
        }

        .visual-content {
            min-height: 660px;
            padding: 42px 44px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 13px;
            width: fit-content;
        }

        .brand-mark {
            width: 49px;
            height: 49px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            color: var(--sage);
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.17);
            font-size: 1.45rem;
        }

        .brand-name {
            display: block;
            color: white;
            font-size: 1.13rem;
            font-weight: 900;
            letter-spacing: .12em;
            line-height: 1.2;
        }

        .brand-sub {
            display: block;
            margin-top: 4px;
            color: #d6c6a7;
            font-size: .59rem;
            font-weight: 800;
            letter-spacing: .2em;
        }

        .visual-copy { max-width: 500px; padding: 54px 0 70px; }
        .visual-kicker {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 13px;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 999px;
            background: rgba(255,255,255,.1);
            color: #f1e6c8;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .visual-copy h1 {
            max-width: 100%;
            margin: 23px 0 17px;
            color: white;
            font-size: clamp(2.25rem, 3.55vw, 3.35rem);
            line-height: 1.12;
            letter-spacing: -.055em;
            font-weight: 900;
            text-wrap: initial;
        }

        .visual-copy h1 em {
            display: block;
            color: #cbd9c5;
            font-style: normal;
            white-space: nowrap;
        }

        .visual-copy p {
            max-width: 430px;
            margin: 0;
            color: #e1e9df;
            font-size: .94rem;
            line-height: 1.9;
        }

        .visual-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            color: #d1ddcf;
            font-size: .7rem;
        }

        .visual-bottom span { display: inline-flex; align-items: center; gap: 8px; }
        .visual-bottom i { color: var(--gold); font-size: 1rem; }

        .form-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 58px clamp(30px, 5.3vw, 72px);
            background:
                radial-gradient(circle at 100% 0%, rgba(231,238,228,.7), transparent 34%),
                var(--paper);
        }

        .back-home {
            position: absolute;
            top: 30px;
            right: 34px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #66756a;
            font-size: .75rem;
            font-weight: 700;
            transition: color .2s, transform .2s;
        }

        .back-home:hover { color: var(--forest); transform: translateX(-3px); }

        .form-inner { width: 100%; max-width: 390px; margin: 0 auto; }
        .form-mark {
            width: 53px;
            height: 53px;
            display: grid;
            place-items: center;
            margin-bottom: 25px;
            border-radius: 17px;
            background: var(--sage-light);
            color: var(--forest);
            font-size: 1.35rem;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--clay);
            font-size: .67rem;
            font-weight: 900;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .eyebrow::before { content: ""; width: 24px; height: 1px; background: currentColor; }
        .form-inner h2 {
            margin: 12px 0 9px;
            color: var(--forest);
            font-size: clamp(1.85rem, 3vw, 2.35rem);
            font-weight: 900;
            letter-spacing: -.055em;
            line-height: 1.16;
        }

        .intro {
            margin: 0 0 31px;
            color: var(--muted);
            font-size: .84rem;
            line-height: 1.75;
        }

        .alert-error {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin: 0 0 20px;
            padding: 13px 15px;
            border: 1px solid #f0c9c1;
            border-radius: 13px;
            background: var(--danger-bg);
            color: var(--danger);
            font-size: .78rem;
            line-height: 1.6;
        }

        .field { margin-bottom: 19px; }
        .field label {
            display: block;
            margin-bottom: 9px;
            color: #3e4c42;
            font-size: .77rem;
            font-weight: 800;
        }

        .input-wrap { position: relative; }
        .input-wrap > i {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            color: #87958a;
            font-size: 1rem;
            pointer-events: none;
        }

        .field input {
            width: 100%;
            height: 54px;
            padding: 0 47px;
            border: 1px solid #deded2;
            border-radius: 14px;
            outline: none;
            background: #fffefa !important;
            color: var(--ink);
            font-size: .85rem;
            -webkit-text-fill-color: var(--ink);
            transition: border-color .2s, box-shadow .2s, background-color .2s;
        }

        .field input::placeholder { color: #a0a99f; }
        .field input:focus {
            border-color: #8da88f;
            background: #fffefa !important;
            box-shadow: 0 0 0 4px rgba(197,211,193,.38);
        }

        /* Ngăn Chrome tự tô nền xanh khi tự động điền tài khoản/mật khẩu */
        .field input:-webkit-autofill,
        .field input:-webkit-autofill:hover,
        .field input:-webkit-autofill:focus,
        .field input:-webkit-autofill:active {
            -webkit-text-fill-color: var(--ink) !important;
            -webkit-box-shadow: 0 0 0 1000px #fffefa inset !important;
            box-shadow: 0 0 0 1000px #fffefa inset !important;
            transition: background-color 9999s ease-out 0s;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #849187;
            cursor: pointer;
        }

        .password-toggle:hover { background: var(--sage-light); color: var(--forest); }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 1px 0 24px;
            color: var(--muted);
            font-size: .72rem;
        }

        .secure-note { display: inline-flex; align-items: center; gap: 7px; }
        .secure-note i { color: #78947d; font-size: .9rem; }

        .submit-btn {
            width: 100%;
            min-height: 55px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 11px;
            border: 1px solid #182f24;
            border-radius: 999px;
            background: var(--forest);
            color: white;
            font-size: .87rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(32,56,45,.14);
            transition: transform .2s, background .2s, box-shadow .2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            background: var(--forest-soft);
            box-shadow: 0 14px 27px rgba(32,56,45,.2);
        }

        .submit-btn:focus-visible, .password-toggle:focus-visible, .back-home:focus-visible {
            outline: 3px solid rgba(141,168,143,.65);
            outline-offset: 3px;
        }

        .form-foot {
            margin: 25px 0 0;
            padding-top: 20px;
            border-top: 1px solid var(--line);
            color: #879187;
            font-size: .68rem;
            line-height: 1.7;
            text-align: center;
        }

        .form-foot strong { color: #617465; font-weight: 800; }

        @keyframes appear {
            from { opacity: 0; transform: translateY(13px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 850px) {
            body { padding: 18px; }
            .login-shell { grid-template-columns: .9fr 1.1fr; min-height: 610px; }
            .visual-content { min-height: 610px; padding: 32px 28px; }
            .form-panel { padding: 70px 30px 42px; }
            .visual-copy h1 { font-size: clamp(2rem, 4.2vw, 2.8rem); }
            .visual-copy h1 em { white-space: nowrap; }
        }

        @media (max-width: 650px) {
            body { display: block; padding: 0; background: var(--cream); }
            .login-shell {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }
            .visual-panel { min-height: 270px; }
            .visual-content { min-height: 270px; padding: 23px 25px 25px; }
            .brand-mark { width: 43px; height: 43px; border-radius: 14px; }
            .visual-copy { padding: 30px 0 10px; }
            .visual-kicker { font-size: .59rem; padding: 7px 10px; }
            .visual-copy h1 { margin: 13px 0 8px; font-size: clamp(1.65rem, 7.1vw, 2.25rem); }
            .visual-copy h1 em { white-space: nowrap; }
            .visual-copy p { font-size: .75rem; line-height: 1.65; max-width: 350px; }
            .visual-bottom { display: none; }
            .form-panel { flex: 1; padding: 43px 25px 35px; }
            .back-home { top: 18px; right: 22px; font-size: .7rem; }
            .form-mark { margin-bottom: 20px; }
            .intro { margin-bottom: 25px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
<main class="login-shell">
    <section class="visual-panel" aria-label="Giới thiệu Trung tâm Ngoại ngữ THỦ KHOA">
        <img class="visual-photo"
             src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1400&q=85"
             alt="Không gian lớp học với giáo viên và học viên"
             fetchpriority="high">
        <div class="visual-overlay"></div>

        <div class="visual-content">
            <a class="brand" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>" aria-label="Về trang chủ THỦ KHOA">
                <span class="brand-mark"><i class="bi bi-book-half" aria-hidden="true"></i></span>
                <span>
                    <span class="brand-name">THỦ KHOA</span>
                    <span class="brand-sub">ENGLISH EDUCATION</span>
                </span>
            </a>

            <div class="visual-copy">
                <span class="visual-kicker"><i class="bi bi-stars" aria-hidden="true"></i> CÙNG BẠN MỞ RỘNG THẾ GIỚI</span>
                <h1>Tiếng Anh tự tin.<br><em>Tương lai rộng mở.</em></h1>
                <p>Mỗi hành trình học tập đều bắt đầu từ một bước tiến. THỦ KHOA đồng hành cùng bạn xây dựng nền tảng vững chắc và tự tin sử dụng tiếng Anh trong cuộc sống.</p>
            </div>

            <div class="visual-bottom">
                <span><i class="bi bi-check-circle" aria-hidden="true"></i> Lộ trình học phù hợp</span>
                <span><i class="bi bi-shield-check" aria-hidden="true"></i> Không gian học tập tích cực</span>
            </div>
        </div>
    </section>

    <section class="form-panel">
        <a class="back-home" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Về trang chủ
        </a>

        <div class="form-inner">
            <div class="form-mark"><i class="bi bi-person-lock" aria-hidden="true"></i></div>
            <span class="eyebrow">CỔNG THÀNH VIÊN</span>
            <h2>Chào mừng bạn<br>trở lại!</h2>
            <p class="intro">Đăng nhập để tiếp tục hành trình học tập và kết nối cùng THỦ KHOA.</p>

            <?php if (!empty($error)): ?>
                <div class="alert-error" role="alert">
                    <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                    <span><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            <?php endif; ?>

            <form method="POST"
                  action="<?= htmlspecialchars($loginAction, ENT_QUOTES, 'UTF-8') ?>"
                  autocomplete="on">
                <?= $csrfField ?>

                <div class="field">
                    <label for="username">Tên đăng nhập</label>
                    <div class="input-wrap">
                        <i class="bi bi-person" aria-hidden="true"></i>
                        <input type="text"
                               id="username"
                               name="username"
                               value="<?= htmlspecialchars((string) $username, ENT_QUOTES, 'UTF-8') ?>"
                               placeholder="Nhập tên đăng nhập"
                               autocomplete="username"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Mật khẩu</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock" aria-hidden="true"></i>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Nhập mật khẩu"
                               autocomplete="current-password"
                               required>
                        <button class="password-toggle" type="button" id="togglePassword"
                                aria-label="Hiển thị mật khẩu" aria-pressed="false">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <a href="<?= htmlspecialchars($baseUrl . 'index.php?controller=auth&action=forgotPassword', ENT_QUOTES, 'UTF-8') ?>">Quên mật khẩu?</a>
                    <span class="secure-note"><i class="bi bi-shield-lock" aria-hidden="true"></i> Đăng nhập an toàn</span>
                    <span>THỦ KHOA English</span>
                </div>

                <button type="submit" class="submit-btn">
                    Đăng nhập <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </button>
            </form>

            <p class="form-foot">Bạn đang truy cập cổng thành viên của <strong>Trung tâm Ngoại ngữ THỦ KHOA</strong>.</p>
        </div>
    </section>
</main>

<script>
(() => {
    const toggle = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    if (!toggle || !password) return;

    toggle.addEventListener('click', () => {
        const showing = password.type === 'text';
        password.type = showing ? 'password' : 'text';
        toggle.setAttribute('aria-pressed', String(!showing));
        toggle.setAttribute('aria-label', showing ? 'Hiển thị mật khẩu' : 'Ẩn mật khẩu');
        const icon = toggle.querySelector('i');
        if (icon) icon.className = showing ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
})();
</script>
</body>
</html>
