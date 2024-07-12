<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Dashboard - <?= SITE_NAME ?></title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="<?= SITE_URL ?><?= SITE_PATH?>/assets/img/brand/favicon.png" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/simple-datatables/style.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="<?= SITE_URL ?><?= SITE_PATH?>/assets/css/style.css" rel="stylesheet">
</head>

<body>
    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
            <a href="<?= SITE_URL ?>" class="logo d-flex align-items-center">
                <img src="<?= SITE_URL ?><?= SITE_PATH?>/assets/img/<?= SITE_URL ?><?= SITE_PATH ?>assets/img/brand/favicon.png" alt="">
                <span class="d-none d-lg-block"><?= SITE_NAME ?></span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div><!-- End Logo -->
        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">

                
                <li class="nav-item dropdown pe-3">

                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="" data-bs-toggle="dropdown">
                        <img src="<?= SITE_URL ?><?= SITE_PATH?>/assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
                        <span class="d-none d-md-block dropdown-toggle ps-2">Thibaut Hozanne</span>
                    </a><!-- End Profile Iamge Icon -->

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                        <li class="dropdown-header">
                            <h6>Thibaut Hozanne</h6>
                            <span>Web Designer</span>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="profil.php">
                                <i class="bi bi-person"></i>
                                <span>Mon profil</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="profil.php">
                                <i class="bi bi-gear"></i>
                                <span>Paramètre</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
                                <i class="bi bi-question-circle"></i>
                                <span>F.A.Q</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Déconnexion</span>
                            </a>
                        </li>

                    </ul><!-- End Profile Dropdown Items -->
                </li><!-- End Profile Nav -->

            </ul>
        </nav><!-- End Icons Navigation -->

    </header><!-- End Header -->

    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">

        <ul class="sidebar-nav" id="sidebar-nav">

            <li class="nav-item">
                <a class="nav-link " href="<?= SITE_URL ?>">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li><!-- End Dashboard Nav -->

            <li class="nav-heading">Pages</li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="profil.php">
                    <i class="bi bi-person"></i>
                    <span>Profile</span>
                </a>
            </li><!-- End Profile Page Nav -->
        </ul>

    </aside><!-- End Sidebar-->

    <main id="main" class="main">
        <?= $content ?>
    </main>

    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">
        <div class="copyright">
            &copy; Copyright <strong><span><?= SITE_NAME ?></span></strong>. All Rights Reserved
        </div>
        <div class="credits">
            Crée par <a href="https://bootstrapmade.com/">Thibaut Hozanne</a>
        </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/apexcharts/apexcharts.min.js">
    < /> <
    script src = "<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js" >
    </script>
    <script src="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/chart.js/chart.umd.js"></script>
    <script src="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/echarts/echarts.min.js"></script>
    <script src="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/quill/quill.js"></script>
    <script src="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/simple-datatables/simple-datatables.js"></script>
    <script src="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="<?= SITE_URL ?><?= SITE_PATH?>/assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="<?= SITE_URL ?><?= SITE_PATH?>/assets/js/main.js"></script>

</body>

</html>