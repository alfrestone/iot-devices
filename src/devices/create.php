<?php
$pageTitle = 'Équipements';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/header.php';

$locations_query = 'select locations.id, locations.name from locations;';
$locations_results = mysqli_query($db_connection, $locations_query);
$locations = mysqli_fetch_all($locations_results, MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $serial_number = $_POST['serial_number'];
    $status = $_POST['status'];
    $location_id = $_POST['location_id'];
    $errors = [];

    if (trim($name) === '') {
        $errors[] = 'Le nom de l\'équipement est obligatoire.';
    }

    if (trim($serial_number) === '') {
        $errors[] = 'Le numéro de série est obligatoire.';
    }

    if (!in_array($status, ['online', 'offline', 'maintenance'])) {
        $errors[] = 'L\'état sélectionné est invalide.';
    }
    $location_check_query = 'SELECT id FROM locations WHERE id = ?';
    $location_check_stmt = mysqli_prepare($db_connection, $location_check_query);
    mysqli_stmt_bind_param($location_check_stmt, 'i', $location_id);
    mysqli_stmt_execute($location_check_stmt);
    $location_check_result = mysqli_stmt_get_result($location_check_stmt);

    if (mysqli_num_rows($location_check_result) === 0) {
        $errors[] = 'Le lieu sélectionné est invalide.';
    }

    $serial_check_query = 'SELECT id FROM devices WHERE serial_number = ?;';
    $serial_check_stmt = mysqli_prepare($db_connection, $serial_check_query);
    mysqli_stmt_bind_param($serial_check_stmt, 's', $serial_number);
    mysqli_stmt_execute($serial_check_stmt);
    $serial_check_result = mysqli_stmt_get_result($serial_check_stmt);

    if (mysqli_num_rows($serial_check_result) !== 0) {
        $errors[] = 'Ce numéro de série est déjà utilisé.';
    }

    if (empty($errors)) {
        $insert_query = 'INSERT INTO devices (name, serial_number, status, location_id) VALUES (?, ?, ?, ?);';
        $insert_stmt = mysqli_prepare($db_connection, $insert_query);
        mysqli_stmt_bind_param($insert_stmt, 'sssi', $name, $serial_number, $status, $location_id);
        mysqli_stmt_execute($insert_stmt);
    }
}
?>
<main class="min-h-screen bg-base-200/40 px-4 py-8 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">

        <!-- Page heading -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <div>
                <div class="breadcrumbs text-sm mb-2">
                    <ul>
                        <li><a href="/index.php">Dashboard</a></li>
                        <li><a href="/devices/index.php">Équipements</a></li>
                        <li class="text-base-content font-medium">Ajouter</li>
                    </ul>
                </div>

                <h1 class="text-3xl font-bold tracking-tight">
                    Ajouter un équipement
                </h1>

                <p class="text-base-content/60 mt-2">
                    Enregistrez un nouvel équipement IoT dans votre plateforme.
                </p>
            </div>

            <a href="/devices/index.php" class="btn btn-outline">
                Retour à la liste
            </a>

        </div>

        <?php
        if (!empty($errors)) {
            echo '<div class="alert alert-error mb-5">';
            echo '<div>';
            echo '<h3 class="font-bold">Veuillez corriger les erreurs suivantes :</h3>';
            echo '<ul class="list-disc ml-5">';

            foreach ($errors as $error) {
                echo '<li>' . htmlspecialchars($error) . '</li>';
            }

            echo '</ul>';
            echo '</div>';
            echo '</div>';
        }
        ?>
        <!-- Form card -->
        <div class="card bg-base-100 shadow-md border border-base-300">

            <div class="card-body p-6 sm:p-8">

                <div class="flex items-center gap-3 mb-2">
                    <div class="bg-primary/10 text-primary rounded-xl p-3">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24"
                            viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <path d="M12 8v8" />
                            <path d="M8 12h8" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold">
                            Informations de l'équipement
                        </h2>
                        <p class="text-sm text-base-content/60">
                            Tous les champs sont obligatoires.
                        </p>
                    </div>
                </div>

                <div class="divider"></div>


                <!-- Device form -->
                <form method="POST" action="" class="space-y-6">

                    <!-- Name and serial number -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div class="form-control w-full">
                            <label for="name" class="label">
                                <span class="label-text font-medium">
                                    Nom de l'équipement
                                </span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Ex : Box A"
                                class="input input-bordered w-full"
                                required />

                            <label class="label">
                                <span class="label-text-alt text-base-content/50">
                                    Donnez un nom à votre équipement.
                                </span>
                            </label>
                        </div>


                        <div class="form-control w-full">
                            <label for="serial_number" class="label">
                                <span class="label-text font-medium">
                                    Numéro de série
                                </span>
                            </label>

                            <input
                                type="text"
                                id="serial_number"
                                name="serial_number"
                                placeholder="Ex : SN-IOT-001"
                                class="input input-bordered w-full"
                                required />

                            <label class="label">
                                <span class="label-text-alt text-base-content/50">
                                    Doit être unique.
                                </span>
                            </label>
                        </div>

                    </div>


                    <!-- Status and location -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div class="form-control w-full">
                            <label for="status" class="label">
                                <span class="label-text font-medium">
                                    État de l'équipement
                                </span>
                            </label>

                            <select
                                id="status"
                                name="status"
                                class="select select-bordered w-full"
                                required>
                                <option value="" disabled selected>
                                    Choisir un état
                                </option>

                                <option value="online">En ligne</option>
                                <option value="offline">Hors ligne</option>
                                <option value="maintenance">En maintenance</option>
                            </select>
                        </div>


                        <div class="form-control w-full">
                            <label for="location_id" class="label">
                                <span class="label-text font-medium">
                                    Lieu d'installation
                                </span>
                            </label>

                            <select
                                id="location_id"
                                name="location_id"
                                class="select select-bordered w-full"
                                required>
                                <option value="" disabled selected>
                                    Choisir un lieu
                                </option>

                                <!-- Locations will be loaded from MySQL later -->
                                <?php
                                foreach ($locations as $location) {
                                    echo '<option value="' . $location['id'] . '">' . htmlspecialchars($location['name']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                    </div>


                    <div class="divider"></div>


                    <!-- Actions -->
                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                        <a
                            href="/devices/index.php"
                            class="btn btn-ghost">
                            Annuler
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="18" height="18"
                                viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>

                            Enregistrer l'équipement
                        </button>

                    </div>

                </form>

            </div>
        </div>


        <!-- Information note -->
        <div class="alert bg-base-100 border border-base-300 mt-6">
            <svg xmlns="http://www.w3.org/2000/svg"
                width="22" height="22"
                viewBox="0 0 24 24"
                fill="none" stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 16v-4" />
                <path d="M12 8h.01" />
            </svg>

            <div>
                <h3 class="font-semibold">À savoir</h3>
                <p class="text-sm text-base-content/60">
                    Chaque équipement doit posséder un numéro de série unique
                    et être associé à un lieu existant.
                </p>
            </div>
        </div>

    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>