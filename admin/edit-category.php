<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 

if(isset($_POST['update']))
{
$category=$_POST['category'];
$status=$_POST['status'];
$catid=intval($_GET['catid']);
$sql="update  tblcategory set CategoryName=:category,Status=:status where id=:catid";
$query = $dbh->prepare($sql);
$query->bindParam(':category',$category,PDO::PARAM_STR);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->bindParam(':catid',$catid,PDO::PARAM_STR);
$query->execute();
$_SESSION['updatemsg']="Classification record updated successfully";
header('location:manage-categories.php');
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>LibraryOS | Update Classification</title>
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
                <h4 class="header-line">Refine Category Parameters</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="modern-card modern-fade-in" style="background: white; border-top: 8px solid var(--secondary);">
                    <div class="panel-heading" style="background: transparent; border: 0; padding: 30px 30px 10px; font-weight: 800; font-size: 20px; color: #0f172a;">
                       Classification Data
                    </div>
                    <div class="panel-body" style="padding: 30px;">
                        <form role="form" method="post">
                            <?php 
                            $catid=intval($_GET['catid']);
                            $sql="SELECT * from tblcategory where id=:catid";
                            $query=$dbh->prepare($sql);
                            $query-> bindParam(':catid',$catid, PDO::PARAM_STR);
                            $query->execute();
                            $results=$query->fetchAll(PDO::FETCH_OBJ);
                            foreach($results as $result) { ?> 
                                <div class="form-group">
                                    <label>Classification Title</label>
                                    <input class="form-control" type="text" name="category" value="<?php echo htmlentities($result->CategoryName);?>" required />
                                </div>
                                <div class="form-group" style="margin-top: 25px;">
                                    <label>Current Status</label>
                                    <div style="display: flex; gap: 30px; margin-top: 10px;">
                                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600; color: var(--success);">
                                            <input type="radio" name="status" value="1" <?php if($result->Status==1) echo "checked"; ?> style="width: 18px; height: 18px;"> ACTIVE
                                        </label>
                                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600; color: #94a3b8;">
                                            <input type="radio" name="status" value="0" <?php if($result->Status==0) echo "checked"; ?> style="width: 18px; height: 18px;"> INACTIVE
                                        </label>
                                    </div>
                                </div>
                            <?php } ?>
                            
                            <div style="margin-top: 40px; border-top: 1px solid #f1f5f9; padding-top: 30px;">
                                <button type="submit" name="update" class="btn btn-primary btn-block" style="padding: 15px; font-size: 16px;">Update Classification Node</button>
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
