<?php
$pageTitle = 'Supprimer un équipement';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/header.php';

$device_id = $_GET['id'] ?? '';

$error = '';
$device = null;

if ($device_id === '' || !ctype_digit($device_id)) {
    $error = 'Identifiant de l\'équipement invalide.';
}

if ($error === '') {
    $device_query = 'SELECT devices.*, locations.name AS location_name from devices join locations on devices.location_id = locations.id WHERE devices.id = ?';
    $device_stmt = mysqli_prepare($db_connection, $device_query);
    mysqli_stmt_bind_param($device_stmt, 'i', $device_id);
    mysqli_stmt_execute($device_stmt);
    $device_result = mysqli_stmt_get_result($device_stmt);

    if (mysqli_num_rows($device_result) === 0) {
        $error = 'Équipement introuvable.';
    } else {
        $device = mysqli_fetch_assoc($device_result);
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $delete_query = 'DELETE FROM devices WHERE id = ?';
        $delete_stmt = mysqli_prepare($db_connection,$delete_query);
        mysqli_stmt_bind_param($delete_stmt,'i', $device_id);
        mysqli_stmt_execute($delete_stmt);
    }
}
?>

<main class="min-h-screen bg-base-200/40 px-4 py-10 sm:px-6 lg:px-8">

    <div class="max-w-2xl mx-auto">

        <!-- Breadcrumb -->
        <div class="breadcrumbs text-sm mb-6">
            <ul>
                <li><a href="/index.php">Dashboard</a></li>
                <li><a href="/devices/index.php">Équipements</a></li>
                <li class="text-base-content font-medium">Supprimer</li>
            </ul>
        </div>


        <!-- Confirmation Card -->
        <div class="card bg-base-100 border border-base-300 shadow-md">

            <?php
            if ($error !== '') {
                echo '<div class="alert alert-error">';
                echo htmlspecialchars($error);
                echo '</div>';
            } else {
            ?>

                <div class="card-body p-6 sm:p-8">

                    <!-- Warning Icon -->
                    <div class="flex justify-center mb-5">
                        <div class="bg-error/10 text-error rounded-full p-5">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="40" height="40"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <path d="M3 6h18" />
                                <path d="M8 6V4h8v2" />
                                <path d="m19 6-1 14H6L5 6" />
                                <path d="M10 11v5" />
                                <path d="M14 11v5" />

                            </svg>
                        </div>
                    </div>

                    <!-- Heading -->
                    <div class="text-center mb-6">
                        <h1 class="text-2xl sm:text-3xl font-bold">
                            Supprimer cet équipement ?
                        </h1>

                        <p class="text-base-content/60 mt-3">
                            Vous êtes sur le point de supprimer définitivement
                            cet équipement de votre plateforme.
                        </p>
                    </div>


                    <!-- Device Information -->
                    <div class="bg-base-200/60 rounded-xl p-5 mb-5">

                        <h2 class="font-semibold text-sm uppercase tracking-wide text-base-content/60 mb-4">
                            Équipement concerné
                        </h2>

                        <div class="space-y-4">

                            <div class="flex justify-between items-center gap-4">
                                <span class="text-base-content/60">Nom</span>
                                <span class="font-semibold"><?php echo htmlspecialchars($device['name'])?></span>
                            </div>

                            <div class="flex justify-between items-center gap-4">
                                <span class="text-base-content/60">Numéro de série</span>
                                <span class="font-medium"><?php echo htmlspecialchars($device['serial_number'])?></span>
                            </div>

                            <div class="flex justify-between items-center gap-4">
                                <span class="text-base-content/60">État</span>
                                <span class="badge badge-success badge-outline">
                                    <?php echo htmlspecialchars($device['status'])?>
                                </span>
                            </div>

                            <div class="flex justify-between items-center gap-4">
                                <span class="text-base-content/60">Lieu</span>
                                <span class="font-medium"><?php echo htmlspecialchars($device['location_name'])?></span>
                            </div>

                        </div>
                    </div>


                    <!-- Warning -->
                    <div class="alert alert-warning mb-6">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="m10.29 3.86-8.1 14.1A2 2 0 0 0 3.93 21h16.14a2 2 0 0 0 1.74-3.04l-8.1-14.1a2 2 0 0 0-3.42 0Z" />
                            <path d="M12 9v4" />
                            <path d="M12 17h.01" />

                        </svg>

                        <div>
                            <h3 class="font-bold">Attention !</h3>
                            <p class="text-sm">
                                Cette opération est irréversible.
                                La suppression peut être refusée si
                                cet équipement possède des capteurs associés.
                            </p>
                        </div>

                    </div>


                    <!-- Confirmation Form -->
                    <form method="POST" action="" class="flex flex-col-reverse sm:flex-row gap-3">

                        <a href="/devices/index.php"
                            class="btn btn-outline flex-1">

                            Annuler

                        </a>

                        <button type="submit"
                            class="btn btn-error flex-1">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="18" height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <path d="M3 6h18" />
                                <path d="M8 6V4h8v2" />
                                <path d="m19 6-1 14H6L5 6" />

                            </svg>

                            Confirmer la suppression

                        </button>

                    </form>

                </div>

            <?php
            }
            ?>

        </div>

    </div>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>