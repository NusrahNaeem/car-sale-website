<?php
require_once 'includes/admin_header.php';
require_once 'includes/admin_functions.php';

// simple search
$search_q = $_GET['q'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 20;
$start = ($page-1)*$per;

$sql = "SELECT c.car_id, m.name AS maker, mo.name AS model, c.year, c.price, c.status
        FROM cars c
        LEFT JOIN makers m ON c.maker_id=m.maker_id
        LEFT JOIN models mo ON c.model_id=mo.model_id
        WHERE 1";
$params = [];
if ($search_q !== '') {
    $sql .= " AND (m.name LIKE ? OR mo.name LIKE ? OR c.description LIKE ?)";
    $like = "%$search_q%";
    $params = [$like, $like, $like];
}
$sql .= " ORDER BY c.car_id DESC LIMIT ?, ?";
$stmt = $conn->prepare($sql);
if ($search_q === '') {
    $stmt->bind_param("ii", $start, $per);
} else {
    // three strings then two ints
    $stmt->bind_param("ssiii", $params[0], $params[1], $params[2], $start, $per);
}
$stmt->execute();
$res = $stmt->get_result();
?>
<h1>Cars</h1>
<form method="get" class="mb-3">
  <input type="text" name="q" value="<?php echo e($search_q);?>" placeholder="Search maker/model" class="form-control w-50 d-inline-block">
  <button class="btn btn-primary">Search</button>
  <a href="car_form.php" class="btn btn-success float-end">Add Car</a>
</form>
<table class="table table-striped table-bordered">
<thead><tr><th>ID</th><th>Maker</th><th>Model</th><th>Year</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php while($c = $res->fetch_assoc()): ?>
<tr>
  <td><?php echo e($c['car_id']);?></td>
  <td><?php echo e($c['maker']);?></td>
  <td><?php echo e($c['model']);?></td>
  <td><?php echo e($c['year']);?></td>
  <td><?php echo e($c['price']);?></td>
  <td><?php echo e($c['status']);?></td>
  <td>
    <a class="btn btn-sm btn-primary" href="car_form.php?id=<?php echo $c['car_id'];?>">Edit</a>
    <a class="btn btn-sm btn-danger" href="car_delete.php?id=<?php echo $c['car_id'];?>" onclick="return confirm('Delete?')">Delete</a>
  </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php require_once 'includes/admin_footer.php'; ?>
