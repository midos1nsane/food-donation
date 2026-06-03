<?php
// This file is created to replace a file-based database system.
// Data is hardcoded here to demonstrate functionality without external text files.

$donations = [
    ['name' => 'Ahmed Hassan', 'email' => 'ahmed.hassan87@gmail.com', 'amount' => 250, 'comment' => 'May God accept it. Please use it for food boxes.'],
    ['name' => 'Mona El-Sayed', 'email' => 'mona.elsayed22@yahoo.com', 'amount' => 500, 'comment' => 'In memory of my father. Thank you for what you do.'],
    ['name' => 'Youssef Adel', 'email' => 'y.adel1999@outlook.com', 'amount' => 1000, 'comment' => 'For medical support for families in need.'],
    ['name' => 'Sara Mahmoud', 'email' => 'sara.mahmoud.dev@gmail.com', 'amount' => 150, 'comment' => 'Small help, big hope. Keep going.'],
    ['name' => 'Omar Khalil', 'email' => 'omar.khalil@icloud.com', 'amount' => 2000, 'comment' => 'For emergency relief. Please prioritize the most urgent cases.'],
    ['name' => 'Nouran Ali', 'email' => 'nouran.ali18@gmail.com', 'amount' => 300, 'comment' => 'Happy to support your mission. God bless you all.'],
    ['name' => 'Karim Mostafa', 'email' => 'karim.mostafa@proton.me', 'amount' => 750, 'comment' => 'Donation for children education and supplies.'],
    ['name' => 'midos', 'email' => '3123123@', 'amount' => 1111, 'comment' => '123123'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Donations - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="adminstyle.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Admin Panel</a>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="#">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link active" href="donations.php">Donations</a></li>
                        <li class="nav-item"><a class="nav-link" href="feedback.php">Feedback</a></li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Donations</h1>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Amount (EGP)</th>
                                <th>Comment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donations as $donation): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($donation['name']); ?></td>
                                <td><?php echo htmlspecialchars($donation['email']); ?></td>
                                <td><?php echo htmlspecialchars($donation['amount']); ?></td>
                                <td><?php echo htmlspecialchars($donation['comment']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>