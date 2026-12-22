<!DOCTYPE html>
<html lang="fr" data-theme="corporate">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'IoT Monitoring') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.23/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body class="min-h-screen flex flex-col bg-base-200">
    <header class="navbar bg-base-100 shadow-sm px-4 lg:px-8">
        <div class="flex-1">
            <a href="/index.php" class="btn btn-ghost text-xl font-bold">IoT Monitoring</a>
        </div>
        <nav class="flex-none">
            <ul class="menu menu-horizontal px-1 gap-1">
                <li><a href="/index.php">Dashboard</a></li>
                <li><a href="/devices/index.php">Équipements</a></li>
                <li><a href="/devices/create.php" class="btn btn-primary btn-sm">+ Ajouter</a></li>
            </ul>
        </nav>
    </header>
    <main class="container mx-auto max-w-5xl px-4 py-8 flex-1">