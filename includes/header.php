<?php
if(isset($_SESSION['login']) && $_SESSION['login']!="" && !isset($_SESSION['fname'])){
    $email=$_SESSION['login'];
    $sql ="SELECT FullName FROM tblstudents WHERE EmailId=:email";
    $query= $dbh -> prepare($sql);
    $query-> bindParam(':email', $email, PDO::PARAM_STR);
    $query-> execute();
    $result=$query->fetch(PDO::FETCH_OBJ);
    $_SESSION['fname']=$result->FullName;
}
?>
<header class="menu-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav class="navbar navbar-default" style="display: flex; align-items: center; justify-content: space-between; background: transparent; border: none; margin: 0; padding: 10px 0;">
                    <div class="navbar-header" style="flex-shrink: 0;">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a class="navbar-brand" href="index.php" style="display: block;">
                            <h2 style="margin:0; font-weight:800; color:var(--primary); letter-spacing:-1px; font-size: 24px;">LIBRARY<span style="color:var(--secondary);">OS</span></h2>
                        </a>
                    </div>

                    <div class="navbar-collapse collapse" style="flex-grow: 1;">
                        <ul id="menu-top" class="nav navbar-nav navbar-right" style="display: flex; align-items: center; gap: 5px;">
                            <?php if(isset($_SESSION['login']) && $_SESSION['login'] != "") { ?>
                                <li><a href="dashboard.php">HOME</a></li>
                                <li><a href="issued-books.php">MY BOOKS</a></li>
                                <li><a href="listed-books.php">ALL BOOKS</a></li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown" style="display: flex; align-items: center; gap: 8px;">
                                        HI, <?php echo strtoupper(htmlentities($_SESSION['fname'])); ?> <i class="fa fa-angle-down"></i>
                                    </a>
                                    <ul class="dropdown-menu modern-fade-in" role="menu" aria-labelledby="ddlmenuItem" style="border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: var(--shadow-xl); padding: 10px; margin-top: 10px;">
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="my-profile.php" style="border-radius: 8px; font-weight: 600;"><i class="fa fa-user" style="margin-right: 12px; color: var(--primary);"></i> My Profile</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="change-password.php" style="border-radius: 8px; font-weight: 600;"><i class="fa fa-shield" style="margin-right: 12px; color: var(--secondary);"></i> Security</a></li>
                                    </ul>
                                </li>
                                <li style="margin-left: 20px;">
                                    <a href="logout.php" style="background: #ef4444; color: white !important; border-radius: 10px; padding: 10px 18px !important; font-weight: 800; font-size: 12px; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2);">SIGN OUT</a>
                                </li>
                                <?php } else { ?>
                                <li><a href="index.php">LOGIN</a></li>
                                <li><a href="signup.php">REGISTER</a></li>
                                <li><a href="adminlogin.php">ADMIN</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>
