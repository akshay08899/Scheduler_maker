<?php
// Database connection
$host = 'localhost';
$db_name = 'schedulermaker';
$username = 'root';
$password = 'enter';

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'add' || $action === 'modify') {
        $faculty_id = $_POST['faculty_id'];
        $subject_code = $_POST['subject_code'];
        $faculty_name = $_POST['faculty_name'];
        $email = $_POST['email'];

        try {
            if ($action === 'add') {
                $stmt = $conn->prepare("INSERT INTO Faculty (faculty_id, subject_code, faculty_name, email) 
                                        VALUES (:faculty_id, :subject_code, :faculty_name, :email)");
                $stmt->bindParam(':faculty_id', $faculty_id);
                $stmt->bindParam(':subject_code', $subject_code);
                $stmt->bindParam(':faculty_name', $faculty_name);
                $stmt->bindParam(':email', $email);
                $stmt->execute();
                echo "Faculty added successfully!";
            } elseif ($action === 'modify') {
                $stmt = $conn->prepare("UPDATE Faculty SET subject_code = :subject_code, 
                                        faculty_name = :faculty_name, email = :email WHERE faculty_id = :faculty_id");
                $stmt->bindParam(':faculty_id', $faculty_id);
                $stmt->bindParam(':subject_code', $subject_code);
                $stmt->bindParam(':faculty_name', $faculty_name);
                $stmt->bindParam(':email', $email);
                $stmt->execute();
                echo "Faculty modified successfully!";
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } elseif ($action === 'delete') {
        $faculty_id = $_POST['faculty_id'];
        try {
            $stmt = $conn->prepare("DELETE FROM Faculty WHERE faculty_id = :faculty_id");
            $stmt->bindParam(':faculty_id', $faculty_id);
            $stmt->execute();
            echo "Faculty deleted successfully!";
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

// Fetch Records (For GET Request)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("SELECT faculty_id, subject_code, faculty_name, email FROM Faculty");
    $stmt->execute();
    $faculties = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($faculties as $faculty) {
        echo "<tr>
                <td><input type='checkbox' class='row-checkbox'></td>
                <td class='faculty-id'>{$faculty['faculty_id']}</td>
                <td class='subject-code'>{$faculty['subject_code']}</td>
                <td class='faculty-name'>{$faculty['faculty_name']}</td>
                <td class='email'>{$faculty['email']}</td>
              </tr>";
    }
}
?>
