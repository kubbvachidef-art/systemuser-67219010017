<?php
include 'db.php';

// 1. ตรวจสอบว่ามีการส่ง ID มาหรือไม่
if (!isset($_GET['id'])) {
    header("Location: account.php");
    exit;
}

$id = $_GET['id'];
$msg = "";

// 2. ดึงข้อมูลเดิมของผู้ใช้มาแสดงใน Form
$stmt_fetch = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt_fetch->bind_param("i", $id);
$stmt_fetch->execute();
$result = $stmt_fetch->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("ไม่พบข้อมูลผู้ใช้");
}

// 3. จัดการการบันทึกข้อมูลเมื่อกดปุ่ม "แก้ไขข้อมูล"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    // อัปเดตข้อมูล (ในที่นี้จะไม่เปลี่ยนรหัสผ่านเพื่อความง่าย หากต้องการเปลี่ยนต้องเพิ่ม Logic แยก)
    $stmt_update = $conn->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
    $stmt_update->bind_param("sssi", $name, $email, $role, $id);

    if ($stmt_update->execute()) {
        header("Location: account.php?status=updated");
        exit;
    } else {
        $msg = "<div class='alert alert-danger'>เกิดข้อผิดพลาด: อีเมลนี้อาจถูกใช้งานแล้ว</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลผู้ใช้</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">แก้ไขข้อมูลผู้ใช้ (ID: <?= $user['id'] ?>)</h4>
                </div>
                <div class="card-body">
                    <?= $msg ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">ชื่อ-นามสกุล</label>
                            <input type="text" name="name" class="form-control" 
                                value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">อีเมล</label>
                            <input type="email" name="email" class="form-control" 
                                value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">บทบาท (Role)</label>
                            <select name="role" class="form-select">
                                <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
                                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
                            <a href="account.php" class="btn btn-secondary">ยกเลิก</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>