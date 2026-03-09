<!-- in /templates/app/web/register.php -->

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
                    <h2>Register</h2>
                    <div class="breadcrumb-option">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:home',
                                '?' => ['lang' => $lang]
                            ]) ?>">
                            <i class="fa fa-home"></i> Home
                        </a>
                        <span><?= __('Register') ?></span>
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
                        <div class="col-md-12 px-0">
                            <?= $this->Flash->render() ?>
                        </div>
                        <?= $this->Form->create(
                            null,
                            [
                                'class' => 'register-form',
//                                'url' => \Cake\Routing\Router::url([
//                                    '_name' => 'clients:confirm',
//                                    '?' => ['a' => 'pre-confirm']
//                                ]),
                            ]
                        ) ?>
                            <div class="row">
                                <div class="col-lg-6">
                                    <label for="name">
                                        <?= __('First Name') ?>
                                    </label>
                                    <?= $this->Form->control('firstname', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'required' => true,
                                        'class' => 'form-control',
                                        'label' => false,
                                        'type' => 'text',
                                    ]) ?>

                                </div>
                                <div class="col-lg-6">
                                    <label for="last-name">
                                        <?= __('Last Name') ?>
                                    </label>
                                    <?= $this->Form->control('lastname', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'required' => true,
                                        'class' => 'form-control',
                                        'label' => false,
                                        'type' => 'text',
                                    ]) ?>
                                </div>
                                <div class="col-lg-6">
                                    <label for="email">
                                        <?= __('Email') ?>
                                    </label>
                                    <?= $this->Form->control('email', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'required' => true,
                                        'class' => 'form-control',
                                        'label' => false,
                                        'type' => 'text',
                                    ]) ?>
                                </div>
                                <div class="col-lg-6">
                                    <label for="mobile">
                                        <?= __('Phone') ?>
                                    </label>
                                    <?= $this->Form->control('phonenumber', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'class' => 'form-control',
                                        'label' => false,
                                        'type' => 'text',
                                    ]) ?>
                                </div>
                            </div>
                            <button type="submit" class="register-btn">
                                <?= __('Get Started') ?>
                            </button>
                        <?= $this->Form->end(); ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="register-pic">
                        <img
                            src="<?= \Cake\Routing\Router::url(
                                '../external/gutim/img/register-pic.jpg'
                            ) ?>"
                            alt="register-pic"
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Register Section End -->
