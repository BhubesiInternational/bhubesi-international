<?php
// The sector niches listed on the onboarding form.
$sectors = ['Carbon and biodiversity markets', 'Water reuse and desalination', 'Nature-based solutions for cities', 'Bioenergy (biogas and biomass)',
    'Localised climate resilience', 'Micro-hydro power', 'Sustainable tourism infrastructure', 'Community-managed water systems', 'Agri-business development',
    'Blue economy projects', 'Affordable green housing', 'Digital ESG data infrastructure', 'Agroforestry and carbon farming', 'Waste-to-value projects'];
?>
<section id="sectors" class="x-sectors">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">Where we focus</p>
      <h2>Sectors we structure capital for</h2>
      <p>Infrastructure and ESG-aligned projects across Africa, with particular depth in these niches. Projects in other sectors are welcome too.</p>
    </div>
    <ul class="x-chips">
      <?php foreach ($sectors as $s): ?><li><?= e($s) ?></li><?php endforeach; ?>
    </ul>
  </div>
</section>
