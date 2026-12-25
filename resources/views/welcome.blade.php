<!DOCTYPE html>
<html>

<head>
    <title>Workshop#HTML-FORM</title>
    <link rel="stylesheet" href="assets/mystyle.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

</head>
<body >
    <form action="#" method="get" class="form-box">
        <table>
            <thead>
                <tr>
                    <th colspan="2">
                        <h1 >Workshop #HTML-FORM</h1>
                    </th>
                </tr>
            </thead>
            <tr>
                <td class="col">
                    ชื่อ
                </td>
                <td>
                    <input type="text" name="fname" />
                </td>
            </tr>
            <tr>
                <td>
                    สกุล
                </td>
                <td>
                    <input type="text" name="lname" />
                </td>
            </tr>
            <tr>
                <td>
                    วัน/เดือน/ปีเกิด
                </td>
                <td>
                    <input type="date" name="dob" />
                </td>
            </tr>
            <tr>
                <td>
                    อายุ
                </td>
                <td>
                    <input type="number" name="age" />
                </td>
            </tr>
            <tr>
                <td>
                    เพศ
                </td>
                <td>
                    <input type="radio" id="radio-m" value="m" name="gender" />
                    <label for="radio-m">ชาย</label>
                    <input type="radio" id="radio-f" value="f" name="gender" />
                    <label for="radio-f">หญิง</label>
                </td>
            </tr>
            <tr>
                <td>
                    รูป
                </td>
                <td>
                    <input type="file" name="picture" />
                </td>
            </tr>
            <tr>
                <td>
                    ที่อยู่
                </td>
                <td>
                    <textarea rows="5"></textarea>
                </td>
            </tr>
            <tr>
                <td>
                    สีที่ชอบ
                </td>
                <td>
                    <select>
                        <option>สีแดง</option>
                        <option>สีน้ำเงิน</option>
                        <option>สีเหลือง</option>
                        <option>สีเขียว</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>
                    แนวเพลงที่ชอบ
                </td>
                <td>
                    <input type="radio" id="radio-s1" value="s1" name="song" />
                    <label for="radio-s1">เพื่อชีวิต</label>
                    <input type="radio" id="radio-s2" value="s2" name="song" />
                    <label for="radio-s2">ลูกทุ่ง</label>
                    <input type="radio" id="radio-s3" value="s3" name="song" />
                    <label for="radio-s3">อื่นๆ</label>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="checkbox" id="checkbox-1" name="consent" />
                    <label for="checkbox-1">ยินยอมให้เก็บข้อมูล</label>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset">
                </td>
                <td>
                    <input type="Submit">
                </td>
            </tr>
        </table>
    </form>
</body>

</html>
