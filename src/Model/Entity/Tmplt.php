<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Tmplt extends Entity
{
    protected $_accessible = [
        "category_id" => true,
        "tmplt_name" => true,
        "tmplt_code" => true,
        "tmplt_photo" => true,
        "stat_created" => true,
        "stat_selects" => true,
        "stat_views" => true,
        "stat_shares" => true,
        "stat_saves" => true,
        "stat_downloads" => true,
        "rec_state" => true, 
    ];

}
