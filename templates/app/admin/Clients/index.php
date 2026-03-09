<!-- in /templates/app/backoffice/Clients/index.php -->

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
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('modals.js') ?>
    <?= $this->Html->script('admin-clients.js') ?>
<?php $this->end('script') ?>

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">
                <?= __('Clients') ?>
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
                            '_name' => 'admin:clients',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Clients') ?>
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
                                <?= __(
                                    '{0} Table',
                                    __('Clients')
                                ) ?>
                            </h4>
                            <a
                                href="<?= \Cake\Routing\Router::url([
                                    '_name' => 'admin:clients:add',
                                    '?' => ['lang' => $lang]
                                ]) ?>"
                                class="btn btn-primary btn-round ml-auto"
                            >
                                <i class="fa fa-plus"></i>
                                <?= __('Add new Client') ?>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="table-responsive">
                            <table
                                id="clients-table" class="display table table-striped table-hover"
                                data-delete-html="<?= __(
                                    'This action permanently will delete the {0}.',
                                    __('client')
                                ) ?>"
                                data-delete-title="<?= __(
                                    'Are you sure to delete the {0}?',
                                    __('client')
                                ) ?>"
                                data-delete-confirm-button-text="<?= __('Yes, delete!') ?>"
                                data-delete-cancel-button-text="<?= __('Cancel') ?>"
                            >
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th><?= __('NAME') ?></th>
                                    <th><?= __('EMAIL') ?></th>
                                    <th><?= __('PHONE') ?></th>
                                    <th><?= __('CREATED') ?></th>
                                    <th class="text-center"><?= __('VERIFIED') ?></th>
                                    <th class="text-center"><?= __('STATUS') ?></th>
                                    <th class="text-center" style="width: 10%"><?= __('ACTION') ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($clients as $client): ?>
                                    <tr data-id="<?= $client->id ?>" data-active="<?= ($client->active) ? 'true' : 'false' ?>">
                                    <td>
                                        <?= $client->id ?>
                                    </td>
                                    <td>
                                        <?= sprintf('%s %s', $client->firstname, $client->lastname) ?>
                                    </td>
                                    <td>
                                        <?= $client->email ?>
                                    </td>
                                    <td style="font-family: monospace; letter-spacing: 1px;">
                                        <?= $client->phonenumber ?>
                                    </td>
                                    <td>
                                        <?= $client->created ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?php
                                        $status = [
                                            1 => '<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">Verified</span>',
                                            0 => '<span class="badge bg-danger badge-sm me-1 mb-1 mt-1 text-white">Unverified</span>',
                                        ];
                                        ?>
                                        <?= $status[$client->email_verified] ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?php
                                            $status = [
                                                'Active' => '<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">'. sprintf('%s', __($client->status)) .'</span>',
                                                'Inactive' => '<span class="badge badge-sm me-1 mb-1 mt-1 text-white" style="background-color: #c7c7c7">' . sprintf('%s', __($client->status)) .'</span>',
                                            ];
                                        ?>
                                        <?= $status[$client->status] ?>
                                    </td>
                                    <td>
                                        <div class="form-button-action">
                                            <a
                                                href="<?= \Cake\Routing\Router::url([
                                                    '_name' => 'admin:clients:edit',
                                                    'id' => $client->id,
                                                    '?' => ['lang' => $lang]
                                                ]) ?>"
                                                type="button"
                                                class="btn btn-link btn-primary btn-lg px-3"
                                            >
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
