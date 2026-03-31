class CVGenerator {
    constructor() {
        this.selectedTemplate = null;
        this.init();
    }

    init() {
        this.bindEvents();
        this.updateNavLinks();
    }

    bindEvents() {
        document.querySelectorAll('.template-card').forEach(card => {
            card.addEventListener('click', (e) => this.selectTemplate(e.currentTarget));
        });

        document.getElementById('cvForm').addEventListener('submit', (e) => {
            this.handleFormSubmit(e);
        });

        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const targetId = link.getAttribute('href').substring(1);
                this.scrollToSection(targetId);
            });
        });
    }

    selectTemplate(card) {
        document.querySelectorAll('.template-card').forEach(c => {
            c.classList.remove('selected');
        });
        
        card.classList.add('selected');
        this.selectedTemplate = card.dataset.template;
        
        document.getElementById('selectedTemplate').value = card.dataset.template;
        
        const templateName = card.dataset.template === 'traditional' ? 'Traditional' : 'Infographic'; {
            if (card.dataset.template === 'traditional') {
                document.getElementById('photoLabel').style.display = 'none';
                document.getElementById('photo').style.display = 'none';
                document.getElementById('photo').required = false;
            } else if (card.dataset.template === 'infographic') {
                document.getElementById('photoLabel').style.display = 'block';
                document.getElementById('photo').style.display = 'block';
                document.getElementById('photo').required = true;
            }
        }

        document.getElementById('formTitle').textContent = `Fill Your ${templateName} CV Information`;

        document.getElementById('templateSection').style.display = 'none';
        document.getElementById('formContainer').classList.add('active');
        
        document.getElementById('formContainer').scrollIntoView({ behavior: 'smooth' });
    }

    showTemplates() {
        document.getElementById('formContainer').classList.remove('active');
        document.getElementById('templateSection').style.display = 'block';
        document.getElementById('cvPreview').style.display = 'none';
        document.getElementById('welcomeBox').scrollIntoView({ behavior: 'smooth' });
    }

    handleFormSubmit(e) {
        const form = e.target;

        if (this.selectedTemplate === 'traditional') {
            form.action = 'models/index1.php';
        } else if (this.selectedTemplate === 'infographic') {
            form.action = 'models/index2.php';
        }

    }

    scrollToSection(sectionId) {
        if(sectionId === 'home'){
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            return;
        }

        const section = document.getElementById(
            sectionId === 'templates' ? 'templateSection' : 'formContainer'
        );

        if (section) {
            section.scrollIntoView({ behavior: 'smooth' });
        }
    }

    updateNavLinks() {
        const sections = ['welcomeBox', 'templateSection', 'formContainer'];
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(sectionId => {
                const section = document.getElementById(sectionId);
                const sectionTop = section.offsetTop;
                if (scrollY >= sectionTop - 200) {
                    current = sectionId;
                }
            });
            
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current === 'welcomeBox' ? 'home' : 
                                                   current === 'templateSection' ? 'templates' : 'generate'}`) {
                    link.classList.add('active');
                }
            });
        });
    }
}

function scrollToTemplates() {
    document.getElementById('templateSection').scrollIntoView({ behavior: 'smooth' });
}

function showTemplates() {
    cvGenerator.showTemplates();
}

function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    html2canvas(cvContent, {
        scale: 2,
        useCORS: true
    }).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const imgWidth = 210;
        const pageHeight = 295;
        const imgHeight = (canvas.height * imgWidth) / canvas.width;
        let heightLeft = imgHeight;
        
        let position = 0;
        doc.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
        heightLeft -= pageHeight;
        
        while (heightLeft >= 0) {
            position = heightLeft - imgHeight;
            doc.addPage();
            doc.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;
        }
        
        doc.save('my-cv.pdf');
    });
}

function downloadPNG() {
    html2canvas(cvContent, {
        scale: 2,
        useCORS: true
    }).then(canvas => {
        const link = document.createElement('a');
        link.download = 'my-cv.png';
        link.href = canvas.toDataURL();
        link.click();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    window.cvGenerator = new CVGenerator();
});

