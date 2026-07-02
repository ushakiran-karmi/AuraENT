<?php
// index/header.php
require_once 'includes/config.php';

// Get header settings from database
$header_settings = $pdo->query("SELECT * FROM header_settings WHERE id = 1")->fetch();
$menu_items = $pdo->query("SELECT * FROM menu_items WHERE is_active = TRUE ORDER BY display_order")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>AURA ENT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* COMPLETE RESET - NO MARGINS, NO PADDING */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            width: 100%;
            height: 100%;
            overflow-x: hidden;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.5;
            color: #333;
            background-color: #f8f9fa;
            /* NO padding-top here at all */
        }
        
        /* HEADER - FIXED AT TOP WITH NO GAP */
        #main-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 70px; /* Desktop */
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            display: flex;
            align-items: center;
            transition: height 0.3s ease;
            border: none;
            margin: 0;
        }
        
        .header-content {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
        }
        
        .logo-box {
            flex-shrink: 0;
        }
        
        .logo-box a {
            display: block;
            line-height: 0;
        }
        
        .logo-box img {
            height: 45px;
            width: auto;
            transition: height 0.3s ease;
            display: block;
        }
        
        /* Desktop Navigation */
        .main-nav {
            flex: 1;
            display: flex;
            justify-content: center;
            padding: 0 20px;
        }
        
        .nav-list {
            display: flex;
            list-style: none;
            gap: 25px;
            align-items: center;
            margin: 0;
            padding: 0;
        }
        
        .nav-list li {
            margin: 0;
            padding: 0;
        }
        
        .nav-list a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            font-size: 16px;
            padding: 8px 0;
            position: relative;
            display: block;
            white-space: nowrap;
        }
        
        .nav-list a:hover {
            color: #1a6b9e;
        }
        
        .nav-list a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: #1a6b9e;
            transition: width 0.3s;
        }
        
        .nav-list a:hover::after {
            width: 100%;
        }
        
        /* Header Right Side */
        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-shrink: 0;
        }
        
        /* Search Box */
        .search-wrapper {
            position: relative;
            width: 200px;
        }
        
        .search-wrapper input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 1px solid #ddd;
            border-radius: 20px;
            font-size: 14px;
            background: #f5f5f5;
            border: none;
            outline: none;
        }
        
        .search-wrapper input:focus {
            background: white;
            box-shadow: 0 0 0 2px rgba(26, 107, 158, 0.2);
        }
        
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-size: 14px;
            pointer-events: none;
        }
        
        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: #333;
            cursor: pointer;
            padding: 8px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
        }
        
        .mobile-menu-btn:hover {
            background: #f5f5f5;
        }
        
        /* Mobile Menu Overlay */
        #mobileNav {
            position: fixed;
            top: 70px; /* Desktop header height */
            left: 0;
            width: 100%;
            height: 0;
            background: white;
            overflow: hidden;
            transition: height 0.3s ease;
            z-index: 999;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        #mobileNav.active {
            height: calc(100vh - 70px);
        }
        
        .mobile-nav-content {
            padding: 20px;
            height: 100%;
            overflow-y: auto;
        }
        
        .mobile-nav-list {
            list-style: none;
        }
        
        .mobile-nav-list li {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .mobile-nav-list li:last-child {
            margin-bottom: 0;
            border-bottom: none;
        }
        
        .mobile-nav-list a {
            display: block;
            text-decoration: none;
            color: #333;
            font-size: 17px;
            font-weight: 500;
            padding: 10px 0;
        }
        
        .mobile-nav-list a:hover {
            color: #1a6b9e;
        }
        
        /* Scrolled State */
        #main-header.scrolled {
            height: 60px;
        }
        
        #main-header.scrolled .logo-box img {
            height: 40px;
        }
        
        #main-header.scrolled ~ #mobileNav {
            top: 60px;
        }
        
        #main-header.scrolled ~ #mobileNav.active {
            height: calc(100vh - 60px);
        }
        
        /* RESPONSIVE BREAKPOINTS */
        
        /* Tablet and below */
        @media (max-width: 992px) {
            #main-header {
                height: 65px;
            }
            
            .logo-box img {
                height: 40px;
            }
            
            .main-nav {
                display: none;
            }
            
            .mobile-menu-btn {
                display: flex;
            }
            
            .search-wrapper {
                width: 180px;
            }
            
            #mobileNav {
                top: 65px;
            }
            
            #mobileNav.active {
                height: calc(100vh - 65px);
            }
            
            /* Scrolled */
            #main-header.scrolled {
                height: 55px;
            }
            
            #main-header.scrolled .logo-box img {
                height: 35px;
            }
            
            #main-header.scrolled ~ #mobileNav {
                top: 55px;
            }
            
            #main-header.scrolled ~ #mobileNav.active {
                height: calc(100vh - 55px);
            }
        }
        
        @media (max-width: 768px) {
            #main-header {
                height: 60px;
            }
            
            .logo-box img {
                height: 35px;
            }
            
            .search-wrapper {
                display: none;
            }
            
            .mobile-menu-btn {
                font-size: 22px;
                width: 40px;
                height: 40px;
            }
            
            #mobileNav {
                top: 60px;
            }
            
            #mobileNav.active {
                height: calc(100vh - 60px);
            }
            
            /* Scrolled */
            #main-header.scrolled {
                height: 50px;
            }
            
            #main-header.scrolled .logo-box img {
                height: 30px;
            }
            
            #main-header.scrolled ~ #mobileNav {
                top: 50px;
            }
            
            #main-header.scrolled ~ #mobileNav.active {
                height: calc(100vh - 50px);
            }
        }
        
        @media (max-width: 576px) {
            #main-header {
                height: 55px;
            }
            
            .header-content {
                padding: 0 15px;
            }
            
            .logo-box img {
                height: 30px;
            }
            
            .mobile-menu-btn {
                font-size: 20px;
                width: 36px;
                height: 36px;
                padding: 6px;
            }
            
            #mobileNav {
                top: 55px;
            }
            
            #mobileNav.active {
                height: calc(100vh - 55px);
            }
            
            .mobile-nav-content {
                padding: 15px;
            }
            
            /* Scrolled */
            #main-header.scrolled {
                height: 45px;
            }
            
            #main-header.scrolled .logo-box img {
                height: 26px;
            }
            
            #main-header.scrolled ~ #mobileNav {
                top: 45px;
            }
            
            #main-header.scrolled ~ #mobileNav.active {
                height: calc(100vh - 45px);
            }
        }
        
        @media (max-width: 400px) {
            #main-header {
                height: 50px;
            }
            
            .header-content {
                padding: 0 12px;
            }
            
            .logo-box img {
                height: 28px;
            }
            
            .mobile-menu-btn {
                font-size: 18px;
                width: 32px;
                height: 32px;
                padding: 5px;
            }
            
            #mobileNav {
                top: 50px;
            }
            
            #mobileNav.active {
                height: calc(100vh - 50px);
            }
            
            /* Scrolled */
            #main-header.scrolled {
                height: 40px;
            }
            
            #main-header.scrolled .logo-box img {
                height: 24px;
            }
            
            #main-header.scrolled ~ #mobileNav {
                top: 40px;
            }
            
            #main-header.scrolled ~ #mobileNav.active {
                height: calc(100vh - 40px);
            }
        }
        
        /* IMPORTANT: This CSS should be in your hero section file */
        /* Add this to your hero section CSS */
        /*
        .hero-section {
            margin-top: 0 !important;
            padding-top: 0 !important;
            position: relative;
            top: 0;
            min-height: 100vh;
        }
        */
    </style>
</head>
<body>
    <!-- Header -->
    <header id="main-header">
        <div class="header-content">
            <!-- Logo -->
            <div class="logo-box">
                <a href="index.php">
                    <img src="<?php echo htmlspecialchars($header_settings['logo_path']); ?>" alt="AURA ENT">
                </a>
            </div>
            
            <!-- Desktop Navigation -->
            <nav class="main-nav">
                <ul class="nav-list">
                    <?php foreach ($menu_items as $item): ?>
                    <li>
                        <a href="<?php echo htmlspecialchars($item['menu_link']); ?>">
                            <?php echo htmlspecialchars($item['menu_text']); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            
            <!-- Right Side -->
            <div class="header-right">
                <!-- Search -->
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" placeholder="<?php echo htmlspecialchars($header_settings['search_placeholder']); ?>">
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>
    
    <!-- Mobile Navigation -->
    <div id="mobileNav">
        <div class="mobile-nav-content">
            <ul class="mobile-nav-list">
                <?php foreach ($menu_items as $item): ?>
                <li>
                    <a href="<?php echo htmlspecialchars($item['menu_link']); ?>">
                        <?php echo htmlspecialchars($item['menu_text']); ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <script>
        // Immediate execution - no waiting
        (function() {
            'use strict';
            
            // Get elements
            const header = document.getElementById('main-header');
            const body = document.body;
            const html = document.documentElement;
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileNav = document.getElementById('mobileNav');
            
            // CRITICAL: Remove any existing body padding immediately
            body.style.paddingTop = '0';
            body.style.marginTop = '0';
            html.style.paddingTop = '0';
            html.style.marginTop = '0';
            
            // Function to set correct spacing
            function setCorrectSpacing() {
                if (!header) return;
                
                // Get header height
                const headerHeight = header.offsetHeight;
                
                // Set body padding to header height
                body.style.paddingTop = headerHeight + 'px';
                
                // Also update mobile nav position
                if (mobileNav) {
                    mobileNav.style.top = headerHeight + 'px';
                    
                    if (mobileNav.classList.contains('active')) {
                        mobileNav.style.height = 'calc(100vh - ' + headerHeight + 'px)';
                    }
                }
                
                // IMPORTANT: Also fix any main content that might have margin
                const mainContent = document.querySelector('main, .hero-section, .hero, section:first-of-type');
                if (mainContent) {
                    mainContent.style.marginTop = '0';
                    mainContent.style.paddingTop = '0';
                    mainContent.style.position = 'relative';
                    mainContent.style.top = '0';
                }
            }
            
            // Execute immediately
            setCorrectSpacing();
            
            // Execute multiple times to ensure it sticks
            const intervals = [0, 10, 50, 100, 200, 500, 1000];
            intervals.forEach(time => {
                setTimeout(setCorrectSpacing, time);
            });
            
            // On DOM ready
            document.addEventListener('DOMContentLoaded', function() {
                setCorrectSpacing();
                setTimeout(setCorrectSpacing, 10);
                setTimeout(setCorrectSpacing, 50);
                setTimeout(setCorrectSpacing, 100);
            });
            
            // On window load
            window.addEventListener('load', function() {
                setCorrectSpacing();
                setTimeout(setCorrectSpacing, 10);
                setTimeout(setCorrectSpacing, 50);
                setTimeout(setCorrectSpacing, 100);
                setTimeout(setCorrectSpacing, 500);
            });
            
            // On resize
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    setCorrectSpacing();
                }, 50);
            });
            
            // On scroll - for scrolled header state
            window.addEventListener('scroll', function() {
                // Update scrolled class
                if (header) {
                    if (window.scrollY > 20) {
                        header.classList.add('scrolled');
                    } else {
                        header.classList.remove('scrolled');
                    }
                }
                
                // Update spacing
                setCorrectSpacing();
            });
            
            // Mobile menu functionality
            if (mobileMenuBtn && mobileNav) {
                mobileMenuBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    e.preventDefault();
                    
                    mobileNav.classList.toggle('active');
                    
                    // Change icon
                    const icon = mobileMenuBtn.querySelector('i');
                    if (mobileNav.classList.contains('active')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                        body.style.overflow = 'hidden';
                        html.style.overflow = 'hidden';
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                        body.style.overflow = '';
                        html.style.overflow = '';
                    }
                    
                    setCorrectSpacing();
                });
                
                // Close menu when clicking on links
                const mobileLinks = mobileNav.querySelectorAll('a');
                mobileLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        mobileNav.classList.remove('active');
                        const icon = mobileMenuBtn.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                        body.style.overflow = '';
                        html.style.overflow = '';
                        setCorrectSpacing();
                    });
                });
                
                // Close menu when clicking outside
                document.addEventListener('click', function(e) {
                    if (mobileNav.classList.contains('active') && 
                        !mobileNav.contains(e.target) && 
                        !mobileMenuBtn.contains(e.target)) {
                        mobileNav.classList.remove('active');
                        const icon = mobileMenuBtn.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                        body.style.overflow = '';
                        html.style.overflow = '';
                        setCorrectSpacing();
                    }
                });
            }
            
            // Search input placeholder handling
            const searchInput = document.querySelector('.search-wrapper input');
            if (searchInput) {
                const placeholder = searchInput.getAttribute('placeholder');
                searchInput.value = placeholder;
                
                searchInput.addEventListener('focus', function() {
                    if (this.value === placeholder) {
                        this.value = '';
                    }
                });
                
                searchInput.addEventListener('blur', function() {
                    if (this.value === '') {
                        this.value = placeholder;
                    }
                });
            }
            
            // One more forced update
            setTimeout(function() {
                setCorrectSpacing();
                // Force remove any margins from first content element
                const firstContent = document.querySelector('main, section, .hero, .hero-section, .container');
                if (firstContent) {
                    firstContent.style.marginTop = '0';
                    firstContent.style.paddingTop = '0';
                }
            }, 1500);
            
        })();
    </script>