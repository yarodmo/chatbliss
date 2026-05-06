<?php
/**
 * ChatBliss Chat Transcripts Page - Redesigned with Sidebar Navigation
 *
 * @package ChatBliss
 * @since 2.7.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render the new sidebar-based Transcripts page
 */
function chatbliss_render_transcripts_page($admin_instance, $page_data) {
    $is_activated = $admin_instance->is_activated();
    $plugin_url = plugin_dir_url(dirname(__FILE__));

    // Extract page data
    extract($page_data);
    ?>
    <div class="chatbliss-admin-wrapper">
        <!-- Mobile Header -->
        <header class="chatbliss-mobile-header">
            <a href="#" class="chatbliss-mobile-logo">
                <div class="chatbliss-mobile-logo-icon">
                    <img src="<?php echo esc_url($plugin_url . 'logochat.png'); ?>" alt="ChatBliss">
                </div>
                <span class="chatbliss-mobile-logo-text">ChatBliss</span>
            </a>
            <button type="button" class="chatbliss-mobile-menu-btn" aria-label="<?php esc_attr_e('Open menu', 'chatbliss'); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
            </button>
        </header>

        <!-- Mobile Menu Overlay -->
        <div class="chatbliss-mobile-overlay"></div>

        <!-- Mobile Menu Modal -->
        <div class="chatbliss-mobile-menu">
            <div class="chatbliss-mobile-menu-header">
                <span class="chatbliss-mobile-menu-title"><?php esc_html_e('Transcripts', 'chatbliss'); ?></span>
                <button type="button" class="chatbliss-mobile-menu-close" aria-label="<?php esc_attr_e('Close menu', 'chatbliss'); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <nav class="chatbliss-mobile-menu-nav">
                <!-- Overview Section -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('Overview', 'chatbliss'); ?></div>
                    <button class="chatbliss-mobile-nav-link active" data-target="dashboard">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                        <span><?php esc_html_e('Dashboard', 'chatbliss'); ?></span>
                    </button>
                </div>
                <!-- Conversations Section -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('Conversations', 'chatbliss'); ?></div>
                    <button class="chatbliss-mobile-nav-link" data-target="all-chats">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        <span><?php esc_html_e('All Chats', 'chatbliss'); ?></span>
                    </button>
                    <button class="chatbliss-mobile-nav-link" data-target="leads">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>
                        <span><?php esc_html_e('Leads', 'chatbliss'); ?></span>
                    </button>
                </div>
                <!-- Settings Section -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('Settings', 'chatbliss'); ?></div>
                    <button class="chatbliss-mobile-nav-link" data-target="notifications">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        <span><?php esc_html_e('Notifications', 'chatbliss'); ?></span>
                    </button>
                </div>
                <?php if (!$is_activated): ?>
                <div class="chatbliss-mobile-menu-footer">
                    <a href="https://chatbliss.ai/" target="_blank" class="chatbliss-mobile-upgrade-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                        <?php esc_html_e('Upgrade to Pro', 'chatbliss'); ?>
                    </a>
                </div>
                <?php endif; ?>
            </nav>
        </div>

        <!-- Sidebar Navigation -->
        <aside class="chatbliss-sidebar">
            <div class="chatbliss-sidebar-header">
                <a href="#" class="chatbliss-sidebar-logo">
                    <div class="chatbliss-sidebar-logo-icon">
                        <img src="<?php echo esc_url($plugin_url . 'logochat.png'); ?>" alt="ChatBliss">
                    </div>
                    <span class="chatbliss-sidebar-logo-text">ChatBliss</span>
                    <span class="chatbliss-sidebar-version">v<?php echo esc_html(CHATBLISS_VERSION ?? '2.7.0'); ?></span>
                </a>
            </div>

            <nav class="chatbliss-sidebar-nav">
                <!-- Overview Section -->
                <div class="chatbliss-nav-section">
                    <div class="chatbliss-nav-section-title"><?php esc_html_e('Overview', 'chatbliss'); ?></div>

                    <div class="chatbliss-nav-item" data-section="dashboard">
                        <button class="chatbliss-nav-link active" data-target="dashboard">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Dashboard', 'chatbliss'); ?></span>
                        </button>
                    </div>
                </div>

                <!-- Conversations Section -->
                <div class="chatbliss-nav-section">
                    <div class="chatbliss-nav-section-title"><?php esc_html_e('Conversations', 'chatbliss'); ?></div>

                    <div class="chatbliss-nav-item" data-section="all-chats">
                        <button class="chatbliss-nav-link" data-target="all-chats">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('All Chats', 'chatbliss'); ?></span>
                            <span class="chatbliss-nav-link-badge"><?php echo esc_html($total_chats); ?></span>
                        </button>
                    </div>

                    <div class="chatbliss-nav-item" data-section="leads">
                        <button class="chatbliss-nav-link" data-target="leads">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Leads', 'chatbliss'); ?></span>
                            <span class="chatbliss-nav-link-badge" id="chatbliss-leads-nav-badge" style="display:none;">0</span>
                        </button>
                    </div>
                </div>

                <!-- Settings Section -->
                <div class="chatbliss-nav-section">
                    <div class="chatbliss-nav-section-title"><?php esc_html_e('Settings', 'chatbliss'); ?></div>

                    <div class="chatbliss-nav-item" data-section="notifications">
                        <button class="chatbliss-nav-link" data-target="notifications">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Notifications', 'chatbliss'); ?></span>
                        </button>
                    </div>
                </div>
            </nav>

            <?php if (!$is_activated): ?>
            <div class="chatbliss-sidebar-footer">
                <a href="https://chatbliss.ai/" target="_blank" class="chatbliss-sidebar-upgrade-v2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <?php esc_html_e('Pro Upgrade', 'chatbliss'); ?>
                </a>
            </div>
            <?php endif; ?>
        </aside>

        <!-- Main Content Area -->
        <main class="chatbliss-content">
            <!-- Dashboard Section -->
            <div id="dashboard" class="chatbliss-section active">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Transcripts Dashboard', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Overview of your chatbot conversations and engagement metrics.', 'chatbliss'); ?></p>
                </div>

                <!-- Stats Grid -->
                <div class="chatbliss-stats-grid">
                    <div class="chatbliss-stat-card">
                        <div class="chatbliss-stat-icon chatbliss-stat-icon-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        </div>
                        <div class="chatbliss-stat-content">
                            <span class="chatbliss-stat-value"><?php echo esc_html($total_chats); ?></span>
                            <span class="chatbliss-stat-label"><?php esc_html_e('Total Chats', 'chatbliss'); ?></span>
                        </div>
                    </div>

                    <div class="chatbliss-stat-card">
                        <div class="chatbliss-stat-icon chatbliss-stat-icon-success">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg>
                        </div>
                        <div class="chatbliss-stat-content">
                            <span class="chatbliss-stat-value"><?php echo esc_html($total_messages); ?></span>
                            <span class="chatbliss-stat-label"><?php esc_html_e('Total Messages', 'chatbliss'); ?></span>
                        </div>
                    </div>

                    <div class="chatbliss-stat-card">
                        <div class="chatbliss-stat-icon chatbliss-stat-icon-info">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <div class="chatbliss-stat-content">
                            <span class="chatbliss-stat-value"><?php echo esc_html($total_users); ?></span>
                            <span class="chatbliss-stat-label"><?php esc_html_e('Unique Users', 'chatbliss'); ?></span>
                            <span class="chatbliss-stat-sublabel">
                                <?php
                                echo sprintf(
                                    esc_html__('%d registered, %d guests', 'chatbliss'),
                                    $registered_users,
                                    $guest_users
                                );
                                ?>
                            </span>
                        </div>
                    </div>

                    <div class="chatbliss-stat-card">
                        <div class="chatbliss-stat-icon chatbliss-stat-icon-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div class="chatbliss-stat-content">
                            <span class="chatbliss-stat-value"><?php echo esc_html($avg_messages); ?></span>
                            <span class="chatbliss-stat-label"><?php esc_html_e('Avg Messages/Chat', 'chatbliss'); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Activity Cards Row -->
                <div class="chatbliss-cards-row">
                    <!-- Activity Timeline Card -->
                    <div class="chatbliss-card chatbliss-card-flex">
                        <div class="chatbliss-card-header">
                            <h3 class="chatbliss-card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                <?php esc_html_e('Recent Activity', 'chatbliss'); ?>
                            </h3>
                        </div>
                        <div class="chatbliss-card-body">
                            <div class="chatbliss-activity-stats">
                                <div class="chatbliss-activity-item">
                                    <div class="chatbliss-activity-icon chatbliss-activity-today">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    </div>
                                    <div class="chatbliss-activity-content">
                                        <span class="chatbliss-activity-value"><?php echo esc_html($today_chats); ?></span>
                                        <span class="chatbliss-activity-label"><?php esc_html_e('Today', 'chatbliss'); ?></span>
                                    </div>
                                </div>
                                <div class="chatbliss-activity-item">
                                    <div class="chatbliss-activity-icon chatbliss-activity-week">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    </div>
                                    <div class="chatbliss-activity-content">
                                        <span class="chatbliss-activity-value"><?php echo esc_html($week_chats); ?></span>
                                        <span class="chatbliss-activity-label"><?php esc_html_e('Last 7 Days', 'chatbliss'); ?></span>
                                    </div>
                                </div>
                                <div class="chatbliss-activity-item">
                                    <div class="chatbliss-activity-icon chatbliss-activity-month">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    </div>
                                    <div class="chatbliss-activity-content">
                                        <span class="chatbliss-activity-value"><?php echo esc_html($month_chats); ?></span>
                                        <span class="chatbliss-activity-label"><?php esc_html_e('Last 30 Days', 'chatbliss'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Insights Card -->
                    <div class="chatbliss-card chatbliss-card-flex">
                        <div class="chatbliss-card-header">
                            <h3 class="chatbliss-card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                                <?php esc_html_e('Insights', 'chatbliss'); ?>
                            </h3>
                        </div>
                        <div class="chatbliss-card-body">
                            <div class="chatbliss-insights-list">
                                <div class="chatbliss-insight-item">
                                    <span class="chatbliss-insight-label"><?php esc_html_e('Peak Activity', 'chatbliss'); ?></span>
                                    <span class="chatbliss-insight-value">
                                        <?php
                                        if ($busiest_hour) {
                                            $hour = $busiest_hour->hour;
                                            $formatted_hour = date('g A', strtotime("$hour:00"));
                                            echo esc_html($formatted_hour);
                                        } else {
                                            echo esc_html__('N/A', 'chatbliss');
                                        }
                                        ?>
                                    </span>
                                </div>
                                <div class="chatbliss-insight-item">
                                    <span class="chatbliss-insight-label"><?php esc_html_e('Engagement Rate', 'chatbliss'); ?></span>
                                    <span class="chatbliss-insight-value">
                                        <?php
                                        $engagement_rate = $total_chats > 0 ? round(($total_messages / $total_chats), 1) : 0;
                                        echo esc_html($engagement_rate . ' msg/chat');
                                        ?>
                                    </span>
                                </div>
                                <div class="chatbliss-insight-item">
                                    <span class="chatbliss-insight-label"><?php esc_html_e('Status', 'chatbliss'); ?></span>
                                    <span class="chatbliss-insight-value">
                                        <?php
                                        if ($today_chats > 0) {
                                            echo '<span class="chatbliss-status-badge chatbliss-status-active">' . esc_html__('Active', 'chatbliss') . '</span>';
                                        } else if ($week_chats > 0) {
                                            echo '<span class="chatbliss-status-badge chatbliss-status-moderate">' . esc_html__('Moderate', 'chatbliss') . '</span>';
                                        } else {
                                            echo '<span class="chatbliss-status-badge chatbliss-status-quiet">' . esc_html__('Quiet', 'chatbliss') . '</span>';
                                        }
                                        ?>
                                    </span>
                                </div>
                                <div class="chatbliss-insight-item">
                                    <span class="chatbliss-insight-label"><?php esc_html_e('Agent Tests', 'chatbliss'); ?></span>
                                    <span class="chatbliss-insight-value"><?php echo esc_html($agent_tests); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity Chart -->
                <div class="chatbliss-card chatbliss-activity-chart-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                            <?php esc_html_e('7-Day Activity', 'chatbliss'); ?>
                        </h3>
                        <div class="chatbliss-chart-legend">
                            <span class="chatbliss-legend-item chatbliss-legend-chats">
                                <span class="chatbliss-legend-dot"></span>
                                <?php esc_html_e('Chats', 'chatbliss'); ?>
                            </span>
                            <span class="chatbliss-legend-item chatbliss-legend-messages">
                                <span class="chatbliss-legend-dot"></span>
                                <?php esc_html_e('Messages', 'chatbliss'); ?>
                            </span>
                        </div>
                    </div>
                    <div class="chatbliss-card-body">
                        <div class="chatbliss-chart-container">
                            <canvas id="chatbliss-activity-chart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                            <?php esc_html_e('Quick Actions', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body">
                        <div class="chatbliss-quick-actions">
                            <button type="button" class="chatbliss-quick-action-btn" data-action="view-chats">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                <span><?php esc_html_e('View All Chats', 'chatbliss'); ?></span>
                            </button>
                            <button type="button" id="chatbliss-export-btn" class="chatbliss-quick-action-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                <span><?php esc_html_e('Export All Chats', 'chatbliss'); ?></span>
                            </button>
                            <button type="button" class="chatbliss-quick-action-btn" data-action="settings">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                <span><?php esc_html_e('Notification Settings', 'chatbliss'); ?></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- All Chats Section - Split Panel Layout -->
            <div id="all-chats" class="chatbliss-section">
                <div class="chatbliss-split-panel">
                    <!-- Left Panel - Chat List -->
                    <div class="chatbliss-chat-list-panel">
                        <!-- Bulk Actions Toolbar -->
                        <div class="chatbliss-bulk-toolbar">
                            <label class="chatbliss-bulk-select-all">
                                <input type="checkbox" id="chatbliss-select-all">
                                <span><?php esc_html_e('All', 'chatbliss'); ?></span>
                            </label>
                            <span class="chatbliss-selected-count" id="chatbliss-selected-count">0</span>
                            <div class="chatbliss-bulk-actions">
                                <button type="button" class="chatbliss-bulk-btn" id="chatbliss-sort-btn" title="<?php esc_attr_e('Sort', 'chatbliss'); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="6" x2="16" y2="6"/><line x1="4" y1="12" x2="12" y2="12"/><line x1="4" y1="18" x2="8" y2="18"/><polyline points="15 15 18 18 21 15"/></svg>
                                    <span><?php esc_html_e('Sort', 'chatbliss'); ?></span>
                                </button>
                                <button type="button" class="chatbliss-bulk-btn chatbliss-bulk-delete" id="chatbliss-delete-selected" disabled title="<?php esc_attr_e('Delete Selected', 'chatbliss'); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </div>
                        </div>
                        <div class="chatbliss-panel-header">
                            <div class="chatbliss-search-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                <input type="text" id="chatbliss-search-transcripts" class="chatbliss-search-input" placeholder="<?php esc_attr_e('Search chats...', 'chatbliss'); ?>">
                            </div>
                            <div class="chatbliss-panel-title-row">
                                <span class="chatbliss-panel-count" id="chatbliss-chat-count">0 / 0 chats</span>
                                <div class="chatbliss-panel-actions">
                                    <button type="button" id="chatbliss-refresh-list" class="chatbliss-icon-btn" title="<?php esc_attr_e('Refresh', 'chatbliss'); ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="chatbliss-chat-list" id="chatbliss-chat-list">
                            <!-- Chat list items loaded via AJAX -->
                        </div>
                        <div class="chatbliss-panel-footer">
                            <div class="chatbliss-pagination-simple" id="chatbliss-pagination">
                                <!-- Pagination controls -->
                            </div>
                        </div>
                    </div>

                    <!-- Right Panel - Conversation View -->
                    <div class="chatbliss-conversation-panel" id="chatbliss-conversation-panel">
                        <!-- Empty State -->
                        <div class="chatbliss-conversation-empty" id="chatbliss-conversation-empty">
                            <div class="chatbliss-empty-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            </div>
                            <h3><?php esc_html_e('Select a conversation', 'chatbliss'); ?></h3>
                            <p><?php esc_html_e('Choose a chat from the list to view the full conversation.', 'chatbliss'); ?></p>
                        </div>

                        <!-- Conversation Content (hidden initially) -->
                        <div class="chatbliss-conversation-content" id="chatbliss-conversation-content" style="display: none;">
                            <!-- Header -->
                            <div class="chatbliss-conversation-header">
                                <button type="button" class="chatbliss-mobile-back-btn" id="chatbliss-transcript-back-btn" style="display: none;" title="<?php esc_attr_e('Back to list', 'chatbliss'); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                                </button>
                                <div class="chatbliss-user-avatar" id="chatbliss-user-avatar">
                                    <span>MX</span>
                                </div>
                                <div class="chatbliss-user-info">
                                    <div class="chatbliss-user-name" id="chatbliss-user-name">User Name</div>
                                    <div class="chatbliss-user-meta" id="chatbliss-user-meta">User ID: 123</div>
                                </div>
                                <button type="button" class="chatbliss-details-toggle" id="chatbliss-toggle-details" title="<?php esc_attr_e('Show details', 'chatbliss'); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                                </button>
                            </div>

                            <!-- Details Drawer (collapsible) -->
                            <div class="chatbliss-details-drawer" id="chatbliss-details-drawer" style="display: none;">
                                <div class="chatbliss-details-section">
                                    <h4><?php esc_html_e('Chat Details', 'chatbliss'); ?></h4>
                                    <div class="chatbliss-detail-row">
                                        <span class="chatbliss-detail-label"><?php esc_html_e('Total Messages', 'chatbliss'); ?></span>
                                        <span class="chatbliss-detail-value" id="chatbliss-detail-messages">0</span>
                                    </div>
                                    <div class="chatbliss-detail-row">
                                        <span class="chatbliss-detail-label"><?php esc_html_e('Started', 'chatbliss'); ?></span>
                                        <span class="chatbliss-detail-value" id="chatbliss-detail-started">-</span>
                                    </div>
                                    <div class="chatbliss-detail-row">
                                        <span class="chatbliss-detail-label"><?php esc_html_e('Page', 'chatbliss'); ?></span>
                                        <span class="chatbliss-detail-value" id="chatbliss-detail-page">-</span>
                                    </div>
                                    <div class="chatbliss-detail-row" id="chatbliss-detail-ip-row" style="display: none;">
                                        <span class="chatbliss-detail-label"><?php esc_html_e('IP Address', 'chatbliss'); ?></span>
                                        <span class="chatbliss-detail-value" id="chatbliss-detail-ip">-</span>
                                    </div>
                                    <div class="chatbliss-detail-row" id="chatbliss-detail-email-row" style="display: none;">
                                        <span class="chatbliss-detail-label"><?php esc_html_e('Email', 'chatbliss'); ?></span>
                                        <span class="chatbliss-detail-value" id="chatbliss-detail-email">-</span>
                                    </div>
                                </div>
                                <div class="chatbliss-details-section" id="chatbliss-clicked-section" style="display: none;">
                                    <h4><?php esc_html_e('Clicked Links', 'chatbliss'); ?></h4>
                                    <div class="chatbliss-clicked-links" id="chatbliss-clicked-links">
                                        <!-- Links populated via JS -->
                                    </div>
                                </div>
                                <div class="chatbliss-details-actions">
                                    <button type="button" id="chatbliss-delete-current" class="chatbliss-btn chatbliss-btn-danger chatbliss-btn-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        <?php esc_html_e('Delete Chat', 'chatbliss'); ?>
                                    </button>
                                    <button type="button" id="chatbliss-export-current" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                        <?php esc_html_e('Export', 'chatbliss'); ?>
                                    </button>
                                </div>
                                <div class="chatbliss-translate-section">
                                    <div class="chatbliss-translate-controls">
                                        <select id="chatbliss-translate-lang" class="chatbliss-translate-select" title="<?php esc_attr_e('Target language', 'chatbliss'); ?>">
                                            <option value="en">English</option>
                                            <option value="es">Español</option>
                                            <option value="fr">Français</option>
                                            <option value="de">Deutsch</option>
                                            <option value="it">Italiano</option>
                                            <option value="pt">Português</option>
                                            <option value="nl">Nederlands</option>
                                            <option value="ru">Русский</option>
                                            <option value="zh">中文</option>
                                            <option value="ja">日本語</option>
                                            <option value="ko">한국어</option>
                                            <option value="ar">العربية</option>
                                            <option value="hi">हिन्दी</option>
                                            <option value="tr">Türkçe</option>
                                            <option value="pl">Polski</option>
                                            <option value="vi">Tiếng Việt</option>
                                            <option value="th">ไทย</option>
                                            <option value="id">Bahasa Indonesia</option>
                                            <option value="sv">Svenska</option>
                                            <option value="da">Dansk</option>
                                        </select>
                                        <button type="button" id="chatbliss-translate-btn" class="chatbliss-btn chatbliss-btn-primary chatbliss-btn-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/></svg>
                                            <span class="chatbliss-translate-text"><?php esc_html_e('Translate', 'chatbliss'); ?></span>
                                        </button>
                                        <button type="button" id="chatbliss-show-original-btn" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm" style="display: none;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                                            <?php esc_html_e('Original', 'chatbliss'); ?>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Messages Area -->
                            <div class="chatbliss-messages-area" id="chatbliss-messages-area">
                                <!-- Messages loaded via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>

                <?php wp_nonce_field('chatbliss_delete_chat_history', 'chatbliss_delete_chat_nonce'); ?>

                <!-- Transcript delete confirm modal (shared by bulk + individual delete) -->
                <div id="chatbliss-transcript-confirm" class="chatbliss-modal-overlay" style="display:none;">
                    <div class="chatbliss-modal-content chatbliss-leads-confirm-box">
                        <div class="chatbliss-modal-header">
                            <h2 id="chatbliss-transcript-confirm-title"><?php esc_html_e('Delete conversation?', 'chatbliss'); ?></h2>
                            <button type="button" class="chatbliss-modal-close" data-chatbliss-transcript-close>&times;</button>
                        </div>
                        <div class="chatbliss-modal-body">
                            <p id="chatbliss-transcript-confirm-body"></p>
                            <label class="chatbliss-transcript-confirm-check">
                                <input type="checkbox" id="chatbliss-transcript-also-delete-lead">
                                <span>
                                    <strong><?php esc_html_e('Also remove the lead from the Leads tab', 'chatbliss'); ?></strong>
                                    <em class="chatbliss-transcript-confirm-sublabel"><?php esc_html_e('By default, leads are kept and marked "Chat deleted" so your contact list is preserved.', 'chatbliss'); ?></em>
                                </span>
                            </label>
                            <p class="chatbliss-leads-confirm-warning"><?php esc_html_e('This cannot be undone.', 'chatbliss'); ?></p>
                        </div>
                        <div class="chatbliss-leads-confirm-actions">
                            <button type="button" class="chatbliss-btn chatbliss-btn-secondary" data-chatbliss-transcript-close><?php esc_html_e('Cancel', 'chatbliss'); ?></button>
                            <button type="button" class="chatbliss-btn chatbliss-btn-danger" id="chatbliss-transcript-confirm-go"><?php esc_html_e('Delete', 'chatbliss'); ?></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leads Section -->
            <div id="leads" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Leads', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Captured visitor emails and names from the lead-capture form, grouped by unique lead.', 'chatbliss'); ?></p>
                </div>

                <!-- Stats strip -->
                <div class="chatbliss-leads-stats">
                    <div class="chatbliss-stat-card">
                        <div class="chatbliss-stat-icon chatbliss-stat-icon-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <div class="chatbliss-stat-content">
                            <span class="chatbliss-stat-value" id="chatbliss-leads-stat-total">0</span>
                            <span class="chatbliss-stat-label"><?php esc_html_e('Total Leads', 'chatbliss'); ?></span>
                        </div>
                    </div>
                    <div class="chatbliss-stat-card">
                        <div class="chatbliss-stat-icon chatbliss-stat-icon-success">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                        </div>
                        <div class="chatbliss-stat-content">
                            <span class="chatbliss-stat-value" id="chatbliss-leads-stat-new">0</span>
                            <span class="chatbliss-stat-label"><?php esc_html_e('New This Week', 'chatbliss'); ?></span>
                        </div>
                    </div>
                    <div class="chatbliss-stat-card">
                        <div class="chatbliss-stat-icon chatbliss-stat-icon-info">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        </div>
                        <div class="chatbliss-stat-content">
                            <span class="chatbliss-stat-value" id="chatbliss-leads-stat-avg">0</span>
                            <span class="chatbliss-stat-label"><?php esc_html_e('Avg Convos / Lead', 'chatbliss'); ?></span>
                        </div>
                    </div>
                    <div class="chatbliss-stat-card">
                        <div class="chatbliss-stat-icon chatbliss-stat-icon-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        </div>
                        <div class="chatbliss-stat-content">
                            <span class="chatbliss-stat-value" id="chatbliss-leads-stat-orphan">0%</span>
                            <span class="chatbliss-stat-label"><?php esc_html_e('Orphan Leads', 'chatbliss'); ?></span>
                            <span class="chatbliss-stat-sublabel" id="chatbliss-leads-stat-orphan-sub"><?php esc_html_e('Captured but never chatted', 'chatbliss'); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Top pages card -->
                <div class="chatbliss-card chatbliss-leads-toppages">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h18v18H3z"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                            <?php esc_html_e('Top Pages Capturing Leads', 'chatbliss'); ?>
                        </h3>
                        <span class="chatbliss-leads-toppages-hint"><?php esc_html_e('Click a page to filter the list below', 'chatbliss'); ?></span>
                    </div>
                    <div class="chatbliss-card-body">
                        <div class="chatbliss-leads-toppages-list" id="chatbliss-leads-toppages-list">
                            <div class="chatbliss-leads-empty-mini"><?php esc_html_e('No page data yet.', 'chatbliss'); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Leads toolbar + table -->
                <div class="chatbliss-card chatbliss-leads-card">
                    <div class="chatbliss-leads-toolbar">
                        <div class="chatbliss-leads-toolbar-left">
                            <label class="chatbliss-bulk-select-all">
                                <input type="checkbox" id="chatbliss-leads-select-all">
                                <span><?php esc_html_e('All', 'chatbliss'); ?></span>
                            </label>
                            <span class="chatbliss-selected-count" id="chatbliss-leads-selected-count">0</span>
                            <button type="button" class="chatbliss-bulk-btn chatbliss-bulk-delete" id="chatbliss-leads-delete-selected" disabled title="<?php esc_attr_e('Delete Selected', 'chatbliss'); ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                <span><?php esc_html_e('Delete', 'chatbliss'); ?></span>
                            </button>
                        </div>
                        <div class="chatbliss-leads-toolbar-right">
                            <div class="chatbliss-leads-export" id="chatbliss-leads-export-wrap">
                                <button type="button" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm" id="chatbliss-leads-export-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    <?php esc_html_e('Export', 'chatbliss'); ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                </button>
                                <div class="chatbliss-leads-export-menu" id="chatbliss-leads-export-menu">
                                    <button type="button" data-fields="email_and_name" data-scope="all"><?php esc_html_e('All leads — email + name', 'chatbliss'); ?></button>
                                    <button type="button" data-fields="email_only" data-scope="all"><?php esc_html_e('All leads — email only', 'chatbliss'); ?></button>
                                    <button type="button" data-fields="email_and_name" data-scope="selected" disabled><?php esc_html_e('Selected — email + name', 'chatbliss'); ?></button>
                                    <button type="button" data-fields="email_only" data-scope="selected" disabled><?php esc_html_e('Selected — email only', 'chatbliss'); ?></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="chatbliss-leads-filters">
                        <div class="chatbliss-search-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="text" id="chatbliss-leads-search" class="chatbliss-search-input" placeholder="<?php esc_attr_e('Search by email or name...', 'chatbliss'); ?>">
                        </div>
                        <select id="chatbliss-leads-date-range" class="chatbliss-select">
                            <option value="all"><?php esc_html_e('All time', 'chatbliss'); ?></option>
                            <option value="today"><?php esc_html_e('Last 24 hours', 'chatbliss'); ?></option>
                            <option value="7d"><?php esc_html_e('Last 7 days', 'chatbliss'); ?></option>
                            <option value="30d"><?php esc_html_e('Last 30 days', 'chatbliss'); ?></option>
                            <option value="90d"><?php esc_html_e('Last 90 days', 'chatbliss'); ?></option>
                        </select>
                        <select id="chatbliss-leads-status" class="chatbliss-select">
                            <option value="all"><?php esc_html_e('All leads', 'chatbliss'); ?></option>
                            <option value="with"><?php esc_html_e('With conversation', 'chatbliss'); ?></option>
                            <option value="chat_deleted"><?php esc_html_e('Chat deleted', 'chatbliss'); ?></option>
                            <option value="orphan"><?php esc_html_e('Orphan (no chat)', 'chatbliss'); ?></option>
                        </select>
                        <button type="button" class="chatbliss-btn chatbliss-btn-ghost chatbliss-btn-sm" id="chatbliss-leads-clear-filters" style="display:none;">
                            <?php esc_html_e('Clear filters', 'chatbliss'); ?>
                        </button>
                        <span class="chatbliss-leads-active-page-filter" id="chatbliss-leads-active-page-filter" style="display:none;">
                            <span class="chatbliss-leads-page-chip-label"></span>
                            <button type="button" class="chatbliss-leads-page-chip-remove" aria-label="<?php esc_attr_e('Remove page filter', 'chatbliss'); ?>">&times;</button>
                        </span>
                    </div>

                    <div class="chatbliss-leads-table-wrap">
                        <table class="chatbliss-leads-table" id="chatbliss-leads-table">
                            <thead>
                                <tr>
                                    <th class="chatbliss-leads-col-check"></th>
                                    <th class="chatbliss-leads-col-lead"><?php esc_html_e('Lead', 'chatbliss'); ?></th>
                                    <th class="chatbliss-leads-col-count"><?php esc_html_e('Conversations', 'chatbliss'); ?></th>
                                    <th class="chatbliss-leads-col-last"><?php esc_html_e('Last seen', 'chatbliss'); ?></th>
                                    <th class="chatbliss-leads-col-page"><?php esc_html_e('Top page', 'chatbliss'); ?></th>
                                    <th class="chatbliss-leads-col-actions"></th>
                                </tr>
                            </thead>
                            <tbody id="chatbliss-leads-tbody">
                                <tr><td colspan="6" class="chatbliss-leads-loading"><span class="spinner is-active"></span></td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="chatbliss-panel-footer">
                        <span class="chatbliss-leads-count" id="chatbliss-leads-count">0 leads</span>
                        <div class="chatbliss-pagination-simple" id="chatbliss-leads-pagination"></div>
                    </div>
                </div>

                <!-- Delete confirm modal -->
                <div id="chatbliss-leads-confirm" class="chatbliss-modal-overlay" style="display:none;">
                    <div class="chatbliss-modal-content chatbliss-leads-confirm-box">
                        <div class="chatbliss-modal-header">
                            <h2><?php esc_html_e('Delete leads', 'chatbliss'); ?></h2>
                            <button type="button" class="chatbliss-modal-close" data-chatbliss-leads-close>&times;</button>
                        </div>
                        <div class="chatbliss-modal-body">
                            <p id="chatbliss-leads-confirm-body"></p>
                            <p class="chatbliss-leads-confirm-warning"><?php esc_html_e('This cannot be undone.', 'chatbliss'); ?></p>
                        </div>
                        <div class="chatbliss-leads-confirm-actions">
                            <button type="button" class="chatbliss-btn chatbliss-btn-secondary" data-chatbliss-leads-close><?php esc_html_e('Cancel', 'chatbliss'); ?></button>
                            <button type="button" class="chatbliss-btn chatbliss-btn-danger" id="chatbliss-leads-confirm-go"><?php esc_html_e('Delete permanently', 'chatbliss'); ?></button>
                        </div>
                    </div>
                </div>

                <?php wp_nonce_field('chatbliss_delete_leads', 'chatbliss_leads_delete_nonce'); ?>
                <?php wp_nonce_field('chatbliss_export_leads', 'chatbliss_leads_export_nonce'); ?>
            </div>

            <!-- Notifications Section -->
            <div id="notifications" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Notification Settings', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Configure email notifications and transcript management options.', 'chatbliss'); ?></p>
                </div>

                <div id="chatbliss-notifications-form" class="chatbliss-autosave-section">

                    <!-- Email Notifications Card -->
                    <div class="chatbliss-card">
                        <div class="chatbliss-card-header">
                            <h3 class="chatbliss-card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                <?php esc_html_e('Email Notifications', 'chatbliss'); ?>
                            </h3>
                        </div>
                        <div class="chatbliss-card-body">
                            <?php
                            $options = get_option('chatbliss_transcripts_options', array());
                            $enabled = isset($options['chatbliss_enable_notifications']) ? $options['chatbliss_enable_notifications'] : 0;
                            $email = isset($options['chatbliss_notification_email']) ? $options['chatbliss_notification_email'] : get_option('admin_email');
                            ?>
                            <div class="chatbliss-field">
                                <div class="chatbliss-toggle-row">
                                    <label class="chatbliss-toggle-switch">
                                        <input type="checkbox"
                                               name="chatbliss_transcripts_options[chatbliss_enable_notifications]"
                                               class="chatbliss-autosave-field"
                                               value="1"
                                               data-nonce="<?php echo wp_create_nonce('chatbliss_autosave_nonce'); ?>"
                                               <?php checked(1, $enabled); ?>>
                                        <span class="chatbliss-toggle-slider"></span>
                                    </label>
                                    <span class="chatbliss-toggle-label"><?php esc_html_e('Enable Chat Notifications', 'chatbliss'); ?></span>
                                </div>
                                <p class="chatbliss-field-description"><?php esc_html_e('Send email notification when a new chat session starts.', 'chatbliss'); ?></p>
                            </div>

                            <div class="chatbliss-field">
                                <label class="chatbliss-field-label"><?php esc_html_e('Notification Email', 'chatbliss'); ?></label>
                                <input type="email"
                                       name="chatbliss_transcripts_options[chatbliss_notification_email]"
                                       class="chatbliss-input chatbliss-autosave-field"
                                       value="<?php echo esc_attr($email); ?>"
                                       data-nonce="<?php echo wp_create_nonce('chatbliss_autosave_nonce'); ?>">
                                <p class="chatbliss-field-description"><?php esc_html_e('Email address where notifications will be sent.', 'chatbliss'); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Auto-Email Transcript Card -->
                    <div class="chatbliss-card">
                        <div class="chatbliss-card-header">
                            <h3 class="chatbliss-card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                                <?php esc_html_e('Auto-Email Transcript', 'chatbliss'); ?>
                            </h3>
                        </div>
                        <div class="chatbliss-card-body">
                            <?php
                            $auto_email_enabled = isset($options['chatbliss_auto_email_transcript_enabled']) ? $options['chatbliss_auto_email_transcript_enabled'] : 0;
                            $delay = isset($options['chatbliss_auto_email_transcript_delay']) ? $options['chatbliss_auto_email_transcript_delay'] : '30';
                            $require_contact = isset($options['chatbliss_auto_email_transcript_require_contact']) ? $options['chatbliss_auto_email_transcript_require_contact'] : 0;
                            ?>
                            <div class="chatbliss-field">
                                <div class="chatbliss-toggle-row">
                                    <label class="chatbliss-toggle-switch">
                                        <input type="checkbox"
                                               name="chatbliss_transcripts_options[chatbliss_auto_email_transcript_enabled]"
                                               class="chatbliss-autosave-field"
                                               value="1"
                                               data-nonce="<?php echo wp_create_nonce('chatbliss_autosave_nonce'); ?>"
                                               <?php checked(1, $auto_email_enabled); ?>>
                                        <span class="chatbliss-toggle-slider"></span>
                                    </label>
                                    <span class="chatbliss-toggle-label"><?php esc_html_e('Auto-Email Full Transcript', 'chatbliss'); ?></span>
                                </div>
                                <p class="chatbliss-field-description"><?php esc_html_e('Automatically send the full conversation transcript after the chat ends.', 'chatbliss'); ?></p>
                            </div>

                            <div class="chatbliss-field">
                                <label class="chatbliss-field-label"><?php esc_html_e('Send Transcript After', 'chatbliss'); ?></label>
                                <select name="chatbliss_transcripts_options[chatbliss_auto_email_transcript_delay]"
                                        class="chatbliss-select chatbliss-autosave-field"
                                        data-nonce="<?php echo wp_create_nonce('chatbliss_autosave_nonce'); ?>">
                                    <option value="15" <?php selected($delay, '15'); ?>><?php esc_html_e('15 minutes', 'chatbliss'); ?></option>
                                    <option value="30" <?php selected($delay, '30'); ?>><?php esc_html_e('30 minutes', 'chatbliss'); ?></option>
                                    <option value="60" <?php selected($delay, '60'); ?>><?php esc_html_e('1 hour', 'chatbliss'); ?></option>
                                </select>
                            </div>

                            <div class="chatbliss-field">
                                <div class="chatbliss-toggle-row">
                                    <label class="chatbliss-toggle-switch">
                                        <input type="checkbox"
                                               name="chatbliss_transcripts_options[chatbliss_auto_email_transcript_require_contact]"
                                               class="chatbliss-autosave-field"
                                               value="1"
                                               data-nonce="<?php echo wp_create_nonce('chatbliss_autosave_nonce'); ?>"
                                               <?php checked(1, $require_contact); ?>>
                                        <span class="chatbliss-toggle-slider"></span>
                                    </label>
                                    <span class="chatbliss-toggle-label"><?php esc_html_e('Only send if user provided contact info', 'chatbliss'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Transcript Management Card -->
                    <div class="chatbliss-card">
                        <div class="chatbliss-card-header">
                            <h3 class="chatbliss-card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                <?php esc_html_e('Transcript Management', 'chatbliss'); ?>
                            </h3>
                        </div>
                        <div class="chatbliss-card-body">
                            <?php
                            $auto_delete = isset($options['chatbliss_auto_delete_transcripts']) ? $options['chatbliss_auto_delete_transcripts'] : 'never';
                            ?>
                            <div class="chatbliss-field">
                                <label class="chatbliss-field-label"><?php esc_html_e('Auto-Delete Old Transcripts', 'chatbliss'); ?></label>
                                <select name="chatbliss_transcripts_options[chatbliss_auto_delete_transcripts]"
                                        class="chatbliss-select chatbliss-autosave-field"
                                        data-nonce="<?php echo wp_create_nonce('chatbliss_autosave_nonce'); ?>">
                                    <option value="never" <?php selected($auto_delete, 'never'); ?>><?php esc_html_e('Never (Keep All)', 'chatbliss'); ?></option>
                                    <option value="1week" <?php selected($auto_delete, '1week'); ?>><?php esc_html_e('After 1 Week', 'chatbliss'); ?></option>
                                    <option value="2weeks" <?php selected($auto_delete, '2weeks'); ?>><?php esc_html_e('After 2 Weeks', 'chatbliss'); ?></option>
                                    <option value="1month" <?php selected($auto_delete, '1month'); ?>><?php esc_html_e('After 1 Month', 'chatbliss'); ?></option>
                                </select>
                                <p class="chatbliss-field-description"><?php esc_html_e('Automatically delete old chat transcripts to manage database size and privacy.', 'chatbliss'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- RAG Context Modal -->
    <div id="chatbliss-rag-modal" class="chatbliss-modal-overlay" style="display: none;">
        <div class="chatbliss-modal-content">
            <div class="chatbliss-modal-header">
                <h2><?php esc_html_e('Message Context', 'chatbliss'); ?></h2>
                <button type="button" class="chatbliss-modal-close">&times;</button>
            </div>
            <div class="chatbliss-modal-body">
                <!-- Tabs -->
                <div class="chatbliss-context-tabs">
                    <button type="button" class="chatbliss-context-tab active" data-tab="sources">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        <?php esc_html_e('Sources', 'chatbliss'); ?>
                        <span class="chatbliss-tab-badge" id="chatbliss-sources-count" style="display: none;">0</span>
                    </button>
                    <button type="button" class="chatbliss-context-tab" data-tab="actions">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        <?php esc_html_e('Actions', 'chatbliss'); ?>
                        <span class="chatbliss-tab-badge" id="chatbliss-actions-count" style="display: none;">0</span>
                    </button>
                </div>

                <div class="chatbliss-rag-loading" style="display: none;">
                    <span class="spinner is-active"></span>
                    <?php esc_html_e('Loading context...', 'chatbliss'); ?>
                </div>

                <!-- Sources Tab Content -->
                <div class="chatbliss-tab-content" id="chatbliss-tab-sources">
                    <div class="chatbliss-rag-content">
                        <!-- RAG context will be populated via JavaScript -->
                    </div>
                </div>

                <!-- Actions Tab Content -->
                <div class="chatbliss-tab-content" id="chatbliss-tab-actions" style="display: none;">
                    <div class="chatbliss-actions-content">
                        <!-- Action scores will be populated via JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}
