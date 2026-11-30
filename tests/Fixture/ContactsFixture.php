<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ContactsFixture
 */
class ContactsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'user_id' => 1,
                'category_id' => 1,
                'contact_fullname' => 'Lorem ipsum dolor sit amet',
                'contact_mobile' => 1,
                'contact_phone' => 1,
                'contact_email' => 'Lorem ipsum dolor sit amet',
                'contact_configs' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'contact_country' => 'Lorem ipsum dolor sit amet',
                'contact_language' => 'Lorem ipsum dolor sit amet',
                'stat_shares' => 1,
                'stat_views' => 1,
                'stat_ip' => 'Lorem ipsum dolor sit amet',
                'stat_created' => '2026-10-16 16:08:50',
                'rec_state' => 1,
            ],
        ];
        parent::init();
    }
}
