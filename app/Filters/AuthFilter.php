<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Check if user is logged in
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // If arguments are specified (e.g. auth:admin or auth:guru), check role
        if (!empty($arguments)) {
            $requiredRole = $arguments[0]; // e.g. 'admin' or 'guru'
            $userRole = strtolower(session()->get('role') ?? '');
            
            if ($userRole !== strtolower($requiredRole)) {
                // If not matching, redirect to login page or dashboard
                if ($userRole === 'admin') {
                    return redirect()->to('/admin');
                } elseif ($userRole === 'guru') {
                    return redirect()->to('/guru');
                }
                return redirect()->to('/auth/login')->with('error', 'Anda tidak memiliki akses ke halaman ini!');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
