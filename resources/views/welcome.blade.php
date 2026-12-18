<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - รัชชานนท์ เฉยทุม</title>
    <!-- ฟอนต์น่ารักๆ อ่านง่ายจาก Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Sarabun:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #ffeef4;
            /* พื้นหลังลายตารางสีชมพูอ่อนแบบในรูป */
            background-image:
                linear-gradient(to right, rgba(255, 182, 193, 0.35) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 182, 193, 0.35) 1px, transparent 1px);
            background-size: 40px 40px;
            color: #333;
            padding: 30px 15px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
        }

        /* กระดาษ Portfolio ตรงกลาง */
        .page {
            width: 100%;
            max-width: 850px;
            background-color: #fffaf0;
            background-image:
                linear-gradient(to right, rgba(255, 192, 203, 0.35) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 192, 203, 0.35) 1px, transparent 1px);
            background-size: 35px 35px;
            padding: 35px;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        /* ของตกแต่งมุมซ้ายบน (โค้งสีม่วง) */
        .deco-top-left {
            position: absolute;
            top: -50px;
            left: -50px;
            width: 150px;
            height: 150px;
            border: 22px solid #7c4dff;
            border-radius: 50%;
            pointer-events: none;
        }

        /* ของตกแต่งจุดส้มมุมขวาบน */
        .deco-dots {
            position: absolute;
            top: 15px;
            right: 25px;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
        }
        .deco-dots span {
            width: 10px;
            height: 10px;
            border: 2.5px solid #222;
            background: #ff8a50;
            border-radius: 50%;
        }

        /* ส่วนหัว (ป้าย PORTFOLIO + รูปโปรไฟล์) */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
            flex-wrap: wrap;
            gap: 20px;
        }

        .title-badge {
            background-color: #ff8ab5;
            color: #3d3d3d;
            font-family: 'Fredoka', sans-serif;
            font-size: 46px;
            letter-spacing: 2px;
            padding: 12px 32px;
            border-radius: 18px;
            box-shadow: 4px 4px 0px #ff5c93;
            display: inline-block;
        }

        .sub-name {
            margin-top: 10px;
            font-size: 18px;
            font-weight: 700;
            color: #444;
            padding-left: 8px;
        }

        .profile-pic {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            border: 4px solid #7c4dff;
            background-color: #ffffff;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 15px rgba(124, 77, 255, 0.2);
        }

        .profile-pic img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ตารางแบ่ง 2 คอลัมน์ */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            position: relative;
            z-index: 2;
        }

        .col {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        /* สไตล์การ์ดเงา 3 มิติแบบในรูป */
        .card {
            background-color: #fff8f5;
            border-radius: 22px;
            padding: 22px 24px;
            position: relative;
        }

        /* สีขอบและเงาแต่ละกล่อง */
        .card-education {
            border: 2.5px solid #c98a73;
            box-shadow: 6px 6px 0px #111111;
        }

        .card-about {
            border: 2.5px solid #e0c3fc;
            box-shadow: 6px 6px 0px #8c52ff;
        }

        .card-skills {
            border: 2.5px solid #f4a261;
            box-shadow: 6px 6px 0px #f6bd60;
        }

        .card-experience {
            border: 2.5px solid #f4978e;
            box-shadow: 6px 6px 0px #ff7b61;
        }

        .card-contact {
            border: 2.5px solid #111111;
            box-shadow: 6px 6px 0px #ff70a6;
        }

        .card h2 {
            font-family: 'Fredoka', 'Sarabun', sans-serif;
            color: #c98a73;
            font-size: 20px;
            letter-spacing: 1px;
            margin-bottom: 14px;
            text-transform: uppercase;
        }

        .edu-item, .exp-item {
            margin-bottom: 12px;
        }
        .edu-item:last-child, .exp-item:last-child {
            margin-bottom: 0;
        }
        .year {
            font-weight: 700;
            color: #222;
            font-size: 15px;
        }
        .detail {
            font-size: 14px;
            color: #555;
        }

        /* HARD SKILLS (แถบเปอร์เซ็นต์) */
        .skill-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        .skill-icon {
            width: 34px;
            height: 34px;
            background: #1e293b;
            color: #fff;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            flex-shrink: 0;
        }
        .progress-bg {
            flex: 1;
            height: 10px;
            background-color: #ece4db;
            border-radius: 10px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background-color: #5c7cfa;
            border-radius: 10px;
        }
        .percent-text {
            font-size: 13px;
            font-weight: 700;
            color: #555;
            width: 36px;
            text-align: right;
        }

        /* SOFT SKILLS (วงกลมเปอร์เซ็นต์) */
        .soft-row {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }
        .circle-wrap {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            color: #333;
            flex-shrink: 0;
        }
        /* ทำวงแหวนเปอร์เซ็นต์ด้วย CSS */
        .c-100 { background: radial-gradient(closest-side, #fff8f5 76%, transparent 77% 100%), conic-gradient(#e07a5f 100%, #ece4db 0); }
        .c-80  { background: radial-gradient(closest-side, #fff8f5 76%, transparent 77% 100%), conic-gradient(#e07a5f 80%, #ece4db 0); }
        .c-75  { background: radial-gradient(closest-side, #fff8f5 76%, transparent 77% 100%), conic-gradient(#e07a5f 75%, #ece4db 0); }

        /* CONTACT (ไอคอนกลมสีฟ้า) */
        .contact-item {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }
        .contact-item:last-child {
            margin-bottom: 0;
        }
        .contact-icon {
            width: 38px;
            height: 38px;
            background-color: #6c8ebf;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        /* มือถือจะเรียงเป็น 1 คอลัมน์อัตโนมัติ */
        @media (max-width: 700px) {
            .grid {
                grid-template-columns: 1fr;
            }
            .header {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <div class="page">
        <!-- ของตกแต่งมุมซ้ายบนและจุดส้มขวาบน -->
        <div class="deco-top-left"></div>
        <div class="deco-dots">
            <span></span><span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span><span></span>
        </div>

        <!-- ส่วนหัว: ป้าย PORTFOLIO และรูปโปรไฟล์ -->
        <header class="header">
            <div>
                <div class="title-badge">PORTFOLIO</div>
                <div class="sub-name">รัชชานนท์ เฉยทุม (นักศึกษาชั้นปีที่ 2)</div>
            </div>
            <div class="profile-pic">
                <!-- เปลี่ยน src="profile.jpg" เป็นชื่อไฟล์รูปของคุณ (วางรูปไว้ในโฟลเดอร์ public/) -->
                <img src="https://via.placeholder.com/200/e0c3fc/4a148c?text=My+Photo" alt="รูปโปรไฟล์ รัชชานนท์ เฉยทุม">
            </div>
        </header>

        <!-- เนื้อหา 2 คอลัมน์ -->
        <div class="grid">

            <!-- คอลัมน์ซ้าย -->
            <div class="col">

                <!-- 1. การศึกษา -->
                <section class="card card-education">
                    <h2>EDUCATION</h2>
                    <div class="edu-item">
                        <div class="year">2025 - PRESENT</div>
                        <div class="detail"><strong>ปริญญาตรี (กำลังศึกษาชั้นปีที่ 2)</strong></div>
                        <div class="detail">คณะวิทยาการสารสนเทศ/สาขาวิศวกรรมซอฟต์แวร์</div>
                    </div>
                    <div class="edu-item">
                        <div class="year">2022 - 2024</div>
                        <div class="detail"><strong>มัธยมศึกษาตอนปลาย</strong></div>
                        <div class="detail">โรงเรียนบางปะอิน"ราชานุเคราะห์๑"</div>
                    </div>
                </section>

                <!-- 2. ทักษะ (Hard & Soft Skills) -->
                <section class="card card-skills">
                    <h2>HARD SKILLS</h2>

                    <div class="skill-row">
                        <div class="skill-icon">HTML</div>
                        <div class="progress-bg"><div class="progress-fill" style="width: 90%;"></div></div>
                        <div class="percent-text">90%</div>
                    </div>
                    <div class="skill-row">
                        <div class="skill-icon">CSS</div>
                        <div class="progress-bg"><div class="progress-fill" style="width: 80%;"></div></div>
                        <div class="percent-text">80%</div>
                    </div>
                    <div class="skill-row">
                        <div class="skill-icon">PHP</div>
                        <div class="progress-bg"><div class="progress-fill" style="width: 70%;"></div></div>
                        <div class="percent-text">70%</div>
                    </div>
                    <div class="skill-row">
                        <div class="skill-icon">SQL</div>
                        <div class="progress-bg"><div class="progress-fill" style="width: 70%;"></div></div>
                        <div class="percent-text">70%</div>
                    </div>
                    <div class="skill-row">
                        <div class="skill-icon">GIT</div>
                        <div class="progress-bg"><div class="progress-fill" style="width: 75%;"></div></div>
                        <div class="percent-text">75%</div>
                    </div>

                    <h2 style="margin-top: 25px;">SOFT SKILLS</h2>

                    <div class="soft-row">
                        <div class="circle-wrap c-80">80%</div>
                        <div>Communication</div>
                    </div>
                    <div class="soft-row">
                        <div class="circle-wrap c-100">100%</div>
                        <div>Responsibility</div>
                    </div>
                    <div class="soft-row">
                        <div class="circle-wrap c-75">75%</div>
                        <div>Creative</div>
                    </div>
                    <div class="soft-row">
                        <div class="circle-wrap c-100">100%</div>
                        <div>Teamwork</div>
                    </div>
                </section>

            </div>

            <!-- คอลัมน์ขวา -->
            <div class="col">

                <!-- 3. เกี่ยวกับฉัน -->
                <section class="card card-about">
                    <h2>ABOUT ME</h2>
                    <p class="detail" style="line-height: 1.7;">
                        สวัสดีครับ ผมนายรัชชานนท์ เฉยทุม นักศึกษาชั้นปีที่ 2
                        มีความสนใจในการพัฒนาเว็บไซต์ทั้งฝั่ง Frontend และ Backend
                        กำลังพัฒนาทักษะด้าน HTML, CSS, PHP, Laravel และ MySQL
                        เพื่อเตรียมพร้อมสำหรับการทำงานจริงครับ
                    </p>
                </section>

                <!-- 4. ประสบการณ์ / ผลงาน -->
                <section class="card card-experience">
                    <h2>EXPERIENCE</h2>
                    <div class="exp-item">
                        <div class="year">2026 - PRESENT</div>
                        <div class="detail"><em>โปรเจกต์เว็บ Portfolio ด้วย Laravel</em></div>
                    </div>
                    <div class="exp-item">
                        <div class="year">2025 - 2026</div>
                        <div class="detail"><em>โปรเจกต์ระบบจัดการข้อมูลในรายวิชา</em></div>
                    </div>
                    <div class="exp-item">
                        <div class="year">2025</div>
                        <div class="detail"><em>งานกลุ่มพัฒนาเว็บไซต์ด้วย Git & GitHub</em></div>
                    </div>
                </section>

                <!-- 5. ข้อมูลติดต่อ -->
                <section class="card card-contact">
                    <h2>CONTACT</h2>
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div class="detail">063-750-6953</div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">✉️</div>
                        <div class="detail">phonenim2388@gmail.com</div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div class="detail">ชลบุรี, ประเทศไทย</div>
                    </div>
                </section>

            </div>

        </div>
    </div>

</body>
</html>
