<?php

/**
 * Invoices view template
 * 
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Invoice $invoice
 */

$number = sprintf('%010d', $invoice->number);

$this->extend('/Layout/default');
$this->assign('title', $number);
$this->Breadcrumbs->add(__('Invoices'), ['action' => 'index']);
$this->append(
    'buttons',
    $this->Button->edit([
        'action' => 'edit',
        $invoice->id,
        '?' => ['redirect' => (string)$this->request->getUri()]
    ])
);
$this->append(
    'buttons',
    $this->Button->delete(['action' => 'delete', $invoice->id])
);
?>
<div class="card">
    <div class="card-body p-xl-4">
        <div class="text-center fs-1 fw-bold mb-3">
            <?= __('Invoice') ?>
        </div>
        <div class="text-center mb-3">
            <span class="me-2"><?= __('Number') ?>:</span>
            <span class="fw-bolder"><?= $number ?></span>
        </div>
        <div class="text-center mb-3">
            <span class="me-2"><?= __('Date') ?></span>
            <span class="fw-bolder"><?= $invoice->date ?></span>
        </div>
        <div class="d-flex justify-content-evenly my-4">
            <div>
                <div class="small mb-2">Получател:</div>
                <div class="mb-2 fs-5 fw-bolder"><?= h($invoice->client->name) ?></div>
                <dl style="--app-dt-width:8rem">
                    <dt><?= __('Address') ?></dt>
                    <dd><?= nl2br(h($invoice->client->address)) ?></dd>
                    <?php if ($invoice->client->reg_number): ?>
                        <dt>ЕИК</dt>
                        <dd><?= h($invoice->client->reg_number) ?></dd>
                    <?php endif ?>
                    <?php if ($invoice->client->vat_number): ?>
                        <dt>ИН по ЗДДС</dt>
                        <dd><?= h($invoice->client->vat_number) ?></dd>
                    <?php endif ?>
                    <?php if ($invoice->client->representative): ?>
                        <dt>МОЛ</dt>
                        <dd><?= h($invoice->client->representative) ?></dd>
                    <?php endif ?>
                </dl>
            </div>
            <div>
                <div class="small mb-2">Доставчик:</div>
                <div class="mb-2 fs-5 fw-bolder"><?= h($invoice->company->name) ?></div>
                <dl style="--app-dt-width:8rem">
                    <dt><?= __('Address') ?></dt>
                    <dd><?= nl2br(h($invoice->company->address)) ?></dd>
                    <?php if ($invoice->company->reg_number): ?>
                        <dt>ЕИК</dt>
                        <dd><?= h($invoice->company->reg_number) ?></dd>
                    <?php endif ?>
                    <?php if ($invoice->company->vat_number): ?>
                        <dt>ИН по ЗДДС</dt>
                        <dd><?= h($invoice->company->vat_number) ?></dd>
                    <?php endif ?>
                    <?php if ($invoice->company->representative): ?>
                        <dt>МОЛ</dt>
                        <dd><?= h($invoice->company->representative) ?></dd>
                    <?php endif ?>
                </dl>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-end w-1 text-black">№</th>
                        <th class="text-black">Описание на стоката / услугата</th>
                        <th class="text-end w-1 text-black">Мярка</th>
                        <th class="text-end w-1 text-black">Количество</th>
                        <th class="text-end w-1 text-black text-nowrap">Единична цена</th>
                        <th class="text-end w-1 text-black">Стойност</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoice->items as $i => $item): ?>
                        <tr>
                            <td class="text-end"><?= $i + 1 ?></td>
                            <td><?= h($item->title) ?></td>
                            <td class="text-center">бр.</td>
                            <td class="text-end"><?= $item->quantity ?></td>
                            <td class="text-end">
                                <?= $this->Number->currency($item->price, $invoice->currency) ?>
                            </td>
                            <td class="text-end">
                                <?= $this->Number->currency($item->quantity * $item->price, $invoice->currency) ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    <tr>
                        <td colspan="5" class="text-end">Данъчна основа:</td>
                        <td class="text-end">
                            <?= $this->Number->currency($invoice->subtotal, $invoice->currency) ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end"><?= $invoice->vat_percent ?>% ДДС:</td>
                        <td class="text-end">
                            <?= $this->Number->currency($invoice->vat, $invoice->currency) ?></td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end fw-bold">Всичко:</td>
                        <td class="text-end fw-bold">
                            <?= $this->Number->currency($invoice->total, $invoice->currency) ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
