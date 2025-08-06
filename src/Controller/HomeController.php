<?php
declare(strict_types=1);

namespace App\Controller;

class HomeController extends AppController
{
    public function index()
    {
        // Access the Recipes model directly (in CakePHP 5 style)
        $recipesTable = $this->fetchTable('Recipes');

        $recipes = $recipesTable->find('all')
            ->order(['created' => 'DESC'])
            ->limit(4)
            ->toArray();

        $this->set(compact('recipes'));
    }
}
