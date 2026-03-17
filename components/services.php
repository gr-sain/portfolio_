<!-- Services -->
<section id="services" class="section-padding">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-lg-8 text-center">
        <span class="section-subtitle">Services</span>
        <h2 class="section-title">What I Offer</h2>
      </div>
    </div>
    <?php if (!empty($services)): ?>
    <div class="row gy-4">
      <?php foreach ($services as $service): $serviceTitle = $service['title']
      ?? '';
          $serviceDescription = $service['description'] ?? '';
          $serviceIcon =
          $service['icon_class'] ?? 'bi bi-window-sidebar'; ?>
      <div class="col-md-4 reveal">
        <div class="card h-100 border-0 service-card glass-card">
          <div class="card-body text-center">
            <?php if (!empty($serviceIcon)): ?>
            <div class="service-icon-wrap mb-3">
              <i
                class="<?= htmlspecialchars($serviceIcon, ENT_QUOTES, 'UTF-8') ?> service-icon"
              ></i>
            </div>
            <?php endif; ?>
            <h5 class="card-title">
              <?= htmlspecialchars($serviceTitle, ENT_QUOTES, 'UTF-8') ?>
            </h5>
            <p class="card-text text-muted">
              <?= nl2br(htmlspecialchars($serviceDescription, ENT_QUOTES,
                  'UTF-8')) ?>
            </p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <p class="text-center text-muted">Services coming soon.</p>
    <?php endif; ?>
  </div>
</section>
