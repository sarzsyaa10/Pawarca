<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'PawArca') ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
  <?= $this->include('layout/header'); ?>

  <main>
    <?= $this->renderSection('content'); ?>
  </main>

  <?= $this->include('layout/footer'); ?>
</body>
</html>
