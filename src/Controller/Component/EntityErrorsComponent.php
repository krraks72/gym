<?php

namespace App\Controller\Component;

use Cake\Controller\Component;
use JetBrains\PhpStorm\NoReturn;


/**
 * Class EntityErrorsComponent
 *
 * This class provides methods for handling and formatting error messages from an entity.
 *
 * @extends Component
 */
class EntityErrorsComponent extends Component
{
    /**
     * Formats the error messages as a JSON string.
     *
     * @param mixed $entity The entity object or data containing the error messages.
     * @return string|false Returns the JSON string representation of the error messages. Returns false if no error messages are found or if the encoding fails.
     */
    public function ErrorsJsonFormat($entity): false|string
    {
        $error_messages = $this->process($entity);
        return json_encode($error_messages);
    }

    /**
     * Process given entity to retrieve error messages.
     *
     * @param mixed $entity The entity object to process.
     * @return array The array of error messages extracted from the entity.
     */
    private function process($entity): array
    {
        $error_messages = [];
        foreach ($entity->getErrors() as $error)
        {
            foreach ($error as $err_type => $err_msg)
            {
                $error_messages[] = $err_msg;
            }
        }
        return $error_messages;
    }

    /**
     * This method is used for testing the functionality of the EntityErrors.
     *
     * @return void
     */
    #[NoReturn] public function test(): void
    {
        dd('EntityErrors is working!');
    }
}
