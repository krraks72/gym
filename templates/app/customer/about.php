<!-- in /templates/app/web/about.php -->

<?php
    $this->layout = 'app/customer/web';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('css') ?>
    <?= $this->Html->css('../external/gutim/css/custom.css') ?>
<?php $this->end('css') ?>

<?php $this->start('script') ?>
    <?= $this->Html->script("pageinfo.js") ?>
    <?= $this->Html->script("web.js") ?>
<?php $this->end('script') ?>

<!-- Breadcrumb Section Begin -->
<section
    class="breadcrumb-section set-bg"
    data-setbg="<?= \Cake\Routing\Router::url(
        '../external/gutim/img/breadcrumb/classes-breadcrumb.jpg'
    ) ?>"
>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text">
                    <h2>
                        <?= __('About') ?>
                    </h2>
                    <div class="breadcrumb-option">
                        <a
                            href="<?=  \Cake\Routing\Router::url([
                                '_name' => 'page:home',
                                '?' => ['lang' => $lang]
                            ])  ?>"
                        >
                            <i class="fa fa-home"></i> Home
                        </a>
                        <span>
                            <?= __('About') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- About Section Begin -->
<section class="about-section about-page spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="about-pic">
                    <img
                        src="<?= \Cake\Routing\Router::url(
                            '../external/gutim/img/about-pic.jpg'
                        ) ?>"
                        alt="about-pic"
                    >
                    <a href="https://www.youtube.com/watch?v=SlPhMPnQ58k" class="play-btn video-popup">
                        <img
                            src="<?= \Cake\Routing\Router::url(
                                '../external/gutim/img/play.png'
                            ) ?>"
                            alt="play"
                        >
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-text">
                    <h2>
                        <?= __('Story About Us') ?>
                    </h2>
                    <p class="first-para">Lorem ipsum proin gravida nibh vel velit auctor aliquet. Aenean pretium
                        sollicitudin, nascetur auci elit consequat ipsutissem niuis sed odio sit amet nibh vulputate
                        cursus a amet.</p>
                    <p class="second-para">Etiam rhoncus. Maecenas tempus, tellus eget condimentum rhoncus, gravida
                        quam semper libero sit amet.</p>
                    <img
                        src="<?= \Cake\Routing\Router::url(
                            '../external/gutim/img/about-signature.png'
                        ) ?>"
                        alt="about-signature"
                    >
                    <div class="at-author">
                        <h4>Lettie Chavez</h4>
                        <span>CEO - Founder</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Section End -->

<!-- About Counter Section Begin -->
<div class="about-counter">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="about-counter-text">
                    <div class="single-counter">
                        <h1 class="counter-num count">98</h1>
                        <p>
                            <?= __('Programs') ?>
                        </p>
                    </div>
                    <div class="single-counter">
                        <h1 class="counter-num count">14</h1>
                        <p>
                            <?= __('Locations') ?>
                        </p>
                    </div>
                    <div class="single-counter">
                        <h1 class="counter-num count">50</h1>
                        <span>k+</span>
                        <p>
                            <?= __('Members') ?>
                        </p>
                    </div>
                    <div class="single-counter">
                        <h1 class="counter-num count">34</h1>
                        <p>
                            <?= __('Coaches') ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About Counter Section End -->

<!-- Gym Award Section Begin -->
<section class="gym-award spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="award-text">
                    <h2>
                        <?= __('Best gym award') ?>
                    </h2>
                    <p>Lorem ipsum proin gravida nibh vel velit auctor aliquet. Aenean pretium sollicitudin,
                        nascetur auci elit consequat ipsutissem niuis sed odio sit amet nibh vulputate cursus a
                        amet.</p>
                    <p>Etiam rhoncus. Maecenas tempus, tellus eget condimentum rhoncus, gravida quam semper libero
                        sit amet. Etiam rhoncus. Maecenas tempus, tellus eget condimentum rhoncus, gravida quam
                        semper libero sit amet.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <img
                    src="<?= \Cake\Routing\Router::url(
                        '../external/gutim/img/award.jpg'
                    ) ?>"
                    alt="award"
                >
            </div>
        </div>
    </div>
</section>
<!-- Gym Award Section End -->

<!-- Banner Section Begin -->
<section
    class="banner-section set-bg"
    data-setbg="<?= \Cake\Routing\Router::url(
        '../external/gutim/img/banner-bg.jpg'
    ) ?>"
>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="banner-text">
                    <h2>
                        <?= __('Get training today') ?>
                    </h2>
                    <p>Gimply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                        industry’s standard.</p>
                    <a href="javascript:void(0);" class="primary-btn banner-btn">
                        <?= __('Contact Now') ?>
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <img
                    src="<?= \Cake\Routing\Router::url(
                        '../external/gutim/img/banner-person.png'
                    ) ?>"
                    alt="banner-person"
                >
            </div>
        </div>
    </div>
</section>
<!-- Banner Section End -->

<!-- Trainer Section Begin -->
<section class="trainer-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>
                        <?= strtoupper(__('Expert Trainers')) ?>
                    </h2>
                    <?php if (!$trainers->count()): ?>
                        <p class="mt-4">
                            <?= __('There are no registered trainers or they are hidden.') ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="trainer-slider owl-carousel">
                    <?php foreach ($trainers as $trainer):?>
                        <div class="single-trainer-item">
                            <img
                                src="<?= \Cake\Routing\Router::url(
                                    'img/uploads/trainers/' . ($trainer->picture ?? '370x360.png')
                                ) ?>"
                                alt="trainer"
                            >
                            <div class="trainer-text">
                                <h5><?= $trainer->fullname ?></h5>
                                <span><?= __('Trainer') ?></span>
                                <p>non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat
                                    voluptatem.</p>
                                <div class="trainer-social">
                                    <a href="<?= $trainer->social_networks_links->facebook ?? 'javascript:void(0);' ?>"><i class="fa fa-facebook"></i></a>
                                    <a href="<?= $trainer->social_networks_links->instagram ?? 'javascript:void(0);' ?>"><i class="fa fa-instagram"></i></a>
                                    <a href="<?= $trainer->social_networks_links->twitter ?? 'javascript:void(0);' ?>"><i class="fa fa-twitter"></i></a>
                                    <a href="<?= $trainer->social_networks_links->youtube ?? 'javascript:void(0);' ?>"><i class="fa fa-youtube"></i></a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Trainer Section End -->

<!-- Footer Banner Section Begin -->
<section class="footer-banner">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div
                    class="footer-banner-item set-bg"
                    data-setbg="<?= \Cake\Routing\Router::url(
                        '../external/gutim/img/footer-banner/footer-banner-1.jpg'
                    ) ?>"
                >
                    <span>New member</span>
                    <h2>7 days for free</h2>
                    <p>Complete the training sessions with us, surely you will be happy</p>
                    <a href="#" class="primary-btn">Get Started</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div
                    class="footer-banner-item set-bg"
                    data-setbg="<?= \Cake\Routing\Router::url(
                        '../external/gutim/img/footer-banner/footer-banner-2.jpg'
                    ) ?>"
                >
                    <span>
                        <?= __('contact us') ?>
                    </span>
                    <h2>09 746 204</h2>
                    <p>If you trust us on your journey they dark sex does not disappoint you!</p>
                    <a href="javascript:void(0);" class="primary-btn">
                        <?= __('Get Started') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Footer Banner Section End -->
