<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class ArticlesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('articles');
        $this->setDisplayField('article_title');
        $this->setPrimaryKey('id');

        // $this->belongsTo('Categories', [
        //     'foreignKey' => 'category_id',
        // ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
        ]);
        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
        ]);
		// $this->addBehavior('Inc');
		// $this->addBehavior('OnlyActive');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');

        $validator
            ->scalar('article_title')
            ->maxLength('article_title', 255)
            ->requirePresence('article_title', 'create')
            ->notEmptyString('article_title');

        $validator
            ->scalar('article_body')
            ->requirePresence('article_body', 'create')
            ->notEmptyString('article_body');

        // $validator
        //     ->integer('article_tags')
        //     ->allowEmptyString('article_tags');

        // $validator
        //     ->integer('seo_keywords')
        //     ->allowEmptyString('seo_keywords');

        // $validator
        //     ->integer('seo_desc')
        //     ->allowEmptyString('seo_desc');

        // $validator
        //     ->integer('stat_created')
        //     ->requirePresence('stat_created', 'create')
        //     ->notEmptyString('stat_created');

        // $validator
        //     ->integer('stat_views')
        //     ->allowEmptyString('stat_views');

        // $validator
        //     ->integer('stat_shares')
        //     ->allowEmptyString('stat_shares');

        // $validator
        //     ->allowEmptyString('rec_state');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        // $rules->add($rules->existsIn(['language_id'], 'Languages'));
        // $rules->add($rules->existsIn(['category_id'], 'Categories'));
        $rules->add($rules->existsIn(['user_id'], 'Users'));

        return $rules;
    }
}
