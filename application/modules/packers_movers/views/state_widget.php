<?php
$state = [
  [
    "image" => "maharashtra.jpg",
    "category" => "Maharashtra",
    "title" => "Packers & Movers",
    "link" => "packers-movers-maharashtra"
  ],
    [
    "image" => "delhi.jpg",
    "category" => "Delhi",
    "title" => "Packers & Movers",
    "link" => "packers-movers-delhi"
  ],
];
?>

<section class="state-section py-5">
  <div class="container">
    <div class="row g-4">
<h2 class="text-center">All India Service</h2>
      <?php foreach ($state as $item): ?>
        <div class="col-6 col-md-4 col-lg-2">
          <div class="state-card">

            <div class="state-img">
              <img 
                src="<?= base_url('assets/images/state/' . $item['image']); ?>" 
                alt="<?= $item['title']; ?>" 
                class="img-fluid"
              >
              <a href="<?=site_url($item['link'])?>" class="state-overlay">
                <i class="bi bi-arrow-up-right"></i>
              </a>
            </div>

            <div class="state-content">
              <small><?= $item['category']; ?></small>
              <h6>
                <a href="<?=site_url($item['link'])?>">
                  <?= $item['title']; ?>
                </a>
              </h6>
            </div>

          </div>
        </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>
<style>
    .state-section {
  background: #f8f9fa;
}

/* Card */
.state-card {
  background: #fff;
  border-radius: 14px;
  overflow: hidden;
  height: 100%;
  box-shadow: 0 8px 25px rgba(0,0,0,0.06);
  transition: all 0.35s ease;
}

/* Image */
.state-img {
  position: relative;
  overflow: hidden;
}

.state-img img {
  width: 100%;
  height: 150px;
  object-fit: cover;
  transition: transform 0.4s ease;
}

/* Overlay */
.state-overlay {
  position: absolute;
  inset: 0;
  background: rgba(220,53,69,0.75);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 28px;
  opacity: 0;
  transition: 0.4s ease;
  text-decoration: none;
}

/* Content */
.state-content {
  padding: 14px 12px;
  text-align: center;
}

.state-content small {
  color: #dc3545;
  font-weight: 600;
  display: block;
  margin-bottom: 4px;
}

.state-content h6 {
  font-size: 0.95rem;
  font-weight: 700;
  margin-bottom: 0;
}

.state-content h6 a {
  color: #1a1a1a;
  text-decoration: none;
}

/* Hover */
.state-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 18px 40px rgba(0,0,0,0.12);
}

.state-card:hover img {
  transform: scale(1.08);
}

.state-card:hover .state-overlay {
  opacity: 1;
}

/* Mobile fix */
@media (max-width: 575px) {
  .state-img img {
    height: 130px;
  }
}

</style>