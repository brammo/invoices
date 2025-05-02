<?php

declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

/**
 * Invoices Controller
 *
 * @property \App\Model\Table\InvoicesTable $Invoices
 */
class InvoicesController extends AppController
{
    /**
     * List invoices
     *
     * @return void Renders view
     */
    public function index(): void
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $query = $this->Invoices->find()
            ->where(['Invoices.user_id' => $userId])
            ->contain(['Clients', 'Companies']);

        $this->set('invoices', $this->paginate($query, [
            'order' => ['Invoices.number' => 'desc'],
        ]));
    }

    /**
     * View invoice
     *
     * @param int $id Invoice id.
     * @return void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view(int $id): void
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $invoice = $this->Invoices->find()
            ->where([
                'Invoices.id' => $id,
                'Invoices.user_id' => $userId
            ])
            ->contain(['Clients', 'Companies', 'Items'])
            ->firstOrFail();

        $this->set(compact('invoice'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add(): ?Response
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $invoice = $this->Invoices->newEmptyEntity();
        if ($this->request->is('post')) {

            $invoice = $this->Invoices->patchEntity($invoice, $this->request->getData());
            $invoice->user_id = $userId;

            if ($this->Invoices->save($invoice)) {
                $this->Flash->success(__('The invoice has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The invoice could not be saved.') . ' ' . __('Please, try again.'));
        }

        $this->set(compact('invoice'));

        $this->set(
            'clients',
            $this->Invoices->Clients->find('list')
                ->where(['user_id' => $userId, 'status' => 'Active'])
                ->orderBy('name')
                ->all()
        );

        $this->set(
            'companies',
            $this->Invoices->Companies->find('list')
                ->where(['user_id' => $userId])
                ->orderBy('name')
                ->all()
        );

        return null;
    }

    /**
     * Edit invoice
     *
     * @param int $id Invoice id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit(int $id): ?Response
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $invoice = $this->Invoices->find()
            ->where([
                'Invoices.id' => $id,
                'Invoices.user_id' => $userId
            ])
            ->contain(['Items'])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {

            $invoice = $this->Invoices->patchEntity($invoice, $this->request->getData(), [
                'associated' => ['Items']
            ]);

            if ($this->Invoices->save($invoice)) {
                $this->Flash->success(__('The invoice has been saved.'));
                return $this->redirect($this->request->getQuery('redirect') ?: ['action' => 'index']);
            }

            $this->Flash->error(__('The invoice could not be saved.') . ' ' . __('Please, try again.'));
        }

        $this->set(compact('invoice'));

        $this->set(
            'clients',
            $this->Invoices->Clients->find('list')
                ->where(['user_id' => $userId])
                ->orderBy('name')
                ->all()
        );

        $this->set(
            'companies',
            $this->Invoices->Companies->find('list')
                ->where(['user_id' => $userId])
                ->orderBy('name')
                ->all()
        );

        return null;
    }

    /**
     * Delete method
     *
     * @param string|null $id Invoice id.
     * @return \Cake\Http\Response Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $userId = $this->Authentication->getIdentity()->get('id');

        $invoice = $this->Invoices->find()
            ->where([
                'Invoices.id' => $id,
                'Invoices.user_id' => $userId
            ])
            ->firstOrFail();

        if ($this->Invoices->delete($invoice)) {
            $this->Flash->success(__('The invoice has been deleted.'));
        } else {
            $this->Flash->error(__('The invoice could not be deleted.') . ' ' . __('Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
