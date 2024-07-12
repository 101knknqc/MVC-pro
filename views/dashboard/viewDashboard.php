<?php
include ("db.php");
?>
<!-- Titre de la page -->
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Accueil</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<!-- Section du tableau de bord -->
<section class="section dashboard">
    <div class="row">

        <!-- Colonnes de gauche -->
        <div class="col-lg-8">
            <div class="row">

                <!-- Carte des ventes -->
                <div class="col-xxl-4 col-md-6">
                    <div class="card info-card sales-card">
                        <div class="card-body">
                            <h5 class="card-title">Lien Généré <span>Aujourd'hui</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-link"></i>
                                </div>
                                <div class="ps-3">
                                    <h6><?php echo htmlspecialchars($Link_today); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Sales Card -->

                <!-- Carte des revenus -->
                <div class="col-xxl-4 col-md-6">
                    <div class="card info-card revenue-card">
                        <div class="card-body">
                            <h5 class="card-title">Lien ouverte <span>Ce mois</span></h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-eye"></i>
                                </div>
                                <div class="ps-3">
                                    <h6><?php echo htmlspecialchars($view_link); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Revenue Card -->

                <!-- Carte des clients -->
                <div class="col-xxl-4 col-xl-12">
                    <div class="card info-card customers-card">
                        <div class="card-body">
                            <h5 class="card-title">Partenaire</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div class="ps-3">
                                    <h6><?php echo htmlspecialchars($Partner_count); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Customers Card -->

                <!-- Ventes récentes -->
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <h5 class="card-title">Liens Récents <span>| Aujourd'hui</span></h5>
                            <table class="table table-borderless datatable">
                                <thead>
                                    <tr>
                                        <th scope="col">id</th>
                                        <th scope="col">Domaine</th>
                                        <th scope="col">Code</th>
                                        <th scope="col">Password</th>
                                        <th scope="col">Vue</th>
                                        <th scope="col">URL de base</th>
                                        <th scope="col">Créé</th>
                                        <th scope="col">Redirection</th>
                                        <th scope="col">Setting</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    include 'db.php';

                                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
                                        $id = $_POST['id'];
                                        try {
                                            $stmt = $pdo->prepare("UPDATE shortlinks SET redirect = 1 WHERE id = :id");
                                            $stmt->bindParam(':id', $id);
                                            $stmt->execute();
                                            echo "1";
                                        } catch (PDOException $e) {
                                            http_response_code(500);
                                        }
                                    }

                                    try {
                                        $stmt = $pdo->query("SELECT * FROM shortlinks ORDER BY id LIMIT 10");
                                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            echo "<tr>";
                                            echo "<th scope='row'><a href=''>" . htmlspecialchars($row['id']) . "</a></th>";
                                            echo "<td>" . htmlspecialchars($row['domain']) . "</td>";
                                            echo "<td><a href='" . htmlspecialchars($row['short_code']) . "' class='text-primary'>" . htmlspecialchars($row['short_code']) . "</a></td>";
                                            echo "<td>" . htmlspecialchars($row['password']) . "</td>";
                                            echo "<td><span>" . htmlspecialchars($row['hits']) . "</span></td>";
                                            echo "<td><a href='" . htmlspecialchars($row['long_url']) . "' class='text-primary'>URL de base</a></td>";
                                            echo "<td><span>" . htmlspecialchars($row['created_at']) . "</span></td>";
                                            echo "<td><a href='' class='badge bg-" . ($row['redirect'] == 1 ? "danger" : "success") . "' onclick='updateLinkStatus(" . htmlspecialchars($row['id']) . ", " . ($row['redirect'] == 1 ? 0 : 1) . ")'>" . ($row['redirect'] == 1 ? "Refusé" : "Accepté") . "</a></td>";
                                            echo "<td><a href='". $delete_link . "?id=" . htmlspecialchars($row['id']) . "' class='badge bg-danger'>Supprimer</a></td>";
                                            echo "</tr>";
                                        }
                                    } catch (PDOException $e) {
                                        echo "Erreur de récupération des données : " . $e->getMessage();
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!-- End Recent Sales -->

                <script>
                function updateLinkStatus(id, status) {
                    if (confirm("Êtes-vous sûr de vouloir changer le statut de ce lien?")) {
                        var xhr = new XMLHttpRequest();
                        xhr.onreadystatechange = function() {
                            if (xhr.readyState === XMLHttpRequest.DONE) {
                                if (xhr.status === 200) {
                                    location.reload();
                                } else {
                                    alert("Erreur lors de la mise à jour du statut du lien.");
                                }
                            }
                        };
                        xhr.open("POST", "", true);
                        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                        xhr.send("id=" + id + "&status=" + status);
                    }
                }
                </script>

            </div>
        </div><!-- End Left side columns -->

        <!-- Right side columns -->
        <div class="col-lg-4">
            <?php
            function displayPartners($pdo)
            {
                try {
                    $stmt = $pdo->query("SELECT * FROM partners ORDER BY added_date DESC");
                    $foundPartners = false;
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $foundPartners = true;
                        echo "<div class='post-item clearfix'>";
                        echo "<img src='" . htmlspecialchars($row['logo']) . "' alt=''>";
                        echo "<h4><a href='" . htmlspecialchars($row['website']) . "'>" . htmlspecialchars($row['name']) . "</a></h4>";
                        echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                        echo "<button class='btn btn-primary edit-btn' data-name='" . htmlspecialchars($row['name']) . "' data-description='" . htmlspecialchars($row['description']) . "' data-logo='" . htmlspecialchars($row['logo']) . "' data-website='" . htmlspecialchars($row['website']) . "'>Modifier</button>";
                        echo "</div>";
                    }
                    if (!$foundPartners) {
                        echo "<p>Aucun partenaire trouvé.</p>";
                        echo "<button id='addPartnerBtn' class='btn btn-primary'>Ajouter un partenaire</button>";
                    }
                } catch (PDOException $e) {
                    echo "Erreur de récupération des partenaires : " . $e->getMessage();
                }
            }

            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name'], $_POST['description'], $_POST['logo'], $_POST['website'])) {
                $name = $_POST['name'];
                $description = $_POST['description'];
                $logo = $_POST['logo'];
                $website = $_POST['website'];

                try {
                    $stmt = $pdo->prepare("UPDATE partners SET description = :description, logo = :logo, website = :website WHERE name = :name");
                    $stmt->bindParam(':name', $name);
                    $stmt->bindParam(':description', $description);
                    $stmt->bindParam(':logo', $logo);
                    $stmt->bindParam(':website', $website);
                    $stmt->execute();
                } catch (PDOException $e) {
                    echo "Erreur lors de la modification du partenaire : " . $e->getMessage();
                }
            }
            ?>

            <!-- Affichage des partenaires -->
            <div class="card">
                <div class="card-body pb-0">
                    <h5 class="card-title">Partenaires</h5>
                    <div class="news">
                        <?php displayPartners($pdo); ?>
                    </div><!-- End news -->
                </div>
            </div><!-- End card -->

            <!-- Modal d'ajout/modification de partenaire -->
            <div id="partnerModal" class="modal">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <h4 id="modalTitle">Ajouter un partenaire</h4>
                    <form id="partnerForm" method="POST">
                        <div class="form-group">
                            <label for="name">Nom:</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description:</label>
                            <textarea class="form-control" id="description" name="description" rows="3"
                                required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="logo">Logo URL:</label>
                            <input type="text" class="form-control" id="logo" name="logo" required>
                        </div>
                        <div class="form-group">
                            <label for="website">Site Web:</label>
                            <input type="text" class="form-control" id="website" name="website" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </form>
                </div>
            </div>

            <script>
            var modal = document.getElementById("partnerModal");
            var span = document.getElementsByClassName("close")[0];
            var modalTitle = document.getElementById("modalTitle");
            var partnerForm = document.getElementById("partnerForm");
            var nameInput = document.getElementById("name");
            var descriptionInput = document.getElementById("description");
            var logoInput = document.getElementById("logo");
            var websiteInput = document.getElementById("website");

            document.querySelectorAll('.edit-btn').forEach(item => {
                item.addEventListener('click', event => {
                    nameInput.value = item.getAttribute('data-name');
                    descriptionInput.value = item.getAttribute('data-description');
                    logoInput.value = item.getAttribute('data-logo');
                    websiteInput.value = item.getAttribute('data-website');
                    modalTitle.textContent = "Modifier le partenaire";
                    partnerForm.setAttribute('action', '');
                    modal.style.display = "block";
                })
            });

            span.onclick = function() {
                modal.style.display = "none";
            }

            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            }
            </script>

        </div><!-- End Right side columns -->

    </div>
</section>