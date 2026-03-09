<?php

namespace App\Middleware;

use Cake\Http\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Server\MiddlewareInterface;
use Cake\ORM\Locator\LocatorAwareTrait;


class ConfigAppStatusMiddleware implements MiddlewareInterface
{
    use LocatorAwareTrait;

    private function getCurrenciesCount(): int
    {
        return $this->fetchTable('Currencies')
            ->find()
            ->count();
    }

    private function getTaxesCount(): int
    {
        return $this->fetchTable('Taxes')
            ->find()
            ->where(['status' => 1])
            ->count();
    }

    private function getDocumentTypesCount(): int
    {
        return $this->fetchTable('DocumentTypes')
            ->find()
            ->count();
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $session = $request->getSession();
        if (!$session->read('Auth')) return $handler->handle($request);

        $prefix = $request->getAttribute('params')['prefix'] ?? null;
        $prefix = is_null($prefix) ? null : strtolower($prefix);

        if ($prefix != 'admin') return $handler->handle($request);
        if (!$request->is('get')) return $handler->handle($request);

        $request = $request->withAttribute('Currencies.count', $this->getCurrenciesCount());
        $request = $request->withAttribute('Taxes.count', $this->getTaxesCount());
        $request = $request->withAttribute('DocumentTypes.count', $this->getDocumentTypesCount());

        $config_valid_routes =  [
            '/admin/profile',
            '/admin/document-types',
            '/admin/taxes',
            '/admin/currencies',
            '/admin/logout',
        ];

        if ((!$this->getCurrenciesCount() || !$this->getTaxesCount() || !$this->getDocumentTypesCount()) && $request->getPath() != '/admin/dashboard')
        {
            $match = preg_match('~(/admin/[^/]+)~', $request->getPath(), $matches);
            if ($match && in_array($matches[1], $config_valid_routes))
            {
                return $handler->handle($request);
            }

            $response = new Response;
            return $response->withLocation('/admin/dashboard?lang=' . $session->read('lang', DEFAULT_LOCALE));
        }

        return $handler->handle($request);
    }
}
