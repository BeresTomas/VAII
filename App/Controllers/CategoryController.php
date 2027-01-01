<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Controllers;

use App\Models\Category;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class CategoryController
 * Manages forum categories: adding, editing and deleting. Only admins can do it.
 * Browsing categories is in ForumController.
 *
 * @package App\Controllers
 */
class CategoryController extends BaseController
{
    /**
     * Every action is only for admins. Users who are not logged in are redirected to the login page,
     * others get the error 403.
     *
     * @param Request $request
     * @param string $action
     * @return bool
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && $this->user->getIdentity()->isAdmin();
    }

    /**
     * The framework requires an index action in every controller. The categories are on the forum page,
     * so it only redirects there.
     *
     * @param Request $request
     * @return Response
     */
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('forum.index'));
    }

    /**
     * Shows the empty form for a new category. The category will be added to the category from the URL
     * (field parent_id), without it to the root of the forum.
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function add(Request $request): Response
    {
        $parent = $this->getParent($request);
        return $this->html(compact('parent'));
    }

    /**
     * Shows the form filled with the name and description of an existing category.
     *
     * @param Request $request
     * @return Response
     * @throws HttpException
     */
    public function edit(Request $request): Response
    {
        $id = (int)$request->value('id');
        $category = Category::getOne($id);

        if (is_null($category)) {
            throw new HttpException(404);
        }
        return $this->html(compact('category'));
    }

    /**
     * Saves the category from the form (a new one or an edited one) and shows its page.
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        // Ak formular poslal id, upravujeme existujucu kategoriu, inak vytvarame novu
        $id = (int)$request->value('id');

        if ($id > 0) {
            $category = Category::getOne($id);
            if (is_null($category)) {
                throw new HttpException(404);
            }
        } else {
            $category = new Category();
            // Nadradena kategoria sa nastavi len pri novej kategorii, pri uprave zostane povodna
            $parent = $this->getParent($request);
            if ($parent != null) {
                $category->setParentId($parent->getId());
            }
        }

        $category->setName(trim((string)$request->value('name')));
        $category->setDescription(trim((string)$request->value('description')));

        $formErrors = $this->formErrors($category);
        if (count($formErrors) > 0) {
            // Formular sa zobrazi znova aj s chybami a s tym, co admin uz napisal
            $parent = $category->getParent();
            return $this->html(compact('category', 'parent', 'formErrors'), ($id > 0) ? 'edit' : 'add');
        }

        try {
            $category->save();
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        return $this->redirect($this->url('forum.index', ['id' => $category->getId()]));
    }

    /**
     * Deletes the category (only with POST) and goes back to its parent category.
     * Its subcategories, their topics and replies are deleted by the database (ON DELETE CASCADE).
     *
     * @param Request $request
     * @return Response
     * @throws HttpException
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->value('id');
        $category = Category::getOne($id);

        if (is_null($category)) {
            throw new HttpException(404);
        }

        try {
            $category->delete();
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        return $this->redirect($this->url('forum.index', ['id' => $category->getParentId()]));
    }

    /**
     * Returns the parent category with the id from the request (field parent_id), or null if there is no id
     * (the root of the forum). A category that does not exist gives the error 404.
     *
     * @param Request $request
     * @return Category|null
     * @throws Exception
     */
    private function getParent(Request $request): ?Category
    {
        $parentId = (int)$request->value('parent_id');
        if ($parentId == 0) {
            return null;
        }
        $parent = Category::getOne($parentId);
        if (is_null($parent)) {
            throw new HttpException(404);
        }
        return $parent;
    }

    /**
     * Checks the values of the category before saving.
     *
     * @param Category $category
     * @return array List of error messages, empty if everything is OK.
     */
    private function formErrors(Category $category): array
    {
        $errors = [];
        if (mb_strlen($category->getName()) < 3 || mb_strlen($category->getName()) > 100) {
            $errors[] = 'Názov kategórie musí mať 3 až 100 znakov!';
        }
        if (mb_strlen($category->getDescription()) < 5 || mb_strlen($category->getDescription()) > 255) {
            $errors[] = 'Popis kategórie musí mať 5 až 255 znakov!';
        }
        return $errors;
    }
}
