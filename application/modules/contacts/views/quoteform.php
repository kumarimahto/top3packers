    <div class="quote-box shadow-lg">
          <form>
            <div class="row g-3 align-items-end">

              <div class="col-lg-3 col-md-6">
                <label for="pickup" class="form-label">Pickup Location</label>
                <div class="input-wrapper">
                  <input type="text" id="pickup" name="pickup" class="form-control custom-input"
                    placeholder="Pickup city" required>
                </div>
              </div>

              <div class="col-lg-3 col-md-6">
                <label for="drop" class="form-label">Drop Location</label>
                <div class="input-wrapper">
                  <input type="text" id="drop" name="drop" class="form-control custom-input" placeholder="Drop city"
                    required>
                </div>
              </div>

              <div class="col-lg-3 col-md-6">
                <label for="phone" class="form-label">Phone Number</label>
                <div class="input-wrapper">
                  <input type="tel" id="phone" name="phone" class="form-control custom-input"
                    placeholder="Mobile number" required>
                </div>
              </div>

              <div class="col-lg-2 col-md-6">
                <label for="date" class="form-label">Shifting Date</label>
                <div class="input-wrapper">
                  <input type="date" id="date" name="date" class="form-control custom-input" required>
                </div>
              </div>

              <div class="col-lg-1 col-md-12">
                <button type="submit" class="btn btn-danger w-100 py-3 btn-submit" aria-label="Submit shifting request">
                  <i class="bi bi-arrow-right"></i>
                </button>
              </div>

            </div>
          </form>

        </div>

        <style>
            /* PREMIUM FORM DESIGN */

  .quote-box {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(12px);
    border-radius: 26px;
    padding: 55px 40px;
    /* HEIGHT BADI */
    margin-top: 60px;
    border: 1px solid rgba(255, 255, 255, 0.6);
    box-shadow:
      0 25px 70px rgba(0, 0, 0, 0.25),
      0 5px 20px rgba(0, 0, 0, 0.08) !important;

    position: relative;
    overflow: hidden;
  }

  /* subtle top gradient line */
  .quote-box::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 6px;
    background: linear-gradient(90deg, #dc3545, #ffc107, #dc3545);
  }


  /* LABEL */
  .quote-box .form-label {
    font-size: 12px;
    font-weight: 800;
    color: #444;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
  }


  /* INPUTS */
  .custom-input {
    height: 62px;
    /* bigger */
    border-radius: 14px;
    border: 1.8px solid #e6e6e6;
    padding: 12px 18px;
    font-weight: 600;
    background: #f9fafb;
    transition: all .35s ease;
  }


  /* PREMIUM FOCUS */
  .custom-input:focus {
    background: #fff;
    border-color: #dc3545;
    box-shadow:
      0 0 0 5px rgba(220, 53, 69, 0.12),
      0 10px 25px rgba(220, 53, 69, 0.08);
    transform: translateY(-2px);
  }


  /* PLACEHOLDER */
  .custom-input::placeholder {
    color: #9aa0a6;
    font-weight: 500;
  }


  /* BUTTON */
  .btn-submit {
    height: 62px;
    border-radius: 14px;
    font-size: 22px;
    border: none;

    background: linear-gradient(135deg, #dc3545, #b02a37);
    box-shadow:
      0 12px 25px rgba(220, 53, 69, 0.35);

    transition: all .3s ease;
  }


  /* BUTTON HOVER */
  .btn-submit:hover {
    transform: translateY(-4px) scale(1.03);
    box-shadow:
      0 18px 35px rgba(220, 53, 69, 0.45);
  }


  /* MOBILE */
  @media (max-width:768px) {

    .quote-box {
      padding: 35px 22px;
      border-radius: 20px;
    }

    .custom-input,
    .btn-submit {
      height: 56px;
    }

  }
        </style>