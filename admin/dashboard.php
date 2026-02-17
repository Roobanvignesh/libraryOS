<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
  { 
header('location:index.php');
}
else{?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>LibraryOS | Admin Management Center</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap' rel='stylesheet' type='text/css' />
    <style>
        .admin-header {
            background: var(--primary);
            color: white;
            padding: 50px 30px;
            border-radius: var(--radius-lg);
            margin-bottom: 40px;
            box-shadow: var(--shadow-lg);
        }
        .admin-stat-card {
            text-align: center;
            padding: 30px 15px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
        }
        .admin-stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }
        .admin-icon-box {
            width: 70px;
            height: 70px;
            line-height: 70px;
            background: rgba(59, 130, 246, 0.1);
            color: var(--secondary);
            border-radius: 16px;
            margin: 0 auto 15px;
            font-size: 24px;
        }
        .card-students .admin-icon-box { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .card-categories .admin-icon-box { background: rgba(16, 185, 129, 0.1); color: var(--success); }
    </style>
</head>
<body>
    <!------MENU SECTION START-->
<?php include('includes/header.php');?>
<!-- MENU SECTION END-->

<div class="content-wrapper">
    <div class="container">
        <!-- Admin Greeting Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="admin-header modern-fade-in">
                    <h1 style="font-weight: 800; margin: 0; font-size: 32px;">Admin Home</h1>
                    <p style="font-size: 16px; opacity: 0.8; margin-top: 10px;">Welcome to the admin area. Manage books, categories, and students here.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <h4 class="header-line">System Overview</h4>
            </div>
        </div>
             
        <div class="row">
            <!-- Books Listed -->
            <a href="manage-books.php">
                <div class="col-md-3 col-sm-3 col-xs-6" style="margin-bottom: 30px;">
                    <div class="modern-card admin-stat-card modern-fade-in" style="animation-delay: 0.1s;">
                        <div class="admin-icon-box">
                            <i class="fa fa-book"></i>
                        </div>
                        <?php 
                        $sql ="SELECT id from tblbooks ";
                        $query = $dbh -> prepare($sql);
                        $query->execute();
                        $listdbooks=$query->rowCount();
                        ?>
                        <h2 style="font-weight: 800; margin: 0; color: #0f172a;"><?php echo htmlentities($listdbooks);?></h2>
                        <p style="font-weight: 600; color: #64748b; text-transform: uppercase; font-size: 11px; margin-top: 10px;">Total Books</p>
                    </div>
                </div>
            </a>

            <!-- Books Not Returned -->
            <a href="manage-issued-books.php">
                <div class="col-md-3 col-sm-3 col-xs-6" style="margin-bottom: 30px;">
                    <div class="modern-card admin-stat-card modern-fade-in" style="animation-delay: 0.2s;">
                        <div class="admin-icon-box" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);">
                            <i class="fa fa-recycle"></i>
                        </div>
                        <?php 
                        $sql2 ="SELECT id from tblissuedbookdetails where (RetrunStatus='' || RetrunStatus is null)";
                        $query2 = $dbh -> prepare($sql2);
                        $query2->execute();
                        $returnedbooks=$query2->rowCount();
                        ?>
                        <h2 style="font-weight: 800; margin: 0; color: #0f172a;"><?php echo htmlentities($returnedbooks);?></h2>
                        <p style="font-weight: 600; color: #64748b; text-transform: uppercase; font-size: 11px; margin-top: 10px;">Not Returned</p>
                    </div>
                </div>
            </a>

            <!-- Registered Students -->
            <a href="reg-students.php">
                <div class="col-md-3 col-sm-3 col-xs-6" style="margin-bottom: 30px;">
                    <div class="modern-card admin-stat-card card-students modern-fade-in" style="animation-delay: 0.3s;">
                        <div class="admin-icon-box">
                            <i class="fa fa-users"></i>
                        </div>
                        <?php 
                        $sql3 ="SELECT id from tblstudents ";
                        $query3 = $dbh -> prepare($sql3);
                        $query3->execute();
                        $regstds=$query3->rowCount();
                        ?>
                        <h2 style="font-weight: 800; margin: 0; color: #0f172a;"><?php echo htmlentities($regstds);?></h2>
                        <p style="font-weight: 600; color: #64748b; text-transform: uppercase; font-size: 11px; margin-top: 10px;">Students</p>
                    </div>
                </div>
            </a>

            <!-- Authors Listed -->
            <a href="manage-authors.php">
                <div class="col-md-3 col-sm-3 col-xs-6" style="margin-bottom: 30px;">
                    <div class="modern-card admin-stat-card modern-fade-in" style="animation-delay: 0.4s;">
                        <div class="admin-icon-box" style="background: rgba(6, 182, 212, 0.1); color: var(--accent);">
                            <i class="fa fa-user"></i>
                        </div>
                        <?php 
                        $sq4 ="SELECT id from tblauthors ";
                        $query4 = $dbh -> prepare($sq4);
                        $query4->execute();
                        $listdathrs=$query4->rowCount();
                        ?>
                        <h2 style="font-weight: 800; margin: 0; color: #0f172a;"><?php echo htmlentities($listdathrs);?></h2>
                        <p style="font-weight: 600; color: #64748b; text-transform: uppercase; font-size: 11px; margin-top: 10px;">Authors</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="row">
            <!-- Categories Listed -->
            <a href="manage-categories.php">            
                <div class="col-md-3 col-sm-3 col-xs-6" style="margin-bottom: 30px;">
                    <div class="modern-card admin-stat-card card-categories modern-fade-in" style="animation-delay: 0.5s;">
                        <div class="admin-icon-box">
                            <i class="fa fa-folder-open"></i>
                        </div>
                        <?php 
                        $sql5 ="SELECT id from tblcategory ";
                        $query5 = $dbh -> prepare($sql5);
                        $query5->execute();
                        $listdcats=$query5->rowCount();
                        ?>
                        <h2 style="font-weight: 800; margin: 0; color: #0f172a;"><?php echo htmlentities($listdcats);?></h2>
                        <p style="font-weight: 600; color: #64748b; text-transform: uppercase; font-size: 11px; margin-top: 10px;">Categories</p>
                    </div>
                </div>
            </a>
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
