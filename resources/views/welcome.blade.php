<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Workshop HTML Form</title>
</head>
<body style="background-color:#ffe5d9; font-family:Tahoma; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0;">

    <div style="background-color:white; padding:30px; border:4px solid #e8491d; border-radius:12px;">
        <h1 style="color:#d63a0f; text-align:center;">Workshop #HTML - FORM</h1>

        <form>
            <table cellpadding="6">
                <tr>
                    <td><label for="firstname">ชื่อ</label></td>
                    <td><input type="text" id="firstname" name="firstname"></td>
                </tr>
                <tr>
                    <td><label for="lastname">สกุล</label></td>
                    <td><input type="text" id="lastname" name="lastname"></td>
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
                    <td>
                        <input type="radio" id="male" name="gender" value="male">
                        <label for="male">ชาย</label>
                        <input type="radio" id="female" name="gender" value="female">
                        <label for="female">หญิง</label>
                    </td>
                </tr>
                <tr>
                    <td><label for="picture">รูป</label></td>
                    <td><input type="file" id="picture" name="picture"></td>
                </tr>
                <tr>
                    <td><label for="address">ที่อยู่</label></td>
                    <td><textarea id="address" name="address" rows="5" cols="22"></textarea></td>
                </tr>
                <tr>
                    <td><label for="color">สีที่ชอบ</label></td>
                    <td><input type="text" id="color" name="color"></td>
                </tr>
                <tr>
                    <td>แนวเพลงที่ชอบ</td>
                    <td>
                        <input type="radio" id="life" name="music" value="life">
                        <label for="life">เพื่อชีวิต</label>
                        <input type="radio" id="country" name="music" value="country">
                        <label for="country">ลูกทุ่ง</label>
                        <input type="radio" id="other" name="music" value="other">
                        <label for="other">อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="checkbox" id="agree" name="agree" value="yes">
                        <label for="agree">ยินยอมให้เก็บข้อมูล</label>
                    </td>
                </tr>
                <tr>
                    <td><input type="reset" value="Reset" style="background-color:#ffb59e; padding:8px 20px;"></td>
                    <td><input type="submit" value="Submit" style="background-color:#e8491d; color:white; padding:8px 20px;"></td>
                </tr>
            </table>
        </form>
    </div>

</body>
</html>
