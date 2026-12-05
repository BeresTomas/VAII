<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Controllers;

use App\Models\Announcement;
use App\Models\AnnouncementComment;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AnnouncementController
 * Announcements (Oznamy) from the admins: the list with upcoming deadlines and the detail with reactions.
 *
 * @package App\Controllers
 */
class AnnouncementController extends BaseController
{
    /**
     * The list and the detail are for everybody, reactions for logged-in users. Adding, editing and deleting
     * announcements is only for admins. Users who are not logged in are redirected to the login page,
     * others get the error 403.
     *
     * @param Request $request
     * @param string $action
     * @return bool
     */
    public function authorize(Request $request, string $action): bool
    {
        switch ($action) {
            case 'index':
            case 'show':
                return true;
            case 'comment':
                return $this->user->isLoggedIn();
            default:
                return $this->user->isLoggedIn() && $this->user->getIdentity()->isAdmin();
        }
    }

    /**
     * Displays all announcements (pinned first, then the newest) and the 3 nearest deadlines.
     *
     * @param Request $request
     * @return Response
     * @throws HttpException
     */
    public function index(Request $request): Response
    {
        try {
            $announcements = Announcement::getAll(null, [], '`pinned` DESC, `createdAt` DESC');
            // Blizziace sa terminy - od dnesneho dna, najblizsi prvy
            $upcoming = Announcement::getAll('`deadline` >= ?', [date('Y-m-d')], '`deadline` ASC', 3);
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        return $this->html(compact('announcements', 'upcoming'));
    }

    /**
     * Displays one announcement with its reactions (the oldest first) and 3 other announcements.
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function show(Request $request): Response
    {
        $announcement = Announcement::getOne((int)$request->value('id'));
        if (is_null($announcement)) {
            throw new HttpException(404);
        }

        try {
            $comments = AnnouncementComment::getAll('`announcement_id` = ?', [$announcement->getId()], '`createdAt` ASC');
            $others = Announcement::getAll('`id` <> ?', [$announcement->getId()], '`createdAt` DESC', 3);
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        return $this->html(compact('announcement', 'comments', 'others'));
    }
}
