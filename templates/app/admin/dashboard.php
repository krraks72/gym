<!-- in /templates/app/admin/dashboard.php -->

<?php
    $this->layout = 'app/admin/backoffice';
    $this->assign('csrfToken', $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')));
?>

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Dashboard</h4>
        </div>

        <?php if ($currenciesCount && $taxesCount && $documentTypesCount): ?>
            <div class="row">
                <div class="col-sm-6 col-md-3">
                    <div class="card card-stats card-round">
                        <div class="card-body ">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-primary bubble-shadow-small">
                                        <i class="fas fa-users"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ml-3 ml-sm-0">
                                    <div class="numbers">
                                        <p class="card-category"><?= __('Clients') ?></p>
                                        <h4 class="card-title">
                                            <?= $clients->count() ?>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-info bubble-shadow-small">
                                        <i class="far fa-newspaper"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ml-3 ml-sm-0">
                                    <div class="numbers">
                                        <p class="card-category"><?= __('Invoices') ?></p>
                                        <h4 class="card-title">
                                            <?= $invoices->count() ?>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-success bubble-shadow-small">
                                        <i class="far fa-chart-bar"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ml-3 ml-sm-0">
                                    <div class="numbers">
                                        <p class="card-category"><?= __('Sales') ?></p>
                                        <h4 class="card-title">
                                            <?= $totalSales ?>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-secondary bubble-shadow-small">
                                        <i class="far fa-check-circle"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ml-3 ml-sm-0">
                                    <div class="numbers">
                                        <p class="card-category"><?= __('Orders') ?></p>
                                        <h4 class="card-title">
                                            <?= $orders->count() ?>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <?php if (!$taxesCount): ?>
                    <div class="col-md-12">
                    <div class="card card-stats card-round">
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'admin:taxes',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            style="text-decoration: none;"
                        >
                            <div class="card-body ">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center icon-danger bubble-shadow-small">
                                            <i class="fas fa-percentage"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">
                                                <?= __('You need to define at least 1 tax in the tax section. Go to the tax section.') ?>
                                                <span class="font-weight-bold text-danger">Click Here</span>
                                            </p>
                                            <h4 class="card-title">
                                                <?= __('Tax not defined.') ?>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                <?php if (!$currenciesCount): ?>
                    <div class="col-md-12">
                        <div class="card card-stats card-round">
                            <a
                                href="<?= \Cake\Routing\Router::url([
                                    '_name' => 'admin:currencies',
                                    '?' => ['lang' => $lang]
                                ]) ?>"
                                style="text-decoration: none;"
                            >
                                <div class="card-body ">
                                    <div class="row align-items-center">
                                        <div class="col-icon">
                                            <div class="icon-big text-center icon-danger bubble-shadow-small">
                                                <i class="fas fa-dollar-sign"></i>
                                            </div>
                                        </div>
                                        <div class="col col-stats ml-3 ml-sm-0">
                                            <div class="numbers">
                                                <p class="card-category">
                                                    <?= __('You need to define at least 1 currency in the currency section. Go to the currency section.') ?>
                                                    <span class="font-weight-bold text-danger">Click Here</span>
                                                </p>
                                                <h4 class="card-title">
                                                    <?= __('Currency not defined.') ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (!$documentTypesCount): ?>
                    <div class="col-md-12">
                        <div class="card card-stats card-round">
                            <a
                                href="<?= \Cake\Routing\Router::url([
                                    '_name' => 'admin:documentTypes',
                                    '?' => ['lang' => $lang]
                                ]) ?>"
                                style="text-decoration: none;"
                            >
                                <div class="card-body ">
                                    <div class="row align-items-center">
                                        <div class="col-icon">
                                            <div class="icon-big text-center icon-danger bubble-shadow-small">
                                                <i class="fas fa-id-card"></i>
                                            </div>
                                        </div>
                                        <div class="col col-stats ml-3 ml-sm-0">
                                            <div class="numbers">
                                                <p class="card-category">
                                                    <?= __('You need to define at least 1 document type in the document types section. Go to the document type section.') ?>
                                                    <span class="font-weight-bold text-danger">Click Here</span>
                                                </p>
                                                <h4 class="card-title">
                                                    <?= __('Document Type not defined.') ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</div>
