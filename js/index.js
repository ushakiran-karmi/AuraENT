// Mobile Menu Toggle
const menuToggle = document.getElementById('menuToggle');
const mobileNav = document.getElementById('mobileNav');

if (menuToggle && mobileNav) {
    menuToggle.addEventListener('click', () => {
        mobileNav.classList.toggle('active');
    });
    
    // Close mobile menu when clicking a link
    const mobileLinks = document.querySelectorAll('.mobile-nav a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            mobileNav.classList.remove('active');
        });
    });
}

// Header scroll effect
window.addEventListener('scroll', () => {
    const header = document.getElementById('header');
    if (header) {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }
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

// Animation on scroll
function animateOnScroll() {
    const elements = document.querySelectorAll('.gallery-item, .stat-item, .doctor-card, .tip-card');
    
    elements.forEach(element => {
        const elementPosition = element.getBoundingClientRect().top;
        const screenPosition = window.innerHeight / 1.2;
        
        if (elementPosition < screenPosition) {
            element.style.animationPlayState = 'running';
        }
    });
}

window.addEventListener('scroll', animateOnScroll);
window.addEventListener('load', animateOnScroll);

// Services Scroller Functionality
document.addEventListener('DOMContentLoaded', function() {
    const track = document.querySelector('.services-track');
    if (track) {
        const cards = document.querySelectorAll('.service-card');
        const leftArrow = document.querySelector('.left-arrow');
        const rightArrow = document.querySelector('.right-arrow');
        const dotsContainer = document.querySelector('.scroll-dots');
        
        let currentPosition = 0;
        const cardWidth = cards[0] ? cards[0].offsetWidth + 30 : 0; // width + gap
        const visibleCards = cardWidth ? Math.floor(window.innerWidth / cardWidth) : 1;
        const maxPosition = cardWidth ? (cards.length - visibleCards) * cardWidth : 0;
        
        // Create dots for mobile
        if (dotsContainer) {
            cards.forEach((_, index) => {
                const dot = document.createElement('div');
                dot.classList.add('scroll-dot');
                if (index === 0) dot.classList.add('active');
                dot.addEventListener('click', () => {
                    scrollToPosition(index * cardWidth);
                    updateDots(index);
                });
                dotsContainer.appendChild(dot);
            });
        }
        
        function scrollToPosition(position) {
            currentPosition = Math.max(0, Math.min(position, maxPosition));
            track.style.transform = `translateX(-${currentPosition}px)`;
        }
        
        function updateDots(index) {
            const dots = document.querySelectorAll('.scroll-dot');
            if (dots.length) {
                dots.forEach((dot, i) => {
                    dot.classList.toggle('active', i === Math.floor(currentPosition / cardWidth));
                });
            }
        }
        
        if (leftArrow) {
            leftArrow.addEventListener('click', () => {
                const newPosition = currentPosition - cardWidth;
                scrollToPosition(newPosition);
                updateDots(Math.floor(newPosition / cardWidth));
            });
        }
        
        if (rightArrow) {
            rightArrow.addEventListener('click', () => {
                const newPosition = currentPosition + cardWidth;
                scrollToPosition(newPosition);
                updateDots(Math.floor(newPosition / cardWidth));
            });
        }
        
        // Handle window resize
        window.addEventListener('resize', () => {
            const newCardWidth = cards[0] ? cards[0].offsetWidth + 30 : 0;
            const newVisibleCards = newCardWidth ? Math.floor(window.innerWidth / newCardWidth) : 1;
            const newMaxPosition = newCardWidth ? (cards.length - newVisibleCards) * newCardWidth : 0;
            currentPosition = Math.min(currentPosition, newMaxPosition);
            track.style.transform = `translateX(-${currentPosition}px)`;
            updateDots(Math.floor(currentPosition / newCardWidth));
        });
        
        // Touch/swipe support for mobile
        let touchStartX = 0;
        let touchEndX = 0;
        
        track.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        
        track.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });
        
        function handleSwipe() {
            if (touchEndX < touchStartX - 50) {
                // Swipe left
                const newPosition = currentPosition + cardWidth;
                scrollToPosition(newPosition);
                updateDots(Math.floor(newPosition / cardWidth));
            }
            if (touchEndX > touchStartX + 50) {
                // Swipe right
                const newPosition = currentPosition - cardWidth;
                scrollToPosition(newPosition);
                updateDots(Math.floor(newPosition / cardWidth));
            }
        }
    }
});

// Treatment Modals
const modalButtons = document.querySelectorAll('.treatment-btn');
const modals = document.querySelectorAll('.treatment-modal');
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
        event.target.classList.contains('modal') || 
        event.target.classList.contains('health-tip-modal')) {
        event.target.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.querySelectorAll('.treatment-modal, .modal, .health-tip-modal').forEach(modal => {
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

// Appointment Form Tabs and Submission
const tabButtons = document.querySelectorAll('.tab-btn');
const forms = document.querySelectorAll('.appointment-form');
const clinicForm = document.getElementById('clinicForm');
const onlineForm = document.getElementById('onlineForm');
const successModal = document.getElementById('successModal');
const errorModal = document.getElementById('errorModal');
const errorMessage = document.getElementById('errorMessage');

// Tab switching functionality
if (tabButtons.length && forms.length) {
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            
            // Update active tab button
            tabButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Show corresponding form
            forms.forEach(form => {
                form.classList.remove('active');
                if (form.id === `${tabId}-form`) {
                    form.classList.add('active');
                }
            });
        });
    });
}

// Form submission handling
if (clinicForm) {
    clinicForm.addEventListener('submit', function(e) {
        e.preventDefault();
        submitForm(this);
    });
}

if (onlineForm) {
    onlineForm.addEventListener('submit', function(e) {
        e.preventDefault();
        submitForm(this);
    });
}

function submitForm(form) {
    const formData = new FormData(form);
    const submitButton = form.querySelector('button[type="submit"]');
    
    // Disable submit button during submission
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.textContent = 'Processing...';
    }
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showModal(successModal);
            form.reset();
        } else {
            errorMessage.textContent = data.message || 'There was an error submitting your form. Please try again.';
            showModal(errorModal);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        errorMessage.textContent = 'Network error. Please check your connection and try again.';
        showModal(errorModal);
    })
    .finally(() => {
        // Re-enable submit button
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.textContent = form.id === 'clinicForm' ? 'Book Appointment' : 'Request Consultation';
        }
    });
}

function showModal(modal) {
    if (modal) {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
}

function hideModal(modal) {
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Date validation for appointment forms
function setupDateValidation() {
    const today = new Date().toISOString().split('T')[0];
    const dateInputs = document.querySelectorAll('input[type="date"]');
    
    dateInputs.forEach(input => {
        input.setAttribute('min', today);
    });
}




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

// Tab switching functionality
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

  // Treatment Carousel Navigation
        document.addEventListener('DOMContentLoaded', function() {
            const scrollContainer = document.getElementById('treatmentsScroll');
            const scrollLeftBtn = document.getElementById('scrollLeft');
            const scrollRightBtn = document.getElementById('scrollRight');
            const treatmentsGrid = document.getElementById('treatmentsGrid');
            
            // Calculate scroll amounts
            function calculateScrollAmount() {
                // Get the first card to measure its width
                const firstCard = document.querySelector('.treatment-card');
                if (!firstCard) return 0;
                
                // Get computed style to include padding and border
                const style = window.getComputedStyle(firstCard);
                const width = firstCard.offsetWidth;
                const marginRight = parseFloat(style.marginRight);
                
                return width + marginRight;
            }
            
            // Update button states based on scroll position
            function updateButtonStates() {
                const scrollLeft = scrollContainer.scrollLeft;
                const maxScrollLeft = treatmentsGrid.scrollWidth - scrollContainer.clientWidth;
                
                scrollLeftBtn.disabled = scrollLeft <= 10; // Small buffer for rounding errors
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
            
            // Touch event support for mobile
            let touchStartX = 0;
            let touchEndX = 0;
            
            scrollContainer.addEventListener('touchstart', function(e) {
                touchStartX = e.changedTouches[0].screenX;
            }, {passive: true});
            
            scrollContainer.addEventListener('touchend', function(e) {
                touchEndX = e.changedTouches[0].screenX;
                handleSwipe();
            }, {passive: true});
            
            function handleSwipe() {
                const difference = touchStartX - touchEndX;
                const threshold = 50; // Minimum swipe distance
                
                if (difference > threshold && !scrollRightBtn.disabled) {
                    // Swipe left - scroll right
                    scrollRightBtn.click();
                } else if (difference < -threshold && !scrollLeftBtn.disabled) {
                    // Swipe right - scroll left
                    scrollLeftBtn.click();
                }
            }
        });

        