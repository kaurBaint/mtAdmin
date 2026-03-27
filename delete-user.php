<?php
include('config.php');

$phone= $_GET['phone']; 

   $delete =  mysqli_query($con,"UPDATE `user_info` SET  `status`='0' WHERE phone='".$phone."'");


?>
<script>
alert("Successfully delete account")
window.location ="user-delete-page.php";
</script>