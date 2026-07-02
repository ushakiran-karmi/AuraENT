<?php
// index.php - Dynamic Version
require_once 'includes/config.php';

// Fetch data from database
try {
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
    
    // Check if data exists, otherwise use default values
    if (empty($hero_slides)) {
        $hero_slides = [
            [
                'title' => 'Expert ENT Care You Can Trust',
                'description' => 'Compassionate treatment for your ear, nose & throat health with advanced technology and experienced specialists.',
                'image_url' => 'images/hero12.jpg',
                'button1_text' => 'Online consultation',
                'button1_link' => '#appointment',
                'button2_text' => 'Contact us',
                'button2_link' => 'contact.php'
            ],
            [
                'title' => 'Breathe Easy. Hear Clearly. Live Fully.',
                'description' => 'At Aura ENT Clinic, we bring comfort and care to your everyday life with world-class ENT solutions.',
                'image_url' => 'images/hero14.jpg',
                'button1_text' => 'Book an appointment',
                'button1_link' => '#appointment',
                'button2_text' => 'Treatment',
                'button2_link' => '#treatments'
            ],
            [
                'title' => 'Compassionate Care',
                'description' => 'Your health and wellbeing are our highest priority',
                'image_url' => 'images/hero21.jpg',
                'button1_text' => 'Our Services',
                'button1_link' => '#services',
                'button2_text' => 'Consultant',
                'button2_link' => '#doctors'
            ]
        ];
    }
    
    // Add default values for other sections if empty
    if (empty($about_sections)) {
        $about_sections = [
            [
                'title' => 'About Our ENT Speciality Center',
                'description' => 'We are a leading ENT care provider with over 16+ years of experience in treating complex ear, nose and throat conditions with cutting-edge technology and compassionate care.',
                'image_url' => 'images/about.jpg'
            ],
            [
                'title' => 'Our Mission',
                'description' => 'Deliver exceptional ENT care through advanced treatments, personalized approaches, and continuous innovation.',
                'image_url' => ''
            ],
            [
                'title' => 'Our Vision',
                'description' => 'To be the most trusted ENT center recognized for clinical excellence and patient-centered care.',
                'image_url' => ''
            ]
        ];
    }
    
    if (empty($services)) {
        $services = [
            [
                'title' => 'Hearing & Balance',
                'description' => 'Comprehensive hearing evaluations, tinnitus management, and balance disorder treatments.',
                'image_url' => 'images/service1.png',
                'features' => 'Hearing tests,Tinnitus therapy,Vertigo treatment,Hearing aids'
            ],
            [
                'title' => 'Sinus & Allergy',
                'description' => 'Advanced treatments for chronic sinusitis, allergies, and nasal obstruction.',
                'image_url' => 'images/service2.jpg',
                'features' => 'Balloon sinuplasty,Allergy testing,Immunotherapy,Septoplasty'
            ],
            [
                'title' => 'Voice & Swallowing',
                'description' => 'Specialized care for voice disorders, swallowing difficulties, and throat conditions.',
                'image_url' => 'images/ent2.jpg',
                'features' => 'Videostroboscopy,Voice therapy,Swallowing therapy,Laryngeal surgery'
            ],
            [
                'title' => 'Sleep Disorders',
                'description' => 'Diagnosis and treatment of sleep apnea, snoring, and other sleep-related conditions.',
                'image_url' => 'images/ent3.jpg',
                'features' => 'Sleep studies,CPAP management,Snoring solutions,UPPP surgery'
            ],
            [
                'title' => 'Pediatric ENT',
                'description' => 'Specialized care for children\'s ear, nose, and throat conditions.',
                'image_url' => 'images/ent4.png',
                'features' => 'Ear tubes,Tonsillectomy,Adenoidectomy,Hearing screening'
            ],
            [
                'title' => 'Head and Neck Disorders',
                'description' => 'Advanced surgical treatments for thyroid, salivary gland, and neck conditions.',
                'image_url' => 'images/ent5.jpg',
                'features' => 'Thyroid surgery,Thyroglossal cyst,Head and Neck lumps, abscess,Salivary glands disorders'
            ]
        ];
    }
    
    if (empty($doctors)) {
        $doctors = [
            [
                'name' => 'Dr. Lakshmi Sameeri K',
                'specialty' => 'ENT Specialist & Head and Neck Surgeon',
                'qualifications' => 'MBBS,DNB (ENT),DLO',
                'experience' => '16+ Years',
                'phone' => '+918897619810',
                'email' => 'auraentclinic@gmail.com',
                'details' => 'With over 16+ years of experience, Dr. Lakshmi Sameeri K specializes in comprehensive ENT care and advanced head & neck surgical procedures, providing exceptional patient-centered treatment.',
                'image_url' => 'images/doctor.jpg'
            ]
        ];
    }
    
    if (empty($treatments)) {
        $treatments = [
            [
                'title' => 'Nose Blocks',
                'description' => 'Advanced solutions for nasal obstruction including medical management and surgical correction.',
                'image_url' => 'images/tert1.jpg',
                'full_description' => 'Our comprehensive approach to nasal obstruction includes both medical and surgical solutions tailored to your specific condition. We offer the latest techniques in nasal airway improvement.'
            ],
            [
                'title' => 'Foreign Body Removal',
                'description' => 'Safe, painless removal of foreign objects from ear canal or nasal passages.',
                'image_url' => 'images/tert2.jpeg',
                'full_description' => 'We specialize in safe, gentle removal of foreign objects from ears and nasal passages, particularly in children who are most susceptible to these incidents.'
            ],
            [
                'title' => 'Nasal Bleeds',
                'description' => 'Immediate treatment for persistent nosebleeds with advanced techniques.',
                'image_url' => 'images/tert3.jpg',
                'full_description' => 'We provide comprehensive management for nosebleeds ranging from first aid to advanced surgical interventions for recurrent or severe cases.'
            ],
            [
                'title' => 'Tonsil Removal',
                'description' => 'Minimally invasive surgical removal of infected or enlarged tonsils.',
                'image_url' => 'images/tert4.webp',
                'full_description' => 'Tonsillectomy is a common ENT procedure to remove chronically infected or enlarged tonsils that cause breathing problems, swallowing difficulties, or recurrent infections.'
            ],
            [
                'title' => 'Tinnitus Management',
                'description' => 'Modern treatment approaches for ringing or buzzing in the ears.',
                'image_url' => 'images/tert5.jpg',
                'full_description' => 'We offer a comprehensive, multidisciplinary approach to manage tinnitus (ringing in the ears) through various evidence-based therapies and sound treatments.'
            ],
            [
                'title' => 'Sinus Surgery',
                'description' => 'State-of-the-art procedures to open blocked sinuses and restore drainage.',
                'image_url' => 'images/tert6.png',
                'full_description' => 'Our advanced sinus surgery techniques provide relief for chronic sinusitis patients who haven\'t responded to medical treatment, using minimally invasive approaches for faster recovery.'
            ]
        ];
    }
    
    if (empty($testimonials)) {
        $testimonials = [
            [
                'testimonial' => 'Good service By Dr. Lakshmi Sameeri experienced doctor she takes sufficient time to understands the problems of the patients clinic also neat and hygienic',
                'author' => 'sekhar babu',
                'image_url' => 'https://t3.ftcdn.net/jpg/03/67/70/92/360_F_367709239_wWNdUSrtEvG6psATqu1sO9AkKUXALpR8.jpg'
            ],
            [
                'testimonial' => 'Had tinnitus in the right ear which was very disturbing . Doctor gave me lot of confidence . I got complete relief with the treatment . Thanks a lot 🙏',
                'author' => 'satya k sanker',
                'image_url' => ''
            ],
            [
                'testimonial' => 'Decent comfortable atmosphere in the waiting room and neat and fully equipped Examination rooms and soft spoken doctor and satisfying service',
                'author' => 'prabhakar rao saraf',
                'image_url' => ''
            ]
        ];
    }
    
    if (empty($health_tips)) {
        $health_tips = [
            [
                'title' => 'Protecting Your Hearing',
                'description' => 'Learn practical strategies to prevent noise-induced hearing loss and maintain healthy hearing throughout your life.',
                'image_url' => 'images/Hearing.jpg',
                'full_content' => '<h4>Essential Hearing Protection Tips</h4>
                <ul>
                    <li><strong>Limit exposure to loud noises:</strong> Avoid prolonged exposure to sounds above 85 decibels (dB). Use noise-canceling headphones instead of turning up the volume.</li>
                    <li><strong>Use ear protection:</strong> Wear earplugs or earmuffs in noisy environments like concerts, construction sites, or when using loud machinery.</li>
                    <li><strong>Follow the 60/60 rule:</strong> When using headphones, listen at no more than 60% volume for no more than 60 minutes at a time.</li>
                    <li><strong>Keep ears dry:</strong> Moisture can lead to infections. Dry ears thoroughly after swimming or showering.</li>
                    <li><strong>Avoid cotton swabs:</strong> Never insert anything smaller than your elbow into your ear canal. Let ears clean themselves naturally.</li>
                    <li><strong>Get regular check-ups:</strong> Have your hearing tested annually, especially if you work in noisy environments.</li>
                </ul>'
            ],
            [
                'title' => 'Managing Seasonal Allergies',
                'description' => 'Effective ways to reduce allergy symptoms that affect your sinuses, throat and ears during allergy season.',
                'image_url' => 'images/asthma.jpg',
                'full_content' => '<h4>Comprehensive Allergy Management</h4>
                <ul>
                    <li><strong>Monitor pollen counts:</strong> Stay indoors when pollen counts are high, especially on windy days.</li>
                    <li><strong>Use saline nasal rinses:</strong> Rinse nasal passages with saline solution to flush out allergens.</li>
                    <li><strong>Keep windows closed:</strong> Use air conditioning in your home and car during high pollen seasons.</li>
                    <li><strong>Shower before bed:</strong> Remove pollen from your hair and skin to prevent nighttime symptoms.</li>
                    <li><strong>Consider immunotherapy:</strong> For severe allergies, ask your ENT about allergy shots or sublingual drops.</li>
                    <li><strong>Use HEPA filters:</strong> High-efficiency particulate air filters can remove allergens from your home environment.</li>
                </ul>'
            ],
            [
                'title' => 'Vocal Health for Professionals',
                'description' => 'Essential tips for teachers, singers, and public speakers to maintain optimal vocal health and prevent strain.',
                'image_url' => 'images/Vocal.jpg',
                'full_content' => '<h4>Professional Voice Care Strategies</h4>
                <ul>
                    <li><strong>Stay hydrated:</strong> Drink plenty of water to keep vocal cords lubricated (8-10 glasses daily).</li>
                    <li><strong>Practice proper breathing:</strong> Use diaphragmatic breathing to support your voice without strain.</li>
                    <li><strong>Warm up your voice:</strong> Do vocal exercises before extended use, just as athletes warm up muscles.</li>
                    <li><strong>Avoid throat clearing:</strong> Instead, sip water or swallow hard to clear irritation.</li>
                    <li><strong>Limit caffeine and alcohol:</strong> These can dry out vocal cords and affect voice quality.</li>
                    <li><strong>Rest your voice:</strong> Schedule regular voice breaks throughout the day, especially after heavy use.</li>
                </ul>'
            ]
        ];
    }
    
    if (empty($faqs)) {
        $faqs = [
            [
                'question' => 'When should I see an ENT specialist?',
                'answer' => 'You should consider seeing an ENT specialist if you experience persistent symptoms such as chronic sinus infections, hearing loss, dizziness, recurring sore throats, difficulty swallowing, voice changes, or neck masses that last more than two weeks. Other reasons include frequent nosebleeds, nasal obstruction, ringing in the ears, or any head and neck concerns that aren\'t improving with primary care treatment.'
            ],
            [
                'question' => 'What should I expect during my first ENT visit?',
                'answer' => 'During your first visit, the ENT specialist will review your medical history and symptoms in detail. They will perform a thorough examination of your ears, nose, throat, and neck using specialized instruments. This may include looking in your ears with an otoscope, examining your nasal passages with a nasal speculum, or using a small mirror to view your throat and vocal cords. Depending on your symptoms, additional tests like hearing tests, nasal endoscopy, or imaging studies may be recommended.'
            ],
            [
                'question' => 'Are ENT procedures painful?',
                'answer' => 'Most ENT procedures are well-tolerated with minimal discomfort. For in-office procedures, we often use topical anesthetics to numb the area. Surgical procedures are performed under local or general anesthesia to ensure your comfort. Post-procedure discomfort is typically mild to moderate and can be managed with prescribed medications. Our team will provide detailed information about what to expect for your specific procedure.'
            ],
            [
                'question' => 'How do I prepare for ENT surgery?',
                'answer' => 'Preparation depends on the specific surgery, but general guidelines include: fasting for 8-12 hours before the procedure, arranging for someone to drive you home, stopping certain medications as advised by your doctor, avoiding smoking and alcohol beforehand, and following all pre-operative instructions provided by your surgical team. We provide detailed personalized instructions during your pre-operative visit.'
            ],
            [
                'question' => 'What\'s the recovery time for common ENT procedures?',
                'answer' => 'Recovery times vary: Tonsillectomy (10-14 days), Sinus surgery (1-2 weeks for initial recovery, full healing in 4-6 weeks), Ear tube placement (24-48 hours), Septoplasty (1-2 weeks), Thyroid surgery (1-2 weeks). Most patients can return to light activities within a few days and gradually resume normal activities as tolerated. Your doctor will provide specific guidance based on your procedure and individual healing process.'
            ]
        ];
    }
    
    if (empty($gallery_items)) {
        $gallery_items = [
            [
                'title' => 'Modern ENT Clinic',
                'description' => 'Our state-of-the-art examination rooms equipped with the latest diagnostic technology',
                'image_url' => 'https://www.harleystreetent.com/sites/default/files/s3fs-public/clinic-min.png'
            ],
            [
                'title' => 'Hearing Tests',
                'description' => 'Comprehensive hearing evaluations for patients of all ages in our soundproof booths',
                'image_url' => 'https://www.hearsaywell.com/img/gallery/hearing-testing-3.jpg'
            ],
            [
                'title' => 'Surgical Suite',
                'description' => 'Advanced surgical procedures performed by our expert ENT surgeons with precision instruments',
                'image_url' => 'https://as2.ftcdn.net/jpg/02/40/12/95/1000_F_240129520_vM3noZtOu3t9nRzTrB0Pgt1DlYVyC6Qy.jpg'
            ],
            [
                'title' => 'Neck Examination',
                'description' => 'Specialized evaluation for head and neck conditions with ultrasound guidance',
                'image_url' => 'https://silverstreakhospital.com/wp-content/uploads/2024/06/ENT_Regular-Routine-Examination-in-ENT-Head-Neck.webp'
            ],
            [
                'title' => 'Voice Therapy',
                'description' => 'Specialized treatment for voice disorders and speech difficulties with our speech pathologists',
                'image_url' => 'https://www.mhfkolkata.com/wp-content/uploads/speech-5-1080x565.jpg'
            ],
            [
                'title' => 'Sleep Study',
                'description' => 'Comprehensive evaluation for sleep apnea and other sleep disorders in our comfortable sleep lab',
                'image_url' => 'https://www.neurologysleepcentre.com/images/lavel1.jpeg'
            ]
        ];
    }
    
    if (empty($appointment_sections)) {
        $appointment_sections = [
            [
                'title' => 'In-Clinic Appointment',
                'description' => 'Schedule a visit to our hospital for comprehensive examination and treatment'
            ],
            [
                'title' => 'Online Consultation',
                'description' => 'Connect with our specialists remotely for expert advice and guidance'
            ]
        ];
    }
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    // Set empty arrays if database error
    $hero_slides = $services = $treatments = $testimonials = $health_tips = $faqs = $gallery_items = $about_sections = $doctors = $appointment_sections = [];
    
    // Set default values for all sections
    $hero_slides = [
        [
            'title' => 'Expert ENT Care You Can Trust',
            'description' => 'Compassionate treatment for your ear, nose & throat health with advanced technology and experienced specialists.',
            'image_url' => 'images/hero12.jpg',
            'button1_text' => 'Online consultation',
            'button1_link' => '#appointment',
            'button2_text' => 'Contact us',
            'button2_link' => 'contact.php'
        ],
        [
            'title' => 'Breathe Easy. Hear Clearly. Live Fully.',
            'description' => 'At Aura ENT Clinic, we bring comfort and care to your everyday life with world-class ENT solutions.',
            'image_url' => 'images/hero14.jpg',
            'button1_text' => 'Book an appointment',
            'button1_link' => '#appointment',
            'button2_text' => 'Treatment',
            'button2_link' => '#treatments'
        ],
        [
            'title' => 'Compassionate Care',
            'description' => 'Your health and wellbeing are our highest priority',
            'image_url' => 'images/hero21.jpg',
            'button1_text' => 'Our Services',
            'button1_link' => '#services',
            'button2_text' => 'Consultant',
            'button2_link' => '#doctors'
        ]
    ];
    
    $about_sections = [
        [
            'title' => 'About Our ENT Speciality Center',
            'description' => 'We are a leading ENT care provider with over 16+ years of experience in treating complex ear, nose and throat conditions with cutting-edge technology and compassionate care.',
            'image_url' => 'images/about.jpg'
        ],
        [
            'title' => 'Our Mission',
            'description' => 'Deliver exceptional ENT care through advanced treatments, personalized approaches, and continuous innovation.',
            'image_url' => ''
        ],
        [
            'title' => 'Our Vision',
            'description' => 'To be the most trusted ENT center recognized for clinical excellence and patient-centered care.',
            'image_url' => ''
        ]
    ];
    
    $services = [
        [
            'title' => 'Hearing & Balance',
            'description' => 'Comprehensive hearing evaluations, tinnitus management, and balance disorder treatments.',
            'image_url' => 'images/service1.png',
            'features' => 'Hearing tests,Tinnitus therapy,Vertigo treatment,Hearing aids'
        ]
    ];
    
    $doctors = [
        [
            'name' => 'Dr. Lakshmi Sameeri K',
            'specialty' => 'ENT Specialist & Head and Neck Surgeon',
            'qualifications' => 'MBBS,DNB (ENT),DLO',
            'experience' => '16+ Years',
            'phone' => '+918897619810',
            'email' => 'auraentclinic@gmail.com',
            'details' => 'With over 16+ years of experience, Dr. Lakshmi Sameeri K specializes in comprehensive ENT care and advanced head & neck surgical procedures, providing exceptional patient-centered treatment.',
            'image_url' => 'images/doctor.jpg'
        ]
    ];
    
    $treatments = [
        [
            'title' => 'Nose Blocks',
            'description' => 'Advanced solutions for nasal obstruction including medical management and surgical correction.',
            'image_url' => 'images/tert1.jpg',
            'full_description' => 'Our comprehensive approach to nasal obstruction includes both medical and surgical solutions tailored to your specific condition. We offer the latest techniques in nasal airway improvement.'
        ]
    ];
    
    $testimonials = [
        [
            'testimonial' => 'Good service By Dr. Lakshmi Sameeri experienced doctor she takes sufficient time to understands the problems of the patients clinic also neat and hygienic',
            'author' => 'sekhar babu',
            'image_url' => 'https://t3.ftcdn.net/jpg/03/67/70/92/360_F_367709239_wWNdUSrtEvG6psATqu1sO9AkKUXALpR8.jpg'
        ]
    ];
    
    $health_tips = [
        [
            'title' => 'Protecting Your Hearing',
            'description' => 'Learn practical strategies to prevent noise-induced hearing loss and maintain healthy hearing throughout your life.',
            'image_url' => 'images/Hearing.jpg'
        ]
    ];
    
    $faqs = [
        [
            'question' => 'When should I see an ENT specialist?',
            'answer' => 'You should consider seeing an ENT specialist if you experience persistent symptoms such as chronic sinus infections, hearing loss, dizziness, recurring sore throats, difficulty swallowing, voice changes, or neck masses that last more than two weeks.'
        ]
    ];
    
    $gallery_items = [
        [
            'title' => 'Modern ENT Clinic',
            'description' => 'Our state-of-the-art examination rooms equipped with the latest diagnostic technology',
            'image_url' => 'https://www.harleystreetent.com/sites/default/files/s3fs-public/clinic-min.png'
        ]
    ];
    
    $appointment_sections = [
        [
            'title' => 'In-Clinic Appointment',
            'description' => 'Schedule a visit to our hospital for comprehensive examination and treatment'
        ],
        [
            'title' => 'Online Consultation',
            'description' => 'Connect with our specialists remotely for expert advice and guidance'
        ]
    ];
}
?>

<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURA ENT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Global Styles */
        :root {
            --primary: #f3f3f4ff;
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
            background-color: var(--light-gray);
            overflow-x: hidden;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        section {
            padding: 80px 0;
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
        
        .btn-accent {
            background: var(--accent);
            box-shadow: 0 4px 15px rgba(255, 126, 95, 0.2);
        }
        
        .btn-accent:hover {
            background: #ff6a45;
        }
        
        /* About Section */
        .about {
            padding: 100px 0;
            background: #f8fafc;
        }

        .about-wrapper {
            display: flex;
            height: 600px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        }

        /* Left Side - Full Height Image */
        .about-image {
            flex: 1;
            position: relative;
            min-height: 500px;
        }

        .about-image img {
            width: 100%;
            height: 70%;
            object-fit: cover;
            display: block;
        }

        .experience-badge {
            position: absolute;
            bottom: 40px;
            left: 40px;
            background: rgba(49, 130, 206, 0.9);
            color: white;
            padding: 20px 25px;
            border-radius: 8px;
            text-align: center;
        }

        .experience-badge span {
            font-size: 2.8rem;
            font-weight: 700;
            display: block;
            line-height: 1;
        }

        .experience-badge p {
            margin: 5px 0 0;
            font-size: 1rem;
            font-weight: 500;
        }

        /* Right Side - Content */
        .about-content {
            flex: 1;
            padding: 60px;
            background: white;
            overflow-y: auto;
        }

        .about-content h2 {
            font-size: 2.4rem;
            color: #2d3748;
            margin-bottom: 20px;
        }

        .intro-text {
            color: #4a5568;
            font-size: 1.1rem;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        /* Mission/Vision */
        .mission-vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 35px 0;
        }

        .mv-box {
            background: #f7fafc;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid #3182ce;
            transition: transform 0.3s;
        }

        .mv-box:hover {
            transform: translateY(-5px);
        }

        .mv-box i {
            color: #3182ce;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .mv-box h3 {
            color: #2d3748;
            font-size: 1.3rem;
            margin-bottom: 12px;
        }

        .mv-box p {
            color: #718096;
            font-size: 1rem;
            line-height: 1.6;
        }

        /* Features */
        .features {
            margin: 40px 0;
        }

        .feature {
            display: flex;
            align-items: flex-start;
            margin-bottom: 25px;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: #ebf5ff;
            color: #3182ce;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .feature-text h4 {
            color: #2d3748;
            font-size: 1.2rem;
            margin-bottom: 8px;
        }

        .feature-text p {
            color: #718096;
            font-size: 1rem;
            line-height: 1.6;
        }

        /* Buttons */
        .cta-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 30px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 1rem;
            display: inline-block;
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

        .btn-outline {
            background: white;
            color: #3182ce;
            border: 2px solid #3182ce;
        }

        .btn-outline:hover {
            background: #ebf5ff;
            transform: translateY(-3px);
        }

        /* Stats Section */
        .stats {
            background: var(--light-blue);
            padding: 80px 0;
            text-align: center;
        }
        
        .stats-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 50px;
        }
        
        .stat-item {
            flex: 1;
            min-width: 200px;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }
        
        .stat-item:hover {
            transform: translateY(-10px);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .stat-title {
            font-size: 1.2rem;
            color: var(--dark);
        }
        
        /* Section Header */
        .section-header {
            text-align: center;
            margin-bottom: 50px;
            padding-top: 30px;
        }
        
        .section-header h2 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-header h2::after {
            content: '';
            position: absolute;
            width: 60px;
            height: 3px;
            background: var(--primary);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .section-subtitle {
            font-size: 1.1rem;
            color: #666;
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Services Section */
        .services {
            padding: 100px 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #f2f3f5ff 100%);
            position: relative;
            overflow: hidden;
        }

        .services::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="%23e9ecef" opacity="0.05"><circle cx="25" cy="25" r="5"/><circle cx="75" cy="75" r="5"/><circle cx="75" cy="25" r="5"/><circle cx="25" cy="75" r="5"/></svg>');
            background-size: 100px 100px;
            z-index: 0;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            padding: 20px 0;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.4s ease;
            display: flex;
            flex-direction: column;
            position: relative;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .service-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-image {
            height: 350px;
            overflow: hidden;
            position: relative;
        }

        .service-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s ease;
        }

        .service-card:hover .service-image img {
            transform: scale(1.1);
        }

        .service-content {
            padding: 30px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            background: white;
            position: relative;
        }

        .service-content h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #2c3e50;
            position: relative;
            padding-bottom: 10px;
        }

        .service-content h3::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--secondary);
            border-radius: 3px;
        }

        .service-content p {
            margin-bottom: 20px;
            color: #6c757d;
            line-height: 1.6;
        }

        .service-features {
            margin-bottom: 25px;
            list-style-type: none;
            flex-grow: 1;
        }

        .service-features li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 10px;
            color: #495057;
            line-height: 1.5;
        }

        .service-features li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 5px;
            width: 16px;
            height: 16px;
            background-color: var(--primary);
            mask-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23000"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>');
            mask-repeat: no-repeat;
            mask-position: center;
            background-size: contain;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 25px;
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-top: auto;
        }

        .btn-outline svg {
            width: 18px;
            height: 18px;
            margin-left: 8px;
            transition: transform 0.3s ease;
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-outline:hover svg {
            transform: translateX(3px);
        }

        /* Treatments Section */
        .treatments {
            padding: 100px 0;
            background: #f8fafc;
            position: relative;
        }

        .treatments-scroll-container {
            position: relative;
            padding: 0 40px;
        }

        .treatments-scroll {
            overflow-x: auto;
            padding-bottom: 30px;
            scrollbar-width: none;
            -ms-overflow-style: none;
            scroll-behavior: smooth;
        }

        .treatments-scroll::-webkit-scrollbar {
            display: none;
        }

        .treatments-grid {
            display: flex;
            gap: 30px;
            padding: 10px 5px;
            width: max-content;
            transition: transform 0.3s ease;
        }

        .treatment-card {
            width: 320px;
            flex-shrink: 0;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        @media (max-width: 768px) {
            .treatment-card {
                width: 280px;
            }
        }

        .treatment-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .treatment-image {
            height: 200px;
            overflow: hidden;
        }

        .treatment-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .treatment-card:hover .treatment-image img {
            transform: scale(1.1);
        }

        .treatment-content {
            padding: 25px;
            text-align: center;
        }

        .treatment-content h3 {
            color: #2c3e50;
            font-size: 1.4rem;
            margin-bottom: 15px;
        }

        .treatment-content p {
            color: #718096;
            margin-bottom: 20px;
            line-height: 1.6;
            font-size: 1rem;
        }

        .treatment-btn {
            display: inline-block;
            padding: 10px 25px;
            background: #3182ce;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .treatment-btn:hover {
            background: #2b6cb0;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(49, 130, 206, 0.3);
        }

        .scroll-hint {
            text-align: center;
            margin-top: 30px;
            color: #3182ce;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .scroll-hint i {
            animation: bounce 2s infinite;
        }

        .scroll-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            z-index: 10;
            transition: all 0.3s;
            border: none;
            color: var(--primary);
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .scroll-arrow {
                width: 36px;
                height: 36px;
                font-size: 0.9rem;
            }
        }

        .scroll-arrow:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-50%) scale(1.1);
        }

        .scroll-arrow.left {
            left: 0;
        }

        .scroll-arrow.right {
            right: 0;
        }

        .scroll-arrow.disabled {
            opacity: 0.3;
            cursor: not-allowed;
            pointer-events: none;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(0); }
            40% { transform: translateX(-5px); }
            60% { transform: translateX(-3px); }
        }
        
        /* Doctor Profile Section */
        .doctor-profile {
            padding: 80px 0;
            background: #f8fafc;
        }

        .profile-container {
            display: flex;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .doctor-image {
            flex: 1;
            position: relative;
            min-height: 500px;
        }

        .doctor-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .doctor-details {
            flex: 1;
            padding: 40px;
        }

        .doctor-details h1 {
            font-size: 2.2rem;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .specialty {
            color: #3182ce;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: block;
        }

        .qualification-badge {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .qualification-badge span {
            background: #ebf5ff;
            color: #3182ce;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .profile-section {
            margin-bottom: 30px;
        }

        .profile-section h3 {
            color: #2c3e50;
            font-size: 1.3rem;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #ebf5ff;
        }

        .profile-section p {
            color: #4a5568;
            line-height: 1.7;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .detail-item i {
            font-size: 1.2rem;
            color: #3182ce;
            width: 40px;
            height: 40px;
            background: #ebf5ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .detail-label {
            display: block;
            font-size: 0.85rem;
            color: #718096;
            margin-bottom: 3px;
        }

        .detail-value {
            display: block;
            font-size: 1rem;
            color: #2d3748;
            font-weight: 500;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .whatsapp-btn {
            background: #25D366;
            color: white;
        }

        .whatsapp-btn:hover {
            background: #128C7E;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
        }

        .appointment-btn {
            background: #3182ce;
            color: white;
        }

        .appointment-btn:hover {
            background: #2b6cb0;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(49, 130, 206, 0.3);
        }

        /* Testimonials Section */
        .testimonials {
            background: #f8fafc;
            padding: 80px 0;
            position: relative;
        }

        .testimonial-slider {
            max-width: 800px;
            margin: 50px auto 0;
            position: relative;
        }

        .testimonial {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.05);
            text-align: center;
            display: none;
        }

        .testimonial.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        .testimonial-text {
            font-size: 1.1rem;
            font-style: italic;
            color: #555;
            margin-bottom: 30px;
            position: relative;
            line-height: 1.8;
        }

        .testimonial-text::before,
        .testimonial-text::after {
            content: '"';
            font-size: 3rem;
            color: #3182ce;
            opacity: 0.3;
            position: absolute;
        }

        .testimonial-text::before {
            top: -20px;
            left: -15px;
        }

        .testimonial-text::after {
            bottom: -40px;
            right: -15px;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .author-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
        }

        .author-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-info h4 {
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 1.2rem;
        }

        .author-info p {
            color: #777;
            font-size: 0.9rem;
        }

        .testimonial-nav {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }

        .testimonial-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ddd;
            cursor: pointer;
            transition: all 0.3s;
        }

        .testimonial-dot.active {
            background: #3182ce;
            transform: scale(1.2);
        }

        /* Health Tips Section */
        .health-tips {
            background: white;
            padding: 80px 0;
        }

        .tips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .tip-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .tip-card:hover {
            transform: translateY(-10px);
        }

        .tip-img {
            height: 200px;
            overflow: hidden;
        }

        .tip-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .tip-card:hover .tip-img img {
            transform: scale(1.05);
        }

        .tip-content {
            padding: 25px;
        }

        .tip-content h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .tip-content p {
            color: #555;
            margin-bottom: 20px;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .read-more {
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

        .read-more i {
            margin-left: 5px;
            transition: transform 0.3s;
            font-size: 0.8rem;
        }

        .read-more:hover {
            color: #2b6cb0;
        }

        .read-more:hover i {
            transform: translateX(5px);
        }

        /* Health Tip Modals */
        .health-tip-modal {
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

        .health-tip-modal .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 30px;
            border-radius: 12px;
            width: 80%;
            max-width: 800px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: modalopen 0.4s;
        }

        .tip-details {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }

        .tip-image {
            flex: 1;
        }

        .tip-image img {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 8px;
        }

        .tip-text {
            flex: 2;
        }

        .tip-text h4 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .tip-text ul {
            list-style: none;
            padding: 0;
        }

        .tip-text li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 15px;
            color: #4a5568;
            line-height: 1.6;
        }

        .tip-text li:before {
            content: "\f058";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            left: 0;
            color: #3182ce;
        }
        
        /* Appointment Section */
        .appointment {
            background: white;
            padding: 80px 0;
            position: relative;
        }

        .appointment h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
            font-size: 2.5rem;
        }

        .appointment-tabs {
            display: flex;
            justify-content: center;
            margin: 40px 0 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .tab-btn {
            padding: 12px 30px;
            margin: 0 10px;
            background: transparent;
            border: none;
            border-bottom: 3px solid transparent;
            font-size: 1.1rem;
            font-weight: 600;
            color: #718096;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }

        .tab-btn.active {
            color: #3182ce;
            border-bottom-color: #3182ce;
        }

        .tab-btn:not(.active):hover {
            color: #2c5282;
        }

        .appointment-content {
            display: flex;
            flex-direction: row;
            gap: 30px;
            margin-top: 30px;
        }

        .appointment-forms {
            position: relative;
            min-height: 600px;
            flex: 1;
        }

        .appointment-form {
            background: #f8fafc;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
        }

        .appointment-form.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            position: relative;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h3 {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #718096;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2d3748;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: #3182ce;
            box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.2);
        }

        .form-submit {
            width: 100%;
            padding: 15px;
            background: #3182ce;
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
            background: #2b6cb0;
            box-shadow: 0 5px 15px rgba(49, 130, 206, 0.3);
        }

        .btn-accent {
            background: #38a169;
        }

        .btn-accent:hover {
            background: #2f855a;
            box-shadow: 0 5px 15px rgba(56, 161, 105, 0.3);
        }

        .appointment-map {
            flex: 1;
            background: #f8fafc;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .appointment-map h3 {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .map-container {
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .location-info {
            padding: 15px;
        }

        .location-info p {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            color: #4a5568;
        }

        .location-info i {
            margin-right: 10px;
            color: #3182ce;
            width: 20px;
            text-align: center;
        }

        /* Responsive styles for appointment section */
        @media (max-width: 992px) {
            .appointment-content {
                flex-direction: column;
                gap: 40px;
            }
            
            .appointment-forms,
            .appointment-map {
                width: 100%;
            }
            
            .appointment-map {
                margin-top: 0;
            }
        }

        @media (max-width: 768px) {
            .appointment-tabs {
                flex-direction: column;
                align-items: center;
                border-bottom: none;
            }
            
            .tab-btn {
                width: 100%;
                max-width: 300px;
                margin: 5px 0;
                text-align: center;
                border-bottom: none;
                border-left: 3px solid transparent;
                padding: 15px 20px;
            }
            
            .tab-btn.active {
                border-bottom: none;
                border-left-color: #3182ce;
                background-color: rgba(49, 130, 206, 0.1);
            }
            
            .appointment-form {
                padding: 25px 20px;
            }
            
            .appointment-map {
                padding: 20px;
            }
            
            .map-container {
                height: 300px;
            }
        }

        @media (max-width: 576px) {
            .appointment {
                padding: 60px 0;
            }
            
            .appointment h2 {
                font-size: 2rem;
            }
            
            .appointment-form {
                padding: 20px 15px;
            }
            
            .form-header h3 {
                font-size: 1.5rem;
            }
            
            .location-info p {
                font-size: 0.9rem;
            }
        }

        /* FAQ Section */
        .faq {
            background: var(--light-blue);
            padding: 80px 0;
        }
        
        .faq-container {
            max-width: 800px;
            margin: 50px auto 0;
        }
        
        .faq-item {
            margin-bottom: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            background: white;
        }
        
        .faq-question {
            padding: 20px;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s;
        }
        
        .faq-question:hover {
            background: #f0f0f0;
        }
        
        .faq-question i {
            transition: transform 0.3s;
        }
        
        .faq-question.active i {
            transform: rotate(180deg);
        }
        
        .faq-answer {
            background: white;
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }
        
        .faq-answer.active {
            padding: 20px;
            max-height: 500px;
        }
        
        .faq-answer p {
            color: #555;
            font-size: 0.95rem;
        }
        
        /* Floating Buttons */
        .float-btn {
            position: fixed;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 999;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .float-btn:hover {
            transform: scale(1.1);
            text-decoration: none;
        }
        
        .whatsapp-float {
            background: #25D366;
            bottom: 30px;
            right: 30px;
        }
        
        .instagram-float {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
            bottom: 100px;
            right: 30px;
        }
        
        .call-float {
            background: var(--primary);
            bottom: 170px;
            right: 30px;
        }

        /* Treatment Modals */
        .treatment-modal {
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
            border-radius: 12px;
            width: 80%;
            max-width: 800px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: modalopen 0.4s;
        }

        @keyframes modalopen {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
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
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        .modal-header img {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 8px;
        }

        .modal-body {
            padding: 0 20px;
        }

        .modal-body h4 {
            color: #3182ce;
            margin-bottom: 15px;
            font-size: 1.4rem;
        }

        .modal-body p {
            color: #4a5568;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .treatment-details {
            display: flex;
            gap: 30px;
            margin: 30px 0;
        }

        .detail-column {
            flex: 1;
        }

        .detail-column h5 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }

        .detail-column ul {
            list-style: none;
            padding: 0;
        }

        .detail-column li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 10px;
            color: #4a5568;
        }

        .detail-column li:before {
            content: "\f00c";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            left: 0;
            color: #3182ce;
        }

        .modal-footer {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .btn-primary {
            background: #3182ce;
            color: white;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: #2b6cb0;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(49, 130, 206, 0.3);
        }

        .btn-outline {
            background: transparent;
            color: #3182ce;
            border: 2px solid #3182ce;
            padding: 10px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-outline:hover {
            background: #ebf5ff;
        }

        /* Gallery Section */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }
        
        .gallery-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            height: 250px;
            background: linear-gradient(135deg, #3498db, #2c3e50);
        }
        
        .gallery-item:hover {
            transform: translateY(-5px);
        }
        
        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            color: white;
            padding: 20px;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }
        
        .gallery-overlay h3 {
            margin-bottom: 8px;
            font-size: 1.3rem;
            color: white;
        }
        
        .gallery-overlay p {
            font-size: 0.9rem;
            opacity: 0.9;
            color: white;
        }
        
        /* Hero Section */
        .hero-section {
            position: relative;
            width: 100%;
            height: 120vh;
            overflow: hidden;
        }

        .slides-container {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .slide {
            position: absolute;
            width: 100%;
            height: 96%;
            opacity: 0;
            transition: opacity 1s ease;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .slide.active {
            opacity: 1;
        }

        .slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
        }

        .slide-content {
            position: relative;
            z-index: 2;
            color: white;
            text-align: center;
            max-width: 800px;
            padding: 0 20px;
        }

        .slide-content h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            color: white;
        }

        .slide-content p {
            font-size: 1.5rem;
            margin-bottom: 30px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
            color: white;
        }

        .cta-button {
            display: inline-block;
            background: #2a7cc7;
            color: white;
            padding: 15px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            margin: 5px 10px;
        }

        .cta-button:hover {
            background: #1c6cb7;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
        }

        .indicators {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            z-index: 5;
        }

        .indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            margin: 0 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .indicator.active {
            background: white;
            transform: scale(1.2);
        }

        .navigation {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 5;
            transform: translateY(-50%);
        }

        .nav-btn {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .nav-btn:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .about-wrapper {
                flex-direction: column;
                height: auto;
            }
            
            .about-image {
                height: 400px;
            }
            
            .about-content {
                padding: 40px;
            }
            
            .mission-vision {
                grid-template-columns: 1fr;
            }
            
            .profile-container {
                flex-direction: column;
            }
            
            .doctor-image {
                min-height: 400px;
            }
            
            .details-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            section {
                padding: 60px 0;
            }
            
            h2 {
                font-size: 2rem;
            }
            
            .slide-content h1 {
                font-size: 2.2rem;
            }
            
            .slide-content p {
                font-size: 1.1rem;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
            }
            
            .float-btn {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
            
            .whatsapp-float {
                bottom: 20px;
                right: 20px;
            }
            
            .instagram-float {
                bottom: 80px;
                right: 20px;
            }
            
            .call-float {
                bottom: 140px;
                right: 20px;
            }
        }
        
        @media (max-width: 576px) {
            section {
                padding: 50px 0;
            }
            
            h2 {
                font-size: 1.8rem;
            }
            
            .slide-content h1 {
                font-size: 1.8rem;
            }
            
            .slide-content p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<!-- Hero Section -->
<section class="hero-section">
    <div class="slides-container">
        <?php foreach ($hero_slides as $index => $slide): ?>
        <div class="slide <?php echo $index === 0 ? 'active' : ''; ?>" style="background-image: url('<?php echo htmlspecialchars($slide['image_url']); ?>');">
            <div class="slide-content">
                <h1><?php echo htmlspecialchars($slide['title']); ?></h1>
                <p><?php echo htmlspecialchars($slide['description']); ?></p>
                <?php if (!empty($slide['button1_text'])): ?>
                <a href="<?php echo htmlspecialchars($slide['button1_link']); ?>" class="cta-button"><?php echo htmlspecialchars($slide['button1_text']); ?></a>
                <?php endif; ?>
                <?php if (!empty($slide['button2_text'])): ?>
                <a href="<?php echo htmlspecialchars($slide['button2_link']); ?>" class="cta-button"><?php echo htmlspecialchars($slide['button2_text']); ?></a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="navigation">
        <div class="nav-btn prev-btn">
            <i class="fas fa-chevron-left"></i>
        </div>
        <div class="nav-btn next-btn">
            <i class="fas fa-chevron-right"></i>
        </div>
    </div>
    
    <div class="indicators">
        <?php foreach ($hero_slides as $index => $slide): ?>
        <div class="indicator <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>"></div>
        <?php endforeach; ?>
    </div>
</section>

<!-- About Section -->
<section class="about" id="about">
    <div class="container">
        <div class="about-wrapper">
            <!-- Left Side - Full Height Image -->
            <div class="about-image">
                <img src="<?php echo !empty($about_sections[0]['image_url']) ? htmlspecialchars($about_sections[0]['image_url']) : 'images/about.jpg'; ?>" alt="ENT Specialist">
                <div class="experience-badge">
                    <span>16+</span>
                    <p>Years Experience</p>
                </div>
            </div>
            
            <!-- Right Side - Content -->
            <div class="about-content">
                <?php if (!empty($about_sections[0])): ?>
                <h2><?php echo htmlspecialchars($about_sections[0]['title']); ?></h2>
                <p class="intro-text"><?php echo htmlspecialchars($about_sections[0]['description']); ?></p>
                <?php else: ?>
                <h2>About Our ENT Speciality Center</h2>
                <p class="intro-text">We are a leading ENT care provider with over 16+ years of experience in treating complex ear, nose and throat conditions with cutting-edge technology and compassionate care.</p>
                <?php endif; ?>
                
                <div class="mission-vision">
                    <?php if (!empty($about_sections[1])): ?>
                    <div class="mv-box">
                        <i class="fas fa-bullseye"></i>
                        <h3><?php echo htmlspecialchars($about_sections[1]['title']); ?></h3>
                        <p><?php echo htmlspecialchars($about_sections[1]['description']); ?></p>
                    </div>
                    <?php else: ?>
                    <div class="mv-box">
                        <i class="fas fa-bullseye"></i>
                        <h3>Our Mission</h3>
                        <p>Deliver exceptional ENT care through advanced treatments, personalized approaches, and continuous innovation.</p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($about_sections[2])): ?>
                    <div class="mv-box">
                        <i class="fas fa-eye"></i>
                        <h3><?php echo htmlspecialchars($about_sections[2]['title']); ?></h3>
                        <p><?php echo htmlspecialchars($about_sections[2]['description']); ?></p>
                    </div>
                    <?php else: ?>
                    <div class="mv-box">
                        <i class="fas fa-eye"></i>
                        <h3>Our Vision</h3>
                        <p>To be the most trusted ENT center recognized for clinical excellence and patient-centered care.</p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="features">
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Expert Specialist</h4>
                            <p>Board-certified ENT surgeon with specialized training in all subspecialties.</p>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Advanced Technology</h4>
                            <p>State-of-the-art diagnostic and surgical equipment for precise treatments.</p>
                        </div>
                    </div>
                </div>
                
                <div class="cta-buttons">
                    <a href="#services" class="btn btn-primary">Our Services</a>
                    <a href="#appointment" class="btn btn-outline">Book Appointment</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats">
    <div class="container">
        <h2>Our Achievements</h2>
        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-number">25,000+</div>
                <div class="stat-title">Patients Treated</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-title">Success Rate</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">16+</div>
                <div class="stat-title">Years Experience</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">50+</div>
                <div class="stat-title">Types of Procedures</div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services" id="services">
    <div class="container">
        <div class="section-header">
            <h2>Advanced ENT Solutions</h2>
            <p class="section-subtitle">Precision treatments for ear, nose and throat conditions with compassionate care</p>
        </div>

        <div class="services-grid">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
                <div class="service-card">
                    <div class="service-image">
                        <img src="<?php echo htmlspecialchars($service['image_url']); ?>" alt="<?php echo htmlspecialchars($service['title']); ?>">
                    </div>
                    <div class="service-content">
                        <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                        <p><?php echo htmlspecialchars($service['description']); ?></p>
                        
                        <?php if (!empty($service['features'])): ?>
                        <ul class="service-features">
                            <?php 
                            $features = explode(',', $service['features']);
                            foreach ($features as $feature): 
                                $feature = trim($feature);
                                if (!empty($feature)):
                            ?>
                            <li><?php echo htmlspecialchars($feature); ?></li>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </ul>
                        <?php endif; ?>
                        
                        <a href="#appointment" class="btn btn-outline">
                            <span>Book Consultation</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M5 12h14m-7-7l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default services if no data in database -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="images/service1.png" alt="Hearing services">
                    </div>
                    <div class="service-content">
                        <h3>Hearing & Balance</h3>
                        <p>Comprehensive hearing evaluations, tinnitus management, and balance disorder treatments.</p>
                        <ul class="service-features">
                            <li>Hearing tests</li>
                            <li>Tinnitus therapy</li>
                            <li>Vertigo treatment</li>
                            <li>Hearing aids</li>
                        </ul>
                        <a href="#appointment" class="btn btn-outline">
                            <span>Book Consultation</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M5 12h14m-7-7l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Doctor Profile Section -->
<section class="doctor-profile" id="doctors">
    <div class="container">
        <div class="profile-container">
            <!-- Left Side - Doctor Image -->
            <div class="doctor-image">
                <?php if (!empty($doctors[0]['image_url'])): ?>
                <img src="<?php echo htmlspecialchars($doctors[0]['image_url']); ?>" alt="<?php echo htmlspecialchars($doctors[0]['name']); ?>">
                <?php else: ?>
                <img src="images/doctor.jpg" alt="Dr. Lakshmi Sameeri K">
                <?php endif; ?>
            </div>
            
            <!-- Right Side - Doctor Details -->
            <div class="doctor-details">
                <?php if (!empty($doctors[0])): ?>
                <h1><?php echo htmlspecialchars($doctors[0]['name']); ?></h1>
                <p class="specialty"><?php echo htmlspecialchars($doctors[0]['specialty']); ?></p>
                
                <?php if (!empty($doctors[0]['qualifications'])): ?>
                <div class="qualification-badge">
                    <?php 
                    $qualifications = explode(',', $doctors[0]['qualifications']);
                    foreach ($qualifications as $qualification):
                        $qualification = trim($qualification);
                        if (!empty($qualification)):
                    ?>
                    <span><?php echo htmlspecialchars($qualification); ?></span>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
                <?php endif; ?>
                
                <div class="profile-section">
                    <h3>About Doctor</h3>
                    <?php if (!empty($doctors[0]['details'])): ?>
                    <p><?php echo htmlspecialchars($doctors[0]['details']); ?></p>
                    <?php else: ?>
                    <p>With over 16+ years of experience, Dr. Lakshmi Sameeri K specializes in comprehensive ENT care and advanced head & neck surgical procedures, providing exceptional patient-centered treatment.</p>
                    <?php endif; ?>
                    <a href="publication.php" class="btn readmore-btn">
                        <i class="fas fa-book-open"></i> Read More Publications
                    </a>
                </div>
                
                <div class="profile-section">
                    <h3>Professional Details</h3>
                    <div class="details-grid">
                        <?php if (!empty($doctors[0]['experience'])): ?>
                        <div class="detail-item">
                            <i class="fas fa-briefcase-medical"></i>
                            <div>
                                <span class="detail-label">Experience</span>
                                <span class="detail-value"><?php echo htmlspecialchars($doctors[0]['experience']); ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($doctors[0]['phone'])): ?>
                        <div class="detail-item">
                            <i class="fas fa-phone-alt"></i>
                            <div>
                                <span class="detail-label">Phone</span>
                                <span class="detail-value"><?php echo htmlspecialchars($doctors[0]['phone']); ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($doctors[0]['email'])): ?>
                        <div class="detail-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <span class="detail-label">Email</span>
                                <span class="detail-value"><?php echo htmlspecialchars($doctors[0]['email']); ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php else: ?>
                <!-- Default doctor content if no data in database -->
                <h1>Dr. Lakshmi Sameeri K</h1>
                <p class="specialty">ENT Specialist & Head and Neck Surgeon</p>
                
                <div class="qualification-badge">
                    <span>MBBS</span>
                    <span>DNB (ENT)</span>
                    <span>DLO</span>
                </div>
                
                <div class="profile-section">
                    <h3>About Doctor</h3>
                    <p>With over 16+ years of experience, Dr. Lakshmi Sameeri K specializes in comprehensive ENT care and advanced head & neck surgical procedures, providing exceptional patient-centered treatment.</p>
                    <a href="publication.php" class="btn readmore-btn">
                        <i class="fas fa-book-open"></i> Read More Publications
                    </a>
                </div>
                
                <div class="profile-section">
                    <h3>Professional Details</h3>
                    <div class="details-grid">
                        <div class="detail-item">
                            <i class="fas fa-briefcase-medical"></i>
                            <div>
                                <span class="detail-label">Experience</span>
                                <span class="detail-value">16+ Years</span>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-phone-alt"></i>
                            <div>
                                <span class="detail-label">Phone</span>
                                <span class="detail-value">+918897619810</span>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <span class="detail-label">Email</span>
                                <span class="detail-value">auraentclinic@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="action-buttons">
                    <a href="https://wa.me/918897619810" class="btn whatsapp-btn">
                        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                    <a href="#appointment" class="btn appointment-btn">
                        <i class="fas fa-calendar-check"></i> Book Appointment
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Treatments Section -->
<section class="treatments" id="treatments">
    <div class="container">
        <div class="section-header">
            <h2>Our Specialized Treatments</h2>
            <p class="section-subtitle">We provide advanced treatments for a wide range of ENT conditions</p>
        </div>
        
        <div class="treatments-scroll-container">
            <button class="scroll-arrow left disabled" id="scrollLeft" aria-label="Scroll left">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            <div class="treatments-scroll" id="treatmentsScroll">
                <div class="treatments-grid" id="treatmentsGrid">
                    <?php if (!empty($treatments)): ?>
                        <?php foreach ($treatments as $index => $treatment): ?>
                        <div class="treatment-card">
                            <div class="treatment-image">
                                <img src="<?php echo htmlspecialchars($treatment['image_url']); ?>" alt="<?php echo htmlspecialchars($treatment['title']); ?>">
                            </div>
                            <div class="treatment-content">
                                <h3><?php echo htmlspecialchars($treatment['title']); ?></h3>
                                <p><?php echo htmlspecialchars($treatment['description']); ?></p>
                                <button class="treatment-btn" data-modal="modal<?php echo $index + 1; ?>">Learn More</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Default treatments if no data in database -->
                        <div class="treatment-card">
                            <div class="treatment-image">
                                <img src="images/tert1.jpg" alt="Nose Treatment">
                            </div>
                            <div class="treatment-content">
                                <h3>Nose Blocks</h3>
                                <p>Advanced solutions for nasal obstruction including medical management and surgical correction.</p>
                                <button class="treatment-btn" data-modal="modal1">Learn More</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <button class="scroll-arrow right" id="scrollRight" aria-label="Scroll right">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        
        <div class="scroll-hint">
            <span>Scroll to explore more treatments</span>
            <i class="fas fa-arrow-right"></i>
        </div>
    </div>
</section>

<!-- Treatment Modals -->
<?php if (!empty($treatments)): ?>
    <?php foreach ($treatments as $index => $treatment): ?>
    <div id="modal<?php echo $index + 1; ?>" class="treatment-modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div class="modal-header">
                <h3><?php echo htmlspecialchars($treatment['title']); ?> Treatment</h3>
                <?php if (!empty($treatment['image_url'])): ?>
                <img src="<?php echo htmlspecialchars($treatment['image_url']); ?>" alt="<?php echo htmlspecialchars($treatment['title']); ?>">
                <?php endif; ?>
            </div>
            <div class="modal-body">
                <?php if (!empty($treatment['full_description'])): ?>
                <h4>About This Treatment</h4>
                <p><?php echo htmlspecialchars($treatment['full_description']); ?></p>
                <?php endif; ?>
                
                <div class="modal-footer">
                    <a href="#appointment" class="btn btn-primary">Book Appointment</a>
                    <button class="btn btn-outline close-modal-btn">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Testimonials Section -->
<section class="testimonials">
    <div class="container">
        <h2>Patient Experiences</h2>
        
        <div class="testimonial-slider">
            <?php if (!empty($testimonials)): ?>
                <?php foreach ($testimonials as $index => $testimonial): ?>
                <div class="testimonial <?php echo $index === 0 ? 'active' : ''; ?>">
                    <div class="testimonial-text">
                        <?php echo htmlspecialchars($testimonial['testimonial']); ?>
                    </div>
                    <div class="testimonial-author">
                        <?php if (!empty($testimonial['image_url'])): ?>
                        <div class="author-img">
                            <img src="<?php echo htmlspecialchars($testimonial['image_url']); ?>" alt="<?php echo htmlspecialchars($testimonial['author']); ?>">
                        </div>
                        <?php endif; ?>
                        <div class="author-info">
                            <h4><?php echo htmlspecialchars($testimonial['author']); ?></h4>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default testimonials if no data in database -->
                <div class="testimonial active">
                    <div class="testimonial-text">
                        Good service By Dr. Lakshmi Sameeri experienced doctor she takes sufficient time to understands the problems of the patients clinic also neat and hygienic
                    </div>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h4>sekhar babu</h4>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="testimonial-nav">
            <?php if (!empty($testimonials)): ?>
                <?php foreach ($testimonials as $index => $testimonial): ?>
                <div class="testimonial-dot <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>"></div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="testimonial-dot active" data-slide="0"></div>
                <div class="testimonial-dot" data-slide="1"></div>
                <div class="testimonial-dot" data-slide="2"></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Health Tips Section -->
<section class="health-tips">
    <div class="container">
        <h2>ENT Health Tips</h2>
        
        <div class="tips-grid">
            <?php if (!empty($health_tips)): ?>
                <?php foreach ($health_tips as $index => $tip): ?>
                <div class="tip-card">
                    <div class="tip-img">
                        <img src="<?php echo htmlspecialchars($tip['image_url']); ?>" alt="<?php echo htmlspecialchars($tip['title']); ?>">
                    </div>
                    <div class="tip-content">
                        <h3><?php echo htmlspecialchars($tip['title']); ?></h3>
                        <p><?php echo htmlspecialchars($tip['description']); ?></p>
                        <button class="read-more" data-modal="tip-modal<?php echo $index + 1; ?>">Read More <i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default health tips if no data in database -->
                <div class="tip-card">
                    <div class="tip-img">
                        <img src="images/Hearing.jpg" alt="Hearing Protection">
                    </div>
                    <div class="tip-content">
                        <h3>Protecting Your Hearing</h3>
                        <p>Learn practical strategies to prevent noise-induced hearing loss and maintain healthy hearing throughout your life.</p>
                        <button class="read-more" data-modal="tip-modal1">Read More <i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Health Tip Modals -->
<?php if (!empty($health_tips)): ?>
    <?php foreach ($health_tips as $index => $tip): ?>
    <div id="tip-modal<?php echo $index + 1; ?>" class="health-tip-modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div class="modal-header">
                <h3><?php echo htmlspecialchars($tip['title']); ?></h3>
            </div>
            <div class="modal-body">
                <div class="tip-details">
                    <?php if (!empty($tip['image_url'])): ?>
                    <div class="tip-image">
                        <img src="<?php echo htmlspecialchars($tip['image_url']); ?>" alt="<?php echo htmlspecialchars($tip['title']); ?>">
                    </div>
                    <?php endif; ?>
                    <div class="tip-text">
                        <?php if (!empty($tip['full_content'])): ?>
                        <?php echo $tip['full_content']; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline close-modal-btn">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Gallery Section -->
<section class="gallery" id="gallery">
    <div class="container">
        <h2>Our Medical Facility</h2>
        
        <div class="gallery-grid">
            <?php if (!empty($gallery_items)): ?>
                <?php foreach ($gallery_items as $item): ?>
                <div class="gallery-item">
                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="gallery-img">
                    <div class="gallery-overlay">
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                    </div>
                    <button class="gallery-btn" onclick="openLightbox('<?php echo htmlspecialchars($item['image_url']); ?>', '<?php echo htmlspecialchars($item['title']); ?>')">
                        <i class="fas fa-expand"></i>
                    </button>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default gallery items if no data in database -->
                <div class="gallery-item">
                    <img src="https://www.harleystreetent.com/sites/default/files/s3fs-public/clinic-min.png" alt="ENT Clinic" class="gallery-img">
                    <div class="gallery-overlay">
                        <h3>Modern ENT Clinic</h3>
                        <p>Our state-of-the-art examination rooms equipped with the latest diagnostic technology</p>
                    </div>
                    <button class="gallery-btn" onclick="openLightbox('https://www.harleystreetent.com/sites/default/files/s3fs-public/clinic-min.png', 'Modern ENT Clinic')">
                        <i class="fas fa-expand"></i>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox">
    <span class="close-lightbox" onclick="closeLightbox()">&times;</span>
    <div class="lightbox-content">
        <img id="lightbox-img" class="lightbox-img" src="" alt="">
        <div id="lightbox-caption" class="lightbox-caption"></div>
    </div>
</div>

<!-- FAQ Section -->
<section class="faq" id="faq">
    <div class="container">
        <h2>Frequently Asked Questions</h2>
        
        <div class="faq-container">
            <?php if (!empty($faqs)): ?>
                <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item">
                    <div class="faq-question">
                        <span><?php echo htmlspecialchars($faq['question']); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p><?php echo htmlspecialchars($faq['answer']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default FAQs if no data in database -->
                <div class="faq-item">
                    <div class="faq-question">
                        <span>When should I see an ENT specialist?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>You should consider seeing an ENT specialist if you experience persistent symptoms such as chronic sinus infections, hearing loss, dizziness, recurring sore throats, difficulty swallowing, voice changes, or neck masses that last more than two weeks.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Appointment Section -->
<section class="appointment" id="appointment">
    <div class="container">
        <h2>Book an Appointment</h2>
        
        <div class="appointment-tabs">
            <button class="tab-btn active" data-tab="clinic">In-Clinic Appointment</button>
            <button class="tab-btn" data-tab="online">Online Consultation</button>
        </div>
        
        <div class="appointment-content">
            <div class="appointment-forms">
                <!-- In-Clinic Appointment Form -->
                <div class="appointment-form active" id="clinic-form">
                    <div class="form-header">
                        <?php if (!empty($appointment_sections[0])): ?>
                        <h3><?php echo htmlspecialchars($appointment_sections[0]['title']); ?></h3>
                        <p><?php echo htmlspecialchars($appointment_sections[0]['description']); ?></p>
                        <?php else: ?>
                        <h3>In-Clinic Appointment</h3>
                        <p>Schedule a visit to our hospital for comprehensive examination and treatment</p>
                        <?php endif; ?>
                    </div>
                    <form id="clinicForm" onsubmit="submitToWhatsApp(event, 'clinic')">
                        <input type="hidden" name="form_type" value="clinic">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="date">Preferred Date</label>
                            <input type="date" id="date" name="date" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="time">Preferred Time</label>
                            <input type="time" id="time" name="time" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="service">Service Required</label>
                            <select id="service" name="service" class="form-control" required>
                                <option value="">Select a service</option>
                                <option value="ENT Examination">ENT Examination</option>
                                <option value="ENT Surgery">ENT Surgery</option>
                                <option value="Head and Neck Exam">Head and Neck Exam</option>
                                <option value="Voice Therapy">Voice Therapy</option>
                                <option value="Endoscopy">Endoscopy</option>
                                <option value="Sleep Study">Sleep Study</option>
                                <option value="Hearing Test">Hearing Test</option>
                                <option value="Allergy Treatment">Allergy Treatment</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Additional Information</label>
                            <textarea id="message" name="message" class="form-control" rows="4"></textarea>
                        </div>
                        <button type="submit" class="form-submit">Book Appointment</button>
                    </form>
                </div>
                
                <!-- Online Consultation Form -->
                <div class="appointment-form" id="online-form">
                    <div class="form-header">
                        <?php if (!empty($appointment_sections[1])): ?>
                        <h3><?php echo htmlspecialchars($appointment_sections[1]['title']); ?></h3>
                        <p><?php echo htmlspecialchars($appointment_sections[1]['description']); ?></p>
                        <?php else: ?>
                        <h3>Online Consultation</h3>
                        <p>Connect with our specialists remotely for expert advice and guidance</p>
                        <?php endif; ?>
                    </div>
                    <form id="onlineForm" onsubmit="submitToWhatsApp(event, 'online')">
                        <input type="hidden" name="form_type" value="online">
                        <div class="form-group">
                            <label for="online_name">Full Name</label>
                            <input type="text" id="online_name" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="online_email">Email</label>
                            <input type="email" id="online_email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="online_phone">Phone Number</label>
                            <input type="tel" id="online_phone" name="phone" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="online_date">Preferred Date</label>
                            <input type="date" id="online_date" name="date" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="online_time">Preferred Time</label>
                            <input type="time" id="online_time" name="time" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="consultation_type">Consultation Type</label>
                            <select id="consultation_type" name="consultation_type" class="form-control" required>
                                <option value="">Select consultation type</option>
                                <option value="WhatsApp Video Call">WhatsApp Video Call</option>
                                <option value="Phone Call">Phone Call</option>
                                <option value="Other Platform">Other Platform (please specify)</option>
                            </select>
                        </div>
                        <div class="form-group" id="platform_details_group" style="display: none;">
                            <label for="platform_details">Platform Details</label>
                            <input type="text" id="platform_details" name="platform_details" class="form-control" placeholder="Please specify platform and provide meeting link if available">
                        </div>
                        <div class="form-group">
                            <label for="online_concern">Medical Concern</label>
                            <textarea id="online_concern" name="concern" class="form-control" rows="4" required placeholder="Please describe your medical concern in detail"></textarea>
                        </div>
                        <button type="submit" class="form-submit btn-accent">Request Consultation</button>
                    </form>
                </div>
            </div>
            
            <div class="appointment-map">
                <h3>Our Location</h3>
                <div class="map-container">
                    <iframe src="https://www.google.co.in/maps/embed/v1/search?key=AIzaSyCtm0pyF-FQggQgOoYnjpd9LM8CwhdL6t4&q=AURA%20ENT%20CLINIC%2CLane%20beside%20Renova%20Hospital%20NCL%20colony%20Kompally%2CKompally%2CHyderabad%2CIndia" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="location-info">
                    <p><i class="fas fa-map-marker-alt"></i> 101, Ground Floor, NCL South, LANE beside Renova Hospital, pet basheerabad, kompally, Secunderabad 500067</p>
                    <p><i class="fas fa-phone"></i> +91 8897619810</p>
                    <p><i class="fas fa-envelope"></i> auraentclinic@gmail.com</p>
                    <p><i class="fas fa-clock"></i> Mon-Sat: 10:00 AM - 7:00 PM</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Floating Buttons -->
<a href="https://wa.me/918897619810" class="float-btn whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<a href="" class="float-btn instagram-float" target="_blank">
    <i class="fab fa-instagram"></i>
</a>

<a href="tel:+918897619810" class="float-btn call-float">
    <i class="fas fa-phone-alt"></i>
</a>



<script>
// WhatsApp Integration Function
function submitToWhatsApp(event, formType) {
    event.preventDefault();
    console.log('Form submission started for:', formType);
    
    const form = event.target;
    const formData = new FormData(form);
    const submitButton = form.querySelector('button[type="submit"]');
    
    // Debug: Log form data
    for (let [key, value] of formData.entries()) {
        console.log(key + ': ' + value);
    }

    // Disable submit button during processing
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner"></span> Processing...';
    }
    
    // Format the form data for WhatsApp message
    let whatsappMessage = `*New ${formType === 'clinic' ? 'In-Clinic' : 'Online'} Appointment Request*%0A%0A`;
    
    // Add all form fields to the message
    formData.forEach((value, key) => {
        if (key !== 'form_type' && value) {
            // Get the label text
            let label;
            const inputElement = form.querySelector(`[name="${key}"]`);
            if (inputElement) {
                const labelElement = inputElement.closest('.form-group').querySelector('label');
                label = labelElement ? labelElement.textContent : key.replace(/_/g, ' ');
            } else {
                label = key.replace(/_/g, ' ');
            }
            
            whatsappMessage += `*${label.trim()}:* ${value}%0A`;
        }
    });
    
    // Add clinic information
    whatsappMessage += `%0A*Location:* 101, Ground Floor, Lane, beside Renova, NCL Enclave South, NCL South, Kompally, Secunderabad, Hyderabad, Telangana, 500010`;
    
    console.log('Generated WhatsApp message:', whatsappMessage);
    
    // WhatsApp phone number and URL
    const whatsappNumber = '918897619810';
    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${whatsappMessage}`;
    
    console.log('WhatsApp URL:', whatsappUrl);
    
    // Open WhatsApp in a new tab
    const newWindow = window.open(whatsappUrl, '_blank');
    
    // Check if window was opened successfully
    if (!newWindow || newWindow.closed || typeof newWindow.closed == 'undefined') {
        alert('Please allow pop-ups for this site to open WhatsApp.');
    } else {
        // Reset form only if WhatsApp opened successfully
        form.reset();
        // Hide platform details field if it was shown
        document.getElementById('platform_details_group').style.display = 'none';
    }
    
    // Re-enable submit button
    if (submitButton) {
        submitButton.disabled = false;
        submitButton.textContent = formType === 'clinic' ? 'Book Appointment' : 'Request Consultation';
    }
}

// Show/hide platform details field based on consultation type selection
function togglePlatformDetails() {
    const consultationType = document.getElementById('consultation_type');
    const platformDetailsGroup = document.getElementById('platform_details_group');
    
    if (consultationType.value === 'Other Platform') {
        platformDetailsGroup.style.display = 'block';
    } else {
        platformDetailsGroup.style.display = 'none';
    }
}

// Treatment Carousel Navigation
document.addEventListener('DOMContentLoaded', function() {
    const scrollContainer = document.getElementById('treatmentsScroll');
    const scrollLeftBtn = document.getElementById('scrollLeft');
    const scrollRightBtn = document.getElementById('scrollRight');
    
    // Calculate scroll amounts
    function calculateScrollAmount() {
        const firstCard = document.querySelector('.treatment-card');
        if (!firstCard) return 0;
        
        const style = window.getComputedStyle(firstCard);
        const width = firstCard.offsetWidth;
        const marginRight = parseFloat(style.marginRight);
        
        return width + marginRight;
    }
    
    // Update button states based on scroll position
    function updateButtonStates() {
        const scrollLeft = scrollContainer.scrollLeft;
        const maxScrollLeft = scrollContainer.scrollWidth - scrollContainer.clientWidth;
        
        scrollLeftBtn.disabled = scrollLeft <= 10;
        scrollRightBtn.disabled = scrollLeft >= maxScrollLeft - 10;
        
        if (scrollLeftBtn.disabled) {
            scrollLeftBtn.classList.add('disabled');
        } else {
            scrollLeftBtn.classList.remove('disabled');
        }
        
        if (scrollRightBtn.disabled) {
            scrollRightBtn.classList.add('disabled');
        } else {
            scrollRightBtn.classList.remove('disabled');
        }
    }
    
    // Left arrow click handler
    scrollLeftBtn.addEventListener('click', function() {
        const amount = calculateScrollAmount();
        scrollContainer.scrollBy({
            left: -amount,
            behavior: 'smooth'
        });
    });
    
    // Right arrow click handler
    scrollRightBtn.addEventListener('click', function() {
        const amount = calculateScrollAmount();
        scrollContainer.scrollBy({
            left: amount,
            behavior: 'smooth'
        });
    });
    
    // Update button states on scroll
    scrollContainer.addEventListener('scroll', updateButtonStates);
    
    // Initial button state update
    updateButtonStates();
    
    // Handle window resize
    window.addEventListener('resize', function() {
        updateButtonStates();
    });
});

// Hero Slider
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.slide');
    const indicators = document.querySelectorAll('.indicator');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    let currentSlide = 0;
    let slideInterval;

    // Function to show a specific slide
    function showSlide(index) {
        // Hide all slides
        slides.forEach(slide => slide.classList.remove('active'));
        indicators.forEach(indicator => indicator.classList.remove('active'));
        
        // Ensure index is within bounds
        if (index >= slides.length) {
            currentSlide = 0;
        } else if (index < 0) {
            currentSlide = slides.length - 1;
        } else {
            currentSlide = index;
        }
        
        // Show the current slide
        slides[currentSlide].classList.add('active');
        indicators[currentSlide].classList.add('active');
    }

    // Next slide function
    function nextSlide() {
        showSlide(currentSlide + 1);
    }

    // Start auto-sliding
    function startSlideShow() {
        slideInterval = setInterval(nextSlide, 5000);
    }

    // Stop auto-sliding
    function stopSlideShow() {
        clearInterval(slideInterval);
    }

    // Event listeners for buttons
    nextBtn.addEventListener('click', () => {
        stopSlideShow();
        nextSlide();
        startSlideShow();
    });

    prevBtn.addEventListener('click', () => {
        stopSlideShow();
        showSlide(currentSlide - 1);
        startSlideShow();
    });

    // Event listeners for indicators
    indicators.forEach(indicator => {
        indicator.addEventListener('click', function() {
            stopSlideShow();
            const slideIndex = parseInt(this.getAttribute('data-index'));
            showSlide(slideIndex);
            startSlideShow();
        });
    });

    // Start the slideshow
    startSlideShow();
});

// Testimonial slider
let currentTestimonial = 0;
const testimonials = document.querySelectorAll('.testimonial');
const testimonialDots = document.querySelectorAll('.testimonial-dot');

function showTestimonial(n) {
    testimonials.forEach(testimonial => testimonial.classList.remove('active'));
    testimonialDots.forEach(dot => dot.classList.remove('active'));
    
    currentTestimonial = (n + testimonials.length) % testimonials.length;
    testimonials[currentTestimonial].classList.add('active');
    testimonialDots[currentTestimonial].classList.add('active');
}

function nextTestimonial() {
    showTestimonial(currentTestimonial + 1);
}

// Auto testimonial change every 8 seconds
let testimonialInterval = setInterval(nextTestimonial, 8000);

// Dot navigation for testimonials
testimonialDots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
        showTestimonial(index);
        clearInterval(testimonialInterval);
        testimonialInterval = setInterval(nextTestimonial, 8000);
    });
});

// Initialize the testimonial slider
showTestimonial(0);

// FAQ accordion
const faqQuestions = document.querySelectorAll('.faq-question');
faqQuestions.forEach(question => {
    question.addEventListener('click', () => {
        const item = question.parentNode;
        const answer = item.querySelector('.faq-answer');
        
        // Close all other items
        document.querySelectorAll('.faq-item').forEach(faqItem => {
            if (faqItem !== item) {
                faqItem.querySelector('.faq-answer').classList.remove('active');
                faqItem.querySelector('.faq-question').classList.remove('active');
            }
        });
        
        // Toggle current item
        question.classList.toggle('active');
        answer.classList.toggle('active');
    });
});

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Lightbox functionality
function openLightbox(imgSrc, caption) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    
    if (lightbox && lightboxImg && lightboxCaption) {
        lightbox.style.display = 'flex';
        lightboxImg.src = imgSrc;
        lightboxCaption.textContent = caption;
        document.body.style.overflow = 'hidden';
    }
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    if (lightbox) {
        lightbox.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Close lightbox when clicking outside the image
window.addEventListener('click', function(event) {
    const lightbox = document.getElementById('lightbox');
    if (event.target === lightbox) {
        closeLightbox();
    }
});

// Close lightbox with ESC key
document.addEventListener('keydown', function(evt) {
    evt = evt || window.event;
    if (evt.key === "Escape") {
        closeLightbox();
    }
});

// Treatment Modals
const modalButtons = document.querySelectorAll('.treatment-btn');
const modals = document.querySelectorAll('.treatment-modal, .health-tip-modal');
const closeButtons = document.querySelectorAll('.close-modal, .close-modal-btn');

// Open modal when button is clicked
modalButtons.forEach(button => {
    button.addEventListener('click', function() {
        const modalId = this.getAttribute('data-modal');
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    });
});

// Close modal when X or close button is clicked
closeButtons.forEach(button => {
    button.addEventListener('click', function() {
        const modal = this.closest('.modal, .treatment-modal, .health-tip-modal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });
});

// Close modal when clicking outside content
window.addEventListener('click', function(event) {
    if (event.target.classList.contains('treatment-modal') || 
        event.target.classList.contains('health-tip-modal')) {
        event.target.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.querySelectorAll('.treatment-modal, .health-tip-modal').forEach(modal => {
            if (modal.style.display === 'block') {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    }
});

// Health Tip Modals
const readMoreButtons = document.querySelectorAll('.read-more');
readMoreButtons.forEach(button => {
    button.addEventListener('click', function() {
        const modalId = this.getAttribute('data-modal');
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    });
});

// Appointment Form Tabs
const tabButtons = document.querySelectorAll('.tab-btn');
const tabForms = document.querySelectorAll('.appointment-form');

// Tab switching functionality
if (tabButtons.length && tabForms.length) {
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            
            // Update active tab button
            tabButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Show corresponding form
            tabForms.forEach(form => {
                form.classList.remove('active');
                if (form.id === `${tabId}-form`) {
                    form.classList.add('active');
                }
            });
        });
    });
}

// Initialize consultation type listener
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.appointment-form');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const tabId = button.getAttribute('data-tab');
            
            // Update active tab button
            tabButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            
            // Update active tab content
            tabContents.forEach(content => content.classList.remove('active'));
            document.getElementById(`${tabId}-form`).classList.add('active');
        });
    });
    
    // Form submission handlers
    const clinicForm = document.getElementById('clinicForm');
    if (clinicForm) {
        clinicForm.addEventListener('submit', function(e) {
            submitToWhatsApp(e, 'clinic');
        });
    }
    
    const onlineForm = document.getElementById('onlineForm');
    if (onlineForm) {
        onlineForm.addEventListener('submit', function(e) {
            submitToWhatsApp(e, 'online');
        });
    }
    
    // Consultation type change handler
    const consultationType = document.getElementById('consultation_type');
    if (consultationType) {
        consultationType.addEventListener('change', togglePlatformDetails);
    }
});
</script>
<?php include 'includes/footer.php'; ?>

</body>
</html>