<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Log\Log;

/**
 * Recipes Controller
 *
 * @property \App\Model\Table\RecipesTable $Recipes
 */
class RecipesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Recipes->find('all')
            ->contain(['Users']);
        $recipes = $this->paginate($query);

        $this->set(compact('recipes'));
    }

    /**
     * View method
     *
     * @param string|null $id Recipe id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        if (!$id) {
            $this->Flash->error(__('Recipe not found.'));
            return $this->redirect(['action' => 'index']);
        }

        try {
            $recipe = $this->Recipes->get($id, [
                'contain' => ['Users', 'Votes']
            ]);
        } catch (\Cake\Datasource\Exception\RecordNotFoundException $e) {
            $this->Flash->error(__('Recipe not found.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('recipe'));
        $this->response = $this->response->withCache('-1 minute', '+1 day');

    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $recipe = $this->Recipes->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Check if the image file exists in the request data
            if (!empty($data['image']) && $data['image']->getClientFilename()) {
                $image = $data['image'];
                $originalFilename = $image->getClientFilename();
                $extension = pathinfo($originalFilename, PATHINFO_EXTENSION);

                // Generate a unique filename using the original filename and timestamp
                $filename = $this->generateUniqueFilename($originalFilename, $extension);

                $targetPath = WWW_ROOT . 'img' . DS . 'recipes' . DS . $filename;
                $image->moveTo($targetPath);

                // Save the filename in the database
                $data['image'] = $filename;
            } else {
                // No image uploaded, set to null
                $data['image'] = null;
            }

            $recipe = $this->Recipes->patchEntity($recipe, $data);

            if ($this->Recipes->save($recipe)) {
                $this->Flash->success(__('The recipe has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
        }

        $users = $this->Recipes->Users->find('list', limit: 200)->all();
        $this->set(compact('recipe', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Recipe id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     */
// In RecipesController.php
    public function edit($id = null)
    {
        $recipe = $this->Recipes->get($id);
        $users = $this->Recipes->Users->find('list', ['keyField' => 'id', 'valueField' => 'username']);

        if ($this->request->is(['post', 'put'])) {
            // Get the uploaded file object
            $image = $this->request->getData('image'); // this returns an instance of UploadedFile

            // Check if a new image is uploaded
            if ($image && $image->getError() === UPLOAD_ERR_OK) {
                // Generate a unique file name to avoid overwriting
                $imageName = time() . '-' . $image->getClientFilename();
                $uploadPath = WWW_ROOT . 'img' . DS . 'recipes' . DS;
                $uploadFile = $uploadPath . $imageName;

                // Move the uploaded file to the destination folder
                if ($image->moveTo($uploadFile)) {
                    // Save the image filename (not the full path)
                    $recipe->image = $imageName;
                } else {
                    // Handle file move failure
                    $this->Flash->error(__('Image upload failed.'));
                    return $this->redirect(['action' => 'edit', $id]);
                }
            }

            // Save the Recipe
            if ($this->Recipes->save($recipe)) {
                $this->Flash->success(__('The Recipe has been saved.'));
                return $this->redirect(['action' => 'view', $id]);
            } else {
                $this->Flash->error(__('The Recipe could not be saved, Please try again.'));
            }
        }

        $this->set(compact('recipe', 'users'));
    }



    /**
     * Delete method
     *
     * @param string|null $id Recipe id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $recipe = $this->Recipes->get($id);
        if ($this->Recipes->delete($recipe)) {
            $this->Flash->success(__('The recipe has been deleted.'));
        } else {
            $this->Flash->error(__('The recipe could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Generate unique filename by appending timestamp or UUID to the original filename
     *
     * @param string $originalFilename
     * @param string $extension
     * @return string
     */
    private function generateUniqueFilename($originalFilename, $extension)
    {
        // Strip out any non-alphanumeric characters for better filename compatibility
        $filenameWithoutExtension = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($originalFilename, PATHINFO_FILENAME));

        // Generate a unique filename based on the original filename + timestamp
        $timestamp = time();  // You can also use uniqid(), or even $recipe->id for unique filenames
        $uniqueFilename = $filenameWithoutExtension . '_' . $timestamp . '.' . $extension;

        // Ensure no file with the same name exists already (optional)
        $filePath = WWW_ROOT . 'img' . DS . 'recipes' . DS . $uniqueFilename;
        if (file_exists($filePath)) {
            $uniqueFilename = $filenameWithoutExtension . '_' . uniqid() . '.' . $extension;
        }

        return $uniqueFilename;
    }
}
