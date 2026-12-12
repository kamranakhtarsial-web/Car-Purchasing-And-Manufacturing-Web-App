<?php
require_once('./../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $id = (int)$_GET['id'];
    $qry = $conn->query("SELECT * FROM `vehicle_list` WHERE id = '{$id}' ");
    if($qry && $qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="container-fluid">
    <form action="" id="vehicle-form">
        <input type="hidden" name="id" value="<?php echo isset($id) ? (int)$id : '' ?>">
        <input type="hidden" name="model_id" value="<?php echo isset($model_id) ? (int)$model_id : (isset($_GET['model_id']) ? (int)$_GET['model_id'] : '') ?>">
        <div class="row">
            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                <label for="mv_number" class="control-label">M.V. File No.</label>
                <input type="text" name="mv_number" id="mv_number" class="form-control form-control-sm rounded-0" value="<?php echo isset($mv_number) ? htmlspecialchars($mv_number, ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                <label for="plate_number" class="control-label">Plate #</label>
                <input type="text" name="plate_number" id="plate_number" class="form-control form-control-sm rounded-0" value="<?php echo isset($plate_number) ? htmlspecialchars($plate_number, ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                <label for="engine_number" class="control-label">Engine Number</label>
                <input type="text" name="engine_number" id="engine_number" class="form-control form-control-sm rounded-0" value="<?php echo isset($engine_number) ? htmlspecialchars($engine_number, ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                <label for="chasis_number" class="control-label">Chassis Number</label>
                <input type="text" name="chasis_number" id="chasis_number" class="form-control form-control-sm rounded-0" value="<?php echo isset($chasis_number) ? htmlspecialchars($chasis_number, ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                <label for="variant" class="control-label">Variant</label>
                <input type="text" name="variant" id="variant" class="form-control form-control-sm rounded-0" value="<?php echo isset($variant) ? htmlspecialchars($variant, ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                <label for="mileage" class="control-label">Mileage (km)</label>
                <input type="text" name="mileage" id="mileage" class="form-control form-control-sm rounded-0" value="<?php echo isset($mileage) ? htmlspecialchars($mileage, ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                <label for="price" class="control-label">Price (PKR)</label>
                <input type="number" step="any" name="price" id="price" class="form-control form-control-sm rounded-0 text-right" value="<?php echo isset($price) ? $price : 0; ?>" required/>
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                <label for="status" class="control-label">Status</label>
                <select name="status" id="status" class="form-control form-control-sm rounded-0" required>
                    <option value="0" <?= isset($status) && (int)$status === 0 ? 'selected' : '' ?>>Available</option>
                    <option value="1" <?= isset($status) && (int)$status === 1 ? 'selected' : '' ?>>Sold</option>
                </select>
            </div>
        </div>
    </form>
</div>
<script>
    $(document).ready(function(){
        $('#vehicle-form').submit(function(e){
            e.preventDefault();
            var _this = $(this);
            $('.err-msg').remove();
            start_loader();
            $.ajax({
                url:_base_url_+"classes/Master.php?f=save_vehicle",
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
                        alert_toast(resp.msg, 'success');
                        uni_modal('<i class="fa fa-th-list"></i> Vehicle Details', 'vehicles/view_vehicle.php?id='+resp.vid);
                        $('#uni_modal').on('hide.bs.modal', function(){
                            location.reload();
                        });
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
