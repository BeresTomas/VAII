<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Controllers;

use App\Configuration;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class ProfileController
 * Handles the user profile page.
 *
 * @package App\Controllers
 */
class ProfileController extends BaseController
{
    /**
     * Displays the profile of the user with the login from the URL (?c=profile&login=...) with their topics,
     * replies and photos. Without a login it shows the profile of the logged-in user, users who are not logged in
     * are redirected to the login page.
     *
     * @return Response The response object containing the rendered HTML for the profile page.
     * @throws Exception
     */
    public function index(Request $request): Response
    {
        $login = (string)$request->value('login');
        if ($login == '') {
            if (!$this->user->isLoggedIn()) {
                return $this->redirect(Configuration::LOGIN_URL);
            }
            $login = $this->user->getName();
        }

        $users = User::getAll('`login` = ?', [$login]);
        if (count($users) == 0) {
            throw new HttpException(404);
        }
        $profile = $users[0];

        try {
            $topics = Topic::getAll('`author` = ?', [$profile->getLogin()], 'createdAt DESC');
            $posts = Post::getAll('`author` = ?', [$profile->getLogin()], 'createdAt DESC');
            $photos = Photo::getAll('`author` = ?', [$profile->getLogin()], 'createdAt DESC');
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        return $this->html(compact('profile', 'topics', 'posts', 'photos'));
    }
}
