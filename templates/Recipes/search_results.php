<?php if (!empty($results)): ?>
    <ul style="list-style:none; padding: 0;">
        <?php foreach ($results as $recipe): ?>
            <li style="margin-bottom: 1rem;">
                <?= $this->Html->link(
                    h($recipe->title),
                    ['controller' => 'Recipes', 'action' => 'view', $recipe->id],
                    ['style' => 'font-size: 1.1rem; color: #d33;']
                ) ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No recipes found for <strong><?= h($query) ?></strong></p>
<?php endif; ?>

