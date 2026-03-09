<!-- in /templates/app/backoffice/Inscriptions/index.php -->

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
    <?= $this->Html->script('admin-inscriptions.js') ?>
<?php $this->end('script') ?>

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title"><?= __('Inscriptions') ?></h4>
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
                            '_name' => 'admin:inscriptions',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Inscriptions') ?>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"><?= __('Inscriptions Table') ?></h4>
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
                                id="inscriptions-table" class="display table table-striped table-hover"
                                data-delete-html="<?= __(
                                    'This action permanently will delete the {0}.',
                                    __('inscription')
                                ) ?>"
                                data-delete-title="<?= __(
                                    'Are you sure to delete the {0}?',
                                    __('inscription')
                                ) ?>"
                                data-delete-confirm-button-text="<?= __('Yes, delete!') ?>"
                                data-delete-cancel-button-text="<?= __('Cancel') ?>"
                            >
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th><?= __('CLIENT') ?></th>
                                    <th><?= __('COURSE') ?></th>
                                    <th><?= __('TOTAL') ?></th>
                                    <th><?= __('REGISTER DATE') ?></th>
                                    <th><?= __('EXPIRATION DATE') ?></th>
                                    <th class="text-center"><?= __('STATUS') ?></th>
                                    <th class="text-center" style="width: 10%"><?= __('ACTION') ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($inscriptions as $inscription): ?>
                                    <tr data-id="<?= $inscription->id ?>" data-active="<?= ($inscription->active) ? 'true' : 'false' ?>">
                                        <td>
                                            <?= $inscription->id ?>
                                        </td>
                                        <td>
                                            <?= sprintf(
                                                '%s %s',
                                                $inscription->client->firstname,
                                                $inscription->client->lastname
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= $inscription->course->name ?>
                                        </td>
                                        <td>
                                            <?= $inscription->order->currency->symbol ?>
                                            <?= $inscription->course->total ?>
                                            <?= $inscription->order->currency->code ?>
                                        </td>
                                        <td>
                                            <?= $inscription->registerdate ?? '-' ?>
                                        </td>
                                        <td>
                                            <?= $inscription->course->end_date ?? '-' ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <?php
                                            $status = [
                                                'Active' => '<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __($inscription->status)) .'</span>',
                                                'Cancelled' => '<span class="badge badge-sm me-1 mb-1 mt-1 text-white" style="background-color: #c7c7c7">' . sprintf('%s', __($inscription->status)) .'</span>',
                                                'Pending' => '<span class="badge bg-danger badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __($inscription->status)) .'</span>',
                                            ];
                                            ?>
                                            <?= $status[$inscription->status] ?>
                                        </td>
                                        <td>
                                            <div class="form-button-action">
                                                <a
                                                    href="<?= \Cake\Routing\Router::url([
                                                        '_name' => 'admin:inscriptions:view',
                                                        'id' => $inscription->id,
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
