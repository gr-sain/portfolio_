<!-- Testimonials -->
<section id="testimonials" class="section-padding">

<?php if (!empty($testimonials)) { ?>

<div class="container">
  <div class="row justify-content-center mb-5">
    <div class="col-lg-8 text-center">
      <span class="section-subtitle">Testimonials</span>
      <h2 class="section-title">What Clients Say</h2>
    </div>
  </div>

  <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">

    <div class="carousel-inner">

      <?php foreach ($testimonials as $i => $t): ?>

      <?php
      $quote = htmlspecialchars($t['quote'], ENT_QUOTES, 'UTF-8');
          $clientName = htmlspecialchars($t['client_name'], ENT_QUOTES, 'UTF-8');
          $clientRole = htmlspecialchars($t['client_role'] ?? '', ENT_QUOTES, 'UTF-8');

          $avatarUrl = !empty($t['avatar_url'])
            ? htmlspecialchars($t['avatar_url'], ENT_QUOTES, 'UTF-8')
            : 'https://ui-avatars.com/api/?name=' . urlencode($t['client_name']) . '&size=80&background=6366f1&color=fff';

          $activeClass = $i === 0 ? 'carousel-item active' : 'carousel-item';
          ?>

      <div class="<?= $activeClass ?>">
        <div class="row justify-content-center">
          <div class="col-lg-8">

            <div class="card border-0 testimonial-card glass-card">

              <div class="card-body text-center p-4 p-lg-5">

                <i class="bi bi-quote quote-icon"></i>

                <p class="lead mb-4 testimonial-text">
                  "<?= $quote ?>"
                </p>

                <img src="<?= $avatarUrl ?>"
                     alt="<?= $clientName ?>"
                     class="testimonial-avatar rounded-circle mb-2">

                <h5 class="mb-0"><?= $clientName ?></h5>

                <small class="text-accent"><?= $clientRole ?></small>

              </div>

            </div>

          </div>
        </div>
      </div>

      <?php endforeach; ?>

    </div>

    <button class="carousel-control-prev" type="button"
      data-bs-target="#testimonialCarousel" data-bs-slide="prev">

      <span class="carousel-control-prev-icon"></span>

    </button>

    <button class="carousel-control-next" type="button"
      data-bs-target="#testimonialCarousel" data-bs-slide="next">

      <span class="carousel-control-next-icon"></span>

    </button>

  </div>
</div>

<?php } else {?>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-8 text-center">

      <div class="card border-0 shadow p-5">
        <i class="bi bi-chat-quote display-4 text-primary mb-3"></i>

        <h4 class="mb-3">No Testimonials Yet</h4>

        <p class="text-muted">
          Client testimonials will appear here once they are added.
          Stay tuned for feedback from our happy clients.
        </p>

      </div>

    </div>
  </div>
</div>

<?php } ?>

</section>