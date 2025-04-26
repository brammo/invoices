<?php

declare(strict_types=1);

namespace App\Controller;

/**
 * Account Controller
 *
 */
class AccountController extends AppController
{
    /**
     * Index method
     *
     * @return void Renders view
     */
    public function index(): void
    {
        $Companies = $this->fetchTable('Companies');

        $companies = $Companies->find()
            ->where(['user_id' => $this->user->id])
            ->orderBy('Companies.name')
            ->contain('Countries')
            ->all();

        $this->set(compact('companies'));
    }
}
