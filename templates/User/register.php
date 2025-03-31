<?php
/**
 * User register template
 * 
 * @var \App\View\AppView $this
 */

$this->assign('title', __('Create an Account'));

$this->extend('/Layout/user');
?>
<div class="card mb-3">
    <div class="card-body p-4">
        <h2 class="card-title mb-3 fs-4 text-primary text-center">
            <?= __('Create an Account') ?>
        </h2>
        <?= $this->Flash->render() ?>
        <?= $this->Form->create($user) ?>
        <?= $this->Form->control('name', ['label' => __('Your Name')]) ?>
        <?= $this->Form->control('email', ['label' => __('Your Email')]) ?>
        <?= $this->Form->control('password') ?>
        <?= $this->Form->button(__('Create Account'), ['class' => 'btn btn-primary w-100']) ?>
        <?= $this->Form->end() ?>
    </div>
</div>
<p class="small mb-0 text-center">
    <?= __('Already have an account?') ?> 
    <?= $this->Html->link(__('Log in'), ['action' => 'login']) ?> 
</p>
