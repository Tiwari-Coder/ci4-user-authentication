<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    // public function register() {
    //     return view('register');
    // }
    public function register()
{
    $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate');
    $this->response->setHeader('Pragma', 'no-cache');

    return view('register');
}

    public function save()
    {
        // ✅ Step 1: Validation
        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]|regex_match[/(?=.*[A-Za-z])(?=.*\d).+/]'
        ];

      if (! $this->validate($rules)) {
    return redirect()->back()
        ->withInput()
        ->with('popup_error', 'This email is already registered. Please login.');
}

    $name = trim($this->request->getVar('name'));
    $email = strtolower(trim($this->request->getVar('email')));
    $password = password_hash($this->request->getVar('password'), PASSWORD_DEFAULT);







        // ✅ Step 2: Prepare data
       

         $data = [
        'name' => $name,
        'email' => $email,
        'password' => $password
    ];

        // ✅ Step 3: Save to DB
         $userModel = new UserModel();
        if (! $userModel->save($data)) {
            dd($userModel->errors()); // Debug agar save fail ho
        }

        // ✅ Step 4: Redirect after success
        return redirect()->to('/login')->with('popup_success', 'Registration successful. Please login.');
    }

    // return redirect()->to('/login')
    //  ->with('popup_success', 'Registration Successful');



    //  public function login() {
    //     return view('login');
    // }

    public function login()
{
    $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate');
    $this->response->setHeader('Pragma', 'no-cache');

    return view('login');
}

   public function loginSave()
{
    // 1️⃣ Throttler service
    $throttler = service('throttler');

    // 2️⃣ Unique key (per IP)
    $key = 'login_' . md5($this->request->getIPAddress());

    // 3️⃣ BLOCK CHECK (TOP)
    if (! $throttler->check($key, 3, 60)) {

        return redirect()->back()
            ->with('popup_error', 'Too many failed attempts. Wait 1 minute.');
    }

    // 4️⃣ Basic validation
    if (! $this->validate([
        'email'    => 'required',
        'password' => 'required'
    ])) {
        return redirect()->back()->with('popup_error', 'Fields required');
    }

    $email = strtolower(trim($this->request->getPost('email')));
    $password = $this->request->getPost('password');

    $userModel = new \App\Models\UserModel();
    $user = $userModel->where('email', $email)->first();

    // 5️⃣ Email not found → COUNT attempt
    if (! $user) {

        $throttler->check($key, 3, 60, true);   // 👈 REGISTER FAIL

        return redirect()->back()->with('popup_error', 'Invalid Credentials');
    }

    // 6️⃣ Wrong password → COUNT attempt
    if (! password_verify($password, $user['password'])) {

        $throttler->check($key, 3, 60, true);   // 👈 REGISTER FAIL

        return redirect()->back()->with('popup_error', 'Invalid login');
    }

    // ✅ SUCCESS → RESET attempts
   // ✅ SUCCESS → RESET attempts
cache()->delete($key);

if ($this->request->getPost('remember')) {

    $token = bin2hex(random_bytes(32));

    $userModel->update($user['id'], [
        'remember_token' => $token
    ]);

    setcookie(
        'remember_token',
        $token,
        time() + (86400 * 30),
        '/',
        '',
        false,
        true
    );
}




    session()->set([
        'user_id' => $user['id'],
        'user_name' => $user['name'],
        'isLoggedIn' => true
    ]);

    return redirect()->to('/dashboard')
        ->with('popup_success', 'Login Successfully 🎉');
}



 public function logout()
{
    $userModel = new UserModel();

    $userModel->update(session('user_id'), ['remember_token' => null]);

    setcookie('remember_token', '', time() - 3600, '/', '', false, true);

    session()->destroy();

    return redirect()->to('/login');
}




   
    //   public function dashboard(){
    //     return view('dashboard');
    //   }
}
