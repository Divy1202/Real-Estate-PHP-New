<?php

$con = mysqli_connect("localhost","root","","developers");
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to MySQL: " . mysqli_connect_error();
	}
	return [
		'SMTP_HOST' => 'smtp.gmail.com',
		'SMTP_USER' => 'divy0637@gmail.com',
		'SMTP_PASS' => 'svxu ornu loat dzgv',
		'SMTP_PORT' => 587,
		'SMTP_SECURE' => 'tls',
	];
?>