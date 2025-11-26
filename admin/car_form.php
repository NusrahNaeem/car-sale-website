<?php
require_once 'includes/admin_header.php';
require_once 'includes/admin_functions.php';

$id = $_GET['id'] ?? null;
$car = null;
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM cars WHERE car_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $car = $stmt->get_result()->fetch_assoc();
}

// fetch makers, models, types, transmissions, fuel_types, colors, countries
$makers = $conn->query("SELECT maker_id, name FROM makers ORDER BY name");
$models = $conn->query("SELECT model_id, name, maker_id FROM models ORDER BY name");
$types = $conn->query("SELECT type_id, name FROM types ORDER BY name");
$trans = $conn->query("SELECT transmission_id, name FROM transmissions ORDER BY name");
$fuels = $conn->query("SELECT fuel_type_id, name FROM fuel_types ORDER BY name");
$colors = $conn->query("SELECT color_id, name FROM colors ORDER BY name");
$countries = $conn->query("SELECT country_id, name FROM countries ORDER BY name");

// generate CSRF
$token = admin_csrf_token();
?>
<h1><?php echo $id ? 'Edit' : 'Add'; ?> Car</h1>

<form action="car_save.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?php echo e($token); ?>">
    <?php if($id): ?><input type="hidden" name="id" value="<?php echo e($id); ?>"><?php endif; ?>

    <div class="mb-3">
        <label class="form-label">Maker</label>
        <select name="maker_id" class="form-select" required>
            <option value="">Select</option>
            <?php while($m = $makers->fetch_assoc()): ?>
              <option value="<?php echo $m['maker_id'];?>" <?php if($car && $car['maker_id']==$m['maker_id']) echo 'selected';?>><?php echo e($m['name']);?></option>
            <?php endwhile;?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Model</label>
        <select name="model_id" class="form-select">
            <option value="">Select</option>
            <?php while($mo = $models->fetch_assoc()): ?>
              <option value="<?php echo $mo['model_id'];?>" <?php if($car && $car['model_id']==$mo['model_id']) echo 'selected';?>><?php echo e($mo['name']);?></option>
            <?php endwhile;?>
        </select>
    </div>

    <!-- more fields: type, year, price, engine_cc, transmission, fuel_type, color, country, steering, seats, mileage, quantity, description -->
    <div class="mb-3">
      <label class="form-label">Price</label>
      <input class="form-control" type="number" step="0.01" name="price" value="<?php echo e($car['price'] ?? '');?>">
    </div>

    <!-- file upload (multiple) -->
    <div class="mb-3">
      <label class="form-label">Images (multiple)</label>
      <input type="file" name="images[]" multiple accept="image/*" class="form-control">
    </div>

    <button class="btn btn-primary">Save</button>
    <a href="cars.php" class="btn btn-secondary">Cancel</a>
</form>

<?php require_once 'includes/admin_footer.php'; ?>
