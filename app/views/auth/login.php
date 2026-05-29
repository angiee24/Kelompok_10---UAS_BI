<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login - BlueBank' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f0f4ff; min-height: 100vh; display: flex; align-items: stretch; }

        .auth-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
            width: 100%;
        }

         
        .auth-left {
            background: linear-gradient(135deg, #060e1f 0%, #0d2461 55%, #1a3a8f 100%);
            padding: 52px 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .auth-left::before {
            content: '';
            position: absolute; top: -120px; right: -120px;
            width: 450px; height: 450px;
            background: radial-gradient(circle, rgba(59,130,246,0.16) 0%, transparent 65%);
            border-radius: 50%;
        }
        .auth-left::after {
            content: '';
            position: absolute; bottom: -80px; left: -80px;
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(99,102,241,0.13) 0%, transparent 65%);
            border-radius: 50%;
        }
        .auth-brand {
            display: flex; align-items: center; gap: 12px;
            text-decoration: none; position: relative; z-index: 2;
        }
        .auth-brand-logo {
            width: 40px; height: 40px; border-radius: 11px;
            background: linear-gradient(135deg,#2563eb,#1d4ed8);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 20px;
            box-shadow: 0 4px 12px rgba(37,99,235,0.4);
        }
        .auth-brand span { color: #fff; font-size: 20px; font-weight: 800; }

        .auth-left-body { position: relative; z-index: 2; }
        .auth-card-preview {
            width: 280px; height: 172px;
            background: linear-gradient(135deg, #1e40af, #1d4ed8);
            border-radius: 18px; padding: 22px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.08);
            transform: rotate(-4deg);
            transition: transform 0.4s ease;
            position: relative; overflow: hidden; margin-bottom: 36px;
        }
        .auth-card-preview::before {
            content: '';
            position: absolute; inset: 0; border-radius: 18px;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, transparent 60%);
        }
        .auth-card-preview:hover { transform: rotate(0deg) scale(1.02); }
        .acp-chip { width: 38px; height: 28px; background: linear-gradient(135deg,#fbbf24,#f59e0b); border-radius: 5px; margin-bottom: 20px; }
        .acp-logo { color: rgba(255,255,255,0.9); font-weight: 800; font-size: 14px; }
        .acp-num { color: #fff; font-family: monospace; font-size: 14px; letter-spacing: 2.5px; margin: 10px 0 8px; }
        .acp-footer { display: flex; justify-content: space-between; color: rgba(255,255,255,0.7); font-size: 11px; }
        .acp-holder { color: rgba(255,255,255,0.9); font-weight: 600; font-size: 11px; letter-spacing: 0.5px; }

        .auth-left h2 { color: #fff; font-size: 28px; font-weight: 800; margin-bottom: 10px; line-height: 1.3; }
        .auth-left p { color: rgba(255,255,255,0.65); font-size: 15px; line-height: 1.6; }

        .auth-left-footer {
            position: relative; z-index: 2;
            display: flex; gap: 16px; flex-wrap: wrap;
        }
        .auth-trust-badge {
            display: flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px; padding: 10px 14px;
            color: rgba(255,255,255,0.75); font-size: 12px; font-weight: 500;
        }
        .auth-trust-badge i { color: #60a5fa; font-size: 14px; }

         
        .auth-right {
            display: flex; align-items: center; justify-content: center;
            padding: 52px 48px; background: #fff;
        }
        .auth-box { width: 100%; max-width: 420px; }
        .auth-back-link {
            display: inline-flex; align-items: center; gap: 8px;
            color: #64748b; font-weight: 600; font-size: 14px;
            text-decoration: none; margin-bottom: 36px; transition: color 0.2s;
        }
        .auth-back-link:hover { color: #2563eb; }
        .auth-box h2 { font-size: 30px; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
        .auth-box > p { color: #64748b; font-size: 14px; margin-bottom: 28px; }
        .auth-box > p a { color: #2563eb; font-weight: 600; }

        .flash-msg { padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 14px; }
        .flash-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .flash-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        .form-input {
            width: 100%; padding: 13px 16px;
            border: 1.5px solid #e2e8f0; border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px;
            color: #0f172a; background: #f8fafc;
            transition: all 0.2s; outline: none;
        }
        .form-input:focus { border-color: #2563eb; background: #fff; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .input-wrap { position: relative; }
        .input-password input { padding-right: 46px; }
        .pass-toggle {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; color: #94a3b8;
            transition: color 0.2s; font-size: 15px;
        }
        .pass-toggle:hover { color: #2563eb; }
        .forgot-link { color: #2563eb; font-weight: 600; font-size: 13px; text-decoration: none; }
        .forgot-link:hover { text-decoration: underline; }

        .btn-submit {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff; border: none; border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px; font-weight: 700; cursor: pointer;
            transition: all 0.3s; box-shadow: 0 6px 20px rgba(37,99,235,0.35);
            margin-top: 4px;
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 10px 28px rgba(37,99,235,0.5); }
        .btn-submit:active { transform: translateY(0); }

        .auth-security {
            text-align: center; margin-top: 20px;
            font-size: 13px; color: #94a3b8;
            display: flex; align-items: center; justify-content: center; gap: 6px;
        }
        .auth-security i { color: #3b82f6; }

        @media (max-width: 768px) {
            .auth-layout { grid-template-columns: 1fr; }
            .auth-left { display: none; }
            .auth-right { padding: 32px 24px; }
        }
    </style>
</head>
<body>
<div class="auth-layout">
    
    <div class="auth-left">
        <a href="<?= BASE_URL ?>/" class="auth-brand">
            <div class="auth-brand-logo">B</div>
            <span>BlueBank</span>
        </a>

        <div class="auth-left-body">
            <div class="auth-card-preview">
                <div class="acp-chip"></div>
                <div class="acp-logo">BlueBank</div>
                <div class="acp-num">4000 1234 5678 9010</div>
                <div class="acp-footer">
                    <span>12/28</span>
                    <span>VISA</span>
                </div>
                <div class="acp-holder">SAHABAT FINANSIAL ANDA</div>
            </div>
            <h2>Selamat Datang<br>Kembali!</h2>
            <p>Login untuk melanjutkan pengajuan atau melihat status aplikasi Anda.</p>
        </div>

        <div class="auth-left-footer">
            <div class="auth-trust-badge"><i class="fa fa-shield-alt"></i> SSL Encrypted</div>
            <div class="auth-trust-badge"><i class="fa fa-lock"></i> Data Aman & Terproteksi</div>
        </div>
    </div>

    
    <div class="auth-right">
        <div class="auth-box">
            <a href="<?= BASE_URL ?>/" class="auth-back-link">
                <i class="fa fa-arrow-left"></i> Kembali ke Beranda
            </a>
            <h2>Login ke Akun Anda</h2>
            <p>Belum punya akun? <a href="<?= BASE_URL ?>/auth/register">Daftar di sini</a></p>

            <?php if ($err = flash('error')): ?>
            <div class="flash-msg flash-error"><i class="fa fa-times-circle"></i> <?= $err ?></div>
            <?php endif; ?>
            <?php if ($suc = flash('success')): ?>
            <div class="flash-msg flash-success"><i class="fa fa-check-circle"></i> <?= $suc ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/auth/login">
                <div class="form-group">
                    <label>Email atau No. Handphone</label>
                    <div class="input-wrap">
                        <input type="text" name="email" class="form-input" placeholder="Masukkan email atau no. handphone" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Password <a href="#" class="forgot-link">Lupa password?</a></label>
                    <div class="input-wrap input-password">
                        <input type="password" name="password" id="passInput" class="form-input" placeholder="Masukkan password" required minlength="8">
                        <button type="button" onclick="togglePass()" class="pass-toggle"><i class="fa fa-eye" id="passIcon"></i></button>
                    </div>
                </div>
                <button type="submit" class="btn-submit">Masuk Sekarang</button>
            </form>

            <p class="auth-security"><i class="fa fa-lock"></i> Keamanan data Anda adalah prioritas kami.</p>
        </div>
    </div>
</div>

<script>
function togglePass() {
    const i = document.getElementById('passInput');
    const ic = document.getElementById('passIcon');
    i.type = i.type === 'password' ? 'text' : 'password';
    ic.className = i.type === 'password' ? 'fa fa-eye' : 'fa fa-eye-slash';
}
</script>
</body>
</html>