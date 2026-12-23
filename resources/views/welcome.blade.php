<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Workshop #HTML - FORM</title>
    <link rel="stylesheet" href="{{ asset('assets/mystyle.css') }}">
</head>

<body>
    <h1>Workshop #HTML - FORM</h1>

    <form>
        <table>
            <tr>
                <td><label for="fname">ชื่อ</label></td>
                <td><input type="text" id="fname" name="fname"></td>
            </tr>
            <tr>
                <td><label for="lname">สกุล</label></td>
                <td><input type="text" id="lname" name="lname"></td>
            </tr>
            <tr>
                <td><label for="birthday">วัน/เดือน/ปีเกิด</label></td>
                <td><input type="date" id="birthday" name="birthday"></td>
            </tr>
            <tr>
                <td><label for="age">อายุ</label></td>
                <td><input type="number" id="age" name="age"></td>
            </tr>
            <tr>
                <td>เพศ</td>
                <td style="padding-top: 14px;">
                    <input type="radio" id="male" name="gender" value="ชาย">
                    <label for="male">ชาย</label>
                    <input type="radio" id="female" name="gender" value="หญิง" style="margin-left: 12px;">
                    <label for="female">หญิง</label>
                </td>
            </tr>
            <tr>
                <td><label for="photo">รูป</label></td>
                <td style="padding-top: 14px;"><input type="file" id="photo" name="photo"></td>
            </tr>
            <tr>
                <td><label for="address">ที่อยู่</label></td>
                <td><textarea id="address" name="address" rows="4"></textarea></td>
            </tr>
            <tr>
                <td><label for="color">สีที่ชอบ</label></td>
                <td>
                    <select id="color" name="color">
                        <option value="red">สีแดง</option>
                        <option value="blue">สีน้ำเงิน</option>
                        <option value="green">สีเขียว</option>
                        <option value="yellow">สีเหลือง</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td style="padding-top: 14px;">
                    <input type="radio" id="music1" name="music" value="เพื่อชีวิต">
                    <label for="music1">เพื่อชีวิต</label>
                    <input type="radio" id="music2" name="music" value="ลูกทุ่ง" style="margin-left: 8px;">
                    <label for="music2">ลูกทุ่ง</label>
                    <input type="radio" id="music3" name="music" value="อื่นๆ" style="margin-left: 8px;">
                    <label for="music3">อื่นๆ</label>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 16px;">
                    <input type="checkbox" id="consent" name="consent">
                    <label for="consent">ยินยอมให้เก็บข้อมูล</label>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="button-group">
                    <input type="reset" value="Reset">
                    <input type="submit" value="Submit">
                </td>
            </tr>
        </table>
    </form>
</body>

</html>
