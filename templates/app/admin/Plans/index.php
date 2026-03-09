<!-- in /templates/app/backoffice/Plans/index.php -->

<?php
    $this->layout = 'app/admin/backoffice';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<?php $this->start('css') ?>
    <?= $this->Html->css('sweetalert2/wordpress-admin-theme.css') ?>
<?php $this->end('css') ?>

<?php $this->start('script') ?>
    <?= $this->Html->script('plugins/axios/axios.min.js') ?>
    <?= $this->Html->script('plugins/sweetalert2/sweetalert2.min.js') ?>
    <?= $this->Html->script('../external/azzara/js/plugin/datatables/datatables.min.js') ?>
    <?= $this->Html->script('modals.js') ?>
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('admin-plans.js') ?>
<?php $this->end('script') ?>

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">
                <?= __('Plans') ?>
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
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">
                                <?= __('Plans Table') ?>
                            </h4>
                            <a
                                href="<?= \Cake\Routing\Router::url([
                                    '_name' => 'admin:plans:add',
                                    '?' => ['lang' => $lang]
                                ]) ?>"
                                class="btn btn-primary btn-round ml-auto"
                            >
                                <i class="fa fa-plus"></i>
                                <?= __('Add new Plan') ?>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="table-responsive">
                            <table
                                id="plans-table" class="display table table-striped table-hover"
                                data-delete-html="<?= __(
                                    'This action permanently will delete the {0}.',
                                    __('plan')
                                ) ?>"
                                data-delete-title="<?= __(
                                    'Are you sure to delete the {0}?',
                                    __('plan')
                                ) ?>"
                                data-delete-confirm-button-text="<?= __('Yes, delete!') ?>"
                                data-delete-cancel-button-text="<?= __('Cancel') ?>"
                            >
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th><?= __('NAME') ?></th>
                                    <th><?= __('AVAILABLE UNITS') ?></th>
                                    <th class="text-center"><?= __('VISIBLE') ?></th>
                                    <th class="text-center" style="width: 10%"><?= __('ACTION') ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($plans as $plan): ?>
                                <tr data-id="<?= $plan->id ?>" data-hidden="<?= ($plan->hidden) ? 'true' : 'false' ?>">
                                    <td>
<!--                                        --><?php //= $this->Html->link($plan->id, \Cake\Routing\Router::url(['_name' => sprintf('plan:%s', $lang), 'id' => $plan->id])) ?>

                                        <?= $this->Html->link(
                                            $plan->id,
                                            \Cake\Routing\Router::url([
                                                '_name' => 'admin:plans:view',
                                                'id' => $plan->id,
                                                '?' => ['lang' => $lang]
                                            ])
                                        ) ?>
                                    </td>
                                    <td>
                                        <?= $plan->name ?>
                                    </td>
                                    <td>
                                        <?= $plan->qty ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?php
                                        $status = [
                                            'visible' => '<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __('Visible')) .'</span>',
                                            'hidden' => '<span class="badge badge-sm me-1 mb-1 mt-1 text-white" style="background-color: #c7c7c7">' . sprintf('%s', __('Hidden')) .'</span>',
                                        ];
                                        ?>
                                        <?= $plan->hidden ? $status['hidden'] : $status['visible'] ?>
                                    </td>
                                    <td>
                                        <div class="form-button-action">
                                            <button type="button" class="btn btn-link btn-warning btn-lg px-3" id="plan-lock"

                                                    data-delete-html="<?= __(
                                                        'This action permanently will delete the {0}.',
                                                        __('plan')
                                                    ) ?>"
                                                    data-delete-title="<?= __(
                                                        'Are you sure to delete the {0}?',
                                                        __('plan')
                                                    ) ?>"
                                                    data-delete-confirm-button-text="<?= __('Yes, delete!') ?>"
                                                    data-delete-cancel-button-text="<?= __('Cancel') ?>"

                                                    data-lock-pre-title="<?= __('Are you sure you want to hidden the plan?') ?>"
                                                    data-unlock-pre-title="<?= __('Are you sure you want to make the plan visible?') ?>"

                                                    data-lock-pre-html="<?= __('This action will hide the plan and will not be displayed in the system.') ?>"
                                                    data-unlock-pre-html="<?= __('This action will make the plan visible and will be displayed in the system.') ?>"

                                                    data-lock-pre-confirm-button-text="<?= __('Yes, hidden!') ?>"
                                                    data-unlock-pre-confirm-button-text="<?= __('Yes, visible!') ?>"

                                                    data-lock-pre-cancel-button-text="<?= __('Cancel') ?>"

                                                    data-lock-status="<?= __('Hidden') ?>"
                                                    data-unlock-status="<?= __('Visible') ?>"

                                            >
                                                <i class="fa fa-lock"></i>
                                            </button>
                                            <a
                                                href="<?= \Cake\Routing\Router::url([
                                                    '_name' => 'admin:plans:edit:courses',
                                                    'id' => $plan->id,
                                                    '?' => ['lang' => $lang]
                                                ]) ?>"
                                                type="button"
                                                class="btn btn-link btn-success btn-lg px-3"
                                            >
                                                <i class="fas fa-shapes"></i>
                                            </a>
                                            <a
                                                href="<?= \Cake\Routing\Router::url([
                                                    '_name' => 'admin:plans:edit',
                                                    'id' => $plan->id,
                                                    '?' => ['lang' => $lang]
                                                ]) ?>"
                                                type="button" class="btn btn-link btn-primary btn-lg px-3">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-link btn-danger btn-lg px-3" id="delete-row">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
