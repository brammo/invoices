<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * InvoiceItem Entity
 *
 * @property int $id
 * @property int $invoice_id
 * @property string $title
 * @property string $price
 * @property int $quantity
 * @property int $position
 *
 * @property \App\Model\Entity\Invoice $invoice
 */
class InvoiceItem extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'invoice_id' => true,
        'title' => true,
        'price' => true,
        'quantity' => true,
        'position' => true,
        'invoice' => true,
    ];
}
