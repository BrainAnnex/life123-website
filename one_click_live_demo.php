<!DOCTYPE html>

<html>

<head>
	<link rel="stylesheet" type="text/css" href="common.css">
    <link rel="stylesheet" type="text/css" href="vue_components/participate_box.css">
    <link rel="stylesheet" type="text/css" href="docs/docs.css">

    <script src="Vue2/vue2.js"></script>   <!-- Vue.js (version 2) -->
</head>


<body>
<?
require_once("navigation.php");

fixed_header();
title();

menu('QUICK START / 1-click');		# The argument MUST match one of the entries inside 
?>



<div class='page'>



<div class="resources" style="margin-top: 30px">
    <h1>3 Options Available, from simplest to most advanced</h1>
</div>


<h2><span style="color: brown">&diamondsuit; OPTION #1</span> &nbsp; (SIMPLEST/FASTEST, recommended to start with)<br><span style="font-size:16px; color:#888; margin-left: 5px">get your feet wet by browsing the annotated notebooks &ndash; and their graphics</span></h2>

<p>
Nothing to install/run!<br><br>
Explore the rendered (but <i>not</i> live) version of the Jupyter notebooks, including their graphical outputs, 
on the <a href="/experiments" style="font-weight: bold">Experiments Page</a> (annotated list of all notebooks.)
</p>

<p>
You will be able to see all the runs, their results, the graphics, and <i>tons of commentary</i> &ndash; but you won't be able to actually run them.
</p>




<h2 style="margin-top:50px"><span style="color: brown">&diamondsuit; OPTION #2</span> &nbsp; (VERY EASY, recommended as a second level of engagement): 1-click Live Demo</h2>

<p>
A live demo with nothing to install!<br><br>


<ol style="margin-top:25px">
	<li><a href="https://mybinder.org/v2/gh/BrainAnnex/life123/main" target="_blank"><b>CLICK HERE</b></a> (it will fire up a <b> temporary hosted JupyterLab environment</b>; it'll take roughly a minute)
    <br><br>
    
    <li>Say <b>Cancel</b> when asked to include "jupyterlab-dash" in the build : <a href="/images/MyBinder_at_startup.png" target="_blank"><img src="images/MyBinder_at_startup.png" width=200></a>
    <br><br>

    <li>Explore the Jupyter notebooks in the <code>experiments</code> folder, and re-run/modify any, as you wish.  (<a href="/experiments">Annotated list of all notebooks</a>.) Note: nothing will get saved; it's all temporary.<br>
     For more guidance, see our <a href="https://www.youtube.com/watch?v=TCvQUKPVimE" target="_blank" style="font-weight: bold">short overview video</a>.
</ol>

</p>




<h2 style="margin-top:50px"><span style="color: brown">&diamondsuit; OPTION #3</span> &nbsp; (EASY, recommended when you're ready to start using the program)</h2>

<p>
Short version: use <span style="background-color: #EEE"><code>pip install life123</code></span> , for example on Colab or on your IDE (such as PyCharm, etc), 
then <a href="https://github.com/BrainAnnex/life123/tree/main/experiments"  target="_blank">download some Jupyter notebooks from the repository</a> (look for the <code>ipynb</code> file suffix), and run/modify them as you please!  
(Assuming you have JupyterLab installed.)
</p>

<p>
Don't like notebooks?  No problem &ndash; you can simply download and use their python-file <code>.py</code> versions, also provided in the same repository pages, above.
</p>

<p>
For more details, see our <a href="https://life123.science/install">Download/Install page</a>.

<br><br>
<a href="https://github.com/BrainAnnex/life123" target="_blank" style="font-size:18px">Software repository</a> 
</p>


<br><br><br>

</body>
</html>