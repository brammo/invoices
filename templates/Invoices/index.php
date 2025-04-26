<?php
/**
 * Invoices index template
 * 
 * @var \App\View\AppView $this
 * @var \Cake\ORM\ResultSet $invoices
 */

$this->extend('/Layout/default');

$this->assign('title', __('Invoices'));
$this->append('buttons', $this->Button->create(['action' => 'add']));

?>
<div class="card">
    <div class="card-body p-3">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-end w-1"><?= $this->Paginator->sort('number') ?></th>
                        <th><?= $this->Paginator->sort('Clients.name', __('Client')) ?></th>
                        <th class="text-end"><?= $this->Paginator->sort('date') ?></th>
                        <th class="text-end"><?= $this->Paginator->sort('total') ?></th>
                        <th class="actions"><?= __('Actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $invoice): ?>
                        <tr>
                            <td class="text-end">
                                <?= $this->Html->link(
                                        $invoice->number, 
                                        ['action' => 'view', $invoice->id],
                                        ['class' => 'btn btn-outline-primary btn-sm w-100']
                                    ) 
                                ?>
                            </td>
                            <td><?= h($invoice->client->name) ?></td>
                            <td class="text-end"><?= $invoice->date ?></td>
                            <td class="text-end">
                                <?= $this->Number->currency($invoice->total, $invoice->currency) ?>
                            </td>
                            <td class="action">
                                <?= $this->Button->edit(
                                        [
                                            'action' => 'edit', 
                                            $invoice->id,
                                            '?' => ['redirect' => (string)$this->request->getUri()]
                                        ], 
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
    <div class="card-footer">
        <?= $this->element('pagination') ?>
    </div>
</div>
