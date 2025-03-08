<?php
/**
 * Flash info element
 * 
 * @var \App\View\AppView $this
 * @var string $message
 */

echo $this->element('BootstrapUI.flash/default', [
    'message' => $message, 
    'params' => [
        'class' => 'alert alert-info',
        'icon' => null,
        'attributes' => []
    ]
]);
