<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Controllers;

use App\Configuration;
use App\Models\Topic;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AnnouncementController
 * The page Oznamy: the topics of the forum category Oznamy shown as announcements. Adding, editing and deleting
 * them (only admins) and the replies work like in any other topic of the forum.
 *
 * @package App\Controllers
 */
class AnnouncementController extends BaseController
{
    /**
     * The page Oznamy is for everybody.
     *
     * @param Request $request
     * @param string $action
     * @return bool
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Displays the topics of the forum category Oznamy as announcements, the newest first.
     *
     * @param Request $request
     * @return Response
     * @throws HttpException
     */
    public function index(Request $request): Response
    {
        try {
            $announcements = Topic::getAll('`category_id` = ?', [Configuration::ANNOUNCEMENTS_CATEGORY_ID], 'createdAt DESC');
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        return $this->html(compact('announcements'));
    }
}
