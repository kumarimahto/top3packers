<?php
$topMovers = [
  [
    "name" => "Sairam Packers and Movers",
    "logo" => "sairam.png",
    "desc" => "Trusted packers and movers offering safe household and office relocation.",
    "rating" => "3.9",
    "reviews" => "2205",
    "verified" => true,
    "link" => "sairam-packers-movers"
  ],
  [
    "name" => "Krishna Packers and Movers",
    "logo" => "krishna.png",
    "desc" => "Professional relocation services with affordable pricing and timely delivery.",
    "rating" => "4.7",
    "reviews" => "555",
    "verified" => true,
    "link" => "krishna-packers-movers"
  ],
  [
    "name" => "Velmurugan Packers and Movers",
    "logo" => "velmurugan.png",
    "desc" => "Reliable movers known for careful packing and transparent pricing.",
    "rating" => "4.6",
    "reviews" => "1314",
    "verified" => true,
    "link" => "velmurugan-packers-movers"
  ]
];
?>
<section class="top-listing-section py-5">
  <div class="container">

    <h2 class="fw-bold mb-4">Top 3 Packers and Movers</h2>

    <?php foreach ($topMovers as $mover): ?>
      <div class="listing-card mb-3">

        <div class="row align-items-center g-2">

          <!-- Logo -->
          <div class="col-3 col-md-2 text-center">
            <div class="listing-logo">
              <img src="<?= base_url('assets/img/company/'.$mover['logo']); ?>"
                   alt="<?= $mover['name']; ?>">
            </div>
          </div>

          <!-- Details -->
          <div class="col-6 col-md-7">
            <h5 class="listing-title mb-1">
              <?= $mover['name']; ?>
              <?php if ($mover['verified']): ?>
                <span class="verified-badge">
                  <i class="bi bi-patch-check-fill"></i> Verified
                </span>
              <?php endif; ?>
            </h5>

            <p class="listing-desc mb-1">
              <?= $mover['desc']; ?>
            </p>

            <!-- Rating -->
            <div class="rating-row">
              <span class="rating-score"><?= $mover['rating']; ?></span>
              <span class="stars">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <i class="bi <?= $i <= round($mover['rating']) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                <?php endfor; ?>
              </span>
              <span class="review-count">
                (<?= number_format($mover['reviews']); ?> Google reviews)
              </span>
            </div>
          </div>

          <!-- Quote Button -->
          <div class="col-3 col-md-3 text-end">
            <a href="<?= site_url($mover['link']); ?>"
               class="btn btn-danger btn-sm quote-btn">
              <i class="bi bi-chat-dots"></i> Get Quote
            </a>
          </div>

        </div>
      </div>
    <?php endforeach; ?>

  </div>
</section>
<style>


.listing-card {
  background: #fff;
  border-radius: 12px;
  padding: 14px 16px;
  box-shadow: 0 4px 16px rgba(0,0,0,0.06);
  transition: 0.3s ease;
}

.listing-card:hover {
  box-shadow: 0 10px 30px rgba(0,0,0,0.12);
  transform: translateY(-3px);
}

/* Logo */
.listing-logo img {
  max-width: 70px;
  max-height: 50px;
  object-fit: contain;
}

/* Title */
.listing-title {
  font-weight: 700;
  font-size: 16px;
  color: #1a1a1a;
}

/* Verified */
.verified-badge {
  font-size: 12px;
  font-weight: 600;
  color: #0d6efd;
  margin-left: 6px;
}

/* Description */
.listing-desc {
  font-size: 13px;
  color: #555;
  line-height: 1.4;
}

/* Rating */
.rating-row {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 13px;
}

.rating-score {
  background: #198754;
  color: #fff;
  font-weight: 700;
  padding: 2px 6px;
  border-radius: 4px;
}

.stars i {
  color: #ffc107;
  font-size: 14px;
}

.review-count {
  color: #666;
}

/* Button */
.quote-btn {
  font-weight: 600;
  padding: 6px 12px;
  border-radius: 8px;
}

/* Mobile */
@media (max-width: 576px) {
  .listing-title {
    font-size: 14px;
  }
  .listing-desc {
    font-size: 12px;
  }
}

</style>