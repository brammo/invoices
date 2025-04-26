<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

/**
 * Clients Controller
 *
 * @property \App\Model\Table\ClientsTable $Clients
 */
class ClientsController extends AppController
{
    /**
     * List clients
     *
     * @return void Renders view
     */
    public function index(): void
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $query = $this->Clients->find()
            ->where(['user_id' => $userId])
            ->contain('Countries');

        $this->set('clients', $this->paginate($query, [
            'order' => ['Clients.name' => 'asc'],
        ]));
    }

    /**
     * View client
     *
     * @param int $id Client id.
     * @return void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view(int $id): void
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $client = $this->Clients->find()
            ->where([
                'Clients.id' => $id,
                'Clients.user_id' => $userId
            ])
            ->contain('Countries')
            ->firstOrFail();

        $invoices = $this->Clients->Invoices->findByClientId($id)
            ->orderDesc('date')
            ->all();

        $this->set(compact('client', 'invoices'));
    }

    /**
     * Add client
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add(): ?Response
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $client = $this->Clients->newEmptyEntity();
        if ($this->request->is('post')) {

            $client = $this->Clients->patchEntity($client, $this->request->getData());
            $client->user_id = $userId;

            if ($this->Clients->save($client)) {
                $this->Flash->success(__('The client has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The client could not be saved. Please, try again.'));
        } else {
            $client->country_id = 34;
        }

        $countries = $this->Clients->Countries->find('list', order: 'Countries.name')->all();
        $this->set(compact('client', 'countries'));

        return null;
    }

    /**
     * Edit client
     *
     * @param int $id Company id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit(int $id): ?Response
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $client = $this->Clients->find()
            ->where([
                'Clients.id' => $id,
                'Clients.user_id' => $userId
            ])
            ->contain('Countries')
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {

            $client = $this->Clients->patchEntity($client, $this->request->getData());

            if ($this->Clients->save($client)) {
                $this->Flash->success(__('The client has been saved.'));
                return $this->redirect($this->request->getQuery('redirect') ?? ['action' => 'index']);
            }

            $this->Flash->error(__('The client could not be saved.') . ' ' . __('Please, try again.'));
        }

        $countries = $this->Clients->Countries->find('list', order: 'Countries.name')->all();
        $this->set(compact('client', 'countries'));

        return null;
    }

    /**
     * Delete client
     *
     * @param int $id Company id.
     * @return \Cake\Http\Response Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $userId = $this->Authentication->getIdentity()->get('id');

        $client = $this->Clients->find()
            ->where([
                'Clients.id' => $id,
                'Clients.user_id' => $userId
            ])
            ->firstOrFail();

        $invoicesCount = $this->Client->Invoices->find('count')->where(['client_id' => $id]);

        if ($invoicesCount == 0 && $this->Clients->delete($client)) {
            $this->Flash->success(__('The client has been deleted.'));
        } else {
            $this->Flash->error(__('The client could not be deleted.') . ' ' . __('Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
