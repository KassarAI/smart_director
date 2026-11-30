<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class CompaniesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('companies');
        $this->setDisplayField('company_name');
        $this->setPrimaryKey('id');

        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
        ]);
        $this->belongsTo('Tmplts', [
            'foreignKey' => 'tmplt_id',
        ]);
        $this->hasMany('Users', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('Demands', [
            'foreignKey' => 'company_id',
        ]);
        $this->hasMany('Offers', [
            'foreignKey' => 'company_id',
        ]); 
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('company_name');

        return $validator;
    }
}
