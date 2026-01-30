<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->fetch('title', 'Elara Clinic Admin') ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Your custom CSS (base) -->
    <?= $this->Html->css(['theme', 'sidebar', 'appointment_admin', 'dark_mode']) ?>

    <!-- Page-specific CSS -->
    <?= $this->fetch('css') ?>
</head>

<body class="light-mode">
    <div class="p-0">
        <?= $this->fetch('content') ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Theme / dark mode JS (IMPORTANT: this must be theme.js that contains toggleDarkMode) -->
    <?= $this->Html->script('theme') ?>

    <!-- Page-specific JS -->
    <?= $this->fetch('script') ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    </script>
</body>
</html>
