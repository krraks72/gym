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

<!-- Shopping Cart Section Begin -->
<section class="cart-section cart-page spad">
    <div class="container">
        <div class="row justify-content-center mt-4">
            <div class="col-12 col-lg-10 col-xl-10">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="page-pretitle">
                            <?= __('Payments') ?>
                        </h6>
                        <h4 class="page-title">
                            <?= __('Invoice') ?>
                            <?= $invoice->invoicenum ?>
                        </h4>
                    </div>
                    <div class="col-auto">
                        <a href="#" class="btn btn-light btn-border">
                            Download
                        </a>
                        <a href="#" class="btn btn-primary ml-2">
                            Pay
                        </a>
                    </div>
                </div>
                <div class="page-divider py-4"></div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-invoice">
                            <div class="card-header">
                                <div class="invoice-header d-flex justify-content-between py-4">
                                    <h3 class="invoice-title">
                                        <?= __('Invoice') ?>
                                        -
                                        <?php
                                            $status_color = [
                                                'Paid' => '#4cd137',
                                                'Unpaid' => '#e84118',
                                                'Cancelled' => '#7f8fa6',
                                            ];
                                        ?>
                                        <span style="color: <?= $status_color[$invoice->status] ?>">
                                            <?= __($invoice->status) ?>
                                        </span>
                                    </h3>
                                    <div class="invoice-logo">
                                        <img src="/img/../external/gutim/img/logo.png" alt="company logo">
                                    </div>
                                </div>
                                <div class="invoice-desc text-right">
                                    Bandung, West Java, Indonesia<br>
                                    Fax 621113
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="separator-solid"></div>
                                <div class="row">
                                    <div class="col-md-4 info-invoice">
                                        <h5 class="sub">
                                            <?= __('Date') ?>
                                        </h5>
                                        <p><?= $invoice->date ?></p>
                                    </div>
                                    <div class="col-md-4 info-invoice">
                                        <h5 class="sub">
                                            <?= __('Invoice') ?>
                                        </h5>
                                        <p><?= $invoice->invoicenum ?></p>
                                    </div>
                                    <div class="col-md-4 info-invoice">
                                        <h5 class="sub">
                                            <?= __('Invoice To') ?>
                                        </h5>
                                        <p>
                                            <?= sprintf(
                                                '%s, %s, %s, %s',
                                                $invoice->client->fullname,
                                                $invoice->client->state,
                                                $invoice->client->city,
                                                $invoice->client->address1,
                                            ) ?>
                                        </p>
                                    </div>
                                    <div class="col-md-4 info-invoice">
                                        <h5 class="sub">
                                            <?= __('Currency') ?>
                                        </h5>
                                        <p><?= $invoice->currency->name ?> (<?= $invoice->currency->code ?>)</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="invoice-detail mt-4">
                                            <div class="invoice-top mb-4">
                                                <h4 class="title"><strong>Order summary</strong></h4>
                                            </div>
                                            <div class="invoice-item">
                                                <div class="table-responsive">
                                                    <table class="table table-striped">
                                                        <thead>
                                                        <tr>
                                                            <td><strong>Item</strong></td>
                                                            <td class="text-center"><strong>Price</strong></td>
                                                            <td class="text-center"><strong>Quantity</strong></td>
                                                            <td class="text-right"><strong>Totals</strong></td>
                                                        </tr>
                                                        </thead>
                                                        <tbody>

                                                        <?php foreach($invoice->invoice_items as $invoice_item): ?>
                                                            <tr>
                                                                <!-- Item name -->
                                                                <td>
                                                                    <?= $invoice_item->description ?>
                                                                </td>

                                                                <!-- Item subtotal price -->
                                                                <td class="text-center">
                                                                    <?= sprintf(
                                                                        '%s %.2f',
                                                                        $invoice->currency->symbol,
                                                                        $invoice_item->subtotal,
                                                                    ) ?>
                                                                </td>

                                                                <!-- Item quantity -->
                                                                <td class="text-center">1</td>

                                                                <!-- Item subtotal quantity -->
                                                                <td class="text-right">
                                                                    <?= sprintf(
                                                                        '%s %.2f',
                                                                        $invoice->currency->symbol,
                                                                        $invoice_item->subtotal,
                                                                    ) ?>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                        <tr>
                                                            <td></td>
                                                            <td></td>
                                                            <td class="text-center"><strong>Subtotal</strong></td>
                                                            <td class="text-right">
                                                                <?= sprintf(
                                                                    '%s %.2f',
                                                                    $invoice->currency->symbol,
                                                                    $invoice->subtotal,
                                                                ) ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td></td>
                                                            <td class="text-center">
                                                                <strong><?= __('Taxes') ?></strong>
                                                            </td>
                                                            <td class="text-right">
                                                                <?= sprintf(
                                                                    '%s %.2f',
                                                                    $invoice->currency->symbol,
                                                                    $invoice->taxtotal,
                                                                ) ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td></td>
                                                            <td class="text-center"><strong>Total</strong></td>
                                                            <td class="text-right">
                                                                <?= sprintf(
                                                                    '%s %.2f',
                                                                    $invoice->currency->symbol,
                                                                    $invoice->total,
                                                                ) ?>
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="separator-solid  mb-3"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="row">
                                    <div class="col-sm-7 col-md-5 mb-3 mb-md-0 transfer-to">
                                        <h5 class="sub">Bank Transfer</h5>
                                        <div class="account-transfer">
                                            <div class="d-flex justify-content-between mt-2">
                                                <span>Account Name:</span>
                                                <span>Syamsuddin</span>
                                            </div>
                                            <div class="d-flex justify-content-between mt-2">
                                                <span>Account Number:</span>
                                                <span>1234567890934</span>
                                            </div>
                                            <div class="d-flex justify-content-between mt-2">
                                                <span>Code:</span>
                                                <span>BARC0032UK</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-5 col-md-7 transfer-total text-right">
                                        <h5 class="sub mb-2">Total Amount</h5>
                                        <div class="price fs-15 txt-secondary font-weight-bold mb-2">
                                            <?= sprintf(
                                                '%s %.2f %s',
                                                $invoice->currency->symbol,
                                                $invoice->total,
                                                $invoice->currency->code,
                                            ) ?>
                                        </div>
                                        <span>Taxes Included</span>
                                    </div>
                                </div>
                                <div
                                     class="separator-solid mt-4"
                                     style="border: 1px solid rgba(51,51,51,0.1)"
                                ></div>
                                <h6 class="text-uppercase mt-4 mb-3 fw-bold">
                                    Notes
                                </h6>
                                <p class="text-muted mb-0">
                                    We really appreciate your business and if there's anything else we can do, please let us know! Also, should you need us to add VAT or anything else to this order, it's super easy since this is a template, so just ask!
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Shopping Cart Section End -->

