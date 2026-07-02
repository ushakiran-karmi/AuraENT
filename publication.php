<?php
// index/publication.php
require_once 'includes/config.php';

// Get all publication categories
$categories = $pdo->query("SELECT * FROM publication_categories WHERE is_active = TRUE ORDER BY display_order")->fetchAll();

// Get all publications grouped by category
$publications_by_category = [];
foreach ($categories as $category) {
    $stmt = $pdo->prepare("SELECT * FROM publications WHERE category_id = ? AND is_active = TRUE ORDER BY display_order");
    $stmt->execute([$category['id']]);
    $publications_by_category[$category['category_name']] = $stmt->fetchAll();
}
?>
<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURA ENT - Publications & Achievements</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a76d2;
            --secondary: #2e8b57;
            --dark: #333;
            --light-blue: #e3f2fd;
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
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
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
        
        /* Publications Section Styles */
        .publications {
            background: #f8fafc;
            padding: 80px 0;
            padding-top: 140px;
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
        
        /* Responsive adjustments */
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
        }
    </style>
</head>
<body>
    <!-- Publications Section -->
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

</body>
</html>
<?php include 'includes/footer.php'; ?>