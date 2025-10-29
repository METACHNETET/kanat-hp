<?php
/**
 * Footer - חלק תחתון של האתר
 */
?>
<footer class="site-footer" role="contentinfo">
    <div class="footer-content">
        <div class="footer-section">
            <h3>קנאת - קרן לביטוח נזקי טבע וחקלאות</h3>
            <p>כי לטבע חוקים משלו</p>
        </div>
        
        <div class="footer-section">
            <h4>קישורים מהירים</h4>
            <ul>
                <li><a href="#insurance-branches">ענפי ביטוח</a></li>
                <li><a href="#about">אודות</a></li>
                <li><a href="#whats-new">מה חדש?</a></li>
                <li><a href="#customer-service">שירות לקוחות</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>יצירת קשר</h4>
            <p>טלפון: 1-800-KANAT</p>
            <p>אימייל: info@kanat.co.il</p>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> קנאת - כל הזכויות שמורות</p>
        <p>פותח על ידי: <a href="mailto:D0527181611@GMAIL.COM">דבורה זילברשטיין</a></p>
    </div>
</footer>

<style>
.site-footer {
    background-color: #452A7A;
    color: white;
    padding: 40px 20px 20px;
    margin-top: auto;
}

.footer-content {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-around;
    max-width: 1200px;
    margin: 0 auto;
    gap: 30px;
}

.footer-section {
    flex: 1;
    min-width: 250px;
}

.footer-section h3,
.footer-section h4 {
    color: #0AB285;
    margin-bottom: 15px;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 8px;
}

.footer-section ul li a {
    color: white;
    text-decoration: none;
    transition: color 0.3s;
}

.footer-section ul li a:hover {
    color: #0AB285;
}

.footer-bottom {
    text-align: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
}

.footer-bottom p {
    margin: 5px 0;
    font-size: 14px;
}

.footer-bottom a {
    color: #0AB285;
    text-decoration: none;
}

.footer-bottom a:hover {
    text-decoration: underline;
}
</style>