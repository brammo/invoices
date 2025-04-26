<?php
/**
 * Clients index template
 * 
 * @var \App\View\AppView $this
 * @var Cake\Datasource\Paging\PaginatedResultSet $clients
 */

use Cake\Core\Configure;

$this->extend('/Layout/default');

$this->assign('title', __('Clients'));
$this->append('buttons', $this->Button->create(['action' => 'add']));

if ($clients->isEmpty()) {
    return;
}

$statusColors = Configure::read('Status.colors');
?>
<div class="card">
    <div class="card-body p-3">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th><?= $this->Paginator->sort('name') ?></th>
                        <th><?= $this->Paginator->sort('reg_number', __('Registration Number')) ?></th>
                        <th><?= $this->Paginator->sort('Countries.name', __('Country')) ?></th>
                        <th><?= $this->Paginator->sort('status') ?></th>
                        <th class="actions"><?= __('Actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $client): ?>
                        <tr>
                            <td><?= $this->Html->link($client->name, ['action' => 'view', $client->id]) ?></td>
                            <td><?= h($client->reg_number) ?></td>
                            <td><?= h($client->country->name) ?></td>
                            <td>
                                <?= $this->Html->badge(
                                        __($client->status), 
                                        ['class' => $statusColors[$client->status]]
                                    ) 
                                ?>
                            </td>
                            <td class="action">
                                <?= $this->Button->edit(
                                        [
                                            'action' => 'edit', 
                                            $client->id, 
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
