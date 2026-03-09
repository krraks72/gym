<!-- in /templates/app/admin/Payments/Taxes/index.php -->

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
    <?= $this->Html->script('admin-taxes.js') ?>
<?php $this->end('script') ?>

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title"><?= __('Taxes') ?></h4>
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
                            '_name' => 'admin:taxes',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Taxes') ?>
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
                                <?= __('Taxes Table') ?>
                            </h4>
                            <a
                                href="<?= \Cake\Routing\Router::url([
                                    '_name' => 'admin:taxes:add',
                                    '?' => ['lang' => $lang]
                                ]) ?>"
                                class="btn btn-primary btn-round ml-auto"
                            >
                                <i class="fa fa-plus"></i>
                                <?= __('Add new Tax') ?>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="table-responsive">
                            <table
                                id="taxes-table" class="display table table-striped table-hover"
                                data-delete-html="<?= __(
                                    'This action permanently will delete the {0}.',
                                    __('tax')
                                ) ?>"
                                data-delete-title="<?= __(
                                    'Are you sure to delete the {0}?',
                                    __('tax')
                                ) ?>"
                                data-delete-confirm-button-text="<?= __('Yes, delete!') ?>"
                                data-delete-cancel-button-text="<?= __('Cancel') ?>"
                            >
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th><?= __('NAME') ?></th>
                                    <th><?= __('ABBREVIATION') ?></th>
                                    <th class="text-center"><?= __('Fee') ?></th>
                                    <th><?= __('COUNTRY') ?></th>
                                    <th><?= __('CREATED') ?></th>
                                    <th class="text-center"><?= __('STATUS') ?></th>
                                    <th class="text-center" style="width: 10%"><?= __('ACTION') ?></th>
                                </tr>
                                </thead>
                                <tbody>

                                <?php foreach ($taxes as $tax): ?>
                                <tr data-id="<?= $tax->id ?>">
                                    <td>
                                        <?= $tax->id ?>
                                    </td>
                                    <td>
                                        <?= $tax->name ?>
                                    </td>
                                    <td>
                                        <?= $tax->abbreviation ?>
                                    </td>
                                    <td class="text-right">
                                        <?= $tax->fee ?> %
                                    </td>
                                    <td>
                                        <?= $tax->country ?>
                                    </td>
                                    <td>
                                        <?= $tax->created ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?php
                                            $status = [
                                                'active' => '<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __('Activate')) .'</span>',
                                                'deactivate' => '<span class="badge bg-danger badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __('Deactivate')) .'</span>',
                                            ];
                                        ?>
                                        <?= $tax->status ? $status['active'] : $status['deactivate'] ?>
                                    </td>
                                    <td>
                                        <div class="form-button-action">
                                            <a
                                                href="<?= \Cake\Routing\Router::url([
                                                    '_name' => 'admin:taxes:edit',
                                                    'id' => $tax->id,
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
