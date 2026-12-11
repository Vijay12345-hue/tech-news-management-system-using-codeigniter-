<?php
namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')
                ->with('error', 'Please login to continue.');
        }

        $userId = session()->get('user_id');

        if (!$userId) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Invalid session. Please login again.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user || (int) $user['is_active'] !== 1) {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Your account is inactive. Please contact the administrator.');
        }

        return null;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // No action required.
    }
}
