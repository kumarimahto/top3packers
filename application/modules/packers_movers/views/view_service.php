<?php
$this->load->database();
$this->load->helper('text');
$st = strtolower(str_replace(" ", "-", $state));
$this->load->helper('text');
$ctlink = strtolower(str_replace(" ", "-", $city));
if (file_exists("./application/modules/packers_movers/views/data/$st.php")) {
    include "data/$st.php";
} else {
    redirect("error?Invalid+Request");
}
foreach ($cities as $ct) {
    if (@$ct['nm'] == $city) {
        $lat = $ct['lat'];
        $lon = $ct['lon'];
        $state_code = $ct['sc'];
        break;
    }
} ?>

<div class="city-breadcrumb"
    style="background-image:url('<?= base_url() ?>assets/images/state/<?= strtolower($state) ?>.jpg');">
    <div class="city-breadcrumb-overlay">
        <div class="container">

            <h1 class="breadcrumb-title pt-3">
                Best Packers and Movers in <?= $city ?>
            </h1>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?= site_url() ?>">
                            <i class="bi bi-house-door"></i> Home
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?= site_url('our-branches') ?>">
                            Our Branches
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?= site_url('packers-movers-' . $st) ?>">
                            <?= $state ?>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?= $city ?>
                    </li>
                </ol>
            </nav>
            <?php $this->load->view('contacts/quoteform.php') ?>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-8">
            <?php include 'top3packers.php' ?>
            <?php include 'process.php' ?>
            <?php include 'city_content.php'?>
            <?php include 'city_reviews.php'?>
            <?php include 'cityFaq.php'?>
            
        </div>
        <div class="col-lg-4 mt-5 pb-3">
            <?php include 'call_widget.php' ?>
            
        </div>
    </div>
</div>
<style>
    .city-breadcrumb {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
    }

    /* Dark overlay for text readability */
    .city-breadcrumb-overlay {
        width: 100%;
        padding: 40px 0;
        background: rgba(0, 0, 0, 0.55);
    }

    /* Title */
    .breadcrumb-title {
        color: #fff;
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    /* Breadcrumb */
    .city-breadcrumb .breadcrumb {
        background: transparent;
    }

    .city-breadcrumb .breadcrumb-item {
        font-size: 14px;
        font-weight: 600;
    }

    .city-breadcrumb .breadcrumb-item a {
        color: #f8f9fa;
        text-decoration: none;
        transition: 0.3s;
    }

    .city-breadcrumb .breadcrumb-item a:hover {
        color: #ffc107;
    }

    .city-breadcrumb .breadcrumb-item+.breadcrumb-item::before {
        content: "›";
        color: rgba(255, 255, 255, 0.6);
        padding: 0 8px;
    }

    .city-breadcrumb .breadcrumb-item.active {
        color: #ffc107;
        font-weight: 700;
    }

    /* Icon */
    .city-breadcrumb i {
        margin-right: 6px;
    }

    /* Mobile */
    @media (max-width: 576px) {
        .breadcrumb-title {
            font-size: 1.4rem;
        }

    }
</style>