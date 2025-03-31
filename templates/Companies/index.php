<?php
/**
 * Companies index template
 * 
 * @var \App\View\AppView $this
 */

$this->assign('title', __('Companies'));

$this->append('buttons', $this->Button->create(['action' => 'add']));

$this->extend('/Layout/default');

if ($companies->isEmpty()) {
    return;
}
?>
<div class="card p-3">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('reg_number', __('Registration Number')) ?></th>
                    <th><?= $this->Paginator->sort('Countries.name', __('Country')) ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($companies as $company): ?>
                    <tr>
                        <td><?= $this->Html->link($company->name, ['action' => 'view', $company->id]) ?></td>
                        <td><?= h($company->reg_number) ?></td>
                        <td><?= h($company->country->name) ?></td>
                        <td class="action">
                            <?= $this->Button->edit(
                                    ['action' => 'edit', $company->id], 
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
