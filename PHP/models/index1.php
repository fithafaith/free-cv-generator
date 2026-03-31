<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Traditional CV</title>
    <link rel="stylesheet" href="../assets/css/style1.css?v=123">
</head>

<body>

<div class="cv-container">

    <h1><?php echo $_POST['name'] ?? 'Your Name'; ?></h1>
    <h2><?php echo $_POST['job_title'] ?? 'Your Job Title'; ?></h2>
    <p><em><?php echo $_POST['motto'] ?? 'Your Motto'; ?></em></p>

    <hr>

    <p><strong>Email:</strong> <?php echo $_POST['email'] ?? 'youremail@example.com'; ?></p>

    <p><strong>Phone:</strong> <?php echo $_POST['phone'] ?? '123-456-7890'; ?></p>

    <hr>

    <h2>Professional Summary</h2>
    <p><?php echo $_POST['summary'] ?? 'Your Professional Summary'; ?></p>

    <hr>

    <h2>Work Experience</h2>
    <p><?php echo $_POST['work_experience'] ?? 'Your Work Experience'; ?></p>

    <hr>

    <h2>Education</h2>
    <p><?php echo $_POST['education'] ?? 'Your Education Details'; ?></p>

    <hr>

    <h2>Skills</h2>
    <p><?php echo $_POST['skills'] ?? 'Your Skills'; ?></p>

    <hr>

    <h2>Certifications</h2>
    <p><?php echo $_POST['certifications'] ?? 'Your Certifications'; ?></p>

    <hr>

    <h2>References</h2>
    <p><?php echo $_POST['references'] ?? 'Your References'; ?></p>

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
        link.download = "traditional_cv.png";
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
        pdf.save("traditional_cv.pdf");
    });
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

</body>
</html>