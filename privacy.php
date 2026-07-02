<?php 
// Include config for database connection
require_once 'includes/config.php';

// Fetch all data from database
// Hero configuration
$hero_config = $pdo->query("SELECT * FROM hero_configuration WHERE config_key = 'main_hero' AND is_active = TRUE")->fetch();

// Privacy policies
$privacy_policies = $pdo->query("SELECT * FROM policies WHERE policy_type = 'privacy' AND status = 'active' ORDER BY display_order")->fetchAll();

// Terms policies
$terms_policies = $pdo->query("SELECT * FROM policies WHERE policy_type = 'terms' AND status = 'active' ORDER BY display_order")->fetchAll();

// Get last updated date from policies
$last_updated_query = $pdo->query("SELECT MAX(last_updated) as last_update FROM policies WHERE status = 'active'")->fetch();
$last_updated = $last_updated_query['last_update'] ?? date('Y-m-d');

// Format the date
$formatted_date = date('F d, Y', strtotime($last_updated));

// Set default hero if not exists
if (!$hero_config) {
    $hero_config = [
        'title' => 'Aura ENT Clinic',
        'subtitle' => 'Privacy Policy & Terms of Service',
        'background_image_url' => 'https://i.pinimg.com/736x/72/9e/04/729e04b18378a22a36031bb65e1ccf0e.jpg',
        'gradient_overlay' => 'linear-gradient(rgba(13, 71, 161, 0.9), rgba(21, 101, 192, 0.8))',
        'text_color' => '#e6f7ff',
        'shadow_color' => '#000000',
        'overlay_color' => '#0d47a1',
        'hero_height' => 400
    ];
}

// Get hero background image
$hero_background = '';
if ($hero_config['background_image_type'] == 'custom' && !empty($hero_config['custom_image_data'])) {
    // Convert binary to base64 for display
    $base64_image = base64_encode($hero_config['custom_image_data']);
    $hero_background = "data:image/jpeg;base64,{$base64_image}";
} else {
    $hero_background = $hero_config['background_image_url'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura ENT Clinic | Privacy Policy & Terms</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Segoe+UI:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f9fc;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Header styling - FIXED to prevent overlap */
        header {
            position: relative;
            width: 100%;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        /* Hero Section - FIXED to appear right after header */
        .policies-hero-section {
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
            color: white;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            position: relative;
            z-index: 1;
            margin-top: 0 !important; /* Remove any top margin */
        }
        
        .policies-hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 2;
        }
        
        .policies-hero-content h1 {
            font-size: 3.2rem;
            margin-bottom: 1rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .policies-hero-content h2 {
            font-size: 2.0rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .policies-hero-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            color: rgba(255, 255, 255, 0.9);
        }
        
        .policies-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }
        
        .policies-tabs {
            display: flex;
            background: white;
            border-radius: 8px 8px 0 0;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .policies-tab {
            flex: 1;
            padding: 1.2rem;
            text-align: center;
            background: #e3f2fd;
            border: none;
            font-size: 1.1rem;
            font-weight: 600;
            color: #1565c0;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .policies-tab:hover {
            background: #bbdefb;
        }
        
        .policies-tab.active {
            background: white;
            color: #0d47a1;
            border-bottom: 3px solid #0d47a1;
        }
        
        .policies-content {
            background: white;
            padding: 2.5rem;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }
        
        .policies-content-section {
            display: none;
        }
        
        .policies-content-section.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .policies-content h2 {
            color: #0d47a1;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e3f2fd;
        }
        
        .policies-content h3 {
            color: #1565c0;
            margin: 1.8rem 0 1rem 0;
        }
        
        .policies-content p {
            margin-bottom: 1.2rem;
            color: #444;
        }
        
        .policies-content ul, 
        .policies-content ol {
            margin-left: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .policies-content li {
            margin-bottom: 0.8rem;
            color: #444;
        }
        
        .policies-highlight {
            background-color: #f1f8ff;
            padding: 1.5rem;
            border-left: 4px solid #0d47a1;
            margin: 1.5rem 0;
            border-radius: 0 4px 4px 0;
        }
        
        .policies-contact-box {
            background: linear-gradient(to right, #e3f2fd, #f3f9ff);
            padding: 1.8rem;
            border-radius: 8px;
            margin-top: 2rem;
            border: 1px solid #bbdefb;
        }
        
        .policies-contact-box h3 {
            color: #0d47a1;
            margin-top: 0;
        }
        
        .policies-print-btn {
            background-color: #0d47a1;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 2rem auto;
            transition: background 0.3s;
        }
        
        .policies-print-btn:hover {
            background-color: #1565c0;
        }
        
        .policies-last-updated {
            font-style: italic;
            color: #666;
            text-align: right;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .policies-info-cards {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        
        .policies-info-card {
            background: rgba(255, 255, 255, 0.15);
            padding: 1.2rem;
            border-radius: 8px;
            text-align: center;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            flex: 1;
            min-width: 200px;
            max-width: 250px;
        }
        
        .policies-info-card i {
            font-size: 2rem;
            margin-bottom: 0.8rem;
            color: #4fc3f7;
        }
        
        .policies-main-content {
            margin-top: 0;
            padding-top: 0;
        }
        
        @media (max-width: 768px) {
            .policies-hero-content h1 {
                font-size: 2.2rem;
            }
            
            .policies-hero-content h2 {
                font-size: 1.5rem;
            }
            
            .policies-tabs {
                flex-direction: column;
            }
            
            .policies-content {
                padding: 1.5rem;
            }
            
            .policies-info-cards {
                flex-direction: column;
                align-items: center;
            }
            
            .policies-info-card {
                width: 100%;
                max-width: 300px;
            }
        }
        
        @media (max-width: 480px) {
            .policies-hero-content h1 {
                font-size: 1.8rem;
            }
            
            .policies-hero-content h2 {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include 'includes/header.php'; ?>
    
    <!-- Main Content -->
    <div class="policies-main-content">
        <!-- Hero Section with dynamic background - FIXED -->
        <section class="policies-hero-section" style="background: <?php 
            // Handle gradient overlay properly
            if ($hero_config['gradient_overlay'] == 'none') {
                echo "url('" . htmlspecialchars($hero_background) . "')";
            } else {
                echo htmlspecialchars($hero_config['gradient_overlay']) . ", url('" . htmlspecialchars($hero_background) . "')";
            }
        ?>; min-height: <?php echo $hero_config['hero_height']; ?>px; padding-top: 0;">
            <div class="policies-hero-content">
                <div class="policies-hero-icon">
                </div>
                <h1 style="color: <?php echo htmlspecialchars($hero_config['text_color']); ?>; text-shadow: 2px 2px 4px <?php echo htmlspecialchars($hero_config['shadow_color']); ?>33;"><?php echo htmlspecialchars($hero_config['title']); ?></h1>
                <h2 style="color: <?php echo htmlspecialchars($hero_config['text_color']); ?>; text-shadow: 1px 1px 2px <?php echo htmlspecialchars($hero_config['shadow_color']); ?>33;"><?php echo htmlspecialchars($hero_config['subtitle']); ?></h2>
            </div>
        </section>

        <!-- Policies Content -->
        <div class="policies-container">
            <div class="policies-tabs">
                <button class="policies-tab active" onclick="showPoliciesSection('privacy')">Privacy Policy</button>
                <button class="policies-tab" onclick="showPoliciesSection('terms')">Terms & Conditions</button>
            </div>
            
            <div class="policies-content">
                <div class="policies-last-updated">Last Updated: <?php echo $formatted_date; ?></div>
                
                <div id="privacy" class="policies-content-section active">
                    <h2>Aura ENT Clinic Privacy Policy</h2>
                    
                    <?php if (empty($privacy_policies)): ?>
                        <p>No privacy policy sections found. Please add sections in the dashboard.</p>
                    <?php else: ?>
                        <?php foreach ($privacy_policies as $policy): ?>
                            <h3><?php echo ($policy['display_order'] ?? '1') . '. ' . htmlspecialchars($policy['title']); ?></h3>
                            <div class="policy-content">
                                <?php echo $policy['content']; ?>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="policies-contact-box">
                            <h3>Privacy Office Contact Information</h3>
                            <p>If you have questions about this Privacy Policy or your privacy rights, please contact our Privacy Officer:</p>
                            <p><strong>Email:</strong> privacy@auraentclinic.com</p>
                            <p><strong>Phone:</strong> (555) 123-4567 ext. 890</p>
                            <p><strong>Address:</strong> Aura ENT Clinic, 123 Medical Center Drive, Health City, HC 12345</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div id="terms" class="policies-content-section">
                    <h2>Aura ENT Clinic Terms & Conditions</h2>
                    
                    <?php if (empty($terms_policies)): ?>
                        <p>No terms and conditions sections found. Please add sections in the dashboard.</p>
                    <?php else: ?>
                        <?php foreach ($terms_policies as $policy): ?>
                            <h3><?php echo ($policy['display_order'] ?? '1') . '. ' . htmlspecialchars($policy['title']); ?></h3>
                            <div class="policy-content">
                                <?php echo $policy['content']; ?>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="policies-contact-box">
                            <h3>Questions About Terms & Conditions</h3>
                            <p>If you have any questions about these Terms & Conditions, please contact:</p>
                            <p><strong>Email:</strong> legal@auraentclinic.com</p>
                            <p><strong>Phone:</strong> (555) 123-4567 ext. 777</p>
                            <p><strong>Address:</strong> Aura ENT Clinic Administration, 123 Medical Center Drive, Health City, HC 12345</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <button class="policies-print-btn" onclick="window.print()">
                    <i class="fas fa-print"></i> Print This Document
                </button>
            </div>
        </div>
    </div>

    <script>
        function showPoliciesSection(sectionId) {
            // Hide all content sections
            const sections = document.querySelectorAll('.policies-content-section');
            sections.forEach(section => {
                section.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(sectionId).classList.add('active');
            
            // Update active tab
            const tabs = document.querySelectorAll('.policies-tab');
            tabs.forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Set the clicked tab as active
            event.target.classList.add('active');
        }
        
        // Print functionality
        function printDocument() {
            window.print();
        }
        
        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Close any open mobile menu
            if (typeof closeMobileMenu === 'function') {
                closeMobileMenu();
            }
            
            // Ensure only privacy policy is shown by default
            showPoliciesSection('privacy');
            
            // Adjust hero section to appear right after header
            const header = document.querySelector('header');
            const heroSection = document.querySelector('.policies-hero-section');
            
            if (header && heroSection) {
                // Remove any top margin or padding that might cause gap
                heroSection.style.marginTop = '0';
                heroSection.style.paddingTop = '0';
                
                // Fix any z-index issues
                header.style.zIndex = '1000';
                header.style.position = 'relative';
                heroSection.style.zIndex = '1';
                heroSection.style.position = 'relative';
            }
            
            // Check if there's any default browser margin on body
            document.body.style.marginTop = '0';
            document.body.style.paddingTop = '0';
        });
        
        // Adjust on window resize
        window.addEventListener('resize', function() {
            const header = document.querySelector('header');
            const heroSection = document.querySelector('.policies-hero-section');
            
            if (header && heroSection) {
                heroSection.style.paddingTop = '0';
                heroSection.style.marginTop = '0';
            }
        });
    </script>
    
    <!-- Include Footer -->
    <?php include 'includes/footer.php'; ?>
</body>
</html>