<?php
// index/blog.php
require_once 'includes/config.php';

// Get all published blog posts
$stmt = $pdo->prepare("
    SELECT bp.*, bc.category_name 
    FROM blog_posts bp
    LEFT JOIN blog_categories bc ON bp.category_id = bc.id
    WHERE bp.status = 'published' AND bp.is_active = TRUE
    ORDER BY bp.publish_date DESC, bp.display_order
");
$stmt->execute();
$blog_posts = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENT Health Blog - Aura ENT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Blog Section Styles */
        .blog-section {
            background: #f8fafc;
            padding: 80px 0;
        }
        
        .blog-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .blog-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .blog-image {
            height: 250px;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .blog-card:hover .blog-image img {
            transform: scale(1.1);
        }
        
        .blog-content {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .blog-category {
            display: inline-block;
            background: #e3f2fd;
            color: #1a76d2;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .blog-content h3 {
            color: #2c3e50;
            font-size: 1.4rem;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        .blog-content p {
            color: #718096;
            margin-bottom: 20px;
            line-height: 1.6;
            flex-grow: 1;
        }
        
        .blog-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 0.9rem;
            color: #888;
        }
        
        .read-more-btn {
            display: inline-flex;
            align-items: center;
            color: #3182ce;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            font-size: 1rem;
        }
        
        .read-more-btn i {
            margin-left: 5px;
            transition: transform 0.3s;
            font-size: 0.9rem;
        }
        
        .read-more-btn:hover {
            color: #2b6cb0;
        }
        
        .read-more-btn:hover i {
            transform: translateX(5px);
        }
        
        /* Blog Modal Styles */
        .blog-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            overflow-y: auto;
        }
        
        .blog-modal-content {
            background-color: #fff;
            margin: 2% auto;
            padding: 40px;
            border-radius: 12px;
            width: 90%;
            max-width: 900px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: modalopen 0.4s;
        }
        
        .close-blog-modal {
            position: absolute;
            top: 15px;
            right: 20px;
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .close-blog-modal:hover {
            color: #333;
        }
        
        .blog-modal-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .blog-modal-header h2 {
            color: #2c3e50;
            font-size: 2.2rem;
            margin-bottom: 15px;
        }
        
        .blog-modal-meta {
            display: flex;
            gap: 20px;
            color: #666;
            font-size: 0.95rem;
        }
        
        .blog-modal-body {
            line-height: 1.8;
            color: #4a5568;
        }
        
        .blog-modal-body h3 {
            color: #3182ce;
            margin: 25px 0 15px;
            font-size: 1.6rem;
        }
        
        .blog-modal-body h4 {
            color: #2c3e50;
            margin: 20px 0 10px;
            font-size: 1.3rem;
        }
        
        .blog-modal-body p {
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        
        .blog-modal-body ul {
            margin-bottom: 20px;
            padding-left: 20px;
        }
        
        .blog-modal-body li {
            margin-bottom: 10px;
            position: relative;
            padding-left: 10px;
        }
        
        .blog-modal-body li:before {
            content: "•";
            color: #3182ce;
            font-weight: bold;
            position: absolute;
            left: 0;
        }
        
        .blog-modal-footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        
        /* Section Header */
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-header h2 {
            font-size: 2.8rem;
            background: linear-gradient(135deg, #1a76d2, #2e8b57);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-header h2::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #1a76d2, #2e8b57);
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        
        .section-subtitle {
            font-size: 1.2rem;
            color: #666;
            max-width: 700px;
            margin: 25px auto 0;
            font-weight: 300;
        }
        
        /* Button Styles */
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #1a76d2;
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
            background: #155a8a;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background: #3182ce;
            color: white;
            box-shadow: 0 4px 12px rgba(49, 130, 206, 0.25);
        }
        
        .btn-primary:hover {
            background: #2b6cb0;
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(49, 130, 206, 0.35);
        }
        
        /* Animation */
        @keyframes modalopen {
            from {opacity: 0; transform: translateY(-60px);}
            to {opacity: 1; transform: translateY(0);}
        }
        
        /* Hero Section Styles */
        .blog-hero {
            background:  
                        url('https://haraco.com.my/wp-content/uploads/2025/01/abstract-blur-hospital-clinic-interior-medical-background-scaled.jpg') center/cover no-repeat;
            color: white;
            padding: 150px 0 100px;
            position: relative;
            text-align: center;
        }
        
        .blog-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .blog-hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .blog-grid {
                grid-template-columns: 1fr;
            }
            
            .blog-card {
                height: auto;
            }
            
            .blog-image {
                height: 200px;
            }
            
            .blog-modal-content {
                padding: 25px;
                margin: 5% auto;
            }
            
            .blog-modal-header h2 {
                font-size: 1.8rem;
            }
            
            .section-header h2 {
                font-size: 2.2rem;
            }
            
            .blog-hero h1 {
                font-size: 2.8rem;
            }
            
            .blog-hero p {
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 480px) {
            .blog-card {
                height: auto;
            }
            
            .blog-image {
                height: 180px;
            }
            
            .blog-content {
                padding: 20px;
            }
            
            .blog-content h3 {
                font-size: 1.4rem;
            }
            
            .section-header h2 {
                font-size: 1.8rem;
            }
            
            .blog-hero h1 {
                font-size: 2.2rem;
            }
            
            .blog-hero p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Blog Hero Section -->
    <section class="blog-hero">
        <div class="container">
            <h1>ENT Health Blog</h1>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="blog-section" id="blog">
        <div class="blog-container">
            <div class="section-header">
                <h2>Latest Articles</h2>
                <p class="section-subtitle">Stay informed with our latest health tips and medical insights</p>
            </div>
            
            <div class="blog-grid">
                <?php foreach ($blog_posts as $post): ?>
                <div class="blog-card" onclick="openBlogModal(<?php echo $post['id']; ?>)">
                    <div class="blog-image">
                        <img src="<?php echo htmlspecialchars($post['image_url'] ?: 'https://cumberlandhealthcare.com/wp-content/uploads/2024/10/ENT.png'); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                    </div>
                    <div class="blog-content">
                        <?php if ($post['category_name']): ?>
                        <span class="blog-category"><?php echo htmlspecialchars($post['category_name']); ?></span>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                        <p><?php echo htmlspecialchars($post['excerpt']); ?></p>
                        <div class="blog-meta">
                            <span><?php echo date('F j, Y', strtotime($post['publish_date'])); ?></span>
                            <button class="read-more-btn">Read More <i class="fas fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Blog Modal -->
    <div id="blogModal" class="blog-modal">
        <div class="blog-modal-content">
            <span class="close-blog-modal">&times;</span>
            <div class="blog-modal-header">
                <h2 id="blogModalTitle"></h2>
                <div class="blog-modal-meta">
                    <span id="blogModalCategory"></span>
                    <span id="blogModalDate"></span>
                    <span id="blogModalAuthor"></span>
                </div>
            </div>
            <div class="blog-modal-body" id="blogModalBody">
                <!-- Content will be loaded here -->
            </div>
            <div class="blog-modal-footer">
                <a href="#appointment" class="btn btn-primary" onclick="closeBlogModalAndNavigate()">Book an Appointment</a>
            </div>
        </div>
    </div>

    <script>
        // Store blog posts data from PHP
        const blogPosts = <?php echo json_encode($blog_posts); ?>;
        
        // Blog Modal Functionality
        function openBlogModal(postId) {
            const post = blogPosts.find(p => p.id == postId);
            if (!post) return;
            
            document.getElementById('blogModalTitle').textContent = post.title;
            document.getElementById('blogModalCategory').textContent = post.category_name || '';
            document.getElementById('blogModalDate').textContent = new Date(post.publish_date).toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            document.getElementById('blogModalAuthor').textContent = 'By ' + post.author;
            document.getElementById('blogModalBody').innerHTML = post.content;
            
            document.getElementById('blogModal').style.display = 'block';
        }
        
        function closeBlogModal() {
            document.getElementById('blogModal').style.display = 'none';
        }
        
        // Function to close blog modal and navigate to appointment section
        function closeBlogModalAndNavigate() {
            closeBlogModal();
            document.getElementById('appointment').scrollIntoView({ behavior: 'smooth' });
        }
        
        // Close blog modal when clicking the close button
        document.querySelector('.close-blog-modal').addEventListener('click', closeBlogModal);
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const blogModal = document.getElementById('blogModal');
            if (event.target === blogModal) {
                closeBlogModal();
            }
        }
    </script>
</body>
</html>
<?php include 'includes/footer.php'; ?>