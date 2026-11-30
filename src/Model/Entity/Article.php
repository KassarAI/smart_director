<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Article Entity
 *
 * @property int $id
 * @property int|null $language_id
 * @property int|null $category_id
 * @property int|null $user_id
 * @property string $article_title
 * @property string $article_body
 * @property int|null $article_tags
 * @property int|null $seo_keywords
 * @property int|null $seo_desc
 * @property int $stat_created
 * @property int|null $stat_views
 * @property int|null $stat_shares
 * @property int|null $rec_state
 *
 * @property \App\Model\Entity\Language $language
 * @property \App\Model\Entity\Category $category
 * @property \App\Model\Entity\User $user
 */
class Article extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        'language_id' => true,
        'category_id' => true,
        'user_id' => true,
        'article_title' => true,
        'article_body' => true,
        'article_photo' => true,
        'article_tags' => true,
        'article_src' => true,
        'seo_keywords' => true,
        'seo_desc' => true,
        'stat_created' => true,
        'stat_views' => true,
        'stat_shares' => true,
    ];

    protected function _getRecState($state)
    {
        return (int)$state;
    }
}
