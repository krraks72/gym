<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CourseEnrollments Model
 *
 * @property \App\Model\Table\ClientsTable&\Cake\ORM\Association\BelongsTo $Clients
 * @property \App\Model\Table\CoursesTable&\Cake\ORM\Association\BelongsTo $Courses
 *
 * @method \App\Model\Entity\CourseEnrollment newEmptyEntity()
 * @method \App\Model\Entity\CourseEnrollment newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\CourseEnrollment[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CourseEnrollment get($primaryKey, $options = [])
 * @method \App\Model\Entity\CourseEnrollment findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\CourseEnrollment patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\CourseEnrollment[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\CourseEnrollment|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\CourseEnrollment saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\CourseEnrollment[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\CourseEnrollment[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\CourseEnrollment[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\CourseEnrollment[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CourseEnrollmentsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('course_enrollments');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Clients', [
            'foreignKey' => 'client_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Courses', [
            'foreignKey' => 'course_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->nonNegativeInteger('client_id')
            ->notEmptyString('client_id');

        $validator
            ->nonNegativeInteger('course_id')
            ->notEmptyString('course_id');

        $validator
            ->nonNegativeInteger('order_id')
            ->notEmptyString('order_id');

        $validator
            ->scalar('status')
            ->notEmptyString('status');

        $validator
            ->date('registerdate')
            ->allowEmptyDate('registerdate');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('client_id', 'Clients'), ['errorField' => 'client_id']);
        $rules->add($rules->existsIn('course_id', 'Courses'), ['errorField' => 'course_id']);
        $rules->add($rules->existsIn('order_id', 'Orders'), ['errorField' => 'order_id']);

        return $rules;
    }

    /**
     * Create a new course enrollment
     *
     * @param array $payload The payload containing enrollment information
     * @return \Cake\ORM\Entity The created course enrollment
     * @throws \Exception If the enrollment fails to save
     */
    public function create($payload)
    {
        // Create empty entity and validate values
        $enrollment = $this->newEmptyEntity();
        $enrollment = $this->patchEntity($enrollment, $payload);

        // Save enrollment information
        if (!$this->save($enrollment)) {
            throw new \Exception('Enrollment has been not saved.');
        }

        // return course enrollment information
        return $this->find()
            ->contain([
                'Clients',
                'Courses',
            ])
            ->where([
                'CourseEnrollments.id' => $enrollment->id,
            ])
            ->first();
    }
}
