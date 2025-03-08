<?php
/**
 * Flash default element
 * 
 * @var \App\View\AppView $this
 * @var string $message
 * @var array $params
 */

echo $this->element('BootstrapUI.flash/default', compact('message', 'params'));
