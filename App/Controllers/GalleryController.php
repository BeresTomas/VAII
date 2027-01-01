<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Controllers;

use App\Configuration;
use App\Models\Photo;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class GalleryController
 * The gallery: all photos in a grid, the detail of one photo, uploading, editing and deleting photos.
 * Everybody can look at the photos, logged-in users can add them, the author, moderators and admins
 * can edit and delete them.
 *
 * @package App\Controllers
 */
class GalleryController extends BaseController
{
    /**
     * The grid and the detail of a photo are for everybody. A new photo can be added by any logged-in user,
     * editing and deleting only by the author, moderators and admins.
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
            case 'index':
            case 'photo':
                return true;
            case 'edit':
            case 'delete':
                return $this->canManage($request);
            case 'save':
                // Upravenu fotku (ma id) moze ulozit len ten, kto ju smie upravit, novu fotku kazdy prihlaseny
                if ((int)$request->value('id') > 0) {
                    return $this->canManage($request);
                }
                return $this->user->isLoggedIn();
            default:
                return $this->user->isLoggedIn();
        }
    }

    /**
     * Displays all photos, the newest first.
     *
     * @param Request $request
     * @return Response
     * @throws HttpException
     */
    public function index(Request $request): Response
    {
        try {
            $photos = Photo::getAll(null, [], 'createdAt DESC');
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        return $this->html(compact('photos'));
    }

    /**
     * Displays one photo with its title, author and description.
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function photo(Request $request): Response
    {
        $photo = Photo::getOne((int)$request->value('id'));
        if (is_null($photo)) {
            throw new HttpException(404);
        }
        return $this->html(compact('photo'));
    }

    /**
     * Shows the empty form for a new photo.
     *
     * @param Request $request
     * @return Response
     */
    public function add(Request $request): Response
    {
        return $this->html();
    }

    /**
     * Shows the form filled with the title and description of an existing photo.
     *
     * @param Request $request
     * @return Response
     * @throws Exception
     */
    public function edit(Request $request): Response
    {
        $photo = Photo::getOne((int)$request->value('id'));
        if (is_null($photo)) {
            throw new HttpException(404);
        }
        return $this->html(compact('photo'));
    }

    /**
     * Saves a photo (a new one or an edited one): checks the form, stores the uploaded file in the folder
     * uploads and saves the photo into the database. Then it shows the detail of the photo.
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

        // Ak formular poslal id, upravujeme existujucu fotku, inak vytvarame novu
        $id = (int)$request->value('id');
        if ($id > 0) {
            $photo = Photo::getOne($id);
            if (is_null($photo)) {
                throw new HttpException(404);
            }
        } else {
            $photo = new Photo();
            $photo->setAuthor($this->user->getName());
            $photo->setCreatedAt(date('Y-m-d H:i:s'));
        }
        $photo->setTitle(trim((string)$request->value('title')));
        // Popis je nepovinny - prazdny sa ulozi ako NULL
        $description = trim((string)$request->value('description'));
        $photo->setDescription($description == '' ? null : $description);

        $formErrors = $this->formErrors($request, $photo, $id == 0);
        if (count($formErrors) > 0) {
            return $this->html(compact('photo', 'formErrors'), ($id > 0) ? 'edit' : 'add');
        }

        // Pri uprave je novy subor nepovinny - bez neho ostane povodna fotka.
        // Subor dostane nove jedinecne meno a priponu podla skutocneho obsahu, nie meno od pouzivatela,
        // aby sa nedal nahrat napriklad .php subor.
        $oldFileName = '';
        $file = $request->file('picture');
        if ($file != null && $file->getName() != '') {
            $extension = mime_content_type($file->getFileTempPath()) == 'image/png' ? '.png' : '.jpg';
            $fileName = uniqid() . $extension;
            if (!$file->store(Configuration::UPLOAD_DIR . $fileName)) {
                throw new HttpException(500, 'Fotku sa nepodarilo uložiť.');
            }
            if ($id > 0) {
                $oldFileName = $photo->getFilename();
            }
            $photo->setFilename($fileName);
        }

        try {
            $photo->save();
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        // Stary subor sa zmaze az vtedy, ked je fotka s novym suborom ulozena
        $this->deletePicture($oldFileName);
        return $this->redirect($this->url('gallery.photo', ['id' => $photo->getId()]));
    }

    /**
     * Deletes the photo (only with POST) together with its file and goes back to the gallery.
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

        $photo = Photo::getOne((int)$request->value('id'));
        if (is_null($photo)) {
            throw new HttpException(404);
        }

        try {
            $photo->delete();
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        $this->deletePicture($photo->getFilename());
        return $this->redirect($this->url('gallery.index'));
    }

    /**
     * Checks if the logged-in user can edit and delete the photo with the id from the request:
     * the author, moderators and admins can.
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
        $photo = Photo::getOne((int)$request->value('id'));
        if (is_null($photo)) {
            return false;
        }
        return $this->user->getIdentity()->canManage($photo->getAuthor());
    }

    /**
     * Deletes the photo file from the folder uploads, if it exists.
     * The demo photos (demo-...) are kept, because they are part of the project in git.
     *
     * @param string $fileName
     */
    private function deletePicture(string $fileName): void
    {
        $path = Configuration::UPLOAD_DIR . $fileName;
        if ($fileName != '' && !str_starts_with($fileName, 'demo-') && is_file($path)) {
            unlink($path);
        }
    }

    /**
     * Checks the values from the form and the uploaded file.
     *
     * @param Request $request
     * @param Photo $photo
     * @param bool $isNew True for a new photo, the file is required only for a new photo.
     * @return array List of error messages, empty if everything is OK.
     */
    private function formErrors(Request $request, Photo $photo, bool $isNew): array
    {
        $errors = [];
        if (mb_strlen($photo->getTitle()) < 3 || mb_strlen($photo->getTitle()) > 100) {
            $errors[] = 'Názov fotky musí mať 3 až 100 znakov!';
        }
        if ($photo->getDescription() != null && mb_strlen($photo->getDescription()) > 500) {
            $errors[] = 'Popis môže mať najviac 500 znakov!';
        }

        $picture = $request->file('picture');
        if ($picture == null || $picture->getName() == '') {
            if ($isNew) {
                $errors[] = 'Vyberte súbor s fotkou!';
            }
        } elseif ($picture->getError() == UPLOAD_ERR_INI_SIZE) {
            $errors[] = 'Fotka je príliš veľká, najviac ' . ini_get('upload_max_filesize') . 'B!';
        } elseif (!$picture->isOk()) {
            $errors[] = 'Fotku sa nepodarilo nahrať!';
        } elseif (!in_array(mime_content_type($picture->getFileTempPath()), ['image/jpeg', 'image/png'])) {
            // mime_content_type zisti typ z obsahu suboru, getType() posiela prehliadac a da sa sfalsovat
            $errors[] = 'Fotka musí byť typu JPG alebo PNG!';
        }
        return $errors;
    }
}
