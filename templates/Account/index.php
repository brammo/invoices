<?php
/**
 * Account index template
 * 
 * @var \App\View\AppView $this
 * @var \Cake\ORM\ResultSet $companies
 */

$this->extend('/Layout/default');

$this->assign('title', __('Account'));
?>
<div class="row">
    <?php foreach ($companies as $company): ?>
    <?php endforeach ?>
</div>
