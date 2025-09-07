<?php include('admin/includes/dbconnection.php'); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Time Table Generator  System</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Responsive navbar-->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="#!">College Time Table Generator (TTG)</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Page header with logo and tagline-->
        <header class="py-5 bg-light border-bottom mb-4">
            <div class="container">
                <div class="text-center my-5">
                    <h1 class="fw-bolder">College Time Table Generator System</h1>
                    <!-- <p class="lead mb-0">A Bootstrap 5 starter layout for your next blog homepage</p> -->
                </div>
            </div>
        </header>
        <!-- Page content-->
        <div class="container">
            <div class="row">
                <!-- Blog entries-->
                
                <!-- Side widgets-->
                <div class="col-lg-12">
                    <!-- Search widget-->

                    <!-- Categories widget-->

                    <div class="card mb-4">
                        <div class="card-header">Current Time Table Details</div>
                        <div class="card-body">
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
                  
                    <!-- Side widget-->
       
                </div>
            </div>
        </div>
        <!-- Footer-->

        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
