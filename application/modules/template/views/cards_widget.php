<?php
$trustCards = [
  [
    "icon" => "bi-patch-check",
    "title" => "Verified Service Partners",
    "desc" => "We list only background-verified packers & movers in your city.",
    "class" => "trust-card-blue"
  ],
  [
    "icon" => "bi-bar-chart-line",
    "title" => "Compare Top 3 Movers",
    "desc" => "Compare quotes from the top 3 service providers near you.",
    "class" => "trust-card-green"
  ],
  [
    "icon" => "bi-cash-stack",
    "title" => "Transparent Pricing",
    "desc" => "No hidden charges. Clear and upfront estimates.",
    "class" => "trust-card-yellow"
  ],
  [
    "icon" => "bi-headset",
    "title" => "Free & Unbiased Support",
    "desc" => "We connect you with the best movers at no extra cost.",
    "class" => "trust-card-red"
  ]
];
?>

<section class="trusted-section py-5">
  <div class="container">
    <div class="row g-4 text-center">

      <?php foreach ($trustCards as $card) { ?>
        <div class="col-6 col-md-6 col-lg-3">
          <div class="trust-card <?= $card['class']; ?>">
            <div class="trust-icon">
              <i class="bi <?= $card['icon']; ?>"></i>
            </div>
            <h6><?= $card['title']; ?></h6>
            <p><?= $card['desc']; ?></p>
          </div>
        </div>
      <?php } ?>

    </div>
  </div>
</section>
<style>
  .trusted-section {
  background: #f6f8fc;
}

/* Base Card */
.trust-card {
  padding: 40px 22px;
  border-radius: 24px;
  height: 100%;
  color: #fff;
  transition: all 0.4s ease;
  box-shadow: 0 12px 35px rgba(0,0,0,0.12);
}

/* Icon */
.trust-icon {
  width: 70px;
  height: 70px;
  margin: 0 auto 20px;
  border-radius: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 30px;
  background: rgba(255,255,255,0.2);
}

/* Text */
.trust-card h6 {
  font-weight: 800;
  font-size: 1.1rem;
  margin-bottom: 10px;
}

.trust-card p {
  font-size: 0.9rem;
  opacity: 0.9;
  line-height: 1.6;
}

/* Hover */
.trust-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 28px 55px rgba(0,0,0,0.2);
}

/* UNIQUE COLOR CLASSES */
.trust-card-blue {
  background: linear-gradient(135deg, #0d6efd, #084298);
}

.trust-card-green {
  background: linear-gradient(135deg, #198754, #0f5132);
}

.trust-card-yellow {
  background: linear-gradient(135deg, #ffc107, #cc9a06);
  color: #1a1a1a;
}

.trust-card-yellow .trust-icon {
  background: rgba(255,255,255,0.4);
}

.trust-card-red {
  background: linear-gradient(135deg, #dc3545, #842029);
}

/* Mobile spacing */
@media (max-width: 576px) {
  .trust-card {
    padding: 30px 18px;
  }
}

</style>