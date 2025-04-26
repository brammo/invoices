<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

/**
 * Companies Controller
 *
 * @property \App\Model\Table\CompaniesTable $Companies
 */
class CompaniesController extends AppController
{
    /**
     * List companies
     *
     * @return void Renders view
     */
    public function index(): void
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $companies = $this->Companies->find()
            ->where(['user_id' => $userId])
            ->orderBy('Companies.name')
            ->contain('Countries')
            ->all();

        $this->set(compact('companies'));
    }

    /**
     * View company
     *
     * @param int $id Company id.
     * @return void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view(int $id): void
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $company = $this->Companies->find()
            ->where([
                'Companies.id' => $id,
                'Companies.user_id' => $userId
            ])
            ->contain('Countries')
            ->firstOrFail();

        $this->set(compact('company'));
    }

    /**
     * Add company
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add(): ?Response
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $company = $this->Companies->newEmptyEntity();
        if ($this->request->is('post')) {

            $company = $this->Companies->patchEntity($company, $this->request->getData());
            $company->user_id = $userId;

            if ($this->Companies->save($company)) {
                $this->Flash->success(__('The company has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The company could not be saved. Please, try again.'));
        } else {
            $company->country_id = 34;
        }

        $countries = $this->Companies->Countries->find('list', order: 'Countries.name')->all();
        $this->set(compact('company', 'countries'));

        return null;
    }

    /**
     * Edit company
     *
     * @param int $id Company id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit(int $id): ?Response
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $company = $this->Companies->find()
            ->where([
                'Companies.id' => $id,
                'Companies.user_id' => $userId
            ])
            ->contain('Countries')
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {

            $company = $this->Companies->patchEntity($company, $this->request->getData());

            if ($this->Companies->save($company)) {
                $this->Flash->success(__('The company has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The company could not be saved.') . ' ' . __('Please, try again.'));
        }

        $countries = $this->Companies->Countries->find('list', order: 'Countries.name')->all();
        $this->set(compact('company', 'countries'));

        return null;
    }

    /**
     * Delete company
     *
     * @param int $id Company id.
     * @return \Cake\Http\Response Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $userId = $this->Authentication->getIdentity()->get('id');

        $company = $this->Companies->find()
            ->where([
                'Companies.id' => $id,
                'Companies.user_id' => $userId
            ])
            ->contain('Countries')
            ->firstOrFail();

        if ($this->Companies->delete($company)) {
            $this->Flash->success(__('The company has been deleted.'));
        } else {
            $this->Flash->error(__('The company could not be deleted.') . ' ' . __('Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
