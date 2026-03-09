<!-- in /templates/layout/app/web.php -->
<?php
    $session = $this->request->getSession();
    $cart = $session->read('cart');
?>

<!DOCTYPE html>
<html lang=<?= $lang ?>>

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Gutim Template">
    <meta name="keywords" content="Gutim, unica, creative, html">
    <meta name="web-origin" content="<?= rtrim(\Cake\Routing\Router::url('/', true), '/') ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?= $this->fetch('csrfToken') ?>
    <title>Gutim | Template</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900&display=swap"
          rel="stylesheet">

    <!-- Css Styles -->
    <?= $this->Html->css("../external/gutim/css/bootstrap.min.css") ?>
    <?= $this->Html->css("../external/gutim/css/font-awesome.min.css") ?>
    <?= $this->Html->css("../external/gutim/css/owl.carousel.min.css") ?>
    <?= $this->Html->css("../external/gutim/css/magnific-popup.css") ?>
    <?= $this->Html->css("../external/gutim/css/slicknav.min.css") ?>
    <?= $this->Html->css("../external/gutim/css/style.css") ?>
    <?= $this->fetch('css') ?>

</head>

<body>
<!-- Page Preloder -->
<div id="preloder">
    <div class="loader"></div>
</div>

<!-- Header Section Begin -->
<header class="header-section" style="background-color: <?= $this->fetch('headerBackgroundColor') ?>">
    <div class="container">
        <div class="logo">
            <a
                href="<?= \Cake\Routing\Router::url([
                    '_name' => 'page:home',
                    '?' => ['lang' => $lang],
                ]) ?>"
                class="position-relative"
                style="z-index: 999;"
            >
                <?= $this->Html->image("../external/gutim/img/logo.png") ?>
            </a>
        </div>
        <div class="nav-menu">
            <nav class="mainmenu mobile-menu mr-4">
                <ul>
                    <li>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:home',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                        >
                            <?= __('Home') ?>
                        </a>
                    </li>
                    <li>
                        <a
                            href="<?= \Cake\Routing\Router::url(
                                __('about') . '?lang=' . $lang,
                            ) ?>"
                        >
                            <?= __('About') ?>
                        </a>
                    </li>
                    <li>
                        <a
                            href="<?= \Cake\Routing\Router::url(
                                __('classes') . '?lang=' . $lang,
                            ) ?>"
                        >
                            <?= __('Classes') ?>
                        </a>
                    </li>
                    <li>
                        <a
                            href="<?= \Cake\Routing\Router::url(
                                __('gallery') . '?lang=' . $lang,
                            ) ?>"
                        >
                            <?= __('Gallery') ?>
                        </a>
                    </li>
                    <li>
                        <a
                            href="<?= \Cake\Routing\Router::url(
                                __('contact') . '?lang=' . $lang,
                            ) ?>"
                        >
                            <?= __('Contact') ?>
                        </a>
                    </li>
                    <?php if (!$client): ?>
                        <a
                            href="<?= \Cake\Routing\Router::url(
                                __('login') . '?lang=' . $lang,
                            ) ?>"
                            class="d-none signup-btn auth-item"
                        >
                            <?= __('Sign In') ?>
                        </a>
                        <a
                            href="<?= \Cake\Routing\Router::url(
                                __('sign-up') . '?lang=' . $lang,
                            ) ?>"
                            class="d-none signup-btn auth-item"
                        >
                            <?= __('Sign Up') ?>
                        </a>
                    <?php endif; ?>
                    <a href="javascript:void(0);" class="d-none signup-btn show-language-modal auth-item">
                        <i class="fa fa-globe text-white fs-11 mr-2"></i>
                        Language
                    </a>
                    <a
                        href="<?= \Cake\Routing\Router::url([
                            '_name' => 'page:cart-checkout',
                            'lang' => ['lang' => $lang]
                        ]) ?>"
                        class="d-none signup-btn auth-item"
                    >
                        <i class="fa fa-shopping-cart text-white fs-11 position-relative mr-2">
                            <?php if ($cart && $cart['products']): ?>
                                <span class="badge badge-primary position-absolute fs-8 bgc-secondary" style="right: -10px; top: -10px;" id="cart-items-number">
                                    <?= count($cart['products']) ?>
                                </span>
                            <?php endif; ?>
                        </i>
                         Cart
                    </a>
                    <?php if ($client): ?>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:profile',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            class="d-none signup-btn auth-item"
                        >
                            <i class="fa fa-user-o mr-2 fs-11"></i> Profile
                        </a>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:logout',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            class="d-none signup-btn auth-item"
                        >
                            <i class="fa fa-sign-out mr-2 fs-11"></i> Logout
                        </a>
                    <?php endif; ?>
                </ul>
            </nav>

            <?php if (!$client): ?>
                <a
                    href="<?= \Cake\Routing\Router::url(
                        __('login') . '?lang=' . $lang,
                    ) ?>"
                    class="primary-btn signup-btn border-0 w-auto bgi-none"
                >
                    <?= __('Sign In') ?>
                </a>
                <a
                    href="<?= \Cake\Routing\Router::url(
                        __('sign-up') . '?lang=' . $lang,
                    ) ?>"
                    class="primary-btn signup-btn border-0 w-auto ml-1 bgi-none"
                >
                    <?= __('Sign Up') ?>
                </a>
            <?php endif; ?>

            <a href="javascript:void(0);" class="signup-btn show-language-modal align-middle">
                <i class="fa fa-globe text-white fs-15"></i>
            </a>

            <div class="form-group signup-btn align-middle" style="width: 97px;">
                <select class="form-control shadow-none" id="currency-select"
                        style="background-color: transparent;border: none;color: #fff;font-weight: 500;"
                        data-uri="<?= \Cake\Routing\Router::url('/', true) ?>"
                >
                    <?php foreach ($currencies as $currency): ?>
                        <option
                            style="color: #333 !important;"
                            value="<?= $currency->id ?>"
                            <?= ($defaultCurrency->id == $currency->id) ? 'selected' : '' ?>
                        >
                            <?= sprintf(
                                '%s %s',
                                $currency->symbol, $currency->code
                            )?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <a
                href="<?= \Cake\Routing\Router::url([
                    '_name' => 'page:cart-checkout',
                    '?' => ['lang' => $lang]
                ]) ?>"
                class="signup-btn"
                id="card-items-element"
            >
                <i class="fa fa-shopping-cart mr-2 text-white align-middle position-relative fs-15">
                    <?php if ($cart && $cart['products']): ?>
                        <span class="badge badge-primary position-absolute fs-8 bgc-secondary" style="right: -10px; top: -10px;" id="cart-items-number">
                            <?= count($cart['products']) ?>
                        </span>
                    <?php endif; ?>
                </i>
            </a>

            <?php if ($client): ?>
                <div class="signup-btn ml-4 position-relative align-middle cursor-pointer" id="btn-user-icon">
                    <i class="fa fa-user text-white position-relative fs-15"></i>
                    <div class="position-absolute r-0" style="width: 185px; background-color: #f1f2f6; border-radius: 3px; top: 30px; display: none">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:profile',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            class="text-decoration-none d-block text-dark px-4 py-2 m-0 border-bottom fs-9"
                        >
                            <i class="fa fa-user-o mr-2"></i> Profile
                        </a>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:logout',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            class="text-decoration-none d-block text-dark px-4 py-2 m-0 fs-9"
                        >
                            <i class="fa fa-sign-out mr-2"></i> Logout
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div id="mobile-menu-wrap"></div>
    </div>
</header>
<!-- Header End -->

<!--app-content open-->
<?= $this->fetch('content') ?>
<!--app-content close-->

<!-- Footer Section Begin -->
<footer class="footer-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="contact-option">
                    <span><?= __('Phone') ?></span>
                    <p>(123) 118 9999 - (123) 118 9999</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="contact-option">
                    <span><?= __('Address') ?></span>
                    <p>72 Kangnam, 45 Opal Point Suite 391</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="contact-option">
                    <span><?= __('Email') ?></span>
                    <p>contactcompany@Gutim.com</p>
                </div>
            </div>
        </div>
        <div
            data-setbg="<?= \Cake\Routing\Router::url('../external/gutim/img/footer-signup.jpg') ?>"
            class="subscribe-option set-bg"
        >
            <div class="so-text">
                <h4>
                    <?= __('Subscribe to our mailing list.') ?>
                </h4>
                <p>
                    <?= __('Sign up to receive the latest information.') ?>
                </p>
            </div>
            <form action="javascript:void(0);" class="subscribe-form">
                <input
                    type="text"
                    placeholder="<?= __('Enter your email') ?>"
                >
                <button type="submit">
                    <i class="fa fa-send"></i>
                </button>
            </form>
        </div>
        <div class="copyright-text">
            <ul>
                <li>
                    <a href="javascript:void(0);">
                        <?= __('Terms and Use') ?>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0);">
                        <?= __('Privacy Policies') ?>
                    </a>
                </li>
            </ul>
            <p>&copy;<p>
                Copyright &copy;<script>document.write(new Date().getFullYear());</script>
                <?= __('All rights reserved. | This template was modified with') ?>
                <i class="fa fa-heart text-danger" aria-hidden="true"></i>
                <?= __('by') ?> <a href="https://colorlib.com" target="_blank">Colidev Corp</a>
                </p>
            </p>
            <div class="footer-social">
                <a href="javascript:void(0);"><i class="fa fa-facebook"></i></a>
                <a href="javascript:void(0);"><i class="fa fa-twitter"></i></a>
                <a href="javascript:void(0);"><i class="fa fa-instagram"></i></a>
            </div>
        </div>
    </div>
</footer>
<!-- Footer Section End -->

<!-- Choose Language Modal -->
<div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" id="exampleModal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="background-color: #f1f2f6">
            <div class="modal-header">
                <span class="modal-title" id="exampleModalLabel" style="font-size: 0.85rem;">
                    <?= __('Choose language') ?>
                </span>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body row">
                <div class="col-6 d-flex">
                    <a
                        href="<?= \Cake\Routing\Router::url( [
                            '?' => ['lang' => LOCALE_SPANISH]
                        ]) ?>"
                        class="text-decoration-none text-dark"
                    >
                        <img
                            src="<?= \Cake\Routing\Router::url('../external/gutim/img/flags/spain_flag.jpg') ?>"
                            alt=""
                            height="20px"
                            width="auto"
                            style="border-radius: 20%;"
                        >
                        <?= __('Spanish') ?>
                    </a>
                </div>
                <div class="col-6">
                    <a
                        href="<?= \Cake\Routing\Router::url( [
                            '?' => ['lang' => LOCALE_ENGLISH]
                        ]) ?>"
                        class="text-decoration-none text-dark"
                    >
                        <img
                            src="<?= \Cake\Routing\Router::url('../external/gutim/img/flags/us_flag.jpg') ?>"
                            alt=""
                            height="20px"
                            width="auto"
                            style="border-radius: 20%;"
                        >
                        <?= __('English') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Choose Language Modal End -->

<!-- Js Plugins -->
<?= $this->Html->script("../external/gutim/js/jquery-3.3.1.min.js") ?>
<?= $this->Html->script("../external/gutim/js/bootstrap.min.js") ?>
<?= $this->Html->script("../external/gutim/js/jquery.magnific-popup.min.js") ?>
<?= $this->Html->script("../external/gutim/js/mixitup.min.js") ?>
<?= $this->Html->script("../external/gutim/js/jquery.slicknav.js") ?>
<?= $this->Html->script("../external/gutim/js/owl.carousel.min.js") ?>
<?= $this->Html->script("../external/gutim/js/main.js") ?>
<?= $this->Html->script("currency-select.js") ?>
<?= $this->fetch('script') ?>
</body>

</html>
