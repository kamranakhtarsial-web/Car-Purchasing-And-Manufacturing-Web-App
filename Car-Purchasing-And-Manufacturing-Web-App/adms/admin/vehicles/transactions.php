<?php if($_settings->chk_flashdata('success')): ?>
<script>
    alert_toast("<?php echo htmlspecialchars($_settings->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>",'success');
</script>
<?php endif;?>
<div class="card card-outline rounded-0 card-navy">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">Sales Transactions</h3>
    </div>
    <div class="card-body">
        <div class="container-fluid table-responsive">
            <table class="table table-hover table-striped table-bordered" id="list">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>DateTime</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Price (PKR)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $qry = $conn->query("SELECT t.*, concat(t.firstname,' ',COALESCE(concat(t.middlename,' '), ''), t.lastname) as customer, v.mv_number, v.plate_number, v.price, m.model, m.engine_type, m.transmission_type, b.name as `brand`, ct.name as `car_type` FROM transaction_list t INNER JOIN `vehicle_list` v ON t.vehicle_id = v.id INNER JOIN model_list m ON v.model_id = m.id INNER JOIN brand_list b ON m.brand_id = b.id INNER JOIN car_type_list ct ON m.car_type_id = ct.id WHERE v.status = 1 AND v.delete_flag = 0 ORDER BY t.date_created DESC");
                    while($row = $qry->fetch_assoc()):
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i++; ?></td>
                            <td><?= date("Y-m-d H:i", strtotime($row['date_created'])) ?></td>
                            <td>
                                <div style="line-height:1.2em">
                                    <div><b><?= htmlspecialchars($row['customer'], ENT_QUOTES, 'UTF-8') ?></b></div>
                                    <div><small class="text-muted"><?= htmlspecialchars($row['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></small></div>
                                </div>
                            </td>
                            <td>
                                <div style="line-height:1.2em">
                                    <div><b><?= htmlspecialchars($row['brand'].' - '.$row['model'], ENT_QUOTES, 'UTF-8') ?></b></div>
                                    <div><small class="text-muted">Plate #: <?= htmlspecialchars($row['plate_number'], ENT_QUOTES, 'UTF-8') ?> · MV: <?= htmlspecialchars($row['mv_number'], ENT_QUOTES, 'UTF-8') ?></small></div>
                                </div>
                            </td>
                            <td class="text-right font-weight-bold"><?= format_pkr($row['price']) ?></td>
                            <td class="text-center">
                                <a class="btn btn-flat btn-light bg-gradient-light btn-sm border" href="./?page=vehicles/view_transaction&id=<?= (int)$row['id'] ?>"><i class="fa fa-eye"></i> View</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        $('.table').dataTable({
            columnDefs: [{ orderable: false, targets: [5] }],
            order:[0,'asc']
        });
    });
</script>
