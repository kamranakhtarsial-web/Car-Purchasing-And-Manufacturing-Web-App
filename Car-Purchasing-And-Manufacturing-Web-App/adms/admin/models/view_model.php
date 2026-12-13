<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $id = (int)$_GET['id'];
    $qry = $conn->query("SELECT m.*, b.name as `brand`, ct.name as `car_type` FROM `model_list` m INNER JOIN brand_list b ON m.brand_id = b.id INNER JOIN car_type_list ct ON m.car_type_id = ct.id WHERE m.id = '{$id}' AND m.delete_flag = 0");
    if($qry && $qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }else{
        echo '<script>alert("Model ID is not valid."); location.replace("./?page=models")</script>';
        exit;
    }
}else{
    echo '<script>alert("Model ID is Required."); location.replace("./?page=models")</script>';
    exit;
}
?>
<div class="content py-4 px-3 bg-gradient-navy rounded-top">
    <h4 class="font-weight-bolder mb-0">Model Details</h4>
</div>
<div class="row mt-n2 align-items-center justify-content-center flex-column">
    <div class="col-lg-10 col-md-11 col-sm-12 col-xs-12">
        <div class="card rounded-0 shadow mb-3">
            <div class="card-footer py-2 text-center">
                <button class="btn btn-flat btn-sm btn-primary bg-gradient-primary" type="button" id="add_vehicle"><i class="far fa-plus-square"></i> Add Vehicle</button>
                <a class="btn btn-flat btn-sm btn-navy bg-gradient-navy border" href="./?page=models/manage_model&id=<?= (int)$id ?>"><i class="fa fa-edit"></i> Edit</a>
                <button class="btn btn-flat btn-sm btn-danger bg-gradient-danger" type="button" id="delete_model"><i class="fa fa-trash"></i> Delete</button>
                <a class="btn btn-flat btn-sm btn-light bg-gradient-light border" href="./?page=models"><i class="fa fa-angle-left"></i> Back to List</a>
            </div>
        </div>
        <div class="card rounded-0 shadow mb-3">
            <div class="card-body">
                <div class="container-fluid">
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Brand:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($brand ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Car Type:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($car_type ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Model:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($model ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Model Year:</div><div class="col-8 col-md-9 p-2"><?= isset($model_year) ? (int)$model_year : 2025 ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Engine Type:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($engine_type ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Transmission Type:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($transmission_type ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Technology:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($technology ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border">
                        <div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Status:</div>
                        <div class="col-8 col-md-9 p-2">
                            <?php if(isset($status) && (int)$status === 1): ?>
                                <span class="badge badge-success px-3 rounded-pill">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger px-3 rounded-pill">Inactive</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card rounded-0 shadow">
            <div class="card-body">
                <div class="container-fluid table-responsive">
                    <table class="table table-striped table-bordered" id="vehicle-list">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">M.V. File No.</th>
                                <th class="text-center">Plate #</th>
                                <th class="text-center">Mileage</th>
                                <th class="text-center">Price (PKR)</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $vehicles = $conn->query("SELECT * FROM `vehicle_list` WHERE model_id = '{$id}' AND delete_flag = 0 ORDER BY date_created ASC");
                            while($row = $vehicles->fetch_assoc()):
                            ?>
                            <tr>
                                <td class="text-center"><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['mv_number'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['plate_number'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= format_num($row['mileage']) ?> km</td>
                                <td class="text-right font-weight-bold"><?= format_pkr($row['price']) ?></td>
                                <td class="text-center">
                                    <?php if((int)$row['status'] === 0): ?>
                                        <span class="badge badge-success px-3 rounded-pill">Available</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger px-3 rounded-pill">Sold</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-flat btn-light bg-gradient-light btn-sm border view_vehicle" data-id="<?= (int)$row['id'] ?>" type="button"><i class="fa fa-eye"></i> View</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(function(){
        $('#delete_model').click(function(){
            _conf("Are you sure to delete this model permanently?","delete_model",[<?= (int)$id ?>]);
        });
        $('#add_vehicle').click(function(){
            uni_modal('<i class="far fa-plus-square"></i> Add Vehicle Entry','models/manage_vehicle.php?model_id=<?= (int)$id ?>','modal-lg');
        });
        $('.view_vehicle').click(function(){
            uni_modal('<i class="fa fa-eye"></i> Vehicle Details','models/view_vehicle.php?id='+$(this).attr('data-id'));
        });
        $('#vehicle-list').dataTable({
            columnDefs: [{ orderable: false, targets: [6] }],
            order:[0,'asc']
        });
    });
    function delete_model($id){
        start_loader();
        $.ajax({
            url:_base_url_+"classes/Master.php?f=delete_model",
            method:"POST",
            data:{id: $id},
            dataType:"json",
            error:function(){
                alert_toast("An error occured.",'error');
                end_loader();
            },
            success:function(resp){
                if(typeof resp== 'object' && resp.status == 'success'){
                    location.replace("./?page=models");
                }else{
                    alert_toast("An error occured.",'error');
                    end_loader();
                }
            }
        });
    }
</script>
