<?php
session_start();
require_once 'config/database.php';

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: services.php');
    exit;
}

// Get service details
try {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE slug = ? AND status = 'active'");
    $stmt->execute([$slug]);
    $service = $stmt->fetch();
    
    if (!$service) {
        header('Location: services.php');
        exit;
    }
    
    // Update view count
    $stmt = $pdo->prepare("UPDATE services SET views = views + 1 WHERE id = ?");
    $stmt->execute([$service['id']]);
    
    // Get related services
    $stmt = $pdo->prepare("SELECT * FROM services WHERE service_type = ? AND id != ? AND status = 'active' LIMIT 3");
    $stmt->execute([$service['service_type'], $service['id']]);
    $related_services = $stmt->fetchAll();
    
    // Get recent services
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id != ? AND status = 'active' ORDER BY created_at DESC LIMIT 4");
    $stmt->execute([$service['id']]);
    $recent_services = $stmt->fetchAll();
    
    // Get popular services
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id != ? AND status = 'active' ORDER BY views DESC LIMIT 4");
    $stmt->execute([$service['id']]);
    $popular_services = $stmt->fetchAll();
    
} catch (Exception $e) {
    header('Location: services.php');
    exit;
}

$page_title = $service['meta_title'] ?: $service['name'] . ' - CodeMateRwa';
$meta_description = $service['meta_description'] ?: $service['short_description'];

// Complexity colors
$complexity_colors = [
    'basic' => '#10b981',
    'standard' => '#3b82f6', 
    'advanced' => '#f59e0b',
    'enterprise' => '#ef4444'
];
$complexity_color = $complexity_colors[$service['complexity_level']] ?? '#3b82f6';

require_once 'includes/header.php';
?>

<style>
/* Top Header Banner */
.top-banner {
    position: relative;
    min-height: 500px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    -webkit-overflow-scrolling: touch;
}

.banner-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

.banner-bg-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.3;
}

.banner-gradient {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.9) 0%, rgba(51, 65, 85, 0.8) 100%);
}

.banner-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 32px;
    position: relative;
    z-index: 3;
}

.banner-breadcrumb a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s ease;
}

.banner-breadcrumb a:hover {
    color: white;
}

.banner-breadcrumb span {
    color: rgba(255, 255, 255, 0.5);
    font-size: 14px;
}

.banner-header {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 60px;
    align-items: center;
    position: relative;
    z-index: 3;
    width: 100%;
    max-width: 100%;
    overflow: hidden;
}

.banner-info {
    color: white;
}

.service-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}

.service-type {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    backdrop-filter: blur(10px);
}

.complexity-level {
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid;
    backdrop-filter: blur(10px);
}

.featured-tag {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}

.banner-title {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 16px;
    line-height: 1.2;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.banner-subtitle {
    font-size: 18px;
    line-height: 1.6;
    margin-bottom: 32px;
    opacity: 0.9;
    max-width: 500px;
}

.banner-actions {
    display: flex;
    gap: 16px;
}

.btn-primary-banner {
    background: linear-gradient(135deg, <?= $complexity_color ?> 0%, <?= $complexity_color ?>dd 100%);
    color: white;
    padding: 16px 32px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

.btn-primary-banner:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
}

.btn-secondary-banner {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    padding: 16px 32px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.btn-secondary-banner:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
}

.banner-stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    width: 100%;
    min-width: 0;
}

.stat-box {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.3s ease;
}

.stat-box:hover {
    background: rgba(255, 255, 255, 0.15);
    transform: translateY(-2px);
}

.stat-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, <?= $complexity_color ?> 0%, <?= $complexity_color ?>dd 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    flex-shrink: 0;
}

.stat-info {
    flex: 1;
}

.stat-value {
    display: block;
    font-size: 18px;
    font-weight: 700;
    color: white;
    margin-bottom: 4px;
}

.stat-label {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.7);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
    position: relative;
    z-index: 10;
}

.glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

body.dark .glass-card {
    background: rgba(15, 23, 42, 0.9);
    border-color: rgba(51, 65, 85, 0.3);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.animate-on-scroll.animate {
    opacity: 1;
    transform: translateY(0);
}

/* Content Cards */
.content-card {
    padding: 32px;
}

.content-title {
    font-size: 28px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
}

body.dark .content-title {
    color: #f1f5f9;
}

.title-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
}

.content-text {
    color: #64748b;
    line-height: 1.7;
    font-size: 18px;
    white-space: pre-line;
}

body.dark .content-text {
    color: #94a3b8;
}

.content-subtitle {
    font-size: 24px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
}

body.dark .content-subtitle {
    color: #f1f5f9;
}

.subtitle-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
}

.subtitle-icon.green {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 16px;
}

.feature-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    background: rgba(255, 255, 255, 0.5);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.feature-item:hover {
    background: rgba(255, 255, 255, 0.7);
}

.feature-check {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 12px;
    flex-shrink: 0;
    margin-top: 2px;
}

.feature-text {
    color: #374151;
    font-weight: 500;
    line-height: 1.5;
}

body.dark .feature-text {
    color: #e2e8f0;
}

body.dark .content-title,
body.dark .content-subtitle {
    color: #f8fafc;
}

body.dark .content-text {
    color: #cbd5e1;
}

body.dark .sidebar-title {
    color: #f8fafc;
}

body.dark .detail-item {
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid rgba(51, 65, 85, 0.4);
}

body.dark .detail-label {
    color: #cbd5e1;
}

body.dark .detail-value {
    color: #f8fafc;
}

body.dark .step-title {
    color: #f8fafc;
}

body.dark .step-description {
    color: #cbd5e1;
}

body.dark .requirements-text {
    color: #e2e8f0;
}

body.dark .tech-badge {
    background: rgba(59, 130, 246, 0.2);
    color: #93c5fd;
    border-color: rgba(59, 130, 246, 0.4);
}

body.dark .process-step {
    background: rgba(15, 23, 42, 0.6);
    border-color: rgba(51, 65, 85, 0.4);
}

body.dark .process-step:hover {
    background: rgba(15, 23, 42, 0.8);
}

body.dark .requirements-box {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
    border-left-color: <?= $complexity_color ?>;
}

body.dark .feature-item {
    background: rgba(15, 23, 42, 0.6);
    border-color: rgba(51, 65, 85, 0.4);
}

body.dark .feature-item:hover {
    background: rgba(15, 23, 42, 0.8);
}

/* Sidebar */
.sidebar-card {
    padding: 24px;
}

.sidebar-title {
    font-size: 20px;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.sidebar-title i {
    color: #3b82f6;
}

.details-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.detail-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 8px;
}

.detail-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #64748b;
    font-size: 14px;
}

.detail-label i {
    color: #3b82f6;
}

.detail-value {
    font-weight: 600;
    color: #1a202c;
    font-size: 14px;
}

/* Process Steps */
.process-steps {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.process-step {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 24px;
    background: rgba(255, 255, 255, 0.5);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.process-step:hover {
    background: rgba(255, 255, 255, 0.7);
    transform: translateY(-2px);
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, <?= $complexity_color ?> 0%, <?= $complexity_color ?>dd 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 16px;
    flex-shrink: 0;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
}

.step-content {
    flex: 1;
}

.step-title {
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 8px;
    font-size: 16px;
}

.step-description {
    color: #64748b;
    line-height: 1.6;
}

/* Requirements */
.requirements-box {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(139, 92, 246, 0.05) 100%);
    border-left: 4px solid <?= $complexity_color ?>;
    padding: 24px;
    border-radius: 0 12px 12px 0;
}

.requirements-text {
    color: #374151;
    line-height: 1.7;
    white-space: pre-line;
}

/* Gallery */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
}

.gallery-item {
    position: relative;
    aspect-ratio: 16/10;
    border-radius: 16px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.gallery-item:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

body.dark .gallery-item {
    background: rgba(15, 23, 42, 0.9);
    border-color: rgba(51, 65, 85, 0.3);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
}

body.dark .gallery-item:hover {
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
}

.gallery-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.gallery-item:hover .gallery-img {
    transform: scale(1.1);
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.8) 0%, rgba(139, 92, 246, 0.8) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.4s ease;
    color: white;
    font-size: 28px;
    backdrop-filter: blur(5px);
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.gallery-overlay::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 60px;
    height: 60px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.3s ease;
}

.gallery-item:hover .gallery-overlay::before {
    width: 80px;
    height: 80px;
    border-color: rgba(255, 255, 255, 0.6);
}

/* Tech Grid */
.tech-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.tech-badge {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    border: 1px solid rgba(59, 130, 246, 0.2);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.tech-badge:hover {
    background: rgba(59, 130, 246, 0.2);
    transform: translateY(-1px);
}

/* CTA Card */
.cta-card {
    background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
    color: white;
    padding: 32px 24px;
    text-align: center;
}

.cta-content {
    margin-bottom: 24px;
}

.cta-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 16px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.cta-title {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 8px;
}

.cta-text {
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.5;
}

.cta-button {
    display: block;
    width: 100%;
    background: white;
    color: #1a202c;
    padding: 16px 24px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.cta-button:hover {
    background: #f8fafc;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.cta-button i {
    margin-right: 8px;
}

/* Quick Links */
.quick-links {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.quick-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 10px;
    text-decoration: none;
    color: #64748b;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.quick-link:hover {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    transform: translateX(4px);
}

.quick-link i {
    width: 20px;
    color: #3b82f6;
    font-size: 14px;
}

body.dark .quick-link {
    background: rgba(15, 23, 42, 0.6);
    border-color: rgba(51, 65, 85, 0.4);
    color: #94a3b8;
}

body.dark .quick-link:hover {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
}

/* Service List */
.service-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.service-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.service-item:hover {
    background: rgba(59, 130, 246, 0.1);
    transform: translateX(4px);
}

.service-info {
    flex: 1;
}

.service-name {
    font-size: 14px;
    font-weight: 600;
    color: #1a202c;
    margin: 0 0 4px 0;
    line-height: 1.3;
}

.service-type,
.service-views {
    font-size: 12px;
    color: #64748b;
    margin: 0;
}

.service-item i {
    color: #3b82f6;
    font-size: 12px;
    transition: transform 0.3s ease;
}

.service-item:hover i {
    transform: translateX(2px);
}

body.dark .service-item {
    background: rgba(15, 23, 42, 0.6);
    border-color: rgba(51, 65, 85, 0.4);
}

body.dark .service-item:hover {
    background: rgba(59, 130, 246, 0.2);
}

body.dark .service-name {
    color: #f8fafc;
}

body.dark .service-type,
body.dark .service-views {
    color: #94a3b8;
}

/* Additional Icon Colors */
.subtitle-icon.purple {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
}

.subtitle-icon.orange {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

/* Lightbox */
.lightbox {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    animation: fadeIn 0.3s ease;
}

.lightbox-content {
    position: relative;
    max-width: 90%;
    max-height: 90%;
}

.lightbox-img {
    max-width: 100%;
    max-height: 100%;
    border-radius: 8px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
}

.lightbox-close {
    position: absolute;
    top: -40px;
    right: 0;
    color: white;
    font-size: 32px;
    cursor: pointer;
    transition: opacity 0.3s ease;
}

.lightbox-close:hover {
    opacity: 0.7;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Details Section */
.details-section {
    padding: 120px 0;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
}

body.dark .details-section {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
}

.details-wrapper {
    max-width: 1200px;
    margin: 0 auto;
}

.details-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 48px;
}

.main-content {
    display: flex;
    flex-direction: column;
    gap: 48px;
}

.sidebar {
    display: flex;
    flex-direction: column;
    gap: 24px;
}



@media (max-width: 768px) {
    * {
        box-sizing: border-box;
    }
    
    .container {
        padding: 0 12px;
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }
    
    .top-banner {
        min-height: 300px;
        padding: 16px 0;
        width: 100vw;
        margin-left: calc(-50vw + 50%);
    }
    
    .banner-header {
        grid-template-columns: 1fr;
        gap: 20px;
        text-align: center;
        width: 100%;
        padding: 0 12px;
    }
    
    .banner-info {
        width: 100%;
        max-width: 100%;
    }
    
    .banner-title {
        font-size: 24px;
        line-height: 1.2;
        word-wrap: break-word;
        hyphens: auto;
    }
    
    .banner-subtitle {
        font-size: 14px;
        line-height: 1.4;
    }
    
    .banner-actions {
        flex-direction: column;
        gap: 10px;
        width: 100%;
    }
    
    .btn-primary-banner,
    .btn-secondary-banner {
        width: 100%;
        max-width: 280px;
        padding: 12px 20px;
        font-size: 14px;
        margin: 0 auto;
    }
    
    .banner-stats-grid {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        width: 100%;
        max-width: 100%;
        margin: 0 auto;
    }
    
    .stat-box {
        padding: 10px 8px;
        min-width: 0;
        text-align: center;
    }
    
    .stat-icon {
        width: 32px;
        height: 32px;
        font-size: 14px;
        margin: 0 auto 8px;
    }
    
    .stat-info {
        text-align: center;
    }
    
    .stat-value {
        font-size: 13px;
    }
    
    .stat-label {
        font-size: 9px;
    }
    
    .service-meta {
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    
    .service-type,
    .complexity-level,
    .featured-tag {
        font-size: 10px;
        padding: 4px 12px;
    }
    
    .details-section {
        padding: 40px 0;
    }
    
    .details-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .content-card {
        padding: 16px;
        margin: 0 4px;
    }
    
    .content-title {
        font-size: 20px;
        flex-direction: column;
        gap: 8px;
        text-align: left;
    }
    
    .content-subtitle {
        font-size: 16px;
        flex-direction: column;
        gap: 6px;
        text-align: left;
    }
    
    .features-grid {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    
    .feature-item {
        padding: 10px 8px;
        flex-direction: column;
        text-align: center;
        gap: 8px;
    }
    
    .feature-check {
        margin: 0 auto;
    }
    
    .feature-text {
        font-size: 12px;
        text-align: center;
    }
    
    .gallery-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    
    .process-step {
        flex-direction: column;
        text-align: center;
        gap: 10px;
        padding: 16px;
    }
    
    .step-number {
        margin: 0 auto;
        width: 32px;
        height: 32px;
        font-size: 14px;
    }
    
    .sidebar-card {
        padding: 16px;
        margin: 0 4px;
    }
    
    .sidebar-title {
        font-size: 16px;
    }
    

    
    .tech-grid {
        gap: 6px;
    }
    
    .tech-badge {
        font-size: 11px;
        padding: 6px 12px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 8px;
    }
    
    .top-banner {
        min-height: 280px;
        padding: 12px 0;
    }
    
    .banner-header {
        padding: 0 8px;
    }
    
    .banner-title {
        font-size: 20px;
        line-height: 1.1;
    }
    
    .banner-subtitle {
        font-size: 13px;
    }
    
    .btn-primary-banner,
    .btn-secondary-banner {
        padding: 10px 16px;
        font-size: 13px;
        max-width: 240px;
    }
    
    .content-card {
        padding: 12px;
        margin: 0 2px;
    }
    
    .content-title {
        font-size: 18px;
    }
    
    .content-subtitle {
        font-size: 14px;
    }
    
    .sidebar-card {
        padding: 12px;
        margin: 0 2px;
    }
    
    .service-item {
        padding: 8px 10px;
    }
    
    .service-name {
        font-size: 12px;
        line-height: 1.2;
    }
    
    .service-type,
    .service-views {
        font-size: 10px;
    }
    
    .section-title {
        font-size: 20px;
    }
    
    .related-content {
        padding: 16px;
    }
    

}

/* iOS Safari specific fixes */
@supports (-webkit-touch-callout: none) {
    .glass-card {
        -webkit-backdrop-filter: blur(20px);
    }
    
    .btn-primary-banner,
    .btn-secondary-banner {
        -webkit-appearance: none;
        border-radius: 12px;
    }
    
    .gallery-item {
        -webkit-transform: translateZ(0);
        transform: translateZ(0);
    }
}
</style>

<!-- Top Header Banner -->
<section class="top-banner">
    <div class="banner-bg">
        <?php if (!empty($service['image'])): ?>
            <img src="uploads/services/<?= htmlspecialchars($service['image']) ?>" alt="<?= htmlspecialchars($service['name']) ?>" class="banner-bg-img">
        <?php endif; ?>
        <div class="banner-gradient"></div>
    </div>
    <div class="container">
        <div class="banner-breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="services.php">Services</a>
            <span>/</span>
            <span><?= htmlspecialchars($service['name']) ?></span>
        </div>
        <div class="banner-header">
            <div class="banner-info">
                <div class="service-meta">
                    <span class="service-type"><?= ucfirst(str_replace('_', ' ', $service['service_type'])) ?></span>
                    <span class="complexity-level" style="background: <?= $complexity_color ?>20; color: <?= $complexity_color ?>; border-color: <?= $complexity_color ?>40;">
                        <?= ucfirst($service['complexity_level']) ?>
                    </span>
                    <?php if ($service['is_featured']): ?>
                        <span class="featured-tag">
                            <i class="fas fa-star"></i> Featured
                        </span>
                    <?php endif; ?>
                </div>
                <h1 class="banner-title"><?= htmlspecialchars($service['name']) ?></h1>
                <p class="banner-subtitle"><?= htmlspecialchars($service['short_description']) ?></p>
                <div class="banner-actions">
                    <a href="contact.php?service=<?= urlencode($service['slug']) ?>" class="btn-primary-banner">
                        <i class="fas fa-paper-plane"></i>
                        Get Quote Now
                    </a>
                    <a href="#details" class="btn-secondary-banner">
                        <i class="fas fa-info-circle"></i>
                        View Details
                    </a>
                </div>
            </div>
            <div class="banner-stats-grid">
                <div class="stat-box">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-value"><?= htmlspecialchars($service['delivery_time'] ?: 'Custom') ?></span>
                        <span class="stat-label">Delivery Time</span>
                    </div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-value"><?= ucfirst(str_replace('_', ' ', $service['target_audience'])) ?></span>
                        <span class="stat-label">Target Audience</span>
                    </div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-value"><?= number_format($service['views']) ?></span>
                        <span class="stat-label">Views</span>
                    </div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon">
                        <i class="fas fa-redo"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-value"><?= $service['revision_rounds'] ?></span>
                        <span class="stat-label">Revisions</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modern Service Details -->
<section id="details" class="details-section">
    <div class="container">
        <div class="details-wrapper">
            <div class="details-grid">
                <!-- Main Content -->
                <div class="main-content">
                    <div class="content-card glass-card animate-on-scroll" data-delay="0">
                        <h2 class="content-title">
                            <div class="title-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            Service Overview
                        </h2>
                        <div class="content-text">
                            <?= htmlspecialchars($service['description']) ?>
                        </div>
                    </div>
                    
                    <?php if (!empty($service['features'])): ?>
                        <div class="content-card glass-card animate-on-scroll" data-delay="100">
                            <h3 class="content-subtitle">
                                <div class="subtitle-icon green">
                                    <i class="fas fa-star"></i>
                                </div>
                                Key Features
                            </h3>
                            <div class="features-grid">
                                <?php 
                                $features = json_decode($service['features'], true) ?: explode(',', $service['features']);
                                if (is_array($features)):
                                    foreach ($features as $index => $feature): ?>
                                        <div class="feature-item">
                                            <div class="feature-check">
                                                <i class="fas fa-check"></i>
                                            </div>
                                            <span class="feature-text"><?= htmlspecialchars(trim($feature)) ?></span>
                                        </div>
                                    <?php endforeach;
                                endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($service['gallery_images'])): ?>
                        <div class="content-card glass-card animate-on-scroll" data-delay="150">
                            <h3 class="content-subtitle">
                                <div class="subtitle-icon purple">
                                    <i class="fas fa-images"></i>
                                </div>
                                Gallery
                            </h3>
                            <div class="gallery-grid">
                                <?php 
                                $gallery = json_decode($service['gallery_images'], true);
                                if (is_array($gallery)):
                                    foreach ($gallery as $index => $image): ?>
                                        <div class="gallery-item" onclick="openLightbox('<?= htmlspecialchars($image) ?>')">
                                            <img src="uploads/services/gallery/<?= htmlspecialchars($image) ?>" alt="Gallery Image" class="gallery-img">
                                            <div class="gallery-overlay">
                                                <i class="fas fa-expand"></i>
                                            </div>
                                        </div>
                                    <?php endforeach;
                                endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($service['process_steps'])): ?>
                        <div class="content-card glass-card animate-on-scroll" data-delay="200">
                            <h3 class="content-subtitle">
                                <div class="subtitle-icon purple">
                                    <i class="fas fa-route"></i>
                                </div>
                                Our Process
                            </h3>
                            <div class="process-steps">
                                <?php 
                                $steps = json_decode($service['process_steps'], true);
                                if (is_array($steps)):
                                    foreach ($steps as $index => $step): ?>
                                        <div class="process-step">
                                            <div class="step-number">
                                                <?= $index + 1 ?>
                                            </div>
                                            <div class="step-content">
                                                <div class="step-title">Step <?= $index + 1 ?></div>
                                                <div class="step-description"><?= htmlspecialchars($step) ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach;
                                endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($service['requirements'])): ?>
                        <div class="content-card glass-card animate-on-scroll" data-delay="300">
                            <h3 class="content-subtitle">
                                <div class="subtitle-icon orange">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                                What We Need From You
                            </h3>
                            <div class="requirements-box">
                                <div class="requirements-text">
                                    <?= htmlspecialchars($service['requirements']) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Modern Sidebar -->
                <div class="sidebar">
                    <!-- Service Info -->
                    <div class="sidebar-card glass-card animate-on-scroll" data-delay="400">
                        <h4 class="sidebar-title">
                            <i class="fas fa-info-circle"></i>
                            Service Details
                        </h4>
                        <div class="details-list">
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-clock"></i>
                                    <span>Delivery:</span>
                                </div>
                                <span class="detail-value"><?= htmlspecialchars($service['delivery_time'] ?: 'Contact us') ?></span>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-layer-group"></i>
                                    <span>Complexity:</span>
                                </div>
                                <span class="detail-value"><?= ucfirst($service['complexity_level']) ?></span>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-redo"></i>
                                    <span>Revisions:</span>
                                </div>
                                <span class="detail-value"><?= $service['revision_rounds'] ?> rounds</span>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="fas fa-headset"></i>
                                    <span>Support:</span>
                                </div>
                                <span class="detail-value"><?= $service['support_included'] ? 'Included' : 'Not included' ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (!empty($service['technologies'])): ?>
                        <div class="sidebar-card glass-card animate-on-scroll" data-delay="500">
                            <h4 class="sidebar-title">
                                <i class="fas fa-code"></i>
                                Technologies
                            </h4>
                            <div class="tech-grid">
                                <?php 
                                $technologies = json_decode($service['technologies'], true) ?: explode(',', $service['technologies']);
                                if (is_array($technologies)):
                                    foreach ($technologies as $tech): ?>
                                        <span class="tech-badge">
                                            <?= htmlspecialchars(trim($tech)) ?>
                                        </span>
                                    <?php endforeach;
                                endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Recent Services -->
                    <?php if (!empty($recent_services)): ?>
                        <div class="sidebar-card glass-card animate-on-scroll" data-delay="550">
                            <h4 class="sidebar-title">
                                <i class="fas fa-clock"></i>
                                Recent Services
                            </h4>
                            <div class="service-list">
                                <?php foreach ($recent_services as $recent): ?>
                                    <a href="service-details.php?slug=<?= urlencode($recent['slug']) ?>" class="service-item">
                                        <div class="service-info">
                                            <h5 class="service-name"><?= htmlspecialchars($recent['name']) ?></h5>
                                            <span class="service-type"><?= ucfirst(str_replace('_', ' ', $recent['service_type'])) ?></span>
                                        </div>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Popular Services -->
                    <?php if (!empty($popular_services)): ?>
                        <div class="sidebar-card glass-card animate-on-scroll" data-delay="575">
                            <h4 class="sidebar-title">
                                <i class="fas fa-fire"></i>
                                Popular Services
                            </h4>
                            <div class="service-list">
                                <?php foreach ($popular_services as $popular): ?>
                                    <a href="service-details.php?slug=<?= urlencode($popular['slug']) ?>" class="service-item">
                                        <div class="service-info">
                                            <h5 class="service-name"><?= htmlspecialchars($popular['name']) ?></h5>
                                            <span class="service-views"><?= number_format($popular['views']) ?> views</span>
                                        </div>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Modern CTA -->
                    <div class="cta-card glass-card animate-on-scroll" data-delay="600">
                        <div class="cta-content">
                            <div class="cta-icon">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <h4 class="cta-title">Ready to Get Started?</h4>
                            <p class="cta-text">Let's discuss your project and create something amazing together.</p>
                        </div>
                        <a href="contact.php?service=<?= urlencode($service['slug']) ?>" class="cta-button">
                            <i class="fas fa-comments"></i>Start Project
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>





<script>
// Modern scroll animations
function initScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.dataset.delay || 0;
                setTimeout(() => {
                    entry.target.classList.add('animate');
                }, delay);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    document.querySelectorAll('.animate-on-scroll').forEach(item => {
        observer.observe(item);
    });
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Lightbox functionality
function openLightbox(imageSrc) {
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox';
    lightbox.innerHTML = `
        <div class="lightbox-content">
            <span class="lightbox-close">&times;</span>
            <img src="uploads/services/gallery/${imageSrc}" alt="Gallery Image" class="lightbox-img">
        </div>
    `;
    
    document.body.appendChild(lightbox);
    document.body.style.overflow = 'hidden';
    
    // Close lightbox
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox || e.target.classList.contains('lightbox-close')) {
            document.body.removeChild(lightbox);
            document.body.style.overflow = 'auto';
        }
    });
    
    // Close with Escape key
    document.addEventListener('keydown', function escapeHandler(e) {
        if (e.key === 'Escape') {
            if (document.body.contains(lightbox)) {
                document.body.removeChild(lightbox);
                document.body.style.overflow = 'auto';
            }
            document.removeEventListener('keydown', escapeHandler);
        }
    });
}

// Initialize on load
window.addEventListener('load', () => {
    initScrollAnimations();
});
</script>

<?php require_once 'includes/footer.php'; ?>