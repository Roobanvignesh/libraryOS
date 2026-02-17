<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 

if(isset($_POST['create']))
{
$category=$_POST['category'];
$status=$_POST['status'];
$sql="INSERT INTO  tblcategory(CategoryName,Status) VALUES(:category,:status)";
$query = $dbh->prepare($sql);
$query->bindParam(':category',$category,PDO::PARAM_STR);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
$_SESSION['msg']="Category established successfully";
header('location:manage-categories.php');
}
else 
{
$_SESSION['error']="Classification failed. Please retry.";
header('location:manage-categories.php');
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
    <title>LibraryOS | Define Category</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap' rel='stylesheet' type='text/css' />
</head>
<body>
    <!------MENU SECTION START-->
<?php include('includes/header.php');?>
<!-- MENU SECTION END-->

<div class="content-wrapper">
    <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">Establish New Classification</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="modern-card modern-fade-in" style="background: white; border-top: 8px solid var(--primary);">
                    <div class="panel-heading" style="background: transparent; border: 0; padding: 30px 30px 10px; font-weight: 800; font-size: 20px; color: #0f172a;">
                       Category Parameters
                    </div>
                    <div class="panel-body" style="padding: 30px;">
                        <form role="form" method="post">
                            <div class="form-group">
                                <label>Classification Title <span style="color:var(--danger);">*</span></label>
                                <input class="form-control" type="text" name="category" placeholder="e.g. Science Fiction, Academic" autocomplete="off" required />
                            </div>
                            
                            <div class="form-group" style="margin-top: 25px;">
                                <label>Initial Visibility Status</label>
                                <div style="display: flex; gap: 30px; margin-top: 10px;">
                                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600; color: var(--success);">
                                        <input type="radio" name="status" value="1" checked="checked" style="width: 18px; height: 18px;"> ACTIVE
                                    </label>
                                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600; color: #94a3b8;">
                                        <input type="radio" name="status" value="0" style="width: 18px; height: 18px;"> INACTIVE
                                    </label>
                                </div>
                            </div>

                            <div style="margin-top: 40px; border-top: 1px solid #f1f5f9; padding-top: 30px;">
                                <button type="submit" name="create" class="btn btn-primary btn-block" style="padding: 15px; font-size: 16px;">Define Category Node</button>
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
