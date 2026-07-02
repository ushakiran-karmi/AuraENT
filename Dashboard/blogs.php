<?php
// Dashboard/blogs.php
require_once '../includes/config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define upload directory
$upload_dir = '../uploads/blog_images/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Function to handle image uploads
function uploadImage($fieldName) {
    global $upload_dir;
    
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    // Get file extension
    $imageFileType = strtolower(pathinfo($_FILES[$fieldName]["name"], PATHINFO_EXTENSION));
    
    // Generate unique filename
    $fileName = uniqid() . '_' . basename($_FILES[$fieldName]["name"]);
    $targetFile = $upload_dir . $fileName;
    $relativePath = str_replace('../', '', $targetFile);
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES[$fieldName]["tmp_name"]);
    if ($check === false) {
        return false;
    }
    
    // Check file size (5MB max)
    if ($_FILES[$fieldName]["size"] > 5000000) {
        return false;
    }
    
    // Allow certain file formats
    $allowed_extensions = ["jpg", "jpeg", "png", "gif", "webp"];
    if (!in_array($imageFileType, $allowed_extensions)) {
        return false;
    }
    
    if (move_uploaded_file($_FILES[$fieldName]["tmp_name"], $targetFile)) {
        return $relativePath;
    } else {
        return false;
    }
}

// Function to create slug
function createSlug($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    
    if (empty($text)) {
        return 'n-a';
    }
    
    return $text;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_blog'])) {
        // Add new blog
        $category_id = $_POST['category_id'] ?? null;
        $custom_category = trim($_POST['custom_category'] ?? '');
        $title = $_POST['title'];
        $excerpt = $_POST['excerpt'];
        $content = $_POST['content'];
        $publish_date = $_POST['publish_date'];
        $author = $_POST['author'] ?? 'Dr. Lakshmi Sameeri K';
        $status = $_POST['status'] ?? 'published';
        $slug = createSlug($title);
        $meta_title = $_POST['meta_title'] ?? $title;
        $meta_description = $_POST['meta_description'] ?? $excerpt;
        $h1_heading = $_POST['h1_heading'] ?? $title;
        
        // Handle image uploads
        $thumbnail = uploadImage('thumbnail');
        $featured_image = uploadImage('featured_image');
        
        $stmt = $pdo->prepare("INSERT INTO blog_posts (category_id, custom_category, title, slug, meta_title, meta_description, h1_heading, excerpt, content, author, image_url, og_image, publish_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$category_id, $custom_category, $title, $slug, $meta_title, $meta_description, $h1_heading, $excerpt, $content, $author, $thumbnail, $featured_image, $publish_date, $status])) {
            $_SESSION['success'] = "Blog added successfully!";
        } else {
            $_SESSION['error'] = "Error adding blog! Please try again.";
        }
    } elseif (isset($_POST['update_blog'])) {
        // Update existing blog
        $id = $_POST['id'];
        $category_id = $_POST['category_id'] ?? null;
        $custom_category = trim($_POST['custom_category'] ?? '');
        $title = $_POST['title'];
        $excerpt = $_POST['excerpt'];
        $content = $_POST['content'];
        $publish_date = $_POST['publish_date'];
        $author = $_POST['author'] ?? 'Dr. Lakshmi Sameeri K';
        $status = $_POST['status'] ?? 'published';
        $slug = createSlug($title);
        $meta_title = $_POST['meta_title'] ?? $title;
        $meta_description = $_POST['meta_description'] ?? $excerpt;
        $h1_heading = $_POST['h1_heading'] ?? $title;
        
        // Get current blog data
        $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
        $stmt->execute([$id]);
        $blog = $stmt->fetch();
        
        // Handle image uploads (if new images are provided)
        $thumbnail = $blog['image_url'];
        $featured_image = $blog['og_image'];
        
        if (!empty($_FILES['thumbnail']['name'])) {
            $new_thumbnail = uploadImage('thumbnail');
            if ($new_thumbnail) {
                // Delete old thumbnail if it exists
                if (!empty($blog['image_url'])) {
                    $oldThumbnailPath = '../' . $blog['image_url'];
                    if (file_exists($oldThumbnailPath) && is_file($oldThumbnailPath)) {
                        unlink($oldThumbnailPath);
                    }
                }
                $thumbnail = $new_thumbnail;
            }
        }
        
        if (!empty($_FILES['featured_image']['name'])) {
            $new_featured_image = uploadImage('featured_image');
            if ($new_featured_image) {
                // Delete old featured image if it exists
                if (!empty($blog['og_image'])) {
                    $oldFeaturedPath = '../' . $blog['og_image'];
                    if (file_exists($oldFeaturedPath) && is_file($oldFeaturedPath)) {
                        unlink($oldFeaturedPath);
                    }
                }
                $featured_image = $new_featured_image;
            }
        }
        
        $stmt = $pdo->prepare("UPDATE blog_posts SET category_id = ?, custom_category = ?, title = ?, slug = ?, meta_title = ?, meta_description = ?, h1_heading = ?, excerpt = ?, content = ?, author = ?, image_url = ?, og_image = ?, publish_date = ?, status = ? WHERE id = ?");
        
        if ($stmt->execute([$category_id, $custom_category, $title, $slug, $meta_title, $meta_description, $h1_heading, $excerpt, $content, $author, $thumbnail, $featured_image, $publish_date, $status, $id])) {
            $_SESSION['success'] = "Blog updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating blog!";
        }
    } elseif (isset($_POST['delete_blog'])) {
        // Delete blog
        $id = $_POST['id'];
        
        // Get blog data to delete images
        $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
        $stmt->execute([$id]);
        $blog = $stmt->fetch();
        
        if ($blog) {
            // Delete images from server
            if (!empty($blog['image_url'])) {
                $thumbnailPath = '../' . $blog['image_url'];
                if (file_exists($thumbnailPath) && is_file($thumbnailPath)) {
                    unlink($thumbnailPath);
                }
            }
            if (!empty($blog['og_image'])) {
                $featuredPath = '../' . $blog['og_image'];
                if (file_exists($featuredPath) && is_file($featuredPath)) {
                    unlink($featuredPath);
                }
            }
            
            $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['success'] = "Blog deleted successfully!";
        }
    }
    
    // Redirect to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Get all blogs for listing
$blogs = [];
try {
    $stmt = $pdo->prepare("
        SELECT bp.*, bc.category_name 
        FROM blog_posts bp
        LEFT JOIN blog_categories bc ON bp.category_id = bc.id
        ORDER BY bp.publish_date DESC
    ");
    $stmt->execute();
    $blogs = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
}

// Get blog categories (default ones from database)
$categories = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM blog_categories WHERE is_active = 1 ORDER BY display_order");
    $stmt->execute();
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    // Categories might not exist, but we'll continue
}

// Get specific blog for editing
$edit_blog = null;
if (isset($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_blog = $stmt->fetch();
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error loading blog for editing: " . $e->getMessage();
    }
}

// Get statistics
$total_blogs = 0;
$published_blogs = 0;
$month_blogs = 0;
$featured_images = 0;

try {
    $total_blogs = $pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
    $published_blogs = $pdo->query("SELECT COUNT(*) FROM blog_posts WHERE status = 'published'")->fetchColumn();
    
    $currentMonth = date('Y-m');
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM blog_posts WHERE DATE_FORMAT(publish_date, '%Y-%m') = ?");
    $stmt->execute([$currentMonth]);
    $monthCount = $stmt->fetch(PDO::FETCH_ASSOC);
    $month_blogs = $monthCount['count'] ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM blog_posts WHERE image_url IS NOT NULL AND image_url != ''");
    $imageCount = $stmt->fetch(PDO::FETCH_ASSOC);
    $featured_images = $imageCount['count'] ?? 0;
} catch (PDOException $e) {
    // Statistics might fail if tables don't exist yet
}

// Default categories (fallback if database doesn't have them)
$default_categories = [
    'ENT Health',
    'Hearing Care',
    'Allergy Management',
    'Pediatric ENT',
    'Sleep Disorders',
    'Sinus Problems',
    'Voice Disorders',
    'Head & Neck Surgery',
    'Thyroid Health',
    'General Wellness'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog Management - Aura ENT Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Load Quill from CDN with font icons -->
  <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
  <!-- Load Google Fonts for the specific 10 fonts requested -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&family=Lato:wght@300;400;700&family=Open+Sans:wght@300;400;600;700&family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&family=Nunito+Sans:wght@300;400;600;700&family=Raleway:wght@300;400;500;600;700&family=Source+Sans+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f2f6fc;
      padding: 20px;
    }

    .main-content {
      max-width: 1400px;
      margin: 0 auto;
    }

    .main-content h1 {
      margin-bottom: 20px;
      color: #333;
      border-bottom: 2px solid #eee;
      padding-bottom: 10px;
    }

    .alert {
      padding: 12px 20px;
      border-radius: 6px;
      margin-bottom: 20px;
      font-size: 14px;
    }

    .alert-success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .alert-danger {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .alert-warning {
      background-color: #fff3cd;
      color: #856404;
      border: 1px solid #ffeaa7;
    }

    .dashboard-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      padding: 30px;
      margin-bottom: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #495057;
    }

    .form-control {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 14px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-control:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
      outline: none;
    }

    .btn {
      padding: 12px 30px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
      transition: all 0.3s;
    }

    .btn-primary {
      background-color: #007bff;
      color: white;
    }

    .btn-primary:hover {
      background-color: #0056b3;
    }

    .btn-secondary {
      background-color: #6c757d;
      color: white;
    }

    .btn-secondary:hover {
      background-color: #545b62;
    }

    .btn-danger {
      background-color: #dc3545;
      color: white;
    }

    .btn-danger:hover {
      background-color: #c82333;
    }

    .btn-success {
      background-color: #28a745;
      color: white;
    }

    .btn-success:hover {
      background-color: #218838;
    }

    .btn-group {
      display: flex;
      gap: 10px;
      margin-top: 20px;
    }

    .preview-box {
      background: #f8f9fa;
      border: 1px solid #dee2e6;
      border-radius: 6px;
      padding: 20px;
      margin-top: 20px;
      max-height: 400px;
      overflow-y: auto;
    }

    /* Quill Editor Container - Fixed Styles */
    #editor-container {
      height: 400px;
      margin-bottom: 20px;
      border-radius: 6px;
      overflow: hidden;
      background: white;
    }

    /* FIXED: Custom colors for Quill editor to match #C3ADAD theme */
    .ql-toolbar {
      border-top-left-radius: 6px !important;
      border-top-right-radius: 6px !important;
      border: 1px solid #ccc !important;
      background-color: #f8f9fa !important;
    }
    
    .ql-container {
      border-bottom-left-radius: 6px !important;
      border-bottom-right-radius: 6px !important;
      border: 1px solid #ccc !important;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
    }
    
    /* Custom color palette matching #C3ADAD */
    .ql-snow .ql-stroke {
      stroke: #495057 !important;
    }
    
    .ql-snow .ql-fill {
      fill: #495057 !important;
    }
    
    .ql-snow .ql-picker {
      color: #495057 !important;
    }
    
    /* Custom color for active toolbar buttons */
    .ql-snow.ql-toolbar button:hover,
    .ql-snow .ql-toolbar button:hover,
    .ql-snow.ql-toolbar button:focus,
    .ql-snow .ql-toolbar button:focus,
    .ql-snow.ql-toolbar button.ql-active,
    .ql-snow .ql-toolbar button.ql-active,
    .ql-snow.ql-toolbar .ql-picker-label:hover,
    .ql-snow .ql-toolbar .ql-picker-label:hover,
    .ql-snow.ql-toolbar .ql-picker-label.ql-active,
    .ql-snow .ql-toolbar .ql-picker-label.ql-active,
    .ql-snow.ql-toolbar .ql-picker-item:hover,
    .ql-snow .ql-toolbar .ql-picker-item:hover,
    .ql-snow.ql-toolbar .ql-picker-item.ql-selected,
    .ql-snow .ql-toolbar .ql-picker-item.ql-selected {
      color: #C3ADAD !important;
    }
    
    .ql-snow.ql-toolbar button:hover .ql-stroke,
    .ql-snow .ql-toolbar button:hover .ql-stroke,
    .ql-snow.ql-toolbar button:focus .ql-stroke,
    .ql-snow .ql-toolbar button:focus .ql-stroke,
    .ql-snow.ql-toolbar button.ql-active .ql-stroke,
    .ql-snow .ql-toolbar button.ql-active .ql-stroke,
    .ql-snow.ql-toolbar .ql-picker-label:hover .ql-stroke,
    .ql-snow .ql-toolbar .ql-picker-label:hover .ql-stroke,
    .ql-snow.ql-toolbar .ql-picker-label.ql-active .ql-stroke,
    .ql-snow .ql-toolbar .ql-picker-label.ql-active .ql-stroke,
    .ql-snow.ql-toolbar .ql-picker-item:hover .ql-stroke,
    .ql-snow .ql-toolbar .ql-picker-item:hover .ql-stroke,
    .ql-snow.ql-toolbar .ql-picker-item.ql-selected .ql-stroke,
    .ql-snow .ql-toolbar .ql-picker-item.ql-selected .ql-stroke,
    .ql-snow.ql-toolbar button:hover .ql-fill,
    .ql-snow .ql-toolbar button:hover .ql-fill,
    .ql-snow.ql-toolbar button:focus .ql-fill,
    .ql-snow .ql-toolbar button:focus .ql-fill,
    .ql-snow.ql-toolbar button.ql-active .ql-fill,
    .ql-snow .ql-toolbar button.ql-active .ql-fill,
    .ql-snow.ql-toolbar .ql-picker-label:hover .ql-fill,
    .ql-snow .ql-toolbar .ql-picker-label:hover .ql-fill,
    .ql-snow.ql-toolbar .ql-picker-label.ql-active .ql-fill,
    .ql-snow .ql-toolbar .ql-picker-label.ql-active .ql-fill,
    .ql-snow.ql-toolbar .ql-picker-item:hover .ql-fill,
    .ql-snow .ql-toolbar .ql-picker-item:hover .ql-fill,
    .ql-snow.ql-toolbar .ql-picker-item.ql-selected .ql-fill,
    .ql-snow .ql-toolbar .ql-picker-item.ql-selected .ql-fill {
      stroke: #C3ADAD !important;
      fill: #C3ADAD !important;
    }
    
    /* Color picker dropdown - enhanced to show more colors */
    .ql-snow .ql-picker-options {
      background-color: white !important;
      border: 1px solid #ccc !important;
      border-radius: 4px !important;
      padding: 10px !important;
      max-height: 300px !important;
      overflow-y: auto !important;
      width: 300px !important;
    }
    
    /* Custom background for toolbar buttons when active */
    .ql-snow.ql-toolbar button.ql-active {
      background-color: rgba(195, 173, 173, 0.1) !important;
    }

    /* Enhanced color picker styles */
    .ql-color-picker .ql-picker-item {
      width: 24px !important;
      height: 24px !important;
      margin: 2px !important;
      border-radius: 3px !important;
      border: 1px solid #eee !important;
      float: left !important;
    }
    
    .ql-background-picker .ql-picker-item {
      width: 24px !important;
      height: 24px !important;
      margin: 2px !important;
      border-radius: 3px !important;
      border: 1px solid #eee !important;
      float: left !important;
    }
    
    /* More colors in dropdown */
    .ql-color .ql-picker-options,
    .ql-background .ql-picker-options {
      min-width: 300px !important;
      max-width: 300px !important;
    }
    
    /* Font family dropdown styling */
    .ql-font .ql-picker-options {
      max-height: 300px !important;
      overflow-y: auto !important;
    }
    
    /* Apply font families to dropdown items - ONLY THE 10 REQUESTED FONTS */
    .ql-font-Poppins { 
      font-family: 'Poppins', sans-serif !important; 
      font-size: 14px !important;
    }
    
    .ql-font-Montserrat { 
      font-family: 'Montserrat', sans-serif !important; 
      font-size: 14px !important;
    }
    
    .ql-font-Roboto { 
      font-family: 'Roboto', sans-serif !important; 
      font-size: 14px !important;
    }
    
    .ql-font-Lato { 
      font-family: 'Lato', sans-serif !important; 
      font-size: 14px !important;
    }
    
    .ql-font-OpenSans { 
      font-family: 'Open Sans', sans-serif !important; 
      font-size: 14px !important;
    }
    
    .ql-font-PlayfairDisplay { 
      font-family: 'Playfair Display', serif !important; 
      font-size: 14px !important;
    }
    
    .ql-font-Inter { 
      font-family: 'Inter', sans-serif !important; 
      font-size: 14px !important;
    }
    
    .ql-font-NunitoSans { 
      font-family: 'Nunito Sans', sans-serif !important; 
      font-size: 14px !important;
    }
    
    .ql-font-Raleway { 
      font-family: 'Raleway', sans-serif !important; 
      font-size: 14px !important;
    }
    
    .ql-font-SourceSansPro { 
      font-family: 'Source Sans Pro', sans-serif !important; 
      font-size: 14px !important;
    }

    /* Also apply font classes to editor content when font is selected */
    .ql-editor .ql-font-Poppins { font-family: 'Poppins', sans-serif !important; }
    .ql-editor .ql-font-Montserrat { font-family: 'Montserrat', sans-serif !important; }
    .ql-editor .ql-font-Roboto { font-family: 'Roboto', sans-serif !important; }
    .ql-editor .ql-font-Lato { font-family: 'Lato', sans-serif !important; }
    .ql-editor .ql-font-OpenSans { font-family: 'Open Sans', sans-serif !important; }
    .ql-editor .ql-font-PlayfairDisplay { font-family: 'Playfair Display', serif !important; }
    .ql-editor .ql-font-Inter { font-family: 'Inter', sans-serif !important; }
    .ql-editor .ql-font-NunitoSans { font-family: 'Nunito Sans', sans-serif !important; }
    .ql-editor .ql-font-Raleway { font-family: 'Raleway', sans-serif !important; }
    .ql-editor .ql-font-SourceSansPro { font-family: 'Source Sans Pro', sans-serif !important; }

    /* Image Preview Styles */
    .image-preview-container {
      margin-top: 15px;
    }

    .preview-image {
      max-width: 100%;
      height: auto;
      border-radius: 6px;
      border: 1px solid #ddd;
      margin-top: 10px;
    }

    .current-image-label {
      font-size: 14px;
      color: #6c757d;
      margin-bottom: 5px;
    }

    /* Blog List Styles */
    .blog-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    .blog-table th,
    .blog-table td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #dee2e6;
    }

    .blog-table th {
      background-color: #f8f9fa;
      font-weight: 600;
      color: #495057;
    }

    .blog-table tr:hover {
      background-color: #f8f9fa;
    }

    .blog-thumbnail {
      width: 80px;
      height: 60px;
      object-fit: cover;
      border-radius: 4px;
    }

    .blog-title {
      font-weight: 600;
      color: #333;
      margin-bottom: 5px;
      display: block;
    }

    .blog-excerpt {
      font-size: 13px;
      color: #6c757d;
      display: block;
      margin-top: 5px;
    }

    .action-buttons {
      display: flex;
      gap: 10px;
    }

    .action-btn {
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 12px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }

    /* Stats */
    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 20px;
    }

    .stat-card {
      background: white;
      border-radius: 8px;
      padding: 15px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      text-align: center;
    }

    .stat-card h3 {
      color: #6c757d;
      font-size: 14px;
      margin-bottom: 8px;
    }

    .stat-card .value {
      font-size: 24px;
      font-weight: bold;
      color: #343a40;
    }

    /* Form row for image uploads */
    .row {
      display: flex;
      gap: 20px;
      margin-bottom: 20px;
    }

    .col-md-6 {
      flex: 1;
    }

    /* Category selection styles */
    .category-container {
      margin-bottom: 20px;
    }
    
    .category-toggle {
      display: flex;
      gap: 10px;
      margin-bottom: 10px;
    }
    
    .toggle-btn {
      padding: 8px 16px;
      background: #e9ecef;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
      transition: all 0.3s;
    }
    
    .toggle-btn.active {
      background: #C3ADAD;
      color: white;
    }
    
    .category-section {
      display: none;
    }
    
    .category-section.active {
      display: block;
    }
    
    /* Custom category input style */
    #custom_category_section input {
      margin-top: 10px;
    }

    /* Status badge */
    .status-badge {
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    
    .status-badge.published {
      background: #d4edda;
      color: #155724;
    }
    
    .status-badge.draft {
      background: #fff3cd;
      color: #856404;
    }

    /* Header with back button */
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .page-header h1 {
      margin: 0;
      border: none;
      padding: 0;
      color: #C3ADAD;
    }

    .back-btn {
      padding: 10px 20px;
      background: #C3ADAD;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s;
    }

    .back-btn:hover {
      background: #A88F8F;
      text-decoration: none;
      color: white;
    }
    
    /* Custom link color in editor */
    .ql-editor a {
      color: #C3ADAD !important;
      text-decoration: underline !important;
    }
    
    .ql-editor a:hover {
      color: #A88F8F !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .btn-group {
        flex-direction: column;
      }
      
      .action-buttons {
        flex-direction: column;
      }
      
      .row {
        flex-direction: column;
      }
      
      .stats-container {
        grid-template-columns: 1fr;
      }
      
      .page-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
      
      .blog-table {
        display: block;
        overflow-x: auto;
      }
      
      .category-toggle {
        flex-direction: column;
      }
      
      #editor-container {
        height: 350px;
      }
      
      .ql-color .ql-picker-options,
      .ql-background .ql-picker-options {
        min-width: 250px !important;
        max-width: 250px !important;
      }
    }
  </style>
</head>
<body>

<div class="main-content">
  
  <!-- Success/Error Messages -->
  <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
      <i class="fas fa-check-circle"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
  <?php endif; ?>
  
  <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
      <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
  <?php endif; ?>
  
  <!-- Statistics -->
  <div class="stats-container">
    <div class="stat-card">
      <h3>Total Blogs</h3>
      <div class="value"><?= $total_blogs ?></div>
    </div>
    <div class="stat-card">
      <h3>Published</h3>
      <div class="value"><?= $published_blogs ?></div>
    </div>
    <div class="stat-card">
      <h3>This Month</h3>
      <div class="value"><?= $month_blogs ?></div>
    </div>
    <div class="stat-card">
      <h3>Featured Images</h3>
      <div class="value"><?= $featured_images ?></div>
    </div>
  </div>
  
  <!-- Blog Form -->
  <div class="dashboard-card">
    <h2><i class="fas fa-edit"></i> <?= $edit_blog ? 'Edit Blog Post' : 'Add New Blog Post' ?></h2>
    
    <form method="POST" enctype="multipart/form-data" id="blogForm">
      <?php if ($edit_blog): ?>
        <input type="hidden" name="id" value="<?= $edit_blog['id'] ?>">
      <?php endif; ?>
      
      <div class="row">
        <div class="col-md-8">
          <div class="form-group">
            <label for="title"><i class="fas fa-heading"></i> Blog Title:</label>
            <input type="text" class="form-control" id="title" name="title" 
                   value="<?= $edit_blog ? htmlspecialchars($edit_blog['title']) : '' ?>" 
                   placeholder="Enter blog title" required>
          </div>
        </div>
        
        <div class="col-md-4">
          <div class="form-group">
            <label for="category_type"><i class="fas fa-folder"></i> Category:</label>
            <div class="category-container">
              <div class="category-toggle">
                <button type="button" class="toggle-btn active" data-target="select_category">Select Category</button>
                <button type="button" class="toggle-btn" data-target="custom_category">Custom Category</button>
              </div>
              
              <!-- Default Category Selection -->
              <div id="select_category_section" class="category-section active">
                <select name="category_id" id="category_id" class="form-control">
                  <option value="">Select a Category</option>
                  <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                      <option value="<?= $category['id'] ?>" <?= ($edit_blog && $edit_blog['category_id'] == $category['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['category_name']) ?>
                      </option>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <?php foreach ($default_categories as $category): ?>
                      <option value="" <?= ($edit_blog && $edit_blog['custom_category'] == $category) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category) ?>
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
                <small class="text-muted">Choose from predefined categories</small>
              </div>
              
              <!-- Custom Category Input -->
              <div id="custom_category_section" class="category-section">
                <input type="text" class="form-control" id="custom_category" name="custom_category" 
                       value="<?= $edit_blog && !empty($edit_blog['custom_category']) ? htmlspecialchars($edit_blog['custom_category']) : '' ?>" 
                       placeholder="Enter custom category name">
                <small class="text-muted">Enter your own category name</small>
              </div>
              
              <input type="hidden" id="category_type" name="category_type" value="select">
            </div>
          </div>
        </div>
      </div>
      
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label for="meta_title"><i class="fas fa-search"></i> Meta Title:</label>
            <input type="text" class="form-control" id="meta_title" name="meta_title" 
                   value="<?= $edit_blog ? htmlspecialchars($edit_blog['meta_title']) : '' ?>" 
                   placeholder="Meta title for SEO">
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="status"><i class="fas fa-eye"></i> Status:</label>
            <select name="status" id="status" class="form-control">
              <option value="published" <?= ($edit_blog && $edit_blog['status'] == 'published') ? 'selected' : '' ?>>Published</option>
              <option value="draft" <?= ($edit_blog && $edit_blog['status'] == 'draft') ? 'selected' : '' ?>>Draft</option>
            </select>
          </div>
        </div>
      </div>
      
      <div class="form-group">
        <label for="meta_description"><i class="fas fa-align-left"></i> Meta Description:</label>
        <textarea class="form-control" id="meta_description" name="meta_description" rows="2" 
                  placeholder="Meta description for SEO"><?= $edit_blog ? htmlspecialchars($edit_blog['meta_description']) : '' ?></textarea>
      </div>
      
      <div class="form-group">
        <label for="h1_heading"><i class="fas fa-heading"></i> H1 Heading:</label>
        <input type="text" class="form-control" id="h1_heading" name="h1_heading" 
               value="<?= $edit_blog ? htmlspecialchars($edit_blog['h1_heading']) : '' ?>" 
               placeholder="Main heading for the page">
        <small>If empty, Blog Title will be used as H1</small>
      </div>
      
      <div class="form-group">
        <label for="excerpt"><i class="fas fa-align-left"></i> Excerpt/Short Description:</label>
        <textarea class="form-control" id="excerpt" name="excerpt" rows="3" 
                  placeholder="Enter a brief description (will appear on blog listing)" required><?= $edit_blog ? htmlspecialchars($edit_blog['excerpt']) : '' ?></textarea>
      </div>
      
      <div class="form-group">
        <label for="editor"><i class="fas fa-file-alt"></i> Blog Content:</label>
        <div id="editor-container">
          <!-- Quill will be initialized here -->
        </div>
        <textarea id="content" name="content" style="display: none;"><?= $edit_blog ? htmlspecialchars($edit_blog['content']) : '' ?></textarea>
      </div>
      
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label for="publish_date"><i class="fas fa-calendar-alt"></i> Publish Date:</label>
            <input type="date" class="form-control" id="publish_date" name="publish_date" 
                   value="<?= $edit_blog ? $edit_blog['publish_date'] : date('Y-m-d') ?>" required>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="author"><i class="fas fa-user"></i> Author:</label>
            <input type="text" class="form-control" id="author" name="author" 
                   value="<?= $edit_blog ? htmlspecialchars($edit_blog['author']) : 'Dr. Lakshmi Sameeri K' ?>" required>
          </div>
        </div>
      </div>
      
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label for="thumbnail"><i class="fas fa-image"></i> Thumbnail Image:</label>
            <input type="file" class="form-control" id="thumbnail" name="thumbnail" 
                   accept="image/*">
            
            <?php if ($edit_blog && $edit_blog['image_url']): ?>
              <div class="image-preview-container">
                <p class="current-image-label">Current thumbnail:</p>
                <img src="<?= '../' . $edit_blog['image_url'] ?>" class="preview-image" id="currentThumbnail">
              </div>
            <?php endif; ?>
            
            <div id="thumbnailPreview" class="image-preview-container"></div>
            <small class="text-muted">Recommended size: 400x300px, Max size: 5MB</small>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label for="featured_image"><i class="fas fa-star"></i> Featured Image:</label>
            <input type="file" class="form-control" id="featured_image" name="featured_image" 
                   accept="image/*">
            
            <?php if ($edit_blog && $edit_blog['og_image']): ?>
              <div class="image-preview-container">
                <p class="current-image-label">Current featured image:</p>
                <img src="<?= '../' . $edit_blog['og_image'] ?>" class="preview-image" id="currentFeaturedImage">
              </div>
            <?php endif; ?>
            
            <div id="featuredImagePreview" class="image-preview-container"></div>
            <small class="text-muted">Recommended size: 1200x630px, Max size: 5MB</small>
          </div>
        </div>
      </div>
      
      <div class="btn-group">
        <?php if ($edit_blog): ?>
          <button type="submit" name="update_blog" class="btn btn-primary" style="background-color: #C3ADAD; border-color: #C3ADAD;">
            <i class="fas fa-save"></i> Update Blog Post
          </button>
          <a href="blogs.php" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancel
          </a>
        <?php else: ?>
          <button type="submit" name="add_blog" class="btn btn-success" style="background-color: #C3ADAD; border-color: #C3ADAD;">
            <i class="fas fa-plus"></i> Add Blog Post
          </button>
          <button type="button" class="btn btn-secondary" onclick="clearForm()">
            <i class="fas fa-redo"></i> Clear Form
          </button>
        <?php endif; ?>
        <button type="button" class="btn btn-secondary" onclick="previewBlog()" style="background-color: #6c757d;">
          <i class="fas fa-eye"></i> Preview Blog
        </button>
      </div>
    </form>
    
    <div id="previewSection" style="display: none; margin-top: 30px;">
      <h3><i class="fas fa-search"></i> Blog Preview:</h3>
      <div class="preview-box" id="blogPreview"></div>
    </div>
  </div>
  
  <!-- Blog List -->
  <div class="dashboard-card">
    <h2><i class="fas fa-list"></i> All Blog Posts</h2>
    
    <?php if (count($blogs) > 0): ?>
      <table class="blog-table">
        <thead>
          <tr>
            <th>Thumbnail</th>
            <th>Blog Details</th>
            <th>Category</th>
            <th>Publish Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($blogs as $blog): ?>
            <tr>
              <td>
                <?php if (!empty($blog['image_url'])): ?>
                  <img src="<?= '../' . $blog['image_url'] ?>" class="blog-thumbnail" alt="Thumbnail">
                <?php else: ?>
                  <div style="width: 80px; height: 60px; background: #f8f9fa; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-image text-muted"></i>
                  </div>
                <?php endif; ?>
              </td>
              <td>
                <span class="blog-title"><?= htmlspecialchars($blog['title']) ?></span>
                <span class="blog-excerpt"><?= htmlspecialchars(substr($blog['excerpt'], 0, 100)) . (strlen($blog['excerpt']) > 100 ? '...' : '') ?></span>
              </td>
              <td>
                <?php 
                  if (!empty($blog['custom_category'])) {
                    echo '<span style="background: rgba(195, 173, 173, 0.1); color: #C3ADAD; padding: 4px 12px; border-radius: 12px; font-size: 12px; border: 1px solid #C3ADAD;">' . htmlspecialchars($blog['custom_category']) . '</span>';
                  } elseif (!empty($blog['category_name'])) {
                    echo htmlspecialchars($blog['category_name']);
                  } else {
                    echo '<span class="text-muted">Uncategorized</span>';
                  }
                ?>
              </td>
              <td><?= date('M d, Y', strtotime($blog['publish_date'])) ?></td>
              <td>
                <span class="status-badge <?= $blog['status'] ?>">
                  <i class="fas fa-<?= $blog['status'] === 'published' ? 'eye' : 'eye-slash' ?>"></i>
                  <?= ucfirst($blog['status']) ?>
                </span>
              </td>
              <td>
                <div class="action-buttons">
                  <a href="?edit=<?= $blog['id'] ?>" class="action-btn btn-primary" style="background-color: #C3ADAD; border-color: #C3ADAD;">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $blog['id'] ?>">
                    <button type="submit" name="delete_blog" class="action-btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this blog post?\nThis action cannot be undone.')">
                      <i class="fas fa-trash"></i> Delete
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      
      <div style="margin-top: 20px; text-align: center; color: #6c757d;">
        <i class="fas fa-info-circle"></i> Showing <?= count($blogs) ?> blog post<?= count($blogs) !== 1 ? 's' : '' ?>
      </div>
    <?php else: ?>
      <div style="text-align: center; padding: 40px; color: #6c757d;">
        <i class="fas fa-newspaper" style="font-size: 48px; margin-bottom: 20px; opacity: 0.5; color: #C3ADAD;"></i>
        <h3>No Blog Posts Yet</h3>
        <p>Start by adding your first blog post using the form above.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Load Quill from CDN -->
<script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>
<script>
  // Custom color palette with extensive colors
  const customColors = [
    // Primary and your colors
    '#C3ADAD', '#A88F8F', '#8A6E6E', '#6D4F4F',
    
    // Blacks, Whites, Grays
    '#000000', '#212121', '#424242', '#616161', 
    '#757575', '#9E9E9E', '#BDBDBD', '#E0E0E0', 
    '#EEEEEE', '#F5F5F5', '#FAFAFA', '#FFFFFF',
    
    // Reds
    '#FF0000', '#FF5252', '#FF8A80', '#FFCDD2',
    '#D32F2F', '#C2185B', '#E91E63', '#F06292',
    
    // Pinks
    '#FF4081', '#F50057', '#C51162', '#880E4F',
    '#AD1457', '#D81B60', '#EC407A', '#F48FB1',
    
    // Purples
    '#9C27B0', '#7B1FA2', '#6A1B9A', '#4A148C',
    '#8E24AA', '#AB47BC', '#BA68C8', '#CE93D8',
    
    // Deep Purples
    '#673AB7', '#512DA8', '#4527A0', '#311B92',
    '#5E35B1', '#7E57C2', '#9575CD', '#B39DDB',
    
    // Indigos
    '#3F51B5', '#303F9F', '#283593', '#1A237E',
    '#3949AB', '#5C6BC0', '#7986CB', '#9FA8DA',
    
    // Blues
    '#2196F3', '#1E88E5', '#1976D2', '#1565C0',
    '#0D47A1', '#2962FF', '#2979FF', '#448AFF',
    '#82B1FF', '#BBDEFB', '#E3F2FD', '#0000FF',
    
    // Light Blues
    '#03A9F4', '#0288D1', '#0277BD', '#01579B',
    '#039BE5', '#29B6F6', '#4FC3F7', '#81D4FA',
    
    // Cyans
    '#00BCD4', '#0097A7', '#00838F', '#006064',
    '#00ACC1', '#26C6DA', '#4DD0E1', '#80DEEA',
    '#00FFFF', '#00CED1',
    
    // Teals
    '#009688', '#00897B', '#00796B', '#00695C',
    '#00897B', '#26A69A', '#4DB6AC', '#80CBC4',
    
    // Greens
    '#4CAF50', '#388E3C', '#2E7D32', '#1B5E20',
    '#43A047', '#66BB6A', '#81C784', '#A5D6A7',
    '#00FF00', '#008000', '#006400', '#228B22',
    
    // Light Greens
    '#8BC34A', '#7CB342', '#689F38', '#558B2F',
    '#9CCC65', '#AED581', '#C5E1A5', '#DCEDC8',
    
    // Limes
    '#CDDC39', '#C0CA33', '#AFB42B', '#9E9D24',
    '#D4E157', '#DCE775', '#E6EE9C', '#F0F4C3',
    
    // Yellows
    '#FFEB3B', '#FDD835', '#FBC02D', '#F9A825',
    '#FFEE58', '#FFF176', '#FFF59D', '#FFF9C4',
    '#FFFF00', '#FFD700', '#FFA500', '#FF8C00',
    
    // Ambers
    '#FFC107', '#FFB300', '#FFA000', '#FF8F00',
    '#FFCA28', '#FFD54F', '#FFE082', '#FFECB3',
    
    // Oranges
    '#FF9800', '#FB8C00', '#F57C00', '#EF6C00',
    '#FFA726', '#FFB74D', '#FFCC80', '#FFE0B2',
    
    // Deep Oranges
    '#FF5722', '#E64A19', '#D84315', '#BF360C',
    '#FF7043', '#FF8A65', '#FFAB91', '#FFCCBC',
    
    // Browns
    '#795548', '#6D4C41', '#5D4037', '#4E342E',
    '#8B4513', '#A0522D', '#D2691E', '#DAA520',
    
    // Blue Grays
    '#607D8B', '#546E7A', '#455A64', '#37474F',
    '#78909C', '#90A4AE', '#B0BEC5', '#CFD8DC'
  ];

  // The 10 specific fonts with proper labels - WITHOUT "Normal"
  const fontOptions = [
    { value: 'Poppins', label: 'Poppins' },
    { value: 'Montserrat', label: 'Montserrat' },
    { value: 'Roboto', label: 'Roboto' },
    { value: 'Lato', label: 'Lato' },
    { value: 'OpenSans', label: 'Open Sans' },
    { value: 'PlayfairDisplay', label: 'Playfair Display' },
    { value: 'Inter', label: 'Inter' },
    { value: 'NunitoSans', label: 'Nunito Sans' },
    { value: 'Raleway', label: 'Raleway' },
    { value: 'SourceSansPro', label: 'Source Sans Pro' }
  ];

  // Create font sizes array
  const fontSizes = ['10px', '12px', '14px', '16px', '18px', '20px', '24px', '32px', '48px'];

  // Register custom fonts BEFORE initializing Quill
  var Font = Quill.import('formats/font');
  Font.whitelist = fontOptions.map(font => font.value);
  Quill.register(Font, true);
  
  // Register font size
  var Size = Quill.import('attributors/style/size');
  Size.whitelist = fontSizes;
  Quill.register(Size, true);

  // Initialize Quill editor
  var quill = new Quill('#editor-container', {
    theme: 'snow',
    modules: {
      toolbar: {
        container: [
          // Font dropdown with ONLY our 10 fonts (no "Normal")
          [{
            'font': fontOptions.map(font => font.value)
          }],
          // Font size dropdown
          [{ 
            'size': fontSizes 
          }],
          [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
          ['bold', 'italic', 'underline', 'strike'],
          [{ 'color': customColors }, { 'background': customColors }],
          [{ 'script': 'sub'}, { 'script': 'super' }],
          [{ 'list': 'ordered'}, { 'list': 'bullet' }],
          [{ 'indent': '-1'}, { 'indent': '+1' }],
          [{ 'direction': 'rtl' }],
          [{ 'align': [] }],
          ['blockquote', 'code-block'],
          ['link', 'image', 'video'],
          ['clean']
        ],
        handlers: {
          'link': function(value) {
            if (value) {
              var range = quill.getSelection();
              if (range) {
                if (range.length == 0) {
                  var url = prompt('Enter URL:', 'https://');
                  if (url) {
                    var text = prompt('Enter link text:', url);
                    quill.insertText(range.index, text || url, 'link', url);
                    quill.setSelection(range.index + (text || url).length, 0);
                  }
                } else {
                  var url = prompt('Enter URL:', 'https://');
                  if (url) {
                    quill.formatText(range.index, range.length, 'link', url);
                  }
                }
              }
            } else {
              quill.format('link', false);
            }
          }
        }
      }
    },
    placeholder: 'Start writing your blog content here...'
  });
  
  // Set initial content if editing
  <?php if ($edit_blog && !empty($edit_blog['content'])): ?>
    quill.root.innerHTML = <?= json_encode(htmlspecialchars_decode($edit_blog['content'])) ?>;
  <?php endif; ?>
  
  // Handle form submission - properly get Quill content
  document.getElementById('blogForm').onsubmit = function() {
    document.getElementById('content').value = quill.root.innerHTML;
    return true;
  };
  
  // Category toggle functionality
  document.querySelectorAll('.toggle-btn').forEach(button => {
    button.addEventListener('click', function() {
      const target = this.getAttribute('data-target');
      
      // Update buttons
      document.querySelectorAll('.toggle-btn').forEach(btn => {
        btn.classList.remove('active');
      });
      this.classList.add('active');
      
      // Update sections
      document.querySelectorAll('.category-section').forEach(section => {
        section.classList.remove('active');
      });
      document.getElementById(target + '_section').classList.add('active');
      
      // Update hidden field
      document.getElementById('category_type').value = target;
      
      // Clear the other field
      if (target === 'select_category') {
        document.getElementById('custom_category').value = '';
      } else {
        document.getElementById('category_id').value = '';
      }
    });
  });
  
  // Set initial state based on existing data
  <?php if ($edit_blog): ?>
    <?php if (!empty($edit_blog['custom_category'])): ?>
      document.querySelector('[data-target="custom_category"]').click();
    <?php else: ?>
      document.querySelector('[data-target="select_category"]').click();
    <?php endif; ?>
  <?php endif; ?>
  
  // Image preview functionality
  function handleImagePreview(input, previewId) {
    const previewContainer = document.getElementById(previewId);
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        previewContainer.innerHTML = '<p class="current-image-label">New image preview:</p>' +
          '<img src="' + e.target.result + '" class="preview-image">';
      }
      reader.readAsDataURL(input.files[0]);
    } else {
      previewContainer.innerHTML = '';
    }
  }
  
  // Preview blog function
  function previewBlog() {
    const title = document.getElementById('title').value;
    const excerpt = document.getElementById('excerpt').value;
    const content = quill.root.innerHTML;
    const publishDate = document.getElementById('publish_date').value;
    const author = document.getElementById('author').value;
    const h1Heading = document.getElementById('h1_heading').value || title;
    
    // Get category
    let category = '';
    if (document.getElementById('category_type').value === 'select_category') {
      const select = document.getElementById('category_id');
      category = select.options[select.selectedIndex].text;
    } else {
      category = document.getElementById('custom_category').value;
    }
    
    let previewHTML = `
      <div style="font-family: 'Segoe UI', sans-serif; max-width: 800px; margin: 0 auto;">
        <h1 style="color: #C3ADAD; margin-bottom: 20px; border-bottom: 2px solid #C3ADAD; padding-bottom: 10px;">${h1Heading || 'Blog Title'}</h1>
        <div style="color: #6c757d; margin-bottom: 20px; font-style: italic; display: flex; justify-content: space-between; align-items: center;">
          <div>
            <span><i class="fas fa-user"></i> By: ${author || 'Dr. Lakshmi Sameeri K'}</span>
            ${category ? `<span style="margin-left: 20px;"><i class="fas fa-folder"></i> Category: ${category}</span>` : ''}
          </div>
          <span><i class="fas fa-calendar-alt"></i> Published: ${publishDate ? new Date(publishDate).toLocaleDateString('en-US', { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
          }) : 'Date not set'}</span>
        </div>
        ${excerpt ? `<div style="background: rgba(195, 173, 173, 0.1); padding: 15px; border-left: 4px solid #C3ADAD; margin-bottom: 30px; font-size: 1.1em; color: #495057;">
          <strong>Excerpt:</strong> ${excerpt}
        </div>` : ''}
        <div style="line-height: 1.6;">
          ${content || '<p style="color: #6c757d; font-style: italic;">No content yet...</p>'}
        </div>
      </div>
    `;
    
    document.getElementById('blogPreview').innerHTML = previewHTML;
    document.getElementById('previewSection').style.display = 'block';
    
    // Scroll to preview
    document.getElementById('previewSection').scrollIntoView({ behavior: 'smooth' });
  }
  
  // Clear form function
  function clearForm() {
    if (confirm('Are you sure you want to clear the form? All unsaved changes will be lost.')) {
      document.getElementById('title').value = '';
      document.getElementById('category_id').value = '';
      document.getElementById('custom_category').value = '';
      document.getElementById('meta_title').value = '';
      document.getElementById('meta_description').value = '';
      document.getElementById('h1_heading').value = '';
      document.getElementById('excerpt').value = '';
      document.getElementById('publish_date').value = new Date().toISOString().split('T')[0];
      document.getElementById('author').value = 'Dr. Lakshmi Sameeri K';
      document.getElementById('status').value = 'published';
      document.getElementById('thumbnail').value = '';
      document.getElementById('featured_image').value = '';
      document.getElementById('thumbnailPreview').innerHTML = '';
      document.getElementById('featuredImagePreview').innerHTML = '';
      quill.root.innerHTML = '<p>Start writing your blog content here...</p>';
      document.getElementById('previewSection').style.display = 'none';
      
      // Reset category toggle
      document.querySelector('[data-target="select_category"]').click();
    }
  }
  
  // Event listeners for image previews
  document.getElementById('thumbnail')?.addEventListener('change', function() {
    handleImagePreview(this, 'thumbnailPreview');
    // Hide current thumbnail preview when new image is selected
    if (document.getElementById('currentThumbnail')) {
      document.getElementById('currentThumbnail').style.display = 'none';
    }
  });
  
  document.getElementById('featured_image')?.addEventListener('change', function() {
    handleImagePreview(this, 'featuredImagePreview');
    // Hide current featured image preview when new image is selected
    if (document.getElementById('currentFeaturedImage')) {
      document.getElementById('currentFeaturedImage').style.display = 'none';
    }
  });
  
  // Auto-fill meta title from title
  document.getElementById('title')?.addEventListener('blur', function() {
    if (!document.getElementById('meta_title').value && this.value) {
      document.getElementById('meta_title').value = this.value;
    }
    // Also auto-fill H1 heading if empty
    if (!document.getElementById('h1_heading').value && this.value) {
      document.getElementById('h1_heading').value = this.value;
    }
  });
  
  // Auto-fill meta description from excerpt
  document.getElementById('excerpt')?.addEventListener('blur', function() {
    if (!document.getElementById('meta_description').value && this.value) {
      document.getElementById('meta_description').value = this.value.substring(0, 160);
    }
  });
  
  // Fix font dropdown to remove "Normal" entries and show proper labels
  document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
      // Find the font picker dropdown
      const fontPickerOptions = document.querySelector('.ql-font .ql-picker-options');
      
      if (fontPickerOptions) {
        // Clear all existing options
        fontPickerOptions.innerHTML = '';
        
        // Add only our 10 fonts - NO "Normal"
        fontOptions.forEach(font => {
          const option = document.createElement('span');
          option.className = 'ql-picker-item';
          option.setAttribute('data-value', font.value);
          option.setAttribute('data-label', font.label);
          
          // Set the display text
          option.textContent = font.label;
          
          // Apply the corresponding font family
          if (font.value === 'OpenSans') {
            option.style.fontFamily = "'Open Sans', sans-serif";
          } else if (font.value === 'PlayfairDisplay') {
            option.style.fontFamily = "'Playfair Display', serif";
          } else if (font.value === 'NunitoSans') {
            option.style.fontFamily = "'Nunito Sans', sans-serif";
          } else if (font.value === 'SourceSansPro') {
            option.style.fontFamily = "'Source Sans Pro', sans-serif";
          } else {
            option.style.fontFamily = "'" + font.label + "', sans-serif";
          }
          
          option.style.padding = '8px 12px';
          option.style.fontSize = '14px';
          option.style.lineHeight = '1.5';
          option.style.display = 'block';
          
          // Add CSS class for the font
          option.classList.add('ql-font-' + font.value);
          
          fontPickerOptions.appendChild(option);
        });
        
        // Update the font picker label
        const fontPickerLabel = document.querySelector('.ql-font .ql-picker-label');
        if (fontPickerLabel) {
          fontPickerLabel.innerHTML = 'Font';
          fontPickerLabel.style.fontFamily = "'Poppins', sans-serif";
        }
      }
    }, 500);
  });
</script>

</body>
</html>