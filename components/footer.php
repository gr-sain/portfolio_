    <!-- Back to top -->
    <button
      id="backToTop"
      class="btn back-to-top-btn rounded-circle"
      type="button"
      aria-label="Back to top"
    >
      <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Footer -->
    <footer class="py-4 border-top">
      <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
        <p class="mb-2 mb-md-0 small">
          &copy; <span id="currentYear"></span> <?= htmlspecialchars($footerName, ENT_QUOTES, 'UTF-8') ?>. All rights reserved.
        </p>
        <div class="d-flex gap-3 small">
          <a href="#hero" class="text-decoration-none">Home</a>
          <a href="#portfolio" class="text-decoration-none">Projects</a>
          <a href="#contact" class="text-decoration-none">Contact</a>
        </div>
      </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>

    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
  </body>
</html>

