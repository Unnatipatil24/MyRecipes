<div class="home-welcome">
    <h1>Welcome to <span style="color: var(--color-cakephp-red);">MyRecipes</span>!</h1>

    <!-- Add Searchbar here -->

</div>

<!-- Image + Paragraph -->
<div style="text-align: center;">
    <img src="<?= $this->Url->image('recipes/home.webp') ?>" alt="Home image" class="home-img" style="max-width: 100%; border-radius: 10px;">
    <p><br><br>
        Welcome to <span style="color: var(--color-cakephp-red);">MyRecipes</span> 🍳 Whether you're a seasoned chef or a curious beginner, your next culinary adventure starts here. Discover a vibrant collection of mouthwatering recipes,
        personalized suggestions, and tips to bring every dish to life. From quick weekend meals to gourmet delights, we've got something for every taste—because great food begins with just one inspired idea. Let's Get Coking!
    </p>
</div>
<br><br>
<!-- Add Recipe Button-->
<div class="home-welcome-2">
    <p>Your place to create, share a vote on an amazing recipes.</p>
    <?= $this->Html->link('Add New Recipe', ['controller' => 'Recipes', 'action' => 'add'], ['class' => 'button']) ?>
</div>
<br><br>
<?php if (!empty($recipes)): ?>
    <h2 style="text-align:center; margin-top: 4rem;">Featured Recipes</h2>

    <div class="home-recipes-container" style="display: flex; flex-wrap: wrap; gap: 2.5rem; justify-content: center; margin-top: 2rem;">
        <?php foreach ($recipes as $recipe): ?>
            <?php
            $recipeName = $recipe->title ?? 'Unnamed Recipe';
            $imageName = $recipe->image ?: 'placeholder.jpg';
            ?>
            <div class="recipe-card" style="text-align: center; max-width: 220px;">
                <?= $this->Html->link(
                    $this->Html->image('recipes/' . h($imageName), [
                        'alt' => h($recipeName),
                        'style' => 'width:100%; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);'
                    ]),
                    ['controller' => 'Recipes', 'action' => 'view', $recipe->id],
                    ['escape' => false]
                ) ?>

                <h4 style="margin-top: 0.5rem;">
                    <?= $this->Html->link(h($recipeName), ['controller' => 'Recipes', 'action' => 'view', $recipe->id]) ?>
                </h4>

            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p style="text-align: center; margin-top: 2rem;">No Recipes available yet. Be the first to add one!</p>
<?php endif; ?>

<div style="text-align:center; margin-top: 2rem;">
    <?= $this->Html->link('View All Recipes', ['controller' => 'Recipes', 'action' => 'index'], ['class' => 'button']) ?>
</div>
<br><br><br><br><br><br><br><br><br>












