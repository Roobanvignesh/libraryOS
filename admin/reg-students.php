<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 

// code for block student    
if(isset($_GET['inid']))
{
$id=$_GET['inid'];
$status=0;
$sql = "update tblstudents set Status=:status  WHERE id=:id";
$query = $dbh->prepare($sql);
$query -> bindParam(':id',$id, PDO::PARAM_STR);
$query -> bindParam(':status',$status, PDO::PARAM_STR);
$query -> execute();
header('location:reg-students.php');
}



//code for active students
if(isset($_GET['id']))
{
$id=$_GET['id'];
$status=1;
$sql = "update tblstudents set Status=:status  WHERE id=:id";
$query = $dbh->prepare($sql);
$query -> bindParam(':id',$id, PDO::PARAM_STR);
$query -> bindParam(':status',$status, PDO::PARAM_STR);
$query -> execute();
header('location:reg-students.php');
}


    ?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>LibraryOS | Student Directory</title>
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
        .student-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
            margin-right: 15px;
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
                <h4 class="header-line">Student Directory</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="modern-card modern-fade-in" style="background: white;">
                    <div class="panel-heading" style="background: transparent; border: 0; padding: 25px 25px 10px; font-weight: 800; font-size: 18px; color: #0f172a;">
                       Enrolled Students
                    </div>
                    <div class="panel-body" style="padding: 25px;">
                        <div class="table-responsive">
                            <table class="table" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student Profile</th>
                                        <th>Contact Intelligence</th>
                                        <th>Reg. Date</th>
                                        <th>Status</th>
                                        <th>Operations</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql = "SELECT * from tblstudents";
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
                                            <td width="300">
                                                <div style="display: flex; align-items: center;">
                                                    <div class="student-avatar"><?php echo substr($result->FullName, 0, 1); ?></div>
                                                    <div>
                                                        <div style="font-weight: 700; color: #0f172a;"><?php echo htmlentities($result->FullName);?></div>
                                                        <div style="font-size: 11px; color: #64748b; font-weight: 600;">ID: <?php echo htmlentities($result->StudentId);?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div style="font-size: 13px; color: #475569;"><i class="fa fa-envelope-o" style="margin-right: 8px;"></i> <?php echo htmlentities($result->EmailId);?></div>
                                                <div style="font-size: 13px; color: #475569;"><i class="fa fa-phone" style="margin-right: 8px;"></i> <?php echo htmlentities($result->MobileNumber);?></div>
                                            </td>
                                            <td style="color: #64748b; font-size: 13px;"><?php echo htmlentities($result->RegDate);?></td>
                                            <td>
                                                <?php if($result->Status==1) {?>
                                                    <span class="label label-success" style="border-radius: 20px; padding: 5px 12px; font-weight: 700;">ACTIVE</span>
                                                <?php } else { ?>
                                                    <span class="label label-danger" style="border-radius: 20px; padding: 5px 12px; font-weight: 700;">BLOCKED</span>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <?php if($result->Status==1) {?>
                                                    <a href="reg-students.php?inid=<?php echo htmlentities($result->id);?>" onclick="return confirm('Block this student?');" class="btn btn-danger btn-xs" style="padding: 6px 10px; border-radius: 6px; font-weight: 700;">BLOCK</a>
                                                <?php } else {?>
                                                    <a href="reg-students.php?id=<?php echo htmlentities($result->id);?>" onclick="return confirm('Restore student access?');" class="btn btn-primary btn-xs" style="padding: 6px 10px; border-radius: 6px; font-weight: 700;">ACTIVE</a> 
                                                <?php } ?>
                                                <a href="student-history.php?stdid=<?php echo htmlentities($result->StudentId);?>" class="btn btn-info btn-xs" style="padding: 6px 10px; border-radius: 6px; font-weight: 700; background-color: var(--secondary);">HISTORY</a> 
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
