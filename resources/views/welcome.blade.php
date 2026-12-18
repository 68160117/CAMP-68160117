<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Workshop #HTML-FORM</title>
    <link rel="stylesheet" href="../../public/assets/mystyle.css">
</head>

<body>
    <h1>Workshop #HTML-FORM</h1>
    <table>
        <tr>
            <td class="col">ชื่อ &emsp;</td>
            <td><input type="text"></td>
        </tr>
        <tr>
            <td>สกุล &emsp;</td>
            <td><input type="text"></td>
        </tr>
        <tr>
            <td>วัน/เดือน/ปี &emsp;</td>
            <td><input type="date"></td>
        </tr>
        <tr>
            <td>อายุ &emsp;</td>
            <td><input type="number"></td>
        </tr>
        <tr>
            <td>เพศ &emsp;</td>
            <td>
                <form>
                <input type="radio" id="radio-male" value="male">
                <label for="radio-male">ชาย</label>
                <input type="radio" id="radio-female" value="female">
                <label for="radio-female">หญิง</label>
                </form>
            </td>
        </tr>
        <tr>
            <td>รูป &emsp;</td>
            <td><input type="file" name="picture"></td>
        </tr>
        <tr>
            <td>ที่อยู่ &emsp;</td>
            <td><textarea row="5"></textarea></td>
        </tr>
        <tr>
            <td>สีที่ชอบ &emsp;</td>
            <td>
                <select>
                    <option value="red">แดง</option>
                    <option value="blue">ฟ้า</option>
                    <option value="green">เขียว</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>แนวเพลงที่ชอบ &emsp;</td>
            <td>
                <form>
                <input type="radio" id="radio-life" value="life">
                <label for="radio-life">เพื่อชีวิต</label>
                <input type="radio" id="radio-pop" value="pop">
                <label for="radio-pop">ลูกทุ่ง</label>
                <input type="radio" id="radio-other" value="other">
                <label for="radio-other">อื่นๆ</label>
                </form>
            </td>
        </tr>
        <tr>
            <td>
                <form>
                <input type="checkbox" id="checkbox-agree" value="agree">
                <label for="checkbox-agree">ยินยอมให้เก็บข้อมูล</label>
                </form>
            </td>
        </tr>
        <tr>
            <td><input type="Reset" value="Reset"></td>
            <td><input type="Submit" value="Submit"></td>
        </tr>
    </table>


</body>
</html>
