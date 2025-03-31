<?php
/**
 * Pages default template
 * 
 * @var \App\View\AppView $this
 */

echo $this->element('header');
?>
<div class="d-lg-flex">
    <?= $this->element('sidebar') ?>
    <main class="flex-grow-1">
        <?= $this->element('pageHeader') ?>
        <section class="page-content pb-3 py-lg-3">
            <div class="container-lg ms-lg-0">
                <?= $this->Flash->render() ?>
                <?= $this->fetch('content') ?>
            </div>
        </section>
    </main>
</div>
