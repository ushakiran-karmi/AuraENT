<?php
// Dashboard/index.php
require_once '../includes/config.php';

// Handle AJAX request for policy data
if (isset($_GET['action']) && $_GET['action'] == 'get_policy' && isset($_GET['id'])) {
    $policy_id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM policies WHERE id = ?");
    $stmt->execute([$policy_id]);
    $policy = $stmt->fetch();
    
    if ($policy) {
        header('Content-Type: application/json');
        echo json_encode($policy);
    } else {
        echo json_encode(['error' => 'Policy not found']);
    }
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle policy form submission
    if (isset($_POST['save_policy'])) {
        $id = $_POST['policy_id'] ?? null;
        $title = $_POST['policy_title'];
        $content = $_POST['policy_content'];
        $policy_type = $_POST['policy_type'];
        $display_order = $_POST['display_order'];
        $status = $_POST['status'];
        
        if ($id) {
            // Update existing policy
            $stmt = $pdo->prepare("UPDATE policies SET title = ?, content = ?, display_order = ?, status = ?, last_updated = NOW() WHERE id = ?");
            $stmt->execute([$title, $content, $display_order, $status, $id]);
            $success_message = "Policy updated successfully!";
        } else {
            // Insert new policy
            $stmt = $pdo->prepare("INSERT INTO policies (title, content, policy_type, display_order, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $content, $policy_type, $display_order, $status]);
            $success_message = "Policy added successfully!";
        }
    }
    
    // Handle hero section update
    if (isset($_POST['save_hero'])) {
        $title = $_POST['hero_title'];
        $subtitle = $_POST['hero_subtitle'];
        $gradient = $_POST['hero_gradient'];
        $text_color = $_POST['text_color'];
        $shadow_color = $_POST['shadow_color'];
        $overlay_color = $_POST['overlay_color'];
        $hero_height = $_POST['hero_height'];
        $background_image = $_POST['background_image'];
        
        // Handle file upload
        $custom_image_data = null;
        $custom_image_name = null;
        $background_image_type = 'preset';
        
        if (isset($_FILES['custom_image']) && $_FILES['custom_image']['error'] === 0) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $file_type = $_FILES['custom_image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                // Read the file
                $custom_image_data = file_get_contents($_FILES['custom_image']['tmp_name']);
                $custom_image_name = $_FILES['custom_image']['name'];
                $background_image_type = 'custom';
            }
        }
        
        // Check if hero config exists
        $check = $pdo->query("SELECT id FROM hero_configuration WHERE config_key = 'main_hero'")->fetch();
        
        if ($check) {
            // Update existing
            $stmt = $pdo->prepare("UPDATE hero_configuration SET 
                title = ?, 
                subtitle = ?, 
                background_image_type = ?,
                background_image_url = ?,
                custom_image_data = ?,
                custom_image_name = ?,
                gradient_overlay = ?,
                text_color = ?,
                shadow_color = ?,
                overlay_color = ?,
                hero_height = ?,
                last_updated = NOW()
                WHERE config_key = 'main_hero'");
            
            $stmt->execute([
                $title, $subtitle, $background_image_type, $background_image, 
                $custom_image_data, $custom_image_name, $gradient, 
                $text_color, $shadow_color, $overlay_color, $hero_height
            ]);
        } else {
            // Insert new
            $stmt = $pdo->prepare("INSERT INTO hero_configuration (
                config_key, title, subtitle, background_image_type, background_image_url, 
                custom_image_data, custom_image_name, gradient_overlay, text_color, 
                shadow_color, overlay_color, hero_height
            ) VALUES (
                'main_hero', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )");
            
            $stmt->execute([
                $title, $subtitle, $background_image_type, $background_image, 
                $custom_image_data, $custom_image_name, $gradient, 
                $text_color, $shadow_color, $overlay_color, $hero_height
            ]);
        }
        
        $success_message = "Hero section updated successfully!";
    }
    
    // Handle policy deletion
    if (isset($_POST['delete_policy'])) {
        $policy_id = $_POST['policy_id'];
        $stmt = $pdo->prepare("DELETE FROM policies WHERE id = ?");
        $stmt->execute([$policy_id]);
        $success_message = "Policy deleted successfully!";
    }
}

// Fetch all data from database
// Hero configuration
$hero_config = $pdo->query("SELECT * FROM hero_configuration WHERE config_key = 'main_hero'")->fetch();

// Background presets
$background_presets = $pdo->query("SELECT * FROM hero_background_presets WHERE is_active = TRUE ORDER BY display_order")->fetchAll();

// Privacy policies
$privacy_policies = $pdo->query("SELECT * FROM policies WHERE policy_type = 'privacy' ORDER BY display_order")->fetchAll();

// Terms policies
$terms_policies = $pdo->query("SELECT * FROM policies WHERE policy_type = 'terms' ORDER BY display_order")->fetchAll();

// Statistics
$total_privacy = count($privacy_policies);
$total_terms = count($terms_policies);

// Get last updated date
$last_updated_query = $pdo->query("SELECT MAX(last_updated) as last_update FROM policies")->fetch();
$last_updated = $last_updated_query['last_update'] ?? date('Y-m-d');

// Get active policies count
$active_policies = $pdo->query("SELECT COUNT(*) as count FROM policies WHERE status = 'active'")->fetch();
$active_count = $active_policies['count'];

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
        'hero_height' => 300,
        'background_image_type' => 'preset'
    ];
}

// Display hero background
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
    <title>Policies Management - Aura ENT Clinic</title>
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
            max-width: 1400px;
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
        
        .logo h1 {
            font-size: 28px;
            font-weight: 700;
            color: #0d47a1;
        }
        
        .logo i {
            font-size: 32px;
            margin-right: 15px;
            color: #0d47a1;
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
            text-decoration: none;
            font-size: 14px;
        }
        
        .btn-primary {
            background-color: #0d47a1;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #1565c0;
        }
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #218838;
        }
        
        .btn-warning {
            background-color: #ffc107;
            color: #333;
        }
        
        .btn-warning:hover {
            background-color: #e0a800;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
        
        .btn-info {
            background-color: #17a2b8;
            color: white;
        }
        
        .btn-info:hover {
            background-color: #138496;
        }
        
        .btn-back {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-back:hover {
            background-color: #5a6268;
        }
        
        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .card-header h3 {
            color: #0d47a1;
            font-size: 1.1rem;
        }
        
        .card-icon {
            width: 40px;
            height: 40px;
            background-color: #e3f2fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0d47a1;
        }
        
        .card-value {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .card-desc {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Hero Section */
        .hero-management {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .hero-preview {
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            height: <?php echo $hero_config['hero_height']; ?>px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px 0;
            border-radius: 8px;
            position: relative;
        }
        
        .hero-preview-content {
            max-width: 800px;
            padding: 2rem;
        }
        
        .hero-preview h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .hero-preview h2 {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .hero-edit-overlay {
            position: absolute;
            top: 10px;
            right: 10px;
            display: flex;
            gap: 10px;
        }
        
        .edit-hero-btn {
            background: rgba(255, 255, 255, 0.9);
            color: #0d47a1;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .edit-hero-btn:hover {
            background: white;
            transform: translateY(-2px);
        }
        
        .hero-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .hero-stat {
            text-align: center;
            padding: 15px;
            background: #e3f2fd;
            border-radius: 6px;
        }
        
        .hero-stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0d47a1;
        }
        
        .hero-stat-label {
            font-size: 0.9rem;
            color: #666;
            margin-top: 5px;
        }
        
        /* Policies Sections */
        .policies-section {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .section-header h2 {
            color: #0d47a1;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Tables */
        .policies-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .policies-table th {
            background-color: #e3f2fd;
            color: #0d47a1;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .policies-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        .policies-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .policy-type-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .policy-type-badge.privacy {
            background-color: #d4edda;
            color: #155724;
        }
        
        .policy-type-badge.terms {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .action-btns {
            display: flex;
            gap: 8px;
        }
        
        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-badge.active {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-badge.draft {
            background-color: #fff3cd;
            color: #856404;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            overflow-y: auto;
        }
        
        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 800px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
            position: relative;
        }
        
        .close-modal {
            position: absolute;
            right: 25px;
            top: 15px;
            font-size: 28px;
            font-weight: bold;
            color: #aaa;
            cursor: pointer;
        }
        
        .close-modal:hover {
            color: #333;
        }
        
        .modal-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .modal-header h3 {
            color: #0d47a1;
            font-size: 1.8rem;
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
            border-color: #0d47a1;
            outline: none;
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-submit {
            width: 100%;
            padding: 15px;
            background: #0d47a1;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .form-submit:hover {
            background: #1565c0;
        }
        
        /* Background Options */
        .background-options {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 15px;
        }
        
        .background-option {
            height: 80px;
            border-radius: 6px;
            overflow: hidden;
            cursor: pointer;
            position: relative;
            border: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .background-option.selected {
            border-color: #0d47a1;
        }
        
        .background-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .background-label {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 4px;
            font-size: 0.8rem;
            text-align: center;
        }
        
        /* Color Picker */
        .color-picker-container {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .color-picker {
            width: 50px;
            height: 40px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        /* Gradient Options */
        .gradient-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        
        .gradient-btn {
            padding: 8px 15px;
            background: #f1f1f1;
            border: 1px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
            flex: 1;
            min-width: 120px;
        }
        
        .gradient-btn.active {
            background: #0d47a1;
            color: white;
            border-color: #0d47a1;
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
        
        /* Preview Content */
        .preview-content {
            max-height: 500px;
            overflow-y: auto;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        /* Footer */
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #666;
            font-size: 14px;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
            
            .hero-stats {
                grid-template-columns: 1fr;
            }
            
            .background-options {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .admin-actions {
                flex-direction: column;
                width: 100%;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .action-btns {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-file-contract"></i>
                    <h1>Aura ENT Clinic - Policies Management</h1>
                </div>
                
                <div class="admin-actions">
                    <a href="../index.html" class="btn btn-back"><i class="fas fa-external-link-alt"></i> View Live Site</a>
                    <a href="../Dashboard/index.php" class="btn btn-primary"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <button onclick="exportPolicies()" class="btn btn-info"><i class="fas fa-download"></i> Export Policies</button>
                </div>
            </div>
        </header>
        
        <!-- Alert Messages -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Hero Section Management -->
        <div class="hero-management">
            <div class="section-header">
                <h2><i class="fas fa-image"></i> Hero Section Management</h2>
                <button class="btn btn-warning" onclick="openHeroModal()">
                    <i class="fas fa-edit"></i> Edit Hero Section
                </button>
            </div>
            
            <div class="hero-preview" id="heroPreview" style="background: <?php echo $hero_config['gradient_overlay']; ?>, url('<?php echo $hero_background; ?>'); background-size: cover; background-position: center; color: <?php echo $hero_config['text_color']; ?>;">
                <div class="hero-edit-overlay">
                    <button class="edit-hero-btn" onclick="openHeroModal()">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                </div>
                <div class="hero-preview-content">
                    <h1 style="text-shadow: 2px 2px 4px <?php echo $hero_config['shadow_color']; ?>33;"><?php echo htmlspecialchars($hero_config['title']); ?></h1>
                    <h2 style="text-shadow: 1px 1px 2px <?php echo $hero_config['shadow_color']; ?>33;"><?php echo htmlspecialchars($hero_config['subtitle']); ?></h2>
                </div>
            </div>
            
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-value"><?php echo strlen($hero_config['title']) + strlen($hero_config['subtitle']); ?></div>
                    <div class="hero-stat-label">Total Characters</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value"><?php echo date('M d, Y', strtotime($hero_config['last_updated'] ?? date('Y-m-d'))); ?></div>
                    <div class="hero-stat-label">Last Updated</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value"><?php echo $hero_config['background_image_type'] == 'custom' ? 'Custom Image' : 'Preset Image'; ?></div>
                    <div class="hero-stat-label">Background Type</div>
                </div>
            </div>
        </div>
        
        <!-- Dashboard Cards -->
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-header">
                    <h3>Privacy Policy Sections</h3>
                    <div class="card-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>
                <div class="card-value"><?php echo $total_privacy; ?></div>
                <p class="card-desc">Active sections in Privacy Policy</p>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Terms & Conditions Sections</h3>
                    <div class="card-icon">
                        <i class="fas fa-gavel"></i>
                    </div>
                </div>
                <div class="card-value"><?php echo $total_terms; ?></div>
                <p class="card-desc">Active sections in Terms & Conditions</p>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Last Updated</h3>
                    <div class="card-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
                <div class="card-value"><?php echo date('M d, Y', strtotime($last_updated)); ?></div>
                <p class="card-desc">Most recent policy update</p>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Active Policies</h3>
                    <div class="card-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="card-value"><?php echo $active_count; ?></div>
                <p class="card-desc">Currently active policies</p>
            </div>
        </div>
        
        <!-- Privacy Policy Management -->
        <div class="policies-section">
            <div class="section-header">
                <h2><i class="fas fa-user-shield"></i> Privacy Policy</h2>
                <button class="btn btn-success" onclick="openPolicyModal('privacy')">
                    <i class="fas fa-plus"></i> Add Section
                </button>
            </div>
            
            <table class="policies-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Section Title</th>
                        <th>Content Preview</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($privacy_policies as $policy): ?>
                    <tr>
                        <td><?php echo $policy['id']; ?></td>
                        <td><?php echo htmlspecialchars($policy['title']); ?></td>
                        <td><?php echo substr(strip_tags($policy['content']), 0, 60) . '...'; ?></td>
                        <td><?php echo $policy['display_order']; ?></td>
                        <td><span class="status-badge <?php echo $policy['status']; ?>"><?php echo ucfirst($policy['status']); ?></span></td>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn btn-warning" onclick="openPolicyModal('privacy', <?php echo $policy['id']; ?>)"><i class="fas fa-edit"></i> Edit</button>
                                <button class="action-btn btn-danger" onclick="deletePolicy(<?php echo $policy['id']; ?>)"><i class="fas fa-trash"></i> Delete</button>
                                <button class="action-btn btn-info" onclick="previewPolicy(<?php echo $policy['id']; ?>)"><i class="fas fa-eye"></i> Preview</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Terms & Conditions Management -->
        <div class="policies-section">
            <div class="section-header">
                <h2><i class="fas fa-gavel"></i> Terms & Conditions</h2>
                <button class="btn btn-success" onclick="openPolicyModal('terms')">
                    <i class="fas fa-plus"></i> Add Section
                </button>
            </div>
            
            <table class="policies-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Section Title</th>
                        <th>Content Preview</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($terms_policies as $policy): ?>
                    <tr>
                        <td><?php echo $policy['id']; ?></td>
                        <td><?php echo htmlspecialchars($policy['title']); ?></td>
                        <td><?php echo substr(strip_tags($policy['content']), 0, 60) . '...'; ?></td>
                        <td><?php echo $policy['display_order']; ?></td>
                        <td><span class="status-badge <?php echo $policy['status']; ?>"><?php echo ucfirst($policy['status']); ?></span></td>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn btn-warning" onclick="openPolicyModal('terms', <?php echo $policy['id']; ?>)"><i class="fas fa-edit"></i> Edit</button>
                                <button class="action-btn btn-danger" onclick="deletePolicy(<?php echo $policy['id']; ?>)"><i class="fas fa-trash"></i> Delete</button>
                                <button class="action-btn btn-info" onclick="previewPolicy(<?php echo $policy['id']; ?>)"><i class="fas fa-eye"></i> Preview</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> Aura ENT Clinic. All rights reserved.</p>
        </footer>
    </div>
    
    <!-- Policy Modal -->
    <div id="policyModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closePolicyModal()">&times;</span>
            <div class="modal-header">
                <h3 id="modalTitle">Add New Policy Section</h3>
            </div>
            <form method="POST" id="policyForm">
                <input type="hidden" id="policy_id" name="policy_id" value="">
                <input type="hidden" id="policy_type" name="policy_type" value="">
                
                <div class="form-group">
                    <label for="policy_title">Section Title</label>
                    <input type="text" id="policy_title" name="policy_title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="policy_content">Content</label>
                    <textarea id="policy_content" name="policy_content" class="form-control" rows="10" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="display_order">Display Order</label>
                    <input type="number" id="display_order" name="display_order" class="form-control" min="1" value="1" required>
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="active">Active</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
                
                <button type="submit" name="save_policy" class="form-submit">Save Section</button>
            </form>
        </div>
    </div>
    
    <!-- Hero Modal -->
    <div id="heroModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeHeroModal()">&times;</span>
            <div class="modal-header">
                <h3>Edit Hero Section</h3>
            </div>
            <form method="POST" enctype="multipart/form-data" id="heroForm">
                <div class="form-group">
                    <label for="hero_title">Main Title</label>
                    <input type="text" id="hero_title" name="hero_title" class="form-control" value="<?php echo htmlspecialchars($hero_config['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="hero_subtitle">Subtitle</label>
                    <input type="text" id="hero_subtitle" name="hero_subtitle" class="form-control" value="<?php echo htmlspecialchars($hero_config['subtitle']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Background Image</label>
                    <div class="background-options">
                        <?php foreach ($background_presets as $preset): ?>
                        <div class="background-option <?php echo ($preset['image_url'] == $hero_config['background_image_url'] && $hero_config['background_image_type'] == 'preset') ? 'selected' : ''; ?>" 
                             onclick="selectBackground('<?php echo $preset['image_url']; ?>', this)">
                            <img src="<?php echo $preset['thumbnail_url']; ?>" alt="<?php echo htmlspecialchars($preset['image_name']); ?>" class="background-preview">
                            <div class="background-label"><?php echo htmlspecialchars($preset['image_name']); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <label>Or upload custom image:</label>
                        <input type="file" id="custom_image" name="custom_image" class="form-control" accept="image/*">
                        <input type="hidden" id="background_image" name="background_image" value="<?php echo $hero_config['background_image_url']; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Gradient Overlay</label>
                    <div class="gradient-options">
                        <button type="button" class="gradient-btn <?php echo $hero_config['gradient_overlay'] == 'linear-gradient(rgba(13, 71, 161, 0.9), rgba(21, 101, 192, 0.8))' ? 'active' : ''; ?>" 
                                onclick="selectGradient('blue', this)" data-gradient="linear-gradient(rgba(13, 71, 161, 0.9), rgba(21, 101, 192, 0.8))">
                            Blue Gradient
                        </button>
                        <button type="button" class="gradient-btn <?php echo $hero_config['gradient_overlay'] == 'linear-gradient(rgba(76, 175, 80, 0.9), rgba(56, 142, 60, 0.8))' ? 'active' : ''; ?>" 
                                onclick="selectGradient('green', this)" data-gradient="linear-gradient(rgba(76, 175, 80, 0.9), rgba(56, 142, 60, 0.8))">
                            Green Gradient
                        </button>
                        <button type="button" class="gradient-btn <?php echo $hero_config['gradient_overlay'] == 'linear-gradient(rgba(103, 58, 183, 0.9), rgba(81, 45, 168, 0.8))' ? 'active' : ''; ?>" 
                                onclick="selectGradient('purple', this)" data-gradient="linear-gradient(rgba(103, 58, 183, 0.9), rgba(81, 45, 168, 0.8))">
                            Purple Gradient
                        </button>
                        <button type="button" class="gradient-btn <?php echo $hero_config['gradient_overlay'] == 'none' ? 'active' : ''; ?>" 
                                onclick="selectGradient('none', this)" data-gradient="none">
                            No Gradient
                        </button>
                    </div>
                    <input type="hidden" id="hero_gradient" name="hero_gradient" value="<?php echo htmlspecialchars($hero_config['gradient_overlay']); ?>">
                </div>
                
                <div class="form-group">
                    <label>Colors</label>
                    <div class="color-picker-container">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-size: 14px;">Text Color</label>
                            <input type="color" id="text_color" name="text_color" class="color-picker" value="<?php echo $hero_config['text_color']; ?>">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-size: 14px;">Shadow Color</label>
                            <input type="color" id="shadow_color" name="shadow_color" class="color-picker" value="<?php echo $hero_config['shadow_color']; ?>">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-size: 14px;">Overlay Color</label>
                            <input type="color" id="overlay_color" name="overlay_color" class="color-picker" value="<?php echo $hero_config['overlay_color']; ?>">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="hero_height">Hero Height (px)</label>
                    <input type="range" id="hero_height" name="hero_height" class="form-control" min="200" max="500" value="<?php echo $hero_config['hero_height']; ?>">
                    <div style="text-align: center; margin-top: 5px; color: #666;">
                        Current: <span id="heightValue"><?php echo $hero_config['hero_height']; ?></span>px
                    </div>
                </div>
                
                <button type="submit" name="save_hero" class="form-submit">Save Hero Section</button>
            </form>
        </div>
    </div>
    
    <!-- Preview Modal -->
    <div id="previewModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closePreviewModal()">&times;</span>
            <div class="modal-header">
                <h3>Policy Preview</h3>
            </div>
            <div class="preview-content" id="previewContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        // Policy Modal Functions
        function openPolicyModal(type, id = null) {
            const modal = document.getElementById('policyModal');
            const title = document.getElementById('modalTitle');
            
            // Reset form first
            document.getElementById('policy_id').value = '';
            document.getElementById('policy_type').value = type;
            document.getElementById('policy_title').value = '';
            document.getElementById('policy_content').value = '';
            document.getElementById('display_order').value = 1;
            document.getElementById('status').value = 'active';
            
            if (id) {
                // Edit mode
                title.textContent = 'Edit Policy Section';
                document.getElementById('policy_id').value = id;
                document.getElementById('policy_type').value = type;
                
                // Fetch and load policy data
                fetchPolicyData(id);
            } else {
                // Add new mode
                title.textContent = 'Add New ' + (type === 'privacy' ? 'Privacy Policy' : 'Terms & Conditions') + ' Section';
            }
            
            modal.style.display = 'block';
        }
        
        function closePolicyModal() {
            document.getElementById('policyModal').style.display = 'none';
        }
        
        function fetchPolicyData(id) {
            // Show loading state
            document.getElementById('policy_title').value = 'Loading...';
            document.getElementById('policy_content').value = 'Loading...';
            
            // Fetch policy data via AJAX
            fetch(`?action=get_policy&id=${id}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.error) {
                        alert('Error loading policy: ' + data.error);
                        return;
                    }
                    
                    // Populate form fields
                    document.getElementById('policy_id').value = data.id;
                    document.getElementById('policy_type').value = data.policy_type;
                    document.getElementById('policy_title').value = data.title;
                    document.getElementById('policy_content').value = data.content;
                    document.getElementById('display_order').value = data.display_order;
                    document.getElementById('status').value = data.status;
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading policy data. Please try again.');
                    
                    // Reset form
                    document.getElementById('policy_title').value = '';
                    document.getElementById('policy_content').value = '';
                });
        }
        
        // Hero Modal Functions
        function openHeroModal() {
            document.getElementById('heroModal').style.display = 'block';
        }
        
        function closeHeroModal() {
            document.getElementById('heroModal').style.display = 'none';
        }
        
        function selectBackground(imageUrl, element) {
            // Remove selected class from all options
            document.querySelectorAll('.background-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            element.classList.add('selected');
            
            // Update hidden input
            document.getElementById('background_image').value = imageUrl;
            
            // Clear file input
            document.getElementById('custom_image').value = '';
        }
        
        function selectGradient(type, element) {
            // Remove active class from all buttons
            document.querySelectorAll('.gradient-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Add active class to clicked button
            element.classList.add('active');
            
            // Update hidden input with gradient value
            const gradient = element.getAttribute('data-gradient');
            document.getElementById('hero_gradient').value = gradient;
        }
        
        // Update height value display
        const heightSlider = document.getElementById('hero_height');
        const heightValue = document.getElementById('heightValue');
        
        if (heightSlider && heightValue) {
            heightSlider.addEventListener('input', function() {
                heightValue.textContent = this.value;
            });
        }
        
        // Delete Policy Function
        function deletePolicy(id) {
            if (confirm('Are you sure you want to delete this policy section? This action cannot be undone.')) {
                // Create a form and submit it
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '';
                
                const policyIdInput = document.createElement('input');
                policyIdInput.type = 'hidden';
                policyIdInput.name = 'policy_id';
                policyIdInput.value = id;
                
                const deleteInput = document.createElement('input');
                deleteInput.type = 'hidden';
                deleteInput.name = 'delete_policy';
                deleteInput.value = '1';
                
                form.appendChild(policyIdInput);
                form.appendChild(deleteInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Preview Policy Function
        function previewPolicy(id) {
            // Fetch policy data for preview
            fetch(`?action=get_policy&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        document.getElementById('previewContent').innerHTML = `
                            <div class="alert alert-error">
                                <h4>Error</h4>
                                <p>${data.error}</p>
                            </div>
                        `;
                    } else {
                        document.getElementById('previewContent').innerHTML = `
                            <h2>${data.title}</h2>
                            <div style="margin-top: 20px;">
                                ${data.content.replace(/\n/g, '<br>')}
                            </div>
                            <hr style="margin: 20px 0;">
                            <div style="font-size: 14px; color: #666;">
                                <strong>ID:</strong> ${data.id}<br>
                                <strong>Type:</strong> ${data.policy_type}<br>
                                <strong>Display Order:</strong> ${data.display_order}<br>
                                <strong>Status:</strong> ${data.status}<br>
                                <strong>Last Updated:</strong> ${data.last_updated}
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('previewContent').innerHTML = `
                        <div class="alert alert-error">
                            <h4>Error</h4>
                            <p>Unable to load policy content. Please try again.</p>
                        </div>
                    `;
                });
            
            document.getElementById('previewModal').style.display = 'block';
        }
        
        function closePreviewModal() {
            document.getElementById('previewModal').style.display = 'none';
        }
        
        // Export Policies Function
        function exportPolicies() {
            alert('Export feature would be implemented here.\nThis would generate a JSON/PDF file with all policies.');
        }
        
        // Close modals when clicking outside
        window.onclick = function(event) {
            const policyModal = document.getElementById('policyModal');
            const heroModal = document.getElementById('heroModal');
            const previewModal = document.getElementById('previewModal');
            
            if (event.target === policyModal) {
                closePolicyModal();
            }
            if (event.target === heroModal) {
                closeHeroModal();
            }
            if (event.target === previewModal) {
                closePreviewModal();
            }
        }
    </script>
</body>
</html>