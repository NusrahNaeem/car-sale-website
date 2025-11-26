<?php
require_once __DIR__ . '/../includes/db.php'; // adjust path

// --- Shop by Make ---
$makers = [
    "Ford", "Chevrolet", "Dodge", "Jeep", "Ram", "Tesla", "Audi", "BMW",
    "Mercedes-Benz", "Porsche", "Volkswagen", "Ferrari", "Lamborghini",
    "Lancia", "Pagani", "Bentley", "Rolls-Royce", "Jaguar", "Land Rover",
    "Peugeot", "Bugatti", "Toyota", "Lexus", "Honda", "Nissan", "Mitsubishi",
    "Mazda", "Suzuki", "Hyundai", "Kia", "Volvo", "Polestar", "Koenigsegg",
    "Rimac", "McLaren", "Mine Mobility", "Fomm (Thailand)", "Volt City EV",
    "Energy Absolute (EA)", "Thai Rung Union Car (TR)"
];

$makerCounts = [];
foreach ($makers as $maker) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM cars WHERE maker = ?");
    $stmt->execute([$maker]);
    $count = $stmt->fetchColumn() ?: 0;
    $makerCounts[$maker] = $count;
}

// --- Shop by Type ---
$types = [
    "Bus", "Commuter", "Coupe", "Crew Cab", "Double Cab", "Dumper", "E60",
    "Hatchback", "Jeep", "Mini Bus", "Mini Truck", "Mini Van", "MPV", "Pick",
    "Pick Up", "Pickup Truck", "Sedan", "Single Cab", "Smart Cab", "Sports",
    "SUV", "Tractor", "Truck", "Van", "Wagon"
];

$typeCounts = [];
foreach ($types as $type) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM cars WHERE type = ?");
    $stmt->execute([$type]);
    $count = $stmt->fetchColumn() ?: 0;
    $typeCounts[$type] = $count;
}
?>

<!-- Sidebar HTML -->
<div class="sidebar p-4 bg-light">
    <h5 class="fw-medium mb-3">Shop by Make</h5>
    <ul class="list-unstyled">
        <?php foreach ($makerCounts as $maker => $count): ?>
            <li>
                <a href="search.php?maker=<?= urlencode($maker) ?>">
                    <?= htmlspecialchars($maker) ?> (<?= $count ?>)
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <h5 class="fw-medium mt-4 mb-3">Shop by Type</h5>
    <ul class="list-unstyled">
        <?php foreach ($typeCounts as $type => $count): ?>
            <li>
                <a href="search.php?type=<?= urlencode($type) ?>">
                    <?= htmlspecialchars($type) ?> (<?= $count ?>)
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
