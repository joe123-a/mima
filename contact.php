<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- Contact Hero Section -->
<section class="contact-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="hero-title">Get In Touch</h1>
                <p class="hero-subtitle">Ready to start your project? We're here to help with all your electrical and technology needs</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Information Cards -->
<section class="contact-info py-5">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-4 col-md-6">
                <div class="contact-card text-center">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4>Visit Our Office</h4>
                    <p>3rd Floor, Mengo Plaza<br>Rubaga Road, Kampala<br>Uganda</p>
                    <a href="https://maps.google.com" class="btn btn-outline-primary btn-sm">Get Directions</a>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="contact-card text-center">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h4>Call Us</h4>
                    <p><a href="tel:0754255223" class="contact-link">0754 255 223</a><br>
                       <a href="tel:0775719283" class="contact-link">0775 719 283</a><br>
                       <span class="text-muted">24/7 Emergency Support</span></p>
                    <a href="tel:0754255223" class="btn btn-accent btn-sm">Call Now</a>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="contact-card text-center">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4>Email Us</h4>
                    <p><a href="mailto:info@mimatechnologies.com" class="contact-link">info@mimatechnologies.com</a><br>
                       <a href="mailto:support@mimatechnologies.com" class="contact-link">support@mimatechnologies.com</a><br>
                       <span class="text-muted">Quick Response Guaranteed</span></p>
                    <a href="mailto:info@mimatechnologies.com" class="btn btn-outline-primary btn-sm">Send Email</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="contact-form-section py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="contact-form-wrapper">
                    <div class="text-center mb-5">
                        <h2 class="section-title">Send Us a Message</h2>
                        <p class="section-subtitle">Tell us about your project and we'll get back to you within 24 hours</p>
                    </div>
                    
                    <form id="contactForm" class="contact-form">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" placeholder="Your Name" required>
                                    <label for="name">Your Name *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" placeholder="Your Email" required>
                                    <label for="email">Your Email *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" id="phone" placeholder="Your Phone" required>
                                    <label for="phone">Your Phone *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select" id="service" required>
                                        <option value="">Select Service</option>
                                        <option value="electrical">Electrical Services</option>
                                        <option value="software">Software Development</option>
                                        <option value="security">Security Systems</option>
                                        <option value="networking">Networking & IT</option>
                                        <option value="automation">Smart Automation</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <!-- <label for="service">Service Needed *</label> -->
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" id="message" placeholder="Your Message" style="height: 150px" required></textarea>
                                    <label for="message">Tell us about your project *</label>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-accent btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Department Contacts -->
<section class="department-contacts py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Department Contacts</h2>
            <p class="section-subtitle">Reach out directly to our specialized teams</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="department-card">
                    <div class="department-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h5>Electrical Services</h5>
                    <p><a href="mailto:electrical@mimatechnologies.com">electrical@mimatechnologies.com</a></p>
                    <p><a href="tel:0754255223">0754 255 223</a></p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="department-card">
                    <div class="department-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h5>Software Development</h5>
                    <p><a href="mailto:software@mimatechnologies.com">software@mimatechnologies.com</a></p>
                    <p><a href="tel:0775719283">0775 719 283</a></p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="department-card">
                    <div class="department-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5>Security Systems</h5>
                    <p><a href="mailto:security@mimatechnologies.com">security@mimatechnologies.com</a></p>
                    <p><a href="tel:0754255223">0754 255 223</a></p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="department-card">
                    <div class="department-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h5>Support & Emergency</h5>
                    <p><a href="mailto:support@mimatechnologies.com">support@mimatechnologies.com</a></p>
                    <p><a href="tel:0754255223">0754 255 223</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Business Hours & Social -->
<section class="business-info py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="info-card">
                    <h3><i class="fas fa-clock me-3"></i>Business Hours</h3>
                    <div class="hours-list">
                        <div class="hour-item">
                            <span class="day">Monday - Friday</span>
                            <span class="time">8:00 AM - 6:00 PM</span>
                        </div>
                        <div class="hour-item">
                            <span class="day">Saturday</span>
                            <span class="time">9:00 AM - 4:00 PM</span>
                        </div>
                        <div class="hour-item">
                            <span class="day">Sunday</span>
                            <span class="time">Emergency Only</span>
                        </div>
                        <div class="hour-item emergency">
                            <span class="day">24/7 Emergency</span>
                            <span class="time">Always Available</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="info-card">
                    <h3><i class="fas fa-share-alt me-3"></i>Follow Us</h3>
                    <div class="social-links-large">
                        <a href="#!" class="social-link-large">
                            <i class="fab fa-facebook-f"></i>
                            <span>Facebook</span>
                        </a>
                        <a href="#!" class="social-link-large">
                            <i class="fab fa-twitter"></i>
                            <span>Twitter</span>
                        </a>
                        <a href="#!" class="social-link-large">
                            <i class="fab fa-linkedin-in"></i>
                            <span>LinkedIn</span>
                        </a>
                        <a href="#!" class="social-link-large">
                            <i class="fab fa-instagram"></i>
                            <span>Instagram</span>
                        </a>
                    </div>
                    <p class="mt-3 text-muted">Stay updated with our latest projects and technology insights</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
<script src="js/scripts.js" defer></script>

<script>
// Contact form handling
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
    submitBtn.disabled = true;
    
    // Get form data
    const formData = new FormData();
    formData.append('name', document.getElementById('name').value);
    formData.append('email', document.getElementById('email').value);
    formData.append('phone', document.getElementById('phone').value);
    formData.append('service', document.getElementById('service').value);
    formData.append('message', document.getElementById('message').value);
    
    // Send to PHP handler
    fetch('contact-handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            this.reset();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Sorry, there was an error sending your message. Please try again or call us directly.');
    })
    .finally(() => {
        // Reset button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});
</script>

<!-- Styles -->
<style>
/* Import Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&family=Open+Sans:wght@400;500;600&display=swap');

/* CSS Variables */
:root {
    --primary-color: #164e63;
    --accent-color: #10b981;
    --background-color: #ffffff;
    --text-color: #475569;
    --light-bg: #ecfeff;
    --border-color: #e2e8f0;
    --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

/* Typography */
body {
    font-family: 'Open Sans', sans-serif;
    color: var(--text-color);
    line-height: 1.6;
}

h1, h2, h3, h4, h5, h6 {
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
}

/* Contact Hero */
.contact-hero {
    background: linear-gradient(135deg, var(--primary-color) 0%, #0891b2 100%);
    color: white;
    padding: 8rem 0 4rem;
    margin-top: 70px;
}

.hero-title {
    font-size: 3rem;
    font-weight: 900;
    margin-bottom: 1.5rem;
}

.hero-subtitle {
    font-size: 1.25rem;
    opacity: 0.9;
    max-width: 700px;
    margin: 0 auto;
}

/* Contact Cards */
.contact-card {
    background: white;
    border-radius: 20px;
    padding: 2.5rem;
    height: 100%;
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
    border: 1px solid var(--border-color);
}

.contact-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.contact-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--accent-color), #059669);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
}

.contact-icon i {
    font-size: 2rem;
    color: white;
}

.contact-card h4 {
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.contact-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
}

.contact-link:hover {
    color: var(--accent-color);
}

/* Form Section */
.contact-form-section {
    background-color: var(--light-bg);
}

.contact-form-wrapper {
    background: white;
    border-radius: 20px;
    padding: 3rem;
    box-shadow: var(--shadow-lg);
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.1rem;
    color: var(--text-color);
    opacity: 0.8;
}

.form-floating > .form-control,
.form-floating > .form-select {
    border: 2px solid var(--border-color);
    border-radius: 10px;
    padding: 1rem;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-floating > .form-control:focus,
.form-floating > .form-select:focus {
    border-color: var(--accent-color);
    box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
}

.form-floating > label {
    color: var(--text-color);
    font-weight: 500;
}

/* Department Cards */
.department-card {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    text-align: center;
    height: 100%;
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
    border: 1px solid var(--border-color);
}

.department-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-lg);
}

.department-icon {
    width: 60px;
    height: 60px;
    background: var(--primary-color);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
}

.department-icon i {
    font-size: 1.5rem;
    color: white;
}

.department-card h5 {
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.department-card a {
    color: var(--text-color);
    text-decoration: none;
    font-size: 0.9rem;
}

.department-card a:hover {
    color: var(--accent-color);
}

/* Business Info */
.business-info {
    background-color: var(--light-bg);
}

.info-card {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    height: 100%;
    box-shadow: var(--shadow);
}

.info-card h3 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
}

.hours-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.hour-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem;
    background: var(--light-bg);
    border-radius: 8px;
}

.hour-item.emergency {
    background: linear-gradient(135deg, var(--accent-color), #059669);
    color: white;
}

.day {
    font-weight: 600;
}

.time {
    font-weight: 500;
}

.social-links-large {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.social-link-large {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--light-bg);
    border-radius: 10px;
    text-decoration: none;
    color: var(--primary-color);
    transition: all 0.3s ease;
}

.social-link-large:hover {
    background: var(--accent-color);
    color: white;
    transform: translateX(5px);
}

.social-link-large i {
    font-size: 1.2rem;
    width: 20px;
}

/* Buttons */
.btn-accent {
    background-color: var(--accent-color);
    border-color: var(--accent-color);
    color: white;
    font-weight: 600;
    padding: 12px 30px;
    border-radius: 50px;
    transition: all 0.3s ease;
}

.btn-accent:hover {
    background-color: #059669;
    border-color: #059669;
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .contact-hero {
        padding: 6rem 0 3rem;
    }
    
    .contact-form-wrapper {
        padding: 2rem;
    }
    
    .contact-card {
        padding: 2rem;
    }
}

@media (max-width: 576px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .contact-form-wrapper {
        padding: 1.5rem;
    }
    
    .contact-card {
        padding: 1.5rem;
    }
    
    .department-card {
        padding: 1.5rem;
    }
    
    .info-card {
        padding: 1.5rem;
    }
}
</style>
</body>
</html>
