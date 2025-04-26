<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * InvoicesFixture
 */
class InvoicesFixture extends TestFixture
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
                'client_id' => 1,
                'company_id' => 1,
                'type' => 'Lorem ipsum dolor ',
                'number' => 1,
                'date' => '2025-03-31',
                'subtotal' => 1.5,
                'vat' => 1.5,
                'vat_percent' => 1.5,
                'total' => 1.5,
                'currency' => 'L',
                'created' => '2025-03-31 16:36:02',
                'modified' => '2025-03-31 16:36:02',
            ],
        ];
        parent::init();
    }
}
