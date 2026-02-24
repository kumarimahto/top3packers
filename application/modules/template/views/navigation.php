<style>
    :root {
        --primary-yellow: #FFD700;
        --primary-red: #DC3545;
        --primary-black: #212529;
        --primary-white: #FFFFFF;
        --light-gray: #F8F9FA;
        --dark-gray: #6C757D;
    }

    body {
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }



    /* Main Navigation Bar */
    .main-nav {
        background-color: var(--primary-white);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 0;
        z-index: 1029;
        padding: 12px 0;
        transition: all 0.3s ease;
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
        color: var(--primary-black);
    }

    .navbar-brand span {
        color: var(--primary-red);
    }

    .nav-link {
        color: var(--primary-black);
        font-weight: 500;
        padding: 8px 16px !important;
        margin: 0 4px;
        border-radius: 4px;
        transition: all 0.2s ease;
    }

    .nav-link:hover,
    .nav-link:focus {
        color: var(--primary-red);
        background-color: rgba(220, 53, 69, 0.05);
    }

    .nav-link.active {
        color: var(--primary-red);
        background-color: rgba(220, 53, 69, 0.1);
    }

    /* CSS-only dropdown for desktop */
    @media (min-width: 992px) {
        .dropdown:hover .dropdown-menu {
            display: block;
            margin-top: 0;
            animation: fadeIn 0.2s ease;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 10px 0;
            margin-top: 10px;
        }

        .dropdown-item {
            padding: 10px 20px;
            color: var(--primary-black);
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--primary-red);
            padding-left: 25px;
        }

        .dropdown-divider {
            margin: 8px 0;
        }
    }

    /* Mobile offcanvas styling */
    .offcanvas {
        max-width: 300px;
    }

    .offcanvas-header {
        background-color: var(--primary-black);
        color: var(--primary-white);
    }

    .offcanvas-title {
        font-weight: 700;
    }

    .offcanvas-body {
        padding: 0;
    }

    .mobile-nav-item {
        padding: 14px 20px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        color: var(--primary-black);
        font-weight: 500;
        display: block;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .mobile-nav-item:hover,
    .mobile-nav-item:focus {
        background-color: rgba(220, 53, 69, 0.05);
        color: var(--primary-red);
        padding-left: 25px;
    }

    .mobile-dropdown-item {
        padding: 12px 20px 12px 35px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        color: var(--dark-gray);
        display: block;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .mobile-dropdown-item:hover {
        background-color: rgba(220, 53, 69, 0.05);
        color: var(--primary-red);
        padding-left: 40px;
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Content area for demo purposes */
    .content-section {
        padding: 60px 20px;
        margin-top: 20px;
        background-color: var(--light-gray);
        border-radius: 8px;
        min-height: 400px;
    }



    @media (max-width: 576px) {
        .top-nav {
            font-size: 0.8rem;
        }

        .navbar-brand {
            font-size: 1.3rem;
        }
    }

    .logo-image {
        width: 250px;
    }

    .top-nav {
        background: #f8f9fa;
        font-size: 14px;
        border-bottom: 1px solid #eaeaea;
    }

    .top-nav a {
        color: #212529;
        transition: 0.2s ease;
    }

    .top-nav a:hover {
        color: #dc3545;
    }
</style>
<!-- ===== TOP NAV START ===== -->
<div class="top-nav py-1">
    <div class="container">

        <!-- ===== Row 1 : Trust Signals ===== -->
        <div class="row align-items-center small">

            <div
                class="col-lg-8 d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start gap-3  d-none d-lg-flex">

                <div>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-half text-warning"></i>
                    <span class="ms-1">4.8/5 Google Rating</span>
                </div>

                <div>
                    <i class="bi bi-patch-check-fill text-success me-1"></i>
                    ISO 9001:2015 Certified
                </div>

                <div>
                    <i class="bi bi-headset text-danger me-1"></i>
                    24x7 Customer Support
                </div>

            </div>

            <div class="col-lg-4 text-center text-lg-end mt-1 mt-lg-0">
                <a href="<?= $phonehtml ?>" class="text-decoration-none fw-semibold">
                    <i class="bi bi-telephone-fill me-1"></i> <?= $phone ?>
                </a>
            </div>

        </div>

        <hr class="my-1  d-none d-lg-flex">

        <!-- ===== Row 2 : Quick Important Links ===== -->
        <div class="row align-items-center small d-none d-lg-flex">

            <div class="col-lg-8 d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">

                <a href="#track" class="text-decoration-none">
                    <i class="bi bi-truck me-1"></i> Track Shipment
                </a>

                <a href="#insurance" class="text-decoration-none">
                    <i class="bi bi-shield-check me-1"></i> Goods Insurance
                </a>

                <a href="<?= site_url('our-branches') ?>" class="text-decoration-none">
                    <i class="bi bi-geo-alt me-1"></i> Our Branches
                </a>

                <a href="<?= site_url('contacts') ?>" class="text-decoration-none">
                    <i class="bi bi-envelope me-1"></i> Contact Us
                </a>

            </div>

            <div class="col-lg-4 text-center text-lg-end mt-1 mt-lg-0">
                <a href="#quote" class="btn btn-sm btn-warning px-3">
                    <i class="bi bi-chat-square-quote me-1"></i> Get Free Quote
                </a>
            </div>

        </div>

    </div>
</div>
<!-- ===== TOP NAV END ===== -->


<!-- Main Navigation Bar -->
<nav class="navbar main-nav navbar-expand-lg p-0">
    <div class="container">
        <!-- Company Logo / Name -->
        <a class="navbar-brand" href="<?= site_url() ?>">
            <img src="<?= base_url() ?>assets/images/logo/logo.png" alt="<?= $company3 ?> Logo" class="logo-image"
                loading="lazy">
        </a>

        <!-- Mobile hamburger menu -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Desktop Navigation Menu -->
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link " aria-current="page" href="<?= site_url() ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('about') ?>">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('our-branches') ?>">Find Your Location</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button">
                        Services
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= site_url('home-relocation'); ?>">Home Relocation</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('office-relocation'); ?>">Office Relocation</a>
                        </li>
                        <li><a class="dropdown-item" href="<?= site_url('car-transportation'); ?>">Car Transportation</a>
                        </li>
                        <li><a class="dropdown-item" href="<?= site_url('bike-transportation'); ?>">Bike
                                Transportation</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="<?= site_url('warehouse'); ?>">Warehouse Storage Service</a>
                        </li>
                        <li><a class="dropdown-item" href="<?= site_url('packing-moving-service'); ?>">Packing & Moving
                                Service</a></li>
                    </ul>

                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('contacts') ?>">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">
            <span>Top3</span>incity
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <a href="<?= site_url() ?>" class="mobile-nav-item active">Home</a>
        <a href="<?= site_url('about') ?>" class="mobile-nav-item">About</a>
        <a href="<?= site_url('our-branches') ?>" class="mobile-nav-item">Find Your Location</a>
        <!-- Services dropdown for mobile -->
        <a class="mobile-nav-item" data-bs-toggle="collapse" href="#mobileServices" role="button" aria-expanded="false"
            aria-controls="mobileServices">
            Services <i class="bi bi-chevron-down float-end"></i>
        </a>
        <div class="collapse" id="mobileServices">
            <a href="<?= site_url('home-relocation'); ?>" class="mobile-dropdown-item">Home Relocation</a>
            <a href="<?= site_url('office-relocation'); ?>" class="mobile-dropdown-item">Office Relocation</a>
            <a href="<?= site_url('car-transportation'); ?>" class="mobile-dropdown-item">Car Transportation</a>
            <a href="<?= site_url('bike-transportation'); ?>" class="mobile-dropdown-item">Bike Transportation</a>
            <a href="<?= site_url('warehouse'); ?>" class="mobile-dropdown-item">Warehouse Storage</a>
            <a href="<?= site_url('packing-moving-service'); ?>" class="mobile-dropdown-item">Packing & Moving
                Service</a>
        </div>


        <a href="<?= site_url('contacts') ?>" class="mobile-nav-item">Contact</a>
        <div class="p-3 border-top">
            <div class="mb-2">
                <i class="bi bi-telephone-fill me-2 text-danger"></i>
                <a href="<?= $phonehtml ?>" class="text-decoration-none text-dark"><?= $phone ?></a>
            </div>
            <div class="rating">
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-half text-warning"></i>
                <span class="ms-1">4.8/5 Google Rating</span>
            </div>
        </div>
    </div>
</div>



<script>
    // Simple script to handle active state in mobile menu
    document.addEventListener('DOMContentLoaded', function () {
        // Set active state for mobile nav items
        const mobileNavItems = document.querySelectorAll('.mobile-nav-item');
        mobileNavItems.forEach(item => {
            item.addEventListener('click', function () {
                // Remove active class from all items
                mobileNavItems.forEach(i => i.classList.remove('active'));
                // Add active class to clicked item
                this.classList.add('active');
            });
        });

        // Handle phone number click (for demonstration)
        const phoneLinks = document.querySelectorAll('a[href^="tel:"]');
        phoneLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                if (!confirm('Would you like to call ' + this.textContent + '?')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>

<!-- Call Button (Fixed Left) -->
<div class="fab-wrapper fab-call position-fixed start-0 mb-2 ms-2">
    <a aria-label="Call" title="Call Us Now" href="tel:<?= @str_replace(' ', '', $phone) ?>"
        class="d-flex align-items-center text-decoration-none">
        <i class="bi bi-telephone-fill me-2 fab-icon" style="animation: phoneFlip 3s infinite ease-in-out;"></i>
        <span class="fab-text">Call Us Now!</span>
    </a>
</div>

<!-- WhatsApp Button (Fixed Left) -->
<div class="fab-wrapper fab-whatsapp position-fixed start-0 mb-1 ms-2">
    <a aria-label="WhatsApp" title="Instant Quote – Just 30 Mins!"
        href="https://api.whatsapp.com/send?phone=+<?= @str_replace(' ', '', $phone) ?>&text=Hello+sir,+I+am+interested+in+one+of+your+services"
        target="_blank" class="d-flex align-items-center text-decoration-none">
        <i class="bi bi-whatsapp me-2 fab-icon"></i>
        <span class="fab-text">Get Cost in Just 25 Mins!</span>
    </a>
</div>

<style>
    /* Base FAB wrapper */
.fab-wrapper {
  position: fixed;
  left: 12px;
  z-index: 999999;
}

/* Shared button style (same on mobile & desktop) */
.fab-wrapper a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
    padding: 11px 10px;
  /* minimum height */
  border-radius: 22px;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  color: #fff;
  line-height: 1;
  /* IMPORTANT FIX */
  box-shadow: 0 8px 22px rgba(0, 0, 0, 0.22);
  transition: all 0.3s ease;
}

/* ICON FIX (THIS SOLVES IT) */
.fab-icon {
  font-size: 16px;
  line-height: 1;
  /* IMPORTANT */
  display: inline-flex;
  align-items: center;
  justify-content: center;
  vertical-align: middle;
   transition: all 0.3s ease;
   
  /* IMPORTANT */
}

/* Call button */
.fab-call {
  bottom: 90px;
}

.fab-call a {
  background: linear-gradient(135deg, #dc3545, #b02a37);
  
}

/* WhatsApp button */
.fab-whatsapp {
  bottom: 35px;
}

.fab-whatsapp a {
  background: linear-gradient(135deg, #25d366, #128c7e);
}

/* Subtle hover */
.fab-wrapper a:hover {
  transform: translateY(-4px);
  box-shadow: 0 14px 30px rgba(0, 0, 0, 0.3);
}
/* Flip Animation */
@keyframes phoneFlip {
  0%   { transform: rotateY(0deg); }
  20%  { transform: rotateY(180deg); }
  40%  { transform: rotateY(360deg); }
  100% { transform: rotateY(360deg); }
}

</style>