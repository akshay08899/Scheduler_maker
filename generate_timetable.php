<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$data = json_decode(file_get_contents("php://input"), true);

$semester = $data['semester'] ?? null;
$section = $data['section'] ?? null;
$subjects = $data['subjects'] ?? [];

if (!$semester || !$section || empty($subjects)) {
    echo json_encode(["error" => "Invalid input"]);
    exit;
}

$days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
$slotsPerDay = 7;

// Generate timetable without clashes across sections
function generateTimetable($subjects, $days, $slotsPerDay) {
    $timetable = [];
    $usedSlots = []; // Store used slots to prevent clashes

    foreach ($days as $day) {
        $daySchedule = [];
        shuffle($subjects);
        for ($i = 0; $i < $slotsPerDay; $i++) {
            do {
                $subject = $subjects[array_rand($subjects)];
            } while (isset($usedSlots[$day][$i]) && in_array($subject, $usedSlots[$day][$i]));
            $daySchedule[] = $subject;
            $usedSlots[$day][$i][] = $subject;
        }
        $timetable[$day] = $daySchedule;
    }

    return $timetable;
}

echo json_encode(generateTimetable($subjects, $days, $slotsPerDay));
