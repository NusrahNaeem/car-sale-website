<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/_auth.php';

$maker_id = intval($_GET['id'] ?? 0);


// Get current maker data
$stmt = $conn->prepare("SELECT maker_id, name FROM makers WHERE maker_id = ?");
$stmt->bind_param("i", $maker_id);
$stmt->execute();
$result = $stmt->get_result();
$maker = $result->fetch_assoc();

if (!$maker) {
    $_SESSION['message'] = ['type' => 'error', 'text' => 'Maker not found!'];
    header("Location: makers.php");
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_maker'])) {
    $name = trim($_POST['name']);
    
    if (!empty($name)) {
        // Check if name already exists (excluding current maker)
        $check_stmt = $conn->prepare("SELECT maker_id FROM makers WHERE name = ? AND maker_id != ?");
        $check_stmt->bind_param("si", $name, $maker_id);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            $error = "Maker name already exists!";
        } else {
            $update_stmt = $conn->prepare("UPDATE makers SET name = ? WHERE maker_id = ?");
            $update_stmt->bind_param("si", $name, $maker_id);
            
            if ($update_stmt->execute()) {
                $_SESSION['message'] = ['type' => 'success', 'text' => 'Maker updated successfully!'];
                header("Location: makers.php");
                exit;
            } else {
                $error = "Error updating maker!";
            }
        }
    } else {
        $error = "Maker name cannot be empty!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Maker - Car Sale Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">Car Sale Admin</a>
                <a href="makers.php" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to Makers
                </a>
            </div>
        </nav>

        <div class="row">
            <div class="col-12 col-md-6 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Edit Maker</h5>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <div class="mb-3">
                                <label for="name" class="form-label">Maker Name</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?php echo htmlspecialchars($maker['name']); ?>" required maxlength="100">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="update_maker" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Maker
                                </button>
                                <a href="makers.php" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>