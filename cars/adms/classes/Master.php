<?php
require_once('../config.php');
class Master extends DBConnection {
    private $settings;

    public function __construct(){
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function __destruct(){
        parent::__destruct();
    }

    private function require_auth(){
        if($this->settings->userdata('id') === null){
            return json_encode(array('status' => 'failed', 'msg' => 'Unauthorized access.'));
        }
        return false;
    }

    function capture_err(){
        if(!$this->conn->error){
            return false;
        }
        return json_encode(array('status' => 'failed', 'error' => $this->conn->error));
    }

    function delete_img(){
        if($authErr = $this->require_auth()) return $authErr;
        $path = isset($_POST['path']) ? (string)$_POST['path'] : '';
        $normalized = str_replace('\\', '/', $path);
        $realBase = realpath(base_app.'uploads');
        $realTarget = realpath(base_app.$normalized);
        if($realBase && $realTarget && strpos($realTarget, $realBase) === 0 && is_file($realTarget)){
            if(unlink($realTarget)){
                return json_encode(array('status' => 'success'));
            }
            return json_encode(array('status' => 'failed', 'error' => 'Failed to delete file.'));
        }
        return json_encode(array('status' => 'failed', 'error' => 'Invalid file path.'));
    }

    function save_brand(){
        if($authErr = $this->require_auth()) return $authErr;
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int)$_POST['id'] : 0;
        $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;
        if($name === ''){
            return json_encode(array('status' => 'failed', 'msg' => 'Brand name is required.'));
        }
        $chk = $this->conn->prepare("SELECT `id` FROM `brand_list` WHERE `name` = ? AND `delete_flag` = 0 AND `id` != ?");
        $chk->bind_param('si', $name, $id);
        $chk->execute();
        if($chk->get_result()->num_rows > 0){
            $chk->close();
            return json_encode(array('status' => 'failed', 'msg' => 'Brand already exists.'));
        }
        $chk->close();

        if($id === 0){
            $stmt = $this->conn->prepare("INSERT INTO `brand_list` (`name`, `status`) VALUES (?, ?)");
            $stmt->bind_param('si', $name, $status);
        }else{
            $stmt = $this->conn->prepare("UPDATE `brand_list` SET `name` = ?, `status` = ? WHERE `id` = ?");
            $stmt->bind_param('sii', $name, $status, $id);
        }
        $ok = $stmt->execute();
        if($ok){
            $cid = $id > 0 ? $id : $this->conn->insert_id;
            $msg = $id === 0 ? 'New Brand successfully saved.' : 'Brand successfully updated.';
            $stmt->close();
            return json_encode(array('status' => 'success', 'cid' => $cid, 'msg' => $msg));
        }
        $err = $this->conn->error;
        $stmt->close();
        return json_encode(array('status' => 'failed', 'msg' => $err));
    }

    function delete_brand(){
        if($authErr = $this->require_auth()) return $authErr;
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $stmt = $this->conn->prepare("UPDATE `brand_list` SET `delete_flag` = 1 WHERE `id` = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        if($ok){
            $this->settings->set_flashdata('success', 'Brand successfully deleted.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'error' => $this->conn->error));
    }

    function save_car_type(){
        if($authErr = $this->require_auth()) return $authErr;
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int)$_POST['id'] : 0;
        $name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;
        if($name === ''){
            return json_encode(array('status' => 'failed', 'msg' => 'Car Type name is required.'));
        }
        $chk = $this->conn->prepare("SELECT `id` FROM `car_type_list` WHERE `name` = ? AND `delete_flag` = 0 AND `id` != ?");
        $chk->bind_param('si', $name, $id);
        $chk->execute();
        if($chk->get_result()->num_rows > 0){
            $chk->close();
            return json_encode(array('status' => 'failed', 'msg' => 'Car Type already exists.'));
        }
        $chk->close();

        if($id === 0){
            $stmt = $this->conn->prepare("INSERT INTO `car_type_list` (`name`, `status`) VALUES (?, ?)");
            $stmt->bind_param('si', $name, $status);
        }else{
            $stmt = $this->conn->prepare("UPDATE `car_type_list` SET `name` = ?, `status` = ? WHERE `id` = ?");
            $stmt->bind_param('sii', $name, $status, $id);
        }
        $ok = $stmt->execute();
        if($ok){
            $fid = $id > 0 ? $id : $this->conn->insert_id;
            $msg = $id === 0 ? 'New Car Type successfully saved.' : 'Car Type successfully updated.';
            $stmt->close();
            return json_encode(array('status' => 'success', 'fid' => $fid, 'msg' => $msg));
        }
        $err = $this->conn->error;
        $stmt->close();
        return json_encode(array('status' => 'failed', 'msg' => $err));
    }

    function delete_car_type(){
        if($authErr = $this->require_auth()) return $authErr;
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $stmt = $this->conn->prepare("UPDATE `car_type_list` SET `delete_flag` = 1 WHERE `id` = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        if($ok){
            $this->settings->set_flashdata('success', 'Car Type successfully deleted.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'error' => $this->conn->error));
    }

    function save_model(){
        if($authErr = $this->require_auth()) return $authErr;
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int)$_POST['id'] : 0;
        $brand_id = isset($_POST['brand_id']) ? (int)$_POST['brand_id'] : 0;
        $car_type_id = isset($_POST['car_type_id']) ? (int)$_POST['car_type_id'] : 0;
        $model = isset($_POST['model']) ? trim((string)$_POST['model']) : '';
        $engine_type = isset($_POST['engine_type']) ? trim((string)$_POST['engine_type']) : '';
        $transmission_type = isset($_POST['transmission_type']) ? trim((string)$_POST['transmission_type']) : '';
        $technology = isset($_POST['technology']) ? trim((string)$_POST['technology']) : '';
        $model_year = isset($_POST['model_year']) && is_numeric($_POST['model_year']) ? (int)$_POST['model_year'] : (int)date('Y');
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;
        if($brand_id <= 0 || $car_type_id <= 0 || $model === ''){
            return json_encode(array('status' => 'failed', 'msg' => 'Brand, Car Type, and Model are required.'));
        }

        $chk = $this->conn->prepare("SELECT `id` FROM `model_list` WHERE `model` = ? AND `brand_id` = ? AND `car_type_id` = ? AND `delete_flag` = 0 AND `id` != ?");
        $chk->bind_param('siii', $model, $brand_id, $car_type_id, $id);
        $chk->execute();
        if($chk->get_result()->num_rows > 0){
            $chk->close();
            return json_encode(array('status' => 'failed', 'msg' => 'Model already exists.'));
        }
        $chk->close();

        if($id === 0){
            $stmt = $this->conn->prepare("INSERT INTO `model_list` (`brand_id`, `car_type_id`, `model`, `engine_type`, `transmission_type`, `technology`, `model_year`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('iissssii', $brand_id, $car_type_id, $model, $engine_type, $transmission_type, $technology, $model_year, $status);
        }else{
            $stmt = $this->conn->prepare("UPDATE `model_list` SET `brand_id` = ?, `car_type_id` = ?, `model` = ?, `engine_type` = ?, `transmission_type` = ?, `technology` = ?, `model_year` = ?, `status` = ? WHERE `id` = ?");
            $stmt->bind_param('iissssiii', $brand_id, $car_type_id, $model, $engine_type, $transmission_type, $technology, $model_year, $status, $id);
        }
        $ok = $stmt->execute();
        if($ok){
            $pid = $id > 0 ? $id : $this->conn->insert_id;
            $msg = $id === 0 ? 'New Model successfully saved.' : 'Model successfully updated.';
            $stmt->close();
            $this->settings->set_flashdata('success', $msg);
            return json_encode(array('status' => 'success', 'pid' => $pid, 'msg' => $msg));
        }
        $err = $this->conn->error;
        $stmt->close();
        return json_encode(array('status' => 'failed', 'msg' => $err));
    }

    function delete_model(){
        if($authErr = $this->require_auth()) return $authErr;
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $stmt = $this->conn->prepare("UPDATE `model_list` SET `delete_flag` = 1 WHERE `id` = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        if($ok){
            $this->settings->set_flashdata('success', 'Model successfully deleted.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'error' => $this->conn->error));
    }

    function save_vehicle(){
        if($authErr = $this->require_auth()) return $authErr;
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int)$_POST['id'] : 0;
        $model_id = isset($_POST['model_id']) ? (int)$_POST['model_id'] : 0;
        $mv_number = isset($_POST['mv_number']) ? trim((string)$_POST['mv_number']) : '';
        $plate_number = isset($_POST['plate_number']) ? trim((string)$_POST['plate_number']) : '';
        $variant = isset($_POST['variant']) ? trim((string)$_POST['variant']) : '';
        $mileage = isset($_POST['mileage']) ? trim((string)$_POST['mileage']) : '0';
        $engine_number = isset($_POST['engine_number']) ? trim((string)$_POST['engine_number']) : '';
        $chasis_number = isset($_POST['chasis_number']) ? trim((string)$_POST['chasis_number']) : '';
        $price = isset($_POST['price']) && is_numeric($_POST['price']) ? (float)$_POST['price'] : 0.0;
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 0;
        if($model_id <= 0 || $mv_number === '' || $plate_number === ''){
            return json_encode(array('status' => 'failed', 'msg' => 'Model, MV File No., and Plate Number are required.'));
        }

        if($id === 0){
            $stmt = $this->conn->prepare("INSERT INTO `vehicle_list` (`model_id`, `mv_number`, `plate_number`, `variant`, `mileage`, `engine_number`, `chasis_number`, `price`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('issssssdi', $model_id, $mv_number, $plate_number, $variant, $mileage, $engine_number, $chasis_number, $price, $status);
        }else{
            $stmt = $this->conn->prepare("UPDATE `vehicle_list` SET `model_id` = ?, `mv_number` = ?, `plate_number` = ?, `variant` = ?, `mileage` = ?, `engine_number` = ?, `chasis_number` = ?, `price` = ?, `status` = ? WHERE `id` = ?");
            $stmt->bind_param('issssssdii', $model_id, $mv_number, $plate_number, $variant, $mileage, $engine_number, $chasis_number, $price, $status, $id);
        }
        $ok = $stmt->execute();
        if($ok){
            $vid = $id > 0 ? $id : $this->conn->insert_id;
            $msg = $id === 0 ? 'New Vehicle successfully saved.' : 'Vehicle successfully updated.';
            $stmt->close();
            return json_encode(array('status' => 'success', 'vid' => $vid, 'msg' => $msg));
        }
        $err = $this->conn->error;
        $stmt->close();
        return json_encode(array('status' => 'failed', 'msg' => $err));
    }

    function delete_vehicle(){
        if($authErr = $this->require_auth()) return $authErr;
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $stmt = $this->conn->prepare("UPDATE `vehicle_list` SET `delete_flag` = 1 WHERE `id` = ?");
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
        if($ok){
            $this->settings->set_flashdata('success', 'Vehicle successfully deleted.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'error' => $this->conn->error));
    }

    function save_transaction(){
        if($authErr = $this->require_auth()) return $authErr;
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int)$_POST['id'] : 0;
        $vehicle_id = isset($_POST['vehicle_id']) ? (int)$_POST['vehicle_id'] : 0;
        $agent_name = isset($_POST['agent_name']) ? trim((string)$_POST['agent_name']) : '';
        $firstname = isset($_POST['firstname']) ? trim((string)$_POST['firstname']) : '';
        $middlename = isset($_POST['middlename']) ? trim((string)$_POST['middlename']) : '';
        $lastname = isset($_POST['lastname']) ? trim((string)$_POST['lastname']) : '';
        $sex = isset($_POST['sex']) ? trim((string)$_POST['sex']) : 'Male';
        $dob = isset($_POST['dob']) ? trim((string)$_POST['dob']) : '';
        $contact = isset($_POST['contact']) ? trim((string)$_POST['contact']) : '';
        $email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
        $address = isset($_POST['address']) ? trim((string)$_POST['address']) : '';
        if($vehicle_id <= 0 || $agent_name === '' || $firstname === '' || $lastname === '' || $dob === '' || $contact === '' || $address === ''){
            return json_encode(array('status' => 'failed', 'msg' => 'All required transaction fields must be filled.'));
        }

        if($id === 0){
            $stmt = $this->conn->prepare("INSERT INTO `transaction_list` (`vehicle_id`, `agent_name`, `firstname`, `middlename`, `lastname`, `sex`, `dob`, `contact`, `email`, `address`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('isssssssss', $vehicle_id, $agent_name, $firstname, $middlename, $lastname, $sex, $dob, $contact, $email, $address);
        }else{
            $stmt = $this->conn->prepare("UPDATE `transaction_list` SET `vehicle_id` = ?, `agent_name` = ?, `firstname` = ?, `middlename` = ?, `lastname` = ?, `sex` = ?, `dob` = ?, `contact` = ?, `email` = ?, `address` = ? WHERE `id` = ?");
            $stmt->bind_param('isssssssssi', $vehicle_id, $agent_name, $firstname, $middlename, $lastname, $sex, $dob, $contact, $email, $address, $id);
        }
        $ok = $stmt->execute();
        if($ok){
            $tid = $id > 0 ? $id : $this->conn->insert_id;
            $stmt->close();
            $upd = $this->conn->prepare("UPDATE `vehicle_list` SET `status` = 1 WHERE `id` = ?");
            $upd->bind_param('i', $vehicle_id);
            $upd->execute();
            $upd->close();
            $this->settings->set_flashdata('success', $id === 0 ? 'Transaction has been saved successfully.' : 'Transaction successfully updated.');
            return json_encode(array('status' => 'success', 'tid' => $tid));
        }
        $err = $this->conn->error;
        $stmt->close();
        return json_encode(array('status' => 'failed', 'msg' => $err));
    }

    function delete_transaction(){
        if($authErr = $this->require_auth()) return $authErr;
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $get = $this->conn->prepare("SELECT `vehicle_id` FROM `transaction_list` WHERE `id` = ?");
        $get->bind_param('i', $id);
        $get->execute();
        $res = $get->get_result();
        $vehicle_id = $res && $res->num_rows > 0 ? (int)$res->fetch_assoc()['vehicle_id'] : 0;
        $get->close();

        $del = $this->conn->prepare("DELETE FROM `transaction_list` WHERE `id` = ?");
        $del->bind_param('i', $id);
        $ok = $del->execute();
        $del->close();
        if($ok){
            if($vehicle_id > 0){
                $upd = $this->conn->prepare("UPDATE `vehicle_list` SET `status` = 0 WHERE `id` = ?");
                $upd->bind_param('i', $vehicle_id);
                $upd->execute();
                $upd->close();
            }
            $this->settings->set_flashdata('success', 'Transaction has been deleted successfully.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'error' => $this->conn->error));
    }
}

$Master = new Master();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
switch ($action) {
    case 'delete_img':
        echo $Master->delete_img();
        break;
    case 'save_brand':
        echo $Master->save_brand();
        break;
    case 'delete_brand':
        echo $Master->delete_brand();
        break;
    case 'save_car_type':
        echo $Master->save_car_type();
        break;
    case 'delete_car_type':
        echo $Master->delete_car_type();
        break;
    case 'save_model':
        echo $Master->save_model();
        break;
    case 'delete_model':
        echo $Master->delete_model();
        break;
    case 'save_vehicle':
        echo $Master->save_vehicle();
        break;
    case 'delete_vehicle':
        echo $Master->delete_vehicle();
        break;
    case 'save_transaction':
        echo $Master->save_transaction();
        break;
    case 'delete_transaction':
        echo $Master->delete_transaction();
        break;
    default:
        break;
}
?>
