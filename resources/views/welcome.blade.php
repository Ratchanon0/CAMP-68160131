<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <style>
        body {
            text-align: center;
            padding-top: 100px;
            font-family: sans-serif;
        }
        img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <img src="{{ asset('profile.jpg') }}" alt="รูปโปรไฟล์">

    <h1>นายรัชชานนท์ เฉยทุม</h1>
    <p>เรียนคณะวิทยาการคอมพิวเตอร์ สาขาวิศวกรรมซอฟต์แวร์</p>

    <p><strong>ความสนใจ:</strong> Web Development, Laravel</p>
    <p><strong>งานอดิเรก:</strong> เล่นเกม, ฟังเพลง, ฝึกเขียนโค้ด</p>
    <p><strong>ติดต่อ:</strong> 68160131@go.buu.ac.th</p>
</body>
</html>
