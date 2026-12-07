<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Percetakan Purwa Barokah</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header bar */
        .header {
            background: #fff;
            border-bottom: 1px solid #dde1e7;
            padding: 0 28px;
            height: 54px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .header-icon {
            width: 40px; height: 40px; border-radius: 7px;
            display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;
        }
        .header-icon img { width: 40px; height: 40px; object-fit: contain; }
        .header-subtitle {
            margin-left: 16px;
            padding-left: 16px;
            border-left: 1px solid #dde1e7;
            font-size: .88rem;
            color: #666;
        }        /* Content area */
        .body-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        /* Login card */
        .login-card {
            background: #fff;
            border: 1px solid #dde1e7;
            border-radius: 8px;
            padding: 36px 40px 32px;
            width: 420px;
            max-width: 100%;
        }
        .login-card h1 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1a1a;
            text-align: center;
            margin-bottom: 28px;
        }

        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: .84rem;
            font-weight: 500;
            color: #333;
            margin-bottom: 6px;
        }
        .form-group input[type="text"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: .9rem;
            color: #333;
            background: #fff;
            transition: border .15s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #1e3a5f;
        }

        /* Remember + Lupa */
        .row-extra {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: .83rem;
        }
        .row-extra label {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #555;
            cursor: pointer;
        }
        .row-extra input[type="checkbox"] { width: 14px; height: 14px; cursor: pointer; }
        .row-extra a { color: #1e3a5f; text-decoration: none; font-size: .83rem; }
        .row-extra a:hover { text-decoration: underline; }

        /* Submit button */
        .btn-submit {
            width: 100%;
            padding: 11px;
            background: #1e3a5f;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: .95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s;
        }
        .btn-submit:hover { background: #163055; }

        /* Error */
        .alert-error {
            background: #fff5f5;
            color: #c53030;
            border: 1px solid #feb2b2;
            padding: 10px 14px;
            border-radius: 6px;
            font-size: .85rem;
            margin-bottom: 18px;
            text-align: center;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 14px;
            font-size: .75rem;
            color: #bbb;
            border-top: 1px solid #dde1e7;
            background: #fff;
        }
    </style>
</head>
<body>

    
    <div class="header">
        <div class="header-icon">
                <img src="/images/logo.jpg" alt="Logo Purwa Barokah">
            </div>
        <div class="header-text">
            <strong>Percetakan Purwa Barokah</strong>
        </div>
    </div>

    
    <div class="body-wrap">
        <div class="login-card">
            <div style="text-align:center; margin-bottom:22px;">
                <div style="width:64px; height:64px; display:inline-flex; align-items:center; justify-content:center; margin-bottom:10px;">
                    <img src="/images/logo.jpg" alt="Logo" style="width:64px; height:64px; object-fit:contain;">
                </div>
                <div style="font-size:1.05rem; font-weight:700; color:#1e3a5f;">Percetakan Purwa Barokah</div>
            </div>
            <h1>Login / Masuk</h1>

            <?php if($errors->any()): ?>
                <div class="alert-error">
                    <?php echo e($errors->first('name') ?: 'Nama pengguna atau kata sandi salah.'); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login.post')); ?>">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="name">Nama Pengguna:</label>
                    <input type="text" id="name" name="name"
                           value="<?php echo e(old('name')); ?>"
                           placeholder="Masukkan nama pengguna..."
                           autofocus required>
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi / Password:</label>
                    <input type="password" id="password" name="password"
                           placeholder="Masukkan kata sandi..."
                           required>
                </div>

                <div class="row-extra">
                    <label>
                        <input type="checkbox" name="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                        Ingat Saya
                    </label>
                    <a href="#">Lupa Password?</a>
                </div>

                <button type="submit" class="btn-submit">Masuk</button>
            </form>
        </div>
    </div>

    
    <div class="footer">
        &copy; <?php echo e(date('Y')); ?> Percetakan Purwa Barokah. All rights reserved.
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\sistem-percertakan\resources\views/auth/login.blade.php ENDPATH**/ ?>