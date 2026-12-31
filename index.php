<?php 
require __DIR__ . '/connect.php';
try{
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$sql = "INSERT INTO exam_players (player_name,age,city_id) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt ->execute([$_POST['player_name'],$_POST['age'],$_POST['city_id']]);
header("Location:index.php");
exit;
	}
	$sql='SELECT * 
	FROM exam_cities
	JOIN exam_players 
	ON exam_cities.city_id=exam_players.city_id';
	$PlayerAndCities= $pdo->query($sql)->fetchAll();
	$Cities= $pdo->query('SELECT *FROM exam_players')->fetchAll();
}
catch(PDOException $e){
exit($e->getMessage());
}

 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Exam</title>
</head>
<body>
<h1>Players</h1>
<form method="post"> 
  playerName: <input type="text" id="" name="player_name"><br>	
  Age: <input type="number" id="" name="age"><br>
  CityID: <input type="number" id="" name="city_id">
  <button type="submit">Add</button>

<?php foreach ($Cities as $C) { ?>   
<option value="<?=htmlspecialchars($C['city_id'])?>"><?=htmlspecialchars($C['player_name'])?></option>       
      <?php } ?>
</form>
<table>
	
	<table>    
	  <tr><th>player_name</th><th>age</th><th>city_id</th></tr>  
	    <?php foreach ($PlayerAndCities as $C) {?>      
	        <tr><td><?=htmlspecialchars($C['player_name'])?></td> 
	         <td><?=htmlspecialchars($C['age'])?></td> 
	          <td><?=htmlspecialchars($C['city_id'])?></td> 
	          <td><a href="add.php">add</a>     
	               
	              
	                        </td>      
	                            </tr>    
	                              <?php } ?>  
	                                </table>
</table>

</body>
</html>