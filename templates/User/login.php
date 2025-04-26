<?php
/**
 * User login template
 * 
 * @var \App\View\AppView $this
 */

$this->extend('/Layout/user');

$this->assign('title', __('Login'));
?>
<div class="card mb-3">
    <div class="card-body p-4">
        <?= $this->Flash->render() ?>
        <?= $this->Form->create() ?>
        <?= $this->Form->control('email', ['label' => __('Email')]) ?>
        <?= $this->Form->control('password', ['label' => __('Password')]) ?>
        <?= $this->Form->control('remember_me', ['type' => 'checkbox', 'label' => __('Remember me')]) ?>
        <?= $this->Form->button(__('Log in'), ['class' => 'btn-primary w-100']) ?> 
        <?= $this->Form->end() ?>
    </div>
</div>
<p class="small mb-0 text-center">
    <?= __('Don\'t have account?') ?> 
    <?= $this->Html->link(__('Register'), ['action' => 'register']) ?> 
</p>
