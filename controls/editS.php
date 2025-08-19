<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $student_id = $_POST['student_id'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $class = $_POST['class'];
    $profile_image = null;

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $target_dir = "../uplode/imgs/";
        $image_name = basename($_FILES["profile_image"]["name"]);
        $target_file = $target_dir . $image_name;

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
                $profile_image = $image_name;
            } else {
                $_SESSION['error'] = "Sorry, there was an error uploading your file.";
                header("Location: ../edit.php?id=" . $id);
                exit;
            }
        } else {
            $_SESSION['error'] = "Invalid file type. Only JPG, JPEG, PNG & GIF files are allowed.";
            header("Location: ../edit.php?id=" . $id);
            exit;
        }
    }

    $stmt = $pdo->prepare("UPDATE students SET student_id = ?, full_name = ?, email = ?, class = ?" . ($profile_image ? ", profile_image = ?" : "") . " WHERE id = ?");
    $params = [$student_id, $full_name, $email, $class];
    if ($profile_image) {
        $params[] = $profile_image;
    }
    $params[] = $id;
    $result = $stmt->execute($params);

    if ($result) {
        $_SESSION['success'] = "Product updated successfully!";
        header("Location: ../index.php");
    } else {
        $_SESSION['error'] = "Failed to update Product.";
        header("Location: ../edit.php?id=" . $id);
    }

    exit;
}