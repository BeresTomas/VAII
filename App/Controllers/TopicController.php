<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Controllers;

use App\Models\Category;
use App\Models\Topic;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class TopicController
 * Manages forum topics: adding, editing and deleting. Browsing topics is in ForumController.
 *
 * @package App\Controllers
 */
class TopicController extends BaseController
{
    /**
     * A new topic can be added by any logged-in user (to the root of the forum only by admins). Only the author,
     * moderators and admins can edit or delete it.
     * Users who are not logged in are redirected to the login page, others get the error 403.
     *
     * @param Request $request
     * @param string $action
     * @return bool
     * @throws Exception
     */
    public function authorize(Request $request, string $action): bool
    {
        switch ($action) {
            case 'edit':
            case 'delete':
                return $this->canManage($request);
            case 'add':
                return $this->canAdd($request);
            case 'save':
                // Upravenu temu (ma id) moze ulozit len ten, kto ju smie upravit, novu temu (bez id) ten, kto ju smie pridat
                $id = (int)$request->value('id');
                if ($id > 0) {
                    return $this->canManage($request);
                }
                return $this->canAdd($request);
            default:
                return $this->user->isLoggedIn();
        }
    }

    /**
     * The framework requires an index action in every controller. The list of topics is on the forum page,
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
     * Shows the empty form for a new topic. The topic will be added to the category from the URL,
     * without a category it will be in the root of the forum.
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function add(Request $request): Response
    {
        $topic = $this->newTopic($request);
        return $this->html(compact('topic'));
    }

    /**
     * Shows the form filled with the data of an existing topic.
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function edit(Request $request): Response
    {
        $topic = $this->findTopic($request);
        return $this->html(compact('topic'));
    }

    /**
     * Saves the topic from the form into the database (a new one or an edited one).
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

        // Ak formular poslal id, upravujeme existujucu temu, inak vytvarame novu
        $id = (int)$request->value('id');

        if ($id > 0) {
            $topic = $this->findTopic($request);
        } else {
            // Datum zalozenia, autor a kategoria sa nastavia len pri novej teme, pri uprave zostanu povodne
            $topic = $this->newTopic($request);
            $topic->setCreatedAt(date('Y-m-d H:i:s'));
            $topic->setAuthor($this->user->getName());
        }

        // (string) zmeni null na prazdny text, trim odstrani medzery na zaciatku a konci
        $topic->setTitle(trim((string)$request->value('title')));
        $topic->setText(trim((string)$request->value('text')));

        $formErrors = $this->formErrors($topic);
        if (count($formErrors) > 0) {
            // Formular sa zobrazi znova aj s chybami a s tym, co pouzivatel uz napisal
            $view = 'add';
            if ($id > 0) {
                $view = 'edit';
            }
            return $this->html(compact('topic', 'formErrors'), $view);
        }

        $topic->save();
        return $this->redirect($this->url('forum.topic', ['id' => $topic->getId()]));
    }

    /**
     * Deletes the topic (only with POST) and goes back to its category.
     * Its replies are deleted by the database (ON DELETE CASCADE).
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $topic = $this->findTopic($request);
        $topic->delete();
        return $this->redirect($this->url('forum.index', ['id' => $topic->getCategoryId()]));
    }

    /**
     * Returns the topic with the id from the request. A topic that does not exist gives the error 404.
     *
     * @param Request $request
     * @return Topic
     * @throws Exception
     */
    private function findTopic(Request $request): Topic
    {
        $topic = Topic::getOne((int)$request->value('id'));
        if ($topic == null) {
            throw new HttpException(404);
        }
        return $topic;
    }

    /**
     * Returns a new empty topic in the category from the request (without a category in the root of the forum).
     *
     * @param Request $request
     * @return Topic
     * @throws Exception
     */
    private function newTopic(Request $request): Topic
    {
        $topic = new Topic();
        $category = $this->getCategory($request);
        if ($category != null) {
            $topic->setCategoryId($category->getId());
        }
        return $topic;
    }

    /**
     * Returns the category with the id from the request (field category_id), or null if there is no id
     * (the root of the forum). A category that does not exist gives the error 404.
     *
     * @param Request $request
     * @return Category|null
     * @throws Exception
     */
    private function getCategory(Request $request): ?Category
    {
        $categoryId = (int)$request->value('category_id');
        if ($categoryId == 0) {
            return null;
        }
        $category = Category::getOne($categoryId);
        if ($category == null) {
            throw new HttpException(404);
        }
        return $category;
    }

    /**
     * Checks if the logged-in user can edit and delete the topic with the id from the request:
     * moderators and admins can manage every topic, other users only their own.
     *
     * @param Request $request
     * @return bool
     * @throws Exception
     */
    private function canManage(Request $request): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }
        $topic = Topic::getOne((int)$request->value('id'));
        if ($topic == null) {
            return false;
        }
        return $this->user->getIdentity()->canManage($topic->getAuthor());
    }

    /**
     * Checks if the logged-in user can add a new topic to the category from the request (field category_id).
     * Topics in the root of the forum (without a category) and in the category Oznamy can be added only by admins.
     *
     * @param Request $request
     * @return bool
     * @throws Exception
     */
    private function canAdd(Request $request): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }
        $category = $this->getCategory($request);
        if ($category == null || $category->isOnlyForAdmins()) {
            return $this->user->getIdentity()->isAdmin();
        }
        return true;
    }

    /**
     * Checks the values of the topic before saving.
     *
     * @param Topic $topic
     * @return array List of error messages, empty if everything is OK.
     */
    private function formErrors(Topic $topic): array
    {
        $errors = [];
        // mb_strlen pocita znaky, nie bajty (dolezite pre slovenske znaky ako č, ž, ô)
        if ($topic->getTitle() == "") {
            $errors[] = "Pole Názov témy musí byť vyplnené!";
        } elseif (mb_strlen($topic->getTitle()) < 5 || mb_strlen($topic->getTitle()) > 150) {
            $errors[] = "Názov témy musí mať 5 až 150 znakov!";
        }
        if ($topic->getText() == "") {
            $errors[] = "Pole Text príspevku musí byť vyplnené!";
        } elseif (mb_strlen($topic->getText()) < 10 || mb_strlen($topic->getText()) > 10000) {
            $errors[] = "Text príspevku musí mať 10 až 10000 znakov!";
        }
        return $errors;
    }
}
