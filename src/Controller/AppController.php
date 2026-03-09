<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Http\Exception\NotFoundException;
use Cake\I18n\I18n;


/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link https://book.cakephp.org/4/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{
    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('FormProtection');`
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');

        // Add this line to check authentication result and lock your site
        $this->loadComponent('Authentication.Authentication');
        $this->loadComponent('Authorization.Authorization');
        $this->loadComponent('JsonResponse');
        $this->loadComponent('FileHandler');
        $this->loadComponent('EntityErrors');
        $this->loadComponent('GymResource');

        /*
         * Enable the following component for recommended CakePHP form protection settings.
         * see https://book.cakephp.org/4/en/controllers/components/form-protection.html
         */
        //$this->loadComponent('FormProtection');
    }

    /**
     * Before filter hook method.
     *
     * Use this method to perform pre-processing tasks before the controller action is executed.
     *
     * @param \Cake\Event\EventInterface $event The event object.
     * @return void
     */
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // for all controllers in our application, make index and view
        // actions public, skipping the authentication check
        $this->Authentication->addUnauthenticatedActions(['view']);

        /**
         * Evaluate 'lang' query param to set up translate
         * If lang query param don't match then return NotFoundException()
         * In otherwise if 'lang' don't exist the default value is the
         * constant variable DEFAULT_LOCALE = 'en'
         */
        $lang = $this->request->getQuery('lang') ?? DEFAULT_LOCALE;

        if (!in_array($lang, RESOURCES_LOCALES))
        {
            return throw new NotFoundException();
        }
        I18n::setLocale($lang);

        $this->set(compact('lang'));

        /**
         *
         */
        $session = $this->request->getSession();
        $client = null;

        if ($this->request->is('GET') && $session->read('Auth'))
        {
            $auth = $session->read(('Auth'));
            $auth_id = $auth->get('id');

            // Evaluate prefix para to set $prefix variable
            $prefix = $this->request->getAttribute('params')['prefix'] ?? null;
            $prefix = is_null($prefix) ? null : strtolower($prefix);

            // $repository gets USERS_MODEL if $prefix is 'admin', else CLIENTS_MODEL.
            $repository = $prefix == 'admin' ? USERS_MODEL : CLIENTS_MODEL;


            if ($repository == USERS_MODEL)
            {
                $UsersTable = $this->getTableLocator()->get('Users');
                $admin = $UsersTable->find()
                    ->where(['id' => $auth_id])
                    ->first();

                if ($admin) $this->set(compact('admin'));
            }

            if ($repository == CLIENTS_MODEL && $auth->getSource() == $repository)
            {
                $clients = $this->getTableLocator()->get('Clients');
                $client = $clients->find()
                    ->where(['id' => $auth_id])
                    ->first();
            }
        }

        $session->write('lang', $lang);

        $this->set(compact('client'));
    }

    /**
     * Retrieves the entity or returns a response based on the authorization result.
     *
     * This method checks if the current user is authorized to perform the specified action on the given entity.
     * If the authorization result is denied, it throws a NotFoundException for GET requests or returns an error response
     * using the JsonResponse component for other request methods.
     * If the entity is new (i.e. not yet saved) and the action is not 'add', it throws a NotFoundException for GET requests
     * or returns an error response using the JsonResponse component.
     * Otherwise, it returns the entity itself.
     *
     * @param mixed $entity The entity object to check authorization for.
     * @param string $action The action (e.g. 'view', 'edit', 'delete') to perform on the entity.
     * @param string $entity_name The name of the entity (e.g. 'User', 'Product') for error messages.
     * @return mixed The entity object if the user is authorized and entity conditions are met.
     * @throws NotFoundException If the user is not authorized or entity conditions are not met.
     */
    protected function getEntityOrResponse($entity, $action, $entity_name)
    {
        $result = $this->Authorization->canResult($entity, $action);
        if (!$result->getStatus())
        {
            if ($this->request->is('GET')) {
                return throw new NotFoundException();
            }
            return $this->JsonResponse->failure($result->getReason());
        }

        if ($entity->isNew() && $action != 'add')
        {
            if ($this->request->is('GET')) {
                return throw new NotFoundException();
            }
            return $this->JsonResponse
                ->failure(__(
                    'The {0} dont exists. Update the current page.',
                    $entity_name
                ));
        }

        return $entity;
    }

    /**
     * Process entity errors.
     *
     * This method handles the processing of entity errors, including formatting the errors
     * as JSON, displaying flash messages, and redirecting the user if needed.
     *
     * @param \Cake\Datasource\EntityInterface $entity The entity to process errors for.
     * @param bool $redirect Whether to redirect the user after processing errors. Default is true.
     * @return \Cake\Http\Response The response object.
     */
    protected function processEntityErrors($entity, bool $redirect = true): \Cake\Http\Response
    {
        $prefix = $this->request->getAttribute('params')['prefix'] ?? '';
        $error_messages = $this->EntityErrors->ErrorsJsonFormat($entity);

        (strtolower($prefix) == 'admin')
            ? $this->Flash->adminErrors($error_messages, ['escape' => false])
            : $this->Flash->errors($error_messages, ['escape' => false]);

        if ($redirect) return $this->redirect($this->referer());
        return $this->JsonResponse->success();
    }

    /**
     * Throws a gym exception with the given message.
     *
     * Use this method to throw a custom exception specific to the gym application.
     * The exception will be caught and handled by the application's exception handling mechanism.
     *
     * @param string $message The message for the exception.
     * @throws \Exception The custom gym exception with the given message.
     */
    protected function gymException(string $message)
    {
        throw new \Exception($message);
    }
}
