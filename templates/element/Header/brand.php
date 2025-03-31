<?php
/**
 * Header brand element
 * 
 * @var \App\View\AppView $this
 */
use Cake\Core\Configure;

echo $this->Html->link(
    Configure::read('Brand.logo'), 
    [
        'controller' => 'Dashboard', 
        'action' => 'index'
    ],
    [
        'escape' => false, 
        'class' => 'navbar-brand'
    ]
);
