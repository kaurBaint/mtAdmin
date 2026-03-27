<?php date_default_timezone_set('Asia/Kolkata');
    $dbhost = 'LOCALHOST';
    $dbuser = 'root';
    $dbpass = '';
    $dbname = 'u336761313_shreematka';
    
  
    $sql_details = array(
    'user' => 'root',
    'pass' => '',
    'db'   => 'u336761313_shreematka',
    'host' => 'LOCALHOST'
    );

    
    $con = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
    $web_url = "https://rashigame.fun/admindashboard/";
    $app_name = "Rashi Game";
    $pay_key = "";
?>