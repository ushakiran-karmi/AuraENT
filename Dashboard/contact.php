<?php
// index/Dashboard/contact.php
require_once '../includes/config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_contact'])) {
        // Update contact settings
        $clinic_name = $_POST['clinic_name'];
        $clinic_address = $_POST['clinic_address'];
        $clinic_phone = $_POST['clinic_phone'];
        $clinic_email = $_POST['clinic_email'];
        $map_embed_code = $_POST['map_embed_code'];
        
        $stmt = $pdo->prepare("UPDATE contact_settings SET clinic_name = ?, clinic_address = ?, clinic_phone = ?, clinic_email = ?, map_embed_code = ? WHERE id = 1");
        $stmt->execute([$clinic_name, $clinic_address, $clinic_phone, $clinic_email, $map_embed_code]);
        
        // Handle logo upload
        if (isset($_FILES['clinic_logo']) && $_FILES['clinic_logo']['error'] === 0) {
            $target_dir = "../images/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            
            $target_file = $target_dir . basename($_FILES["clinic_logo"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            $check = getimagesize($_FILES["clinic_logo"]["tmp_name"]);
            if ($check !== false) {
                if (move_uploaded_file($_FILES["clinic_logo"]["tmp_name"], $target_file)) {
                    $relative_path = 'images/' . basename($_FILES["clinic_logo"]["name"]);
                    $stmt = $pdo->prepare("UPDATE contact_settings SET clinic_logo = ? WHERE id = 1");
                    $stmt->execute([$relative_path]);
                }
            }
        }
        
        // Update business hours
        $pdo->exec("DELETE FROM business_hours");
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        
        $stmt = $pdo->prepare("INSERT INTO business_hours (day_name, hours, display_order) VALUES (?, ?, ?)");
        foreach ($days as $index => $day) {
            $hours = $_POST[$day . '_hours'];
            $stmt->execute([ucfirst($day), $hours, $index + 1]);
        }
        
        $success_message = "Contact information updated successfully!";
    }
    
    if (isset($_POST['reset_contact'])) {
        // Reset to default values
        $pdo->exec("DELETE FROM business_hours");
        $pdo->exec("UPDATE contact_settings SET 
            clinic_name = 'AuraEnt Clinic',
            clinic_address = '101, Ground Floor, NCL South, LANE beside Renova Hospital, pet basheerabad, kompally, Secunderabad 500067',
            clinic_phone = '+918897619810',
            clinic_email = 'auraentclinic@gmail.com',
            clinic_logo = 'images/aura1.png',
            map_embed_code = '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3805.075775853865!2d78.520614974851!3d17.501737783397!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb9bcf5b8e63e1%3A0x0!2sRenova%20Hospital!5e0!3m2!1sen!2sin!4v1690897892498!5m2!1sen!2sin\" width=\"100%\" height=\"200\" style=\"border:0; border-radius: 8px;\" allowfullscreen=\"\" loading=\"lazy\"></iframe>'
            WHERE id = 1");
        
        // Insert default business hours
        $default_hours = [
            ['Monday', '10:00 AM - 7:00 PM', 1],
            ['Tuesday', '10:00 AM - 7:00 PM', 2],
            ['Wednesday', '10:00 AM - 7:00 PM', 3],
            ['Thursday', '10:00 AM - 7:00 PM', 4],
            ['Friday', '10:00 AM - 7:00 PM', 5],
            ['Saturday', '10:00 AM - 7:00 PM', 6],
            ['Sunday', 'Closed', 7]
        ];
        
        $stmt = $pdo->prepare("INSERT INTO business_hours (day_name, hours, display_order) VALUES (?, ?, ?)");
        foreach ($default_hours as $hours) {
            $stmt->execute($hours);
        }
        
        $success_message = "Contact information reset to default values!";
    }
}

// Get current settings
$contact_settings = $pdo->query("SELECT * FROM contact_settings WHERE id = 1")->fetch();
$business_hours = $pdo->query("SELECT * FROM business_hours WHERE is_active = TRUE ORDER BY display_order")->fetchAll();

// Convert business hours to associative array for easy access
$hours_array = [];
foreach ($business_hours as $hours) {
    $hours_array[strtolower($hours['day_name'])] = $hours['hours'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Management - AuraEnt Clinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f7fd;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            color: black;
            padding: 20px 0;
            margin-bottom: 30px;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo img {
            height: 60px;
            margin-right: 15px;
        }
        
        .logo h1 {
            font-size: 28px;
            font-weight: 700;
        }
        
        .admin-actions {
            display: flex;
            gap: 15px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background-color: #1a6b9e;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #155a8a;
        }
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #218838;
        }
        
        .btn-back {
            background-color: #6c757d;
            color: white;
            text-decoration: none;
        }
        
        .btn-back:hover {
            background-color: #5a6268;
        }
        
        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        .contact-info {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
        
        .contact-form {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
        
        h2 {
            color: #1a6b9e;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eaeaea;
        }
        
        .info-item {
            display: flex;
            margin-bottom: 15px;
        }
        
        .info-icon {
            width: 40px;
            height: 40px;
            background-color: #1a6b9e;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .info-details h3 {
            color: #1a6b9e;
            margin-bottom: 5px;
        }
        
        .info-details p {
            color: #7f8c8d;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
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
            border-color: #1a6b9e;
            outline: none;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .hours-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        .hours-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .hours-table tr:last-child td {
            border-bottom: none;
        }
        
        .hours-table td:first-child {
            font-weight: 600;
            color: #1a6b9e;
            width: 30%;
        }
        
        .hours-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        /* Responsive Design */
        @media (max-width: 900px) {
            .contact-content {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                flex-direction: column;
                gap: 20px;
            }
        }
        
        @media (max-width: 600px) {
            .admin-actions {
                flex-direction: column;
                width: 100%;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
        
        /* Map Container */
        .map-container {
            margin-top: 15px;
            border-radius: 8px;
            overflow: hidden;
            height: 200px;
        }
        
        /* Alert Messages */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <div class="logo">
                    <img src="../<?php echo htmlspecialchars($contact_settings['clinic_logo']); ?>" alt="AuraEnt Clinic Logo">
                    <h1>AuraEnt Clinic Dashboard</h1>
                </div>
                
            </div>
        </header>
        
        <!-- Alert Messages -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <div class="contact-content">
            <div class="contact-info">
                <h2><i class="fas fa-info-circle"></i> Contact Information Preview</h2>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-details">
                        <h3>Address</h3>
                        <p id="displayAddress"><?php echo htmlspecialchars($contact_settings['clinic_address']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="info-details">
                        <h3>Phone</h3>
                        <p id="displayPhone"><?php echo htmlspecialchars($contact_settings['clinic_phone']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-details">
                        <h3>Email</h3>
                        <p id="displayEmail"><?php echo htmlspecialchars($contact_settings['clinic_email']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-details">
                        <h3>Business Hours</h3>
                        <table class="hours-table" id="displayHours">
                            <?php foreach ($business_hours as $hours): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($hours['day_name']); ?>:</td>
                                <td><?php echo htmlspecialchars($hours['hours']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <div class="info-details">
                        <h3>Location Map</h3>
                        <div class="map-container">
                            <?php echo $contact_settings['map_embed_code']; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <h2><i class="fas fa-edit"></i> Edit Contact Information</h2>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="clinic_name">Clinic Name</label>
                        <input type="text" id="clinic_name" name="clinic_name" class="form-control" value="<?php echo htmlspecialchars($contact_settings['clinic_name']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="clinic_address">Address</label>
                        <textarea id="clinic_address" name="clinic_address" class="form-control"><?php echo htmlspecialchars($contact_settings['clinic_address']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="clinic_phone">Phone Number</label>
                        <input type="text" id="clinic_phone" name="clinic_phone" class="form-control" value="<?php echo htmlspecialchars($contact_settings['clinic_phone']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="clinic_email">Email Address</label>
                        <input type="email" id="clinic_email" name="clinic_email" class="form-control" value="<?php echo htmlspecialchars($contact_settings['clinic_email']); ?>">
                    </div>
                    
                    <h3 style="margin-top: 30px; margin-bottom: 15px;">Business Hours</h3>
                    
                    <?php 
                    $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                    foreach ($days as $day): 
                    ?>
                    <div class="form-group">
                        <label for="<?php echo $day; ?>_hours"><?php echo ucfirst($day); ?> Hours</label>
                        <input type="text" id="<?php echo $day; ?>_hours" name="<?php echo $day; ?>_hours" class="form-control" 
                               value="<?php echo isset($hours_array[$day]) ? htmlspecialchars($hours_array[$day]) : ''; ?>">
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="form-group">
                        <label for="clinic_logo">Clinic Logo</label>
                        <input type="file" id="clinic_logo" name="clinic_logo" class="form-control">
                        <small>Current: <?php echo htmlspecialchars($contact_settings['clinic_logo']); ?></small>
                    </div>
                    
                    <div class="form-group">
                        <label for="map_embed_code">Map Embed Code</label>
                        <textarea id="map_embed_code" name="map_embed_code" class="form-control" placeholder="Paste Google Maps embed code here"><?php echo htmlspecialchars($contact_settings['map_embed_code']); ?></textarea>
                    </div>
                    
                    <div class="action-buttons">
                        <button type="submit" name="update_contact" class="btn btn-success"><i class="fas fa-save"></i> Save All Changes</button>
                        <button type="submit" name="reset_contact" class="btn btn-primary"><i class="fas fa-undo"></i> Reset to Defaults</button>
                    </div>
                </form>
            </div>
        </div>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> AuraEnt Clinic. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>