<?php
// index/contact.php
require_once 'includes/config.php';

// Get contact settings from database
$contact_settings = $pdo->query("SELECT * FROM contact_settings WHERE id = 1")->fetch();
$business_hours = $pdo->query("SELECT * FROM business_hours WHERE is_active = TRUE ORDER BY display_order")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?php echo htmlspecialchars($contact_settings['clinic_name']); ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        /* The Main Container */
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        /* Back Button */
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #2980b9;
        }

        /* Main Heading */
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 10px;
            font-size: 2.5rem;
            padding-top: 10px;
        }

        /* Introductory Paragraph */
        h1 + p {
            text-align: center;
            color: #7f8c8d;
            font-size: 1.1rem;
            margin-bottom: 40px;
        }

        /* Section Headings */
        .info-section h2 {
            color: #3498db;
            border-bottom: 2px solid #eaeaea;
            padding-bottom: 10px;
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 1.4rem;
        }

        /* Paragraph text within info sections */
        .info-section p {
            margin: 10px 0;
            font-size: 1.05rem;
        }

        /* Style for the email link */
        .info-section a {
            color: #e74c3c;
            text-decoration: none;
            font-weight: 500;
        }

        .info-section a:hover {
            color: #c0392b;
            text-decoration: underline;
        }

        /* Style for the Business Hours Table */
        .hours-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }

        .hours-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #ecf0f1;
        }

        .hours-table tr:last-child td {
            border-bottom: none;
        }

        /* Style for the day cells */
        .hours-table td:first-child {
            font-weight: 600;
            color: #2c3e50;
            width: 30%;
        }

        /* Optional: Add a subtle background to every other row for readability */
        .hours-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Map Container */
        .map-container {
            margin-top: 15px;
            border-radius: 8px;
            overflow: hidden;
            height: 300px;
        }

        /* Contact Form Styles */
        .contact-form-section {
            margin-top: 40px;
            padding: 30px;
            background-color: #f8f9fa;
            border-radius: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #3498db;
            outline: none;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .submit-btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Back Button -->
        <a href="index.php" class="back-button">← Back to Home</a>
        
        <h1>Contact <?php echo htmlspecialchars($contact_settings['clinic_name']); ?></h1>
        <p>We are here to assist you. Please find our contact details and operating hours below.</p>

        <div class="clinic-info">
            <div class="info-section">
                <h2>📍 Address</h2>
                <p><?php echo htmlspecialchars($contact_settings['clinic_address']); ?></p>
            </div>

            <div class="info-section">
                <h2>📞 Phone</h2>
                <p><a href="tel:<?php echo htmlspecialchars($contact_settings['clinic_phone']); ?>"><?php echo htmlspecialchars($contact_settings['clinic_phone']); ?></a></p>
            </div>

            <div class="info-section">
                <h2>✉️ Email</h2>
                <p><a href="mailto:<?php echo htmlspecialchars($contact_settings['clinic_email']); ?>"><?php echo htmlspecialchars($contact_settings['clinic_email']); ?></a></p>
            </div>

            <div class="info-section">
                <h2>🕒 Business Hours</h2>
                <table class="hours-table">
                    <?php foreach ($business_hours as $hours): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($hours['day_name']); ?>:</strong></td>
                        <td><?php echo htmlspecialchars($hours['hours']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <div class="info-section">
                <h2>🗺️ Location</h2>
                <div class="map-container">
                    <?php echo $contact_settings['map_embed_code']; ?>
                </div>
            </div>
        </div>

        <!-- Contact Form Section -->
        <div class="contact-form-section">
            <h2>Send us a Message</h2>
            <form id="contactForm">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Your Email</label>
                    <input type="email" id="email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Your Phone</label>
                    <input type="tel" id="phone" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="message">Your Message</label>
                    <textarea id="message" class="form-control" required></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Send Message</button>
            </form>
        </div>
    </div>

    <script>
        // Contact form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                message: document.getElementById('message').value
            };
            
            // Here you would typically send the data to your server
            // For now, we'll just show an alert
            alert('Thank you for your message, ' + formData.name + '! We will get back to you soon.');
            
            // Reset the form
            document.getElementById('contactForm').reset();
        });
    </script>
</body>
</html>