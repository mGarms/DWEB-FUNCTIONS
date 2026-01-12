
<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="styles.css">
    </head>
<body>
<h1>Changing Case of Characters</h1>
<?php
$text = 'Darren Watkins Jr';
$name = 'Miranda, Garem Isiah';
$length = strlen($name);
$word_count = str_word_count($name);
$newStr = ltrim($text);
$newStr2 = rtrim($text);
$newStr3 = trim($text);
$new_Sentence = str_replace('Darren Watkins Jr','Michael Jackson', $text);
$repeat = 3;
$repeated_str = str_repeat($new_Sentence . ' ', $repeat);

$reversed = strrev($text);
$position = strpos($text, 'Watkins');
$substring = substr($text, 0, 6);
$shuffled = str_shuffle($text);
$md5_hash = md5($text);
$similar_text = similar_text($text, $name);
$word_wrapped = wordwrap($text, 8, "<br>\n");
$addslashes_str = addslashes($name);
$explode_array = explode(', ', $name);
?>


<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Function</th>
            <th>Result</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Original</td>
            <td><?= $text ?></td>
        </tr>
        <tr>
            <td>Lowercase</td>
            <td><?= strtolower($text) ?></td>
        </tr>
        <tr>
            <td>Uppercase</td>
            <td><?= strtoupper($text) ?></td>
        </tr>
        <tr>
            <td>Capitalize Each Word</td>
            <td><?= ucwords($text) ?></td>
        </tr>
    </tbody>
</table>
<h1>Counting Characters and Words</h1>
<table  border="1" cellpadding="8" cellspacing="0">
        <thead>
        <tr>
            <th>Function</th>
            <th>Result</th>
        </tr>
        </thead>
        <tbody>
            <td>Number of Characters</td>
            <td><?= $length ?></td>
        <tr>
            <td>Number of Words</td>
            <td><?= $word_count ?></td>
        </tr>
        </tbody>
</table>
        <h1>Removing and Replacing Characters</h1>
        <table  border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
            <th>Function</th>
            <th>Result</th> 
            </tr>
        </thead>
        <tbody>
            <td>Removing whitespaces from left</td>
            <td><?= $newStr ?></td>
        <tr>
            <td>Removing whitespaces from right</td>
            <td><?= $newStr2 ?></td>
        </tr>
        <tr>
            <td>Removing whitespace from left and right</td>
            <td><?= $newStr3 ?></td> 
        </tr>
        <tr>
            <td>String Replace</td>
            <td><?= $new_Sentence ?></td> 
        </tr>
        <tr>
            <td>String iReplace</td>
            <td><?= $new_Sentence ?></td> 
        </tr>

        <tr>
            <td>String Repeat</td>
            <td><?= $repeated_str ?></td> 
        </tr>
        </tbody>
        </table>

        <h1>Other Built-In Functions</h1>
<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr><th>Function</th><th>Result</th></tr>
    </thead>
    <tbody>
        <tr><td>Reverse String</td><td><?= $reversed ?></td></tr>
        <tr><td>Position of "Watkins"</td><td><?= $position ?></td></tr>
        <tr><td>Substring (first 6 chars)</td><td><?= $substring ?></td></tr>
        <tr><td>Shuffled String</td><td><?= $shuffled ?></td></tr>
        <tr><td>MD5 Hash</td><td><?= $md5_hash ?></td></tr>
        <tr><td>Similar Text Count</td><td><?= $similar_text ?></td></tr>
        <tr><td>Word Wrap (8 chars)</td><td><?= $word_wrapped ?></td></tr>
        <tr><td>Add Slashes</td><td><?= $addslashes_str ?></td></tr>
        <tr><td>Explode (split by comma)</td><td><?= implode(' | ', $explode_array) ?></td></tr>
    </tbody>
</table>


</body>
</html>