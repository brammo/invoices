<?php
/**
 * Sidebar element
 * 
 * @var \App\View\AppView $this
 */

use Cake\Routing\Router;

$menu = [
    'Dashboard' => [
        'title' => 'Dashboard',
        'icon' => 'grid'
    ],
    'Invoices' => [
        'title' => 'Invoices',
        'icon' => 'journal-text'
    ],
];
?>
<aside class="sidebar" id="sidebar">
    <ul class="sidebar-nav">
        <?php foreach ($menu as $controller => $item): ?>
            <?php
            $active = $controller == $this->request->getParam('controller');
            ?>
            <li class="nav-item">
                <a href="<?= Router::url(['controller' => $controller, 'action' => 'index']) ?>" class="nav-link<?php if ($active) { ?> active<?php } ?>">
                    <?= $this->Html->icon($item['icon']) ?>
                    <span><?= h(__($item['title'])) ?></span>
                </a>
            </li>
        <?php endforeach ?>
    </ul>
</aside>
