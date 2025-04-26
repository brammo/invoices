<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Invoice Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int $client_id
 * @property int $company_id
 * @property string $type
 * @property int $number
 * @property \Cake\I18n\Date $date
 * @property string $subtotal
 * @property string $vat
 * @property string $vat_percent
 * @property string $total
 * @property string $currency
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Client $client
 * @property \App\Model\Entity\Company $company
 * @property \App\Model\Entity\InvoiceItem[] $items
 */
class Invoice extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'user_id' => true,
        'client_id' => true,
        'company_id' => true,
        'type' => true,
        'number' => true,
        'date' => true,
        'subtotal' => true,
        'vat' => true,
        'vat_percent' => true,
        'total' => true,
        'currency' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'client' => true,
        'company' => true,
        'items' => true,
    ];
}
