<?php

$targetDir = __DIR__ . "/../assets/uploads/";

if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

chmod($targetDir, 0777);

$fileName = time() . "_" . basename($_FILES["photo"]["name"]);
$targetFile = $targetDir . $fileName;

if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
    $imagePath = "assets/uploads/" . $fileName; 
} else {
    $imagePath = ""; 
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Infographic CV</title>
    <link rel="stylesheet" href="../assets/css/style2.css">
</head>
<body>

<div class="cv-container">

<div class="info_cont">

    <div class="profile_cont">
        <div class="profile_box">
        <img src="../<?php echo $imagePath; ?>" class="profile">
        <div class="profile_text">
            <h1><?php echo $_POST['name'] ?? 'Your Name'; ?></h1>
            <h3><?php echo $_POST['job_title'] ?? 'Your Job Title'; ?></h3>
            <hr>
            <p class="motto"><?php echo $_POST['motto'] ?? 'Your Motto'; ?></p>
        </div>
        </div>
    </div>

    <div class="bars_cont">
    <div class="sidebar">

        <div class="section">
            <h2>CONTACT</h2>
            <p><img src="../assets/css/img/email.png" width="20px" height="20px" style="vertical-align: middle; margin-right: 10px;"><?php echo $_POST['email'] ?? 'youremail@example.com'; ?></p>
            <p><img src="../assets/css/img/phone-call.png" width="20px" height="20px" style="vertical-align: middle; margin-right: 10px;"><?php echo $_POST['phone'] ?? '123-456-7890'; ?></p>
        </div>

        <div class="section">
            <h2>SKILLS</h2>
            <p><?php echo nl2br($_POST['skills'] ?? 'Your Skills'); ?></p>
        </div>

        <div class="section">
            <h2>REFERENCES</h2>
            <p><?php echo $_POST['references'] ?? 'Your References'; ?></p>
        </div>
    </div>

    <div class="main">
        <div class="section">
            <h2><img src="../assets/css/img/user.png" width="30px" height="30px" style="vertical-align: middle; margin-right: 10px;">PROFESSIONAL SUMMARY</h2>
            <p><?php echo $_POST['summary'] ?? 'Your Professional Summary'; ?></p>
        </div>

         <div class="section">
            <h2><img src="../assets/css/img/verified.png" width="30px" height="30px" style="vertical-align: middle; margin-right: 10px;">CERTIFICATIONS</h2>
            <p><?php echo nl2br($_POST['certifications'] ?? 'Your Certifications'); ?></p>
        </div>

        <div class="section">
            <h2><img src="../assets/css/img/bag.png" width="30px" height="30px" style="vertical-align: middle; margin-right: 10px;">WORK EXPERIENCE</h2>
            <p><?php echo nl2br($_POST['work_experience'] ?? 'Your Work Experience'); ?></p>
        </div>

        <div class="section">
            <h2><img src="../assets/css/img/mortarboard.png" width="30px" height="30px" style="vertical-align: middle; margin-right: 10px;">EDUCATION</h2>
            <p><?php echo $_POST['education'] ?? 'Your Education Details'; ?></p>
        </div>
    </div>

</div>

</div>

<div class="cv-actions">
    <button onclick="downloadPDF()" class="download-btn pdf-btn">Download PDF</button>
    <button onclick="downloadPNG()" class="download-btn png-btn">Download PNG</button>
    <button onclick="window.location.href='../index.php'" class="back-btn">
        New CV
    </button>
</div>

<script>
function downloadPNG() {
    const cv = document.querySelector(".cv-container");

    html2canvas(cv, {
        scale: 2,
        useCORS: true
    }).then(canvas => {
        const link = document.createElement("a");
        link.download = "infographic_cv.png";
        link.href = canvas.toDataURL("image/png");
        link.click();
    });
}

function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const cv = document.querySelector(".cv-container");

    html2canvas(cv, {
        scale: 2,
        useCORS: true
    }).then(canvas => {
        const imgData = canvas.toDataURL("image/png");

        const pdf = new jsPDF("p", "mm", "a4");
        const imgWidth = 210;
        const imgHeight = (canvas.height * imgWidth) / canvas.width;

        pdf.addImage(imgData, "PNG", 0, 0, imgWidth, imgHeight);
        pdf.save("infographic_cv.pdf");
    });
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

</body>
</html>