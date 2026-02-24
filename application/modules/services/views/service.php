<div class="sticky-sidebar">

    <!-- Contact Box -->
    <div class="contact-box mb-4">
        <h5 class="fw-bold">Need Help?</h5>
        <p class="small">Call our relocation expert now for instant support.</p>

        <p class="mb-1">
            <i class="bi bi-telephone-fill me-2"></i>
            <a href="<?= $phonehtml ?>"><?= $phone ?></a>
        </p>

        <a href="#quote" class="btn btn-dark btn-sm mt-2">
            Get Free Quote
        </a>
    </div>

    <!-- Our Services -->
    <div class="card sidebar-card shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Our Services</h5>

            <?php $current = uri_string(); ?>

            <ul class="footer-links list-unstyled">

                <li>
                    <a href="<?= site_url('home-relocation'); ?>"
                        class="<?= ($current == 'home-relocation') ? 'active-service' : '' ?>">
                        <i class="bi bi-house-door"></i> Home Relocation
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('office-relocation'); ?>"
                        class="<?= ($current == 'office-relocation') ? 'active-service' : '' ?>">
                        <i class="bi bi-building"></i> Office Relocation
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('car-transportation'); ?>"
                        class="<?= ($current == 'car-transportation') ? 'active-service' : '' ?>">
                        <i class="bi bi-car-front"></i> Car Transportation
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('bike-transportation'); ?>"
                        class="<?= ($current == 'bike-transportation') ? 'active-service' : '' ?>">
                        <i class="bi bi-bicycle"></i> Bike Transportation
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('warehouse'); ?>"
                        class="<?= ($current == 'warehouse') ? 'active-service' : '' ?>">
                        <i class="bi bi-boxes"></i> Warehouse Storage
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('packing-moving-service'); ?>"
                        class="<?= ($current == 'packing-moving-service') ? 'active-service' : '' ?>">
                        <i class="bi bi-box"></i> Packing Services
                    </a>
                </li>

              

            </ul>


        </div>
    </div>

</div>

<style>
    .active-service {
        color: #fff !important;
        background: #dc3545;
        padding: 8px 10px;
        border-radius: 6px;
        display: block;
        font-weight: 600;
    }

    .active-service i {
        color: #fff !important;
    }

    .sidebar-card {
        border-radius: 12px;
        border: none;
    }

    .sticky-sidebar {
        position: sticky;
        top: 120px;
    }

    .contact-box {
        background: linear-gradient(135deg, #dc3545, #a71d2a);
        color: #fff;
        border-radius: 12px;
        padding: 20px;
    }

    .contact-box a {
        color: #fff;
        text-decoration: none;
    }

    .footer-links li {
        margin-bottom: 10px;
    }

    .footer-links a {
        text-decoration: none;
        color: #333;
        transition: 0.3s;
    }

    .footer-links a:hover {
        color: #dc3545;
        padding-left: 5px;
    }
</style>