<?php
// index/footer.php
require_once 'includes/config.php';

// Get footer settings from database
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
    <title>AURA ENT - Footer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Footer Styles */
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
            background-color: var(--light-gray);
            overflow-x: hidden;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 80px 0 30px;
            position: relative;
            margin-top: 50px;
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
            line-height: 1.8;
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
            margin: 0;
        }

        .contact-social {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icon {
            color: white;
            font-size: 18px;
            text-decoration: none;
            transition: color 0.3s ease;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            color: var(--primary);
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
        }

        .contact-info a {
            color: white !important;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-info a:hover {
            color: var(--primary) !important;
        }
        
        .contact-info {
            list-style: none;
        }
        
        .contact-info li {
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }
        
        .contact-info i {
            margin-top: 4px;
            min-width: 20px;
            color: var(--primary);
        }
        
        .contact-info span {
            flex: 1;
            line-height: 1.6;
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
            animation: float 3s ease-in-out infinite;
        }
        
        .float-btn:hover {
            transform: scale(1.1);
            text-decoration: none;
            animation: none;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .footer-col {
                text-align: center;
            }
            
            .footer-col h3:after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .contact-info li {
                justify-content: center;
                text-align: center;
            }
            
            .contact-social {
                justify-content: center;
            }
            
            .float-btn {
                width: 50px;
                height: 50px;
                font-size: 20px;
                bottom: 20px;
                right: 20px;
            }
            
            .instagram-float {
                bottom: 80px;
            }
            
            .call-float {
                bottom: 140px;
            }
        }

        @media (max-width: 480px) {
            footer {
                padding: 60px 0 20px;
            }
            
            .footer-content {
                gap: 25px;
            }
            
            .footer-col h3 {
                font-size: 18px;
                margin-bottom: 20px;
            }
            
            .contact-info li {
                margin-bottom: 15px;
            }
            
            .float-btn {
                width: 45px;
                height: 45px;
                font-size: 18px;
                bottom: 15px;
                right: 15px;
            }
            
            .instagram-float {
                bottom: 70px;
            }
            
            .call-float {
                bottom: 125px;
            }
        }

        /* Additional Styles for Better Appearance */
        .footer-col {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .footer-links li {
            position: relative;
            padding-left: 15px;
        }

        .footer-links li:before {
            content: '▸';
            position: absolute;
            left: 0;
            color: var(--primary);
            font-size: 14px;
        }

        .contact-info li {
            position: relative;
            padding-left: 0;
        }

        /* Smooth transitions */
        * {
            transition: all 0.3s ease;
        }

        /* Focus styles for accessibility */
        .footer-links a:focus,
        .social-icon:focus,
        .float-btn:focus {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h3><?php echo htmlspecialchars($footer_settings['about_title']); ?></h3>
                    <p><?php echo htmlspecialchars($footer_settings['about_description']); ?></p>
                    <div class="contact-social">
                        <?php foreach ($footer_social as $social): ?>
                        <a href="<?php echo htmlspecialchars($social['social_url']); ?>" class="social-icon" target="_blank" aria-label="<?php echo htmlspecialchars($social['social_icon']); ?>">
                            <i class="<?php echo htmlspecialchars($social['social_icon']); ?>"></i>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h3><?php echo htmlspecialchars($footer_settings['links_title']); ?></h3>
                    <ul class="footer-links">
                        <?php foreach ($footer_links as $link): ?>
                        <li><a href="<?php echo htmlspecialchars($link['link_url']); ?>"><?php echo htmlspecialchars($link['link_text']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h3><?php echo htmlspecialchars($footer_settings['contact_title']); ?></h3>
                    <ul class="contact-info">
                        <?php foreach ($footer_contacts as $contact): ?>
                        <li>
                            <i class="<?php echo htmlspecialchars($contact['contact_icon']); ?>"></i>
                            <span>
                                <?php if (strpos($contact['contact_icon'], 'fa-phone') !== false): ?>
                                    <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^0-9+]/', '', $contact['contact_text'])); ?>" style="color: white;">
                                        <?php echo htmlspecialchars($contact['contact_text']); ?>
                                    </a>
                                <?php elseif (strpos($contact['contact_icon'], 'fa-envelope') !== false): ?>
                                    <a href="mailto:<?php echo htmlspecialchars($contact['contact_text']); ?>" style="color: white;">
                                        <?php echo htmlspecialchars($contact['contact_text']); ?>
                                    </a>
                                <?php else: ?>
                                    <?php echo htmlspecialchars($contact['contact_text']); ?>
                                <?php endif; ?>
                            </span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p><?php echo $footer_settings['copyright_text']; ?></p>
            </div>
        </div>
    </footer>

    <!-- Floating Buttons -->
    <a href="https://wa.me/918897619810" class="float-btn whatsapp-float" target="_blank" aria-label="Contact us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    <a href="#" class="float-btn instagram-float" aria-label="Follow us on Instagram">
        <i class="fab fa-instagram"></i>
    </a>
    <a href="tel:+918897619810" class="float-btn call-float" aria-label="Call us">
        <i class="fas fa-phone"></i>
    </a>

    <script>
        // Add smooth scrolling for anchor links
        document.addEventListener('DOMContentLoaded', function() {
            const anchorLinks = document.querySelectorAll('a[href^="#"]');
            
            anchorLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
            
            // Add animation on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            // Observe footer columns for animation
            document.querySelectorAll('.footer-col').forEach(col => {
                col.style.opacity = '0';
                col.style.transform = 'translateY(30px)';
                col.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(col);
            });
        });
        
        // Add hover effects for social icons
        document.querySelectorAll('.social-icon').forEach(icon => {
            icon.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px) scale(1.1)';
            });
            
            icon.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
</body>
</html>