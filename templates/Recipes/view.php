<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 */
?>
<div class="row">
    <!-- Sidebar for Actions -->
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Recipe'), ['action' => 'edit', $recipe->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Recipe'), ['action' => 'delete', $recipe->id], [
                'confirm' => __('Are you sure you want to delete # {0}?', $recipe->id),
                'class' => 'side-nav-item'
            ]) ?>
            <?= $this->Html->link(__('List Recipes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Recipe'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>

    <!--Recipe Details-->
    <div class="column column-80">
        <div class="recipes view content">
            <!-- Recipe Title-->
            <h3><?= h($recipe->title) ?></h3>

            <!-- Recipe Image -->
            <?php if (!empty($recipe->image)): ?>
                <div class="recipe-image" style="margin-bottom: 20px;">
                    <?= $this->Html->image('recipes/' . $recipe->image, [
                        'alt' => h($recipe->title),
                    ]) ?>
                </div>
            <?php else: ?>
                <p><?= __('No image available for this recipe') ?></p>
            <?php endif; ?>

            <!-- Recipe Information Table -->
            <table>
                <tr>
                    <th><?= __('Username') ?></th>
                    <td><?= h($recipe->user->username ) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($recipe->user->email ) ?></td>
                </tr>

            </table>

            <!-- Recipe Description -->
            <div class="text">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $recipe->description ? $this->Text->autoParagraph(h($recipe->description)) : __('No Description Available') ?>
                </blockquote>
            </div>

            <!-- Recipe Ingredients -->
            <div class="text">
                <strong><?= __('Ingredients') ?></strong>
                <ul>
                    <?php foreach (explode(',', $recipe->ingredients) as $ingredient): ?>
                        <li><?= h(trim($ingredient)) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Recipe Instructions -->
            <div class="text">
                <strong><?= __('Instructions') ?></strong>
                <blockquote>
                    <?= $recipe->instructions ? $this->Text->autoParagraph(h($recipe->instructions)) : __('No Instructions Available.') ?>
                </blockquote>
            </div>

            <!-- Back Button -->
            <?= $this->Html->link(__('Back to List'), ['action' => 'index'], ['class' => 'button primary']) ?>

        </div>
    </div>
</div>
