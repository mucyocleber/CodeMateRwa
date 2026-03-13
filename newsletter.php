<?php
$page_title = "Newsletter";
include 'includes/header.php';
?>

<main style="padding: 40px 20px; max-width: 800px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 60px;">
        <h1 style="font-size: 2.5rem; color: #1a202c; margin-bottom: 16px;">Newsletter</h1>
        <p style="font-size: 1.1rem; color: #64748b; max-width: 600px; margin: 0 auto;">
            Stay informed about the latest tech trends, company updates, and exclusive insights from CodeMateRwa.
        </p>
    </div>

    <div style="background: white; border-radius: 12px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-bottom: 40px;">
        <div style="text-align: center; margin-bottom: 32px;">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: #3b82f6; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-envelope-open" style="font-size: 32px; color: white;"></i>
            </div>
            <h2 style="color: #1a202c; margin-bottom: 12px;">Subscribe to Our Newsletter</h2>
            <p style="color: #64748b;">Get weekly updates delivered straight to your inbox.</p>
        </div>

        <form style="max-width: 400px; margin: 0 auto;">
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #374151; font-weight: 600; margin-bottom: 8px;">Email Address</label>
                <input type="email" required style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 16px; transition: border-color 0.2s;" placeholder="your@email.com">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #374151; font-weight: 600; margin-bottom: 8px;">Name (Optional)</label>
                <input type="text" style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 16px; transition: border-color 0.2s;" placeholder="Your Name">
            </div>
            <button type="submit" style="width: 100%; background: #3b82f6; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background-color 0.2s;">
                Subscribe Now
            </button>
        </form>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 40px;">
        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: center;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: #eff6ff; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-newspaper" style="font-size: 24px; color: #3b82f6;"></i>
            </div>
            <h3 style="color: #1a202c; margin-bottom: 8px;">Weekly Updates</h3>
            <p style="color: #64748b; font-size: 14px;">Latest tech news and company updates every week.</p>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: center;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: #f0fdf4; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-lightbulb" style="font-size: 24px; color: #10b981;"></i>
            </div>
            <h3 style="color: #1a202c; margin-bottom: 8px;">Exclusive Insights</h3>
            <p style="color: #64748b; font-size: 14px;">Expert tips and industry insights from our team.</p>
        </div>

        <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: center;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: #fefbeb; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-calendar" style="font-size: 24px; color: #f59e0b;"></i>
            </div>
            <h3 style="color: #1a202c; margin-bottom: 8px;">Event Notifications</h3>
            <p style="color: #64748b; font-size: 14px;">Be the first to know about upcoming events and workshops.</p>
        </div>
    </div>

    <div style="background: #f8fafc; border-radius: 12px; padding: 32px; text-align: center;">
        <h3 style="color: #1a202c; margin-bottom: 16px;">Previous Newsletters</h3>
        <p style="color: #64748b; margin-bottom: 24px;">Check out our recent newsletter editions to see what you've been missing.</p>
        <div style="display: flex; flex-direction: column; gap: 12px; max-width: 400px; margin: 0 auto;">
            <a href="#" style="display: block; background: white; padding: 16px; border-radius: 8px; text-decoration: none; color: #1a202c; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 600;">January 2024 Edition</span>
                    <span style="color: #64748b; font-size: 14px;">Jan 15</span>
                </div>
            </a>
            <a href="#" style="display: block; background: white; padding: 16px; border-radius: 8px; text-decoration: none; color: #1a202c; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 600;">December 2023 Edition</span>
                    <span style="color: #64748b; font-size: 14px;">Dec 15</span>
                </div>
            </a>
        </div>
    </div>
</main>

<style>
input:focus {
    outline: none;
    border-color: #3b82f6 !important;
}
button:hover {
    background: #2563eb !important;
}
a:hover {
    transform: translateY(-2px) !important;
}
</style>

<?php include 'includes/footer.php'; ?>