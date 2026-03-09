<?php

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Http\Response;

class JsonResponseComponent extends Component
{
    public function success($payload = []): Response
    {
        $response = new Response;
        $data = ['success' => true, 'message' => null];

        (is_array($payload))
            ? $data = array_merge($data, $payload)
            : $data['message'] = $payload;

        $payload = json_encode($data);
        return $response->withType('application/json')
            ->withStringBody($payload)
            ->withStatus(200);
    }
    public function failure($payload = []): Response
    {
        $response = new Response;
        $data = ['success' => false, 'message' => null, 'errors' => null];

        (is_array($payload))
            ? $data = array_merge($data, $payload)
            : $data['message'] = $payload;

        $payload = json_encode($data);
        return $response->withType('application/json')
            ->withStringBody($payload)
            ->withStatus(200);
    }
}
