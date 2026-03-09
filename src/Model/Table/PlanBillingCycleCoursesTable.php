<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PlanBillingCycleCourses Model
 *
 * @property \App\Model\Table\PlanBillingCyclesTable&\Cake\ORM\Association\BelongsTo $PlanBillingCycles
 * @property \App\Model\Table\CoursesTable&\Cake\ORM\Association\BelongsTo $Courses
 *
 * @method \App\Model\Entity\PlanBillingCycleCourse newEmptyEntity()
 * @method \App\Model\Entity\PlanBillingCycleCourse newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\PlanBillingCycleCourse[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PlanBillingCycleCourse get($primaryKey, $options = [])
 * @method \App\Model\Entity\PlanBillingCycleCourse findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\PlanBillingCycleCourse patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\PlanBillingCycleCourse[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PlanBillingCycleCourse|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PlanBillingCycleCourse saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PlanBillingCycleCourse[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlanBillingCycleCourse[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlanBillingCycleCourse[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlanBillingCycleCourse[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PlanBillingCycleCoursesTable extends Table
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

        $this->setTable('plan_billing_cycle_courses');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('PlanBillingCycles', [
            'foreignKey' => 'plan_billing_cycle_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Courses', [
            'foreignKey' => 'course_id',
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
            ->nonNegativeInteger('plan_billing_cycle_id')
            ->notEmptyString('plan_billing_cycle_id');

        $validator
            ->nonNegativeInteger('course_id')
            ->notEmptyString('course_id');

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
        $rules->add($rules->existsIn('plan_billing_cycle_id', 'PlanBillingCycles'), ['errorField' => 'plan_billing_cycle_id']);
        $rules->add($rules->existsIn('course_id', 'Courses'), ['errorField' => 'course_id']);

        return $rules;
    }
}
