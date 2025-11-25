<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="first">
        <div id="second">
            <div id="form">
                                                <!-- form upload -->
            <form method="post" id="realform" enctype="multipart/form-data">
                <?php
include('connect.php');
// uin generation
$rand=rand(100000,999999);
$today2=date("dm");
$genID=$today2.$rand;

error_reporting(E_ALL);
  if (isset($_REQUEST["submit"])){
$fullname=trim(addslashes($_REQUEST["fullname"]));
$hobby=implode(", ", $_REQUEST["hobby"]);
$email=$_REQUEST["email"];
$company=$_REQUEST["company"];
$job=$_REQUEST["job"];
$city=$_REQUEST["city"];
$attendance=$_REQUEST["attendance"];
$info=$_REQUEST["info"];
$today=date("Y-n-d");
$password=$_REQUEST["password"];
$uin=$_REQUEST["uin"];

$passport=$uin.$_FILES["passport"]['name'];
$target="passport/";
$target=$target.$uin.$_FILES["passport"]['name'];

$check=mysqli_query($conn, "SELECT * FROM techies WHERE email='$email' OR uin='$uin'");
$checkrows=mysqli_num_rows($check);
if ($checkrows>0){
  echo "<script>alert('oops! Record already exists in the database');
  window.location.href='form.php'</script>";
}
else{
 
// this moves the picture to the uploaded folder
if(move_uploaded_file($_FILES["passport"]['tmp_name'], $target)>0){


$sql="INSERT INTO techies (fullname, email, company, job, City, attendance ,info ,hobby, password, uin, passport) VALUES ('$fullname','$email','$company','$job','$city','$attendance','$info','$hobby', PASSWORD('$password'),'$uin','$passport')";


$sql2="INSERT INTO newsletter (fullname, email) VALUES ('$fullname','$email')";

$result1=mysqli_query($conn,$sql);
$result2=mysqli_query($conn,$sql2);
if($result1 && $result2){


mysqli_query($conn,$sql) or die (mysqli_error($conn));
$num=mysqli_insert_id($conn);
if(mysqli_affected_rows($conn)!=1){
  $message ="error inserting record into database";
}

echo "<script>alert('Your form has been successfully submitted')</script>";
  }
}
  }
}
  ?>
                <p id="techies">2025 techies conference</p>
                <input type="hidden" value="<?php echo $genID;?>" name="uin" id="text" placeholder="Enter your uin" required readonly><br><br>
                <input type="text" name="fullname" id="text" placeholder="Enter your fullname" required><br><br>
                <input type="email" name="email" id="text" placeholder="Enter your email" required><br><br>
                <input type="password" name="password" id="text" placeholder="Enter your password" required><br><br>
                <input type="text" name="company" id="text" placeholder="Enter your company Name" required><br><br>
                <input type="text" name="job" id="text" placeholder="Enter your Job title" required><br><br>
                <input type="text" name="city" id="text" placeholder="Your current city?" required><br><br>

                <input type="file" name="passport" accept=".jpeg,.jpg,.png,.JPEG,.JPG,.PNG" id="text" placeholder="Your current city?" required><br><br>


                <label for="" id="how" name="attendance">Have you attended before?</label>

                <select name="attendance" id="">
                     <option value="yes">yes</option>
                    <option value="no">no</option><br><br>
                </select><br><br>
<label for="" id="how" name="info">How did you hear about this conference</label>
                <select name="info" id="">
                     <option value="yes">email</option>
                     <option value="no">friends</option>
                     <option value="no">family</option>
                     <option value="no">colleagues</option>
                    </select><br><br>
                    <?php
                    // Comma separated list
$hobbies = "sleeping, football, reading, running, coding";
// Create an array by splitting the list (with a comma as delimiter)
// Create an array by splitting the list (with a comma as delimiter)
$arrhobby = explode (",", $hobbies);
echo "<p>What are your hobbies:</p>";

// Loop through the array $arrFruits
for ($x=0; $x<=4; $x++) {
echo "<input type='checkbox' name='hobby[]' value='$arrhobby[$x]'> $arrhobby[$x]";
}
?>
                    <button type="submit" name="submit" id="text" onclick="return confirm('Are you sure you want to submit this form?')">submit</button>
            </form>

</div>
            
        </div>
    </div>
</body>
</html>