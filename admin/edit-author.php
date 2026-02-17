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
$athrid=intval($_GET['athrid']);
$author=$_POST['author'];
$sql="update  tblauthors set AuthorName=:author where id=:athrid";
$query = $dbh->prepare($sql);
$query->bindParam(':author',$author,PDO::PARAM_STR);
$query->bindParam(':athrid',$athrid,PDO::PARAM_STR);
$query->execute();
$_SESSION['updatemsg']="Author profile updated successfully";
header('location:manage-authors.php');
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>LibraryOS | Author Node Update</title>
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
                <h4 class="header-line">Refine Author Profile</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="modern-card modern-fade-in" style="background: white; border-top: 8px solid var(--secondary);">
                    <div class="panel-heading" style="background: transparent; border: 0; padding: 30px 30px 10px; font-weight: 800; font-size: 20px; color: #0f172a;">
                       Author Metadata
                    </div>
                    <div class="panel-body" style="padding: 30px;">
                        <form role="form" method="post">
                            <div class="form-group">
                                <label>Author Legal Name</label>
                                <?php 
                                $athrid=intval($_GET['athrid']);
                                $sql = "SELECT * from  tblauthors where id=:athrid";
                                $query = $dbh -> prepare($sql);
                                $query->bindParam(':athrid',$athrid,PDO::PARAM_STR);
                                $query->execute();
                                $results=$query->fetchAll(PDO::FETCH_OBJ);
                                foreach($results as $result) { ?>   
                                    <input class="form-control" type="text" name="author" value="<?php echo htmlentities($result->AuthorName);?>" required />
                                <?php } ?>
                            </div>

                            <div style="margin-top: 40px; border-top: 1px solid #f1f5f9; padding-top: 30px;">
                                <button type="submit" name="update" class="btn btn-primary btn-block" style="padding: 15px; font-size: 16px;">Update Author Record</button>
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
