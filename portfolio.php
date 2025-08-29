<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<section class="portfolio-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="hero-title">Our Portfolio</h1>
                <p class="hero-subtitle">Showcasing our expertise across electrical services, software development, security systems, and technology solutions</p>
            </div>
        </div>
    </div>
</section>
<section class="portfolio-filter py-4">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="filter-buttons text-center">
                    <button class="filter-btn active" data-filter="*">All Projects</button>
                    <button class="filter-btn" data-filter=".electrical">Electrical</button>
                    <button class="filter-btn" data-filter=".software">Software</button>
                    <button class="filter-btn" data-filter=".security">Security</button>
                    <button class="filter-btn" data-filter=".networking">Networking</button>
                    <button class="filter-btn" data-filter=".automation">Automation</button>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="portfolio-section py-5">
    <div class="container">
        <div class="row g-4" id="portfolio-grid">
            
            <div class="col-lg-4 col-md-6 portfolio-item electrical">
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="assets/img/portfolio/port1.webp" style="width:100%; height:300px; object-fit:contain; border-radius:10px;"   alt="Switchboard Installation" class="img-fluid">
                        <div class="portfolio-overlay">
                            <div class="portfolio-overlay-content">
                                <a href="#portfolioModal1" data-bs-toggle="modal" class="portfolio-link">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-category">Electrical Services</div>
                        <h4 class="portfolio-title">Commercial Switchboard Upgrade</h4>
                        <p class="portfolio-description">Complete electrical system modernization for a 50-unit commercial complex</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item electrical">
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="/placeholder.svg?height=300&width=400" alt="LED Lighting" class="img-fluid">
                        <div class="portfolio-overlay">
                            <div class="portfolio-overlay-content">
                                <a href="#portfolioModal2" data-bs-toggle="modal" class="portfolio-link">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-category">Electrical Services</div>
                        <h4 class="portfolio-title">LED Lighting Solutions</h4>
                        <p class="portfolio-description">Energy-efficient LED lighting installation for corporate headquarters</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 portfolio-item software">
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="/placeholder.svg?height=300&width=400" alt="E-commerce Platform" class="img-fluid">
                        <div class="portfolio-overlay">
                            <div class="portfolio-overlay-content">
                                <a href="#portfolioModal3" data-bs-toggle="modal" class="portfolio-link">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-category">Software Development</div>
                        <h4 class="portfolio-title">E-commerce Platform</h4>
                        <p class="portfolio-description">Custom online marketplace with inventory management and payment integration</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item software">
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="/placeholder.svg?height=300&width=400" alt="Mobile App" class="img-fluid">
                        <div class="portfolio-overlay">
                            <div class="portfolio-overlay-content">
                                <a href="#portfolioModal4" data-bs-toggle="modal" class="portfolio-link">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-category">Software Development</div>
                        <h4 class="portfolio-title">Business Management App</h4>
                        <p class="portfolio-description">Cross-platform mobile application for field service management</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 portfolio-item security">
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="/placeholder.svg?height=300&width=400" alt="CCTV System" class="img-fluid">
                        <div class="portfolio-overlay">
                            <div class="portfolio-overlay-content">
                                <a href="#portfolioModal5" data-bs-toggle="modal" class="portfolio-link">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-category">Security Systems</div>
                        <h4 class="portfolio-title">Comprehensive CCTV System</h4>
                        <p class="portfolio-description">24-camera surveillance system with remote monitoring capabilities</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item security">
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="/placeholder.svg?height=300&width=400" alt="Access Control" class="img-fluid">
                        <div class="portfolio-overlay">
                            <div class="portfolio-overlay-content">
                                <a href="#portfolioModal6" data-bs-toggle="modal" class="portfolio-link">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-category">Security Systems</div>
                        <h4 class="portfolio-title">Biometric Access Control</h4>
                        <p class="portfolio-description">Multi-level security system with fingerprint and card access</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 portfolio-item networking">
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="/placeholder.svg?height=300&width=400" alt="Network Infrastructure" class="img-fluid">
                        <div class="portfolio-overlay">
                            <div class="portfolio-overlay-content">
                                <a href="#portfolioModal7" data-bs-toggle="modal" class="portfolio-link">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-category">Networking</div>
                        <h4 class="portfolio-title">Enterprise Network Setup</h4>
                        <p class="portfolio-description">Complete network infrastructure for 200+ employee organization</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item automation">
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="/placeholder.svg?height=300&width=400" alt="Smart Office" class="img-fluid">
                        <div class="portfolio-overlay">
                            <div class="portfolio-overlay-content">
                                <a href="#portfolioModal8" data-bs-toggle="modal" class="portfolio-link">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-category">Smart Automation</div>
                        <h4 class="portfolio-title">Smart Office Integration</h4>
                        <p class="portfolio-description">Automated lighting, climate control, and meeting room systems</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 portfolio-item automation">
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="/placeholder.svg?height=300&width=400" alt="Digital Signage" class="img-fluid">
                        <div class="portfolio-overlay">
                            <div class="portfolio-overlay-content">
                                <a href="#portfolioModal9" data-bs-toggle="modal" class="portfolio-link">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="portfolio-content">
                        <div class="portfolio-category">Digital Solutions</div>
                        <h4 class="portfolio-title">Digital Signage Network</h4>
                        <p class="portfolio-description">Interactive display system for retail chain with content management</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="portfolio-modal modal fade" id="portfolioModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Commercial Switchboard Upgrade</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-8">
                        <img src="/placeholder.svg?height=400&width=600" alt="Project Details" class="img-fluid mb-4">
                    </div>
                    <div class="col-lg-4">
                        <h6>Project Details</h6>
                        <ul class="list-unstyled project-details">
                            <li><strong>Client:</strong> Kampala Business Center</li>
                            <li><strong>Category:</strong> Electrical Services</li>
                            <li><strong>Duration:</strong> 3 weeks</li>
                            <li><strong>Team Size:</strong> 6 electricians</li>
                        </ul>
                        <h6>Services Provided</h6>
                        <ul>
                            <li>Complete electrical assessment</li>
                            <li>Switchboard design & installation</li>
                            <li>Safety compliance certification</li>
                            <li>24/7 emergency support setup</li>
                        </ul>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <p>This comprehensive electrical upgrade project involved modernizing the entire electrical infrastructure for a 50-unit commercial complex in Kampala. Our team successfully replaced outdated switchboards with modern, energy-efficient systems while ensuring zero downtime for businesses.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<section class="portfolio-cta py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="cta-title">Ready to Start Your Project?</h2>
                <p class="cta-subtitle">Let's discuss how we can bring your vision to life with our comprehensive technical expertise</p>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <a href="contact.php" class="btn btn-accent btn-lg me-3">Start Project</a>
                <a href="tel:0754255223" class="btn btn-outline-light btn-lg">Call Now</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
<script src="js/scripts.js" defer></script>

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

/* Portfolio Hero */
.portfolio-hero {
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

/* Portfolio Filter */
.portfolio-filter {
    background: var(--light-bg);
}

.filter-buttons {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 1rem;
}

.filter-btn {
    background: white;
    border: 2px solid var(--border-color);
    color: var(--text-color);
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--accent-color);
    border-color: var(--accent-color);
    color: white;
    transform: translateY(-2px);
}

/* Portfolio Cards */
.portfolio-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
    height: 100%;
}

.portfolio-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.portfolio-image {
    position: relative;
    overflow: hidden;
    height: 250px;
}

.portfolio-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.portfolio-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(22, 78, 99, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.portfolio-card:hover .portfolio-overlay {
    opacity: 1;
}

.portfolio-card:hover .portfolio-image img {
    transform: scale(1.1);
}

.portfolio-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    background: var(--accent-color);
    border-radius: 50%;
    color: white;
    text-decoration: none;
    font-size: 1.5rem;
    transition: all 0.3s ease;
}

.portfolio-link:hover {
    background: white;
    color: var(--accent-color);
    transform: scale(1.1);
}

.portfolio-content {
    padding: 2rem;
}

.portfolio-category {
    color: var(--accent-color);
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.portfolio-title {
    color: var(--primary-color);
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.portfolio-description {
    color: var(--text-color);
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 0;
}

/* Portfolio Modals */
.portfolio-modal .modal-content {
    border-radius: 20px;
    border: none;
}

.portfolio-modal .modal-header {
    background: var(--primary-color);
    color: white;
    border-radius: 20px 20px 0 0;
}

.portfolio-modal .btn-close {
    filter: invert(1);
}

.project-details li {
    padding: 0.25rem 0;
    border-bottom: 1px solid var(--border-color);
}

.project-details li:last-child {
    border-bottom: none;
}

/* CTA Section */
.portfolio-cta {
    background: linear-gradient(135deg, var(--primary-color) 0%, #0891b2 100%);
    color: white;
}

.cta-title {
    color: white;
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.cta-subtitle {
    opacity: 0.9;
    font-size: 1.1rem;
    margin-bottom: 0;
}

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
    
    .filter-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .filter-btn {
        width: 200px;
    }
    
    .portfolio-hero {
        padding: 6rem 0 3rem;
    }
    
    .portfolio-cta .btn {
        display: block;
        width: 100%;
        margin-bottom: 1rem;
    }
}

@media (max-width: 576px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .portfolio-content {
        padding: 1.5rem;
    }
}
</style>

<script>
// Portfolio filtering functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filterValue = this.getAttribute('data-filter');
            
            portfolioItems.forEach(item => {
                if (filterValue === '*' || item.classList.contains(filterValue.substring(1))) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 100);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
});
</script>

</body>
</html>