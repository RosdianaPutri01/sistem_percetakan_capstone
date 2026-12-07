<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Sistem Percetakan'); ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f2f5; color: #222; }

        /* ── Topbar ── */
        .topbar {
            position: fixed; top: 0; left: 0; right: 0; height: 54px; z-index: 200;
            background: #fff; border-bottom: 1px solid #dde1e7;
            display: flex; align-items: center; padding: 0 24px; gap: 16px;
        }
        .topbar-brand {
            display: flex; align-items: center; gap: 10px;
            white-space: nowrap; flex-shrink: 0; text-decoration: none;
        }
        .topbar-brand-icon {
            width: 40px; height: 40px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; flex-shrink: 0;
        }
        .topbar-brand-icon img { width: 40px; height: 40px; object-fit: contain; }
        .topbar-brand-text { display: flex; align-items: center; line-height: 1; }
        .topbar-brand-text strong { font-size: .95rem; font-weight: 700; color: #1e3a5f; }
        .topbar-right {
            margin-left: auto; display: flex; align-items: center; gap: 10px; font-size: .88rem; color: #555;
        }
        .topbar-avatar {
            width: 32px; height: 32px; border-radius: 50%; background: #1e3a5f;
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .82rem; flex-shrink: 0;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top: 54px; left: 0; width: 210px; height: calc(100vh - 54px);
            background: #fff; border-right: 1px solid #dde1e7;
            display: flex; flex-direction: column; z-index: 100; padding-top: 10px;
        }
        .sidebar-section {
            padding: 10px 20px 4px; font-size: .7rem; font-weight: 700;
            color: #aaa; letter-spacing: .08em; text-transform: uppercase;
        }
        .sidebar-nav a {
            display: block; padding: 10px 20px; color: #444; text-decoration: none;
            font-size: .9rem; border-left: 3px solid transparent; transition: all .15s;
        }
        .sidebar-nav a:hover { background: #f0f2f5; color: #1e3a5f; }
        .sidebar-nav a.active { background: #eef2f9; color: #1e3a5f; font-weight: 600; border-left-color: #1e3a5f; }
        .sidebar-footer {
            margin-top: auto; padding: 14px 16px; border-top: 1px solid #eee;
        }
        .sidebar-footer form button {
            width: 100%; padding: 9px 14px;
            background: #fff0f0; border: 1px solid #fca5a5;
            color: #c53030; font-size: .88rem; font-weight: 600;
            border-radius: 6px; cursor: pointer; text-align: center;
            transition: background .15s;
        }
        .sidebar-footer form button:hover {
            background: #fee2e2;
        }

        /* ── Main ── */
        .main { margin-left: 210px; margin-top: 54px; min-height: calc(100vh - 54px); }
        .content { padding: 28px 32px; }

        /* Page header */
        .page-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            margin-bottom: 22px;
        }
        .page-header h2 { font-size: 1.25rem; font-weight: 700; color: #1a1a1a; }
        .page-header p  { font-size: .82rem; color: #888; margin-top: 3px; }

        /* ── Filter bar ── */
        .filter-bar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 10px; margin-bottom: 16px;
        }
        .filter-pills { display: flex; gap: 6px; }
        .pill {
            padding: 6px 18px; border-radius: 999px; border: 1px solid #cbd5e0;
            background: #fff; font-size: .85rem; cursor: pointer; color: #444;
            text-decoration: none; transition: all .15s;
        }
        .pill:hover { border-color: #1e3a5f; color: #1e3a5f; }
        .pill.active { background: #1e3a5f; color: #fff; border-color: #1e3a5f; font-weight: 600; }
        .sort-wrap { display: flex; align-items: center; gap: 8px; font-size: .85rem; color: #555; }
        .sort-wrap select {
            padding: 6px 10px; border: 1px solid #cbd5e0; border-radius: 6px;
            font-size: .85rem; background: #fff; cursor: pointer;
        }

        /* ── Table ── */
        .table-box {
            background: #fff; border: 1px solid #dde1e7; border-radius: 8px; overflow: hidden;
        }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: #f7f8fa; padding: 11px 16px; text-align: left;
            font-size: .8rem; color: #666; font-weight: 700;
            border-bottom: 1px solid #dde1e7; white-space: nowrap;
        }
        tbody td { padding: 12px 16px; border-bottom: 1px solid #f0f1f3; font-size: .88rem; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fafbfc; }

        /* ── Buttons ── */
        .btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 8px 18px; border-radius: 6px; font-size: .88rem;
            font-weight: 500; cursor: pointer; border: none; text-decoration: none; transition: opacity .15s;
        }
        .btn:hover { opacity: .88; }
        .btn-primary   { background: #1e3a5f; color: #fff; }
        .btn-secondary { background: #f0f2f5; color: #333; border: 1px solid #cbd5e0; }
        .btn-success   { background: #276749; color: #fff; }
        .btn-warning   { background: #d69e2e; color: #fff; }
        .btn-danger    { background: #c53030; color: #fff; }
        .btn-outline   { background: #fff; color: #1e3a5f; border: 1px solid #1e3a5f; }
        .btn-sm { padding: 5px 12px; font-size: .82rem; }

        /* ── Cards ── */
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .card {
            background: #fff; border-radius: 8px; padding: 18px 20px;
            border: 1px solid #dde1e7;
        }
        .card-label { font-size: .75rem; color: #888; text-transform: uppercase; letter-spacing: .05em; }
        .card-value { font-size: 1.45rem; font-weight: 700; margin-top: 6px; color: #1e3a5f; }
        .card.accent .card-value { color: #c53030; }
        .card.green  .card-value { color: #276749; }

        /* ── Box ── */
        .box {
            background: #fff; border-radius: 8px; border: 1px solid #dde1e7;
            padding: 22px 24px; margin-bottom: 20px;
        }
        .box-title { font-size: .95rem; font-weight: 600; color: #1e3a5f; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid #eee; }

        /* ── Badges ── */
        .badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: .75rem; font-weight: 600; }
        .badge-lunas { background: #c6f6d5; color: #22543d; }
        .badge-belum { background: #fed7d7; color: #742a2a; }

        /* ── Forms ── */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: .84rem; font-weight: 500; margin-bottom: 5px; color: #444; }
        .form-control {
            width: 100%; padding: 9px 12px; border: 1px solid #cbd5e0; border-radius: 6px;
            font-size: .9rem; color: #333; background: #fff; transition: border .15s;
        }
        .form-control:focus { outline: none; border-color: #1e3a5f; }
        .form-row   { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
        textarea.form-control { resize: vertical; }
        select.form-control { appearance: none; }
        .error-msg { color: #c53030; font-size: .78rem; margin-top: 4px; }

        /* Sembunyikan scroll arrow pada input number */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }

        /* ── Alerts ── */
        .alert { padding: 11px 16px; border-radius: 7px; margin-bottom: 18px; font-size: .88rem; }
        .alert-success { background: #c6f6d5; color: #22543d; border: 1px solid #9ae6b4; }
        .alert-error   { background: #fed7d7; color: #742a2a; border: 1px solid #feb2b2; }

        /* ── Modal ── */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 999; align-items: center; justify-content: center; }
        .modal-overlay.open { display: flex; }
        .modal { background: #fff; border-radius: 10px; padding: 26px 30px; width: 460px; max-width: 95vw; box-shadow: 0 8px 32px rgba(0,0,0,.18); }
        .modal-title { font-size: 1rem; font-weight: 600; margin-bottom: 18px; color: #1e3a5f; }

        /* ── Helpers ── */
        .text-right { text-align: right; }
        .text-muted { color: #888; }
        .mt-3 { margin-top: 12px; }
        .mt-4 { margin-top: 20px; }
        .mb-3 { margin-bottom: 12px; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .font-bold { font-weight: 700; }

        /* Pagination */
        nav[role="navigation"] { margin-top: 16px; }

        @media (max-width: 768px) {
            .sidebar { width: 180px; }
            .main { margin-left: 180px; }
            .form-row, .form-row-3 { grid-template-columns: 1fr; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>


<header class="topbar">
    <div class="topbar-brand">
        <div class="topbar-brand-icon">
            <img src="/images/logo.jpg" alt="Logo Purwa Barokah">
        </div>
        <div class="topbar-brand-text">
            <strong>Percetakan Purwa Barokah</strong>
        </div>
        </div>
    </div>
    <div class="topbar-right">
        <div class="topbar-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
        <span><?php echo e(ucfirst(auth()->user()->name)); ?></span>
    </div>
</header>


<aside class="sidebar">
    <div class="sidebar-section">Menu Utama</div>
    <nav class="sidebar-nav">
        <a href="<?php echo e(route('dashboard')); ?>"     class="<?php echo e(request()->routeIs('dashboard')    ? 'active' : ''); ?>">Dashboard</a>
        <a href="<?php echo e(route('pesanan.index')); ?>" class="<?php echo e(request()->routeIs('pesanan.*')    ? 'active' : ''); ?>">Pesanan</a>
        <a href="<?php echo e(route('belum-lunas')); ?>"   class="<?php echo e(request()->routeIs('belum-lunas')  ? 'active' : ''); ?>">Belum Lunas</a>
        <a href="<?php echo e(route('tenggat')); ?>"       class="<?php echo e(request()->routeIs('tenggat')      ? 'active' : ''); ?>">Daftar Tenggat</a>
        <a href="<?php echo e(route('laporan')); ?>"       class="<?php echo e(request()->routeIs('laporan*')     ? 'active' : ''); ?>">Laporan</a>
    </nav>
    <div class="sidebar-footer">
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" style="background:none;border:none;padding:0;cursor:pointer;color:#c53030;font-size:.9rem;font-weight:500;">
                Keluar
            </button>
        </form>
    </div>
</aside>


<div class="main">
    <div class="content">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-error"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\sistem-percertakan\resources\views/layouts/app.blade.php ENDPATH**/ ?>