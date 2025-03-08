<?php
/**
 * Header element
 * 
 * @var \App\View\AppView $this
 */
?>
<header>
    <div class="d-flex align-items-center justify-content-between">
        <a href="/" class="logo">
            Invoices
        </a>
        <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>
    <?= $this->element('header/menu') ?>
</header>
