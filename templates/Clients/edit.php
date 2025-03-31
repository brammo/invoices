<?php
/**
 * Clients edit template
 * 
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 * @var \Cake\ORM\ResultSet $countries
 */

use Cake\Core\Configure;

$this->extend('/Layout/default');

$this->assign('title', __x('noun', 'Edit'));
$this->Breadcrumbs->add(__('Clients'), ['action' => 'index']);
$this->Breadcrumbs->add($client->name, ['action' => 'view', $client->id]);

$statuses = Configure::read('Client.statuses');
$statuses = array_combine($statuses, array_map('__', $statuses));
?>
<?= $this->Form->create($client) ?>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md">
                    <?= $this->Form->control('name') ?>
                    <?= $this->Form->control('country_id') ?>
                    <?= $this->Form->control('address', ['rows' => 4]) ?>
                    <?= $this->Form->control('reg_number', ['label' => __('Registration Number')]) ?>
                    <?= $this->Form->control('vat_number', ['label' => __('VAT Number')]) ?>
                    <?= $this->Form->control('representative', ['label' => __('Representative')]) ?>
                </div>
                <div class="col-md">
                    <?= $this->Form->control('email') ?>
                    <?= $this->Form->control('telephone') ?>
                    <?= $this->Form->control('website') ?>
                    <?= $this->Form->control('status', ['options' => $statuses]) ?>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <?= $this->Form->button(__d('admin', 'Save'), ['class' => 'btn btn-success fw-bold']) ?>
            <?= $this->Html->link(
                    __('Cancel'), 
                    ['action' => 'view', $client->id], 
                    ['class' => 'btn btn-link text-danger']
                ) 
            ?>
        </div>
    </div>
<?= $this->Form->end() ?>
