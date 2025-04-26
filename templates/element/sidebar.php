<?php
/**
 * Sidebar element
 * 
 * @var \App\View\AppView $this
 */

use Cake\Core\Configure;

$menu = Configure::read('Sidebar.menu');
$user = $this->Identity->get();
$currentCompany = $userCompanies[$user->current_company_id] ?? null;
$currentController = $this->request->getParam('controller');
?>
<aside class="sidebar offcanvas-lg offcanvas-start bg-white shadow-sm" tabindex="-1" id="sidebar" aria-labelledby="sidebarOffcanvasLabel">
    <div class="offcanvas-header">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close" data-bs-target="#sidebar"></button>
    </div>
    <div class="offcanvas-body p-lg-3">
        <?php if ($currentCompany): ?>
            
        <?php endif ?>
        <ul class="nav nav-pills flex-column flex-grow-1 mb-auto">
            <?php foreach ($menu as $name => $item): ?>
                <li class="nav-item">
                    <?php
                    $title = $item['title'] ?? __($name);
                    if (isset($item['icon'])) {
                        $title = $this->Html->icon($item['icon']) . ' ' . $title;
                    }
                    $controller = $item['controller'] ?? $name;
                    $url = [
                        'controller' => $controller, 
                        'action' => 'index'
                    ];
                    $options = [
                        'escape' => false,
                        'class' => 'nav-link'
                    ];
                    if ($controller == $currentController) {
                        $options['class'] .= ' active';
                    }
                    echo $this->Html->link($title, $url, $options);
                    ?>
                </li>
            <?php endforeach ?>
        </ul>
    </div>
</aside>
