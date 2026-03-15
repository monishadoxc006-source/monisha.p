<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skillora | Learn Smart Skills</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --midnight: #001f3f; 
            --electric: #0074D9; 
            --arctic: #ffffff;    
            --glass: rgba(255, 255, 255, 0.05);
            --highlight: #f1c40f; /* Gold for highlighting */
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--midnight);
            background-image: radial-gradient(circle at 50% -20%, #003366, var(--midnight) 80%);
            color: var(--arctic);
            margin: 0;
            scroll-behavior: smooth;
        }

        /* Centered Branding Header */
        .header-main {
            text-align: center;
            padding: 60px 20px 20px;
        }
        .main-logo {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 5.5rem; 
            font-weight: 700; 
            letter-spacing: -2px;
            color: var(--arctic); 
            text-transform: uppercase; 
            margin: 0;
        }
        .tagline { 
            color: var(--electric); 
            font-weight: 700; 
            letter-spacing: 4px; 
            margin: 10px 0 30px; 
            text-transform: uppercase; 
            font-size: 0.9rem; 
        }

        /* Navigation Menu - Clean & Simple under the tagline */
        .sub-nav {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 40px;
        }
        .sub-nav a {
            color: var(--arctic);
            text-decoration: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding-bottom: 5px;
            border-bottom: 2px solid transparent;
            transition: 0.3s;
        }
        .sub-nav a:hover {
            color: var(--electric);
            border-bottom: 2px solid var(--electric);
        }

        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }

        section { padding: 80px 0; }
        .section-title { font-family: 'Space Grotesk'; font-size: 2.8rem; text-align: center; margin-bottom: 40px; }

        /* Popular Skills Grid */
        .skills-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; }
        .skill-box {
            background: var(--glass);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 40px;
            text-align: center;
            cursor: pointer;
            transition: 0.4s;
        }
        .skill-box:hover { background: var(--arctic); color: var(--midnight); transform: translateY(-10px); }

        /* Internship Tabs */
        .tabs { display: flex; justify-content: center; gap: 10px; margin-bottom: 50px; }
        .tab-btn {
            background: transparent; border: 1px solid var(--electric);
            color: var(--arctic); padding: 12px 30px; cursor: pointer;
            font-weight: 600; text-transform: uppercase;
        }
        .tab-btn.active { background: var(--electric); }

        .intern-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .intern-card {
            background: var(--glass); border-left: 6px solid var(--electric);
            padding: 35px; display: none; cursor: pointer;
        }
        .intern-card.show { display: block; animation: fadeInUp 0.5s ease; }

        /* Highlighted Registration Portal */
        .highlight-box {
            background: var(--arctic);
            color: var(--midnight);
            padding: 60px;
            max-width: 600px;
            margin: 0 auto;
            border-radius: 8px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            border-top: 10px solid var(--highlight); /* Highlighting color */
        }
        .reg-form input, .reg-form select {
            width: 100%; padding: 15px; margin-bottom: 20px;
            border: 1px solid #ccc; background: #f9f9f9; font-size: 1rem;
        }
        .reg-btn {
            width: 100%; padding: 18px; background: var(--midnight);
            color: white; border: none; font-weight: 700; text-transform: uppercase; cursor: pointer;
            transition: 0.3s;
        }
        .reg-btn:hover { background: var(--electric); }

        /* Modal Details */
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); backdrop-filter: blur(10px); }
        .modal-content { background: var(--arctic); color: var(--midnight); margin: 8% auto; padding: 50px; width: 90%; max-width: 500px; position: relative; }
        .close { position: absolute; right: 20px; top: 10px; font-size: 35px; cursor: pointer; }
        .detail-row { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #eee; font-weight: 600; }
        .detail-label { color: var(--electric); text-transform: uppercase; font-size: 0.8rem; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<header class="header-main" data-aos="zoom-in">
    <h1 class="main-logo">SKILLORA</h1>
    <div class="tagline">Eco-Friendly & Budget Skills for Students</div>
    
    <nav class="sub-nav">
        <a href="#skills">Skills</a>
        <a href="#internships">Internships</a>
        <a href="#register">Registration</a>
    </nav>
</header>

<div class="container">
    
    <section id="skills" data-aos="fade-up">
        <h2 class="section-title">Popular Skills</h2>
        <div class="skills-grid">
            <div class="skill-box" onclick="openModal('Digital Marketing', '₹3000', '4 Weeks', '10 AM - 12 PM', 'Mon to Fri')">
                <h3>Digital Marketing</h3>
                <p>Learn SEO & Global Branding.</p>
            </div>
            <div class="skill-box" onclick="openModal('Web Design', '₹4500', '6 Weeks', '2 PM - 4 PM', 'Mon to Fri')">
                <h3>Web Design</h3>
                <p>Create Responsive UI/UX.</p>
            </div>
            <div class="skill-box" onclick="openModal('Content Writing', '₹2500', '3 Weeks', '9 AM - 11 AM', 'Mon to Fri')">
                <h3>Content Writing</h3>
                <p>Professional Copywriting.</p>
            </div>
            <div class="skill-box" onclick="openModal('Graphic Design', '₹3500', '5 Weeks', '4 PM - 6 PM', 'Mon to Fri')">
                <h3>Graphic Design</h3>
                <p>Modern Visual Brand Arts.</p>
            </div>
        </div>
    </section>

    <section id="internships" data-aos="fade-up">
        <h2 class="section-title">Internship Portal</h2>
        <div class="tabs">
            <button class="tab-btn active" onclick="filterDept('BCA')">BCA</button>
            <button class="tab-btn" onclick="filterDept('BCOM')">B.Com</button>
            <button class="tab-btn" onclick="filterDept('BBA')">BBA</button>
        </div>
        <div class="intern-grid">
            <div class="intern-card show BCA" onclick="openModal('Web Development', '₹5000', '8 Weeks', '10 AM - 1 PM', 'Mon to Fri')">
                <h3>Web Development</h3>
                <p>Full-stack Enterprise Training.</p>
            </div>
            <div class="intern-card show BCA" onclick="openModal('Data Analytics', '₹4000', '8 Weeks', '2 PM - 5 PM', 'Mon to Fri')">
                <h3>Data Analytics</h3>
                <p>Advanced Data Engine Logic.</p>
            </div>
            <div class="intern-card show BCA" onclick="openModal('AI & ML', '₹6000', '10 Weeks', '4 PM - 7 PM', 'Mon to Fri')">
                <h3>AI & Machine Learning</h3>
                <p>Neural Network Systems.</p>
            </div>
            <div class="intern-card BCOM" onclick="openModal('Audit & Tax', '₹3500', '6 Weeks', '10 AM - 1 PM', 'Mon to Fri')">
                <h3>Corporate Auditing</h3>
                <p>Financial Compliance Modules.</p>
            </div>
            <div class="intern-card BBA" onclick="openModal('HR Ops', '₹3000', '5 Weeks', '1 PM - 4 PM', 'Mon to Fri')">
                <h3>HR Operations</h3>
                <p>Employee Lifecycle Strategy.</p>
            </div>
        </div>
    </section>

    <section id="register" data-aos="fade-up">
        <h2 class="section-title">Registration Portal</h2>
        <div class="highlight-box">
            <form method="POST" class="reg-form">
                <input type="text" placeholder="Full Name" required>
                <input type="email" placeholder="Email Address" required>
                <select required>
                    <option value="" disabled selected>Select Your Stream</option>
                    <option>BCA</option>
                    <option>B.Com</option>
                    <option>BBA</option>
                    <option>B.Sc</option>
                </select>
                <select required>
                    <option value="" disabled selected>Choose Course</option>
                    <option>Web Development</option>
                    <option>Data Analytics</option>
                    <option>AI & ML</option>
                    <option>Digital Marketing</option>
                </select>
                <button type="submit" class="reg-btn">Complete Registration</button>
            </form>
        </div>
    </section>

</div>

<div id="infoModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="det-title" style="border-bottom: 3px solid var(--midnight); padding-bottom: 10px; margin-bottom: 20px;">Module Details</h2>
        
        <div class="detail-row"><span class="detail-label">Payment Fees</span><span id="det-price">--</span></div>
        <div class="detail-row"><span class="detail-label">Total Duration</span><span id="det-dur">--</span></div>
        <div class="detail-row"><span class="detail-label">Daily Timing</span><span id="det-time">--</span></div>
        <div class="detail-row"><span class="detail-label">Working Days</span><span id="det-days">--</span></div>

        <button onclick="closeModal()" style="width:100%; padding:15px; background:var(--electric); color:white; border:none; margin-top:20px; cursor:pointer; font-weight:700;">CONFIRM</button>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000 });

    function filterDept(dept) {
        const btns = document.querySelectorAll('.tab-btn');
        btns.forEach(btn => btn.classList.remove('active'));
        if(event) event.target.classList.add('active');

        const cards = document.querySelectorAll('.intern-card');
        cards.forEach(card => {
            if (card.classList.contains(dept)) {
                card.classList.add('show');
            } else {
                card.classList.remove('show');
            }
        });
    }

    function openModal(title, price, duration, time, days) {
        document.getElementById('det-title').innerText = title;
        document.getElementById('det-price').innerText = price;
        document.getElementById('det-dur').innerText = duration;
        document.getElementById('det-time').innerText = time;
        document.getElementById('det-days').innerText = days;
        document.getElementById('infoModal').style.display = "block";
    }

    function closeModal() { document.getElementById('infoModal').style.display = "none"; }
</script>

</body>
</html>