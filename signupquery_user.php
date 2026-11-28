<?php
require "../../db.php";
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$userId = $_SESSION['user_id'] ?? 0;

// DELETE (SOFT DELETE)
if(isset($_GET["p"]) && $_GET["p"] =='del' && isset($_GET["id"])){

    $id = $_GET["id"];
    $query = "UPDATE users SET last_updated_by='$userId', status='InActive' WHERE user_id='$id'";
    $conn->query($query);
    header("location: index.php");
    exit;
}

// SAVE / UPDATE
$first_name = $_POST["first_name"];
$last_name = $_POST["last_name"];
$contact_no = $_POST["contact_no"];
$email = $_POST["email"];
$Password = $_POST["password"];



if(isset($_POST["user_id"]) && $_POST["user_id"]!=""){
    
    $user_id = $_POST["user_id"];
    $query = "UPDATE users 
              SET first_name='$first_name', last_name='$last_name', contact_no='$contact_no', email='$email', password='$Password'
              WHERE user_id='$user_id'";
} 
else {
    $query = "INSERT INTO users (first_name, last_name, contact_no, email, password)
              VALUES ('$first_name', '$last_name', '$contact_no', '$email', '$Password')";
}

$status = $conn->query($query);

if($status){
    header("location: loginasuser.php");
} 
else { 
    echo "Unable to save, please try again<br>";
    echo $conn->error; // show SQL error
}
?>
 <?php
if(isset($_SESSION['signup_success'])) {
?>
<script>
alert("<?php echo $_SESSION['signup_success']; ?>");
</script>
<?php
unset($_SESSION['signup_success']); 
}
?>
