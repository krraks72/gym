<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Courses Model
 *
 * @property \App\Model\Table\ItemTypesTable&\Cake\ORM\Association\BelongsTo $ItemTypes
 * @property \App\Model\Table\TrainersTable&\Cake\ORM\Association\BelongsTo $Trainers
 * @property \App\Model\Table\CourseEnrollmentsTable&\Cake\ORM\Association\HasMany $CourseEnrollments
 * @property \App\Model\Table\PlanBillingCycleCoursesTable&\Cake\ORM\Association\HasMany $PlanBillingCycleCourses
 *
 * @method \App\Model\Entity\Course newEmptyEntity()
 * @method \App\Model\Entity\Course newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Course> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Course get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Course findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Course patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Course> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Course|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Course saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Course>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Course>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Course>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Course> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Course>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Course>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Course>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Course> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CoursesTable extends Table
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

        $this->setTable('courses');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('ItemTypes', [
            'foreignKey' => 'item_type_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Trainers', [
            'foreignKey' => 'trainer_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Taxes', [
            'foreignKey' => 'tax_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('CourseEnrollments', [
            'foreignKey' => 'course_id',
        ]);
        $this->hasMany('PlanBillingCycleCourses', [
            'foreignKey' => 'course_id',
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
        $name_field_max_length = 100;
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
                    'message' => __(COURSE_NAME_EXISTS_MESSAGE),
                ]
            );

        $validator
            ->nonNegativeInteger('item_type_id')
            ->notEmptyString('item_type_id');

        $validator
            ->nonNegativeInteger('trainer_id')
            ->notEmptyString('trainer_id');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->scalar('short_description')
            ->maxLength('short_description', 280)
            ->allowEmptyString('short_description');

        $validator
            ->decimal('total')
            ->requirePresence('total', 'create')
            ->notEmptyString('total');

        $validator
            ->boolean('hidden')
            ->notEmptyString('hidden');

        $validator
            ->nonNegativeInteger('qty')
            ->notEmptyString('qty');

        $validator
            ->date('start_date')
            ->requirePresence('start_date', 'create')
            ->notEmptyDate('start_date');

        $validator
            ->date('end_date')
            ->requirePresence('end_date', 'create')
            ->notEmptyDate('end_date');

        $validator
            ->add('pre_start_time', [
                'time' => [
                    'rule' => function ($value, $context) {
                        if ($value == null) return false;
                        try {
                            $time_parsed = \Cake\I18n\FrozenTime::parse($value)
                                ->i18nFormat('HH:mm');
                        } catch (\Exception $e) {
                            return false;
                        }
                        return true;
                    },
                    'message' => 'The start time provided has not valid.'
                ]
            ])
            ->notEmptyTime('pre_start_time');

        $validator
            ->nonNegativeInteger('duration_minutes')
            ->requirePresence('duration_minutes', 'create')
            ->notEmptyString('duration_minutes');

        $validator
            ->scalar('days')
            ->allowEmptyString('days');

        $validator
            ->nonNegativeInteger('tax_id')
            ->notEmptyString('tax_id');

        $validator
            ->scalar('picture')
            ->allowEmptyFile('picture');

        $validator
            ->allowEmptyFile('avatar')
            ->add('avatar', [
                'mime' => [
                    'rule' => function ($value, $context) {
                        $mime = strtolower($value->getClientMediaType());
                        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                        return in_array($mime, $allowedMimeTypes);
                    },
                    'message' => 'The uploaded file must be of image type such as png, jpg, jpeg.'
                ],
                'filesize' => [
                    'rule' => function ($value) {
                        if ($value->getSize() > 2097152) {
                            return false;
                        }
                        return true;
                    },
                    'message' => 'Image file size must be less than 2MB'
                ],
            ]);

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
        $rules->add($rules->existsIn('trainer_id', 'Trainers'), ['errorField' => 'trainer_id']);
        $rules->add($rules->existsIn('tax_id', 'Taxes'), ['errorField' => 'tax_id']);

        return $rules;
    }
}
