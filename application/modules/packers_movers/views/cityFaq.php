<?php
$cityFaqs = [
  [
    "q" => " How do Top 3 In $city Packers shortlist relocation companies?",
    "a" => "In Top 3 In City Packers follows a detailed verification procedure to identify trusted relocation partners in $city based on operational performance, service experience, customer reviews and safety standards."
  ],
  [
    "q" => "Which shifting services do Top3incity packers offer?",
    "a" => "Clients can access complete relocation solutions in $city including storage,  house shifting, office moving, vehicle transportation, packing and unpacking services."
  ],
  [
    "q" => " Is the listed movers secure?",
    "a" => "Totally, our platform connects clients with insured packers and movers in $city, assuring financial safeguard against accidental damage."
  ],
  [
    "q" => "What is the duration of the relocation process?",
    "a" => "Generally the duration depends on service type, distance and volume of goods but our partners assure efficient moving timelines in $city through expert designing."
  ],
  [
    "q" => "Will I be able to get multiple quotes before deciding on which packers to choose?",
    "a" => "Totally, clients can compare competitive relocation quotes in $city from multiple verified providers before finalising."
  ]
  // [
  //   "q" => "What factors affect the cost of packers and movers in $city?",
  //   "a" => "The cost depends on distance, volume of goods, type of packing, floor level, moving date, and additional services like insurance."
  // ],
  // [
  //   "q" => "Is there any hidden charge when booking movers through Top3incity?",
  //   "a" => "No, Top3incity promotes transparent pricing. You can compare quotes clearly before selecting a packers and movers company."
  // ],
  // [
  //   "q" => "Can I choose the packers and movers myself?",
  //   "a" => "Yes, Top3incity gives you full control to compare quotes, reviews, and services before choosing the best mover in $city."
  // ],
  // [
  //   "q" => "Do packers and movers provide insurance for goods?",
  //   "a" => "Many packers and movers in $city offer transit insurance to protect your belongings during relocation. You can confirm this with the service provider."
  // ],
  // [
  //   "q" => "How early should I book packers and movers in $city?",
  //   "a" => "It is recommended to book packers and movers at least 7–10 days in advance to get better availability and competitive pricing."
  // ]
];
?>
<section class="citypage-faq-section py-5">
  <div class="container">

    <!-- Section Header -->
    <div class="text-center mb-4">
      <h2 class="fw-bold">Packers and Movers in <?=$city?> – FAQs</h2>
      <p class="text-muted">
        Common questions about hiring packers and movers in <?=$city?>
      </p>
    </div>

    <div class="accordion" id="cityFaqAccordion">

      <?php foreach ($cityFaqs as $index => $faq): ?>
        <div class="accordion-item mb-3">
          <h2 class="accordion-header" id="heading<?= $index ?>">
            <button class="accordion-button <?= $index !== 0 ? 'collapsed' : '' ?>"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#collapse<?= $index ?>"
              aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>"
              aria-controls="collapse<?= $index ?>">
              <?= $faq['q']; ?>
            </button>
          </h2>

          <div id="collapse<?= $index ?>"
            class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>"
            aria-labelledby="heading<?= $index ?>"
            data-bs-parent="#cityFaqAccordion">
            <div class="accordion-body">
              <?= $faq['a']; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

    </div>

  </div>
</section>
<style>
    .citypage-faq-section {
  background: #f8f9fa;
}

.citypage-faq-section .accordion-item {
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 6px 18px rgba(0,0,0,0.06);
}

.citypage-faq-section .accordion-button {
  font-weight: 600;
}

.citypage-faq-section .accordion-button:not(.collapsed) {
  background-color: #dc3545;
  color: #fff;
}

.citypage-faq-section .accordion-button:not(.collapsed)::after {
  filter: brightness(0) invert(1);
}

</style>