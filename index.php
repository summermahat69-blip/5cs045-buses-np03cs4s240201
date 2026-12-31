
<?php
require 'connect.php';

$stmt = $pdo->query(
    'SELECT * FROM exam_bus ORDER BY id'
);

$menuItems = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bus</title>

   

    <table>
        <tr>
            <th>Bus_name</th>
            <th>seats</th>
            <th>city_id</th>
                    </tr>

        
    </table>

</div>

</body>
</html>
