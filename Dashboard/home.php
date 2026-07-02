<?php
// dashboard.php
require_once '../includes/config.php';

// Check authentication (uncomment when ready)
// if (!isset($_SESSION['admin_logged_in'])) {
//     header('Location: admin_login.php');
//     exit();
// }

// Define upload directory
$upload_dir = '../uploads/';

// Create uploads directory if it doesn't exist
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Handle file upload function for single files
function handleFileUpload($file_input_name, $existing_url = '') {
    global $upload_dir;
    
    // If no file was uploaded, return existing URL or empty string
    if (!isset($_FILES[$file_input_name]) || $_FILES[$file_input_name]['error'] == UPLOAD_ERR_NO_FILE) {
        return $existing_url;
    }
    
    $file = $_FILES[$file_input_name];
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return $existing_url; // Return existing URL on error
    }
    
    // Validate file size (max 5MB)
    $max_size = 5 * 1024 * 1024;
    if ($file['size'] > $max_size) {
        return $existing_url; // Return existing URL if file too large
    }
    
    // Validate file type
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $file_info = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($file_info, $file['tmp_name']);
    finfo_close($file_info);
    
    if (!in_array($mime_type, $allowed_types)) {
        return $existing_url; // Return existing URL if invalid type
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $destination = $upload_dir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // If there was an existing file, try to delete it
        if (!empty($existing_url) && file_exists('../' . $existing_url)) {
            @unlink('../' . $existing_url);
        }
        return 'uploads/' . $filename;
    }
    
    return $existing_url; // Return existing URL if move failed
}

// Handle file upload for array files (like hero_image[])
function handleArrayFileUpload($file_array, $index, $existing_url = '') {
    global $upload_dir;
    
    // Check if file exists for this index
    if (!isset($file_array['name'][$index]) || $file_array['error'][$index] == UPLOAD_ERR_NO_FILE) {
        return $existing_url;
    }
    
    // Check for upload errors
    if ($file_array['error'][$index] !== UPLOAD_ERR_OK) {
        return $existing_url;
    }
    
    // Validate file size (max 5MB)
    $max_size = 5 * 1024 * 1024;
    if ($file_array['size'][$index] > $max_size) {
        return $existing_url;
    }
    
    // Validate file type
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $file_info = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($file_info, $file_array['tmp_name'][$index]);
    finfo_close($file_info);
    
    if (!in_array($mime_type, $allowed_types)) {
        return $existing_url;
    }
    
    // Generate unique filename
    $extension = pathinfo($file_array['name'][$index], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $destination = $upload_dir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file_array['tmp_name'][$index], $destination)) {
        // If there was an existing file, try to delete it
        if (!empty($existing_url) && file_exists('../' . $existing_url)) {
            @unlink('../' . $existing_url);
        }
        return 'uploads/' . $filename;
    }
    
    return $existing_url;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success_message = '';
    
    // Handle hero slide updates
    if (isset($_POST['update_hero'])) {
        // Get existing slides to preserve images if not changed
        $existing_slides = $pdo->query("SELECT * FROM hero_content ORDER BY display_order")->fetchAll();
        
        // Delete existing slides
        $pdo->exec("DELETE FROM hero_content");
        
        // Insert new slides
        if (isset($_POST['hero_title'])) {
            $titles = $_POST['hero_title'];
            $descriptions = $_POST['hero_description'];
            $button1_texts = $_POST['hero_button1_text'];
            $button1_links = $_POST['hero_button1_link'];
            $button2_texts = $_POST['hero_button2_text'];
            $button2_links = $_POST['hero_button2_link'];
            
            $stmt = $pdo->prepare("INSERT INTO hero_content (title, description, image_url, button1_text, button1_link, button2_text, button2_link, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            for ($i = 0; $i < count($titles); $i++) {
                if (!empty($titles[$i])) {
                    // Handle image upload - preserve existing image if no new upload
                    $image_url = isset($existing_slides[$i]['image_url']) ? $existing_slides[$i]['image_url'] : '';
                    
                    // Check if a new file was uploaded for this index
                    if (isset($_FILES['hero_image']['name'][$i]) && $_FILES['hero_image']['name'][$i]) {
                        $image_url = handleArrayFileUpload($_FILES['hero_image'], $i, $image_url);
                    }
                    
                    $stmt->execute([
                        $titles[$i], 
                        $descriptions[$i], 
                        $image_url,
                        $button1_texts[$i],
                        $button1_links[$i],
                        $button2_texts[$i],
                        $button2_links[$i],
                        $i + 1
                    ]);
                }
            }
        }
        
        $success_message = "Hero section updated successfully!";
    }
    
    // Handle services updates
    if (isset($_POST['update_services'])) {
        $existing_services = $pdo->query("SELECT * FROM services ORDER BY display_order")->fetchAll();
        $pdo->exec("DELETE FROM services");
        
        if (isset($_POST['service_title'])) {
            $titles = $_POST['service_title'];
            $descriptions = $_POST['service_description'];
            $features = $_POST['service_features'];
            
            $stmt = $pdo->prepare("INSERT INTO services (title, description, image_url, features, display_order) VALUES (?, ?, ?, ?, ?)");
            
            for ($i = 0; $i < count($titles); $i++) {
                if (!empty($titles[$i])) {
                    // Handle image upload
                    $image_url = isset($existing_services[$i]['image_url']) ? $existing_services[$i]['image_url'] : '';
                    
                    if (isset($_FILES['service_image']['name'][$i]) && $_FILES['service_image']['name'][$i]) {
                        $image_url = handleArrayFileUpload($_FILES['service_image'], $i, $image_url);
                    }
                    
                    $stmt->execute([
                        $titles[$i], 
                        $descriptions[$i], 
                        $image_url,
                        $features[$i],
                        $i + 1
                    ]);
                }
            }
        }
        
        $success_message = "Services updated successfully!";
    }
    
    // Handle treatments updates
    if (isset($_POST['update_treatments'])) {
        $existing_treatments = $pdo->query("SELECT * FROM treatments ORDER BY display_order")->fetchAll();
        $pdo->exec("DELETE FROM treatments");
        
        if (isset($_POST['treatment_title'])) {
            $titles = $_POST['treatment_title'];
            $descriptions = $_POST['treatment_description'];
            $modal_contents = $_POST['treatment_modal_content'];
            
            $stmt = $pdo->prepare("INSERT INTO treatments (title, description, image_url, full_description, display_order) VALUES (?, ?, ?, ?, ?)");
            
            for ($i = 0; $i < count($titles); $i++) {
                if (!empty($titles[$i])) {
                    // Handle image upload
                    $image_url = isset($existing_treatments[$i]['image_url']) ? $existing_treatments[$i]['image_url'] : '';
                    
                    if (isset($_FILES['treatment_image']['name'][$i]) && $_FILES['treatment_image']['name'][$i]) {
                        $image_url = handleArrayFileUpload($_FILES['treatment_image'], $i, $image_url);
                    }
                    
                    $stmt->execute([
                        $titles[$i], 
                        $descriptions[$i], 
                        $image_url,
                        $modal_contents[$i],
                        $i + 1
                    ]);
                }
            }
        }
        
        $success_message = "Treatments updated successfully!";
    }
    
    // Handle testimonials updates
    if (isset($_POST['update_testimonials'])) {
        $existing_testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY display_order")->fetchAll();
        $pdo->exec("DELETE FROM testimonials");
        
        if (isset($_POST['testimonial_author'])) {
            $authors = $_POST['testimonial_author'];
            $contents = $_POST['testimonial_content'];
            
            $stmt = $pdo->prepare("INSERT INTO testimonials (author, testimonial, image_url, display_order) VALUES (?, ?, ?, ?)");
            
            for ($i = 0; $i < count($authors); $i++) {
                if (!empty($authors[$i])) {
                    // Handle image upload
                    $image_url = isset($existing_testimonials[$i]['image_url']) ? $existing_testimonials[$i]['image_url'] : '';
                    
                    if (isset($_FILES['testimonial_image']['name'][$i]) && $_FILES['testimonial_image']['name'][$i]) {
                        $image_url = handleArrayFileUpload($_FILES['testimonial_image'], $i, $image_url);
                    }
                    
                    $stmt->execute([
                        $authors[$i], 
                        $contents[$i], 
                        $image_url,
                        $i + 1
                    ]);
                }
            }
        }
        
        $success_message = "Testimonials updated successfully!";
    }
    
    // Handle health tips updates
    if (isset($_POST['update_health_tips'])) {
        $existing_health_tips = $pdo->query("SELECT * FROM health_tips ORDER BY display_order")->fetchAll();
        $pdo->exec("DELETE FROM health_tips");
        
        if (isset($_POST['tip_title'])) {
            $titles = $_POST['tip_title'];
            $descriptions = $_POST['tip_description'];
            $modal_contents = $_POST['tip_modal_content'];
            
            $stmt = $pdo->prepare("INSERT INTO health_tips (title, description, image_url, full_content, display_order) VALUES (?, ?, ?, ?, ?)");
            
            for ($i = 0; $i < count($titles); $i++) {
                if (!empty($titles[$i])) {
                    // Handle image upload
                    $image_url = isset($existing_health_tips[$i]['image_url']) ? $existing_health_tips[$i]['image_url'] : '';
                    
                    if (isset($_FILES['tip_image']['name'][$i]) && $_FILES['tip_image']['name'][$i]) {
                        $image_url = handleArrayFileUpload($_FILES['tip_image'], $i, $image_url);
                    }
                    
                    $stmt->execute([
                        $titles[$i], 
                        $descriptions[$i], 
                        $image_url,
                        $modal_contents[$i],
                        $i + 1
                    ]);
                }
            }
        }
        
        $success_message = "Health tips updated successfully!";
    }
    
    // Handle FAQ updates
    if (isset($_POST['update_faqs'])) {
        $pdo->exec("DELETE FROM faqs");
        
        if (isset($_POST['faq_question'])) {
            $questions = $_POST['faq_question'];
            $answers = $_POST['faq_answer'];
            
            $stmt = $pdo->prepare("INSERT INTO faqs (question, answer, display_order) VALUES (?, ?, ?)");
            
            for ($i = 0; $i < count($questions); $i++) {
                if (!empty($questions[$i])) {
                    $stmt->execute([
                        $questions[$i], 
                        $answers[$i],
                        $i + 1
                    ]);
                }
            }
        }
        
        $success_message = "FAQs updated successfully!";
    }
    
    // Handle gallery updates
    if (isset($_POST['update_gallery'])) {
        $existing_gallery = $pdo->query("SELECT * FROM gallery ORDER BY display_order")->fetchAll();
        $pdo->exec("DELETE FROM gallery");
        
        if (isset($_POST['gallery_title'])) {
            $titles = $_POST['gallery_title'];
            $descriptions = $_POST['gallery_description'];
            
            $stmt = $pdo->prepare("INSERT INTO gallery (title, description, image_url, display_order) VALUES (?, ?, ?, ?)");
            
            for ($i = 0; $i < count($titles); $i++) {
                if (!empty($titles[$i])) {
                    // Handle image upload
                    $image_url = isset($existing_gallery[$i]['image_url']) ? $existing_gallery[$i]['image_url'] : '';
                    
                    if (isset($_FILES['gallery_image']['name'][$i]) && $_FILES['gallery_image']['name'][$i]) {
                        $image_url = handleArrayFileUpload($_FILES['gallery_image'], $i, $image_url);
                    }
                    
                    $stmt->execute([
                        $titles[$i], 
                        $descriptions[$i], 
                        $image_url,
                        $i + 1
                    ]);
                }
            }
        }
        
        $success_message = "Gallery updated successfully!";
    }
    
    // Handle about section updates
    if (isset($_POST['update_about'])) {
        $existing_about = $pdo->query("SELECT * FROM about_content ORDER BY display_order")->fetchAll();
        $pdo->exec("DELETE FROM about_content");
        
        if (isset($_POST['about_section'])) {
            $sections = $_POST['about_section'];
            $titles = $_POST['about_title'];
            $descriptions = $_POST['about_description'];
            
            $stmt = $pdo->prepare("INSERT INTO about_content (section, title, description, image_url, display_order) VALUES (?, ?, ?, ?, ?)");
            
            for ($i = 0; $i < count($sections); $i++) {
                if (!empty($sections[$i])) {
                    // Handle image upload
                    $image_url = isset($existing_about[$i]['image_url']) ? $existing_about[$i]['image_url'] : '';
                    
                    if (isset($_FILES['about_image']['name'][$i]) && $_FILES['about_image']['name'][$i]) {
                        $image_url = handleArrayFileUpload($_FILES['about_image'], $i, $image_url);
                    }
                    
                    $stmt->execute([
                        $sections[$i], 
                        $titles[$i], 
                        $descriptions[$i],
                        $image_url,
                        $i + 1
                    ]);
                }
            }
        }
        
        $success_message = "About section updated successfully!";
    }
    
    // Handle doctor profile updates
    if (isset($_POST['update_doctor'])) {
        $existing_doctors = $pdo->query("SELECT * FROM doctor_profiles ORDER BY display_order")->fetchAll();
        $pdo->exec("DELETE FROM doctor_profiles");
        
        if (isset($_POST['doctor_name'])) {
            $names = $_POST['doctor_name'];
            $specialties = $_POST['doctor_specialty'];
            $qualifications = $_POST['doctor_qualifications'];
            $experiences = $_POST['doctor_experience'];
            
            $stmt = $pdo->prepare("INSERT INTO doctor_profiles (name, specialty, qualifications, experience, image_url, display_order) VALUES (?, ?, ?, ?, ?, ?)");
            
            for ($i = 0; $i < count($names); $i++) {
                if (!empty($names[$i])) {
                    // Handle image upload
                    $image_url = isset($existing_doctors[$i]['image_url']) ? $existing_doctors[$i]['image_url'] : '';
                    
                    if (isset($_FILES['doctor_image']['name'][$i]) && $_FILES['doctor_image']['name'][$i]) {
                        $image_url = handleArrayFileUpload($_FILES['doctor_image'], $i, $image_url);
                    }
                    
                    $stmt->execute([
                        $names[$i], 
                        $specialties[$i], 
                        $qualifications[$i],
                        $experiences[$i],
                        $image_url,
                        $i + 1
                    ]);
                }
            }
        }
        
        $success_message = "Doctor profiles updated successfully!";
    }
    
    // Handle appointment section updates
    if (isset($_POST['update_appointment'])) {
        $pdo->exec("DELETE FROM appointment_content");
        
        if (isset($_POST['appointment_section'])) {
            $sections = $_POST['appointment_section'];
            $titles = $_POST['appointment_title'];
            $descriptions = $_POST['appointment_description'];
            
            $stmt = $pdo->prepare("INSERT INTO appointment_content (section, title, description, display_order) VALUES (?, ?, ?, ?)");
            
            for ($i = 0; $i < count($sections); $i++) {
                if (!empty($sections[$i])) {
                    $stmt->execute([
                        $sections[$i], 
                        $titles[$i], 
                        $descriptions[$i],
                        $i + 1
                    ]);
                }
            }
        }
        
        $success_message = "Appointment section updated successfully!";
    }
}

// Get current data
$hero_slides = $pdo->query("SELECT * FROM hero_content ORDER BY display_order")->fetchAll();
$services = $pdo->query("SELECT * FROM services ORDER BY display_order")->fetchAll();
$treatments = $pdo->query("SELECT * FROM treatments ORDER BY display_order")->fetchAll();
$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY display_order")->fetchAll();
$health_tips = $pdo->query("SELECT * FROM health_tips ORDER BY display_order")->fetchAll();
$faqs = $pdo->query("SELECT * FROM faqs ORDER BY display_order")->fetchAll();
$gallery_items = $pdo->query("SELECT * FROM gallery ORDER BY display_order")->fetchAll();
$about_sections = $pdo->query("SELECT * FROM about_content ORDER BY display_order")->fetchAll();
$doctors = $pdo->query("SELECT * FROM doctor_profiles ORDER BY display_order")->fetchAll();
$appointment_sections = $pdo->query("SELECT * FROM appointment_content ORDER BY display_order")->fetchAll();

// Get counts for dashboard
$hero_count = count($hero_slides);
$services_count = count($services);
$treatments_count = count($treatments);
$testimonials_count = count($testimonials);
$health_tips_count = count($health_tips);
$faq_count = count($faqs);
$gallery_count = count($gallery_items);
$about_count = count($about_sections);
$doctor_count = count($doctors);
$appointment_count = count($appointment_sections);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURA ENT - Complete Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2a7cc7;
            --secondary: #4a90e2;
            --accent: #ff7e5f;
            --light: #f8f9fa;
            --dark: #333;
            --light-blue: #e6f2ff;
            --light-gray: #f5f7fa;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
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
        
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .header h1 {
            color: var(--primary);
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header h1 i {
            color: var(--accent);
        }
        
        .dashboard-btn {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .dashboard-btn:hover {
            background: var(--secondary);
            transform: translateY(-2px);
        }
        
        .dashboard-btn i {
            margin-right: 8px;
        }
        
        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .card-header h3 {
            color: var(--primary);
            font-size: 1.2rem;
        }
        
        .card-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--light-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
        }
        
        .card-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }
        
        .card-desc {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Content Management */
        .content-section {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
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
            color: var(--primary);
            font-size: 1.5rem;
        }
        
        .add-btn {
            display: inline-flex;
            align-items: center;
            padding: 8px 15px;
            background: var(--success);
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .add-btn:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        
        .add-btn i {
            margin-right: 5px;
        }
        
        /* Form Styles */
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
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.2);
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .item-container {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #f8fafc;
        }
        
        .item-container h4 {
            color: var(--primary);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .btn-remove {
            background: var(--danger);
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .btn-remove:hover {
            background: #c82333;
            transform: scale(1.05);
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
        
        /* Image Preview */
        .image-preview {
            margin-top: 10px;
            max-width: 200px;
        }
        
        .image-preview img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
        }
        
        .current-image {
            margin: 10px 0;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            font-size: 0.9rem;
        }
        
        .current-image strong {
            display: block;
            margin-bottom: 5px;
        }
        
        /* File Upload */
        .file-upload {
            border: 2px dashed #cbd5e0;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-upload:hover {
            border-color: var(--primary);
            background: #edf2f7;
        }
        
        .file-upload i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .file-input {
            display: none;
        }
        
        /* Tabs for different sections */
        .tabs {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .tab-btn {
            padding: 12px 20px;
            background: transparent;
            border: none;
            border-bottom: 3px solid transparent;
            font-size: 1rem;
            font-weight: 600;
            color: #718096;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .tab-btn.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* Responsive Styles */
        @media (max-width: 768px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .tabs {
                flex-direction: column;
            }
            
            .tab-btn {
                width: 100%;
                text-align: left;
                border-bottom: none;
                border-left: 3px solid transparent;
            }
            
            .tab-btn.active {
                border-left-color: var(--primary);
                border-bottom: none;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-hospital"></i> AURA ENT Dashboard</h1>
            <a href="index.php" class="dashboard-btn" target="_blank">
                <i class="fas fa-eye"></i> View Website
            </a>
        </div>
        
        <!-- Dashboard Cards -->
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-header">
                    <h3>Hero Slides</h3>
                    <div class="card-icon">
                        <i class="fas fa-sliders-h"></i>
                    </div>
                </div>
                <div class="card-value"><?php echo $hero_count; ?></div>
                <div class="card-desc">Active slides in hero section</div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Services</h3>
                    <div class="card-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                </div>
                <div class="card-value"><?php echo $services_count; ?></div>
                <div class="card-desc">Active services</div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Treatments</h3>
                    <div class="card-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                </div>
                <div class="card-value"><?php echo $treatments_count; ?></div>
                <div class="card-desc">Active treatments</div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Testimonials</h3>
                    <div class="card-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                </div>
                <div class="card-value"><?php echo $testimonials_count; ?></div>
                <div class="card-desc">Patient testimonials</div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Health Tips</h3>
                    <div class="card-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                </div>
                <div class="card-value"><?php echo $health_tips_count; ?></div>
                <div class="card-desc">Health tips & advice</div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>FAQs</h3>
                    <div class="card-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                </div>
                <div class="card-value"><?php echo $faq_count; ?></div>
                <div class="card-desc">Frequently asked questions</div>
            </div>
        </div>
        
        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="hero">Hero Section</button>
            <button class="tab-btn" data-tab="about">About Section</button>
            <button class="tab-btn" data-tab="services">Services</button>
            <button class="tab-btn" data-tab="doctor">Doctor Profile</button>
            <button class="tab-btn" data-tab="treatments">Treatments</button>
            <button class="tab-btn" data-tab="testimonials">Testimonials</button>
            <button class="tab-btn" data-tab="tips">Health Tips</button>
            <button class="tab-btn" data-tab="gallery">Gallery</button>
            <button class="tab-btn" data-tab="faq">FAQs</button>
            <button class="tab-btn" data-tab="appointment">Appointment</button>
        </div>
        
        <!-- Hero Section Management -->
        <div class="tab-content active" id="hero-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>Hero Section Management</h2>
                </div>
                
                <?php if (isset($success_message) && isset($_POST['update_hero'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="heroForm" enctype="multipart/form-data">
                    <div id="heroItemsContainer">
                        <?php foreach ($hero_slides as $index => $slide): ?>
                        <div class="item-container">
                            <h4>Slide <?php echo $index + 1; ?></h4>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="hero_title[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($slide['title']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="hero_description[]" class="form-control" rows="3"><?php echo htmlspecialchars($slide['description']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <?php if (!empty($slide['image_url'])): ?>
                                <div class="current-image">
                                    <strong>Current Image:</strong>
                                    <span><?php echo htmlspecialchars($slide['image_url']); ?></span>
                                    <div class="image-preview">
                                        <img src="../<?php echo htmlspecialchars($slide['image_url']); ?>" alt="Current Image">
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="file-upload" onclick="document.getElementById('hero_image_<?php echo $index; ?>').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Click to upload new image or drag and drop</p>
                                    <p>PNG, JPG, GIF up to 5MB</p>
                                    <input type="file" name="hero_image[]" id="hero_image_<?php echo $index; ?>" 
                                           class="file-input" accept="image/*" onchange="previewImage(this, 'hero_preview_<?php echo $index; ?>')">
                                </div>
                                <div class="image-preview" id="hero_preview_<?php echo $index; ?>"></div>
                            </div>
                            <div class="form-group">
                                <label>Button 1 Text</label>
                                <input type="text" name="hero_button1_text[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($slide['button1_text']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Button 1 Link</label>
                                <input type="text" name="hero_button1_link[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($slide['button1_link']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Button 2 Text</label>
                                <input type="text" name="hero_button2_text[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($slide['button2_text']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Button 2 Link</label>
                                <input type="text" name="hero_button2_link[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($slide['button2_link']); ?>">
                            </div>
                            <button type="button" class="btn-remove" onclick="removeItem(this)">
                                <i class="fas fa-times"></i> Remove Slide
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="add-btn" onclick="addHeroSlide()">
                        <i class="fas fa-plus"></i> Add New Slide
                    </button>
                    
                    <button type="submit" name="update_hero" class="btn-submit">
                        <i class="fas fa-save"></i> Save Hero Section
                    </button>
                </form>
            </div>
        </div>
        
        <!-- About Section Management -->
        <div class="tab-content" id="about-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>About Section Management</h2>
                </div>
                
                <?php if (isset($success_message) && isset($_POST['update_about'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="aboutForm" enctype="multipart/form-data">
                    <div id="aboutItemsContainer">
                        <?php foreach ($about_sections as $index => $section): ?>
                        <div class="item-container">
                            <h4>Section <?php echo $index + 1; ?></h4>
                            <div class="form-group">
                                <label>Section Name</label>
                                <input type="text" name="about_section[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($section['section']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="about_title[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($section['title']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="about_description[]" class="form-control" rows="3"><?php echo htmlspecialchars($section['description']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <?php if (!empty($section['image_url'])): ?>
                                <div class="current-image">
                                    <strong>Current Image:</strong>
                                    <span><?php echo htmlspecialchars($section['image_url']); ?></span>
                                    <div class="image-preview">
                                        <img src="../<?php echo htmlspecialchars($section['image_url']); ?>" alt="Current Image">
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="file-upload" onclick="document.getElementById('about_image_<?php echo $index; ?>').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Click to upload new image or drag and drop</p>
                                    <p>PNG, JPG, GIF up to 5MB</p>
                                    <input type="file" name="about_image[]" id="about_image_<?php echo $index; ?>" 
                                           class="file-input" accept="image/*" onchange="previewImage(this, 'about_preview_<?php echo $index; ?>')">
                                </div>
                                <div class="image-preview" id="about_preview_<?php echo $index; ?>"></div>
                            </div>
                            <button type="button" class="btn-remove" onclick="removeItem(this)">
                                <i class="fas fa-times"></i> Remove Section
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="add-btn" onclick="addAboutSection()">
                        <i class="fas fa-plus"></i> Add New Section
                    </button>
                    
                    <button type="submit" name="update_about" class="btn-submit">
                        <i class="fas fa-save"></i> Save About Section
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Services Management -->
        <div class="tab-content" id="services-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>Services Management</h2>
                </div>
                
                <?php if (isset($success_message) && isset($_POST['update_services'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="servicesForm" enctype="multipart/form-data">
                    <div id="servicesItemsContainer">
                        <?php foreach ($services as $index => $service): ?>
                        <div class="item-container">
                            <h4>Service <?php echo $index + 1; ?></h4>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="service_title[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($service['title']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="service_description[]" class="form-control" rows="3"><?php echo htmlspecialchars($service['description']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <?php if (!empty($service['image_url'])): ?>
                                <div class="current-image">
                                    <strong>Current Image:</strong>
                                    <span><?php echo htmlspecialchars($service['image_url']); ?></span>
                                    <div class="image-preview">
                                        <img src="../<?php echo htmlspecialchars($service['image_url']); ?>" alt="Current Image">
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="file-upload" onclick="document.getElementById('service_image_<?php echo $index; ?>').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Click to upload new image or drag and drop</p>
                                    <p>PNG, JPG, GIF up to 5MB</p>
                                    <input type="file" name="service_image[]" id="service_image_<?php echo $index; ?>" 
                                           class="file-input" accept="image/*" onchange="previewImage(this, 'service_preview_<?php echo $index; ?>')">
                                </div>
                                <div class="image-preview" id="service_preview_<?php echo $index; ?>"></div>
                            </div>
                            <div class="form-group">
                                <label>Features (comma separated)</label>
                                <textarea name="service_features[]" class="form-control" rows="3"><?php echo htmlspecialchars($service['features']); ?></textarea>
                            </div>
                            <button type="button" class="btn-remove" onclick="removeItem(this)">
                                <i class="fas fa-times"></i> Remove Service
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="add-btn" onclick="addService()">
                        <i class="fas fa-plus"></i> Add New Service
                    </button>
                    
                    <button type="submit" name="update_services" class="btn-submit">
                        <i class="fas fa-save"></i> Save Services
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Doctor Profile Management -->
        <div class="tab-content" id="doctor-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>Doctor Profile Management</h2>
                </div>
                
                <?php if (isset($success_message) && isset($_POST['update_doctor'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="doctorForm" enctype="multipart/form-data">
                    <div id="doctorItemsContainer">
                        <?php foreach ($doctors as $index => $doctor): ?>
                        <div class="item-container">
                            <h4>Doctor Profile <?php echo $index + 1; ?></h4>
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="doctor_name[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($doctor['name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Specialty</label>
                                <input type="text" name="doctor_specialty[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($doctor['specialty']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Qualifications</label>
                                <input type="text" name="doctor_qualifications[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($doctor['qualifications']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Experience</label>
                                <input type="text" name="doctor_experience[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($doctor['experience']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <?php if (!empty($doctor['image_url'])): ?>
                                <div class="current-image">
                                    <strong>Current Image:</strong>
                                    <span><?php echo htmlspecialchars($doctor['image_url']); ?></span>
                                    <div class="image-preview">
                                        <img src="../<?php echo htmlspecialchars($doctor['image_url']); ?>" alt="Current Image">
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="file-upload" onclick="document.getElementById('doctor_image_<?php echo $index; ?>').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Click to upload new image or drag and drop</p>
                                    <p>PNG, JPG, GIF up to 5MB</p>
                                    <input type="file" name="doctor_image[]" id="doctor_image_<?php echo $index; ?>" 
                                           class="file-input" accept="image/*" onchange="previewImage(this, 'doctor_preview_<?php echo $index; ?>')">
                                </div>
                                <div class="image-preview" id="doctor_preview_<?php echo $index; ?>"></div>
                            </div>
                            <button type="button" class="btn-remove" onclick="removeItem(this)">
                                <i class="fas fa-times"></i> Remove Profile
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="add-btn" onclick="addDoctorProfile()">
                        <i class="fas fa-plus"></i> Add New Profile
                    </button>
                    
                    <button type="submit" name="update_doctor" class="btn-submit">
                        <i class="fas fa-save"></i> Save Doctor Profiles
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Treatments Management -->
        <div class="tab-content" id="treatments-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>Treatments Management</h2>
                </div>
                
                <?php if (isset($success_message) && isset($_POST['update_treatments'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="treatmentsForm" enctype="multipart/form-data">
                    <div id="treatmentsItemsContainer">
                        <?php foreach ($treatments as $index => $treatment): ?>
                        <div class="item-container">
                            <h4>Treatment <?php echo $index + 1; ?></h4>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="treatment_title[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($treatment['title']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="treatment_description[]" class="form-control" rows="3"><?php echo htmlspecialchars($treatment['description']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <?php if (!empty($treatment['image_url'])): ?>
                                <div class="current-image">
                                    <strong>Current Image:</strong>
                                    <span><?php echo htmlspecialchars($treatment['image_url']); ?></span>
                                    <div class="image-preview">
                                        <img src="../<?php echo htmlspecialchars($treatment['image_url']); ?>" alt="Current Image">
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="file-upload" onclick="document.getElementById('treatment_image_<?php echo $index; ?>').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Click to upload new image or drag and drop</p>
                                    <p>PNG, JPG, GIF up to 5MB</p>
                                    <input type="file" name="treatment_image[]" id="treatment_image_<?php echo $index; ?>" 
                                           class="file-input" accept="image/*" onchange="previewImage(this, 'treatment_preview_<?php echo $index; ?>')">
                                </div>
                                <div class="image-preview" id="treatment_preview_<?php echo $index; ?>"></div>
                            </div>
                            <div class="form-group">
                                <label>Full Description (HTML allowed)</label>
                                <textarea name="treatment_modal_content[]" class="form-control" rows="5"><?php echo htmlspecialchars($treatment['full_description']); ?></textarea>
                            </div>
                            <button type="button" class="btn-remove" onclick="removeItem(this)">
                                <i class="fas fa-times"></i> Remove Treatment
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="add-btn" onclick="addTreatment()">
                        <i class="fas fa-plus"></i> Add New Treatment
                    </button>
                    
                    <button type="submit" name="update_treatments" class="btn-submit">
                        <i class="fas fa-save"></i> Save Treatments
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Testimonials Management -->
        <div class="tab-content" id="testimonials-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>Testimonials Management</h2>
                </div>
                
                <?php if (isset($success_message) && isset($_POST['update_testimonials'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="testimonialsForm" enctype="multipart/form-data">
                    <div id="testimonialsItemsContainer">
                        <?php foreach ($testimonials as $index => $testimonial): ?>
                        <div class="item-container">
                            <h4>Testimonial <?php echo $index + 1; ?></h4>
                            <div class="form-group">
                                <label>Author Name</label>
                                <input type="text" name="testimonial_author[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($testimonial['author']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Content</label>
                                <textarea name="testimonial_content[]" class="form-control" rows="3" required><?php echo htmlspecialchars($testimonial['testimonial']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Image (optional)</label>
                                <?php if (!empty($testimonial['image_url'])): ?>
                                <div class="current-image">
                                    <strong>Current Image:</strong>
                                    <span><?php echo htmlspecialchars($testimonial['image_url']); ?></span>
                                    <div class="image-preview">
                                        <img src="../<?php echo htmlspecialchars($testimonial['image_url']); ?>" alt="Current Image">
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="file-upload" onclick="document.getElementById('testimonial_image_<?php echo $index; ?>').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Click to upload new image or drag and drop</p>
                                    <p>PNG, JPG, GIF up to 5MB</p>
                                    <input type="file" name="testimonial_image[]" id="testimonial_image_<?php echo $index; ?>" 
                                           class="file-input" accept="image/*" onchange="previewImage(this, 'testimonial_preview_<?php echo $index; ?>')">
                                </div>
                                <div class="image-preview" id="testimonial_preview_<?php echo $index; ?>"></div>
                            </div>
                            <button type="button" class="btn-remove" onclick="removeItem(this)">
                                <i class="fas fa-times"></i> Remove Testimonial
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="add-btn" onclick="addTestimonial()">
                        <i class="fas fa-plus"></i> Add New Testimonial
                    </button>
                    
                    <button type="submit" name="update_testimonials" class="btn-submit">
                        <i class="fas fa-save"></i> Save Testimonials
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Health Tips Management -->
        <div class="tab-content" id="tips-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>Health Tips Management</h2>
                </div>
                
                <?php if (isset($success_message) && isset($_POST['update_health_tips'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="tipsForm" enctype="multipart/form-data">
                    <div id="tipsItemsContainer">
                        <?php foreach ($health_tips as $index => $tip): ?>
                        <div class="item-container">
                            <h4>Health Tip <?php echo $index + 1; ?></h4>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="tip_title[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($tip['title']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="tip_description[]" class="form-control" rows="3"><?php echo htmlspecialchars($tip['description']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <?php if (!empty($tip['image_url'])): ?>
                                <div class="current-image">
                                    <strong>Current Image:</strong>
                                    <span><?php echo htmlspecialchars($tip['image_url']); ?></span>
                                    <div class="image-preview">
                                        <img src="../<?php echo htmlspecialchars($tip['image_url']); ?>" alt="Current Image">
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="file-upload" onclick="document.getElementById('tip_image_<?php echo $index; ?>').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Click to upload new image or drag and drop</p>
                                    <p>PNG, JPG, GIF up to 5MB</p>
                                    <input type="file" name="tip_image[]" id="tip_image_<?php echo $index; ?>" 
                                           class="file-input" accept="image/*" onchange="previewImage(this, 'tip_preview_<?php echo $index; ?>')">
                                </div>
                                <div class="image-preview" id="tip_preview_<?php echo $index; ?>"></div>
                            </div>
                            <div class="form-group">
                                <label>Full Content (HTML allowed)</label>
                                <textarea name="tip_modal_content[]" class="form-control" rows="5"><?php echo htmlspecialchars($tip['full_content']); ?></textarea>
                            </div>
                            <button type="button" class="btn-remove" onclick="removeItem(this)">
                                <i class="fas fa-times"></i> Remove Tip
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="add-btn" onclick="addHealthTip()">
                        <i class="fas fa-plus"></i> Add New Health Tip
                    </button>
                    
                    <button type="submit" name="update_health_tips" class="btn-submit">
                        <i class="fas fa-save"></i> Save Health Tips
                    </button>
                </form>
            </div>
        </div>
        
        <!-- FAQ Management -->
        <div class="tab-content" id="faq-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>FAQ Management</h2>
                </div>
                
                <?php if (isset($success_message) && isset($_POST['update_faqs'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="faqForm" enctype="multipart/form-data">
                    <div id="faqItemsContainer">
                        <?php foreach ($faqs as $index => $faq): ?>
                        <div class="item-container">
                            <h4>FAQ <?php echo $index + 1; ?></h4>
                            <div class="form-group">
                                <label>Question</label>
                                <textarea name="faq_question[]" class="form-control" rows="2" required><?php echo htmlspecialchars($faq['question']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Answer</label>
                                <textarea name="faq_answer[]" class="form-control" rows="4" required><?php echo htmlspecialchars($faq['answer']); ?></textarea>
                            </div>
                            <button type="button" class="btn-remove" onclick="removeItem(this)">
                                <i class="fas fa-times"></i> Remove FAQ
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="add-btn" onclick="addFAQ()">
                        <i class="fas fa-plus"></i> Add New FAQ
                    </button>
                    
                    <button type="submit" name="update_faqs" class="btn-submit">
                        <i class="fas fa-save"></i> Save FAQs
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Gallery Management -->
        <div class="tab-content" id="gallery-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>Gallery Management</h2>
                </div>
                
                <?php if (isset($success_message) && isset($_POST['update_gallery'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="galleryForm" enctype="multipart/form-data">
                    <div id="galleryItemsContainer">
                        <?php foreach ($gallery_items as $index => $item): ?>
                        <div class="item-container">
                            <h4>Gallery Item <?php echo $index + 1; ?></h4>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="gallery_title[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($item['title']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="gallery_description[]" class="form-control" rows="2"><?php echo htmlspecialchars($item['description']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <?php if (!empty($item['image_url'])): ?>
                                <div class="current-image">
                                    <strong>Current Image:</strong>
                                    <span><?php echo htmlspecialchars($item['image_url']); ?></span>
                                    <div class="image-preview">
                                        <img src="../<?php echo htmlspecialchars($item['image_url']); ?>" alt="Current Image">
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="file-upload" onclick="document.getElementById('gallery_image_<?php echo $index; ?>').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Click to upload new image or drag and drop</p>
                                    <p>PNG, JPG, GIF up to 5MB</p>
                                    <input type="file" name="gallery_image[]" id="gallery_image_<?php echo $index; ?>" 
                                           class="file-input" accept="image/*" onchange="previewImage(this, 'gallery_preview_<?php echo $index; ?>')">
                                </div>
                                <div class="image-preview" id="gallery_preview_<?php echo $index; ?>"></div>
                            </div>
                            <button type="button" class="btn-remove" onclick="removeItem(this)">
                                <i class="fas fa-times"></i> Remove Item
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="add-btn" onclick="addGalleryItem()">
                        <i class="fas fa-plus"></i> Add New Gallery Item
                    </button>
                    
                    <button type="submit" name="update_gallery" class="btn-submit">
                        <i class="fas fa-save"></i> Save Gallery
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Appointment Management -->
        <div class="tab-content" id="appointment-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>Appointment Section Management</h2>
                </div>
                
                <?php if (isset($success_message) && isset($_POST['update_appointment'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="appointmentForm" enctype="multipart/form-data">
                    <div id="appointmentItemsContainer">
                        <?php foreach ($appointment_sections as $index => $section): ?>
                        <div class="item-container">
                            <h4>Section <?php echo $index + 1; ?></h4>
                            <div class="form-group">
                                <label>Section Name</label>
                                <input type="text" name="appointment_section[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($section['section']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="appointment_title[]" class="form-control" 
                                       value="<?php echo htmlspecialchars($section['title']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="appointment_description[]" class="form-control" rows="3"><?php echo htmlspecialchars($section['description']); ?></textarea>
                            </div>
                            <button type="button" class="btn-remove" onclick="removeItem(this)">
                                <i class="fas fa-times"></i> Remove Section
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="add-btn" onclick="addAppointmentSection()">
                        <i class="fas fa-plus"></i> Add New Section
                    </button>
                    
                    <button type="submit" name="update_appointment" class="btn-submit">
                        <i class="fas fa-save"></i> Save Appointment Section
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const tabId = button.getAttribute('data-tab');
                    
                    // Update active tab button
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');
                    
                    // Update active tab content
                    tabContents.forEach(content => content.classList.remove('active'));
                    document.getElementById(`${tabId}-content`).classList.add('active');
                });
            });
        });
        
        // Remove item
        function removeItem(button) {
            const item = button.parentElement;
            item.parentElement.removeChild(item);
        }
        
        // Image preview function
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            preview.innerHTML = '';
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.maxWidth = '200px';
                    img.style.height = 'auto';
                    preview.appendChild(img);
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Add Hero Slide
        function addHeroSlide() {
            const container = document.getElementById('heroItemsContainer');
            const newIndex = container.children.length;
            
            const newItem = document.createElement('div');
            newItem.className = 'item-container';
            newItem.innerHTML = `
                <h4>Slide ${newIndex + 1}</h4>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="hero_title[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="hero_description[]" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <div class="file-upload" onclick="document.getElementById('hero_image_new_${newIndex}').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click to upload image or drag and drop</p>
                        <p>PNG, JPG, GIF up to 5MB</p>
                        <input type="file" name="hero_image[]" id="hero_image_new_${newIndex}" 
                               class="file-input" accept="image/*" onchange="previewImage(this, 'hero_preview_new_${newIndex}')">
                    </div>
                    <div class="image-preview" id="hero_preview_new_${newIndex}"></div>
                </div>
                <div class="form-group">
                    <label>Button 1 Text</label>
                    <input type="text" name="hero_button1_text[]" class="form-control">
                </div>
                <div class="form-group">
                    <label>Button 1 Link</label>
                    <input type="text" name="hero_button1_link[]" class="form-control">
                </div>
                <div class="form-group">
                    <label>Button 2 Text</label>
                    <input type="text" name="hero_button2_text[]" class="form-control">
                </div>
                <div class="form-group">
                    <label>Button 2 Link</label>
                    <input type="text" name="hero_button2_link[]" class="form-control">
                </div>
                <button type="button" class="btn-remove" onclick="removeItem(this)">
                    <i class="fas fa-times"></i> Remove Slide
                </button>
            `;
            container.appendChild(newItem);
        }
        
        // Add About Section
        function addAboutSection() {
            const container = document.getElementById('aboutItemsContainer');
            const newIndex = container.children.length;
            
            const newItem = document.createElement('div');
            newItem.className = 'item-container';
            newItem.innerHTML = `
                <h4>Section ${newIndex + 1}</h4>
                <div class="form-group">
                    <label>Section Name</label>
                    <input type="text" name="about_section[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="about_title[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="about_description[]" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <div class="file-upload" onclick="document.getElementById('about_image_new_${newIndex}').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click to upload image or drag and drop</p>
                        <p>PNG, JPG, GIF up to 5MB</p>
                        <input type="file" name="about_image[]" id="about_image_new_${newIndex}" 
                               class="file-input" accept="image/*" onchange="previewImage(this, 'about_preview_new_${newIndex}')">
                    </div>
                    <div class="image-preview" id="about_preview_new_${newIndex}"></div>
                </div>
                <button type="button" class="btn-remove" onclick="removeItem(this)">
                    <i class="fas fa-times"></i> Remove Section
                </button>
            `;
            container.appendChild(newItem);
        }
        
        // Add Service
        function addService() {
            const container = document.getElementById('servicesItemsContainer');
            const newIndex = container.children.length;
            
            const newItem = document.createElement('div');
            newItem.className = 'item-container';
            newItem.innerHTML = `
                <h4>Service ${newIndex + 1}</h4>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="service_title[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="service_description[]" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <div class="file-upload" onclick="document.getElementById('service_image_new_${newIndex}').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click to upload image or drag and drop</p>
                        <p>PNG, JPG, GIF up to 5MB</p>
                        <input type="file" name="service_image[]" id="service_image_new_${newIndex}" 
                               class="file-input" accept="image/*" onchange="previewImage(this, 'service_preview_new_${newIndex}')">
                    </div>
                    <div class="image-preview" id="service_preview_new_${newIndex}"></div>
                </div>
                <div class="form-group">
                    <label>Features (comma separated)</label>
                    <textarea name="service_features[]" class="form-control" rows="3"></textarea>
                </div>
                <button type="button" class="btn-remove" onclick="removeItem(this)">
                    <i class="fas fa-times"></i> Remove Service
                </button>
            `;
            container.appendChild(newItem);
        }
        
        // Add Doctor Profile
        function addDoctorProfile() {
            const container = document.getElementById('doctorItemsContainer');
            const newIndex = container.children.length;
            
            const newItem = document.createElement('div');
            newItem.className = 'item-container';
            newItem.innerHTML = `
                <h4>Doctor Profile ${newIndex + 1}</h4>
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="doctor_name[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Specialty</label>
                    <input type="text" name="doctor_specialty[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Qualifications</label>
                    <input type="text" name="doctor_qualifications[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Experience</label>
                    <input type="text" name="doctor_experience[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <div class="file-upload" onclick="document.getElementById('doctor_image_new_${newIndex}').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click to upload image or drag and drop</p>
                        <p>PNG, JPG, GIF up to 5MB</p>
                        <input type="file" name="doctor_image[]" id="doctor_image_new_${newIndex}" 
                               class="file-input" accept="image/*" onchange="previewImage(this, 'doctor_preview_new_${newIndex}')">
                    </div>
                    <div class="image-preview" id="doctor_preview_new_${newIndex}"></div>
                </div>
                <button type="button" class="btn-remove" onclick="removeItem(this)">
                    <i class="fas fa-times"></i> Remove Profile
                </button>
            `;
            container.appendChild(newItem);
        }
        
        // Add Treatment
        function addTreatment() {
            const container = document.getElementById('treatmentsItemsContainer');
            const newIndex = container.children.length;
            
            const newItem = document.createElement('div');
            newItem.className = 'item-container';
            newItem.innerHTML = `
                <h4>Treatment ${newIndex + 1}</h4>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="treatment_title[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="treatment_description[]" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <div class="file-upload" onclick="document.getElementById('treatment_image_new_${newIndex}').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click to upload image or drag and drop</p>
                        <p>PNG, JPG, GIF up to 5MB</p>
                        <input type="file" name="treatment_image[]" id="treatment_image_new_${newIndex}" 
                               class="file-input" accept="image/*" onchange="previewImage(this, 'treatment_preview_new_${newIndex}')">
                    </div>
                    <div class="image-preview" id="treatment_preview_new_${newIndex}"></div>
                </div>
                <div class="form-group">
                    <label>Full Description (HTML allowed)</label>
                    <textarea name="treatment_modal_content[]" class="form-control" rows="5"></textarea>
                </div>
                <button type="button" class="btn-remove" onclick="removeItem(this)">
                    <i class="fas fa-times"></i> Remove Treatment
                </button>
            `;
            container.appendChild(newItem);
        }
        
        // Add Testimonial
        function addTestimonial() {
            const container = document.getElementById('testimonialsItemsContainer');
            const newIndex = container.children.length;
            
            const newItem = document.createElement('div');
            newItem.className = 'item-container';
            newItem.innerHTML = `
                <h4>Testimonial ${newIndex + 1}</h4>
                <div class="form-group">
                    <label>Author Name</label>
                    <input type="text" name="testimonial_author[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Content</label>
                    <textarea name="testimonial_content[]" class="form-control" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Image (optional)</label>
                    <div class="file-upload" onclick="document.getElementById('testimonial_image_new_${newIndex}').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click to upload image or drag and drop</p>
                        <p>PNG, JPG, GIF up to 5MB</p>
                        <input type="file" name="testimonial_image[]" id="testimonial_image_new_${newIndex}" 
                               class="file-input" accept="image/*" onchange="previewImage(this, 'testimonial_preview_new_${newIndex}')">
                    </div>
                    <div class="image-preview" id="testimonial_preview_new_${newIndex}"></div>
                </div>
                <button type="button" class="btn-remove" onclick="removeItem(this)">
                    <i class="fas fa-times"></i> Remove Testimonial
                </button>
            `;
            container.appendChild(newItem);
        }
        
        // Add Health Tip
        function addHealthTip() {
            const container = document.getElementById('tipsItemsContainer');
            const newIndex = container.children.length;
            
            const newItem = document.createElement('div');
            newItem.className = 'item-container';
            newItem.innerHTML = `
                <h4>Health Tip ${newIndex + 1}</h4>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="tip_title[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="tip_description[]" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <div class="file-upload" onclick="document.getElementById('tip_image_new_${newIndex}').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click to upload image or drag and drop</p>
                        <p>PNG, JPG, GIF up to 5MB</p>
                        <input type="file" name="tip_image[]" id="tip_image_new_${newIndex}" 
                               class="file-input" accept="image/*" onchange="previewImage(this, 'tip_preview_new_${newIndex}')">
                    </div>
                    <div class="image-preview" id="tip_preview_new_${newIndex}"></div>
                </div>
                <div class="form-group">
                    <label>Full Content (HTML allowed)</label>
                    <textarea name="tip_modal_content[]" class="form-control" rows="5"></textarea>
                </div>
                <button type="button" class="btn-remove" onclick="removeItem(this)">
                    <i class="fas fa-times"></i> Remove Tip
                </button>
            `;
            container.appendChild(newItem);
        }
        
        // Add FAQ
        function addFAQ() {
            const container = document.getElementById('faqItemsContainer');
            const newIndex = container.children.length;
            
            const newItem = document.createElement('div');
            newItem.className = 'item-container';
            newItem.innerHTML = `
                <h4>FAQ ${newIndex + 1}</h4>
                <div class="form-group">
                    <label>Question</label>
                    <textarea name="faq_question[]" class="form-control" rows="2" required></textarea>
                </div>
                <div class="form-group">
                    <label>Answer</label>
                    <textarea name="faq_answer[]" class="form-control" rows="4" required></textarea>
                </div>
                <button type="button" class="btn-remove" onclick="removeItem(this)">
                    <i class="fas fa-times"></i> Remove FAQ
                </button>
            `;
            container.appendChild(newItem);
        }
        
        // Add Gallery Item
        function addGalleryItem() {
            const container = document.getElementById('galleryItemsContainer');
            const newIndex = container.children.length;
            
            const newItem = document.createElement('div');
            newItem.className = 'item-container';
            newItem.innerHTML = `
                <h4>Gallery Item ${newIndex + 1}</h4>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="gallery_title[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="gallery_description[]" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <div class="file-upload" onclick="document.getElementById('gallery_image_new_${newIndex}').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click to upload image or drag and drop</p>
                        <p>PNG, JPG, GIF up to 5MB</p>
                        <input type="file" name="gallery_image[]" id="gallery_image_new_${newIndex}" 
                               class="file-input" accept="image/*" onchange="previewImage(this, 'gallery_preview_new_${newIndex}')">
                    </div>
                    <div class="image-preview" id="gallery_preview_new_${newIndex}"></div>
                </div>
                <button type="button" class="btn-remove" onclick="removeItem(this)">
                    <i class="fas fa-times"></i> Remove Item
                </button>
            `;
            container.appendChild(newItem);
        }
        
        // Add Appointment Section
        function addAppointmentSection() {
            const container = document.getElementById('appointmentItemsContainer');
            const newIndex = container.children.length;
            
            const newItem = document.createElement('div');
            newItem.className = 'item-container';
            newItem.innerHTML = `
                <h4>Section ${newIndex + 1}</h4>
                <div class="form-group">
                    <label>Section Name</label>
                    <input type="text" name="appointment_section[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="appointment_title[]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="appointment_description[]" class="form-control" rows="3"></textarea>
                </div>
                <button type="button" class="btn-remove" onclick="removeItem(this)">
                    <i class="fas fa-times"></i> Remove Section
                </button>
            `;
            container.appendChild(newItem);
        }
    </script>
</body>
</html>