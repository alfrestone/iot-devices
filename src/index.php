
<?php
$pageTitle = 'Tableau de bord';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/config/database.php';

$total_devices_query = 'SELECT COUNT(*) AS total_devices FROM devices;';
$total_devices_result = mysqli_query($db_connection,$total_devices_query);
$total_devices_rows = mysqli_fetch_all($total_devices_result,MYSQLI_ASSOC);
$total_devices = $total_devices_rows[0]['total_devices'];

$online_devices_query = "SELECT COUNT(*) AS online_devices FROM devices WHERE status = 'online';";
$online_devices_result = mysqli_query($db_connection,$online_devices_query);
$online_devices_rows = mysqli_fetch_all($online_devices_result , MYSQLI_ASSOC);
$online_devices = $online_devices_rows[0]['online_devices'];

$offline_devices_query = "SELECT COUNT(*) AS offline_devices FROM devices WHERE status = 'offline';";
$offline_device_result = mysqli_query($db_connection, $offline_devices_query);
$offline_device_rows = mysqli_fetch_all($offline_device_result,MYSQLI_ASSOC);
$offline_device = $offline_device_rows[0]['offline_devices'];

$maintenance_devices_query = "SELECT COUNT(*) AS maintenance_devices FROM devices WHERE status = 'maintenance';";
$maintenance_device_result = mysqli_query($db_connection,$maintenance_devices_query);
$maintenance_device_rows = mysqli_fetch_all($maintenance_device_result, MYSQLI_ASSOC);
$maintenance_device = $maintenance_device_rows[0]['maintenance_devices'];

?>
<main class="min-h-screen bg-base-200/40 px-4 py-8 sm:px-6 lg:px-8">

    <div class="max-w-7xl mx-auto">

        <!-- Page heading -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-8">

            <div>
                <h1 class="text-3xl font-bold">Tableau de bord</h1>
                <p class="text-base-content/60 mt-2">
                    Vue générale de votre plateforme IoT.
                </p>
            </div>

            <a href="/devices/create.php" class="btn btn-primary">
                + Ajouter un équipement
            </a>

        </div>


        <!-- Statistics -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <!-- Total devices -->
            <div class="card bg-base-100 shadow-sm border border-base-300">
                <div class="card-body">
                    <div class="flex justify-between items-center">
                        <span class="text-base-content/60 font-medium">
                            Total équipements
                        </span>
                        <div class="bg-primary/10 text-primary p-3 rounded-xl">
                            <span class="text-xl">⚙</span>
                        </div>
                    </div>

                    <h2 class="text-3xl font-bold mt-2"><?php echo htmlspecialchars($total_devices) ?></h2>
                    <p class="text-xs text-base-content/50">
                        Tous les équipements enregistrés
                    </p>
                </div>
            </div>


            <!-- Online -->
            <div class="card bg-base-100 shadow-sm border border-base-300">
                <div class="card-body">
                    <div class="flex justify-between items-center">
                        <span class="text-base-content/60 font-medium">
                            En ligne
                        </span>
                        <div class="bg-success/10 text-success p-3 rounded-xl">
                            <span class="text-xl">●</span>
                        </div>
                    </div>

                    <h2 class="text-3xl font-bold mt-2"><?php echo htmlspecialchars($online_devices) ?></h2>
                    <p class="text-xs text-base-content/50">
                        Équipements opérationnels
                    </p>
                </div>
            </div>


            <!-- Offline -->
            <div class="card bg-base-100 shadow-sm border border-base-300">
                <div class="card-body">
                    <div class="flex justify-between items-center">
                        <span class="text-base-content/60 font-medium">
                            Hors ligne
                        </span>
                        <div class="bg-error/10 text-error p-3 rounded-xl">
                            <span class="text-xl">●</span>
                        </div>
                    </div>

                    <h2 class="text-3xl font-bold mt-2"><?php echo htmlspecialchars($offline_device) ?></h2>
                    <p class="text-xs text-base-content/50">
                        Équipements déconnectés
                    </p>
                </div>
            </div>


            <!-- Maintenance -->
            <div class="card bg-base-100 shadow-sm border border-base-300">
                <div class="card-body">
                    <div class="flex justify-between items-center">
                        <span class="text-base-content/60 font-medium">
                            En maintenance
                        </span>
                        <div class="bg-warning/10 text-warning p-3 rounded-xl">
                            <span class="text-xl">⚠</span>
                        </div>
                    </div>

                    <h2 class="text-3xl font-bold mt-2"><?php echo htmlspecialchars($maintenance_device) ?></h2>
                    <p class="text-xs text-base-content/50">
                        Équipements en maintenance
                    </p>
                </div>
            </div>

        </div>


        <!-- Quick actions -->
        <div class="mt-8">

            <h2 class="text-xl font-bold mb-5">
                Gestion des équipements
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div class="card bg-base-100 border border-base-300 shadow-sm">
                    <div class="card-body">

                        <h3 class="card-title">Liste des équipements</h3>

                        <p class="text-base-content/60">
                            Consultez, recherchez, filtrez et gérez
                            les équipements IoT enregistrés.
                        </p>

                        <div class="card-actions justify-end mt-4">
                            <a href="/devices/index.php" class="btn btn-outline btn-primary">
                                Voir les équipements
                            </a>
                        </div>

                    </div>
                </div>


                <div class="card bg-base-100 border border-base-300 shadow-sm">
                    <div class="card-body">

                        <h3 class="card-title">Ajouter un équipement</h3>

                        <p class="text-base-content/60">
                            Enregistrez un nouvel équipement et
                            associez-le à un lieu d'installation.
                        </p>

                        <div class="card-actions justify-end mt-4">
                            <a href="/devices/create.php" class="btn btn-primary">
                                Ajouter maintenant
                            </a>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
