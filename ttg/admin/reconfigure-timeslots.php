<?php 
session_start();
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid']==0)) {
  header('location:logout.php');
} else {

if(isset($_POST['reconfigure'])) {
    try {
        // Start transaction
        $dbh->beginTransaction();
        
        // Step 1: Clear all existing time slots
        $dbh->exec("DELETE FROM timeslots");
        
        // Step 2: Reset AUTO_INCREMENT
        $dbh->exec("ALTER TABLE timeslots AUTO_INCREMENT = 1");
        
        // Step 3: Insert new standardized time slots
        $timeslots = [
            // Monday
            ['Monday', '08:00:00', '09:00:00'],
            ['Monday', '09:00:00', '10:00:00'],
            ['Monday', '10:00:00', '11:00:00'],
            ['Monday', '11:00:00', '12:00:00'],
            ['Monday', '12:00:00', '13:00:00'],
            ['Monday', '13:00:00', '14:00:00'],
            ['Monday', '14:00:00', '15:00:00'],
            ['Monday', '15:00:00', '16:00:00'],
            
            // Tuesday
            ['Tuesday', '08:00:00', '09:00:00'],
            ['Tuesday', '09:00:00', '10:00:00'],
            ['Tuesday', '10:00:00', '11:00:00'],
            ['Tuesday', '11:00:00', '12:00:00'],
            ['Tuesday', '12:00:00', '13:00:00'],
            ['Tuesday', '13:00:00', '14:00:00'],
            ['Tuesday', '14:00:00', '15:00:00'],
            ['Tuesday', '15:00:00', '16:00:00'],
            
            // Wednesday
            ['Wednesday', '08:00:00', '09:00:00'],
            ['Wednesday', '09:00:00', '10:00:00'],
            ['Wednesday', '10:00:00', '11:00:00'],
            ['Wednesday', '11:00:00', '12:00:00'],
            ['Wednesday', '12:00:00', '13:00:00'],
            ['Wednesday', '13:00:00', '14:00:00'],
            ['Wednesday', '14:00:00', '15:00:00'],
            ['Wednesday', '15:00:00', '16:00:00'],
            
            // Thursday
            ['Thursday', '08:00:00', '09:00:00'],
            ['Thursday', '09:00:00', '10:00:00'],
            ['Thursday', '10:00:00', '11:00:00'],
            ['Thursday', '11:00:00', '12:00:00'],
            ['Thursday', '12:00:00', '13:00:00'],
            ['Thursday', '13:00:00', '14:00:00'],
            ['Thursday', '14:00:00', '15:00:00'],
            ['Thursday', '15:00:00', '16:00:00'],
            
            // Friday
            ['Friday', '08:00:00', '09:00:00'],
            ['Friday', '09:00:00', '10:00:00'],
            ['Friday', '10:00:00', '11:00:00'],
            ['Friday', '11:00:00', '12:00:00'],
            ['Friday', '12:00:00', '13:00:00'],
            ['Friday', '13:00:00', '14:00:00'],
            ['Friday', '14:00:00', '15:00:00'],
            ['Friday', '15:00:00', '16:00:00'],
            
            // Saturday (Optional)
            ['Saturday', '08:00:00', '09:00:00'],
            ['Saturday', '09:00:00', '10:00:00'],
            ['Saturday', '10:00:00', '11:00:00'],
            ['Saturday', '11:00:00', '12:00:00'],
            ['Saturday', '12:00:00', '13:00:00'],
            ['Saturday', '13:00:00', '14:00:00']
        ];
        
        $sql = "INSERT INTO timeslots (day, start_time, end_time) VALUES (?, ?, ?)";
        $stmt = $dbh->prepare($sql);
        
        foreach($timeslots as $slot) {
            $stmt->execute($slot);
        }
        
        // Commit transaction
        $dbh->commit();
        
        echo '<script>alert("All time slots have been successfully reconfigured! New standardized schedule is now active.");</script>';
        echo '<script>window.location.href="time-slots.php";</script>';
        
    } catch(Exception $e) {
        // Rollback transaction on error
        $dbh->rollback();
        echo '<script>alert("Error reconfiguring time slots: ' . $e->getMessage() . '");</script>';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Time Table Generator : Reconfigure All Time Slots</title>
    <!-- Styles -->
    <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body>
<?php include_once('includes/sidebar.php');?>
<?php include_once('includes/header.php');?>

<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-r-0 title-margin-right">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Reconfigure All Time Slots</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-l-0 title-margin-left">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="dashboard.php">Dashboard</a></li>
                                <li><a href="time-slots.php">Time Slots</a></li>
                                <li class="active">Reconfigure All</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            
            <div id="main-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card alert">
                            <div class="card-header">
                                <h4>Complete Time Slot Reconfiguration</h4>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-warning">
                                    <strong>Warning:</strong> This action will completely replace all existing time slots with a new standardized configuration.
                                </div>
                                
                                <h5>New Time Slot Configuration:</h5>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Day</th>
                                                <th>Time Slots</th>
                                                <th>Total Periods</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>Monday - Friday</strong></td>
                                                <td>08:00-09:00, 09:00-10:00, 10:00-11:00, 11:00-12:00,<br>
                                                    12:00-13:00, 13:00-14:00, 14:00-15:00, 15:00-16:00</td>
                                                <td>8 periods each day</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Saturday</strong></td>
                                                <td>08:00-09:00, 09:00-10:00, 10:00-11:00,<br>
                                                    11:00-12:00, 12:00-13:00, 13:00-14:00</td>
                                                <td>6 periods</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="alert alert-info">
                                    <strong>Features of New Configuration:</strong>
                                    <ul>
                                        <li>Standardized 1-hour periods</li>
                                        <li>Consistent schedule across weekdays</li>
                                        <li>Includes Saturday schedule</li>
                                        <li>8:00 AM to 4:00 PM on weekdays</li>
                                        <li>8:00 AM to 2:00 PM on Saturday</li>
                                    </ul>
                                </div>
                                
                                <form method="post" onsubmit="return confirm('Are you sure you want to reconfigure all time slots? This action cannot be undone.');">
                                    <button class="btn btn-danger btn-lg" type="submit" name="reconfigure">
                                        <i class="fa fa-refresh"></i> Reconfigure All Time Slots
                                    </button>
                                    <a href="time-slots.php" class="btn btn-secondary btn-lg">
                                        <i class="fa fa-arrow-left"></i> Cancel
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php include_once('includes/footer.php');?>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="../assets/js/lib/jquery.min.js"></script>
<script src="../assets/js/lib/jquery.nanoscroller.min.js"></script>
<script src="../assets/js/lib/menubar/sidebar.js"></script>
<script src="../assets/js/lib/preloader/pace.min.js"></script>
<script src="../assets/js/lib/bootstrap.min.js"></script>
<script src="../assets/js/scripts.js"></script>

</body>
</html>
<?php } ?>
