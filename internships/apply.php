<?php
$page_title = "Apply for Internship";
include '../includes/header.php';
?>

<main>
    <section class="hero-section">
        <div class="container">
            <h1>Apply for Internship</h1>
            <p>Take the first step towards your tech career</p>
        </div>
    </section>
    
    <section class="application-form">
        <div class="container">
            <form class="internship-form">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" required>
                </div>
                <div class="form-group">
                    <label>Program Interest</label>
                    <select required>
                        <option>Software Development</option>
                        <option>Digital Marketing</option>
                        <option>UI/UX Design</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Submit Application</button>
            </form>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>