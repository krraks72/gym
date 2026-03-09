<!-- in /templates/app/backoffice/Invoices/index.php -->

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
    <?= $this->Html->script('admin-invoices.js') ?>
<?php $this->end('script') ?>

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title"><?= __('Invoices') ?></h4>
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
                            '_name' => 'admin:invoices',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Invoices') ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"><?= __('Invoices Table') ?></h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="table-responsive">
                            <table
                                id="invoices-table" class="display table table-striped table-hover"
                                data-delete-html="<?= __(
                                    'This action permanently will delete the {0}.',
                                    __('invoice')
                                ) ?>"
                                data-delete-title="<?= __(
                                    'Are you sure to delete the {0}?',
                                    __('invoice')
                                ) ?>"
                                data-delete-confirm-button-text="<?= __('Yes, delete!') ?>"
                                data-delete-cancel-button-text="<?= __('Cancel') ?>"
                            >
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th><?= __('INVOICE') ?></th>
                                    <th><?= __('CLIENT') ?></th>
                                    <th><?= __('INVOICE DATE') ?></th>
                                    <th><?= __('EXPIRY DATE') ?></th>
                                    <th><?= __('TOTAL') ?></th>
                                    <th><?= __('PAYMENT METHOD') ?></th>
                                    <th class="text-center"><?= __('STATUS') ?></th>
                                    <th class="text-center" style="width: 10%"><?= __('ACTION') ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($invoices as $invoice): ?>
                                    <tr data-id="<?= $invoice->id ?>" data-active="<?= ($invoice->active) ? 'true' : 'false' ?>">
                                        <td>
                                            <?= $invoice->id ?>
                                        </td>
                                        <td>
                                            <?= $invoice->invoicenum ?>
                                        </td>
                                        <td>
                                            <?= $invoice->client->fullname ?>
                                        </td>
                                        <td>
                                            <?= $invoice->date ?? '-' ?>
                                        </td>
                                        <td>
                                            <?= $invoice->duedate ?? '-' ?>
                                        </td>
                                        <td>
                                            <?= $invoice->currency->symbol ?>
                                            <?= $invoice->total ?>
                                            <?= $invoice->currency->code ?>
                                        </td>
                                        <td>
                                            <?= $invoice->paymentmethod ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <?php
                                            $status = [
                                                'Paid' => '<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __($invoice->status)) .'</span>',
                                                'Cancelled' => '<span class="badge badge-sm me-1 mb-1 mt-1 text-white" style="background-color: #c7c7c7">' . sprintf('%s', __($invoice->status)) .'</span>',
                                                'Unpaid' => '<span class="badge bg-danger badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __($invoice->status)) .'</span>',
                                            ];
                                            ?>
                                            <?= $status[$invoice->status] ?>
                                        </td>
                                        <td>
                                            <div class="form-button-action">
                                                <a
                                                    href="<?= \Cake\Routing\Router::url([
                                                        '_name' => 'admin:invoices:view',
                                                        'id' => $invoice->id,
                                                        '?' => ['lang' => $lang]
                                                    ]) ?>"
                                                    type="button"
                                                    class="btn btn-link btn-warning btn-lg px-3"
                                                >
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a
                                                    href="<?= \Cake\Routing\Router::url([
                                                        '_name' => 'admin:invoices:updateToPaid',
                                                        'id' => $invoice->id,
                                                        '?' => ['lang' => $lang]
                                                    ]) ?>"
                                                    type="button"
                                                    class="btn btn-link btn-success btn-lg px-3"
                                                    id="invoice-to-paid"
                                                >
                                                    <i class="fas fa-file-invoice-dollar"></i>
                                                </a>
<!--                                                <a-->
<!--                                                    href="--><?php //= \Cake\Routing\Router::url([
//                                                        '_name' => 'admin:invoices:edit',
//                                                        'id' => $invoice->id,
//                                                        '?' => ['lang' => $lang]
//                                                    ]) ?><!--"-->
<!--                                                    type="button"-->
<!--                                                    class="btn btn-link btn-primary btn-lg px-3"-->
<!--                                                >-->
<!--                                                    <i class="fa fa-edit"></i>-->
<!--                                                </a>-->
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
