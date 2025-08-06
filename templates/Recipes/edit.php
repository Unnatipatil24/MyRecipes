<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 * @var string[]|\Cake\Collection\CollectionInterface $users
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $recipe->id],
                ['confirm' => __('Are  # {0}?', $recipe->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Recipes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="recipes form content">
            <!-- In templates/Recipes/edit.php -->

            <?= $this->Form->create($recipe, ['type' => 'file']) ?>
            <fieldset>
                <legend><?= __('Edit Recipe') ?></legend>
                <?php
                // Display the list of users
                echo $this->Form->control('user_id', ['options' => $users]);
                echo $this->Form->control('title');
                echo $this->Form->control('description');
                echo $this->Form->control('ingredients');
                echo $this->Form->control('instructions');
                echo $this->Form->control('MODIFIED', ['empty' => true]);
                echo $this->Form->control('image', ['type' => 'file']);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>

        </div>
    </div>
</div>
