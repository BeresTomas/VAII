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
 * The gallery: all photos in a grid, the detail of one photo and uploading new photos.
 * Everybody can look at the photos, only logged-in users can add them.
 *
 * @package App\Controllers
 */
class GalleryController extends BaseController
{
    /**
     * The grid and the detail of a photo are for everybody, other actions only for logged-in users
     * (users who are not logged in are redirected to the login page).
     *
     * @param Request $request
     * @param string $action
     * @return bool
     */
    public function authorize(Request $request, string $action): bool
    {
        switch ($action) {
            case 'index':
            case 'photo':
                return true;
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
     * Saves a new photo: checks the form, stores the uploaded file in the folder uploads and saves the photo
     * into the database. Then it shows the detail of the photo.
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

        $photo = new Photo();
        $photo->setAuthor($this->user->getName());
        $photo->setCreatedAt(date('Y-m-d H:i:s'));
        $photo->setTitle(trim((string)$request->value('title')));
        // Popis je nepovinny - prazdny sa ulozi ako NULL
        $description = trim((string)$request->value('description'));
        $photo->setDescription($description == '' ? null : $description);

        $formErrors = $this->formErrors($request, $photo, true);
        if (count($formErrors) > 0) {
            return $this->html(compact('photo', 'formErrors'), 'add');
        }

        // Subor sa ulozi pod jedinecnym menom (cas + povodne meno), aby sa subory s rovnakym menom neprepisali
        $file = $request->file('picture');
        $fileName = time() . '-' . $file->getName();
        if (!$file->store(Configuration::UPLOAD_DIR . $fileName)) {
            throw new HttpException(500, 'Fotku sa nepodarilo uložiť.');
        }
        $photo->setFilename($fileName);

        try {
            $photo->save();
        } catch (Exception $e) {
            throw new HttpException(500, 'DB Chyba: ' . $e->getMessage());
        }
        return $this->redirect($this->url('gallery.photo', ['id' => $photo->getId()]));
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
        } elseif (!in_array($picture->getType(), ['image/jpeg', 'image/png'])) {
            $errors[] = 'Fotka musí byť typu JPG alebo PNG!';
        }
        return $errors;
    }
}
