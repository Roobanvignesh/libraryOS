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
                        <a class="navbar-brand" href="dashboard.php" style="display: block;">
                            <h2 style="margin:0; font-weight:800; color:var(--primary); letter-spacing:-1px; font-size: 22px;">LIBRARY<span style="color:var(--secondary);">OS</span> <small style="font-size:10px; vertical-align:middle; background:var(--primary); color:white; padding:2px 8px; border-radius:8px; font-weight:700; text-transform:uppercase; margin-left:5px;">ADMIN</small></h2>
                        </a>
                    </div>

                    <div class="navbar-collapse collapse" style="flex-grow: 1;">
                        <ul id="menu-top" class="nav navbar-nav navbar-right" style="display: flex; align-items: center; gap: 2px;">
                            <li><a href="dashboard.php">DASHBOARD</a></li>
                            
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">CATEGORIES <i class="fa fa-angle-down"></i></a>
                                <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                    <li role="presentation"><a role="menuitem" tabindex="-1" href="add-category.php">Add Category</a></li>
                                    <li role="presentation"><a role="menuitem" tabindex="-1" href="manage-categories.php">Manage Categories</a></li>
                                </ul>
                            </li>
                            
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">AUTHORS <i class="fa fa-angle-down"></i></a>
                                <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                    <li role="presentation"><a role="menuitem" tabindex="-1" href="add-author.php">Add Author</a></li>
                                    <li role="presentation"><a role="menuitem" tabindex="-1" href="manage-authors.php">Manage Authors</a></li>
                                </ul>
                            </li>

                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">BOOKS <i class="fa fa-angle-down"></i></a>
                                <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                    <li role="presentation"><a role="menuitem" tabindex="-1" href="add-book.php">Add Book</a></li>
                                    <li role="presentation"><a role="menuitem" tabindex="-1" href="manage-books.php">Manage Books</a></li>
                                </ul>
                            </li>

                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">ISSUING <i class="fa fa-angle-down"></i></a>
                                <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                    <li role="presentation"><a role="menuitem" tabindex="-1" href="issue-book.php">Issue a Book</a></li>
                                    <li role="presentation"><a role="menuitem" tabindex="-1" href="manage-issued-books.php">View Issued Books</a></li>
                                </ul>
                            </li>
                            
                            <li><a href="reg-students.php">STUDENTS</a></li>
                            <li><a href="change-password.php">SETTINGS</a></li>

                            <li style="margin-left: 15px;">
                                <a href="logout.php" style="background: #ef4444; color: white !important; border-radius: 10px; padding: 10px 18px !important; font-weight: 800; font-size: 11px; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2);">SIGN OUT</a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>
