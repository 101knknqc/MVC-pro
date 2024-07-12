<section class="slice py-7">
    <div class="container">
        <div class="row row-grid align-items-center">
            <div class="col-12 col-md-5 col-lg-6 order-md-2 text-center">
                <figure class="w-100">
                    <img src="<?= SITE_URL ?>/assets/img/brand/favicon.png" class="img-fluid mw-md-120">
                </figure>
            </div>
            <div class="col-12 col-md-7 col-lg-6 order-md-1 pr-md-5">
                <h1 class="display-4 text-center text-md-left mb-3">
                    <?= $translate["URL Shortener"] ?> <strong
                        class="text-primary"><?= $translate["Ad free"] ?></strong>
                </h1>
                <p class="lead text-center text-md-left text-muted">
                    <?= $translate["Enjoy a reliable, free URL shortener with no ads or account required!"] ?>
                </p>

                <p class="lead text-center text-md-left text-muted">
                    <?= $translate["Enter your too long link in the following field."] ?>
                </p>
                <form method="get" action="api/free" onsubmit="return false;">
                    <input type="hidden" name="output" value="json">
                    <div class="input-group">
                        <input type="text" name="url" class="form-control" placeholder="Saissez une URL à raccourcir"
                            autocomplete="off" />
                        <button type="button" id="btn_create_shortlink" class="btn btn-primary btn-icon"
                            style="border-radius:0;">
                            <span class="btn-inner--text"><?= $translate["Shortcut"] ?></span>
                            <span class="btn-inner--icon"><i data-feather="chevron-right"></i></span>
                        </button>
                    </div>
                    <div class="my-3">
                        <div class="h6 text-muted d-none" id="div_shortcut_response"><i
                                class="fa fa-check-circle text-success"></i> <?= $translate["Your shortlink is:"] ?> <a
                                href="" target="_blank" id="a_generated_shortlink"></a> <a href="javascript:void(0);"
                                onclick="navigator.clipboard.writeText(document.querySelector('#a_generated_shortlink').href);"><i
                                    class="fa fa-copy"></i> Copy</a></div>
                        <div class="h6 text-muted"><i class="fa fa-cogs"></i> <?= $translate["Additional options"] ?>
                        </div>
                        <div class="control-group">
                            <div class="d-flex justify-content-between">
                                <label class="control control-checkbox w-100 align-self-center">
                                    <?= $translate["Protect the link by an password"] ?>
                                    <input type="checkbox" id="password_protect" />
                                    <div class="control_indicator"></div>
                                </label>
                                <div id="password_input" class="input-group flex-grow-1 d-none">
                                    <input type="password" id="password" name="password" class="form-control w-auto"
                                        placeholder="************">
                                </div>
                            </div>
                            <label class="control control-checkbox">
                                <?= $translate["Generate QR Code"] ?>
                                <input type="checkbox" />
                                <div class="control_indicator"></div>
                            </label>
                        </div>
                    </div>
                </form>
                <div class="text-center text-md-left mt-5">
                    <a href="#features" class="btn btn-neutral btn-icon d-none d-lg-inline-block"><i
                            class="fa fa-plus-circle"></i> <?= $translate["More options"] ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="slice slice-lg bg-section-dark pt-5 pt-lg-8">
    <div class="shape-container shape-line shape-position-top shape-orientation-inverse">
        <svg width="2560px" height="100px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
            preserveAspectRatio="none" x="0px" y="0px" viewBox="0 0 2560 100"
            style="enable-background:new 0 0 2560 100;" xml:space="preserve" class="">
            <polygon points="2560 0 2560 100 0 100"></polygon>
        </svg>
    </div>
    <div class="container position-relative zindex-100">
        <div class="col">
            <div class="row justify-content-center">
                <div class="col-md-10 text-center">
                    <div class="mt-4 mb-6">
                        <h2 class="h1 text-white" data-aos="slide-up" data-aos-duration="500" data-aos-easing="linear">
                            <?= $translate["Ready to level up ?"] ?>
                        </h2>
                        <h4 class="text-white mt-3" data-aos="slide-up" data-aos-duration="650"
                            data-aos-easing="linear"><?= $translate["Extend our services to your business"] ?></h4>
                        <a href="#features" class="btn btn-primary btn-icon mt-4" data-aos="slide-up"
                            data-aos-duration="800" data-aos-easing="linear"><i class="fa fa-eye"></i>
                            <?= $translate["View more"] ?></a>
                        <a href="apidoc" class="btn btn-success btn-icon mt-4" data-aos="slide-up"
                            data-aos-duration="800" data-aos-easing="linear"><i class="fa fa-code"></i>
                            <?= $translate["Developer API"] ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="slice pt-0">
    <div class="container position-relative zindex-100">
        <div class="row">
            <div class="col-xl-4 col-sm-6 mt-n7">
                <div class="card" data-aos="flip-down" data-aos-duration="300" data-aos-easing="linear">
                    <div class="d-flex p-5">
                        <div>
                            <span class="text-warning"><i class="fa fa-link fa-3x"></i></span>
                        </div>
                        <div class="pl-4">
                            <span class="h2"><?= intval($stats["shortened_urls"]) ?></span>
                            <h5 class="lh-130"><?= $translate["Shortened links"] ?></h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-sm-6 mt-sm-n7">
                <div class="card" data-aos="flip-down" data-aos-duration="500" data-aos-easing="linear">
                    <div class="d-flex p-5">
                        <div>
                            <span class="text-primary"><i class="fa fa-globe fa-3x"></i></span>
                        </div>
                        <div class="pl-4">
                            <span class="h2"><?= intval($stats["clicks_served"]) ?></span>
                            <h5 class="lh-130"><?= $translate["Clicks served"] ?></h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-12 col-sm-6 mt-xl-n7">
                <div class="card" data-aos="flip-down" data-aos-duration="000" data-aos-easing="linear">
                    <div class="d-flex p-5">
                        <div>
                            <span class="text-success"><i class="fa fa-clock fa-3x"></i></span>
                        </div>
                        <div class="pl-4">
                            <span class="h2">99.99%</spa>
                                <h5 class="lh-130"><?= $translate["Uptime"] ?></h5>
                        </div>
                    </div>
                </div>
            </div>
</section>
<section class="slice slice-lg pt-lg-6 pb-0 pb-lg-6 bg-section-secondary">
    <div class="container" id="partener">
        <div class="row mb-5 justify-content-center text-center" data-aos="slide-up" data-aos-duration="700"
            data-aos-anchor-placement="bottom-bottom">
            <div class="col-lg-6">
                <span class="badge badge-soft-success badge-pill badge-lg">
                    <i class="fa fa-handshake"></i> <?= $translate["They trust us"] ?>
                </span>
                <h2 class=" mt-4"><?= $translate["Our partners"] ?></h2>
                <div class="mt-2">
                    <p class="lead lh-180"><?= $translate["It is together that we can change the world."]; ?></p>
                </div>
            </div>
        </div>
        <!-- Card -->
        <div class="row justify-content-center mt-5">
            <div class="col-md-4">
                <a class="card" target="_blank" href="https://www.wedohosting.fr/" data-aos="slide-up"
                    data-aos-duration="700" data-aos-anchor-placement="bottom-bottom">
                    <div class="card-body pb-5">
                        <div class="pt-4 pb-5">
                            <img src="<?= SITE_URL ?>/assets/img/partners/wedohosting.png" class="img-fluid img-center"
                                style="height: 150px;" alt="Illustration" />
                        </div>
                        <h5 class="h4 lh-130 mb-3">WeDoHosting SAS</h5>
                        <p class="text-muted mb-0">
                            <?= $translate["Provides high performance hosting solutions for individuals and businesses at affordable rates."] ?>
                        </p>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a class="card" target="_blank" href="https://sannamanager.fr/" data-aos="slide-up"
                    data-aos-duration="700" data-aos-anchor-placement="bottom-bottom">
                    <div class="card-body pb-5">
                        <div class="pt-4 pb-5">
                            <img src="<?= SITE_URL ?>/assets/img/partners/sannamanger.png" class="img-fluid img-center"
                                style="height: 150px;" alt="Illustration" />
                        </div>
                        <h5 class="h4 lh-130 mb-3">SannaManager</h5>
                        <p class="text-muted mb-0">
                            <?= $translate["Improves the Discord bot by adding new features and optimizing existing ones to provide a better experience for server users."] ?>
                        </p>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a class="card" target="_blank" href=" https://discord.gg/RGdeBagvem" data-aos="slide-up"
                    data-aos-duration="700" data-aos-anchor-placement="bottom-bottom">
                    <div class="card-body pb-5">
                        <div class="pt-4 pb-5">
                            <img src="<?= SITE_URL ?>/assets/img/partners/terralia.png" class="img-fluid img-center"
                                style="height: 150px;" alt="Illustration" />
                        </div>
                        <h5 class="h4 lh-130 mb-3">Terralia</h5>
                        <p class="text-muted mb-0">
                            <?= $translate["A Minecraft server where adventure meets technology. Immerse yourself in an epic world where every corner holds challenges to overcome, mysteries to discover and technological creations to explore."] ?>
                        </p>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href=" <?= DISCORD ?>" class="card" data-aos="slide-up" data-aos-duration="700"
                    data-aos-anchor-placement="bottom-bottom">
                    <div class="card-body pb-5">
                        <div class="pt-4 pb-5">
                            <img src="<?= SITE_URL ?>/assets/img/svg/illustrations/illustration-7.svg"
                                class="img-fluid img-center" style="height: 150px;" alt="Illustration" />
                        </div>
                        <h5 class="h4 lh-130 mb-3"><?= $translate["Become partner"] ?></h5>
                        <p class="text-muted mb-0">
                            <?= $translate["Let's create a collaborative initiative together that aims to make a positive difference in the world."] ?>
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
<section id="features" class="slice slice-lg">
    <div class="container">
        <div class="row">
            <div class="col-lg-6" data-aos="fade-up" data-aos-duration="700">
                <span class="badge badge-primary badge-pill"><?= $translate["Our main features"] ?></span>
                <h5 class="lh-180 mt-4 mb-6">
                    <?= $translate["A URL shortener is a tool that reduces the length of a URL (Uniform Resource Locator) by generating a shorter link. Our service stands out from others, in particular with these various features:"] ?>
                </h5>
            </div>
        </div>
        <!-- Features -->
        <div class="row mx-lg-n4">
            <!-- Features - Col 1 -->
            <div class="col-lg-4 col-md-6 px-lg-4">
                <div class="card shadow-none">
                    <div class="p-3 d-flex">
                        <div>
                            <div class="icon icon-shape rounded-circle bg-warning text-white mr-4">
                                <i data-feather="check"></i>
                            </div>
                        </div>
                        <div>
                            <span class="h6"><?= $translate["100% Responsive"] ?></span>
                            <p class="text-sm text-muted mb-0">
                                <?= $translate["Access your management portal from any device."] ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 px-lg-4">
                <div class="card shadow-none">
                    <div class="p-3 d-flex">
                        <div>
                            <div class="icon icon-shape rounded-circle bg-primary text-white mr-4">
                                <i data-feather="check"></i>
                            </div>
                        </div>
                        <div>
                            <span class="h6"><?= $translate["API & Webhook"] ?></span>
                            <p class="text-sm text-muted mb-0">
                                <?= $translate["Get help integrating our API with our support."] ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 px-lg-4">
                <div class="card shadow-none">
                    <div class="p-3 d-flex">
                        <div>
                            <div class="icon icon-shape rounded-circle bg-danger text-white mr-4">
                                <i data-feather="check"></i>
                            </div>
                        </div>
                        <div>
                            <span class="h6"><?= $translate["QR Codes"] ?></span>
                            <p class="text-sm text-muted mb-0">
                                <?= $translate["Generate QR codes with colors and your logo."] ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 px-lg-4">
                <div class="card shadow-none">
                    <div class="p-3 d-flex">
                        <div>
                            <div class="icon icon-shape rounded-circle bg-success text-white mr-4">
                                <i data-feather="check"></i>
                            </div>
                        </div>
                        <div>
                            <span class="h6"><?= $translate["Tracing and Analysis"] ?></span>
                            <p class="text-sm text-muted mb-0">
                                <?= $translate["Access to relevant metrics such as the number of clicks, geographic information, etc..."] ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 px-lg-4">
                <div class="card shadow-none">
                    <div class="p-3 d-flex">
                        <div>
                            <div class="icon icon-shape rounded-circle bg-info text-white mr-4">
                                <i data-feather="check"></i>
                            </div>
                        </div>
                        <div>
                            <span class="h6"><?= $translate["Campaign"] ?></span>
                            <p class="text-sm text-muted mb-0">
                                <?= $translate["Built-in sharing features for easy distribution across different platforms."] ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 px-lg-4">
                <div class="card shadow-none">
                    <div class="p-3 d-flex">
                        <div>
                            <div class="icon icon-shape rounded-circle bg-warning text-white mr-4">
                                <i data-feather="check"></i>
                            </div>
                        </div>
                        <div>
                            <span class="h6"><?= $translate["Bulk Shortening"] ?></span>
                            <p class="text-sm text-muted mb-0">
                                <?= $translate["Shorten the link of multiple URLs simultaneously, saving you time and effort"] ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a href="#pricing" class="btn btn-primary btn-icon mt-4"><?= $translate["View our pricing"] ?></a>
    </div>
</section>
<section id="pricing" class="slice slice-lg bg-section-secondary">
    <div class="container text-center">
        <div class="row justify-content-center mb-6">
            <div class="col-lg-8">
                <h2 class="h1 strong-600">
                    <?= $translate["All our services at your fingertips"] ?>
                </h2>
                <p class="text-muted">
                    <?= $translate["Instantly unlock all of our features by subscribing to one of our offers."] ?>
                </p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md">
                <div class="card card-pricing text-center px-3 hover-scale-110" data-aos="fade-up"
                    data-aos-easing="linear" data-aos-duration="1000">
                    <div class="card-header py-5 border-0 delimiter-bottom">
                        <span class="h3 text-muted"><?= $translate["Standard Offer"] ?></span>
                        <div class="text-center mb-0"><span class="h1"><span
                                    class="price font-weight-bolder">0</span>€</span><span class="h6 text-muted">
                                /<?= $translate["Lifetime"] ?></span></div>
                        <small><?= $translate["No engagement"] ?></small>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled text-sm mb-4">
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i>
                                <?= $translate["Unlimited Bio Pages"] ?></li>
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i>
                                <?= $translate["Up to 200 links every month"] ?></li>
                            <li class="py-2"><i class="fa fa-headset"></i> <?= $translate["Include support"] ?></li>
                        </ul>
                        <button class="btn btn-sm btn-warning hover-translate-y-n3 hover-shadow-lg mb-3 btn-disabled"
                            disabled>Bientôt disponible</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md">
                <div class="card card-pricing text-center px-3 hover-scale-110" data-aos="fade-up"
                    data-aos-easing="linear" data-aos-duration="1500" data-aos-anchor-placement="bottom-bottom">
                    <div class="card-header py-5 border-0 delimiter-bottom">
                        <span class="h3 text-muted"><?= $translate["Standard Offer"] ?></span>
                        <div class="text-center mb-0"><span class="h1"><span
                                    class="price font-weight-bolder">8</span>€</span><span class="h6 text-muted">
                                /<?= $translate["month"] ?></span></div>
                        <small>(<?= $translate["1 Year engagement at"] ?> 25€)</small>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled text-sm mb-4">
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i>
                                <?= $translate["Custom short links"] ?></li>
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i>
                                <?= $translate["Up to 650 links every month"] ?></li>
                            <li class="py-2 font-weight-bold"><i class="fa fa-check-circle text-success"></i>
                                <?= $translate["All free features plus"] ?></li>
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i>
                                <?= $translate["Advanced developer API"] ?></li>
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i>
                                <?= $translate["UTM Builder"] ?></li>
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i> 1
                                <?= $translate["Branded short links"] ?>
                            </li>
                            <li class="py-2"><i class="fa fa-headset"></i>24/7 <?= $translate["Include support"] ?></li>
                        </ul>
                        <button class="btn btn-sm btn-warning hover-translate-y-n3 hover-shadow-lg mb-3 btn-disabled"
                            disabled>Bientôt disponible</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md">
                <div class="card card-pricing bg-dark text-center px-3 border-0 hover-scale-110" data-aos="fade-up"
                    data-aos-easing="linear" data-aos-duration="1800" data-aos-anchor-placement="bottom-bottom">
                    <div class="card-header py-5 border-0 delimiter-bottom">
                        <span class="h3 text-muted"><?= $translate["Premium offer"] ?></span>
                        <div class="text-center text-warning mb-0"><span class="h1  text-light"><span
                                    class="price font-weight-bolder">12</span>€</span><span class="h6 text-muted">
                                /<?= $translate["month"]; ?></span></div>
                        <small>(<?= $translate["1 Year engagement at"] ?> 250€)</small>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled text-sm mb-4">
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i> 2
                                <?= $translate["Branded short links"] ?>
                            </li>
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i>
                                <?= $translate["Up to 2500 links every month"] ?></li>
                            <li class="py-2 font-weight-bold"><?= $translate["All the standard options, plus:"] ?></li>
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i>
                                <?= $translate["99.9% SLA Uptime"] ?></li>
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i>
                                <?= $translate["QR Codes with colors and personalized logo"] ?></li>
                            <li class="py-2"><i class="fa fa-check-circle text-success"></i>
                                <?= $translate["Location and device type data"] ?></li>
                            <li class="py-2"><i class="fa fa-headset"></i>24/7 <?= $translate["Include support"]; ?>
                            </li>
                        </ul>
                        <button class="btn btn-sm btn-warning hover-translate-y-n3 hover-shadow-lg mb-3 btn-disabled"
                            disabled><?= $translate["Soon available"] ?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>