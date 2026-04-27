<?php
$student = array(
    array('name'=>'Ahmed', 'grade'=>'95', 'age'=>'20'),
    array('name'=>'Sara', 'grade'=>'85', 'age'=>'20'),
    array('name'=>'Omar', 'grade'=>'77', 'age'=>'20'),
    array('name'=>'Lina', 'grade'=>'65', 'age'=>'20'),
    array('name'=>'Ali', 'grade'=>'50', 'age'=>'20'),
);

function calculateStatus($grade){
    if ($grade >= 90){
        return'Excellent';
    }else if ($grade >= 80){
        return'Very Good';
    }else if ($grade >= 70){
        return'Good';
    }else if ($grade >= 60){
        return'Acceptable';
    }else{
        return'Fail';
    }
}

?>


<html>
<head> 
    <title> Students Table </title>
</head>
<body>
<h2> Data </h2>
    <table border='2'>
         <tr>
            <td> name </td>
            <td> grade </td>
            <td> age </td>
            <td> status </td>
         </tr>
<?php
foreach($student as $s){ ?>
<tr>
<td>
    <?php echo $s ['name']?>
</td> 
<td>
    <?php echo $s ['grade']?>
</td>
<td>
    <?php echo $s ['age']?>
</td>
<td> 
    <?php echo calculateStatus($s['grade']);?>
</td>
</tr>
<?php 
} ?>
</table>

<?php 
$grades = array();
$sum = 0;
foreach($student as $s){
    $grades[] = $s ['grade'];
    $sum =$sum + $s['grade'];
}
$max = max($grades);
$min = min($grades);
$avg = $sum / count($student);

$count = 0;
foreach($student as $s){
    if ($s['grade'] >= 60)
        $count++;
}
?>

highest grade: <?php echo $max;?> <br>
lowest grade: <?php echo $min;?> <br>
average grade: <?php echo $avg;?> <br>
passed students: <?php echo $count;?>

</body>

</html>

