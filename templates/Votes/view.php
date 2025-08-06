<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Vote $vote
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Vote'), ['action' => 'edit', $vote->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Vote'), ['action' => 'delete', $vote->id], ['confirm' => __('Are you sure you want to delete # {0}?', $vote->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Votes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Vote'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="votes view content">
            <h3><?= h($vote->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $vote->hasValue('user') ? $this->Html->link($vote->user->username, ['controller' => 'Users', 'action' => 'view', $vote->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Recipe') ?></th>
                    <td><?= $vote->hasValue('recipe') ? $this->Html->link($vote->recipe->title, ['controller' => 'Recipes', 'action' => 'view', $vote->recipe->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($vote->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Vote') ?></th>
                    <td><?= $this->Number->format($vote->vote) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($vote->created) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>