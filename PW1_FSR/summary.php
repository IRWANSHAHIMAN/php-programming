<?php
	session_start();

	// Check student login session
	if (!isset($_SESSION['student_name']) || empty(trim($_SESSION['student_name']))) {
		header("Location: login.php");
		exit();
	}

	// Retrieve student information
	$studentName = htmlspecialchars($_SESSION['student_name']);
	$regNo = htmlspecialchars($_SESSION['reg_no'] ?? '');
	$phone_no = htmlspecialchars($_SESSION['phone_no'] ?? '');

	// Food and drinks menu
	$menu = [
		'ayam_gepuk'    => ['name' => 'Ayam Gepuk', 'price' => 10.00],
		'chicken_chop'  => ['name' => 'Chicken Chop', 'price' => 14.00],
		'spaghetti'     => ['name' => 'Spaghetti Bolognese', 'price' => 12.00],
		'fries'         => ['name' => 'Cheesy Wedges', 'price' => 6.50],
		'smoothie'      => ['name' => 'Smoothie', 'price' => 8.00],
		'milo_ais'      => ['name' => 'Milo Ais', 'price' => 3.50],
		'iced_latte'    => ['name' => 'Iced Cafe Latte', 'price' => 7.00],
		'mineral_water' => ['name' => 'Mineral Water', 'price' => 1.50]
	];

	// PART C: PHP Function and Calculations
	function calculateTotal($price, $quantity) {
		return $price * $quantity;
	}

	// Initialize variables
	$subtotal = 0;
	$orderItems = [];

	// Retrieve quantities from menu.php
	$quantities = $_POST['qty'] ?? [];

	if (!is_array($quantities)) {
		$quantities = [];
	}

	// Calculate individual item totals and subtotal
	foreach ($menu as $key => $item) {

		$quantity = filter_var(
			$quantities[$key] ?? 0,
			FILTER_VALIDATE_INT,
			["options" => ["min_range" => 0, "max_range" => 50]]
		);

		// Process selected items only
		if ($quantity !== false && $quantity > 0) {
			$itemTotal = calculateTotal($item['price'],$quantity);
			
			$subtotal += $itemTotal;

			// Store selected order information
			$orderItems[] = [
				'name' => $item['name'],
				'price' => $item['price'],
				'quantity' => $quantity,
				'total' => $itemTotal
			];
		}
	}

	$subtotal = round($subtotal, 2);

	// PART D: Discount Logic
	if ($subtotal >= 30.00) {
		$discount = round($subtotal * 0.10, 2);
		$message = "Congratulations! You are eligible for a 10% discount.";
		$alertClass = "alert-success";
	} else {
		$discount = 0;
		$message = "You are not eligible for a discount. Minimum purchase is RM30.00.";
		$alertClass = "alert-warning";
	}

	// Calculate final payment
	$finalPayment = round($subtotal - $discount, 2);

	// PART E: Order Summary
	// Generate table rows
	$tableRows = "";
	$no = 1;

	foreach ($orderItems as $item) {
		$tableRows .= "
			<tr>
				<td>" . $no++ . "</td>
				<td>" . htmlspecialchars($item['name']) . "</td>
				<td>RM " . number_format($item['price'], 2) . "</td>
				<td>" . $item['quantity'] . "</td>
				<td class='fw-semibold'>RM " . number_format($item['total'], 2) . "</td>
			</tr>
		";
	}

	// Load HTML template
	$html = file_get_contents(__DIR__ . '/summary.html');

	if ($html === false) {
		exit("Unable to load order summary.");
	}

	// Check whether items are selected
	if (empty($orderItems)) {
		$emptyClass = "";
		$orderClass = "d-none";
	} else {
		$emptyClass = "d-none";
		$orderClass = "";
	}

	// Replace HTML placeholders with PHP data
	$html = strtr($html, [
    '{{studentName}}'  => $studentName,
    '{{regNo}}'        => $regNo,
    '{{phone_no}}'     => $phone_no,
    '{{tableRows}}'    => $tableRows,
    '{{subtotal}}'     => number_format($subtotal, 2),
    '{{discount}}'     => number_format($discount, 2),
    '{{message}}'      => $message,
    '{{alertClass}}'   => $alertClass,
    '{{finalPayment}}' => number_format($finalPayment, 2),
    '{{emptyClass}}'   => $emptyClass,
    '{{orderClass}}'   => $orderClass
	]);

	// Display HTML interface
	echo $html;
?>