<?php
require_once __DIR__ . '/includes/db.php';

// ---------------------------
// 1. Build SQL with filters
// ---------------------------
$sql = "SELECT c.*, m.name AS maker_name, mo.name AS model_name, t.name AS type_name
        FROM cars c
        LEFT JOIN makers m ON c.maker_id = m.maker_id
        LEFT JOIN models mo ON c.model_id = mo.model_id
        LEFT JOIN types t ON c.type_id = t.type_id
        WHERE 1 ";

$params = [];

if(!empty($_GET['maker'])) {
    $sql .= " AND c.maker_id = ? ";
    $params[] = $_GET['maker'];
}

if(!empty($_GET['model'])) {
    $sql .= " AND c.model_id = ? ";
    $params[] = $_GET['model'];
}

if(!empty($_GET['type'])) {
    $sql .= " AND c.type_id = ? ";
    $params[] = $_GET['type'];
}

if(!empty($_GET['min_year'])) {
    $sql .= " AND c.year >= ? ";
    $params[] = $_GET['min_year'];
}

if(!empty($_GET['max_year'])) {
    $sql .= " AND c.year <= ? ";
    $params[] = $_GET['max_year'];
}

if(!empty($_GET['min_price'])) {
    $sql .= " AND c.price >= ? ";
    $params[] = $_GET['min_price'];
}

if(!empty($_GET['max_price'])) {
    $sql .= " AND c.price <= ? ";
    $params[] = $_GET['max_price'];
}

if(!empty($_GET['min_engine'])) {
    $sql .= " AND c.engine_cc >= ? ";
    $params[] = $_GET['min_engine'];
}

if(!empty($_GET['max_engine'])) {
    $sql .= " AND c.engine_cc <= ? ";
    $params[] = $_GET['max_engine'];
}

if(!empty($_GET['transmission'])) {
    $sql .= " AND c.transmission_id = (SELECT transmission_id FROM transmissions WHERE name=?) ";
    $params[] = $_GET['transmission'];
}

if(!empty($_GET['fuel_type'])) {
    $sql .= " AND c.fuel_type_id = (SELECT fuel_type_id FROM fuel_types WHERE name=?) ";
    $params[] = $_GET['fuel_type'];
}

if(!empty($_GET['color'])) {
    $sql .= " AND c.color_id = (SELECT color_id FROM colors WHERE name=?) ";
    $params[] = $_GET['color'];
}

if(!empty($_GET['country'])) {
    $sql .= " AND c.country_id = ? ";
    $params[] = $_GET['country'];
}

if(!empty($_GET['steering'])) {
    $sql .= " AND c.steering = ? ";
    $params[] = $_GET['steering'];
}

// Optional: order by maker alphabetically
$sql .= " ORDER BY m.name ASC, mo.name ASC ";

// ---------------------------
// 2. Prepare and execute
// ---------------------------
$stmt = $conn->prepare($sql);
if(count($params) > 0){
    // determine types: int for ids and numeric fields, s for text
    $types = '';
    foreach($params as $p){
        $types .= is_numeric($p) ? 'i' : 's';
    }
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// ---------------------------
// 3. Redirect if only 1 car
// ---------------------------
if($result->num_rows === 1){
    $car = $result->fetch_assoc();
    header("Location: car_detail.php?car_id=" . $car['car_id']);
    exit;
}

// ---------------------------
// 4. Display multiple cars
// ---------------------------
if($result->num_rows > 0){
    while($car = $result->fetch_assoc()){
        echo '<a href="car_detail.php?car_id=' . $car['car_id'] . '">'
             . htmlspecialchars($car['maker_name'] . ' ' . $car['model_name']) . ' | '
             . $car['year'] . ' | $' . number_format($car['price'], 2)
             . '</a><br>';
    }
} else {
    echo "<p>No cars found matching your criteria.</p>";
}
?>
