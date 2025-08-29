<!-- Footer -->
<footer class="footer-section">
    <div class="container">
        <!-- Main Footer Content -->
        <div class="row g-4 py-5">
            <!-- Company Info -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-4">
                    <h4 class="footer-logo">Mima Technologies Ltd</h4>
                    <p class="footer-tagline">Innovation • Integrity • Quality</p>
                </div>
                <p class="footer-description mb-4">
                    Your trusted partner for comprehensive electrical services and cutting-edge technology solutions in Kampala and beyond.
                </p>
                <div class="footer-contact">
                    <div class="contact-item mb-2">
                        <i class="fas fa-phone text-accent me-2"></i>
                        <span>0754 255 223 | 0775 719 283</span>
                    </div>
                    <div class="contact-item mb-2">
                        <i class="fas fa-map-marker-alt text-accent me-2"></i>
                        <span>3rd Floor, Mengo Plaza, Rubaga Road, Kampala</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope text-accent me-2"></i>
                        <span>info@mimatechnologies.com</span>
                    </div>
                </div>
            </div>

            <!-- Services Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Electrical Services</h5>
                <ul class="footer-links">
                    <li><a href="#!">Switchboard Upgrades</a></li>
                    <li><a href="#!">LED Lighting</a></li>
                    <li><a href="#!">AC Repair</a></li>
                    <li><a href="#!">Fault Finding</a></li>
                    <li><a href="#!">Hot Water Systems</a></li>
                    <li><a href="#!">Garden Lighting</a></li>
                </ul>
            </div>

            <!-- Technology Services -->
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Technology</h5>
                <ul class="footer-links">
                    <li><a href="#!">Software Development</a></li>
                    <li><a href="#!">Mobile Apps</a></li>
                    <li><a href="#!">Web Development</a></li>
                    <li><a href="#!">Cloud Solutions</a></li>
                    <li><a href="#!">IT Consulting</a></li>
                    <li><a href="#!">Database Management</a></li>
                </ul>
            </div>

            <!-- Security & Automation -->
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Security & Smart</h5>
                <ul class="footer-links">
                    <li><a href="#!">CCTV Systems</a></li>
                    <li><a href="#!">Access Control</a></li>
                    <li><a href="#!">Smart Automation</a></li>
                    <li><a href="#!">Networking</a></li>
                    <li><a href="#!">Video Conferencing</a></li>
                    <li><a href="#!">Digital Signage</a></li>
                </ul>
            </div>

            <!-- Company Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Company</h5>
                <ul class="footer-links">
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Our Services</a></li>
                    <li><a href="portfolio.php">Portfolio</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="careers.php">Careers</a></li>
                    <li><a href="blog.php">Blog</a></li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom py-4">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-8">
                    <div class="footer-copyright">
                        <p class="mb-0">&copy; 2025 Mima Technologies Ltd. All rights reserved.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 text-center text-md-end">
                    <div class="footer-social">
                        <a href="#!" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#!" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#!" class="social-link" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#!" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 text-center text-lg-end">
                    <div class="footer-legal">
                        <a href="privacy.php" class="legal-link">Privacy Policy</a>
                        <span class="separator">|</span>
                        <a href="terms.php" class="legal-link">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 24/7 Support Banner -->
        <div class="support-banner">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="support-content">
                        <i class="fas fa-headset text-accent me-3"></i>
                        <div>
                            <h6 class="mb-1">24/7 Emergency Support Available</h6>
                            <p class="mb-0">Call us anytime for urgent electrical or technical issues</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <a href="tel:0754255223" class="btn btn-accent btn-sm">
                        <i class="fas fa-phone me-2"></i>Call Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
/* Footer Styles */
.footer-section {
    background: linear-gradient(135deg, var(--primary-color) 0%, #0f172a 100%);
    color: white;
    position: relative;
}

.footer-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--accent-color), transparent);
}

.footer-logo {
    color: var(--accent-color);
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.footer-tagline {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 0;
}

.footer-description {
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.6;
}

.footer-contact .contact-item {
    display: flex;
    align-items: flex-start;
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.9rem;
}

.footer-contact .contact-item i {
    margin-top: 2px;
    flex-shrink: 0;
}

.footer-title {
    color: white;
    font-family: 'Montserrat', sans-serif;
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 1.5rem;
    position: relative;
}

.footer-title::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 30px;
    height: 2px;
    background: var(--accent-color);
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 0.75rem;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    position: relative;
}

.footer-links a:hover {
    color: var(--accent-color);
    padding-left: 8px;
}

.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    margin-top: 2rem;
}

.footer-copyright p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
}

.footer-social {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.social-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border-radius: 50%;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.social-link:hover {
    background: var(--accent-color);
    color: white;
    transform: translateY(-2px);
}

.footer-legal {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
}

.legal-link {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-size: 0.9rem;
    transition: color 0.3s ease;
}

.legal-link:hover {
    color: var(--accent-color);
}

.separator {
    color: rgba(255, 255, 255, 0.5);
}

.support-banner {
    background: rgba(16, 185, 129, 0.1);
    border-radius: 15px;
    padding: 1.5rem;
    margin-top: 2rem;
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.support-content {
    display: flex;
    align-items: center;
}

.support-content i {
    font-size: 2rem;
}

.support-content h6 {
    color: white;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.support-content p {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .footer-section .row.g-4 {
        text-align: center;
    }
    
    .footer-contact .contact-item {
        justify-content: center;
        margin-bottom: 1rem;
    }
    
    .footer-legal {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .separator {
        display: none;
    }
    
    .support-content {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .support-content i {
        font-size: 1.5rem;
    }
}

@media (max-width: 576px) {
    .footer-section {
        padding: 2rem 0;
    }
    
    .support-banner {
        padding: 1rem;
        margin-top: 1rem;
    }
}
</style>