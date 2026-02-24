<section class="breadcrumb-section py-4">
    <div class="container text-center">
        <h1 class="fw-bold">Contact Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= site_url() ?>">Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Contact
                </li>
            </ol>
        </nav>
        <p class="mt-2">Reach out to our relocation experts for safe & secure shifting services.</p>
    </div>
</section>


<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card contact-card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-3 text-danger">Send Us a Message</h3>

                        <form method="post" action="<?=site_url('contacts/booking')?>">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email Address">
                            </div>

                            <div class="mb-3">
                                <textarea name="message" rows="4" class="form-control" placeholder="Write Your Message..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-custom">
                                <i class="bi bi-send me-1"></i> Submit Request
                            </button>

                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Details -->
            <div class="col-lg-5">
                <div class="card contact-card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4 text-danger">Contact Information</h3>

                        <!-- <div class="d-flex mb-4">
                            <div class="icon-box me-3">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">Office Address</h6>
                                <p class="mb-0 text-muted">Your Office Address, City, State - Pincode</p>
                            </div>
                        </div> -->

                        <div class="d-flex mb-4">
                            <div class="icon-box me-3">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">Phone Number</h6>
                                <a href="<?=$phonehtml?>" class="text-decoration-none text-dark">
                                    <?=$phone?>
                                </a>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="icon-box me-3">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">Email Address</h6>
                                <a href="<?=$mailhtml?>" class="text-decoration-none text-dark">
                                   <?=$mail?>
                                </a>
                            </div>
                        </div>

                        <div class="d-flex">
                            <div class="icon-box me-3">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">Working Hours</h6>
                                <p class="mb-0 text-muted">
                                    Mon - Sun : 9:00 AM - 8:00 PM
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    /* Contact Cards */
    .contact-card {
        border: none;
        border-radius: 12px;
        transition: 0.3s ease;
    }

    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    /* Icon Circle */
    .icon-box {
        width: 50px;
        height: 50px;
        background: rgba(220, 53, 69, 0.1);
        color: var(--primary-red);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 20px;
    }

    /* Form Styling */
    .form-control {
        border-radius: 8px;
        padding: 10px 12px;
    }

    .btn-custom {
        background: var(--primary-red);
        color: #fff;
        border-radius: 30px;
        padding: 10px 30px;
        transition: 0.3s ease;
    }

    .btn-custom:hover {
        background: #a71d2a;
        color: #fff;
    }
</style>