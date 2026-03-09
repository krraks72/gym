<!-- in /templates/app/backoffice/Payments/Currencies/add.php -->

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
    <?= $this->Html->script('admin-currencies.js') ?>
<?php $this->end('script') ?>


<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">
                <?= __(
                    'Create {0}',
                    __('Currency')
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
                    <a
                        href="<?= \Cake\Routing\Router::url([
                            '_name' => 'admin:currencies',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Currencies') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __(
                            'Create {0}',
                            __('Currency')
                        ) ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create(
                    $currency, [
                        'class' => 'card',
                        'id' => 'currency-form'
                    ]
                ) ?>
                    <div class="card-header">
                        <div class="card-title">
                            <?= __(
                                'Create {0} Form',
                                __('Currency')
                            ) ?>
                        </div>
                    </div>
                    <div class="card-body row">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                            <?php if (!$currencies->count()): ?>
                            <p>
                                <?= __('The first registered currency will be visible by default.') ?>
                            </p>
                            <?php endif; ?>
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
                                    3, 10
                                ) ?>
                            </span>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Code') ?></label>
                            <?= $this->Form->control('code', [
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
                                    2, 3
                                ) ?>
                            </span>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Symbol') ?></label>
                            <?= $this->Form->control('symbol', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                                'minlength' => 1,
                            ]) ?>
                            <span class="character-length-message">
                                <?= __(
                                    CHARACTER_LENGTH_BETWEEN_MESSAGE,
                                    1, 5
                                ) ?>
                            </span>
                        </div>
<!--                        <div class="form-group col-md-6">-->
<!--                            <label for="">--><?php //= __('Decimals') ?><!--</label>-->
<!--                            --><?php //= $this->Form->control('decimal_places', [
//                                'templates' => ['inputContainer' => '{{content}}'],
//                                'required' => true,
//                                'class' => 'form-control',
//                                'label' => false,
//                                'type' => 'number',
//                            ]) ?>
<!--                        </div>-->
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Exchange Rate') ?></label>
                            <?= $this->Form->control('exchange_rate', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'number',
                            ]) ?>
                        </div>
                        <?php if ($currencies->count()): ?>
                        <div class="form-group col-md-6">
                            <label for="email2"><?= __('Hidden') ?></label>
                            <div class="input-group mb-3 flex-nowrap">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <?= $this->Form->control('hidden', [
                                            'templates' => ['inputContainer' => '{{content}}'],
                                            'class' => 'form-control',
                                            'label' => false,
                                            'type' => 'checkbox',
                                        ]) ?>
                                    </div>
                                </div>
                                <div class="pl-3">
                                    <?= __('(If the box is checked, then the currency will not be available.)') ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-action w-100 text-right" style="border: none !important;">
                        <button class="btn btn-success" id="currency-create"
                                data-pre-title="<?= __(
                                    'Are you sure to create a {0}?',
                                    __('currency')
                                ) ?>"
                                data-pre-html="<?= __(
                                    'This action will create a new {0}.',
                                    __('currency')
                                ) ?>"
                                data-pre-confirm-button-text="<?= __('Yes, create!') ?>"
                                data-pre-cancel-button-text="<?= __('Cancel') ?>"
                                data-confirm-title="<?= __(
                                    'Creating {0}',
                                    __('currency')
                                ) ?>"
                                data-confirm-html="<?= __(
                                    'Creating {0}, waiting please.',
                                    __('currency')
                                ) ?>"
                        >
                            <?= __('Create') ?>
                        </button>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'admin:currencies',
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
