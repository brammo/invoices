<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Client Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int $country_id
 * @property string $name
 * @property string $address
 * @property string $reg_number
 * @property string $vat_number
 * @property string $representative
 * @property string $email
 * @property string $telephone
 * @property string $website
 * @property string $logo
 * @property string $status
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Country $country
 * @property \App\Model\Entity\Invoice[] $invoices
 */
class Client extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'user_id' => true,
        'country_id' => true,
        'name' => true,
        'address' => true,
        'reg_number' => true,
        'vat_number' => true,
        'representative' => true,
        'email' => true,
        'telephone' => true,
        'website' => true,
        'logo' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'country' => true,
        'invoices' => true,
    ];
}
