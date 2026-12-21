<?php
	session_start();

	// Check student login session
	if (!isset($_SESSION['student_name']) || empty(trim($_SESSION['student_name']))) {
		header("Location: login.php");
		exit();
	}

	// Retrieve student name
	$studentName = htmlspecialchars($_SESSION['student_name']);

	// Menu food & beverages list
	$foods = [
		'ayam_gepuk'=> [
			'name' 	=> 'Ayam Gepuk',
			'price' => 10.00,
			'desc' 	=> 'Fragrant rice with fried chicken and with mutiple level of spiciness',
			'img' 	=> 'images/ayamgepuk.jpg'
		],

		'chicken_chop' => [
			'name' 	=> 'Chicken Chop',
			'price' => 14.00,
			'desc' 	=> 'Crispy chicken cutlet with black pepper sauce & fries',
			'img' 	=> 'images/chickenchop.jpg'
		],

		'spaghetti' => [
			'name' 	=> 'Spaghetti Bolognese',
			'price' => 12.00,
			'desc' 	=> 'Classic tomato beef sauce with parmesan',
			'img' 	=> 'images/spaghetti.png'
		],

		'fries' => [
			'name' 	=> 'Cheesy Wedges',
			'price' => 6.50,
			'desc' 	=> 'Golden potato wedges topped with cheese sauce',
			'img' 	=> 'images/wedges.jpg'
		]
	];

	$drinks = [
		'smoothie' 	=> [
			'name' 	=> 'Smoothie',
			'price' => 8.00,
			'desc' 	=> 'Delicious smoothie drink filled with fresh fruits',
			'img' 	=> 'images/smoothie.jpg'
		],

		'milo_ais' 	=> [
			'name' 	=> 'Milo Ais',
			'price' => 3.50,
			'desc' 	=> 'Iced chocolate malt drink',
			'img' 	=> 'images/milo.jpg'
		],

		'iced_latte'=> [
			'name' 	=> 'Iced Cafe Latte',
			'price' => 7.00,
			'desc' 	=> 'Fresh espresso with chilled milk',
			'img' 	=> 'images/Iced.jpg'
		],
	
		'mineral_water' => [
			'name' 	=> 'Mineral Water',
			'price' => 1.50,
			'desc' 	=> '500ml chilled bottle',
			'img' 	=> 'images/mineral.jpeg'
		]
	];

	// Load HTML template
	$html = file_get_contents(__DIR__ . '/menu.html');

	if ($html === false) {
		exit("Unable to load menu.");
	}

	// Retrieve menu card template from HTML
	if (!preg_match('/<template id="menu-card-template">(.*?)<\/template>/s', $html, $matches)) {
		exit("Menu card template not found.");
	}

	$cardTemplate = $matches[1];

	// Remove original card template
	$html = str_replace($matches[0], '', $html);

	// Function to generate menu cards
	function generateMenuCards($items, $cardTemplate, $imageStyle) {
		
		$cards = "";
		foreach ($items as $key => $item) {
			$cards .= strtr($cardTemplate, [
				'{{key}}'        => htmlspecialchars($key),
				'{{name}}'       => htmlspecialchars($item['name']),
				'{{price}}'      => number_format($item['price'], 2),
				'{{desc}}'       => htmlspecialchars($item['desc']),
				'{{img}}'        => htmlspecialchars($item['img']),
				'{{imageStyle}}' => $imageStyle
			]);
		}
		return $cards;
	}

	// Food & Drinks image style
	$foodStyle = "height: 180px; object-fit: cover;";
	$drinkStyle = "height: 180px; object-fit: contain; background-color: #f8f5f2; padding: 8px;";

	// Generate food and drink cards
	$foodCards = generateMenuCards($foods, $cardTemplate, $foodStyle);
	$drinkCards = generateMenuCards($drinks, $cardTemplate,$drinkStyle);

	// Replace HTML placeholders with PHP data
	$html = strtr($html, [
		'{{studentName}}' => $studentName,
		'{{foodCards}}'   => $foodCards,
		'{{drinkCards}}'  => $drinkCards
	]);

	// Display HTML interface
	echo $html;
?>