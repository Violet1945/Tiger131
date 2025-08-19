<?php
include 'controls/id.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="d-flex">
        <main class="p-4 flex-grow-1">
            <h2>แก้ไขข้อมูลนักเรียน</h2>
            <form action="controls/editS.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $user['id']; ?>">
                <div class="mb-3">
                    <label for="">รหัสประจำตัวนักเรียน</label>
                    <input type="text" name="student_id" class="form-control" value="<?= htmlspecialchars($user['student_id']); ?>">
                </div>
                <div class="mb-3">
                    <label for="">ชื่อนามสกุล</label>
                    <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']); ?>">
                </div>
                <div class="mb-3">
                    <label for="">อีเมล</label>
                    <input type="text" name="email" class="form-control" value="<?= htmlspecialchars($user['email']); ?>">
                </div>
                <div class="mb-3">
                    <label for="">ห้องเรียน</label>
                    <input type="text" name="class" class="form-control" value="<?= htmlspecialchars($user['class']); ?>">
                </div>
                <div class="mb-3">
                    <img src="./uplode/imgs/<?=htmlspecialchars($user['profile_image']); ?> " alt="" style="width: 100px;">
                </div>
                <div class="mb-3">
                    <label for="">รูปภาพนักเรียน</label>
                    <input type="file" name="profile_image" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
                <button type="reset" class="btn btn-danger">รีเซ็ต</button>
                <a href="index.php" class="btn btn-secondary">ย้อนกลับ</a>
            </form>
        </main>
    </div>
</body>

</html>