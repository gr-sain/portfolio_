<!-- Portfolio -->
<section id="portfolio" class="section-padding bg-body-tertiary">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-lg-8 text-center">
        <span class="section-subtitle">Portfolio</span>
        <h2 class="section-title">Recent Projects</h2>
      </div>
    </div>

    <div class="text-center mb-4">
      <div class="btn-group filter-btn-group" role="group">
        <button
          type="button"
          class="btn btn-outline-primary active"
          data-filter="all"
        >
          All
        </button>
        <button type="button" class="btn btn-outline-primary" data-filter="web">
          Web
        </button>
        <button type="button" class="btn btn-outline-primary" data-filter="ui">
          UI/UX
        </button>
      </div>
    </div>

    <div class="row gy-4" id="portfolioGrid">
      <?php foreach ($projects as $p): $title = htmlspecialchars($p['title'],
          ENT_QUOTES, 'UTF-8');
          $short = htmlspecialchars($p['short_description'] ??
          '', ENT_QUOTES, 'UTF-8');
          $full = htmlspecialchars($p['full_description']
          ?? '', ENT_QUOTES, 'UTF-8');
          $img = htmlspecialchars(
              $p['image_url'],
              ENT_QUOTES,
              'UTF-8'
          );
          $cat = htmlspecialchars(
              $p['category'],
              ENT_QUOTES,
              'UTF-8'
          );
          $url = htmlspecialchars(
              $p['project_url'] ?? '#',
              ENT_QUOTES,
              'UTF-8'
          ); ?>
      <div class="col-md-4 portfolio-item reveal" data-category="<?= $cat ?>">
        <div class="card border-0 portfolio-card overflow-hidden">
          <div class="portfolio-img-wrap">
            <img src="<?= $img ?>" class="card-img-top" alt="<?= $title ?>" />
            <div class="portfolio-overlay">
              <a href="<?= $url ?>" class="btn btn-light btn-sm rounded-pill">
                <i class="bi bi-arrow-up-right"></i> Live Demo
              </a>
            </div>
          </div>
          <div class="card-body">
            <h5 class="card-title"><?= $title ?></h5>
            <p class="card-text text-muted"><?= $short ?></p>
            <button
              type="button"
              class="btn btn-sm btn-outline-primary"
              data-bs-toggle="modal"
              data-bs-target="#projectModal"
              data-title="<?= $title ?>"
              data-description="<?= $full ?>"
            >
              View Details
            </button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Project Modal -->
<div
  class="modal fade"
  id="projectModal"
  tabindex="-1"
  aria-labelledby="projectModalLabel"
  aria-hidden="true"
>
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="projectModalLabel">Project Title</h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Close"
        ></button>
      </div>
      <div class="modal-body">
        <p id="projectModalDescription">
          Project description will be loaded dynamically.
        </p>
      </div>
    </div>
  </div>
</div>
