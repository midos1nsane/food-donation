<?php
// This file is created to replace a file-based database system.
// Data is hardcoded here to demonstrate functionality without external text files.

$feedbacks = [
    ['name' => 'Ahmed Mohamed', 'email' => 'ahmed@gmail.com', 'phone' => '01012345678', 'subject' => 'Login issues', 'message' => 'I am unable to log into my account despite entering the correct credentials.'],
    ['name' => 'Sara Ali', 'email' => 'sara@gmail.com', 'phone' => '01123456789', 'subject' => 'Registration problems', 'message' => 'The registration page shows an error when I try to create a new account.'],
    ['name' => 'Omar Hassan', 'email' => 'omar@gmail.com', 'phone' => '01234567890', 'subject' => 'Form not submitting', 'message' => 'The form does not submit after clicking the submit button.'],
    ['name' => 'Mariam Ibrahim', 'email' => 'mariam@gmail.com', 'phone' => '01556789012', 'subject' => 'Page loading error', 'message' => 'The services page takes too long to load and sometimes displays a blank screen.'],
    ['name' => 'Mostafa Adel', 'email' => 'mostafa@gmail.com', 'phone' => '01098765432', 'subject' => 'Broken links', 'message' => 'Several links on the homepage lead to missing pages.'],
    ['name' => 'Nour Mahmoud', 'email' => 'nour@gmail.com', 'phone' => '01199887766', 'subject' => 'Slow website performance', 'message' => 'The website becomes very slow when browsing different sections.'],
    ['name' => 'Youssef Ahmed', 'email' => 'youssef@gmail.com', 'phone' => '01211222333', 'subject' => 'Email not received', 'message' => 'I did not receive the confirmation email after signing up.'],
    ['name' => 'Fatma Khaled', 'email' => 'fatma@gmail.com', 'phone' => '01055667788', 'subject' => 'Password reset not working', 'message' => 'The password reset link is not being sent to my email address.'],
    ['name' => 'Ali Mahmoud', 'email' => 'ali@gmail.com', 'phone' => '01144556677', 'subject' => 'Validation errors in form', 'message' => 'The form rejects valid email addresses and phone numbers.'],
    ['name' => 'Hana Mohamed', 'email' => 'hana@gmail.com', 'phone' => '01277889900', 'subject' => 'Server error 500', 'message' => 'A server error appears whenever I submit a feedback form.'],
    ['name' => 'Karim Hassan', 'email' => 'karim@gmail.com', 'phone' => '01512345678', 'subject' => 'Database connection issue', 'message' => 'The website occasionally displays a database connection error.'],
    ['name' => 'Aya Tarek', 'email' => 'aya@gmail.com', 'phone' => '01066778899', 'subject' => 'UI not displaying correctly', 'message' => 'Some buttons and text are overlapping on the page.'],
    ['name' => 'Mahmoud Nabil', 'email' => 'mahmoud@gmail.com', 'phone' => '01122334455', 'subject' => 'Mobile responsiveness issue', 'message' => 'The navigation menu does not work correctly on mobile devices.'],
    ['name' => 'Reem Ahmed', 'email' => 'reem@gmail.com', 'phone' => '01233445566', 'subject' => 'File upload not working', 'message' => 'I cannot upload documents through the volunteer application form.'],
    ['name' => 'Mohamed Samir', 'email' => 'mohamed@gmail.com', 'phone' => '01544556677', 'subject' => 'Dropdown not loading options', 'message' => 'The service selection dropdown remains empty when the page loads.'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Feedback - Admin</title>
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
                        <li class="nav-item"><a class="nav-link" href="donations.php">Donations</a></li>
                        <li class="nav-item"><a class="nav-link active" href="feedback.php">Feedback</a></li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Website Feedback</h1>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Subject</th>
                                <th>Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($feedbacks as $feedback): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($feedback['name']); ?></td>
                                <td><?php echo htmlspecialchars($feedback['email']); ?></td>
                                <td><?php echo htmlspecialchars($feedback['phone']); ?></td>
                                <td><?php echo htmlspecialchars($feedback['subject']); ?></td>
                                <td><?php echo htmlspecialchars($feedback['message']); ?></td>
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