<?php
/**
 * Account profile template
 * 
 * @var \App\View\AppView $this
 */

$this->extend('/Layout/default');

$this->assign('title', __('Profile'));
$this->Breadcrumbs->add(__('Account'), ['acttion' => 'index']);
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
