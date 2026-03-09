<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use App\Model\Table\PermissionsTable;
use App\Model\Table\RolePermissionsTable;
use Authorization\Exception\AuthorizationRequiredException;
use Cake\Datasource\ConnectionManager;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Http\Exception\NotFoundException;

/**
 * Roles Controller
 *
 * @property \App\Model\Table\RolesTable $Roles
 * @method \App\Model\Entity\Role[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class RolesController extends AppController
{
    protected $session;
    protected $user;
    protected $Permissions;
    protected $RolePermissions;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTemplatePath('app/admin/Roles');
        $this->Permissions = new PermissionsTable();
        $this->RolePermissions = new RolePermissionsTable();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $role = $this->Roles->newEmptyEntity();
        $this->Authorization->authorize($role);
        $roles = $this->Roles->find();
        $this->set(compact('roles'));
    }

    /**
     * View method
     *
     * @param string|null $id Role id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        // todo - code here
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $role = $this->Roles->newEmptyEntity();

        $this->Authorization->authorize($role);

        if ($this->request->is('post'))
        {
            $data = $this->request->getData();
            $role = $this->Roles->patchEntity($role, $data);
            $role_name_exists = $this->Roles->find()
                ->where(['name' => $data['name']])
                ->first();

            if ($role_name_exists)
            {
                $this->Flash->adminError(__(ROLE_NAME_EXISTS_MESSAGE));
                return $this->redirect($this->referer());
            }

            if ($this->Roles->save($role))
            {
                $this->Flash->adminSuccess(__(
                    'The {0} {1} has been created.',
                    __('role'),
                    strtoupper($data['name'])
                ));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->adminError(__(
                'The {0} could not be created. Please try again.',
                __('role')
            ));
            return $this->redirect($this->referer());
        }

        $permissions = $this->Permissions->find()->all();
        $items = [];
        foreach ($permissions as $permission)
        {
            $parts = explode('_', $permission->name);
            if (!isset($items[$parts[1]]))
            {
                $items[$parts[1]] = [];
            }
            $items[$parts[1]][$parts[0]] = $permission->id;
        }

        $this->set(compact('role', 'items'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Role id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $role = $this->Roles->find()
            ->where(['id' => $id])
            ->contain(['Users'])
            ->first();
        $role = $role ?? $this->Roles->newEmptyEntity();

        $role = $this->getEntityOrResponse($role, 'edit', __('role'));
        if ($role instanceof \Cake\Http\Response)
        {
            return $role;
        }

        if ($this->request->is(['PATCH', 'POST', 'PUT']))
        {
            $connection = ConnectionManager::get(DATA_SOURCE_DEFAULT);
            $connection->begin();

            try {
                $data = $this->request->getData();
                $data['name'] = strtolower($data['name']);
                $role = $this->Roles->patchEntity($role, $data);
                $this->RolePermissions->deleteAll(['role_id' => $id]);

                if (!$this->Roles->save($role))
                {
                    $this->Flash->adminError(__(
                        'The {0} could not be updated. Please try again.',
                        __('role')
                    ));
                    return $this->JsonResponse->success();
                }

                $connection->commit();

                $this->Flash->adminSuccess(__(
                    'The {0} has been updated.',
                    __('role')
                ));
                return $this->JsonResponse->success();

            } catch (\Exception $e) {
                $connection->rollback();
                $this->Flash->adminError(__('Oops, unexpected error!'));
                return $this->JsonResponse->success();
            }
        }

        $permissions = $this->Permissions->find()->all();
        $items = [];
        foreach ($permissions as $permission)
        {
            $parts = explode('_', $permission->name);
            if (!isset($items[$parts[1]]))
            {
                $items[$parts[1]] = [];
            }
            $items[$parts[1]][$parts[0]]['value'] = $permission->id;

            $permissionChecked = $this->RolePermissions->find()
                ->where([
                    'role_id' => $role->id,
                    'permission_id' => $permission->id
                ])
                ->first();

            $items[$parts[1]][$parts[0]]['checked'] = (bool)$permissionChecked;
        }

        $this->set(compact('role', 'items'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Role id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $role = $this->Roles->find()
            ->where(['id' => $id])
            ->contain(['Users'])
            ->first();
        $role =  $role ?? $this->Roles->newEmptyEntity();

        $role = $this->getEntityOrResponse($role, 'delete', __('role'));
        if ($role instanceof \Cake\Http\Response)
        {
            return $role;
        }

        if (count($role->users))
        {
            return $this->JsonResponse
                ->failure(__(ROLE_USERS_ASSOCIATED_CANNOT_DELETE));
        }

        if (!$this->Roles->delete($role))
        {
            return $this->JsonResponse
                ->failure(__(
                    'The {0} could not be deleted. Please, try again.',
                    __('role')
                ));
        }

        return $this->JsonResponse
            ->success(__(
                'The {0} has been deleted.',
                __('role')
            ));
    }
}
