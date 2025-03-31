<?php
/**
 * Dashboard template
 * 
 * @var \App\View\AppView $this
 */

$this->assign('title', __('Dashboard'));

$this->set('hidePageHeader', true);

$this->extend('/Layout/default');
?>
