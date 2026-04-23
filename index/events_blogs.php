<?php
session_start();
include '../config/database.php';

// Fetch events from database
$events = [];
try {
    $database = new Database();
    $db = $database->getConnection();
    $stmt = $db->prepare("SELECT * FROM system_admin_events WHERE status = 'active' AND event_date >= CURDATE() ORDER BY event_date ASC");
    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log('Error fetching events: ' . $e->getMessage());
}

// Fetch content from database
$contents = [];
try {
    $stmt = $db->prepare("SELECT * FROM system_admin_content WHERE status = 'active' ORDER BY created_at DESC");
    $stmt->execute();
    $contents = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log('Error fetching content: ' . $e->getMessage());
}

include 'header.php';
?>

<!-- Main Content Section -->
<main class="main-content">
    <!-- Events & Blogs Section -->
    <section class="our-services-section" style="background-color: #fef2f2;">
        <div class="our-services-container">

            <h1 class="slogan-title">Events & Blogs</h1>
            <p class="who-we-are-description" style="text-align: justify;">Stay informed about upcoming events, workshops, and the latest news in HIV awareness, prevention, and care. Our blog features expert articles, personal stories, and updates on our platform's initiatives. Explore both sections to stay connected and educated.</p>
            <div class="services-divider"></div>

            <!-- Tab Buttons -->
            <div style="display: flex; justify-content: center; margin: 2rem 0;">
                <div class="tab-container" style="display: flex; background: white; border-radius: 50px; padding: 6px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <button id="eventsTab" class="tab-button active" onclick="switchTab('events')" style="padding: 12px 32px; border: none; background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; border-radius: 50px; font-weight: bold; cursor: pointer; transition: all 0.3s ease;">Events</button>
                    <button id="blogsTab" class="tab-button" onclick="switchTab('blogs')" style="padding: 12px 32px; border: none; background: transparent; color: #666; font-weight: bold; cursor: pointer; border-radius: 50px; transition: all 0.3s ease;">Blogs</button>
                </div>
            </div>

            <!-- Events Content -->
            <div id="eventsContent" class="tab-content" style="margin-top: 1rem;">
                <h2 class="slogan-title" style="text-align: center; margin-bottom: 2rem;">Upcoming Events</h2>
                <div class="events-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
                    <?php if (empty($events)): ?>
                    <div class="col-span-full" style="text-align: center; padding: 3rem; color: #666;">
                        <svg style="width: 64px; height: 64px; color: #d1d5db; margin: 0 auto 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p>No upcoming events scheduled. Check back soon!</p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($events as $event): ?>
                    <div class="event-card" style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid #f3f4f6;">
                        <!-- Event Image -->
                        <div style="height: 200px; overflow: hidden; background: linear-gradient(135deg, #fef2f2, #fee2e2); position: relative;">
                            <?php if (!empty($event['event_image'])): ?>
                            <img src="<?php echo htmlspecialchars($event['event_image']); ?>" alt="<?php echo htmlspecialchars($event['event_name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                <svg style="width: 48px; height: 48px; color: #dc2626; opacity: 0.4;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <?php endif; ?>
                            <!-- Event Type Badge -->
                            <div style="position: absolute; top: 12px; right: 12px;">
                                <span style="display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; <?php echo $event['event_type'] === 'Physical' ? 'background: #dbeafe; color: #1e40af;' : 'background: #e9d5ff; color: #6b21a8;'; ?>">
                                    <?php echo htmlspecialchars($event['event_type']); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Event Details -->
                        <div style="padding: 1.5rem;">
                            <!-- Event Name -->
                            <h3 style="font-size: 1.25rem; font-weight: 700; color: #111827; margin: 0 0 0.75rem; line-height: 1.3;">
                                <?php echo htmlspecialchars($event['event_name']); ?>
                            </h3>

                            <!-- Description -->
                            <p style="font-size: 0.875rem; color: #6b7280; margin-bottom: 1rem; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($event['description']); ?>
                            </p>

                            <!-- Event Info Rows -->
                            <div style="display: flex; flex-direction: column; gap: 0.625rem;">
                                <!-- Date -->
                                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: #4b5563;">
                                    <svg style="width: 16px; height: 16px; flex-shrink: 0; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span><?php echo date('F j, Y', strtotime($event['event_date'])); ?></span>
                                </div>

                                <!-- Time -->
                                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: #4b5563;">
                                    <svg style="width: 16px; height: 16px; flex-shrink: 0; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span><?php echo date('g:i A', strtotime($event['event_time'])); ?></span>
                                </div>

                                <!-- Venue -->
                                <div style="display: flex; align-items: flex-start; gap: 0.5rem; font-size: 0.875rem; color: #4b5563;">
                                    <svg style="width: 16px; height: 16px; flex-shrink: 0; color: #9ca3af; margin-top: 2px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span style="line-height: 1.4;"><?php echo htmlspecialchars($event['venue']); ?></span>
                                </div>

                                <!-- Registration Link (if exists) -->
                                <?php if (!empty($event['registration_link'])): ?>
                                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; margin-top: 0.25rem;">
                                    <svg style="width: 16px; height: 16px; flex-shrink: 0; color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    <a href="<?php echo htmlspecialchars($event['registration_link']); ?>" target="_blank" 
                                       style="color: #dc2626; text-decoration: none; font-weight: 500; word-break: break-all;">
                                        Register Here
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Blogs Content (Hidden by Default) -->
            <div id="blogsContent" class="tab-content" style="margin-top: 1rem; display: none;">
                <h2 class="slogan-title" style="text-align: center; margin-bottom: 2rem;">Latest Blog Posts & Articles</h2>
                <div class="blogs-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2rem;">
                    <?php if (empty($contents)): ?>
                    <div class="col-span-full" style="text-align: center; padding: 3rem; color: #666;">
                        <svg style="width: 64px; height: 64px; color: #d1d5db; margin: 0 auto 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p>No articles published yet. Check back soon!</p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($contents as $content): ?>
                    <div class="content-card" onclick="viewContent(<?php echo $content['content_id']; ?>)" style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid #f3f4f6; cursor: pointer;">
                        <!-- Content Image -->
                        <div style="height: 200px; overflow: hidden; background: linear-gradient(135deg, #eff6ff, #dbeafe); position: relative;">
                            <?php if (!empty($content['content_image'])): ?>
                            <img src="<?php echo htmlspecialchars($content['content_image']); ?>" alt="<?php echo htmlspecialchars($content['topic']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                <svg style="width: 48px; height: 48px; color: #3b82f6; opacity: 0.4;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Content Details -->
                        <div style="padding: 1.5rem;">
                            <!-- Topic -->
                            <h3 style="font-size: 1.25rem; font-weight: 700; color: #111827; margin: 0 0 0.75rem; line-height: 1.3;">
                                <?php echo htmlspecialchars($content['topic']); ?>
                            </h3>

                            <!-- Content Preview -->
                            <p style="font-size: 0.875rem; color: #6b7280; margin-bottom: 1rem; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($content['content_text']); ?>
                            </p>

                            <!-- Author -->
                            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: #4b5563; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #f3f4f6;">
                                <svg style="width: 16px; height: 16px; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span style="font-weight: 500;"><?php echo htmlspecialchars($content['author']); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>



<script>
// Tab switching functionality
function switchTab(tab) {
    const eventsTab = document.getElementById('eventsTab');
    const blogsTab = document.getElementById('blogsTab');
    const eventsContent = document.getElementById('eventsContent');
    const blogsContent = document.getElementById('blogsContent');

    if (tab === 'events') {
        eventsTab.classList.add('active');
        blogsTab.classList.remove('active');
        eventsTab.style.background = 'linear-gradient(135deg, #dc2626, #b91c1c)';
        eventsTab.style.color = 'white';
        blogsTab.style.background = 'transparent';
        blogsTab.style.color = '#666';
        eventsContent.style.display = 'block';
        blogsContent.style.display = 'none';
    } else {
        blogsTab.classList.add('active');
        eventsTab.classList.remove('active');
        blogsTab.style.background = 'linear-gradient(135deg, #dc2626, #b91c1c)';
        blogsTab.style.color = 'white';
        eventsTab.style.background = 'transparent';
        eventsTab.style.color = '#666';
        blogsContent.style.display = 'block';
        eventsContent.style.display = 'none';
    }
}

// View content popup
function viewContent(contentId) {
    console.log('Clicked content ID:', contentId);

    fetch('fetch_public_content.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `content_id=${contentId}`
    })
    .then(r => {
        console.log('Response status:', r.status);
        return r.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            const content = data.content;
            console.log('Content loaded:', content);

            // Format date
            const createdDate = new Date(content.created_at).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            // Build image HTML if exists
            const imageHtml = content.content_image
                ? `<div style="margin-bottom: 1.5rem;">
                     <img src="${content.content_image}" alt="${escapeHtml(content.topic)}" style="width: 100%; max-height: 24rem; object-fit: contain; border-radius: 0.5rem;">
                   </div>`
                : '';

            // Build the popup content
            const popupContent = `
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>${escapeHtml(content.topic)}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f9f9f9; }
                        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                        .header { margin-bottom: 20px; }
                        .author-date { display: flex; gap: 20px; font-size: 14px; color: #666; margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
                        .content { line-height: 1.6; color: #333; white-space: pre-wrap; }
                        img { max-width: 100%; height: auto; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>${escapeHtml(content.topic)}</h1>
                        </div>
                        ${imageHtml}
                        <div class="author-date">
                            <span><strong>Author:</strong> ${escapeHtml(content.author)}</span>
                            <span><strong>Date:</strong> ${createdDate}</span>
                        </div>
                        <div class="content">
                            ${escapeHtml(content.content_text)}
                        </div>
                    </div>
                </body>
                </html>
            `;

            // Open a new popup window
            const popup = window.open('', '_blank', 'width=800,height=600,scrollbars=yes,resizable=yes');
            if (popup) {
                popup.document.write(popupContent);
                popup.document.close();
            } else {
                alert('Popup blocked. Please allow popups for this site.');
            }
        } else {
            console.error('Error:', data.message);
            alert('Error loading content: ' + data.message);
        }
    })
    .catch(err => {
        console.error('Fetch error:', err);
        alert('Error loading content');
    });
}

// Helper function to escape HTML special characters
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}


</script>

<?php include 'footer.php'; ?>
