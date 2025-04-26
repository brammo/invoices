<?php
/**
 * Companies edit template
 * 
 * @var \App\View\AppView $this
 */

$this->assign('title', __x('noun', 'Edit'));

$this->Breadcrumbs->add(__('Companies'), ['action' => 'index']);
$this->Breadcrumbs->add($company->name, ['action' => 'view', $company->id]);

$this->extend('/Layout/default');
?>
<?= $this->Form->create($company) ?>
    <div class="card">
        <div class="card-body">
            <?= $this->Form->control('name') ?>
            <div class="row">
                <div class="col-md">
                    <?= $this->Form->control('address', ['rows' => 4]) ?>
                    <?= $this->Form->control('country_id') ?>
                    <?= $this->Form->control('reg_number', ['label' => __('Registration Number')]) ?>
                    <?= $this->Form->control('vat_number', ['label' => __('VAT Number')]) ?>
                    <?= $this->Form->control('representative', ['label' => __('Representative')]) ?>
                </div>
                <div class="col-md">
                    <?= $this->Form->control('email') ?>
                    <?= $this->Form->control('telephone') ?>
                    <?= $this->Form->control('website') ?>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <?= $this->Form->button(__d('admin', 'Save'), ['class' => 'btn btn-success fw-bold']) ?>
            <?= $this->Html->link(
                    __('Cancel'), 
                    ['action' => 'view', $company->id], 
                    ['class' => 'btn btn-link text-danger']
                ) 
            ?>
        </div>
    </div>
<?= $this->Form->end() ?>
