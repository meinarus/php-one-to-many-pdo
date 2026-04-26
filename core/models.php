<?php

function insertCustomer(
	$pdo,
	$username,
	$first_name,
	$last_name,
	$membership_status
) {

	$sql = "INSERT INTO customers (username, first_name, last_name, 
		membership_status) VALUES(?,?,?,?)";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([
		$username,
		$first_name,
		$last_name,
		$membership_status
	]);

	if ($executeQuery) {
		return true;
	}
}



function updateCustomer(
	$pdo,
	$username,
	$first_name,
	$last_name,
	$membership_status,
	$customer_id
) {

	$sql = "UPDATE customers
				SET username = ?,
					first_name = ?,
					last_name = ?,
					membership_status = ?
				WHERE customer_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([
		$username,
		$first_name,
		$last_name,
		$membership_status,
		$customer_id
	]);

	if ($executeQuery) {
		return true;
	}
}


function deleteCustomer($pdo, $customer_id)
{
	$deleteCustomerSession = "DELETE FROM rental_sessions WHERE customer_id = ?";
	$deleteStmt = $pdo->prepare($deleteCustomerSession);
	$executeDeleteQuery = $deleteStmt->execute([$customer_id]);

	if ($executeDeleteQuery) {
		$sql = "DELETE FROM customers WHERE customer_id = ?";
		$stmt = $pdo->prepare($sql);
		$executeQuery = $stmt->execute([$customer_id]);

		if ($executeQuery) {
			return true;
		}
	}
}




function getAllCustomers($pdo)
{
	$sql = "SELECT * FROM customers";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute();

	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

function getCustomerByID($pdo, $customer_id)
{
	$sql = "SELECT * FROM customers WHERE customer_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$customer_id]);

	if ($executeQuery) {
		return $stmt->fetch();
	}
}





function getSessionsByCustomer($pdo, $customer_id)
{

	$sql = "SELECT 
				rental_sessions.session_id AS session_id,
				rental_sessions.pc_number AS pc_number,
				rental_sessions.hours_rented AS hours_rented,
				rental_sessions.date_added AS date_added,
				CONCAT(customers.first_name,' ',customers.last_name) AS customer
			FROM rental_sessions
			JOIN customers ON rental_sessions.customer_id = customers.customer_id
			WHERE rental_sessions.customer_id = ? 
			";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$customer_id]);
	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}


function insertSession($pdo, $pc_number, $hours_rented, $customer_id)
{
	$sql = "INSERT INTO rental_sessions (pc_number, hours_rented, customer_id) VALUES (?,?,?)";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$pc_number, $hours_rented, $customer_id]);
	if ($executeQuery) {
		return true;
	}
}

function getSessionByID($pdo, $session_id)
{
	$sql = "SELECT 
				rental_sessions.session_id AS session_id,
				rental_sessions.pc_number AS pc_number,
				rental_sessions.hours_rented AS hours_rented,
				rental_sessions.date_added AS date_added,
				CONCAT(customers.first_name,' ',customers.last_name) AS customer
			FROM rental_sessions
			JOIN customers ON rental_sessions.customer_id = customers.customer_id
			WHERE rental_sessions.session_id  = ?";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$session_id]);
	if ($executeQuery) {
		return $stmt->fetch();
	}
}

function updateSession($pdo, $pc_number, $hours_rented, $session_id)
{
	$sql = "UPDATE rental_sessions
			SET pc_number = ?,
				hours_rented = ?
			WHERE session_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$pc_number, $hours_rented, $session_id]);

	if ($executeQuery) {
		return true;
	}
}

function deleteSession($pdo, $session_id)
{
	$sql = "DELETE FROM rental_sessions WHERE session_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$session_id]);
	if ($executeQuery) {
		return true;
	}
}
