<?php
$st = strtolower(str_replace(" ", "-", $state));
include "data/$st.php";
$state = ucwords($state);
?>

<main class="main">

<div class="city-breadcrumb"
     style="background-image:url('<?= base_url() ?>assets/images/state/<?= strtolower($state) ?>.jpg');">
  <div class="city-breadcrumb-overlay">
    <div class="container">

      <h1 class="breadcrumb-title">
        Packers and Movers in <?= $state ?>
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
          <li class="breadcrumb-item active" aria-current="page">
            <?= $state ?>
          </li>
        </ol>
      </nav>

    </div>
  </div>
</div>


  <!-- Cities Section -->
  <section class="our-service-page"
    style="background:url('<?= base_url() ?>assets/images/location/location-background.png') center/cover no-repeat;">
    <div class="container py-4">
      <div class="row g-4">

        <?php
        $st = str_replace(" ", "-", $state);
        foreach ($cities as $ct):
          $link = urlencode(strtolower(str_replace(" ", "-", $ct['nm'])));
          $statename = urlencode(strtolower(str_replace(" ", "-", $st)));
        ?>
          <div class="col-6 col-md-4 col-lg-3">
            <a href="<?= site_url("$link-packers-movers-$statename") ?>"
              class="city-card-link text-decoration-none h-100 d-block">

              <div class="city-card h-100">
                <div class="city-card-body">

                  <!-- Icon -->
                  <div class="city-icon">
                    <i class="bi bi-truck"></i>
                  </div>

                  <!-- Text -->
                  <div class="city-text">
                    <span class="small text-muted">Packers & Movers</span>
                    <h6><?= $ct['nm'] ?></h6>
                  </div>

                </div>
              </div>

            </a>
          </div>
        <?php endforeach; ?>

      </div>
    </div>
  </section>

</main>
<style>
    .our-service-page {
  min-height: 500px;
  background-attachment: fixed;
}

/* Card */
.city-card {
  background: #ffffff;
  border-radius: 14px;
  padding: 18px;
  transition: all 0.35s ease;
  box-shadow: 0 8px 25px rgba(0,0,0,0.06);
}

/* Card Body */
.city-card-body {
  display: flex;
  align-items: center;
  gap: 15px;
}

/* Icon */
.city-icon {
  width: 52px;
  height: 52px;
  border-radius: 12px;
  background: rgba(220,53,69,0.1);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 26px;
  color: #dc3545;
  flex-shrink: 0;
}

/* Text */
.city-text h6 {
  font-size: 15px;
  font-weight: 700;
  color: #1a1a1a;
  margin-bottom: 0;
}

.city-text span {
  font-size: 12px;
}

/* Hover */
.city-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 18px 40px rgba(0,0,0,0.12);
}

.city-card:hover .city-icon {
  background: #dc3545;
  color: #fff;
}

/* Mobile */
@media (max-width: 576px) {
  .city-text h6 {
    font-size: 13px;
  }
}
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

.city-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
  content: "›";
  color: rgba(255,255,255,0.6);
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
  .city-breadcrumb {
    min-height: 180px;
  }
}

</style>