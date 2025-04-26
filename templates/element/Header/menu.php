<?php
/**
 * Header menu element
 * 
 * @var \App\View\AppView $this
 */

$name = $this->Identity->get('name');

$menu = [
    [
        'title' => 'Account',
        'icon' => 'person-vcard',
        'url' => ['controller' => 'Account', 'action' => 'index'],
    ],
    [
        'title' => 'Log out',
        'icon' => 'box-arrow-right',
        'url' => ['controller' => 'User', 'action' => 'logout'],
    ],
];
?>
<ul class="navbar-nav">
    <li class="nav-item dropdown">
        <button class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <?= $this->Html->icon('person-circle') ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-end position-absolute">
            <?php 
            foreach ($menu as $item) {
                $title = __($item['title']);
                if (isset($item['icon'])) {
                    $title = $this->Html->icon($item['icon']) . ' ' . $title;
                }
                echo $this->Html->link($title, $item['url'], ['escape' => false, 'class' => 'dropdown-item']); 
            }
            ?>
        </ul>
    </li>
</ul>
