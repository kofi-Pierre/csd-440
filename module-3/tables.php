<!DOCTYPE html>
<html lang="en">
<!-- Kofi Pierre Takpah Souka 
     CSD-440 Module 2- Table example using nested for loops
     Date: 12/12/2026
  -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table example</title>
    <?php
        require('functions.php');
    ?>
</head>
<body>
    
    <table border='4' width = '500'>
        <caption>
            Table of random numbers
        </caption>
        <thead>
            <tr>
               <th colspan='8'>Numbers 1 - 6</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // This is a nested for loop block which displays random numbers between 1 and 6 inclusive
            // in a table of 8 rows by 8 columns 
                for($i = 0; $i <8; ++$i){
                    echo '<tr>';
                    for($k =0; $k <8; ++$k){
                        echo'<td>';
                        echo outputSum(rand(1,6),rand(1,6));
                        echo '</td>';
                    }
                    echo '</tr>';
                }
            ?>
        </tbody>
    </table>

    
</body>
</html>