<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Plans Model
 *
 * @property \App\Model\Table\ItemTypesTable&\Cake\ORM\Association\BelongsTo $ItemTypes
 * @property \App\Model\Table\TaxesTable&\Cake\ORM\Association\BelongsTo $Taxes
 * @property \App\Model\Table\PlanBillingCyclesTable&\Cake\ORM\Association\HasMany $PlanBillingCycles
 *
 * @method \App\Model\Entity\Plan newEmptyEntity()
 * @method \App\Model\Entity\Plan newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Plan> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Plan get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Plan findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Plan patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Plan> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Plan|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Plan saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Plan>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Plan>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Plan>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Plan> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Plan>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Plan>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Plan>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Plan> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PlansTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('plans');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('ItemTypes', [
            'foreignKey' => 'item_type_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Taxes', [
            'foreignKey' => 'tax_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('PlanBillingCycles', [
            'dependent' => true,
            'cascadeCallbacks' => true,
            'foreignKey' => 'plan_id',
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
            ->scalar('name')
            ->maxLength(
                'name',
                100,
                __(
                    VALIDATOR_FIELD_MAX_LENGTH_MESSAGE,
                    __('Name'),
                    100
                )
            )
            ->minLength(
                'name',
                3,
                __(
                    VALIDATOR_FIELD_MIN_LENGTH_MESSAGE,
                    __('Name'),
                    3
                )
            )
            ->requirePresence(
                'name',
                'create',
                __(
                    VALIDATOR_FIELD_REQUIRED_MESSAGE,
                    __('Name')
                )
            )
            ->notEmptyString(
                'name',
                __(
                    VALIDATOR_NOT_EMPTY_STRING_MESSAGE,
                    __('Name')
                )
            )
            ->add(
                'name',
                'unique',
                [
                    'rule' => 'validateUnique',
                    'provider' => 'table',
                    'message' => __(PLAN_NAME_EXISTS_MESSAGE),
                ]
            );

        $validator
            ->nonNegativeInteger('item_type_id')
            ->notEmptyString('item_type_id');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->scalar('short_description')
            ->maxLength('short_description', 280)
            ->allowEmptyString('short_description');

        $validator
            ->scalar('hidden')
            ->notEmptyString('hidden')
            ->add('hidden', [
                'boolean' => [
                    'rule' => function ($value, $context) {
                        return filter_var(
                                $value,
                                FILTER_VALIDATE_BOOLEAN,
                                FILTER_NULL_ON_FAILURE
                            ) !== null;
                    },
                    'message' => __(VALIDATOR_INVALID_BOOLEAN_MESSAGE),
                ]
            ]);

        $validator
            ->nonNegativeInteger('qty')
            ->notEmptyString('qty');

        $validator
            ->nonNegativeInteger('tax_id')
            ->notEmptyString('tax_id');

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
        $rules->add($rules->isUnique(['name']), ['errorField' => 'name']);
        $rules->add($rules->existsIn('item_type_id', 'ItemTypes'), ['errorField' => 'item_type_id']);
        $rules->add($rules->existsIn('tax_id', 'Taxes'), ['errorField' => 'tax_id']);

        return $rules;
    }
}
