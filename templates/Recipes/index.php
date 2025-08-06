<?= $this->Html->link('Add New Recipe', ['action' => 'add'], ['class' => 'button float-right']) ?>
<?php foreach ($recipes as $recipe): ?>
    <div class="recipe-item">
        <h3><?= h($recipe->title) ?></h3>

        <div class="actions">
            <?= $this->Html->link(__('View'), ['action' => 'view', $recipe->id]) ?>
            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $recipe->id]) ?>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $recipe->id],
                [
                    'method' => 'post',
                    'confirm' => __('Are you sure you want to delete # {0}?', $recipe->id),
                ]
            ) ?>
        </div>
    </div>
<?php endforeach; ?>
<div class="paginator">
    <ul class="pagination">
        <?= $this->Paginator->first('<< ' . __('first')) ?>
        <?= $this->Paginator->prev('< ' . __('previous')) ?>
        <?= $this->Paginator->numbers() ?>
        <?= $this->Paginator->next(__('next') . ' >') ?>
        <?= $this->Paginator->last(__('last') . ' >>') ?>
    </ul>
    <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total ')) ?></p>
</div>
