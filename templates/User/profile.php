<?php
/**
 * User profile template
 * 
 * @var \App\View\AppView $this
 */

$this->assign('title', __('Profile'));

$this->Breadcrumbs->add(__('Account'));

$this->extend('/Layout/default');
?>
<div class="card">
    <div class="card-body">
        <dl>
            <dt><?= __('Name') ?></dt>
            <dd><?= h($user->name) ?></dd>
            <dt><?= __('Email') ?></dt>
            <dd><?= h($user->email) ?></dd>
        </dl>
    </div>
</div>
