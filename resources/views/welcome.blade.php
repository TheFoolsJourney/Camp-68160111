<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ชิษณุชา พิมพ์ทอง (ซูกัส) - แนะนำตัว</title>
    <!-- นำเข้าฟอนต์ Prompt จาก Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;

            /* โทนสีสดใส */
            --accent-blue: #38bdf8;
            --accent-yellow: #fbbf24;
            --accent-coral: #fb7185;
            --accent-mint: #34d399;
            --accent-purple: #a78bfa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Prompt', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem;
            position: relative;
            overflow-x: hidden;
        }

        /* วงกลมสีพาสเทลสดใสเบลอๆ ด้านหลังเพิ่มลูกเล่นมินิมอล */
        .bg-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.45;
        }

        .blob-1 {
            width: 300px;
            height: 300px;
            background: var(--accent-yellow);
            top: -80px;
            left: -80px;
        }

        .blob-2 {
            width: 350px;
            height: 350px;
            background: var(--accent-blue);
            bottom: -100px;
            right: -80px;
        }

        .blob-3 {
            width: 250px;
            height: 250px;
            background: var(--accent-coral);
            top: 40%;
            left: 60%;
            opacity: 0.25;
        }

        /* การ์ดหลัก */
        .container {
            width: 100%;
            max-width: 640px;
            background: var(--card-bg);
            border-radius: 28px;
            padding: 2.5rem 2rem;
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.8);
            animation: fadeInUp 0.7s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ส่วนหัวโปรไฟล์ */
        .profile-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .avatar-wrapper {
            width: 112px;
            height: 112px;
            margin: 0 auto 1.25rem;
            border-radius: 50%;
            padding: 4px;
            background: linear-gradient(135deg, var(--accent-yellow), var(--accent-coral), var(--accent-blue));
            box-shadow: 0 10px 20px -5px rgba(251, 113, 133, 0.25);
        }

        .avatar {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background-color: #fff;
            object-fit: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .role-badge {
            display: inline-block;
            background: #e0f2fe;
            color: #0284c7;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 0.3rem 1rem;
            border-radius: 999px;
            margin-bottom: 0.75rem;
        }

        h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.3;
        }

        .nickname {
            color: #f59e0b;
        }

        .tagline {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-top: 0.4rem;
        }

        /* หัวข้อย่อย */
        .section-title {
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* กล่องแนะนำตัว (Bio) */
        .bio-box {
            background: #f8fafc;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
            line-height: 1.75;
            font-size: 0.98rem;
            color: #334155;
        }

        .highlight {
            font-weight: 600;
            color: var(--text-main);
            background: linear-gradient(120deg, rgba(251, 191, 36, 0.35) 0%, rgba(251, 191, 36, 0.35) 100%);
            padding: 0 4px;
            border-radius: 4px;
        }

        /* แท็กความสนใจและจุดเด่น */
        .interests-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 0.85rem;
            margin-bottom: 2.25rem;
        }

        .interest-card {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.95rem 1.1rem;
            border-radius: 16px;
            background: #ffffff;
            border: 1px solid var(--border-color);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .interest-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.08);
        }

        .icon-box {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .bg-yellow {
            background: #fef3c7;
        }

        .bg-blue {
            background: #e0f2fe;
        }

        .bg-mint {
            background: #d1fae5;
        }

        .bg-coral {
            background: #ffe4e6;
        }

        .interest-text h3 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-main);
        }

        .interest-text p {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* ปุ่มช่องทางการติดต่อ */
        .contact-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }

        .contact-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            padding: 0.85rem 1rem;
            border-radius: 14px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            border: 1px solid var(--border-color);
            background: #ffffff;
            color: var(--text-main);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .contact-btn:hover {
            transform: translateY(-2px);
        }

        .btn-email:hover {
            background: #fef3c7;
            border-color: #fbbf24;
            color: #b45309;
        }

        .btn-ig:hover {
            background: #ffe4e6;
            border-color: #fb7185;
            color: #be123c;
        }

        .btn-fb:hover {
            background: #e0f2fe;
            border-color: #38bdf8;
            color: #0369a1;
        }

        .btn-line:hover {
            background: #d1fae5;
            border-color: #34d399;
            color: #047857;
        }

        /* แจ้งเตือนเมื่อกดคัดลอก */
        .toast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: #1e293b;
            color: #ffffff;
            padding: 0.75rem 1.5rem;
            border-radius: 999px;
            font-size: 0.88rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 100;
        }

        .toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        /* รองรับหน้าจอมือถือ */
        @media (max-width: 520px) {
            .container {
                padding: 2rem 1.25rem;
            }

            h1 {
                font-size: 1.45rem;
            }

            .contact-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- พื้นหลังสีพาสเทลสดใส -->
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>
    <div class="bg-blob blob-3"></div>

    <main class="container">
        <!-- ส่วนหัวโปรไฟล์ -->
        <header class="profile-header">
            <div class="avatar-wrapper">
                <div class="avatar">
                    <!-- หากต้องการใส่รูปโปรไฟล์ตัวเอง ให้ลบบรรทัด <svg> ด้านล่าง แล้วเปิดใช้แท็ก <img> แทน -->
                    <!-- <img src="your-photo.jpg" alt="ซูกัส" style="width:100%; height:100%; object-fit:cover;"> -->
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#64748b"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </div>
            </div>

            <span class="role-badge">🎓 นักศึกษา</span>
            <h1>ชิษณุชา พิมพ์ทอง <span class="nickname">(ซูกัส)</span></h1>
            <p class="tagline">รักการใช้ชีวิต • ช่างสังเกต • สนใจโลกธุรกิจ</p>
        </header>

        <!-- แนะนำตัวแบบย่อ -->
        <section>
            <h2 class="section-title">✨ เกี่ยวกับผม</h2>
            <div class="bio-box">
                สวัสดีครับ ผมชื่อ <strong>ซูกัส</strong>
                เป็นนักศึกษาที่เชื่อว่าการใช้ชีวิตให้สนุกและมีความหมายเป็นเรื่องสำคัญ เวลาว่างผมชอบผ่อนคลายด้วยการ<span
                    class="highlight">เล่นเปียโน</span>และ<span class="highlight">อ่านหนังสือ</span>เพื่อเปิดมุมมองใหม่ๆ
                อยู่เสมอ
                <br><br>
                นอกจากนี้ ผมเป็นคนชอบสังเกตสิ่งรอบตัวและหลงใหลในเรื่อง<span class="highlight">การทำธุรกิจ</span>
                โดยมีเป้าหมายชัดเจนในอนาคตคือการสร้าง <span class="highlight">Passive Income</span> ให้เติบโต
                เพื่ออิสรภาพในการใช้ชีวิตครับ
            </div>
        </section>

        <!-- ทักษะและความสนใจ -->
        <section>
            <h2 class="section-title">🚀 ความสนใจ & จุดเด่น</h2>
            <div class="interests-grid">
                <div class="interest-card">
                    <div class="icon-box bg-yellow">📈</div>
                    <div class="interest-text">
                        <h3>ธุรกิจ & Passive Income</h3>
                        <p>สนใจการสร้างรายได้และโอกาสทางธุรกิจ</p>
                    </div>
                </div>

                <div class="interest-card">
                    <div class="icon-box bg-mint">👀</div>
                    <div class="interest-text">
                        <h3>ช่างสังเกตสิ่งรอบตัว</h3>
                        <p>ชอบวิเคราะห์และเก็บรายละเอียดรอบข้าง</p>
                    </div>
                </div>

                <div class="interest-card">
                    <div class="icon-box bg-blue">🎹</div>
                    <div class="interest-text">
                        <h3>เล่นเปียโน</h3>
                        <p>พักผ่อนและสร้างสมาธิผ่านเสียงดนตรี</p>
                    </div>
                </div>

                <div class="interest-card">
                    <div class="icon-box bg-coral">📚</div>
                    <div class="interest-text">
                        <h3>อ่านหนังสือ & ใช้ชีวิต</h3>
                        <p>เติมความรู้และเอ็นจอยกับทุกวัน</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ช่องทางการติดต่อ -->
        <section>
            <h2 class="section-title">📬 ช่องทางการติดต่อ</h2>
            <div class="contact-list">
                <a href="mailto:guspimtong@hotmail.com" class="contact-btn btn-email">
                    <span>✉️</span> Email
                </a>

                <a href="https://www.instagram.com/sugus_sadboy" target="_blank" rel="noopener noreferrer"
                    class="contact-btn btn-ig">
                    <span>📸</span> IG: sugus_sadboy
                </a>

                <!-- เปลี่ยน href ด้านล่างเป็น URL โปรไฟล์ Facebook ของคุณจริง ๆ -->
                <a href="https://www.facebook.com/YOUR_FACEBOOK_PROFILE" target="_blank" rel="noopener noreferrer"
                    class="contact-btn btn-fb">
                    <span>📘</span> FB: Gus Pimthong
                </a>

                <button type="button" class="contact-btn btn-line"
                    onclick="copyText('0863400884', 'คัดลอกเบอร์ Line (0863400884) เรียบร้อยแล้ว!')">
                    <span>💬</span> Line: 0863400884
                </button>
            </div>
        </section>
    </main>

    <!-- กล่องแจ้งเตือน -->
    <div id="toast" class="toast">คัดลอกข้อมูลเรียบร้อยแล้ว!</div>

    <script>
        function copyText(text, message) {
            navigator.clipboard.writeText(text).then(() => {
                const toast = document.getElementById('toast');
                toast.textContent = message;
                toast.classList.add('show');
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 2800);
            });
        }
    </script>
</body>

</html>
