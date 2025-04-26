<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * User Controller
 *
 * @property \App\Model\Table\usersTable $Users
 */
class UserController extends AppController
{
    /**
     * Initialization hook method.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->defaultTable = 'Users';
    }


    /**
     * Called before the controller action.
     * 
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event An Event instance
     * @return \Cake\Http\Response|null|void
     */
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeRender($event);

        $this->Authentication->allowUnauthenticated(['login', 'register']);
    }

    /**
     * Login form
     * 
     * @return \Cake\Http\Response|null Renders the form or redirects to the dashboard
     */
    public function login(): ?Response
    {
        $result = $this->Authentication->getResult();

        // If the user is logged in send them away
        if ($result->isValid()) {
            return $this->redirect($this->Authentication->getLoginRedirect() ?? '/');
        }

        if ($this->request->is('post')) {
            $this->Flash->error(__('Invalid email or password'));
        }

        return null;
    }

    /**
     * Logs out a user
     * 
     * @return \Cake\Http\Response Redirects to the login form 
     */
    public function logout(): Response
    {
        $this->Authentication->logout();

        return $this->redirect(Configure::read('Auth.loginUrl'));
    }

    /**
     * Registration form
     * 
     * @return \Cake\Http\Response|null Renders the form or redirects to the dashboard
     */
    public function register(): ?Response 
    {
        $user = $this->Users->newEmptyEntity();

        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            $user->status = 'active';
            if ($this->Users->save($user)) {
                $this->Flash->success(__('Your account has been created successfuly'));
                return $this->redirect('/');
            }
        }

        $this->set(compact('user'));

        return null;
    }
}
