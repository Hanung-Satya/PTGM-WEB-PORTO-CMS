/**
 * Admin Panel JavaScript
 * - Handles active sidebar links
 * - Provides delete confirmation dialogs
 */

document.addEventListener('DOMContentLoaded', function () {
    
    // 1. Active Sidebar Link Highlighter
    const sidebarLinks = document.querySelectorAll('.sidebar nav a');
    const currentUrl = window.location.href;

    sidebarLinks.forEach(link => {
        // Check if the link's href is a substring of the current URL.
        // This handles cases like /admin/projects/ and /admin/projects/edit.php?id=1
        if (currentUrl.includes(link.getAttribute('href'))) {
            // Be a bit more specific to avoid highlighting multiple links, e.g. /admin/ and /admin/projects/
            let isActive = true;
            if (link.getAttribute('href').endsWith('index.php') || link.getAttribute('href').endsWith('/')) {
                 // if it is a root link, it should match exactly
                 if(window.location.pathname + '/' !== link.pathname && window.location.pathname !== link.pathname){
                    isActive = false;
                 }
            }

            if(isActive){
                // remove active from all other links
                 sidebarLinks.forEach(l => l.classList.remove('active'));
                 link.classList.add('active');
            }
        }
    });

     // Make sure at least one link is active, if not, activate the dashboard
    const activeLink = document.querySelector('.sidebar nav a.active');
    if (!activeLink) {
        const dashboardLink = document.querySelector('.sidebar nav a[href$="admin/index.php"]');
        if (dashboardLink) {
            dashboardLink.classList.add('active');
        }
    }


    // 2. Delete Confirmation Dialog
    const deleteButtons = document.querySelectorAll('.btn-delete, a[onclick*="confirm"]');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            // For links with existing onclick, let them proceed. This is a fallback.
            if (this.getAttribute('onclick')) {
                return;
            }
            
            const confirmation = confirm('Are you sure you want to delete this item? This action cannot be undone.');
            
            if (!confirmation) {
                event.preventDefault();
            }
        });
    });

});

// 3. Fade-in Page Sections (from v1 CSS)
const pageSections = document.querySelectorAll('.page-section');

if (pageSections.length > 0) {
    const sectionObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.1
        }
    );

    pageSections.forEach(section => {
        sectionObserver.observe(section);
    });
}
