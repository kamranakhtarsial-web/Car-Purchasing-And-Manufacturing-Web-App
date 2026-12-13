<?php if($_settings->chk_flashdata('success')): ?>
<script>
    alert_toast("<?php echo htmlspecialchars($_settings->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>",'success');
</script>
<?php endif;?>
<?php
$month = isset($_GET['month']) && preg_match('/^\d{4}-\d{2}$/', $_GET['month']) ? $_GET['month'] : date("Y-m");
?>
<div class="card card-outline rounded-0 card-navy">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">Monthly Sales Report (PKR)</h3>
    </div>
    <div class="card-body">
        <div class="container-fluid">
            <fieldset class="border pb-3 px-3 mb-3 rounded">
                <legend class="w-auto px-2 text-sm font-weight-bold">Filter &amp; Print</legend>
                <form action="" id="filter-form">
                    <div class="row align-items-end">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="form-group mb-md-0">
                                <label for="month" class="control-label">Choose Month</label>
                                <input type="month" class="form-control form-control-sm rounded-0" id="month" name="month" value="<?= htmlspecialchars($month, ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="form-group mb-0">
                                <button class="btn btn-flat btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
                                <button class="btn btn-flat btn-success btn-sm" type="button" id="print"><i class="fa fa-print"></i> Print</button>
                            </div>
                        </div>
                    </div>
                </form>
            </fieldset>
            <div class="table-responsive">
                <table class="table table-hover table-striped table-bordered" id="transaction-tbl">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>DateTime</th>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Price (PKR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        $i = 1;
                        $stmt = $conn->prepare("SELECT t.*, concat(t.firstname,' ',COALESCE(concat(t.middlename,' '), ''), t.lastname) as customer, v.mv_number, v.plate_number, v.price, m.model, b.name as `brand` FROM transaction_list t INNER JOIN `vehicle_list` v ON t.vehicle_id = v.id INNER JOIN model_list m ON v.model_id = m.id INNER JOIN brand_list b ON m.brand_id = b.id WHERE v.status = 1 AND v.delete_flag = 0 AND date_format(t.date_created, '%Y-%m') = ? ORDER BY t.date_created ASC");
                        $stmt->bind_param('s', $month);
                        $stmt->execute();
                        $qry = $stmt->get_result();
                        while($row = $qry->fetch_assoc()):
                            $total += (float)$row['price'];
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
                            </tr>
                        <?php endwhile; $stmt->close(); ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-center font-weight-bolder">Total Sales</th>
                            <th class="text-right font-weight-bolder"><?= format_pkr($total) ?></th>
                        </tr>
                    </tfoot>
                </table>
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
                <h5 class="text-center mb-0">Monthly Sales Report (PKR)</h5>
                <h6 class="text-center mb-0">For <?= date("F Y", strtotime($month.'-01')) ?></h6>
            </div>
        </div>
        <hr>
    </div>
</noscript>
<script>
    $(document).ready(function(){
        $('#transaction-tbl').dataTable({
            columnDefs: [{ orderable: false, targets: [4] }],
            order:[0,'asc']
        });
        $('#filter-form').submit(function(e){
            e.preventDefault();
            location.href = "./?page=reports&"+$(this).serialize();
        });
        $('#print').click(function(){
            var p = $('head').clone();
            var ph = $($('noscript#print-header').html()).clone();
            var el = $('#transaction-tbl').clone();
            var s = $('#script-list').clone();
            el.dataTable().fnDestroy();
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
    });
</script>
