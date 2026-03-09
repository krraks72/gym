<!-- in /templates/app/admin/DocumentTypes/index.php -->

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
    <?= $this->Html->script('admin-document-types.js') ?>
<?php $this->end('script') ?>

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title"><?= __('Document Types') ?></h4>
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
                            '_name' => 'admin:users',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Users') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __('Document Types') ?>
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
                                <?= __('Document Types Table') ?>
                            </h4>
                            <a
                                href="<?= \Cake\Routing\Router::url([
                                    '_name' => 'admin:documentTypes:add',
                                    '?' => ['lang' => $lang]
                                ]) ?>"
                                class="btn btn-primary btn-round ml-auto"
                            >
                                <i class="fa fa-plus"></i>
                                <?= __('Add new Document Type') ?>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="table-responsive">
                            <table
                                id="document-types-table" class="display table table-striped table-hover"
                                data-delete-title="<?= __(
                                    'Are you sure to delete the {0}?',
                                    __('document type')
                                ) ?>"
                                data-delete-html="<?= __(
                                    'This action permanently will delete the {0}.',
                                    __('document type')
                                ) ?>"
                                data-delete-confirm-button-text="<?= __('Yes, delete!') ?>"
                                data-delete-cancel-button-text="<?= __('Cancel') ?>"
                            >
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th><?= __('NAME') ?></th>
                                    <th><?= __('INITIALS') ?></th>
                                    <th><?= __('CREATED') ?></th>
                                    <th class="text-center" style="width: 10%"><?= __('ACTION') ?></th>
                                </tr>
                                </thead>
                                <tbody>

                                <?php foreach ($documentTypes as $documentType): ?>
                                    <tr data-id="<?= $documentType->id ?>">
                                        <td>
                                            <?= $documentType->id ?>
                                        </td>
                                        <td class="text-monospace">
                                            <?= strtoupper($documentType->name) ?>
                                        </td>
                                        <td>
                                            <?= $documentType->initials ?>
                                        </td>
                                        <td style="font-family: monospace; letter-spacing: 1px;">
                                            <?= $documentType->created ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="form-button-action">
                                                <a
                                                    href="<?= \Cake\Routing\Router::url([
                                                        '_name' => 'admin:documentTypes:edit',
                                                        'lang' => ['lang' => $lang],
                                                        'id' => $documentType->id
                                                    ]) ?>"
                                                    class="btn btn-link btn-primary btn-lg px-3"
                                                    type="button"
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
