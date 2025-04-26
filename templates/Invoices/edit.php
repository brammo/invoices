<?php
/**
 * Invoices edit template
 * 
 * @var \App\View\AppView $this
 */

$this->assign('title', __x('noun', 'Edit'));

$this->Breadcrumbs->add(__('Invoices'), ['action' => 'index']);
$this->Breadcrumbs->add($invoice->number, ['action' => 'view', $invoice->id]);

$this->extend('/Layout/default');
?>
<?= $this->Form->create($invoice) ?>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md">
                    <?= $this->Form->control('number') ?>
                </div>
                <div class="col-md">
                    <?= $this->Form->control('date') ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md">
                    <?= $this->Form->control('client_id') ?>
                </div>
                <div class="col-md">
                    <?= $this->Form->control('company_id') ?>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th><?= __('Description') ?></th>
                            <th class="text-end w-1"><?= __('Quantity') ?></th>
                            <th class="text-end w-1"><?= __('Price') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoice->items as $i => $item): ?>
                            <tr>
                                <td>
                                    <?= $this->Form->hidden("items.$i.id") ?>
                                    <?= $this->Form->text("items.$i.title") ?>
                                </td>
                                <td>
                                    <?= $this->Form->number("items.$i.quantity", [
                                            'style' => 'width:6rem'
                                        ]) 
                                    ?>
                                </td>
                                <td><?= $this->Form->number("items.$i.price", ['style' => 'width:8rem']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3 text-end">
                <button id="add-item" class="btn btn-outline-success btn-sm">
                    <?= $this->Html->icon('plus-circle') ?>
                    Добави ред
                </button>
            </div>
        </div>
        <div class="card-footer">
            <?= $this->Form->button(__d('admin', 'Save'), ['class' => 'btn btn-success fw-bold']) ?>
            <?= $this->Html->link(
                    __('Cancel'), 
                    ['action' => 'view', $invoice->id], 
                    ['class' => 'btn btn-link text-danger']
                ) 
            ?>
        </div>
    </div>
<?= $this->Form->end() ?>
<?php $this->append('script') ?>
    <script>
        const addItemBtn = document.querySelector('#add-item')
        addItemBtn.addEventListener('click', (e) => {
            console.log('Add item');
            e.preventDefault();
        });
    </script>
<?php $this->end() ?>
