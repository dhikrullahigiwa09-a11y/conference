<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<form method="post">
    <?php
 error_reporting(E_ALL);
 if (isset($_REQUEST{"submit"})){
    $fullname=$_REQUEST{"fullname"};
    $hobbies=implode(", ", $_REQUEST["hobbies"]);

    echo"<script>alert('Dear $fullname, your hobbies are $hobbies and i love $fruits')</script>";
 }
    ?>
    <input type="text" name="fullname" id="fullname"  placeholder="Enter your name"> <br> <br>

    <label for="hobbies">hobbies</label><br>
    <input type="checkbox" name="hobbies[]" id="hobbies" value="cooking">cooking <br>
    <input type="checkbox" name="hobbies[]" id="hobbies" value="coding">coding<br>
    <input type="checkbox" name="hobbies[]" id="hobbies" value="sleeping">sleeping<br>
    <input type="checkbox" name="hobbies[]" id="hobbies" value="singing">singing<br>
    <input type="checkbox" name="hobbies[]" id="hobbies" value="cooking">cooking <br>
    <label for="fruits">fruits</label><br>
    <select name="fruits[]" id="fruits" required multiple><br>
        <option value="">---fuits---</option>
        <option value="">mango</option>
        <option value="">pears</option>
        <option value="">apple</option>
        <option value="">melon</option>
       
    </select><br><br>
    <?php 
  
 // Comma separated list 
 $hobbies = "coding , reading, fighting, reading, sleeping"; 
   
 // Create an array by splitting the list (with a comma as delimiter) 
 $arrhobbies = explode (", ", $hobbies); 
   
    echo "<p>The list of fruits:</p>"; 
    
   
    // Loop through the array $arrhobbies
    for ($x=0; $x<=4; $x++) { 
       echo "<input type='checkbox' name='hobbies[]' value='$arrhobbies[$x]'> $arrhobies[$x]"; 
    } 
   
    
 
 ?><br><br>

<button type="submit" name="submit">submit</button>

</form>
</body>
</html>