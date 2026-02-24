<div class="citypage-sidebar-sticky">

  <!-- CONTACT & TRUST WIDGET -->
  <div class="citypage-contact-widget">

    <div class="citypage-widget-header">
      <i class="bi bi-headset"></i>
      <h5>Need Help?</h5>
    </div>

    <p class="citypage-widget-text">
      Get instant quotes from <strong>trusted & verified packers and movers</strong>
      in your city.
    </p>

    <a href="<?=$phonehtml?>" class="btn btn-success w-100 mb-2">
      <i class="bi bi-telephone-fill"></i> Call Now
    </a>

    <a href="https://wa.me/<?=$phone?>" class="btn btn-outline-success w-100 mb-2">
      <i class="bi bi-whatsapp"></i> WhatsApp
    </a>

    <a href="#quote-form" class="btn btn-danger w-100">
      <i class="bi bi-chat-dots"></i> Get Free Quote
    </a>

    <!-- TRUST BADGES -->
    <div class="citypage-trust-box">
      <div class="trust-item">
        <i class="bi bi-patch-check-fill"></i>
        <span>Verified Movers</span>
      </div>
      <div class="trust-item">
        <i class="bi bi-star-fill"></i>
        <span>Top Rated</span>
      </div>
      <div class="trust-item">
        <i class="bi bi-shield-check"></i>
        <span>Safe & Secure</span>
      </div>
      <div class="trust-item">
        <i class="bi bi-lightning-charge-fill"></i>
        <span>Quick Response</span>
      </div>
    </div>
<iframe src="https://maps.google.com/maps?q=<?= $lat ?>,<?= $lon ?>&z=15&output=embed"class="mt-2"
					title="Map of <?=$company3?> in <?= $city ?>" width="100%" height="400" frameborder="0"
					style="border: 0"></iframe>
  </div>

</div>
<style>
    /* Sticky Sidebar */
.citypage-sidebar-sticky {
  position: sticky;
  top: 150px;
}

/* Widget Box */
.citypage-contact-widget {
  background: linear-gradient(180deg, #ffffff, #fafafa);
  border-radius: 18px;
  padding: 24px;
  box-shadow: 0 14px 40px rgba(0,0,0,0.08);
}

/* Header */
.citypage-widget-header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 12px;
}

.citypage-widget-header i {
  font-size: 22px;
  color: #dc3545;
}

.citypage-widget-header h5 {
  margin: 0;
  font-size: 1.15rem;
  font-weight: 800;
  color: #1a1a1a;
}

/* Text */
.citypage-widget-text {
  font-size: 14px;
  color: #555;
  line-height: 1.6;
  margin-bottom: 18px;
}

/* Buttons */
.citypage-contact-widget .btn {
  font-weight: 600;
  border-radius: 10px;
}

/* Trust Box */
.citypage-trust-box {
  margin-top: 18px;
  padding-top: 14px;
  border-top: 1px dashed #ddd;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}

.trust-item {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  font-weight: 600;
  color: #444;
}

.trust-item i {
  color: #198754;
  font-size: 16px;
}

/* Mobile */
@media (max-width: 991px) {
  .citypage-sidebar-sticky {
    position: static;
    margin-top: 30px;
  }
}

</style>