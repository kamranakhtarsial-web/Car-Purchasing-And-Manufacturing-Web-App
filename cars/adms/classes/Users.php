<?php
require_once('../config.php');
class Users extends DBConnection {
    private $settings;

    public function __construct(){
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function __destruct(){
        parent::__destruct();
    }

    private function save_avatar($tmpName, $mimeType, $uid){
        $allowed = array('image/jpeg', 'image/png', 'image/webp');
        if(!in_array($mimeType, $allowed)){
            return false;
        }
        $dir = base_app."uploads/avatars";
        if(!is_dir($dir)){
            mkdir($dir, 0775, true);
        }
        $fname = "uploads/avatars/".$uid.".png";
        if(function_exists('imagecreatefromjpeg') && function_exists('imagecreatefrompng') && ($mimeType === 'image/jpeg' || $mimeType === 'image/png')){
            $src = ($mimeType === 'image/jpeg') ? @imagecreatefromjpeg($tmpName) : @imagecreatefrompng($tmpName);
            if($src){
                $scaled = @imagescale($src, 200, 200);
                $target = $scaled ? $scaled : $src;
                if(is_file(base_app.$fname)){
                    @unlink(base_app.$fname);
                }
                $ok = @imagepng($target, base_app.$fname);
                unset($target, $src);
                if($ok){
                    return $fname;
                }
            }
        }
        if(is_file(base_app.$fname)){
            @unlink(base_app.$fname);
        }
        if(@move_uploaded_file($tmpName, base_app.$fname) || @copy($tmpName, base_app.$fname)){
            return $fname;
        }
        return false;
    }

    public function save_users(){
        if($this->settings->userdata('id') === null){
            return 2;
        }
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int)$_POST['id'] : 0;
        $firstname = isset($_POST['firstname']) ? trim((string)$_POST['firstname']) : '';
        $middlename = isset($_POST['middlename']) ? trim((string)$_POST['middlename']) : '';
        $lastname = isset($_POST['lastname']) ? trim((string)$_POST['lastname']) : '';
        $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $type = isset($_POST['type']) ? (int)$_POST['type'] : (int)$this->settings->userdata('type');
        $rawPassword = isset($_POST['password']) ? (string)$_POST['password'] : '';

        if($firstname === '' || $lastname === '' || $username === ''){
            return 2;
        }

        $chk = $this->conn->prepare("SELECT `id` FROM `users` WHERE `username` = ? AND `id` != ?");
        $chk->bind_param('si', $username, $id);
        $chk->execute();
        if($chk->get_result()->num_rows > 0){
            $chk->close();
            return 3;
        }
        $chk->close();

        if($id === 0){
            if($rawPassword === ''){
                return 2;
            }
            $hashed = password_hash($rawPassword, PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("INSERT INTO `users` (`firstname`, `middlename`, `lastname`, `username`, `password`, `type`) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('sssssi', $firstname, $middlename, $lastname, $username, $hashed, $type);
            $ok = $stmt->execute();
            $uid = $ok ? $this->conn->insert_id : 0;
            $stmt->close();
        }else{
            if($rawPassword !== ''){
                $hashed = password_hash($rawPassword, PASSWORD_DEFAULT);
                $stmt = $this->conn->prepare("UPDATE `users` SET `firstname` = ?, `middlename` = ?, `lastname` = ?, `username` = ?, `password` = ?, `type` = ? WHERE `id` = ?");
                $stmt->bind_param('sssssii', $firstname, $middlename, $lastname, $username, $hashed, $type, $id);
            }else{
                $stmt = $this->conn->prepare("UPDATE `users` SET `firstname` = ?, `middlename` = ?, `lastname` = ?, `username` = ?, `type` = ? WHERE `id` = ?");
                $stmt->bind_param('ssssii', $firstname, $middlename, $lastname, $username, $type, $id);
            }
            $ok = $stmt->execute();
            $uid = $id;
            $stmt->close();
        }

        if($ok && $uid > 0){
            $this->settings->set_flashdata('success', 'User Details successfully saved.');
            if((int)$this->settings->userdata('id') === $uid){
                $this->settings->set_userdata('firstname', $firstname);
                $this->settings->set_userdata('middlename', $middlename);
                $this->settings->set_userdata('lastname', $lastname);
                $this->settings->set_userdata('username', $username);
                $this->settings->set_userdata('type', $type);
            }
            if(!empty($_FILES['img']['tmp_name'])){
                $fname = $this->save_avatar($_FILES['img']['tmp_name'], $_FILES['img']['type'], $uid);
                if($fname){
                    $avatarVal = $fname.'?v='.time();
                    $upd = $this->conn->prepare("UPDATE `users` SET `avatar` = ? WHERE `id` = ?");
                    $upd->bind_param('si', $avatarVal, $uid);
                    $upd->execute();
                    $upd->close();
                    if((int)$this->settings->userdata('id') === $uid){
                        $this->settings->set_userdata('avatar', $avatarVal);
                    }
                }
            }
            return 1;
        }
        return 2;
    }

    public function delete_users(){
        if($this->settings->userdata('id') === null || (int)$this->settings->userdata('type') !== 1){
            return 0;
        }
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if($id <= 0 || $id === (int)$this->settings->userdata('id')){
            return 0;
        }
        $stmt = $this->conn->prepare("DELETE FROM `users` WHERE `id` = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        if($ok){
            $this->settings->set_flashdata('success', 'User Details successfully deleted.');
            if(is_file(base_app."uploads/avatars/$id.png")){
                @unlink(base_app."uploads/avatars/$id.png");
            }
            return 1;
        }
        return 0;
    }
}

$users = new Users();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
switch ($action) {
    case 'save':
        echo $users->save_users();
        break;
    case 'delete':
        echo $users->delete_users();
        break;
    default:
        break;
}
?>
