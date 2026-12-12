<?php
if(isset($_GET['transaction_id']) && $_GET['transaction_id'] > 0){
    $tid = (int)$_GET['transaction_id'];
    $transaction_qry = $conn->query("SELECT * FROM `transaction_list` WHERE id = '{$tid}' ");
    if($transaction_qry && $transaction_qry->num_rows > 0){
        foreach($transaction_qry->fetch_assoc() as $k => $v){
            $transaction[$k]=$v;
        }
    }
    if(isset($transaction['vehicle_id'])){
        $vehicle_id = (int)$transaction['vehicle_id'];
    }
}else if(isset($_GET['id']) && $_GET['id'] > 0){
    $vehicle_id = (int)$_GET['id'];
}else{
    echo '<script>alert("Vehicle ID is not valid."); location.replace("./?page=vehicles")</script>';
    exit;
}

$qry = $conn->query("SELECT * FROM `vehicle_list` WHERE id = '{$vehicle_id}' ");
if($qry && $qry->num_rows > 0){
    foreach($qry->fetch_assoc() as $k => $v){
        $$k=$v;
    }
}
if(isset($model_id)){
    $model_qry = $conn->query("SELECT m.*, b.name as `brand`, ct.name as `car_type` FROM `model_list` m INNER JOIN brand_list b ON m.brand_id = b.id INNER JOIN car_type_list ct ON m.car_type_id = ct.id WHERE m.id = '{$model_id}'");
    if($model_qry && $model_qry->num_rows > 0){
        foreach($model_qry->fetch_assoc() as $k => $v){
            $model[$k]=$v;
        }
    }
}
?>
<div class="content py-4 px-3 bg-gradient-navy rounded-top">
    <h4 class="font-weight-bolder mb-0">Vehicle Sales Transaction Form</h4>
</div>
<div class="row mt-n2 align-items-center justify-content-center flex-column">
    <div class="col-lg-10 col-md-11 col-sm-12 col-xs-12">
        <div class="card rounded-0 shadow mb-3">
            <div class="card-header py-2">
                <div class="card-title font-weight-bold">Car Details</div>
            </div>
            <div class="card-body">
                <div class="container-fluid">
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Brand:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($model['brand'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Car Type:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($model['car_type'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Model:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($model['model'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Engine Type:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($model['engine_type'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Transmission:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($model['transmission_type'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">M.V. File No.</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($mv_number ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Plate Number</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($plate_number ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Variant</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($variant ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Mileage</div><div class="col-8 col-md-9 p-2"><?= isset($mileage) ? format_num($mileage).' km' : '' ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Price (PKR)</div><div class="col-8 col-md-9 p-2 font-weight-bold text-primary"><?= isset($price) ? format_pkr($price) : '' ?></div></div>
                </div>
            </div>
        </div>
        <div class="card rounded-0 shadow">
            <div class="card-body">
                <div class="container-fluid">
                    <form action="" id="transaction-form">
                        <input type="hidden" name="id" value="<?php echo isset($transaction['id']) ? (int)$transaction['id'] : '' ?>">
                        <input type="hidden" name="vehicle_id" value="<?php echo isset($id) ? (int)$id : '' ?>">
                        <div class="row">
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="agent_name" class="control-label">Sales Agent Name</label>
                                <input type="text" name="agent_name" id="agent_name" class="form-control form-control-sm rounded-0" value="<?php echo isset($transaction['agent_name']) ? htmlspecialchars($transaction['agent_name'], ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
                            </div>
                        </div>
                        <h5 class="mt-2"><b>Customer Details</b></h5>
                        <div class="row">
                            <div class="form-group col-lg-4 col-md-4 col-sm-12">
                                <label for="firstname" class="control-label">First Name</label>
                                <input type="text" name="firstname" id="firstname" class="form-control form-control-sm rounded-0" value="<?php echo isset($transaction['firstname']) ? htmlspecialchars($transaction['firstname'], ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
                            </div>
                            <div class="form-group col-lg-4 col-md-4 col-sm-12">
                                <label for="middlename" class="control-label">Middle Name</label>
                                <input type="text" name="middlename" id="middlename" class="form-control form-control-sm rounded-0" value="<?php echo isset($transaction['middlename']) ? htmlspecialchars($transaction['middlename'], ENT_QUOTES, 'UTF-8') : ''; ?>" />
                            </div>
                            <div class="form-group col-lg-4 col-md-4 col-sm-12">
                                <label for="lastname" class="control-label">Last Name</label>
                                <input type="text" name="lastname" id="lastname" class="form-control form-control-sm rounded-0" value="<?php echo isset($transaction['lastname']) ? htmlspecialchars($transaction['lastname'], ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="sex" class="control-label">Gender</label>
                                <select name="sex" id="sex" class="form-control form-control-sm rounded-0" required>
                                    <option value="Male" <?= isset($transaction['sex']) && $transaction['sex'] == 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= isset($transaction['sex']) && $transaction['sex'] == 'Female' ? 'selected' : '' ?>>Female</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="dob" class="control-label">Date of Birth</label>
                                <input type="date" name="dob" id="dob" class="form-control form-control-sm rounded-0" value="<?php echo isset($transaction['dob']) ? htmlspecialchars($transaction['dob'], ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="contact" class="control-label">Contact #</label>
                                <input type="text" name="contact" id="contact" class="form-control form-control-sm rounded-0" value="<?php echo isset($transaction['contact']) ? htmlspecialchars($transaction['contact'], ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
                            </div>
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="email" class="control-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control form-control-sm rounded-0" value="<?php echo isset($transaction['email']) ? htmlspecialchars($transaction['email'], ENT_QUOTES, 'UTF-8') : ''; ?>" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-12">
                                <label for="address" class="control-label">Address</label>
                                <textarea rows="3" name="address" id="address" class="form-control form-control-sm rounded-0" required><?php echo isset($transaction['address']) ? htmlspecialchars($transaction['address'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-footer py-2 text-center">
                <button class="btn btn-flat btn-sm btn-navy bg-gradient-navy" form="transaction-form"><i class="fa fa-save"></i> Complete Sale</button>
                <?php if(isset($transaction['id']) && $transaction['id']): ?>
                <a class="btn btn-flat btn-sm btn-light bg-gradient-light border" href="./?page=vehicles/view_transaction&id=<?= (int)$transaction['id'] ?>"><i class="fa fa-angle-left"></i> Cancel</a>
                <?php else: ?>
                <a class="btn btn-flat btn-sm btn-light bg-gradient-light border" href="./?page=vehicles"><i class="fa fa-angle-left"></i> Cancel</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        $('#transaction-form').submit(function(e){
            e.preventDefault();
            var _this = $(this);
            $('.err-msg').remove();
            start_loader();
            $.ajax({
                url:_base_url_+"classes/Master.php?f=save_transaction",
                data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                dataType: 'json',
                error:function(){
                    alert_toast("An error occured",'error');
                    end_loader();
                },
                success:function(resp){
                    if(typeof resp =='object' && resp.status == 'success'){
                        location.replace('./?page=vehicles/view_transaction&id='+resp.tid);
                    }else if(resp.status == 'failed' && !!resp.msg){
                        var el = $('<div>').addClass("alert alert-danger err-msg").text(resp.msg);
                        _this.prepend(el);
                        el.show('slow');
                        $("html, body").scrollTop(0);
                    }else{
                        alert_toast("An error occured",'error');
                    }
                    end_loader();
                }
            });
        });
    });
</script>
