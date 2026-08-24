<html class="no-js" lang="en">
    <!--<![endif]-->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Load Line Engineering</title>
        <meta name="description" content="Manageline">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="apple-touch-icon" href="apple-icon.png">
        <link href="../admin_assets/images/logo.png" rel="shortcut icon">
        <link rel="stylesheet" href="../super_admin/admin_assets/vendors/bootstrap/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="../super_admin/admin_assets/vendors/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="../super_admin/admin_assets/vendors/themify-icons/css/themify-icons.css">
        <link rel="stylesheet" href="../super_admin/admin_assets/vendors/flag-icon-css/css/flag-icon.min.css">
        <link rel="stylesheet" href="../super_admin/admin_assets/vendors/selectFX/css/cs-skin-elastic.css">
        <link rel="stylesheet" href="../super_admin/admin_assets/css/style.css">
        <link rel="stylesheet" href="../super_admin/admin_assets/vendors/selectFX/css/cs-skin-elastic.css">
        <!-- <link href='https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css' rel='stylesheet' type='text/css'>
        <link href='https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css' rel='stylesheet' type='text/css'> -->
        <link href='https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css' rel='stylesheet' type='text/css'>
        <link href='https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css' rel='stylesheet' type='text/css'>
        <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" rel="stylesheet" />
        <script src="../super_admin/admin_assets/vendors/jquery/dist/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
        <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />   -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <link rel="stylesheet" href="../super_admin/admin_assets/css/lightbox.min.css">

       
    



    </head>
    <body>
        <!-- Left Panel -->
        <aside id="left-panel" class="left-panel">
            <nav class="navbar navbar-expand-sm navbar-default">
                <div class="navbar-header">
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                    </button>
                    <a class="navbar-brand" href="./"><img src="admin_assets/images/logo.png" style="width: 70%;" alt="Logo"></a>
                    <a class="navbar-brand hidden" href="./"><i style="font-size: 15px;">LLE</i></a>
                </div>
                <div id="main-menu" class="main-menu collapse navbar-collapse">

            <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'manager') { ?>

                <!-- MANAGER MENU -->
                        <ul class="nav navbar-nav">

                            <li>
                                <a href="mdashboard.php">
                                    <i class="menu-icon fa fa-dashboard"></i>Dashboard
                                </a>
                            </li>

                            <li>
                                <a href="employees.php">
                                    <i class="menu-icon fa fa-users"></i>Employees
                                </a>
                            </li>

                            <li>
                                <a href="mprojects.php">
                                    <i class="menu-icon fa fa-folder"></i>Projects
                                </a>
                            </li>

                        </ul>

                    <?php } elseif (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'employee') { ?>

                        <!-- EMPLOYEE MENU -->
                        <ul class="nav navbar-nav">

                            <li>
                                <a href="edashboard.php">
                                    <i class="menu-icon fa fa-dashboard"></i>Dashboard
                                </a>
                            </li>

                            <li>
                                <a href="edashboard.php">
                                    <i class="menu-icon fa fa-tasks"></i>Timesheets
                                </a>
                            </li>

                        </ul>

                    <?php } elseif (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin') { ?>

                        <!-- ADMIN MENU -->
                        <ul class="nav navbar-nav">

                            <li>
                                <a href="index.php">
                                    <i class="menu-icon fa fa-dashboard"></i>Dashboard
                                </a>
                            </li>

                            <li>
                                <a href="timesheets.php">
                                    <i class="menu-icon fa fa-tasks"></i>Timesheets
                                </a>
                            </li>

                            <li>
                                <a href="employees.php">
                                    <i class="menu-icon fa fa-users"></i>Employees
                                </a>
                            </li>

                            <li>
                                <a href="projects.php">
                                    <i class="menu-icon fa fa-folder"></i>Projects
                                </a>
                            </li>

                            <li>
                                <a href="tasks.php">
                                    <i class="menu-icon fa fa-list"></i>Tasks
                                </a>
                            </li>

                        </ul>

                    <?php } ?>

                    </div>
                    
                    </div><!-- /.navbar-collapse -->
                </nav>
                </aside><!-- /#left-panel -->
                <!-- Left Panel -->
                <!-- Right Panel -->
                <div id="right-panel" class="right-panel">
                    <!-- Header-->
                    <header id="header" class="header">
                        <div class="header-menu">
                            <div class="col-sm-7">
                                <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks" style="margin-top: 10px;"></i></a>
                            </div>
                            
                            <div class="col-sm-5">
                                <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'employee'){
                                    $id = $_SESSION['sadmin_id'];
                                    $sql = "SELECT id,employee_no,name FROM employees WHERE id='$id'";
                                    $result_set =$conn->query($sql)->fetch(PDO::FETCH_ASSOC);
                                    $employee_no = $result_set['employee_no'];?>
                                <div class="user-area dropdown float-right">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-user"> <?php echo $result_set['name'];?></i>
                                    </a>
                                    <div class="user-menu dropdown-menu">
                                        <a class="nav-link" href="myprofile.php"><i class="fa fa-user"></i> My Profile</a>
                                        <!-- <a class="nav-link" href="changepassword.php"><i class="fa fa-user"></i> Changepass</a> -->
                                       <a class="nav-link" href="logout.php"><i class="fa fa-power-off"></i> Logout</a>
                                    </div>
                                </div>
                             <?php }else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin'){?>
                             <div class="user-area dropdown float-right">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-user">Admin</i>
                                    </a>
                                    <div class="user-menu dropdown-menu">
                                        <a class="nav-link" href="myprofile.php"><i class="fa fa-user"></i> My Profile</a>
                                        <!-- <a class="nav-link" href="changepassword.php"><i class="fa fa-user"></i> Changepass</a> -->
                                        <a class="nav-link" href="logout.php"><i class="fa fa-power-off"></i> Logout</a>
                                    </div>
                                </div>
                             <?php }?>
                            </div>
                        </div>
                        </header><!-- /header -->