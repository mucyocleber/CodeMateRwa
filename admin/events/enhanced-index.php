<?php
require_once '../includes/auth_check.php';
$page_title = 'Events Management';

$events = [
    ['id' => 1, 'title' => 'Tech Conference 2024', 'date' => '2024-03-15', 'status' => 'upcoming', 'attendees' => 250, 'type' => 'Conference'],
    ['id' => 2, 'title' => 'Web Dev Workshop', 'date' => '2024-03-22', 'status' => 'upcoming', 'attendees' => 45, 'type' => 'Workshop'],
    ['id' => 3, 'title' => 'Networking Meetup', 'date' => '2024-02-28', 'status' => 'completed', 'attendees' => 80, 'type' => 'Meetup']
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
        .header-icon { width: 60px; height: 60px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; }
        .header-text h1 { font-size: 2.5rem; font-weight: 800; color: #1e293b; margin-bottom: 0.5rem; }
        .header-text p { color: #64748b; font-size: 1.1rem; }
        
        .btn { padding: 0.75rem 1.5rem; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-primary { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(16,185,129,0.4); }
        .btn-secondary { background: rgba(255,255,255,0.9); color: #1e293b; border: 1px solid rgba(0,0,0,0.1); }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); border-radius: 16px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0,0,0,0.1); transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-4px); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white; margin-bottom: 1rem; }
        .stat-value { font-size: 2rem; font-weight: 800; color: #1e293b; }
        .stat-label { font-size: 0.9rem; color: #64748b; font-weight: 500; }
        
        .events-container { background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); border-radius: 20px; padding: 2rem; box-shadow: 0 20px 60px rgba(0,0,0,0.1); }
        .events-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 1.5rem; margin-top: 2rem; }
        
        .event-card { background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s ease; position: relative; overflow: hidden; }
        .event-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,0.15); }
        .event-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        
        .event-date { position: absolute; top: 1rem; right: 1rem; background: #f1f5f9; padding: 0.5rem; border-radius: 8px; text-align: center; min-width: 60px; }
        .event-day { font-size: 1.5rem; font-weight: 800; color: #1e293b; }
        .event-month { font-size: 0.8rem; color: #64748b; font-weight: 500; }
        
        .event-type { display: inline-block; padding: 0.25rem 0.75rem; background: #e0f2fe; color: #0891b2; border-radius: 8px; font-size: 0.8rem; font-weight: 500; margin-bottom: 1rem; }
        .event-title { font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 0.75rem; line-height: 1.4; }
        
        .event-meta { display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #f1f5f9; }
        .event-attendees { display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #64748b; }
        
        .status-upcoming { background: #dcfce7; color: #166534; }
        .status-completed { background: #f3f4f6; color: #374151; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        
        .event-actions { display: flex; gap: 0.5rem; margin-top: 1rem; }
        .btn-sm { padding: 0.5rem 1rem; font-size: 0.85rem; }
        .btn-edit { background: #3b82f6; color: white; }
        .btn-delete { background: #ef4444; color: white; }
        .btn-view { background: #10b981; color: white; }
        
        @media (max-width: 768px) {
            .container { padding: 1rem; }
            .header-content { flex-direction: column; text-align: center; }
            .header-text h1 { font-size: 2rem; }
            .events-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div class="header-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="header-text">
                        <h1>Events Management</h1>
                        <p>Organize and manage your events</p>
                    </div>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <a href="../dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
                    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Event</a>
                </div>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: #10b981;"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-value">23</div>
                <div class="stat-label">Total Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #3b82f6;"><i class="fas fa-clock"></i></div>
                <div class="stat-value">8</div>
                <div class="stat-label">Upcoming</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #f59e0b;"><i class="fas fa-users"></i></div>
                <div class="stat-value">1.2K</div>
                <div class="stat-label">Total Attendees</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #ef4444;"><i class="fas fa-chart-line"></i></div>
                <div class="stat-value">94%</div>
                <div class="stat-label">Success Rate</div>
            </div>
        </div>
        
        <div class="events-container">
            <h2>All Events</h2>
            <div class="events-grid">
                <?php foreach ($events as $event): 
                    $date = new DateTime($event['date']);
                ?>
                <div class="event-card">
                    <div class="event-date">
                        <div class="event-day"><?php echo $date->format('d'); ?></div>
                        <div class="event-month"><?php echo $date->format('M'); ?></div>
                    </div>
                    
                    <div class="event-type"><?php echo $event['type']; ?></div>
                    <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                    
                    <div class="event-meta">
                        <div class="event-attendees">
                            <i class="fas fa-users"></i>
                            <?php echo $event['attendees']; ?> attendees
                        </div>
                        <span class="event-type status-<?php echo $event['status']; ?>"><?php echo ucfirst($event['status']); ?></span>
                    </div>
                    
                    <div class="event-actions">
                        <a href="edit.php?id=<?php echo $event['id']; ?>" class="btn btn-edit btn-sm"><i class="fas fa-edit"></i> Edit</a>
                        <a href="view.php?id=<?php echo $event['id']; ?>" class="btn btn-view btn-sm"><i class="fas fa-eye"></i> View</a>
                        <button class="btn btn-delete btn-sm" onclick="deleteEvent(<?php echo $event['id']; ?>)"><i class="fas fa-trash"></i> Delete</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <script>
        function deleteEvent(id) {
            if (confirm('Are you sure you want to delete this event?')) {
                alert('Event deleted successfully!');
                location.reload();
            }
        }
        
        window.addEventListener('load', function() {
            document.querySelectorAll('.stat-value').forEach(stat => {
                const finalValue = stat.textContent;
                stat.textContent = '0';
                animateValue(stat, 0, parseFloat(finalValue.replace(/[^0-9.]/g, '')), 2000, finalValue.includes('K') || finalValue.includes('%'));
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
                    if (originalText.includes('K')) {
                        element.textContent = (current / 1000).toFixed(1) + 'K';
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