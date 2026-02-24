
<style>
    :root {
        --primary-yellow: #FFD700;
        --primary-red: #D62828;
        --primary-black: #121212;
        --primary-white: #FFFFFF;
        --light-gray: #F8F9FA;
        --medium-gray: #E9ECEF;
        --dark-gray: #6C757D;
        --border-gray: #E0E0E0;
        --accent-soft-red: rgba(214, 40, 40, 0.05);
        --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    /* Overall Footer Styling */
    .professional-footer {
        background-color: #fcf8f8;
        border-top: 1px solid var(--border-gray);
        padding: 80px 0 0;
        font-family: 'Inter', sans-serif;
        overflow: hidden;
        position: relative;
    }

    /* Decorative background element */
    .professional-footer::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, var(--accent-soft-red) 0%, transparent 70%);
        z-index: 0;
    }

    .footer-container {
        position: relative;
        z-index: 1;
    }

    /* Brand & Identity */
    .footer-logo {
        display: flex;
        flex-direction: column;
        margin-bottom: 1.5rem;
    }

    .footer-brand {
        font-size: 2.2rem;
        font-weight: 900;
        color: var(--primary-red);
        line-height: 1;
        text-decoration: none;
        letter-spacing: -1px;
        transition: var(--transition);
    }


    .footer-tagline {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--dark-gray);
        margin-top: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Headings */
    .footer-heading {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--primary-black);
        margin-bottom: 2rem;
        position: relative;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .footer-heading::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -8px;
        width: 35px;
        height: 4px;
        background-color: var(--primary-red);
        border-radius: 10px;
    }

    /* Links */
    .footer-links {
        list-style: none;
        padding-left: 0;
        margin-bottom: 1.5rem;
    }

    .footer-links li {
        margin-bottom: 1rem;
        transition: var(--transition);
    }

    .footer-links a {
        color: var(--dark-gray);
        text-decoration: none;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        font-weight: 500;
        transition: var(--transition);
    }

    .footer-links li:hover {
        transform: translateX(10px);
    }

    .footer-links li:hover a {
        color: var(--primary-red);
    }

    .footer-links a i {
        margin-right: 12px;
        font-size: 1rem;
        color: var(--primary-red);
        display: inline-block;
    }

    /* Contact Section */
    .contact-item {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        padding: 12px;
        border-radius: 15px;
        transition: var(--transition);
        background: var(--light-gray);
        border: 1px solid transparent;
    }

    .contact-item:hover {
        background: var(--primary-white);
        border-color: var(--primary-red);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }

    .contact-icon {
        background-color: var(--primary-red);
        color: var(--primary-white);
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        flex-shrink: 0;
        font-size: 1.2rem;
    }

    .contact-text strong {
        color: var(--primary-black);
        font-size: 0.8rem;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }
    
    .contact-text a, .contact-text span {
        font-weight: 700;
        color: var(--primary-black);
        text-decoration: none;
    }

    /* Enhanced CTA Box */
    .footer-cta {
        background: linear-gradient(135deg, #121212 0%, #333333 100%);
        border-radius: 20px;
        padding: 25px;
        margin-top: 25px;
        color: white;                                                               
        position: relative;
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }





    .footer-cta h5 {
        color: var(--primary-yellow);
        font-weight: 800;
    }

    .btn-quote {
        background-color: var(--primary-red);
        color: white;
        border: none;
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 15px;
        transition: var(--transition);
    }

    .btn-quote:hover {
        background-color: var(--primary-white);
        color: var(--primary-red);
        transform: translateY(-3px);
    }

    /* Ratings & Socials */
    .google-rating-footer {
        display: inline-flex;
        align-items: center;
        background-color: #fff8e1;
        padding: 10px 20px;
        border-radius: 50px;
        margin: 20px 0;
        border: 1px solid #ffe082;
    }

    .stars {
        color: #ffa000;
        margin-right: 10px;
        font-size: 1rem;
    }

    .social-links {
        display: flex;
        gap: 15px;
    }

    .social-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background-color: var(--light-gray);
        color: var(--primary-black);
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: var(--transition);
        font-size: 1.2rem;
        border: 1px solid var(--border-gray);
    }

    .social-icon:hover {
        background-color: var(--primary-red);
        color: white;
        transform: scale(1.1) rotate(10deg);
        border-color: var(--primary-red);
    }

    /* Certification Section */
    .certification-row {
        border-top: 1px solid var(--border-gray);
        padding: 40px 0;
        margin-top: 60px;
        background-color: var(--light-gray);
    }

    .badge-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        color: var(--primary-black);
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
    }

    .badge-item i {
        font-size: 2rem;
        color: var(--primary-red);
        margin-bottom: 5px;
    }

    /* Bottom Bar */
    .footer-bottom {
        padding: 25px 0;
        background-color: var(--primary-black);
        color: rgba(255,255,255,0.7);
    }

    .footer-bottom-links a {
        color: rgba(255,255,255,0.7);
        text-decoration: none;
        font-size: 0.85rem;
        margin-left: 20px;
        transition: var(--transition);
    }

    .footer-bottom-links a:hover {
        color: var(--primary-yellow);
    }

    @media (max-width: 991px) {
        .footer-bottom-links { text-align: center; margin-top: 15px; }
        .copyright { text-align: center; }
    }
</style>

<footer class="professional-footer">
    <div class="container footer-container">
        <div class="row">
            <!-- Company Info -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="footer-logo">
                                        <a href="<?= site_url(''); ?>" class="footer-brand mb-2"><img src="<?=base_url()?>assets/images/logo/logo.png" class="logo-image"></a>

                </div>
                
                <p class="text-muted mb-4" style="line-height: 1.8;">
                    Trusted by thousands for seamless home and office transitions. We combine advanced logistics with personalized care to move your world safely.
                </p>
                
                <div class="google-rating-footer">
                    <div class="stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                    </div>
                    <div class="rating-text" style="font-weight: 800;">4.9/5 Rating</div>
                </div>
                
                <div class="social-links mt-3">
                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4 ps-lg-5">
                <h4 class="footer-heading">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?=site_url(''); ?>"><i class="bi bi-arrow-right-short"></i> Home</a></li>
                    <li><a href="<?=site_url('about'); ?>"><i class="bi bi-arrow-right-short"></i> About Us</a></li>
                    <li><a href="<?=site_url('pricing'); ?>"><i class="bi bi-arrow-right-short"></i> Pricing</a></li>
                   <li><a href="<?= base_url(); ?>#testimonials"><i class="bi bi-arrow-right-short"></i> Testimonials </a></li>
                    <li><a href="<?=site_url('blog'); ?>"><i class="bi bi-arrow-right-short"></i> Blog</a></li>
                    <li><a href="<?=site_url('our-branches'); ?>"><i class="bi bi-arrow-right-short"></i> Locations</a></li>
                </ul>
            </div>
            
            <!-- Services -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h4 class="footer-heading">Our Services</h4>
                <ul class="footer-links">
                    <li><a href="<?=site_url('home-relocation'); ?>"><i class="bi bi-house-door"></i> Home Relocation</a></li>
                    <li><a href="<?=site_url('office-relocation'); ?>"><i class="bi bi-building"></i> Office Relocation</a></li>
                    <li><a href="<?=site_url('car-transportation'); ?>"><i class="bi bi-car-front"></i> Car Transportation</a></li>
                    <li><a href="<?=site_url('bike-transportation'); ?>"><i class="bi bi-bicycle"></i> Bike Transportation</a></li>
                    <li><a href="<?=site_url('warehouse'); ?>"><i class="bi bi-boxes"></i> Warehouse Storage</a></li>
                    <li><a href="<?=site_url('packing-moving-service'); ?>"><i class="bi bi-box"></i> Packing Services</a></li>
            </ul></div>
            

            <!-- Contact -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h4 class="footer-heading">Quick Connect</h4>
                
                <div class="contact-item">
                    <div class="contact-icon"><i class="bi bi-telephone-plus"></i></div>
                    <div class="contact-text">
                        <strong>Call Center 24/7</strong>
                        <a href="<?= isset($phonehtml) ? $phonehtml : $this->comp['phonehtml'] ?>"><?= isset($phone) ? $phone : $this->comp['phone'] ?></a>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon"><i class="bi bi-envelope-paper"></i></div>
                    <div class="contact-text">
                        <strong>Official Email</strong>
                        <span>info@top3incity.com</span>
                    </div>
                </div>

                <div class="footer-cta">
                    <h5>Move Today?</h5>
                    <p class="small mb-0">Get a verified quote in 2 minutes.</p>
                    <button class="btn btn-quote">Request Callback</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Trust Badges -->
    <div class="certification-row">
        <div class="container">
            <div class="row text-center">
                <div class="col-6 col-md-3 mb-4 mb-md-0">
                    <div class="badge-item">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>100% Secure</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-4 mb-md-0">
                    <div class="badge-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>ISO Verified</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="badge-item">
                        <i class="bi bi-award-fill"></i>
                        <span>Top Rated</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="badge-item">
                        <i class="bi bi-truck-flatbed"></i>
                        <span>GPS Enabled</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bottom Bar -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="copyright">
                        © 2024 <strong>Top3incity</strong> Relocation. All Rights Reserved.
                    </div>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <div class="footer-bottom-links">
                        <a href="<?= site_url('privacy-policy') ?>">Privacy Policy</a>
                        <a href="<?= site_url('terms-condition') ?>">Terms & Conditions</a>
                        <a href="#">Sitemap</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
