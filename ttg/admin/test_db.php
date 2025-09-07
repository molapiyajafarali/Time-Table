<?php
include('includes/dbconnection.php');

echo "<h3>Database Connection Test</h3>";

try {
    // Test the database connection
    $sql="SELECT COUNT(*) as count FROM timeslots";
    $query = $dbh->prepare($sql);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);
    
    echo "<p>Total timeslots in database: " . $result->count . "</p>";
    
    // Get time slots organized by day
    $sql="SELECT * FROM timeslots ORDER BY FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), start_time";
    $query = $dbh->prepare($sql);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    
    echo "<p>Query executed successfully. Found " . count($results) . " records.</p>";
    
    $timeSlotsByDay = array();
    foreach($results as $row) {
        $timeSlotsByDay[$row->day][] = $row;
        echo "<p>Day: {$row->day}, Start: {$row->start_time}, End: {$row->end_time}</p>";
    }
    
    echo "<h4>Grouped by day:</h4>";
    foreach($timeSlotsByDay as $day => $slots) {
        echo "<strong>$day:</strong> " . count($slots) . " slots<br>";
    }
    
} catch (Exception $e) {
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>
