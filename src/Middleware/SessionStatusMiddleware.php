<?php

namespace App\Middleware;

use App\Model\Entity\User;
use Cake\Http\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Server\MiddlewareInterface;
use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * A middleware class that checks the status of the session and handles certain events.
 *
 * This middleware should only be applied to requests with the prefix 'admin'
 * and the HTTP methods 'POST', 'PUT', or 'DELETE'.
 * It also requires the 'action' parameter to be in the list of allowed events defined in the constant 'ALLOWED_EVENTS_SESSION_STATUS'.
 *
 * If the session has expired (no 'Auth' information found), it will return a JSON response with a status code of 401 (Unauthorized)
 * and a message indicating that the session has expired.
 *
 * If the user does not exist (based on the 'Auth' information), it will destroy the session, return a JSON response with a status code of 401 (Unauthorized)
 * and a message indicating that the user does not exist.
 *
 * Otherwise, it will pass the request to the next middleware in the pipeline.
 *
 * @implements MiddlewareInterface
 */
class SessionStatusMiddleware implements MiddlewareInterface
{
    use LocatorAwareTrait;

    private ?User $user = null;

    /**
     * Retrieves the user from the authentication object.
     *
     * @param mixed $auth The authentication object.
     *
     * @return ?User Returns the User object if found, otherwise returns null.
     */
    private function getUserFromAuth($auth): ?User
    {
        if ($this->user === null && $auth)
        {
            $this->user = $this->fetchTable('Users')
                ->find()
                ->where(['id' => $auth->id])
                ->first();
        }

        return $this->user;
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $session = $request->getSession();
        $auth = $session->read('Auth');
        $event = $request->getParam('action');

        $prefix = $request->getAttribute('params')['prefix'] ?? null;
        $prefix = is_null($prefix) ? null : strtolower($prefix);

        $response = new Response;

        if (
            $prefix == 'admin' &&
            $request->is(['post', 'put', 'delete']) &&
            in_array($event, ALLOWED_EVENTS_SESSION_STATUS)
        )
        {
            if (!$this->getUserFromAuth($auth))
            {
                $session->destroy();
                $data = [
                    'message' => !$auth
                        ? 'The session has expired. Please refresh the page.'
                        : 'Your user dont exists. Please refresh the page.'
                ];
                $payload = json_encode($data);

                return $response->withType('application/json')
                    ->withStringBody($payload)
                    ->withStatus(401);
            }
        }

        if (
            $prefix == 'admin' &&
            $request->is('get') &&
            $auth &&
            !$this->getUserFromAuth($auth)
        )
        {
            $session->destroy();
        }

        return $handler->handle($request);
    }
}
