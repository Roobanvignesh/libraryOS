<?php
session_start();
include('includes/config.php');
error_reporting(0);
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_POST['change']))
  {
$password=md5($_POST['password']);
$newpassword=md5($_POST['newpassword']);
$username=$_SESSION['alogin'];
  $sql ="SELECT Password FROM admin where UserName=:username and Password=:password";
$query= $dbh -> prepare($sql);
$query-> bindParam(':username', $username, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
if($query -> rowCount() > 0)
{
$con="update admin set Password=:newpassword where UserName=:username";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1-> bindParam(':username', $username, PDO::PARAM_STR);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();
$msg="Authentication credentials updated successfully";
}
else {
$error="Current authentication token is invalid";  
}
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>LibraryOS | Security Protocol</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap' rel='stylesheet' type='text/css' />
</head>
<script type="text/javascript">
function valid()
{
if(document.chngpwd.newpassword.value!= document.chngpwd.confirmpassword.value)
{
alert("New Password and Confirm Password Field do not match  !!");
document.chngpwd.confirmpassword.focus();
return false;
}
return true;
}
</script>

<body>
    <!------MENU SECTION START-->
<?php include('includes/header.php');?>
<!-- MENU SECTION END-->

<div class="content-wrapper">
    <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">Security Record Update</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="modern-card modern-fade-in" style="background: white;">
                    <div class="panel-heading" style="background: transparent; border: 0; padding: 30px 30px 10px; font-weight: 800; font-size: 20px; color: #0f172a;">
                       Update Authentication Matrix
                    </div>
                    <div class="panel-body" style="padding: 30px;">
                        <?php if($error){?><div class="alert alert-danger" style="border-radius: 12px; font-weight: 600;"><strong>ERROR</strong>: <?php echo htmlentities($error); ?> </div><?php } 
                        else if($msg){?><div class="alert alert-success" style="border-radius: 12px; font-weight: 600;"><strong>SUCCESS</strong>: <?php echo htmlentities($msg); ?> </div><?php }?>            

                        <form role="form" method="post" onSubmit="return valid();" name="chngpwd">
                            <div class="form-group">
                                <label>Current Authentication Token</label>
                                <input class="form-control" type="password" name="password" placeholder="Enter current password" autocomplete="off" required />
                            </div>

                            <div class="form-group" style="margin-top: 25px;">
                                <label>New Secure Sequence</label>
                                <input class="form-control" type="password" name="newpassword" placeholder="Enter new password" autocomplete="off" required />
                            </div>

                            <div class="form-group" style="margin-top: 25px;">
                                <label>Confirm Sequence Integrity</label>
                                <input class="form-control" type="password" name="confirmpassword" placeholder="Re-enter new password" autocomplete="off" required />
                            </div>

                            <div style="margin-top: 40px; border-top: 1px solid #f1f5f9; padding-top: 30px;">
                                <button type="submit" name="change" class="btn btn-primary btn-block" style="padding: 15px; font-size: 16px;">Update Security Node</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php');?>
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/custom.js"></script>
</body>
</html>
<?php } ?>
