<?php
use Cake\Core\Configure;

/**
 * Invoices add template
 * 
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Invoice $invoice
 */

$this->extend('/Layout/default');
$this->assign('title', __x('noun', 'Create'));
$this->Breadcrumbs->add(__('Invoices'), ['action' => 'index']);
?>
<?= $this->Form->create($invoice) ?>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md">
                <?= $this->Form->control('company_id') ?>
            </div>
            <div class="col-md">
                <?= $this->Form->control('client_id') ?>
            </div>
            <div class="col-md">
                <?= $this->Form->control('type', [
                        'options' => Configure::read('Invoice.types')
                    ])
                ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md">
                <?= $this->Form->control('number') ?>
            </div>
            <div class="col-md">
                <?= $this->Form->control('date') ?>
            </div>
            <div class="col-md">
                <?= $this->Form->control('currency', [
                        'options' => Configure::read('Invoice.currencies')
                    ]) 
                ?>
            </div>
            <div class="col-md">
                <?= $this->Form->control('vat_percent', [
                        'options' => Configure::read('Invoice.vatPercents')
                    ]) 
                ?>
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
                <tbody id="items">
                    <tr>
                        <td>
                            <?= $this->Form->hidden("items.0.id") ?>
                            <?= $this->Form->text("items.0.title") ?>
                        </td>
                        <td>
                            <?= $this->Form->number("items.0.quantity", [
                                    'min' => 1,
                                    'max' => 100,
                                    'style' => 'width:6rem'
                                ]) 
                            ?>
                        </td>
                        <td>
                            <?= $this->Form->number("items.0.price", [
                                    'style' => 'width:8rem'
                                ])
                            ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mt-3 text-end">
            <button id="add-item" class="btn btn-outline-success btn-sm">
                <?= $this->Html->icon('plus-circle') ?>
                <?= __('Add row') ?>
            </button>
        </div>
    </div>
    <div class="card-footer">
        <?= $this->Form->button(__d('admin', 'Save'), ['class' => 'btn btn-success fw-bold']) ?>
        <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-link text-danger']) ?>
    </div>
</div>
<?= $this->Form->end() ?>
<?php $this->append('script') ?>
<script>
    const addItemBtn = document.querySelector('#add-item')
    addItemBtn.addEventListener('click', (e) => {
        e.preventDefault();
        const itemsContainer = document.querySelector('#items');
        const rowCount = itemsContainer.querySelectorAll('tr').length;
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
                <td>
                    <input type="hidden" name="items[${rowCount}][id]" />
                    <input type="text" name="items[${rowCount}][title]" class="form-control" />
                </td>
                <td>
                    <input type="number" name="items[${rowCount}][quantity]" class="form-control" min="1" max="100" style="width:6rem" />
                </td>
                <td>
                    <input type="number" name="items[${rowCount}][price]" class="form-control" style="width:8rem" />
                </td>
                <td class="w-1">
                    <button type="button" title="<?= __('Delete row') ?>" class="btn btn-outline-danger btn-sm delete-item">
                        <?= $this->Html->icon('trash') ?>
                    </button>
                </td>
            `;
        itemsContainer.appendChild(newRow);
    });
    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest('.delete-item')) {
            e.preventDefault();
            const row = e.target.closest('tr');
            row.remove();
        }
    });
</script>
<?php $this->end() ?>
