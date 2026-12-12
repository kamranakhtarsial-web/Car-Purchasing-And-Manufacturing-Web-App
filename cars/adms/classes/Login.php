<?php
require_once '../config.php';
class Login extends DBConnection {
    private $settings;

    public function __construct(){
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function __destruct(){
        parent::__destruct();
    }

    public function index(){
        echo "<h1>Access Denied</h1> <a href='".base_url."'>Go Back.</a>";
    }

    public function login(){
        $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $rawPassword = isset($_POST['password']) ? (string)$_POST['password'] : '';
        if($username === '' || $rawPassword === ''){
            return json_encode(array('status' => 'incorrect'));
        }
        $stmt = $this->conn->prepare("SELECT * FROM `users` WHERE `username` = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result && $result->num_rows > 0){
            $user = $result->fetch_assoc();
            $stored = $user['password'];
            $valid = password_verify($rawPassword, $stored) || hash_equals($stored, md5($rawPassword));
            if($valid){
                foreach($user as $k => $v){
                    if(!is_numeric($k) && $k !== 'password'){
                        $this->settings->set_userdata($k, $v);
                    }
                }
                $this->settings->set_userdata('login_type', 1);
                $upd = $this->conn->prepare("UPDATE `users` SET `last_login` = NOW() WHERE `id` = ?");
                $upd->bind_param('i', $user['id']);
                $upd->execute();
                $upd->close();
                $stmt->close();
                return json_encode(array('status' => 'success'));
            }
        }
        $stmt->close();
        return json_encode(array('status' => 'incorrect'));
    }

    public function logout(){
        if($this->settings->sess_des()){
            redirect('admin/login.php');
        }
    }

    public function logout_customer(){
        if($this->settings->sess_des()){
            redirect('?');
        }
    }
}

$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
$auth = new Login();
switch ($action) {
    case 'login':
        echo $auth->login();
        break;
    case 'logout':
        $auth->logout();
        break;
    case 'logout_customer':
        $auth->logout_customer();
        break;
    default:
        $auth->index();
        break;
}
?>
