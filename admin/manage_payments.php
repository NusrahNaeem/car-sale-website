<?php
require_once __DIR__ . '/includes/db.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $beneficiary_name = $_POST['beneficiary_name'];
    $bank_name = $_POST['bank_name'];
    $account_number = $_POST['account_number'];
    $iban = $_POST['iban'];
    $swift_code = $_POST['swift_code'];
    $additional_info = $_POST['additional_info'];

    $conn->query("INSERT INTO payment_details (beneficiary_name, bank_name, account_number, iban, swift_code, additional_info)
                  VALUES ('$beneficiary_name', '$bank_name', '$account_number', '$iban', '$swift_code', '$additional_info')");
    echo "<script>alert('Payment detail added successfully!');</script>";
}
?>

<div class="container mt-4">
  <h2 class="text-primary mb-3">Manage Payment Details</h2>

  <form method="POST" class="card p-4 mb-4">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Beneficiary Name *</label>
        <input type="text" name="beneficiary_name" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label>Bank Name *</label>
        <input type="text" name="bank_name" class="form-control" required>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Account Number *</label>
        <input type="text" name="account_number" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label>IBAN</label>
        <input type="text" name="iban" class="form-control">
      </div>
    </div>

    <div class="mb-3">
      <label>SWIFT Code</label>
      <input type="text" name="swift_code" class="form-control">
    </div>

    <div class="mb-3">
      <label>Additional Info</label>
      <textarea name="additional_info" class="form-control" rows="3" placeholder="e.g. Pay within 3 days, send receipt to admin email"></textarea>
    </div>

    <button type="submit" class="btn btn-success">Save Payment Info</button>
  </form>

  <h4>Existing Records</h4>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Beneficiary</th><th>Bank</th><th>Account</th><th>IBAN</th><th>SWIFT</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $res = $conn->query("SELECT * FROM payment_details");
      while($row = $res->fetch_assoc()):
      ?>
      <tr>
        <td><?= htmlspecialchars($row['beneficiary_name']) ?></td>
        <td><?= htmlspecialchars($row['bank_name']) ?></td>
        <td><?= htmlspecialchars($row['account_number']) ?></td>
        <td><?= htmlspecialchars($row['iban']) ?></td>
        <td><?= htmlspecialchars($row['swift_code']) ?></td>
        <td><a href="delete_payment.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
