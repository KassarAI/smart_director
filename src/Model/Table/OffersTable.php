<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Offers: what a company sells or provides. Shares its shape with DemandsTable.
 */
class OffersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('offers');
        $this->setDisplayField('offer_title');
        $this->setPrimaryKey('id');

        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
        ]);
        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('offer_title', 'create')
            ->notEmptyString('offer_title', __('Please enter a title'))
            ->maxLength('offer_title', 255)
            ->requirePresence('company_id', 'create')
            ->requirePresence('user_id', 'create');

        return $validator;
    }
}
