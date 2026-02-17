<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 

if(isset($_POST['return']))
{
$rid=intval($_GET['rid']);
$fine=$_POST['fine'];
$rstatus=1;
$bookid=$_POST['bookid'];
$sql="update tblissuedbookdetails set fine=:fine,RetrunStatus=:rstatus where id=:rid;
update tblbooks set isIssued=0 where id=:bookid";
$query = $dbh->prepare($sql);
$query->bindParam(':rid',$rid,PDO::PARAM_STR);
$query->bindParam(':fine',$fine,PDO::PARAM_STR);
$query->bindParam(':rstatus',$rstatus,PDO::PARAM_STR);
$query->bindParam(':bookid',$bookid,PDO::PARAM_STR);
$query->execute();

$_SESSION['msg']="Book Returned successfully";
header('location:manage-issued-books.php');

}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>LibraryOS | Circulation Record Update</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap' rel='stylesheet' type='text/css' />
    <style>
        .details-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 800;
            color: #64748b;
            margin-bottom: 5px;
            display: block;
        }
        .details-value {
            font-weight: 700;
            color: #0f172a;
            font-size: 15px;
            margin-bottom: 20px;
            display: block;
        }
        .section-header {
            font-weight: 800;
            color: var(--primary);
            font-size: 18px;
            margin: 30px 0 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f1f5f9;
            display: flex;
            align-items: center;
        }
        .section-header i { margin-right: 15px; }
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
                <h4 class="header-line">Circulation Transcript Update</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <div class="modern-card modern-fade-in" style="background: white;">
                    <div class="panel-body" style="padding: 40px;">
                        <form role="form" method="post">
                            <?php 
                            $rid=intval($_GET['rid']);
                            $sql = "SELECT tblstudents.StudentId ,tblstudents.FullName,tblstudents.EmailId,tblstudents.MobileNumber,tblbooks.BookName,tblbooks.ISBNNumber,tblissuedbookdetails.IssuesDate,tblissuedbookdetails.ReturnDate,tblissuedbookdetails.id as rid,tblissuedbookdetails.fine,tblissuedbookdetails.RetrunStatus,tblbooks.id as bid,tblbooks.bookImage from  tblissuedbookdetails join tblstudents on tblstudents.StudentId=tblissuedbookdetails.StudentId join tblbooks on tblbooks.id=tblissuedbookdetails.BookId where tblissuedbookdetails.id=:rid";
                            $query = $dbh -> prepare($sql);
                            $query->bindParam(':rid',$rid,PDO::PARAM_STR);
                            $query->execute();
                            $results=$query->fetchAll(PDO::FETCH_OBJ);
                            if($query->rowCount() > 0)
                            {
                            foreach($results as $result)
                            { ?>                                      
                                <input type="hidden" name="bookid" value="<?php echo htmlentities($result->bid);?>">
                                
                                <div class="section-header"><i class="fa fa-user"></i> Student Profile</div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <span class="details-label">Identification No:</span>
                                        <span class="details-value"><?php echo htmlentities($result->StudentId);?></span>
                                    </div>
                                    <div class="col-md-6">
                                        <span class="details-label">Legal Name:</span>
                                        <span class="details-value"><?php echo htmlentities($result->FullName);?></span>
                                    </div>
                                    <div class="col-md-6">
                                        <span class="details-label">Communication Node (Email):</span>
                                        <span class="details-value"><?php echo htmlentities($result->EmailId);?></span>
                                    </div>
                                    <div class="col-md-6">
                                        <span class="details-label">Network Protocol (Contact):</span>
                                        <span class="details-value"><?php echo htmlentities($result->MobileNumber);?></span>
                                    </div>
                                </div>

                                <div class="section-header"><i class="fa fa-book"></i> Resource Particulars</div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <img src="bookimg/<?php echo htmlentities($result->bookImage); ?>" style="width: 100%; border-radius: 12px; box-shadow: var(--shadow-lg);">
                                    </div>
                                    <div class="col-md-9">
                                        <span class="details-label">Publication Title:</span>
                                        <span class="details-value" style="font-size: 20px;"><?php echo htmlentities($result->BookName);?></span>
                                        <span class="details-label">ISBN Identifier:</span>
                                        <span class="details-value" style="font-family: monospace;"><?php echo htmlentities($result->ISBNNumber);?></span>
                                        
                                        <div class="row" style="margin-top: 20px;">
                                            <div class="col-md-6">
                                                <span class="details-label">Authorization Date:</span>
                                                <span class="details-value" style="color: var(--primary);"><?php echo htmlentities($result->IssuesDate);?></span>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="details-label">Restoration Log:</span>
                                                <span class="details-value">
                                                    <?php echo ($result->ReturnDate == "") ? '<span style="color:var(--warning);">PENDING RESTORATION</span>' : htmlentities($result->ReturnDate); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="section-header"><i class="fa fa-dollar"></i> Compliance & Penalties</div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Cumulative Fine Assessment (USD)</label>
                                            <?php if($result->fine=="") { ?>
                                                <input class="form-control" type="text" name="fine" id="fine" placeholder="Enter fine amount if applicable" required />
                                            <?php } else { ?>
                                                <div class="details-value" style="font-size: 24px; color: <?php echo ($result->fine > 0) ? 'var(--danger)' : 'var(--success)'; ?>;">$<?php echo htmlentities($result->fine);?></div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>

                                <?php if($result->RetrunStatus==0) { ?>
                                    <div style="margin-top: 40px; border-top: 1px solid #f1f5f9; padding-top: 30px;">
                                        <button type="submit" name="return" id="submit" class="btn btn-primary btn-block" style="padding: 15px; font-size: 16px;">Finalize Restoration & Update Manifest</button>
                                    </div>
                                <?php } ?>
                            <?php }} ?>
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
