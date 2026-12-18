<!DOCTYPE html>
<html>
    <body>
        <table>
            <h1>LOLL</h1>
        </table>
        <h1>Tuckdanai Ruamsub.  </h1>
    </body>
</html>


<html>

<head>
    <title>Workshop#HTML-FORM</title>
    <link rel="stylesheet" href="css/mycss.css"/>
</head>
<body>
    <style>
        h1 {
            color: green;
        }
    </style>
    <form action="#" method="get">
        <table>
            <thead>
                <tr>
                    <th colspan="2">
                        <h1 style="color: rgb(0, 0, 0);">Workshop #HTML-FORM</h1>
                    </th>
                </tr>
            </thead>
            <tr>
                <td>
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
                <td >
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
