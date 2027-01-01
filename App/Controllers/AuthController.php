<?php

// Upravene s pomocou AI (Claude).

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles user login attempts. If the login form is submitted, it attempts to authenticate the user
     * with the provided credentials. Upon successful login, the user is redirected to the page they came from
     * (field back), or to the home page. If authentication fails, an error message is displayed on the login page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        $logged = null;
        $username = (string)$request->value('username');
        // Adresa stranky, z ktorej pouzivatel prisiel. Musi zacinat na ?c=, aby sa nedalo presmerovat na cudzi web.
        $back = (string)$request->value('back');
        if (!str_starts_with($back, '?c=')) {
            $back = $this->url('home.index');
        }

        if ($request->hasValue('submit')) {
            $logged = $this->app->getAuthenticator()->login($username, (string)$request->value('password'));
            if ($logged) {
                return $this->redirect($back);
            }
        }

        $message = $logged === false ? 'Nesprávne meno alebo heslo.' : null;
        return $this->html(compact('message', 'username', 'back'));
    }

    /**
     * Shows the registration form and creates a new user account. The new user gets the role 'user',
     * the password is saved only as a hash and the user is logged in right away.
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function register(Request $request): Response
    {
        $login = '';
        $bio = '';
        $formErrors = [];

        if ($request->isPost()) {
            $login = trim((string)$request->value('login'));
            $password = (string)$request->value('password');
            $passwordAgain = (string)$request->value('password_again');
            $bio = trim((string)$request->value('bio'));

            $formErrors = $this->registerErrors($login, $password, $passwordAgain, $bio);
            if (count($formErrors) == 0) {
                $user = new User();
                $user->setLogin($login);
                $user->setPassword(password_hash($password, PASSWORD_DEFAULT));
                $user->setRole('user');
                $user->setBio($bio == '' ? null : $bio);
                $user->setCreatedAt(date('Y-m-d H:i:s'));
                try {
                    $user->save();
                } catch (Exception $e) {
                    throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
                }

                $this->app->getAuthenticator()->login($login, $password);
                return $this->redirect($this->url('home.index'));
            }
        }
        return $this->html(compact('login', 'bio', 'formErrors'));
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to the home page. It effectively clears any
     * authentication tokens or session data associated with the user.
     *
     * @return Response The response object for the redirection to the home page.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }

    /**
     * Checks the values from the registration form.
     *
     * @param string $login
     * @param string $password
     * @param string $passwordAgain
     * @param string $bio
     * @return array List of error messages, empty if everything is OK.
     * @throws Exception
     */
    private function registerErrors(string $login, string $password, string $passwordAgain, string $bio): array
    {
        $errors = [];
        if (mb_strlen($login) < 3 || mb_strlen($login) > 30) {
            $errors[] = 'Prihlasovacie meno musí mať 3 až 30 znakov!';
        } elseif (User::getCount('`login` = ?', [$login]) > 0) {
            $errors[] = 'Toto prihlasovacie meno už niekto používa!';
        }
        if (mb_strlen($password) < 6) {
            $errors[] = 'Heslo musí mať aspoň 6 znakov!';
        } elseif ($password != $passwordAgain) {
            $errors[] = 'Heslá sa nezhodujú!';
        }
        if (mb_strlen($bio) > 500) {
            $errors[] = 'Text O mne môže mať najviac 500 znakov!';
        }
        return $errors;
    }
}
