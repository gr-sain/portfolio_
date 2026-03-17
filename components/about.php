    <!-- About -->
    <section id="about" class="section-padding">
      <div class="container">
        <div class="row justify-content-center mb-5">
          <div class="col-lg-8 text-center">
            <span class="section-subtitle">About Me</span>
            <h2 class="section-title">Who I Am</h2>
            <p class="text-muted">
              <?= nl2br(htmlspecialchars($aboutShort, ENT_QUOTES, 'UTF-8')) ?>
            </p>
          </div>
        </div>

        <div class="row gy-4 align-items-center">
          <div class="col-md-6 reveal">
            <ul class="list-group list-group-flush about-list">
              <li class="list-group-item bg-transparent px-0 d-flex justify-content-between">
                <span class="fw-semibold">Name:</span> <span><?= htmlspecialchars($profileName, ENT_QUOTES, 'UTF-8') ?></span>
              </li>
              <li class="list-group-item bg-transparent px-0 d-flex justify-content-between">
                <span class="fw-semibold">Location:</span> <span><?= htmlspecialchars($profileLocation, ENT_QUOTES, 'UTF-8') ?></span>
              </li>
              <li class="list-group-item bg-transparent px-0 d-flex justify-content-between">
                <span class="fw-semibold">Experience:</span> <span><?= htmlspecialchars($profileExperience, ENT_QUOTES, 'UTF-8') ?></span>
              </li>
              <li class="list-group-item bg-transparent px-0 d-flex justify-content-between">
                <span class="fw-semibold">Freelance:</span> <span><?= htmlspecialchars($profileFreelance, ENT_QUOTES, 'UTF-8') ?></span>
              </li>
            </ul>
          </div>
          <div class="col-md-6 reveal">
            <h5 class="mb-3">What I Do</h5>
            <p class="text-muted mb-3">
              <?= nl2br(htmlspecialchars($whatIDo, ENT_QUOTES, 'UTF-8')) ?>
            </p>
            <div class="row g-3">
              <div class="col-6">
                <div class="card h-100 border-0 feature-card glass-card">
                  <div class="card-body">
                    <i class="bi bi-code-slash feature-icon mb-2"></i>
                    <h6 class="card-title mb-1">Clean Code</h6>
                    <p class="small text-muted mb-0">
                      Readable, maintainable, and scalable architecture.
                    </p>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="card h-100 border-0 feature-card glass-card">
                  <div class="card-body">
                    <i class="bi bi-phone feature-icon mb-2"></i>
                    <h6 class="card-title mb-1">Responsive UI</h6>
                    <p class="small text-muted mb-0">
                      Optimized layouts for all screen sizes.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

