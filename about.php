<!DOCTYPE html>

<html>

<head>
	<link rel="stylesheet" type="text/css" href="common.css">
    <link rel="stylesheet" type="text/css" href="vue_components/participate_box.css">

    <script src="Vue2/vue2.js"></script>   <!-- Vue.js (version 2) -->
</head>


<body>
<?
require_once("navigation.php");

fixed_header();
title();

menu('About');		# The argument MUST match one of the entries inside 
?>



<div class='page'>


<h2>About Life123</h2>


<p>
This project went open-source in March 2022, after an initial early phase (<a href='https://julianspolymathexplorations.blogspot.com/2022/03/life123-systems-biology-modeling.html' target="_blank">announcement</a>), and has been scaling up ever since.
</p>

<p>
To see how the project is shaping up, and its status as of <?=date('F Y')?>, please check the <a href="/history">History page</a>.
</p>

<p>
Life123 has been discussed in 2 conferences: <a href="https://github.com/BrainAnnex/life123/discussions/82" target='_blank'>details</a>.
</p>


<br>
<h2>FOUNDER AND PROJECT LEAD</h2>

<a href='https://www.linkedin.com/in/julian-%F0%9F%A7%AC-west-059997185/' target='_blank'><b>Julian West</b></a>




<br><br>
<h2>SCIENTIFIC ADVISORS</h2>

<a href='https://www.linkedin.com/in/kevinperrott/' target='_blank'><b>Kevin Perrott, PhD</b></a><br>
<p style="margin-left:15px; color:grey">
Adjunct Professor of Biochemistry, University of Alberta, Canada<br>
Founder and CEO, OpenCures<br>
"Price Lab" Senior Program Manager, Buck Institute for Research on Aging<br>
Fellow, Global Healthspan Policy Institute
</p>



<br><br><br><br><br><br>


</div> 	<!-- class='page' -->





</body>
</html>