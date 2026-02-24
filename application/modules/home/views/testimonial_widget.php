<?php
$top3incityReviews = [
  [
    "name" => "Rahul Sharma",
    "rating" => 5,
    "review" => "Top3incity helped me find the best packers and movers in the city within minutes. The movers were verified, professional, and pricing was exactly as quoted. Highly recommended for stress-free shifting."
  ],
  [
    "name" => "Priya Verma",
    "rating" => 5,
    "review" => "Very smooth experience with Top3incity. I received multiple quotes and was able to compare services easily. The movers they suggested were reliable and handled everything carefully."
  ],
  [
    "name" => "Amit Kumar",
    "rating" => 4,
    "review" => "Top3incity is a genuine platform for finding trusted packers and movers. The process was simple, and customer support was very helpful throughout my relocation."
  ],
  [
    "name" => "Neha Singh",
    "rating" => 5,
    "review" => "I was worried about hidden charges, but Top3incity connected me with transparent and verified movers. My household shifting was completed safely and on time."
  ],
  [
    "name" => "Sandeep Mishra",
    "rating" => 4,
    "review" => "Good service overall. I liked how Top3incity shortlisted only top-rated packers and movers. Saved a lot of time and effort."
  ],
  [
    "name" => "Anjali Gupta",
    "rating" => 5,
    "review" => "Top3incity made my relocation very easy. The movers were professional, packing quality was excellent, and the entire process was hassle-free."
  ]
];
?>
<section class="top3incity-review-section">
  <div class="container">

    <!-- Section Header -->
    <div class="text-center mb-4">
      <span class="top3-review-badge">Customer Reviews</span>
      <h2 class="top3-review-title">
        What Customers Say About Top3incity
      </h2>
      <p class="top3-review-subtitle">
        Real experiences from customers who found the best packers and movers through Top3incity
      </p>
    </div>

    <!-- Horizontal Scroll -->
    <div class="top3-review-scroll">

      <?php foreach ($top3incityReviews as $review): ?>
        <div class="top3-review-card">

          <div class="review-header">
            <div class="review-avatar">
              <?= strtoupper(substr($review['name'], 0, 1)); ?>
            </div>
            <div>
              <h6><?= $review['name']; ?></h6>
              <span class="review-verified">
                <i class="bi bi-patch-check-fill"></i> Verified Customer
              </span>
            </div>
          </div>

          <!-- Rating -->
          <div class="review-stars">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <i class="bi <?= $i <= $review['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
            <?php endfor; ?>
          </div>

          <!-- Review Text -->
          <p class="review-text">
            “<?= $review['review']; ?>”
          </p>

        </div>
      <?php endforeach; ?>

    </div>

  </div>
</section>

<style>
    /* Section */
.top3incity-review-section {
  padding: 70px 0;
  background: #f8f9fa;
}

/* Header */
.top3-review-badge {
  display: inline-block;
  background: rgba(220,53,69,0.1);
  color: #dc3545;
  font-size: 13px;
  font-weight: 700;
  padding: 6px 16px;
  border-radius: 20px;
  margin-bottom: 10px;
}

.top3-review-title {
  font-size: 2rem;
  font-weight: 800;
  color: #1a1a1a;
}

.top3-review-subtitle {
  font-size: 15px;
  color: #555;
  max-width: 650px;
  margin: 0 auto;
}

/* Scroll Wrapper */
.top3-review-scroll {
  display: flex;
  gap: 20px;
  overflow-x: auto;
  padding: 25px 5px;
  scroll-snap-type: x mandatory;
}

.top3-review-scroll::-webkit-scrollbar {
  height: 6px;
}
.top3-review-scroll::-webkit-scrollbar-thumb {
  background: #dc3545;
  border-radius: 10px;
}

/* Card */
.top3-review-card {
  min-width: 320px;
  max-width: 320px;
  background: linear-gradient(135deg, #ffffff, #fdfdfd);
  border-radius: 20px;
  padding: 22px;
  scroll-snap-align: start;
  box-shadow: 0 12px 35px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}

.top3-review-card:hover {
  transform: translateY(-8px);
}

/* Header */
.review-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 10px;
}

.review-avatar {
  width: 46px;
  height: 46px;
  border-radius: 50%;
  background: #dc3545;
  color: #fff;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
}

.review-header h6 {
  margin: 0;
  font-weight: 800;
  font-size: 1rem;
}

.review-verified {
  font-size: 12px;
  color: #198754;
  font-weight: 600;
}

/* Stars */
.review-stars {
  margin: 10px 0;
}

.review-stars i {
  color: #ffc107;
  font-size: 14px;
}

/* Text */
.review-text {
  font-size: 14px;
  line-height: 1.6;
  color: #444;
}

/* Mobile */
@media (max-width: 576px) {
  .top3-review-title {
    font-size: 1.5rem;
  }
}

</style>