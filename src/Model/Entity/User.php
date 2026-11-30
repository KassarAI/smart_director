<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\Auth\DefaultPasswordHasher;

class User extends Entity
{
    protected $_accessible = [ 
        "company_id" => true,
        "tmplt_id" => true,
        "user_fullname" => true,
        "email" => true,
        "password" => true,
        "user_role" => true,
        "user_token" => true,
        "user_mobile" => true,
        "user_phone" => true,
        "user_country" => true,
        "user_city" => true,
        "user_address" => true,
        "user_job" => true,
        "user_shortdesc" => true,
        "user_desc" => true, 
        "user_configs" => true,
        "stat_lastlogin" => true,
        "stat_created" => true,
        "stat_logins" => true,
        "stat_ip" => true,
        "rec_state" => true, 

    ];

    protected $_hidden = [
        'password',
    ];

    protected function _setPassword(string $password): ?string
    {
        if (strlen($password) > 0) {
            return (new DefaultPasswordHasher())->hash($password);
        }
    }
}
