<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auraent Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Lato', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --sidebar-width: 250px;
            --header-height: 70px;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
            zoom: 1; /* Reset zoom to normal */
            transform: scale(1); /* Reset transform */
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles - Made Sticky */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--primary);
            color: white;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
            z-index: 1000;
            align-self: flex-start;
        }

        .logo-container {
            padding: 20px 15px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo i {
            margin-right: 10px;
            color: #3498db;
        }

        .logo-preview {
            width: 180px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            padding: 10px;
        }

        .logo-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .nav-links {
            padding: 15px 0;
        }

        .nav-item {
            list-style: none;
            margin-bottom: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            cursor: pointer;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(0, 0, 0, 0.2);
            color: white;
            border-left: 4px solid var(--secondary);
        }

        .nav-link i {
            margin-right: 15px;
            font-size: 18px;
            min-width: 24px;
            text-align: center;
        }

        /* Logout Button */
        .logout-btn {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: rgba(0, 0, 0, 0.2);
            color: white;
            border-left: 4px solid var(--danger);
        }

        .logout-btn i {
            margin-right: 15px;
            font-size: 18px;
            min-width: 24px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            transition: margin-left 0.3s ease;
        }

        /* Header Styles */
        .header {
            height: var(--header-height);
            background: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .welcome-message {
            font-size: 18px;
            color: var(--primary);
            font-weight: bold;
        }

        .menu-toggle {
            display: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--primary);
        }

        /* Content Area Styles */
        .content {
            padding: 25px;
            min-height: calc(100vh - var(--header-height) - 80px);
        }

        .page-title {
            margin-bottom: 20px;
            color: var(--dark);
            font-size: 24px;
        }

        .welcome-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 60vh;
            text-align: center;
            padding: 20px;
        }

        .welcome-title {
            font-size: 32px;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .welcome-subtitle {
            font-size: 16px;
            color: #777;
            max-width: 600px;
            margin-bottom: 25px;
        }

        .welcome-logo {
            max-width: 180px;
            margin-bottom: 25px;
        }

        /* Iframe Styles */
        .content-iframe {
            width: 100%;
            height: calc(100vh - 180px);
            border: none;
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Overlay for mobile */
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            background: var(--dark);
            color: white;
            margin-top: 40px;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .sidebar {
                width: 220px;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .logo-preview {
                width: 160px;
                height: 110px;
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
                overflow: visible;
                position: fixed;
            }

            .logo span, .nav-link span, .logout-btn span {
                display: none;
            }

            .nav-link i, .logout-btn i {
                margin-right: 0;
            }

            .main-content {
                margin-left: 70px;
            }

            .logo-preview {
                width: 50px;
                height: 50px;
                margin-bottom: 10px;
            }

            .sidebar:hover {
                width: var(--sidebar-width);
            }

            .sidebar:hover .logo span,
            .sidebar:hover .nav-link span,
            .sidebar:hover .logout-btn span {
                display: inline;
            }

            .sidebar:hover .nav-link i,
            .sidebar:hover .logout-btn i {
                margin-right: 15px;
            }
            
            .sidebar:hover .logo-preview {
                width: 180px;
                height: 120px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 250px;
                position: fixed;
            }
            
            .sidebar.active {
                transform: translateX(0);
                box-shadow: 3px 0 15px rgba(0, 0, 0, 0.2);
            }

            .main-content {
                margin-left: 0;
            }
            
            .overlay.active {
                display: block;
            }

            .menu-toggle {
                display: block;
            }
            
            .welcome-message {
                font-size: 16px;
            }
            
            .welcome-title {
                font-size: 28px;
            }
            
            .content {
                padding: 20px 15px;
            }
            
            .logo-preview {
                width: 140px;
                height: 100px;
            }

            .content-iframe {
                height: calc(100vh - 160px);
            }
        }

        @media (max-width: 480px) {
            .header {
                padding: 0 15px;
            }
            
            .welcome-message {
                font-size: 14px;
            }
            
            .welcome-title {
                font-size: 24px;
            }
            
            .welcome-subtitle {
                font-size: 14px;
            }
            
            .content {
                padding: 15px 10px;
            }
            
            .logo-container {
                padding: 15px 10px;
            }
            
            .nav-link, .logout-btn {
                padding: 12px 15px;
            }

            .content-iframe {
                height: calc(100vh - 140px);
            }
        }

        /* Page Content */
        .page-content {
            display: none;
        }

        .page-content.active {
            display: block;
        }
        
        /* Hidden file input */
        #logo-upload-input {
            display: none;
        }
    </style>
</head>
<body>
    <!-- Overlay for mobile -->
    <div class="overlay" id="overlay"></div>
    
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="logo-container">
                <div class="logo-preview">
                    <img id="logo-preview-img" src="images/logo2.jpg" alt="Auraent Logo">
                </div>
            </div>

            <ul class="nav-links">
                <li class="nav-item">
                    <a class="nav-link active" data-file="header.php">
                        <i class="fas fa-home"></i>
                        <span>Header</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-file="home.php">
                        <i class="fas fa-house-user"></i>
                        <span>Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-file="blogs.php">
                        <i class="fas fa-calendar-check"></i>
                        <span>BLOGS</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-file="contact.php">
                        <i class="fas fa-address-book"></i>
                        <span>Contact</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-file="publishment.php">
                        <i class="fas fa-newspaper"></i>
                        <span>Publishment</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-file="footer.php">
                        <i class="fas fa-shoe-prints"></i>
                        <span>Footer</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-file="policy.php">
                    <i class="fas fa-user-shield"></i>
                    <span>Privacy Policy</span>
                    </a>
                </li>

                <li class="nav-item">
                    <button class="logout-btn" onclick="logout()">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </div>
                <div class="welcome-message" id="pageTitle">
                    Welcome Auraent Dashboard
                </div>
            </div>

            <!-- Content Area -->
            <div class="content">
                <!-- Default Dashboard Content -->
                <div id="default-content">
                    <div class="welcome-container">
                        <h2 class="welcome-title">Welcome to Auraent Dashboard</h2>
                        <p class="welcome-subtitle">
                            This is your central hub for managing all aspects of your website. 
                            Use the sidebar navigation to access different sections.
                        </p>
                    </div>
                </div>

                <!-- Iframe for loaded content -->
                <iframe id="contentFrame" class="content-iframe" style="display: none;"></iframe>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p>&copy; 2023 Auraent Dashboard. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menuToggle');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const navLinks = document.querySelectorAll('.nav-link');
            const pageTitle = document.getElementById('pageTitle');
            const defaultContent = document.getElementById('default-content');
            const contentFrame = document.getElementById('contentFrame');
            
            // Page titles mapping
            const pageTitles = {
                'header1.php': 'Header Settings',
                'home1.php': 'Home Settings',
                'blogs1.php': 'Blog Management',
                'contact1.php': 'Contact Settings',
                'publishment1.php': 'Publishment Settings',
                'footer1.php': 'Footer Settings'
            };
            
            // Toggle sidebar on mobile
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
                document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
            });
            
            // Close sidebar when clicking on overlay
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            });
            
            // Handle navigation clicks
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Get the target file
                    const targetFile = this.getAttribute('data-file');
                    
                    // Update active state
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Load the file in iframe
                    loadFileInIframe(targetFile);
                    
                    // Update page title
                    pageTitle.textContent = `Auraent Dashboard - ${pageTitles[targetFile] || 'Content'}`;
                    
                    // Close sidebar on mobile
                    if (window.innerWidth < 768) {
                        sidebar.classList.remove('active');
                        overlay.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });

            // Function to load file in iframe
            function loadFileInIframe(filePath) {
                // Hide default content and show iframe
                defaultContent.style.display = 'none';
                contentFrame.style.display = 'block';
                
                // Load the file in iframe
                contentFrame.src = filePath;
                
                // Handle iframe load event
                contentFrame.onload = function() {
                    console.log(`Loaded: ${filePath}`);
                };
                
                // Handle iframe error event
                contentFrame.onerror = function() {
                    console.error(`Failed to load: ${filePath}`);
                    // Fallback: show default content
                    defaultContent.style.display = 'block';
                    contentFrame.style.display = 'none';
                    alert('Failed to load the requested page. Please try again.');
                };
            }

            // Load logo from localStorage if available
            const savedLogo = localStorage.getItem('auraentLogo');
            if (savedLogo) {
                document.getElementById('logo-preview-img').src = savedLogo;
            }
        });

        // Logout function
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'login.php';
            }
        }
    </script>
</body>
</html>