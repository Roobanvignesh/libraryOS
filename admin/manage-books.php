<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
if(isset($_GET['del']))
{
$id=$_GET['del'];
$sql = "delete from tblbooks  WHERE id=:id";
$query = $dbh->prepare($sql);
$query -> bindParam(':id',$id, PDO::PARAM_STR);
$query -> execute();
$_SESSION['delmsg']="Resource de-indexed successfully from global inventory";
header('location:manage-books.php');
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>LibraryOS | Manage Inventory</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- DATATABLE STYLE  -->
    <link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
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
                <h4 class="header-line">Inventory Architecture</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="modern-card modern-fade-in" style="background: white; padding: 0;">
                    <div class="panel-heading" style="background: transparent; border: 0; padding: 30px 40px; font-weight: 800; font-size: 20px; color: #0f172a; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9;">
                       Collection Manifest
                       <a href="add-book.php" class="btn btn-primary" style="padding: 10px 20px; font-size: 13px;"><i class="fa fa-plus" style="margin-right: 8px;"></i> INDEX NEW RESOURCE</a>
                    </div>
                    
                    <div class="panel-body" style="padding: 30px 40px;">
                        <?php if($_SESSION['delmsg']!="") { ?>
                        <div class="modern-alert modern-alert-success">
                            <i class="fa fa-check-circle"></i> <?php echo htmlentities($_SESSION['delmsg']);?><?php echo htmlentities($_SESSION['delmsg']="");?>
                        </div>
                        <?php } ?>

                        <div class="table-responsive">
                            <table class="modern-table" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Resource Cluster</th>
                                        <th>Categorization</th>
                                        <th>Origin Author</th>
                                        <th>ISBN Identifier</th>
                                        <th>Reference Value</th>
                                        <th>Operations</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql = "SELECT tblbooks.BookName,tblcategory.CategoryName,tblauthors.AuthorName,tblbooks.ISBNNumber,tblbooks.BookPrice,tblbooks.id as bookid,tblbooks.bookImage from  tblbooks join tblcategory on tblcategory.id=tblbooks.CatId join tblauthors on tblauthors.id=tblbooks.AuthorId order by tblbooks.id desc";
                                    $query = $dbh -> prepare($sql);
                                    $query->execute();
                                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                                    $cnt=1;
                                    if($query->rowCount() > 0)
                                    {
                                    foreach($results as $result)
                                    { ?>                                      
                                        <tr>
                                            <td data-label="#"><?php echo htmlentities($cnt);?></td>
                                            <td data-label="Resource">
                                                <div style="display: flex; align-items: center; gap: 15px;">
                                                    <img src="bookimg/<?php echo htmlentities($result->bookImage);?>" width="50" height="70" style="object-fit: cover; border-radius: 8px; box-shadow: var(--shadow-sm);">
                                                    <div style="font-weight: 700; color: #0f172a;"><?php echo htmlentities($result->BookName);?></div>
                                                </div>
                                            </td>
                                            <td data-label="Category"><span class="badge-status" style="background: rgba(99, 102, 241, 0.1); color: var(--primary);"><?php echo htmlentities($result->CategoryName);?></span></td>
                                            <td data-label="Author" style="font-weight: 600; color: #475569;"><?php echo htmlentities($result->AuthorName);?></td>
                                            <td data-label="ISBN" style="font-family: monospace; color: #64748b; font-size: 13px;"><?php echo htmlentities($result->ISBNNumber);?></td>
                                            <td data-label="Price" style="font-weight: 800; color: #0f172a;">$<?php echo htmlentities($result->BookPrice);?></td>
                                            <td data-label="Actions">
                                                <a href="edit-book.php?bookid=<?php echo htmlentities($result->bookid);?>" class="btn btn-primary" style="padding: 8px 12px; font-size: 12px; border-radius: 8px;"><i class="fa fa-edit"></i></a> 
                                                <a href="manage-books.php?del=<?php echo htmlentities($result->bookid);?>" onclick="return confirm('Initiate destructive de-indexing of this resource?');" class="btn btn-danger" style="padding: 8px 12px; font-size: 12px; border-radius: 8px; background: #ef4444;"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php $cnt=$cnt+1;}} else { ?>
                                        <tr>
                                            <td colspan="7">
                                                <div class="empty-state">
                                                    <i class="fa fa-book"></i>
                                                    <h3>No Resources Indexed</h3>
                                                    <p>Your library inventory is currently empty. Start by indexing your first resource.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>                                      
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php');?>
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/dataTables/jquery.dataTables.js"></script>
    <script src="assets/js/dataTables/dataTables.bootstrap.js"></script>
    <script src="assets/js/custom.js"></script>
</body>
</html>
<?php } ?>
