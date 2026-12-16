<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Portal</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>

<header class="header">
    <div class="logo">EDU<span>PORTAL</span></div>
    <nav>Student Admission 2026-27</nav>
</header>

<section class="hero">
    <div class="hero-content">
        <span class="tag">ADMISSIONS OPEN</span>
        <h1>Begin Your Journey<br>With Us.</h1>
        <p>
            Register today and take the first step towards
            building your successful future.
        </p>
    </div>
</section>

<main class="container">

    <div class="form-heading">
        <h2>Student Registration</h2>
        <p>Please fill in your details carefully.</p>
    </div>

    <form action="submit.php" method="POST" id="registrationForm">

        <h3>Personal Information</h3>

        <div class="form-grid">

            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name"
                       placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email"
                       placeholder="example@gmail.com" required>
            </div>

            <div class="form-group">
                <label>Mobile Number *</label>
                <input type="tel" name="phone" id="phone"
                       placeholder="10-digit mobile number"
                       pattern="[0-9]{10}" maxlength="10" required>
            </div>

            <div class="form-group">
                <label>Date of Birth *</label>
                <input type="date" name="dob" id="dob" required>
            </div>

            <div class="form-group">
                <label>Gender *</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Course *</label>
                <select name="course" required>
                    <option value="">Select Course</option>
                    <option>B.E. Computer Science</option>
                    <option>B.E. Information Science</option>
                    <option>B.E. Electronics</option>
                    <option>BCA</option>
                    <option>BBA</option>
                    <option>B.Com</option>
                </select>
            </div>

        </div>

        <h3>Address Information</h3>

        <div class="form-group">
            <label>Full Address *</label>
            <textarea name="address" rows="4"
                placeholder="Enter your complete address"
                required></textarea>
        </div>

        <div class="form-group checkbox-group">
            <input type="checkbox" id="agree" required>
            <label for="agree">
                I confirm that the information provided is correct.
            </label>
        </div>

        <button type="submit" class="submit-btn">
            Submit Registration →
        </button>

        <p class="note">* All fields are mandatory.</p>

    </form>
</main>

<footer>
    <p>© 2026 EDU PORTAL | Student Registration System</p>
</footer>

</body>
</html>