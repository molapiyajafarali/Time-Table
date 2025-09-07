<?php session_start();
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid']==0)) {
  header('location:logout.php');
  } else{

?>
<!DOCTYPE html>
<html lang="en">

<head>
   
    <title>Time Table Generator :  Generate Time Table</title>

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
                                <h1>Current Time table</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="dashboard.php">Dashboard</a></li>
                                    <li class="active">Current Time Table </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <div id="main-content">
                    <div class="row">
                    
                        <div class="col-md-12">
                            <div class="card alert">
                        <!--         <div class="card-header pr">
                                    <h4>Current Time Table</h4>
                                    
                               
                                </div> -->
                                <div class="card-body">
                                    <a href="generate_timetable.php" class="btn btn-success mb-3" onclick="return confirm('Are you sure you want to generate a new timetable? This will delete the current one.');">
                                    <i class="fa fa-cogs"></i> Generate New Timetable
                                    </a>
    <h4 align="center">Current Time Table</h4>

    <?php
    // --- Step 1: Fetch all unique time slots dynamically from the database ---
    $sql_slots = "SELECT DISTINCT start_time, end_time FROM timeslots ORDER BY start_time";
    $query_slots = $dbh->prepare($sql_slots);
    $query_slots->execute();
    $all_db_slots = $query_slots->fetchAll(PDO::FETCH_OBJ);

    // --- Step 2: Dynamically create the list of time slots and define days ---
    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    $timeSlots = [];
    foreach ($all_db_slots as $slot) {
        $timeSlots[] = date("H:i", strtotime($slot->start_time)) . '-' . date("H:i", strtotime($slot->end_time));
    }

    // --- Step 3: Fetch all timetable data ---
    $sql = "SELECT 
        semesters.name AS semester,
        timeslots.day, 
        timeslots.start_time, 
        timeslots.end_time, 
        subjects.name AS subject, 
        teachers.name AS teacher
    FROM timetable 
    JOIN semesters ON timetable.semester_id = semesters.id
    JOIN timeslots ON timetable.timeslot_id = timeslots.id
    JOIN subjects ON timetable.subject_id = subjects.id
    JOIN teachers ON timetable.teacher_id = teachers.id
    ORDER BY 
        semesters.name, 
        FIELD(timeslots.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'), 
        timeslots.start_time";
    
    $query = $dbh->prepare($sql);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    // --- Step 4: Process the data into a structured array (same as before) ---
    $timetablesBySemester = [];
    if ($query->rowCount() > 0) {
        foreach ($results as $row) {
            $timeSlotString = date("H:i", strtotime($row->start_time)) . '-' . date("H:i", strtotime($row->end_time));
            $cellContent = "<strong>" . htmlspecialchars($row->subject) . "</strong><br>" . htmlspecialchars($row->teacher);
            $timetablesBySemester[$row->semester][$timeSlotString][$row->day] = $cellContent;
        }
    }

    // --- Step 5: Display the timetables with automatic break detection ---
    if (!empty($timetablesBySemester)) {
        foreach ($timetablesBySemester as $semesterName => $timetableData) {
    ?>
    
    <h3 class="mt-5"><?php echo htmlspecialchars($semesterName); ?></h3>
    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>Time</th> 
                <?php
                foreach ($days as $day) {
                    echo "<th>$day</th>";
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $lastEndTime = null; // Variable to track the end time of the last period
            
            // Loop through each time slot to create a row
            foreach ($timeSlots as $time) {
                // Get the start time of the current period
                $currentStartTime = explode('-', $time)[0];
                
                // *** NEW: Check for a gap between the last period and this one ***
                if ($lastEndTime && strtotime($currentStartTime) > strtotime($lastEndTime)) {
                    $breakStartTime = date("H:i", strtotime($lastEndTime));
                    $breakEndTime = date("H:i", strtotime($currentStartTime));
                    echo '<tr><td colspan="' . (count($days) + 1) . '" class="table-secondary"><strong>BREAK (' . $breakStartTime . ' - ' . $breakEndTime . ')</strong></td></tr>';
                }
                
                // Display the regular period row
                echo '<tr>';
                echo '<td><strong>' . $time . '</strong></td>';
                
                foreach ($days as $day) {
                    if (isset($timetableData[$time][$day])) {
                        echo '<td>' . $timetableData[$time][$day] . '</td>';
                    } else {
                        echo '<td>-</td>';
                    }
                }
                echo '</tr>';
                
                // Update the last end time for the next iteration
                $lastEndTime = explode('-', $time)[1];
            }
            ?>
        </tbody>
    </table>

    <?php
        } // End foreach semester
    } else {
        echo '<p class="text-center">No time generated yet.</p>';
    }
    ?>
</div>
                                </div>
                            </div>
                        </div>
                        <!-- /# column -->

                    </div>
                    <!-- /# row -->

                    <?php include_once('includes/footer.php');?>
                </div>
            </div>
        </div>
    </div>







    <!-- jquery vendor -->
    <script src="../assets/js/lib/jquery.min.js"></script>
    <script src="../assets/js/lib/jquery.nanoscroller.min.js"></script>
    <!-- nano scroller -->
    <script src="../assets/js/lib/menubar/sidebar.js"></script>
    <script src="../assets/js/lib/preloader/pace.min.js"></script>
    <!-- sidebar -->
    <script src="../assets/js/lib/bootstrap.min.js"></script>
    <!-- bootstrap -->
    <script src="../assets/js/scripts.js"></script>
    <!-- scripit init-->





</body>

</html><?php }  ?>