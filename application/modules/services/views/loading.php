

<div class="parallax-header">
    <?php
    $data['page_title'] = "Loading & Unloading";
    $this->load->view('includes/breadcrumb-services', $data);
    ?>
</div>

<!-- HERO & QUICK FORM -->
<section class="container-fluid hr-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 animate-up">
                <span class="hero-badge shadow-sm"><i class="bi bi-star-fill me-2"></i>India's Trusted Loading & Unloading Platform</span>
                <h1 class="display-8 fw-400 mb-4"><span style="color:red">Professional </span>Loading & Unloading Services for Safe and Efficient Relocation</h1>
                <p class="lead text-muted mb-5">
                    At <strong>Top3InCity</strong>, we help you find the most reliable loading and unloading professionals in your city. Instead of searching through countless providers, our platform connects you with the <strong>top 3 verified service partners</strong> who are trained to handle your belongings with precision and care. Whether you are moving your home, relocating an office, or shifting commercial goods, our trusted partners ensure every item is lifted, transported, and placed securely.
                </p>
                
                <div class="row g-4 mb-5">
                    <div class="col-6 col-md-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-patch-check-fill text-danger fs-4"></i>
                            <span class="fw-bold small">Top 3 Verified Experts</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-tools text-danger fs-4"></i>
                            <span class="fw-bold small">Advanced Moving Equipment</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-clock-history text-danger fs-4"></i>
                            <span class="fw-bold small">Efficient & Timely Service</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-fill-check text-danger fs-4"></i>
                            <span class="fw-bold small">Maximum Damage Protection</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo site_url('contact'); ?>" class="btn btn-main btn-lg shadow">Get Free Quotes</a>
                    <a href="<?= isset($phonehtml) ? $phonehtml : $this->comp['phonehtml'] ?>" class="btn btn-outline-dark btn-lg px-4 border-2"><i class="bi bi-telephone-outbound me-2"></i><?= isset($phone) ? $phone : $this->comp['phone'] ?></a>
                </div>
            </div>

            <div class="col-lg-5 animate-up" style="animation-delay: 0.2s;">
                <?php $this->load->view('services/card-embed'); ?>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US - EXPANDED CONTENT -->
<section class="container py-5">
    <div class="text-center mb-5 animate-up">
        <h6 class="text-danger fw-bold text-uppercase">Why Top3InCity Stands Out</h6>
        <h2 class="display-6 fw-bold">Why Top3InCity Stands Out</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-4 animate-up">
            <div class="feature-card">
                <div class="feature-icon-circle float-icon">📦</div>
                <h4 class="fw-bold">Careful Item Handling</h4>
                <p class="text-muted">Our recommended professionals follow structured lifting techniques to protect your furniture, appliances, and fragile items from damage during loading and unloading.</p>
            </div>
        </div>
        <div class="col-md-4 animate-up" style="animation-delay: 0.1s;">
            <div class="feature-card">
                <div class="feature-icon-circle float-icon text-primary">⚡</div>
                <h4 class="fw-bold">Fast & Organized Process</h4>
                <p class="text-muted">Compare efficient service providers who plan every step carefully, helping reduce delays while ensuring your belongings remain secure.</p>
            </div>
        </div>
        <div class="col-md-4 animate-up" style="animation-delay: 0.2s;">
            <div class="feature-card">
                <div class="feature-icon-circle float-icon text-warning">🛡️</div>
                <h4 class="fw-bold">Verified & Reliable Partners</h4>
                <p class="text-muted">Top3InCity connects you only with trusted experts who have strong service records, allowing you to move forward with confidence.</p>
            </div>
        </div>
    </div>
</section>

<!-- MODERN PROCESS SECTION -->
<section class="container my-5">
    <div class="process-container shadow-sm animate-up">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="fw-bold display-6">Our Loading & Unloading Process</h2>
                <p class="text-muted">4 Simple Steps to a Smooth Move</p>
            </div>
        </div>
        <div class="row g-0">
            <div class="col-md-3">
                <div class="process-step">
                    <span class="step-number">01</span>
                    <h5 class="text-danger fw-bold">Share Requirements</h5>
                    <p class="small text-muted">Tell us your location and service needs.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="process-step">
                    <span class="step-number">02</span>
                    <h5 class="text-danger fw-bold">Compare Top 3 Experts</h5>
                    <p class="small text-muted">Review verified providers and choose the best match.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="process-step">
                    <span class="step-number">03</span>
                    <h5 class="text-danger fw-bold">Professional Execution</h5>
                    <p class="small text-muted">Selected teams handle your items safely and efficiently.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="process-step">
                    <span class="step-number">04</span>
                    <h5 class="text-danger fw-bold">Smooth Completion</h5>
                    <p class="small text-muted">Enjoy a hassle-free experience with secure placement.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FINAL CONTENT & CTA -->
<section class="container py-5 text-center animate-up">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h3 class="fw-bold mb-4">Trusted Loading & Unloading Services</h3>
            <p class="text-muted mb-5">
                Simplify your relocation by choosing from the <strong>top 3 loading and unloading service providers</strong> through <strong>Top3InCity</strong>. Our platform saves you time by helping you compare trusted professionals who use proper equipment and proven methods to handle everything from heavy furniture to delicate valuables. Whether it is a residential move, office transition, or commercial transfer, selecting the right experts ensures a safer, quicker, and completely stress-free experience.
            </p>
            
            <div class="p-5 rounded-5 shadow-sm border border-2 border-danger d-inline-block w-100 bg-white">
                <h4 class="fw-bold mb-3">Plan Your Move? Let’s Get Started</h4>
                <p class="mb-4">Request free quotes from verified loading and unloading experts today and take the first step toward a safe and hassle-free relocation.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="<?= isset($phonehtml) ? $phonehtml : $this->comp['phonehtml'] ?>" class="btn btn-main px-5 py-3">Book Your Service Now</a>
                </div>
            </div>
        </div>
    </div>
</section>
