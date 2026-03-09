<!-- in /templates/app/backoffice/Roles/add.php -->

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
    <?= $this->Html->script('pageinfo.js') ?>
    <?= $this->Html->script('admin.role.js') ?>
<?php $this->end('script') ?>

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">
                <?= __(
                    'Update {0}',
                    __('Role')
                ) ?>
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
                    <a
                        href="<?= \Cake\Routing\Router::url([
                            '_name' => 'admin:roles',
                            '?' => ['lang' => $lang]
                        ]) ?>"
                    >
                        <?= __('Roles') ?>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0);">
                        <?= __(
                            'Update {0}',
                            __('Role')
                        ) ?>
                    </a>
                </li>
            </ul>
        </div>

        <?= $this->Form->create($role, ['id' => 'role-form']) ?>
        <div class="row">
            <div class="col-md-12">
                <div class="card" id="create-role-form">
                    <div class="card-header">
                        <div class="card-title">
                            <?= __(
                                'Update {0} Form',
                                __('Role')
                            ) ?>
                        </div>
                    </div>
                    <div class="card-body row">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="form-group col-md-12">
                            <label for=""><?= __('Name') ?></label>
                            <?= $this->Form->control('name', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'text',
                                'value' => $role->name,
                            ]) ?>
                        </div>
                        <div class="form-group col-md-12">
                            <label for=""><?= __('Description') ?></label>
                            <?= $this->Form->control('description', [
                                'templates' => ['inputContainer' => '{{content}}'],
                                'required' => true,
                                'class' => 'form-control',
                                'label' => false,
                                'type' => 'textarea',
                                'placeholder' => __('Short description, max 200 characters.'),
                                'value' => $role->description,
                            ]) ?>
                        </div>
                    </div>
                    <div class="card-action w-100 text-right" style="border: none !important;"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title"><?= __('Role Permissions') ?></div>
                    </div>
                    <div class="card-body">
                        <div class="row mt-4">
                            <?php foreach ($items as $key => $value): ?>
                                <div class="col-xl-2 col-md-2 col-sm-4 col-6 mb-4">
                                    <div class="form-group m-0">
                                        <div class="form-label"><?= ucwords(__(sprintf('%s', $key))) ?></div>
                                        <div class="custom-controls-stacked">

                                            <?php if (isset($value['create'])):?>
                                            <label class="custom-control custom-checkbox">
                                                <?= $this->Form->checkbox('role_permissions[].permission_id', [
                                                    'hiddenField' => false,
                                                    'class' => 'custom-control-input role-checkbox',
                                                    'value' => $value['create']['value'],
                                                    'data-type' => 'create',
                                                    'disabled' => true,
                                                    'checked' => ($value['create']['checked']),
                                                ]) ?>
                                                <span class="custom-control-label"><?= __('Create') ?></span>
                                            </label>
                                            <?php endif; ?>

                                            <?php if (isset($value['read'])):?>
                                            <label class="custom-control custom-checkbox">
                                                <?= $this->Form->checkbox('role_permissions[].permission_id', [
                                                    'hiddenField' => false,
                                                    'class' => 'custom-control-input role-checkbox',
                                                    'value' => $value['read']['value'],
                                                    'data-type' => 'read',
                                                    'checked' => ($value['read']['checked']),
                                                ]) ?>
                                                <span class="custom-control-label"><?= __('Read') ?></span>
                                            </label>
                                            <?php endif; ?>

                                            <?php if (isset($value['update'])):?>
                                            <label class="custom-control custom-checkbox">
                                                <?= $this->Form->checkbox('role_permissions[].permission_id', [
                                                    'hiddenField' => false,
                                                    'class' => 'custom-control-input role-checkbox',
                                                    'value' => $value['update']['value'],
                                                    'data-type' => 'update',
                                                    'disabled' => true,
                                                    'checked' => ($value['update']['checked']),
                                                ]) ?>
                                                <span class="custom-control-label"><?= __('Update') ?></span>
                                            </label>
                                            <?php endif; ?>

                                            <?php if (isset($value['delete'])):?>
                                            <label class="custom-control custom-checkbox">
                                                <?= $this->Form->checkbox('role_permissions[].permission_id', [
                                                    'hiddenField' => false,
                                                    'class' => 'custom-control-input role-checkbox',
                                                    'value' => $value['delete']['value'],
                                                    'data-type' => 'delete',
                                                    'disabled' => true,
                                                    'checked' => ($value['delete']['checked']),
                                                ]) ?>
                                                <span class="custom-control-label"><?= __('Delete') ?></span>
                                            </label>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="card-action w-100 text-right" style="border: none !important;">
                        <button class="btn btn-success" id="role-edit"
                                data-pre-title="<?= __(
                                    'Are you sure to update the {0}?',
                                    __('role')
                                ) ?>"
                                data-pre-html="<?= __(
                                    'This action will update the {0}.',
                                    __('role')
                                ) ?>"
                                data-pre-confirm-button-text="<?= __('Yes, update!') ?>"
                                data-pre-cancel-button-text="<?= __('Cancel') ?>"
                                data-confirm-title="<?= __(
                                    'Updating {0}',
                                    __('role')
                                ) ?>"
                                data-confirm-html="<?= __(
                                    'Updating {0}, waiting please.',
                                    __('role')
                                ) ?>"
                        >
                            <?= __('Update') ?>
                        </button>
                        <a
                            href="<?= \Cake\Routing\Router::url([
                                '_name' => 'admin:roles',
                                '?' => ['lang' => $lang]
                            ]) ?>"
                            class="btn btn-danger"
                        >
                            <?= __('Cancel') ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?= $this->Form->end(); ?>

    </div>
</div>
