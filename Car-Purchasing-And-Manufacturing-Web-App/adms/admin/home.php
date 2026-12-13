<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
  <div>
    <h1 class="m-0 font-weight-bold text-dark">Welcome, <?php echo htmlspecialchars($_settings->userdata('firstname')." ".$_settings->userdata('lastname'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="text-muted mb-0">AutoHub Dealership &amp; Manufacturing Operations Overview</p>
  </div>
  <div class="mt-2 mt-md-0">
    <a href="./?page=vehicles" class="btn btn-sm btn-primary"><i class="fas fa-car mr-1"></i> View Stock</a>
    <a href="./?page=reports" class="btn btn-sm btn-outline-dark ml-1"><i class="fas fa-chart-line mr-1"></i> Sales Report</a>
  </div>
</div>
<hr>
<div class="row">
  <div class="col-12 col-sm-6 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-primary elevation-1"><i class="fas fa-th-list"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Active Brands</span>
        <span class="info-box-number text-right h5">
          <?php
            $brand = $conn->query("SELECT id FROM brand_list WHERE delete_flag = 0 AND `status` = 1")->num_rows;
            echo format_num($brand);
          ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-dark elevation-1"><i class="fas fa-list"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Car Types</span>
        <span class="info-box-number text-right h5">
          <?php
            $car_types = $conn->query("SELECT id FROM car_type_list WHERE delete_flag = 0 AND `status` = 1")->num_rows;
            echo format_num($car_types);
          ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-navy elevation-1"><i class="fas fa-car"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Car Models</span>
        <span class="info-box-number text-right h5">
          <?php
            $models = $conn->query("SELECT id FROM model_list WHERE delete_flag = 0 AND `status` = 1")->num_rows;
            echo format_num($models);
          ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-info elevation-1"><i class="fas fa-warehouse"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Available Vehicles</span>
        <span class="info-box-number text-right h5">
          <?php
            $vehicles = $conn->query("SELECT id FROM vehicle_list WHERE delete_flag = 0 AND `status` = 0")->num_rows;
            echo format_num($vehicles);
          ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-success elevation-1"><i class="fas fa-handshake"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Sold Vehicles</span>
        <span class="info-box-number text-right h5">
          <?php
            $soldVehicles = $conn->query("SELECT id FROM vehicle_list WHERE delete_flag = 0 AND `status` = 1")->num_rows;
            echo format_num($soldVehicles);
          ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-warning elevation-1"><i class="fas fa-coins"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Sales Revenue</span>
        <span class="info-box-number text-right h5">
          <?php
            $sales = 0;
            $transactions = $conn->query("SELECT COALESCE(SUM(v.price), 0) AS total_sales FROM transaction_list t INNER JOIN vehicle_list v ON t.vehicle_id = v.id WHERE v.delete_flag = 0");
            if($transactions && $transactions->num_rows > 0){
              $sales = (float)$transactions->fetch_assoc()['total_sales'];
            }
            echo format_pkr($sales);
          ?>
        </span>
      </div>
    </div>
  </div>
</div>

<div class="row mt-2">
  <div class="col-lg-7">
    <div class="card card-outline card-navy shadow-sm">
      <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-car mr-2"></i>Recent Available Inventory</h3>
      </div>
      <div class="card-body p-0 table-responsive">
        <table class="table table-sm table-striped mb-0">
          <thead>
            <tr>
              <th>Model</th>
              <th>Plate #</th>
              <th class="text-right">Price (PKR)</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $recent = $conn->query("SELECT v.id, v.plate_number, v.price, b.name AS brand, m.model FROM vehicle_list v INNER JOIN model_list m ON v.model_id = m.id INNER JOIN brand_list b ON m.brand_id = b.id WHERE v.delete_flag = 0 AND v.status = 0 ORDER BY v.date_created DESC LIMIT 5");
            if($recent && $recent->num_rows > 0):
              while($r = $recent->fetch_assoc()):
            ?>
            <tr>
              <td><strong><?php echo htmlspecialchars($r['brand'].' '.$r['model'], ENT_QUOTES, 'UTF-8') ?></strong></td>
              <td><?php echo htmlspecialchars($r['plate_number'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-right font-weight-bold"><?php echo format_pkr($r['price']) ?></td>
              <td class="text-center"><a href="./?page=vehicles/sell_vehicle&id=<?php echo (int)$r['id'] ?>" class="btn btn-xs btn-primary">Sell</a></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="4" class="text-center text-muted py-3">No available vehicles.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card card-outline card-navy shadow-sm">
      <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-receipt mr-2"></i>Recent Transactions</h3>
      </div>
      <div class="card-body p-0 table-responsive">
        <table class="table table-sm table-striped mb-0">
          <thead>
            <tr>
              <th>Customer</th>
              <th class="text-right">Amount</th>
              <th class="text-center">View</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $txns = $conn->query("SELECT t.id, CONCAT(t.firstname, ' ', t.lastname) AS customer, v.price FROM transaction_list t INNER JOIN vehicle_list v ON t.vehicle_id = v.id WHERE v.delete_flag = 0 ORDER BY t.date_created DESC LIMIT 5");
            if($txns && $txns->num_rows > 0):
              while($tx = $txns->fetch_assoc()):
            ?>
            <tr>
              <td><?php echo htmlspecialchars($tx['customer'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-right font-weight-bold"><?php echo format_pkr($tx['price']) ?></td>
              <td class="text-center"><a href="./?page=vehicles/view_transaction&id=<?php echo (int)$tx['id'] ?>" class="btn btn-xs btn-light border"><i class="fas fa-eye"></i></a></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="3" class="text-center text-muted py-3">No transactions yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
