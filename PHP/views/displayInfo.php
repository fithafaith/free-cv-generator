<?php
$isSubmitted = isset($_POST['submit']);

$targetDir = __DIR__ . "/../assets/uploads/"; 

if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

if ($isSubmitted) {
    $name = $_POST['name'];
    $job_title = $_POST['job_title'];
    $motto = $_POST['motto'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $summary = $_POST['summary'];
    $work_experience = $_POST['work_experience'];
    $certifications = $_POST['certifications'];
    $education = $_POST['education'];
    $skills = $_POST['skills'];
    $references = $_POST['references'];
    $template = $_POST['template'];

    $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
        $displayPath = "../assets/uploads/" . $fileName;
    } else {
        die("Upload failed! Check folder permissions.");
    }

    switch($template) {
        case 'template1':
            include __DIR__ . "/../../PHP/models/index.php";
            break;
        case 'template2':
            include __DIR__ . "/../../PHP/models/index2.php";
            break;
        case 'template3':
            include __DIR__ . "/../../PHP/models/index3.php";
            break;
        case 'template4':
            include __DIR__ . "/../../PHP/models/index4.php";
            break;
        default:
            include __DIR__ . "/../../PHP/models/index.php";
    }
}
?>