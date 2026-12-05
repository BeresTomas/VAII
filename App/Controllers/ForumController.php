<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Topic;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class ForumController
 * Handles the forum pages (categories, topics).
 *
 * Categories, topics and replies are loaded from the database, the rest of the content is still static.
 *
 * @package App\Controllers
 */
class ForumController extends BaseController
{
    /**
     * Displays the forum page. Without an id it is the root of the forum (main categories and topics
     * without a category), with an id it is one category with its subcategories and topics.
     *
     * @return Response The response object containing the rendered HTML for the forum page.
     * @throws HttpException
     */
    public function index(Request $request): Response
    {
        // Nacitanie kategorii a tem z DB, najnovsie temy hore. Vytvorene s pomocou AI (Claude).
        $id = (int)$request->value('id');
        $category = null;

        if ($id > 0) {
            $category = Category::getOne($id);
            if (is_null($category)) {
                throw new HttpException(404);
            }
        }

        try {
            if ($category == null) {
                $categories = Category::getAll('`parent_id` IS NULL');
                $topics = Topic::getAll('`category_id` IS NULL', [], 'createdAt DESC');
            } else {
                $categories = Category::getAll('`parent_id` = ?', [$id]);
                $topics = Topic::getAll('`category_id` = ?', [$id], 'createdAt DESC');
            }
        } catch (Exception $e) {
            throw new HttpException(500, "DB Chyba: " . $e->getMessage());
        }
        return $this->html(compact('category', 'categories', 'topics'));
    }

    /**
     * Displays the topics whose title or text contains the searched text (field q from the URL).
     * The searched text must have at least 2 characters. A request from fetch() gets the first 5 topics as JSON.
     *
     * @return Response The rendered HTML for the search results, or JSON [{"title": ..., "url": ...}, ...].
     * @throws HttpException
     */
    public function search(Request $request): Response
    {
        $query = trim((string)$request->value('q'));
        $topics = [];

        if (mb_strlen($query) >= 2) {
            try {
                $topics = Topic::getAll('`title` LIKE ? OR `text` LIKE ?', ['%' . $query . '%', '%' . $query . '%'], 'createdAt DESC');
            } catch (Exception $e) {
                throw new HttpException(500, "DB Chyba: " . $e->getMessage());
            }
        }

        // Pri pisani do pola v hlavicke posiela JavaScript poziadavku s hlavickou Accept: application/json.
        // Vtedy sa namiesto stranky vrati len prvych 5 tem (nazov a odkaz) ako JSON.
        if ($request->wantsJson()) {
            $results = [];
            foreach (array_slice($topics, 0, 5) as $topic) {
                $results[] = [
                    'title' => $topic->getTitle(),
                    'url' => $this->url('forum.topic', ['id' => $topic->getId()]),
                ];
            }
            return $this->json($results);
        }
        return $this->html(compact('query', 'topics'));
    }

    /**
     * Displays the detail of one topic with its posts.
     *
     * @return Response The response object containing the rendered HTML for the topic page.
     * @throws HttpException
     */
    public function topic(Request $request): Response
    {
        // Nacitanie jednej temy podla id z URL. Vytvorene s pomocou AI (Claude).
        $id = (int)$request->value('id');
        $topic = Topic::getOne($id);

        if (is_null($topic)) {
            throw new HttpException(404);
        }

        // Odpovede patriace k tejto teme, najstarsie hore
        try {
            $posts = Post::getAll('`topic_id` = ?', [$topic->getId()], 'createdAt ASC');
        } catch (Exception $e) {
            throw new HttpException(500, "DB Chyba: " . $e->getMessage());
        }
        return $this->html(compact('topic', 'posts'));
    }
}
