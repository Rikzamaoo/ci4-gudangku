<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $currentRole = session()->get('role');
        if (empty($arguments) || in_array($currentRole, $arguments, true)) {
            return;
        }
        return service('response')
            ->setStatusCode(403)
            ->setBody(view('errors/403'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}