<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function registerForm(): void
    {
        if (Auth::user()) {
            $this->redirect('/events');
        }
        $this->view('auth/register', [
            'title'  => 'Đăng ký',
            'data'   => ['username' => '', 'email' => '', 'full_name' => ''],
            'errors' => [],
        ]);
    }

    public function register(): void
    {
        if (Auth::user()) {
            $this->redirect('/events');
        }
        Csrf::verify();
        $data = [
            'username'  => trim((string) ($_POST['username'] ?? '')),
            'email'     => trim((string) ($_POST['email'] ?? '')),
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
        ];
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['password_confirm'] ?? '');

        $errors = [];
        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $data['username'])) {
            $errors['username'] = 'Username 3–30 ký tự, chỉ gồm chữ không dấu, số và _.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không hợp lệ.';
        }
        if (mb_strlen($data['full_name']) < 2 || mb_strlen($data['full_name']) > 100) {
            $errors['full_name'] = 'Họ tên dài 2–100 ký tự.';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'Mật khẩu tối thiểu 8 ký tự.';
        } elseif ($password !== $confirm) {
            $errors['password_confirm'] = 'Mật khẩu nhập lại không khớp.';
        }

        $errors += $this->users->duplicates($data['username'], $data['email']);

        if ($errors !== []) {
            $this->view('auth/register', ['title' => 'Đăng ký', 'data' => $data, 'errors' => $errors], 422);
            return;
        }

        $this->users->create($data['username'], $data['email'], $data['full_name'], $password);
        Flash::set('success', 'Đăng ký thành công. Hãy đăng nhập.');
        $this->redirect('/login');
    }

    public function loginForm(): void
    {
        if (Auth::user()) {
            $this->redirect('/events');
        }
        $this->view('auth/login', ['title' => 'Đăng nhập', 'username' => '', 'error' => null]);
    }

    public function login(): void
    {
        if (Auth::user()) {
            $this->redirect('/events');
        }
        Csrf::verify();
        $username = trim((string) ($_POST['username'] ?? ''));
        $user = $this->users->attempt($username, (string) ($_POST['password'] ?? ''));

        if ($user === null) {
            $this->view('auth/login', [
                'title'    => 'Đăng nhập',
                'username' => $username,
                'error'    => 'Sai username hoặc mật khẩu.',
            ], 401);
            return;
        }

        Auth::login($user);
        Flash::set('success', 'Xin chào ' . $user->fullName . '!');
        $this->redirect('/events');
    }

    public function logout(): void
    {
        Csrf::verify();
        Auth::logout();
        Flash::set('success', 'Bạn đã đăng xuất.');
        $this->redirect('/login');
    }
}
