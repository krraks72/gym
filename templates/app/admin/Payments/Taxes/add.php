<!-- in /templates/app/admin/Payments/Taxes/add.php -->

<?php
    $this->layout = 'app/admin/backoffice';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('css') ?>
    <?= $this->Html->css('sweetalert2/wordpress-admin-theme.css') ?>
    <?= $this->Html->css('azzara-custom.css') ?>
<?php $this->end('css') ?>

<?php $this->start('script') ?>
    <?= $this->Html->script('plugins/sweetalert2/sweetalert2.min.js') ?>
    <?= $this->Html->script('modals.js') ?>
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('admin-taxes.js') ?>
<?php $this->end('script') ?>


<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">
                <?= __(
                    'Create {0}',
                    __('Tax')
                ) ?>
            </h4>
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
                    <<a
                        href="<?= \Cake\Routing\Router::url([
                            '_name' => 'admin:taxes',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Taxes') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __(
                            'Create {0}',
                            __('Tax')
                        ) ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create($tax, ['class' => 'card', 'id' => 'tax-form']) ?>
                    <div class="card-header">
                        <div class="card-title">
                            <?= __(
                                'Create {0} Form',
                                __('Tax')
                            ) ?>
                        </div>
                    </div>
                    <div class="card-body row">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Name') ?></label>
                            <?= $this->Form->control('name', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                                'minlength' => 3,
                            ]) ?>
                            <span class="character-length-message">
                                <?= __(
                                    CHARACTER_LENGTH_BETWEEN_MESSAGE,
                                    3, 50
                                ) ?>
                            </span>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Abbreviation') ?></label>
                            <?= $this->Form->control('abbreviation', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                                'minlength' => 2,
                            ]) ?>
                            <span class="character-length-message">
                                <?= __(
                                    CHARACTER_LENGTH_BETWEEN_MESSAGE,
                                    2, 25
                                ) ?>
                            </span>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Fee (%)') ?></label>
                            <?= $this->Form->control('fee', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'number',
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
                                'minlength' => 3,
                            ]) ?>
                            <span class="character-length-message">
                                <?= __(
                                    CHARACTER_LENGTH_BETWEEN_MESSAGE,
                                    3, 25
                                ) ?>
                            </span>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="email2"><?= __('Status') ?></label>
                            <div class="input-group mb-3 flex-nowrap">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <?= $this->Form->control('status', [
                                            'templates' => ['inputContainer' => '{{content}}'],
                                            'class' => 'form-control',
                                            'label' => false,
                                            'type' => 'checkbox',
                                        ]) ?>
                                    </div>
                                </div>
                                <div class="pl-3">
                                    <?= __('(If the box is checked, then the tax will be assignable to a product or service.)') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-action w-100 text-right" style="border: none !important;">
                        <button class="btn btn-success" id="tax-create"
                                data-pre-title="<?= __(
                                    'Are you sure to create a {0}?',
                                    __('tax')
                                ) ?>"
                                data-pre-html="<?= __(
                                    'This action will create a new {0}.',
                                    __('tax')
                                ) ?>"
                                data-pre-confirm-button-text="<?= __('Yes, create!') ?>"
                                data-pre-cancel-button-text="<?= __('Cancel') ?>"
                                data-confirm-title="<?= __(
                                    'Creating {0}',
                                    __('tax')
                                ) ?>"
                                data-confirm-html="<?= __(
                                    'Creating {0}, waiting please.',
                                    __('tax')
                                ) ?>"
                        >
                            <?= __('Create') ?>
                        </button>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'admin:taxes',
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
