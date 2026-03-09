<!-- in /templates/app/backoffice/Subscriptions/index.php -->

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
    <?= $this->Html->script('admin-subscriptions.js') ?>
<?php $this->end('script') ?>

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title"><?= __('Subscriptions') ?></h4>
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
                            '_name' => 'admin:subscriptions',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Subscriptions') ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"><?= __('Subscriptions Table') ?></h4>
<!--                            <a href="--><?php //= \Cake\Routing\Router::url(['_name' => sprintf('subscriptions:create:%s', $lang)]) ?><!--" class="btn btn-primary btn-round ml-auto">-->
<!--                                <i class="fa fa-plus"></i>-->
<!--                                --><?php //= __('Agregar nueva Orden') ?>
<!--                            </a>-->
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="table-responsive">
                            <table
                                id="subscriptions-table" class="display table table-striped table-hover"
                                data-delete-html="<?= __(
                                    'This action permanently will delete the {0}.',
                                    __('subscription')
                                ) ?>"
                                data-delete-title="<?= __(
                                    'Are you sure to delete the {0}?',
                                    __('subscription')
                                ) ?>"
                                data-delete-confirm-button-text="<?= __('Yes, delete!') ?>"
                                data-delete-cancel-button-text="<?= __('Cancel') ?>"
                            >
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th><?= __('CLIENT') ?></th>
                                    <th><?= __('PLAN') ?></th>
                                    <th><?= __('BILLING CYCLE') ?></th>
                                    <th><?= __('TOTAL') ?></th>
                                    <th><?= __('REGISTER DATE') ?></th>
                                    <th><?= __('NEXT DUE DATE') ?></th>
                                    <th class="text-center"><?= __('STATUS') ?></th>
                                    <th class="text-center" style="width: 10%"><?= __('ACTION') ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($subscriptions as $subscription): ?>
                                    <tr data-id="<?= $subscription->id ?>" data-active="<?= ($subscription->active) ? 'true' : 'false' ?>">
                                        <td>
                                            <?= $subscription->id ?>
                                        </td>
                                        <td>
                                            <?= sprintf(
                                                '%s %s',
                                                $subscription->client->firstname,
                                                $subscription->client->lastname
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= $subscription->plan_billing_cycle->plan->name ?>
                                        </td>
                                        <td>
                                            <?= $subscription->plan_billing_cycle->billing_cycle->name ?>
                                        </td>
                                        <td>
                                            <?= $subscription->order->currency->symbol ?>
                                            <?= $subscription->amount ?>
                                            <?= $subscription->order->currency->code ?>
                                        </td>
                                        <td>
                                            <?= $subscription->registerdate ?? '-' ?>
                                        </td>
                                        <td>
                                            <?= $subscription->nextduedate ?? '-' ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <?php
                                            $status = [
                                                'Active' => '<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __($subscription->status)) .'</span>',
                                                'Cancelled' => '<span class="badge badge-sm me-1 mb-1 mt-1 text-white" style="background-color: #c7c7c7">' . sprintf('%s', __($subscription->status)) .'</span>',
                                                'Pending' => '<span class="badge bg-danger badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __($subscription->status)) .'</span>',
                                            ];
                                            ?>
                                            <?= $status[$subscription->status] ?>
                                        </td>
                                        <td>
                                            <div class="form-button-action">
                                                <a
                                                    href="<?= \Cake\Routing\Router::url([
                                                        '_name' => 'admin:subscriptions:view',
                                                        'id' => $subscription->id,
                                                        '?' => ['lang' => $lang]
                                                    ]) ?>"
                                                    type="button"
                                                    class="btn btn-link btn-warning btn-lg px-3"
                                                >
                                                    <i class="fa fa-eye"></i>
                                                </a>
<!--                                                <button type="button" class="btn btn-link btn-danger btn-lg px-3" id="delete-row">-->
<!--                                                    <i class="fa fa-times"></i>-->
<!--                                                </button>-->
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
