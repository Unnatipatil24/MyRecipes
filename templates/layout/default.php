<?php
/**
 * @var \App\View\AppView $this
 */
$cakeDescription = 'CakePHP: the rapid development php framework';

//Get current controller and action for nav highlighting.
$currentController = $this->request->getParam('controller');
$currentAction = $this->request->getParam('action');
?>

<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        MyRecipes: <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <!-- CSS Files -->
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'style']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>

<!-- Navigation Menu -->
<?= $this->element('nav') ?>

<!-- Main Area Content-->
<main class="main">
    <div class="container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </div>
</main>

<footer>
    <!-- Add Footer Here -->
</footer>
</body>
</html>
