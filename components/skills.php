<!-- Skills -->
<section id="skills" class="section-padding bg-body-tertiary">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-lg-8 text-center">
        <span class="section-subtitle">Skills</span>
        <h2 class="section-title">Technical Level</h2>
        <p class="text-muted">
          A quick overview of the technologies and tools I use regularly.
        </p>
      </div>
    </div>

    <div class="row gy-4">
      <?php if (!empty($skills)): ?> <?php $totalSkills = count($skills);
          $splitIndex = (int) ceil($totalSkills / 2); ?>
      <div class="col-md-6">
        <?php foreach ($skills as $index => $skill): if ($index === $splitIndex) {
            break;
        } $skillName = $skill['name'] ?? '';
            $skillPercent =
            isset($skill['percent']) ? (int) $skill['percent'] : 0;
            $skillBarClass =
            $skill['bar_class'] ?? 'bg-primary'; ?>
        <div class="skill-item mb-3">
          <div class="d-flex justify-content-between mb-1">
            <span><?= htmlspecialchars($skillName, ENT_QUOTES, 'UTF-8') ?></span
            ><span
              ><?= htmlspecialchars((string)$skillPercent, ENT_QUOTES, 'UTF-8') ?>%</span
            >
          </div>
          <div class="progress">
            <div
              class="progress-bar <?= htmlspecialchars($skillBarClass, ENT_QUOTES, 'UTF-8') ?>"
              role="progressbar"
              data-target-width="<?= htmlspecialchars((string)$skillPercent, ENT_QUOTES, 'UTF-8') ?>"
              style="width: 0%"
            ></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="col-md-6">
        <?php foreach ($skills as $index => $skill): if ($index < $splitIndex) {
            continue;
        } $skillName = $skill['name'] ?? '';
            $skillPercent =
            isset($skill['percent']) ? (int) $skill['percent'] : 0;
            $skillBarClass =
            $skill['bar_class'] ?? 'bg-primary'; ?>
        <div class="skill-item mb-3">
          <div class="d-flex justify-content-between mb-1">
            <span><?= htmlspecialchars($skillName, ENT_QUOTES, 'UTF-8') ?></span
            ><span
              ><?= htmlspecialchars((string)$skillPercent, ENT_QUOTES, 'UTF-8') ?>%</span
            >
          </div>
          <div class="progress">
            <div
              class="progress-bar <?= htmlspecialchars($skillBarClass, ENT_QUOTES, 'UTF-8') ?>"
              role="progressbar"
              data-target-width="<?= htmlspecialchars((string)$skillPercent, ENT_QUOTES, 'UTF-8') ?>"
              style="width: 0%"
            ></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <div class="col-12">
        <p class="text-center text-muted">Skills will be added soon.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
