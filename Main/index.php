<?php

$error  = null;
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['consumer_name']  ?? '');
    $prev = $_POST['previous_reading']    ?? '';
    $curr = $_POST['current_reading']     ?? '';
    $type = $_POST['customer_type']       ?? '';

    if ($name === '' || $prev === '' || $curr === '' || $type === '') {
        $error = 'All fields are required.';
    } else {
        $prev = floatval($prev);
        $curr = floatval($curr);

        if ($curr < $prev) {
            $error = 'Invalid Reading: Current reading cannot be lower than previous.';
        } else {
            $usage        = $curr - $prev;
            $rate         = ($usage <= 200) ? 10.00 : 15.00;
            $usage_charge = $usage * $rate;
            $surcharge    = ($type === 'Commercial') ? 500.00 : 0.00;
            $total        = $usage_charge + $surcharge;

            $result = compact('name','type','prev','curr','usage','rate','usage_charge','surcharge','total');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Electric Bill Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
<div class="container py-5" style="max-width:560px;">

  
    <div class="text-center mb-4">
        <h1 class="app-title">Electric Bill <span>Calculator</span></h1>
    </div>

 
    <div class="app-card">

        <?php if (!$result): ?>
  

        <?php if ($error): ?>
        <div class="alert-danger-custom d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <div id="liveWarning" class="alert-danger-custom d-flex align-items-center gap-2 mb-4" style="display:none !important;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>Current reading cannot be lower than previous reading.</span>
        </div>

        <form method="POST" action="" id="billForm" novalidate>

            <p class="section-label">Client Information</p>

            <div class="mb-3">
                <label class="form-label" for="consumer_name">Consumer Name</label>
                <input type="text" class="form-field" id="consumer_name" name="consumer_name"
                    placeholder="e.g. Juan dela Cruz"
                    value="<?= htmlspecialchars($_POST['consumer_name'] ?? '') ?>">
                <div class="field-error" id="err_name"></div>
            </div>

            <div class="mb-4">
                <label class="form-label" for="customer_type">Customer Type</label>
                <select class="form-field" id="customer_type" name="customer_type">
                    <option value="">Select type…</option>
                    <option value="Residential" <?= (($_POST['customer_type'] ?? '') === 'Residential') ? 'selected' : '' ?>>Residential</option>
                    <option value="Commercial"  <?= (($_POST['customer_type'] ?? '') === 'Commercial')  ? 'selected' : '' ?>>Commercial</option>
                </select>
                <div class="field-error" id="err_type"></div>
            </div>

            <p class="section-label">Meter Readings</p>

            <div class="row g-3 mb-4">
                <div class="col-6">
                    <label class="form-label" for="previous_reading">Previous Reading</label>
                    <input type="number" class="form-field" id="previous_reading" name="previous_reading"
                        placeholder="kWh" min="0" step="0.01"
                        value="<?= htmlspecialchars($_POST['previous_reading'] ?? '') ?>">
                    <div class="hint">Last month's reading</div>
                    <div class="field-error" id="err_prev"></div>
                </div>
                <div class="col-6">
                    <label class="form-label" for="current_reading">Current Reading</label>
                    <input type="number" class="form-field" id="current_reading" name="current_reading"
                        placeholder="kWh" min="0" step="0.01"
                        value="<?= htmlspecialchars($_POST['current_reading'] ?? '') ?>">
                    <div class="hint">This month's reading</div>
                    <div class="field-error" id="err_curr"></div>
                </div>
            </div>

            <button type="submit" id="submitBtn" class="btn-calculate">
                <i class="bi bi-calculator me-2"></i> Calculate Bill
            </button>

        </form>

        <?php else: ?>
     
        <div class="result-wrapper">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="result-icon">🧾</div>
                <div>
                    <div class="result-name"><?= htmlspecialchars($result['name']) ?></div>
                    <div class="result-sub">Billing Summary</div>
                </div>
            </div>

            <table class="bill-table w-100 mb-0">
                <tbody>
                    <tr>
                        <td>Customer Type</td>
                        <td>
                            <?php if ($result['type'] === 'Commercial'): ?>
                                <span class="type-badge commercial"><i class="bi bi-building"></i> Commercial</span>
                            <?php else: ?>
                                <span class="type-badge residential"><i class="bi bi-house"></i> Residential</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Previous Reading</td>
                        <td><?= number_format($result['prev'], 2) ?> kWh</td>
                    </tr>
                    <tr>
                        <td>Current Reading</td>
                        <td><?= number_format($result['curr'], 2) ?> kWh</td>
                    </tr>
                    <tr>
                        <td>Usage</td>
                        <td><?= number_format($result['usage'], 2) ?> kWh</td>
                    </tr>
                    <tr>
                        <td>Rate per kWh</td>
                        <td>₱<?= number_format($result['rate'], 2) ?></td>
                    </tr>
                    <tr>
                        <td>Usage Charge</td>
                        <td>₱<?= number_format($result['usage_charge'], 2) ?></td>
                    </tr>
                    <?php if ($result['surcharge'] > 0): ?>
                    <tr>
                        <td>Service Charge <span class="surcharge-tag">Commercial</span></td>
                        <td>₱<?= number_format($result['surcharge'], 2) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr class="total-row">
                        <td>Total Bill</td>
                        <td>₱<?= number_format($result['total'], 2) ?></td>
                    </tr>
                </tbody>
            </table>

            <hr class="my-4" style="border-color:rgba(255,255,255,.1)">

            <a href="index.php" class="btn-back">
                <i class="bi bi-arrow-left me-1"></i> Calculate Another Bill
            </a>

        </div>
        <?php endif; ?>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../script.js"></script>
</body>
</html>