<?php require_once 'core/models.php'; ?>
<?php require_once 'core/dbConfig.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link rel="stylesheet" href="styles.css">
</head>

<body>
	<a href="viewRentalSessions.php?customer_id=<?php echo $_GET['customer_id']; ?>">
		View The Sessions</a>
	<h1>Edit the session!</h1>
	<?php $getSessionByID = getSessionByID($pdo, $_GET['session_id']); ?>
	<form action="core/handleForms.php?session_id=<?php echo $_GET['session_id']; ?>
	&customer_id=<?php echo $_GET['customer_id']; ?>" method="POST">
		<p>
			<label for="pcNumber">PC Number</label>
			<input type="text" name="pcNumber"
				value="<?php echo $getSessionByID['pc_number']; ?>">
		</p>
		<p>
			<label for="hoursRented">Hours Rented</label>
			<input type="number" name="hoursRented"
				value="<?php echo $getSessionByID['hours_rented']; ?>">
			<input type="submit" name="editSessionBtn">
		</p>
	</form>
</body>

</html>