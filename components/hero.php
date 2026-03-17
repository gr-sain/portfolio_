<!-- Hero -->
<header id="hero" class="hero-section d-flex align-items-center">
  <div class="hero-bg-shapes">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
    <div class="grid-overlay"></div>
  </div>
  <div class="container position-relative">
    <div class="row align-items-center gy-4">
      <div class="col-lg-7">
        <span class="badge hero-badge mb-3">
          <i class="bi bi-stars me-1"></i> <?= htmlspecialchars($heroBadgeText,
              ENT_QUOTES, 'UTF-8') ?>
        </span>
        <h1 class="hero-title mb-3">
          Hi, I'm
          <span class="gradient-text"
            ><?= htmlspecialchars($profileName, ENT_QUOTES, 'UTF-8') ?></span
          >
        </h1>
        <h2 class="hero-subtitle mb-4">
          <span id="typedRole"
            ><?= htmlspecialchars($heroHeadline, ENT_QUOTES, 'UTF-8') ?></span
          ><span class="typed-cursor">|</span>
        </h2>
        <p class="lead mb-4">
          <?= nl2br(htmlspecialchars($heroIntro, ENT_QUOTES, 'UTF-8')) ?>
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="#portfolio" class="btn btn-hero-primary btn-lg">
            <i class="bi bi-grid-3x3-gap me-2"></i>View Projects
          </a>
          <a href="#contact" class="btn btn-hero-outline btn-lg">
            <i class="bi bi-envelope-paper me-2"></i>Hire Me
          </a>

          <a href="assets/resume/resume_2.pdf" 
            class="btn btn-hero-outline btn-lg"
            target="_blank"
            download>

            <i class="bi bi-download me-2"></i> Download Resume
          </a>
        </div>
        <?php if (!empty($socialLinks)): ?>
        <div class="mt-4 d-flex gap-3 social-links">
          <?php foreach ($socialLinks as $link): ?>
          <a
            href="<?= htmlspecialchars($link['url'] ?? '#', ENT_QUOTES, 'UTF-8') ?>"
            class="text-decoration-none"
            target="_blank"
            rel="noopener"
          >
            <i
              class="<?= htmlspecialchars($link['icon_class'] ?? 'bi bi-link-45deg', ENT_QUOTES, 'UTF-8') ?> fs-3"
            ></i>
          </a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
      <div class="col-lg-5 text-center">
        <div class="hero-avatar position-relative d-inline-block reveal">
          <div class="avatar-glow"></div>
          <div class="avatar-ring"></div>
          <img
            src="<?= htmlspecialchars($avatarUrl, ENT_QUOTES, 'UTF-8') ?>"
            class="rounded-circle img-fluid hero-img"
            alt="Profile"
          />
          <div class="floating-card glass-card">
            <div class="card-body py-2 px-3">
              <small class="text-muted">Available for freelance</small>
              <div class="fw-semibold">Let's work together</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- Stats -->
<section class="stats-section py-4">
  <div class="container">
    <?php if (!empty($stats)): ?>
    <div class="row g-4 text-center">
      <?php foreach ($stats as $stat): $statValue = isset($stat['value']) ?
      (int)$stat['value'] : 0;
          $statSuffix = $stat['suffix'] ?? '+';
          $statLabel
          = $stat['label'] ?? ''; ?>
      <div class="col-6 col-md-3">
        <div class="stat-item reveal">
          <span
            class="stat-number"
            data-count="<?= htmlspecialchars((string)$statValue, ENT_QUOTES, 'UTF-8') ?>"
            >0</span
          ><span class="stat-suffix"
            ><?= htmlspecialchars($statSuffix, ENT_QUOTES, 'UTF-8') ?></span
          >
          <p class="stat-label mb-0">
            <?= htmlspecialchars($statLabel, ENT_QUOTES, 'UTF-8') ?>
          </p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
