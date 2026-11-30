<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Contact Entity
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $category_id
 * @property string $contact_fullname
 * @property int|null $contact_mobile
 * @property int|null $contact_phone
 * @property string|null $contact_email
 * @property string|null $contact_configs
 * @property string|null $contact_country
 * @property string|null $contact_language
 * @property int|null $stat_shares
 * @property int|null $stat_views
 * @property string|null $stat_ip
 * @property \Cake\I18n\FrozenTime|null $stat_created
 * @property int|null $rec_state
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Category $category
 */
class Contact extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'user_id' => true,
        'category_id' => true,
        'contact_fullname' => true,
        'contact_mobile' => true,
        'contact_phone' => true,
        'contact_email' => true,
        'contact_configs' => true,
        'contact_country' => true,
        'contact_language' => true,
        'stat_shares' => true,
        'stat_views' => true,
        'stat_ip' => true,
        'stat_created' => true,
        'rec_state' => true,
        'user' => true,
        'category' => true,
    ];
}
