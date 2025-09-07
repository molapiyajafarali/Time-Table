<?php session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');
// Temporarily bypass session check for debugging
// if (!isset($_SESSION['ttgaid']) || strlen($_SESSION['ttgaid'])==0) {
//   header('location:logout.php');
//   exit;
// } else{

// LOGIC FOR CREATING ALL TIME SLOTS (FROM MAIN FORM)
if(isset($_POST['submit'])){
$ttgaid=$_SESSION['ttgaid'];
$workingDays = $_POST['working_days'];
$periodsPerDay = intval($_POST['periods_per_day']);
$periodDuration = intval($_POST['period_duration']);
$breakAfter = intval($_POST['break_after']);
$breakDuration = ($breakAfter > 0) ? intval($_POST['break_duration']) : 0;
$startTime = $_POST['start_time'];

// Determine which days to create slots for
$selectedDays = array();
if($workingDays == 'custom') {
    if(isset($_POST['custom_days']) && !empty($_POST['custom_days'])) {
        $selectedDays = $_POST['custom_days'];
    } else {
        echo '<script>alert("Please select custom days when choosing custom option.")</script>';
        exit;
    }
} else {
    // Predefined day sets
    if($workingDays == '5') {
        $selectedDays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"];
    } elseif($workingDays == '6') {
        $selectedDays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
    } elseif($workingDays == '7') {
        $selectedDays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
    }
}

$daysList = implode(', ', $selectedDays);
$totalDays = count($selectedDays);

// Calculate time slots for each period
$success = true;
$totalSlotsCreated = 0;

foreach($selectedDays as $day) {
    $currentStartTime = $startTime;
    
    for($period = 1; $period <= $periodsPerDay; $period++) {
        // Calculate end time for this period
        $startDateTime = DateTime::createFromFormat('H:i', $currentStartTime);
        $endDateTime = clone $startDateTime;
        $endDateTime->add(new DateInterval('PT' . $periodDuration . 'M'));
        
        $endTime = $endDateTime->format('H:i:s');
        $currentStartTimeFormatted = $startDateTime->format('H:i:s');
        
        // Insert time slot
        $sql="insert into timeslots(day, start_time, end_time, days_per_week)values(:day, :start_time, :end_time, :days_per_week)";
        $query=$dbh->prepare($sql);
        $query->bindParam(':day', $day, PDO::PARAM_STR);
        $query->bindParam(':start_time', $currentStartTimeFormatted, PDO::PARAM_STR);
        $query->bindParam(':end_time', $endTime, PDO::PARAM_STR);
        $query->bindParam(':days_per_week', $daysList, PDO::PARAM_STR);
        
        $result = $query->execute();
        if(!$result) {
            $success = false;
            break 2; // Break out of both loops
        }
        $totalSlotsCreated++;
        
        // Update start time for next period (include break if applicable)
        $nextStartDateTime = clone $endDateTime;
        
        // Add break time if breaks are enabled and it's time for a break
        if($breakAfter > 0 && $period % $breakAfter == 0 && $period < $periodsPerDay) {
            $nextStartDateTime->add(new DateInterval('PT' . $breakDuration . 'M'));
        }
        
        $currentStartTime = $nextStartDateTime->format('H:i');
    }
}

if($success) {
    $message = "Successfully created {$totalSlotsCreated} time slots:\\n";
    $message .= "- Working Days: {$totalDays} days ({$daysList})\\n";
    $message .= "- Periods Per Day: {$periodsPerDay}\\n";
    $message .= "- Period Duration: {$periodDuration} minutes\\n";
    
    if($breakAfter > 0) {
        $message .= "- Breaks: After every {$breakAfter} period(s) - {$breakDuration} minutes\\n";
    } else {
        $message .= "- Breaks: No breaks\\n";
    }
    
    $message .= "- Start Time: {$startTime}";
    
    echo '<script>alert("' . $message . '")</script>';
    echo "<script>window.location.href ='time-slots.php'</script>";
} else {
    echo '<script>alert("Something went wrong. Please try again.")</script>';
}} // Close the if(isset($_POST['submit'])) block


// LOGIC FOR UPDATING A SINGLE DAY'S SCHEDULE
if(isset($_POST['update_day'])){
    $dayToEdit = $_POST['day_to_edit'];
    $periodsPerDay = intval($_POST['edit_periods_per_day']);
    $periodDuration = intval($_POST['edit_period_duration']);
    $breakAfter = intval($_POST['edit_break_after']);
    $breakDuration = ($breakAfter > 0) ? intval($_POST['edit_break_duration']) : 0;
    $startTime = $_POST['edit_start_time'];

    // First, get the existing days_per_week string to preserve it
    $sql_get_days = "SELECT days_per_week FROM timeslots WHERE day=:day LIMIT 1";
    $query_get_days = $dbh->prepare($sql_get_days);
    $query_get_days->bindParam(':day', $dayToEdit, PDO::PARAM_STR);
    $query_get_days->execute();
    $daysListResult = $query_get_days->fetch(PDO::FETCH_OBJ);
    $daysList = $daysListResult ? $daysListResult->days_per_week : '';

    // Second, delete all existing slots for the specified day
    $sql_delete = "DELETE FROM timeslots WHERE day=:day";
    $query_delete = $dbh->prepare($sql_delete);
    $query_delete->bindParam(':day', $dayToEdit, PDO::PARAM_STR);
    $query_delete->execute();

    // Third, generate and insert new slots for that day
    $success = true;
    $currentStartTime = $startTime;
    for($period = 1; $period <= $periodsPerDay; $period++) {
        $startDateTime = DateTime::createFromFormat('H:i', $currentStartTime);
        $endDateTime = clone $startDateTime;
        $endDateTime->add(new DateInterval('PT' . $periodDuration . 'M'));
        
        $endTime = $endDateTime->format('H:i:s');
        $currentStartTimeFormatted = $startDateTime->format('H:i:s');
        
        $sql_insert="INSERT INTO timeslots(day, start_time, end_time, days_per_week) VALUES(:day, :start_time, :end_time, :days_per_week)";
        $query_insert=$dbh->prepare($sql_insert);
        $query_insert->bindParam(':day', $dayToEdit, PDO::PARAM_STR);
        $query_insert->bindParam(':start_time', $currentStartTimeFormatted, PDO::PARAM_STR);
        $query_insert->bindParam(':end_time', $endTime, PDO::PARAM_STR);
        $query_insert->bindParam(':days_per_week', $daysList, PDO::PARAM_STR);
        
        if(!$query_insert->execute()) {
            $success = false;
            break;
        }
        
        $nextStartDateTime = clone $endDateTime;
        if($breakAfter > 0 && $period % $breakAfter == 0 && $period < $periodsPerDay) {
            $nextStartDateTime->add(new DateInterval('PT' . $breakDuration . 'M'));
        }
        $currentStartTime = $nextStartDateTime->format('H:i');
    }

    if($success) {
        echo '<script>alert("Schedule for ' . $dayToEdit . ' has been updated successfully.")</script>';
        echo "<script>window.location.href ='time-slots.php'</script>";
    } else {
        echo '<script>alert("Something went wrong while updating ' . $dayToEdit . '. Please try again.")</script>';
    }
}



// Code for deletion
if(isset($_GET['delid']))
{
$rid=intval($_GET['delid']);
$sql="delete from timeslots where id=:rid";
$query=$dbh->prepare($sql);
$query->bindParam(':rid',$rid,PDO::PARAM_STR);
$query->execute();
 echo "<script>alert('Data deleted');</script>"; 
  echo "<script>window.location.href = 'time-slots.php'</script>";     
}

// Code for clearing all time slots
if(isset($_GET['clear_all']))
{
$sql="delete from timeslots";
$query=$dbh->prepare($sql);
$query->execute();
 echo "<script>alert('All time slots have been cleared.');</script>"; 
  echo "<script>window.location.href = 'time-slots.php'</script>";     
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
   
    <title>Time Table Generator :  Create Time Slot</title>

       <link href="../assets/css/lib/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/css/lib/themify-icons.css" rel="stylesheet">
    <link href="../assets/css/lib/menubar/sidebar.css" rel="stylesheet">
    <link href="../assets/css/lib/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/lib/unix.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
    /* Custom styles to match the image layout */
    .form-section h5 {
        color: #495057;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e9ecef;
    }
    
    .card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .card-header {
        background: #f8f9fa;
        border-bottom: 1px solid #e0e0e0;
        padding: 15px 20px;
    }
    
    .card-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
    }
    
    /* Time slots display styles */
    .time-slots-container {
        padding: 0;
    }
    
    .day-section {
        border-bottom: 1px solid #e0e0e0;
    }
    
    .day-header {
        background: #007bff;
        color: white;
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .day-name {
        font-weight: 600;
        font-size: 16px;
    }
    
    .edit-day-btn {
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        padding: 4px 12px;
        font-size: 12px;
        border-radius: 4px;
        cursor: pointer;
    }
    
    .edit-day-btn:hover {
        background: rgba(255,255,255,0.3);
        border-color: rgba(255,255,255,0.5);
        color: white;
    }
    
    .periods-table {
        padding: 0;
    }
    
    .period-row {
        display: grid;
        grid-template-columns: 1fr 120px 120px;
        align-items: center;
        padding: 12px 20px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
    }
    
    .period-row:last-child {
        border-bottom: none;
    }
    
    .period-row .period-label {
        font-weight: 500;
        color: #333;
    }
    
    .period-row .period-start,
    .period-row .period-end {
        text-align: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #666;
    }
    
    .break-row {
        background: #fef9e7;
        color: #8a6914;
    }
    
    .break-row .period-label {
        font-weight: 600;
        font-style: italic;
    }
    
    /* Form styling */
    .form-group label {
        font-weight: 500;
        color: #555;
        margin-bottom: 8px;
    }
    
    .form-control {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 8px 12px;
    }
    
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    /* Button styling */
    .btn-primary {
        background: #007bff;
        border-color: #007bff;
    }
    
    .btn-danger {
        background: #dc3545;
        border-color: #dc3545;
    }
    
    /* Empty state */
    .p-4.text-center.text-muted {
        padding: 60px 20px !important;
    }
    
    .p-4.text-center.text-muted i {
        color: #ccc;
    }
    
    .p-4.text-center.text-muted h5 {
        color: #888;
        margin: 15px 0 10px;
    }
    
    .p-4.text-center.text-muted p {
        color: #aaa;
        margin: 0;
    }
    </style>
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
                                <h1>Time Slot</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="dashboard.php">Dashboard</a></li>
                                    <li class="active">Time Slot</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    </div>
                <div id="main-content">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Configure Time Slots</h4>
                                </div>
                                <div class="card-body">
                                    <form method="post" name="timeslot_form">
                                        <div class="form-section">
                                            <h5>Basic Settings</h5>
                                            <div class="basic-form m-t-20">
                                                <div class="form-group">
                                                    <label>Working Days Per Week</label>
                                                    <select name="working_days" class="form-control" required="true" id="workingDays">
                                                        <option value="5">5 Days (Monday–Friday)</option>
                                                        <option value="6">6 Days (Monday–Saturday)</option>
                                                        <option value="7">7 Days (Monday–Sunday)</option>
                                                        <option value="custom">Custom Selection</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="basic-form m-t-20" id="customDaysSelection" style="display: none;">
                                                <div class="form-group">
                                                    <label>Select Custom Days</label>
                                                    <div class="checkbox-group">
                                                        <?php
                                                        $weekdays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
                                                        foreach ($weekdays as $day) {
                                                            echo '<div class="form-check" style="margin-bottom: 8px;">';
                                                            echo '<input class="form-check-input" type="checkbox" name="custom_days[]" value="' . $day . '" id="custom_' . strtolower($day) . '">';
                                                            echo '<label class="form-check-label" for="custom_' . strtolower($day) . '" style="margin-left: 5px;">' . $day . '</label>';
                                                            echo '</div>';
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="basic-form m-t-20">
                                                <div class="form-group">
                                                    <label>Periods Per Day</label>
                                                    <select name="periods_per_day" class="form-control" required="true">
                                                        <option value="1">1 Period</option>
                                                        <option value="2">2 Periods</option>
                                                        <option value="3" selected>3 Periods</option>
                                                        <option value="4">4 Periods</option>
                                                        <option value="5">5 Periods</option>
                                                        <option value="6">6 Periods</option>
                                                        <option value="7">7 Periods</option>
                                                        <option value="8">8 Periods</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="basic-form m-t-20">
                                                <div class="form-group">
                                                    <label>Period Duration (minutes)</label>
                                                    <select name="period_duration" class="form-control" required="true">
                                                        <option value="30">30 minutes</option>
                                                        <option value="45">45 minutes</option>
                                                        <option value="60" selected>60 minutes (1 hour)</option>
                                                        <option value="75">75 minutes (1.25 hours)</option>
                                                        <option value="90">90 minutes (1.5 hours)</option>
                                                        <option value="120">120 minutes (2 hours)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="basic-form m-t-20">
                                                <div class="form-group">
                                                    <label>Add Break After Every</label>
                                                    <select name="break_after" class="form-control" required="true" id="breakAfter">
                                                        <option value="0">No Breaks</option>
                                                        <option value="1">After Every 1 Period</option>
                                                        <option value="2">After Every 2 Periods</option>
                                                        <option value="3" selected>After Every 3 Periods</option>
                                                        <option value="4">After Every 4 Periods</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="basic-form m-t-20" id="breakDurationSection" style="display: block;">
                                                <div class="form-group">
                                                    <label>Break Duration (minutes)</label>
                                                    <input type="number" name="break_duration" class="form-control" value="15" placeholder="e.g., 15" min="1" required="true">
                                                    </div>
                                            </div>
                                            <div class="basic-form m-t-20">
                                                <div class="form-group">
                                                    <label>Start Time</label>
                                                    <input type="time" id="start_time" name="start_time" class="form-control border-none input-flat bg-ash" value="09:30" required="true">
                                                </div>
                                            </div>
                                        </div>
                                        <button class="btn btn-default btn-lg m-b-10 bg-warning border-none m-r-5 sbmt-btn" type="submit" name="submit">Save</button>
                                        <button class="btn btn-default btn-lg m-b-10 m-l-5 sbmt-btn" type="reset">Reset</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items.center">
                                    <h4 class="card-title mb-0">Current Time Slots</h4>
                                    <button class="btn btn-danger btn-sm" onclick="clearAllSlots()">Clear All</button>
                                </div>
                                <div class="card-body p-0">
                                    <?php
                                    // Get time slots organized by day
                                    $sql="SELECT * from timeslots ORDER BY FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), start_time";
                                    $query = $dbh -> prepare($sql);
                                    $query->execute();
                                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                                    $timeSlotsByDay = array();
                                    foreach($results as $row) {
                                        $timeSlotsByDay[$row->day][] = $row;
                                    }
                                    if(empty($timeSlotsByDay)) {
                                        echo '<div class="p-4 text-center text-muted">';
                                        echo '<i class="fa fa-info-circle fa-3x mb-3"></i><br>';
                                        echo '<h5>No time slots configured yet</h5>';
                                        echo '<p>Use the configuration panel on the left to create your schedule.</p>';
                                        echo '</div>';
                                    } else {
                                        echo '<div class="time-slots-container">';
                                        foreach($timeSlotsByDay as $day => $slots) {
                                            echo '<div class="day-section">';
                                            echo '<div class="day-header">';
                                            echo '<span class="day-name">' . $day . '</span>';
                                            echo '<button class="btn edit-day-btn" data-toggle="modal" data-target="#editDayModal" data-day="' . $day . '">Edit Day</button>';
                                            echo '</div>';
                                            echo '<div class="periods-table">';
                                            $periodCount = 1;
                                            $lastEndTime = null;
                                            foreach($slots as $slot) {
                                                $startTime = date('g:i A', strtotime($slot->start_time));
                                                $endTime = date('g:i A', strtotime($slot->end_time));
                                                // Check if there's a break between periods (only if there's a time gap)
                                                if($lastEndTime && strtotime($lastEndTime) < strtotime($slot->start_time)) {
                                                    $breakStart = date('g:i A', strtotime($lastEndTime));
                                                    $breakEnd = date('g:i A', strtotime($slot->start_time));
                                                    echo '<div class="period-row break-row">';
                                                    echo '<div class="period-label">BREAK</div>';
                                                    echo '<div class="period-start">' . $breakStart . '</div>';
                                                    echo '<div class="period-end">' . $breakEnd . '</div>';
                                                    echo '</div>';
                                                }
                                                echo '<div class="period-row">';
                                                echo '<div class="period-label">Period ' . $periodCount . '</div>';
                                                echo '<div class="period-start">' . $startTime . '</div>';
                                                echo '<div class="period-end">' . $endTime . '</div>';
                                                echo '</div>';
                                                $lastEndTime = $slot->end_time;
                                                $periodCount++;
                                            }
                                            echo '</div>';
                                            echo '</div>';
                                        }
                                        echo '</div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        </div>
                    <?php include_once('includes/footer.php');?>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="editDayModal" tabindex="-1" role="dialog" aria-labelledby="editDayModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDayModalLabel">Edit Day Schedule</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="day_to_edit" id="edit_day_name">
                        
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Periods Per Day</label>
                                <select name="edit_periods_per_day" id="edit_periods_per_day" class="form-control" required>
                                    <option value="3">3 Periods</option>
                                    <option value="1">1 Period</option>
                                    <option value="2">2 Periods</option>
                                    <option value="4">4 Periods</option>
                                    <option value="5">5 Periods</option>
                                    <option value="6">6 Periods</option>
                                    <option value="7">7 Periods</option>
                                    <option value="8">8 Periods</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Period Duration (minutes)</label>
                                <select name="edit_period_duration" id="edit_period_duration" class="form-control" required>
                                    <option value="60">60 minutes (1 hour)</option>
                                    <option value="30">30 minutes</option>
                                    <option value="45">45 minutes</option>
                                    <option value="75">75 minutes (1.25 hours)</option>
                                    <option value="90">90 minutes (1.5 hours)</option>
                                    <option value="120">120 minutes (2 hours)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Add Break After Every</label>
                                <select name="edit_break_after" id="edit_break_after" class="form-control" required>
                                    <option value="0">No Breaks</option>
                                    <option value="1">After Every 1 Period</option>
                                    <option value="2">After Every 2 Periods</option>
                                    <option value="3">After Every 3 Periods</option>
                                    <option value="4">After Every 4 Periods</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group" id="editBreakDurationSection">
                                <label>Break Duration (minutes)</label>
                                <input type="number" name="edit_break_duration" id="edit_break_duration" class="form-control" value="15" placeholder="e.g., 15" min="1" required>
                                </div>
                        </div>

                        <div class="form-group">
                            <label>Start Time</label>
                            <input type="time" id="edit_start_time" name="edit_start_time" class="form-control" value="08:00" required>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_day" class="btn btn-primary">Update Day Schedule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script src="../assets/js/lib/jquery.min.js"></script>
    <script src="../assets/js/lib/jquery.nanoscroller.min.js"></script>
    <script src="../assets/js/lib/menubar/sidebar.js"></script>
    <script src="../assets/js/lib/preloader/pace.min.js"></script>
    <script src="../assets/js/lib/bootstrap.min.js"></script>
    <script src="../assets/js/scripts.js"></script>
    <script>
    // Toggle custom days selection based on working days dropdown
    document.getElementById('workingDays').addEventListener('change', function() {
        var customSection = document.getElementById('customDaysSelection');
        if(this.value === 'custom') {
            customSection.style.display = 'block';
        } else {
            customSection.style.display = 'none';
            // Uncheck all custom checkboxes when hiding
            var checkboxes = customSection.querySelectorAll('input[type="checkbox"]');
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = false;
            });
        }
    });
    
    // Toggle break duration section based on break after selection
    document.getElementById('breakAfter').addEventListener('change', function() {
        var breakDurationSection = document.getElementById('breakDurationSection');
        if(this.value === '0') {
            breakDurationSection.style.display = 'none';
        } else {
            breakDurationSection.style.display = 'block';
        }
    });
    
    // Clear all slots function
    function clearAllSlots() {
        if(confirm('Are you sure you want to clear all time slots? This action cannot be undone.')) {
            window.location.href = 'time-slots.php?clear_all=1';
        }
    }
    </script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // This script runs when an "Edit Day" button is clicked
    $('.edit-day-btn').on('click', function() {
        // Get the day name from the button's data-day attribute
        var day = $(this).data('day');
        
        // Set the value of the hidden input field in the modal
        $('#edit_day_name').val(day);

        // Update the modal title to be more specific
        $('#editDayModalLabel').text('Edit Schedule for ' + day);
    });

    // Also toggle break duration dropdown inside the modal
    $('#edit_break_after').on('change', function() {
        if (this.value === '0') {
            $('#editBreakDurationSection').hide();
        } else {
            $('#editBreakDurationSection').show();
        }
    });
});
</script>
</body>

</html>
<?php // } ?>