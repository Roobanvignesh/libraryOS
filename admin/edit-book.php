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
$bookname=$_POST['bookname'];
$category=$_POST['category'];
$author=$_POST['author'];
$isbn=$_POST['isbn'];
$price=$_POST['price'];
$bookid=intval($_GET['bookid']);
$sql="update  tblbooks set BookName=:bookname,CatId=:category,AuthorId=:author,BookPrice=:price where id=:bookid";
$query = $dbh->prepare($sql);
$query->bindParam(':bookname',$bookname,PDO::PARAM_STR);
$query->bindParam(':category',$category,PDO::PARAM_STR);
$query->bindParam(':author',$author,PDO::PARAM_STR);
$query->bindParam(':price',$price,PDO::PARAM_STR);
$query->bindParam(':bookid',$bookid,PDO::PARAM_STR);
$query->execute();
echo "<script>alert('Resource information updated successfully');</script>";
echo "<script>window.location.href='manage-books.php'</script>";
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>LibraryOS | Update Resource Metadata</title>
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
                <h4 class="header-line">Refine Resource Record</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <div class="modern-card modern-fade-in" style="background: white; border-top: 8px solid var(--secondary);">
                    <div class="panel-heading" style="background: transparent; border: 0; padding: 30px 30px 10px; font-weight: 800; font-size: 20px; color: #0f172a;">
                       Publication Data
                    </div>
                    <div class="panel-body" style="padding: 30px;">
                        <form role="form" method="post">
                            <?php 
                            $bookid=intval($_GET['bookid']);
                            $sql = "SELECT tblbooks.BookName,tblcategory.CategoryName,tblcategory.id as cid,tblauthors.AuthorName,tblauthors.id as athrid,tblbooks.ISBNNumber,tblbooks.BookPrice,tblbooks.id as bookid,tblbooks.bookImage from  tblbooks join tblcategory on tblcategory.id=tblbooks.CatId join tblauthors on tblauthors.id=tblbooks.AuthorId where tblbooks.id=:bookid";
                            $query = $dbh -> prepare($sql);
                            $query->bindParam(':bookid',$bookid,PDO::PARAM_STR);
                            $query->execute();
                            $results=$query->fetchAll(PDO::FETCH_OBJ);
                            foreach($results as $result) { ?>  
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <div style="margin-bottom: 20px;">
                                            <img src="bookimg/<?php echo htmlentities($result->bookImage);?>" style="width: 100%; border-radius: 12px; box-shadow: var(--shadow-lg);">
                                        </div>
                                        <a href="change-bookimg.php?bookid=<?php echo htmlentities($result->bookid);?>" class="btn btn-xs btn-outline-primary" style="font-weight: 700;">UPDATE VISUAL ASSET</a>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label>Resource Title</label>
                                            <input class="form-control" type="text" name="bookname" value="<?php echo htmlentities($result->BookName);?>" required />
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Category</label>
                                                    <select class="form-control" name="category" required="required">
                                                        <option value="<?php echo htmlentities($result->cid);?>"><?php echo htmlentities($catname=$result->CategoryName);?></option>
                                                        <?php 
                                                        $status=1; $sql1 = "SELECT * from  tblcategory where Status=:status";
                                                        $query1 = $dbh -> prepare($sql1); $query1-> bindParam(':status',$status, PDO::PARAM_STR);
                                                        $query1->execute(); $resultss=$query1->fetchAll(PDO::FETCH_OBJ);
                                                        foreach($resultss as $row) { if($catname==$row->CategoryName) continue; ?>  
                                                            <option value="<?php echo htmlentities($row->id);?>"><?php echo htmlentities($row->CategoryName);?></option>
                                                        <?php } ?> 
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Author</label>
                                                    <select class="form-control" name="author" required="required">
                                                        <option value="<?php echo htmlentities($result->athrid);?>"><?php echo htmlentities($athrname=$result->AuthorName);?></option>
                                                        <?php 
                                                        $sql2 = "SELECT * from  tblauthors "; $query2 = $dbh -> prepare($sql2);
                                                        $query2->execute(); $result2=$query2->fetchAll(PDO::FETCH_OBJ);
                                                        foreach($result2 as $ret) { if($athrname==$ret->AuthorName) continue; ?>  
                                                            <option value="<?php echo htmlentities($ret->id);?>"><?php echo htmlentities($ret->AuthorName);?></option>
                                                        <?php } ?> 
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>ISBN Identifier</label>
                                                    <input class="form-control" type="text" name="isbn" value="<?php echo htmlentities($result->ISBNNumber);?>" readonly style="background-color: #f8fafc; cursor: not-allowed; font-family: monospace;" />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Reference Price (USD)</label>
                                                    <input class="form-control" type="text" name="price" value="<?php echo htmlentities($result->BookPrice);?>" required="required" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            
                            <div style="margin-top: 30px; border-top: 1px solid #f1f5f9; padding-top: 30px;">
                                <button type="submit" name="update" class="btn btn-primary btn-block" style="padding: 15px; font-size: 16px;">Commit Record Changes</button>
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
