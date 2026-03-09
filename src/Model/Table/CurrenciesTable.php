<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Currencies Model
 *
 * @property \App\Model\Table\InvoicesTable&\Cake\ORM\Association\HasMany $Invoices
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\HasMany $Orders
 *
 * @method \App\Model\Entity\Currency newEmptyEntity()
 * @method \App\Model\Entity\Currency newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Currency[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Currency get($primaryKey, $options = [])
 * @method \App\Model\Entity\Currency findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Currency patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Currency[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Currency|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Currency saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Currency[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Currency[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Currency[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Currency[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CurrenciesTable extends Table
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

        $this->setTable('currencies');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Invoices', [
            'foreignKey' => 'currency_id',
        ]);
        $this->hasMany('Orders', [
            'foreignKey' => 'currency_id',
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

        $code_field_max_length = 3;
        $code_field_min_length = 2;

        $symbol_field_max_length = 5;
        $symbol_field_min_length = 1;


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

        $validator
            ->scalar('code')
            ->maxLength(
                'code',
                $code_field_max_length,
                __(
                    VALIDATOR_FIELD_MAX_LENGTH_MESSAGE,
                    __('Code'),
                    $code_field_max_length
                )
            )
            ->minLength(
                'code',
                $code_field_min_length,
                __(
                    VALIDATOR_FIELD_MIN_LENGTH_MESSAGE,
                    __('Code'),
                    $code_field_min_length
                )
            )
            ->requirePresence(
                'code',
                'create',
                __(
                    VALIDATOR_FIELD_REQUIRED_MESSAGE,
                    __('Code')
                )
            )
            ->notEmptyString(
                'code',
                __(
                    VALIDATOR_NOT_EMPTY_STRING_MESSAGE,
                    __('Code')
                )
            )
            ->add(
                'code',
                'unique',
                [
                    'rule' => 'validateUnique',
                    'provider' => 'table',
                    'message' => __(CURRENCY_NAME_AND_CODE_EXISTS_MESSAGE),
                ],
            );

        $validator
            ->scalar('symbol')
            ->maxLength(
                'symbol',
                $symbol_field_max_length,
                __(
                    VALIDATOR_FIELD_MAX_LENGTH_MESSAGE,
                    __('Symbol'),
                    $symbol_field_max_length
                )
            )
            ->minLength(
                'symbol',
                $symbol_field_min_length,
                __(
                    VALIDATOR_FIELD_MIN_LENGTH_MESSAGE,
                    __('Symbol'),
                    $symbol_field_min_length
                )
            )
            ->requirePresence(
                'symbol',
                'create',
                __(
                    VALIDATOR_FIELD_REQUIRED_MESSAGE,
                    __('Symbol')
                )
            )
            ->notEmptyString('symbol');

        $validator
            ->integer(
                'decimal_places',
                __(
                    VALIDATOR_INVALID_INTEGER_MESSAGE,
                    __('Decimal Places')
                )
            );

        $validator
            ->decimal(
                'exchange_rate',
                null,
                __(
                    VALIDATOR_INVALID_DECIMAL_MESSAGE,
                    __('Exchange Rate')
                )
            )
            ->requirePresence(
                'exchange_rate',
                'create',
                __(
                    VALIDATOR_FIELD_REQUIRED_MESSAGE,
                    __('Exchange Rate')
                )
            );

        $validator
            ->boolean(
                'hidden',
                __(
                    VALIDATOR_INVALID_BOOLEAN_MESSAGE,
                    __('Hidden')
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
        $rules->add($rules->isUnique(['code']), ['errorField' => 'code']);

        return $rules;
    }
}
