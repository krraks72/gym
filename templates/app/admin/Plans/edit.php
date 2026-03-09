<!-- in /templates/app/backoffice/Plans/edit.php -->

<?php
    $this->layout = 'app/admin/backoffice';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('css') ?>
    <?= $this->Html->css('sweetalert2/wordpress-admin-theme.css') ?>
    <?= $this->Html->css('azzara-custom.css') ?>
<?php $this->end('css') ?>

<?php $this->start('script') ?>
    <?= $this->Html->script('plugins/axios/axios.min.js') ?>
    <?= $this->Html->script('plugins/sweetalert2/sweetalert2.min.js') ?>
    <?= $this->Html->script('modals.js') ?>
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('admin-plans.js') ?>
<?php $this->end('script') ?>


<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">
                <?= __(
                    'Update {0}',
                    __('Plan')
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
                            '_name' => 'admin:plans',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Plans') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __(
                            'Update {0}',
                            __('Plan')
                        ) ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create($plan, ['class' => 'card', 'id' => 'plan-form']) ?>
                    <div class="card-header">
                        <div class="card-title">
                            <?= __(
                                'Update {0} Form',
                                __('Plan')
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
                                    3, 100
                                ) ?>
                            </span>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Available units') ?></label>
                            <?= $this->Form->control('qty', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'number',
                                'min' => 0,
                            ]) ?>
                            <span class="character-length-message">
                                <?= __(
                                    INTEGER_VALUE_RANGE_MESSAGE,
                                    0, 999
                                ) ?>
                            </span>
                        </div>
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
                                            'checked' => $plan->hidden,
                                        ]) ?>
                                    </div>
                                </div>
                                <div class="pl-3"><?= __('(If the box is checked, then the plan will not be displayed in the client interface.)') ?></div>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Tax') ?></label>
                            <?= $this->Form->control('tax_id', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'options' => $taxes->map(function($tax) {
                                    return [
                                        'value' => $tax->id,
                                        'text' => sprintf('%s', $tax->name),
                                    ];
                                })
                            ]) ?>
                            <span class="character-length-message">
                                <?= __('The tax will affect all billing cycles.') ?>
                            </span>
                        </div>
                        <div class="form-group col-md-12">
                            <label for=""><?= __('Short Description') ?></label>
                            <?= $this->Form->control('short_description', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'textarea',
                                'placeholder' => __('Máximo 255 caracteres'),
                            ]) ?>
                        </div>
                        <div class="form-group col-md-12">
                            <label for=""><?= __('Description') ?></label>
                            <?= $this->Form->control('description', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'textarea',
                                'rows' => 10,
                            ]) ?>
                        </div>

                        <div class="form-group col-md-12">
                            <label for=""><?= __('Billing Cycles') ?></label>
                            <div class="table-responsive px-10">
                                <table
                                    class="table table-bordered"
                                    id="plan-billing-cycles-table"
                                >
                                    <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th><?= __('PERIOD') ?></th>
                                        <th><?= __('MONTHS') ?></th>
                                        <th style="width: 30%"><?= __('PRICE') ?></th>
                                        <th style="width: 10%;"><?= __('STATUS') ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($billingCycles as $billingCycle): ?>
                                        <tr class="<?=  $billingCycle->status ? '' : 'billing-cycle-disabled-bg' ?>" data-pbc-id="<?= $billingCycle->pbcId ?>">
                                            <td><?= $billingCycle->id ?></td>
                                            <td>
                                                <div class="">
                                                    <?= strtoupper($billingCycle->name) ?>
                                                </div>
                                            </td>
                                            <td class="position-relative">
                                                <div class=""><?= sprintf('%s %s', $billingCycle->months, __('months'))?></div>
                                            </td>
                                            <td>
                                                <div class="">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><?= $currency->symbol ?></span>
                                                        </div>
                                                        <?= $this->Form->control('plan_billing_cycles['. $billingCycle->id .'][price]', [
                                                            'templates' => ['inputContainer' => '{{content}}'],
                                                            'required' => true,
                                                            'class' => 'form-control text-right',
                                                            'label' => false,
                                                            'type' => 'number',
                                                            'disabled' => !$billingCycle->status,
                                                            'step' => 0.01,
                                                            'value' => $billingCycle->price,
                                                        ]) ?>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text"><?= $currency->code ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-center">
                                                    <label class="custom-control custom-checkbox m-0">
                                                        <?= $this->Form->checkbox('plan_billing_cycles['. $billingCycle->id .'][billing_cycle_id]', [
                                                            'hiddenField' => false,
                                                            'class' => 'custom-control-input billing-cycle-checkbox',
                                                            'value' => $billingCycle->id,
                                                            'checked' => $billingCycle->status,
                                                        ]) ?>
                                                        <span class="custom-control-label"><?= __('') ?></span>
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                    <div class="card-action w-100 text-right" style="border: none !important;">
                        <button class="btn btn-success" id="plan-edit"
                                data-pre-title="<?= __(
                                    'Are you sure to update the {0}?',
                                    __('plan')
                                ) ?>"
                                data-pre-html="<?= __(
                                    'This action will update the {0}.',
                                    __('plan')
                                ) ?>"
                                data-pre-confirm-button-text="<?= __('Yes, update!') ?>"
                                data-pre-cancel-button-text="<?= __('Cancel') ?>"
                                data-confirm-title="<?= __(
                                    'Updating {0}',
                                    __('plan')
                                ) ?>"
                                data-confirm-html="<?= __(
                                    'Updating {0}, waiting please.',
                                    __('plan')
                                ) ?>"
                        >
                            <?= __('Update') ?>
                        </button>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'admin:plans',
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
