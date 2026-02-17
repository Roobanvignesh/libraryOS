<?php
session_start();
error_reporting(0);
require '../vendor/autoload.php';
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
    <title>LibraryOS | Circulation Management</title>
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
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }
        .badge-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        .badge-returned {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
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
                <h4 class="header-line">Circulation Intelligence</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="modern-card modern-fade-in" style="background: white;">
                    <div class="panel-heading" style="background: transparent; border: 0; padding: 25px 25px 10px; font-weight: 800; font-size: 18px; color: #0f172a; display: flex; justify-content: space-between; align-items: center;">
                       Active Transcripts
                       <button id="sendRemindersBtn" class="btn btn-success" style="border-radius: 10px; padding: 10px 20px; font-weight: 700; text-transform: none; letter-spacing: 0;"><i class="fa fa-paper-plane" style="margin-right: 8px;"></i> Send Alerts</button>
                    </div>
                    <div class="panel-body" style="padding: 25px;">
                        <div class="table-responsive">
                            <table class="table" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student Identity</th>
                                        <th>Resource Particulars</th>
                                        <th>Issued On</th>
                                        <th>Return Status</th>
                                        <th>Operations</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT tblstudents.FullName, tblstudents.EmailId, tblbooks.BookName, tblbooks.ISBNNumber, tblissuedbookdetails.IssuesDate, tblissuedbookdetails.ReturnDate, tblissuedbookdetails.id as rid FROM tblissuedbookdetails JOIN tblstudents ON tblstudents.StudentId=tblissuedbookdetails.StudentId JOIN tblbooks ON tblbooks.id=tblissuedbookdetails.BookId ORDER BY tblissuedbookdetails.id DESC";
                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                    $cnt = 1;
                                    foreach ($results as $result) : ?>
                                        <tr>
                                            <td><?php echo htmlentities($cnt); ?></td>
                                            <td>
                                                <div style="font-weight: 700; color: #0f172a;"><?php echo htmlentities($result->FullName); ?></div>
                                                <div style="font-size: 12px; color: #64748b;"><?php echo htmlentities($result->EmailId); ?></div>
                                            </td>
                                            <td>
                                                <div style="font-weight: 600; color: #475569;"><?php echo htmlentities($result->BookName); ?></div>
                                                <div style="font-size: 11px; font-family: monospace; color: #94a3b8;">ISBN: <?php echo htmlentities($result->ISBNNumber); ?></div>
                                            </td>
                                            <td style="color: #64748b; font-size: 13px;"><?php echo htmlentities($result->IssuesDate); ?></td>
                                            <td>
                                                <?php if ($result->ReturnDate == "") : ?>
                                                    <span class="badge-status badge-pending">PENDING</span>
                                                <?php else : ?>
                                                    <span class="badge-status badge-returned"><?php echo htmlentities($result->ReturnDate); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="update-issue-bookdeails.php?rid=<?php echo htmlentities($result->rid); ?>" class="btn btn-primary btn-xs" style="padding: 6px 10px; border-radius: 6px; font-weight: 700;"><i class="fa fa-edit"></i> UPDATE</a>
                                            </td>
                                        </tr>
                                        <?php $cnt = $cnt + 1; ?>
                                    <?php endforeach; ?>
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
    <script>
    document.getElementById("sendRemindersBtn").addEventListener("click", function() {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "send_reminders.php", true);
        xhr.onload = function() {
            if (xhr.status == 200) {
                if (xhr.responseText.trim() !== '') {
                    try {
                        var response = JSON.parse(xhr.responseText);
                        if (response.status === 'success') {
                             alert("Alerts dispatched successfully.");
                            location.reload();
                        } else {
                             alert("Error during dispatch: " + response.message);
                        }
                    } catch (error) {
                        alert("Error parsing transmission status.");
                    }
                }
            } else {
                alert("Communication error with server.");
            }
        };
        xhr.send();
    });
</script>
</body>
</html>
<?php } ?>
