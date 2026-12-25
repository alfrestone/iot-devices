<?php
$pageTitle = 'Équipements';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../config/database.php';


$sql_query = "SELECT devices.*, locations.name AS location_name FROM devices JOIN locations ON devices.location_id = locations.id WHERE devices.name LIKE ? AND (? = '' OR devices.status = ?)";

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$allowed_status = ['online','offline','maintenance'];

if (!in_array($status, $allowed_status)) {
    $status = '';
}

$search_like = '%' . $search . '%';
$stmt = mysqli_prepare($db_connection, $sql_query);
mysqli_stmt_bind_param($stmt,'sss', $search_like,$status,$status);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$devices = mysqli_fetch_all($result, MYSQLI_ASSOC);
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
            <?php if(empty($devices)) {
                echo '<td colspan="5">Aucun appareil trouvé.</td>';
            } else {
                foreach($devices as $device) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($device['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($device['serial_number']) . '</td>';
                    echo '<td><span class="badge badge-outline">' . htmlspecialchars($device['status']) . '</span></td>';
                    echo '<td>' . htmlspecialchars($device['location_name']) . '</td>';
                    echo '<td class="flex gap-2">';
                    echo '<a href="/devices/edit.php?id=' . $device['id'] .'" class="btn btn-xs btn-outline">modifier</a>';
                    echo '<a href="/devices/delete.php?id=' . $device['id'] . '" class="btn btn-xs btn-error btn-outline">Supprimer</a>';
                    echo '</td>';
                    echo '</tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>