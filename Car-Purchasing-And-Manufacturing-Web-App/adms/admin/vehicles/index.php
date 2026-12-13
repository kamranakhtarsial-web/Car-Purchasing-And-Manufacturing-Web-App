<?php if($_settings->chk_flashdata('success')): ?>
<script>
    alert_toast("<?php echo htmlspecialchars($_settings->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>",'success');
</script>
<?php endif;?>
<div class="card card-outline rounded-0 card-navy">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">Available Vehicles Inventory</h3>
    </div>
    <div class="card-body">
        <div class="container-fluid table-responsive">
            <table class="table table-hover table-striped table-bordered" id="list">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Vehicle</th>
                        <th>Price (PKR)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $qry = $conn->query("SELECT v.*, m.model, m.engine_type, m.transmission_type, b.name as `brand`, ct.name as `car_type` FROM `vehicle_list` v INNER JOIN model_list m ON v.model_id = m.id INNER JOIN brand_list b ON m.brand_id = b.id INNER JOIN car_type_list ct ON m.car_type_id = ct.id WHERE v.status = 0 AND v.delete_flag = 0 ORDER BY v.date_created DESC");
                    while($row = $qry->fetch_assoc()):
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i++; ?></td>
                            <td>
                                <div style="line-height:1.2em">
                                    <div><b><?= htmlspecialchars($row['brand'], ENT_QUOTES, 'UTF-8') ?></b></div>
                                    <div><small class="text-muted"><?= htmlspecialchars($row['car_type'], ENT_QUOTES, 'UTF-8') ?></small></div>
                                </div>
                            </td>
                            <td>
                                <div style="line-height:1.2em">
                                    <div><b><?= htmlspecialchars($row['model'], ENT_QUOTES, 'UTF-8') ?></b></div>
                                    <div><small class="text-muted"><?= htmlspecialchars($row['engine_type'], ENT_QUOTES, 'UTF-8') ?></small></div>
                                    <div><small class="text-muted"><?= htmlspecialchars($row['transmission_type'], ENT_QUOTES, 'UTF-8') ?></small></div>
                                </div>
                            </td>
                            <td>
                                <div style="line-height:1.2em">
                                    <div><b>MV File No.: <?= htmlspecialchars($row['mv_number'], ENT_QUOTES, 'UTF-8') ?></b></div>
                                    <div><small class="text-muted">Plate #: <?= htmlspecialchars($row['plate_number'], ENT_QUOTES, 'UTF-8') ?></small></div>
                                </div>
                            </td>
                            <td class="text-right font-weight-bold"><?= format_pkr($row['price']) ?></td>
                            <td class="text-center">
                                <a class="btn btn-flat btn-primary btn-sm" href="./?page=vehicles/sell_vehicle&id=<?= (int)$row['id'] ?>"><i class="far fa-handshake"></i> Sell</a>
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
