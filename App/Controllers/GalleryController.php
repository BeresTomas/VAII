<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Controllers;

use App\Models\Photo;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class GalleryController
 * The gallery: all photos in a grid and the detail of one photo.
 *
 * @package App\Controllers
 */
class GalleryController extends BaseController
{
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
}
