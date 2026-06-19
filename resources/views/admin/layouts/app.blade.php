<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — aruma.lk</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --admin-bg: #F7F1E3;
            --admin-sidebar: #1A1A0E;
            --admin-text: #1A1A0E;
            --admin-green: #2D5016;
            --admin-gold: #C8922A;
            --admin-white: #FFFFFF;
            --admin-border: rgba(26,26,14,0.10);
        }
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'DM Sans',sans-serif;background:var(--admin-bg);color:var(--admin-text);}
        .admin-wrapper{display:flex;min-height:100vh;}
        .admin-sidebar{
            width:240px;background:var(--admin-sidebar);
            padding:24px 16px;color:rgba(255,255,255,.7);
            flex-shrink:0;position:fixed;top:0;bottom:0;left:0;overflow-y:auto;
        }
        .admin-logo{
            font-size:20px;font-weight:700;color:var(--admin-white);
            margin-bottom:32px;padding-bottom:16px;border-bottom:1px solid rgba(255,255,255,.08);
        }
        .admin-logo b{color:var(--admin-gold);}
        .admin-nav{list-style:none;}
        .admin-nav li{margin-bottom:4px;}
        .admin-nav a{
            display:block;padding:10px 12px;border-radius:6px;
            color:rgba(255,255,255,.6);text-decoration:none;
            transition:all .15s;font-size:14px;
        }
        .admin-nav a:hover,.admin-nav a.active{
            background:rgba(255,255,255,.08);color:var(--admin-white);
        }
        .admin-nav a.active{background:var(--admin-gold);color:var(--admin-white);}
        .admin-content{
            margin-left:240px;flex:1;padding:24px 32px;min-height:100vh;
        }
        .admin-header{
            display:flex;justify-content:space-between;align-items:center;
            padding-bottom:20px;border-bottom:1px solid var(--admin-border);
            margin-bottom:24px;
        }
        .admin-header h1{font-size:24px;font-weight:700;color:var(--admin-text);}
        .admin-user{display:flex;align-items:center;gap:12px;}
        .admin-user span{font-size:14px;font-weight:500;}
        .admin-logout{background:none;border:1px solid var(--admin-border);padding:6px 16px;border-radius:4px;cursor:pointer;font-size:13px;transition:all .15s;}
        .admin-logout:hover{background:var(--admin-green);color:var(--admin-white);border-color:var(--admin-green);}
        .admin-card{background:var(--admin-white);border:1px solid var(--admin-border);border-radius:8px;padding:20px;margin-bottom:20px;}
        .admin-card h3{font-size:14px;font-weight:600;color:var(--admin-text);margin-bottom:12px;}
        .admin-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px;}
        .stat-card{background:var(--admin-white);border:1px solid var(--admin-border);border-radius:8px;padding:16px 20px;}
        .stat-number{font-size:28px;font-weight:700;color:var(--admin-green);}
        .stat-label{font-size:12px;color:rgba(26,26,14,.5);margin-top:4px;}
        .admin-table{width:100%;border-collapse:collapse;font-size:14px;}
        .admin-table th{text-align:left;padding:10px 12px;border-bottom:2px solid var(--admin-border);font-weight:600;font-size:12px;text-transform:uppercase;letter-spacing:.5px;color:rgba(26,26,14,.5);}
        .admin-table td{padding:10px 12px;border-bottom:1px solid var(--admin-border);}
        .admin-table tr:hover{background:rgba(26,26,14,.02);}
        .btn-sm{padding:4px 12px;font-size:12px;border-radius:4px;border:none;cursor:pointer;font-weight:500;}
        .btn-primary-sm{background:var(--admin-green);color:var(--admin-white);}
        .btn-primary-sm:hover{background:#3A6B1E;}
        .btn-gold-sm{background:var(--admin-gold);color:var(--admin-white);}
        .btn-danger-sm{background:#DC2626;color:var(--admin-white);}
        .btn-danger-sm:hover{background:#B91C1C;}
        .badge-status{padding:2px 10px;border-radius:20px;font-size:11px;font-weight:600;}
        .badge-pending{background:#FEF3C7;color:#92400E;}
        .badge-processing{background:#DBEAFE;color:#1E40AF;}
        .badge-shipped{background:#E0E7FF;color:#3730A3;}
        .badge-delivered{background:#D1FAE5;color:#065F46;}
        .badge-cancelled{background:#FEE2E2;color:#991B1B;}
        .form-group{margin-bottom:16px;}
        .form-group label{display:block;font-size:13px;font-weight:600;margin-bottom:4px;color:var(--admin-text);}
        .form-control{width:100%;border:1.5px solid var(--admin-border);padding:10px 12px;border-radius:6px;font-family:'DM Sans',sans-serif;font-size:14px;background:var(--admin-bg);color:var(--admin-text);outline:none;transition:border-color .15s;}
        .form-control:focus{border-color:var(--admin-green);}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .checkbox-group{display:flex;gap:16px;flex-wrap:wrap;padding-top:4px;}
        .checkbox-group label{display:flex;align-items:center;gap:6px;font-size:13px;font-weight:400;cursor:pointer;}
        .alert{padding:12px 16px;border-radius:6px;margin-bottom:16px;}
        .alert-success{background:#D1FAE5;color:#065F46;}
        .alert-error{background:#FEE2E2;color:#991B1B;}
        .pagination{display:flex;gap:4px;margin-top:16px;justify-content:center;}
        .pagination a,.pagination span{padding:6px 12px;border:1px solid var(--admin-border);border-radius:4px;text-decoration:none;font-size:13px;color:var(--admin-text);}
        .pagination .active{background:var(--admin-green);color:var(--admin-white);border-color:var(--admin-green);}
        .empty-state{text-align:center;padding:40px 20px;color:rgba(26,26,14,.4);}
        .empty-state .icon{font-size:48px;margin-bottom:12px;}
        @media(max-width:768px){
            .admin-sidebar{width:100%;position:relative;height:auto;padding:12px;}
            .admin-content{margin-left:0;padding:16px;}
            .admin-wrapper{flex-direction:column;}
            .form-row{grid-template-columns:1fr;}
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="admin-wrapper">
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="admin-logo">aruma<b>.lk</b> <span style="font-size:12px;font-weight:400;color:rgba(255,255,255,.4);">Admin</span></div>
        <ul class="admin-nav">
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a></li>
            <li><a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">📦 Products</a></li>
            <li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">📋 Orders</a></li>
            <li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">🏷️ Categories</a></li>
            <li style="margin-top:32px;padding-top:16px;border-top:1px solid rgba(255,255,255,.08);">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="background:none;border:none;color:rgba(255,255,255,.4);cursor:pointer;font-size:14px;padding:8px 0;width:100%;text-align:left;">🚪 Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <!-- Content -->
    <div class="admin-content">
        <div class="admin-header">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <div class="admin-user">
                <span>{{ Auth::user()->name ?? 'Admin' }}</span>
                <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="admin-logout">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>
@stack('scripts')
</body>
</html>
