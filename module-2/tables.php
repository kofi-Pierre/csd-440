<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table example</title>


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
                for($i = 0; $i <8; ++$i){
                    echo ('<tr>');
                    for($k =0; $k <8; ++$k){
                        echo'<td>';
                        echo rand(1,6);
                    }
                    echo '</tr>';
                }
            ?>
        </tbody>
    </table>

    
</body>
</html>