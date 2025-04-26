<?php
/**
 * Pagination element
 * 
 * @var \App\View\AppView $this
 */
?>
<div class="d-lg-flex justify-content-between align-items-center">
    <?= $this->Paginator->links([
            'first' => $this->Html->icon('chevron-double-left'),
            'prev' => $this->Html->icon('chevron-left'),
            'next' => $this->Html->icon('chevron-right'),
            'last' => $this->Html->icon('chevron-double-right'),
            'modulus' => 2,
            'escape' => false
        ]) 
    ?>
    <div class="mt-3 mt-lg-0">
        <?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, {{current}} records out of {{count}} total')) ?>
    </div>
</div>
