<?php

include'./inc/db.php';
include'./inc/form.php';
$sql='SELECT * FROM users';
$result=mysqli_query($conn,$sql);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);


mysqli_free_result($result);
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.rtl.min.css" >
    <link rel="stylesheet" href="./css/style.css">
    <title>Document</title>
</head>
<body>

<div class="container">
 
<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
      <h1 class="display-4 fw-normal">أربح مع أحمد</h1>
      <p class="lead fw-normal">باقي على فتح التسجيل</p>
      <p id="demo"></p>

            <p class="lead fw-normal">للسحب على ربح نسخ مجانية من برنامج</p>
             <br><button id="winner" type="button"> اختيار الرابح</button><br>

      <a class="btn btn-outline-secondary" href="#">Coming soon</a>
    </div>
    <div class="product-device shadow-sm d-none d-md-block"></div>
    <div class="product-device product-device-2 shadow-sm d-none d-md-block"></div>
  </div>


<ul class="list-group list-group-flush">
  <li class="list-group-item">An item</li>
  <li class="list-group-item">A second item</li>
  <li class="list-group-item">A third item</li>
  <li class="list-group-item">A fourth item</li>
  <li class="list-group-item">And a fifth one</li>
</ul>





<form class="mt-5" action="<?php $_SERVER['PHP_SELF'] ?>" method="post">
    <h3>الرجاء أدخل معلوماتك</h3>
  <div class="mb-3" >
    <label for="firstName" class="form-label">الاسم الاول</label>
    <input type="text" class="form-control"  name="firstName" value="<?php echo $firstName ?>"id="firstName" >
    <div id="emailHelp" class="form-text error"><?php echo $errors['firstNameError'] ?></div>
  </div>
  
  <div class="mb-3">
    <label for="lastName" class="form-label">الاسم الاخير</label>
    <input type="text" class="form-control"  name="lastName" value="<?php echo $lastName ?>"  id="lastName" >
    <div id="emailHelp" class="form-text error"><?php echo $errors['lastNameError'] ?></div>
  </div>
 
  <div class="mb-3">
    <label for="email" class="form-label">البريد الالكتروني</label>
    <input type="text" class="form-control" name="email" value="<?php echo $email ?>" id="email" >
    <div id="emailHelp" class="form-text error"><?php echo  $errors['emailError']?></div>
  </div>
  <button type="submit" name="submit" class="btn btn-primary">ارسال المعلومات</button>
</form>
</div>


<!-- <form action="index.php" method="post"> 
    <label> please enter your first name:</label>
    <br>
    <input type="text" name="firstName" placeholder="First Name"id="firstName"><br>
    <label> please enter your last name:</label>
    <br>
    <input type="text" name="lastName" placeholder="Last Name" id="lastName"><br>
    <label>Please enter your email:</label>
    <br>
    <input type="email" name="email" placeholder="Email" id="email">
    <br>
<input type="submit" name="submit" value="send">

</form> -->
 <?php foreach($users as $user):?>
 <h1><?php echo htmlspecialchars($user['firstName']).'  '.htmlspecialchars($user['lastName']).' <br> '.htmlspecialchars($user['email']).'</br>' ?></h1>; 
<?php endforeach; ?>

<script src="./js/bootstrap.bundle.min.js" ></script>
   <script src="./js/script.js"></script>
</body>
</html>
