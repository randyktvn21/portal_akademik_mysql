<?php
require_once __DIR__ . '/auth.php';
require_login();
$user = current_user();
$pageTitle = $pageTitle ?? 'Dashboard';
$flashes = pull_flashes();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<div class="app-layout">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <main class="workspace">
        <header class="workspace-header">
            <div class="header-title">
                <button class="menu-button" type="button" data-toggle-sidebar aria-label="Buka menu">☰</button>
                <div>
                    <span class="breadcrumb">Portal Akademik / <?= e(ucfirst($user['role'])) ?></span>
                    <h1><?= e($pageTitle) ?></h1>
                </div>
            </div>
            <div class="header-actions">
                <span class="system-status"><i></i> Sistem aktif</span>
                <div class="profile-pill">
                    <span class="profile-avatar"><?= e(strtoupper(substr($user['username'], 0, 1))) ?></span>
                    <div><strong><?= e($user['username']) ?></strong><small><?= e(ucfirst($user['role'])) ?></small></div>
                </div>
            </div>
        </header>
        <?php foreach ($flashes as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>
        <section class="workspace-content">
