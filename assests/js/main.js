/**
 * קנאת - JavaScript ראשי
 * פונקציונליות אינטראקטיבית לאתר
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ========== פונקציות עזר ==========
    
    /**
     * Smooth scrolling לקישורי ניווט
     */
    function initSmoothScrolling() {
        const navLinks = document.querySelectorAll('a[href^="#"]');
        
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }
    
    /**
     * טיפול בכפתור Hero
     */
    function initHeroButton() {
        const heroButton = document.querySelector('.hero-button');
        
        if (heroButton) {
            heroButton.addEventListener('click', function() {
                // אפשר להחליף בפתיחת modal או ניווט לטופס
                alert('ברוכים הבאים לקנאת!\nלפרטים נוספים אנא פנו אלינו בטלפון: 1-800-KANAT');
                
                // דוגמה לניווט לחלק יצירת קשר
                const contactSection = document.querySelector('#customer-service');
                if (contactSection) {
                    contactSection.scrollIntoView({ behavior: 'smooth' });
                }
            });
        }
    }
    
    /**
     * טיפול בבורר שפה
     */
    function initLanguageSelector() {
        const languageButton = document.querySelector('.language-selector');
        
        if (languageButton) {
            languageButton.addEventListener('click', function() {
                // קבלת השפה הנוכחית מה-URL או מתג lang של HTML
                const currentLang = document.documentElement.lang || 'he';
                const newLang = currentLang === 'he' ? 'en' : 'he';
                
                // שמירת המיקום הנוכחי לאחר החלפת השפה
                const currentHash = window.location.hash;
                window.location.href = `?lang=${newLang}${currentHash}`;
            });
        }
    }
    
    /**
     * טיפול בכפתורי חיפוש והתראות
     */
    function initHeaderButtons() {
        // כפתור חיפוש
        const searchButton = document.querySelector('.img-button');
        if (searchButton) {
            searchButton.addEventListener('click', function() {
                alert('פונקציית חיפוש תהיה זמינה בקרוב');
                // כאן ניתן להוסיף פתיחת modal חיפוש
            });
        }
        
        // כפתור התראות
        const notificationButton = document.querySelector('.vector-button');
        if (notificationButton) {
            notificationButton.addEventListener('click', function() {
                alert('אין התראות חדשות');
                // כאן ניתן להוסיף פונקציונליות התראות
            });
        }
        
        // כפתור תפריט המבורגר (למובייל) - רספונסיביות מלאה
        const hamburgerButton = document.querySelector('.hamburger-button');
        const navbar = document.querySelector('.navbar');
        
        if (hamburgerButton && navbar) {
            hamburgerButton.addEventListener('click', function() {
                // החלפת מצב התפריט
                hamburgerButton.classList.toggle('active');
                navbar.classList.toggle('mobile-open');
                
                // מניעת scroll כשהתפריט פתוח
                if (navbar.classList.contains('mobile-open')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = 'auto';
                }
            });
            
            // סגירת התפריט בלחיצה על קישור
            const navLinks = navbar.querySelectorAll('a');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    hamburgerButton.classList.remove('active');
                    navbar.classList.remove('mobile-open');
                    document.body.style.overflow = 'auto';
                });
            });
            
            // סגירת התפריט בלחיצה מחוץ לו
            document.addEventListener('click', function(e) {
                if (!hamburgerButton.contains(e.target) && !navbar.contains(e.target)) {
                    if (navbar.classList.contains('mobile-open')) {
                        hamburgerButton.classList.remove('active');
                        navbar.classList.remove('mobile-open');
                        document.body.style.overflow = 'auto';
                    }
                }
            });
            
            // סגירת התפריט בשינוי גודל מסך
            window.addEventListener('resize', function() {
                if (window.innerWidth > 767) {
                    hamburgerButton.classList.remove('active');
                    navbar.classList.remove('mobile-open');
                    document.body.style.overflow = 'auto';
                }
            });
        }
    }
    
    /**
     * הוספת אפקטים ויזואליים
     */
    function initVisualEffects() {
        // הוספת hover effect לכפתורים
        const buttons = document.querySelectorAll('button, .hero-button');
        
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.transition = 'all 0.3s ease';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // אפקט fade-in לאלמנטים בטעינת הדף
        const heroContent = document.querySelector('.hero-content');
        if (heroContent) {
            heroContent.style.opacity = '0';
            heroContent.style.transform = 'translateY(30px)';
            heroContent.style.transition = 'all 0.8s ease';
            
            setTimeout(() => {
                heroContent.style.opacity = '1';
                heroContent.style.transform = 'translateY(0)';
            }, 300);
        }
    }
    
    /**
     * נגישות - תמיכה בניווט מקלדת
     */
    function initAccessibility() {
        // הוספת focus visible לאלמנטים אינטראקטיביים
        const focusableElements = document.querySelectorAll('button, a, input, select, textarea');
        
        focusableElements.forEach(element => {
            element.addEventListener('focus', function() {
                this.style.outline = '2px solid #0AB285';
                this.style.outlineOffset = '2px';
            });
            
            element.addEventListener('blur', function() {
                this.style.outline = 'none';
            });
        });
        
        // תמיכה בכפתור Enter לפעולות
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.tagName === 'BUTTON') {
                e.target.click();
            }
        });
    }
    
    /**
     * טיפול בטעינת תמונות lazy loading
     */
    function initLazyLoading() {
        const images = document.querySelectorAll('img');
        
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.style.opacity = '0';
                        img.style.transition = 'opacity 0.3s';
                        
                        img.onload = () => {
                            img.style.opacity = '1';
                        };
                        
                        observer.unobserve(img);
                    }
                });
            });
            
            images.forEach(img => {
                imageObserver.observe(img);
            });
        }
    }
    
    // ========== אתחול הפונקציות ==========
    
    initSmoothScrolling();
    initHeroButton();
    initLanguageSelector();
    initHeaderButtons();
    initVisualEffects();
    initAccessibility();
    initLazyLoading();
    
    console.log('🟢 קנאת - האתר נטען בהצלחה!');
});

/**
 * פונקציות גלובליות
 */

// פונקציה לניווט למחלקות ביטוח
function navigateToInsurance(type) {
    console.log(`ניווט לביטוח: ${type}`);
    // כאן ניתן להוסיף לוגיקת ניווט
}

// פונקציה ליצירת קשר
function openContact() {
    console.log('פתיחת טופס יצירת קשר');
    // כאן ניתן להוסיף פתיחת modal או ניווט לדף יצירת קשר
}

// פונקציה להדפסת הדף
function printPage() {
    window.print();
}

// פונקציה לשיתוף באמצעי תקשורת
function shareWebsite(platform) {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('קנאת - קרן לביטוח נזקי טבע וחקלאות');
    
    let shareUrl = '';
    
    switch(platform) {
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
            break;
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${text}`;
            break;
        case 'whatsapp':
            shareUrl = `https://wa.me/?text=${text} ${url}`;
            break;
        default:
            console.log('פלטפורמה לא נתמכת');
            return;
    }
    
    window.open(shareUrl, '_blank');
}