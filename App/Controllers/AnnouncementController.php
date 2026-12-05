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
     * Displays the announcements (pinned first, then the newest) and the 3 nearest deadlines.
     * With the parameter type (termin, skolenie or zvaz) only the announcements of that type are shown.
     *
     * @param Request $request
     * @return Response
     * @throws HttpException
     */
    public function index(Request $request): Response
    {
        // Neznamy alebo prazdny typ = vsetky oznamy
        $type = (string)$request->value('type');
        if (!in_array($type, ['termin', 'skolenie', 'zvaz'])) {
            $type = '';
        }

        try {
            if ($type == '') {
                $announcements = Announcement::getAll(null, [], '`pinned` DESC, `createdAt` DESC');
            } else {
                $announcements = Announcement::getAll('`type` = ?', [$type], '`pinned` DESC, `createdAt` DESC');
            }
            // Blizziace sa terminy - od dnesneho dna, najblizsi prvy
            $upcoming = Announcement::getAll('`deadline` >= ?', [date('Y-m-d')], '`deadline` ASC', 3);
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        return $this->html(compact('announcements', 'upcoming', 'type'));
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

    /**
     * Saves a short reaction (2-500 characters) under the announcement. The form is sent by JavaScript
     * (Accept: application/json), so the answer is JSON with the new reaction or with the error message.
     * Without JavaScript it redirects back to the reactions of the announcement.
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function comment(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $announcement = Announcement::getOne((int)$request->value('id'));
        if (is_null($announcement)) {
            throw new HttpException(404);
        }

        $text = trim((string)$request->value('text'));
        $error = null;
        if (mb_strlen($text) < 2) {
            $error = 'Reakcia musí mať aspoň 2 znaky.';
        } elseif (mb_strlen($text) > 500) {
            $error = 'Reakcia môže mať najviac 500 znakov.';
        }

        if (!is_null($error)) {
            if ($request->wantsJson()) {
                return $this->json(['error' => $error]);
            }
            throw new HttpException(400, $error);
        }

        $comment = new AnnouncementComment();
        $comment->setText($text);
        $comment->setCreatedAt(date('Y-m-d H:i:s'));
        $comment->setAuthor($this->user->getName());
        $comment->setAnnouncementId($announcement->getId());
        $comment->save();

        if ($request->wantsJson()) {
            return $this->json([
                'author' => $comment->getAuthor(),
                'profileUrl' => $this->url('profile.index', ['login' => $comment->getAuthor()]),
                'date' => date('j. n. Y'),
                'text' => $comment->getText(),
            ]);
        }
        return $this->redirect($this->url('announcement.show', ['id' => $announcement->getId()]) . '#reakcie');
    }

    /**
     * Shows the empty form for a new announcement.
     *
     * @param Request $request
     * @return Response
     */
    public function add(Request $request): Response
    {
        return $this->html();
    }

    /**
     * Shows the form filled with an existing announcement.
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function edit(Request $request): Response
    {
        $announcement = Announcement::getOne((int)$request->value('id'));
        if (is_null($announcement)) {
            throw new HttpException(404);
        }
        return $this->html(compact('announcement'));
    }

    /**
     * Saves the announcement from the form (a new one or an edited one) and shows its detail.
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function save(Request $request): Response
    {
        // Ak formular poslal id, upravujeme existujuci oznam, inak vytvarame novy
        $id = (int)$request->value('id');

        if ($id > 0) {
            $announcement = Announcement::getOne($id);
            if (is_null($announcement)) {
                throw new HttpException(404);
            }
        } else {
            $announcement = new Announcement();
            $announcement->setCreatedAt(date('Y-m-d H:i:s'));
            $announcement->setAuthor($this->user->getName());
        }

        $announcement->setTitle(trim((string)$request->value('title')));
        $announcement->setText(trim((string)$request->value('text')));
        $announcement->setType((string)$request->value('type'));

        // Prazdny termin = oznam bez terminu (v DB NULL)
        $deadline = (string)$request->value('deadline');
        if ($deadline == '') {
            $announcement->setDeadline(null);
        } else {
            $announcement->setDeadline($deadline);
        }

        // Nezaskrtnuty checkbox prehliadac vo formulari vobec neposle
        if ($request->value('pinned') == '1') {
            $announcement->setPinned(1);
        } else {
            $announcement->setPinned(0);
        }

        $formErrors = $this->formErrors($announcement);
        if (count($formErrors) > 0) {
            // Formular sa zobrazi znova aj s chybami a s tym, co admin uz napisal
            return $this->html(compact('announcement', 'formErrors'), ($id > 0) ? 'edit' : 'add');
        }

        try {
            $announcement->save();
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        return $this->redirect($this->url('announcement.show', ['id' => $announcement->getId()]));
    }

    /**
     * Deletes the announcement (only with POST) and goes back to the list.
     * Its reactions are deleted by the database (ON DELETE CASCADE).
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

        $announcement = Announcement::getOne((int)$request->value('id'));
        if (is_null($announcement)) {
            throw new HttpException(404);
        }

        try {
            $announcement->delete();
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        return $this->redirect($this->url('announcement.index'));
    }

    /**
     * Checks the values of the announcement before saving.
     *
     * @param Announcement $announcement
     * @return array List of error messages, empty if everything is OK.
     */
    private function formErrors(Announcement $announcement): array
    {
        $errors = [];
        if (mb_strlen($announcement->getTitle()) < 5 || mb_strlen($announcement->getTitle()) > 150) {
            $errors[] = 'Názov oznamu musí mať 5 až 150 znakov!';
        }
        if (mb_strlen($announcement->getText()) < 10) {
            $errors[] = 'Text oznamu musí mať aspoň 10 znakov!';
        }
        if (!in_array($announcement->getType(), ['termin', 'skolenie', 'zvaz'])) {
            $errors[] = 'Vyberte typ oznamu!';
        }
        // Termin musi byt skutocny datum v tvare RRRR-MM-DD, napr. 2026-02-30 neprejde
        $deadline = $announcement->getDeadline();
        if ($deadline != null && date('Y-m-d', strtotime($deadline)) != $deadline) {
            $errors[] = 'Termín nie je platný dátum!';
        }
        return $errors;
    }
}
