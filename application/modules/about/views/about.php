<section class="breadcrumb-section py-4">
    <div class="container text-center">
        <h1 class="fw-bold">About Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= site_url() ?>">Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    About
                </li>
            </ol>
        </nav>
    </div>
</section>

<section class="about-section py-5">
    <div class="container">
        <div class="row align-items-center g-4">

            <!-- Image Side -->
            <div class="col-lg-6">
                <div class="about-image">
                    <img src="<?=base_url()?>assets/images/about-packers.jpg" 
                         alt="Top3incity Packers and Movers Company" 
                         class="img-fluid shadow">
                </div>
            </div>

            <!-- Content Side -->
            <div class="col-lg-6">

                <span class="about-badge">
                    <i class="bi bi-award-fill me-1"></i> Top 3 Packers & Movers
                </span>

                <h2 class="fw-bold mb-3">
                    About <span class="about-highlight">Top3incity</span>
                </h2>

                <p>
                    <strong>Top3incity</strong> is one of the <strong>Top 3 Packers and Movers companies</strong> 
                    committed to delivering safe, reliable, and affordable relocation services. 
                    We specialize in home shifting, office relocation, vehicle transportation, 
                    and complete packing & moving solutions across the city.
                </p>

                <p>
                    Our professional team ensures careful packing, secure loading, 
                    safe transportation, and timely delivery of your belongings. 
                    With modern equipment and high-quality packing materials, 
                    we guarantee damage-free moving experiences.
                </p>

                <!-- Features -->
                <div class="row mt-4 g-3">

                    <div class="col-md-6">
                        <div class="feature-box d-flex align-items-center">
                            <i class="bi bi-shield-check text-danger fs-4 me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">100% Safe & Secure Moving</h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-box d-flex align-items-center">
                            <i class="bi bi-truck text-danger fs-4 me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">Modern Transport Fleet</h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-box d-flex align-items-center">
                            <i class="bi bi-clock text-danger fs-4 me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">On-Time Delivery</h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-box d-flex align-items-center">
                            <i class="bi bi-people text-danger fs-4 me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">Experienced Team</h6>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Call To Action -->
                <div class="mt-4">
                    <a href="#quote" class="btn btn-danger px-4 py-2 rounded-pill">
                        Get Free Quote
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>
<style>
.about-section {
    background: #f8f9fa;
}

.about-image img {
    border-radius: 12px;
    transition: 0.4s ease;
}

.about-image img:hover {
    transform: scale(1.03);
}

.about-badge {
    background: #dc3545;
    color: #fff;
    padding: 6px 15px;
    border-radius: 30px;
    font-size: 14px;
    display: inline-block;
    margin-bottom: 15px;
}

.about-highlight {
    color: #dc3545;
    font-weight: 600;
}

.feature-box {
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    transition: 0.3s ease;
}

.feature-box:hover {
    transform: translateY(-5px);
}
</style>
