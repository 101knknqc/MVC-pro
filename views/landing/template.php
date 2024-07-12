<!DOCTYPE html>
<html lang="<?= $shownLanguage["code"] ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description"
        content="<?= $translate["Enjoy a reliable, free URL shortener with no ads or account required!"] ?>">
    <meta name="tags"
        content="<?= SITE_NAME ?>, la, <?= $translate["URL Shortener, Link Shortener, Short URLs, Shortened Links, URL Redirection, Web Redirects, Custom URLs, Link Management, URL Tracking, Analytics"] ?>">
    <meta name="theme-color" content="#4285f4" />
    <title><?= SITE_NAME ?> - <?= $translate["URL Shortener"] ?></title>
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= SITE_URL ?>">
    <meta property="og:locale" content="fr_FR">
    <meta name="twitter:card" content="<?= SITE_URL ?><?= SITE_PATH ?>assets/img/brand/favicon.png">
    <meta name="twitter:site" content="@azrurl">
    <meta name="twitter:title" content="<?= SITE_NAME ?> - <?= $translate["URL Shortener"] ?>">
    <meta name="twitter:description"
        content="<?= $translate["Enjoy a reliable, free URL shortener with no ads or account required!"] ?>">
    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
    var Tawk_API = Tawk_API || {},
        Tawk_LoadStart = new Date();
    (function() {
        var s1 = document.createElement("script"),
            s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/663b31fb9a809f19fb2e934d/1htbjmfop';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();
    </script>
    <!--End of Tawk.to Script-->
    <style>
    @keyframes hidePreloader {
        0% {
            width: 100%;
            height: 100%;
        }

        100% {
            width: 0;
            height: 0;
        }
    }

    body>div.preloader {
        position: fixed;
        background: white;
        width: 100%;
        height: 100%;
        z-index: 1071;
        opacity: 0;
        transition: opacity .5s ease;
        overflow: hidden;
        pointer-events: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    body:not(.loaded)>div.preloader {
        opacity: 1;
    }

    body:not(.loaded) {

        overflow: hidden;
    }

    body.loaded>div.preloader {
        animation: hidePreloader .5s linear .5s forwards;
    }
    </style>
    <script>
    window.addEventListener("load", function() {
        setTimeout(function() {
            document.querySelector('body').classList.add('loaded');
        }, 300);
    });
    </script>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/libs/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/quick-website.css" id="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" id="stylesheet">
    <link rel="shortcut icon" href="<?= SITE_URL ?>/assets/img/brand/favicon.png" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= SITE_URL ?>/assets/img/brand/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= SITE_URL ?>/assets/img/brand/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= SITE_URL ?>/assets/img/brand/favicon-16x16.png">
    <link rel="manifest" href="<?= SITE_URL ?>/site.webmanifest">
    <link rel="mask-icon" href="<?= SITE_URL ?>/assets/img/brand/safari-pinned-tab.svg" color="#5bbad5">
    <link rel="preload" href="<?= SITE_URL ?>/assets/fonts/your-font.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="canonical" href="URL_canonique_de_la_page">
    <link rel="alternate" hreflang="en" href="URL_en_anglais_de_la_page">
    <link rel="alternate" hreflang="fr" href="URL_en_français_de_la_page">
    <link rel="alternate" type="application/rss+xml" title="Flux RSS" href="URL_du_flux_RSS">
    <link rel="next" href="URL_de_la_page_suivante">
    <link rel="prev" href="URL_de_la_page_précédente">
    <link rel="preload" href="<?= SITE_URL ?>/assets/images/large-image.jpg" as="image">
    <link rel="dns-prefetch" href="//example.com">
    <link rel="preconnect" href="https://example.com">
    <link rel="prefetch" href="<?= SITE_URL ?>/assets/preloaded-data.json">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com/" crossorigin>
    <link rel="preconnect" href="https://unpkg.com/" crossorigin>
</head>


<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="spinner-border text-primary" role="status">
            <span class="sr-only"><?= $translate["Loading..."] ?></span>
        </div>
    </div>
    <div class="modal fade show" tabindex="-1" role="dialog" id="modal-cookies" data-backdrop="false"
        aria-labelledby="modal-cookies" aria-hidden="false">
        <div class="modal-dialog modal-dialog-aside left-4 right-4 bottom-4">
            <div class="modal-content bg-dark-dark">
                <div class="modal-body">
                    <p class="text-sm text-white mb-3">
                        <?= $translate["We use cookies to improve your user experience"] ?>
                    </p>
                    <a href="panel/terms" class="btn btn-sm btn-white"
                        target="_blank"><?= $translate["Learn more"] ?></a>
                    <button type="button" class="btn btn-sm btn-primary mr-2"
                        data-dismiss="modal"><?= $translate["OK, I accept them"] ?></button>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container">
            <a class="navbar-brand text-warning font-weight-700 " href="/<?= LANGUAGE ?>/"><i class="fa fa-link"></i>
                <?= SITE_NAME ?></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse"
                aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav mt-4 mt-lg-0 mr-auto">
                    <li class="nav-item ">
                        <a class="nav-link" href="/<?= LANGUAGE ?>/offer"><i class="fa fa-dollar-sign"></i>
                            <?= $translate["Our offers"] ?></a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="/<?= LANGUAGE ?>/apidoc"><i class="fa fa-code"></i>
                            <?= $translate["Developer API"] ?></a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="/<?= LANGUAGE ?>/partner"><i class="fa fa-certificate"
                                aria-hidden="true"></i> <?= $translate["Partner"] ?></a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="/blog"><i class="fa fa-blog"></i> <?= $translate["Blog"] ?></a>
                    </li>
                </ul>
                <ul class="navbar-nav mt-4 mt-lg-0 ml-auto">
                    <li class="nav-item ">
                        <div class="dropdown">
                            <button
                                class="btn btn-sm btn-secondary dropdown-toggle font-weight-700 d-none d-md-block d-lg-block"
                                type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-expanded="false">
                                <img
                                    src="<?= SITE_URL ?>/assets/img/languages/<?= strtolower($shownLanguage["flag"]) ?>.png" />
                                <?= $shownLanguage["name"] ?>
                            </button>
                            <div class="dropdown-menu" style="min-width:0;">
                                <div class="p-0">
                                    <?php
                                    include (__DIR__ . "/../../languages/languages.php");
                                    foreach ($availableLanguages as $lang) {
                                        ?>
                                    <a class="dropdown-item font-weight-700"
                                        href="/<?= $lang["code"] . "/" . URI_PATH ?>">
                                        <img src="<?= SITE_URL ?>/assets/img/languages/<?= $lang["flag"] ?>.png"
                                            class="pe-2" alt="<?= $lang["name"] ?>" /> <?= $lang['name']; ?>
                                    </a>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
                <a class="navbar-btn btn btn-sm btn-primary d-lg-inline-block ml-3" href="portal">
                    <i class="fa fa-sign-in-alt"></i> <?= $translate["Portal"] ?>
                </a>
            </div>
        </div>
    </nav>
    <?= $content; ?>
    <footer class="position-relative" id="footer-main">
        <div class="footer pt-lg-7 footer-dark bg-dark">
            <div class="shape-container shape-line shape-position-top shape-orientation-inverse">
                <svg width="2560px" height="100px" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink" preserveAspectRatio="none" x="0px" y="0px"
                    viewBox="0 0 2560 100" style="enable-background:new 0 0 2560 100;" xml:space="preserve"
                    class=" fill-section-secondary">
                    <polygon points="2560 0 2560 100 0 100"></polygon>
                </svg>
            </div>
            <div class="container pt-4">
                <div class="row">
                    <div class="col-lg-4 mb-5 mb-lg-0">
                        <p class="mt-4 text-sm opacity-8 pr-lg-4">
                            <?= $translate["Check out our fantastic free, ad-free URL shortener! Our platform offers you a simple and practical solution to reduce the length of links while preserving their functionality and integrity."] ?>
                        </p>
                    </div>
                    <div class="col-lg-2 col-6 col-sm-4 ml-lg-auto mb-5 mb-lg-0">
                        <h6 class="heading mb-3"><?= $translate["About"] ?></h6>
                        <ul class="list-unstyled">
                            <li><a href="#features"><?= $translate["Our service"] ?></a></li>
                            <li><a href="#pricing"><?= $translate["Pricing"] ?></a></li>
                            <li><a href=" <?= DISCORD ?><?= SITE_NAME ?>"><?= $translate["Contact us"] ?></a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-12 col-sm-4 mb-lg-0">
                    </div>
                </div>
                <div class="d-flex py-2">
                    <div class="w-100 align-self-center">
                        <img src="<?= SITE_URL ?>/assets/img/payments/PayPal.png" height="40px" alt="PayPal Payments" />
                        <img src="<?= SITE_URL ?>/assets/img/payments/visa.png" height="40px" alt="VISA Payments" />
                        <img src="<?= SITE_URL ?>/assets/img/payments/mastercard.png" height="40px"
                            alt="Mastercard Payments" />
                        <img src="<?= SITE_URL ?>/assets/img/payments/bitcoin.png" height="40px"
                            alt="Bitcoin Payments" />
                        <img src="<?= SITE_URL ?>/assets/img/payments/stripe.png" height="40px" alt="Stripe Payments" />
                        <img src="<?= SITE_URL ?>/assets/img/payments/GooglePay.png" height="40px"
                            alt="GooglePay Payments" />
                    </div>
                    <div class="d-flex flex-md-grow-1">
                        <div class="dropdown dropup">
                            <button class="btn btn-sm btn-dark dropdown-toggle font-weight-700" type="button"
                                id="dropdownMenuButton2" data-toggle="dropdown" aria-expanded="false">
                                <img
                                    src="<?= SITE_URL ?>/assets/img/languages/<?= strtolower($shownLanguage["flag"]) ?>.png" />
                                <?= $shownLanguage["name"] ?>
                            </button>
                            <div class="dropdown-menu bg-dark" style="min-width:0;">
                                <div class="p-2">
                                    <?php
                                    include (__DIR__ . "/../../languages/languages.php");
                                    foreach ($availableLanguages as $lang) {
                                        ?>
                                    <a class="dropdown-item font-weight-700" href="/<?= $lang["code"] ?>">
                                        <img src="<?= SITE_URL ?>/assets/img/languages/<?= $lang["flag"] ?>.png"
                                            class="pe-2" alt="<?= $lang["name"] ?>" /> <?= $lang['name']; ?>
                                    </a>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="divider divider-fade divider-dark my-4">
                <div class="row align-items-center justify-content-md-between pb-4">
                    <div class="col-md-6">
                        <div class="copyright text-sm font-weight-bold text-center text-md-left">
                            Copryright &copy; 2024 <?= SITE_NAME ?>. <?= $translate["All rights reserved"]; ?>. (<a
                                href="https://La.gp/">La.gp 💓</a>)
                        </div>
                    </div>
                    <div class="col-md-6">
                        <ul class="nav justify-content-center justify-content-md-end mt-3 mt-md-0">
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <?= $translate["Terms of service"] ?>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <?= $translate["Privacy policy"] ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Core JS  -->
    <script src="<?= SITE_URL ?>/assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="<?= SITE_URL ?>/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= SITE_URL ?>/assets/libs/svg-injector/dist/svg-injector.min.js"></script>
    <script src="<?= SITE_URL ?>/assets/libs/feather-icons/dist/feather.min.js"></script>
    <script src="<?= SITE_URL ?>/assets/js/quick-website.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    feather.replace({
        'width': '1em',
        'height': '1em'
    })
    </script>
    <script>
    AOS.init();
    </script>
    <script>
    function submitForm(form, onSuccess = undefined, onError = undefined) {
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                onSuccess(this);
            } else if (this.readyState == 4 && this.status != 200) {
                if (onError !== undefined) onError(this);
            }
        };
        xhr.open(form.method, form.action + (form.method == "get" ? "?" + $("form").serialize() : ""), true);
        xhr.send(new FormData(form));

    }
    document.querySelector("#password_protect").onclick = function() {
        if (document.querySelector("#password_protect").checked == true) {
            document.querySelector("#password_input").classList.remove("d-none");
        } else {
            document.querySelector("#password_input").classList.add("d-none");
        }
    }
    document.querySelector("#btn_create_shortlink").onclick = function() {
        var btn = this;
        btn.disabled = true;
        var tmp = this.innerHTML;
        btn.innerHTML = '<i class="fa fa-cog fa-spin"></i> ...';
        var shortlinkA = document.querySelector("#a_generated_shortlink");
        var responseDiv = document.querySelector("#div_shortcut_response");
        responseDiv.classList.add("d-none");
        submitForm(document.querySelector("form"),
            function(xhr) {
                btn.disabled = false;
                btn.innerHTML = tmp;
                console.log(tmp);
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.status == true) {
                        shortlinkA.innerHTML = response.data.shortlink;
                        shortlinkA.href = response.data.shortlink;
                        responseDiv.classList.remove("d-none");
                    } else {
                        alert(response.type + ": " + response.message);
                    }
                } catch (e) {
                    alert(
                        "Le serveur à retourner une réponse inattendu: NON-JSON.\nSi le problème persiste, contacter un administrateur.");
                }
            },
            function(xhr) {
                btn.disabled = false;
                btn.innerHTML = tmp;
                responseDiv.classList.add("d-none");
                alert("Une erreur est survenu.\nSi le problème persiste, contacter un administrateur.");
            }
        );
    };
    </script>

</body>

</html>