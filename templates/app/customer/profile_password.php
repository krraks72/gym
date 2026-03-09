<!-- in /templates/app/web/cart_confirm.php -->

<?php
    $this->layout = 'app/customer/web';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('script') ?>
    <?= $this->Html->script('../external/azzara/js/show-password.js') ?>
    <?= $this->Html->script("pageinfo.js") ?>
    <?= $this->Html->script("web.js") ?>
<?php $this->end('script') ?>

<?php $this->assign('headerBackgroundColor', '#111111')  ?>

<section class="cart-section cart-page spad">
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12 mb-4">
                <h6 class="text-black-50"><?= __('Client Password') ?></h6>
                <h2 class="text-dark" style="font-weight: 600"><?= __('Change Password') ?></h2>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 py-4">
                <h6 class="text-dark mb-3">Your Profile</h6>
                <ul class="list-group-flush">
                    <li class="list-group-item border-0 px-0 py-2 fs-9">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:profile',
                                '?' => ['lang'=> $lang],
                            ]) ?>"
                            class="text-black-50"
                        >
                            <i class="fa fa-user" aria-hidden="true" style="width: 18px"></i>
                            <?= __('Your Profile') ?>
                        </a>
                    </li>
                    <li class="list-group-item border-0 px-0 py-2 fs-9">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:profile-services',
                                '?' => ['lang'=> $lang],
                            ]) ?>"
                            class="text-black-50"
                        >
                            <i class="fa fa-th-large" aria-hidden="true" style="width: 18px"></i>
                            <?= __('Services') ?>
                        </a>
                    </li>
                    <li class="list-group-item border-0 px-0 py-2 fs-9">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:profile-invoices',
                                '?' => ['lang'=> $lang],
                            ]) ?>"
                            class="text-black-50"
                        >
                            <i class="fa fa-th-large" aria-hidden="true" style="width: 18px"></i>
                            <?= __('Invoices') ?>
                        </a>
                    </li>
                    <li class="list-group-item border-0 px-0 py-2 fs-9">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:profile-password',
                                '?' => ['lang'=> $lang],
                            ]) ?>"
                            class="text-black-50 txt-secondary"
                        >
                            <i class="fa fa-key" aria-hidden="true" style="width: 18px"></i>
                            <?= __('Change Password') ?>
                        </a>
                    </li>
                    <li class="list-group-item border-0 px-0 py-2 fs-9">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:logout',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            class="text-black-50"
                        >
                            <i class="fa fa-sign-out" aria-hidden="true" style="width: 18px"></i>
                            <?= __('Logout') ?>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-7">
                <?= $this->Flash->render() ?>
                <?= $this->Form->create(null) ?>
                    <h4 class="text-dark py-4" style="font-weight: 600">Change Password</h4>
                    <div class="shadow-sm p-4">
                        <div class="row">
                            <div class="col-lg-12 form-group">
                                <label for="current-password" class="text-black-50 fs-9">
                                    <?= __('Current Password') ?>
                                </label>
                                <div class="input-group">
                                    <?= $this->Form->control('password', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'required' => true,
                                        'class' => 'form-control text-black-50 shadow-none',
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
                            <div class="col-lg-12 form-group">
                                <label for="password1" class="text-black-50 fs-9">
                                    <?= __('New Password') ?>
                                </label>
                                <div class="input-group">
                                    <?= $this->Form->control('password1', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'required' => true,
                                        'class' => 'form-control text-black-50 shadow-none',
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
                            <div class="col-lg-12 form-group">
                                <label for="password2" class="text-black-50 fs-9">
                                    <?= __('Repeat New Password') ?>
                                </label>
                                <div class="input-group">
                                    <?= $this->Form->control('password2', [
                                        'templates' => ['inputContainer' => '{{content}}'],
                                        'required' => true,
                                        'class' => 'form-control text-black-50 shadow-none',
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
                    </div>
                    <div class="text-center mt-4">
                        <button class="btn text-white bgc-secondary">
                            <?= __('Save') ?>
                        </button>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:home',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            class="btn text-dark"
                            style="border: 1px solid #e1e1e1"
                        >
                            <?= __('Cancel') ?>
                        </a>
                    </div>
                <?= $this->Form->end(); ?>
            </div>
        </div>
    </div>
</section>
