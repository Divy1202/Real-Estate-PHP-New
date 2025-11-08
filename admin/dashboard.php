<?php
session_start();
require("../config.php");

// For users
$query = "SELECT COUNT(*) AS total_users FROM user";
$result = mysqli_query($con, $query);
$total_users = 0;
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $total_users = $row['total_users'];
}

// For Properties
// Get Rent, Sale, and Total property counts
$rentQuery = "SELECT COUNT(*) AS rent_count FROM property WHERE stype = 'Rent'";
$saleQuery = "SELECT COUNT(*) AS sale_count FROM property WHERE stype = 'Sale'";
$totalQuery = "SELECT COUNT(*) AS total_count FROM property";

$rent_count = $sale_count = $total_count = 0;

$rentResult = mysqli_query($con, $rentQuery);
$saleResult = mysqli_query($con, $saleQuery);
$totalResult = mysqli_query($con, $totalQuery);

if ($rentResult && mysqli_num_rows($rentResult) > 0) {
    $rentData = mysqli_fetch_assoc($rentResult);
    $rent_count = $rentData['rent_count'];
}
if ($saleResult && mysqli_num_rows($saleResult) > 0) {
    $saleData = mysqli_fetch_assoc($saleResult);
    $sale_count = $saleData['sale_count'];
}
if ($totalResult && mysqli_num_rows($totalResult) > 0) {
    $totalData = mysqli_fetch_assoc($totalResult);
    $total_count = $totalData['total_count'];
}


// For contacts
$contactQuery = "SELECT COUNT(*) AS total_contacts FROM contact"; 
$contactResult = mysqli_query($con, $contactQuery);
$total_contacts = 0;
if ($contactResult && mysqli_num_rows($contactResult) > 0) {
    $contactData = mysqli_fetch_assoc($contactResult);
    $total_contacts = $contactData['total_contacts'];
}

// Get total feedback entries
$feedbackQuery = "SELECT COUNT(*) AS total_feedback FROM feedback"; 
$feedbackResult = mysqli_query($con, $feedbackQuery);

$total_feedback = 0;
if ($feedbackResult && mysqli_num_rows($feedbackResult) > 0) {
    $feedbackData = mysqli_fetch_assoc($feedbackResult);
    $total_feedback = $feedbackData['total_feedback'];
}
if(!isset($_SESSION['auser']))
{
	header("location:index.php");
}

?>
<!DOCTYPE html>
<html lang="en">
    
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
        <title>Homex - Dashboard</title>
		
		<!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
		
		<!-- Bootstrap CSS -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
		
		<!-- Fontawesome CSS -->
        <link rel="stylesheet" href="assets/css/font-awesome.min.css">
		
		<!-- Feathericon CSS -->
        <link rel="stylesheet" href="assets/css/feathericon.min.css">
		
		<link rel="stylesheet" href="assets/plugins/morris/morris.css">
		
		<!-- Main CSS -->
        <link rel="stylesheet" href="assets/css/style.css">
		<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
		<!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->
    </head>
    <style>
		.text-muted{
			position: relative;
			bottom: 100px;
		}
		</style>
    <body>
	
		<!-- Main Wrapper -->

		
			<!-- Header -->
				<?php include("header.php"); ?>
			<!-- /Header -->
			
			<!-- Page Wrapper -->
            <div class="page-wrapper">
			
                <div class="content container-fluid">
					
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
								<h3 class="page-title">Welcome Admin!</h3>
								<p></p>
								<ul class="breadcrumb">
									<li class="breadcrumb-item active">Dashboard</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->

					<div class="row">
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="card">
								<div class="card-body">
									<div class="dash-widget-header">
										<span class="dash-widget-icon bg-primary">
											<i class="fe fe-users"></i>
										</span>
										
									</div>
									<div class="dash-widget-info">
										
									<h6 style="text-align:center;">Total Registered Users: <?php echo $total_users; ?></h6>
									<canvas id="userChart" width="400" height="400"></canvas>
							
										<div class="progress progress-sm">
											<div class="progress-bar bg-primary w-50"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="card">
								<div class="card-body">
									<div class="dash-widget-header">
										<span class="dash-widget-icon bg-success">
											<i class="fe fe-users"></i>
										</span>
										
									</div>
									<div class="dash-widget-info">
										
										<h6 style="text-align:center;">Total Properties: <?php echo $total_count; ?></h6>
										<p><strong>Rent:</strong> <?php echo $rent_count; ?> | <strong>Sale:</strong> <?php echo $sale_count; ?></p>
										<canvas id="rentSaleChart" width="400" height="400"></canvas>

										<h6 class="text-muted"></h6>
										<div class="progress progress-sm">
											<div class="progress-bar bg-success w-50"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="card">
								<div class="card-body">
									<div class="dash-widget-header">
										<span class="dash-widget-icon bg-danger">
											<i class="fe fe-users"></i>
										</span>
										
									</div>
									<div class="dash-widget-info">
										
									<h6 style="text-align:center;">Total Feedback Entries: <?php echo $total_feedback; ?>></h6>
									<canvas id="feedbackChart" width="400" height="400"></canvas>
										
										<h6 class="text-muted"></h6>
										<div class="progress progress-sm">
											<div class="progress-bar bg-danger w-50"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="card">
								<div class="card-body">
									<div class="dash-widget-header">
										<span class="dash-widget-icon bg-warning">
											<i class="fe fe-users"></i>
										</span>
										
									</div>
									<div class="dash-widget-info">
									
										<h6 style="text-align:center;">Total Contact Entries: <?php echo $total_contacts; ?>></h6>
										<canvas id="contactChart" width="400" height="400"></canvas>
										
										<div class="progress progress-sm">
											<div class="progress-bar bg-warning w-50"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12 col-lg-6">
						
							
							
						</div>
						<div class="col-md-12 col-lg-6">
						
							
							
						</div>	
					</div>
				</div>			
			</div>
			<!-- /Page Wrapper -->
		
			<script>
const ctx = document.getElementById('userChart').getContext('2d');
const userChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Users'],
        datasets: [{
            label: 'Total Registered Users',
            data: [<?php echo $total_users; ?>],
            backgroundColor: ['#4CAF50'],
            borderColor: ['#388E3C'],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                precision: 0
            }
        }
    }
});
</script>
<script>
const ctx5 = document.getElementById('rentSaleChart').getContext('2d');
const rentSaleChart = new Chart(ctx5, {
    type: 'bar',
    data: {
        labels: ['Rent', 'Sale', 'Total'],
        datasets: [{
            label: 'Number of Properties',
            data: [<?php echo $rent_count; ?>, <?php echo $sale_count; ?>, <?php echo $total_count; ?>],
            backgroundColor: ['#2196F3', '#4CAF50', '#9C27B0'],
            borderColor: ['#1976D2', '#388E3C', '#7B1FA2'],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                precision: 0
            }
        }
    }
});
</script>


<script>
const ctx3 = document.getElementById('contactChart').getContext('2d');
const contactChart = new Chart(ctx3, {
    type: 'bar',
    data: {
        labels: ['Contacts'],
        datasets: [{
            label: 'Total Contact Entries',
            data: [<?php echo $total_contacts; ?>],
            backgroundColor: ['#03A9F4'],
            borderColor: ['#0288D1'],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                precision: 0
            }
        }
    }
});

const ctx4 = document.getElementById('feedbackChart').getContext('2d');
const feedbackChart = new Chart(ctx4, {
    type: 'bar',
    data: {
        labels: ['Feedback'],
        datasets: [{
            label: 'Total Feedback Entries',
            data: [<?php echo $total_feedback; ?>],
            backgroundColor: ['#E91E63'],
            borderColor: ['#C2185B'],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                precision: 0
            }
        }
    }
});
</script>
		<!-- /Main Wrapper -->
		
		<!-- jQuery -->
        <script src="assets/js/jquery-3.2.1.min.js"></script>
		
		<!-- Bootstrap Core JS -->
        <script src="assets/js/popper.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
		
		<!-- Slimscroll JS -->
        <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
		
		<script src="assets/plugins/raphael/raphael.min.js"></script>    
		<script src="assets/plugins/morris/morris.min.js"></script>  
		<script src="assets/js/chart.morris.js"></script>
		
		<!-- Custom JS -->
		<script  src="assets/js/script.js"></script>
		

    </body>

</html>
