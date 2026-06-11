<!-- Author: Maddie Ray Date: 3/7/26 -->
<?php 
session_start();
include "header.php"; 
include "menu.php"; ?>
<div class="content">
<?php


if (isset($_SESSION['ev_message'])){
    $msg = addslashes($_SESSION['ev_message']);

     echo "<script>alert('$msg');</script>";
     unset($_SESSION['ev_message'] );
    }
    
    
if (isset($_SESSION['reg_message'])){
    $msg = addslashes($_SESSION['reg_message']);

     echo "<script>alert('$msg');</script>";
     unset($_SESSION['reg_message'] );
    }
    

if (isset($_SESSION['message'])){
    $msg = addslashes($_SESSION['message']);

     echo "<script>alert('$msg');</script>";
      unset($_SESSION['message'] );
    }
   
?>

    <h2> Welcome to The Lokean! </h2>

<p> The Lokean is a Norse-Pagan religious organization which provides information and centuries-old
knowledge to its patrons and fellow worshippers. </p>
<img src="Loki-and-Sif.jpg" alt="Loki and Sif" class="stdImg">
<h2>Our Mission</h2>
<p>The Lokean will serve its patrons by
providing up-to-date information, including: stories from the Poetic and Prose Edda, ideas for
worshipping and other activities for holidays, and other guides for god-specific practices.</p>
</div>
<?php include "footer.php"; ?>