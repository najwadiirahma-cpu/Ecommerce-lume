<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Auth check handled in individual pages or index
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Lume</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; background-color: #f8f9fa; }
        .stat-card { transition: all 0.3s ease; border: none; border-radius: 12px; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .table-card { border-radius: 12px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h1, h2, h3, h4, h5, h6 { font-weight: 700; color: #212529; }
    </style>
</head>
<body class="d-flex h-100">
    <!-- Sidebar -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="flex-grow-1 overflow-auto" style="height: 100vh;">
        <header class="py-3 px-4 border-bottom bg-white d-flex justify-content-between align-items-center sticky-top">
            <h5 class="m-0 text-muted">Dashboard Overview</h5>
            <div>
                <span class="badge bg-success rounded-pill px-3">Live</span>
            </div>
        </header>
        <main class="p-4">
