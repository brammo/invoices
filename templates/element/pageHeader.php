<?php
/**
 * Page Header element
 * 
 * @var \Admin\View\AppView $this
 */

if ($this->get('hidePageHeader')) {
    return;
}

$this->Breadcrumbs->prepend(
    $this->Html->icon('grid') . ' ' . __('Dashboard'), 
    ['controller' => 'Dashboard', 'action' => 'index'],
    ['title' => __('Dashboard')]
);
?>
<section class="page-header d-md-flex align-items-center p-3">
    <div>
        <?= $this->Breadcrumbs->render() ?>
        <h1 class="mt-0 mb-2 mb-md-0 fs-3 fw-bold">
            <?= h($this->fetch('title')) ?>
        </h1>
    </div>
    <div class="buttons ms-md-auto">
        <?= $this->fetch('buttons') ?>
    </div>
</section>
