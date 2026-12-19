<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop#HTML - FORM</title>
    <link rel="stylesheet" href="CSS/mycss.css" />
    <style>
        h1 {
            color: gold;
        }

        body {
            font-family: "Times New Roman", serif;
            margin: 8px;
            color: #000000;
        }

        .form-row {
            display: flex;
            align-items: flex-start;
            margin-bottom: 6px;
        }

        .label-col {
            width: 115px;
            flex-shrink: 0;
            font-weight: 700;
        }

        .field-col {
            flex: 1;
        }

        .consent-row {
            margin-top: 12px;
            margin-bottom: 24px;
        }

        .btn-row {
            display: flex;
            gap: 185px;
        }
    </style>
</head>

<body>

    <form action="#" method="get">
        <h1>Workshop #HTML - FORM</h1>
        <div class="form-row">
            <label for="fname" class="label-col">ชื่อ</label>
            <div class="field-col">
                <input type="text" id="fname" name="fname">
            </div>
        </div>

        <div class="form-row">
            <label for="lname" class="label-col">สกุล</label>
            <div class="field-col">
                <input type="text" id="lname" name="lname">
            </div>
        </div>

        <div class="form-row">
            <label for="bday" class="label-col">วัน/เดือน/ปีเกิด</label>
            <div class="field-col">
                <input type="date" id="bday" name="bday">
            </div>
        </div>

        <div class="form-row">
            <label for="age" class="label-col">อายุ</label>
            <div class="field-col">
                <input type="text" id="age" name="age">
            </div>
        </div>

        <div class="form-row">
            <span class="label-col">เพศ</span>
            <div class="field-col">
                <label for="gender-male"><input type="radio" id="gender-male" name="gender"
                        value="male">ชาย</label>
                <label for="gender-female"><input type="radio" id="gender-female" name="gender"
                        value="female">หญิง</label>
            </div>
        </div>

        <div class="form-row">
            <label for="photo" class="label-col">รูป</label>
            <div class="field-col">
                <input type="file" id="photo" name="photo">
            </div>
        </div>

        <div class="form-row">
            <label for="address" class="label-col">ที่อยู่</label>
            <div class="field-col">
                <textarea id="address" name="address" rows="6" cols="24"></textarea>
            </div>
        </div>

        <div class="form-row">
            <label for="color" class="label-col">สีที่ชอบ</label>
            <div class="field-col">
                <select id="color" name="color">
                    <option value="red">สีแดง</option>
                    <option value="blue">สีฟ้า</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <span class="label-col">แนวเพลงที่ชอบ</span>
            <div class="field-col">
                <label for="music-life"><input type="radio" id="music-life" name="music"
                        value="life">เพื่อชีวิต</label>
                <label for="music-lukthung"><input type="radio" id="music-lukthung" name="music"
                        value="lukthung">ลูกทุ่ง</label>
                <label for="music-other"><input type="radio" id="music-other" name="music"
                        value="other">อื่นๆ</label>
            </div>
        </div>

        <div class="consent-row">
            <label for="consent">
                <input type="checkbox" id="consent" name="consent" value="yes">
                <strong>ยินยอมให้เก็บข้อมูล</strong>
            </label>
        </div>

        <div class="btn-row">
            <button type="reset">Reset</button>
            <button type="submit">Submit</button>
        </div>
    </form>

</body>

</html>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop#HTML - FORM</title>
    <!-- นำเข้าฟอนต์ภาษาไทย Prompt จาก Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="CSS/mycss.css" />
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Prompt", sans-serif;
            margin: 0;
            min-height: 100vh;
            padding: 24px 16px;
            background-color: #f4f6f9;
            color: #1e293b;
            /* จัดการ์ดฟอร์มให้อยู่กึ่งกลางหน้าจอ */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        form {
            width: 100%;
            max-width: 540px;
            background: #ffffff;
            padding: 28px 32px;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        h1 {
            margin: 0 0 24px 0;
            font-size: 26px;
            font-weight: 700;
            text-align: center;
            color: #d97706;
        }

        .form-row {
            display: flex;
            align-items: flex-start;
            margin-bottom: 14px;
            gap: 12px;
        }

        .label-col {
            width: 130px;
            flex-shrink: 0;
            font-weight: 600;
            font-size: 14px;
            padding-top: 8px;
            color: #334155;
        }

        .field-col {
            flex: 1;
        }

        .field-col input[type="text"],
        .field-col input[type="date"],
        .field-col select,
        .field-col textarea {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field-col input[type="text"]:focus,
        .field-col input[type="date"]:focus,
        .field-col select:focus,
        .field-col textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .field-col textarea {
            resize: vertical;
            min-height: 96px;
        }

        .field-col input[type="file"] {
            font-family: inherit;
            font-size: 13px;
            color: #475569;
            padding-top: 6px;
        }

        .field-col label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-right: 16px;
            padding-top: 8px;
            font-size: 14px;
            cursor: pointer;
        }

        .field-col input[type="radio"] {
            accent-color: #2563eb;
            cursor: pointer;
        }

        .consent-row {
            margin-top: 18px;
            margin-bottom: 24px;
            padding: 12px 14px;
            background-color: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .consent-row label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            cursor: pointer;
        }

        .consent-row input[type="checkbox"] {
            accent-color: #2563eb;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .btn-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
        }

        .btn-row button {
            flex: 1;
            padding: 10px 18px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-row button[type="reset"] {
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .btn-row button[type="reset"]:hover {
            background-color: #e2e8f0;
        }

        .btn-row button[type="submit"] {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
        }

        .btn-row button[type="submit"]:hover {
            background-color: #1d4ed8;
        }

        @media (max-width: 520px) {
            form {
                padding: 20px 18px;
            }

            .form-row {
                flex-direction: column;
                gap: 4px;
            }

            .label-col {
                width: auto;
                padding-top: 0;
            }
        }
    </style>
</head>

<body>

    <form action="#" method="get">
        <h1>Workshop #HTML - FORM</h1>
        <div class="form-row">
            <label for="fname" class="label-col">ชื่อ</label>
            <div class="field-col">
                <input type="text" id="fname" name="fname">
            </div>
        </div>

        <div class="form-row">
            <label for="lname" class="label-col">สกุล</label>
            <div class="field-col">
                <input type="text" id="lname" name="lname">
            </div>
        </div>

        <div class="form-row">
            <label for="bday" class="label-col">วัน/เดือน/ปีเกิด</label>
            <div class="field-col">
                <input type="date" id="bday" name="bday">
            </div>
        </div>

        <div class="form-row">
            <label for="age" class="label-col">อายุ</label>
            <div class="field-col">
                <input type="text" id="age" name="age">
            </div>
        </div>

        <div class="form-row">
            <span class="label-col">เพศ</span>
            <div class="field-col">
                <label for="gender-male"><input type="radio" id="gender-male" name="gender"
                        value="male">ชาย</label>
                <label for="gender-female"><input type="radio" id="gender-female" name="gender"
                        value="female">หญิง</label>
            </div>
        </div>

        <div class="form-row">
            <label for="photo" class="label-col">รูป</label>
            <div class="field-col">
                <input type="file" id="photo" name="photo">
            </div>
        </div>

        <div class="form-row">
            <label for="address" class="label-col">ที่อยู่</label>
            <div class="field-col">
                <textarea id="address" name="address" rows="6" cols="24"></textarea>
            </div>
        </div>

        <div class="form-row">
            <label for="color" class="label-col">สีที่ชอบ</label>
            <div class="field-col">
                <select id="color" name="color">
                    <option value="red">สีแดง</option>
                    <option value="blue">สีฟ้า</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <span class="label-col">แนวเพลงที่ชอบ</span>
            <div class="field-col">
                <label for="music-life"><input type="radio" id="music-life" name="music"
                        value="life">เพื่อชีวิต</label>
                <label for="music-lukthung"><input type="radio" id="music-lukthung" name="music"
                        value="lukthung">ลูกทุ่ง</label>
                <label for="music-other"><input type="radio" id="music-other" name="music"
                        value="other">อื่นๆ</label>
            </div>
        </div>

        <div class="consent-row">
            <label for="consent">
                <input type="checkbox" id="consent" name="consent" value="yes">
                <strong>ยินยอมให้เก็บข้อมูล</strong>
            </label>
        </div>

        <div class="btn-row">
            <button type="reset">Reset</button>
            <button type="submit">Submit</button>
        </div>
    </form>

</body>

</html>
