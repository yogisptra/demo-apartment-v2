<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard') &mdash; Two Sudirman Colossus CMS</title>
  <link rel="icon" type="image/svg+xml" href="/assets/images/logo-bronze.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <script>
    (function() {
      var savedTheme = localStorage.getItem('admin_theme') || 'dark';
      document.documentElement.setAttribute('data-theme', savedTheme);
    })();
  </script>

  <style>
    :root, [data-theme="dark"] {
      --bg-dark: #07090e;
      --bg-surface: #0a0e17;
      --bg-card: #0f141f;
      --bg-card-hover: #151b2a;
      --border-color: rgba(197, 168, 128, 0.22);
      --border-light: rgba(197, 168, 128, 0.35);
      --gold-primary: #c5a880;
      --gold-light: #e5c388;
      --gold-dark: #8a7250;
      --text-main: #f0ece1;
      --text-muted: #9ba1ad;
      --input-bg: #090c13;
      --table-stripe: rgba(197, 168, 128, 0.03);
      --table-hover: rgba(197, 168, 128, 0.06);
      --shadow-card: 0 10px 30px rgba(0, 0, 0, 0.4);
      --success: #10b981;
      --warning: #f59e0b;
      --danger: #ef4444;
      --info: #3b82f6;
    }

    [data-theme="light"] {
      --bg-dark: #f4f6fa;
      --bg-surface: #ffffff;
      --bg-card: #ffffff;
      --bg-card-hover: #f8fafc;
      --border-color: rgba(157, 123, 77, 0.28);
      --border-light: rgba(157, 123, 77, 0.45);
      --gold-primary: #946e3d;
      --gold-light: #ad8652;
      --gold-dark: #6e5025;
      --text-main: #0f172a;
      --text-muted: #526075;
      --input-bg: #f8fafc;
      --table-stripe: rgba(157, 123, 77, 0.03);
      --table-hover: rgba(157, 123, 77, 0.08);
      --shadow-card: 0 8px 24px rgba(15, 23, 42, 0.06);
      --success: #059669;
      --warning: #d97706;
      --danger: #dc2626;
      --info: #2563eb;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body {
      max-width: 100%;
      overflow-x: hidden;
    }
    body {
      background: var(--bg-dark);
      color: var(--text-main);
      font-family: 'Plus Jakarta Sans', sans-serif;
      min-height: 100vh;
      display: flex;
      transition: background-color 0.25s ease, color 0.25s ease;
    }
    body.sidebar-open {
      overflow: hidden;
    }
    a { color: inherit; text-decoration: none; }
    button { font-family: inherit; cursor: pointer; }

    /* SIDEBAR & BACKDROP */
    .sidebar-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(4, 6, 11, 0.72);
      backdrop-filter: blur(3px);
      z-index: 55;
    }
    .sidebar-backdrop.is-open { display: block; }
    .sidebar {
      width: 272px;
      max-width: 85vw;
      background: var(--bg-surface);
      border-right: 1px solid var(--border-color);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0; bottom: 0; left: 0;
      z-index: 60;
      transition: transform 0.25s ease, background-color 0.25s ease;
    }
    .brand {
      padding: 20px 20px 20px 24px;
      display: flex;
      align-items: center;
      gap: 14px;
      border-bottom: 1px solid var(--border-color);
      background: rgba(197, 168, 128, 0.03);
    }
    .brand img { height: 34px; width: auto; flex-shrink: 0; }
    .brand-meta { min-width: 0; flex: 1; }
    .sidebar-close {
      display: none;
      background: transparent;
      border: 1px solid var(--border-color);
      color: var(--text-muted);
      width: 32px;
      height: 32px;
      border-radius: 8px;
      font-size: 18px;
      line-height: 1;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .sidebar-close:hover { color: var(--text-main); border-color: var(--gold-primary); }
    .brand-title {
      font-family: 'Cinzel', serif;
      font-size: 13px;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--text-main);
      font-weight: 700;
    }
    .brand-sub {
      font-size: 9px;
      letter-spacing: 0.22em;
      color: var(--gold-primary);
      text-transform: uppercase;
      font-weight: 700;
      margin-top: 2px;
    }

    .nav-menu {
      padding: 16px 14px;
      flex: 1;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 3px;
    }
    .nav-heading {
      font-size: 10px;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--gold-dark);
      padding: 14px 14px 5px;
      font-weight: 700;
    }
    .nav-item {
      display: flex;
      align-items: center;
      gap: 11px;
      padding: 9px 14px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 500;
      color: var(--text-muted);
      transition: all 0.2s ease;
    }
    .nav-item svg { width: 17px; height: 17px; flex-shrink: 0; stroke-width: 1.8; }
    .nav-item:hover { color: var(--text-main); background: rgba(197, 168, 128, 0.08); }
    .nav-item.active { color: #ffffff; background: var(--gold-primary); font-weight: 600; }
    .nav-badge {
      margin-left: auto;
      padding: 2px 7px;
      font-size: 10px;
      font-weight: 700;
      border-radius: 12px;
      background: rgba(197, 168, 128, 0.2);
      color: var(--gold-primary);
    }
    .nav-item.active .nav-badge { background: rgba(255,255,255,0.24); color: #fff; }
    .nav-badge.new { background: var(--info); color: #fff; }

    .sidebar-footer {
      padding: 14px 18px;
      border-top: 1px solid var(--border-color);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }
    .user-pill { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .user-avatar {
      width: 34px; height: 34px; border-radius: 50%;
      background: linear-gradient(135deg, var(--gold-primary), var(--gold-dark));
      color: #fff; display: flex; align-items: center; justify-content: center;
      font-weight: 700; font-size: 13px; flex-shrink: 0;
    }
    .user-meta { min-width: 0; }
    .user-name { font-size: 12px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .user-role { font-size: 10px; color: var(--text-muted); }

    /* MAIN SHELL */
    .main-wrap {
      flex: 1;
      margin-left: 272px;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      min-width: 0;
    }
    .topbar {
      min-height: 68px;
      background: var(--bg-surface);
      border-bottom: 1px solid var(--border-color);
      padding: 10px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      position: sticky;
      top: 0;
      z-index: 40;
    }
    .topbar-left { display: flex; align-items: center; gap: 12px; flex: 1; min-width: 0; }
    .mobile-toggle {
      display: none;
      align-items: center;
      gap: 6px;
      background: transparent;
      border: 1px solid var(--border-color);
      color: var(--text-main);
      border-radius: 8px;
      padding: 7px 11px;
      font-size: 12px;
      font-weight: 600;
      flex-shrink: 0;
    }
    .mobile-toggle svg { width: 16px; height: 16px; flex-shrink: 0; }
    .page-title {
      font-family: 'Cinzel', serif;
      font-size: 18px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      font-weight: 600;
      min-width: 0;
      line-height: 1.25;
    }
    .topbar-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
    .content-area { padding: 28px 32px 60px; flex: 1; min-width: 0; }

    /* CARDS & GRIDS */
    .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
    .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
    .grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
    .card {
      background: var(--bg-card);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 22px;
      box-shadow: var(--shadow-card);
      margin-bottom: 22px;
      min-width: 0;
      overflow-wrap: break-word;
    }
    .card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 14px;
      margin-bottom: 18px;
      padding-bottom: 14px;
      border-bottom: 1px solid var(--border-color);
    }
    .card-header > div:first-child { min-width: 0; flex: 1 1 240px; }
    .card-title { font-size: 15px; font-weight: 700; letter-spacing: 0.02em; }
    .card-sub { font-size: 12px; color: var(--text-muted); margin-top: 2px; line-height: 1.45; }

    /* KPI STAT CARDS */
    .kpi-card {
      background: var(--bg-card);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .kpi-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.14em; color: var(--text-muted); font-weight: 700; }
    .kpi-value { font-family: 'Cinzel', serif; font-size: 30px; font-weight: 700; color: var(--gold-primary); line-height: 1.1; }
    .kpi-note { font-size: 12px; color: var(--text-muted); }

    /* FORMS */
    .form-group { margin-bottom: 16px; }
    .form-label {
      display: block;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      color: var(--text-muted);
      font-weight: 700;
      margin-bottom: 7px;
    }
    .form-control, .form-select, textarea.form-control {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--border-color);
      color: var(--text-main);
      padding: 10px 13px;
      border-radius: 8px;
      font-size: 13px;
      font-family: inherit;
      outline: none;
      transition: border-color 0.2s;
    }
    .form-control:focus, .form-select:focus { border-color: var(--gold-primary); }
    textarea.form-control { min-height: 88px; resize: vertical; }
    .form-hint { font-size: 11px; color: var(--text-muted); margin-top: 5px; line-height: 1.4; }
    .checkbox-row { display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; }
    .checkbox-row input { accent-color: var(--gold-primary); width: 16px; height: 16px; }

    /* BUTTONS */
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      padding: 9px 16px; border-radius: 8px; font-size: 12px; font-weight: 600;
      letter-spacing: 0.04em; border: 1px solid transparent; transition: all 0.2s ease;
      white-space: nowrap;
    }
    .btn-primary { background: var(--gold-primary); color: #fff; }
    .btn-primary:hover { filter: brightness(1.08); }
    .btn-outline { background: transparent; border-color: var(--border-light); color: var(--text-main); }
    .btn-outline:hover { background: rgba(197, 168, 128, 0.1); border-color: var(--gold-primary); }
    .btn-danger { background: rgba(239, 68, 68, 0.14); border-color: rgba(239, 68, 68, 0.35); color: var(--danger); }
    .btn-danger:hover { background: var(--danger); color: #fff; }
    .btn-sm { padding: 6px 11px; font-size: 11px; }

    /* TABLE & FILTERS */
    .table-wrap { overflow-x: auto; border: 1px solid var(--border-color); border-radius: 10px; -webkit-overflow-scrolling: touch; }
    table { width: 100%; border-collapse: collapse; }
    thead th {
      text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.14em;
      color: var(--text-muted); padding: 12px 14px; border-bottom: 1px solid var(--border-color);
      background: rgba(197, 168, 128, 0.05); white-space: nowrap;
    }
    td { padding: 12px 14px; border-bottom: 1px solid var(--border-color); font-size: 13px; vertical-align: middle; }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:nth-child(even) { background: var(--table-stripe); }
    tbody tr:hover { background: var(--table-hover); }
    .td-actions { text-align: right; white-space: nowrap; }
    .action-group { display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; flex-wrap: wrap; }
    .toolbar-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .filter-select { width: 145px; }
    .filter-input { width: 185px; }

    /* PAGINATION */
    .custom-admin-pagination {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      padding-top: 4px;
    }
    .pagination-info {
      font-size: 12px;
      color: var(--text-muted);
    }
    .pagination-info span {
      color: var(--text-main);
      font-weight: 600;
    }
    .pagination-links {
      list-style: none;
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 6px;
    }
    .pagination-links .page-item { display: inline-flex; }
    .pagination-links .page-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 34px;
      height: 34px;
      padding: 0 10px;
      border-radius: 8px;
      border: 1px solid var(--border-color);
      background: var(--bg-surface);
      color: var(--text-main);
      font-size: 12px;
      font-weight: 600;
      transition: all 0.2s ease;
    }
    .pagination-links .page-item:not(.disabled):not(.active) .page-link:hover {
      border-color: var(--gold-primary);
      background: rgba(197, 168, 128, 0.12);
    }
    .pagination-links .page-item.active .page-link {
      background: var(--gold-primary);
      border-color: var(--gold-primary);
      color: #ffffff;
    }
    .pagination-links .page-item.disabled .page-link {
      opacity: 0.45;
      cursor: default;
    }

    /* ADMIN MODAL DIALOGS */
    .admin-modal-overlay {
      position: fixed; inset: 0; background: rgba(5, 7, 12, 0.78);
      backdrop-filter: blur(4px); z-index: 120;
      display: none; align-items: center; justify-content: center; padding: 20px;
    }
    .admin-modal-overlay.is-open { display: flex; }
    .admin-modal-box {
      width: 100%; max-width: 660px; max-height: 90vh; overflow-y: auto;
      background: var(--bg-card); border: 1px solid var(--border-light);
      border-radius: 14px; padding: 24px; box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
      position: relative;
    }
    .admin-modal-header {
      display: flex; align-items: center; justify-content: space-between; gap: 12px;
      padding-bottom: 14px; margin-bottom: 18px; border-bottom: 1px solid var(--border-color);
    }
    .admin-modal-title { font-family: 'Cinzel', serif; font-size: 16px; letter-spacing: 0.06em; text-transform: uppercase; font-weight: 700; min-width: 0; }
    .admin-modal-close {
      background: transparent; border: 1px solid var(--border-color); color: var(--text-muted);
      width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;
    }
    .admin-modal-close:hover { color: var(--text-main); border-color: var(--gold-primary); }
    .admin-modal-footer { display: flex; align-items: center; justify-content: flex-end; gap: 10px; flex-wrap: wrap; margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--border-color); }

    /* BADGES & ALERTS */
    .badge {
      display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px;
      font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;
    }
    .badge-new { background: rgba(59, 130, 246, 0.18); color: #60a5fa; }
    .badge-contacted { background: rgba(245, 158, 11, 0.18); color: #fbbf24; }
    .badge-scheduled { background: rgba(197, 168, 128, 0.2); color: var(--gold-light); }
    .badge-closed { background: rgba(16, 185, 129, 0.18); color: #34d399; }
    .badge-cancelled { background: rgba(239, 68, 68, 0.18); color: #f87171; }
    .badge-active { background: rgba(16, 185, 129, 0.18); color: #34d399; }
    .badge-muted { background: rgba(155, 161, 173, 0.15); color: var(--text-muted); }

    .alert {
      padding: 13px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13px;
      display: flex; align-items: center; justify-content: space-between; gap: 12px;
    }
    .alert-success { background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.35); color: var(--success); }
    .alert-danger { background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.35); color: var(--danger); }

    .thumb-preview {
      width: 68px; height: 46px; object-fit: cover; border-radius: 6px;
      border: 1px solid var(--border-color); background: #000; flex-shrink: 0;
    }
    .unit-edit-head {
      margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
    }

    @media (max-width: 1024px) {
      .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 860px) {
      .sidebar { transform: translateX(-100%); box-shadow: 0 24px 60px rgba(0, 0, 0, 0.6); }
      .sidebar.open { transform: translateX(0); }
      .sidebar-close { display: inline-flex; }
      .main-wrap { margin-left: 0; }
      .mobile-toggle { display: inline-flex; }
      .topbar { padding: 10px 16px; min-height: 60px; gap: 10px; }
      .page-title { font-size: 14px; letter-spacing: 0.05em; }
      .content-area { padding: 18px 14px 48px; }
      .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; gap: 14px; }
      .kpi-card { padding: 16px; }
      .kpi-value { font-size: 26px; }
    }
    @media (max-width: 720px) {
      /* Responsive Card-Table Layout */
      .table-wrap { border: none; background: transparent; overflow: visible; border-radius: 0; }
      .table-wrap table, .table-wrap tbody, .table-wrap tr, .table-wrap td { display: block; width: 100%; }
      .table-wrap thead { display: none; }
      .table-wrap tbody { display: flex; flex-direction: column; gap: 12px; }
      .table-wrap tbody tr {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 10px 14px;
      }
      .table-wrap tbody tr:nth-child(even) { background: var(--bg-surface); }
      .table-wrap tbody td {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid rgba(197, 168, 128, 0.1);
        text-align: right;
        white-space: normal;
        max-width: none !important;
        overflow-wrap: anywhere;
      }
      .table-wrap tbody td:last-child { border-bottom: none; padding-bottom: 4px; }
      .table-wrap tbody td::before {
        content: attr(data-label);
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--text-muted);
        text-align: left;
        flex: 0 0 34%;
        padding-top: 2px;
      }
      .table-wrap tbody td .td-value {
        flex: 1 1 auto;
        min-width: 0;
        overflow-wrap: anywhere;
      }
      .table-wrap tbody td.td-control,
      .table-wrap tbody td.td-actions {
        flex-direction: column;
        align-items: stretch;
        text-align: left;
        gap: 6px;
      }
      .table-wrap tbody td.td-control::before,
      .table-wrap tbody td.td-actions::before {
        flex: none;
        padding-top: 0;
      }
      .table-wrap tbody td.td-actions .action-group {
        justify-content: flex-start;
        width: 100%;
      }
      .table-wrap tbody td[colspan] {
        display: block;
        text-align: center !important;
        padding: 18px 10px;
      }
      .table-wrap tbody td[colspan]::before { display: none; }
    }
    @media (max-width: 640px) {
      .hide-sm { display: none; }
      .topbar-actions { gap: 6px; }
      .topbar-actions .btn-sm { padding: 6px 10px; font-size: 11px; }
      .page-title {
        font-size: 12.5px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }
      .card { padding: 16px 14px; margin-bottom: 16px; border-radius: 10px; }
      .card-header { flex-direction: column; align-items: stretch; gap: 12px; margin-bottom: 14px; padding-bottom: 12px; }
      .card-header > div:first-child { flex: none; }
      .card-header > .btn, .card-header > a.btn { align-self: flex-start; }
      .toolbar-actions { width: 100%; }
      .toolbar-actions > form { width: 100%; display: flex; flex-wrap: wrap; gap: 8px; }
      .filter-select, .filter-input, .toolbar-actions select.form-select, .toolbar-actions input.form-control {
        flex: 1 1 140px;
        width: auto !important;
        min-width: 0;
      }
      .form-control, .form-select, textarea.form-control { font-size: 16px; padding: 10px 12px; }
      .admin-modal-overlay { padding: 10px; }
      .admin-modal-box { padding: 18px 14px; max-height: 92dvh; border-radius: 12px; }
      .admin-modal-title { font-size: 14px; }
      .admin-modal-footer .btn { flex: 1 1 120px; }
      .custom-admin-pagination { flex-direction: column; align-items: center; text-align: center; gap: 10px; }
      .pagination-links { justify-content: center; }
      .alert { padding: 12px 14px; font-size: 12.5px; }
    }
  </style>
  @stack('styles')
</head>
<body>
  <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeAdminSidebar()"></div>
  <aside class="sidebar" id="adminSidebar">
    <div class="brand">
      <img src="/assets/images/logo-bronze.svg" alt="Two Sudirman">
      <div class="brand-meta">
        <div class="brand-title">Two Sudirman</div>
        <div class="brand-sub">Colossus CMS</div>
      </div>
      <button type="button" class="sidebar-close" aria-label="Close menu" onclick="closeAdminSidebar()">&times;</button>
    </div>

    <nav class="nav-menu">
      <div class="nav-heading">Overview &amp; Leads</div>
      <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Dashboard
      </a>
      <a href="{{ route('admin.leads') }}" class="nav-item {{ request()->routeIs('admin.leads*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Leads &amp; Inquiries
        @php($newCount = \App\Models\Lead::where('status', 'new')->count())
        @if($newCount > 0)<span class="nav-badge new">{{ $newCount }}</span>@endif
      </a>
      <a href="{{ route('admin.subscribers') }}" class="nav-item {{ request()->routeIs('admin.subscribers*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        Newsletter List
      </a>

      <div class="nav-heading">Landing Content</div>
      <a href="{{ route('admin.hero') }}" class="nav-item {{ request()->routeIs('admin.hero*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
        Hero 3 Slides &amp; Banner
      </a>
      <a href="{{ route('admin.units') }}" class="nav-item {{ request()->routeIs('admin.units*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9h1"/><path d="M9 13h1"/><path d="M9 17h1"/></svg>
        Curated Residences
      </a>
      <a href="{{ route('admin.sanctuary') }}" class="nav-item {{ request()->routeIs('admin.sanctuary*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        Sanctuary &amp; Transit
      </a>
      <a href="{{ route('admin.advisory') }}" class="nav-item {{ request()->routeIs('admin.advisory*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Advisory &amp; Partners
      </a>

      <div class="nav-heading">Growth &amp; Config</div>
      <a href="{{ route('admin.seo') }}" class="nav-item {{ request()->routeIs('admin.seo*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        SEO &amp; Search Console
      </a>
      <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        Contact &amp; Footer
      </a>
      <a href="{{ route('admin.profile') }}" class="nav-item {{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Akun &amp; Password
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="user-pill">
        <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
        <div class="user-meta">
          <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
          <div class="user-role">Administrator</div>
        </div>
      </div>
      <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline btn-sm" title="Sign Out">Exit</button>
      </form>
    </div>
  </aside>

  <div class="main-wrap">
    <header class="topbar">
      <div class="topbar-left">
        <button type="button" class="mobile-toggle" aria-label="Toggle navigation menu" onclick="toggleAdminSidebar()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
          <span class="hide-sm">Menu</span>
        </button>
        <h1 class="page-title">@yield('page_title', 'Executive Dashboard')</h1>
      </div>
      <div class="topbar-actions">
        <button type="button" class="btn btn-outline btn-sm" id="themeToggleBtn">Theme</button>
        <a href="{{ route('landing') }}" target="_blank" class="btn btn-primary btn-sm">Live<span class="hide-sm"> Landing</span> &nearr;</a>
      </div>
    </header>

    <main class="content-area">
      @if(session('success'))
        <div class="alert alert-success">
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger">
          <div>
            <strong>Validasi gagal:</strong>
            <ul style="margin-left:18px;margin-top:4px;">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <script>
    function openAdminSidebar() {
      var sb = document.getElementById('adminSidebar');
      var bd = document.getElementById('sidebarBackdrop');
      if (sb) sb.classList.add('open');
      if (bd) bd.classList.add('is-open');
      document.body.classList.add('sidebar-open');
    }
    function closeAdminSidebar() {
      var sb = document.getElementById('adminSidebar');
      var bd = document.getElementById('sidebarBackdrop');
      if (sb) sb.classList.remove('open');
      if (bd) bd.classList.remove('is-open');
      document.body.classList.remove('sidebar-open');
    }
    function toggleAdminSidebar() {
      var sb = document.getElementById('adminSidebar');
      if (sb && sb.classList.contains('open')) {
        closeAdminSidebar();
      } else {
        openAdminSidebar();
      }
    }

    (function() {
      var btn = document.getElementById('themeToggleBtn');
      function updateLabel() {
        var cur = document.documentElement.getAttribute('data-theme') || 'dark';
        var word = cur === 'dark' ? 'Light' : 'Dark';
        btn.innerHTML = word + '<span class="hide-sm"> Mode</span>';
      }
      updateLabel();
      btn.addEventListener('click', function() {
        var cur = document.documentElement.getAttribute('data-theme') || 'dark';
        var next = cur === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('admin_theme', next);
        updateLabel();
      });

      document.querySelectorAll('.sidebar .nav-item').forEach(function(link) {
        link.addEventListener('click', function() {
          if (window.innerWidth <= 860) closeAdminSidebar();
        });
      });

      document.querySelectorAll('.table-wrap table').forEach(function(table) {
        var headers = Array.prototype.map.call(table.querySelectorAll('thead th'), function(th) {
          return th.textContent.trim();
        });
        if (!headers.length) return;
        table.querySelectorAll('tbody tr').forEach(function(row) {
          var cells = row.querySelectorAll('td');
          cells.forEach(function(td, idx) {
            if (td.hasAttribute('colspan')) return;
            if (!td.getAttribute('data-label') && headers[idx]) {
              td.setAttribute('data-label', headers[idx]);
            }
            if (td.querySelector('input, select, textarea')) {
              td.classList.add('td-control');
            }
            if (!td.querySelector(':scope > .td-value')) {
              var wrap = document.createElement('div');
              wrap.className = 'td-value';
              while (td.firstChild) {
                wrap.appendChild(td.firstChild);
              }
              td.appendChild(wrap);
            }
          });
        });
      });
    })();

    function openAdminModal(id) {
      var el = document.getElementById(id);
      if (el) el.classList.add('is-open');
    }
    function closeAdminModal(id) {
      var el = document.getElementById(id);
      if (el) el.classList.remove('is-open');
    }
    document.addEventListener('click', function(e) {
      if (e.target && e.target.classList && e.target.classList.contains('admin-modal-overlay')) {
        e.target.classList.remove('is-open');
      }
    });
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeAdminSidebar();
        document.querySelectorAll('.admin-modal-overlay.is-open').forEach(function(m) {
          m.classList.remove('is-open');
        });
      }
    });
  </script>
  @stack('scripts')
</body>
</html>
