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
    $this->Html->icon('grid'), 
    ['controller' => 'Dashboard', 'action' => 'index'],
    ['title' => __('Dashboard')]
);
?>
<section class="page-header">
    <div class="container py-3">
        <?= $this->Breadcrumbs->render() ?>
        <div class="d-md-flex mt-2">
            <h1 class="mt-0 mb-2 mb-md-0 fs-3 fw-bold">
                <?= h($this->fetch('title')) ?>
            </h1>
            <div class="buttons ms-md-auto">
                <?= $this->fetch('buttons') ?>
            </div>
        </div>
    </div>
</section>
