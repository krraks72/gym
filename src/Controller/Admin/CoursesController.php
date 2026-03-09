<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use App\Model\Table\TaxesTable;
use App\Model\Table\CurrenciesTable;
use Cake\Datasource\ConnectionManager;
use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;
use Cake\I18n\FrozenTime;

/**
 * Courses Controller
 *
 * @property \App\Model\Table\CoursesTable $Courses
 * @method \App\Model\Entity\Course[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class CoursesController extends AppController
{
    protected $session;
    protected $Taxes;
    protected $Currencies;

    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTemplatePath('app/admin/Courses');
        $this->session = $this->request->getSession();
        $this->Taxes = new TaxesTable();
        $this->Currencies = new CurrenciesTable();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $course = $this->Courses->newEmptyEntity();
        $this->Authorization->authorize($course);

        $courses = $this->Courses->find()
            ->contain([
                'Trainers', 'ItemTypes'
            ])
            ->all();

        $this->set(compact('courses'));
    }

    /**
     * View method
     *
     * @param string|null $id Course id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $course = $this->Courses->newEmptyEntity();
        $this->Authorization->authorize($course);

        $course = $this->Courses->get($id, [
            'contain' => [
                'ItemTypes',
                'Trainers',
                'CourseEnrollments'
            ],
        ]);

        $currency = $this->Currencies->find()->first();

        $this->set(compact(
            'course',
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
        $course = $this->Courses->newEmptyEntity();
        $this->Authorization->authorize($course);

        if ($this->request->is('post'))
        {
            $data = $this->request->getData();

            $data['item_type_id'] = $this->Courses->ItemTypes
                ->find()
                ->where([
                    'name' => 'Course'
                ])
                ->first()
                ->id;

            $data['days'] = isset($data['days'])
                ? implode(',', $data['days'])
                : null;

            $course = $this->Courses->newEntity($data);
            if ($course->hasErrors())
            {
                return $this->processEntityErrors($course);
            }

            $course->start_time = FrozenTime::parse($data['pre_start_time'])
                ->i18nFormat('HH:mm');

            $image = $data['avatar'];
            if ($image->getError() !== UPLOAD_ERR_NO_FILE)
            {
                $path = '/classes';
                $image = $this->FileHandler->saveImage($image, $path);
                $course->picture = $image->filename;
            }

            if (!$this->Courses->save($course))
            {
                $this->Flash->adminError(__(
                    'The {0} could not be created. Please try again.',
                    __('class')
                ));

                $this->FileHandler->deleteImage('classes/' . $course->picture);
                return $this->redirect($this->referer());
            }

            $this->Flash->adminSuccess(__(
                'The {0} {1} has been created.',
                __('class'),
                $course->name
            ));

            return $this->redirect([
                'action' => 'index',
                '?' => ['lang' => $this->session->read('lang') ?? DEFAULT_LOCALE]
            ]);
        }

        $itemTypes = $this->Courses->ItemTypes->find()
            ->where(['name' => 'Course'])
            ->all();

        $trainers = $this->Courses->Trainers->find()
            ->all();

        $taxes = $this->Taxes->find()
            ->where(['status' => 1])
            ->all();

        $currency = $this->Currencies->find()->first();

        $this->set(compact(
            'course',
            'itemTypes',
            'trainers',
            'taxes',
            'currency'
        ));
    }

    /**
     * Edit method
     *
     * @param string|null $id Course id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $course = $this->Courses->find()
            ->where([
                'Courses.id' => $id
            ])
            ->contain([
                'ItemTypes',
                'Trainers'
            ])
            ->first();
        $course = $course ?? $this->Courses->newEmptyEntity();

        $course = $this->getEntityOrResponse(
            $course,
            'edit',
            __('course')
        );

        if ($course instanceof \Cake\Http\Response)
        {
            return $course;
        }

        if ($this->request->is(['post', 'put']))
        {
            $data = $this->request->getData();

            $data['item_type_id'] = $this->Courses->ItemTypes->find()
                ->where(['name' => 'Course'])
                ->first()
                ->id;

            $data['hidden'] = $data['hidden'] == 'true';
            $data['days'] = json_decode($data['days']);
            $data['days'] = isset($data['days'])
                ? implode(',', $data['days'])
                : null;

            $course_old_picture = $course->picture;

            $course = $this->Courses->patchEntity($course, $data);
            if ($course->hasErrors())
            {
                return $this->processEntityErrors($course, false);
            }

            /**
             * The date is parsed after validation because the database
             * does not recognize the format "HH:mm A"; it will be modified later
             * to find a better solution.
             */
            $course->start_time = FrozenTime::parse($data['pre_start_time'])
                ->i18nFormat('HH:mm');

            $image = $data['avatar'] ?? null;
            if ($image !== null && $image->getError() !== UPLOAD_ERR_NO_FILE)
            {
                $path = '/classes';
                $image = $this->FileHandler->saveImage($image, $path);
                $course->picture = $image->filename;
            }

            if (!$this->Courses->save($course))
            {
                $this->Flash->adminError(__(
                    'The {0} could not be updated. Please try again.',
                    __('class')
                ));

                $this->FileHandler->deleteImage('classes/' . $course->picture);
                return $this->JsonResponse->success();
            }

            if ($image && $course_old_picture != DEFAULT_COURSE_IMAGE)
            {
                $this->FileHandler->deleteImage('classes/' . $course_old_picture);
            }

            $this->Flash->adminSuccess(__(
                'The {0} has been updated.',
                __('class')
            ));

            return $this->JsonResponse->success();
        }

        $trainers = $this->Courses->Trainers->find()
            ->all();

        $taxes = $this->Courses->Taxes->find()
            ->where([
                'status' => 1
            ])
            ->all();

        $currency = $this->Currencies->find()->first();

        $this->set(compact(
            'course',
            'trainers',
            'taxes',
            'currency'
        ));
    }

    /**
     * Delete method
     *
     * @param string|null $id Course id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $course = $this->Courses->find()
            ->contain(['CourseEnrollments', 'PlanBillingCycleCourses'])
            ->where(['id' => $id])
            ->first();
        $course = $course ?? $this->Courses->newEmptyEntity();

        $course = $this->getEntityOrResponse(
            $course,
            'delete',
            __('Course')
        );

        if ($course instanceof \Cake\Http\Response)
        {
            return $course;
        }

        if ($course->course_enrollments)
        {
            return $this->JsonResponse
                ->failure(__(INSCRIPTION_COURSES_ASSOCIATED_CANNOT_DELETE));
        }

        if ($course->plan_billing_cycle_courses) return $this->JsonResponse->failure(
            __(PLAN_BILLING_CYCLE_COURSE_COURSES_ASSOCIATED_CANNOT_DELETE)
        );

        if (!$this->Courses->delete($course))
        {
            return $this->JsonResponse
                ->failure(__(
                    'The {0} could not be deleted. Please, try again.',
                    __('course')
                ));
        }

        if ($course->picture != DEFAULT_COURSE_IMAGE)
        {
            $this->FileHandler
                ->deleteImage('classes/' . $course->picture);
        }

        return $this->JsonResponse
            ->success(__(
                'The {0} has been deleted.',
                __('course')
            ));
    }
}
