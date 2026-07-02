<?php
// index/Dashboard/publication.php
require_once '../includes/config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_publications'])) {
        // Clear existing data
        $pdo->exec("DELETE FROM publications");
        
        // Process achievements
        if (isset($_POST['achievement_icon']) && isset($_POST['achievement_title']) && isset($_POST['achievement_description'])) {
            $achievement_icons = $_POST['achievement_icon'];
            $achievement_titles = $_POST['achievement_title'];
            $achievement_descriptions = $_POST['achievement_description'];
            
            $stmt = $pdo->prepare("INSERT INTO publications (category_id, title, details, icon_class, display_order) VALUES (1, ?, ?, ?, ?)");
            for ($i = 0; $i < count($achievement_titles); $i++) {
                if (!empty($achievement_titles[$i])) {
                    $stmt->execute([$achievement_titles[$i], $achievement_descriptions[$i], $achievement_icons[$i], $i + 1]);
                }
            }
        }
        
        // Process publications
        if (isset($_POST['publication_title']) && isset($_POST['publication_details'])) {
            $publication_titles = $_POST['publication_title'];
            $publication_details = $_POST['publication_details'];
            
            $stmt = $pdo->prepare("INSERT INTO publications (category_id, title, details, icon_class, display_order) VALUES (2, ?, ?, 'fas fa-file-alt', ?)");
            for ($i = 0; $i < count($publication_titles); $i++) {
                if (!empty($publication_titles[$i])) {
                    $stmt->execute([$publication_titles[$i], $publication_details[$i], $i + 1]);
                }
            }
        }
        
        // Process paper presentations
        if (isset($_POST['paper_title']) && isset($_POST['paper_details'])) {
            $paper_titles = $_POST['paper_title'];
            $paper_details = $_POST['paper_details'];
            
            $stmt = $pdo->prepare("INSERT INTO publications (category_id, title, details, icon_class, display_order) VALUES (3, ?, ?, 'fas fa-microphone', ?)");
            for ($i = 0; $i < count($paper_titles); $i++) {
                if (!empty($paper_titles[$i])) {
                    $stmt->execute([$paper_titles[$i], $paper_details[$i], $i + 1]);
                }
            }
        }
        
        // Process poster presentations
        if (isset($_POST['poster_title']) && isset($_POST['poster_details'])) {
            $poster_titles = $_POST['poster_title'];
            $poster_details = $_POST['poster_details'];
            
            $stmt = $pdo->prepare("INSERT INTO publications (category_id, title, details, icon_class, display_order) VALUES (4, ?, ?, 'fas fa-image', ?)");
            for ($i = 0; $i < count($poster_titles); $i++) {
                if (!empty($poster_titles[$i])) {
                    $stmt->execute([$poster_titles[$i], $poster_details[$i], $i + 1]);
                }
            }
        }
        
        // Process other achievements
        if (isset($_POST['other_icon']) && isset($_POST['other_title']) && isset($_POST['other_description'])) {
            $other_icons = $_POST['other_icon'];
            $other_titles = $_POST['other_title'];
            $other_descriptions = $_POST['other_description'];
            
            $stmt = $pdo->prepare("INSERT INTO publications (category_id, title, details, icon_class, display_order) VALUES (5, ?, ?, ?, ?)");
            for ($i = 0; $i < count($other_titles); $i++) {
                if (!empty($other_titles[$i])) {
                    $stmt->execute([$other_titles[$i], $other_descriptions[$i], $other_icons[$i], $i + 1]);
                }
            }
        }
        
        // Process courses
        if (isset($_POST['course_title']) && isset($_POST['course_details'])) {
            $course_titles = $_POST['course_title'];
            $course_details = $_POST['course_details'];
            
            $stmt = $pdo->prepare("INSERT INTO publications (category_id, title, details, icon_class, display_order) VALUES (6, ?, ?, 'fas fa-graduation-cap', ?)");
            for ($i = 0; $i < count($course_titles); $i++) {
                if (!empty($course_titles[$i])) {
                    $stmt->execute([$course_titles[$i], $course_details[$i], $i + 1]);
                }
            }
        }
        
        $success_message = "Publications updated successfully!";
    }
    
    if (isset($_POST['reset_publications'])) {
        // Reset to default values
        $pdo->exec("DELETE FROM publications");
        
        // Insert default data
        $default_publications = [
            // Achievements
            [1, 'All India 9th Rank, NBE CET', '2011', 'fas fa-trophy', 1],
            
            // Publications
            [2, 'A Retrospective Study of the Round Radio-opaque Foreign Bodies of the Esophagus', 'Bengal Journal of Otolaryngology and Head and Neck Surgery Vol 29. No.2, August 2021', 'fas fa-file-alt', 1],
            [2, 'A Prospective Study of Clinicopathological Evaluation of the Patients with Hoarseness of Voice', 'International Journal of Health and Clinical Research, 2021 issue', 'fas fa-file-alt', 2],
            [2, 'Study of Airway Foreign Bodies in a Tertiary Hospital', 'International Journal of Scientific Research, February 2018 issue', 'fas fa-file-alt', 3],
            [2, 'Radiological study of OMC Abnormalities and its Role in Producing Sinus Disease', 'International Journal of Scientific Research, March 2018 issue', 'fas fa-file-alt', 4],
            [2, 'Tuberculous Otitis Media—A Rare Entity or a Missed Diagnosis', 'Indian Journal of Otolaryngology and Head and Neck Surgery, March 2016 issue', 'fas fa-file-alt', 5],
            [2, 'Chronic sinusitis with Frontal mucocele – A case report', 'Indian Journal of Otolaryngology and Head and Neck Surgery, May 2014 issue', 'fas fa-file-alt', 6],
            [2, 'Unlocking the secrets of hearing healthcare utilization: how otological factors influence elderly people with hearing loss', 'European Journal of molecular & clinical medicine, volume 9 issue 7, 2022', 'fas fa-file-alt', 7],
            [2, 'A Prospective study of clinicopathological evaluation of the patients with hoarseness of voice', 'International Journal of health and clinical research, 2021; 4(8):108-111', 'fas fa-file-alt', 8],
            [2, 'Comparison of parameters in patients who underwent nasal packing after septoplasty', 'Journal of cardiovascular disease research, ISSN: 0975-3583, 0976-2833 VOL 14, ISSUE 5, 2023', 'fas fa-file-alt', 9],
            
            // Paper Presentations
            [3, 'Foreign body throat – a rare case report', 'Association of Otolaryngologists- India (AOI), Andhra Pradesh conference, held in Warangal, Andhra Pradesh, September 2009', 'fas fa-microphone', 1],
            [3, 'Management of unilateral choanal atresia', 'Association of Otolaryngologists- India (AOI), Andhra Pradesh conference, held in Nandyal, Andhra Pradesh, September 2010', 'fas fa-microphone', 2],
            [3, 'Respiratory Epithelial Adenomatoid Hamartoma – A Case Report', 'AOI - Hyderabad clinical meet – 2014', 'fas fa-microphone', 3],
            [3, 'Rare case of DISH causing Obstructive Sleep Apnea', 'AOI - Hyderabad clinical meet - 2013', 'fas fa-microphone', 4],
            
            // Poster Presentations
            [4, 'Tuberculous Otitis Media—A Rare Entity or a Missed Diagnosis', 'Annual Academic Conclave, Mediciti Institute of Medical Sciences, Ghanpur, November 2017', 'fas fa-image', 1],
            
            // Other Achievements
            [5, 'Second Prize in Quiz Competition', 'Association of Otolaryngologists of India - AP Annual Conference held in Nandyal, September 2010', 'fas fa-award', 1],
            
            // Courses
            [6, 'Basic Course in Biomedical Research', '', 'fas fa-graduation-cap', 1],
            [6, 'Basic Course in Medical Education', '', 'fas fa-graduation-cap', 2],
            [6, 'Pediatric Sleep Medicine', '', 'fas fa-graduation-cap', 3]
        ];

        $stmt = $pdo->prepare("INSERT INTO publications (category_id, title, details, icon_class, display_order) VALUES (?, ?, ?, ?, ?)");
        foreach ($default_publications as $pub) {
            $stmt->execute($pub);
        }
        
        $success_message = "Publications reset to default values!";
    }
}

// Get current publications data
$categories = $pdo->query("SELECT * FROM publication_categories WHERE is_active = TRUE ORDER BY display_order")->fetchAll();
$publications_by_category = [];
foreach ($categories as $category) {
    $stmt = $pdo->prepare("SELECT * FROM publications WHERE category_id = ? AND is_active = TRUE ORDER BY display_order");
    $stmt->execute([$category['id']]);
    $publications_by_category[$category['category_name']] = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publications Management - AURA ENT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a76d2;
            --secondary: #2e8b57;
            --dark: #333;
            --light-blue: #e3f2fd;
            --accent: #ff7e5f;
            --light: #f8f9fa;
            --light-gray: #f5f7fa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #f5f7fa 0%, #e6f2ff 100%);
            min-height: 100vh;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 70px 15px 30px;
        }
        
        h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 50px;
            color: var(--primary);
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
        
        .items-container {
            margin: 25px 0;
        }
        
        .item {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            align-items: center;
        }
        
        .item input, .item textarea {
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
        
        /* Publications Section Styles */
        .publications {
            background: #f8fafc;
            padding: 80px 0;
            padding-top: 40px;
        }
        
        .publications-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .publication-category {
            margin-bottom: 50px;
        }
        
        .publication-category h3 {
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--secondary);
        }
        
        .publication-list {
            list-style-type: none;
        }
        
        .publication-item {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            padding-left: 40px;
        }
        
        .publication-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .publication-item::before {
            content: '\f15c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            left: 15px;
            top: 25px;
            color: var(--primary);
            font-size: 1.2rem;
        }
        
        .publication-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .publication-details {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        .achievement-item {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .achievement-icon {
            width: 60px;
            height: 60px;
            background: var(--light-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--primary);
            font-size: 1.5rem;
        }
        
        .achievement-text {
            flex-grow: 1;
        }
        
        .achievement-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
        }
        
        .achievement-description {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        /* Tabs */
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
        
        @media (max-width: 768px) {
            .publication-item {
                padding: 20px 20px 20px 35px;
            }
            
            .achievement-item {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            h2 {
                font-size: 2rem;
            }
            
            .item {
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
            
            .tabs {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    

    <div class="container">
        <h2>Publications & Achievements Management</h2>
        
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-panel">
            <h3><i class="fas fa-edit"></i> Edit Publications & Achievements</h3>
            
            <div class="instructions">
                <h3><i class="fas fa-info-circle"></i> Instructions</h3>
                <ul>
                    <li>Use the tabs below to manage different types of publications and achievements</li>
                    <li>Click "Add" buttons to add new items</li>
                    <li>Click "Remove" to delete items</li>
                    <li>Use icon classes from Font Awesome (e.g., fas fa-trophy, fas fa-award)</li>
                    <li>Click "Update Publications" to save all changes</li>
                </ul>
            </div>
            
            <div class="tabs">
                <button class="tab-btn active" onclick="openTab('achievements-tab')">Achievements</button>
                <button class="tab-btn" onclick="openTab('publications-tab')">Publications</button>
                <button class="tab-btn" onclick="openTab('papers-tab')">Paper Presentations</button>
                <button class="tab-btn" onclick="openTab('posters-tab')">Poster Presentations</button>
                <button class="tab-btn" onclick="openTab('other-tab')">Other Achievements</button>
                <button class="tab-btn" onclick="openTab('courses-tab')">Courses</button>
            </div>
            
            <form id="publicationsForm" method="POST" enctype="multipart/form-data">
                <!-- Achievements Tab -->
                <div class="tab-content active" id="achievements-tab">
                    <div class="items-container" id="achievementsContainer">
                        <?php foreach ($publications_by_category['Achievements'] as $index => $achievement): ?>
                        <div class="item">
                            <input type="text" name="achievement_icon[]" placeholder="Icon Class (e.g., fas fa-trophy)" value="<?php echo htmlspecialchars($achievement['icon_class']); ?>" class="form-control">
                            <input type="text" name="achievement_title[]" placeholder="Achievement Title" value="<?php echo htmlspecialchars($achievement['title']); ?>" class="form-control">
                            <input type="text" name="achievement_description[]" placeholder="Achievement Description" value="<?php echo htmlspecialchars($achievement['details']); ?>" class="form-control">
                            <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn-add" onclick="addAchievement()"><i class="fas fa-plus"></i> Add Achievement</button>
                </div>
                
                <!-- Publications Tab -->
                <div class="tab-content" id="publications-tab">
                    <div class="items-container" id="publicationsContainer">
                        <?php foreach ($publications_by_category['Publications'] as $index => $publication): ?>
                        <div class="item">
                            <input type="text" name="publication_title[]" placeholder="Publication Title" value="<?php echo htmlspecialchars($publication['title']); ?>" class="form-control">
                            <textarea name="publication_details[]" placeholder="Publication Details" class="form-control"><?php echo htmlspecialchars($publication['details']); ?></textarea>
                            <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn-add" onclick="addPublication()"><i class="fas fa-plus"></i> Add Publication</button>
                </div>
                
                <!-- Paper Presentations Tab -->
                <div class="tab-content" id="papers-tab">
                    <div class="items-container" id="papersContainer">
                        <?php foreach ($publications_by_category['Paper Presentations'] as $index => $paper): ?>
                        <div class="item">
                            <input type="text" name="paper_title[]" placeholder="Presentation Title" value="<?php echo htmlspecialchars($paper['title']); ?>" class="form-control">
                            <textarea name="paper_details[]" placeholder="Presentation Details" class="form-control"><?php echo htmlspecialchars($paper['details']); ?></textarea>
                            <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn-add" onclick="addPaper()"><i class="fas fa-plus"></i> Add Paper Presentation</button>
                </div>
                
                <!-- Poster Presentations Tab -->
                <div class="tab-content" id="posters-tab">
                    <div class="items-container" id="postersContainer">
                        <?php foreach ($publications_by_category['Poster Presentations'] as $index => $poster): ?>
                        <div class="item">
                            <input type="text" name="poster_title[]" placeholder="Poster Title" value="<?php echo htmlspecialchars($poster['title']); ?>" class="form-control">
                            <textarea name="poster_details[]" placeholder="Poster Details" class="form-control"><?php echo htmlspecialchars($poster['details']); ?></textarea>
                            <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn-add" onclick="addPoster()"><i class="fas fa-plus"></i> Add Poster Presentation</button>
                </div>
                
                <!-- Other Achievements Tab -->
                <div class="tab-content" id="other-tab">
                    <div class="items-container" id="otherContainer">
                        <?php foreach ($publications_by_category['Other Achievements'] as $index => $other): ?>
                        <div class="item">
                            <input type="text" name="other_icon[]" placeholder="Icon Class (e.g., fas fa-award)" value="<?php echo htmlspecialchars($other['icon_class']); ?>" class="form-control">
                            <input type="text" name="other_title[]" placeholder="Achievement Title" value="<?php echo htmlspecialchars($other['title']); ?>" class="form-control">
                            <input type="text" name="other_description[]" placeholder="Achievement Description" value="<?php echo htmlspecialchars($other['details']); ?>" class="form-control">
                            <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn-add" onclick="addOther()"><i class="fas fa-plus"></i> Add Other Achievement</button>
                </div>
                
                <!-- Courses Tab -->
                <div class="tab-content" id="courses-tab">
                    <div class="items-container" id="coursesContainer">
                        <?php foreach ($publications_by_category['Courses'] as $index => $course): ?>
                        <div class="item">
                            <input type="text" name="course_title[]" placeholder="Course Title" value="<?php echo htmlspecialchars($course['title']); ?>" class="form-control">
                            <textarea name="course_details[]" placeholder="Course Details" class="form-control"><?php echo htmlspecialchars($course['details']); ?></textarea>
                            <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn-add" onclick="addCourse()"><i class="fas fa-plus"></i> Add Course</button>
                </div>
                
                <div class="action-buttons">
                    <button type="submit" name="update_publications" class="btn-submit"><i class="fas fa-save"></i> Update Publications</button>
                    <button type="submit" name="reset_publications" class="btn-reset"><i class="fas fa-undo"></i> Reset to Defaults</button>
                </div>
            </form>
        </div>
        
        <div class="preview-section">
            <h3><i class="fas fa-eye"></i> Publications Preview</h3>
            
            <!-- This is the actual publications section that will appear on the frontend -->
            <section class="publications" id="publications">
                <div class="container">
                    <h2>Achievements & Publications</h2>
                    
                    <div class="publications-container">
                        <?php foreach ($publications_by_category as $category_name => $publications): ?>
                            <div class="publication-category">
                                <h3><?php echo htmlspecialchars($category_name); ?></h3>
                                
                                <?php if ($category_name === 'Achievements' || $category_name === 'Other Achievements'): ?>
                                    <!-- Display as achievement items -->
                                    <?php foreach ($publications as $pub): ?>
                                        <div class="achievement-item">
                                            <div class="achievement-icon">
                                                <i class="<?php echo htmlspecialchars($pub['icon_class']); ?>"></i>
                                            </div>
                                            <div class="achievement-text">
                                                <div class="achievement-title"><?php echo htmlspecialchars($pub['title']); ?></div>
                                                <?php if (!empty($pub['details'])): ?>
                                                    <div class="achievement-description"><?php echo htmlspecialchars($pub['details']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <!-- Display as publication list items -->
                                    <ul class="publication-list">
                                        <?php foreach ($publications as $pub): ?>
                                            <li class="publication-item">
                                                <div class="publication-title"><?php echo htmlspecialchars($pub['title']); ?></div>
                                                <?php if (!empty($pub['details'])): ?>
                                                    <div class="publication-details"><?php echo htmlspecialchars($pub['details']); ?></div>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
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
        
        // Function to remove an item
        function removeItem(button) {
            const item = button.parentElement;
            item.parentElement.removeChild(item);
        }
        
        // Function to add a new achievement
        function addAchievement() {
            const container = document.getElementById('achievementsContainer');
            const newItem = document.createElement('div');
            newItem.className = 'item';
            newItem.innerHTML = `
                <input type="text" name="achievement_icon[]" placeholder="Icon Class (e.g., fas fa-trophy)" class="form-control" required>
                <input type="text" name="achievement_title[]" placeholder="Achievement Title" class="form-control" required>
                <input type="text" name="achievement_description[]" placeholder="Achievement Description" class="form-control" required>
                <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
            `;
            container.appendChild(newItem);
        }
        
        // Function to add a new publication
        function addPublication() {
            const container = document.getElementById('publicationsContainer');
            const newItem = document.createElement('div');
            newItem.className = 'item';
            newItem.innerHTML = `
                <input type="text" name="publication_title[]" placeholder="Publication Title" class="form-control" required>
                <textarea name="publication_details[]" placeholder="Publication Details" class="form-control"></textarea>
                <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
            `;
            container.appendChild(newItem);
        }
        
        // Function to add a new paper presentation
        function addPaper() {
            const container = document.getElementById('papersContainer');
            const newItem = document.createElement('div');
            newItem.className = 'item';
            newItem.innerHTML = `
                <input type="text" name="paper_title[]" placeholder="Presentation Title" class="form-control" required>
                <textarea name="paper_details[]" placeholder="Presentation Details" class="form-control"></textarea>
                <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
            `;
            container.appendChild(newItem);
        }
        
        // Function to add a new poster presentation
        function addPoster() {
            const container = document.getElementById('postersContainer');
            const newItem = document.createElement('div');
            newItem.className = 'item';
            newItem.innerHTML = `
                <input type="text" name="poster_title[]" placeholder="Poster Title" class="form-control" required>
                <textarea name="poster_details[]" placeholder="Poster Details" class="form-control"></textarea>
                <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
            `;
            container.appendChild(newItem);
        }
        
        // Function to add a new other achievement
        function addOther() {
            const container = document.getElementById('otherContainer');
            const newItem = document.createElement('div');
            newItem.className = 'item';
            newItem.innerHTML = `
                <input type="text" name="other_icon[]" placeholder="Icon Class (e.g., fas fa-award)" class="form-control" required>
                <input type="text" name="other_title[]" placeholder="Achievement Title" class="form-control" required>
                <input type="text" name="other_description[]" placeholder="Achievement Description" class="form-control" required>
                <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
            `;
            container.appendChild(newItem);
        }
        
        // Function to add a new course
        function addCourse() {
            const container = document.getElementById('coursesContainer');
            const newItem = document.createElement('div');
            newItem.className = 'item';
            newItem.innerHTML = `
                <input type="text" name="course_title[]" placeholder="Course Title" class="form-control" required>
                <textarea name="course_details[]" placeholder="Course Details" class="form-control"></textarea>
                <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i> Remove</button>
            `;
            container.appendChild(newItem);
        }
    </script>
</body>
</html>