<!DOCTYPE html>
<html lang="<?= htmlspecialchars($current_lang ?? 'en') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - INI Admin Panel</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="<?= ADMIN_ASSETS_URL ?>css/admin.css">

    <!-- Per-page extra CSS (dynamic injection, safe for dashboard: empty skips) -->
    <?php if (!empty($extra_css) && is_array($extra_css)): foreach ($extra_css as $css): ?>
        <?php $css_url = str_replace('/assets/', ADMIN_ASSETS_URL, $css); ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($css_url) ?>">
    <?php endforeach; endif; ?>
</head>
<body>
    <!-- Main wrapper -->
    <div class="admin-wrapper">
