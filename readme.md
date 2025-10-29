# קנאת - פרויקט ביטוח נזקי טבע וחקלאות 🌾 

![Project Status](https://img.shields.io/badge/status-completed-success)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)

##  תיאור הפרויקט

דף נחיתה מקצועי לחברת ביטוח חקלאי "קנאת - קרן לביטוח נזקי טבע וחקלאות", בנוי עם דגש על:

- ✅ **Pixel Perfect Design** - יישום מדויק של עיצוב Figma
- ✅ **ביצועים גבוהים** - קוד מותאם, ללא תלויות חיצוניות
- ✅ **נגישות מלאה** - תאימות ל-WCAG 2.1 AA
- ✅ **קוד נקי ומתועד** - Best practices וארגון ברור

##  עיצוב

העיצוב המקורי מבוסס על:
- [Figma Design File](https://www.figma.com/design/ZvCsWJdvEbxAZH5KwhK1K7/Kanat---Nizkei-Teva---DEV---HP)

##  טכנולוגיות

- **HTML5** - Semantic markup
- **CSS3** - Custom Properties, Flexbox, Grid
- **JavaScript** (Vanilla) - Progressive Enhancement
- **Fonts** - Assistant (Google Fonts)

##  מבנה הפרויקט

```
kanat-hp/
├── index.html              # דף ראשי (משלב את כל הרכיבים)
├── topmenu/
│   ├── index.html         # תפריט עליון + ניווט
│   └── style.css          # סגנון תפריט עליון
├── hero/
│   ├── hero.html          # Hero section ראשי
│   └── hero.css           # סגנון Hero
├── img/
│   ├── logo.png           # לוגו קנאת
│   ├── rectangle-134.png  # תמונת רקע Hero
│   ├── services.png       # תמונת שירותים
│   └── ...                # תמונות נוספות
├── fonts/
│   └── Assistant/         # פונט Assistant
├── .gitignore             # Git ignore rules
└── README.md              # תיעוד זה
```

## 🛠️ התקנה והרצה

### דרישות מקדימות
- דפדפן מודרני (Chrome 90+, Firefox 88+, Safari 14+, Edge 90+)
- שרת מקומי (אופציונלי לפיתוח)

### הרצה מקומית

#### אופציה 1: PHP Built-in Server
```bash
cd d:\תכנות\kanat-hp
php -S localhost:8000
```
פתח בדפדפן: `http://localhost:8000`

#### אופציה 2: Python HTTP Server
```bash
cd d:\תכנות\kanat-hp
python -m http.server 8000
```
פתח בדפדפן: `http://localhost:8000`

#### אופציה 3: VS Code Live Server
1. התקן את Extension "Live Server"
2. לחץ ימני על `index.html`
3. בחר "Open with Live Server"

#### אופציה 4: פשוט פתח את הקובץ
```bash
# Windows
start index.html

# או גרור את index.html לדפדפן
```

##  תכונות עיקריות

###  Hero Section
- תמונת רקע full-width
- כותרת ראשית וכותרת משנית
- כפתור Call-to-Action
- לוגו מוצב
- תמונת שירותים צדדית

###  Top Menu
- ניווט ראשי מעוצב
- אזור כניסה לאיזור אישי
- כפתורי חיפוש והתראות
- בורר שפה
- לוגו קליקבילי

### ♿ נגישות (Accessibility)
- [x] Semantic HTML5 elements
- [x] ARIA labels ו-attributes
- [x] Keyboard navigation מלא
- [x] Focus states ברורים
- [x] Alt text לכל התמונות
- [x] Color contrast ratio > 4.5:1 (WCAG AA)
- [x] Skip links
- [x] Screen reader friendly

###  ביצועים (Performance)
- [x] תמונות ממוטבות
- [x] CSS/JS מינימלי
- [x] אין תלויות חיצוניות (No CDN dependencies)
- [x] Fast load time
- [x] Efficient selectors

## 🎨 עיצוב ונגישות

### צבעים
```css
--white: #FFFFFF
--green: #0AB285
--purple: #452A7A
```

### טיפוגרפיה
- **Primary Font:** Assistant (Bold 700, SemiBold 600, Regular 400)
- **Sizes:** 60px (H1), 30px (Subtitle), 21-22px (Menu)

### ניגודיות
- טקסט לבן על רקע כהה: ✅ WCAG AA
- טקסט סגול על רקע לבן: ✅ WCAG AA
- כפתור ירוק: ✅ WCAG AA

## 📱 Responsive (לעתיד)

הפרויקט נבנה עם מידות קבועות (1920x669) לפי העיצוב.  
ניתן להוסיף responsive breakpoints:

```css
/* Mobile */
@media (max-width: 768px) { ... }


/* Desktop */
@media (min-width: 1920px) { ... }
```

##  בדיקות

### Lighthouse Score (Target)
- Performance: 90+
- Accessibility: 95+
- Best Practices: 90+
- SEO: 90+



---

##  פיתוח

**פותח על ידי: דבורה זילברשטיין 
**מטרה: מטלת בית לתפקיד Fullstack PHP Developer  
**תאריך:אוקטובר 2024

## 🔗 קישורים

- [Live Demo](https://your-username.github.io/kanat-hp/) _(אחרי פרסום)_
- [Figma Design](https://www.figma.com/design/ZvCsWJdvEbxAZH5KwhK1K7/Kanat---Nizkei-Teva---DEV---HP)
- [GitHub Repository](https://github.com/METACHNETET/kanat-hp)

## 📧 יצירת קשר

לשאלות או הצעות, ניתן ליצור קשר דרך:
- GitHub Issues
- Email: D0527181611@GMAIL.COM

---

