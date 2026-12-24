<!DOCTYPE html>

<html>

<head>

<link rel="stylesheet" type="text/css" href="common.css">

</head>


<body>
<?
require_once("navigation.php");

fixed_header();
title();

menu('Download');
?>



<div class='page'>

<h1>Download / Install</h1>


<div class='rounded-box' style="padding:20px">

    <a href="https://github.com/BrainAnnex/life123" target="_blank" style="font-size:18px">Software repository</a>
    <br><br>
    <span style="background-color:#FFFF99; font-weight:bold">Have you considered the other options that require NO INSTALLATION?</span> 
    &nbsp;    Check out the <a href="/one_click_live_demo">"Quick Start" section</a>
                  
</div> 	<!-- class='rounded-box' -->



<br>




<h2><span style="color: brown; font-style: italic">METHOD 1 &mdash; For most users:</span>
<br>QUICK-AND-EASY method to run the life123 libraries locally
</h2>

<p>
<b>In brief:</b> use <code>pip install life123</code> , for example on Colab or on your IDE (such as PyCharm, etc), 
then <a href="https://github.com/BrainAnnex/life123/tree/main/experiments"  target="_blank">download some Jupyter notebooks from the repository</a> (look for the <code>ipynb</code> file suffix), and run/modify them as you please!  
(Assuming you have JupyterLab installed.)
</p>

<p>
Don't like notebooks?  No problem &ndash; you can simply download and use their python-file <code>.py</code> versions, also provided in the same repository pages, above.
</p>


<div class='rounded-box' style="padding:15px; padding-top:0">
    <p style="font-weight: bold">MINIMALIST EXAMPLE (NO plots and NO notebooks) using an IDE:</p>

    <p>Use your favorite IDE (we tried PyCharm 2022.3 on Win 10/11):
        <ol>
        <li>Start a new project, with a new environment using "virtualenv" and a base intepreter using Python 3.8 or higher (if Python isn't found on your device, PyCharm can install it for you)
        <li>At the project's top level, create a new file named <code>requirements.txt</code>
        <li>Inside that file, place the line <code>life123==1.0.0b39</code> &nbsp; (CHANGE version number as needed; see <a href="/history">changelog</a>)
        <li>Pycharm will show a link to "Install requirement" : click on it, and wait for install to complete (dependencies, such as NumPy and plotly, are automatically installed as well)
        <li>At the project's top level, create a new pyhon file, with the line <code>import life123</code> and the line <code>print(life123.__version__)</code>
        <li>Run the python script you just created
        <li>For code examples, look thru <a href="https://github.com/BrainAnnex/life123/tree/main/experiments" target="_blank"><code>.ipynb</code> Jupyter notebooks (and their <code>.py</code> synchronized python files) from the repository</a>
        </ol>
    </p>

    <i>Screenshot (PyCharm 2022.3 on Win10):</i><br>
    <a href="/images/Life123_PyCharm_minimal_installation_Win10.png"><img src="images/Life123_PyCharm_minimal_installation_Win10.png" width=300 title="Click to enlarge" alt="Click to enlarge"></a>
</div>


<br><br>


<div class='rounded-box' style="padding:15px; padding-top:0">
    <p style="font-weight: bold">EXAMPLE - Plots, WITHOUT notebooks, using an IDE:</p>

    <p>Do all the steps from the "Minimalist Example" in the above box.  Then create and run, just like before, a python script (<a href="/docs/test2.txt">SIMPLE EXAMPLE</a>) that produces a plot (the <code>plotly</code> library is used by Life123 for visualizations, and automatically installed when you install life123)
    </p>

    <p>Since you're not using Jupyter notebooks, the plot will open in a browser (automatically launched.)
    </p>
</div>


<br><br>


<div class='rounded-box' style="padding:15px; padding-top:0">
    <p style="font-weight: bold">EXAMPLE - WITH JupyterLab notebooks, using an IDE:</p>

    <p>Do all the steps from the "Minimalist Example" box, above.  Then:
    </p>

    <p>
        <ol>
        <li>At the project's top level, create a new file named <code>quick.bat</code> : into it, copy the contents of 
        <a href="https://github.com/BrainAnnex/life123/blob/main/quick.bat" target="_blank">that file from the repository</a><br>
        REQUIRED CHANGES in quick.bat file:<br>
        A) the line that starts with <code>SET PYTHONPATH</code> to the path of your own project folder<br>
        B) on Win11, change the last line from <code>jupyter-lab</code> to <code>.\venv\Scripts\jupyter-lab</code>

        <li>At the project's top level, create a new directory named <code>experiments</code>
        <li>In the <code>requirements.txt</code> file, add the line <code>jupyterlab==3.4.8</code>  &nbsp; (or whichever version you want to use; this is the one we're testing on), and then click on PyCharm's "Install requirement" link
        <li>Open the Pycharm's "Terminal" tab, at the very bottom (not to be confused with the "Python Console" tab!)<br>
            On Win11, if you get an error that "activate.ps1 cannot be loaded because running scripts is disabled on this system", enter:<br>
            <code>Set-ExecutionPolicy -Scope CurrentUser -ExecutionPolicy Unrestricted -Force</code><br>
            (if you now enter <code>Get-ExecutionPolicy</code> , it should say <code>Unrestricted</code> ; <a href="https://www.youtube.com/watch?v=fEgTujWQ5Wk" target="_blank">more info</a>)
        <li>In the terminal tab, type <code>quick</code> (on Win11, type the full <code>.\quick</code> ); your default browser should now open with a tab set to <code>localhost:8888/lab</code> , giving you access to JupyterLab
        <li>Using JupyterLab, navigate to the <code>experiments</code> folder you created earlier.  Either create your own notebook, or download one of the <code>ipynb</code> files from the <a href="https://github.com/BrainAnnex/life123/tree/main/experiments" target="_blank">repository</a> to your local device, and then drag-and-drop it to that <code>experiments</code> folder.  <a href="https://github.com/BrainAnnex/life123/blob/main/experiments/reactions_single_compartment/react_1.ipynb" target="_blank">Example of a simple notebook</a> (Note: make sure to COMMENT OUT the line <code>import set_path</code> before running that notebook)
        </ol>
    </p>

    <i>Screenshot (PyCharm 2022.3 on Win11):</i><br>
    <a href="/images/Running_life123_PyCharm_Win11.jpg"><img src="images/Running_life123_PyCharm_Win11.jpg" width=300 title="Click to enlarge" alt="Click to enlarge"></a>

</div>




<br><br>


<h3>JupyterLab</h3>


<blockquote>
<p>&nbsp;&nbsp;&nbsp; &quot;JupyterLab is the next-generation user interface for Project Jupyter &nbsp;<br>
&nbsp;&nbsp;&nbsp; offering all the familiar building blocks of the classic Jupyter Notebook &nbsp;<br>
&nbsp;&nbsp;&nbsp; in a flexible and powerful user interface. &nbsp;<br>
&nbsp;&nbsp;&nbsp; JupyterLab will eventually replace the classic Jupyter Notebook.&quot;</p>
</blockquote>

<p>&nbsp;</p>

<p>Of particular relevance to this project, with <em>JupyterLab</em>, you can easily inspect the HTML log files (with the graphic outputs of program runs):<br>
just right-click on them, and request &quot;Open in New Browser Tab&quot;, as shown below:</p>

<img src="images/Example_JupyterLab.png" width="700px">

<br>

<p>&nbsp;</p>

<p><em>and here&#39;s that HTML file from above, viewed in a browser:</em></p>

<p><img alt="" src="images/Example_HTML_log.png" width="550px"></p>


</div>






<br><br><br><br><br>



<div>

<h2><span style="color: brown; font-style: italic">METHOD 2 &mdash; For project contributors, or anyone wanting to get into the Life123 internals:</span>
<br>Complete Install on your machine
</h2>

<p>
<strong>Copy the files from the <a href="https://github.com/BrainAnnex/life123" target="_blank"> </a>repository to your local machine.</strong></p>

<p>Method 1) On a Linux machine, you can use the command:</p>

<p>&nbsp;&nbsp;&nbsp; <code>sudo git clone --verbose --config http.sslVerify=false https://github.com/BrainAnnex/life123.git YOUR_LOCAL_DIRECTORY</code></p>

<p>Method 2) You can download a zip file from the <a href="https://github.com/BrainAnnex/life123" target="_blank">repository</a></p>

<p>&nbsp;</p>

<p>Install, if not already present on your machine, <strong>Python 3.8+</strong></p>

<p>We currently test on Python 3.9</p>

<p>&nbsp;</p>







<!-- SECTION -->

<br>

<div>

<h3>OTHER ways to run Life123 (for more advanced users)</h3>

<p><strong>SET UP the virtual (local) environment</strong></p>

<p>If you opt to handle setting up the virtual environment yourself, on <em>Linux </em>you can do:</p>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><tt>&nbsp;&nbsp;&nbsp; $ sudo apt install python3.8-venv&nbsp;&nbsp; (if needed)<br>
&nbsp;&nbsp;&nbsp; $ python3 -m venv /path_to_root_folder_where_the_files_are/venv<br>
&nbsp;&nbsp;&nbsp; $ cd source /path_to_root_folder_where_the_files_are<br>
&nbsp;&nbsp;&nbsp; $ source venv/bin/activate<br>
&nbsp;&nbsp;&nbsp; (venv) $ pip3 install -r requirements.txt<br>
&nbsp;&nbsp;&nbsp; (venv) $ deactivate</tt></div>

<p>(or use <code>pipenv</code> or your favorite tool.)</p>

<p>All dependencies (such as NumPy and Jupyter notebooks) are specified in the file&nbsp; <code>requirements.txt</code></p>

<p>&nbsp;</p>

<p><strong>USING the virtual (local) environment</strong></p>

<p>To use the virtual environment&rsquo;s packages/resources in isolation (i.e. without an IDE), you need to &ldquo;activate&rdquo; it.&nbsp;</p>

<p>To activate the virtual environment:</p>

<p><em>On Linux:</em></p>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><tt>&nbsp;&nbsp;&nbsp; $ cd source /path_to_root_folder_where_the_files_are<br>
&nbsp;&nbsp;&nbsp; $ source venv/bin/activate<br>
&nbsp;&nbsp;&nbsp; (venv) $&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</tt> &nbsp;</div>

<p>&nbsp;</p>

<p><em>On Windows 11, if using the Command Prompt or PowerShell:</em></p>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><tt>&nbsp;&nbsp;&nbsp; D:&nbsp;&nbsp;&nbsp; (or whichever drive you copied the files to)<br>
&nbsp;&nbsp;&nbsp; cd &quot;\path_to_root_folder_where_the_files_are&quot;<br>
&nbsp;&nbsp;&nbsp; EXAMPLE:&nbsp; cd &quot;\Docs\- MY CODE\BioSimulations\life123\&quot;<br>
&nbsp;&nbsp; &nbsp;<br>
&nbsp;&nbsp;&nbsp; .\venv\Scripts\activate</tt><br>
&nbsp;&nbsp; &nbsp;<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#808080"><em>You will now see this prompt:</em></span><br>
<tt>&nbsp;&nbsp;&nbsp; (venv) DRIVE_LETTER:\path_to_root_folder_where_the_files_are&gt;</tt></div>

<p>&nbsp;</p>

<p>Notice how <em>your prompt is now prefixed with the name of your environment (venv, in our case)</em>. &nbsp;<br>
This is the indicator that venv is currently active, which means the python executable will only use this environment&rsquo;s packages and settings.</p>

<p>&nbsp;</p>

<p><strong>Specifying the root path, and running <span class="code_emphasis">Python scripts</span></strong></p>

<p>When using an IDE such as PyCharm, <em>the IDE automatically adds the root of the Life123 files</em>&nbsp; (i.e. the location 
of the PyCharm project) to the value of the&nbsp; <code>sys.path</code> seen inside the execution of the Python files.</p>

<p>If you opt not to use an IDE, or if you&#39;re using Jupyter notebooks (such as the ones provided in Life123&#39;s&nbsp; <code>experiments</code>&nbsp; folder), an extra step is necessary.</p>

<p>IMPORTANT: all steps below are AFTER doing the steps described in the earlier section.<br>
You should be in the local environment, and your prompt should be prefixed by <code>(venv)</code></p>

<p><em>On Linux:</em></p>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><tt>&nbsp;&nbsp;&nbsp; (venv) $ export PYTHONPATH=$PYTHONPATH:`pwd`/venv/lib/python3.8/site-packages<br>
&nbsp;&nbsp;&nbsp; (NOTE: you might need to change the path /venv/lib/python3.8/site-packages to whatever is on your machine)<br>
&nbsp;&nbsp;&nbsp; (venv) $ echo $PYTHONPATH&nbsp;</tt>&nbsp;&nbsp;&nbsp; <span style="color:#696969"><em>[To verify!]</em></span></div>

<p>&nbsp;</p>

<p><em>On Windows 11, if using the Command Prompt:</em></p>

<p><code>set PYTHONPATH=.</code>&nbsp; will add the&nbsp; <code>path_to_Life123_root_folder</code>&nbsp; (the current directory) to the <code>sys.path</code>.</p>

<p>You can verify that it got set, by issuing:&nbsp; <code>set PYTHONPATH</code></p>

<p>&nbsp;</p>

<p><em>On Windows 11, if using the PowerShell:</em></p>

<p><code>$env:PYTHONPATH=&quot;.&quot;</code>&nbsp; will add the <code>path_to_Life123_root_folder</code>&nbsp; (the current directory) to the <code>sys.path</code>.</p>

<p>You can verify that it got set, by issuing:&nbsp; <code>$env:PYTHONPATH</code></p>


<br><br>
<p>
Now, you can issue commands such as:
</p>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><tt>python experiments/diagnostics.py&nbsp;&nbsp;</tt>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (this script will print out sys.path and some other values)<br>
<tt>python experiments/1D/diffusion/reach_equilibrium_1.py</tt></div>



<p>&nbsp;</p>

<p><strong>Running <span class="code_emphasis">JupyterLab</span></strong></p>

<p>IMPORTANT: make sure to first do all the steps in the previous section, to activate the virtual environment and specify the root path!</p>

<p><em>On Windows 11, on either the Command Prompt or PowerShell (inside the venv), start JupyterLab::</em></p>


<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px">&nbsp;&nbsp;&nbsp; a) <tt>jupyter-lab</tt><br>
&nbsp;&nbsp;&nbsp; OR<br>
&nbsp;&nbsp;&nbsp; b) <tt>jupyter notebook &quot;path_and_name_of_your_desired_notebook&quot;</tt><br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; EXAMPLE:&nbsp; <tt>jupyter notebook &quot;\Docs\- MY CODE\BioSimulations\life123\experiments\1D\diffusion\reach_equilibrium_1.ipynb&quot;</tt><br>
&nbsp;&nbsp;&nbsp; OR<br>
&nbsp;&nbsp;&nbsp; c)&nbsp; <tt>jupyter notebook --notebook-dir=&quot;path_and_name_of_your_desired_startup_folder&quot;</tt><br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; EXAMPLE:&nbsp; <tt>jupyter notebook --notebook-dir=&quot;\Docs\- MY CODE\BioSimulations\life123\experiments&quot;</tt><br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (note: you will <strong>not </strong>be able to navigate to the parent of the startup folder!) &nbsp;</div>

<p>Alternatively, the&nbsp; <code>quick.bat</code>&nbsp; file could be run, after optionally editing it to change the requested Jupyter notebook startup folder.</p>

<p>To run it on Windows11 with the command prompt or PowerShell (inside the venv), issue the command: &nbsp;  <code>.\quick.bat</code></p>

<p>&nbsp;</p>

<hr>
<p><br>
A new browser tab should automatically open.</p>

<p>If you didn&#39;t specify the full name of a notebook when starting jupyter (scenario <em>a</em>, above), navigate to the Jupyter notebook of interest.&nbsp;</p>

<p>The notebooks that are distributed with Life123 are under the&nbsp; <code>experiments</code>&nbsp; top-level folder.</p>

<p>If you want to verify that the sys.path is correct, you can add an extra cell to a notebook, and issue the commands:</p>

<div style="background:#eeeeee; border:1px solid #cccccc; padding:5px 10px"><tt>import sys<br>
sys.path</tt></div>

<p>the result of running those commands should be a list that includes the <code>path_to_Life123_root_folder</code> that you specified.</p>

<p>Note: in case you neglected to set the <code>sys.path</code> when starting Jupyter notebook, you can also set it from within the notebook.<br>
Add a new cell, and run the command: <code>sys.path.append(&#39;path_to_Life123_root_folder&#39;)</code> . &nbsp;<br>
Make sure to use double-slashes to represent backslashes in the string.&nbsp; EXAMPLE:<br>
<code>sys.path.append(&#39;D:\\Docs\\- MY CODE\\BioSimulations\\life123&#39;)</code></p>

<p>&nbsp;</p>

<p><strong>Ports:</strong></p>

<p>Port <strong>8888 </strong>is used by default; if you want a different one,<br>
you can start jupyter notebook with an option such as:</p>

<div style="background:#eeeeee;border:1px solid #cccccc;padding:5px 10px;"><tt>jupyter-lab --port 9999&nbsp;&nbsp;</tt>&nbsp;</div>

<p>&nbsp;</p>


</div>


</div> 	<!-- class='page' -->

</body>
</html>