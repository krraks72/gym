<!-- in /templates/app/web/gallery.php -->

<?php
    $this->layout = 'app/customer/web';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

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
                        <?= __('Gallery') ?>
                    </h2>
                    <div class="breadcrumb-option">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:gallery',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                        >
                            <i class="fa fa-home"></i> Home
                        </a>
                        <span>
                            <?= __('Gallery') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Gallery Section Begin -->
<div class="gallery-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <ul class="gallery-controls">
                    <li class="active" data-filter=".all">
                        <?= __('all gallery') ?>
                    </li>
                    <li data-filter=".fitness">
                        <?= __('fitness') ?>
                    </li>
                    <li data-filter=".coaching">
                        <?= __('coaching') ?>
                    </li>
                    <li data-filter=".event">
                        <?= __('event') ?>
                    </li>
                    <li data-filter=".other">
                        <?= __('other') ?>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row gallery-filter">
            <div class="col-lg-6 mix all fitness">
                <img
                    src="<?= \Cake\Routing\Router::url(
                        '../external/gutim/img/gallery/gallery-1.jpg'
                    ) ?>"
                    alt="gallery-1"
                >
            </div>
            <div class="col-lg-6">
                <div class="row">
                    <div class="col-lg-6 mix all fitness coaching">
                        <img
                            src="<?= \Cake\Routing\Router::url(
                                '../external/gutim/img/gallery/gallery-2.jpg'
                            ) ?>"
                            alt="gallery-2"
                        >
                    </div>
                    <div class="col-lg-6">
                        <div class="row">
                            <div class="col-lg-12 mix all coaching">
                                <img
                                    src="<?= \Cake\Routing\Router::url(
                                        '../external/gutim/img/gallery/gallery-3.jpg'
                                    ) ?>"
                                    alt="gallery-3"
                                >
                            </div>
                            <div class="col-lg-12 mix all coaching">
                                <img
                                    src="<?= \Cake\Routing\Router::url(
                                        '../external/gutim/img/gallery/gallery-4.jpg'
                                    ) ?>"
                                    alt="gallery-4"
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row">
                    <div class="col-lg-6 mix all other">
                        <img
                            src="<?= \Cake\Routing\Router::url(
                                '../external/gutim/img/gallery/gallery-5.jpg'
                            ) ?>"
                            alt="gallery-5"
                        >
                    </div>
                    <div class="col-lg-6 mix all other">
                        <img
                            src="<?= \Cake\Routing\Router::url(
                                '../external/gutim/img/gallery/gallery-6.jpg'
                            ) ?>"
                            alt="gallery-6"
                        >
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mix all event">
                <img
                    src="<?= \Cake\Routing\Router::url(
                        '../external/gutim/img/gallery/gallery-7.jpg'
                    ) ?>"
                    alt="gallery-7"
                >
            </div>
        </div>
    </div>
</div>
<!-- Gallery Section End -->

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
                    <span>
                        <?= __('New member') ?>
                    </span>
                    <h2>
                        <?= __('7 days for free') ?>
                    </h2>
                    <p>
                        <?= __('Complete the training sessions with us, surely you will be happy') ?>
                    </p>
                    <a href="javascript:void();" class="primary-btn">
                        <?= __('Get Started') ?>
                    </a>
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
                    <p>
                        <?= __('If you trust us on your journey they dark sex does not disappoint you!') ?>
                    </p>
                    <a href="javascript:void();" class="primary-btn">
                        <?= __('Get Started') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Footer Banner Section End -->
