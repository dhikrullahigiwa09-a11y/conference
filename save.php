On Wed, 19 Nov 2025 at 12:20, Alaba Oluwadunsin <alabaojapinwa999@gmail.com> wrote:
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 <div class="slip-container">
    <div class="slip-header">
        <h2>Submission Slip</h2>
    </div>

    <?php
        foreach ($_POST as $field => $value) {
          if (is_array($value)) {
        $value = implode(", ", $value);
    }
            echo "
            <div class='info-item'>
                <div class='info-label'>" . ucfirst($field) . "</div>
                <div class='info-value'>" . htmlspecialchars($value) . "</div>
            </div>
            ";
        }
    ?>

    <button id="printBtn" onclick="window.print()">Print Slip</button>
</div>


     <?php
include('connect.php');
error_reporting(E_ALL);
  if ($_POST){
$fullname=$_REQUEST["fullname"];
$hobby=implode(", ", $_REQUEST["hobby"]);
$email=$_REQUEST["email"];
$company=$_REQUEST["company"];
$job=$_REQUEST["job"];
$city=$_REQUEST["city"];
$attendance=$_REQUEST["attendance"];
$info=$_REQUEST["info"];
$today=date("Y-n-d");

$check=mysqli_query($conn, "SELECT * FROM techies WHERE email='$email'");
$checkrows=mysqli_num_rows($check);
if ($checkrows>0){
  echo "<script>alert('oops! Record already exists in the database');
  window.location.href='form.php'</script>";
}
else{


$sql="INSERT INTO techies (fullname, email, company, job, City, attendance ,info ,hobby ) VALUES ('$fullname','$email','$company','$job','$city','$attendance','$info','$hobby')";
mysqli_query($conn,$sql) or die (mysqli_error($conn));
$num=mysqli_insert_id($conn);
if(mysqli_affected_rows($conn)!=1){
  $message ="error inserting record into database";
}


  }
}
  ?>

</body>
</html>