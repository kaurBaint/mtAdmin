<?php include('../config.php');

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $folder = $_SERVER['DOCUMENT_ROOT'].'/image/';
    $min_deposite = mysqli_real_escape_string($con,$_POST['min_deposite']);
    $max_deposite = mysqli_real_escape_string($con,$_POST['max_deposite']);
    $min_withdrawal = mysqli_real_escape_string($con,$_POST['min_withdrawal']);
    $max_withdrawal = mysqli_real_escape_string($con,$_POST['max_withdrawal']);
    $min_transfer = mysqli_real_escape_string($con,$_POST['min_transfer']);
    $max_transfer = mysqli_real_escape_string($con,$_POST['max_transfer']);
    $min_bid_amt = mysqli_real_escape_string($con,$_POST['min_bid_amt']);
    $max_bid_amt = mysqli_real_escape_string($con,$_POST['max_bid_amt']);
    $Dragon_bonus = mysqli_real_escape_string($con,$_POST['Dragon_bonus']);
    $withdraw_open_time = mysqli_real_escape_string($con,$_POST['withdraw_open_time']);
    $withdraw_close_time = mysqli_real_escape_string($con,$_POST['withdraw_close_time']);
    $barcode_payment_mode = mysqli_real_escape_string($con,$_POST['barcode_payment_mode']);
    $payment_barcode_image = mysqli_real_escape_string($con,$_POST['payment_barcode_image']);
    $payment_upi_id = mysqli_real_escape_string($con,$_POST['payment_upi_id']);
    
    
    
// Fetch the existing image from the database
    $result = mysqli_query($con, "SELECT payment_barcode_image FROM admin_settings");
    $row = mysqli_fetch_assoc($result);
    $existing_image = $row['payment_barcode_image'];

    // Handle image upload only if a new image is uploaded
    if (!empty($_FILES['payment_barcode_img']['name'])) {
        // Remove the old image if it exists
        if ($existing_image) {
            $old_image_path = $_SERVER['DOCUMENT_ROOT'] . $existing_image;
            if (file_exists($old_image_path)) {
                unlink($old_image_path); // Delete old image from server
            }
        }

        // Upload the new image
        $payment_barcode_image = $_FILES['payment_barcode_img']['name'];
        $target_file = $folder . basename($payment_barcode_image);
        move_uploaded_file($_FILES['payment_barcode_img']['tmp_name'], $target_file);

        // New image URL to store in the database
        $payment_barcode_image_url = '/image/' . basename($payment_barcode_image);
    } else {
        // Keep the old image if no new image is uploaded
        $payment_barcode_image_url = $existing_image;
    }
    
    
    
    $update = mysqli_query($con,"UPDATE `admin_settings` SET `min_deposite`='$min_deposite',`max_deposite`='$max_deposite',`min_withdrawal`='$min_withdrawal',`max_withdrawal`='$max_withdrawal',`min_transfer`='$min_transfer',`max_transfer`='$max_transfer',`min_bid_amt`='$min_bid_amt',`max_bid_amt`='$max_bid_amt',`Dragon_bonus`='$Dragon_bonus',`withdraw_open_time`='$withdraw_open_time',`withdraw_close_time`='$withdraw_close_time',`barcode_payment_mode`='$barcode_payment_mode',`payment_barcode_image`='$payment_barcode_image_url',`payment_upi_id`='$payment_upi_id'");
    if($update){
        ?>
        <script>alert('Details Updated Successfully!!');
        window.location = '../main-settings.php';</script>
        <?php
    }else{
        ?>
        <script>alert('Some Error Occured! Try Again Later!!');
        window.location = '../main-settings.php';</script>
        <?php
    }
}
?>