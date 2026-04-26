<?php

require_once 'dbConfig.php';
require_once 'models.php';

if (isset($_POST['insertCustomerBtn'])) {

	$query = insertCustomer(
		$pdo,
		$_POST['username'],
		$_POST['firstName'],
		$_POST['lastName'],
		$_POST['membershipStatus']
	);

	if ($query) {
		header("Location: ../index.php");
	} else {
		echo "Insertion failed";
	}
}


if (isset($_POST['editCustomerBtn'])) {
	$query = updateCustomer(
		$pdo,
		$_POST['username'],
		$_POST['firstName'],
		$_POST['lastName'],
		$_POST['membershipStatus'],
		$_GET['customer_id']
	);

	if ($query) {
		header("Location: ../index.php");
	} else {
		echo "Edit failed";;
	}
}




if (isset($_POST['deleteCustomerBtn'])) {
	$query = deleteCustomer($pdo, $_GET['customer_id']);

	if ($query) {
		header("Location: ../index.php");
	} else {
		echo "Deletion failed";
	}
}




if (isset($_POST['insertNewSessionBtn'])) {
	$query = insertSession($pdo, $_POST['pcNumber'], $_POST['hoursRented'], $_GET['customer_id']);

	if ($query) {
		header("Location: ../viewRentalSessions.php?customer_id=" . $_GET['customer_id']);
	} else {
		echo "Insertion failed";
	}
}




if (isset($_POST['editSessionBtn'])) {
	$query = updateSession($pdo, $_POST['pcNumber'], $_POST['hoursRented'], $_GET['session_id']);

	if ($query) {
		header("Location: ../viewRentalSessions.php?customer_id=" . $_GET['customer_id']);
	} else {
		echo "Update failed";
	}
}




if (isset($_POST['deleteSessionBtn'])) {
	$query = deleteSession($pdo, $_GET['session_id']);

	if ($query) {
		header("Location: ../viewRentalSessions.php?customer_id=" . $_GET['customer_id']);
	} else {
		echo "Deletion failed";
	}
}
