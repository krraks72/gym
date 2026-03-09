<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Core\App;
use Cake\Datasource\ConnectionManager;
use Cake\Http\Exception\NotFoundException;

/**
 * Trainers Controller
 *
 * @method \App\Model\Entity\Trainer[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class TrainersController extends AppController
{
    protected $session;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTemplatePath('app/admin/Trainers');
        $this->session = $this->request->getSession();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $trainer = $this->Trainers->newEmptyEntity();
        $this->Authorization->authorize($trainer);
        $trainers = $this->Trainers->find()
            ->contain(['DocumentTypes'])
            ->all();
        $this->set(compact('trainers'));
    }

    /**
     * View method
     *
     * @param string|null $id Trainer id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        //
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $trainer = $this->Trainers->newEmptyEntity();
        $this->Authorization->authorize($trainer);

        if ($this->request->is('post'))
        {
            $data = $this->request->getData();
            $data['social_networks'] = json_encode($data['social_networks']);
            $email = $data['email'];

            $trainer_exists = $this->Trainers->find()
                ->contain(['DocumentTypes'])
                ->where(['email' => $email])
                ->first();

            if ($trainer_exists)
            {
                $this->Flash->adminError(
                    __(
                        'The email <strong>{0}</strong> is already registered.',
                        $data['email']
                    ),
                    ['escape' => false]
                );
                return $this->redirect($this->referer());
            }

            $image = $data['avatar'];
            if ($image->getError() !== UPLOAD_ERR_NO_FILE)
            {
                $path = '/trainers';
                $image = $this->FileHandler->saveImage($image, $path);
                $data['picture'] = $image->filename;
            }

            $trainer = $this->Trainers->newEntity($data);
            if (!$this->Trainers->save($trainer))
            {
                $this->Flash->adminError(__(
                    'The {0} could not be created. Please try again.',
                    __('trainer')
                ));

                $this->FileHandler->deleteImage('trainers/' . $trainer->picture);

                return $this->redirect($this->referer());
            }

            $this->Flash->adminSuccess(__(
                'The {0} {1} has been created.',
                __('trainer'),
                $trainer->fullname
            ));

            return $this->redirect([
                'action' => 'index',
                '?' => ['lang' => $this->session->read('lang') ?? DEFAULT_LOCALE]
            ]);
        }

        $documentTypes = $this->Trainers->DocumentTypes->find()->all();
        $this->set(compact('trainer', 'documentTypes'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Trainer id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $trainer = $this->Trainers->find()
            ->where(['id' => $id])
            ->first();
        $trainer = $trainer ?? $this->Trainers->newEmptyEntity();

        $trainer = $this->getEntityOrResponse(
            $trainer,
            'edit',
            __('trainer')
        );

        if ($trainer instanceof \Cake\Http\Response)
        {
            return $trainer;
        }

        if ($this->request->is(['patch', 'post', 'put']))
        {
            $data = $this->request->getData();
            $email = strtolower($data['email'] ?? '');
            $data['hidden'] = $data['hidden'] == 'true';

            if ($trainer->email != $email)
            {
                $trainer_email_exists = $this->Trainers->find()
                    ->where([
                        'email' => $email
                    ])
                    ->first();

                if ($trainer_email_exists)
                {
                    $this->Flash->adminError(__(TRAINER_EMAIL_EXISTS_MESSAGE));
                    return $this->JsonResponse
                        ->success();
                }
            }

            $image = $data['avatar'] ?? null;
            if ($image !== null && $image->getError() !== UPLOAD_ERR_NO_FILE)
            {
                $path = '/trainers';
                $image = $this->FileHandler->saveImage($image, $path);
                $data['picture'] = $image->filename;
            }

            $trainer_old_picture = $trainer->picture;
            $trainer = $this->Trainers->patchEntity($trainer, $data);

            if (!$this->Trainers->save($trainer))
            {
                $this->Flash->adminError(__(
                    'The {0} could not be updated. Please try again.',
                    __('trainer')
                ));

                $this->FileHandler->deleteImage('trainers/' . $trainer->picture);
                return $this->JsonResponse
                    ->success();
            }

            if (count($data) == 1)
            {
                return $this->JsonResponse
                    ->success([
                        'message' =>  __(
                            'The {0} has been updated.',
                            __('status')
                        ),
                        'status' => $data['hidden']
                    ]);
            }

            if ($image && $trainer_old_picture != DEFAULT_TRAINER_IMAGE)
            {
                $this->FileHandler->deleteImage('trainers/' . $trainer_old_picture);
            }

            $this->Flash->adminSuccess(__(
                'The {0} has been updated.',
                __('trainer')
            ));

            return $this->JsonResponse
                ->success();
        }

        $documentTypes = $this->Trainers->DocumentTypes->find('list')->all();
        $documentTypes = $documentTypes->map(function ($value) {
            return strtoupper($value);
        });
        $this->set(compact('trainer', 'documentTypes'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Trainer id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $trainer = $this->Trainers->find()
            ->where(['id' => $id])
            ->contain(['Courses'])
            ->first();
        $trainer =  $trainer ?? $this->Trainers->newEmptyEntity();

        $trainer = $this->getEntityOrResponse(
            $trainer,
            'delete',
            __('trainer')
        );

        if ($trainer instanceof \Cake\Http\Response)
        {
            return $trainer;
        }

        /**
         * This PHP code block checks if a specific trainer has any courses associated with them.
         * If you uncomment the following code, keep in mind that the variable $trainer
         * should contain the association with the courses.
         */
        if ($trainer->courses) return $this->JsonResponse->failure(
            __(COURSE_TRAINERS_ASSOCIATED_CANNOT_DELETE)
        );

        if (!$this->Trainers->delete($trainer))
        {
            return $this->JsonResponse
                ->failure(__(
                    'The {0} could not be deleted. Please, try again.',
                    __('trainer')
                ));
        }

        if ($trainer->picture != DEFAULT_TRAINER_IMAGE)
        {
            $this->FileHandler->deleteImage('trainers/' . $trainer->picture);
        }

        return $this->JsonResponse
            ->success(__(
                'The {0} has been deleted.',
                __('trainer')
            ));
    }
}
