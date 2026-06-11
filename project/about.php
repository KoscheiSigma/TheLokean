<!-- Author: Maddie Ray Date: 3/7/26 -->
<?php 
session_start();
include "header.php"; 
include "menu.php"; ?>

<div class="content">
    <h2> Welcome to The Lokean! </h2>

<p> The Lokean is a Norse-Pagan religious organization which provides information and centuries-old
knowledge to its patrons and fellow worshippers. </p>

<h2>Our Mission</h2>
<p>The Lokean will serve its patrons by
providing up-to-date information, including: stories from the Poetic and Prose Edda, ideas for
worshipping and other activities for holidays, and other guides for god-specific practices.</p>
<h3>Leadership</h3>
<ul>
    <li>President: Madeline Ray</li>
</ul>
<h3>Events</h3>
<p>We host several events and update our newsletter monthly. See our calendar below for up-to-date events. </p>
<iframe src="events.php" width="1000" height="800" title="Event Preview">Events</iframe>
</div>
<?php include "footer.php"; ?>