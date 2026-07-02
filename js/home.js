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
                document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.carousel-dot');
            const prevArrow = document.querySelector('.carousel-arrow.prev');
            const nextArrow = document.querySelector('.carousel-arrow.next');
            let currentSlide = 0;
            let slideInterval;
            
            // Function to show a specific slide
            function showSlide(index) {
                // Hide all slides
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));
                
                // Show the selected slide
                slides[index].classList.add('active');
                dots[index].classList.add('active');
                currentSlide = index;
            }
            
            // Next slide function
            function nextSlide() {
                let next = currentSlide + 1;
                if (next >= slides.length) next = 0;
                showSlide(next);
            }
            
            // Previous slide function
            function prevSlide() {
                let prev = currentSlide - 1;
                if (prev < 0) prev = slides.length - 1;
                showSlide(prev);
            }
            
            // Add event listeners to arrows
            nextArrow.addEventListener('click', function() {
                nextSlide();
                resetInterval();
            });
            
            prevArrow.addEventListener('click', function() {
                prevSlide();
                resetInterval();
            });
            
            // Add event listeners to dots
            dots.forEach(dot => {
                dot.addEventListener('click', function() {
                    const slideIndex = parseInt(this.getAttribute('data-slide'));
                    showSlide(slideIndex);
                    resetInterval();
                });
            });
            
            // Auto advance slides
            function startInterval() {
                slideInterval = setInterval(nextSlide, 5000);
            }
            
            function resetInterval() {
                clearInterval(slideInterval);
                startInterval();
            }
            
            startInterval();
        });