/* ============================================================
   Victoria Visa Consultants CRM — Main Stylesheet
   ============================================================ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --navy: #0a1628; --navy2: #0d2144; --navy3: #1a3a6e;
  --gold: #c9a227; --gold2: #e8c547; --gold3: #b8891f;
  --red: #e63946;
  --blue: #1976D2; --blue2: #3b82f6;
  --green: #10b981; --amber: #f59e0b; --purple: #8b5cf6; --cyan: #06b6d4;
  --danger: #ef4444;
  --bg: #f0f2f5; --card: #ffffff;
  --border: #e2e8f0; --muted: #64748b; --subtle: #94a3b8;
  --text: #0f172a; --text2: #374151;
  --sidebar-w: 240px; --topbar-h: 60px;
  --radius: 10px; --radius-sm: 6px; --radius-lg: 14px;
  --shadow: 0 1px 4px rgba(0,0,0,.07);
  --shadow-md: 0 4px 16px rgba(0,0,0,.10);
}

body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); font-size: 14px; line-height: 1.5; }

/* ---- LAYOUT ---- */
.app-wrapper { display: flex; height: 100vh; overflow: hidden; }
.main-content { flex: 1; display: flex; flex-direction: column; overflow: hidden; transition: margin-left .3s; }
.page-body { flex: 1; overflow-y: auto; padding: 24px; }

/* ---- SIDEBAR ---- */
.sidebar { width: var(--sidebar-w); background: linear-gradient(180deg, var(--navy) 0%, var(--navy2) 100%); display: flex; flex-direction: column; flex-shrink: 0; box-shadow: 4px 0 20px rgba(0,0,0,.25); z-index: 100; transition: width .3s; }
.sidebar.collapsed { width: 60px; }
.sidebar.collapsed .logo-text, .sidebar.collapsed .nav-item span, .sidebar.collapsed .user-info, .sidebar.collapsed .logout-btn span { display: none; }
.sidebar.collapsed .sidebar-logo { justify-content: center; padding: 14px 10px; }
.sidebar.collapsed .nav-item { justify-content: center; padding: 10px; }
.sidebar.collapsed .sidebar-user { justify-content: center; }

.sidebar-logo { padding: 16px; border-bottom: 1px solid rgba(255,255,255,.08); display: flex; align-items: center; gap: 10px; }
.logo-icon { flex-shrink: 0; }
.logo-text { display: flex; flex-direction: column; }
.logo-main { font-size: 14px; font-weight: 800; color: var(--gold2); letter-spacing: .5px; text-transform: uppercase; }
.logo-sub  { font-size: 10px; color: var(--subtle); letter-spacing: 1px; }

.sidebar-nav { flex: 1; padding: 12px 8px; overflow-y: auto; }
.nav-item { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: var(--radius-sm); color: var(--subtle); text-decoration: none; font-size: 13px; font-weight: 500; margin-bottom: 2px; transition: all .2s; white-space: nowrap; }
.nav-item:hover { background: rgba(255,255,255,.07); color: #fff; }
.nav-item.active { background: linear-gradient(135deg, var(--gold), var(--gold3)); color: #fff; font-weight: 700; }
.nav-item svg { width: 16px; height: 16px; flex-shrink: 0; }

.sidebar-user { padding: 12px; border-top: 1px solid rgba(255,255,255,.08); display: flex; align-items: center; gap: 10px; }
.user-avatar { width: 32px; height: 32px; background: linear-gradient(135deg, var(--gold), var(--gold2)); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; color: var(--navy); flex-shrink: 0; }
.user-info { display: flex; flex-direction: column; flex: 1; min-width: 0; }
.user-name { font-size: 12px; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.user-role { font-size: 10px; color: var(--subtle); text-transform: capitalize; }
.logout-btn { color: var(--subtle); text-decoration: none; display: flex; align-items: center; transition: color .2s; }
.logout-btn:hover { color: var(--danger); }
.logout-btn svg { width: 15px; height: 15px; }

/* ---- TOPBAR ---- */
.topbar { height: var(--topbar-h); background: #fff; display: flex; align-items: center; justify-content: space-between; padding: 0 24px; box-shadow: var(--shadow); flex-shrink: 0; }
.topbar-left { display: flex; align-items: center; gap: 14px; }
.sidebar-toggle { background: none; border: none; cursor: pointer; color: var(--muted); display: flex; align-items: center; padding: 4px; border-radius: 4px; }
.sidebar-toggle:hover { background: var(--bg); }
.sidebar-toggle svg { width: 20px; height: 20px; }
.page-title { font-size: 16px; font-weight: 700; color: var(--navy); text-transform: capitalize; }
.topbar-right { display: flex; align-items: center; gap: 16px; }
.topbar-date { font-size: 12px; color: var(--muted); }
.topbar-avatar { width: 32px; height: 32px; background: linear-gradient(135deg, var(--navy), var(--navy3)); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; color: #fff; }

/* ---- CARDS ---- */
.card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); margin-bottom: 20px; }
.card-header { display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-bottom: 1px solid var(--border); }
.card-header h3 { font-size: 14px; font-weight: 700; color: var(--navy); display: flex; align-items: center; gap: 8px; }
.card-header h3 svg { width: 15px; height: 15px; }
.card-body { padding: 20px; }
.card-body.p0 { padding: 0; }

/* ---- KPI GRID ---- */
.kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px,1fr)); gap: 16px; margin-bottom: 24px; }
.kpi-card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); padding: 18px 20px; }
.kpi-body { display: flex; justify-content: space-between; align-items: flex-start; }
.kpi-value { font-size: 28px; font-weight: 800; line-height: 1; }
.kpi-label { font-size: 12px; color: var(--muted); margin-top: 6px; }
.kpi-icon { width: 42px; height: 42px; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; }
.kpi-icon svg { width: 20px; height: 20px; }

/* ---- CHARTS ---- */
.charts-row { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 20px; }
.chart-card .card-body { padding: 12px 16px 16px; }

/* ---- TABLES ---- */
.data-table { width: 100%; border-collapse: collapse; }
.data-table thead tr { background: #f8fafc; border-bottom: 2px solid var(--border); }
.data-table th { padding: 11px 14px; text-align: left; font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .4px; white-space: nowrap; }
.data-table td { padding: 11px 14px; border-bottom: 1px solid #f1f5f9; }
.data-table tbody tr:hover { background: #f8fafc; }
.data-table tbody tr:last-child td { border-bottom: none; }
.name-cell { display: flex; align-items: center; gap: 9px; }
.name-cell a { font-weight: 600; color: var(--navy); text-decoration: none; }
.name-cell a:hover { color: var(--gold); }
.avatar-sm { width: 28px; height: 28px; background: linear-gradient(135deg, var(--navy), var(--navy3)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 11px; font-weight: 700; flex-shrink: 0; }
.action-btns { display: flex; gap: 5px; flex-wrap: wrap; }
.small { font-size: 12px; color: var(--muted); }

/* ---- BADGES ---- */
.badge { font-size: 11px; padding: 3px 9px; border-radius: 99px; font-weight: 700; white-space: nowrap; display: inline-block; }
.badge.sm { font-size: 10px; padding: 2px 7px; }
.badge-success { background: #ecfdf5; color: var(--green); }
.badge-danger  { background: #fef2f2; color: var(--danger); }

/* ---- BUTTONS ---- */
.btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: var(--radius-sm); border: 1.5px solid transparent; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; transition: all .2s; white-space: nowrap; }
.btn svg { width: 14px; height: 14px; }
.btn-primary { background: linear-gradient(135deg, var(--navy), var(--navy3)); color: #fff; border-color: var(--navy); }
.btn-primary:hover { background: var(--navy3); }
.btn-gold { background: linear-gradient(135deg, var(--gold), var(--gold3)); color: #fff; border-color: var(--gold3); }
.btn-gold:hover { background: var(--gold3); }
.btn-outline { background: transparent; color: var(--muted); border-color: var(--border); }
.btn-outline:hover { background: var(--bg); color: var(--text); }
.btn-danger { background: #fef2f2; color: var(--danger); border-color: #fecaca; }
.btn-danger:hover { background: var(--danger); color: #fff; }
.btn-success { background: #ecfdf5; color: var(--green); border-color: #a7f3d0; }
.btn-success:hover { background: var(--green); color: #fff; }
.btn-sm { padding: 6px 13px; font-size: 12px; }
.btn-xs { padding: 3px 9px; font-size: 11px; }
.btn-full { width: 100%; justify-content: center; padding: 12px; }

/* ---- FORMS ---- */
.form-group { display: flex; flex-direction: column; gap: 5px; }
.form-group label { font-size: 12px; font-weight: 600; color: var(--text2); }
.form-group input, .form-group select, .form-group textarea {
    padding: 9px 12px; border: 1.5px solid var(--border); border-radius: var(--radius-sm);
    font-size: 13px; font-family: inherit; color: var(--text); background: #fff; outline: none; transition: border-color .2s;
}
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: var(--gold); }
.form-group textarea { resize: vertical; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 4px; }
.input-icon { position: relative; }
.input-icon svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; color: var(--muted); pointer-events: none; }
.input-icon input { padding-left: 34px; width: 100%; }
.flex1 { flex: 1; }

/* ---- FILTER BAR ---- */
.filter-bar { padding: 14px 16px; }
.filter-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
.filter-form input, .filter-form select { padding: 8px 11px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); font-size: 13px; background: #fff; outline: none; }
.filter-form input:focus, .filter-form select:focus { border-color: var(--gold); }

/* ---- PAGE HEADER ---- */
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.page-header h2 { font-size: 18px; font-weight: 700; color: var(--navy); }
.page-header .text-muted { font-size: 13px; color: var(--muted); margin-top: 2px; }

/* ---- ALERTS ---- */
.alert { padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: 16px; font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 8px; }
.alert svg { width: 15px; height: 15px; flex-shrink: 0; }
.alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
.alert-danger  { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

/* ---- APPOINTMENTS ---- */
.appt-item { display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid #f1f5f9; align-items: flex-start; }
.appt-item:last-child { border-bottom: none; }
.appt-date-box { width: 44px; height: 44px; background: linear-gradient(135deg, var(--gold), var(--gold3)); border-radius: var(--radius-sm); display: flex; flex-direction: column; align-items: center; justify-content: center; flex-shrink: 0; }
.appt-day { font-size: 15px; font-weight: 800; color: var(--navy); line-height: 1; }
.appt-mon { font-size: 9px; color: var(--navy); font-weight: 700; letter-spacing: 1px; }
.appt-info { flex: 1; }
.appt-name { font-size: 13px; font-weight: 700; color: var(--navy); }
.appt-meta { font-size: 11px; color: var(--muted); margin-top: 2px; }
.appt-agent { font-size: 11px; color: var(--subtle); }
.appt-notes { font-size: 11px; color: var(--muted); margin-top: 4px; font-style: italic; }
.appt-actions { display: flex; gap: 5px; align-items: flex-start; flex-shrink: 0; }

/* ---- BOTTOM ROW / TWO COL ---- */
.bottom-row, .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.two-col-wide { display: grid; grid-template-columns: 1fr 320px; gap: 20px; }

/* ---- KANBAN ---- */
.kanban-board { display: flex; gap: 14px; overflow-x: auto; padding-bottom: 16px; align-items: flex-start; }
.kanban-col { width: 210px; flex-shrink: 0; }
.kanban-header { padding: 8px 12px; border-radius: 8px 8px 0 0; color: #fff; display: flex; justify-content: space-between; align-items: center; }
.kanban-header span { font-size: 12px; font-weight: 700; }
.kanban-count { background: rgba(255,255,255,.25); border-radius: 99px; padding: 1px 8px; font-size: 11px; font-weight: 700; }
.kanban-body { background: #eaecef; border-radius: 0 0 8px 8px; min-height: 400px; padding: 10px; display: flex; flex-direction: column; gap: 8px; }
.kanban-card { background: #fff; border-radius: 8px; padding: 12px; box-shadow: var(--shadow); }
.kanban-name a { font-size: 13px; font-weight: 700; color: var(--navy); text-decoration: none; }
.kanban-name a:hover { color: var(--gold); }
.kanban-meta { font-size: 11px; color: var(--muted); margin: 4px 0; }
.kanban-agent { font-size: 11px; color: var(--subtle); margin-top: 4px; }
.kanban-actions { display: flex; flex-wrap: wrap; gap: 3px; margin-top: 8px; }
.kanban-empty { text-align: center; color: var(--subtle); font-size: 12px; padding: 20px 0; }

/* ---- MODAL ---- */
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 1000; display: flex; align-items: center; justify-content: center; }
.modal-box { background: #fff; border-radius: var(--radius-lg); padding: 0; width: 640px; max-width: 95vw; max-height: 88vh; overflow-y: auto; box-shadow: 0 25px 60px rgba(0,0,0,.3); }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1px solid var(--border); position: sticky; top: 0; background: #fff; z-index: 1; }
.modal-header h3 { font-size: 16px; font-weight: 700; color: var(--navy); }
.modal-close { background: var(--bg); border: none; width: 30px; height: 30px; border-radius: 50%; cursor: pointer; font-size: 14px; color: var(--muted); display: flex; align-items: center; justify-content: center; }
.modal-close:hover { background: var(--border); }
.modal-form { padding: 20px 24px; }
.modal-footer { display: flex; gap: 10px; margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border); }

/* ---- PROFILE ---- */
.profile-grid { display: grid; grid-template-columns: 320px 1fr; gap: 20px; }
.profile-left { display: flex; flex-direction: column; gap: 16px; }
.profile-right { display: flex; flex-direction: column; gap: 16px; }
.profile-card .card-body { padding: 24px; }
.profile-header { text-align: center; margin-bottom: 20px; }
.profile-avatar { width: 64px; height: 64px; background: linear-gradient(135deg, var(--navy), var(--navy3)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 24px; font-weight: 800; margin: 0 auto 12px; }
.profile-header h2 { font-size: 17px; font-weight: 800; color: var(--navy); margin-bottom: 8px; }
.profile-actions { display: flex; gap: 8px; margin-bottom: 16px; justify-content: center; }
.detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f1f5f9; gap: 8px; }
.detail-label { font-size: 12px; color: var(--muted); display: flex; align-items: center; gap: 5px; white-space: nowrap; }
.detail-label svg { width: 13px; height: 13px; }
.detail-val { font-size: 12px; font-weight: 600; color: var(--text); text-align: right; word-break: break-all; max-width: 60%; }
.pipeline-btn { display: block; width: 100%; padding: 8px 12px; margin-bottom: 6px; background: #f8fafc; border: 1.5px solid var(--border); border-radius: 8px; font-size: 12px; cursor: pointer; text-align: left; transition: all .2s; }
.pipeline-btn:hover { background: var(--bg); }
.pipeline-btn.active { font-weight: 700; }

/* ---- DOCS ---- */
.doc-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; }
.doc-item { padding: 12px; border-radius: var(--radius-sm); border: 2px solid; cursor: pointer; transition: all .2s; text-align: center; }
.doc-icon svg { width: 22px; height: 22px; }
.doc-name { font-size: 12px; font-weight: 600; color: var(--navy); margin: 6px 0 4px; }
.doc-select { font-size: 11px; font-weight: 700; border: none; background: transparent; cursor: pointer; width: 100%; text-align: center; }

/* ---- NOTES ---- */
.note-form textarea { width: 100%; margin-bottom: 8px; min-height: 70px; }
.notes-list { max-height: 320px; overflow-y: auto; margin-top: 16px; }
.note-item { padding: 12px 14px; background: #f8fafc; border-radius: var(--radius-sm); margin-bottom: 8px; border-left: 3px solid var(--gold); }
.note-text { font-size: 13px; color: var(--text2); }
.note-meta { font-size: 11px; color: var(--subtle); margin-top: 5px; }

/* ---- TASKS ---- */
.task-item { display: flex; gap: 10px; padding: 10px 0; border-bottom: 1px solid #f1f5f9; align-items: flex-start; }
.task-item:last-child { border-bottom: none; }
.task-item.completed { opacity: .65; }
.task-check { background: none; border: none; cursor: pointer; color: var(--muted); padding: 0; display: flex; margin-top: 1px; }
.task-check.done { color: var(--green); }
.task-check svg { width: 18px; height: 18px; }
.task-body { flex: 1; }
.task-title { font-size: 13px; font-weight: 600; color: var(--navy); }
.task-title.done-text { text-decoration: line-through; color: var(--subtle); }
.task-meta { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 4px; font-size: 11px; color: var(--muted); }

/* ---- EMPLOYEES ---- */
.emp-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap: 16px; }
.emp-card { padding: 0; overflow: hidden; }
.emp-card-top { text-align: center; padding: 24px 20px 16px; border-bottom: 1px solid var(--border); }
.emp-avatar { width: 56px; height: 56px; background: linear-gradient(135deg, var(--navy), var(--navy3)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; font-weight: 800; margin: 0 auto 10px; }
.emp-name { font-size: 15px; font-weight: 800; color: var(--navy); }
.emp-email { font-size: 12px; color: var(--muted); margin: 4px 0 8px; }
.emp-stats { display: grid; grid-template-columns: repeat(3,1fr); padding: 14px 0; border-bottom: 1px solid var(--border); }
.emp-stat { text-align: center; padding: 0 10px; border-right: 1px solid var(--border); }
.emp-stat:last-child { border-right: none; }
.emp-stat-val { font-size: 20px; font-weight: 800; color: var(--navy); }
.emp-stat-label { font-size: 10px; color: var(--muted); margin-top: 2px; }
.emp-actions { display: flex; gap: 8px; padding: 14px 20px; justify-content: center; }

/* ---- EMAIL / TABS ---- */
.tabs { display: flex; gap: 4px; background: #fff; padding: 6px; border-radius: var(--radius); width: fit-content; box-shadow: var(--shadow); margin-bottom: 20px; }
.tab-link { padding: 8px 18px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 500; color: var(--muted); text-decoration: none; transition: all .2s; }
.tab-link.active { background: linear-gradient(135deg, var(--navy), var(--navy3)); color: #fff; font-weight: 700; }
.tab-link:hover:not(.active) { background: var(--bg); }
.template-item { padding: 10px 14px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); cursor: pointer; margin-bottom: 8px; transition: all .2s; }
.template-item:hover { border-color: var(--gold); background: #fffbeb; }
.template-name { font-size: 13px; font-weight: 700; color: var(--navy); }
.template-subject { font-size: 11px; color: var(--muted); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.template-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px,1fr)); gap: 16px; }
.template-card { padding: 0; }
.template-card-header { padding: 14px 16px 6px; font-size: 14px; font-weight: 700; color: var(--navy); }
.template-card-subject { padding: 0 16px 8px; font-size: 12px; color: var(--blue2); font-weight: 600; }
.template-card-body { padding: 0 16px 12px; font-size: 12px; color: var(--muted); max-height: 100px; overflow: hidden; }
.template-card-footer { padding: 12px 16px; border-top: 1px solid var(--border); display: flex; gap: 8px; }

/* ---- LOGIN ---- */
.login-body { background: linear-gradient(135deg, var(--navy) 0%, var(--navy2) 50%, var(--navy3) 100%); display: flex; align-items: center; justify-content: center; min-height: 100vh; }
.login-wrapper { width: 100%; display: flex; align-items: center; justify-content: center; padding: 20px; }
.login-card { background: #fff; border-radius: var(--radius-lg); padding: 44px 40px; width: 420px; max-width: 100%; box-shadow: 0 25px 60px rgba(0,0,0,.4); }
.login-logo { display: flex; align-items: center; gap: 14px; justify-content: center; margin-bottom: 24px; }
.login-logo-text { display: flex; flex-direction: column; }
.login-brand { font-size: 20px; font-weight: 900; color: var(--navy); text-transform: uppercase; letter-spacing: .5px; }
.login-sub { font-size: 10px; font-weight: 700; color: var(--red); letter-spacing: 2px; text-transform: uppercase; }
.login-heading { font-size: 15px; font-weight: 600; color: var(--muted); text-align: center; margin-bottom: 24px; }
.login-form .form-group { margin-bottom: 16px; }
.login-form .btn-full { margin-top: 8px; }
.login-demo { margin-top: 20px; padding: 14px; background: var(--bg); border-radius: var(--radius-sm); font-size: 12px; color: var(--muted); line-height: 1.8; }
.login-demo strong { color: var(--text); }
.login-demo code { background: #e2e8f0; padding: 1px 5px; border-radius: 3px; font-size: 11px; }

/* ---- UTILS ---- */
.text-muted { color: var(--muted); }
.text-center { text-align: center; }
.back-link { display: inline-flex; align-items: center; gap: 6px; color: var(--muted); text-decoration: none; font-size: 13px; margin-bottom: 20px; }
.back-link:hover { color: var(--navy); }
.back-link svg { width: 14px; height: 14px; }

/* ---- RESPONSIVE ---- */
@media (max-width: 1200px) {
    .charts-row { grid-template-columns: 1fr 1fr; }
    .profile-grid { grid-template-columns: 1fr; }
    .two-col-wide { grid-template-columns: 1fr; }
}
@media (max-width: 900px) {
    .bottom-row, .two-col { grid-template-columns: 1fr; }
    .charts-row { grid-template-columns: 1fr; }
    .kpi-grid { grid-template-columns: repeat(2,1fr); }
    .doc-grid { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 600px) {
    .sidebar { width: 60px; }
    .logo-text, .nav-item span, .user-info { display: none; }
    .nav-item { justify-content: center; padding: 10px; }
    .page-body { padding: 12px; }
    .kpi-grid { grid-template-columns: 1fr 1fr; }
    .modal-box { width: 95vw; }
    .form-grid { grid-template-columns: 1fr; }
}
