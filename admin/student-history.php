<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
    ?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>LibraryOS | Academic Transcript</title>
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
                <?php $sid=$_GET['stdid']; ?>
                <h4 class="header-line">Academic Transcript: #<?php echo $sid;?></h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="modern-card modern-fade-in" style="background: white;">
                    <div class="panel-heading" style="background: transparent; border: 0; padding: 25px 25px 10px; font-weight: 800; font-size: 18px; color: #0f172a;">
                       Resource History for Student Account
                    </div>
                    <div class="panel-body" style="padding: 25px;">
                        <div class="table-responsive">
                            <table class="table" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Registered Name</th>
                                        <th>Resource Particulars</th>
                                        <th>Issued On</th>
                                        <th>Return Log</th>
                                        <th>Incurred Fine</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql = "SELECT tblstudents.FullName, tblbooks.BookName, tblissuedbookdetails.IssuesDate, tblissuedbookdetails.ReturnDate, tblissuedbookdetails.fine from  tblissuedbookdetails join tblstudents on tblstudents.StudentId=tblissuedbookdetails.StudentId join tblbooks on tblbooks.id=tblissuedbookdetails.BookId where tblstudents.StudentId=:sid ORDER BY tblissuedbookdetails.id DESC";
                                    $query = $dbh -> prepare($sql);
                                    $query->bindParam(':sid',$sid,PDO::PARAM_STR);
                                    $query->execute();
                                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                                    $cnt=1;
                                    if($query->rowCount() > 0)
                                    {
                                    foreach($results as $result)
                                    { ?>                                      
                                        <tr>
                                            <td><?php echo htmlentities($cnt);?></td>
                                            <td style="font-weight: 700; color: #0f172a;"><?php echo htmlentities($result->FullName);?></td>
                                            <td style="font-weight: 600; color: #475569;"><?php echo htmlentities($result->BookName);?></td>
                                            <td style="color: #64748b; font-size: 13px;"><?php echo htmlentities($result->IssuesDate);?></td>
                                            <td>
                                                <?php if($result->ReturnDate == "") : ?>
                                                    <span class="label label-warning" style="border-radius: 20px; padding: 4px 10px; font-weight: 700; background-color: rgba(245, 158, 11, 0.1); color: var(--warning);">OUTSTANDING</span>
                                                <?php else : ?>
                                                    <span style="color: var(--success); font-weight: 700;"><?php echo htmlentities($result->ReturnDate);?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($result->ReturnDate == "") : ?>
                                                    <span style="color: #94a3b8;">Pending...</span>
                                                <?php else : ?>
                                                    <span style="font-weight: 800; color: <?php echo ($result->fine > 0) ? 'var(--danger)' : 'var(--success)'; ?>;">$<?php echo htmlentities($result->fine); ?></span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php $cnt=$cnt+1; }} ?>                                      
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
