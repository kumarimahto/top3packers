<section class="hero-section position-relative" >

  <div class="container position-relative text-center">
    <!-- HERO CONTENT -->
    <div class="row justify-content-center pt-5">
      <div class="col-lg-12 text-white">


        <h1 class="fw-bold display-5 mt-3">
          <span style="color: #fffefe;">Compare the <span class="text-warning">Top 3 Packers & Movers</span> in Your
            City</span>
        </h1>

        <p class="lead mt-3">
          Get multiple quotes from verified packers and movers and select the best option for your relocation—quick,
          simple, and unbiased.
        </p>

        <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
          <div class="hero-badge">
            <i class="bi bi-shield-check"></i> ZERO DAMAGE
          </div>
          <div class="hero-badge">
            <i class="bi bi-heart-fill"></i> MAXIMUM CARE
          </div>
        </div>
      </div>
    </div>

    <!-- FORM ROW -->
    <div class="row justify-content-center pb-5">
      <div class="col-lg-12">
  <?php $this->load->view('contacts/quoteform.php')?>
    
      </div>
    </div>

  </div>
</section>
<?php include 'cards_widget.php' ?>

<style>
.hero-section {
  background: url('assets/images/slider/slider.jpg') center center no-repeat;

}

  .hero-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.45) 40%, rgba(0, 0, 0, 0.25) 100%);
    z-index: 0;
  }

  .hero-badge {
    background: #000;
    /* black background */
    color: #e7ab07;
    /* white text */
    padding: 10px 18px;
    border-radius: 30px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid rgba(255, 255, 255, 0.06);
    z-index: 2;
  }

</style>