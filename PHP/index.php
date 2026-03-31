<!DOCTYPE html>
<html>
<head>
    <title>CV Generator</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=DM+Serif+Text:ital@0;1&family=Engagement&family=Jersey+10&family=Pacifico&family=Protest+Strike&family=Sarina&family=Stalinist+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
<div class="container">
<nav class="modern-nav">
    <div class="nav-container">
        <div class="nav-logo">
            <h1>CV Generator</h1>
        </div>
        <div class="nav-links">
            <a href="#home" class="nav-link active"><i class="fas fa-home"></i> Home</a>
            <a href="#templates" class="nav-link"><i class="fas fa-images"></i> Templates</a>
        </div>
    </div>
</nav>

<div class="welcome-box" id="welcomeBox">
    <div class="welcome-content">
        <div class="welcome-text">
            <h1 class="welcome-title">Create Your Own Curriculum Vitae</h1>
            <p class="welcome-subtitle">Choose from the displayed templates and generate professional CVs in seconds. Download as PDF or PNG!</p>
            <button class="cta-button" onclick="scrollToTemplates()">
                <i class="fas fa-arrow-down"></i> Choose Template
            </button>
        </div>
    </div>
</div>

<div class="template-selection" id="templateSection">
    <div class="template-header">
        <h2 class="section-title">Choose Your CV Template</h2>
        <p style="text-align: center; margin: 2rem;">Click on a template to get started</p>
    </div>
    <div class="templates-grid">
        <div class="template-card" data-template="traditional" data-value="template1">
            <div class="template-image traditional-cv">
                <div class="template-overlay">
                    <i class="fas fa-file-alt"></i>
                    <h3>Traditional CV</h3>
                    <p>Classic professional layout</p>
                </div>
            </div>
            <div class="template-footer">
                <h1>Traditional</h1>
                <span class="template-type">Professional</span>
            </div>
        </div>

        <div class="template-card" data-template="infographic" data-value="template2">
            <div class="template-image infographic-cv">
                <div class="template-overlay">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Infographic CV</h3>
                    <p>Modern visual design</p>
                </div>
            </div>
            <div class="template-footer">
                <h1>Infographic</h1>
                <span class="template-type">Creative</span>
            </div>
        </div>
    </div>
</div>

<div class="form-container" id="formContainer">
    <div class="form-wrapper">
        <div class="form-header">
            <h2 id="formTitle">Fill Your CV Information</h2>
            <button class="back-button" onclick="showTemplates()">
                <i class="fas fa-arrow-left"></i> Back to Templates
            </button>
        </div>

        <form id="cvForm" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="template" id="selectedTemplate" value="">
            
            <div class="form-section">
                <h3>Personal Profile</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Name:</label>
                         <textarea name="name" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Job Title:</label>
                         <textarea name="job_title" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Motto:</label>
                         <textarea name="motto" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label id="photoLabel">Photo:</label>
                        <input type="file" id="photo" name="photo" accept="image/*" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Contact & About</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Phone:</label>
                        <input type="text" name="phone" required>
                    </div>
                    <div class="form-group full-width">
                        <label>Professional Summary:</label>
                        <textarea name="summary" rows="4"></textarea>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Qualifications</h3>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Skills:</label>
                        <textarea name="skills" rows="3"></textarea>
                    </div>
                    <div class="form-group full-width">
                        <label>Work Experience:</label>
                        <textarea name="work_experience" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Certifications:</label>
                        <textarea name="certifications" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Education:</label>
                        <textarea name="education" rows="3"></textarea>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>References</h3>
                <div class="form-group full-width">
                    <label>References:</label>
                    <textarea name="references" rows="4"></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" class="generate-btn">
                    <i class="fas fa-rocket"></i> Generate CV
                </button>
            </div>
        </form>
    </div>
</div>

<footer>
    <div class="footer_text">
        <p>&copy; 2026 Free CV Generator. All rights reserved.</p>
    </div>
</footer>

</div>
<script src="assets/js/script.js"></script>

</body>
</html>