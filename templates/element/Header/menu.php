<?php
/**
 * Header menu element
 * 
 * @var \App\View\AppView $this
 */

$name = $this->Identity->get('name');

?>
<ul class="navbar-nav">
    <li class="nav-item dropdown">
        <button class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <?= $this->Html->icon('person-circle') ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-end position-absolute">
            <li>
                <?= $this->Html->link(
                        __('Profile'), 
                        ['controller' => 'User', 'action' => 'profile'],
                        ['class' => 'dropdown-item']
                    ) 
                ?>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <?= $this->Html->link(
                        __('Log out'), 
                        ['controller' => 'User', 'action' => 'logout'],
                        ['class' => 'dropdown-item']
                    ) 
                ?>
            </li>
        </ul>
    </li>
</ul>
