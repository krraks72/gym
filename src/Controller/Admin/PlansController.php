<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\Table\CoursesTable;
use App\Model\Table\PlanBillingCycleCoursesTable;
use App\Model\Table\PlanBillingCyclesTable;
use App\Model\Table\CurrenciesTable;
use App\Model\Table\TaxesTable;
use Cake\Database\Expression\QueryExpression;
use Cake\Http\Exception\NotFoundException;
use App\Model\Table\BillingCyclesTable;
use Cake\Datasource\ConnectionManager;
use Cake\ORM\Query;
use Cake\Utility\Hash;
use PHPUnit\Exception;
use App\Controller\AppController;
use function PHPUnit\Framework\isNull;



/**
 * Plans Controller
 *
 * @property \App\Model\Table\PlansTable $Plans
 * @method \App\Model\Entity\Plan[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class PlansController extends AppController
{
    protected $session;
    protected $BillingCycles;
    protected $Currencies;
    protected $PlanBillingCycles;
    protected $PlanBillingCycleCourses;
    protected $Courses;
    protected $Taxes;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTemplatePath('app/admin/Plans');
        $this->session = $this->request->getSession();
        $this->BillingCycles = new BillingCyclesTable();
        $this->Currencies = new CurrenciesTable();
        $this->PlanBillingCycles = new PlanBillingCyclesTable();
        $this->PlanBillingCycleCourses = new PlanBillingCycleCoursesTable();
        $this->Courses = new CoursesTable();
        $this->Taxes = new TaxesTable();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $plan = $this->Plans->newEmptyEntity();
        $this->Authorization->authorize($plan);

        $plans = $this->Plans->find()
            ->contain(['ItemTypes'])
            ->all();

        $this->set(compact('plans'));
    }

    /**
     * View method
     *
     * @param string|null $id Plan id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $plan = $this->Plans->newEmptyEntity();
        $this->Authorization->authorize($plan);

        $plan = $this->Plans->get($id, [
            'contain' => [
                'ItemTypes',
                'PlanBillingCycles'
            ],
        ]);

        $currency = $this->Currencies->find()
            ->where(['id' => 1])
            ->first();

        $billingCycles = $this->getBillingCyclesFormat($plan);

        $this->set(compact(
            'plan',
            'billingCycles',
            'currency'
        ));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $plan = $this->Plans->newEmptyEntity();
        $this->Authorization->authorize($plan);

        if ($this->request->is('post'))
        {
            $data = $this->request->getData();
            $data['item_type_id'] = $this->Plans->ItemTypes->find()
                ->where(['name' => 'Plan'])
                ->first()
                ->id;
            $data['plan_billing_cycles'] = array_values($data['plan_billing_cycles'] ?? []);

            $plan = $this->Plans->newEntity($data);
            if ($plan->hasErrors())
            {
                return $this->processEntityErrors($plan);
            }

            if (!$this->Plans->save($plan))
            {
                $this->Flash->adminError(__(
                    'The {0} could not be created. Please try again.',
                    __('plan')
                ));

                return $this->redirect($this->referer());
            }

            $this->Flash->adminSuccess(__(
                'The {0} {1} has been created.',
                __('plan'),
                $plan->name
            ));

            return $this->redirect([
                'action' => 'index',
                '?' => ['lang' => $this->session->read('lang') ?? DEFAULT_LOCALE]
            ]);

        }

        $billingCycles = $this->BillingCycles->find()
            ->select(['id', 'name', 'months'])
            ->all();

        $currency = $this->Currencies->find()
            ->first();

        $taxes = $this->Taxes->find()
            ->where(['status' => 1])
            ->all();

        $this->set(compact(
            'plan',
            'billingCycles',
            'currency',
            'taxes'
        ));
    }

    /**
     * Edit method
     *
     * @param string|null $id Plan id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $plan = $this->Plans->find()
            ->contain([
                'ItemTypes',
                'Taxes',
                'PlanBillingCycles',
            ])
            ->where([
                'Plans.id' => $id
            ])
            ->first();
        $plan = $plan ?? $this->Plans->newEmptyEntity();

        $plan = $this->getEntityOrResponse(
            $plan,
            'edit',
            __('plan')
        );

        if ($plan instanceof \Cake\Http\Response)
        {
            return $plan;
        }

        if ($this->request->is(['post', 'put']))
        {
            $data = $this->request->getData();
            $data['item_type_id'] = $this->Plans->ItemTypes->find()
                ->where(['name' => 'Plan'])
                ->first()
                ->id;
            $data['plan_billing_cycles'] = array_values($data['plan_billing_cycles'] ?? []);

            $connection = ConnectionManager::get('default');

            try {
                $connection->begin();

                $plan = $this->Plans->patchEntity($plan, $data);

                $data_pbc_ids = Hash::extract($plan->plan_billing_cycles, '{n}.id');

                $pbcs = $this->Plans->PlanBillingCycles->find()
                    ->where(['PlanBillingCycles.plan_id' => $id])
                    ->all();

                foreach ($pbcs as $pbc)
                {
                    if (!in_array($pbc->id, $data_pbc_ids))
                    {
                        $this->PlanBillingCycles->delete($pbc);
                    }
                }

                if (!$this->Plans->save($plan))
                {
                    $this->Flash->adminError(__(
                        'The {0} could not be updated. Please try again.',
                        __('plan')
                    ));

                    return $this->JsonResponse->success();
                }

                $connection->commit();

                $this->Flash->adminSuccess(__(
                    'The {0} has been updated.',
                    __('plan')
                ));

                return $this->JsonResponse->success();

            } catch (\Exception $e) {
                $connection->rollback();

                $this->Flash->adminError(__(
                    'Oops, unexpected error!'
                ));

                return $this->JsonResponse->success();
            }
        }

        $billingCycles = $this->getBillingCyclesFormat($plan);
        $currency = $this->Currencies->find()->first();
        $taxes = $this->Taxes->find()
            ->where(['status' => 1])
            ->all();

        $this->set(compact(
            'plan',
            'billingCycles',
            'currency',
            'taxes'
        ));
    }

    /**
     * Delete method
     *
     * @param string|null $id Plan id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $plan = $this->Plans->find()
            ->contain(['PlanBillingCycles'])
            ->where(['id' => $id])
            ->first();
        $plan = $plan ?? $this->Plans->newEmptyEntity();

        $plan = $this->getEntityOrResponse(
            $plan,
            'delete',
            __('plan')
        );

        if ($plan instanceof \Cake\Http\Response)
        {
            return $plan;
        }

        if ($plan->plan_billing_cycles) return $this->JsonResponse->failure(
            __(PLAN_BILLING_CYCLES_PLAN_ASSOCIATED_CANNOT_DELETE)
        );

        if (!$this->Plans->delete($plan))
        {
            return $this->JsonResponse
                ->failure(__(
                    'The {0} could not be deleted. Please, try again.',
                    __('plan')
                ));
        }

        return $this->JsonResponse
            ->success(__(
                'The {0} has been deleted.',
                __('plan')
            ));
    }

    public function editStatus($id = null)
    {
        $this->request->allowMethod(['post', 'put']);
        $data = $this->request->getData();

        $plan = $this->Plans->find()
            ->where([
                'Plans.id' => $id
            ])
            ->first();
        $plan = $plan ?? $this->Plans->newEmptyEntity();

        $plan = $this->getEntityOrResponse(
            $plan,
            'edit',
            __('plan')
        );

        if ($plan instanceof \Cake\Http\Response)
        {
            return $plan;
        }

        $plan = $this->Plans->patchEntity($plan, $data);

        if (!$this->Plans->save($plan))
        {
            return $this->JsonResponse->failure(__('The visibility of the plan could not be changed. ' .
                'Please try again in a few minutes.'));
        }

        return $this->JsonResponse->success([
            'message' =>  __(
                'The {0} has been updated.',
                __('status')
            ),
            'status' => $plan->hidden,
        ]);
    }

    public function editCourses($id = null)
    {
        $plan = $this->Plans->find()
            ->contain([
                'ItemTypes',
                'Taxes',
                'PlanBillingCycles' => [
                    'BillingCycles',
                    'PlanBillingCycleCourses' => ['Courses'],
                ],
            ])
            ->where([
                'Plans.id' => $id
            ])
            ->first();
        $plan = $plan ?? $this->Plans->newEmptyEntity();

        $plan = $this->getEntityOrResponse(
            $plan,
            'editCourses',
            __('plan')
        );

        if ($plan instanceof \Cake\Http\Response)
        {
            return $plan;
        }

        if ($this->request->is(['post', 'put']))
        {
            $data = $this->request->getData();

            $connection = ConnectionManager::get('default');

            try
            {
                $connection->begin();

                if (!isset($data['plan_billing_cycle_courses']))
                {
                    $this->gymException(
                        __('You have not entered any course.')
                    );
                }

                $pbc_courses = [];
                foreach ($data['plan_billing_cycle_courses'] as $pbc_id => $pbc_course)
                {
                    if (is_array($pbc_course))
                    {
                        foreach ($pbc_course['course_ids'] as $course_id)
                        {
                            $pbc_courses[] = [
                                'course_id' => $course_id,
                                'plan_billing_cycle_id' => $pbc_id,
                            ];
                        }
                    }
                }

                $pbccs = $this->PlanBillingCycles->find()
                    ->where(['PlanBillingCycles.plan_id' => $id])
                    ->contain(['PlanBillingCycleCourses'])
                    ->all();

                foreach ($pbccs as $pbcc)
                {
                    foreach ($pbcc->plan_billing_cycle_courses as $_pbcc)
                    {
                        $success = $this->PlanBillingCycleCourses->delete($_pbcc);
                        if (!$success) $this->gymException(__('Oops, unexpected error!'));
                    }
                }

                foreach ($pbc_courses as $pbc_course)
                {
                    $plan_billing_cycle_course = $this->PlanBillingCycleCourses->newEntity($pbc_course);

                    if (!$this->PlanBillingCycleCourses->save($plan_billing_cycle_course))
                    {
                        $this->gymException(__(
                            'The {0} could not be updated. Please try again.',
                            __('plan courses')
                        ));
                    }
                }

                $connection->commit();

                $this->Flash->adminSuccess(__(
                    'The {0} has been updated.',
                    __('plan courses')
                ));

            }
            catch (\Exception $e)
            {
                $connection->rollback();

                $this->Flash->adminError(
                    __($e->getMessage())
                );
            }
            finally
            {
                return $this->redirect($this->referer());
            }
        }

        $courses = $this->Courses->find()
            ->where([
                'hidden' => 0,
            ])
            ->all();

        $currency = $this->Currencies->find()
            ->where(['id' => 1])
            ->first();

        $this->set(compact(
            'plan',
            'currency',
            'courses',
        ));
    }

    /**
     * Get the formatted billing cycles for a plan
     *
     * @param \App\Model\Entity\Plan $plan The plan entity
     * @return \Cake\Datasource\ResultSetInterface The formatted billing cycles
     */
    private function getBillingCyclesFormat(\App\Model\Entity\Plan $plan)
    {
        $billingCycles = $this->BillingCycles->find()
            ->select([
                'id',
                'name',
                'months'
            ])
            ->all();

        foreach ($billingCycles as $billingCycle) {
            foreach ($plan->plan_billing_cycles as $pbc) {
                if ($pbc->billing_cycle_id == $billingCycle->id) {
                    $billingCycle->status = true;
                    $billingCycle->price = $pbc->price;
                    $billingCycle->pbcId = $pbc->id;
                }
            }
        }
        return $billingCycles;
    }
}
