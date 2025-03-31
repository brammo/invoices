<?php
/**
 * Header element
 * 
 * @var \App\View\AppView $this
 */
?>
<header class="navbar navbar-expand-lg sticky-top bg-white shadow-sm" data-bs-theme="light">
    <nav class="container-fluid flex-wrap flex-lg-nowrap" aria-label="<?= __('Main navigation') ?>">
        <?= $this->element('Header/toggler') ?>
        <?= $this->element('Header/brand') ?>
        <?= $this->element('Header/menu') ?>
    </nav>
</header>
