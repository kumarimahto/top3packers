<section class="why-choose-parallax py-5">
  <div class="parallax-overlay"></div>
  <div class="container position-relative py-4">
    
    <!-- HEADER -->
    <div class="text-center mb-4 text-white" data-aos="fade-up">
      <span class="badge bg-danger mb-2 px-3 py-2 rounded-pill shadow-sm">Why Choose Us</span>
      <h2 class="fw-bold mt-1">The <span class="text-warning">Smartest Way</span> to Relocate</h2>
    </div>

    <!-- CARDS -->
    <div class="row g-4 justify-content-center">
      
      <!-- Card 1 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="feature-card text-center p-3 h-100">
          <div class="icon-box mb-3 mx-auto">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5 class="fw-bold mb-2 text-white">100% Verified</h5>
          <p class="text-light opacity-75 small mb-0">
            Verified partners with strict background checks and complete document verification.
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="feature-card text-center p-3 h-100 active-card">
          <div class="icon-box mb-3 mx-auto">
            <i class="bi bi-tags-fill"></i>
          </div>
          <h5 class="fw-bold mb-2 text-white">Best Quotes</h5>
          <p class="text-light opacity-75 small mb-0">
            Get competitive pricing from the top 3 providers with a guarantee of transparent charges.
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="feature-card text-center p-3 h-100">
          <div class="icon-box mb-3 mx-auto">
            <i class="bi bi-truck"></i>
          </div>
          <h5 class="fw-bold mb-2 text-white">Fast & Safe</h5>
          <p class="text-light opacity-75 small mb-0">
            Professional packing and on-time delivery to ensure your belongings reach your new home safely.
          </p>
        </div>
      </div>
<div class="row mt-5">
  <div class="col-lg-9 mx-auto text-center text-white" data-aos="fade-up" data-aos-delay="400">
    
    <p class="mb-0 why-choose-text text-light opacity-75 font-family-poppins">
      At <strong>Top3incity</strong>, we make relocation simple, safe, and stress-free by connecting you 
      with carefully verified packers and movers. Our platform focuses on quality, transparency, 
      and customer satisfaction — ensuring you receive reliable services, competitive pricing, 
      and a smooth moving experience from start to finish. Whether you are moving locally or 
      across cities, we help you choose the right professionals with complete confidence.
    </p>

  </div>
</div>
    </div>

  </div>
</section>




<style>
    .why-choose-parallax {
  position: relative;
  /* New Image: Focused on professional moving/logistics */
  background-image: url('https://images.unsplash.com/photo-1519074002996-a69e7ac46a42?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
  background-attachment: fixed;
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  overflow: hidden;
}

/* Dark Overlay */
.parallax-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.75); 
  z-index: 1;
}

.why-choose-parallax .container {
  z-index: 2;
}

/* Glassmorphism Feature Cards - Made more compact */
.feature-card {
  background: rgba(255, 255, 255, 0.07);
  backdrop-filter: blur(8px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 15px;
  transition: all 0.3s ease;
}

.feature-card:hover {
  background: rgba(255, 255, 255, 0.12);
  transform: translateY(-5px);
  border-color: #ffc107;
}

.active-card {
  border: 1px solid rgba(255, 193, 7, 0.4);
}

/* Compact Icon Box */
.icon-box {
  width: 55px;
  height: 55px;
  background: #dc3545;
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
}

.feature-card:hover .icon-box {
  background: #ffc107;
  color: #000;
  transition: 0.3s ease;
}

/* Mobile responsive */
@media (max-width: 768px) {
  .why-choose-parallax {
    background-attachment: scroll;
  }
  .why-choose-parallax h2 {
    font-size: 1.5rem;
  }
}


</style>