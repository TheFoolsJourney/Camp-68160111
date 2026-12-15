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
