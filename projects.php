<?php
$page_title = "Portfolio";
include 'includes/header.php';
?>

<main style="padding: 40px 20px; max-width: 1200px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 60px;">
        <h1 style="font-size: 2.5rem; color: #1a202c; margin-bottom: 16px;">Our Portfolio</h1>
        <p style="font-size: 1.1rem; color: #64748b; max-width: 600px; margin: 0 auto;">
            Explore our latest projects and see how we've helped businesses transform their digital presence.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; margin-bottom: 60px;">
        <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
            <div style="height: 200px; background: linear-gradient(135deg, #3b82f6, #1d4ed8); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-laptop-code" style="font-size: 64px; color: white;"></i>
            </div>
            <div style="padding: 24px;">
                <h3 style="color: #1a202c; margin-bottom: 12px;">Web Application</h3>
                <p style="color: #64748b; line-height: 1.6; margin-bottom: 16px;">
                    A modern web application built with cutting-edge technologies for enhanced user experience.
                </p>
                <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px;">
                    <span style="background: #eff6ff; color: #3b82f6; padding: 4px 8px; border-radius: 4px; font-size: 12px;">React</span>
                    <span style="background: #f0fdf4; color: #10b981; padding: 4px 8px; border-radius: 4px; font-size: 12px;">Node.js</span>
                    <span style="background: #fefbeb; color: #f59e0b; padding: 4px 8px; border-radius: 4px; font-size: 12px;">MongoDB</span>
                </div>
                <a href="#" style="color: #3b82f6; text-decoration: none; font-weight: 600;">View Project →</a>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
            <div style="height: 200px; background: linear-gradient(135deg, #10b981, #047857); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-mobile-alt" style="font-size: 64px; color: white;"></i>
            </div>
            <div style="padding: 24px;">
                <h3 style="color: #1a202c; margin-bottom: 12px;">Mobile App</h3>
                <p style="color: #64748b; line-height: 1.6; margin-bottom: 16px;">
                    Cross-platform mobile application with intuitive design and seamless performance.
                </p>
                <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px;">
                    <span style="background: #f0fdf4; color: #10b981; padding: 4px 8px; border-radius: 4px; font-size: 12px;">Flutter</span>
                    <span style="background: #eff6ff; color: #3b82f6; padding: 4px 8px; border-radius: 4px; font-size: 12px;">Firebase</span>
                    <span style="background: #faf5ff; color: #8b5cf6; padding: 4px 8px; border-radius: 4px; font-size: 12px;">API</span>
                </div>
                <a href="#" style="color: #10b981; text-decoration: none; font-weight: 600;">View Project →</a>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
            <div style="height: 200px; background: linear-gradient(135deg, #f59e0b, #d97706); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-chart-line" style="font-size: 64px; color: white;"></i>
            </div>
            <div style="padding: 24px;">
                <h3 style="color: #1a202c; margin-bottom: 12px;">Digital Marketing</h3>
                <p style="color: #64748b; line-height: 1.6; margin-bottom: 16px;">
                    Comprehensive digital marketing campaign that increased client engagement by 300%.
                </p>
                <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px;">
                    <span style="background: #fefbeb; color: #f59e0b; padding: 4px 8px; border-radius: 4px; font-size: 12px;">SEO</span>
                    <span style="background: #fef2f2; color: #ef4444; padding: 4px 8px; border-radius: 4px; font-size: 12px;">Social Media</span>
                    <span style="background: #f0fdf4; color: #10b981; padding: 4px 8px; border-radius: 4px; font-size: 12px;">Analytics</span>
                </div>
                <a href="#" style="color: #f59e0b; text-decoration: none; font-weight: 600;">View Project →</a>
            </div>
        </div>
    </div>

    <div style="text-align: center; background: white; border-radius: 12px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <h2 style="color: #1a202c; margin-bottom: 16px;">Have a Project in Mind?</h2>
        <p style="color: #64748b; margin-bottom: 24px;">Let's discuss how we can bring your ideas to life with our expertise.</p>
        <a href="contact.php" style="display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600;">
            Start Your Project
        </a>
    </div>
</main>

<?php include 'includes/footer.php'; ?>