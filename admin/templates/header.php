<?php
require '../config/database.php';

if (!isset($_SESSION['id_admin'])) {
    header('Location: login.php');
    exit();
}

$page_title = $page_title ?? 'Dashboard Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) . ' - ' . htmlspecialchars($info_toko['nama_toko']); ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/admin-style.css">

</head>
<body>

<div class="wrapper">
    <?php include 'sidebar.php'; ?>

    <div id="content">
        <nav class="admin-navbar d-flex align-items-center mb-4">
            <button type="button" id="sidebarCollapse" class="btn btn-toggle me-3" aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>

            <div class="flex-grow-1">
                <h4 class="mb-0"><?= htmlspecialchars($page_title); ?></h4>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="admin-greeting">Halo, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></strong></span>
                <a href="logout.php" class="btn btn-logout">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    <span>Logout</span>
                </a>
            </div>
        </nav>
