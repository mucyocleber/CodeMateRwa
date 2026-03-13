<?php
require_once '../includes/auth_check.php';
$page_title = 'Projects Management';

$projects = [
    ['id' => 1, 'title' => 'E-commerce Platform', 'progress' => 85, 'status' => 'active', 'client' => 'TechCorp', 'budget' => 45000, 'team_size' => 5],
    ['id' => 2, 'title' => 'Mobile Banking App', 'progress' => 60, 'status' => 'active', 'client' => 'FinanceBank', 'budget' => 75000, 'team_size' => 8],
    ['id' => 3, 'title' => 'Analytics Dashboard', 'progress' => 100, 'status' => 'completed', 'client' => 'DataCorp', 'budget' => 32000, 'team_size' => 4]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - CodeMateRwa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container { max-width: 1400px; margin: 0 auto; padding: 2rem; }
        
        .header { background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); border-radius: 20px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 20px 60px rgba(0,0,0,0.1); }
        .header-content { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .header-icon { width: 60px; height: 60px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; }
        .header-text h1 { font-size: 2.5rem; font-weight: 800; color: #1e293b; margin-bottom: 0.5rem; }
        .header-text p { color: #64748b; font-size: 1.1rem; }
        
        .btn { padding: 0.75rem 1.5rem; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-primary { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(139,92,246,0.4); }
        .btn-secondary { background: rgba(255,255,255,0.9); color: #1e293b; border: 1px solid rgba(0,0,0,0.1); }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); border-radius: 16px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0,0,0,0.1); transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-4px); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white; margin-bottom: 1rem; }
        .stat-value { font-size: 2rem; font-weight: 800; color: #1e293b; }
        .stat-label { font-size: 0.9rem; color: #64748b; font-weight: 500; }
        
        .projects-container { background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); border-radius: 20px; padding: 2rem; box-shadow: 0 20px 60px rgba(0,0,0,0.1); }
        .projects-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(400px, 1fr)); gap: 1.5rem; margin-top: 2rem; }
        
        .project-card { background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s ease; position: relative; overflow: hidden; }
        .project-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,0.15); }
        .project-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }
        
        .project-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; }
        .project-title { font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem; }
        .project-client { font-size: 0.9rem; color: #64748b; }
        
        .project-progress { margin: 1.5rem 0; }
        .progress-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; }
        .progress-label { font-size: 0.9rem; color: #64748b; font-weight: 500; }
        .progress-value { font-size: 0.9rem; font-weight: 700; color: #1e293b; }
        .progress-bar { width: 100%; height: 8px; background: #f1f5f9; border-radius: 4px; overflow: hidden; }
        .progress-fill { height: 100%; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 4px; transition: width 0.3s ease; }
        
        .project-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin: 1.5rem 0; }
        .meta-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #64748b; }
        .meta-value { font-weight: 600; color: #1e293b; }
        
        .status-active { background: #dcfce7; color: #166534; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600; }
        .status-completed { background: #e0f2fe; color: #0891b2; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600; }
        .status-paused { background: #fef3c7; color: #92400e; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600; }
        
        .project-actions { display: flex; gap: 0.5rem; margin-top: 1rem; }
        .btn-sm { padding: 0.5rem 1rem; font-size: 0.85rem; }
        .btn-edit { background: #3b82f6; color: white; }
        .btn-delete { background: #ef4444; color: white; }
        .btn-view { background: #10b981; color: white; }
        
        @media (max-width: 768px) {
            .container { padding: 1rem; }
            .header-content { flex-direction: column; text-align: center; }
            .header-text h1 { font-size: 2rem; }
            .projects-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div class="header-icon"><i class="fas fa-rocket"></i></div>
                    <div class="header-text">
                        <h1>Projects Management</h1>
                        <p>Track and manage your project portfolio</p>
                    </div>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <a href="../dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
                    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Project</a>
                </div>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: #8b5cf6;"><i class="fas fa-project-diagram"></i></div>
                <div class="stat-value">156</div>
                <div class="stat-label">Total Projects</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #10b981;"><i class="fas fa-play"></i></div>
                <div class="stat-value">23</div>
                <div class="stat-label">Active Projects</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #f59e0b;"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-value">$2.1M</div>
                <div class="stat-label">Total Revenue</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #ef4444;"><i class="fas fa-chart-line"></i></div>
                <div class="stat-value">87%</div>
                <div class="stat-label">Success Rate</div>
            </div>
        </div>
        
        <div class="projects-container">
            <h2>All Projects</h2>
            <div class="projects-grid">
                <?php foreach ($projects as $project): ?>
                <div class="project-card">
                    <div class="project-header">
                        <div>
                            <h3 class="project-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                            <div class="project-client">Client: <?php echo htmlspecialchars($project['client']); ?></div>
                        </div>
                        <span class="status-<?php echo $project['status']; ?>"><?php echo ucfirst($project['status']); ?></span>
                    </div>
                    
                    <div class="project-progress">
                        <div class="progress-header">
                            <span class="progress-label">Progress</span>
                            <span class="progress-value"><?php echo $project['progress']; ?>%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $project['progress']; ?>%"></div>
                        </div>
                    </div>
                    
                    <div class="project-meta">
                        <div class="meta-item">
                            <i class="fas fa-dollar-sign"></i>
                            <span>Budget: <span class="meta-value">$<?php echo number_format($project['budget']); ?></span></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-users"></i>
                            <span>Team: <span class="meta-value"><?php echo $project['team_size']; ?> members</span></span>
                        </div>
                    </div>
                    
                    <div class="project-actions">
                        <a href="edit.php?id=<?php echo $project['id']; ?>" class="btn btn-edit btn-sm"><i class="fas fa-edit"></i> Edit</a>
                        <a href="view.php?id=<?php echo $project['id']; ?>" class="btn btn-view btn-sm"><i class="fas fa-eye"></i> View</a>
                        <button class="btn btn-delete btn-sm" onclick="deleteProject(<?php echo $project['id']; ?>)"><i class="fas fa-trash"></i> Delete</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <script>
        function deleteProject(id) {
            if (confirm('Are you sure you want to delete this project?')) {
                alert('Project deleted successfully!');
                location.reload();
            }
        }
        
        window.addEventListener('load', function() {
            document.querySelectorAll('.stat-value').forEach(stat => {
                const finalValue = stat.textContent;
                stat.textContent = '0';
                animateValue(stat, 0, parseFloat(finalValue.replace(/[^0-9.]/g, '')), 2000, finalValue.includes('$') || finalValue.includes('%'));
            });
            
            document.querySelectorAll('.progress-fill').forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => { bar.style.width = width; }, 500);
            });
        });
        
        function animateValue(element, start, end, duration, hasSymbol) {
            const startTime = performance.now();
            const originalText = element.textContent;
            
            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const current = start + (end - start) * progress;
                
                if (hasSymbol) {
                    if (originalText.includes('$')) {
                        element.textContent = '$' + (current / 1000000).toFixed(1) + 'M';
                    } else if (originalText.includes('%')) {
                        element.textContent = Math.floor(current) + '%';
                    }
                } else {
                    element.textContent = Math.floor(current);
                }
                
                if (progress < 1) requestAnimationFrame(update);
            }
            requestAnimationFrame(update);
        }
    </script>
</body>
</html>