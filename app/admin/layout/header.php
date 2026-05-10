<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - شركة السيارات</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 280px;
            --header-height: 70px;
            --admin-bg: #f3f4f6;
            --admin-sidebar-bg: #1f2937;
            --admin-sidebar-text: #e5e7eb;
            --admin-sidebar-active: #374151;
            --admin-primary: #3b82f6;
        }

        body {
            background-color: var(--admin-bg);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            background-color: var(--admin-sidebar-bg);
            color: var(--admin-sidebar-text);
            position: fixed;
            top: 0;
            bottom: 0;
            right: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            font-weight: 800;
            font-size: 1.5rem;
            color: #fff;
        }

        .sidebar-menu {
            padding: 20px 0;
            flex: 1;
            list-style: none;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: var(--admin-sidebar-text);
            text-decoration: none;
            transition: all 0.3s;
            gap: 15px;
            font-weight: 500;
        }

        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background-color: var(--admin-sidebar-active);
            color: #fff;
            border-right: 4px solid var(--admin-primary);
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            font-size: 0.9rem;
            color: #9ca3af;
        }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-right: var(--sidebar-width);
            display: flex;
            flex-direction: column;
        }

        .admin-header {
            height: var(--header-height);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .admin-content {
            padding: 30px;
            flex: 1;
            overflow-y: auto;
        }

        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .bg-blue-soft { background: #dbeafe; color: #1e40af; }
        .bg-green-soft { background: #dcfce7; color: #166534; }
        .bg-purple-soft { background: #f3e8ff; color: #6b21a8; }
        .bg-red-soft { background: #fee2e2; color: #991b1b; }

        .stat-info h3 {
            margin: 0;
            font-size: 2rem;
            font-weight: 800;
            color: #111827;
        }

        .stat-info p {
            margin: 5px 0 0;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .table-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 30px;
        }

        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th, .data-table td {
            padding: 15px 25px;
            text-align: right;
            border-bottom: 1px solid #f3f4f6;
        }

        .data-table th {
            background: #f9fafb;
            font-weight: 600;
            color: #4b5563;
        }

        .data-table tr:hover {
            background: #f9fafb;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(100%);
            }
            .admin-main {
                margin-right: 0;
            }
            .admin-sidebar.active {
                transform: translateX(0);
            }
        }
        
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        
        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-edit { background: #e0f2fe; color: #0369a1; }
        .btn-edit:hover { background: #bae6fd; }
        .btn-delete { background: #fee2e2; color: #991b1b; }
        .btn-delete:hover { background: #fecaca; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            ⚡ لوحة التحكم
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    📊 نظرة عامة
                </a>
            </li>
            <li>
                <a href="cars.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'cars.php' ? 'active' : ''; ?>">
                    🚗 إدارة السيارات
                </a>
            </li>
            <li>
                <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                    👥 المستخدمين
                </a>
            </li>
            <li>
                <a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                    📦 الطلبات
                </a>
            </li>
            <li>
                <a href="../../app/user/home.php" target="_blank">
                    🏠 عرض الموقع
                </a>
            </li>
        </ul>
        <div class="sidebar-footer">
            &copy; 2024 Car Company
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-header">
            <h2 style="font-size: 1.2rem; margin: 0;">مرحباً، <?php echo htmlspecialchars($_SESSION['username'] ?? 'المدير'); ?> 👋</h2>
            <div style="display: flex; gap: 15px; align-items: center;">
                <a href="../../app/user/logout.php" style="color: var(--error); text-decoration: none; font-weight: 600;">تسجيل خروج</a>
            </div>
        </header>
        <div class="admin-content">
            <!-- Content Starts Here -->
