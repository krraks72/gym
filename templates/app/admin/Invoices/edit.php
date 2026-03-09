<!-- in /templates/app/backoffice/Invoices/edit.php -->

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
    <?= $this->Html->script('../external/azzara/js/plugin/moment/moment.min.js') ?>
    <?= $this->Html->script('../external/azzara/js/plugin/datepicker/bootstrap-datetimepicker.min.js') ?>
    <?= $this->Html->script('modals.js') ?>
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('admin-invoices.js') ?>
<?php $this->end('script') ?>


<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title"><?= __('Update Invoice') ?></h4>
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
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);"><?= __('Update Invoice') ?></a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $this->Form->create($invoice, ['class' => 'card', 'id' => 'invoice-form']) ?>
                <div class="card-header">
                    <div class="card-title"><?= __('Update Invoice Form') ?></div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for=""><?= __('Client Name') ?></label>
                                        <div class="form-control cursor-default">
                                            <?= $invoice->client->fullname ?>
                                            <?= $this->Html->link(
                                                '(#' . $invoice->client->id . ')',
                                                \Cake\Routing\Router::url([
                                                    '_name' => 'admin:clients:edit',
                                                    'id' => $invoice->client->id,
                                                    '?' => ['lang' => $lang],
                                                ])
                                            ) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""><?= __('Invoice Date') ?></label>
                                        <div class="form-control cursor-default">
                                            <?= $invoice->date ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""><?= __('Invoice Due Date') ?></label>
                                        <div class="form-control cursor-default">
                                            <?= $invoice->duedate ?? '0000-00-00' ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""><?= __('Invoice Date Paid') ?></label>
                                        <div class="form-control cursor-default">
                                            <?= $invoice->datepaid ?? '0000-00-00' ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""><?= __('Total Due') ?></label>
                                        <div class="form-control cursor-default">
                                            <?= $invoice->currency->symbol ?>
                                            <?= $invoice->total ?>
                                            <?= $invoice->currency->code ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <?php $text_color = null ?>
                                <?php if ($invoice->status == 'Paid') $text_color = 'text-success' ?>
                                <?php if ($invoice->status == 'Unpaid') $text_color = 'text-danger' ?>
                                <?php if ($invoice->status == 'Cancelled') $text_color = 'text-muted' ?>
                                <h2 class="text-center font-weight-bold <?= $text_color ?>">
                                    <?= __(sprintf('%s', $invoice->status)) ?>
                                </h2>
                                <p class="text-center mb-0"><?= $invoice->datepaid ?? '0000-00-00 00:00' ?></p>
                                <p class="text-center"><?= __('Payment Method') ?> : <?= $invoice->paymentmethod ?></p>
                                <div class="text-center"
                                     data-message='{
                                        "cancelled": {
                                            "confirmButtonText": "<?= __('Mark to Cancelled') ?>",
                                            "cancelButtonText": "<?= __('Cancel') ?>",
                                            "title": "<?= __('Are you sure mark to cancelled the invoice?') ?>",
                                            "html": "<?= __('This action mark to cancelled the invoice.') ?>",
                                            "confirm": {
                                                "title": "<?= __('Mark to cancelled') ?>",
                                                "html": "<?= __('Mark to cancelled the invoice, waiting please.') ?>"
                                            }
                                        },
                                        "unpaid": {
                                            "confirmButtonText": "<?= __('Mark to Unpaid') ?>",
                                            "cancelButtonText": "<?= __('Cancel') ?>",
                                            "title": "<?= __('Are you sure mark to unpaid the invoice?') ?>",
                                            "html": "<?= __('This action mark to unpaid the invoice.') ?>",
                                            "confirm": {
                                                "title": "<?= __('Mark to unpaid') ?>",
                                                "html": "<?= __('Mark to unpaid the invoice, waiting please.') ?>"
                                            }
                                        }
                                     }'
                                >
                                    <button class="btn btn-invoice-status" <?= $invoice->status == 'Cancelled' ? 'disabled' : '' ?> data-status="cancelled">Mark Cancelled</button>
                                    <button class="btn btn-invoice-status" <?= $invoice->status == 'Unpaid' ? 'disabled' : '' ?> data-status="unpaid">Mark Unpaid</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mt-4">
                            <h2 class="px-2">Invoice Items</h2>
                            <div class="table-responsive">
                                <table id="invoice-items-table" class="display table">
                                    <thead class="thead-light">
                                    <tr>
                                        <th style="width: 5%">ID</th>
                                        <th><?= __('DESCRIPTION') ?></th>
                                        <th style="width: 15%"><?= __('AMOUNT') ?></th>
                                        <th style="width: 10%" class="text-center"><?= __('ACTION') ?></th>
                                    </tr>
                                    </thead>
                                    <tbody
                                        data-modal='{
                                            "title": "<?= __('Are you sure to delete the invoice item?') ?>",
                                            "html": "<?= __('This action deleted the invoice item selected.') ?>",
                                            "confirmButtonText": "<?= __('Delete') ?>",
                                            "cancelButtonText": "<?= __('Cancel') ?>",
                                            "confirm": {
                                                "title": "<?= __('Deleting invoice item') ?>",
                                                "html": "<?= __('Deleting invoice item, waiting please.') ?>"
                                            }
                                        }'
                                    >
                                    <?php foreach ($invoice->invoice_items as $invoice_item): ?>
                                        <tr class="invoice-item" data-id="<?= $invoice_item->id ?>">
                                            <td>#</td>
                                            <td>
                                                <?= $this->Form->textarea('descriptions['. $invoice_item->id .']', [
                                                    'templates' => ['inputContainer' => '{{content}}'],
                                                    'required' => true,
                                                    'class' => 'form-control',
                                                    'label' => false,
                                                    'value' => $invoice_item->description,
                                                    'rows' => 1,
                                                ]) ?>
                                            </td>
                                            <td>
                                                <?= $this->Form->control('totals['. $invoice_item->id .']', [
                                                    'templates' => ['inputContainer' => '{{content}}'],
                                                    'required' => true,
                                                    'class' => 'form-control',
                                                    'label' => false,
                                                    'type' => 'number',
                                                    'step' => '0.01',
                                                    'value' => $invoice_item->amount,
                                                ]) ?>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-link btn-danger btn-lg px-3" id="delete-item">
                                                    <i class="fa fa-times-circle"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr id="cloneItemRow" class="addItemRow">
                                        <td>#</td>
                                        <td>
                                            <?= $this->Form->textarea('addDescriptions[1]', [
                                                'templates' => ['inputContainer' => '{{content}}'],
                                                'class' => 'form-control',
                                                'label' => false,
                                                'rows' => 1,
                                            ]) ?>
                                        </td>
                                        <td>
                                            <?= $this->Form->control('addAmounts[1]', [
                                                'templates' => ['inputContainer' => '{{content}}'],
                                                'class' => 'form-control',
                                                'label' => false,
                                                'type' => 'number',
                                                'step' => '0.01',
                                            ]) ?>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-link btn-success btn-lg px-3" id="add-new-item">
                                                <i class="fa fa-plus-circle"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr id="addCloneBefore">
                                        <td></td>
                                        <td class="text-right">Subtotal :</td>
                                        <td class="text-right">
                                            <?= $invoice->currency->symbol ?>
                                            <?= $invoice->subtotal ?>
                                            <?= $invoice->currency->code ?>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td class="text-right">Tax Total :</td>
                                        <td class="text-right">
                                            <?= $invoice->currency->symbol ?>
                                            <?= $invoice->taxtotal ?>
                                            <?= $invoice->currency->code ?>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td class="text-right font-weight-bold">Total :</td>
                                        <td class="text-right font-weight-bold">
                                            <?= $invoice->currency->symbol ?>
                                            <?= $invoice->total ?>
                                            <?= $invoice->currency->code ?>
                                        </td>
                                        <td></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-12 mt-4">
                            <h2 class="px-2">Transactions</h2>
                            <div class="table-responsive">
                                <table id="invoice-transaction-table" class="display table">
                                    <thead class="thead-light">
                                    <tr>
                                        <th><?= __('DATE') ?></th>
                                        <th><?= __('PAYMENT METHOD') ?></th>
                                        <th><?= __('TRANSACTION ID') ?></th>
                                        <th><?= __('AMOUNT') ?></th>
                                        <th style="width: 10%" class="text-center"><?= __('ACTION') ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>0000-00-00 00:00</td>
                                        <td>Paypal</td>
                                        <td>TRANSACTION-ID-001</td>
                                        <td>
                                            <?= $invoice->currency->symbol ?>
                                            <?= $invoice->subtotal ?>
                                            <?= $invoice->currency->code ?>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-link btn-danger btn-lg px-3" id="delete-row">
                                                <i class="fa fa-times-circle"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="card-action w-100 text-right" style="border: none !important;">
                    <button class="btn btn-success" id="invoice-edit"
                            data-modal='{
                                "title": "<?= __('Are you sure to update the invoice?') ?>",
                                "html": "<?= __('This action updated the invoice items.') ?>",
                                "confirmButtonText": "<?= __('Update') ?>",
                                "cancelButtonText": "<?= __('Cancel') ?>",
                                "confirm": {
                                    "title": "<?= __('Updating invoice') ?>",
                                    "html": "<?= __('Updating invoice, waiting please.') ?>"
                                }
                            }'
                    >
                        <?= __('Update') ?>
                    </button>
                    <a href="<?= \Cake\Routing\Router::url() ?>" class="btn btn-danger"><?= __('Cancel') ?></a>
                </div>
                <?= $this->Form->end(); ?>
            </div>
        </div>
    </div>
</div>
