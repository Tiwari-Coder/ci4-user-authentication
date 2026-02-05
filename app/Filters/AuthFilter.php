<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\UserModel;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Already logged in
        if (session()->get('isLoggedIn')) {
            return;
        }

        // Try remember me
        if (!empty($_COOKIE['remember_token'])) {

            $userModel = new UserModel();

            $user = $userModel
                ->where('remember_token', $_COOKIE['remember_token'])
                ->first();

            if ($user) {

                session()->set([
                    'user_id'   => $user['id'],
                    'user_name' => $user['name'],
                    'isLoggedIn'=> true
                ]);

                return;
            }

            // Invalid token → clear cookie
            setcookie('remember_token','',time()-3600,'/');
        }

        // Not authenticated
        return redirect()->to('/login');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
