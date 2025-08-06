<?php
$currentController = $this->request->getParam('controller');
$currentAction = $this->request->getParam('action');
?>

<nav class="top-nav">
    <div class="top-nav-title">
        <a href="<?= $this->Url->build('/') ?>"><span>My</span>Recipes</a>
    </div>

    <div class="top-nav-links">
        <a href="<?= $this->Url->build('/') ?>"
           class="<?= $currentController === 'Home' && $currentAction === 'index' ? 'active' : '' ?>">
            Home
        </a>

        <a href="<?= $this->Url->build('/recipes') ?>"
           class="<?= $currentController === 'Recipes' ? 'active' : '' ?>">
            Recipes
        </a>

        <a href="<?= $this->Url->build('/users') ?>"
           class="<?= $currentController === 'Users' ? 'active' : '' ?>">
            Users
        </a>

        <a href="<?= $this->Url->build('/votes') ?>"
           class="<?= $currentController === 'Votes' ? 'active' : '' ?>">
            Votes
        </a>

        <i class="fas fa-search"></i>
    </div>
</nav>
