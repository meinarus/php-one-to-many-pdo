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
	<h1>Welcome To Internet Cafe Management System. Add new Customers!</h1>
	<form action="core/handleForms.php" method="POST">
		<p>
			<label for="username">Username</label>
			<input type="text" name="username">
		</p>
		<p>
			<label for="firstName">First Name</label>
			<input type="text" name="firstName">
		</p>
		<p>
			<label for="lastName">Last Name</label>
			<input type="text" name="lastName">
		</p>
		<p>
			<label for="membershipStatus">Membership Status</label>
			<input type="text" name="membershipStatus">
			<input type="submit" name="insertCustomerBtn">
		</p>
	</form>
	<?php $getAllCustomers = getAllCustomers($pdo); ?>
	<?php foreach ($getAllCustomers as $row) { ?>
		<div class="container" style="border-style: solid; width: 50%; height: 300px; margin-top: 20px;">
			<h3>Username: <?php echo $row['username']; ?></h3>
			<h3>First Name: <?php echo $row['first_name']; ?></h3>
			<h3>Last Name: <?php echo $row['last_name']; ?></h3>
			<h3>Membership Status: <?php echo $row['membership_status']; ?></h3>
			<h3>Date Added: <?php echo $row['date_added']; ?></h3>


			<div class="editAndDelete" style="float: right; margin-right: 20px;">
				<a href="viewRentalSessions.php?customer_id=<?php echo $row['customer_id']; ?>">View Sessions</a>
				<a href="editCustomer.php?customer_id=<?php echo $row['customer_id']; ?>">Edit</a>
				<a href="deleteCustomer.php?customer_id=<?php echo $row['customer_id']; ?>">Delete</a>
			</div>


		</div>
	<?php } ?>
</body>

</html>