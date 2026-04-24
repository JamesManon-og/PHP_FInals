<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * ManagementFilter — allows admin and staff to add/edit subjects and programs.
 * Teachers and students can only view (list) but not create/edit.
 */
class ManagementFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session     = session();
        $accountType = $session->get('account_type');

        // Admin and staff can manage subjects/programs
        if (in_array($accountType, ['admin', 'staff'])) {
            return;
        }

        // Teachers and students cannot add/edit
        return redirect()->to('/home')->with('error', 'Access denied. You do not have permission to manage this resource.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed.
    }
}
