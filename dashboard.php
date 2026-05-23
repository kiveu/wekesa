<?php
include 'includes/auth.php';
include 'includes/header.php';
?>

<link rel="stylesheet" href="assets/css/dashboard.css">

<div class="dashboard-container">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">
            COLLEGE LMS
        </div>

        <ul>

            <li>
                <a href="dashboard.php">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="materials.php">
                    Materials
                </a>
            </li>

            <li>
                <a href="assignments.php">
                    Assignments
                </a>
            </li>

            <li>
                <a href="chat.php">
                    Chat
                </a>
            </li>

            <li>
                <a href="timetable.php">
                    Timetable
                </a>
            </li>

            <li>
                <a href="logout.php">
                    Logout
                </a>
            </li>

        </ul>

    </div>

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>

                <h1>
                    Welcome,
                    <?php echo $_SESSION['user']; ?>
                </h1>

                <p>
                    Role:
                    <?php echo strtoupper($_SESSION['role']); ?>
                </p>

            </div>

            <div class="profile-box">

                <img src="assets/images/user.png">

            </div>

        </div>

        <!-- CARDS -->

        <div class="cards">

            <div class="card">
                <h2>120</h2>
                <p>Students</p>
            </div>

            <div class="card">
                <h2>18</h2>
                <p>Courses</p>
            </div>

            <div class="card">
                <h2>35</h2>
                <p>Assignments</p>
            </div>

            <div class="card">
                <h2>98%</h2>
                <p>Attendance</p>
            </div>

        </div>

        <!-- STUDENT -->

        <?php if($_SESSION['role'] == 'student') { ?>

        <div class="panel-section">

            <h2>Student Portal</h2>

            <div class="action-buttons">

                <a href="materials.php">
                    <button>
                        View Materials
                    </button>
                </a>

                <a href="student/submit_assignment.php">
                    <button>
                        Submit Assignment
                    </button>
                </a>

                <a href="student/results.php">
                    <button>
                        Results
                    </button>
                </a>

            </div>

        </div>

        <?php } ?>

        <!-- ADMIN -->

        <?php if(
            $_SESSION['role'] == 'admin' ||
            $_SESSION['role'] == 'teacher'
        ) { ?>

        <div class="panel-section">

            <h2>Teacher/Admin Portal</h2>

            <div class="action-buttons">

                <a href="materials.php">
                    <button>
                        Upload Notes
                    </button>
                </a>

                <a href="assignments.php">
                    <button>
                        Create Assignment
                    </button>
                </a>

                <a href="admin/view_submissions.php">
                    <button>
                        View Submissions
                    </button>
                </a>

                <a href="admin/analytics.php">
                    <button>
                        Analytics
                    </button>
                </a>

            </div>

        </div>

        <?php } ?>

        <!-- VIDEO -->

        <div class="video-section">

            <h2>Latest Lecture</h2>

            <video controls>

                <source
                src="uploads/videos/lesson.mp4"
                type="video/mp4">

            </video>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>