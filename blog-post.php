<?php
// Get the blog post ID from URL parameter
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Sample blog posts data (in a real application, this would come from a database)
$blog_posts = [
    1 => [
        'title' => 'The Future of Smart Home Automation in Uganda',
        'content' => '<p>Smart home technology is rapidly transforming how we interact with our living spaces. At Mima Technologies, we\'ve been at the forefront of bringing cutting-edge automation solutions to Ugandan homes and businesses.</p>
        
        <h3>What is Smart Home Automation?</h3>
        <p>Smart home automation involves integrating various electronic devices and systems in your home to work together seamlessly. This includes lighting, security systems, climate control, entertainment systems, and more.</p>
        
        <h3>Benefits of Smart Automation</h3>
        <ul>
            <li><strong>Energy Efficiency:</strong> Automated systems can significantly reduce energy consumption by optimizing usage patterns.</li>
            <li><strong>Enhanced Security:</strong> Integrated security systems provide comprehensive protection with real-time monitoring.</li>
            <li><strong>Convenience:</strong> Control multiple systems from a single interface, whether at home or remotely.</li>
            <li><strong>Cost Savings:</strong> Long-term savings through efficient energy use and reduced maintenance costs.</li>
        </ul>
        
        <h3>Our Smart Home Solutions</h3>
        <p>We offer comprehensive smart home packages that include:</p>
        <ul>
            <li>Automated lighting control systems</li>
            <li>Smart door locks and access control</li>
            <li>Climate control automation</li>
            <li>Integrated security and surveillance</li>
            <li>Home theater and entertainment systems</li>
        </ul>
        
        <p>Ready to transform your home into a smart home? Contact our team today for a consultation.</p>',
        'excerpt' => 'Discover how smart home automation is revolutionizing modern living in Uganda and how Mima Technologies can help you upgrade your space.',
        'author' => 'Sarah Nakamya',
        'date' => '2025-01-15',
        'category' => 'Smart Automation',
        'image' => '/placeholder.svg?height=400&width=800&text=Smart+Home+Automation',
        'tags' => ['Smart Home', 'Automation', 'IoT', 'Technology'],
        'reading_time' => '5 min read'
    ],
    2 => [
        'title' => 'Essential Electrical Safety Tips for Your Business',
        'content' => '<p>Electrical safety should be a top priority for every business owner. Proper electrical maintenance not only ensures the safety of your employees and customers but also protects your valuable equipment and prevents costly downtime.</p>
        
        <h3>Common Electrical Hazards in the Workplace</h3>
        <p>Understanding potential electrical hazards is the first step in prevention:</p>
        <ul>
            <li>Overloaded circuits and power strips</li>
            <li>Damaged or frayed electrical cords</li>
            <li>Improper use of extension cords</li>
            <li>Wet conditions near electrical equipment</li>
            <li>Lack of proper grounding</li>
        </ul>
        
        <h3>Prevention Strategies</h3>
        <p>Implement these safety measures to protect your business:</p>
        <ol>
            <li><strong>Regular Inspections:</strong> Schedule quarterly electrical system inspections</li>
            <li><strong>Employee Training:</strong> Educate staff on electrical safety protocols</li>
            <li><strong>Proper Equipment:</strong> Use only certified electrical equipment and components</li>
            <li><strong>Professional Installation:</strong> Always use licensed electricians for installations</li>
        </ol>
        
        <p>At Mima Technologies, our certified electricians provide comprehensive electrical safety audits and maintenance services to keep your business running safely and efficiently.</p>',
        'excerpt' => 'Learn essential electrical safety practices that every business should implement to protect employees, equipment, and operations.',
        'author' => 'James Okello',
        'date' => '2025-01-10',
        'category' => 'Electrical Services',
        'image' => '/placeholder.svg?height=400&width=800&text=Electrical+Safety',
        'tags' => ['Electrical Safety', 'Business', 'Maintenance', 'Prevention'],
        'reading_time' => '4 min read'
    ],
    3 => [
        'title' => 'Why Your Business Needs Professional CCTV Installation',
        'content' => '<p>In today\'s security-conscious world, having a reliable surveillance system is crucial for protecting your business assets, employees, and customers. Professional CCTV installation offers numerous advantages over DIY solutions.</p>
        
        <h3>Benefits of Professional CCTV Systems</h3>
        <ul>
            <li><strong>Crime Deterrence:</strong> Visible cameras significantly reduce theft and vandalism</li>
            <li><strong>Evidence Collection:</strong> High-quality footage provides valuable evidence for investigations</li>
            <li><strong>Remote Monitoring:</strong> Access your cameras from anywhere using mobile apps</li>
            <li><strong>Employee Safety:</strong> Monitor workplace safety and respond quickly to incidents</li>
            <li><strong>Insurance Benefits:</strong> Many insurers offer discounts for businesses with security systems</li>
        </ul>
        
        <h3>Choosing the Right CCTV System</h3>
        <p>Consider these factors when selecting a surveillance system:</p>
        <ul>
            <li>Coverage area and camera placement</li>
            <li>Image quality and night vision capabilities</li>
            <li>Storage requirements and retention periods</li>
            <li>Integration with existing security systems</li>
            <li>Scalability for future expansion</li>
        </ul>
        
        <p>Our security experts at Mima Technologies design custom CCTV solutions tailored to your specific business needs and budget.</p>',
        'excerpt' => 'Discover the advantages of professional CCTV installation and how it can enhance your business security and peace of mind.',
        'author' => 'David Ssemakula',
        'date' => '2025-01-05',
        'category' => 'Security Systems',
        'image' => '/placeholder.svg?height=400&width=800&text=CCTV+Security',
        'tags' => ['CCTV', 'Security', 'Surveillance', 'Business Protection'],
        'reading_time' => '6 min read'
    ],
    4 => [
        'title' => 'Building Robust Network Infrastructure for Growing Businesses',
        'content' => '<p>As businesses grow and embrace digital transformation, having a robust network infrastructure becomes critical for success. A well-designed network ensures reliable connectivity, supports business applications, and scales with your organization.</p>
        
        <h3>Key Components of Business Network Infrastructure</h3>
        <ul>
            <li><strong>Structured Cabling:</strong> The foundation of any reliable network</li>
            <li><strong>Network Switches:</strong> Connect devices and manage traffic efficiently</li>
            <li><strong>Wireless Access Points:</strong> Provide seamless Wi-Fi coverage</li>
            <li><strong>Firewalls:</strong> Protect against security threats</li>
            <li><strong>Network Monitoring:</strong> Ensure optimal performance and uptime</li>
        </ul>
        
        <h3>Planning Your Network Upgrade</h3>
        <p>Consider these factors when planning your network infrastructure:</p>
        <ol>
            <li>Current and future bandwidth requirements</li>
            <li>Number of users and devices</li>
            <li>Security and compliance requirements</li>
            <li>Budget and timeline constraints</li>
            <li>Integration with cloud services</li>
        </ol>
        
        <p>Our network specialists help businesses design and implement scalable network solutions that support growth and enhance productivity.</p>',
        'excerpt' => 'Learn how to build a network infrastructure that supports your business growth and digital transformation initiatives.',
        'author' => 'Peter Kiwanuka',
        'date' => '2024-12-28',
        'category' => 'Networking',
        'image' => '/placeholder.svg?height=400&width=800&text=Network+Infrastructure',
        'tags' => ['Networking', 'Infrastructure', 'Business Growth', 'IT'],
        'reading_time' => '7 min read'
    ],
    5 => [
        'title' => 'Custom Software Development: Transforming Business Operations',
        'content' => '<p>In an increasingly digital world, off-the-shelf software solutions often fall short of meeting unique business requirements. Custom software development offers the flexibility and functionality needed to streamline operations and gain competitive advantages.</p>
        
        <h3>When to Consider Custom Software</h3>
        <p>Custom software development is ideal when:</p>
        <ul>
            <li>Existing solutions don\'t meet your specific needs</li>
            <li>You need integration with legacy systems</li>
            <li>Your business processes are unique or complex</li>
            <li>You want to gain a competitive advantage</li>
            <li>Scalability and flexibility are priorities</li>
        </ul>
        
        <h3>Our Development Process</h3>
        <ol>
            <li><strong>Requirements Analysis:</strong> Understanding your business needs and objectives</li>
            <li><strong>System Design:</strong> Creating architecture and user interface designs</li>
            <li><strong>Development:</strong> Building the software using modern technologies</li>
            <li><strong>Testing:</strong> Comprehensive testing to ensure quality and reliability</li>
            <li><strong>Deployment:</strong> Smooth rollout and user training</li>
            <li><strong>Support:</strong> Ongoing maintenance and updates</li>
        </ol>
        
        <p>From web applications to mobile apps and enterprise systems, our development team creates solutions that drive business success.</p>',
        'excerpt' => 'Explore how custom software development can transform your business operations and provide competitive advantages.',
        'author' => 'Grace Namukasa',
        'date' => '2024-12-20',
        'category' => 'Software Development',
        'image' => '/placeholder.svg?height=400&width=800&text=Custom+Software',
        'tags' => ['Software Development', 'Custom Solutions', 'Business Transformation', 'Technology'],
        'reading_time' => '8 min read'
    ],
    6 => [
        'title' => 'LED Lighting Solutions: Energy Efficiency and Cost Savings',
        'content' => '<p>LED lighting technology has revolutionized the way we illuminate our homes and businesses. With significant energy savings, longer lifespan, and improved light quality, LED solutions offer compelling benefits for property owners.</p>
        
        <h3>Advantages of LED Lighting</h3>
        <ul>
            <li><strong>Energy Efficiency:</strong> Use up to 80% less energy than traditional incandescent bulbs</li>
            <li><strong>Long Lifespan:</strong> Last 25-50 times longer than incandescent bulbs</li>
            <li><strong>Better Light Quality:</strong> Provide consistent, high-quality illumination</li>
            <li><strong>Environmental Benefits:</strong> Reduce carbon footprint and waste</li>
            <li><strong>Lower Maintenance:</strong> Fewer replacements mean reduced maintenance costs</li>
        </ul>
        
        <h3>LED Applications</h3>
        <p>LED lighting is suitable for various applications:</p>
        <ul>
            <li>Office and commercial spaces</li>
            <li>Retail and hospitality environments</li>
            <li>Industrial and warehouse facilities</li>
            <li>Outdoor and landscape lighting</li>
            <li>Residential homes and apartments</li>
        </ul>
        
        <h3>Return on Investment</h3>
        <p>While LED fixtures may have higher upfront costs, the long-term savings are substantial:</p>
        <ul>
            <li>Reduced electricity bills</li>
            <li>Lower maintenance and replacement costs</li>
            <li>Potential utility rebates and incentives</li>
            <li>Increased property value</li>
        </ul>
        
        <p>Our lighting specialists can conduct an energy audit and design a custom LED solution that maximizes your savings and improves your lighting quality.</p>',
        'excerpt' => 'Discover how LED lighting solutions can dramatically reduce energy costs while improving light quality for your property.',
        'author' => 'James Okello',
        'date' => '2024-12-15',
        'category' => 'Electrical Services',
        'image' => '/placeholder.svg?height=400&width=800&text=LED+Lighting',
        'tags' => ['LED Lighting', 'Energy Efficiency', 'Cost Savings', 'Sustainability'],
        'reading_time' => '6 min read'
    ]
];

// Get the current post or default to post 1
$current_post = isset($blog_posts[$post_id]) ? $blog_posts[$post_id] : $blog_posts[1];

// Get related posts (same category, excluding current post)
$related_posts = [];
foreach ($blog_posts as $id => $post) {
    if ($id != $post_id && $post['category'] == $current_post['category'] && count($related_posts) < 3) {
        $related_posts[$id] = $post;
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

 Blog Post Hero 
<section class="blog-post-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="post-meta mb-3">
                    <span class="category-badge"><?php echo $current_post['category']; ?></span>
                    <span class="reading-time"><?php echo $current_post['reading_time']; ?></span>
                </div>
                <h1 class="post-title"><?php echo $current_post['title']; ?></h1>
                <div class="post-info">
                    <div class="author-info">
                        <img src="/placeholder.svg?height=50&width=50" alt="<?php echo $current_post['author']; ?>" class="author-avatar">
                        <div class="author-details">
                            <span class="author-name"><?php echo $current_post['author']; ?></span>
                            <span class="post-date"><?php echo date('F j, Y', strtotime($current_post['date'])); ?></span>
                        </div>
                    </div>
                    <div class="social-share">
                        <span class="share-label">Share:</span>
                        <a href="#!" class="share-btn" aria-label="Share on Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#!" class="share-btn" aria-label="Share on Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#!" class="share-btn" aria-label="Share on LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#!" class="share-btn" aria-label="Copy Link">
                            <i class="fas fa-link"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

 Blog Post Content 
<section class="blog-post-content py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                 Featured Image 
                <div class="post-featured-image mb-5">
                    <img src="<?php echo $current_post['image']; ?>" alt="<?php echo $current_post['title']; ?>" class="img-fluid">
                </div>

                 Post Content 
                <div class="post-content">
                    <?php echo $current_post['content']; ?>
                </div>

                 Post Tags 
                <div class="post-tags mt-5">
                    <h6>Tags:</h6>
                    <div class="tags-list">
                        <?php foreach ($current_post['tags'] as $tag): ?>
                            <span class="tag-item"><?php echo $tag; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                 Author Bio 
                <div class="author-bio mt-5">
                    <div class="author-card">
                        <img src="/placeholder.svg?height=80&width=80" alt="<?php echo $current_post['author']; ?>" class="author-image">
                        <div class="author-content">
                            <h5><?php echo $current_post['author']; ?></h5>
                            <p>Expert professional at Mima Technologies with extensive experience in <?php echo strtolower($current_post['category']); ?>. Passionate about delivering innovative solutions and sharing industry insights.</p>
                            <div class="author-social">
                                <a href="#!" class="social-link" aria-label="LinkedIn Profile">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="#!" class="social-link" aria-label="Twitter Profile">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="mailto:info@mimatechnologies.com" class="social-link" aria-label="Email">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                 Comments Section 
                <div class="comments-section mt-5">
                    <h4>Leave a Comment</h4>
                    <form class="comment-form">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" placeholder="Your Email" required>
                            </div>
                            <div class="col-12">
                                <textarea class="form-control" rows="5" placeholder="Your Comment" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-accent">Post Comment</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

             Sidebar 
            <div class="col-lg-4">
                <div class="blog-sidebar">
                     Contact CTA 
                    <div class="sidebar-widget contact-cta">
                        <h5>Need Our Services?</h5>
                        <p>Ready to implement the solutions discussed in this article?</p>
                        <a href="contact.php" class="btn btn-accent btn-sm">Get Free Quote</a>
                        <a href="tel:0754255223" class="btn btn-outline-primary btn-sm mt-2">Call Now</a>
                    </div>

                     Related Posts 
                    <?php if (!empty($related_posts)): ?>
                    <div class="sidebar-widget">
                        <h5>Related Articles</h5>
                        <div class="related-posts">
                            <?php foreach ($related_posts as $id => $post): ?>
                            <div class="related-post-item">
                                <img src="<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>" class="related-post-image">
                                <div class="related-post-content">
                                    <h6><a href="blog-post.php?id=<?php echo $id; ?>"><?php echo $post['title']; ?></a></h6>
                                    <span class="related-post-date"><?php echo date('M j, Y', strtotime($post['date'])); ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                     Categories 
                    <div class="sidebar-widget">
                        <h5>Categories</h5>
                        <ul class="category-list">
                            <li><a href="blog.php?category=electrical">Electrical Services <span>(15)</span></a></li>
                            <li><a href="blog.php?category=software">Software Development <span>(12)</span></a></li>
                            <li><a href="blog.php?category=security">Security Systems <span>(8)</span></a></li>
                            <li><a href="blog.php?category=networking">Networking <span>(10)</span></a></li>
                            <li><a href="blog.php?category=automation">Smart Automation <span>(6)</span></a></li>
                        </ul>
                    </div>

                     Newsletter 
                    <div class="sidebar-widget newsletter-widget">
                        <h5>Stay Updated</h5>
                        <p>Get the latest insights and tips delivered to your inbox.</p>
                        <form class="newsletter-form">
                            <div class="input-group">
                                <input type="email" class="form-control" placeholder="Your email">
                                <button class="btn btn-accent" type="submit">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

 Related Posts Section 
<?php if (!empty($related_posts)): ?>
<section class="related-posts-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">You Might Also Like</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($related_posts as $id => $post): ?>
            <div class="col-lg-4">
                <div class="blog-card h-100">
                    <div class="blog-image">
                        <img src="<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>" class="img-fluid">
                        <div class="blog-category"><?php echo $post['category']; ?></div>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-date"><?php echo date('M j, Y', strtotime($post['date'])); ?></span>
                            <span class="blog-reading-time"><?php echo $post['reading_time']; ?></span>
                        </div>
                        <h4><a href="blog-post.php?id=<?php echo $id; ?>"><?php echo $post['title']; ?></a></h4>
                        <p><?php echo $post['excerpt']; ?></p>
                        <div class="blog-footer">
                            <div class="blog-author">
                                <img src="/placeholder.svg?height=30&width=30" alt="<?php echo $post['author']; ?>">
                                <span><?php echo $post['author']; ?></span>
                            </div>
                            <a href="blog-post.php?id=<?php echo $id; ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

 Navigation 
<section class="post-navigation py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <?php if ($post_id > 1): ?>
                <a href="blog-post.php?id=<?php echo $post_id - 1; ?>" class="nav-link prev-post">
                    <i class="fas fa-arrow-left"></i>
                    <span>Previous Post</span>
                </a>
                <?php endif; ?>
            </div>
            <div class="col-md-6 text-end">
                <?php if ($post_id < count($blog_posts)): ?>
                <a href="blog-post.php?id=<?php echo $post_id + 1; ?>" class="nav-link next-post">
                    <span>Next Post</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12 text-center">
                <a href="blog.php" class="btn btn-outline-primary">Back to Blog</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

 Scripts 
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

/* Blog Post Hero */
.blog-post-hero {
    background: linear-gradient(135deg, var(--primary-color) 0%, #0891b2 100%);
    color: white;
    padding: 8rem 0 4rem;
    margin-top: 70px;
}

.post-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.category-badge {
    background: var(--accent-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.reading-time {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
}

.post-title {
    font-size: 2.5rem;
    font-weight: 900;
    margin-bottom: 2rem;
    line-height: 1.2;
}

.post-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.author-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.author-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: 2px solid var(--accent-color);
}

.author-details {
    display: flex;
    flex-direction: column;
}

.author-name {
    font-weight: 600;
    font-size: 1rem;
}

.post-date {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
}

.social-share {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.share-label {
    font-size: 0.9rem;
    opacity: 0.8;
}

.share-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border-radius: 50%;
    text-decoration: none;
    transition: all 0.3s ease;
}

.share-btn:hover {
    background: var(--accent-color);
    color: white;
    transform: translateY(-2px);
}

/* Post Content */
.post-featured-image img {
    border-radius: 15px;
    box-shadow: var(--shadow-lg);
}

.post-content {
    font-size: 1.1rem;
    line-height: 1.8;
}

.post-content h3 {
    color: var(--primary-color);
    margin: 2rem 0 1rem;
    font-size: 1.5rem;
}

.post-content ul, .post-content ol {
    margin: 1.5rem 0;
    padding-left: 2rem;
}

.post-content li {
    margin-bottom: 0.5rem;
}

.post-content p {
    margin-bottom: 1.5rem;
}

/* Post Tags */
.post-tags h6 {
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.tags-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.tag-item {
    background: var(--light-bg);
    color: var(--primary-color);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    border: 1px solid var(--border-color);
}

/* Author Bio */
.author-bio {
    border-top: 1px solid var(--border-color);
    padding-top: 2rem;
}

.author-card {
    display: flex;
    gap: 1.5rem;
    background: var(--light-bg);
    padding: 2rem;
    border-radius: 15px;
}

.author-image {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    flex-shrink: 0;
}

.author-content h5 {
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.author-social {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
}

.social-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    background: var(--primary-color);
    color: white;
    border-radius: 50%;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: var(--accent-color);
    transform: translateY(-2px);
}

/* Comments Section */
.comments-section {
    border-top: 1px solid var(--border-color);
    padding-top: 2rem;
}

.comments-section h4 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
}

.comment-form .form-control {
    border: 2px solid var(--border-color);
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: border-color 0.3s ease;
}

.comment-form .form-control:focus {
    border-color: var(--accent-color);
    box-shadow: none;
}

/* Sidebar */
.blog-sidebar {
    position: sticky;
    top: 100px;
}

.sidebar-widget {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow);
}

.sidebar-widget h5 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    font-size: 1.2rem;
}

.contact-cta {
    background: linear-gradient(135deg, var(--primary-color), #0891b2);
    color: white;
    text-align: center;
}

.contact-cta h5 {
    color: white;
}

.contact-cta p {
    opacity: 0.9;
}

.related-post-item {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--border-color);
}

.related-post-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.related-post-image {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
    flex-shrink: 0;
}

.related-post-content h6 {
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
    line-height: 1.3;
}

.related-post-content a {
    color: var(--text-color);
    text-decoration: none;
    transition: color 0.3s ease;
}

.related-post-content a:hover {
    color: var(--accent-color);
}

.related-post-date {
    font-size: 0.8rem;
    color: var(--text-color);
    opacity: 0.7;
}

.category-list {
    list-style: none;
    padding: 0;
}

.category-list li {
    margin-bottom: 0.75rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid var(--border-color);
}

.category-list li:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.category-list a {
    color: var(--text-color);
    text-decoration: none;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: color 0.3s ease;
}

.category-list a:hover {
    color: var(--accent-color);
}

.category-list span {
    background: var(--light-bg);
    color: var(--primary-color);
    padding: 0.2rem 0.5rem;
    border-radius: 10px;
    font-size: 0.8rem;
}

.newsletter-widget {
    background: var(--light-bg);
}

.newsletter-form .input-group {
    margin-top: 1rem;
}

.newsletter-form .form-control {
    border: 2px solid var(--border-color);
    border-right: none;
}

.newsletter-form .btn {
    border: 2px solid var(--accent-color);
}

/* Related Posts Section */
.related-posts-section {
    background-color: var(--light-bg);
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.blog-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
}

.blog-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.blog-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.blog-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.blog-card:hover .blog-image img {
    transform: scale(1.1);
}

.blog-category {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background: var(--accent-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.blog-content {
    padding: 1.5rem;
}

.blog-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    font-size: 0.9rem;
    color: var(--text-color);
    opacity: 0.8;
}

.blog-content h4 {
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.blog-content h4 a {
    color: var(--primary-color);
    text-decoration: none;
    transition: color 0.3s ease;
}

.blog-content h4 a:hover {
    color: var(--accent-color);
}

.blog-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
}

.blog-author {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    color: var(--text-color);
}

.blog-author img {
    width: 30px;
    height: 30px;
    border-radius: 50%;
}

.read-more {
    color: var(--accent-color);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: color 0.3s ease;
}

.read-more:hover {
    color: var(--primary-color);
}

/* Post Navigation */
.post-navigation {
    background: var(--light-bg);
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.nav-link:hover {
    color: var(--accent-color);
}

.prev-post {
    justify-content: flex-start;
}

.next-post {
    justify-content: flex-end;
}

/* Buttons */
.btn-accent {
    background-color: var(--accent-color);
    border-color: var(--accent-color);
    color: white;
    font-weight: 600;
    padding: 0.5rem 1.5rem;
    border-radius: 25px;
    transition: all 0.3s ease;
}

.btn-accent:hover {
    background-color: #059669;
    border-color: #059669;
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

/* Responsive Design */
@media (max-width: 768px) {
    .post-title {
        font-size: 2rem;
    }
    
    .post-info {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .blog-post-hero {
        padding: 6rem 0 3rem;
    }
    
    .author-card {
        flex-direction: column;
        text-align: center;
    }
    
    .blog-sidebar {
        position: static;
        margin-top: 3rem;
    }
    
    .related-post-item {
        flex-direction: column;
    }
    
    .related-post-image {
        width: 100%;
        height: 150px;
    }
}

@media (max-width: 576px) {
    .post-title {
        font-size: 1.75rem;
    }
    
    .post-content {
        font-size: 1rem;
    }
    
    .sidebar-widget {
        padding: 1.5rem;
    }
    
    .author-card {
        padding: 1.5rem;
    }
}
</style>

</body>
</html>
