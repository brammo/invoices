<?php
/**
 * Flash success element
 * 
 * @var \App\View\AppView $this
 * @var string $message
 */

echo $this->element('BootstrapUI.flash/default', [
    'message' => $message, 
    'params' => [
        'class' => 'alert alert-success',
        'icon' => null,
        'attributes' => []
    ]
]);
