<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Session;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    protected string $entity_name;
    protected Session $session;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTemplatePath('app/admin/Users');
        $this->session = $this->request->getSession();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $user = $this->Users->newEmptyEntity();
        $this->Authorization->authorize($user);
        $users = $this->Users->find()->contain(['Roles']);
        $this->set(compact( 'users'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
//        $user = $this->Users->get($id, contain: ['Articles']);
//        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        $this->Authorization->authorize($user);

        if ($this->request->is('post'))
        {
            $data = $this->request->getData();

            $user_exists = $this->Users->find()
                ->where([
                    'email' => $data['email']
                ])
                ->first();

            if ($user_exists)
            {
                $this->Flash->adminError(
                    __('The email <strong>{0}</strong> is already registered.', $data['email']),
                    ['escape' => false]
                );
                return $this->redirect($this->referer());
            }

            $user = $this->Users->patchEntity(
                $user,
                $this->request->getData()
            );

            if ($this->Users->save($user))
            {
                $this->Flash->adminSuccess(__(
                    'The {0} has been created.',
                    __('user')
                ));

                $session = $this->request->getSession();
                return $this->redirect([
                    'action' => 'index',
                    '?' => ['lang' => $session->read('lang') ?? DEFAULT_LOCALE]
                ]);
            }

            $this->Flash->adminError(__(
                'The {0} could not be created. Please try again',
                __('user')
            ));
        }

        $roles = $this->Users->Roles
            ->find()
            ->all();

        $this->set(compact('user', 'roles'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->Users->find()
            ->where(['id' => $id])
            ->first();
        $user = $user ?? $this->Users->newEmptyEntity();

        $user = $this->getEntityOrResponse($user, 'edit', __('user'));
        if ($user instanceof \Cake\Http\Response)
        {
            return $user;
        }

        if ($this->request->is(['patch', 'post', 'put']))
        {
            $data = $this->request->getData();

            $password_exists = isset($data['password1']);
            if ($password_exists)
            {
                if ($data['password1'] !== $data['password2'])
                {
                    return $this->JsonResponse
                        ->failure(__(
                            'The password do not match, verify the values.'
                        ));
                }

                $data['password'] = $data['password1'];
            }

            $user_status = isset($data['active']) && count($data) == 1;
            if ($user_status)
            {
                $identifier = $this->request
                    ->getAttribute('identity')
                    ->getIdentifier();

                if ($identifier == $user->id)
                {
                    return $this->JsonResponse
                        ->failure(__(
                            'You cannot edit your own {0}.',
                            __('status')
                        ));
                }

                $data['active'] = !$user->active;
            }

            $user = $this->Users->patchEntity($user, $data);
            if ($this->Users->save($user))
            {
                if ($password_exists)
                {
                    return $this->JsonResponse
                        ->success(__(
                            'The {0} has been updated.',
                            __('password')
                        ));
                }

                if ($user_status)
                {
                    return $this->JsonResponse
                        ->success([
                            'message' =>  __(
                                'The {0} has been updated.',
                                __('status')
                            ),
                            'status' => $data['active']
                        ]);
                }

                $this->Flash->adminSuccess(__(
                    'The {0} has been updated.',
                    __('user')
                ));
                return $this->JsonResponse->success();
            }

            if ($password_exists)
            {
                return $this->JsonResponse
                    ->failure(__(
                        'The {0} could not be updated. Please try again.',
                        __('password')
                    ));
            }

            if ($user_status)
            {
                return $this->JsonResponse
                    ->failure(__(
                        'The {0} could not be updated. Please try again.',
                        __('status')
                    ));
            }

            $this->Flash->adminError(__(
                'The {0} could not be updated. Please try again.',
                __('user')
            ));
            return $this->JsonResponse->success();
        }

        $roles = $this->Users->Roles
            ->find('list')
            ->all();

        $roles = $roles->map(function ($value) {
            return ucwords($value);
        });

        $this->set(compact('user', 'roles'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $user = $this->Users->find()
            ->where(['id' => $id])
            ->first();
        $user = $user ?? $this->Users->newEmptyEntity();

        $user = $this->getEntityOrResponse($user, 'delete', __('user'));
        if ($user instanceof \Cake\Http\Response)
        {
            return $user;
        }

        if (!$this->Users->delete($user))
        {
            return $this->JsonResponse
                ->failure(__(
                    '{0} could not be deleted. Please try again.',
                    __('User')
                ));
        }

        return $this->JsonResponse
            ->success(__(
                'The {0} has been deleted.',
                __('user')
            ));
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->addUnauthenticatedActions(['login']);
    }

    public function login()
    {
        $this->Authorization->skipAuthorization();

        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();

        if ($this->isResultValidWithSource($result, CLIENTS_MODEL))
        {
            return throw new NotFoundException();
        }

        if ($this->isResultValidWithSource($result, USERS_MODEL))
        {
            if (!$result->getData()->active)
            {
                $this->Authentication->logout();
                $this->Flash->adminError(__('Your account is blocked!'));
                return $this->redirect($this->referer());
            }

            $redirect = $this->request->getQuery('redirect', [
                'controller' => 'Dashboard',
                'action' => 'dashboard',
                '?' => [
                    'lang' => $this->session->read('lang') ?? DEFAULT_LOCALE,
                ],
            ]);
            return $this->redirect($redirect);
        }

        if ($this->request->is('post') && !$result->isValid())
        {
            $this->Flash->adminError(__('Invalid username or password'));
        }
    }

    public function logout()
    {
        $this->Authorization->skipAuthorization();
        $result = $this->Authentication->getResult();

        if ($result && $result->isValid())
        {
            $this->Authentication->logout();

            return $this->redirect([
                'action' => 'login',
                '?' => [
                    'lang' => $this->session->read('lang') ?? DEFAULT_LOCALE,
                ],
            ]);
        }
    }

    public function editProfile()
    {
        $id = $this->Authentication
            ->getIdentity()
            ->getIdentifier();

        $user = $this->Users->find()
            ->where(['Users.id' => $id])
            ->contain(['Roles'])
            ->first();
        $user = $user ?? $this->Users->newEmptyEntity();

        $user = $this->getEntityOrResponse(
            $user,
            'editProfile',
            __('profile')
        );

        if ($user instanceof \Cake\Http\Response)
        {
            return $user;
        }

        if ($this->request->is(['patch', 'post', 'put']))
        {
            $data = $this->request->getData();

            $password_exists = isset($data['password1']);
            if ($password_exists)
            {
                if ($data['password1'] !== $data['password2'])
                {
                    return $this->JsonResponse
                        ->failure(__(
                            'The password do not match, verify the values.'
                        ));
                }

                $data['password'] = $data['password1'];
            }

            $user = $this->Users->patchEntity($user, $data);
            if ($this->Users->save($user))
            {
                if ($password_exists)
                {
                    return $this->JsonResponse
                        ->success(__(
                            'The {0} has been updated.',
                            __('password')
                        ));
                }

                $this->Flash->adminSuccess(__(
                    'The {0} has been updated.',
                    __('profile')
                ));
                return $this->JsonResponse->success();
            }

            if ($password_exists)
            {
                return $this->JsonResponse
                    ->failure(__(
                        'The {0} could not be updated. Please try again.',
                        __('password')
                    ));
            }

            $this->Flash->adminError(__(
                'The {0} could not be updated. Please try again.',
                __('profile')
            ));
            return $this->JsonResponse->success();
        }

        $this->set(compact(
            'user',
        ));
    }

    /**
     * Checks if the result is valid with the given source.
     *
     * @param mixed $result The result to check.
     * @param string $source The source to compare against.
     * @return bool Returns true if the result is valid with the given source, false otherwise.
     */
    private function isResultValidWithSource($result, string $source): bool
    {
        return $result && $result->isValid() && $result->getData()->getSource() == $source;
    }
}
