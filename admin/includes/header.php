<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Dashboard'; ?> - CodeMateRwa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            color: #334155;
        }
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        .main-content {
            flex: 1;
            margin-left: 280px;
            min-height: 100vh;
        }
        .top-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(25px);
            border-bottom: 1px solid rgba(59, 130, 246, 0.15);
            padding: 1.25rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 8px 32px rgba(59, 130, 246, 0.12);
            min-height: 80px;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .header-logo {
            width: 44px;
            height: 44px;
            background: #3b82f6;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
            overflow: hidden;
            flex-shrink: 0;
        }
        .header-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 16px;
        }
        .header-text h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            color: #1e293b;
        }
        .header-subtitle {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
            margin-top: 2px;
        }
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 14px;
            color: #64748b;
            background: rgba(248, 250, 252, 0.6);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: 1px solid rgba(226, 232, 240, 0.4);
        }
        .breadcrumb-item {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        .header-center {
            text-align: center;
        }
        .header-right {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 1rem;
        }
        .quick-actions {
            display: flex;
            gap: 0.5rem;
        }
        .quick-btn {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(59, 130, 246, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 16px;
            color: #3b82f6;
        }
        .quick-btn:hover {
            background: rgba(59, 130, 246, 0.15);
            border-color: rgba(59, 130, 246, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(59, 130, 246, 0.2);
        }
        .user-dropdown {
            position: relative;
        }
        .user-trigger {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            background: rgba(248, 250, 252, 0.8);
            border: 1px solid rgba(226, 232, 240, 0.6);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }
        .user-trigger:hover {
            background: rgba(239, 246, 255, 0.9);
            border-color: rgba(59, 130, 246, 0.2);
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(59, 130, 246, 0.1);
        }
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            box-shadow: 0 20px 64px rgba(0,0,0,0.15), 0 8px 32px rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(226, 232, 240, 0.6);
            min-width: 220px;
            z-index: 1000;
            display: none;
            margin-top: 0.75rem;
            overflow: hidden;
        }
        .dropdown-menu.show {
            display: block;
        }
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.25rem;
            text-decoration: none;
            color: #334155;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid rgba(241, 245, 249, 0.8);
            font-weight: 500;
        }
        .dropdown-item:last-child {
            border-bottom: none;
        }
        .dropdown-item:hover {
            background: rgba(59, 130, 246, 0.05);
            color: #3b82f6;
            transform: translateX(4px);
        }
        .dropdown-item.logout {
            color: #dc2626;
        }
        .dropdown-item.logout:hover {
            background: rgba(220, 38, 38, 0.05);
            color: #dc2626;
        }
        @media (max-width: 768px) {
            body {
                overflow-x: hidden;
            }
            .main-content {
                margin-left: 0;
                margin-bottom: 85px;
                width: 100vw;
                max-width: 100vw;
                overflow-x: hidden;
            }
            .top-header {
                padding: 0.75rem;
                min-height: 60px;
                flex-wrap: nowrap;
                width: 100%;
                max-width: 100vw;
                box-sizing: border-box;
            }
            .header-left {
                gap: 0.5rem;
                flex: 1;
                min-width: 0;
                overflow: hidden;
            }
            .header-logo {
                width: 32px;
                height: 32px;
                flex-shrink: 0;
            }
            .header-text {
                min-width: 0;
                flex: 1;
                overflow: hidden;
            }
            .header-text h1 {
                font-size: 16px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .header-subtitle {
                font-size: 9px;
            }
            .header-right {
                gap: 0.25rem;
                flex-shrink: 0;
            }
            .notification-wrapper {
                margin-right: 0;
            }
            .quick-btn {
                width: 32px;
                height: 32px;
                font-size: 12px;
            }
            .user-dropdown {
                display: none;
            }
            .mobile-nav {
                display: block;
                width: 100%;
                max-width: 100vw;
                box-sizing: border-box;
            }
            .content-area {
                padding: 0.75rem;
                width: 100%;
                max-width: 100vw;
                box-sizing: border-box;
                overflow-x: hidden;
            }
            .content-area > div:first-child {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.5rem !important;
            }
            .content-area > div:nth-child(2) {
                grid-template-columns: 1fr !important;
                gap: 1rem !important;
            }
            .content-area > div:nth-child(3) {
                grid-template-columns: 1fr !important;
                gap: 1rem !important;
            }
            .wheel-container {
                max-width: 100% !important;
                height: 350px !important;
            }
            .notification-dropdown {
                width: calc(100vw - 1.5rem);
                right: -0.75rem;
                max-width: 320px;
            }
        }

        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: #1e293b;
        }
        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem;
            background: #f1f5f9;
            border-radius: 8px;
        }
        .user-avatar {
            width: 32px;
            height: 32px;
            background: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }
        .user-details {
            display: flex;
            flex-direction: column;
        }
        .user-name {
            font-size: 14px;
            font-weight: 500;
            color: #1e293b;
        }
        .user-role {
            font-size: 12px;
            color: #64748b;
        }
        .logout-btn {
            background: #dc2626;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .logout-btn:hover {
            background: #b91c1c;
        }
        .content-area {
            padding: 2rem;
        }
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc2626;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        .notification-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            box-shadow: 0 20px 64px rgba(0,0,0,0.15), 0 8px 32px rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(226, 232, 240, 0.6);
            width: 320px;
            z-index: 1000;
            display: none;
            margin-top: 0.75rem;
            overflow: hidden;
        }
        .notification-dropdown.show { display: block; }
        .notification-header {
            padding: 1rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.6);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
        }
        .notification-list {
            max-height: 300px;
            overflow-y: auto;
        }
        .notification-item {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            gap: 0.75rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .notification-item:hover { background: #f8fafc; }
        .notification-item.unread { background: rgba(59, 130, 246, 0.05); }
        .notification-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .notification-title { font-size: 14px; font-weight: 500; color: #1e293b; }
        .notification-time { font-size: 12px; color: #64748b; margin-top: 0.25rem; }
        
        .mobile-nav { 
            display: none; 
            position: fixed; 
            bottom: 0; 
            left: 0; 
            right: 0; 
            background: rgba(255,255,255,0.95); 
            backdrop-filter: blur(20px); 
            border-top: 1px solid #e2e8f0; 
            padding: 0.5rem; 
            z-index: 1000; 
        }
        .mobile-nav-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 0.5rem; }
        .mobile-nav-item { 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            padding: 0.75rem 0.5rem; 
            border-radius: 12px; 
            text-decoration: none; 
            color: #64748b; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            cursor: pointer;
            transform: translateY(0);
        }
        .mobile-nav-item:hover, .mobile-nav-item.active { 
            background: rgba(59,130,246,0.1); 
            color: #3b82f6; 
            transform: translateY(-2px);
        }
        .mobile-nav-icon { font-size: 20px; margin-bottom: 0.25rem; transition: transform 0.2s; }
        .mobile-nav-text { font-size: 10px; font-weight: 500; }
        .mobile-nav-item:active .mobile-nav-icon { transform: scale(0.9); }
        
        .popup { 
            display: none; 
            position: fixed; 
            top: 0; 
            left: 0; 
            right: 0; 
            bottom: 0; 
            background: rgba(0,0,0,0.5); 
            z-index: 2000; 
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .popup.show { opacity: 1; }
        .popup-content { 
            position: absolute; 
            bottom: 0; 
            left: 0; 
            right: 0; 
            background: white; 
            border-radius: 20px 20px 0 0; 
            padding: 2rem; 
            max-height: 80vh; 
            overflow-y: auto; 
            transform: translateY(100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .popup.show .popup-content { transform: translateY(0); }
        .popup-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .popup-title { font-size: 20px; font-weight: 600; color: #1e293b; }
        .popup-close { background: #f1f5f9; border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; }
        .popup-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; }
        .popup-item { 
            background: #f8fafc; 
            padding: 1rem; 
            border-radius: 12px; 
            text-align: center; 
            text-decoration: none; 
            color: #334155; 
            transition: all 0.2s; 
        }
        .popup-item:hover { background: #eff6ff; color: #3b82f6; transform: translateY(-2px); }
        .popup-item-icon { font-size: 24px; margin-bottom: 0.5rem; }
        .popup-item-text { font-size: 14px; font-weight: 500; }

    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-layout">
