<?php
	session_start();

	// Process login form
	if (isset($_POST['login'])) {

		// Retrieve student information
		$name = trim($_POST['student_name'] ?? '');
		$reg_no = trim($_POST['reg_no'] ?? '');
		$phone_no = trim($_POST['phone_no'] ?? '');

		// Validate student information
		if ($name != "" && $reg_no != "" && $phone_no != "") {
			// Store student information in session
			$_SESSION['student_name'] = $name;
			$_SESSION['reg_no'] = $reg_no;
			$_SESSION['phone_no'] = $phone_no;
			// Redirect to menu page
			header("Location: menu.php");
			exit();
		}
	}

	// Load HTML template
	$html = file_get_contents(__DIR__ . '/login.html');

	if ($html === false) {
		exit("Unable to load login page.");
	}

	// Display HTML interface
echo $html;
?>