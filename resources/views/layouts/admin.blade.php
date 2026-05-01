<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trisaka Aircond - Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Premium Black & Gold Palette */
            --gold: #D4AF37;
            --gold-light: #F3DB8B;
            --gold-dark: #AA7C11;
            
            --bg-base: #050505;
            --bg-surface: #0A0A0A;
            --bg-elevated: #141414;
            --bg-highest: #1F1F1F;
            
            --border-soft: rgba(255, 255, 255, 0.05);
            --border-strong: rgba(212, 175, 55, 0.15);
            
            --text-main: #FFFFFF;
            --text-muted: #9CA3AF;
            --text-subtle: #6B7280;
            
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --info: #3B82F6;
            
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            
            --shadow-glow: 0 0 20px rgba(212, 175, 55, 0.1);
            --shadow-card: 0 4px 20px rgba(0, 0, 0, 0.4);
            
            /* Legacy mappings for existing classes */
            --gray-dark: var(--bg-surface);
            --gray-mid: var(--bg-elevated);
            --gray-card: var(--bg-elevated);
            --gray-border: var(--border-soft);
            --gray-text: var(--text-muted);
            --white: var(--text-main);
            --white-soft: #F3F4F6;
            
            --primary: var(--bg-surface);
            --sidebar: rgba(10, 10, 10, 0.95);
            --sidebar-hover: rgba(255, 255, 255, 0.03);
            --sidebar-active: var(--gold);
            --accent: var(--gold);
            --accent-light: rgba(212, 175, 55, 0.1);
            --bg: var(--bg-base);
            --card: var(--bg-elevated);
            --text: var(--text-main);
            --text-light: var(--text-muted);
            --border: var(--border-soft);
            --radius: var(--radius-md);
        }

        * { margin:0; padding:0; box-sizing:border-box; }
        body { 
            font-family: 'Outfit', sans-serif; 
            background: var(--bg); 
            color: var(--text); 
            display: flex; 
            min-height: 100vh;
            background-image: radial-gradient(circle at 100% 0%, rgba(212,175,55,0.03) 0%, transparent 25%), 
                              radial-gradient(circle at 0% 100%, rgba(212,175,55,0.02) 0%, transparent 25%);
            background-attachment: fixed;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-base); }
        ::-webkit-scrollbar-thumb { background: var(--gold-dark); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--gold); }

        /* SIDEBAR */
        .sidebar { 
            width: 260px; 
            background: var(--sidebar); 
            backdrop-filter: blur(20px);
            color: white; 
            position: fixed; 
            height: 100vh; 
            overflow-y: auto; 
            display: flex; 
            flex-direction: column; 
            z-index: 100; 
            border-right: 1px solid var(--border-soft); 
            box-shadow: 4px 0 24px rgba(0,0,0,0.4);
        }
        .sidebar-brand { padding: 24px 20px; border-bottom: 1px solid var(--border-soft); }
        .sidebar-brand h2 { font-size: 18px; color: var(--gold); letter-spacing: 2px; font-weight: 800; background: linear-gradient(135deg, #FFD700, #D4AF37); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .sidebar-brand small { color: var(--text-subtle); font-size: 12px; font-weight: 500; }
        
        .sidebar-user { padding: 20px; border-bottom: 1px solid var(--border-soft); display: flex; align-items: center; gap: 14px; background: rgba(255,255,255,0.01); }
        .sidebar-user .avatar { width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, var(--gold), var(--gold-dark)); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; color: var(--bg-base); box-shadow: 0 4px 12px rgba(212,175,55,0.2); }
        .sidebar-user .user-detail { flex:1; }
        .sidebar-user .user-detail .name { font-size: 14px; font-weight: 700; color: white; letter-spacing: 0.5px; }
        .sidebar-user .user-detail .role { font-size: 11px; color: var(--gold); font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-top: 2px;}
        
        .sidebar-nav { flex: 1; padding: 16px 0; }
        .sidebar-nav .nav-label { font-size: 10px; text-transform: uppercase; color: var(--text-subtle); padding: 16px 24px 8px; letter-spacing: 2px; font-weight: 700; }
        .sidebar-nav a { display: flex; align-items: center; gap: 12px; color: var(--text-muted); text-decoration: none; padding: 12px 24px; font-size: 14px; font-weight: 500; transition: all .3s cubic-bezier(0.4, 0, 0.2, 1); position: relative; }
        .sidebar-nav a:hover { background: var(--sidebar-hover); color: var(--white); padding-left: 28px; }
        .sidebar-nav a.active { background: linear-gradient(90deg, rgba(212,175,55,0.1) 0%, transparent 100%); color: var(--gold); border-left: 3px solid var(--gold); padding-left: 21px; font-weight: 600; }
        .sidebar-nav a .badge-nav { background: var(--gold); color: var(--bg-base); font-size: 10px; padding: 2px 8px; border-radius: 12px; margin-left: auto; font-weight: 700; box-shadow: 0 2px 8px rgba(212,175,55,0.3); }
        .sidebar-nav a .badge-nav.orange { background: var(--warning); color: var(--bg-base); box-shadow: 0 2px 8px rgba(245,158,11,0.3); }
        .sidebar-nav a .badge-nav.red { background: var(--danger); color: white; box-shadow: 0 2px 8px rgba(239,68,68,0.3); }
        
        .sidebar-footer { padding: 16px 20px; border-top: 1px solid var(--border-soft); background: rgba(0,0,0,0.2); }
        .sidebar-footer button { background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: #ef4444; padding: 10px; width: 100%; border-radius: var(--radius-sm); cursor: pointer; font-size: 13px; font-weight: 600; transition: all .2s; display: flex; justify-content: center; align-items: center; gap: 8px;}
        .sidebar-footer button:hover { background: #ef4444; color: white; box-shadow: 0 4px 12px rgba(239,68,68,0.3); transform: translateY(-2px); }

        /* MAIN */
        .main { margin-left: 260px; flex: 1; min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { background: rgba(10, 10, 10, 0.8); padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-soft); position: sticky; top: 0; z-index: 50; backdrop-filter: blur(16px); }
        .topbar h2 { font-size: 20px; font-weight: 800; color: var(--white); letter-spacing: -0.5px; }
        .topbar .topbar-right { display: flex; align-items: center; gap: 16px; }
        .topbar .search-box { padding: 10px 16px; border: 1px solid var(--border-soft); border-radius: var(--radius-sm); font-size: 13px; width: 300px; background: rgba(255,255,255,0.03); color: var(--white); transition: all 0.3s; font-family: 'Outfit', sans-serif;}
        .topbar .search-box::placeholder { color: var(--text-muted); }
        .topbar .search-box:focus { outline: none; border-color: var(--gold-dark); background: rgba(0,0,0,0.5); box-shadow: 0 0 0 3px rgba(212,175,55,0.1); }
        .topbar .top-avatar { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, var(--gold), var(--gold-dark)); display: flex; align-items: center; justify-content: center; color: var(--bg-base); font-weight: 800; font-size: 14px; box-shadow: 0 2px 10px rgba(212,175,55,0.2); cursor: pointer; transition: transform 0.2s;}
        .topbar .top-avatar:hover { transform: scale(1.05); }
        .topbar-date { color: var(--gold); font-size: 13px; font-weight: 500; }

        .content { padding: 32px; flex: 1; }

        /* CARDS */
        .card { background: var(--bg-elevated); border-radius: var(--radius-lg); padding: 24px; margin-bottom: 24px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-card); transition: all 0.3s ease; position: relative; overflow: hidden; }
        .card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 1px; background: linear-gradient(90deg, transparent, rgba(212,175,55,0.2), transparent); }
        .card:hover { border-color: var(--border-strong); box-shadow: 0 8px 30px rgba(0,0,0,0.6), var(--shadow-glow); }
        .card h3 { font-size: 16px; margin-bottom: 20px; color: var(--white); font-weight: 700; letter-spacing: 0.5px; display: flex; align-items: center; gap: 8px;}
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }

        /* STAT CARDS */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 32px; }
        .stat-card { background: var(--bg-elevated); border-radius: var(--radius-lg); padding: 24px; border: 1px solid var(--border-soft); transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: var(--shadow-card); position: relative; overflow: hidden;}
        .stat-card::after { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(212,175,55,0.05) 0%, transparent 70%); opacity: 0; transition: opacity 0.4s; pointer-events: none; }
        .stat-card:hover { border-color: var(--gold-dark); transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.5), 0 0 20px rgba(212,175,55,0.1) inset; }
        .stat-card:hover::after { opacity: 1; }
        .stat-card .stat-top { display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px; position: relative; z-index: 1;}
        .stat-card .stat-icon { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: inset 0 0 0 1px rgba(255,255,255,0.1); }
        .stat-card .stat-icon.blue { background: linear-gradient(135deg, rgba(59,130,246,0.2), rgba(37,99,235,0.1)); color: #60A5FA; border: 1px solid rgba(59,130,246,0.2); }
        .stat-card .stat-icon.green { background: linear-gradient(135deg, rgba(16,185,129,0.2), rgba(5,150,105,0.1)); color: #34D399; border: 1px solid rgba(16,185,129,0.2); }
        .stat-card .stat-icon.purple { background: linear-gradient(135deg, rgba(139,92,246,0.2), rgba(109,40,217,0.1)); color: #A78BFA; border: 1px solid rgba(139,92,246,0.2); }
        .stat-card .stat-icon.orange { background: linear-gradient(135deg, rgba(212,175,55,0.2), rgba(170,124,17,0.1)); color: var(--gold); border: 1px solid rgba(212,175,55,0.2); }
        .stat-card .stat-change { font-size: 11px; padding: 4px 10px; border-radius: 20px; font-weight: 700; letter-spacing: 0.5px; }
        .stat-card .stat-change.up { background: rgba(16,185,129,0.15); color: #34D399; border: 1px solid rgba(16,185,129,0.2); }
        .stat-card .stat-change.down { background: rgba(239,68,68,0.15); color: #F87171; border: 1px solid rgba(239,68,68,0.2); }
        .stat-card .stat-change.neutral { background: rgba(156,163,175,0.15); color: #9CA3AF; border: 1px solid rgba(156,163,175,0.2); }
        .stat-card .stat-value { font-size: 28px; font-weight: 800; color: var(--white); font-family: 'Outfit', sans-serif; letter-spacing: -1px; position: relative; z-index: 1;}
        .stat-card .stat-label { font-size: 13px; color: var(--text-muted); margin-top: 4px; font-weight: 500; position: relative; z-index: 1;}
        .stat-card .stat-sub { font-size: 12px; color: var(--text-subtle); margin-top: 6px; position: relative; z-index: 1;}

        /* GRID */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .grid-3 { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; }
        .grid-tech { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
        
        @media (max-width: 1024px) {
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
        }

        /* TABLE */
        .table-responsive { overflow-x: auto; margin: 0 -24px; padding: 0 24px; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        table th { padding: 14px 16px; text-align: left; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid var(--border-soft); background: rgba(255,255,255,0.02); font-weight: 700; white-space: nowrap;}
        table td { padding: 16px; font-size: 14px; border-bottom: 1px solid var(--border-soft); color: var(--white); font-weight: 400; transition: background 0.2s;}
        table tr:last-child td { border-bottom: none; }
        table tr:hover td { background: rgba(212,175,55,0.05); }

        /* BADGE */
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; display: inline-block; }
        .badge-success { background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.2); }
        .badge-danger { background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.2); }
        .badge-warning { background: rgba(245, 158, 11, 0.15); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.2); }
        .badge-info { background: rgba(212, 175, 55, 0.15); color: var(--gold); border: 1px solid rgba(212, 175, 55, 0.2); }
        .badge-purple { background: rgba(139, 92, 246, 0.15); color: #A78BFA; border: 1px solid rgba(139, 92, 246, 0.2); }

        /* BUTTONS */
        .btn { padding: 10px 20px; border: none; border-radius: var(--radius-sm); cursor: pointer; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-weight: 600; transition: all .3s cubic-bezier(0.4, 0, 0.2, 1); font-family: 'Outfit', sans-serif; letter-spacing: 0.5px; }
        .btn-primary { background: linear-gradient(135deg, var(--gold), var(--gold-dark)); color: var(--bg-base); box-shadow: 0 4px 12px rgba(212,175,55,0.2); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(212,175,55,0.4); background: linear-gradient(135deg, #FFD700, var(--gold)); }
        .btn-success { background: linear-gradient(135deg, #10B981, #059669); color: white; box-shadow: 0 4px 12px rgba(16,185,129,0.2); }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16,185,129,0.4); }
        .btn-danger { background: linear-gradient(135deg, #EF4444, #DC2626); color: white; box-shadow: 0 4px 12px rgba(239,68,68,0.2); }
        .btn-danger:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(239,68,68,0.4); }
        .btn-warning { background: linear-gradient(135deg, #F59E0B, #D97706); color: white; box-shadow: 0 4px 12px rgba(245,158,11,0.2); }
        .btn-ghost { background: rgba(255,255,255,0.03); color: var(--white); border: 1px solid var(--border-soft); }
        .btn-ghost:hover { background: rgba(212,175,55,0.1); color: var(--gold); border-color: rgba(212,175,55,0.3); transform: translateY(-2px); }
        .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 6px; }
        .btn-icon { padding: 8px; border-radius: 8px; background: rgba(255,255,255,0.03); border: 1px solid var(--border-soft); cursor: pointer; font-size: 14px; color: var(--text-muted); display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; transition: all 0.2s;}
        .btn-icon:hover { background: rgba(212,175,55,0.1); color: var(--gold); border-color: rgba(212,175,55,0.3); transform: translateY(-2px); }

        /* FORM */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; font-size: 13px; color: var(--text-muted); letter-spacing: 0.5px;}
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 16px; border: 1px solid var(--border-soft); border-radius: var(--radius-sm); font-size: 14px; background: rgba(0,0,0,0.2); color: var(--white); transition: all .3s; font-family: 'Outfit', sans-serif; }
        .form-group input::placeholder, .form-group textarea::placeholder { color: var(--text-subtle); }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: var(--gold-dark); background: rgba(0,0,0,0.5); box-shadow: 0 0 0 3px rgba(212,175,55,0.1); }
        .form-group select option { background: var(--bg-elevated); color: var(--white); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-inline { display: flex; gap: 12px; align-items: end; flex-wrap: wrap; }

        /* ALERT */
        .alert { padding: 14px 20px; border-radius: var(--radius-sm); margin-bottom: 24px; font-size: 14px; display: flex; align-items: center; gap: 12px; font-weight: 500; animation: slideIn 0.3s ease-out;}
        @keyframes slideIn { from { transform: translateY(-10px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .alert-success { background: rgba(16, 185, 129, 0.1); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.2); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.05); }
        .alert-error { background: rgba(239, 68, 68, 0.1); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.2); box-shadow: 0 4px 15px rgba(239, 68, 68, 0.05); }

        /* MODAL */
        .modal-overlay { display: none; position: fixed; top:0; left:0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center; backdrop-filter: blur(8px); }
        .modal-overlay.show { display: flex; animation: fadeIn 0.2s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .modal-box { background: var(--bg-elevated); padding: 32px; border-radius: var(--radius-lg); width: 560px; max-width: 90%; max-height: 85vh; overflow-y: auto; box-shadow: 0 25px 50px rgba(0,0,0,0.5), 0 0 0 1px var(--border-soft); transform: scale(0.95); transition: transform 0.2s ease-out; }
        .modal-overlay.show .modal-box { transform: scale(1); }
        .modal-box h3 { font-size: 20px; margin-bottom: 24px; color: var(--white); font-weight: 700; border-bottom: 1px solid var(--border-soft); padding-bottom: 16px;}

        /* SCHEDULE CARD */
        .schedule-item { display: flex; gap: 16px; padding: 16px; border: 1px solid var(--border-soft); border-radius: var(--radius-md); margin-bottom: 12px; transition: all .3s; background: rgba(255,255,255,0.01); }
        .schedule-item:hover { border-color: var(--border-strong); background: rgba(212, 175, 55, 0.03); transform: translateX(4px); box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
        .schedule-time { text-align: center; min-width: 65px; display: flex; flex-direction: column; justify-content: center;}
        .schedule-time .time { font-size: 16px; font-weight: 800; color: var(--white); }
        .schedule-time .period { font-size: 11px; color: var(--gold); font-weight: 600; text-transform: uppercase; margin-top: 2px;}
        .schedule-divider { width: 4px; background: var(--gold-dark); border-radius: 4px; }
        .schedule-divider.green { background: #10B981; }
        .schedule-divider.orange { background: #F59E0B; }
        .schedule-divider.gray { background: var(--text-subtle); }
        .schedule-detail { flex: 1; display: flex; flex-direction: column; justify-content: center;}
        .schedule-detail .name { font-weight: 700; font-size: 14px; color: var(--white); margin-bottom: 4px;}
        .schedule-detail .desc { font-size: 13px; color: var(--text-muted); }
        .schedule-detail .loc { font-size: 12px; color: var(--text-subtle); margin-top: 6px; display: flex; align-items: center; gap: 4px;}
        .schedule-badge { display: flex; align-items: start; gap: 8px; }
        .tech-avatar { width: 32px; height: 32px; border-radius: 10px; background: linear-gradient(135deg, var(--gold), var(--gold-dark)); display: flex; align-items: center; justify-content: center; color: var(--bg-base); font-size: 12px; font-weight: 800; box-shadow: 0 2px 8px rgba(212,175,55,0.2); }

        /* TECH CARD */
        .tech-card { background: var(--bg-elevated); border: 1px solid var(--border-soft); border-radius: var(--radius-lg); padding: 24px; text-align: center; transition: all 0.4s; position: relative; overflow: hidden;}
        .tech-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(90deg, var(--gold-dark), var(--gold), var(--gold-dark)); opacity: 0; transition: opacity 0.4s; }
        .tech-card:hover { border-color: var(--border-strong); box-shadow: 0 12px 30px rgba(0,0,0,0.5), var(--shadow-glow); transform: translateY(-4px); }
        .tech-card:hover::before { opacity: 1; }
        .tech-card .tech-avatar-lg { width: 64px; height: 64px; border-radius: 16px; background: linear-gradient(135deg, var(--gold), var(--gold-dark)); margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; color: var(--bg-base); font-size: 24px; font-weight: 800; box-shadow: 0 8px 16px rgba(212,175,55,0.2); }
        .tech-card .tech-name { font-weight: 800; font-size: 16px; color: var(--white); margin-bottom: 2px;}
        .tech-card .tech-role { font-size: 13px; color: var(--gold); font-weight: 500;}
        .tech-card .tech-stats { display: flex; justify-content: center; gap: 24px; margin: 20px 0; padding: 12px 0; border-top: 1px dashed var(--border-soft); border-bottom: 1px dashed var(--border-soft); }
        .tech-card .tech-stat-item { text-align: center; }
        .tech-card .tech-stat-item .val { font-weight: 800; font-size: 18px; color: var(--white); }
        .tech-card .tech-stat-item .lbl { font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-top: 2px;}
        .tech-card .tech-status { font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 20px; display: inline-block;}
        .tech-card .tech-status.active { background: rgba(16,185,129,0.1); color: #34D399; border: 1px solid rgba(16,185,129,0.2); }

        /* CONTRACT CARD */
        .contract-card { background: rgba(255,255,255,0.02); border: 1px solid var(--border-soft); border-radius: var(--radius-md); padding: 20px; margin-bottom: 16px; transition: all 0.3s; }
        .contract-card:hover { background: rgba(255,255,255,0.04); border-color: var(--border-strong); }
        .contract-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px; }
        .contract-header h4 { font-size: 15px; font-weight: 700; color: var(--white); }
        .contract-header small { color: var(--gold); font-size: 12px; font-weight: 600; background: rgba(212,175,55,0.1); padding: 2px 8px; border-radius: 10px;}
        .contract-stats { display: flex; gap: 24px; margin: 16px 0 12px; font-size: 13px; color: var(--text-muted); }
        .contract-stats span { display: flex; align-items: center; gap: 6px; }
        .progress-bar { height: 8px; background: rgba(0,0,0,0.5); border-radius: 4px; margin: 12px 0; overflow: hidden; box-shadow: inset 0 1px 3px rgba(0,0,0,0.3); }
        .progress-bar .fill { height: 100%; border-radius: 4px; position: relative; overflow: hidden; }
        .progress-bar .fill::after { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent); animation: shimmer 2s infinite; }
        @keyframes shimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }
        .progress-bar .fill.green { background: linear-gradient(90deg, #10B981, #34D399); }
        .progress-bar .fill.orange { background: linear-gradient(90deg, #F59E0B, #FBBF24); }
        .progress-bar .fill.red { background: linear-gradient(90deg, #EF4444, #F87171); }

        /* CHART BAR */
        .chart-container { display: flex; align-items: end; justify-content: space-between; gap: 8px; height: 180px; padding: 20px 0 10px; border-bottom: 1px solid var(--border-soft); margin-bottom: 10px;}
        .chart-bar { flex: 1; background: linear-gradient(180deg, rgba(212,175,55,0.4) 0%, rgba(212,175,55,0.05) 100%); border-radius: 4px 4px 0 0; min-width: 12px; position: relative; cursor: pointer; transition: all .3s; border-top: 1px solid rgba(212,175,55,0.5); }
        .chart-bar:hover { background: linear-gradient(180deg, var(--gold) 0%, rgba(212,175,55,0.2) 100%); border-top-color: #FFD700; box-shadow: 0 -5px 15px rgba(212,175,55,0.2); }
        .chart-bar .chart-tooltip { display: none; position: absolute; bottom: calc(100% + 10px); left: 50%; transform: translateX(-50%); background: var(--bg-highest); color: var(--gold); padding: 6px 12px; border-radius: 6px; font-size: 11px; font-weight: 700; white-space: nowrap; border: 1px solid rgba(212,175,55,0.3); box-shadow: 0 4px 12px rgba(0,0,0,0.5); z-index: 10;}
        .chart-bar:hover .chart-tooltip { display: block; animation: tooltipFade 0.2s ease-out; }
        @keyframes tooltipFade { from { opacity: 0; transform: translate(-50%, 5px); } to { opacity: 1; transform: translate(-50%, 0); } }
        .chart-labels { display: flex; gap: 8px; justify-content: space-between; }
        .chart-labels span { flex: 1; text-align: center; font-size: 10px; color: var(--text-muted); font-weight: 600; }

        /* LAYANAN SELECT */
        .layanan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px; margin-bottom: 20px; }
        .layanan-option { border: 2px solid var(--border-soft); border-radius: var(--radius-md); padding: 16px 12px; text-align: center; cursor: pointer; transition: all .3s cubic-bezier(0.4, 0, 0.2, 1); background: rgba(0,0,0,0.2); }
        .layanan-option:hover { border-color: rgba(212,175,55,0.4); background: rgba(212,175,55,0.05); transform: translateY(-2px); }
        .layanan-option.selected { border-color: var(--gold); background: rgba(212,175,55,0.1); box-shadow: 0 4px 15px rgba(212,175,55,0.15); }
        .layanan-option .lo-name { font-size: 13px; font-weight: 700; color: var(--white); margin-bottom: 6px;}
        .layanan-option .lo-price { font-size: 12px; color: var(--gold); font-weight: 600; }

        /* NOTA PREVIEW */
        .nota-preview { background: var(--bg-surface); border: 1px solid var(--border-soft); border-radius: var(--radius-md); padding: 32px; color: var(--white); font-family: 'Courier New', Courier, monospace; box-shadow: inset 0 0 20px rgba(0,0,0,0.5); position: relative;}
        .nota-preview::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 6px; background: repeating-linear-gradient(45deg, var(--gold), var(--gold) 10px, transparent 10px, transparent 20px); opacity: 0.5; border-radius: var(--radius-md) var(--radius-md) 0 0; }
        .nota-preview .nota-header { text-align: center; margin-bottom: 24px; margin-top: 10px;}
        .nota-preview .nota-header h3 { color: var(--gold); font-size: 20px; font-weight: 800; letter-spacing: 2px; font-family: 'Outfit', sans-serif;}
        .nota-preview .nota-header p { font-size: 12px; color: var(--text-muted); font-family: 'Outfit', sans-serif; margin-top: 4px;}
        .nota-line { border-top: 1px dashed rgba(255,255,255,0.2); margin: 16px 0; }

        /* RANKING */
        .rank-item { display: flex; align-items: center; gap: 16px; padding: 12px 0; border-bottom: 1px solid var(--border-soft); transition: background 0.2s; border-radius: 8px;}
        .rank-item:hover { background: rgba(255,255,255,0.02); padding-left: 8px; padding-right: 8px; margin: 0 -8px; }
        .rank-item:last-child { border: none; }
        .rank-num { width: 32px; height: 32px; border-radius: 8px; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800; color: var(--text-subtle); }
        .rank-num.gold { background: linear-gradient(135deg, rgba(212,175,55,0.2), rgba(170,124,17,0.1)); color: var(--gold); border: 1px solid rgba(212,175,55,0.3); box-shadow: 0 0 10px rgba(212,175,55,0.2); }
        .rank-num.silver { background: linear-gradient(135deg, rgba(156,163,175,0.2), rgba(107,114,128,0.1)); color: #D1D5DB; border: 1px solid rgba(156,163,175,0.3); }
        .rank-num.bronze { background: linear-gradient(135deg, rgba(180,83,9,0.2), rgba(146,64,14,0.1)); color: #F59E0B; border: 1px solid rgba(180,83,9,0.3); }
        .rank-info { flex: 1; }
        .rank-info .rank-name { font-size: 14px; font-weight: 700; color: var(--white); margin-bottom: 2px;}
        .rank-info .rank-sub { font-size: 12px; color: var(--text-muted); }
        .rank-pct { font-size: 15px; font-weight: 800; color: var(--gold); }
        .rank-bar { height: 6px; background: rgba(0,0,0,0.3); border-radius: 3px; margin-top: 6px; overflow: hidden; }
        .rank-bar .fill { height: 100%; background: linear-gradient(90deg, var(--gold-dark), var(--gold)); border-radius: 3px; box-shadow: 0 0 8px rgba(212,175,55,0.5); }

        /* TABS */
        .tabs { display: flex; gap: 8px; margin-bottom: 24px; background: rgba(0,0,0,0.3); padding: 6px; border-radius: 12px; border: 1px solid var(--border-soft); overflow-x: auto;}
        .tab { padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; color: var(--text-muted); transition: all .3s; white-space: nowrap;}
        .tab.active { background: linear-gradient(135deg, rgba(212,175,55,0.15), rgba(212,175,55,0.05)); color: var(--gold); box-shadow: 0 2px 8px rgba(0,0,0,0.2); border: 1px solid rgba(212,175,55,0.2); }
        .tab:hover:not(.active) { color: var(--white); background: rgba(255,255,255,0.05); }

        /* FILTER ROW */
        .filter-row { display: flex; gap: 12px; margin-bottom: 24px; align-items: center; flex-wrap: wrap; background: rgba(255,255,255,0.01); padding: 16px; border-radius: var(--radius-md); border: 1px solid var(--border-soft); }
        .filter-row input, .filter-row select { padding: 10px 16px; border: 1px solid var(--border-soft); border-radius: var(--radius-sm); font-size: 13px; background: rgba(0,0,0,0.3); color: var(--white); font-family: 'Outfit', sans-serif; font-weight: 500; transition: all 0.3s;}
        .filter-row input:focus, .filter-row select:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 2px rgba(212,175,55,0.1); }
        .filter-row select option { background: var(--bg-elevated); color: var(--white); }

        /* UTILS */
        .text-right { text-align: right; }
        .mt-10 { margin-top: 10px; }
        .mb-10 { margin-bottom: 10px; }
        .mb-16 { margin-bottom: 16px; }
        .mb-24 { margin-bottom: 24px; }
        .flex { display: flex; gap: 12px; }
        .flex-between { display: flex; justify-content: space-between; align-items: center; }
        .text-gold { color: var(--gold); }
        .font-bold { font-weight: 700; }
        
        /* Pagination */
        .pagination { display: flex; gap: 8px; list-style: none; margin-top: 24px; justify-content: center; }
        .pagination li a, .pagination li span { padding: 8px 14px; border-radius: 8px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-soft); color: var(--text-muted); text-decoration: none; font-size: 13px; font-weight: 600; transition: all 0.2s; }
        .pagination li.active span { background: var(--gold); color: var(--bg-base); border-color: var(--gold); box-shadow: 0 4px 10px rgba(212,175,55,0.3); }
        .pagination li a:hover { background: rgba(212,175,55,0.1); color: var(--gold); border-color: rgba(212,175,55,0.3); }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h2>TRISAKA.AIRCOND</h2>
            <small>Dashboard v2.0</small>
        </div>
        <div class="sidebar-user">
            <div class="avatar">{{ strtoupper(substr(Auth::guard('admin')->user()->nama, 0, 1)) }}</div>
            <div class="user-detail">
                <div class="name">{{ Auth::guard('admin')->user()->nama }}</div>
                <div class="role">{{ Auth::guard('admin')->user()->role == 'owner' ? '👑 Owner' : '🛠️ Admin' }}</div>
            </div>
        </div>
        <div class="sidebar-nav">
            <div class="nav-label">Utama</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 Dashboard</a>
            <a href="{{ route('transaksi.create') }}" class="{{ request()->routeIs('transaksi.create') ? 'active' : '' }}">💰 Kasir / Transaksi
                @php $pendingCount = \App\Models\Transaksi::where('status','pending')->count(); @endphp
                @if($pendingCount > 0)<span class="badge-nav orange">{{ $pendingCount }}</span>@endif
            </a>
            <a href="{{ route('jadwal.index') }}" class="{{ request()->routeIs('jadwal.*') ? 'active' : '' }}">📅 Jadwal Teknisi
                @php $todayJobs = \App\Models\Jadwal::whereDate('tanggal', today())->count(); @endphp
                @if($todayJobs > 0)<span class="badge-nav">{{ $todayJobs }}</span>@endif
            </a>

            <div class="nav-label">Data</div>
            <a href="{{ route('customer.index') }}" class="{{ request()->routeIs('customer.*') ? 'active' : '' }}">👥 Data Customer</a>
            <a href="{{ route('teknisi.index') }}" class="{{ request()->routeIs('teknisi.*') ? 'active' : '' }}">👷 Data Teknisi</a>
            <a href="{{ route('produk.index') }}" class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">📦 Data Produk</a>
            <a href="{{ route('kontrak.index') }}" class="{{ request()->routeIs('kontrak.*') ? 'active' : '' }}">🔧 Maintenance Kontrak
                @php $segeraHabis = \App\Models\KontrakMaintenance::where('status','segera_habis')->count(); @endphp
                @if($segeraHabis > 0)<span class="badge-nav red">{{ $segeraHabis }}</span>@endif
            </a>
            <a href="{{ route('maintenance.index') }}" class="{{ request()->routeIs('maintenance.*') ? 'active' : '' }}">🔔 Reminder Service
                @php $overdueCount = \App\Models\MaintenanceReminder::where('status','pending')->where('tanggal_reminder','<',today())->count(); @endphp
                @if($overdueCount > 0)<span class="badge-nav red">{{ $overdueCount }}</span>@endif
            </a>

            <div class="nav-label">Manajemen</div>
            <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">📈 Laporan Owner</a>
            <a href="{{ route('layanan.index') }}" class="{{ request()->routeIs('layanan.*') ? 'active' : '' }}">⚙️ Kelola Layanan</a>
            <a href="{{ route('landing') }}" target="_blank">🌐 Lihat Website</a>
            @if(Auth::guard('admin')->user()->role == 'owner')
            <a href="{{ route('setting.index') }}" class="{{ request()->routeIs('setting.*') ? 'active' : '' }}">⚙️ Pengaturan</a>
            @else
            <a href="{{ route('change.password') }}" class="{{ request()->routeIs('change.password') ? 'active' : '' }}">🔐 Ganti Password</a>
            @endif
        </div>
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">🚪 Keluar</button>
            </form>
        </div>
    </div>

    <!-- MAIN -->
    <div class="main">
        <div class="topbar">
            <div>
                <h2>@yield('page-title', 'Dashboard')</h2>
                <span class="topbar-date">@yield('page-subtitle', now()->translatedFormat('l, d F Y'))</span>
            </div>
            <div class="topbar-right">
                <div class="top-avatar">{{ strtoupper(substr(Auth::guard('admin')->user()->nama, 0, 1)) }}</div>
            </div>
        </div>
        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">❌ {{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
    @stack('scripts')
</body>
</html>