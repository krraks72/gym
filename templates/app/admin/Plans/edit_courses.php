<!-- in /templates/app/backoffice/Plans/edit_courses.php -->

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
    <?= $this->Html->script('plugins/select2/select2.min.js') ?>
    <?= $this->Html->script('plugins/sweetalert2/sweetalert2.min.js') ?>
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('admin-plans.js') ?>
<?php $this->end('script') ?>


<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">
                <?= __('Update Plan Courses') ?>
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
                        ])
                        ?>"
                    >
                        <?= __('Plans') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __('Update Plan Courses') ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create($plan, ['class' => 'card', 'id' => 'plan-courses-form']) ?>
                    <div class="card-header">
                        <div class="card-title">
                            <?= __('Update Plan Courses Form') ?>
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
                                'disabled' => true,
                                'min' => 3,
                            ]) ?>
                            <span class="character-length-message">
                                <?= __(
                                    CHARACTER_LENGTH_BETWEEN_MESSAGE,
                                    3, 100
                                ) ?>
                            </span>
                        </div>
                        <div class="form-group col-md-6">
                            <label for=""><?= __('Available Units') ?></label>
                            <?= $this->Form->control('stock', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'number',
                                'disabled' => true,
                                'value' => $plan->qty,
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
                                            'disabled' => true,
                                        ]) ?>
                                    </div>
                                </div>
                                <div class="pl-3">
                                    <?= __('(If the box is checked, then the plan will not be displayed in the client interface.)') ?>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <label for=""><?= __('Billing Cycles') ?></label>
                            <div class="table-responsive px-10">
                                <table
                                    class="table table-bordered"
                                    id="plan-billing-cycles-add-courses-table"
                                >
                                    <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th><?= __('PERIOD') ?></th>
                                        <th><?= __('MONTHS') ?></th>
                                        <th style="width: 30%"><?= __('PRICE') ?></th>
                                        <th style="width: 30%"><?= __('CLASSES') ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($plan->plan_billing_cycles as $planBillingCycle): ?>
                                        <tr class="">
                                            <td><?= $planBillingCycle->id ?></td>
                                            <td>
                                                <div class="">
                                                    <?= strtoupper($planBillingCycle->billing_cycle->name) ?>
                                                </div>
                                            </td>
                                            <td class="position-relative">
                                                <div class="">
                                                    <?= sprintf(
                                                        '%s %s',
                                                        $planBillingCycle->billing_cycle->months,
                                                        __('months')
                                                    )?>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <?= $this->GymCurrency->symbolicFormat($planBillingCycle->price) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <select class="plan-courses-multiple"
                                                        name="plan_billing_cycle_courses[<?= $planBillingCycle->id ?>][course_ids][]"
                                                        multiple="multiple"
                                                        style="width: 100%"
                                                >
                                                    <?php foreach ($courses as $course): ?>
                                                        <?php $status = false; ?>
                                                        <?php foreach ($planBillingCycle->plan_billing_cycle_courses as $pbcc):
                                                            if ($pbcc->course_id != $course->id) continue;
                                                            $status = true;
                                                            break;
                                                        endforeach;?>
                                                        <option
                                                            <?= $status ? 'selected' : '' ?>
                                                            value=<?= $course->id ?>
                                                        >
                                                            <?= $course->name ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                    <div class="card-action w-100 text-right" style="border: none !important;">
                        <button class="btn btn-success" id="plan-courses-edit"
                                data-pre-title="<?= __(
                                    'Are you sure to update the {0}?',
                                    __('plan courses')
                                ) ?>"
                                data-pre-html="<?= __(
                                    'This action will update the {0}.',
                                    __('plan courses')
                                ) ?>"
                                data-pre-confirm-button-text="<?= __('Yes, update!') ?>"
                                data-pre-cancel-button-text="<?= __('Cancel') ?>"
                                data-confirm-title="<?= __(
                                    'Updating {0}',
                                    __('plan courses')
                                ) ?>"
                                data-confirm-html="<?= __(
                                    'Updating {0}, waiting please.',
                                    __('plan courses')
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
