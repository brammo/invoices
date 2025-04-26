<?php
/**
 * Companies index template
 * 
 * @var \App\View\AppView $this
 */

$this->extend('/Layout/default');

$this->assign('title', $company->name);
$this->Breadcrumbs->add(__('Companies'), ['action' => 'index']);
$this->Breadcrumbs->add(__('Clients'), ['action' => 'index']);
$this->append('buttons', $this->Button->edit([
    'action' => 'edit', 
    $company->id,
    '?' => ['redirect' => (string)$this->request->getUri()]
]));

?>
<div class="card">
    <div class="card-body">
        <dl>
            <dt><?= __('Country') ?></dt>
            <dd><?= h($company->country->name) ?></dd>

            <dt><?= __('Address') ?></dt>
            <dd><?= nl2br(h($company->address)) ?></dd>

            <dt><?= __('Registration Number') ?></dt>
            <dd><?= h($company->reg_number) ?></dd>

            <dt><?= __('VAT Number') ?></dt>
            <dd><?= h($company->vat_number) ?></dd>

            <dt><?= __('Representative') ?></dt>
            <dd><?= h($company->representative) ?></dd>

        </dl>
    </div>
</div>
