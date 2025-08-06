<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * VotesFixture
 */
class VotesFixture extends TestFixture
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
                'recipe_id' => 1,
                'vote' => 1,
                'created' => '2025-07-14 10:09:11',
            ],
        ];
        parent::init();
    }
}
