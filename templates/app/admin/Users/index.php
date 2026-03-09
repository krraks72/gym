<!-- in /templates/app/admin/Users/index.php -->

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
    <?= $this->Html->script('admin.user.js') ?>
<?php $this->end('script') ?>

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title"><?= __('Users') ?></h4>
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
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"><?= __('Users Table') ?></h4>
                            <a
                                href="<?= \Cake\Routing\Router::url([
                                    '_name' => 'admin:users:add',
                                    '?' => ['lang' => $lang]
                                ]) ?>"
                                class="btn btn-primary btn-round ml-auto"
                            >
                                <i class="fa fa-plus"></i>
                                <?= __('Add new User') ?>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <?= $this->Flash->render() ?>
                        </div>
                        <div class="table-responsive">
                            <table
                                id="users-table" class="display table table-striped table-hover"
                                data-delete-html="<?= __(
                                    'This action permanently will delete the {0}.',
                                    __('user')
                                ) ?>"
                                data-delete-title="<?= __(
                                    'Are you sure to delete the {0}?',
                                    __('user')
                                ) ?>"
                                data-delete-confirm-button-text="<?= __('Yes, delete!') ?>"
                                data-delete-cancel-button-text="<?= __('Cancel') ?>"

                                data-lock-pre-title="<?= __('Are you sure you want to block the user?') ?>"
                                data-unlock-pre-title="<?= __('Are you sure you want to unblock the user?') ?>"

                                data-lock-pre-html="<?= __('This action will lock the user, and they will not be allowed to log in to the system.') ?>"
                                data-unlock-pre-html="<?= __('This action will unblock the user, and they will be allowed to log in to the system.') ?>"

                                data-lock-pre-confirm-button-text="<?= __('Yes, locked.') ?>"
                                data-unlock-pre-confirm-button-text="<?= __('Yes, unlocked.') ?>"

                                data-lock-pre-cancel-button-text="<?= __('Cancel') ?>"

                                data-lock-status="<?= __('Locked') ?>"
                                data-unlock-status="<?= __('Unlocked') ?>"
                            >
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th><?= __('NAME') ?></th>
                                    <th><?= __('EMAIL') ?></th>
                                    <th><?= __('ROL') ?></th>
                                    <th class="text-center"><?= __('STATUS') ?></th>
                                    <th class="text-center" style="width: 10%"><?= __('ACTION') ?></th>
                                </tr>
                                </thead>
                                <tbody>

                                <?php foreach ($users as $user): ?>
                                <tr data-id="<?= $user->id ?>" data-active="<?= ($user->active) ? 'true' : 'false' ?>">
                                    <td>
                                        <?= $user->id ?>
                                    </td>
                                    <td>
                                        <?= sprintf('%s %s', $user->firstname, $user->lastname) ?>
                                    </td>
                                    <td>
                                        <?= $user->email ?>
                                    </td>
                                    <td style="font-family: monospace; letter-spacing: 1px;">
                                        <?= strtoupper($user->role->name) ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?=
                                        $status = ($user->active === true) ?
                                            '<span class="badge bg-success badge-sm me-1 mb-1 mt-1 text-white">'. __('Unlocked') .'</span>'
                                            :
                                            '<span class="badge bg-danger badge-sm me-1 mb-1 mt-1 text-white">'. __('Locked') .'</span>';
                                        h($status)
                                        ?>
                                    </td>
                                    <td>
                                        <div class="form-button-action">
                                            <button type="button" class="btn btn-link btn-warning btn-lg px-3" id="user-lock"

                                            >
                                                <i class="fa fa-lock"></i>
                                            </button>
                                            <button type="button" class="btn btn-link btn-success btn-lg  px-3 d-none">
                                                <i class="fa fa-unlock"></i>
                                            </button>
                                            <a
                                                href="<?= \Cake\Routing\Router::url([
                                                    '_name' => 'admin:users:edit',
                                                    'id' => $user->id,
                                                    '?' => ['lang' => $lang],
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
