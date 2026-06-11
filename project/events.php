<!-- Author: Maddie Ray Date: 3/7/26 -->
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include "header.php";
include "menu.php";
include "db.php";
$month = date('n');
$year = date('Y');

$daysOfWeek = ['Sun','Mon','Tue',"Wed",'Thur',"Fri","Sat"];
$NoDays = date('t', mktime(0,0,0,$month,1,$year));
//rewriting the calendar to update with new_events was challenging but we got there :D
//I did something similar in java a while back but translating it to php was a bit rough 
$firstOfMonth = date("w", strtotime("$year-$month-01"));

$evByDate = [];

// $file = "events.txt";
$sql = "SELECT * FROM events ORDER BY event_date ASC";
$result = $conn->query($sql);
if($result){
    while($row = $result->fetch(PDO::FETCH_ASSOC)){
        $date = $row['event_date'];
        if(!isset($evByDate[$date])){
            $evByDate[$date]=[];
        }
        $evByDate[$date][] = [
            'name' => $row['event_name'],
            'sponser' => $row['sponser'],
            'description' => $row['description'],
            'date' => $row['event_date'],
            'time' => $row['event_time']
        ];
    }
}
?>



<div class="content">
   <h2><?= date ('F Y') ?> Events </h2>

   <table class="calendar">
   <tr>
   <?php foreach($daysOfWeek as $day) echo "<th>$day</th>"; ?>
   </tr>

   <?php $currentDay = 1; $weekDay = 0;

   while ($currentDay <= $NoDays){
    echo "<tr>";
    for($weekDay = 0; $weekDay < 7; $weekDay++){
        //empty starting days
        if($currentDay == 1 && $weekDay < $firstOfMonth){
            echo "<td></td>";
        }

        elseif($currentDay <= $NoDays){
            $dtStr = sprintf("%04d-%02d-%02d", $year, $month, $currentDay);
                echo "<td>$currentDay";

            if(isset($evByDate[$dtStr])){
                foreach($evByDate[$dtStr] as $event){
                    echo "<h3>" . htmlspecialchars($event['name']) . " " . htmlspecialchars($event['time']) . "</h3>";
                    echo "<p>" . htmlspecialchars($event['description']) . "</p>";
                }
            }//empty after last day
            echo "</td>";
            $currentDay++; 
        }
        else{
            echo "<td></td>";
        }
    }
    echo "</tr>";
   }
   ?>
   </table>



<form action = "new_event.php" method="get">
    <button type="submit">Submit a New Event!</button>
</form>
</div>
<?php include "footer.php"; ?>