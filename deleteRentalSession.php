<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link rel="stylesheet" href="styles.css">
</head>

<body>
	<?php $getSessionByID = getSessionByID($pdo, $_GET['session_id']); ?>
	<h1>Are you sure you want to delete this session?</h1>
	<div class="container" style="border-style: solid; height: 400px;">
		<h2>PC Number: <?php echo $getSessionByID['pc_number'] ?></h2>
		<h2>Hours Rented: <?php echo $getSessionByID['hours_rented'] ?></h2>
		<h2>Customer: <?php echo $getSessionByID['customer'] ?></h2>
		<h2>Date Added: <?php echo $getSessionByID['date_added'] ?></h2>

		<div class="deleteBtn" style="float: right; margin-right: 10px;">

			<form action="core/handleForms.php?session_id=<?php echo $_GET['session_id']; ?>&customer_id=<?php echo $_GET['customer_id']; ?>" method="POST">
				<input type="submit" name="deleteSessionBtn" value="Delete">
			</form>

		</div>

	</div>
</body>

</html>