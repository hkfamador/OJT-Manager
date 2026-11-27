<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
  <title><?= e($title ?? 'OJT Manager') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/static/css/app.css" rel="stylesheet">
</head>
<body>
  <?php require ROOT . '/templates/layouts/navbar.php'; ?>
  <main><?= $content ?></main>
  <footer class="site-footer py-4">
    <div class="container small d-flex flex-column flex-sm-row justify-content-between gap-2">
      <span>OJT Manager &middot; Automated Internship &amp; Capstone Tracking System</span>
      <span>ICT 07 Web Design and Development</span>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script type="module" src="/static/js/shared/main.js"></script>
</body>
</html>
