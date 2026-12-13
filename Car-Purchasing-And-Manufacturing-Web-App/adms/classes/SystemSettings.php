<?php
if(!class_exists('DBConnection')){
    require_once(__DIR__.'/../config.php');
    require_once(__DIR__.'/DBConnection.php');
}
class SystemSettings extends DBConnection{
    public function __construct(){
        parent::__construct();
    }

    public function __destruct(){
        parent::__destruct();
    }

    function check_connection(){
        return $this->conn;
    }

    function load_system_info(){
        $sql = "SELECT * FROM system_info";
        $qry = $this->conn->query($sql);
        if($qry){
            while($row = $qry->fetch_assoc()){
                $_SESSION['system_info'][$row['meta_field']] = $row['meta_value'];
            }
        }
    }

    function update_system_info(){
        $sql = "SELECT * FROM system_info";
        $qry = $this->conn->query($sql);
        if($qry){
            while($row = $qry->fetch_assoc()){
                if(isset($_SESSION['system_info'][$row['meta_field']])){
                    unset($_SESSION['system_info'][$row['meta_field']]);
                }
                $_SESSION['system_info'][$row['meta_field']] = $row['meta_value'];
            }
        }
        return true;
    }

    private function save_uploaded_image($tmpName, $mimeType, $destRelPath, $maxW = null, $maxH = null){
        $allowed = array('image/jpeg', 'image/png', 'image/webp');
        if(!in_array($mimeType, $allowed)){
            return 'Image file type is invalid.';
        }
        $destDir = dirname(base_app.$destRelPath);
        if(!is_dir($destDir)){
            mkdir($destDir, 0775, true);
        }
        if(function_exists('imagecreatefromjpeg') && function_exists('imagecreatefrompng') && ($mimeType === 'image/jpeg' || $mimeType === 'image/png')){
            $src = ($mimeType === 'image/jpeg') ? @imagecreatefromjpeg($tmpName) : @imagecreatefrompng($tmpName);
            if($src){
                $target = $src;
                if($maxW && $maxH){
                    $scaled = @imagescale($src, $maxW, $maxH);
                    if($scaled){
                        $target = $scaled;
                    }
                }
                if(is_file(base_app.$destRelPath)){
                    @unlink(base_app.$destRelPath);
                }
                $ok = @imagepng($target, base_app.$destRelPath);
                unset($target, $src);
                if($ok){
                    return true;
                }
            }
        }
        if(is_file(base_app.$destRelPath)){
            @unlink(base_app.$destRelPath);
        }
        if(@move_uploaded_file($tmpName, base_app.$destRelPath) || @copy($tmpName, base_app.$destRelPath)){
            return true;
        }
        return 'Failed to save uploaded image.';
    }

    function update_settings_info(){
        if($this->userdata('id') === null || (int)$this->userdata('type') !== 1){
            return json_encode(array('status' => 'failed', 'msg' => 'Unauthorized request.'));
        }
        $resp = array('status' => 'failed');
        $updStmt = $this->conn->prepare("UPDATE `system_info` SET `meta_value` = ? WHERE `meta_field` = ?");
        $insStmt = $this->conn->prepare("INSERT INTO `system_info` (`meta_field`, `meta_value`) VALUES (?, ?)");
        foreach ($_POST as $key => $value) {
            if(!in_array($key, array('content')) && !is_array($value)){
                $cleanKey = preg_replace('/[^a-zA-Z0-9_]/', '', (string)$key);
                $cleanVal = trim((string)$value);
                $chk = $this->conn->prepare("SELECT `id` FROM `system_info` WHERE `meta_field` = ?");
                $chk->bind_param('s', $cleanKey);
                $chk->execute();
                $res = $chk->get_result();
                if($res && $res->num_rows > 0){
                    $updStmt->bind_param('ss', $cleanVal, $cleanKey);
                    $updStmt->execute();
                }else{
                    $insStmt->bind_param('ss', $cleanKey, $cleanVal);
                    $insStmt->execute();
                }
                $chk->close();
            }
        }
        $updStmt->close();
        $insStmt->close();

        if(!empty($_FILES['img']['tmp_name'])){
            $fname = "uploads/logo.png";
            $res = $this->save_uploaded_image($_FILES['img']['tmp_name'], $_FILES['img']['type'], $fname, 200, 200);
            if($res === true){
                $val = $fname.'?v='.time();
                $stmt = $this->conn->prepare("UPDATE `system_info` SET `meta_value` = ? WHERE `meta_field` = 'logo'");
                $stmt->bind_param('s', $val);
                $stmt->execute();
                $stmt->close();
            }
        }

        if(!empty($_FILES['cover']['tmp_name'])){
            $fname = "uploads/cover.png";
            $res = $this->save_uploaded_image($_FILES['cover']['tmp_name'], $_FILES['cover']['type'], $fname);
            if($res === true){
                $val = $fname.'?v='.time();
                $stmt = $this->conn->prepare("UPDATE `system_info` SET `meta_value` = ? WHERE `meta_field` = 'cover'");
                $stmt->bind_param('s', $val);
                $stmt->execute();
                $stmt->close();
            }
        }

        if(isset($_FILES['banners']['tmp_name']) && is_array($_FILES['banners']['tmp_name'])){
            $bannerDir = "uploads/banner/";
            if(!is_dir(base_app.$bannerDir)){
                mkdir(base_app.$bannerDir, 0775, true);
            }
            foreach($_FILES['banners']['tmp_name'] as $k => $tmp){
                if(!empty($tmp)){
                    $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['banners']['name'][$k]));
                    $targetRel = $bannerDir.$safeName;
                    $i = 1;
                    while(is_file(base_app.$targetRel)){
                        $targetRel = $bannerDir.($i++).'_'.$safeName;
                    }
                    $this->save_uploaded_image($tmp, $_FILES['banners']['type'][$k], $targetRel);
                }
            }
        }

        $update = $this->update_system_info();
        $flash = $this->set_flashdata('success','System Info Successfully Updated.');
        if($update && $flash){
            $resp['status'] = 'success';
        }
        return json_encode($resp);
    }

    function set_userdata($field='',$value=''){
        if(!empty($field) && $value !== null && $value !== ''){
            $_SESSION['userdata'][$field] = $value;
        }
    }

    function userdata($field = ''){
        if(!empty($field)){
            if(isset($_SESSION['userdata'][$field])){
                return $_SESSION['userdata'][$field];
            }
            return null;
        }
        return false;
    }

    function set_flashdata($flash='',$value=''){
        if(!empty($flash) && !empty($value)){
            $_SESSION['flashdata'][$flash] = $value;
            return true;
        }
        return false;
    }

    function chk_flashdata($flash = ''){
        return isset($_SESSION['flashdata'][$flash]);
    }

    function flashdata($flash = ''){
        if(!empty($flash) && isset($_SESSION['flashdata'][$flash])){
            $_tmp = $_SESSION['flashdata'][$flash];
            unset($_SESSION['flashdata']);
            return $_tmp;
        }
        return false;
    }

    function sess_des(){
        if(isset($_SESSION['userdata'])){
            unset($_SESSION['userdata']);
        }
        return true;
    }

    function info($field=''){
        if(!empty($field) && isset($_SESSION['system_info'][$field])){
            return $_SESSION['system_info'][$field];
        }
        return false;
    }

    function set_info($field='',$value=''){
        if(!empty($field) && !empty($value)){
            $_SESSION['system_info'][$field] = $value;
        }
    }
}

$_settings = new SystemSettings();
$_settings->load_system_info();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
if($action === 'update_settings'){
    echo $_settings->update_settings_info();
}
?>
