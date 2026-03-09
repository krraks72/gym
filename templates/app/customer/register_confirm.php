<!-- in /templates/app/web/register_confirmation.php -->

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
                        <?= __('Confirmation') ?>
                    </h2>
                    <div class="breadcrumb-option">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:home',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                        >
                            <i class="fa fa-home"></i> <?= __('Home') ?>
                        </a>
                        <span>
                            <?= __('Confirmation') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Register Section Begin -->
<section class="register-section classes-page spad" style="padding-bottom: 50px;">
    <div class="container">
        <div class="classes-page-text">
            <div class="row">
                <div class="col-lg-12">
                    <div class="register-text">
                        <div class="section-title">
                            <?php if ($this->GymServices->status('email_verified')): ?>
                                <h3 class="mb-4">
                                    <?= __('JUST ONE MORE STEP') ?>
                                </h3>
                                <p>
                                    <?= __('Please verify your email address so you can sign in if you ever forget your password. We\'ve sent a confirmation to:') ?>
                                </p>
                                <p class="text-center txt-secondary">
                                    <?= $email_confirmation ?>
                                </p>
                            <?php else: ?>
                                <h3 class="mb-4">
                                    <?= __('YOUR ACCOUNT HAS BEEN CREATED') ?>
                                </h3>
                                <p>
                                    <?= __('Your account has been created. You can now log in with the email:') ?>
                                </p>
                                <p class="text-center txt-secondary">
                                    <?= $email_confirmation ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Register Section End -->
