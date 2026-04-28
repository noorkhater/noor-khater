<?php
$students = [
  ["name"=> "ahmed" , "grade"=>65 , "age"=> 20],
  ["name"=> "ali" , "grade"=>87 , "age"=> 22],
  ["name"=> "noor" , "grade"=>92 , "age"=> 30],
  ["name"=> "hala" , "grade"=>78 , "age"=> 19],
  ["name"=> "sanaa" , "grade"=>40 , "age"=> 24],
];

function calcolatestatus($grade) {
    if ($grade>=90)
        return "ممتاز";
    if ($grade>=80)
        return "جيد جدا";
    if ($grade>=70)
        return "جيد";
    if ($grade>=60)
        return "مقبول";
    else 
        return "راسب";
};
$max =0;
$min =100;
$total =0;
$passd =0;
$count = count($students);

foreach($students as $student) {
    $grade =$student["grade"];
    if ($grade > $max)
        $max = $grade;
    if ($grade < $min)
        $min = $grade;
    $total +=$grade;
    if ($grade>=60)
    $passd++;
}
$average = $total / $count;
?>

<!DOCTYPE html>
<html>
<head>
    <title>students</title>
    <style>
        table{
            border-collaps: collaps;
            width:60%;
        }
    th,td{
        border:1px solid black;
        padding:10px
        text-align:center;
    }
    th{
        background:#eee 
    }
    </style>
</head>
    <body>
        <h1>students table</h1>
        <table>
        <tr>
            <th>name</th>
            <th>grade</th>
            <th>age</th>
            <th>status</th>
        </tr>
        <?php foreach($students as $student) {?>
          <tr>  
            <td> <?php echo $student["name"];?> </td>
            <td> <?php echo $student["grade"];?> </td>
            <td> <?php echo $student["age"];?> </td>
            <td><?php echo calcolatestatus($student["grade"]);?></td>
        </tr>
        <?php } ?>
</table>
        <p>ststistics<p>
            <p>highst grade:<?= $max ?> </p>
            <p>lowest grade:<?= $min ?> </p>
            <p>average grade:<?= $average ?> </p>
            <p>number of passed students:<?= $passd ?> </p>
</body>
</html>
