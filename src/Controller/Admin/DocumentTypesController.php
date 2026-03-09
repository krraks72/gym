<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Session;

/**
 * DocumentTypes Controller
 *
 * @property \App\Model\Table\DocumentTypesTable $DocumentTypes
 * @method \App\Model\Entity\DocumentType[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class DocumentTypesController extends AppController
{
    protected Session $session;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTemplatePath('app/admin/DocumentTypes');
        $this->session = $this->request->getSession();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $document_type = $this->DocumentTypes->newEmptyEntity();
        $this->Authorization->authorize($document_type);
        $documentTypes = $this->DocumentTypes->find();
        $this->set(compact('documentTypes'));
    }

    /**
     * View method
     *
     * @param string|null $id Document Type id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $documentType = $this->DocumentTypes->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('documentType'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $document_type = $this->DocumentTypes->newEmptyEntity();
        $this->Authorization->authorize($document_type);

        if ($this->request->is('post'))
        {
            $data = $this->request->getData();

            $document_type_exists = $this->DocumentTypes->find()
                ->where([
                    'name' => $data['name']
                ])
                ->first();

            if ($document_type_exists)
            {
                $this->Flash->adminError(__(DOCUMENT_TYPE_NAME_EXISTS_MESSAGE));
                return $this->redirect($this->referer());
            }

            $document_type = $this->DocumentTypes->newEntity($data);

            if ($this->DocumentTypes->save($document_type))
            {
                $this->Flash->adminSuccess(__(
                    'The {0} {1} has been created.',
                    __('document type'),
                    strtoupper($data['name'])
                ));

                return $this->redirect([
                    'action' => 'index',
                    '?' => ['lang' => $this->session->read('lang') ?? DEFAULT_LOCALE]
                ]);
            }

            $this->Flash->adminError(__(
                'The {0} could not be created. Please try again',
                __('document type')
            ));

            return $this->redirect($this->referer());
        }

        $this->set(compact('document_type'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Document Type id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $document_type = $this->DocumentTypes->find()
            ->where(['id' => $id])
            ->contain(['Clients'])
            ->first();
        $document_type = $document_type ?? $this->DocumentTypes->newEmptyEntity();

        $document_type = $this->getEntityOrResponse(
            $document_type,
            'edit',
            __('document type')
        );

        if ($document_type instanceof \Cake\Http\Response)
        {
            return $document_type;
        }

        if ($this->request->is(['patch', 'post', 'put']))
        {
            $data = $this->request->getData();

            if ($document_type->name != strtolower($data['name']))
            {
                $document_type_name_exists = $this->DocumentTypes->find()
                    ->where(['name' => $data['name']])
                    ->first();

                if ($document_type_name_exists)
                {
                    $this->Flash->adminError(__(DOCUMENT_TYPE_NAME_EXISTS_MESSAGE));
                    return $this->JsonResponse
                        ->success();
                }
            }

            $document_type = $this->DocumentTypes->patchEntity($document_type, $data);
            if ($this->DocumentTypes->save($document_type))
            {
                $this->Flash->adminSuccess(__(
                    'The {0} has been updated.',
                    __('document type')
                ));

                return $this->JsonResponse
                    ->success();
            }

            $this->Flash->adminError(__(
                'The {0} could not be updated. Please try again.',
                __('document type')
            ));

            return $this->JsonResponse
                ->success();
        }

        $this->set(compact('document_type',));
    }

    /**
     * Delete method
     *
     * @param string|null $id Document Type id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $document_type = $this->DocumentTypes->find()
            ->where(['id' => $id])
            ->contain(['Clients', 'Trainers'])
            ->first();
        $document_type = $document_type ?? $this->DocumentTypes->newEmptyEntity();

        $document_type = $this->getEntityOrResponse(
            $document_type,
            'delete',
            __('document type')
        );

        if ($document_type instanceof \Cake\Http\Response)
        {
            return $document_type;
        }

        if (count($document_type->clients) > 0)
        {
            return $this->JsonResponse
                ->failure(__(DOCUMENT_TYPE_CLIENTS_ASSOCIATED_CANNOT_DELETE));
        }

        if ($document_type->trainers) return $this->JsonResponse->failure(
            __(DOCUMENT_TYPE_TRAINERS_ASSOCIATED_CANNOT_DELETE)
        );

        if (!$this->DocumentTypes->delete($document_type))
        {
            return $this->JsonResponse
                ->failure(__(
                    'The {0} could not be deleted. Please, try again.',
                    __('document type')
                ));
        }

        return $this->JsonResponse
            ->success(__(
                'The {0} has been deleted.',
                __('document type')
            ));
    }
}
