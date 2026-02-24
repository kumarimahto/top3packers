<section class="process-section py-5">
  <div class="container">

    <!-- SECTION HEADER -->
    <div class="row mb-5 text-center">
      <div class="col-lg-8 mx-auto">
        <span class="badge bg-warning text-dark">Our Process</span>
        <h2 class="fw-bold mt-3">
          How <span class="text-danger">Top3<span class="text-dark">incity</span></span> Helps You Choose the Right Movers
        </h2>
        <p class="text-muted mt-2">
          A simple and transparent process designed to help you compare and select
          the best packers and movers in your city.
        </p>
      </div>
    </div>

    <!-- PROCESS STEPS -->
    <div class="row g-4">

      <div class="col-lg-3 col-md-6">
        <div class="process-box">
          <span class="step-number">01</span>
          <i class="bi bi-geo-alt"></i>
          <h3>Submit Your Requirement</h3>
          <p>
            Share your pickup and drop details along with your moving requirements.
          </p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="process-box">
          <span class="step-number">02</span>
          <i class="bi bi-search"></i>
          <h3>We Shortlist Top 3 Movers</h3>
          <p>
            We analyze verified packers and movers in your city based on ratings and reliability.
          </p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="process-box">
          <span class="step-number">03</span>
          <i class="bi bi-file-text"></i>
          <h3>Receive & Compare Quotes</h3>
          <p>
            Get competitive price estimates from the top 3 service providers.
          </p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="process-box">
          <span class="step-number">04</span>
          <i class="bi bi-check-circle"></i>
          <h3>Choose & Book Confidently</h3>
          <p>
            Select the mover that best fits your budget and requirements.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>



<style>
      .process-section {
  background: linear-gradient(135deg, #eef2f7, #f9fbfd);
  position: relative;
}

/* Header */
.process-section h2{
  font-size: 34px;
  letter-spacing: -0.4px;
}

.process-section .badge{
  padding: 8px 16px;
  border-radius: 50px;
  font-weight: 600;
}

/* Card Style */
.process-box {
  background: rgba(255,255,255,0.9);
  backdrop-filter: blur(8px);
  padding: 45px 25px 35px;
  border-radius: 20px;
  text-align: center;
  position: relative;
  height: 100%;
  transition: 0.4s ease;
  border: 1px solid rgba(0,0,0,0.04);
  overflow: hidden;
}

/* Top gradient line (very premium look) */
.process-box::before{
  content:"";
  position:absolute;
  top:0;
  left:0;
  width:100%;
  height:4px;
  background: linear-gradient(90deg,#dc3545,#ffc107);
}

/* ICON container */
.process-box i {
  font-size: 30px;
  color: #dc3545;
  margin-bottom: 18px;
  background: #fff5f5;
  width:70px;
  height:70px;
  line-height:70px;
  border-radius: 50%;
  display:inline-block;
  box-shadow: 0 8px 20px rgba(220,53,69,0.15);
}

/* Heading */
.process-box h3 {
  font-weight: 700;
  margin-bottom: 10px;
  font-size: 18px;
}

/* Text */
.process-box p {
  font-size: 15px;
  color: #666;
}

/* Step Number (BIG premium style) */
.step-number {
  position: absolute;
  right: 18px;
  top: 18px;
  font-size: 48px;
  font-weight: 800;
  color: rgba(73, 156, 84, 0.08);
}

/* Hover */
.process-box:hover {
  transform: translateY(-12px);
  box-shadow: 0 20px 50px rgba(0,0,0,0.08);
}

.process-box:hover i{
  transform: scale(1.08);
  transition: 0.3s;
}

/* Mobile */
@media(max-width:768px){

.process-section h2{
  font-size:26px;
}

.process-box{
  padding:35px 20px;
}

}
</style>