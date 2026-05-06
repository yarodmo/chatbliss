<?php
/**
 * ChatBliss Actions Page - Redesigned with Sidebar Navigation
 *
 * @package ChatBliss
 * @since 2.7.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render the new sidebar-based Actions page
 */
function chatbliss_render_actions_page($admin_instance, $page_data) {
    $is_activated = $admin_instance->is_activated();
    $plugin_url = plugin_dir_url(dirname(__FILE__));

    // Extract page data
    extract($page_data);
    ?>
    <div class="chatbliss-admin-wrapper chatbliss-actions-wrapper">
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
                <span class="chatbliss-mobile-menu-title"><?php esc_html_e('Actions', 'chatbliss'); ?></span>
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
                <!-- Actions Section -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('Manage', 'chatbliss'); ?></div>
                    <button class="chatbliss-mobile-nav-link" data-target="all-actions">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        <span><?php esc_html_e('All Actions', 'chatbliss'); ?></span>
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

                <!-- Manage Section -->
                <div class="chatbliss-nav-section">
                    <div class="chatbliss-nav-section-title"><?php esc_html_e('Manage', 'chatbliss'); ?></div>

                    <div class="chatbliss-nav-item" data-section="all-actions">
                        <button class="chatbliss-nav-link" data-target="all-actions">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('All Actions', 'chatbliss'); ?></span>
                            <span class="chatbliss-nav-link-badge"><?php echo esc_html($total_actions); ?></span>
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
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Actions Dashboard', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Create and manage custom actions to enhance your chatbot\'s capabilities.', 'chatbliss'); ?></p>
                </div>

                <!-- Quick Actions Card -->
                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                            <?php esc_html_e('Quick Actions', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body">
                        <div class="chatbliss-quick-actions">
                            <button type="button" class="chatbliss-quick-action-btn" id="chatbliss-add-action-dashboard-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                                <span><?php esc_html_e('Add New Action', 'chatbliss'); ?></span>
                            </button>
                            <button type="button" class="chatbliss-quick-action-btn" data-action="view-actions">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                                <span><?php esc_html_e('View All Actions', 'chatbliss'); ?></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- What are Actions - Info Section -->
                <div class="chatbliss-info-section">
                    <div class="chatbliss-info-section-header">
                        <div class="chatbliss-info-section-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        </div>
                        <h3 class="chatbliss-info-section-title"><?php esc_html_e('What are Actions?', 'chatbliss'); ?></h3>
                    </div>
                    <p class="chatbliss-info-section-desc">
                        <?php esc_html_e('Actions let your chatbot do more than just chat. When a visitor\'s message is similar in meaning to your trigger phrase, the bot automatically performs the action - like sending emails, redirecting pages, or displaying content.', 'chatbliss'); ?>
                    </p>
                    <div class="chatbliss-info-features">
                        <div class="chatbliss-info-feature">
                            <div class="chatbliss-info-feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                            </div>
                            <div class="chatbliss-info-feature-content">
                                <span class="chatbliss-info-feature-title"><?php esc_html_e('Meaning-Based Matching', 'chatbliss'); ?></span>
                                <span class="chatbliss-info-feature-desc"><?php esc_html_e('Uses AI to understand intent, not just exact words. "I want to buy" matches "purchase" or "order"', 'chatbliss'); ?></span>
                            </div>
                        </div>
                        <div class="chatbliss-info-feature">
                            <div class="chatbliss-info-feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg>
                            </div>
                            <div class="chatbliss-info-feature-content">
                                <span class="chatbliss-info-feature-title"><?php esc_html_e('Similarity Threshold', 'chatbliss'); ?></span>
                                <span class="chatbliss-info-feature-desc"><?php esc_html_e('Set how closely a message must match. Higher = more precise, Lower = more flexible', 'chatbliss'); ?></span>
                            </div>
                        </div>
                        <div class="chatbliss-info-feature">
                            <div class="chatbliss-info-feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="m9 15 2 2 4-4"/></svg>
                            </div>
                            <div class="chatbliss-info-feature-content">
                                <span class="chatbliss-info-feature-title"><?php esc_html_e('Best Practices', 'chatbliss'); ?></span>
                                <span class="chatbliss-info-feature-desc"><?php esc_html_e('Use natural phrases visitors would say. Make triggers distinct from each other to avoid overlap', 'chatbliss'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- All Actions Section - Split Panel Layout -->
            <div id="all-actions" class="chatbliss-section">
                <div class="chatbliss-split-panel">
                    <!-- Left Panel - Action List -->
                    <div class="chatbliss-action-list-panel">
                        <!-- Bulk Actions Toolbar -->
                        <div class="chatbliss-bulk-toolbar">
                            <label class="chatbliss-bulk-select-all">
                                <input type="checkbox" id="chatbliss-select-all-actions">
                                <span><?php esc_html_e('All', 'chatbliss'); ?></span>
                            </label>
                            <span class="chatbliss-selected-count" id="chatbliss-selected-action-count">0</span>
                            <div class="chatbliss-bulk-actions">
                                <button type="button" class="chatbliss-bulk-btn chatbliss-bulk-delete" id="chatbliss-delete-selected-actions" disabled title="<?php esc_attr_e('Delete Selected', 'chatbliss'); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </div>
                        </div>
                        <div class="chatbliss-panel-header">
                            <div class="chatbliss-search-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                <input type="text" id="chatbliss-search-actions" class="chatbliss-search-input" placeholder="<?php esc_attr_e('Search actions...', 'chatbliss'); ?>">
                            </div>
                            <div class="chatbliss-panel-title-row">
                                <span class="chatbliss-panel-count" id="chatbliss-action-count">0 / 0 actions</span>
                                <div class="chatbliss-panel-actions">
                                    <button type="button" id="chatbliss-add-action-btn" class="chatbliss-btn chatbliss-btn-primary chatbliss-btn-sm" title="<?php esc_attr_e('Add New Action', 'chatbliss'); ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                        <?php esc_html_e('Add', 'chatbliss'); ?>
                                    </button>
                                    <button type="button" id="chatbliss-refresh-actions" class="chatbliss-icon-btn" title="<?php esc_attr_e('Refresh', 'chatbliss'); ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="chatbliss-action-list" id="chatbliss-action-list">
                            <!-- Action list items loaded via AJAX -->
                        </div>
                        <div class="chatbliss-panel-footer">
                            <div class="chatbliss-pagination-simple" id="chatbliss-actions-pagination">
                                <!-- Pagination controls -->
                            </div>
                        </div>
                    </div>

                    <!-- Right Panel - Action Details/Editor -->
                    <div class="chatbliss-action-detail-panel" id="chatbliss-action-detail-panel">
                        <!-- Empty State -->
                        <div class="chatbliss-action-empty" id="chatbliss-action-empty">
                            <div class="chatbliss-empty-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                            </div>
                            <h3><?php esc_html_e('Select an action', 'chatbliss'); ?></h3>
                            <p><?php esc_html_e('Choose an action from the list to view details and edit, or create a new one.', 'chatbliss'); ?></p>
                            <button type="button" id="chatbliss-create-first-action-btn" class="chatbliss-btn chatbliss-btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                <?php esc_html_e('Create New Action', 'chatbliss'); ?>
                            </button>
                        </div>

                        <!-- Action Editor (hidden initially) -->
                        <div class="chatbliss-action-editor" id="chatbliss-action-editor" style="display: none;">
                            <!-- Step 1: Action Type Selection -->
                            <div id="chatbliss-editor-step-1" class="chatbliss-editor-step active">
                                <div class="chatbliss-editor-header">
                                    <button type="button" class="chatbliss-mobile-back-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                                        <?php esc_html_e('Back', 'chatbliss'); ?>
                                    </button>
                                    <h3 class="chatbliss-editor-title"><?php esc_html_e('Select Action Type', 'chatbliss'); ?></h3>
                                    <button type="button" class="chatbliss-editor-close" id="chatbliss-close-editor">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    </button>
                                </div>

                                <div class="chatbliss-type-search">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                    <input type="text" id="chatbliss-type-search-input" placeholder="<?php esc_attr_e('Search action types...', 'chatbliss'); ?>">
                                </div>

                                <div class="chatbliss-type-categories">
                                    <button type="button" class="chatbliss-category-btn active" data-category="all"><?php esc_html_e('All', 'chatbliss'); ?></button>
                                    <?php foreach ($callback_groups as $group_label => $group_callbacks): ?>
                                        <button type="button" class="chatbliss-category-btn" data-category="<?php echo esc_attr(sanitize_title($group_label)); ?>"><?php echo esc_html($group_label); ?></button>
                                    <?php endforeach; ?>
                                </div>

                                <div class="chatbliss-types-grid" id="chatbliss-types-grid">
                                    <?php foreach ($callback_groups as $group_label => $group_callbacks):
                                        $category_slug = sanitize_title($group_label);
                                        foreach ($group_callbacks as $function => $data):
                                            $label = $data['label'];
                                            $pro_only = $data['pro_only'];
                                            $icon = isset($data['icon']) ? $data['icon'] : 'admin-generic';
                                            $description = isset($data['description']) ? $data['description'] : '';
                                            $is_addon = isset($data['addon']) && $data['addon'] !== false;
                                            $addon_name = isset($data['addon_name']) ? $data['addon_name'] : '';
                                            $is_installed = isset($data['installed']) ? $data['installed'] : true;
                                    ?>
                                        <div class="chatbliss-type-card <?php echo (!$is_activated && $pro_only) ? 'chatbliss-type-pro' : ''; ?> <?php echo ($is_addon && !$is_installed) ? 'chatbliss-type-addon' : ''; ?>"
                                             data-category="<?php echo esc_attr($category_slug); ?>"
                                             data-value="<?php echo esc_attr($function); ?>"
                                             data-label="<?php echo esc_attr($label); ?>"
                                             data-pro="<?php echo $pro_only ? 'true' : 'false'; ?>"
                                             data-addon="<?php echo esc_attr($is_addon ? $data['addon'] : ''); ?>"
                                             data-installed="<?php echo $is_installed ? 'true' : 'false'; ?>">
                                            <div class="chatbliss-type-icon">
                                                <span class="dashicons dashicons-<?php echo esc_attr($icon); ?>"></span>
                                            </div>
                                            <div class="chatbliss-type-info">
                                                <h4><?php echo esc_html($label); ?></h4>
                                                <p><?php echo esc_html($description ?: sprintf(__('Use the %s action', 'chatbliss'), $label)); ?></p>
                                                <?php if ($pro_only && !$is_activated): ?>
                                                    <span class="chatbliss-badge chatbliss-badge-pro"><?php esc_html_e('Pro', 'chatbliss'); ?></span>
                                                <?php endif; ?>
                                                <?php if ($is_addon && !$is_installed): ?>
                                                    <span class="chatbliss-badge chatbliss-badge-addon"><?php echo esc_html(sprintf(__('Requires %s', 'chatbliss'), $addon_name)); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; endforeach; ?>
                                </div>
                            </div>

                            <!-- Step 2: Action Configuration -->
                            <div id="chatbliss-editor-step-2" class="chatbliss-editor-step">
                                <div class="chatbliss-editor-header">
                                    <button type="button" class="chatbliss-back-btn" id="chatbliss-back-to-step-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                                        <?php esc_html_e('Back', 'chatbliss'); ?>
                                    </button>
                                    <h3 class="chatbliss-editor-title" id="chatbliss-config-title"><?php esc_html_e('Configure Action', 'chatbliss'); ?></h3>
                                    <button type="button" class="chatbliss-editor-close" id="chatbliss-close-editor-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    </button>
                                </div>

                                <div class="chatbliss-selected-type">
                                    <div class="chatbliss-selected-type-icon" id="chatbliss-selected-type-icon">
                                        <span class="dashicons dashicons-admin-generic"></span>
                                    </div>
                                    <div class="chatbliss-selected-type-info">
                                        <h4 id="chatbliss-selected-type-label"><?php esc_html_e('Selected Action', 'chatbliss'); ?></h4>
                                        <p id="chatbliss-selected-type-desc"><?php esc_html_e('Configure this action for your chatbot', 'chatbliss'); ?></p>
                                    </div>
                                </div>

                                <form id="chatbliss-action-form" method="post">
                                    <?php wp_nonce_field('chatbliss_add_intent_nonce', 'chatbliss_action_nonce'); ?>
                                    <input type="hidden" name="action_id" id="chatbliss-action-id" value="">
                                    <input type="hidden" name="callback_function" id="chatbliss-callback-function" value="">
                                    <input type="hidden" name="form_mode" id="chatbliss-form-mode" value="add">

                                    <div class="chatbliss-form-group">
                                        <label for="chatbliss-action-label"><?php esc_html_e('Action Label', 'chatbliss'); ?></label>
                                        <input type="text" id="chatbliss-action-label" name="intent_label" required placeholder="<?php esc_attr_e('e.g., Newsletter Signup', 'chatbliss'); ?>">
                                        <p class="chatbliss-form-hint"><?php esc_html_e('A descriptive name for this action (for your reference only).', 'chatbliss'); ?></p>
                                    </div>

                                    <div class="chatbliss-form-group">
                                        <label><?php esc_html_e('Trigger Phrases', 'chatbliss'); ?></label>
                                        <div class="chatbliss-phrase-input-wrapper">
                                            <div class="chatbliss-phrase-tags" id="chatbliss-phrase-tags">
                                                <!-- Phrase pills rendered dynamically -->
                                            </div>
                                            <div class="chatbliss-phrase-add-row">
                                                <input type="text" id="chatbliss-phrase-input" placeholder="<?php esc_attr_e('Type a trigger phrase and press Enter', 'chatbliss'); ?>">
                                                <button type="button" class="chatbliss-btn chatbliss-btn-sm" id="chatbliss-add-phrase-btn"><?php esc_html_e('Add', 'chatbliss'); ?></button>
                                            </div>
                                        </div>
                                        <p class="chatbliss-form-hint"><?php esc_html_e('Each phrase gets its own embedding vector for more accurate matching.', 'chatbliss'); ?></p>
                                    </div>

                                    <div class="chatbliss-form-group">
                                        <label for="chatbliss-action-threshold">
                                            <?php esc_html_e('Similarity Threshold', 'chatbliss'); ?>
                                            <span class="chatbliss-threshold-value" id="chatbliss-threshold-value">85%</span>
                                        </label>
                                        <input type="range" id="chatbliss-action-threshold" name="similarity_threshold" min="10" max="95" value="85">
                                        <p class="chatbliss-form-hint"><?php esc_html_e('Lower values (10-30) trigger more easily. Higher values (70-95) require more exact matches.', 'chatbliss'); ?></p>
                                    </div>

                                    <div class="chatbliss-form-group">
                                        <label><?php esc_html_e('Enabled Bots', 'chatbliss'); ?></label>
                                        <div class="chatbliss-bot-selector" id="chatbliss-bot-selector">
                                            <label class="chatbliss-checkbox-label">
                                                <input type="checkbox" name="enabled_bots[]" value="default" checked>
                                                <span class="chatbliss-checkmark"></span>
                                                <?php esc_html_e('Default Bot', 'chatbliss'); ?>
                                            </label>
                                            <?php if (class_exists('ChatBliss_Multi_Bot_Core_Manager')):
                                                $multi_bot_manager = ChatBliss_Multi_Bot_Core_Manager::get_instance();
                                                $available_bots_list = $multi_bot_manager->get_available_bots();
                                                foreach ($available_bots_list as $bot_id => $bot_name):
                                                    if ($bot_id === 'default') continue;
                                            ?>
                                                <label class="chatbliss-checkbox-label">
                                                    <input type="checkbox" name="enabled_bots[]" value="<?php echo esc_attr($bot_id); ?>">
                                                    <span class="chatbliss-checkmark"></span>
                                                    <?php echo esc_html($bot_name); ?>
                                                </label>
                                            <?php endforeach; endif; ?>
                                        </div>
                                    </div>

                                    <div class="chatbliss-form-actions">
                                        <button type="button" class="chatbliss-btn chatbliss-btn-secondary" id="chatbliss-cancel-action">
                                            <?php esc_html_e('Cancel', 'chatbliss'); ?>
                                        </button>
                                        <button type="submit" class="chatbliss-btn chatbliss-btn-primary" id="chatbliss-save-action">
                                            <?php esc_html_e('Save Action', 'chatbliss'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Action View (for viewing existing action details) -->
                            <div id="chatbliss-action-view" class="chatbliss-editor-step">
                                <div class="chatbliss-editor-header">
                                    <button type="button" class="chatbliss-mobile-back-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                                        <?php esc_html_e('Back', 'chatbliss'); ?>
                                    </button>
                                    <h3 class="chatbliss-editor-title" id="chatbliss-view-title"><?php esc_html_e('Action Details', 'chatbliss'); ?></h3>
                                    <div class="chatbliss-header-actions">
                                        <label class="chatbliss-toggle-switch" title="<?php esc_attr_e('Toggle Enabled', 'chatbliss'); ?>">
                                            <input type="checkbox" id="chatbliss-action-enabled-toggle" checked>
                                            <span class="chatbliss-toggle-slider"></span>
                                        </label>
                                        <button type="button" class="chatbliss-icon-btn" id="chatbliss-edit-action-btn" title="<?php esc_attr_e('Edit', 'chatbliss'); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </button>
                                        <button type="button" class="chatbliss-icon-btn chatbliss-btn-danger-icon" id="chatbliss-delete-action-btn" title="<?php esc_attr_e('Delete', 'chatbliss'); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="chatbliss-action-details">
                                    <div class="chatbliss-detail-card">
                                        <div class="chatbliss-detail-icon" id="chatbliss-view-icon">
                                            <span class="dashicons dashicons-admin-generic"></span>
                                        </div>
                                        <div class="chatbliss-detail-content">
                                            <h4 id="chatbliss-view-label"><?php esc_html_e('Action Label', 'chatbliss'); ?></h4>
                                            <p class="chatbliss-detail-type" id="chatbliss-view-type"><?php esc_html_e('Action Type', 'chatbliss'); ?></p>
                                        </div>
                                    </div>

                                    <div class="chatbliss-detail-section">
                                        <h5><?php esc_html_e('Trigger Phrases', 'chatbliss'); ?></h5>
                                        <div class="chatbliss-phrases-list" id="chatbliss-view-phrases">
                                            <!-- Phrases loaded dynamically -->
                                        </div>
                                    </div>

                                    <div class="chatbliss-detail-section">
                                        <h5><?php esc_html_e('Settings', 'chatbliss'); ?></h5>
                                        <div class="chatbliss-settings-grid">
                                            <div class="chatbliss-setting-item">
                                                <span class="chatbliss-setting-label"><?php esc_html_e('Similarity Threshold', 'chatbliss'); ?></span>
                                                <span class="chatbliss-setting-value" id="chatbliss-view-threshold">85%</span>
                                            </div>
                                            <div class="chatbliss-setting-item">
                                                <span class="chatbliss-setting-label"><?php esc_html_e('Status', 'chatbliss'); ?></span>
                                                <span class="chatbliss-setting-value chatbliss-status-badge" id="chatbliss-view-status"><?php esc_html_e('Enabled', 'chatbliss'); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="chatbliss-detail-section">
                                        <h5><?php esc_html_e('Assigned Bots', 'chatbliss'); ?></h5>
                                        <div class="chatbliss-bots-list" id="chatbliss-view-bots">
                                            <!-- Bots loaded dynamically -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Loading Overlay -->
    <div id="chatbliss-action-loading" class="chatbliss-loading-overlay" style="display: none;">
        <div class="chatbliss-loading-spinner"></div>
        <div class="chatbliss-loading-text"><?php esc_html_e('Saving action, please wait...', 'chatbliss'); ?></div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="chatbliss-delete-modal" class="chatbliss-modal-overlay" style="display: none;">
        <div class="chatbliss-modal-content chatbliss-modal-sm">
            <div class="chatbliss-modal-header">
                <h2><?php esc_html_e('Delete Action', 'chatbliss'); ?></h2>
                <button type="button" class="chatbliss-modal-close">&times;</button>
            </div>
            <div class="chatbliss-modal-body">
                <p><?php esc_html_e('Are you sure you want to delete this action? This cannot be undone.', 'chatbliss'); ?></p>
            </div>
            <div class="chatbliss-modal-footer">
                <button type="button" class="chatbliss-btn chatbliss-btn-secondary" id="chatbliss-cancel-delete"><?php esc_html_e('Cancel', 'chatbliss'); ?></button>
                <button type="button" class="chatbliss-btn chatbliss-btn-danger" id="chatbliss-confirm-delete"><?php esc_html_e('Delete', 'chatbliss'); ?></button>
            </div>
        </div>
    </div>

    <?php
}
