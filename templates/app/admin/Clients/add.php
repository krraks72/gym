<!-- in /templates/app/admin/Clients/add.php -->

<?php
    $this->layout = 'app/admin/backoffice';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('css') ?>
    <?= $this->Html->css('sweetalert2/wordpress-admin-theme.css') ?>
<?php $this->end('css') ?>

<?php $this->start('script') ?>
    <?= $this->Html->script('plugins/sweetalert2/sweetalert2.min.js') ?>
    <?= $this->Html->script('../external/azzara/js/plugin/moment/moment.min.js') ?>
    <?= $this->Html->script('../external/azzara/js/plugin/datepicker/bootstrap-datetimepicker.min.js') ?>
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('modals.js') ?>
    <?= $this->Html->script('admin-clients.js') ?>
    <?= $this->Html->script('../external/azzara/js/show-password.js') ?>
<?php $this->end('script') ?>


<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title"><?= __('Create new Client') ?></h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a
                        href="<?= \Cake\Routing\Router::url([
                            '_name' => 'admin:dashboard',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <i class="flaticon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a
                        href="<?= \Cake\Routing\Router::url([
                            '_name' => 'admin:clients',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Clients') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __(
                            'Create {0}',
                            __('Client')
                        ) ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create(
                    $client,
                    [
                        'class' => 'card',
                        'id' => 'client-form'
                    ]
                ) ?>
                    <div class="card-header">
                        <div class="card-title">
                            <?= __(
                                'Create {0} Form',
                                __('Client')
                            ) ?>
                        </div>
                    </div>
                    <div class="card-body row">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Name') ?></label>
                            <?= $this->Form->control('firstname', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Lastname') ?></label>
                            <?= $this->Form->control('lastname', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Email') ?></label>
                            <?= $this->Form->control('email', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'email',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Phone') ?></label>
                            <?= $this->Form->control('phonenumber', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => false,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Document Type') ?></label>
                            <?= $this->Form->control('document_type_id', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'empty' => __('Choose'),
                                'type' => 'select',
                                'options' => $documentTypes->map(function($role) {
                                    return [
                                        'value' => $role->id,
                                        'text' => strtoupper($role->name),
                                    ];
                                }),
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Document') ?></label>
                            <?= $this->Form->control('document', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Country') ?></label>
                            <?= $this->Form->control('country', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('State') ?></label>
                            <?= $this->Form->control('state', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('City') ?></label>
                            <?= $this->Form->control('city', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Address 1') ?></label>
                            <?= $this->Form->control('address1', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Address 2') ?></label>
                            <?= $this->Form->control('address2', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => false,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                            ]) ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label><?= __('Birthday') ?></label>
                            <div class="input-group">
                                <?= $this->Form->control('birthday', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => false,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'type' => 'text',
                                ]) ?>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="fa fa-calendar-check"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="email2"><?= __('Verified') ?></label>
                            <div class="input-group mb-3 flex-nowrap">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <?= $this->Form->control('email_verified', [
                                            'templates' => ['inputContainer' => '{{content}}'],
                                            'class' => 'form-control',
                                            'label' => false,
                                            'type' => 'checkbox',
                                        ]) ?>
                                    </div>
                                </div>
                                <div class="pl-3">
                                    <?= __('(If the box is not checked, the client has not verified their account)') ?>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="password"><?= __('Password') ?></label>
                            <div class="input-group" id="password-container">
                                <?= $this->Form->control('password', [
                                    'templates' => ['inputContainer' => '{{content}}'],
                                    'required' => true,
                                    'class' => 'form-control',
                                    'label' => false,
                                    'type' => 'password',
                                    'minlength' => 6,
                                ]) ?>
                                <div class="input-group-append show-password">
                                    <span class="input-group-text" style="cursor: pointer">
                                        <i class="flaticon-interface"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-action w-100 text-right" style="border: none !important;">
                        <button class="btn btn-success" id="client-create"
                                data-pre-title="<?= __(
                                    'Are you sure to create a {0}?',
                                    __('client')
                                ) ?>"
                                data-pre-html="<?= __(
                                    'This action will create a new {0}.',
                                    __('client')
                                ) ?>"
                                data-pre-confirm-button-text="<?= __('Yes, create!') ?>"
                                data-pre-cancel-button-text="<?= __('Cancel') ?>"
                                data-confirm-title="<?= __(
                                    'Creating {0}',
                                    __('client')
                                ) ?>"
                                data-confirm-html="<?= __(
                                    'Creating {0}, waiting please.',
                                    __('client')
                                ) ?>"
                        >
                            <?= __('Create') ?>
                        </button>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'admin:clients',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            class="btn btn-danger"
                        >
                            <?= __('Cancel') ?>
                        </a>
                    </div>
                <?= $this->Form->end(); ?>
            </div>
        </div>
    </div>
</div>
