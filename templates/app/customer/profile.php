<!-- in /templates/app/web/cart_confirm.php -->

<?php
    $this->layout = 'app/customer/web';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('script') ?>
    <?= $this->Html->script("pageinfo.js") ?>
    <?= $this->Html->script("web.js") ?>
<?php $this->end('script') ?>

<?php $this->assign('headerBackgroundColor', '#111111')  ?>

<section class="cart-section cart-page spad">
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12 mb-4">
                <h6 class="text-black-50"><?= __('Client Profile') ?></h6>
                <h2 class="text-dark" style="font-weight: 600"><?= __('Your Profile Account') ?></h2>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 py-4">
                <h6 class="text-dark mb-3"><?= __('Your Profile') ?></h6>
                <ul class="list-group-flush">
                    <li class="list-group-item border-0 px-0 py-2 fs-9">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'page:profile',
                                '?' => ['lang'=> $lang],
                            ]) ?>"
                            class="txt-secondary"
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
                            class="text-black-50"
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
            <div class="col-lg-9">
                <?= $this->Flash->render() ?>
                <?= $this->Form->create($client) ?>
                    <h4 class="text-dark py-4" style="font-weight: 600"><?= __('Personal Information') ?></h4>
                    <div class="shadow-sm p-4">
                        <div class="row">
                            <div class="col-lg-6 form-group">
                                <label for="" class="text-black-50 fs-9"><?= __('Name') ?></label>
                                <?= $this->Form->control('firstname', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control text-black-50 shadow-none',
                                    'label' => false,
                                    'type' => 'text',
                                ]) ?>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="" class="text-black-50 fs-9"><?= __('Lastname') ?></label>
                                <?= $this->Form->control('lastname', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control text-black-50 shadow-none',
                                    'label' => false,
                                    'type' => 'text',
                                ]) ?>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="" class="text-black-50 fs-9"><?= __('Email') ?></label>
                                <?= $this->Form->control('email', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control text-black-50 shadow-none',
                                    'label' => false,
                                    'type' => 'email',
                                ]) ?>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="" class="text-black-50 fs-9"><?= __('Phone') ?></label>
                                <?= $this->Form->control('phonenumber', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control text-black-50 shadow-none',
                                    'label' => false,
                                    'type' => 'number',
                                ]) ?>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="" class="text-black-50 fs-9"><?= __('Document Type') ?></label>
                                <?= $this->Form->control('document_type_id', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control text-black-50 shadow-none',
                                    'label' => false,
                                    'type' => 'select',
                                    'options' => $client->documentTypes
                                ]) ?>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="" class="text-black-50 fs-9"><?= __('Document') ?></label>
                                <?= $this->Form->control('document', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control text-black-50 shadow-none',
                                    'label' => false,
                                    'type' => 'text',
                                ]) ?>
                            </div>
                        </div>
                    </div>

                    <h4 class="text-dark py-4" style="font-weight: 600"><?= __('Billing Information') ?></h4>
                    <div class="shadow-sm p-4">
                        <div class="row">
                            <div class="col-lg-6 form-group">
                                <label for="" class="text-black-50 fs-9"><?= __('Address 1') ?></label>
                                <?= $this->Form->control('address1', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control text-black-50 shadow-none',
                                    'label' => false,
                                    'type' => 'text',
                                ]) ?>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="" class="text-black-50 fs-9"><?= __('Address 2') ?></label>
                                <?= $this->Form->control('address2', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control text-black-50 shadow-none',
                                    'label' => false,
                                    'type' => 'text',
                                ]) ?>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="" class="text-black-50 fs-9"><?= __('State') ?></label>
                                <?= $this->Form->control('state', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control text-black-50 shadow-none',
                                    'label' => false,
                                    'type' => 'text',
                                ]) ?>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="" class="text-black-50 fs-9"><?= __('City') ?></label>
                                <?= $this->Form->control('city', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control text-black-50 shadow-none',
                                    'label' => false,
                                    'type' => 'text',
                                ]) ?>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="" class="text-black-50 fs-9"><?= __('Country') ?></label>
                                <?= $this->Form->control('country', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control text-black-50 shadow-none',
                                    'label' => false,
                                    'type' => 'text',
                                ]) ?>
                            </div>
<!--                            <div class="col-lg-6 form-group">-->
<!--                                <label for="business-name" class="text-black-50 fs-9">Business name</label>-->
<!--                                <input class="form-control text-black-50 shadow-none" type="text" name="business_name" id="business-name">-->
<!--                            </div>-->
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn text-white bgc-secondary"><?= __('Save') ?></button>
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
