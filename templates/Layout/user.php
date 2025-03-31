<?php
/**
 * User template
 * 
 * @var \App\View\AppView $this
 */

use Cake\Core\Configure;
?>
<section class="d-flex min-vh-100 flex-column align-items-center justify-content-center py-4">
    <div class="d-flex justify-content-center py-4">
        <?= Configure::read('Brand.logo') ?>
    </div>
    <?= $this->fetch('content') ?>
</section>
