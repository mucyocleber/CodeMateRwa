<?php
$page_title = "FAQs";
include 'includes/header.php';
?>

<main style="padding: 40px 20px; max-width: 800px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 60px;">
        <h1 style="font-size: 2.5rem; color: #1a202c; margin-bottom: 16px;">Frequently Asked Questions</h1>
        <p style="font-size: 1.1rem; color: #64748b; max-width: 600px; margin: 0 auto;">
            Find answers to common questions about our services, processes, and company.
        </p>
    </div>

    <div style="margin-bottom: 40px;">
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); overflow: hidden;">
            <div style="border-bottom: 1px solid #e5e7eb; padding: 24px; cursor: pointer;" onclick="toggleFaq(1)">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="color: #1a202c; margin: 0;">What services does CodeMateRwa offer?</h3>
                    <i class="fas fa-chevron-down" style="color: #64748b; transition: transform 0.3s;" id="icon-1"></i>
                </div>
            </div>
            <div style="padding: 0 24px; max-height: 0; overflow: hidden; transition: all 0.3s ease;" id="content-1">
                <div style="padding: 24px 0;">
                    <p style="color: #64748b; line-height: 1.6; margin: 0;">
                        We offer comprehensive web development, mobile app development, digital marketing, UI/UX design, and IT consulting services. Our team specializes in modern technologies and delivers custom solutions tailored to your business needs.
                    </p>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); overflow: hidden; margin-top: 16px;">
            <div style="border-bottom: 1px solid #e5e7eb; padding: 24px; cursor: pointer;" onclick="toggleFaq(2)">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="color: #1a202c; margin: 0;">How long does a typical project take?</h3>
                    <i class="fas fa-chevron-down" style="color: #64748b; transition: transform 0.3s;" id="icon-2"></i>
                </div>
            </div>
            <div style="padding: 0 24px; max-height: 0; overflow: hidden; transition: all 0.3s ease;" id="content-2">
                <div style="padding: 24px 0;">
                    <p style="color: #64748b; line-height: 1.6; margin: 0;">
                        Project timelines vary depending on complexity and scope. Simple websites typically take 2-4 weeks, while complex web applications can take 2-6 months. We provide detailed timelines during the initial consultation phase.
                    </p>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); overflow: hidden; margin-top: 16px;">
            <div style="border-bottom: 1px solid #e5e7eb; padding: 24px; cursor: pointer;" onclick="toggleFaq(3)">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="color: #1a202c; margin: 0;">Do you provide ongoing support and maintenance?</h3>
                    <i class="fas fa-chevron-down" style="color: #64748b; transition: transform 0.3s;" id="icon-3"></i>
                </div>
            </div>
            <div style="padding: 0 24px; max-height: 0; overflow: hidden; transition: all 0.3s ease;" id="content-3">
                <div style="padding: 24px 0;">
                    <p style="color: #64748b; line-height: 1.6; margin: 0;">
                        Yes, we offer comprehensive support and maintenance packages. This includes regular updates, security patches, performance optimization, and technical support to ensure your digital solutions continue to perform optimally.
                    </p>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); overflow: hidden; margin-top: 16px;">
            <div style="border-bottom: 1px solid #e5e7eb; padding: 24px; cursor: pointer;" onclick="toggleFaq(4)">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="color: #1a202c; margin: 0;">What is your pricing structure?</h3>
                    <i class="fas fa-chevron-down" style="color: #64748b; transition: transform 0.3s;" id="icon-4"></i>
                </div>
            </div>
            <div style="padding: 0 24px; max-height: 0; overflow: hidden; transition: all 0.3s ease;" id="content-4">
                <div style="padding: 24px 0;">
                    <p style="color: #64748b; line-height: 1.6; margin: 0;">
                        Our pricing is project-based and depends on the scope, complexity, and timeline. We provide transparent, detailed quotes after understanding your requirements. We also offer flexible payment plans to accommodate different budgets.
                    </p>
                </div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); overflow: hidden; margin-top: 16px;">
            <div style="border-bottom: 1px solid #e5e7eb; padding: 24px; cursor: pointer;" onclick="toggleFaq(5)">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="color: #1a202c; margin: 0;">Do you work with international clients?</h3>
                    <i class="fas fa-chevron-down" style="color: #64748b; transition: transform 0.3s;" id="icon-5"></i>
                </div>
            </div>
            <div style="padding: 0 24px; max-height: 0; overflow: hidden; transition: all 0.3s ease;" id="content-5">
                <div style="padding: 24px 0;">
                    <p style="color: #64748b; line-height: 1.6; margin: 0;">
                        Absolutely! While we're based in Rwanda, we work with clients globally. We have experience collaborating across different time zones and use modern communication tools to ensure seamless project delivery regardless of location.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div style="text-align: center; background: white; border-radius: 12px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <h2 style="color: #1a202c; margin-bottom: 16px;">Still Have Questions?</h2>
        <p style="color: #64748b; margin-bottom: 24px;">Can't find the answer you're looking for? We're here to help!</p>
        <a href="contact.php" style="display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600;">
            Contact Us
        </a>
    </div>
</main>

<script>
function toggleFaq(id) {
    const content = document.getElementById('content-' + id);
    const icon = document.getElementById('icon-' + id);
    
    if (content.style.maxHeight === '0px' || content.style.maxHeight === '') {
        content.style.maxHeight = content.scrollHeight + 'px';
        icon.style.transform = 'rotate(180deg)';
    } else {
        content.style.maxHeight = '0px';
        icon.style.transform = 'rotate(0deg)';
    }
}
</script>

<?php include 'includes/footer.php'; ?>