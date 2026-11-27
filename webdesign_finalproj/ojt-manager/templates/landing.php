<section class="hero py-5">
  <div class="container py-lg-5">
    <div class="row align-items-center gy-5 gx-lg-5">
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold">Every internship hour, logged and approved in one place.</h1>
        <p class="lead mt-3">Students record their time, daily progress and weekly reports. Advisors review, approve and see who needs help.</p>
        <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
          <a class="btn btn-brand btn-lg" href="/register">Get started</a>
          <a class="btn btn-outline-light btn-lg" href="#how">See how it works</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card preview-card shadow-lg">
          <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center">
              <h2 class="h6 mb-0">Internship progress</h2>
              <span class="badge text-bg-secondary">Sample preview</span>
            </div>
            <p class="display-6 fw-bold mt-3 mb-1">62%</p>
            <p class="text-secondary mb-2">310 of 500 hours approved</p>
            <div class="progress" role="progressbar" aria-label="Sample internship progress" aria-valuenow="62" aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar" style="width: 62%"></div>
            </div>
            <ul class="list-group list-group-flush mt-3">
              <li class="list-group-item d-flex justify-content-between px-0">Daily log<span class="badge text-bg-success">Reviewed</span></li>
              <li class="list-group-item d-flex justify-content-between px-0">Weekly report<span class="badge text-bg-primary">Submitted</span></li>
              <li class="list-group-item d-flex justify-content-between px-0">Today's hours<span class="badge text-bg-warning">Pending</span></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="features" class="py-5">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Built for both sides of the internship</h2>
    <div class="row g-4">
      <div class="col-md-6">
        <article class="card h-100 role-card role-student">
          <div class="card-body p-4">
            <h3 class="h4">Student trainee</h3>
            <ul class="mb-0">
              <li>Clock in and out with timestamps</li>
              <li>Submit daily task and progress logs</li>
              <li>Upload weekly PDF reports</li>
              <li>Follow your completion progress</li>
            </ul>
          </div>
        </article>
      </div>
      <div class="col-md-6">
        <article class="card h-100 role-card role-advisor">
          <div class="card-body p-4">
            <h3 class="h4">Faculty advisor / industry mentor</h3>
            <ul class="mb-0">
              <li>Review students' daily logs</li>
              <li>Approve rendered hours</li>
              <li>Grade milestone submissions</li>
              <li>Filter students by risk status</li>
            </ul>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<section id="how" class="how py-5">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">How it works</h2>
    <ol class="row g-4 list-unstyled mb-0">
      <?php
      $steps = [
          ['Record', 'The student clocks in and out, then writes the daily log.'],
          ['Submit', 'The records are saved and wait for review.'],
          ['Review', 'The advisor approves hours or asks for changes.'],
          ['Progress', 'Approved hours update the student\'s completion.'],
      ];
      foreach ($steps as $i => [$name, $text]): ?>
        <li class="col-sm-6 col-lg-3">
          <div class="card h-100">
            <div class="card-body">
              <span class="step-number"><?= $i + 1 ?></span>
              <h3 class="h5 mt-3"><?= e($name) ?></h3>
              <p class="mb-0 text-secondary"><?= e($text) ?></p>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
