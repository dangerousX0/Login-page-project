<?php
$firstName=$_POST["firstName"];
$lastName= $_POST["lastName"];
$email=    $_POST["email"];

$errors=[
    'firstNameError ' =>'',
    'lastNameError' =>' ',
    'emailError' => ' ',
    'invalidEmail'=>''
];
if(isset($_POST["submit"])){
$firstName=mysqli_real_escape_string($conn,$_POST["firstName"]);
$lastName= mysqli_real_escape_string($conn,$_POST["lastName"]);
$email=    mysqli_real_escape_string($conn,$_POST["email"]);
//echo $firstName .' '.$lastName.' '.$email;
$sql=" INSERT INTO USERS(firstName,lastName, email) VALUES('$firstName','$lastName','$email')";

if(empty($firstName)){
    $errors['firstNameError' ]="يرجى ادخال الاسم الاول";
    
}
if(empty($lastName)){
    $errors['lastNameError']="يرجى ادخال الاسم الاخير";
 
}
if(empty($email)){
    $errors['lastNameError']=   "يرجى ادخال البريد الالكتروني";

}
elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
echo  "يرجى ادخال بريد الكتروني صحيح";
}

else{
if(mysqli_query($conn,$sql)){
    header('Location:' , $_SERVER['PHP_SELF']) ;
echo "success";
}else{
    echo "ERROR:". mysqli_error($conn);
}
}

}
?>