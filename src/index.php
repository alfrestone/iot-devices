<?php
$pageTitle = 'Équipements';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/config/database.php'
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Liste des équipements</h1>
    <a href="/devices/create.php" class="btn btn-primary">+ Ajouter un équipement</a>
</div>

<!-- Filter & Search Bar (Visual for now) -->
<form method="GET" class="flex flex-wrap gap-3 mb-6 bg-base-100 p-4 rounded-box shadow-sm">
    <input
        type="text"
        name="search"
        placeholder="Rechercher par nom..."
        class="input input-bordered flex-1 min-w-[200px]"
    />
    <select name="status" class="select select-bordered">
        <option value="">Tous les états</option>
        <option value="online">En ligne</option>
        <option value="offline">Hors ligne</option>
        <option value="maintenance">En maintenance</option>
    </select>
    <button type="submit" class="btn btn-neutral">Filtrer</button>
    <a href="/devices/index.php" class="btn btn-ghost">Réinitialiser</a>
</form>

<!-- Devices Table -->
<div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
    <table class="table table-zebra">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Numéro de série</th>
                <th>État</th>
                <th>Lieu</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- Example row just so you see the layout -->
            <tr>
                <td class="font-medium">Box Exemple</td>
                <td>SN000</td>
                <td><span class="badge badge-success">En ligne</span></td>
                <td>Main Lab</td>
                <td class="flex gap-2">
                    <a href="#" class="btn btn-xs btn-outline">Modifier</a>
                    <a href="#" class="btn btn-xs btn-error btn-outline">Supprimer</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>