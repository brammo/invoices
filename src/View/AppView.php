<?php
declare(strict_types=1);

namespace App\View;

use Cake\View\View;

/**
 * Application View
 */
class AppView extends View
{
    /**
     * Initialization hook method.
     *
     * @return void
     */
    public function initialize(): void
    {
        $this->addHelper('Flash', ['className' => 'BootstrapUI.Flash']);
        $this->addHelper('Html', ['className' => 'BootstrapUI.Html']);
        $this->addHelper('Form', ['className' => 'BootstrapUI.Form']);
        $this->addHelper('Breadcrumbs', ['className' => 'BootstrapUI.Breadcrumbs']);
        $this->addHelper('Paginator', ['className' => 'BootstrapUI.Paginator']);
        $this->addHelper('Authentication.Identity');
    }
}
