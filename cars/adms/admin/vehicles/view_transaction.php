<?php
$transaction = array();
if(isset($_GET['id']) && $_GET['id'] > 0){
    $tid = (int)$_GET['id'];
    $transaction_qry = $conn->query("SELECT *, concat(firstname,' ',COALESCE(concat(middlename,' '), ''), lastname) as customer FROM `transaction_list` WHERE id = '{$tid}' ");
    if($transaction_qry && $transaction_qry->num_rows > 0){
        foreach($transaction_qry->fetch_assoc() as $k => $v){
            $transaction[$k]=$v;
        }
    }
    if(isset($transaction['vehicle_id'])){
        $qry = $conn->query("SELECT * FROM `vehicle_list` WHERE id = '{$transaction['vehicle_id']}' ");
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
    }
}
$transactionId = isset($transaction['id']) ? (int)$transaction['id'] : 0;
?>
<div class="content py-4 px-3 bg-gradient-navy rounded-top">
    <h4 class="font-weight-bolder mb-0">Transaction Receipt &amp; Details</h4>
</div>
<div class="row mt-n2 align-items-center justify-content-center flex-column">
    <div class="col-lg-10 col-md-11 col-sm-12 col-xs-12">
        <div class="card rounded-0 shadow mb-3">
            <div class="card-footer py-2 text-center">
                <button class="btn btn-flat btn-sm btn-success bg-gradient-success" id="print"><i class="fa fa-print"></i> Print Receipt</button>
                <a class="btn btn-flat btn-sm btn-navy bg-gradient-navy border" href="./?page=vehicles/sell_vehicle&transaction_id=<?= $transactionId ?>"><i class="fa fa-edit"></i> Edit</a>
                <button class="btn btn-flat btn-sm btn-danger bg-gradient-danger" id="delete-transaction"><i class="fa fa-trash"></i> Delete</button>
                <a class="btn btn-flat btn-sm btn-light bg-gradient-light border" href="./?page=vehicles/transactions"><i class="fa fa-angle-left"></i> Back</a>
            </div>
        </div>
        <div class="card rounded-0 shadow">
            <div class="card-body">
                <div class="container-fluid" id="printout">
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Brand:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($model['brand'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Car Type:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($model['car_type'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Model:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($model['model'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Engine Type:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($model['engine_type'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Transmission:</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($model['transmission_type'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">M.V. File No.</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($mv_number ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Plate Number</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($plate_number ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Variant</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($variant ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Mileage</div><div class="col-8 col-md-9 p-2"><?= isset($mileage) ? format_num($mileage).' km' : '' ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Engine Number</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($engine_number ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Chassis Number</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($chasis_number ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Total Amount (PKR)</div><div class="col-8 col-md-9 p-2 font-weight-bold text-primary"><?= isset($price) ? format_pkr($price) : '' ?></div></div>
                    <div class="my-2"></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Transaction Date</div><div class="col-8 col-md-9 p-2"><?= isset($transaction['date_created']) ? date("M d, Y h:i A", strtotime($transaction['date_created'])) : '' ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Agent Name</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($transaction['agent_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Customer</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($transaction['customer'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Gender</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($transaction['sex'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Date of Birth</div><div class="col-8 col-md-9 p-2"><?= isset($transaction['dob']) ? date("F d, Y", strtotime($transaction['dob'])) : '' ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Contact #</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($transaction['contact'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Email</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($transaction['email'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <div class="row border"><div class="col-4 col-md-3 p-2 bg-gradient-secondary font-weight-bold">Address</div><div class="col-8 col-md-9 p-2"><?= htmlspecialchars($transaction['address'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></div></div>
                </div>
            </div>
        </div>
    </div>
</div>
<noscript id="print-header">
    <div>
        <div class="d-flex w-100 align-items-center">
            <div class="col-2 text-center">
                <img src="<?= validate_image($_settings->info('logo')) ?>" style="width:4em !important;height:4em !important;object-fit:cover;" class="img-thumbnail p-0 border border-dark rounded-circle" alt="">
            </div>
            <div class="col-8 text-center" style="line-height:1.2em">
                <h4 class="text-center mb-0"><?= htmlspecialchars($_settings->info('name'), ENT_QUOTES, 'UTF-8') ?></h4>
                <h5 class="text-center mb-0">Official Vehicle Sales Receipt (PKR)</h5>
            </div>
        </div>
        <hr>
    </div>
</noscript>
<script>
    $(document).ready(function(){
        $('#print').click(function(){
            var p = $('head').clone();
            var ph = $($('noscript#print-header').html()).clone();
            var el = $('#printout').clone();
            var s = $('#script-list').clone();
            var nw = window.open("", "_blank", "width="+($(window).width() * .8)+",left="+($(window).width() * .1)+",height="+($(window).height() * .8)+",top="+($(window).height() * .1));
            nw.document.querySelector('head').innerHTML = p.html();
            nw.document.querySelector('body').innerHTML = ph[0].outerHTML + el[0].outerHTML + s[0].outerHTML;
            nw.document.close();
            start_loader();
            setTimeout(function() {
                nw.print();
                setTimeout(function() {
                    nw.close();
                    end_loader();
                });
            }, 300);
        });
        $('#delete-transaction').click(function(){
            _conf("Are you sure to delete this transaction permanently?","delete_transaction",[<?= $transactionId ?>]);
        });
    });
    function delete_transaction($id){
        start_loader();
        $.ajax({
            url:_base_url_+"classes/Master.php?f=delete_transaction",
            method:"POST",
            data:{id: $id},
            dataType:"json",
            error:function(){
                alert_toast("An error occured.",'error');
                end_loader();
            },
            success:function(resp){
                if(typeof resp== 'object' && resp.status == 'success'){
                    location.replace('./?page=vehicles/transactions');
                }else{
                    alert_toast("An error occured.",'error');
                    end_loader();
                }
            }
        });
    }
</script>
