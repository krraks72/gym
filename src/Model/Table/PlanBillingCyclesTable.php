<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PlanBillingCycles Model
 *
 * @property \App\Model\Table\PlansTable&\Cake\ORM\Association\BelongsTo $Plans
 * @property \App\Model\Table\BillingCyclesTable&\Cake\ORM\Association\BelongsTo $BillingCycles
 * @property \App\Model\Table\PlanBillingCycleCoursesTable&\Cake\ORM\Association\HasMany $PlanBillingCycleCourses
 *
 * @method \App\Model\Entity\PlanBillingCycle newEmptyEntity()
 * @method \App\Model\Entity\PlanBillingCycle newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\PlanBillingCycle[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PlanBillingCycle get($primaryKey, $options = [])
 * @method \App\Model\Entity\PlanBillingCycle findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\PlanBillingCycle patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\PlanBillingCycle[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PlanBillingCycle|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PlanBillingCycle saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PlanBillingCycle[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlanBillingCycle[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlanBillingCycle[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlanBillingCycle[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PlanBillingCyclesTable extends Table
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

        $this->setTable('plan_billing_cycles');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Plans', [
            'foreignKey' => 'plan_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('BillingCycles', [
            'foreignKey' => 'billing_cycle_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('PlanBillingCycleCourses', [
            'dependent' => true,
            'foreignKey' => 'plan_billing_cycle_id',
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
            ->nonNegativeInteger('plan_id')
            ->notEmptyString('plan_id');

        $validator
            ->nonNegativeInteger('billing_cycle_id')
            ->notEmptyString('billing_cycle_id');

        $validator
            ->decimal('price')
            ->allowEmptyString('price');

        $validator
            ->boolean('status')
            ->notEmptyString('status');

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
        $rules->add($rules->existsIn('plan_id', 'Plans'), ['errorField' => 'plan_id']);
        $rules->add($rules->existsIn('billing_cycle_id', 'BillingCycles'), ['errorField' => 'billing_cycle_id']);

        return $rules;
    }
}
