<?php
/**
 * Users Controller (Authentication)
 */
class UsersController extends Controller {
    private $userModel;

    public function __construct() {
        // Load User model
        $this->userModel = $this->model('User');
    }

    /**
     * Handle user registration
     */
    public function register() {
        // Check for POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Process form
            
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            // Init data
            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => '',
                'title' => 'Register Profile'
            ];

            // Validate Name
            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter name';
            }

            // Validate Email
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            } else {
                // Check email format
                if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    $data['email_err'] = 'Please enter a valid email address';
                } else {
                    // Check if email already exists
                    if ($this->userModel->findUserByEmail($data['email'])) {
                        $data['email_err'] = 'Email is already registered';
                    }
                }
            }

            // Validate Password
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter password';
            } elseif (strlen($data['password']) < 6) {
                $data['password_err'] = 'Password must be at least 6 characters';
            }

            // Validate Confirm Password
            if (empty($data['confirm_password'])) {
                $data['confirm_password_err'] = 'Please confirm password';
            } else {
                if ($data['password'] !== $data['confirm_password']) {
                    $data['confirm_password_err'] = 'Passwords do not match';
                }
            }

            // Make sure errors are empty
            if (empty($data['name_err']) && empty($data['email_err']) && empty($data['password_err']) && empty($data['confirm_password_err'])) {
                // Hashing the password
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

                // Register User
                if ($this->userModel->register($data)) {
                    flash('register_success', 'Registration successful! You can now log in.');
                    redirect('users/login');
                } else {
                    die('Something went wrong during registration.');
                }
            } else {
                // Load view with errors
                $this->view('users/register', $data);
            }

        } else {
            // Init empty data structure
            $data = [
                'name' => '',
                'email' => '',
                'phone' => '',
                'address' => '',
                'password' => '',
                'confirm_password' => '',
                'name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => '',
                'title' => 'Register Profile'
            ];

            // Load view
            $this->view('users/register', $data);
        }
    }

    /**
     * Handle user login authentication
     */
    public function login() {
        // Check for POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Process form
            
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            // Init data
            $data = [
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '',
                'password_err' => '',
                'title' => 'Sign In'
            ];

            // Validate Email
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            }

            // Validate Password
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter password';
            }

            // Make sure error tags are empty
            if (empty($data['email_err']) && empty($data['password_err'])) {
                // Check and authenticate credentials
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);

                if ($loggedInUser) {
                    // Create user session variables
                    $this->createUserSession($loggedInUser);
                } else {
                    $data['password_err'] = 'Incorrect password or account email.';
                    $this->view('users/login', $data);
                }
            } else {
                // Load login view with validation error messages
                $this->view('users/login', $data);
            }

        } else {
            // Init empty view data
            $data = [
                'email' => '',
                'password' => '',
                'email_err' => '',
                'password_err' => '',
                'title' => 'Sign In'
            ];

            // Load view
            $this->view('users/login', $data);
        }
    }

    /**
     * Store authentication payload in session
     */
    private function createUserSession($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        // Redirect based on role authorization
        if ($user['role'] === 'admin') {
            flash('login_success', 'Welcome back to the Admin Dashboard!');
            redirect('admin/dashboard');
        } else {
            flash('login_success', 'Login successful! Browse our equipment catalog.');
            redirect('home');
        }
    }

    /**
     * Terminate session cookies and logout user
     */
    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_role']);
        session_destroy();
        
        // Start a new session to hold flash messages
        session_start();
        flash('logout_success', 'You have been successfully logged out.', 'alert alert-info');
        redirect('users/login');
    }
}
