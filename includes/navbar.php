<!-- Navigation -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
    <div class="container">
        <!-- Brand Section -->
        <div class="navbar-brand-wrapper">
            <a class="navbar-brand" href="index.php">
                <img src="assets/img/logos/logo.jpeg" alt="Mima Technologies Logo" class="brand-logo" />
                <div class="brand-text">
                    <span class="brand-name">MIMA TECHNOLOGIES LTD</span>
                    <span class="brand-tagline">Innovation • Integrity • Quality</span>
                </div>
            </a>
        </div>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon">
                <i class="fas fa-bars"></i>
            </span>
        </button>

        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="services.php">
                        <i class="fas fa-cogs nav-icon"></i>
                        <span>Services</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="portfolio.php">
                        <i class="fas fa-briefcase nav-icon"></i>
                        <span>Portfolio</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">
                        <i class="fas fa-info-circle nav-icon"></i>
                        <span>About</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="team.php">
                        <i class="fas fa-users nav-icon"></i>
                        <span>Team</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">
                        <i class="fas fa-envelope nav-icon"></i>
                        <span>Contact</span>
                    </a>
                </li>
                <li class="nav-item nav-cta">
                    <a class="nav-link btn-cta" href="tel:0754255223">
                        <i class="fas fa-phone nav-icon"></i>
                        <span>Call Now</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
/* Navbar Styles */
#mainNav {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(22, 78, 99, 0.1);
    transition: all 0.3s ease;
    padding: 0.5rem 0;
}

#mainNav.navbar-scrolled {
    background: rgba(255, 255, 255, 0.98);
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
    padding: 0.25rem 0;
}

/* Brand Section */
.navbar-brand-wrapper {
    display: flex;
    align-items: center;
}

.navbar-brand {
    display: flex;
    align-items: center;
    text-decoration: none;
    padding: 0;
}

.brand-logo {
    height: 50px;
    width: auto;
    border-radius: 8px;
    margin-right: 1rem;
    transition: transform 0.3s ease;
}

.brand-logo:hover {
    transform: scale(1.05);
}

.brand-text {
    display: flex;
    flex-direction: column;
}

.brand-name {
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    font-size: 1.1rem;
    color: var(--primary-color);
    line-height: 1.2;
    letter-spacing: 0.5px;
}

.brand-tagline {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.75rem;
    color: var(--accent-color);
    font-weight: 500;
    margin-top: -2px;
}

/* Mobile Toggle */
.navbar-toggler {
    border: none;
    padding: 0.5rem;
    background: var(--primary-color);
    border-radius: 8px;
    transition: all 0.3s ease;
}

.navbar-toggler:focus {
    box-shadow: none;
}

.navbar-toggler:hover {
    background: var(--accent-color);
    transform: scale(1.05);
}

.navbar-toggler-icon {
    display: flex;
    align-items: center;
    justify-content: center;
}

.navbar-toggler-icon i {
    color: white;
    font-size: 1.2rem;
}

/* Navigation Menu */
.navbar-nav {
    align-items: center;
    gap: 0.5rem;
}

.nav-item {
    margin: 0 0.25rem;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1rem !important;
    border-radius: 8px;
    font-family: 'Montserrat', sans-serif;
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--primary-color) !important;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
}

.nav-link:hover {
    background: rgba(22, 78, 99, 0.1);
    color: var(--accent-color) !important;
    transform: translateY(-1px);
}

.nav-icon {
    font-size: 0.9rem;
    opacity: 0.8;
    transition: opacity 0.3s ease;
}

.nav-link:hover .nav-icon {
    opacity: 1;
}

/* CTA Button */
.nav-cta .nav-link {
    background: var(--accent-color);
    color: white !important;
    font-weight: 700;
    border-radius: 25px;
    padding: 0.75rem 1.5rem !important;
    margin-left: 1rem;
}

.nav-cta .nav-link:hover {
    background: #059669;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.nav-cta .nav-icon {
    color: white;
}

/* Active State */
.nav-link.active {
    background: var(--primary-color);
    color: white !important;
}

.nav-link.active .nav-icon {
    color: white;
}

/* Responsive Design */
@media (max-width: 991px) {
    .brand-text {
        display: none;
    }
    
    .brand-logo {
        margin-right: 0;
        height: 45px;
    }
    
    .navbar-collapse {
        background: white;
        border-radius: 15px;
        margin-top: 1rem;
        padding: 1rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .navbar-nav {
        flex-direction: column;
        gap: 0.5rem;
        width: 100%;
    }
    
    .nav-item {
        width: 100%;
        margin: 0;
    }
    
    .nav-link {
        justify-content: flex-start;
        width: 100%;
        padding: 1rem !important;
        border-radius: 10px;
    }
    
    .nav-cta .nav-link {
        margin-left: 0;
        margin-top: 0.5rem;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    #mainNav {
        padding: 0.25rem 0;
    }
    
    .brand-logo {
        height: 40px;
    }
    
    .navbar-collapse {
        margin-top: 0.5rem;
        padding: 0.75rem;
    }
}

/* Scroll Effect */
.navbar-scrolled .brand-logo {
    height: 45px;
}

.navbar-scrolled .brand-name {
    font-size: 1rem;
}

.navbar-scrolled .brand-tagline {
    font-size: 0.7rem;
}
</style>

<script>
// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('mainNav');
    if (window.scrollY > 50) {
        navbar.classList.add('navbar-scrolled');
    } else {
        navbar.classList.remove('navbar-scrolled');
    }
});

// Active page highlighting
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage || (currentPage === '' && href === 'index.php')) {
            link.classList.add('active');
        }
    });
});
</script>