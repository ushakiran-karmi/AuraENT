<?php
// index/Dashboard/footer.php
require_once '../includes/config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_footer'])) {
        // Update footer settings
        $about_title = $_POST['about_title'];
        $about_description = $_POST['about_description'];
        $links_title = $_POST['links_title'];
        $contact_title = $_POST['contact_title'];
        $copyright_text = $_POST['copyright_text'];
        
        $stmt = $pdo->prepare("UPDATE footer_settings SET about_title = ?, about_description = ?, links_title = ?, contact_title = ?, copyright_text = ? WHERE id = 1");
        $stmt->execute([$about_title, $about_description, $links_title, $contact_title, $copyright_text]);
        
        // Update footer links
        $pdo->exec("DELETE FROM footer_links");
        if (isset($_POST['link_text']) && isset($_POST['link_url'])) {
            $link_texts = $_POST['link_text'];
            $link_urls = $_POST['link_url'];
            
            $stmt = $pdo->prepare("INSERT INTO footer_links (link_text, link_url, display_order) VALUES (?, ?, ?)");
            for ($i = 0; $i < count($link_texts); $i++) {
                if (!empty($link_texts[$i]) && !empty($link_urls[$i])) {
                    $stmt->execute([$link_texts[$i], $link_urls[$i], $i + 1]);
                }
            }
        }
        
        // Update footer contacts
        $pdo->exec("DELETE FROM footer_contacts");
        if (isset($_POST['contact_icon']) && isset($_POST['contact_text'])) {
            $contact_icons = $_POST['contact_icon'];
            $contact_texts = $_POST['contact_text'];
            
            $stmt = $pdo->prepare("INSERT INTO footer_contacts (contact_icon, contact_text, display_order) VALUES (?, ?, ?)");
            for ($i = 0; $i < count($contact_icons); $i++) {
                if (!empty($contact_icons[$i]) && !empty($contact_texts[$i])) {
                    $stmt->execute([$contact_icons[$i], $contact_texts[$i], $i + 1]);
                }
            }
        }
        
        // Update footer social
        $pdo->exec("DELETE FROM footer_social");
        if (isset($_POST['social_icon']) && isset($_POST['social_url'])) {
            $social_icons = $_POST['social_icon'];
            $social_urls = $_POST['social_url'];
            
            $stmt = $pdo->prepare("INSERT INTO footer_social (social_icon, social_url, display_order) VALUES (?, ?, ?)");
            for ($i = 0; $i < count($social_icons); $i++) {
                if (!empty($social_icons[$i]) && !empty($social_urls[$i])) {
                    $stmt->execute([$social_icons[$i], $social_urls[$i], $i + 1]);
                }
            }
        }
        
        $success_message = "Footer updated successfully!";
    }
    
    if (isset($_POST['reset_footer'])) {
        // Reset to default values
        $pdo->exec("DELETE FROM footer_links");
        $pdo->exec("DELETE FROM footer_contacts");
        $pdo->exec("DELETE FROM footer_social");
        $pdo->exec("UPDATE footer_settings SET 
            about_title = 'About Us',
            about_description = 'We are a leading ENT care provider with over 16+ years of experience in treating complex ear, nose and throat conditions with cutting-edge technology and compassionate care.',
            links_title = 'Quick Links',
            contact_title = 'Contact Us',
            copyright_text = '&copy; 2025 Advanced ENT Hospital. All Rights Reserved. Powered by <a href=\"https://www.mediawagon.in\" target=\"_blank\" rel=\"noopener noreferrer\" style=\"color: white; text-decoration: none;\">MediaWagon</a>'
            WHERE id = 1");
        
        // Insert default data
        $default_links = [
            ['Home', 'index.php', 1],
            ['About Us', 'about.php', 2],
            ['Services', '#services', 3],
            ['Treatments', '#treatments', 4],
            ['Appointments', '#appointment', 5],
            ['Contact', '#contact', 6]
        ];
        
        $stmt = $pdo->prepare("INSERT INTO footer_links (link_text, link_url, display_order) VALUES (?, ?, ?)");
        foreach ($default_links as $link) {
            $stmt->execute($link);
        }
        
        $default_contacts = [
            ['fas fa-map-marker-alt', '101, Ground Floor, NCL South, LANE beside Renova Hospital, pet basheerabad, kompally, Secunderabad 500067', 1],
            ['fas fa-phone-alt', '+918897619810', 2],
            ['fas fa-envelope', 'auraentclinic@gmail.com', 3],
            ['fas fa-clock', 'Timings 10 am to 7pm', 4]
        ];
        
        $stmt = $pdo->prepare("INSERT INTO footer_contacts (contact_icon, contact_text, display_order) VALUES (?, ?, ?)");
        foreach ($default_contacts as $contact) {
            $stmt->execute($contact);
        }
        
        $default_social = [
            ['fab fa-facebook-f', '#', 1],
            ['fab fa-twitter', '#', 2],
            ['fab fa-instagram', '#', 3],
            ['fab fa-linkedin-in', '#', 4]
        ];
        
        $stmt = $pdo->prepare("INSERT INTO footer_social (social_icon, social_url, display_order) VALUES (?, ?, ?)");
        foreach ($default_social as $social) {
            $stmt->execute($social);
        }
        
        $success_message = "Footer reset to default values!";
    }
}

// Get current settings
$footer_settings = $pdo->query("SELECT * FROM footer_settings WHERE id = 1")->fetch();
$footer_links = $pdo->query("SELECT * FROM footer_links WHERE is_active = TRUE ORDER BY display_order")->fetchAll();
$footer_contacts = $pdo->query("SELECT * FROM footer_contacts WHERE is_active = TRUE ORDER BY display_order")->fetchAll();
$footer_social = $pdo->query("SELECT * FROM footer_social WHERE is_active = TRUE ORDER BY display_order")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Management - AURA ENT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a6b9e;
            --secondary: #4a90e2;
            --accent: #ff7e5f;
            --light: #f8f9fa;
            --dark: #333;
            --light-blue: #e6f2ff;
            --light-gray: #f5f7fa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            line-height: 1.6;
            color: var(--dark);
            background: linear-gradient(135deg, #f5f7fa 0%, #e6f2ff 100%);
            overflow-x: hidden;
            min-height: 100vh;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 70px 15px 30px;
        }
        
        h1, h2, h3, h4 {
            margin-bottom: 20px;
            font-weight: 700;
            color: var(--primary);
        }
        
        h2 {
            font-size: 2.5rem;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }
        
        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }
        
        p {
            margin-bottom: 15px;
            font-size: 1.1rem;
            color: #555;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(26, 107, 158, 0.2);
        }
        
        .btn:hover {
            background: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .btn-accent {
            background: var(--accent);
            box-shadow: 0 4px 15px rgba(255, 126, 95, 0.2);
        }
        
        .btn-accent:hover {
            background: #ff6a45;
        }
        
        .btn-dashboard {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .btn-dashboard:hover {
            background: var(--secondary);
            transform: translateY(-3px);
        }
        
        /* Admin Panel Styles */
        .admin-panel {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin: 40px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .admin-panel h3 {
            color: var(--primary);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--secondary);
            font-size: 1.8rem;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
            font-size: 1.1rem;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26, 107, 158, 0.2);
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .social-items-container, .link-items-container, .contact-items-container {
            margin: 25px 0;
        }
        
        .social-item, .link-item, .contact-item {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            align-items: center;
        }
        
        .social-item input, .link-item input, .contact-item input {
            flex: 1;
        }
        
        .btn-remove {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px 18px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .btn-remove:hover {
            background: #ff6a45;
            transform: scale(1.05);
        }
        
        .btn-add {
            background: var(--secondary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-add:hover {
            background: #3a7bc8;
            transform: translateY(-2px);
        }
        
        .btn-submit {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 15px 35px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-submit:hover {
            background: #155a8a;
            transform: translateY(-2px);
        }
        
        .btn-reset {
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 15px 35px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            margin-top: 20px;
            margin-left: 15px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-reset:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .preview-section {
            margin-top: 50px;
            padding: 30px;
            border: 2px dashed var(--primary);
            border-radius: 15px;
            background: var(--light-blue);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .preview-section h3 {
            text-align: center;
            margin-bottom: 30px;
            color: var(--primary);
            font-size: 1.8rem;
        }
        
        .alert {
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        /* Footer Styles */
        footer {
            background: var(--dark);
            color: white;
            padding: 60px 0 30px;
            position: relative;
            border-radius: 10px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-col h3 {
            font-size: 20px;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
            color: white;
        }

        .footer-col h3:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background: var(--primary);
        }

        .footer-col p {
            margin-bottom: 20px;
            opacity: 0.8;
            color: rgba(255, 255, 255, 0.8);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 15px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-links a:hover {
            color: var(--primary);
            transform: translateX(5px);
        }

        .footer-newsletter input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            margin-bottom: 15px;
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
        }

        .footer-newsletter .btn {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .footer-newsletter .btn:hover {
            background: var(--secondary);
            transform: translateY(-2px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-bottom p {
            opacity: 0.7;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
        }

        .contact-social {
            display: flex;
            gap: 15px;
        }

        .social-icon {
            color: white;
            font-size: 18px;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .social-icon:hover {
            color: var(--primary);
        }

        .contact-info a {
            color: white !important;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-info a:hover {
            color: var(--primary) !important;
        }
        
        .contact-info li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        
        .contact-info i {
            margin-top: 4px;
            min-width: 20px;
        }
        
        /* Floating Buttons */
        .float-btn {
            position: fixed;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 999;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .float-btn:hover {
            transform: scale(1.1);
            text-decoration: none;
        }
        
        .whatsapp-float {
            background: #25D366;
            bottom: 30px;
            right: 30px;
        }
        
        .instagram-float {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
            bottom: 100px;
            right: 30px;
        }
        
        .call-float {
            background: var(--primary);
            bottom: 170px;
            right: 30px;
        }
        
        @media (max-width: 768px) {
            .social-item, .link-item, .contact-item {
                flex-direction: column;
                align-items: stretch;
            }
            
            .btn-dashboard {
                top: 10px;
                left: 10px;
                padding: 8px 15px;
                font-size: 14px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-submit, .btn-reset {
                width: 100%;
                justify-content: center;
                margin-left: 0;
            }
            
            h2 {
                font-size: 2rem;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
        
        .instructions {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--primary);
        }
        
        .instructions h3 {
            color: var(--primary);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .instructions ul {
            padding-left: 20px;
            margin-bottom: 15px;
        }
        
        .instructions li {
            margin-bottom: 10px;
            color: #555;
        }
        
        .tabs {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 20px;
            border-bottom: 2px solid var(--light-blue);
        }
        
        .tab-btn {
            padding: 12px 25px;
            background: var(--light);
            border: none;
            cursor: pointer;
            font-weight: 600;
            color: var(--dark);
            transition: all 0.3s;
        }
        
        .tab-btn.active {
            background: var(--primary);
            color: white;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    

    <div class="container">
        <h2>AURA ENT Footer Management</h2>
        
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-panel">
            <h3><i class="fas fa-edit"></i> Edit Footer Content</h3>
            
            <div class="tabs">
                <button class="tab-btn active" onclick="openTab('about-tab')">About</button>
                <button class="tab-btn" onclick="openTab('links-tab')">Quick Links</button>
                <button class="tab-btn" onclick="openTab('contact-tab')">Contact Info</button>
                <button class="tab-btn" onclick="openTab('social-tab')">Social Media</button>
                <button class="tab-btn" onclick="openTab('copyright-tab')">Copyright</button>
            </div>
            
            <form id="footerForm" method="POST" enctype="multipart/form-data">
                <!-- About Tab -->
                <div class="tab-content active" id="about-tab">
                    <div class="form-group">
                        <label for="about_title"><i class="fas fa-heading"></i> About Title:</label>
                        <input type="text" id="about_title" name="about_title" 
                               value="<?php echo htmlspecialchars($footer_settings['about_title']); ?>" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="about_description"><i class="fas fa-align-left"></i> About Description:</label>
                        <textarea id="about_description" name="about_description" class="form-control"><?php echo htmlspecialchars($footer_settings['about_description']); ?></textarea>
                    </div>
                </div>
                
                <!-- Quick Links Tab -->
                <div class="tab-content" id="links-tab">
                    <div class="form-group">
                        <label for="links_title"><i class="fas fa-heading"></i> Links Title:</label>
                        <input type="text" id="links_title" name="links_title" 
                               value="<?php echo htmlspecialchars($footer_settings['links_title']); ?>" class="form-control">
                    </div>
                    
                    <div class="link-items-container" id="linkItemsContainer">
                        <?php foreach ($footer_links as $index => $link): ?>
                        <div class="link-item">
                            <input type="text" name="link_text[]" placeholder="Link Text" 
                                   value="<?php echo htmlspecialchars($link['link_text']); ?>" class="form-control" required>
                            <input type="text" name="link_url[]" placeholder="Link URL" 
                                   value="<?php echo htmlspecialchars($link['link_url']); ?>" class="form-control" required>
                            <button type="button" class="btn-remove" onclick="removeLinkItem(this)">
                                <i class="fas fa-times"></i> Remove
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="btn-add" onclick="addLinkItem()">
                        <i class="fas fa-plus"></i> Add Link Item
                    </button>
                </div>
                
                <!-- Contact Info Tab -->
                <div class="tab-content" id="contact-tab">
                    <div class="form-group">
                        <label for="contact_title"><i class="fas fa-heading"></i> Contact Title:</label>
                        <input type="text" id="contact_title" name="contact_title" 
                               value="<?php echo htmlspecialchars($footer_settings['contact_title']); ?>" class="form-control">
                    </div>
                    
                    <div class="contact-items-container" id="contactItemsContainer">
                        <?php foreach ($footer_contacts as $index => $contact): ?>
                        <div class="contact-item">
                            <input type="text" name="contact_icon[]" placeholder="Icon Class (e.g., fas fa-map)" 
                                   value="<?php echo htmlspecialchars($contact['contact_icon']); ?>" class="form-control" required>
                            <input type="text" name="contact_text[]" placeholder="Contact Text" 
                                   value="<?php echo htmlspecialchars($contact['contact_text']); ?>" class="form-control" required>
                            <button type="button" class="btn-remove" onclick="removeContactItem(this)">
                                <i class="fas fa-times"></i> Remove
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="btn-add" onclick="addContactItem()">
                        <i class="fas fa-plus"></i> Add Contact Item
                    </button>
                </div>
                
                <!-- Social Media Tab -->
                <div class="tab-content" id="social-tab">
                    <div class="social-items-container" id="socialItemsContainer">
                        <?php foreach ($footer_social as $index => $social): ?>
                        <div class="social-item">
                            <input type="text" name="social_icon[]" placeholder="Icon Class (e.g., fab fa-facebook)" 
                                   value="<?php echo htmlspecialchars($social['social_icon']); ?>" class="form-control" required>
                            <input type="text" name="social_url[]" placeholder="Social Media URL" 
                                   value="<?php echo htmlspecialchars($social['social_url']); ?>" class="form-control" required>
                            <button type="button" class="btn-remove" onclick="removeSocialItem(this)">
                                <i class="fas fa-times"></i> Remove
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="btn-add" onclick="addSocialItem()">
                        <i class="fas fa-plus"></i> Add Social Media
                    </button>
                </div>
                
                <!-- Copyright Tab -->
                <div class="tab-content" id="copyright-tab">
                    <div class="form-group">
                        <label for="copyright_text"><i class="fas fa-copyright"></i> Copyright Text:</label>
                        <textarea id="copyright_text" name="copyright_text" class="form-control"><?php echo htmlspecialchars($footer_settings['copyright_text']); ?></textarea>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <button type="submit" name="update_footer" class="btn-submit">
                        <i class="fas fa-save"></i> Update Footer
                    </button>
                    <button type="submit" name="reset_footer" class="btn-reset">
                        <i class="fas fa-undo"></i> Reset to Defaults
                    </button>
                </div>
            </form>
        </div>
        
        <div class="preview-section">
            <h3><i class="fas fa-eye"></i> Footer Preview</h3>
            
            <!-- This is the actual footer that will appear on the frontend -->
            <footer id="footerPreview">
                <div class="container">
                    <div class="footer-content">
                        <div class="footer-col">
                            <h3 id="previewAboutTitle"><?php echo htmlspecialchars($footer_settings['about_title']); ?></h3>
                            <p id="previewAboutDesc"><?php echo htmlspecialchars($footer_settings['about_description']); ?></p>
                            <div class="contact-social" id="previewSocial" style="margin-top: 20px;">
                                <?php foreach ($footer_social as $social): ?>
                                <a href="<?php echo htmlspecialchars($social['social_url']); ?>" class="social-icon">
                                    <i class="<?php echo htmlspecialchars($social['social_icon']); ?>"></i>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <div class="footer-col">
                            <h3 id="previewLinksTitle"><?php echo htmlspecialchars($footer_settings['links_title']); ?></h3>
                            <ul class="footer-links" id="previewLinks">
                                <?php foreach ($footer_links as $link): ?>
                                <li><a href="<?php echo htmlspecialchars($link['link_url']); ?>"><?php echo htmlspecialchars($link['link_text']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                        <div class="footer-col">
                            <h3 id="previewContactTitle"><?php echo htmlspecialchars($footer_settings['contact_title']); ?></h3>
                            <ul class="contact-info" id="previewContact">
                                <?php foreach ($footer_contacts as $contact): ?>
                                <li>
                                    <i class="<?php echo htmlspecialchars($contact['contact_icon']); ?>"></i>
                                    <span><?php echo htmlspecialchars($contact['contact_text']); ?></span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="footer-bottom">
                        <p id="previewCopyright"><?php echo $footer_settings['copyright_text']; ?></p>
                    </div>
                </div>
            </footer>
            
            <!-- Floating Buttons -->
            <a href="https://wa.me/918897619810" class="float-btn whatsapp-float" target="_blank">
                <i class="fab fa-whatsapp"></i>
            </a>
            <a href="#" class="float-btn instagram-float">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="tel:+918897619810" class="float-btn call-float">
                <i class="fas fa-phone"></i>
            </a>
        </div>
    </div>

    <script>
        // Tab navigation
        function openTab(tabId) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show the selected tab
            document.getElementById(tabId).classList.add('active');
            
            // Add active class to the clicked button
            event.currentTarget.classList.add('active');
        }
        
        // Function to add a new link item
        function addLinkItem() {
            const container = document.getElementById('linkItemsContainer');
            const newItem = document.createElement('div');
            newItem.className = 'link-item';
            newItem.innerHTML = `
                <input type="text" name="link_text[]" placeholder="Link Text" class="form-control" required>
                <input type="text" name="link_url[]" placeholder="Link URL" class="form-control" required>
                <button type="button" class="btn-remove" onclick="removeLinkItem(this)"><i class="fas fa-times"></i> Remove</button>
            `;
            container.appendChild(newItem);
        }
        
        // Function to remove a link item
        function removeLinkItem(button) {
            const item = button.parentElement;
            item.parentElement.removeChild(item);
        }
        
        // Function to add a new contact item
        function addContactItem() {
            const container = document.getElementById('contactItemsContainer');
            const newItem = document.createElement('div');
            newItem.className = 'contact-item';
            newItem.innerHTML = `
                <input type="text" name="contact_icon[]" placeholder="Icon Class (e.g., fas fa-map)" class="form-control" required>
                <input type="text" name="contact_text[]" placeholder="Contact Text" class="form-control" required>
                <button type="button" class="btn-remove" onclick="removeContactItem(this)"><i class="fas fa-times"></i> Remove</button>
            `;
            container.appendChild(newItem);
        }
        
        // Function to remove a contact item
        function removeContactItem(button) {
            const item = button.parentElement;
            item.parentElement.removeChild(item);
        }
        
        // Function to add a new social item
        function addSocialItem() {
            const container = document.getElementById('socialItemsContainer');
            const newItem = document.createElement('div');
            newItem.className = 'social-item';
            newItem.innerHTML = `
                <input type="text" name="social_icon[]" placeholder="Icon Class (e.g., fab fa-facebook)" class="form-control" required>
                <input type="text" name="social_url[]" placeholder="Social Media URL" class="form-control" required>
                <button type="button" class="btn-remove" onclick="removeSocialItem(this)"><i class="fas fa-times"></i> Remove</button>
            `;
            container.appendChild(newItem);
        }
        
        // Function to remove a social item
        function removeSocialItem(button) {
            const item = button.parentElement;
            item.parentElement.removeChild(item);
        }
    </script>
</body>
</html>