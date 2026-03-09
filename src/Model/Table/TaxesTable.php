<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Taxes Model
 *
 * @method \App\Model\Entity\Tax newEmptyEntity()
 * @method \App\Model\Entity\Tax newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Tax[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Tax get($primaryKey, $options = [])
 * @method \App\Model\Entity\Tax findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Tax patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Tax[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Tax|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Tax saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Tax[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Tax[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Tax[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Tax[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TaxesTable extends Table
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

        $this->setTable('taxes');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Plans', [
            'foreignKey' => 'tax_id',
        ]);

        $this->hasMany('Courses', [
            'foreignKey' => 'tax_id',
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
        $name_field_max_length = 50;
        $name_field_min_length = 3;

        $validator
            ->scalar('name')
            ->maxLength(
                'name',
                $name_field_max_length,
                __(
                    VALIDATOR_FIELD_MAX_LENGTH_MESSAGE,
                    __('Name'),
                    $name_field_max_length
                )
            )
            ->minLength(
                'name',
                $name_field_min_length,
                __(
                    VALIDATOR_FIELD_MIN_LENGTH_MESSAGE,
                    __('Name'),
                    $name_field_min_length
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
                    'message' => __(CURRENCY_NAME_AND_CODE_EXISTS_MESSAGE),
                ]
            );

        $abbreviation_field_max_length = 25;
        $abbreviation_field_min_length = 2;

        $validator
            ->scalar('abbreviation')
            ->maxLength(
                'abbreviation',
                $abbreviation_field_max_length,
                __(
                    VALIDATOR_FIELD_MAX_LENGTH_MESSAGE,
                    __('Abbreviation'),
                    $abbreviation_field_max_length
                )
            )
            ->minLength(
                'abbreviation',
                $abbreviation_field_min_length,
                __(
                    VALIDATOR_FIELD_MIN_LENGTH_MESSAGE,
                    __('Abbreviation'),
                    $abbreviation_field_min_length
                )
            )
            ->requirePresence(
                'abbreviation',
                'create',
                __(
                    VALIDATOR_FIELD_REQUIRED_MESSAGE,
                    __('Abbreviation')
                )
            )
            ->notEmptyString(
                'abbreviation',
                __(
                    VALIDATOR_NOT_EMPTY_STRING_MESSAGE,
                    __('Abbreviation')
                )
            );

        $country_field_max_length = 25;
        $country_field_min_length = 3;

        $validator
            ->scalar('country')
            ->maxLength(
                'country',
                $country_field_max_length,
                __(
                    VALIDATOR_FIELD_MAX_LENGTH_MESSAGE,
                    __('Country'),
                    $country_field_max_length
                )
            )
            ->minLength(
                'country',
                $country_field_min_length,
                __(
                    VALIDATOR_FIELD_MIN_LENGTH_MESSAGE,
                    __('Country'),
                    $country_field_min_length
                )
            )
            ->requirePresence(
                'country',
                'create',
                __(
                    VALIDATOR_FIELD_REQUIRED_MESSAGE,
                    __('Country')
                )
            )
            ->notEmptyString(
                'country',
                __(
                    VALIDATOR_NOT_EMPTY_STRING_MESSAGE,
                    __('Country')
                )
            );

        $validator
            ->boolean(
                'status',
                __(
                    VALIDATOR_INVALID_BOOLEAN_MESSAGE,
                    __('Status')
                )
            );

        $validator
            ->decimal(
                'fee',
                null,
                __(
                    VALIDATOR_INVALID_DECIMAL_MESSAGE,
                    __('Fee')
                )
            )
            ->requirePresence(
                'fee',
                'create',
                __(
                    VALIDATOR_FIELD_REQUIRED_MESSAGE,
                    __('Fee')
                )
            );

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

        return $rules;
    }
}
