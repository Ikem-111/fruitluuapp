<?php
session_start();
require_once "../classes/Admin.php";

if  (isset($_POST['btn'])) {
    // Form was submitted by clicking the button named "btn"

 
    $admin = new Admin;

    $product_id = $_POST['product_id'];
    $product_name = $_POST['productname'];
    $cost = $_POST['cost'];
    $description = $_POST['text'];
    $status = $_POST['status'];

    $current_product = $admin->get_product_by_id($product_id);

    if (!$current_product) {
        $_SESSION['adminerror'] = "Product not found.";
        header("location:../products.php");
        exit;
    }

    // Handle image upload
    $new_picture = $current_product['product_pix']; // default to current picture

    if (isset($_FILES['picture']) && $_FILES['picture']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['picture']['name'];
        $filetmp = $_FILES['picture']['tmp_name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . "." . $ext;
            $destination = "../uploads/" . $new_filename;

            if (move_uploaded_file($filetmp, $destination)) {
                // Optionally delete old image
                $old_image_path = "../uploads/" . $current_product['product_pix'];
                if (file_exists($old_image_path)) {
                    unlink($old_image_path);
                }

                $new_picture = $new_filename;
            } else {
                $_SESSION['adminerror'] = "Failed to upload new image.";
                header("location:../product_edit.php?id=$product_id");
                exit;
            }
        } else {
            $_SESSION['adminerror'] = "Invalid image format. Only JPG, PNG, GIF allowed.";
            header("location:../product_edit.php?id=$product_id");
            exit;
        }
    }

    // Update product in DB
    $updated = $admin->update_product($product_id, $product_name, $cost, $description, $new_picture, $status);

    if ($updated) {
        $_SESSION['adminsuccess'] = "Product updated successfully.";
        header("location:../admin.php");
        exit;
    } else {
        $_SESSION['adminerror'] = "Failed to update product.";
    }

    header("location:../product_edit.php?id=$product_id");
    exit;
} else {
    $_SESSION['adminerror'] = "Invalid Request.";
    header("location:../admin.php");
    exit;
}
?>
