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
$sql = "delete from tblcategory  WHERE id=:id";
$query = $dbh->prepare($sql);
$query -> bindParam(':id',$id, PDO::PARAM_STR);
$query -> execute();
$_SESSION['delmsg']="Category deleted scuccessfully ";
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
    <title>LibraryOS | Manage Categories</title>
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
    <style>
        .table > thead > tr > th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 800;
            padding: 15px;
            border-bottom: 2px solid #e2e8f0;
        }
        .table > tbody > tr > td {
            padding: 15px;
            vertical-align: middle;
            color: #1e293b;
            border-bottom: 1px solid #f1f5f9;
        }
        .btn-action {
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.2s;
        }
    </style>
</head>
<body>
    <!------MENU SECTION START-->
<?php include('includes/header.php');?>
<!-- MENU SECTION END-->

<div class="content-wrapper">
    <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">Classification Systems</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="modern-card modern-fade-in" style="background: white;">
                    <div class="panel-heading" style="background: transparent; border: 0; padding: 25px 25px 10px; font-weight: 800; font-size: 18px; color: #0f172a;">
                       Active Categories
                    </div>
                    <div class="panel-body" style="padding: 25px;">
                        <div class="table-responsive">
                            <table class="table" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th width="80">#</th>
                                        <th>Category Schema</th>
                                        <th>Status</th>
                                        <th>Registered Date</th>
                                        <th>Last Synchronized</th>
                                        <th>Operations</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql = "SELECT * from  tblcategory";
                                    $query = $dbh -> prepare($sql);
                                    $query->execute();
                                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                                    $cnt=1;
                                    if($query->rowCount() > 0)
                                    {
                                    foreach($results as $result)
                                    { ?>                                      
                                        <tr>
                                            <td><?php echo htmlentities($cnt);?></td>
                                            <td style="font-weight: 700; color: #0f172a;"><?php echo htmlentities($result->CategoryName);?></td>
                                            <td>
                                                <?php if($result->Status==1) {?>
                                                    <span class="label label-success" style="border-radius: 20px; padding: 5px 12px; font-weight: 700;">ACTIVE</span>
                                                <?php } else {?>
                                                    <span class="label label-danger" style="border-radius: 20px; padding: 5px 12px; font-weight: 700;">INACTIVE</span>
                                                <?php } ?>
                                            </td>
                                            <td style="color: #64748b;"><?php echo htmlentities($result->CreationDate);?></td>
                                            <td style="color: #64748b;"><?php echo ($result->UpdationDate != "") ? htmlentities($result->UpdationDate) : "—";?></td>
                                            <td>
                                                <a href="edit-category.php?catid=<?php echo htmlentities($result->id);?>" class="btn btn-primary btn-action" style="margin-right: 5px;"><i class="fa fa-edit"></i> Edit</a> 
                                                <a href="manage-categories.php?del=<?php echo htmlentities($result->id);?>" onclick="return confirm('Remove this classification?');" class="btn btn-danger btn-action"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php $cnt=$cnt+1;}} ?>                                      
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
