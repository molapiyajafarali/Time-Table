<?php session_start();
//error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['ttgaid']==0)) {
  header('location:logout.php');
  } else{

$semesters = $dbh->query("SELECT id FROM semesters")->fetchAll(PDO::FETCH_ASSOC);
    $timeslots = $dbh->query("SELECT id FROM timeslots")->fetchAll(PDO::FETCH_ASSOC);

    // Clear previous timetable
    $dbh->exec("DELETE FROM timetable");

    // Prepare SQL statements
    $subjectStmt = $dbh->prepare("SELECT subject_id FROM semester_subject WHERE semester_id = :semester_id");
    $teacherStmt = $dbh->prepare("SELECT teacher_id FROM teacher_subject WHERE subject_id = :subject_id");
    $checkStmt = $dbh->prepare("SELECT COUNT(*) FROM timetable WHERE teacher_id = :teacher_id AND timeslot_id = :timeslot_id");
    $insertStmt = $dbh->prepare("INSERT INTO timetable (semester_id, subject_id, teacher_id, timeslot_id) 
                                  VALUES (:semester_id, :subject_id, :teacher_id, :timeslot_id)");

    // Assign semesters, subjects, and teachers
    foreach ($semesters as $semester) {
        $semester_id = $semester['id'];

        // Fetch subjects assigned to this semester
        $subjectStmt->execute(['semester_id' => $semester_id]);
        $subjects = $subjectStmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($timeslots as $timeslot) {
            if (empty($subjects)) continue; // Skip if no subjects assigned

            // Shuffle subjects to randomize selection
            shuffle($subjects);

            foreach ($subjects as $subject) {
                $subject_id = $subject['subject_id'];

                // Get the teacher for this subject
                $teacherStmt->execute(['subject_id' => $subject_id]);
                $teacher = $teacherStmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$teacher) continue; // Skip if no teacher found
                $teacher_id = $teacher['teacher_id'];

                // Check if the teacher is already assigned at this time
                $checkStmt->execute(['teacher_id' => $teacher_id, 'timeslot_id' => $timeslot['id']]);
                $isAssigned = $checkStmt->fetchColumn();

                if ($isAssigned) continue; // Skip this slot if teacher is already occupied

                // Insert into timetable
                $insertStmt->execute([
                    'semester_id' => $semester_id,
                    'subject_id' => $subject_id,
                    'teacher_id' => $teacher_id,
                    'timeslot_id' => $timeslot['id']
                ]);

                break; // Ensure only one subject per timeslot per semester
            }
        }
    }

echo '<script>alert("Semester-wise Timetable generated successfully!")</script>';
echo '<script>window.location.href ="time-table.php"</script>';


} 

?>
