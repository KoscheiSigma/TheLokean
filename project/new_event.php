<!-- Author: Maddie Ray Date: 5/2/26 -->
<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    $_SESSION['message'] = "Please login first";
    header("Location: login.php");
    exit();
}
?>

<?php include "header.php";?>
<?php include "menu.php";?>

<div class="content">
    <h2> New Event</h2>

<?php
if (isset($_SESSION['errors'])){
    foreach($_SESSION['errors'] as $error){
     echo "<p style='color:red'>$error</p>";
     unset($_SESSION['errors'] );
    }
   
}


if (isset($_SESSION['ev_message'])){
  
     echo "<p style='color:green'>" . $_SESSION['ev_message'] . "</p>";
     unset($_SESSION['ev_message'] );
    }
    

?>

<form action="new_event_action.php" method = "post" onsubmit= "return validateForm()">
    Name: <input type="text" name="event_name" ><br><br>
    Sponser: <input type="text" name="sponser" ><br><br>
    Description: <textarea name="description" ></textarea><br><br>
    Date: <input type="date" name="date" id="date" ><br><br>
    Time: <input type="time" name="time" ><br><br>
   
    <input type="submit" value="Create Event">
</form>
</div>

<script>
    function validateForm(){
        let d= new Date(document.getElementById("date").value);
        let t = new Date();
        t.setHours(0,0,0,0);
        if(d<t){
            alert("Date must not be in the past");
            return false;
        }
        return true;
    }
    </script>
    <?php include "footer.php"?>