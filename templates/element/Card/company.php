<?php
/**
 * Company card element
 * 
 * @var \App\View\AppView $this
 */
?>
<div class="card">
    <div class="card-body">
        <div class="d-flex">
            <h3 class="card-title fs-4 mb-4">
                <?= h($company->name) ?>
            </h3>
            <div class="ms-auto">
                <?= $this->Button->edit(['action' => 'edit', $company->id], ['size' => 'sm', 'style' => 'compact']) ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md">
                <div class="d-flex mb-3">
                    <span class="text-muted flex-shrink-0" style="width:2rem">
                       <?= $this->Html->icon('geo-alt') ?>
                    </span>
                    <span>
                        <?= nl2br(h($company->address)) ?>
                    </span>
               </div>
                <div class="d-flex mb-3">
                    <span class="text-muted flex-shrink-0" style="width:2rem">
                       <?= $this->Html->icon('globe') ?>
                    </span>
                    <span>
                        <?= h($company->country->name) ?>
                    </span>
                </div>
            </div>
            <div class="col-md">
                <div class="d-flex mb-3">
                    <span class="text-muted flex-shrink-0" style="width:2rem">
                       <?= $this->Html->icon('briefcase') ?>
                    </span>
                    <div>
                        <div>
                            <span class="small text-muted"><?= __('Reg. Number') ?>:</span> 
                            <span><?= h($company->reg_number) ?></span>
                        </div>
                        <?php if ($company->vat_number): ?>
                            <div>
                                <span class="small text-muted"><?= __('VAT Number') ?>:</span>
                                <span><?= h($company->vat_number) ?></span>
                        </div>
                        <?php endif ?>
                    </div>
                </div>
                <div class="d-flex mb-3">
                    <span class="text-muted flex-shrink-0" style="width:2rem">
                       <?= $this->Html->icon('person') ?>
                    </span>
                    <div>
                        <span class="small text-muted"><?= __('Representative') ?>:</span>
                        <span><?= h($company->representative) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
