<?php
// index/Dashboard/dashboard.php
require_once '../includes/config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_header'])) {
        // Update header settings
        $search_placeholder = isset($_POST['search_placeholder']) ? $_POST['search_placeholder'] : 'Search...';
        
        // Check if header_settings record exists
        $check_stmt = $pdo->query("SELECT COUNT(*) FROM header_settings WHERE id = 1");
        $count = $check_stmt->fetchColumn();
        
        if ($count > 0) {
            $stmt = $pdo->prepare("UPDATE header_settings SET search_placeholder = ? WHERE id = 1");
        } else {
            $stmt = $pdo->prepare("INSERT INTO header_settings (id, search_placeholder, logo_path) VALUES (1, ?, 'images/aura1.png')");
        }
        $stmt->execute([$search_placeholder]);
        
        // Handle logo upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
            $target_dir = "../images/";
            // Create directory if it doesn't exist
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            
            $target_file = $target_dir . basename($_FILES["logo"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            // Check if image file is actual image
            $check = getimagesize($_FILES["logo"]["tmp_name"]);
            if ($check !== false) {
                if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
                    // Store relative path
                    $relative_path = 'images/' . basename($_FILES["logo"]["name"]);
                    $stmt = $pdo->prepare("UPDATE header_settings SET logo_path = ? WHERE id = 1");
                    $stmt->execute([$relative_path]);
                }
            }
        }
        
        // Update menu items
        // First, clear existing menu items
        $pdo->exec("DELETE FROM menu_items");
        
        // Insert new menu items
        if (isset($_POST['menu_text']) && isset($_POST['menu_link'])) {
            $menu_texts = $_POST['menu_text'];
            $menu_links = $_POST['menu_link'];
            
            $stmt = $pdo->prepare("INSERT INTO menu_items (menu_text, menu_link, display_order) VALUES (?, ?, ?)");
            
            for ($i = 0; $i < count($menu_texts); $i++) {
                if (!empty($menu_texts[$i]) && !empty($menu_links[$i])) {
                    $stmt->execute([trim($menu_texts[$i]), trim($menu_links[$i]), $i + 1]);
                }
            }
        }
        
        $success_message = "Header updated successfully!";
    }
    
    if (isset($_POST['reset_header'])) {
        // Reset to default values
        $pdo->exec("DELETE FROM menu_items");
        
        // Check if header_settings exists
        $check_stmt = $pdo->query("SELECT COUNT(*) FROM header_settings WHERE id = 1");
        $count = $check_stmt->fetchColumn();
        
        if ($count > 0) {
            $pdo->exec("UPDATE header_settings SET logo_path = 'images/aura1.png', search_placeholder = 'Search...' WHERE id = 1");
        } else {
            $pdo->exec("INSERT INTO header_settings (id, logo_path, search_placeholder) VALUES (1, 'images/aura1.png', 'Search...')");
        }
        
        // Insert default menu items
        $default_menu = [
            ['Home', 'index.php', 1],
            ['About', '#about', 2],
            ['Services', '#services', 3],
            ['Treatments', '#treatments', 4],
            ['Appointment', '#appointment', 5],
            ['Blogs', 'blog.php', 6],
            ['Contact', 'contact.php', 7]
        ];
        
        $stmt = $pdo->prepare("INSERT INTO menu_items (menu_text, menu_link, display_order) VALUES (?, ?, ?)");
        foreach ($default_menu as $item) {
            $stmt->execute($item);
        }
        
        $success_message = "Header reset to default values!";
    }
}

// Get current settings with null checks
$header_stmt = $pdo->query("SELECT * FROM header_settings WHERE id = 1");
$header_settings = $header_stmt->fetch(PDO::FETCH_ASSOC);

// If no header settings exist, create default
if (!$header_settings) {
    $header_settings = [
        'id' => 1,
        'logo_path' => 'images/aura1.png',
        'search_placeholder' => 'Search...'
    ];
    
    // Insert default into database
    $stmt = $pdo->prepare("INSERT INTO header_settings (id, logo_path, search_placeholder) VALUES (?, ?, ?)");
    $stmt->execute([1, 'images/aura1.png', 'Search...']);
}

// Get menu items
$menu_items = $pdo->query("SELECT * FROM menu_items ORDER BY display_order")->fetchAll(PDO::FETCH_ASSOC);

// If no menu items exist, use defaults
if (empty($menu_items)) {
    $default_menu = [
        ['Home', 'index.php', 1],
        ['About', '#about', 2],
        ['Services', '#services', 3],
        ['Treatments', '#treatments', 4],
        ['Appointment', '#appointment', 5],
        ['Blogs', 'blog.php', 6],
        ['Contact', 'contact.php', 7]
    ];
    
    // Insert defaults into database
    $stmt = $pdo->prepare("INSERT INTO menu_items (menu_text, menu_link, display_order) VALUES (?, ?, ?)");
    foreach ($default_menu as $item) {
        $stmt->execute($item);
    }
    
    // Fetch again
    $menu_items = $pdo->query("SELECT * FROM menu_items ORDER BY display_order")->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURA ENT Header Management</title>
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
            padding: 50px 15px 30px;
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
        
        .menu-items-container {
            margin: 25px 0;
        }
        
        .menu-item {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            align-items: center;
        }
        
        .menu-item input {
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
        
        /* Header Preview Styles */
        .preview-header {
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            border-radius: 10px;
        }
        
        .preview-header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
        }
        
        .preview-header-left {
            flex: 1;
            display: flex;
            align-items: center;
        }
        
        .preview-logo {
            height: 50px;
            width: auto;
            max-width: 200px;
            object-fit: contain;
        }
        
        .preview-nav {
            flex: 2;
            display: flex;
            justify-content: center;
        }
        
        .preview-nav ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }
        
        .preview-nav ul li {
            margin: 0 10px;
        }
        
        .preview-nav ul li a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            font-size: 0.9rem;
            white-space: nowrap;
        }
        
        .preview-header-right {
            flex: 1;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }
        
        .preview-search-container {
            position: relative;
            width: 100%;
            max-width: 200px;
        }
        
        .preview-search-container input {
            width: 100%;
            padding: 8px 15px 8px 35px;
            border: 1px solid #e2e8f0;
            border-radius: 50px;
            background: #f7fafc;
            color: var(--dark);
            font-size: 0.9rem;
        }
        
        .preview-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #718096;
            font-size: 0.9rem;
        }
        
        .current-logo {
            margin-top: 5px;
            font-size: 0.9rem;
            color: #666;
        }
        
        .current-logo img {
            max-height: 30px;
            margin-right: 10px;
            vertical-align: middle;
        }
        
        @media (max-width: 768px) {
            .menu-item {
                flex-direction: column;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-submit, .btn-reset {
                width: 100%;
                margin-left: 0;
            }
            
            .preview-header-container {
                flex-direction: column;
                height: auto;
                padding: 10px;
            }
            
            .preview-nav ul {
                justify-content: center;
                margin: 10px 0;
            }
            
            .preview-nav ul li {
                margin: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>AURA ENT Header Management</h2>
        
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-panel">
            <h3><i class="fas fa-edit"></i> Edit Header Content</h3>
            
            <form id="headerForm" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="logo"><i class="fas fa-image"></i> Logo Image:</label>
                    <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
                    <div class="current-logo">
                        Current: 
                        <?php 
                        $logo_path = $header_settings['logo_path'] ?? 'images/aura1.png';
                        if (file_exists("../" . $logo_path)): 
                        ?>
                            <img src="../<?php echo htmlspecialchars($logo_path); ?>" alt="Current Logo" style="max-height: 30px;">
                        <?php endif; ?>
                        <?php echo htmlspecialchars($logo_path); ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="search_placeholder"><i class="fas fa-search"></i> Search Placeholder Text:</label>
                    <input type="text" id="search_placeholder" name="search_placeholder" 
                           value="<?php echo htmlspecialchars($header_settings['search_placeholder'] ?? 'Search...'); ?>" class="form-control">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-bars"></i> Menu Items:</label>
                    <div class="menu-items-container" id="menuItemsContainer">
                        <?php foreach ($menu_items as $index => $item): ?>
                        <div class="menu-item">
                            <input type="text" name="menu_text[]" placeholder="Menu Text" 
                                   value="<?php echo htmlspecialchars($item['menu_text'] ?? ''); ?>" class="form-control" required>
                            <input type="text" name="menu_link[]" placeholder="Menu Link" 
                                   value="<?php echo htmlspecialchars($item['menu_link'] ?? ''); ?>" class="form-control" required>
                            <button type="button" class="btn-remove" onclick="removeMenuItem(this)">
                                <i class="fas fa-times"></i> Remove
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="btn-add" onclick="addMenuItem()">
                        <i class="fas fa-plus"></i> Add Menu Item
                    </button>
                </div>
                
                <div class="action-buttons">
                    <button type="submit" name="update_header" class="btn-submit">
                        <i class="fas fa-save"></i> Update Header
                    </button>
                    <button type="submit" name="reset_header" class="btn-reset">
                        <i class="fas fa-undo"></i> Reset to Defaults
                    </button>
                </div>
            </form>
        </div>
        
        <div class="preview-section">
            <h3><i class="fas fa-eye"></i> Header Preview</h3>
            
            <!-- Preview Header -->
            <div class="preview-header">
                <div class="container preview-header-container">
                    <div class="preview-header-left">
                        <a href="#home">
                            <?php 
                            $logo_src = '../' . ($header_settings['logo_path'] ?? 'images/aura1.png');
                            if (!file_exists($logo_src)) {
                                $logo_src = '../images/aura1.png';
                            }
                            ?>
                            <img src="<?php echo htmlspecialchars($logo_src); ?>" 
                                 alt="ENT Hospital Logo" class="preview-logo" id="logoPreview">
                        </a>
                    </div>
                    
                    <nav class="preview-nav">
                        <ul>
                            <?php foreach ($menu_items as $item): ?>
                            <li><a href="<?php echo htmlspecialchars($item['menu_link'] ?? '#'); ?>">
                                <?php echo htmlspecialchars($item['menu_text'] ?? 'Menu Item'); ?>
                            </a></li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                    
                    <div class="preview-header-right">
                        <div class="preview-search-container">
                            <i class="fas fa-search preview-search-icon"></i>
                            <input type="text" placeholder="<?php echo htmlspecialchars($header_settings['search_placeholder'] ?? 'Search...'); ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function addMenuItem() {
            const container = document.getElementById('menuItemsContainer');
            const newItem = document.createElement('div');
            newItem.className = 'menu-item';
            newItem.innerHTML = `
                <input type="text" name="menu_text[]" placeholder="Menu Text" class="form-control" required>
                <input type="text" name="menu_link[]" placeholder="Menu Link" class="form-control" required>
                <button type="button" class="btn-remove" onclick="removeMenuItem(this)">
                    <i class="fas fa-times"></i> Remove
                </button>
            `;
            container.appendChild(newItem);
        }
        
        function removeMenuItem(button) {
            const item = button.parentElement;
            item.parentElement.removeChild(item);
        }
        
        // Live preview updates
        document.getElementById('search_placeholder')?.addEventListener('input', function() {
            const previewInput = document.querySelector('.preview-search-container input');
            if (previewInput) {
                previewInput.placeholder = this.value;
            }
        });
        
        // Handle logo preview
        document.getElementById('logo')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const logoPreview = document.getElementById('logoPreview');
                    if (logoPreview) {
                        logoPreview.src = e.target.result;
                    }
                }
                reader.readAsDataURL(file);
            }
        });
        
        // Form validation
        document.getElementById('headerForm')?.addEventListener('submit', function(e) {
            const menuTexts = document.querySelectorAll('input[name="menu_text[]"]');
            const menuLinks = document.querySelectorAll('input[name="menu_link[]"]');
            let isValid = true;
            
            for (let i = 0; i < menuTexts.length; i++) {
                if (!menuTexts[i].value.trim() || !menuLinks[i].value.trim()) {
                    isValid = false;
                    alert('Please fill in all menu items or remove empty ones.');
                    e.preventDefault();
                    break;
                }
            
            return isValid;
        } });
    </script>
</body>
</html>