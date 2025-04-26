<?php
/**
 * Companies index template
 * 
 * @var \App\View\AppView $this
 * @var \Cake\ORM\ResultSet $companies
 */

$this->extend('/Layout/default');

$this->assign('title', __('Companies'));
$this->append('buttons', $this->Button->create(['action' => 'add']));

if ($companies->isEmpty()) {
    return;
}
?>
<div class="row g-3 g-lg-4">
    <?php foreach ($companies as $company): ?>
        <div class="col-lg-6">
            <?= $this->element('Card/company', compact('company')) ?>
        </div>
    <?php endforeach ?>
</div>
