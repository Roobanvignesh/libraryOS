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
$bookid=intval($_GET['bookid']);
$bookimg=$_FILES["bookpic"]["name"];
$cimage=$_POST['curremtimage'];
$cpath="bookimg"."/".$cimage;
$extension = substr($bookimg,strlen($bookimg)-4,strlen($bookimg));
$allowed_extensions = array(".jpg","jpeg",".png",".gif");
$imgnewname=md5($bookimg.time()).$extension;

if(!in_array($extension,$allowed_extensions))
{
echo "<script>alert('Invalid format. Only jpg / jpeg/ png /gif format allowed');</script>";
}
else
{
    move_uploaded_file($_FILES["bookpic"]["tmp_name"],"bookimg/".$imgnewname);
$sql="update  tblbooks set bookImage=:imgnewname where id=:bookid";
$query = $dbh->prepare($sql);
$query->bindParam(':imgnewname',$imgnewname,PDO::PARAM_STR);
$query->bindParam(':bookid',$bookid,PDO::PARAM_STR);
$query->execute();
unlink($cpath);
echo "<script>alert('Resource visual asset updated successfully');</script>";
echo "<script>window.location.href='manage-books.php'</script>";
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
    <title>LibraryOS | Update Visual Asset</title>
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
                <h4 class="header-line">Refine Resource Cover</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="modern-card modern-fade-in" style="background: white; border-top: 8px solid var(--primary);">
                    <div class="panel-heading" style="background: transparent; border: 0; padding: 30px 30px 10px; font-weight: 800; font-size: 20px; color: #0f172a;">
                       Asset Replacement
                    </div>
                    <div class="panel-body" style="padding: 30px;">
                        <form role="form" method="post" enctype="multipart/form-data">
                            <?php 
                            $bookid=intval($_GET['bookid']);
                            $sql = "SELECT tblbooks.BookName,tblbooks.id as bookid,tblbooks.bookImage from  tblbooks  where tblbooks.id=:bookid";
                            $query = $dbh -> prepare($sql);
                            $query->bindParam(':bookid',$bookid,PDO::PARAM_STR);
                            $query->execute();
                            $results=$query->fetchAll(PDO::FETCH_OBJ);
                            foreach($results as $result) { ?>  
                                <input type="hidden" name="curremtimage" value="<?php echo htmlentities($result->bookImage);?>">
                                
                                <div class="text-center" style="margin-bottom: 30px;">
                                    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; color: #64748b; margin-bottom: 10px;">Current Asset</div>
                                    <img src="bookimg/<?php echo htmlentities($result->bookImage);?>" style="width: 150px; border-radius: 12px; box-shadow: var(--shadow-lg);">
                                </div>

                                <div class="form-group">
                                    <label>Resource Node</label>
                                    <input class="form-control" type="text" value="<?php echo htmlentities($result->BookName);?>" readonly style="background-color: #f8fafc; font-weight: 700;" />
                                </div>

                                <div class="form-group" style="margin-top: 25px;">
                                    <label>Upload New Visual Identifier <span style="color:var(--danger);">*</span></label>
                                    <input class="form-control" type="file" name="bookpic" required />
                                    <p class="help-block" style="font-size: 12px; margin-top: 5px;">Supported formats: JPG, PNG, GIF</p>
                                </div>

                                <div style="margin-top: 40px; border-top: 1px solid #f1f5f9; padding-top: 30px;">
                                    <button type="submit" name="update" class="btn btn-primary btn-block" style="padding: 15px; font-size: 16px;">Commit Asset Change</button>
                                </div>
                            <?php } ?>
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
