<!-- in /templates/app/web/classes.php -->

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
                        <?= __('Classes') ?>
                    </h2>
                    <div class="breadcrumb-option">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:about',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                        >
                            <i class="fa fa-home"></i>
                            <?= __('Home') ?>
                        </a>
                        <span>
                            <?= __('Class') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Register Section Begin -->
<section class="register-section classes-page spad">
    <div class="container">
        <div class="classes-page-text">
            <div class="row">
                <div class="col-lg-8">
                    <div class="register-text">
                        <div class="section-title">
                            <h2>
                                <?= __('Register Now') ?>
                            </h2>
                            <p>
                                <?= __('Discover a new level of fitness with us. Sign up now to explore our exciting classes and programs!') ?>
                            </p>
                        </div>
                        <form action="#" class="register-form">
                            <div class="row">
                                <div class="col-lg-6">
                                    <label for="name"><?= __('First Name') ?></label>
                                    <input type="text" id="name">
                                </div>
                                <div class="col-lg-6">
                                    <label for="email"><?= __('Your email address') ?></label>
                                    <input type="text" id="email">
                                </div>
                                <div class="col-lg-6">
                                    <label for="last-name"><?= __('Last Name') ?></label>
                                    <input type="text" id="last-name">
                                </div>
                                <div class="col-lg-6">
                                    <label for="mobile"><?= __('Mobile No*') ?></label>
                                    <input type="text" id="mobile">
                                </div>
                            </div>
                            <button type="submit" class="register-btn">
                                <?= __('Get Started') ?>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="register-pic">
                        <img
                            src="<?= \Cake\Routing\Router::url(
                                '../external/gutim/img/register-pic.jpg') ?>"
                            alt="register-pic"
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Register Section End -->

<!-- Classes Section Begin -->
<section class="classes-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>
                        <?= strtoupper(__('Unlimited Classes')) ?>
                    </h2>
                    <?php if (!count($courses)): ?>
                        <p class="mt-4">
                            <?= __('There are no registered classes or they are hidden.') ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row classes-slider owl-carousel">
            <?php foreach ($courses as $courses_pair): ?>
                <div class="col-lg-4">
                    <?php foreach ($courses_pair as $course): ?>
                        <div
                            class="single-class-item set-bg"
                            data-setbg="<?= \Cake\Routing\Router::url('img/uploads/classes/' . ($course->picture ?? '370x255.png')) ?>"
                        >
                            <div class="si-text">
                                <h4><?= $course->name ?></h4>
                                <span><i class="fa fa-user"></i> <?= $course->trainer->fullname ?></span>
                                <a
                                    href="<?= \Cake\Routing\Router::url([
                                        '_name' => 'page:cart-pre-confirm',
                                        'type' => 2,
                                        'id' => $course->id,
                                        '?' => [
                                            'lang' => $lang,
                                        ]
                                    ]) ?>"
                                >
                                    <i
                                        class="fa fa-cart-plus float-right fs-15 mr-4 cursor-pointer text-white"
                                        data-identifier="<?= $course->id ?>"
                                        id="course-add-cart"
                                    >
                                    </i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- Classes Section End -->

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
