    <!-- Contact -->
    <section id="contact" class="section-padding bg-body-tertiary">
      <div class="container">
        <div class="row justify-content-center mb-5">
          <div class="col-lg-8 text-center">
            <span class="section-subtitle">Contact</span>
            <h2 class="section-title">Let's Talk</h2>
            <p class="text-muted">
              Have a project in mind or just want to say hi? Fill out the form below.
            </p>
          </div>
        </div>

        <div class="row gy-4">
          <div class="col-lg-5 reveal">
            <div class="card border-0 glass-card h-100 contact-info-card">
              <div class="card-body">
                <h5>Contact Info</h5>
                <p class="text-muted">
                  You can also reach me through email or social channels.
                </p>
                <ul class="list-unstyled">
                  <li class="mb-2">
                    <i class="bi bi-envelope me-2 text-primary"></i>
                    <a href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>" class="text-decoration-none">
                      <?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                  </li>
                  <li class="mb-2">
                    <i class="bi bi-geo-alt me-2 text-primary"></i>
                    <?= htmlspecialchars($contactLocation, ENT_QUOTES, 'UTF-8') ?>
                  </li>
                  <li class="mb-2">
                    <i class="bi bi-linkedin me-2 text-primary"></i>
                    <a href="<?= htmlspecialchars($contactLinkedIn, ENT_QUOTES, 'UTF-8') ?>" class="text-decoration-none">LinkedIn</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-lg-7 reveal">
            <div class="card border-0 glass-card">
              <div class="card-body">
                <form id="contactForm" novalidate>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label for="name" class="form-label">Name</label>
                      <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        required
                      />
                      <div class="invalid-feedback">Please enter your name.</div>
                    </div>
                    <div class="col-md-6">
                      <label for="email" class="form-label">Email</label>
                      <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        required
                      />
                      <div class="invalid-feedback">Please enter a valid email.</div>
                    </div>
                    <div class="col-12">
                      <label for="subject" class="form-label">Subject</label>
                      <input
                        type="text"
                        class="form-control"
                        id="subject"
                        name="subject"
                        required
                      />
                      <div class="invalid-feedback">Please enter a subject.</div>
                    </div>
                    <div class="col-12">
                      <label for="message" class="form-label">Message</label>
                      <textarea
                        class="form-control"
                        id="message"
                        name="message"
                        rows="4"
                        required
                      ></textarea>
                      <div class="invalid-feedback">Please enter your message.</div>
                    </div>
                    <div class="col-12 d-flex justify-content-between align-items-center">
                      <small id="formStatus" class="text-muted"></small>
                      <button type="submit" class="btn btn-primary">
                        Send Message
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

