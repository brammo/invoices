<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use Cake\Controller\Controller;
use Cake\Event\EventInterface;

/**
 * Application Controller
 */
class AppController extends Controller
{
    /**
     * Logged user
     * 
     * @var \App\Model\Entity\User
     */
    protected $user = null;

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

    /**
     * Called before the controller action.
     * 
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event An Event instance
     * @return \Cake\Http\Response|null|void
     */
    public function beforeFilter(EventInterface $event)
    {
        $this->initUser();
    }

    private function initUser()
    {
        $this->user = $this->Authentication->getIdentity();

        if ($this->user && $this->user->current_company_id) {

            $companies = $this->fetchTable('Companies')->find('list')
                ->where(['user_id' => $this->user->id])
                ->orderBy('name')
                ->all();

            $this->set('userCompanies', $companies->toArray());
        }
    }
}
