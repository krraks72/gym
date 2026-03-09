<!-- in /templates/app/web/home.php -->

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


<!-- Hero Section Begin -->
<section
    class="hero-section set-bg"
    data-setbg="<?= \Cake\Routing\Router::url('../external/gutim/img/hero-bg.jpg') ?>"
>
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="hero-text">
                    <span>
                        <?= strtoupper(__('elementos fitness')) ?>
                    </span>
                    <h1>
                        <?= strtoupper(__('bmi calculator')) ?>
                    </h1>
                    <p><?= __('Gutim comes equipped with an easy-to-use BMI calculator') ?><br />
                        <?= __('a short code that allows') ?> ...
                    </p>
                    <a href="javascript:void(0);" class="primary-btn">
                        <?= __('Read More') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Hero Section End -->

<!-- About Section Begin -->
<section class="about-section spad">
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
                            src="<?= \Cake\Routing\Router::url('../external/gutim/img/play.png') ?>"
                            alt="play"
                        >
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-text">
                    <h2>
                        <?= __('About Us Story') ?>
                    </h2>
                    <p class="first-para">Lorem ipsum proin gravida nibh vel velit auctor aliquet. Aenean pretium
                        sollicitudin, nascetur auci elit consequat ipsutissem niuis sed odio sit amet nibh vulputate
                        cursus a amet.</p>
                    <p class="second-para">Etiam rhoncus. Maecenas tempus, tellus eget condimentum rhoncus, gravida
                        quam semper libero sit amet. Etiam rhoncus. Maecenas tempus, tellus eget condimentum
                        rhoncus, gravida quam semper libero sit amet.</p>
                    <a href="javascript:void(0);" class="primary-btn">
                        <?= __('Read More') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Section End -->

<!-- Services Section Begin -->
<section class="services-section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="services-pic">
                    <img
                        src="<?= \Cake\Routing\Router::url(
                            '../external/gutim/img/services/service-pic.jpg'
                        ) ?>"
                        alt="service-pic"
                    >
                </div>
            </div>
            <div class="col-lg-6">
                <div class="service-items">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="services-item bg-gray">
                                <img
                                    src="<?= \Cake\Routing\Router::url(
                                        '../external/gutim/img/services/service-icon-1.png'
                                    ) ?>"
                                    alt="service-icon-1"
                                >
                                <h4>
                                    <?= __('Strategies') ?>
                                </h4>
                                <p>Aenean massa. Cum sociis Theme et natoque penatibus et magnis dis part urient
                                    montes.</p>
                            </div>
                            <div class="services-item bg-gray pd-b">
                                <img
                                    src="<?= \Cake\Routing\Router::url(
                                        '../external/gutim/img/services/service-icon-3.png'
                                    ) ?>"
                                    alt="service-icon-3"
                                >
                                <h4>
                                    <?= __('Training') ?>
                                </h4>
                                <p>Aenean massa. Cum sociis Theme et natoque penatibus et magnis dis part urient
                                    montes.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="services-item">
                                <img
                                    src="<?= \Cake\Routing\Router::url(
                                        '../external/gutim/img/services/service-icon-2.png'
                                    ) ?>"
                                    alt="service-icon-2"
                                >
                                <h4>
                                    <?= __('Yoga') ?>
                                </h4>
                                <p>Aenean massa. Cum sociis Theme et natoque penatibus et magnis dis part urient
                                    montes.</p>
                            </div>
                            <div class="services-item pd-b">
                                <img
                                    src="<?= \Cake\Routing\Router::url(
                                        '../external/gutim/img/services/service-icon-4.png'
                                    ) ?>"
                                    alt="service-icon-4"
                                >
                                <h4>
                                    <?= __('Weight loss') ?>
                                </h4>
                                <p>Aenean massa. Cum sociis Theme et natoque penatibus et magnis dis part urient
                                    montes.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Services Section End -->

<!-- Classes Section Begin -->
<section class="classes-section spad" id="classes-section">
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

<!-- Trainer Section Begin -->
<section class="trainer-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2><?= strtoupper(__('Expert Trainers')) ?></h2>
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

<!-- Testimonial Section Begin -->
<section class="testimonial-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>
                        <?= strtoupper(__('Success stories')) ?>
                    </h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="testimonial-slider owl-carousel">
                    <div class="testimonial-item">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                            incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                            exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
                        <div class="ti-pic">
                            <img src="<?= \Cake\Routing\Router::url('../extermal/gutim/img/testimonial/testimonial-1.jpg') ?>" alt="">
                            <div class="quote">
                                <img src="<?= \Cake\Routing\Router::url('../extermal/gutim/img/testimonial/quote-left.png') ?>" alt="">
                            </div>
                        </div>
                        <div class="ti-author">
                            <h4>Patrick Cortez</h4>
                            <span>Leader</span>
                        </div>
                    </div>
                    <div class="testimonial-item">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                            incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                            exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
                        <div class="ti-pic">
                            <img src="<?= \Cake\Routing\Router::url('../external/gutim/img/testimonial/testimonial-1.jpg') ?>" alt="">
                            <div class="quote">
                                <img src="<?= \Cake\Routing\Router::url('../external/gutim/img/testimonial/quote-left.png') ?>" alt="">
                            </div>
                        </div>
                        <div class="ti-author">
                            <h4>Patrick Cortez</h4>
                            <span>Leader</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Testimonial Section End -->

<!-- Banner Section Begin -->
<section class="banner-section set-bg" data-setbg="<?= \Cake\Routing\Router::url('../external/gutim/img/banner-bg.jpg') ?>">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="banner-text">
                    <h2>
                        <?= strtoupper(__('Get training today')) ?>
                    </h2>
                    <p>
                        Gimply dummy text of the printing and typesetting industry.
                        Lorem Ipsum has been the industry’s standard.
                    </p>
                    <a href="#" class="primary-btn banner-btn w-auto">
                        <?= strtoupper(__('Contact Now')) ?>
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <img
                    src="<?= \Cake\Routing\Router::url('../external/gutim/img/banner-person.png') ?>"
                    alt="banner-person"
                >
            </div>
        </div>
    </div>
</section>
<!-- Banner Section End -->

<!-- Membership Section Begin -->
<section class="membership-section spad" id="membership-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>
                        <?= strtoupper(__('Membership Plans')) ?>
                    </h2>
                    <?php if (!$plans->count()): ?>
                        <p class="mt-4">
                            <?= __('There are no registered membership plans or they are hidden.') ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
<!--        <div class="row plan-slider owl-carousel">-->
        <div class="row">
            <?php
                foreach ($plans as $plan):
                    if (!count($plan->plan_billing_cycles ?? []) || $plan->qty == 0):
                        continue;
                    endif;
            ?>
<!--                <div class="">-->
                <div class="col-md-6 col-lg-4">
                    <div class="membership-item">
                        <div class="mi-title">
                            <h4><?= $plan->name ?></h4>
                            <div class="triangle"></div>
                        </div>
                        <div class="px-4 mb-4">
                            <?= $this->Form->control('billing_cycles', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => false,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'select',
                                'options' => $plan->pbcs,
                            ]) ?>
                        </div>
                        <h2 class="mi-price">
                            <span style="color: inherit; font: inherit" class="plan-currency-symbol">
                                <?= $defaultCurrency->symbol ?>
                            </span>
                            <span style="color: inherit; font: inherit" class="plan-current-price">
                                <?= round($plan->plan_billing_cycles[0]->price * $defaultCurrency->exchange_rate, 2) ?>
                            </span>
                            <span style="color: inherit; font: inherit; font-size: 24px" class="plan-currency-code">
                                <?= $defaultCurrency->code ?>
                            </span>
<!--                            <span>/ mo</span>-->
                        </h2>
                        <div>
                            <?= $this->Text->insert(
                                $plan->description,
                                [
                                    'billing-cycle' => $plan->plan_billing_cycles[0]->billing_cycle->name,
                                ]
                            ) ?>
                        </div>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:cart-pre-confirm',
                                'type' => $plan->item_type_id,
                                'id' => $plan->plan_billing_cycles[0]->id,
                                '?' => [
                                    'lang' => $lang,
                                ]
                            ]) ?>"
                            class="primary-btn membership-add-cart-btn"
                            id="membership-add-cart-btn"
                            data-item-identifier="<?= $plan->item_type->id ?>"
                        >
                            <i class="fa fa-cart-plus mr-1 fs-12"></i>
                            <span class="fs-9">Add To Cart</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- Membership Section End -->

<!-- Register Section Begin -->
<section class="register-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="register-text">
                    <div class="section-title">
                        <h2>
                            <?= strtoupper(__('Sign Up Now')) ?>
                        </h2>
                        <p>
                            <?= __('Discover a new level of fitness with us. Sign up now to explore our exciting classes and programs!') ?>
                        </p>
                    </div>
                    <form action="#" class="register-form">
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="name"><?= __('Name') ?></label>
                                <input type="text" id="name">
                            </div>
                            <div class="col-lg-6">
                                <label for="email"><?= __('Email') ?></label>
                                <input type="text" id="email">
                            </div>
                            <div class="col-lg-6">
                                <label for="last-name"><?= __('Lastname') ?></label>
                                <input type="text" id="last-name">
                            </div>
                            <div class="col-lg-6">
                                <label for="mobile"><?= __('Phone') ?></label>
                                <input type="text" id="mobile">
                            </div>
                        </div>
                        <button type="submit" class="register-btn">
                            <?= __('Start') ?>
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="register-pic">
                    <img src="<?= \Cake\Routing\Router::url('../external/gutim/img/register-pic.jpg') ?>" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Register Section End -->

<!-- Latest Blog Section Begin -->
<section class="latest-blog-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>
                        <?= strtoupper(__('Last Blog')) ?>
                    </h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="single-blog-item">
                    <img src="<?= \Cake\Routing\Router::url('../external/gutim/img/blog/blog-1.jpg') ?>" alt="">
                    <div class="blog-widget">
                        <div class="bw-date">February 17, 2019</div>
                        <a href="javascript:void(0);" class="tag">#Gym</a>
                    </div>
                    <h4><a href="javascript:void(0);">10 States At Risk of Rural Hospital Closures</a></h4>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="single-blog-item">
                    <img src="<?= \Cake\Routing\Router::url('../external/gutim/img/blog/blog-2.jpg') ?>" alt="">
                    <div class="blog-widget">
                        <div class="bw-date">February 17, 2019</div>
                        <a href="javascript:void(0);" class="tag">#Sport</a>
                    </div>
                    <h4><a href="javascript:void(0);">Diver who helped save Thai soccer team</a></h4>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="single-blog-item">
                    <img src="<?= \Cake\Routing\Router::url('../external/gutim/img/blog/blog-3.jpg') ?>" alt="">
                    <div class="blog-widget">
                        <div class="bw-date">February 17, 2019</div>
                        <a href="javascript:void(0);" class="tag">#Body</a>
                    </div>
                    <h4><a href="javascript:void(0);">Man gets life in prison for stabbing</a></h4>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Latest Blog Section End -->

<!-- Footer Banner Section Begin -->
<section class="footer-banner">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div
                    class="footer-banner-item set-bg"
                    data-setbg="<?= \Cake\Routing\Router::url('../external/gutim/img/footer-banner/footer-banner-1.jpg') ?>"
                >
                    <span>New member</span>
                    <h2>7 days for free</h2>
                    <p>Complete the training sessions with us, surely you will be happy</p>
                    <a href="javascript:void();" class="primary-btn">
                        Get Started
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div
                    class="footer-banner-item set-bg"
                    data-setbg="<?= \Cake\Routing\Router::url('../external/gutim/img/footer-banner/footer-banner-2.jpg') ?>"
                >
                    <span>contact us</span>
                    <h2>09 746 204</h2>
                    <p>If you trust us on your journey they dark sex does not disappoint you!</p>
                    <a href="javascript:void();" class="primary-btn">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Footer Banner Section End -->
