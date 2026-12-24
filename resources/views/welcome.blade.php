<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Workshop #HTML-FORM</title>
    <link rel="stylesheet" href="/assets/mystyle.css"> <!-- ถ้าเปิดในคอมมหาลัยใช้ ../../public/assets/mystyle.css -->
</head>

<body>
    <div class="container">
        <h1>Workshop #HTML-FORM</h1>
         <form method="post" enctype="multipart/form-data">

            <table>
                <!-- Name -->
                <tr>
                    <td>ชื่อ</td>
                    <td><input type="text" name="firstname"></td>
                </tr>

                <tr>
                    <td>สกุล</td>
                    <td><input type="text" name="lastname"></td>
                </tr>

                <!-- Date -->
                <tr>
                    <td>วัน/เดือน/ปี</td>
                    <td><input type="date" name="birthday"></td>
                </tr>

                <!-- Age -->     
                <tr>
                    <td>อายุ</td>
                    <td><input type="number" name="age"></td>
                </tr>

                <!-- Gender Radiobox -->
                <tr>
                    <td>เพศ</td>
                    <td>
                        <input type="radio" name="gender" id="radio-male" value="male">
                        <label for="radio-male">ชาย</label>

                        <input type="radio" name="gender" id="radio-female" value="female">
                        <label for="radio-female">หญิง</label>
                    </td>
                </tr>

                <!-- File -->
                <tr>
                    <td>รูป</td>
                    <td><input type="file" name="picture"></td>
                </tr>

                <tr>
                    <td>ที่อยู่</td>
                    <td><textarea name="address" rows="5"></textarea></td>
                </tr>

                <!-- Colors -->
                <tr>
                    <td>สีที่ชอบ</td>
                    <td>
                        <select name="color">
                            <option value="red">แดง</option>
                            <option value="blue">ฟ้า</option>
                            <option value="green">เขียว</option>
                        </select>
                    </td>
                </tr>

                <!-- Song Radiobox -->
                <tr>
                    <td>แนวเพลงที่ชอบ</td>
                    <td>
                        <input type="radio" name="music" id="radio-life" value="life">
                        <label for="radio-life">เพื่อชีวิต</label>

                        <input type="radio" name="music" id="radio-pop" value="pop">
                        <label for="radio-pop">ลูกทุ่ง</label>

                        <input type="radio" name="music" id="radio-other" value="other">
                        <label for="radio-other">อื่นๆ</label>
                    </td>
                </tr>

                <!-- Agree Checkbox -->
                <tr>
                    <td colspan="2">
                        <input type="checkbox" name="agree" id="checkbox-agree" value="agree">
                        <label for="checkbox-agree">ยินยอมให้เก็บข้อมูล</label>
                    </td>
                </tr>
                
                <!-- Submit/Reset Button -->
                <tr>
                    <div class="buttons">
                        <td><input type="reset" value="Reset"></td>
                        <td><input type="submit" value="Submit"></td>
                    </div>
                </tr>
            </table>

        </form>
    </div>
</body>
</html>