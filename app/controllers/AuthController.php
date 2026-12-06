<?php

class AuthController {
    private $userModel;

    public function __construct($db) {
        $this->userModel = new User($db);
    }

    public function showRegisterForm() {
        $page_title = "Đăng ký tài khoản - Basketball4Life";
        $breadcrumbs = [['label' => 'Đăng ký', 'url' => null]];
        require '../resources/views/layouts/header.php';
        require '../resources/views/auth/register.php';
        require '../resources/views/layouts/footer.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showRegisterForm();
            return;
        }

        $errors = [];
        $this->userModel->name = trim($_POST['name'] ?? '');
        $this->userModel->email = trim($_POST['email'] ?? '');
        $this->userModel->phone = trim($_POST['phone'] ?? '');
        $this->userModel->address = trim($_POST['address'] ?? '');
        $this->userModel->playstyle = trim($_POST['playstyle'] ?? '');
        $this->userModel->password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (empty($this->userModel->name)) {
            $errors[] = 'Họ và tên là bắt buộc.';
        }
        if (empty($this->userModel->email) || !filter_var($this->userModel->email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ.';
        }
        if (empty($this->userModel->password) || strlen($this->userModel->password) < 8) {
            $errors[] = 'Mật khẩu phải có ít nhất 8 ký tự.';
        }
        if ($this->userModel->password !== $confirm_password) {
            $errors[] = 'Mật khẩu xác nhận không khớp.';
        }

        if (empty($errors)) {
            if ($this->userModel->create()) {
                header('Location: index.php?controller=auth&action=login&register_success=1');
                exit();
            } else {
                $errors[] = 'Email này đã được đăng ký.';
            }
        }
        
        require '../resources/views/layouts/header.php';
        require '../resources/views/auth/register.php';
        require '../resources/views/layouts/footer.php';
    }

    public function showLoginForm() {
        $page_title = "Đăng nhập - Basketball4Life";
        $breadcrumbs = [['label' => 'Đăng nhập', 'url' => null]];
        require '../resources/views/layouts/header.php';
        require '../resources/views/auth/login.php';
        require '../resources/views/layouts/footer.php';
    }

    public function login() {
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $breadcrumbs = [['label' => 'Đăng nhập', 'url' => null]];
            require '../resources/views/layouts/header.php';
            require '../resources/views/auth/login.php';
            require '../resources/views/layouts/footer.php';
            return;
        }
        
        $email = $_POST['email'] ?? '';
        $password_from_form = $_POST['password'] ?? '';
            
        if ($this->userModel->findByEmail($email)) {
            if (password_verify($password_from_form, $this->userModel->password)) {
                $_SESSION['user_id'] = $this->userModel->id;
                $_SESSION['user_email'] = $this->userModel->email;
                $_SESSION['user_name'] = $this->userModel->name;
                $_SESSION['user_role'] = $this->userModel->role;

                if ($this->userModel->role === 'admin') {
                    header('Location: index.php?area=admin&controller=product&action=manage');
                    exit();
                } else {
                    header('Location: index.php');
                    exit();
                }
            }
        }
        $error = 'Email hoặc mật khẩu không chính xác.';
        
        $breadcrumbs = [['label' => 'Đăng nhập', 'url' => null]];
        require '../resources/views/layouts/header.php';
        require '../resources/views/auth/login.php';
        require '../resources/views/layouts/footer.php';
    }

    public function socialLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=auth&action=login');
            exit();
        }
        $provider = $_POST['provider'] ?? 'google';
        $email = trim($_POST['social_email'] ?? '');
        $name = trim($_POST['social_name'] ?? '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Vui lòng nhập email hợp lệ để đăng nhập qua ' . ucfirst($provider) . '.';
            $breadcrumbs = [['label' => 'Đăng nhập', 'url' => null]];
            require '../resources/views/layouts/header.php';
            require '../resources/views/auth/login.php';
            require '../resources/views/layouts/footer.php';
            return;
        }

        if (!$this->userModel->findByEmail($email)) {
            $this->userModel->name = $name !== '' ? $name : explode('@', $email)[0];
            $this->userModel->email = $email;
            $this->userModel->password = bin2hex(random_bytes(12));
            $this->userModel->phone = '';
            $this->userModel->address = '';
            $this->userModel->playstyle = 'All-Around';
            $this->userModel->create();
            $this->userModel->findByEmail($email);
        }

        $_SESSION['user_id'] = $this->userModel->id;
        $_SESSION['user_email'] = $this->userModel->email;
        $_SESSION['user_name'] = $this->userModel->name;
        $_SESSION['user_role'] = $this->userModel->role ?: 'user';

        header('Location: index.php');
        exit();
    }

    public function socialLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?controller=auth&action=login");
            exit();
        }

        $provider = $_POST['provider'] ?? 'google';
        $email = trim($_POST['social_email'] ?? '');
        $name = trim($_POST['social_name'] ?? '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Vui lòng nhập email ' . ucfirst($provider) . ' hợp lệ để tiếp tục.';
            $breadcrumbs = [['label' => 'Đăng nhập', 'url' => null]];
            require '../resources/views/layouts/header.php';
            require '../resources/views/auth/login.php';
            require '../resources/views/layouts/footer.php';
            return;
        }

        if (!$this->userModel->findByEmail($email)) {
            $this->userModel->name = $name !== '' ? $name : explode('@', $email)[0];
            $this->userModel->email = $email;
            $this->userModel->password = bin2hex(random_bytes(16));
            $this->userModel->phone = '';
            $this->userModel->address = '';
            $this->userModel->playstyle = 'All-Around';
            $this->userModel->create();
            $this->userModel->findByEmail($email);
        }

        $_SESSION['user_id'] = $this->userModel->id;
        $_SESSION['user_email'] = $this->userModel->email;
        $_SESSION['user_name'] = $this->userModel->name;
        $_SESSION['user_role'] = $this->userModel->role ?? 'user';

        header('Location: index.php');
        exit();
    }

    public function socialLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=auth&action=login');
            exit();
        }

        $email = trim($_POST['social_email'] ?? '');
        $name = trim($_POST['social_name'] ?? 'Baller');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Email tài khoản liên kết không hợp lệ.';
            $breadcrumbs = [['label' => 'Đăng nhập', 'url' => null]];
            require '../resources/views/layouts/header.php';
            require '../resources/views/auth/login.php';
            require '../resources/views/layouts/footer.php';
            return;
        }

        // Nếu tài khoản chưa tồn tại trong DB thì tự động tạo mới với mật khẩu ngẫu nhiên
        if (!$this->userModel->findByEmail($email)) {
            $this->userModel->name = $name !== '' ? $name : explode('@', $email)[0];
            $this->userModel->email = $email;
            $this->userModel->password = bin2hex(random_bytes(16));
            $this->userModel->create();
            $this->userModel->findByEmail($email);
        }

        $_SESSION['user_id'] = $this->userModel->id;
        $_SESSION['user_email'] = $this->userModel->email;
        $_SESSION['user_name'] = $this->userModel->name;
        $_SESSION['user_role'] = $this->userModel->role ?: 'user';

        header('Location: index.php');
        exit();
    }

    public function logout() {
        session_unset();
        session_destroy();
        header("Location: index.php");
        exit();
    }
}