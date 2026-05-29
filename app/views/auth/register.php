<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Daftar Akun - BlueBank' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f0f4ff; min-height: 100vh; display: flex; align-items: stretch; }
        .auth-layout { display: grid; grid-template-columns: 1fr 1fr; min-height: 100vh; width: 100%; }

        .auth-left {
            background: linear-gradient(135deg, #060e1f 0%, #0d2461 55%, #1a3a8f 100%);
            padding: 52px 56px; display: flex; flex-direction: column;
            justify-content: space-between; position: relative; overflow: hidden;
        }
        .auth-left::before {
            content: ''; position: absolute; top: -100px; right: -100px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(59,130,246,0.16) 0%, transparent 65%); border-radius: 50%;
        }
        .auth-left::after {
            content: ''; position: absolute; bottom: -80px; left: -80px;
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(99,102,241,0.13) 0%, transparent 65%); border-radius: 50%;
        }
        .auth-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; position: relative; z-index: 2; }
        .auth-brand-logo {
            width: 40px; height: 40px; border-radius: 11px;
            background: linear-gradient(135deg,#2563eb,#1d4ed8);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 20px; box-shadow: 0 4px 12px rgba(37,99,235,0.4);
        }
        .auth-brand span { color: #fff; font-size: 20px; font-weight: 800; }

        .auth-left-body { position: relative; z-index: 2; }
        .auth-steps { margin-bottom: 36px; }
        .auth-step {
            display: flex; align-items: center; gap: 14px;
            padding: 14px 0; border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .auth-step:last-child { border-bottom: none; }
        .step-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: rgba(59,130,246,0.15); color: #60a5fa;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }
        .step-text { color: rgba(255,255,255,0.75); font-size: 14px; font-weight: 500; }
        .step-text strong { color: #fff; display: block; font-size: 15px; margin-bottom: 2px; }

        .auth-left h2 { color: #fff; font-size: 26px; font-weight: 800; margin-bottom: 10px; line-height: 1.3; }
        .auth-left > .auth-left-body > p { color: rgba(255,255,255,0.65); font-size: 15px; line-height: 1.6; }

        .auth-left-footer { position: relative; z-index: 2; display: flex; gap: 12px; flex-wrap: wrap; }
        .auth-trust-badge {
            display: flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.1);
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
            text-decoration: none; margin-bottom: 32px; transition: color 0.2s;
        }
        .auth-back-link:hover { color: #2563eb; }
        .auth-box h2 { font-size: 28px; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
        .auth-box > p { color: #64748b; font-size: 14px; margin-bottom: 28px; }
        .auth-box > p a { color: #2563eb; font-weight: 600; }

        .flash-msg { padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 14px; }
        .flash-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 7px; }
        .form-input {
            width: 100%; padding: 13px 16px;
            border: 1.5px solid #e2e8f0; border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px;
            color: #0f172a; background: #f8fafc; transition: all 0.2s; outline: none;
        }
        .form-input:focus { border-color: #2563eb; background: #fff; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }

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

        .auth-security {
            text-align: center; margin-top: 18px;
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
            <h2>Mulai Perjalanan<br>Finansialmu!</h2>
            <p style="margin-bottom:32px;">Daftar sekarang dan dapatkan kartu kredit impianmu dengan proses yang mudah dan cepat berbasis AI.</p>
            <div class="auth-steps">
                <div class="auth-step">
                    <div class="step-icon"><i class="fa-solid fa-user-plus"></i></div>
                    <div class="step-text"><strong>Buat Akun</strong>Isi data diri Anda</div>
                </div>
                <div class="auth-step">
                    <div class="step-icon"><i class="fa-solid fa-calculator"></i></div>
                    <div class="step-text"><strong>Simulasi Skor</strong>Cek kelayakan kredit Anda</div>
                </div>
                <div class="auth-step">
                    <div class="step-icon"><i class="fa-solid fa-credit-card"></i></div>
                    <div class="step-text"><strong>Ajukan Kartu</strong>Proses persetujuan cepat</div>
                </div>
            </div>
        </div>
        <div class="auth-left-footer">
            <div class="auth-trust-badge"><i class="fa fa-shield-alt"></i> SSL Encrypted</div>
            <div class="auth-trust-badge"><i class="fa fa-lock"></i> Data Aman</div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-box">
            <a href="<?= BASE_URL ?>/" class="auth-back-link">
                <i class="fa fa-arrow-left"></i> Kembali ke Beranda
            </a>
            <h2>Buat Akun Baru</h2>
            <p>Sudah punya akun? <a href="<?= BASE_URL ?>/auth/login">Login di sini</a></p>

            <?php if ($err = flash('error')): ?>
            <div class="flash-msg flash-error"><i class="fa fa-times-circle"></i> <?= $err ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/auth/register">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-input" placeholder="Nama sesuai KTP" required minlength="3">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" placeholder="email@example.com" required>
                </div>
                <div class="form-group">
                    <label>No. Handphone</label>
                    <input type="tel" name="phone" class="form-input" placeholder="08xxxxxxxxxx" pattern="[0-9]{10,13}" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-input" placeholder="Min. 8 karakter" required minlength="8">
                </div>
                <button type="submit" class="btn-submit">Daftar Sekarang</button>
            </form>
            <p class="auth-security"><i class="fa fa-lock"></i> Keamanan data Anda adalah prioritas kami.</p>
        </div>
    </div>
</div>
</body>
</html>