<?php

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Core\App;
use Cake\Utility\Text;
use JetBrains\PhpStorm\NoReturn;

class FileHandlerComponent extends Component
{
    /**
     * Saves the given image to the specified path.
     *
     * @param mixed $image The image file to be saved.
     * @param string $path The path where the image should be saved.
     * @return mixed The saved image object with updated properties.
     */
    public function saveImage($image, string $path)
    {
        $path = trim($path, '/');

        $filename = sprintf(
            '%s.%s',
            Text::uuid(),
            pathinfo($image->getClientFilename(), PATHINFO_EXTENSION)
        );

        $uploads = App::path('uploads')[0];

        try {
            $image->moveTo($uploads . $path . DS . $filename);
        } catch (\Exception $e) {
            dd($e->getMessage());
        }

        $image->filename = $filename;
        $image->abspath = $uploads . $filename;
        $image->relpath = DS . $path . DS . $filename;

        return $image;
    }

    /**
     * Delete an image from the specified path.
     *
     * @param string $path The path of the image to be deleted.
     * @return object An object indicating the success or failure of the image deletion.
     */
    public function deleteImage(string $path): object
    {
        $path = trim($path, '/');
        $uploads = App::path('uploads')[0];

        if (!file_exists($uploads . $path))
        {
            return (object)[
                'success' => false,
                'message' => IMAGE_NOT_EXIST_MESSAGE,
            ];
        }

        return unlink($uploads . $path)
            ? (object)['success' => true, 'message' => IMAGE_DELETE_SUCCESS_MESSAGE]
            : (object)['success' => false, 'message' => IMAGE_DELETE_FAILURE_MESSAGE];
    }

    /**
     * This method is used for testing the functionality of the FileHandler.
     *
     * @return void
     */
    #[NoReturn] public function test(): void
    {
        dd('FileHandler is working!');
    }
}
