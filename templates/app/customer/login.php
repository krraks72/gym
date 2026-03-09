<!-- in /templates/app/customer/login.php -->

<?php
    $this->layout = 'app/customer/web';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('script') ?>
    <?= $this->Html->script('../external/azzara/js/show-password.js') ?>
    <?= $this->Html->script("pageinfo.js") ?>
    <?= $this->Html->script("web.js") ?>
<?php $this->end('script') ?>


<!-- Breadcrumb Section Begin -->
<section
    class="breadcrumb-section set-bg"
    data-setbg="<?= \Cake\Routing\Router::url('../external/gutim/img/breadcrumb/classes-breadcrumb.jpg') ?>"
>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text">
                    <h2>
                        <?= __('Sign In') ?>
                    </h2>
                    <div class="breadcrumb-option">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:home',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                        >
                            <i class="fa fa-home"></i> Home
                        </a>
                        <span>
                            <?= __('Sign In') ?>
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
                <div class="col-lg-8">
                    <div class="register-text">
                        <div class="section-title">
                            <h2><?= __('Sign In') ?></h2>
                            <p><?= __('Log in and acquire a subscription.') ?></p>
                            <?= $this->Flash->render() ?>
                        </div>
                        <?= $this->Form->create(null, ['class' => 'register-form'])?>
                        <div class="row">
                            <div class="col-lg-12">
                                <label for="email">
                                    <?= __('Email') ?>
                                </label>
                                <?= $this->Form->control('email', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'label' => false,
                                    'type' => 'email',
                                ]) ?>
                            </div>
                            <div class="col-lg-12">
                                <label for="password">
                                    <?= __('Password') ?>
                                </label>
                                <div class="input-group">
                                    <?= $this->Form->control('password', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'class' => 'form-control m-0 shadow-none',
                                        'required' => true,
                                        'label' => false,
                                        'type' => 'password',
                                    ]) ?>
                                    <div class="input-group-append show-password">
                                        <span class="input-group-text cursor-pointer" style="background-color: whitesmoke">
                                            <i class="fa fa-eye"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?= $this->Form->submit(__('Enter'), ['class' => 'register-btn']); ?>
                        <?= $this->Form->end() ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="register-pic">
                        <?= $this->Html->image("../external/gutim/img/register-pic.jpg") ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Register Section End -->
