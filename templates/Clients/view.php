<?php
/**
 * Clients index template
 * 
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 * @var \Cake\ORM\ResultSet $invoices
 */

use Cake\Core\Configure;

$this->extend('/Layout/default');

$this->assign('title', $client->name);
$this->Breadcrumbs->add(__('Clients'), ['action' => 'index']);
$this->append('buttons', $this->Button->edit([
    'action' => 'edit', 
    $client->id,
    '?' => ['redirect' => (string)$this->request->getUri()]
]));
if ($invoices->isEmpty()) {
    $this->append('buttons', $this->Button->delete(['action' => 'delete', $client->id]));
}

$statusColors = Configure::read('Status.colors');
?>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md">
                <dl>
                    <dt><?= __('Country') ?></dt>
                    <dd><?= h($client->country->name) ?></dd>

                    <dt><?= __('Address') ?></dt>
                    <dd><?= nl2br(h($client->address)) ?></dd>

                    <dt><?= __('Registration Number') ?></dt>
                    <dd><?= h($client->reg_number) ?></dd>

                    <dt><?= __('VAT Number') ?></dt>
                    <dd><?= h($client->vat_number) ?></dd>

                    <dt><?= __('Representative') ?></dt>
                    <dd><?= h($client->representative) ?></dd>
                </dl>
            </div>
            <div class="col-md">
                <dl>
                    <dt><?= __('Telephone') ?></dt>
                    <dd><?= h($client->telephone) ?></dd>

                    <dt><?= __('Email') ?></dt>
                    <dd><?= h($client->email) ?></dd>

                    <dt><?= __('Website') ?></dt>
                    <dd><?php 
                        if ($client->website) {
                            echo $this->Html->link($client->website, $client->website, ['target' => '_blank']);
                        } 
                    ?></dd>

                    <dt><?= __('Status') ?></dt>
                    <dd><?= $this->Html->badge(__($client->status), ['class' => $statusColors[$client->status]]) ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>
<?php 
if ($invoices->isEmpty()) {
    return;
}
?>
<div class="card mt-3">
    <div class="card-header">
        <h2 class="card-title fs-5 m-0"><?= __('Invoices') ?></h2>
    </div>
    <div class="card-body p-2">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-end w-1"><?= __('Number') ?></th>
                        <th class="text-end"><?= __('Date') ?></th>
                        <th class="text-end"><?= __('Total') ?></th>
                        <th class="actions"><?= __('Actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $invoice): ?>
                        <tr>
                            <td class="text-end">
                                <?= $this->Html->link(
                                        $invoice->number, 
                                        ['controller' => 'Invoices', 'action' => 'view', $invoice->id],
                                        ['class' => 'btn btn-outline-primary btn-sm w-100']
                                    ) 
                                ?>
                            </td>
                            <td class="text-end"><?= $invoice->date ?></td>
                            <td class="text-end">
                                <?= $this->Number->currency($invoice->total, $invoice->currency) ?>
                            </td>
                            <td class="action">
                                <?= $this->Button->edit(
                                        ['action' => 'edit', $invoice->id], 
                                        ['style' => 'compact', 'size' => 'sm']
                                    ) 
                                ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
