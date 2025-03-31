<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;

/**
 * Application Controller
 */
class AppController extends Controller
{
    /**
     * Initialization hook method.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        // Load flash component
        $this->loadComponent('Flash');

        // Load authentication component
        $this->loadComponent('Authentication.Authentication');
    }
}
