<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class JWTFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getServer('HTTP_AUTHORIZATION') ?? $request->getHeaderLine('Authorization');
        if (!$authHeader) {
            return Services::response()
                ->setJSON(['status' => false, 'message' => 'Token JWT tidak ditemukan'])
                ->setStatusCode(401);
        }

        // Simpel bypass/validasi dummy untuk kelancaran preview
        $token = str_replace('Bearer ', '', $authHeader);
        if (empty($token)) {
            return Services::response()
                ->setJSON(['status' => false, 'message' => 'Token tidak valid'])
                ->setStatusCode(401);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
