<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $id = (int)$_GET['id'];
    $qry = $conn->query("SELECT * FROM `model_list` WHERE id = '{$id}' ");
    if($qry && $qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="content py-4 px-3 bg-gradient-navy rounded-top">
    <h4 class="font-weight-bolder mb-0"><?= isset($id) ? "Update Model Details" : "New Model Entry" ?></h4>
</div>
<div class="row mt-n2 align-items-center justify-content-center flex-column">
    <div class="col-lg-10 col-md-11 col-sm-12 col-xs-12">
        <div class="card rounded-0 shadow">
            <div class="card-body">
                <div class="container-fluid">
                    <form action="" id="model-form">
                        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
                        <div class="row">
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="brand_id" class="control-label">Brand</label>
                                <select name="brand_id" id="brand_id" class="form-control form-control-sm rounded-0" required>
                                    <option value="" <?= !isset($brand_id) ? 'selected' : '' ?>></option>
                                    <?php
                                    $brands = $conn->query("SELECT * FROM `brand_list` WHERE delete_flag = 0 AND `status` = 1 ORDER BY `name` ASC");
                                    while($row = $brands->fetch_assoc()):
                                    ?>
                                    <option value="<?= $row['id'] ?>" <?= isset($brand_id) && $brand_id == $row['id'] ? 'selected' : '' ?>><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="car_type_id" class="control-label">Body Type</label>
                                <select name="car_type_id" id="car_type_id" class="form-control form-control-sm rounded-0" required>
                                    <option value="" <?= !isset($car_type_id) ? 'selected' : '' ?>></option>
                                    <?php
                                    $car_types = $conn->query("SELECT * FROM `car_type_list` WHERE delete_flag = 0 AND `status` = 1 ORDER BY `name` ASC");
                                    while($row = $car_types->fetch_assoc()):
                                    ?>
                                    <option value="<?= $row['id'] ?>" <?= isset($car_type_id) && $car_type_id == $row['id'] ? 'selected' : '' ?>><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-8 col-md-8 col-sm-12">
                                <label for="model" class="control-label">Model Name</label>
                                <input type="text" name="model" id="model" class="form-control form-control-sm rounded-0" value="<?php echo isset($model) ? htmlspecialchars($model, ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
                            </div>
                            <div class="form-group col-lg-4 col-md-4 col-sm-12">
                                <label for="model_year" class="control-label">Model Year</label>
                                <input type="number" name="model_year" id="model_year" min="1995" max="<?php echo (int)date('Y') + 1; ?>" class="form-control form-control-sm rounded-0" value="<?php echo isset($model_year) ? (int)$model_year : (int)date('Y'); ?>" required/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="engine_type" class="control-label">Engine Type</label>
                                <input type="text" name="engine_type" id="engine_type" class="form-control form-control-sm rounded-0" value="<?php echo isset($engine_type) ? htmlspecialchars($engine_type, ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
                            </div>
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="transmission_type" class="control-label">Transmission Type</label>
                                <input type="text" name="transmission_type" id="transmission_type" class="form-control form-control-sm rounded-0" value="<?php echo isset($transmission_type) ? htmlspecialchars($transmission_type, ENT_QUOTES, 'UTF-8') : ''; ?>" required/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-12">
                                <label for="technology" class="control-label">Technologies &amp; Key Features</label>
                                <textarea rows="4" name="technology" id="technology" class="form-control form-control-sm rounded-0" required><?php echo isset($technology) ? htmlspecialchars($technology, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="status" class="control-label">Status</label>
                                <select name="status" id="status" class="form-control form-control-sm rounded-0" required>
                                    <option value="1" <?= isset($status) && $status == 1 ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= isset($status) && $status == 0 ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-footer py-2 text-center">
                <button class="btn btn-flat btn-sm btn-navy bg-gradient-navy" form="model-form"><i class="fa fa-save"></i> Save</button>
                <?php if(isset($id)): ?>
                <a class="btn btn-flat btn-sm btn-light bg-gradient-light border" href="./?page=models/view_model&id=<?= (int)$id ?>"><i class="fa fa-angle-left"></i> Cancel</a>
                <?php else: ?>
                <a class="btn btn-flat btn-sm btn-light bg-gradient-light border" href="./?page=models"><i class="fa fa-angle-left"></i> Cancel</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        $('#brand_id').select2({
            placeholder:"Please Select Brand here",
            width:'100%',
            containerCssClass:'form-control form-control-sm rounded-0'
        });
        $('#car_type_id').select2({
            placeholder:"Please Select Car Type here",
            width:'100%',
            containerCssClass:'form-control form-control-sm rounded-0'
        });
        $('#model-form').submit(function(e){
            e.preventDefault();
            var _this = $(this);
            $('.err-msg').remove();
            start_loader();
            $.ajax({
                url:_base_url_+"classes/Master.php?f=save_model",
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
                        location.replace('./?page=models/view_model&id='+resp.pid);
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
