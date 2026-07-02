CREATE DATABASE IF NOT EXISTS  mediawagon_aura_ent;
USE mediawagon_aura_ent;

CREATE TABLE header_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    logo_path VARCHAR(255) DEFAULT 'images/aura1.png',
    search_placeholder VARCHAR(255) DEFAULT 'Search...',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    menu_text VARCHAR(100) NOT NULL,
    menu_link VARCHAR(255) NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default data
INSERT INTO header_settings (logo_path, search_placeholder) 
VALUES ('images/aura1.png', 'Search...');

INSERT INTO menu_items (menu_text, menu_link, display_order) VALUES
('Home', 'index.php', 1),
('About', '#about', 2),
('Services', '#services', 3),
('Treatments', '#treatments', 4),
('Appointment', '#appointment', 5),
('Blogs', 'blog.php', 6),
('Contact', 'contact.php', 7);




-- footer tables and default data
USE mediawagon_aura_ent;

CREATE TABLE footer_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    about_title VARCHAR(255) DEFAULT 'About Us',
    
    about_description TEXT,
    links_title VARCHAR(255) DEFAULT 'Quick Links',
    contact_title VARCHAR(255) DEFAULT 'Contact Us',
    copyright_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE footer_links (
    id INT PRIMARY KEY AUTO_INCREMENT,
    link_text VARCHAR(100) NOT NULL,
    link_url VARCHAR(255) NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE footer_contacts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    contact_icon VARCHAR(50) NOT NULL,
    contact_text VARCHAR(255) NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE footer_social (
    id INT PRIMARY KEY AUTO_INCREMENT,
    social_icon VARCHAR(50) NOT NULL,
    social_url VARCHAR(255) NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default footer data
INSERT INTO footer_settings (about_title, about_description, links_title, contact_title, copyright_text) 
VALUES (
    'About Us',
    'We are a leading ENT care provider with over 16+ years of experience in treating complex ear, nose and throat conditions with cutting-edge technology and compassionate care.',
    'Quick Links',
    'Contact Us',
    '&copy; 2025 Advanced ENT Hospital. All Rights Reserved. Powered by <a href="https://www.mediawagon.in" target="_blank" rel="noopener noreferrer" style="color: white; text-decoration: none;">MediaWagon</a>'
);

INSERT INTO footer_links (link_text, link_url, display_order) VALUES
('Home', 'index.php', 1),
('About Us', 'about.php', 2),
('Services', '#services', 3),
('Treatments', '#treatments', 4),
('Appointments', '#appointment', 5),
('Contact', '#contact', 6);

INSERT INTO footer_contacts (contact_icon, contact_text, display_order) VALUES
('fas fa-map-marker-alt', '101, Ground Floor, NCL South, LANE beside Renova Hospital, pet basheerabad, kompally, Secunderabad 500067', 1),
('fas fa-phone-alt', '+918897619810', 2),
('fas fa-envelope', 'auraentclinic@gmail.com', 3),
('fas fa-clock', 'Timings 10 am to 7pm', 4);

INSERT INTO footer_social (social_icon, social_url, display_order) VALUES
('fab fa-facebook-f', '#', 1),
('fab fa-twitter', '#', 2),
('fab fa-instagram', '#', 3),
('fab fa-linkedin-in', '#', 4);



-- contact us page

USE mediawagon_aura_ent;

CREATE TABLE IF NOT EXISTS contact_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    clinic_name VARCHAR(255) DEFAULT 'AuraEnt Clinic',
    clinic_address TEXT,
    clinic_phone VARCHAR(50) DEFAULT '+918897619810',
    clinic_email VARCHAR(255) DEFAULT 'auraentclinic@gmail.com',
    clinic_logo VARCHAR(255) DEFAULT 'images/aura1.png',
    map_embed_code TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS business_hours (
    id INT PRIMARY KEY AUTO_INCREMENT,
    day_name VARCHAR(20) NOT NULL,
    hours VARCHAR(50) NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default contact data
INSERT INTO contact_settings (clinic_name, clinic_address, clinic_phone, clinic_email, map_embed_code) 
VALUES (
    'AuraEnt Clinic',
    '101, Ground Floor, NCL South, LANE beside Renova Hospital, pet basheerabad, kompally, Secunderabad 500067',
    '+918897619810',
    'auraentclinic@gmail.com',
    '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3805.075775853865!2d78.520614974851!3d17.501737783397!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb9bcf5b8e63e1%3A0x0!2sRenova%20Hospital!5e0!3m2!1sen!2sin!4v1690897892498!5m2!1sen!2sin" width="100%" height="200" style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy"></iframe>'
);

-- Insert default business hours
INSERT INTO business_hours (day_name, hours, display_order) VALUES
('Monday', '10:00 AM - 7:00 PM', 1),
('Tuesday', '10:00 AM - 7:00 PM', 2),
('Wednesday', '10:00 AM - 7:00 PM', 3),
('Thursday', '10:00 AM - 7:00 PM', 4),
('Friday', '10:00 AM - 7:00 PM', 5),
('Saturday', '10:00 AM - 7:00 PM', 6),
('Sunday', 'Closed', 7);




-- publishments page
USE mediawagon_aura_ent;

CREATE TABLE IF NOT EXISTS publication_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS publications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    title TEXT NOT NULL,
    details TEXT,
    icon_class VARCHAR(50) DEFAULT 'fas fa-file-alt',
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES publication_categories(id)
);

-- Insert default publication categories
INSERT INTO publication_categories (category_name, display_order) VALUES
('Achievements', 1),
('Publications', 2),
('Paper Presentations', 3),
('Poster Presentations', 4),
('Other Achievements', 5),
('Courses', 6);

-- Insert default publications data
INSERT INTO publications (category_id, title, details, icon_class, display_order) VALUES
-- Achievements
(1, 'All India 9th Rank, NBE CET', '2011', 'fas fa-trophy', 1),

-- Publications
(2, 'A Retrospective Study of the Round Radio-opaque Foreign Bodies of the Esophagus', 'Bengal Journal of Otolaryngology and Head and Neck Surgery Vol 29. No.2, August 2021', 'fas fa-file-alt', 1),
(2, 'A Prospective Study of Clinicopathological Evaluation of the Patients with Hoarseness of Voice', 'International Journal of Health and Clinical Research, 2021 issue', 'fas fa-file-alt', 2),
(2, 'Study of Airway Foreign Bodies in a Tertiary Hospital', 'International Journal of Scientific Research, February 2018 issue', 'fas fa-file-alt', 3),
(2, 'Radiological study of OMC Abnormalities and its Role in Producing Sinus Disease', 'International Journal of Scientific Research, March 2018 issue', 'fas fa-file-alt', 4),
(2, 'Tuberculous Otitis Media—A Rare Entity or a Missed Diagnosis', 'Indian Journal of Otolaryngology and Head and Neck Surgery, March 2016 issue', 'fas fa-file-alt', 5),
(2, 'Chronic sinusitis with Frontal mucocele – A case report', 'Indian Journal of Otolaryngology and Head and Neck Surgery, May 2014 issue', 'fas fa-file-alt', 6),
(2, 'Unlocking the secrets of hearing healthcare utilization: how otological factors influence elderly people with hearing loss', 'European Journal of molecular & clinical medicine, volume 9 issue 7, 2022', 'fas fa-file-alt', 7),
(2, 'A Prospective study of clinicopathological evaluation of the patients with hoarseness of voice', 'International Journal of health and clinical research, 2021; 4(8):108-111', 'fas fa-file-alt', 8),
(2, 'Comparison of parameters in patients who underwent nasal packing after septoplasty', 'Journal of cardiovascular disease research, ISSN: 0975-3583, 0976-2833 VOL 14, ISSUE 5, 2023', 'fas fa-file-alt', 9),

-- Paper Presentations
(3, 'Foreign body throat – a rare case report', 'Association of Otolaryngologists- India (AOI), Andhra Pradesh conference, held in Warangal, Andhra Pradesh, September 2009', 'fas fa-microphone', 1),
(3, 'Management of unilateral choanal atresia', 'Association of Otolaryngologists- India (AOI), Andhra Pradesh conference, held in Nandyal, Andhra Pradesh, September 2010', 'fas fa-microphone', 2),
(3, 'Respiratory Epithelial Adenomatoid Hamartoma – A Case Report', 'AOI - Hyderabad clinical meet – 2014', 'fas fa-microphone', 3),
(3, 'Rare case of DISH causing Obstructive Sleep Apnea', 'AOI - Hyderabad clinical meet - 2013', 'fas fa-microphone', 4),

-- Poster Presentations
(4, 'Tuberculous Otitis Media—A Rare Entity or a Missed Diagnosis', 'Annual Academic Conclave, Mediciti Institute of Medical Sciences, Ghanpur, November 2017', 'fas fa-image', 1),

-- Other Achievements
(5, 'Second Prize in Quiz Competition', 'Association of Otolaryngologists of India - AP Annual Conference held in Nandyal, September 2010', 'fas fa-award', 1),

-- Courses
(6, 'Basic Course in Biomedical Research', '', 'fas fa-graduation-cap', 1),
(6, 'Basic Course in Medical Education', '', 'fas fa-graduation-cap', 2),
(6, 'Pediatric Sleep Medicine', '', 'fas fa-graduation-cap', 3);



-- Create blog tables
USE mediawagon_aura_ent;

CREATE TABLE IF NOT EXISTS blog_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS blog_posts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    title VARCHAR(255) NOT NULL,
    excerpt TEXT,
    content LONGTEXT,
    author VARCHAR(100) NOT NULL,
    image_url VARCHAR(500),
    publish_date DATE NOT NULL,
    status ENUM('published', 'draft') DEFAULT 'draft',
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES blog_categories(id)
);

-- Insert default blog categories
INSERT INTO blog_categories (category_name, display_order) VALUES
('ENT Health', 1),
('Hearing Care', 2),
('Allergy Management', 3),
('Pediatric ENT', 4),
('Sleep Disorders', 5);

-- Insert default blog posts
INSERT INTO blog_posts (category_id, title, excerpt, content, author, image_url, publish_date, status, display_order) VALUES
(1, 'Common ENT Issues and Their Treatments at the Best ENT Clinic in Hyderabad', 'Discover the most common ENT problems and effective treatments offered at the best ENT Clinic in Hyderabad. Get expert care from top ENT specialists for children and adults at Aura ENT Clinic.', '<p>Maintaining good ear, nose, and throat (ENT) health is important for your overall well-being. These organs help you hear, breathe, speak, smell, and maintain balance. Even minor ENT issues can disturb your daily routine, sleep quality, and comfort.</p>
<p>At Aura ENT Clinic, widely recognized as the Best ENT Clinic, patients come with a variety of ENT concerns—from simple infections to long-term conditions. Understanding these issues can help you identify symptoms early and seek timely medical support.</p>

<h3>1. Ear Infections</h3>
<p>Ear infections are one of the most common problems, especially in children. They happen when bacteria or viruses infect the middle ear.</p>
<h4>Symptoms</h4>
<ul>
    <li>Ear pain</li>
    <li>Fluid discharge</li>
    <li>Reduced hearing</li>
    <li>Fever</li>
    <li>Irritability in children</li>
</ul>
<h4>Treatment</h4>
<ul>
    <li>Antibiotics</li>
    <li>Pain relievers</li>
    <li>Ear drops</li>
    <li>Myringotomy for chronic cases</li>
</ul>
<p><strong>When to See a Doctor?</strong><br>If pain lasts more than 2 days or there is fever or discharge, visiting an ENT specialist for kids is important.</p>

<h3>2. Sinusitis (Sinus Infection)</h3>
<p>Sinusitis occurs when the sinus cavities get inflamed or infected. It may be short-term or long-term.</p>
<h4>Symptoms</h4>
<ul>
    <li>Headache or facial pain</li>
    <li>Nasal congestion</li>
    <li>Yellow/green mucus</li>
    <li>Loss of smell</li>
    <li>Cough or sore throat</li>
</ul>
<h4>Treatment</h4>
<ul>
    <li>Saline irrigation</li>
    <li>Steam inhalation</li>
    <li>Decongestants</li>
    <li>Antibiotics for bacterial cases</li>
    <li>Endoscopic Sinus Surgery for chronic sinusitis</li>
</ul>', 'Dr. Lakshmi Sameeri K', 'https://cumberlandhealthcare.com/wp-content/uploads/2024/10/ENT.png', '2023-10-15', 'published', 1),

(2, 'Understanding Hearing Loss: Causes and Modern Solutions', 'Learn about the different types of hearing loss and the latest treatment options available.', '<p>Hearing loss affects millions of people worldwide and can significantly impact quality of life. Understanding the causes and available treatments is the first step toward better hearing health.</p>
<h3>Types of Hearing Loss</h3>
<p>There are three main types of hearing loss:</p>
<ul>
    <li><strong>Conductive hearing loss:</strong> Problems with the ear canal, eardrum, or middle ear</li>
    <li><strong>Sensorineural hearing loss:</strong> Damage to the inner ear or auditory nerve</li>
    <li><strong>Mixed hearing loss:</strong> Combination of conductive and sensorineural</li>
</ul>
<h3>Modern Hearing Solutions</h3>
<p>Today''s technology offers various solutions for hearing loss:</p>
<ul>
    <li>Advanced digital hearing aids</li>
    <li>Cochlear implants for severe cases</li>
    <li>Bone-anchored hearing systems</li>
    <li>Assistive listening devices</li>
</ul>', 'Dr. Lakshmi Sameeri K', 'https://example.com/images/hearing-loss.jpg', '2023-09-22', 'published', 1),

(3, 'Managing Allergies: Tips for Better ENT Health', 'Effective strategies to control allergy symptoms that affect your ears, nose, and throat.', '<p>Allergies can significantly impact your ENT health, causing symptoms like nasal congestion, sneezing, and ear pressure. Proper management is key to reducing discomfort and preventing complications.</p>
<h3>Common Allergy Triggers</h3>
<ul>
    <li>Pollen from trees, grasses, and weeds</li>
    <li>Dust mites</li>
    <li>Pet dander</li>
    <li>Mold spores</li>
    <li>Certain foods</li>
</ul>
<h3>Effective Management Strategies</h3>
<p>Consider these approaches to better manage your allergies:</p>
<ul>
    <li>Identify and avoid triggers when possible</li>
    <li>Use air purifiers with HEPA filters</li>
    <li>Keep windows closed during high pollen seasons</li>
    <li>Consider allergy testing and immunotherapy</li>
    <li>Use prescribed medications as directed</li>
</ul>', 'Dr. Lakshmi Sameeri K', 'https://example.com/images/allergies.jpg', '2023-08-10', 'published', 1);





-- Hero Section Table
CREATE TABLE IF NOT EXISTS hero_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    button1_text VARCHAR(100),
    button2_text VARCHAR(100),
    button1_link VARCHAR(500),
    button2_link VARCHAR(500),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- About Section Table
CREATE TABLE IF NOT EXISTS about_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section VARCHAR(100) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(500),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    features TEXT,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Doctor Profile Table
CREATE TABLE IF NOT EXISTS doctor_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    specialty VARCHAR(255) NOT NULL,
    qualifications TEXT NOT NULL,
    experience VARCHAR(100) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    details TEXT,
    phone VARCHAR(20),
    email VARCHAR(255),
    whatsapp_link VARCHAR(500),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Treatments Table
CREATE TABLE IF NOT EXISTS treatments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    full_description TEXT,
    causes TEXT,
    treatments TEXT,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Testimonials Table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author VARCHAR(255) NOT NULL,
    testimonial TEXT NOT NULL,
    image_url VARCHAR(500),
    rating INT DEFAULT 5,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Health Tips Table
CREATE TABLE IF NOT EXISTS health_tips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    full_content TEXT,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- FAQ Table
CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Gallery Table
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_url VARCHAR(500) NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Appointment Section Table
CREATE TABLE IF NOT EXISTS appointment_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section VARCHAR(100) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Images Manager Table
CREATE TABLE IF NOT EXISTS images_manager (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_name VARCHAR(255) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    used_in VARCHAR(100),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Logo & Branding Table
CREATE TABLE IF NOT EXISTS logos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    logo_type VARCHAR(50) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Default Data
INSERT INTO hero_content (title, description, image_url, button1_text, button2_text, button1_link, button2_link, display_order) VALUES
('Expert ENT Care You Can Trust', 'Compassionate treatment for your ear, nose & throat health with advanced technology and experienced specialists.', 'images/hero12.jpg', 'Online consultation', 'Contact us', '#appointment', 'contact.php', 1),
('Breathe Easy. Hear Clearly. Live Fully.', 'At Aura ENT Clinic, we bring comfort and care to your everyday life with world-class ENT solutions.', 'images/hero14.jpg', 'Book an appointment', 'Treatment', '#appointment', '#treatments', 2),
('Compassionate Care', 'Your health and wellbeing are our highest priority', 'images/hero21.jpg', 'Our Services', 'Consultant', '#services', '#doctors', 3);

INSERT INTO about_content (section, title, description, image_url, display_order) VALUES
('Main About', 'About Our ENT Speciality Center', 'We are a leading ENT care provider with over 16+ years of experience in treating complex ear, nose and throat conditions with cutting-edge technology and compassionate care.', 'images/about.jpg', 1),
('Mission', 'Our Mission', 'Deliver exceptional ENT care through advanced treatments, personalized approaches, and continuous innovation.', '', 2),
('Vision', 'Our Vision', 'To be the most trusted ENT center recognized for clinical excellence and patient-centered care.', '', 3);

INSERT INTO services (title, description, image_url, features, display_order) VALUES
('Hearing & Balance', 'Comprehensive hearing evaluations, tinnitus management, and balance disorder treatments.', 'images/service1.png', 'Hearing tests, Tinnitus therapy, Vertigo treatment, Hearing aids', 1),
('Sinus & Allergy', 'Advanced treatments for chronic sinusitis, allergies, and nasal obstruction.', 'images/service2.jpg', 'Balloon sinuplasty, Allergy testing, Immunotherapy, Septoplasty', 2),
('Voice & Swallowing', 'Specialized care for voice disorders, swallowing difficulties, and throat conditions.', 'images/ent2.jpg', 'Videostroboscopy, Voice therapy, Swallowing therapy, Laryngeal surgery', 3),
('Sleep Disorders', 'Diagnosis and treatment of sleep apnea, snoring, and other sleep-related conditions.', 'images/ent3.jpg', 'Sleep studies, CPAP management, Snoring solutions, UPPP surgery', 4),
('Pediatric ENT', 'Specialized care for children''s ear, nose, and throat conditions.', 'images/ent4.png', 'Ear tubes, Tonsillectomy, Adenoidectomy, Hearing screening', 5),
('Head and Neck Disorders', 'Advanced surgical treatments for thyroid, salivary gland, and neck conditions.', 'images/ent5.jpg', 'Thyroid surgery, Thyroglossal cyst, Head and Neck lumps, Salivary glands disorders', 6);

INSERT INTO doctor_profiles (name, specialty, qualifications, experience, image_url, phone, email, whatsapp_link) VALUES
('Dr. Lakshmi Sameeri K', 'ENT Specialist & Head and Neck Surgeon', 'MBBS, DNB (ENT), DLO', '16+ Years', 'images/doctor.jpg', '+918897619810', 'auraentclinic@gmail.com', 'https://wa.me/918897619810');

INSERT INTO treatments (title, description, image_url, full_description, causes, treatments, display_order) VALUES
('Nose Blocks', 'Advanced solutions for nasal obstruction including medical management and surgical correction.', 'images/tert1.jpg', 'Our comprehensive approach to nasal obstruction includes both medical and surgical solutions tailored to your specific condition.', 'Deviated septum, Enlarged turbinates, Nasal valve collapse, Chronic sinusitis, Nasal polyps, Allergic rhinitis', 'Septoplasty, Turbinate reduction, Balloon sinuplasty, Nasal valve repair, Medical management, Allergy immunotherapy', 1),
('Foreign Body Removal', 'Safe, painless removal of foreign objects from ear canal or nasal passages.', 'images/tert2.jpeg', 'We specialize in safe, gentle removal of foreign objects from ears and nasal passages.', 'Beads in ear canal, Food particles in nose, Small toys in nostrils, Insects in ear, Button batteries, Magnets', 'Microscopic visualization, Specialized suction, Fine forceps extraction, Irrigation methods, Endoscopic assistance, Sedation when needed', 2),
('Nasal Bleeds', 'Immediate treatment for persistent nosebleeds with advanced techniques.', 'images/tert3.jpg', 'We provide comprehensive management for nosebleeds ranging from first aid to advanced surgical interventions.', 'Trauma/nose picking, Dry nasal membranes, High blood pressure, Blood thinning medications, Nasal tumors, Blood clotting disorders', 'Chemical cautery, Electrical cautery, Nasal packing, Embolization, Endoscopic sphenopalatine artery ligation, Septoplasty', 3),
('Tonsil Removal', 'Minimally invasive surgical removal of infected or enlarged tonsils.', 'images/tert4.webp', 'Tonsillectomy is a common ENT procedure to remove chronically infected or enlarged tonsils.', 'Recurrent tonsillitis, Chronic tonsillitis, Obstructive sleep apnea, Difficulty swallowing, Peritonsillar abscess, Tonsil stones', 'Cold steel dissection, Electrocautery, Coblation, Microdebrider-assisted, Laser tonsillectomy, Intracapsular techniques', 4),
('Tinnitus Management', 'Modern treatment approaches for ringing or buzzing in the ears.', 'images/tert5.jpg', 'We offer a comprehensive, multidisciplinary approach to manage tinnitus through various evidence-based therapies.', 'Hearing loss, Earwax blockage, Meniere''s disease, TMJ disorders, Head/neck injuries, Certain medications', 'Hearing aids with tinnitus features, Sound therapy/masking devices, Cognitive behavioral therapy, Tinnitus retraining therapy, Stress management, Medications', 5),
('Sinus Surgery', 'State-of-the-art procedures to open blocked sinuses and restore drainage.', 'images/tert6.png', 'Our advanced sinus surgery techniques provide relief for chronic sinusitis patients.', 'Chronic sinusitis, Recurrent acute sinusitis, Nasal polyps, Sinus mucoceles, CSF leaks, Selected sinus tumors', 'Functional Endoscopic Sinus Surgery, Balloon Sinuplasty, Image-guided surgery, Polypectomy, Concha bullosa reduction, Draf procedures', 6);

INSERT INTO testimonials (author, testimonial, rating, display_order) VALUES
('sekhar babu', 'Good service By Dr. Lakshmi Sameeri experienced doctor she takes sufficient time to understands the problems of the patients clinic also neat and hygienic', 5, 1),
('satya k sanker', 'Had tinnitus in the right ear which was very disturbing . Doctor gave me lot of confidence . I got complete relief with the treatment . Thanks a lot 🙏', 5, 2),
('prabhakar rao saraf', 'Decent comfortable atmosphere in the waiting room and neat and fully equipped Examination rooms and soft spoken doctor and satisfying service', 5, 3);

INSERT INTO health_tips (title, description, image_url, full_content, display_order) VALUES
('Protecting Your Hearing', 'Learn practical strategies to prevent noise-induced hearing loss and maintain healthy hearing throughout your life.', 'images/Hearing.jpg', '<ul><li><strong>Limit exposure to loud noises:</strong> Avoid prolonged exposure to sounds above 85 decibels (dB).</li><li><strong>Use ear protection:</strong> Wear earplugs or earmuffs in noisy environments.</li><li><strong>Follow the 60/60 rule:</strong> Listen at no more than 60% volume for no more than 60 minutes.</li><li><strong>Keep ears dry:</strong> Moisture can lead to infections.</li><li><strong>Avoid cotton swabs:</strong> Never insert anything smaller than your elbow into your ear canal.</li><li><strong>Get regular check-ups:</strong> Have your hearing tested annually.</li></ul>', 1),
('Managing Seasonal Allergies', 'Effective ways to reduce allergy symptoms that affect your sinuses, throat and ears during allergy season.', 'images/asthma.jpg', '<ul><li><strong>Monitor pollen counts:</strong> Stay indoors when pollen counts are high.</li><li><strong>Use saline nasal rinses:</strong> Rinse nasal passages with saline solution.</li><li><strong>Keep windows closed:</strong> Use air conditioning during high pollen seasons.</li><li><strong>Shower before bed:</strong> Remove pollen from your hair and skin.</li><li><strong>Consider immunotherapy:</strong> Ask your ENT about allergy shots or sublingual drops.</li><li><strong>Use HEPA filters:</strong> Remove allergens from your home environment.</li></ul>', 2),
('Vocal Health for Professionals', 'Essential tips for teachers, singers, and public speakers to maintain optimal vocal health and prevent strain.', 'images/Vocal.jpg', '<ul><li><strong>Stay hydrated:</strong> Drink plenty of water to keep vocal cords lubricated.</li><li><strong>Practice proper breathing:</strong> Use diaphragmatic breathing to support your voice.</li><li><strong>Warm up your voice:</strong> Do vocal exercises before extended use.</li><li><strong>Avoid throat clearing:</strong> Instead, sip water or swallow hard.</li><li><strong>Limit caffeine and alcohol:</strong> These can dry out vocal cords.</li><li><strong>Rest your voice:</strong> Schedule regular voice breaks throughout the day.</li></ul>', 3);

INSERT INTO faqs (question, answer, display_order) VALUES
('When should I see an ENT specialist?', 'You should consider seeing an ENT specialist if you experience persistent symptoms such as chronic sinus infections, hearing loss, dizziness, recurring sore throats, difficulty swallowing, voice changes, or neck masses that last more than two weeks.', 1),
('What should I expect during my first ENT visit?', 'During your first visit, the ENT specialist will review your medical history and symptoms in detail. They will perform a thorough examination of your ears, nose, throat, and neck using specialized instruments.', 2),
('Are ENT procedures painful?', 'Most ENT procedures are well-tolerated with minimal discomfort. For in-office procedures, we often use topical anesthetics to numb the area. Surgical procedures are performed under local or general anesthesia to ensure your comfort.', 3),
('How do I prepare for ENT surgery?', 'Preparation includes: fasting for 8-12 hours before the procedure, arranging for someone to drive you home, stopping certain medications as advised, avoiding smoking and alcohol beforehand, and following all pre-operative instructions.', 4),
('What''s the recovery time for common ENT procedures?', 'Recovery times vary: Tonsillectomy (10-14 days), Sinus surgery (1-2 weeks), Ear tube placement (24-48 hours), Septoplasty (1-2 weeks), Thyroid surgery (1-2 weeks).', 5);

INSERT INTO appointment_content (section, title, description, display_order) VALUES
('Clinic Appointment', 'In-Clinic Appointment', 'Schedule a visit to our hospital for comprehensive examination and treatment', 1),
('Online Consultation', 'Online Consultation', 'Connect with our specialists remotely for expert advice and guidance', 2);

INSERT INTO logos (logo_type, image_url) VALUES
('main', 'images/logo.png'),
('footer', 'images/logo-footer.png'),
('favicon', 'images/favicon.ico');




-- Create database if not exists
CREATE DATABASE IF NOT EXISTS mediawagon_aura_ent;
USE mediawagon_aura_ent;

-- Table for storing policy sections
CREATE TABLE IF NOT EXISTS policies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    policy_type ENUM('privacy', 'terms') NOT NULL,
    display_order INT DEFAULT 1,
    status ENUM('active', 'draft') DEFAULT 'active',
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_policy_type (policy_type),
    INDEX idx_status (status),
    INDEX idx_display_order (display_order)
);

-- Table for hero section configuration
CREATE TABLE IF NOT EXISTS hero_configuration (
    id INT AUTO_INCREMENT PRIMARY KEY,
    config_key VARCHAR(50) UNIQUE NOT NULL,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(500),
    background_image_type ENUM('preset', 'custom') DEFAULT 'preset',
    background_image_url VARCHAR(500),
    custom_image_data LONGTEXT, -- For storing base64 image data
    custom_image_name VARCHAR(255),
    gradient_overlay VARCHAR(100) DEFAULT 'linear-gradient(rgba(13, 71, 161, 0.9), rgba(21, 101, 192, 0.8))',
    text_color VARCHAR(7) DEFAULT '#e6f7ff',
    shadow_color VARCHAR(7) DEFAULT '#000000',
    overlay_color VARCHAR(7) DEFAULT '#0d47a1',
    hero_height INT DEFAULT 300,
    is_active BOOLEAN DEFAULT TRUE,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_by VARCHAR(100),
    INDEX idx_is_active (is_active)
);

-- Table for preset background images
CREATE TABLE IF NOT EXISTS hero_background_presets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_name VARCHAR(100) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    thumbnail_url VARCHAR(500),
    category VARCHAR(50) DEFAULT 'medical',
    display_order INT DEFAULT 1,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for hero section history/versions
CREATE TABLE IF NOT EXISTS hero_config_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hero_config_id INT,
    title VARCHAR(255),
    subtitle VARCHAR(500),
    background_image_url VARCHAR(500),
    gradient_overlay VARCHAR(100),
    text_color VARCHAR(7),
    shadow_color VARCHAR(7),
    overlay_color VARCHAR(7),
    hero_height INT,
    changed_by VARCHAR(100),
    change_type ENUM('create', 'update', 'delete') DEFAULT 'update',
    change_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hero_config_id) REFERENCES hero_configuration(id) ON DELETE CASCADE,
    INDEX idx_change_timestamp (change_timestamp)
);

-- Insert default hero configuration
INSERT INTO hero_configuration (
    config_key, 
    title, 
    subtitle, 
    background_image_url, 
    gradient_overlay,
    text_color,
    shadow_color,
    overlay_color,
    hero_height,
    is_active
) VALUES (
    'main_hero',
    'Aura ENT Clinic',
    'Privacy Policy & Terms of Service',
    'https://i.pinimg.com/736x/72/9e/04/729e04b18378a22a36031bb65e1ccf0e.jpg',
    'linear-gradient(rgba(13, 71, 161, 0.9), rgba(21, 101, 192, 0.8))',
    '#e6f7ff',
    '#000000',
    '#0d47a1',
    300,
    TRUE
);

-- Insert preset background images
INSERT INTO hero_background_presets (
    image_name, 
    image_url, 
    thumbnail_url, 
    category, 
    display_order
) VALUES
('Medical Office 1', 'https://i.pinimg.com/736x/72/9e/04/729e04b18378a22a36031bb65e1ccf0e.jpg', 'https://i.pinimg.com/236x/72/9e/04/729e04b18378a22a36031bb65e1ccf0e.jpg', 'medical', 1),
('Medical Office 2', 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80', 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 'medical', 2),
('Medical Office 3', 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80', 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 'medical', 3),
('Medical Office 4', 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80', 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 'medical', 4),
('Hospital Interior', 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80', 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 'medical', 5),
('Doctor Consultation', 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80', 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 'medical', 6);

-- Insert initial privacy policy data
INSERT INTO policies (title, content, policy_type, display_order, status) VALUES
('Information We Collect', '<p>We collect the following types of information:</p><ul><li><strong>Personal Identification Information:</strong> Name, date of birth, address, contact details, insurance information, and government-issued identification numbers.</li><li><strong>Health Information:</strong> Medical history, symptoms, examination results, diagnoses, treatment plans, medication records, and test results.</li><li><strong>Financial Information:</strong> Billing details, insurance claims, and payment information.</li><li><strong>Technical Information:</strong> When using our website, we may collect IP addresses, browser type, and browsing behavior through cookies and similar technologies.</li></ul>', 'privacy', 1, 'active'),
('How We Use Your Information', '<p>We use your information for the following purposes:</p><ol><li>To provide, coordinate, and manage your healthcare treatment and services</li><li>To process payments and insurance claims</li><li>To communicate with you about appointments, test results, and treatment plans</li><li>To improve the quality of our services and patient care</li><li>To comply with legal obligations and regulatory requirements</li><li>For internal operations such as data analysis, auditing, and research (with appropriate de-identification)</li></ol>', 'privacy', 2, 'active'),
('Information Sharing and Disclosure', '<p>We may share your information in the following circumstances:</p><ul><li>With healthcare providers involved in your treatment</li><li>With your health insurance provider for payment purposes</li><li>When required by law or legal process</li><li>For public health activities and reporting as required by law</li><li>With business associates who perform services on our behalf under strict confidentiality agreements</li><li>With your explicit authorization for any other purpose not listed here</li></ul>', 'privacy', 3, 'active'),
('Your Rights Regarding Your Health Information', '<p>You have the right to:</p><ul><li>Access and obtain a copy of your health records</li><li>Request corrections to your health information</li><li>Request restrictions on certain uses and disclosures</li><li>Receive an accounting of disclosures of your health information</li><li>Request confidential communications</li><li>File a complaint if you believe your privacy rights have been violated</li></ul>', 'privacy', 4, 'active'),
('Data Security', '<p>We implement appropriate administrative, physical, and technical safeguards to protect your information against unauthorized access, disclosure, alteration, or destruction. These measures include encryption, secure servers, access controls, and regular security assessments.</p>', 'privacy', 5, 'active'),
('Retention of Information', '<p>We retain your health information as required by law and for as long as necessary to fulfill the purposes outlined in this policy, unless a longer retention period is required or permitted by law.</p>', 'privacy', 6, 'active'),
('Changes to This Policy', '<p>We reserve the right to update this privacy policy periodically to reflect changes in our practices or legal requirements. We will notify you of significant changes by posting the updated policy on our website and, where appropriate, through other communication channels.</p>', 'privacy', 7, 'draft');

-- Insert initial terms and conditions data
INSERT INTO policies (title, content, policy_type, display_order, status) VALUES
('Acceptance of Terms', '<p>By accessing or using Aura ENT Clinic''s services, facilities, or website, you acknowledge that you have read, understood, and agree to be bound by these Terms & Conditions. If you do not agree with any part of these terms, you must not use our services.</p>', 'terms', 1, 'active'),
('Services Provided', '<p>Aura ENT Clinic provides comprehensive ENT (Ear, Nose, and Throat) healthcare services including consultations, diagnostic testing, surgical procedures, and specialized treatments. All services are provided by qualified healthcare professionals following established medical standards.</p>', 'terms', 2, 'active'),
('Patient Responsibilities', '<ul><li>Provide accurate and complete information about your health, medications, and medical history</li><li>Follow the treatment plans and instructions provided by your healthcare team</li><li>Keep appointments or provide adequate notice for cancellations</li><li>Respect clinic policies, staff, and other patients</li><li>Assume financial responsibility for services received, including co-payments and deductibles</li></ul>', 'terms', 3, 'active'),
('Financial Policies', '<p>Patients are responsible for all charges not covered by their insurance. Payment is due upon receipt of statement unless prior arrangements have been made. We accept various payment methods including cash, credit cards, and personal checks. Late payments may be subject to additional fees.</p>', 'terms', 4, 'active'),
('Appointment Cancellation Policy', '<p>We require at least 24 hours notice for appointment cancellations. Failure to provide adequate notice may result in a cancellation fee. Repeated missed appointments may lead to termination of the patient-provider relationship.</p>', 'terms', 5, 'active'),
('Website Use', '<p>Our website provides general health information and should not be used as a substitute for professional medical advice, diagnosis, or treatment. Always seek the advice of your physician or other qualified health provider with any questions you may have regarding a medical condition.</p>', 'terms', 6, 'active'),
('Intellectual Property', '<p>All content on the Aura ENT Clinic website, including text, graphics, logos, and images, is the property of Aura ENT Clinic or its content suppliers and is protected by copyright and other intellectual property laws.</p>', 'terms', 7, 'active'),
('Limitation of Liability', '<p>To the fullest extent permitted by law, Aura ENT Clinic shall not be liable for any direct, indirect, incidental, special, or consequential damages resulting from the use or inability to use our services, even if we have been advised of the possibility of such damages.</p>', 'terms', 8, 'active'),
('Changes to Terms', '<p>We reserve the right to modify these Terms & Conditions at any time. Changes will be effective immediately upon posting to our website. Your continued use of our services after changes are posted constitutes your acceptance of the modified terms.</p>', 'terms', 9, 'active'),
('Governing Law', '<p>These Terms & Conditions shall be governed by and construed in accordance with the laws of the state in which Aura ENT Clinic is located, without regard to its conflict of law provisions.</p>', 'terms', 10, 'active');

-- Create a table for audit logs (optional but recommended)
CREATE TABLE IF NOT EXISTS policy_audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    policy_id INT,
    action VARCHAR(50) NOT NULL,
    changed_by VARCHAR(100),
    change_details TEXT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (policy_id) REFERENCES policies(id) ON DELETE SET NULL,
    INDEX idx_changed_at (changed_at)
);

-- Create table for policy versions (optional for version history)
CREATE TABLE IF NOT EXISTS policy_versions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    policy_id INT,
    title VARCHAR(255),
    content TEXT,
    version INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (policy_id) REFERENCES policies(id) ON DELETE CASCADE,
    INDEX idx_policy_version (policy_id, version)
);

-- Create table for site settings (general settings)
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'integer', 'boolean', 'json', 'color') DEFAULT 'string',
    setting_group VARCHAR(50) DEFAULT 'general',
    description VARCHAR(255),
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key),
    INDEX idx_setting_group (setting_group)
);

-- Insert some default site settings
INSERT INTO site_settings (setting_key, setting_value, setting_type, setting_group, description) VALUES
('site_name', 'Aura ENT Clinic', 'string', 'general', 'Website name'),
('contact_email', 'info@auraentclinic.com', 'string', 'contact', 'Primary contact email'),
('contact_phone', '(555) 123-4567', 'string', 'contact', 'Primary contact phone'),
('privacy_email', 'privacy@auraentclinic.com', 'string', 'contact', 'Privacy officer email'),
('terms_email', 'legal@auraentclinic.com', 'string', 'contact', 'Legal department email');

-- Create user table for admin access (if needed)
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('super_admin', 'admin', 'editor') DEFAULT 'editor',
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Insert default admin user (password: admin123 - change this in production!)
INSERT INTO admin_users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@auraentclinic.com', '$2y$10$YourHashedPasswordHere', 'System Administrator', 'super_admin');

-- Create table for file uploads (for custom hero images)
CREATE TABLE IF NOT EXISTS uploaded_files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_name VARCHAR(255) NOT NULL,
    original_name VARCHAR(255),
    file_path VARCHAR(500),
    file_type VARCHAR(50),
    file_size INT,
    mime_type VARCHAR(100),
    upload_type ENUM('hero_background', 'policy_image', 'general') DEFAULT 'general',
    uploaded_by INT,
    is_active BOOLEAN DEFAULT TRUE,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES admin_users(id) ON DELETE SET NULL,
    INDEX idx_upload_type (upload_type),
    INDEX idx_upload_date (upload_date)
);

-- Create table for gradient presets
CREATE TABLE IF NOT EXISTS gradient_presets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    preset_name VARCHAR(50) NOT NULL,
    gradient_value VARCHAR(100) NOT NULL,
    color1 VARCHAR(7),
    color2 VARCHAR(7),
    opacity1 DECIMAL(3,2) DEFAULT 0.9,
    opacity2 DECIMAL(3,2) DEFAULT 0.8,
    display_order INT DEFAULT 1,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default gradient presets
INSERT INTO gradient_presets (preset_name, gradient_value, color1, color2, opacity1, opacity2, display_order) VALUES
('Blue Gradient', 'linear-gradient(rgba(13, 71, 161, 0.9), rgba(21, 101, 192, 0.8))', '#0d47a1', '#1565c0', 0.9, 0.8, 1),
('Green Gradient', 'linear-gradient(rgba(76, 175, 80, 0.9), rgba(56, 142, 60, 0.8))', '#4caf50', '#388e3c', 0.9, 0.8, 2),
('Purple Gradient', 'linear-gradient(rgba(103, 58, 183, 0.9), rgba(81, 45, 168, 0.8))', '#673ab7', '#512da8', 0.9, 0.8, 3),
('Red Gradient', 'linear-gradient(rgba(244, 67, 54, 0.9), rgba(198, 40, 40, 0.8))', '#f44336', '#c62828', 0.9, 0.8, 4),
('Dark Overlay', 'linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5))', '#000000', '#000000', 0.7, 0.5, 5);

-- Create indexes for better performance
CREATE INDEX idx_policies_type_order ON policies(policy_type, display_order);
CREATE INDEX idx_hero_presets_active ON hero_background_presets(is_active, display_order);
CREATE INDEX idx_gradient_presets_active ON gradient_presets(is_active, display_order);


















