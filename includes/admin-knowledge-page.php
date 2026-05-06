<?php
/**
 * ChatBliss Knowledge Base Page - Redesigned with Sidebar Navigation
 *
 * @package ChatBliss
 * @since 2.7.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render the new sidebar-based Knowledge Base page
 */
function chatbliss_render_knowledge_page($admin_instance, $knowledge_manager, $page_data) {
    $is_activated = $admin_instance->is_activated();
    $plugin_url = plugin_dir_url(dirname(__FILE__));

    // Check if integrations are active
    $pinecone_options = get_option('chatbliss_pinecone_addon_options', array());
    $is_pinecone_active = ($pinecone_options['chatbliss_use_pinecone'] ?? '0') === '1';

    $vectorstore_options = get_option('chatbliss_openai_vectorstore_options', array());
    $is_vectorstore_active = ($vectorstore_options['chatbliss_use_openai_vectorstore'] ?? '0') === '1';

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
                <span class="chatbliss-mobile-menu-title"><?php esc_html_e('Knowledge Base', 'chatbliss'); ?></span>
                <button type="button" class="chatbliss-mobile-menu-close" aria-label="<?php esc_attr_e('Close menu', 'chatbliss'); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <nav class="chatbliss-mobile-menu-nav">
                <!-- Import Section -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('Import', 'chatbliss'); ?></div>
                    <button class="chatbliss-mobile-nav-link active" data-target="import-options">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        <span><?php esc_html_e('Import Options', 'chatbliss'); ?></span>
                    </button>
                    <button class="chatbliss-mobile-nav-link" data-target="knowledge-base">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
                        <span><?php esc_html_e('Knowledge Base', 'chatbliss'); ?></span>
                    </button>
                </div>
                <!-- Settings Section -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('Settings', 'chatbliss'); ?></div>
                    <button class="chatbliss-mobile-nav-link" data-target="auto-sync">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                        <span><?php esc_html_e('Auto-Sync', 'chatbliss'); ?></span>
                    </button>
                    <button class="chatbliss-mobile-nav-link" data-target="chunking">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        <span><?php esc_html_e('Content Chunking', 'chatbliss'); ?></span>
                    </button>
                    <button class="chatbliss-mobile-nav-link" data-target="role-restrictions">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        <span><?php esc_html_e('Role Restrictions', 'chatbliss'); ?></span>
                    </button>
                    <button class="chatbliss-mobile-nav-link" data-target="acf-fields">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
                        <span><?php esc_html_e('ACF Fields', 'chatbliss'); ?></span>
                    </button>
                    <button class="chatbliss-mobile-nav-link" data-target="custom-meta">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7V4h16v3"/><path d="M9 20h6"/><path d="M12 4v16"/></svg>
                        <span><?php esc_html_e('Custom Meta', 'chatbliss'); ?></span>
                    </button>
                </div>
                <!-- Integrations Section -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('Integrations', 'chatbliss'); ?></div>
                    <button class="chatbliss-mobile-nav-link" data-target="pinecone">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/></svg>
                        <span><?php esc_html_e('Pinecone', 'chatbliss'); ?></span>
                        <?php if ($is_pinecone_active): ?>
                        <span class="chatbliss-nav-link-badge chatbliss-active-badge"><?php esc_html_e('Active', 'chatbliss'); ?></span>
                        <?php endif; ?>
                    </button>
                    <button class="chatbliss-mobile-nav-link" data-target="openai-vectorstore">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/></svg>
                        <span><?php esc_html_e('OpenAI Vector Store', 'chatbliss'); ?></span>
                        <?php if ($is_vectorstore_active): ?>
                        <span class="chatbliss-nav-link-badge chatbliss-active-badge"><?php esc_html_e('Active', 'chatbliss'); ?></span>
                        <?php endif; ?>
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
                <!-- Import Section -->
                <div class="chatbliss-nav-section">
                    <div class="chatbliss-nav-section-title"><?php esc_html_e('Import', 'chatbliss'); ?></div>

                    <div class="chatbliss-nav-item" data-section="import-options">
                        <button class="chatbliss-nav-link active" data-target="import-options">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Import Options', 'chatbliss'); ?></span>
                        </button>
                    </div>

                    <div class="chatbliss-nav-item" data-section="knowledge-base">
                        <button class="chatbliss-nav-link" data-target="knowledge-base">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Knowledge Base', 'chatbliss'); ?></span>
                            <span id="chatbliss-sidebar-count" class="chatbliss-nav-link-badge"><?php echo esc_html($total_records); ?></span>
                        </button>
                    </div>
                </div>

                <!-- Settings Section -->
                <div class="chatbliss-nav-section">
                    <div class="chatbliss-nav-section-title"><?php esc_html_e('Settings', 'chatbliss'); ?></div>

                    <div class="chatbliss-nav-item" data-section="auto-sync">
                        <button class="chatbliss-nav-link" data-target="auto-sync">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Auto-Sync', 'chatbliss'); ?></span>
                        </button>
                    </div>

                    <div class="chatbliss-nav-item" data-section="chunking">
                        <button class="chatbliss-nav-link" data-target="chunking">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Content Chunking', 'chatbliss'); ?></span>
                        </button>
                    </div>

                    <div class="chatbliss-nav-item" data-section="role-restrictions">
                        <button class="chatbliss-nav-link" data-target="role-restrictions">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Role Restrictions', 'chatbliss'); ?></span>
                        </button>
                    </div>

                    <div class="chatbliss-nav-item" data-section="acf-fields">
                        <button class="chatbliss-nav-link" data-target="acf-fields">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('ACF Fields', 'chatbliss'); ?></span>
                        </button>
                    </div>

                    <div class="chatbliss-nav-item" data-section="custom-meta">
                        <button class="chatbliss-nav-link" data-target="custom-meta">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7V4h16v3"/><path d="M9 20h6"/><path d="M12 4v16"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Custom Meta', 'chatbliss'); ?></span>
                        </button>
                    </div>
                </div>

                <!-- Integrations Section -->
                <div class="chatbliss-nav-section">
                    <div class="chatbliss-nav-section-title"><?php esc_html_e('Integrations', 'chatbliss'); ?></div>

                    <div class="chatbliss-nav-item" data-section="pinecone">
                        <button class="chatbliss-nav-link" data-target="pinecone">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Pinecone', 'chatbliss'); ?></span>
                            <?php if ($is_pinecone_active): ?>
                            <span class="chatbliss-nav-link-badge chatbliss-active-badge"><?php esc_html_e('Active', 'chatbliss'); ?></span>
                            <?php endif; ?>
                        </button>
                    </div>

                    <div class="chatbliss-nav-item" data-section="openai-vectorstore">
                        <button class="chatbliss-nav-link" data-target="openai-vectorstore">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('OpenAI Vector Store', 'chatbliss'); ?></span>
                            <?php if ($is_vectorstore_active): ?>
                            <span class="chatbliss-nav-link-badge chatbliss-active-badge"><?php esc_html_e('Active', 'chatbliss'); ?></span>
                            <?php endif; ?>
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
            <?php
            // Multi-Bot Selector
            chatbliss_render_knowledge_bot_selector($multibot_active, $current_bot_id);

            // Global Processing Status - Always visible when processing
            chatbliss_render_global_processing_status($page_data, $knowledge_manager);

            // Render content sections
            chatbliss_render_import_options_section($admin_instance, $knowledge_manager, $page_data);
            chatbliss_render_knowledge_base_section($admin_instance, $knowledge_manager, $page_data);
            chatbliss_render_auto_sync_section($knowledge_manager);
            chatbliss_render_chunking_section();
            chatbliss_render_role_restrictions_section($knowledge_manager);
            chatbliss_render_acf_fields_section($knowledge_manager);
            chatbliss_render_custom_meta_section();
            chatbliss_render_pinecone_section();
            chatbliss_render_openai_vectorstore_section();
            ?>

        </main>
    </div>

    <?php
    // Render the Content Selector Modal
    chatbliss_render_content_selector_modal();

    // Render the Edit Entry Modal
    chatbliss_render_edit_entry_modal();

    // Render the navigation JavaScript
    chatbliss_render_knowledge_page_scripts();
}

/**
 * Render Multi-Bot Selector
 */
function chatbliss_render_knowledge_bot_selector($multibot_active, $current_bot_id) {
    if (!$multibot_active || !class_exists('ChatBliss_Multi_Bot_Manager')) {
        return;
    }

    $multi_bot_manager = ChatBliss_Multi_Bot_Core_Manager::get_instance();
    $available_bots = $multi_bot_manager->get_available_bots();
    ?>
    <div class="chatbliss-card" style="margin-bottom: 24px;">
        <div class="chatbliss-card-body">
            <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                <label for="chatbliss-bot-selector" style="font-weight: 600; white-space: nowrap;">
                    <?php esc_html_e('Select Bot Database:', 'chatbliss'); ?>
                </label>
                <select id="chatbliss-bot-selector" class="chatbliss-select" style="min-width: 200px; max-width: 300px;">
                    <?php foreach ($available_bots as $bot_id => $bot_name) : ?>
                        <option value="<?php echo esc_attr($bot_id); ?>" <?php selected($current_bot_id, $bot_id); ?>>
                            <?php echo esc_html($bot_name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span style="color: var(--chatbliss-text-secondary); font-size: 13px;">
                    <?php esc_html_e('Content will be added to the selected bot\'s knowledge base', 'chatbliss'); ?>
                </span>
                <span id="chatbliss-bot-save-status" style="display: none; color: var(--chatbliss-success); font-size: 13px;">
                    ✓ <?php esc_html_e('Saved', 'chatbliss'); ?>
                </span>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Global Processing Status - Always visible when processing is active
 */
function chatbliss_render_global_processing_status($page_data, $knowledge_manager) {
    extract($page_data);

    // Only show if there's active processing
    if (!$is_processing) {
        return;
    }
    ?>
    <div class="chatbliss-processing-status-global chatbliss-import-section" style="margin-bottom: 24px;">
        <?php
        // PDF Processing Status - Using chatbliss-status-card class for JavaScript compatibility
        if ($pdf_status && $pdf_status['status'] === 'processing') : ?>
            <div class="chatbliss-status-card chatbliss-card" data-card-type="pdf" data-queue-id="<?php echo esc_attr(get_transient('chatbliss_active_queue_pdf')); ?>" style="border-left: 4px solid var(--chatbliss-primary); margin-bottom: 16px;">
                <div class="chatbliss-status-header chatbliss-card-header" style="background: var(--chatbliss-primary-light);">
                    <h4 style="margin: 0; display: flex; align-items: center; gap: 8px; font-size: 15px; font-weight: 600;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <?php esc_html_e('PDF Processing Status', 'chatbliss'); ?>
                    </h4>
                    <div class="chatbliss-status-warning" style="background: #fff3cd; color: #856404; padding: 8px 12px; border-radius: 4px; font-size: 13px; margin: 10px 0;">
                        <?php esc_html_e('Keep this tab open - Processing runs in your browser', 'chatbliss'); ?>
                    </div>
                    <form method="post" class="chatbliss-stop-form" action="<?php echo esc_url(admin_url('admin-post.php?action=chatbliss_stop_processing')); ?>">
                        <?php wp_nonce_field('chatbliss_stop_processing_action', 'chatbliss_stop_processing_nonce'); ?>
                        <button type="submit" name="stop_processing" class="chatbliss-button-secondary chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm">
                            <?php esc_html_e('Stop Processing', 'chatbliss'); ?>
                        </button>
                    </form>
                </div>
                <div class="chatbliss-progress-bar" style="height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden; margin: 0;">
                    <div class="chatbliss-progress-fill" style="height: 100%; background: var(--chatbliss-primary); width: <?php echo esc_attr($pdf_status['percentage']); ?>%; transition: width 0.3s;"></div>
                </div>
                <div class="chatbliss-status-details chatbliss-card-body">
                    <p><?php printf(esc_html__('Progress: %1$d of %2$d pages (%3$d%%)', 'chatbliss'), absint($pdf_status['processed_pages']), absint($pdf_status['total_pages']), absint($pdf_status['percentage'])); ?></p>
                    <?php if (!empty($pdf_status['failed_pages']) && $pdf_status['failed_pages'] > 0) : ?>
                        <p class="error-count" style="color: var(--chatbliss-error);"><strong><?php esc_html_e('Failed pages:', 'chatbliss'); ?></strong> <?php echo esc_html($pdf_status['failed_pages']); ?></p>
                    <?php endif; ?>
                    <p><strong><?php esc_html_e('Status:', 'chatbliss'); ?></strong> <?php esc_html_e('Processing', 'chatbliss'); ?></p>
                </div>
            </div>
        <?php endif;

        // Sitemap Processing Status - Using chatbliss-status-card class for JavaScript compatibility
        if ($sitemap_status && $sitemap_status['status'] === 'processing') : ?>
            <div class="chatbliss-status-card chatbliss-card" data-card-type="sitemap" data-queue-id="<?php echo esc_attr(get_transient('chatbliss_active_queue_sitemap')); ?>" style="border-left: 4px solid var(--chatbliss-primary); margin-bottom: 16px;">
                <div class="chatbliss-status-header chatbliss-card-header" style="background: var(--chatbliss-primary-light);">
                    <h4 style="margin: 0; display: flex; align-items: center; gap: 8px; font-size: 15px; font-weight: 600;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        <?php esc_html_e('Sitemap Processing Status', 'chatbliss'); ?>
                    </h4>
                    <div class="chatbliss-status-warning" style="background: #fff3cd; color: #856404; padding: 8px 12px; border-radius: 4px; font-size: 13px; margin: 10px 0;">
                        <?php esc_html_e('Keep this tab open - Processing runs in your browser', 'chatbliss'); ?>
                    </div>
                    <form method="post" class="chatbliss-stop-form" action="<?php echo esc_url(admin_url('admin-post.php?action=chatbliss_stop_processing')); ?>">
                        <?php wp_nonce_field('chatbliss_stop_processing_action', 'chatbliss_stop_processing_nonce'); ?>
                        <button type="submit" name="stop_processing" class="chatbliss-button-secondary chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm">
                            <?php esc_html_e('Stop Processing', 'chatbliss'); ?>
                        </button>
                    </form>
                </div>
                <div class="chatbliss-progress-bar" style="height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden; margin: 0;">
                    <div class="chatbliss-progress-fill" style="height: 100%; background: var(--chatbliss-primary); width: <?php echo esc_attr($sitemap_status['percentage']); ?>%; transition: width 0.3s;"></div>
                </div>
                <div class="chatbliss-status-details chatbliss-card-body">
                    <p><?php printf(esc_html__('Progress: %1$d of %2$d URLs (%3$d%%)', 'chatbliss'), absint($sitemap_status['processed_urls']), absint($sitemap_status['total_urls']), absint($sitemap_status['percentage'])); ?></p>
                    <?php if (!empty($sitemap_status['failed_urls']) && $sitemap_status['failed_urls'] > 0) : ?>
                        <p class="error-count" style="color: var(--chatbliss-error);"><strong><?php esc_html_e('Failed URLs:', 'chatbliss'); ?></strong> <?php echo esc_html($sitemap_status['failed_urls']); ?></p>
                    <?php endif; ?>
                    <p><strong><?php esc_html_e('Status:', 'chatbliss'); ?></strong> <?php esc_html_e('Processing', 'chatbliss'); ?></p>
                </div>
            </div>
        <?php endif;

        // Completed status cards
        echo $knowledge_manager->chatbliss_render_completed_status_cards();
        ?>
    </div>
    <?php
}

/**
 * Render Import Options Section
 */
function chatbliss_render_import_options_section($admin_instance, $knowledge_manager, $page_data) {
    extract($page_data);
    $options = $admin_instance->options ?? get_option('chatbliss_options', array());

    // Check if user is using WordPress database (not Pinecone or OpenAI Vector Store)
    $pinecone_options = get_option('chatbliss_pinecone_addon_options', array());
    $is_pinecone_active = ($pinecone_options['chatbliss_use_pinecone'] ?? '0') === '1';
    $vectorstore_options = get_option('chatbliss_openai_vectorstore_options', array());
    $is_vectorstore_active = ($vectorstore_options['chatbliss_use_openai_vectorstore'] ?? '0') === '1';
    $is_using_wordpress_db = !$is_pinecone_active && !$is_vectorstore_active;

    // Check embedding API key
    $embedding_model = isset($options['embedding_model']) ? esc_attr($options['embedding_model']) : 'text-embedding-ada-002';
    $has_openai_key = !empty($options['api_key']);
    $has_voyage_key = !empty($options['voyage_api_key']);
    $has_gemini_key = !empty($options['gemini_api_key']);

    $has_required_key = false;
    $required_key_type = '';

    if (strpos($embedding_model, 'text-embedding-') !== false && $has_openai_key) {
        $has_required_key = true;
        $required_key_type = 'OpenAI';
    } elseif (strpos($embedding_model, 'voyage-') !== false && $has_voyage_key) {
        $has_required_key = true;
        $required_key_type = 'Voyage AI';
    } elseif (strpos($embedding_model, 'gemini-embedding-') !== false && $has_gemini_key) {
        $has_required_key = true;
        $required_key_type = 'Google Gemini';
    } elseif (strpos($embedding_model, 'text-embedding-') !== false) {
        $required_key_type = 'OpenAI';
    } elseif (strpos($embedding_model, 'voyage-') !== false) {
        $required_key_type = 'Voyage AI';
    } elseif (strpos($embedding_model, 'gemini-embedding-') !== false) {
        $required_key_type = 'Google Gemini';
    }
    ?>
    <div id="import-options" class="chatbliss-section active">
        <div class="chatbliss-content-header">
            <h1 class="chatbliss-content-title"><?php esc_html_e('Import Options', 'chatbliss'); ?></h1>
            <p class="chatbliss-content-subtitle"><?php esc_html_e('Import content to your knowledge base from various sources.', 'chatbliss'); ?></p>
        </div>

        <!-- API Key Status -->
        <div class="chatbliss-notice <?php echo $has_required_key ? 'chatbliss-notice-success' : 'chatbliss-notice-warning'; ?>" style="margin-bottom: 24px;">
            <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <?php if ($has_required_key): ?>
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                <?php else: ?>
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                <?php endif; ?>
            </svg>
            <div>
                <?php if ($has_required_key): ?>
                    <?php echo wp_kses_post(sprintf(__('We detected your %s API key. <strong>Remember to add credits to your %s account</strong> before using the knowledgebase.', 'chatbliss'), $required_key_type, $required_key_type)); ?>
                <?php else: ?>
                    <strong><?php esc_html_e('Important:', 'chatbliss'); ?></strong>
                    <?php echo sprintf(esc_html__('Before importing knowledge, you must add a %s API key with sufficient credits in the Chatbot settings.', 'chatbliss'), $required_key_type); ?>
                    <a href="<?php echo admin_url('admin.php?page=chatbliss-max#api-keys'); ?>"><?php esc_html_e('Go to API Key Settings', 'chatbliss'); ?></a>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($is_using_wordpress_db): ?>
        <!-- WordPress Database Caution Notice -->
        <div class="chatbliss-notice chatbliss-notice-warning" style="margin-bottom: 24px;">
            <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            <div>
                <strong><?php esc_html_e('Using WordPress Database:', 'chatbliss'); ?></strong>
                <?php esc_html_e('The WordPress database is not optimized for vector search with large datasets. If you plan to have more than 500 knowledge entries, we highly recommend using Pinecone for better performance and scalability.', 'chatbliss'); ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="chatbliss-card">
            <div class="chatbliss-card-header">
                <h3 class="chatbliss-card-title">
                    <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <?php esc_html_e('Choose Import Method', 'chatbliss'); ?>
                </h3>
            </div>
            <div class="chatbliss-card-body">
                <!-- Import Options Grid -->
                <div class="chatbliss-import-options">
                    <!-- WordPress Import Option -->
                    <button type="button" id="chatbliss-open-content-selector" class="chatbliss-import-box chatbliss-import-wordpress" data-option="wordpress">
                        <div class="chatbliss-import-icon">
                            <span class="dashicons dashicons-wordpress"></span>
                        </div>
                        <div class="chatbliss-import-content">
                            <h4><?php esc_html_e('WordPress Content', 'chatbliss'); ?></h4>
                            <p><?php esc_html_e('Import specific posts and pages to your knowledge base.', 'chatbliss'); ?></p>
                        </div>
                        <div class="chatbliss-recommended-tag"><?php esc_html_e('Recommended', 'chatbliss'); ?></div>
                    </button>

                    <!-- Sitemap Import Option -->
                    <button type="button" class="chatbliss-import-box" data-option="sitemap" data-placeholder="<?php esc_attr_e('Enter sitemap URL here', 'chatbliss'); ?>" data-type="sitemap">
                        <div class="chatbliss-import-icon">
                            <span class="dashicons dashicons-admin-site-alt"></span>
                        </div>
                        <div class="chatbliss-import-content">
                            <h4><?php esc_html_e('Sitemap Import', 'chatbliss'); ?></h4>
                            <p><?php esc_html_e('Use a content-specific sub-sitemap, not the sitemap index.', 'chatbliss'); ?></p>
                        </div>
                    </button>

                    <!-- Direct URL Import Option -->
                    <button type="button" class="chatbliss-import-box" data-option="url" data-placeholder="<?php esc_attr_e('Enter webpage URL here', 'chatbliss'); ?>" data-type="url">
                        <div class="chatbliss-import-icon">
                            <span class="dashicons dashicons-admin-links"></span>
                        </div>
                        <div class="chatbliss-import-content">
                            <h4><?php esc_html_e('Direct URL', 'chatbliss'); ?></h4>
                            <p><?php esc_html_e('Import content from any webpage.', 'chatbliss'); ?></p>
                        </div>
                    </button>

                    <!-- Direct Content Import Option -->
                    <button type="button" class="chatbliss-import-box" data-option="content" data-type="content">
                        <div class="chatbliss-import-icon">
                            <span class="dashicons dashicons-editor-paste-text"></span>
                        </div>
                        <div class="chatbliss-import-content">
                            <h4><?php esc_html_e('Direct Content', 'chatbliss'); ?></h4>
                            <p><?php esc_html_e('Submit content to be vectorized.', 'chatbliss'); ?></p>
                        </div>
                    </button>

                    <!-- PDF Import Option (URL) -->
                    <button type="button" class="chatbliss-import-box" data-option="pdf-url" data-placeholder="<?php esc_attr_e('Enter PDF URL here', 'chatbliss'); ?>" data-type="pdf">
                        <div class="chatbliss-import-icon">
                            <span class="dashicons dashicons-media-document"></span>
                        </div>
                        <div class="chatbliss-import-content">
                            <h4><?php esc_html_e('PDF Import', 'chatbliss'); ?></h4>
                            <p><?php esc_html_e('Import knowledge from PDF URL.', 'chatbliss'); ?></p>
                        </div>
                    </button>

                    <!-- PDF File Upload Option -->
                    <button type="button" class="chatbliss-import-box" data-option="pdf-upload" data-type="pdf-upload">
                        <div class="chatbliss-import-icon">
                            <span class="dashicons dashicons-upload"></span>
                        </div>
                        <div class="chatbliss-import-content">
                            <h4><?php esc_html_e('PDF Upload', 'chatbliss'); ?></h4>
                            <p><?php esc_html_e('Upload a PDF file from your computer.', 'chatbliss'); ?></p>
                        </div>
                    </button>
                </div>

                <!-- Detected Sitemaps Section (hidden by default, shown when Sitemap Import is clicked) -->
                <div id="chatbliss-detected-sitemaps" class="chatbliss-detected-sitemaps" style="display: none;">
                    <div class="chatbliss-sitemaps-header">
                        <h4>
                            <span class="dashicons dashicons-admin-site-alt"></span>
                            <?php esc_html_e('Detected Sitemaps', 'chatbliss'); ?>
                        </h4>
                        <button type="button" id="chatbliss-refresh-sitemaps" class="chatbliss-btn chatbliss-btn-ghost chatbliss-btn-sm" title="<?php esc_attr_e('Refresh', 'chatbliss'); ?>">
                            <span class="dashicons dashicons-update"></span>
                        </button>
                    </div>
                    <div id="chatbliss-sitemaps-list" class="chatbliss-sitemaps-list">
                        <!-- Sitemaps will be loaded here via AJAX -->
                    </div>
                    <input type="hidden" id="chatbliss-detect-sitemaps-nonce" value="<?php echo wp_create_nonce('chatbliss_detect_sitemaps_nonce'); ?>">
                    <?php if ($multibot_active && $current_bot_id !== 'default') : ?>
                        <input type="hidden" id="chatbliss-sitemap-bot-id" value="<?php echo esc_attr($current_bot_id); ?>">
                    <?php endif; ?>
                </div>

                <!-- No Sitemaps Found Message (hidden by default) -->
                <div id="chatbliss-no-sitemaps" class="chatbliss-no-sitemaps" style="display: none;">
                    <span class="dashicons dashicons-info"></span>
                    <p>
                        <?php esc_html_e('No sitemaps detected. You can manually enter a sitemap URL using the input field above.', 'chatbliss'); ?>
                    </p>
                </div>

                <!-- Sitemaps Loading State (hidden by default) -->
                <div id="chatbliss-sitemaps-loading" class="chatbliss-sitemaps-loading" style="display: none;">
                    <span class="dashicons dashicons-update spin"></span>
                    <p><?php esc_html_e('Detecting sitemaps...', 'chatbliss'); ?></p>
                </div>

                <!-- Input Areas for URL and Content -->
                <?php if (!$is_processing) : ?>
                <div class="chatbliss-import-input-area" id="chatbliss-url-input-area" style="display: none; margin-top: 20px;">
                    <form id="chatbliss-url-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php?action=chatbliss_submit_sitemap')); ?>">
                        <?php wp_nonce_field('chatbliss_submit_sitemap_action', 'chatbliss_submit_sitemap_nonce'); ?>
                        <input type="hidden" name="import_type" id="import_type" value="url">
                        <?php if ($multibot_active && $current_bot_id !== 'default') : ?>
                            <input type="hidden" name="bot_id" value="<?php echo esc_attr($current_bot_id); ?>">
                        <?php endif; ?>
                        <div style="display: flex; gap: 10px;">
                            <input type="url" name="sitemap_url" id="sitemap_url" class="chatbliss-input" placeholder="<?php esc_attr_e('Enter URL here', 'chatbliss'); ?>" required style="flex: 1;" />
                            <button type="submit" name="submit_sitemap" class="chatbliss-btn chatbliss-btn-primary">
                                <?php esc_html_e('Import', 'chatbliss'); ?>
                            </button>
                        </div>
                        <p class="chatbliss-field-description" id="url-description-text"></p>
                    </form>
                </div>

                <div class="chatbliss-import-input-area" id="chatbliss-content-input-area" style="display: none; margin-top: 20px;">
                    <form id="chatbliss-content-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php?action=chatbliss_submit_content')); ?>">
                        <?php wp_nonce_field('chatbliss_submit_content_action', 'chatbliss_submit_content_nonce'); ?>
                        <?php if ($multibot_active && $current_bot_id !== 'default') : ?>
                            <input type="hidden" name="bot_id" value="<?php echo esc_attr($current_bot_id); ?>">
                        <?php endif; ?>
                        <div class="chatbliss-field">
                            <textarea name="article_content" id="article_content" class="chatbliss-textarea" placeholder="<?php esc_attr_e('Enter your content here...', 'chatbliss'); ?>" required rows="6"></textarea>
                        </div>
                        <div class="chatbliss-field">
                            <input type="url" name="article_url" id="article_url" class="chatbliss-input" placeholder="<?php esc_attr_e('Enter source URL (Optional)', 'chatbliss'); ?>">
                            <div style="margin-top: 8px; display: flex; align-items: center; gap: 8px;">
                                <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--chatbliss-text-secondary); cursor: pointer;">
                                    <input type="checkbox" id="chatbliss-unique-url-toggle" style="margin: 0;">
                                    <?php esc_html_e('Generate unique URL for duplicate content', 'chatbliss'); ?>
                                </label>
                                <button type="button" id="chatbliss-generate-unique-url" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm" style="display: none;">
                                    <span class="dashicons dashicons-randomize" style="font-size: 14px; margin-top: 2px;"></span>
                                    <?php esc_html_e('Generate Unique', 'chatbliss'); ?>
                                </button>
                            </div>
                            <p class="chatbliss-field-description">
                                <?php esc_html_e('Enable this option to submit multiple entries with the same base URL. A unique reference will be appended.', 'chatbliss'); ?>
                            </p>
                        </div>
                        <button type="submit" name="submit_content" class="chatbliss-btn chatbliss-btn-primary">
                            <?php esc_html_e('Import Content', 'chatbliss'); ?>
                        </button>
                    </form>
                </div>

                <div class="chatbliss-import-input-area" id="chatbliss-pdf-upload-area" style="display: none; margin-top: 20px;">
                    <form id="chatbliss-pdf-upload-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php?action=chatbliss_submit_pdf_file')); ?>" enctype="multipart/form-data">
                        <?php wp_nonce_field('chatbliss_submit_pdf_file_action', 'chatbliss_submit_pdf_file_nonce'); ?>
                        <?php if ($multibot_active && $current_bot_id !== 'default') : ?>
                            <input type="hidden" name="bot_id" value="<?php echo esc_attr($current_bot_id); ?>">
                        <?php endif; ?>
                        <div class="chatbliss-field">
                            <input type="file" name="pdf_file" id="chatbliss-pdf-file-input" accept=".pdf" required>
                        </div>
                        <p class="chatbliss-field-description">
                            <?php esc_html_e('Select a PDF file from your computer to import into the knowledge base. Maximum file size depends on your server settings.', 'chatbliss'); ?>
                        </p>
                        <button type="submit" name="submit_pdf_file" class="chatbliss-btn chatbliss-btn-primary">
                            <?php esc_html_e('Import PDF', 'chatbliss'); ?>
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Processing Status Cards (legacy - kept for reference)
 * Note: Processing status is now rendered globally via chatbliss_render_global_processing_status()
 */
function chatbliss_render_processing_status($page_data, $knowledge_manager) {
    extract($page_data);

    // PDF Processing Status
    if ($pdf_status && $pdf_status['status'] === 'processing') : ?>
        <div class="chatbliss-card" style="margin-top: 20px;">
            <div class="chatbliss-card-header" style="background: var(--chatbliss-primary-light);">
                <h3 class="chatbliss-card-title"><?php esc_html_e('PDF Processing Status', 'chatbliss'); ?></h3>
                <div style="display: flex; gap: 10px;">
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php?action=chatbliss_stop_processing')); ?>">
                        <?php wp_nonce_field('chatbliss_stop_processing_action', 'chatbliss_stop_processing_nonce'); ?>
                        <button type="submit" name="stop_processing" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm">
                            <?php esc_html_e('Stop Processing', 'chatbliss'); ?>
                        </button>
                    </form>
                    <button type="button" class="chatbliss-btn chatbliss-btn-primary chatbliss-btn-sm chatbliss-manual-batch-btn" data-process-type="pdf" data-url="<?php echo esc_attr(get_transient('chatbliss_last_pdf_url')); ?>">
                        <?php esc_html_e('Process Batch', 'chatbliss'); ?>
                    </button>
                </div>
            </div>
            <div class="chatbliss-card-body">
                <div class="chatbliss-progress-bar" style="height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden; margin-bottom: 15px;">
                    <div class="chatbliss-progress-fill" style="height: 100%; background: var(--chatbliss-primary); width: <?php echo esc_attr($pdf_status['percentage']); ?>%; transition: width 0.3s;"></div>
                </div>
                <p><?php printf(esc_html__('Progress: %1$d of %2$d pages (%3$d%%)', 'chatbliss'), absint($pdf_status['processed_pages']), absint($pdf_status['total_pages']), absint($pdf_status['percentage'])); ?></p>
                <?php if (!empty($pdf_status['failed_pages']) && $pdf_status['failed_pages'] > 0) : ?>
                    <p><strong><?php esc_html_e('Failed pages:', 'chatbliss'); ?></strong> <?php echo esc_html($pdf_status['failed_pages']); ?></p>
                <?php endif; ?>
                <p><strong><?php esc_html_e('Last update:', 'chatbliss'); ?></strong> <?php echo esc_html($pdf_status['last_update']); ?></p>
            </div>
        </div>
    <?php endif;

    // Sitemap Processing Status
    if ($sitemap_status && $sitemap_status['status'] === 'processing') : ?>
        <div class="chatbliss-card" style="margin-top: 20px;">
            <div class="chatbliss-card-header" style="background: var(--chatbliss-primary-light);">
                <h3 class="chatbliss-card-title"><?php esc_html_e('Sitemap Processing Status', 'chatbliss'); ?></h3>
                <div style="display: flex; gap: 10px;">
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php?action=chatbliss_stop_processing')); ?>">
                        <?php wp_nonce_field('chatbliss_stop_processing_action', 'chatbliss_stop_processing_nonce'); ?>
                        <button type="submit" name="stop_processing" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm">
                            <?php esc_html_e('Stop Processing', 'chatbliss'); ?>
                        </button>
                    </form>
                    <button type="button" class="chatbliss-btn chatbliss-btn-primary chatbliss-btn-sm chatbliss-manual-batch-btn" data-process-type="sitemap" data-url="<?php echo esc_attr(get_transient('chatbliss_last_sitemap_url')); ?>">
                        <?php esc_html_e('Process Batch', 'chatbliss'); ?>
                    </button>
                </div>
            </div>
            <div class="chatbliss-card-body">
                <div class="chatbliss-progress-bar" style="height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden; margin-bottom: 15px;">
                    <div class="chatbliss-progress-fill" style="height: 100%; background: var(--chatbliss-primary); width: <?php echo esc_attr($sitemap_status['percentage']); ?>%; transition: width 0.3s;"></div>
                </div>
                <p><?php printf(esc_html__('Progress: %1$d of %2$d URLs (%3$d%%)', 'chatbliss'), absint($sitemap_status['processed_urls']), absint($sitemap_status['total_urls']), absint($sitemap_status['percentage'])); ?></p>
                <?php if (!empty($sitemap_status['failed_urls']) && $sitemap_status['failed_urls'] > 0) : ?>
                    <p><strong><?php esc_html_e('Failed URLs:', 'chatbliss'); ?></strong> <?php echo esc_html($sitemap_status['failed_urls']); ?></p>
                <?php endif; ?>
                <p><strong><?php esc_html_e('Last update:', 'chatbliss'); ?></strong> <?php echo esc_html($sitemap_status['last_update']); ?></p>
            </div>
        </div>
    <?php endif;

    // Completed status cards
    echo $knowledge_manager->chatbliss_render_completed_status_cards();
}

/**
 * Render Knowledge Base Section (table)
 */
function chatbliss_render_knowledge_base_section($admin_instance, $knowledge_manager, $page_data) {
    extract($page_data);

    // Group prompts by source_url for chunked content display
    $grouped_prompts = array();

    if ($prompts) {
        foreach ($prompts as $prompt) {
            $source_url = $prompt->source_url ?? '';

            // Check if chunk metadata exists on the record itself (Pinecone)
            if (isset($prompt->chunk_index) && $prompt->chunk_index !== null) {
                // Pinecone: metadata is already on the record object
                $prompt->chunk_metadata = array(
                    'chunk_index' => intval($prompt->chunk_index),
                    'total_chunks' => isset($prompt->total_chunks) ? intval($prompt->total_chunks) : null,
                    'is_chunked' => isset($prompt->is_chunked) ? (bool) $prompt->is_chunked : true
                );
                $prompt->display_content = $prompt->article_content; // Pinecone content is already clean
            } else {
                // WordPress: Parse chunk metadata from JSON prefix in article_content
                if (class_exists('ChatBliss_Chunker')) {
                    $chunk_meta = ChatBliss_Chunker::parse_stored_chunk($prompt->article_content);
                    $prompt->chunk_metadata = $chunk_meta['metadata'];
                    $prompt->display_content = $chunk_meta['text']; // Store clean content without JSON prefix
                } else {
                    $prompt->chunk_metadata = array();
                    $prompt->display_content = $prompt->article_content;
                }
            }

            if (!empty($source_url)) {
                if (!isset($grouped_prompts[$source_url])) {
                    $grouped_prompts[$source_url] = array();
                }
                $grouped_prompts[$source_url][] = $prompt;
            } else {
                // Use a unique key for ungrouped prompts
                $grouped_prompts['_ungrouped_' . $prompt->id] = array($prompt);
            }
        }

        // Sort each group by chunk_index from metadata
        foreach ($grouped_prompts as $source_url => &$group) {
            usort($group, function($a, $b) {
                $index_a = isset($a->chunk_metadata['chunk_index']) ? intval($a->chunk_metadata['chunk_index']) : 0;
                $index_b = isset($b->chunk_metadata['chunk_index']) ? intval($b->chunk_metadata['chunk_index']) : 0;
                return $index_a - $index_b;
            });
        }
        unset($group); // Break reference
    }
    $display_index = 0;
    ?>
    <div id="knowledge-base" class="chatbliss-section">
        <div class="chatbliss-content-header">
            <h1 class="chatbliss-content-title"><?php esc_html_e('Knowledge Base', 'chatbliss'); ?></h1>
            <p class="chatbliss-content-subtitle"><?php esc_html_e('View and manage your imported knowledge entries.', 'chatbliss'); ?></p>
        </div>

        <?php if (!empty($use_vectorstore)) : ?>
        <div class="chatbliss-notice chatbliss-notice-info" style="margin-bottom: 20px;">
            <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <span><strong><?php esc_html_e('OpenAI Vector Store is Active', 'chatbliss'); ?></strong> - <?php esc_html_e('Your chatbot is using OpenAI\'s hosted Vector Store for knowledge retrieval. The entries below are stored locally and are not being searched. To use this local database, disable Vector Store in the Integrations settings.', 'chatbliss'); ?></span>
        </div>
        <?php endif; ?>

        <div class="chatbliss-card">
            <div class="chatbliss-card-header">
                <h3 class="chatbliss-card-title">
                    <?php esc_html_e('Knowledge Entries', 'chatbliss'); ?>
                    <span id="chatbliss-entry-count" style="font-weight: normal; color: var(--chatbliss-text-secondary);">(<?php echo esc_html($total_records); ?>)</span>
                    <?php if (!empty($use_vectorstore)) : ?>
                        <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 500; margin-left: 8px; background: #fff3e0; color: #e65100;">
                            <span class="dashicons dashicons-database" style="font-size: 14px;"></span>
                            <?php esc_html_e('Not in use', 'chatbliss'); ?>
                        </span>
                    <?php elseif ($use_pinecone) : ?>
                        <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 500; margin-left: 8px; background: #e3f2fd; color: #1976d2;">
                            <span class="dashicons dashicons-cloud" style="font-size: 14px;"></span>
                            <?php esc_html_e('Pinecone', 'chatbliss'); ?>
                        </span>
                    <?php else : ?>
                        <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 500; margin-left: 8px; background: #f3e5f5; color: #7b1fa2;">
                            <span class="dashicons dashicons-database-view" style="font-size: 14px;"></span>
                            <?php esc_html_e('WordPress DB', 'chatbliss'); ?>
                        </span>
                    <?php endif; ?>
                </h3>
                <div class="chatbliss-kb-header-controls">
                    <form method="get" id="knowledge-search" class="chatbliss-kb-search-form">
                        <?php wp_nonce_field('chatbliss_prompts_search_nonce'); ?>
                        <input type="hidden" name="page" value="chatbliss-prompts" />
                        <?php if ($multibot_active && !empty($current_bot_id) && $current_bot_id !== 'default') : ?>
                            <input type="hidden" name="bot_id" value="<?php echo esc_attr($current_bot_id); ?>" />
                        <?php endif; ?>
                        <input type="text" name="search" class="chatbliss-input chatbliss-input-sm chatbliss-kb-search-input" placeholder="<?php esc_attr_e('Search...', 'chatbliss'); ?>" value="<?php echo esc_attr($search_query); ?>" />
                        <select name="content_type" class="chatbliss-select chatbliss-kb-type-filter" onchange="this.form.submit()">
                            <option value=""><?php esc_html_e('All Types', 'chatbliss'); ?></option>
                            <?php
                            $post_types = get_post_types(array('public' => true), 'objects');
                            foreach ($post_types as $post_type) {
                                echo '<option value="' . esc_attr($post_type->name) . '" ' . selected($content_type_filter, $post_type->name, false) . '>' . esc_html($post_type->label) . '</option>';
                            }
                            ?>
                            <option value="pdf" <?php selected($content_type_filter, 'pdf'); ?>><?php esc_html_e('PDFs', 'chatbliss'); ?></option>
                            <option value="url" <?php selected($content_type_filter, 'url'); ?>><?php esc_html_e('URLs', 'chatbliss'); ?></option>
                        </select>
                    </form>
                    <!-- Delete Button Container - transforms between Delete All and Delete Selected -->
                    <div class="chatbliss-delete-container" id="chatbliss-delete-container">
                        <!-- Delete All Form (shown when nothing selected) -->
                        <?php
                        // Build confirm message and button text based on active filter
                        $delete_all_label = __('Delete All', 'chatbliss');
                        $delete_all_confirm = __('Are you sure you want to delete all knowledge?', 'chatbliss');
                        if (!empty($content_type_filter)) {
                            $filter_display = $content_type_filter;
                            // Try to get a human-readable label
                            $pt_obj = get_post_type_object($content_type_filter);
                            if ($pt_obj) {
                                $filter_display = $pt_obj->label;
                            } elseif ($content_type_filter === 'pdf') {
                                $filter_display = 'PDFs';
                            } elseif ($content_type_filter === 'url') {
                                $filter_display = 'URLs';
                            }
                            /* translators: %s: content type label (e.g. "Pages", "PDFs") */
                            $delete_all_label = sprintf(__('Delete All %s', 'chatbliss'), $filter_display);
                            /* translators: %s: content type label */
                            $delete_all_confirm = sprintf(__('Are you sure you want to delete all %s from the knowledge base?', 'chatbliss'), $filter_display);
                        }
                        ?>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php?action=chatbliss_delete_all_prompts')); ?>" id="chatbliss-delete-all-form" onsubmit="return confirm('<?php echo esc_attr($delete_all_confirm); ?>');">
                            <?php wp_nonce_field('chatbliss_delete_all_prompts_action', 'chatbliss_delete_all_prompts_nonce'); ?>
                            <input type="hidden" name="data_source" value="<?php echo esc_attr($data_source); ?>" />
                            <input type="hidden" name="bot_id" value="<?php echo esc_attr($current_bot_id); ?>" />
                            <?php if (!empty($content_type_filter)) : ?>
                                <input type="hidden" name="content_type_filter" value="<?php echo esc_attr($content_type_filter); ?>" />
                            <?php endif; ?>
                            <button type="submit" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm" style="color: var(--chatbliss-error);">
                                <span class="dashicons dashicons-trash" style="font-size: 14px;"></span>
                                <?php echo esc_html($delete_all_label); ?>
                            </button>
                        </form>
                        <!-- Delete Selected Button (shown when items selected) -->
                        <button type="button"
                                class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm chatbliss-bulk-delete"
                                id="chatbliss-delete-selected-entries"
                                style="display: none; color: var(--chatbliss-error);"
                                data-nonce="<?php echo wp_create_nonce('chatbliss_bulk_delete_knowledge_nonce'); ?>"
                                data-bot-id="<?php echo esc_attr($current_bot_id); ?>"
                                data-data-source="<?php echo esc_attr($data_source); ?>">
                            <span class="dashicons dashicons-trash" style="font-size: 14px;"></span>
                            <span class="chatbliss-bulk-delete-text"><?php esc_html_e('Delete Selected', 'chatbliss'); ?></span>
                            <span class="chatbliss-selected-count" id="chatbliss-selected-entry-count"></span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="chatbliss-card-body" style="padding: 0;">
                <?php if ($use_pinecone) : ?>
                    <div class="chatbliss-notice chatbliss-notice-info chatbliss-pinecone-notice" style="margin: 16px; border-radius: var(--chatbliss-radius-md); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <span><?php esc_html_e('Changes may take up to 60 seconds to process in Pinecone. Click "Refresh Entries" to see updates.', 'chatbliss'); ?></span>
                        </div>
                        <button type="button" id="chatbliss-refresh-pinecone-entries" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm">
                            <span class="dashicons dashicons-update"></span>
                            <?php esc_html_e('Refresh Entries', 'chatbliss'); ?>
                        </button>
                    </div>
                <?php endif; ?>

                <div class="chatbliss-table-wrapper" style="overflow-x: auto;">
                    <table class="chatbliss-records-table" id="chatbliss-records-table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid var(--chatbliss-card-border);">
                                <th style="padding: 12px 16px; width: 40px; text-align: center;">
                                    <input type="checkbox" id="chatbliss-select-all-entries" class="chatbliss-entry-checkbox-all" title="<?php esc_attr_e('Select All', 'chatbliss'); ?>">
                                </th>
                                <th style="padding: 12px 16px; text-align: left; font-weight: 600; color: var(--chatbliss-text-secondary); font-size: 12px; text-transform: uppercase;"><?php esc_html_e('ID', 'chatbliss'); ?></th>
                                <th style="padding: 12px 16px; text-align: left; font-weight: 600; color: var(--chatbliss-text-secondary); font-size: 12px; text-transform: uppercase;"><?php esc_html_e('Content', 'chatbliss'); ?></th>
                                <th style="padding: 12px 16px; text-align: left; font-weight: 600; color: var(--chatbliss-text-secondary); font-size: 12px; text-transform: uppercase;"><?php esc_html_e('Source', 'chatbliss'); ?></th>
                                <th style="padding: 12px 16px; text-align: left; font-weight: 600; color: var(--chatbliss-text-secondary); font-size: 12px; text-transform: uppercase;"><?php esc_html_e('Actions', 'chatbliss'); ?></th>
                            </tr>
                        </thead>
                        <tbody id="chatbliss-entries-tbody">
                            <?php if (empty($grouped_prompts)) : ?>
                                <tr>
                                    <td colspan="5" style="padding: 40px; text-align: center; color: var(--chatbliss-text-muted);">
                                        <?php esc_html_e('No knowledge entries found. Use the Import Options to add content.', 'chatbliss'); ?>
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php
                                // Display grouped prompts
                                foreach ($grouped_prompts as $source_url => $group) :
                                    $chunk_count = count($group);
                                    $first_prompt = $group[0];
                                    $display_index++;

                                    if ($chunk_count > 1) :
                                        // Multiple chunks - show grouped row with expand button
                                        $group_id = 'group-' . md5($source_url);
                                ?>
                                        <tr id="prompt-<?php echo esc_attr($first_prompt->id); ?>"
                                            class="chatbliss-chunk-group-header"
                                            data-source="<?php echo esc_attr($data_source); ?>"
                                            data-group-id="<?php echo esc_attr($group_id); ?>"
                                            style="border-bottom: 1px solid var(--chatbliss-card-border); <?php if ($data_source === 'pinecone') echo 'background: rgba(33, 150, 243, 0.02);'; ?>">
                                            <td style="padding: 12px 16px; text-align: center;">
                                                <input type="checkbox"
                                                       class="chatbliss-entry-checkbox"
                                                       data-entry-id="<?php echo esc_attr($first_prompt->id); ?>"
                                                       data-source="<?php echo esc_attr($data_source); ?>"
                                                       data-source-url="<?php echo esc_attr($source_url); ?>"
                                                       data-is-group="true"
                                                       data-chunk-count="<?php echo esc_attr($chunk_count); ?>">
                                            </td>
                                            <td style="padding: 12px 16px; font-size: 13px;">
                                                <?php if ($data_source === 'pinecone') : ?>
                                                    <?php echo esc_html($display_index + (($current_page - 1) * $per_page)); ?>
                                                <?php else : ?>
                                                    <?php echo esc_html($first_prompt->id); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td class="chatbliss-content-cell" style="padding: 12px 16px; font-size: 13px;">
                                                <div class="chatbliss-chunk-group-info">
                                                    <button type="button" class="chatbliss-chunk-toggle" data-group-id="<?php echo esc_attr($group_id); ?>">
                                                        <span class="dashicons dashicons-arrow-right-alt2"></span>
                                                    </button>
                                                    <span class="chatbliss-chunk-badge"><?php echo esc_html($chunk_count); ?> <?php esc_html_e('chunks', 'chatbliss'); ?></span>
                                                    <span class="chatbliss-chunk-preview">
                                                        <?php
                                                        $parent_content = isset($first_prompt->display_content) ? $first_prompt->display_content : $first_prompt->article_content;
                                                        $content_preview = mb_substr($parent_content, 0, 100);
                                                        echo esc_html($content_preview . '...');
                                                        ?>
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="chatbliss-url-cell" style="padding: 12px 16px; font-size: 13px;">
                                                <?php if (!empty($source_url) && strpos($source_url, 'chatbliss://') !== 0 && strpos($source_url, '_ungrouped_') !== 0) : ?>
                                                    <a href="<?php echo esc_url($source_url); ?>" target="_blank" style="color: var(--chatbliss-primary); text-decoration: none;">
                                                        <span class="dashicons dashicons-external" style="font-size: 14px;"></span>
                                                        <?php esc_html_e('View Source', 'chatbliss'); ?>
                                                    </a>
                                                <?php else : ?>
                                                    <span style="color: var(--chatbliss-text-muted);"><?php esc_html_e('Manual Content', 'chatbliss'); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="chatbliss-actions-cell" style="padding: 12px 16px; white-space: nowrap;">
                                                <?php if ($data_source !== 'pinecone') : ?>
                                                <button type="button"
                                                        class="chatbliss-btn chatbliss-btn-ghost chatbliss-btn-sm chatbliss-edit-entry-btn"
                                                        data-source-url="<?php echo esc_attr($source_url); ?>"
                                                        data-entry-id="<?php echo esc_attr($first_prompt->id); ?>"
                                                        data-data-source="<?php echo esc_attr($data_source); ?>"
                                                        data-bot-id="<?php echo esc_attr($current_bot_id); ?>"
                                                        data-nonce="<?php echo wp_create_nonce('chatbliss_edit_entry_nonce'); ?>"
                                                        title="<?php esc_attr_e('Edit content', 'chatbliss'); ?>">
                                                    <span class="dashicons dashicons-edit" style="font-size: 14px;"></span>
                                                </button>
                                                <?php endif; ?>
                                                <button type="button"
                                                        class="chatbliss-btn chatbliss-btn-ghost chatbliss-btn-sm delete-button-group"
                                                        data-source-url="<?php echo esc_attr($source_url); ?>"
                                                        data-chunk-count="<?php echo esc_attr($chunk_count); ?>"
                                                        data-data-source="<?php echo esc_attr($data_source); ?>"
                                                        data-bot-id="<?php echo esc_attr($current_bot_id); ?>"
                                                        data-nonce="<?php echo wp_create_nonce('chatbliss_delete_chunks_nonce'); ?>"
                                                        style="color: var(--chatbliss-error);"
                                                        title="<?php esc_attr_e('Delete all chunks', 'chatbliss'); ?>">
                                                    <span class="dashicons dashicons-trash" style="font-size: 14px;"></span>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php
                                        // Render hidden chunk rows
                                        foreach ($group as $chunk_index => $prompt) :
                                            $meta_chunk_index = isset($prompt->chunk_metadata['chunk_index']) ? intval($prompt->chunk_metadata['chunk_index']) : $chunk_index;
                                            $meta_total_chunks = isset($prompt->chunk_metadata['total_chunks']) ? intval($prompt->chunk_metadata['total_chunks']) : $chunk_count;
                                            $content = isset($prompt->display_content) ? $prompt->display_content : $prompt->article_content;
                                            $preview_length = 150;
                                            $content_preview = mb_strlen($content) > $preview_length
                                                ? mb_substr($content, 0, $preview_length) . '...'
                                                : $content;
                                        ?>
                                        <tr id="prompt-<?php echo esc_attr($prompt->id); ?>"
                                            class="chatbliss-chunk-row <?php echo esc_attr($group_id); ?>"
                                            data-source="<?php echo esc_attr($data_source); ?>"
                                            style="display: none; background: #f8f9fa; border-bottom: 1px solid var(--chatbliss-card-border);">
                                            <td style="padding: 12px 16px; text-align: center;">
                                                <!-- Checkbox placeholder for chunk rows -->
                                            </td>
                                            <td style="padding: 12px 16px 12px 30px; font-size: 13px;">
                                                <!-- Hidden ID column for chunks -->
                                            </td>
                                            <td class="chatbliss-content-cell" style="padding: 12px 16px; font-size: 13px;">
                                                <div class="chatbliss-accordion-wrapper">
                                                    <div class="chatbliss-content-preview">
                                                        <span class="chatbliss-chunk-indicator" style="margin-right: 10px; color: var(--chatbliss-text-secondary); font-size: 12px;">
                                                            <?php printf(esc_html__('Chunk %d of %d', 'chatbliss'), $meta_chunk_index + 1, $meta_total_chunks); ?>
                                                        </span>
                                                        <span class="preview-text"><?php echo esc_html($content_preview); ?></span>
                                                        <?php if (mb_strlen($content) > $preview_length) : ?>
                                                            <button class="chatbliss-expand-toggle" type="button">
                                                                <span class="dashicons dashicons-arrow-down-alt2"></span>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="chatbliss-content-full" style="display: none;">
                                                        <div class="content-view">
                                                            <?php
                                                            if (preg_match('/[\x{0590}-\x{05FF}]/u', $content)) {
                                                                echo '<div dir="rtl" lang="he" class="rtl-content">';
                                                                echo wp_kses_post(wpautop($content));
                                                                echo '</div>';
                                                            } else {
                                                                echo wp_kses_post(wpautop($content));
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="chatbliss-url-cell" style="padding: 12px 16px; font-size: 13px;">
                                                <span class="chatbliss-chunk-label" style="color: var(--chatbliss-text-muted);"><?php esc_html_e('Same as parent', 'chatbliss'); ?></span>
                                            </td>
                                            <td class="chatbliss-actions-cell" style="padding: 12px 16px;">
                                                <span class="chatbliss-chunk-label" style="color: var(--chatbliss-text-muted);"><?php esc_html_e('Managed by group', 'chatbliss'); ?></span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else :
                                        // Single entry - display normally with accordion
                                        $prompt = $first_prompt;
                                        $content = isset($prompt->display_content) ? $prompt->display_content : $prompt->article_content;
                                        $preview_length = 150;
                                        $content_preview = mb_strlen($content) > $preview_length
                                            ? mb_substr($content, 0, $preview_length) . '...'
                                            : $content;
                                    ?>
                                    <tr id="prompt-<?php echo esc_attr($prompt->id); ?>"
                                        data-source="<?php echo esc_attr($data_source); ?>"
                                        style="border-bottom: 1px solid var(--chatbliss-card-border); <?php if ($data_source === 'pinecone') echo 'background: rgba(33, 150, 243, 0.02);'; ?>">
                                        <td style="padding: 12px 16px; text-align: center;">
                                            <input type="checkbox"
                                                   class="chatbliss-entry-checkbox"
                                                   data-entry-id="<?php echo esc_attr($prompt->id); ?>"
                                                   data-source="<?php echo esc_attr($data_source); ?>"
                                                   data-source-url="<?php echo esc_attr($source_url); ?>"
                                                   data-is-group="false">
                                        </td>
                                        <td style="padding: 12px 16px; font-size: 13px;">
                                            <?php if ($data_source === 'pinecone') : ?>
                                                <?php echo esc_html($display_index + (($current_page - 1) * $per_page)); ?>
                                            <?php else : ?>
                                                <?php echo esc_html($prompt->id); ?>
                                            <?php endif; ?>
                                        </td>
                                        <td class="chatbliss-content-cell" style="padding: 12px 16px; font-size: 13px;">
                                            <div class="chatbliss-accordion-wrapper">
                                                <div class="chatbliss-content-preview">
                                                    <span class="preview-text"><?php echo esc_html($content_preview); ?></span>
                                                    <?php if (mb_strlen($content) > $preview_length) : ?>
                                                        <button class="chatbliss-expand-toggle" type="button">
                                                            <span class="dashicons dashicons-arrow-down-alt2"></span>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="chatbliss-content-full" style="display: none;">
                                                    <div class="content-view">
                                                        <?php
                                                        if (preg_match('/[\x{0590}-\x{05FF}]/u', $content)) {
                                                            echo '<div dir="rtl" lang="he" class="rtl-content">';
                                                            echo wp_kses_post(wpautop($content));
                                                            echo '</div>';
                                                        } else {
                                                            echo wp_kses_post(wpautop($content));
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="chatbliss-url-cell" style="padding: 12px 16px; font-size: 13px;">
                                            <?php
                                            $actual_source = $source_url;
                                            if (strpos($source_url, '_ungrouped_') === 0) {
                                                $actual_source = $prompt->source_url ?? '';
                                            }
                                            if (!empty($actual_source) && strpos($actual_source, 'chatbliss://') !== 0) : ?>
                                                <a href="<?php echo esc_url($actual_source); ?>" target="_blank" style="color: var(--chatbliss-primary); text-decoration: none;">
                                                    <span class="dashicons dashicons-external" style="font-size: 14px;"></span>
                                                    <?php esc_html_e('View', 'chatbliss'); ?>
                                                </a>
                                            <?php else : ?>
                                                <span style="color: var(--chatbliss-text-muted);"><?php esc_html_e('Manual', 'chatbliss'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding: 12px 16px; white-space: nowrap;">
                                            <?php if ($data_source !== 'pinecone') : ?>
                                            <button type="button"
                                                    class="chatbliss-btn chatbliss-btn-ghost chatbliss-btn-sm chatbliss-edit-entry-btn"
                                                    data-source-url="<?php echo esc_attr($prompt->source_url ?? ''); ?>"
                                                    data-entry-id="<?php echo esc_attr($prompt->id); ?>"
                                                    data-data-source="<?php echo esc_attr($data_source); ?>"
                                                    data-bot-id="<?php echo esc_attr($current_bot_id); ?>"
                                                    data-nonce="<?php echo wp_create_nonce('chatbliss_edit_entry_nonce'); ?>"
                                                    title="<?php esc_attr_e('Edit content', 'chatbliss'); ?>">
                                                <span class="dashicons dashicons-edit" style="font-size: 14px;"></span>
                                            </button>
                                            <?php endif; ?>
                                            <?php if ($data_source === 'pinecone') : ?>
                                                <button type="button" class="chatbliss-btn chatbliss-btn-ghost chatbliss-btn-sm delete-button-ajax" data-vector-id="<?php echo esc_attr($prompt->id); ?>" data-bot-id="<?php echo esc_attr($current_bot_id); ?>" data-nonce="<?php echo wp_create_nonce('chatbliss_delete_pinecone_prompt_nonce'); ?>" style="color: var(--chatbliss-error);">
                                                    <span class="dashicons dashicons-trash" style="font-size: 14px;"></span>
                                                </button>
                                            <?php else : ?>
                                                <button type="button" class="chatbliss-btn chatbliss-btn-ghost chatbliss-btn-sm delete-button-wordpress" data-entry-id="<?php echo esc_attr($prompt->id); ?>" data-bot-id="<?php echo esc_attr($current_bot_id); ?>" data-nonce="<?php echo wp_create_nonce('chatbliss_delete_wordpress_prompt_nonce'); ?>" style="color: var(--chatbliss-error);">
                                                    <span class="dashicons dashicons-trash" style="font-size: 14px;"></span>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination wrapper - always present so JS can populate it after processing -->
                <div id="chatbliss-kb-pagination" class="chatbliss-kb-pagination-wrapper" style="<?php echo $total_pages > 1 ? 'padding: 16px; border-top: 1px solid var(--chatbliss-card-border); text-align: center;' : ''; ?>" data-current-page="<?php echo esc_attr($current_page); ?>" data-total-pages="<?php echo esc_attr($total_pages); ?>" data-search="<?php echo esc_attr($search_query); ?>" data-content-type="<?php echo esc_attr($content_type_filter); ?>">
                    <?php if ($total_pages > 1) : ?>
                    <div class="chatbliss-ajax-pagination" data-current-page="<?php echo esc_attr($current_page); ?>" data-total-pages="<?php echo esc_attr($total_pages); ?>">
                        <?php if ($current_page > 1) : ?>
                            <a href="#" class="chatbliss-page-link" data-page="<?php echo ($current_page - 1); ?>"><?php esc_html_e('&laquo; Previous', 'chatbliss'); ?></a>
                        <?php endif; ?>

                        <?php
                        $start_page = max(1, $current_page - 2);
                        $end_page = min($total_pages, $current_page + 2);

                        if ($start_page > 1) {
                            echo '<a href="#" class="chatbliss-page-link" data-page="1">1</a> ';
                            if ($start_page > 2) {
                                echo '<span class="chatbliss-page-dots">...</span> ';
                            }
                        }

                        for ($i = $start_page; $i <= $end_page; $i++) {
                            if ($i == $current_page) {
                                echo '<span class="chatbliss-page-current">' . $i . '</span> ';
                            } else {
                                echo '<a href="#" class="chatbliss-page-link" data-page="' . $i . '">' . $i . '</a> ';
                            }
                        }

                        if ($end_page < $total_pages) {
                            if ($end_page < $total_pages - 1) {
                                echo '<span class="chatbliss-page-dots">...</span> ';
                            }
                            echo '<a href="#" class="chatbliss-page-link" data-page="' . $total_pages . '">' . $total_pages . '</a> ';
                        }
                        ?>

                        <?php if ($current_page < $total_pages) : ?>
                            <a href="#" class="chatbliss-page-link" data-page="<?php echo ($current_page + 1); ?>"><?php esc_html_e('Next &raquo;', 'chatbliss'); ?></a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Auto-Sync Section
 */
function chatbliss_render_auto_sync_section($knowledge_manager) {
    ?>
    <div id="auto-sync" class="chatbliss-section">
        <div class="chatbliss-content-header">
            <h1 class="chatbliss-content-title"><?php esc_html_e('Auto-Sync Settings', 'chatbliss'); ?></h1>
            <p class="chatbliss-content-subtitle"><?php esc_html_e('Automatically sync WordPress content to your knowledge base when published or updated.', 'chatbliss'); ?></p>
        </div>

        <div class="chatbliss-card">
            <div class="chatbliss-card-body chatbliss-autosave-section">
                <div class="chatbliss-field">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                        <label class="chatbliss-toggle-switch">
                            <input type="checkbox" name="chatbliss_auto_sync_posts" class="chatbliss-autosave-field" value="1" data-nonce="<?php echo wp_create_nonce('chatbliss_prompts_setting_nonce'); ?>" <?php checked(get_option('chatbliss_auto_sync_posts', '0'), '1'); ?>>
                            <span class="chatbliss-toggle-slider"></span>
                        </label>
                        <span style="font-weight: 500;"><?php esc_html_e('Auto-sync Posts', 'chatbliss'); ?></span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <label class="chatbliss-toggle-switch">
                            <input type="checkbox" name="chatbliss_auto_sync_pages" class="chatbliss-autosave-field" value="1" data-nonce="<?php echo wp_create_nonce('chatbliss_prompts_setting_nonce'); ?>" <?php checked(get_option('chatbliss_auto_sync_pages', '0'), '1'); ?>>
                            <span class="chatbliss-toggle-slider"></span>
                        </label>
                        <span style="font-weight: 500;"><?php esc_html_e('Auto-sync Pages', 'chatbliss'); ?></span>
                    </div>
                </div>

                <div style="margin-top: 24px;">
                    <button id="chatbliss-custom-post-types-toggle" class="chatbliss-btn chatbliss-btn-secondary">
                        <?php esc_html_e('Advanced Custom Post Sync Settings', 'chatbliss'); ?>
                        <span style="margin-left: 5px;">▼</span>
                    </button>
                    <div id="chatbliss-custom-post-types-container" style="display: none; margin-top: 16px; padding: 16px; background: #f8fafc; border-radius: var(--chatbliss-radius-md);">
                        <h4 style="margin: 0 0 12px 0;"><?php esc_html_e('Sync Custom Post Types', 'chatbliss'); ?></h4>
                        <?php
                        $post_types = $knowledge_manager->chatbliss_get_public_post_types();
                        unset($post_types['post'], $post_types['page']);

                        if (!empty($post_types)) {
                            foreach ($post_types as $post_type => $label) {
                                $option_name = 'chatbliss_auto_sync_' . $post_type;
                                $is_enabled = get_option($option_name, '0');
                                ?>
                                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                                    <label class="chatbliss-toggle-switch">
                                        <input type="checkbox" name="<?php echo esc_attr($option_name); ?>" class="chatbliss-autosave-field" value="1" data-nonce="<?php echo wp_create_nonce('chatbliss_prompts_setting_nonce'); ?>" <?php checked($is_enabled, '1'); ?>>
                                        <span class="chatbliss-toggle-slider"></span>
                                    </label>
                                    <span><?php echo esc_html($label); ?> (<?php echo esc_html($post_type); ?>)</span>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<p style="color: var(--chatbliss-text-muted);">' . esc_html__('No custom post types found.', 'chatbliss') . '</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Chunking Section
 */
function chatbliss_render_chunking_section() {
    $chunking_settings = ChatBliss_Chunker::get_settings();
    $chunking_enabled = $chunking_settings['chunking_enabled'];
    $chunk_size = $chunking_settings['chunk_size'];
    ?>
    <div id="chunking" class="chatbliss-section">
        <div class="chatbliss-content-header">
            <h1 class="chatbliss-content-title"><?php esc_html_e('Content Chunking', 'chatbliss'); ?></h1>
            <p class="chatbliss-content-subtitle"><?php esc_html_e('Split large content into smaller segments for more accurate semantic search.', 'chatbliss'); ?></p>
        </div>

        <div class="chatbliss-card">
            <div class="chatbliss-card-body chatbliss-autosave-section">
                <div class="chatbliss-notice chatbliss-notice-info" style="margin-bottom: 20px;">
                    <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span><?php esc_html_e('Chunking improves retrieval quality for long documents. All chunks are reassembled before sending to the AI. Only applies to new submissions.', 'chatbliss'); ?></span>
                </div>

                <div class="chatbliss-field">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                        <label class="chatbliss-toggle-switch">
                            <input type="checkbox" name="chatbliss_chunking_enabled" id="chatbliss_chunking_enabled" class="chatbliss-autosave-field" value="1" data-option-name="chatbliss_chunking_enabled" data-nonce="<?php echo wp_create_nonce('chatbliss_prompts_setting_nonce'); ?>" <?php checked($chunking_enabled, true); ?>>
                            <span class="chatbliss-toggle-slider"></span>
                        </label>
                        <span style="font-weight: 500;"><?php esc_html_e('Enable Content Chunking', 'chatbliss'); ?></span>
                    </div>
                </div>

                <div class="chatbliss-field">
                    <label class="chatbliss-field-label" for="chatbliss_chunk_size"><?php esc_html_e('Chunk Size (characters)', 'chatbliss'); ?></label>
                    <input type="number" name="chatbliss_chunk_size" id="chatbliss_chunk_size" class="chatbliss-input chatbliss-autosave-field" value="<?php echo esc_attr($chunk_size); ?>" min="1000" max="10000" step="500" data-option-name="chatbliss_chunk_size" data-nonce="<?php echo wp_create_nonce('chatbliss_prompts_setting_nonce'); ?>" style="max-width: 200px;">
                    <p class="chatbliss-field-description"><?php esc_html_e('Recommended: 4000 characters (~1000 tokens). Range: 1000-10000. Larger chunks preserve more context.', 'chatbliss'); ?></p>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Role Restrictions Section
 */
function chatbliss_render_role_restrictions_section($knowledge_manager) {
    $role_options = array(
        'public' => __('Public (Everyone)', 'chatbliss'),
        'logged_in' => __('Logged In Users', 'chatbliss'),
        'subscriber' => __('Subscribers & Above', 'chatbliss'),
        'contributor' => __('Contributors & Above', 'chatbliss'),
        'author' => __('Authors & Above', 'chatbliss'),
        'editor' => __('Editors & Above', 'chatbliss'),
        'administrator' => __('Administrators Only', 'chatbliss')
    );
    ?>
    <div id="role-restrictions" class="chatbliss-section">
        <div class="chatbliss-content-header">
            <h1 class="chatbliss-content-title"><?php esc_html_e('Role-Based Content Restrictions', 'chatbliss'); ?></h1>
            <p class="chatbliss-content-subtitle"><?php esc_html_e('Automatically restrict content access based on WordPress tags.', 'chatbliss'); ?></p>
        </div>

        <div class="chatbliss-card">
            <div class="chatbliss-card-body">
                <div class="chatbliss-notice chatbliss-notice-info" style="margin-bottom: 20px;">
                    <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span><strong><?php esc_html_e('How it works:', 'chatbliss'); ?></strong> <?php esc_html_e('Add a tag below and select which role should have access. Content with that tag will be restricted to that role level.', 'chatbliss'); ?></span>
                </div>

                <h4 style="margin: 0 0 16px 0;"><?php esc_html_e('Add Tag-Role Mapping', 'chatbliss'); ?></h4>
                <div style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="chatbliss-field" style="flex: 1; min-width: 200px; margin-bottom: 0;">
                        <label class="chatbliss-field-label" for="chatbliss-tag-input"><?php esc_html_e('Tag Name', 'chatbliss'); ?></label>
                        <input type="text" id="chatbliss-tag-input" class="chatbliss-input" placeholder="<?php esc_attr_e('e.g., premium, members-only', 'chatbliss'); ?>">
                    </div>
                    <div class="chatbliss-field" style="flex: 1; min-width: 200px; margin-bottom: 0;">
                        <label class="chatbliss-field-label" for="chatbliss-role-select"><?php esc_html_e('Required Role', 'chatbliss'); ?></label>
                        <select id="chatbliss-role-select" class="chatbliss-select">
                            <?php foreach ($role_options as $role_key => $role_label) : ?>
                                <option value="<?php echo esc_attr($role_key); ?>"><?php echo esc_html($role_label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="button" id="chatbliss-add-tag-role" class="chatbliss-btn chatbliss-btn-primary">
                        <span class="dashicons dashicons-plus-alt" style="font-size: 16px;"></span>
                        <?php esc_html_e('Add Mapping', 'chatbliss'); ?>
                    </button>
                </div>

                <h4 style="margin: 24px 0 16px 0;"><?php esc_html_e('Current Tag-Role Mappings', 'chatbliss'); ?></h4>
                <div id="chatbliss-mappings-container">
                    <div class="chatbliss-loading-mappings" style="text-align: center; padding: 20px; color: var(--chatbliss-text-muted);">
                        <?php esc_html_e('Loading mappings...', 'chatbliss'); ?>
                    </div>
                </div>
                <div id="chatbliss-no-mappings" style="display: none; text-align: center; padding: 40px; color: var(--chatbliss-text-muted);">
                    <span class="dashicons dashicons-tag" style="font-size: 48px; opacity: 0.3;"></span>
                    <p><?php esc_html_e('No tag-role mappings yet. Add your first mapping above.', 'chatbliss'); ?></p>
                </div>

                <div style="margin-top: 30px; padding-top: 24px; border-top: 1px solid var(--chatbliss-card-border);">
                    <h4 style="margin: 0 0 12px 0;"><?php esc_html_e('Bulk Update Existing Content', 'chatbliss'); ?></h4>
                    <p class="chatbliss-field-description" style="margin-bottom: 16px;"><?php esc_html_e('Apply role restrictions to all existing content that has the mapped tags.', 'chatbliss'); ?></p>
                    <button type="button" id="chatbliss-bulk-update-roles" class="chatbliss-btn chatbliss-btn-secondary">
                        <span class="dashicons dashicons-update" style="font-size: 16px;"></span>
                        <?php esc_html_e('Update All Existing Content', 'chatbliss'); ?>
                    </button>
                    <div id="chatbliss-bulk-update-progress" style="display: none; margin-top: 15px;">
                        <div style="height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden;">
                            <div class="chatbliss-progress-fill" style="height: 100%; background: var(--chatbliss-primary); width: 0%; transition: width 0.3s;"></div>
                        </div>
                        <p class="chatbliss-progress-text" style="margin-top: 10px; color: var(--chatbliss-text-secondary);"><?php esc_html_e('Processing...', 'chatbliss'); ?></p>
                    </div>
                    <div id="chatbliss-bulk-update-result" style="display: none; margin-top: 15px;"></div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render ACF Fields Section
 */
function chatbliss_render_acf_fields_section($knowledge_manager) {
    $excluded_fields = get_option('chatbliss_acf_excluded_fields', array());
    if (!is_array($excluded_fields)) {
        $excluded_fields = array();
    }
    ?>
    <div id="acf-fields" class="chatbliss-section">
        <div class="chatbliss-content-header">
            <h1 class="chatbliss-content-title"><?php esc_html_e('ACF Field Settings', 'chatbliss'); ?></h1>
            <p class="chatbliss-content-subtitle"><?php esc_html_e('Control which Advanced Custom Fields are included in knowledge base embeddings.', 'chatbliss'); ?></p>
        </div>

        <div class="chatbliss-card">
            <div class="chatbliss-card-body chatbliss-autosave-section">
                <?php if (!function_exists('acf_get_field_groups')): ?>
                    <div class="chatbliss-notice chatbliss-notice-info">
                        <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        <span><?php esc_html_e('Advanced Custom Fields (ACF) plugin is not detected. Install and activate ACF to use this feature.', 'chatbliss'); ?></span>
                    </div>
                <?php else:
                    $all_acf_fields = $knowledge_manager->chatbliss_get_all_acf_fields();

                    if (empty($all_acf_fields)): ?>
                        <div class="chatbliss-notice chatbliss-notice-info">
                            <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <span><?php esc_html_e('No ACF field groups found. Create field groups in ACF to control which fields are included in embeddings.', 'chatbliss'); ?></span>
                        </div>
                    <?php else: ?>
                        <div class="chatbliss-notice chatbliss-notice-info" style="margin-bottom: 20px;">
                            <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <span><?php esc_html_e('Toggle fields ON to include them in knowledge base embeddings. Toggle OFF to exclude sensitive or irrelevant fields.', 'chatbliss'); ?></span>
                        </div>

                        <?php foreach ($all_acf_fields as $group_title => $fields): ?>
                            <div class="chatbliss-acf-field-group" style="margin-bottom: 24px;">
                                <h4 style="margin: 0 0 12px 0; color: var(--chatbliss-text-primary); font-weight: 600;">
                                    <?php echo esc_html($group_title); ?>
                                </h4>
                                <div style="background: #f8fafc; border-radius: var(--chatbliss-radius-md); padding: 16px;">
                                    <?php foreach ($fields as $field):
                                        $field_name = $field['name'];
                                        $is_enabled = !in_array($field_name, $excluded_fields);
                                    ?>
                                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                                            <div>
                                                <span style="font-weight: 500;"><?php echo esc_html($field['label']); ?></span>
                                                <span style="color: var(--chatbliss-text-muted); font-size: 12px; margin-left: 8px;">(<?php echo esc_html($field_name); ?>)</span>
                                                <span style="color: var(--chatbliss-text-muted); font-size: 11px; margin-left: 8px; background: #e2e8f0; padding: 2px 6px; border-radius: 4px;"><?php echo esc_html($field['type']); ?></span>
                                            </div>
                                            <label class="chatbliss-toggle-switch">
                                                <input type="checkbox"
                                                       name="chatbliss_acf_field_<?php echo esc_attr($field_name); ?>"
                                                       class="chatbliss-autosave-field"
                                                       value="on"
                                                       data-nonce="<?php echo wp_create_nonce('chatbliss_prompts_setting_nonce'); ?>"
                                                       <?php checked($is_enabled, true); ?>>
                                                <span class="chatbliss-toggle-slider"></span>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Custom Meta Section
 */
function chatbliss_render_custom_meta_section() {
    $whitelist = get_option('chatbliss_custom_meta_whitelist', '');
    ?>
    <div id="custom-meta" class="chatbliss-section">
        <div class="chatbliss-content-header">
            <h1 class="chatbliss-content-title"><?php esc_html_e('Custom Post Meta', 'chatbliss'); ?></h1>
            <p class="chatbliss-content-subtitle"><?php esc_html_e('Include custom post meta fields (non-ACF) in knowledge base embeddings.', 'chatbliss'); ?></p>
        </div>

        <div class="chatbliss-card">
            <div class="chatbliss-card-body chatbliss-autosave-section">
                <div class="chatbliss-notice chatbliss-notice-info" style="margin-bottom: 20px;">
                    <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span><?php esc_html_e('Enter post meta keys to include in embeddings. This is useful for OptionTree fields, theme meta boxes, or any custom post meta that is not managed by ACF.', 'chatbliss'); ?></span>
                </div>

                <div class="chatbliss-field">
                    <label class="chatbliss-field-label" for="chatbliss_custom_meta_whitelist">
                        <?php esc_html_e('Meta Key Whitelist', 'chatbliss'); ?>
                    </label>
                    <textarea
                        name="chatbliss_custom_meta_whitelist"
                        id="chatbliss_custom_meta_whitelist"
                        class="chatbliss-textarea chatbliss-autosave-field"
                        rows="6"
                        placeholder="speaker_profession&#10;speaker_company&#10;event_location&#10;_custom_field_key"
                        data-nonce="<?php echo wp_create_nonce('chatbliss_prompts_setting_nonce'); ?>"
                        style="font-family: monospace;"
                    ><?php echo esc_textarea($whitelist); ?></textarea>
                    <p class="chatbliss-field-description">
                        <?php esc_html_e('Enter one meta key per line. These fields will be appended to the content during embedding. Only string values are included.', 'chatbliss'); ?>
                    </p>
                </div>

                <div style="margin-top: 20px; padding: 16px; background: #f8fafc; border-radius: var(--chatbliss-radius-md);">
                    <h4 style="margin: 0 0 12px 0; font-size: 14px;"><?php esc_html_e('How to find meta keys:', 'chatbliss'); ?></h4>
                    <ul style="margin: 0; padding-left: 20px; color: var(--chatbliss-text-secondary); font-size: 13px;">
                        <li><?php esc_html_e('Check your theme documentation for meta key names', 'chatbliss'); ?></li>
                        <li><?php esc_html_e('Look in the wp_postmeta database table', 'chatbliss'); ?></li>
                        <li><?php esc_html_e('Use a plugin like "Show Post Meta" to view meta keys on any post', 'chatbliss'); ?></li>
                        <li><?php esc_html_e('Meta keys starting with underscore (_) are usually hidden/internal', 'chatbliss'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Pinecone Section
 */
function chatbliss_render_pinecone_section() {
    $pinecone_options = get_option('chatbliss_pinecone_addon_options', array());
    $use_pinecone = $pinecone_options['chatbliss_use_pinecone'] ?? '0';
    ?>
    <div id="pinecone" class="chatbliss-section">
        <div class="chatbliss-content-header">
            <h1 class="chatbliss-content-title"><?php esc_html_e('Pinecone Vector Database', 'chatbliss'); ?></h1>
            <p class="chatbliss-content-subtitle"><?php esc_html_e('Configure Pinecone for enhanced search performance with larger knowledge bases.', 'chatbliss'); ?></p>
        </div>

        <div class="chatbliss-card">
            <div class="chatbliss-card-body">
                <div class="chatbliss-notice chatbliss-notice-info" style="margin-bottom: 20px;">
                    <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span><strong><?php esc_html_e('Pinecone is optional.', 'chatbliss'); ?></strong> <?php esc_html_e('ChatBliss works without it. When enabled, content is stored in Pinecone for faster similarity searches.', 'chatbliss'); ?></span>
                </div>

                <form method="post" action="options.php">
                    <?php settings_fields('chatbliss_pinecone_addon_options'); ?>

                    <div class="chatbliss-field">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                            <label class="chatbliss-toggle-switch">
                                <input type="checkbox" name="chatbliss_pinecone_addon_options[chatbliss_use_pinecone]" value="1" <?php checked($use_pinecone, '1'); ?>>
                                <span class="chatbliss-toggle-slider"></span>
                            </label>
                            <span style="font-weight: 500;"><?php esc_html_e('Enable Pinecone Database', 'chatbliss'); ?></span>
                        </div>
                    </div>

                    <div class="chatbliss-pinecone-settings" <?php echo $use_pinecone ? '' : 'style="display: none;"'; ?>>
                        <?php if ($use_pinecone) : ?>
                            <div class="chatbliss-notice chatbliss-notice-success" style="margin-bottom: 20px;">
                                <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                <span><?php esc_html_e('Pinecone is enabled. All new knowledge base content will be stored in Pinecone.', 'chatbliss'); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="chatbliss-field">
                            <label class="chatbliss-field-label" for="chatbliss_pinecone_api_key">
                                <?php esc_html_e('Pinecone API Key', 'chatbliss'); ?> <span class="chatbliss-field-label-required">*</span>
                            </label>
                            <input type="password" id="chatbliss_pinecone_api_key" name="chatbliss_pinecone_addon_options[chatbliss_pinecone_api_key]" value="<?php echo esc_attr($pinecone_options['chatbliss_pinecone_api_key'] ?? ''); ?>" class="chatbliss-input" placeholder="pcsk_...">
                            <p class="chatbliss-field-description">
                                <?php esc_html_e('Found in your Pinecone dashboard under API Keys.', 'chatbliss'); ?>
                                <a href="https://app.pinecone.io/" target="_blank"><?php esc_html_e('Open Pinecone Dashboard', 'chatbliss'); ?></a>
                            </p>
                        </div>

                        <div class="chatbliss-field">
                            <label class="chatbliss-field-label" for="chatbliss_pinecone_environment"><?php esc_html_e('Region', 'chatbliss'); ?></label>
                            <input type="text" id="chatbliss_pinecone_environment" name="chatbliss_pinecone_addon_options[chatbliss_pinecone_environment]" value="<?php echo esc_attr($pinecone_options['chatbliss_pinecone_environment'] ?? ''); ?>" class="chatbliss-input" placeholder="e.g., gcp-starter">
                            <p class="chatbliss-field-description"><?php esc_html_e('Your Pinecone environment/region (e.g., gcp-starter, us-west1-gcp)', 'chatbliss'); ?></p>
                        </div>

                        <div class="chatbliss-field">
                            <label class="chatbliss-field-label" for="chatbliss_pinecone_index">
                                <?php esc_html_e('Index Name', 'chatbliss'); ?> <span class="chatbliss-field-label-required">*</span>
                            </label>
                            <input type="text" id="chatbliss_pinecone_index" name="chatbliss_pinecone_addon_options[chatbliss_pinecone_index]" value="<?php echo esc_attr($pinecone_options['chatbliss_pinecone_index'] ?? ''); ?>" class="chatbliss-input" placeholder="e.g., my-wordpress-vectors">
                            <p class="chatbliss-field-description"><?php esc_html_e('The name of your Pinecone index. Must be created in your Pinecone dashboard first.', 'chatbliss'); ?></p>
                        </div>

                        <div class="chatbliss-field">
                            <label class="chatbliss-field-label" for="chatbliss_pinecone_host">
                                <?php esc_html_e('Pinecone Host', 'chatbliss'); ?> <span class="chatbliss-field-label-required">*</span>
                            </label>
                            <input type="text" id="chatbliss_pinecone_host" name="chatbliss_pinecone_addon_options[chatbliss_pinecone_host]" value="<?php echo esc_attr($pinecone_options['chatbliss_pinecone_host'] ?? ''); ?>" class="chatbliss-input" placeholder="e.g., my-index-xyz123.svc.pinecone.io">
                            <p class="chatbliss-field-description"><?php esc_html_e('The hostname from your Pinecone index URL (exclude https://). Found in index details.', 'chatbliss'); ?></p>
                        </div>
                    </div>

                    <?php submit_button(__('Save Pinecone Settings', 'chatbliss'), 'primary', 'submit', true, array('class' => 'chatbliss-btn chatbliss-btn-primary')); ?>
                </form>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render OpenAI Vector Store Section
 */
function chatbliss_render_openai_vectorstore_section() {
    $vectorstore_options = get_option('chatbliss_openai_vectorstore_options', array());
    $use_vectorstore = $vectorstore_options['chatbliss_use_openai_vectorstore'] ?? '0';
    $vectorstore_ids = $vectorstore_options['chatbliss_vectorstore_ids'] ?? '';
    $max_results = $vectorstore_options['chatbliss_vectorstore_max_results'] ?? 5;

    // Get current chat model to check compatibility
    $chatbliss_options = get_option('chatbliss_options', array());
    $current_model = $chatbliss_options['model'] ?? 'gpt-5.1-chat-latest';
    $is_openai_model = preg_match('/^(gpt-|o1-|o3-)/', $current_model);
    ?>
    <div id="openai-vectorstore" class="chatbliss-section">
        <div class="chatbliss-content-header">
            <h1 class="chatbliss-content-title"><?php esc_html_e('OpenAI Vector Store', 'chatbliss'); ?></h1>
            <p class="chatbliss-content-subtitle"><?php esc_html_e('Use OpenAI\'s hosted vector database for knowledge retrieval. Your documents are stored and searched directly on OpenAI\'s platform.', 'chatbliss'); ?></p>
        </div>

        <div class="chatbliss-card">
            <div class="chatbliss-card-body">
                <div class="chatbliss-notice chatbliss-notice-info" style="margin-bottom: 20px;">
                    <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span><strong><?php esc_html_e('Requires OpenAI Chat Model.', 'chatbliss'); ?></strong> <?php esc_html_e('Vector Store search only works with OpenAI models (gpt-5.1-chat-latest, gpt-5-mini, etc.). Create Vector Stores in your OpenAI Dashboard.', 'chatbliss'); ?></span>
                </div>

                <?php if (!$is_openai_model && $use_vectorstore === '1'): ?>
                <div class="chatbliss-notice chatbliss-notice-warning" style="margin-bottom: 20px;">
                    <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <span><strong><?php esc_html_e('Model Incompatible:', 'chatbliss'); ?></strong> <?php printf(esc_html__('Your current chat model (%s) is not an OpenAI model. Vector Store search will not work until you switch to an OpenAI model.', 'chatbliss'), esc_html($current_model)); ?></span>
                </div>
                <?php endif; ?>

                <form method="post" action="options.php" id="chatbliss-vectorstore-form">
                    <?php settings_fields('chatbliss_openai_vectorstore_options'); ?>

                    <div class="chatbliss-field">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                            <label class="chatbliss-toggle-switch">
                                <input type="checkbox" name="chatbliss_openai_vectorstore_options[chatbliss_use_openai_vectorstore]" value="1" <?php checked($use_vectorstore, '1'); ?> id="chatbliss_use_openai_vectorstore">
                                <span class="chatbliss-toggle-slider"></span>
                            </label>
                            <span style="font-weight: 500;"><?php esc_html_e('Enable OpenAI Vector Store', 'chatbliss'); ?></span>
                        </div>
                    </div>

                    <div class="chatbliss-vectorstore-settings" <?php echo $use_vectorstore === '1' ? '' : 'style="display: none;"'; ?>>
                        <?php if ($use_vectorstore === '1'): ?>
                            <div class="chatbliss-notice chatbliss-notice-success" style="margin-bottom: 20px;">
                                <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                <span><?php esc_html_e('OpenAI Vector Store is enabled. Queries will search your Vector Store for relevant content.', 'chatbliss'); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="chatbliss-field">
                            <label class="chatbliss-field-label" for="chatbliss_vectorstore_ids">
                                <?php esc_html_e('Vector Store ID(s)', 'chatbliss'); ?> <span class="chatbliss-field-label-required">*</span>
                            </label>
                            <input type="text" id="chatbliss_vectorstore_ids" name="chatbliss_openai_vectorstore_options[chatbliss_vectorstore_ids]" value="<?php echo esc_attr($vectorstore_ids); ?>" class="chatbliss-input" placeholder="vs_abc123xyz">
                            <p class="chatbliss-field-description">
                                <?php esc_html_e('Enter your Vector Store ID from the OpenAI Dashboard. For multiple stores, separate with commas.', 'chatbliss'); ?>
                                <a href="https://platform.openai.com/storage/vector_stores" target="_blank"><?php esc_html_e('Open OpenAI Vector Store Dashboard', 'chatbliss'); ?></a>
                            </p>
                        </div>

                        <div class="chatbliss-field">
                            <label class="chatbliss-field-label" for="chatbliss_vectorstore_max_results">
                                <?php esc_html_e('Max Results', 'chatbliss'); ?>
                            </label>
                            <select id="chatbliss_vectorstore_max_results" name="chatbliss_openai_vectorstore_options[chatbliss_vectorstore_max_results]" class="chatbliss-input" style="width: auto;">
                                <?php for ($i = 1; $i <= 10; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php selected($max_results, $i); ?>><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                            <p class="chatbliss-field-description"><?php esc_html_e('Maximum number of content chunks to retrieve from the Vector Store.', 'chatbliss'); ?></p>
                        </div>
                    </div>

                    <?php submit_button(__('Save Vector Store Settings', 'chatbliss'), 'primary', 'submit', true, array('class' => 'chatbliss-btn chatbliss-btn-primary')); ?>
                </form>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Content Selector Modal
 */
function chatbliss_render_content_selector_modal() {
    ?>
    <div id="chatbliss-kb-content-selector-modal" class="chatbliss-kb-modal">
        <div class="chatbliss-kb-modal-content">
            <div class="chatbliss-kb-modal-header">
                <h3>
                    <?php esc_html_e('Select WordPress Content', 'chatbliss'); ?><br>
                    <span class="chatbliss-kb-header-note"><?php esc_html_e('(Content imported here will be tagged "In Knowledge Base")', 'chatbliss'); ?></span>
                </h3>
                <span class="chatbliss-kb-modal-close">&times;</span>
            </div>
            <div class="chatbliss-kb-modal-filters">
                <div class="chatbliss-kb-search-group">
                    <input type="text" id="chatbliss-kb-content-search" placeholder="<?php esc_attr_e('Search...', 'chatbliss'); ?>">
                </div>
                <div class="chatbliss-kb-filter-group">
                    <select id="chatbliss-kb-content-type-filter">
                        <option value="all"><?php esc_html_e('All Content Types', 'chatbliss'); ?></option>
                        <option value="post"><?php esc_html_e('Posts', 'chatbliss'); ?></option>
                        <option value="page"><?php esc_html_e('Pages', 'chatbliss'); ?></option>
                        <?php
                        $post_types = get_post_types(array('public' => true), 'objects');
                        foreach ($post_types as $post_type) {
                            if (!in_array($post_type->name, array('post', 'page'))) {
                                echo '<option value="' . esc_attr($post_type->name) . '">' . esc_html($post_type->label) . '</option>';
                            }
                        }
                        ?>
                    </select>
                    <select id="chatbliss-kb-content-status-filter">
                        <option value="publish"><?php esc_html_e('Published', 'chatbliss'); ?></option>
                        <option value="draft"><?php esc_html_e('Drafts', 'chatbliss'); ?></option>
                        <option value="all"><?php esc_html_e('All Statuses', 'chatbliss'); ?></option>
                    </select>
                    <select id="chatbliss-kb-processed-filter">
                        <option value="all"><?php esc_html_e('All Content', 'chatbliss'); ?></option>
                        <option value="processed"><?php esc_html_e('In Knowledge Base', 'chatbliss'); ?></option>
                        <option value="unprocessed"><?php esc_html_e('Not In Knowledge Base', 'chatbliss'); ?></option>
                    </select>
                </div>
            </div>
            <div class="chatbliss-kb-content-selection">
                <div class="chatbliss-kb-selection-header">
                    <label>
                        <input type="checkbox" id="chatbliss-kb-select-all">
                        <?php esc_html_e('Select All on Page', 'chatbliss'); ?>
                    </label>
                    <span class="chatbliss-kb-selection-count">0 <?php esc_html_e('selected', 'chatbliss'); ?></span>
                    <span class="chatbliss-kb-selection-hint" style="margin-left: auto; font-size: 12px; color: var(--chatbliss-text-muted);">
                        <span class="dashicons dashicons-info-outline" style="font-size: 14px; vertical-align: middle;"></span>
                        <?php esc_html_e('Selections persist across pages', 'chatbliss'); ?>
                    </span>
                </div>
                <div class="chatbliss-kb-content-list">
                    <div class="chatbliss-kb-loading">
                        <span class="chatbliss-kb-spinner is-active"></span>
                        <?php esc_html_e('Loading content...', 'chatbliss'); ?>
                    </div>
                </div>
            </div>
            <div class="chatbliss-kb-modal-footer">
                <div class="chatbliss-kb-pagination"></div>
                <div class="chatbliss-kb-footer-actions">
                    <button type="button" id="chatbliss-kb-process-selected" class="chatbliss-kb-button-primary" disabled>
                        <?php esc_html_e('Process Selected Content', 'chatbliss'); ?>
                        <span class="chatbliss-kb-selected-count">(0)</span>
                    </button>
                    <button type="button" class="chatbliss-kb-button-secondary chatbliss-kb-modal-close">
                        <?php esc_html_e('Cancel', 'chatbliss'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Edit Entry Modal
 */
function chatbliss_render_edit_entry_modal() {
    ?>
    <div id="chatbliss-kb-edit-modal" class="chatbliss-kb-modal">
        <div class="chatbliss-kb-modal-content chatbliss-kb-edit-modal-content">
            <div class="chatbliss-kb-modal-header">
                <h3 id="chatbliss-kb-edit-title"><?php esc_html_e('Edit Knowledge Entry', 'chatbliss'); ?></h3>
                <span class="chatbliss-kb-modal-close" id="chatbliss-kb-edit-close">&times;</span>
            </div>
            <div class="chatbliss-kb-edit-body">
                <div class="chatbliss-kb-edit-source" id="chatbliss-kb-edit-source"></div>
                <textarea id="chatbliss-kb-edit-textarea" class="chatbliss-kb-edit-textarea" placeholder="<?php esc_attr_e('Loading content...', 'chatbliss'); ?>"></textarea>
                <div class="chatbliss-kb-edit-meta">
                    <span id="chatbliss-kb-edit-charcount"></span>
                    <span id="chatbliss-kb-edit-chunkinfo"></span>
                </div>
            </div>
            <div class="chatbliss-kb-edit-footer">
                <div class="chatbliss-kb-edit-notice" id="chatbliss-kb-edit-notice"></div>
                <div class="chatbliss-kb-edit-actions">
                    <button type="button" id="chatbliss-kb-edit-cancel" class="chatbliss-btn chatbliss-btn-ghost">
                        <?php esc_html_e('Cancel', 'chatbliss'); ?>
                    </button>
                    <button type="button" id="chatbliss-kb-edit-save" class="chatbliss-btn chatbliss-btn-primary">
                        <span class="chatbliss-kb-edit-save-text"><?php esc_html_e('Save & Re-embed', 'chatbliss'); ?></span>
                        <span class="chatbliss-kb-edit-save-spinner" style="display:none;">
                            <span class="chatbliss-kb-spinner is-active" style="margin: 0;"></span>
                            <?php esc_html_e('Saving...', 'chatbliss'); ?>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Knowledge Page Navigation Scripts
 */
function chatbliss_render_knowledge_page_scripts() {
    ?>
    <script>
    (function() {
        'use strict';

        // Wait for DOM
        document.addEventListener('DOMContentLoaded', function() {
            initKnowledgeNavigation();
            initMobileMenu();
            initImportOptions();
            initCustomPostTypesToggle();
            // Sitemap detection is now initialized when user clicks the Sitemap Import option
        });

        function initKnowledgeNavigation() {
            const navLinks = document.querySelectorAll('.chatbliss-nav-link[data-target], .chatbliss-mobile-nav-link[data-target]');
            const sections = document.querySelectorAll('.chatbliss-section');

            function showSection(targetId) {
                // Hide all sections
                sections.forEach(section => section.classList.remove('active'));
                // Show target section
                const target = document.getElementById(targetId);
                if (target) {
                    target.classList.add('active');
                }
                // Update nav links
                navLinks.forEach(link => {
                    link.classList.toggle('active', link.dataset.target === targetId);
                });
                // Update URL hash
                history.replaceState(null, null, '#' + targetId);
            }

            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.dataset.target;
                    showSection(targetId);
                    // Close mobile menu if open
                    const mobileMenu = document.querySelector('.chatbliss-mobile-menu');
                    const overlay = document.querySelector('.chatbliss-mobile-overlay');
                    if (mobileMenu) mobileMenu.classList.remove('open');
                    if (overlay) overlay.classList.remove('open');
                });
            });

            // Handle initial hash
            const hash = window.location.hash.substring(1);
            if (hash && document.getElementById(hash)) {
                showSection(hash);
            }
        }

        function initMobileMenu() {
            const menuBtn = document.querySelector('.chatbliss-mobile-menu-btn');
            const closeBtn = document.querySelector('.chatbliss-mobile-menu-close');
            const overlay = document.querySelector('.chatbliss-mobile-overlay');
            const menu = document.querySelector('.chatbliss-mobile-menu');

            if (menuBtn && menu) {
                menuBtn.addEventListener('click', function() {
                    menu.classList.add('open');
                    if (overlay) overlay.classList.add('open');
                });
            }

            if (closeBtn && menu) {
                closeBtn.addEventListener('click', function() {
                    menu.classList.remove('open');
                    if (overlay) overlay.classList.remove('open');
                });
            }

            if (overlay && menu) {
                overlay.addEventListener('click', function() {
                    menu.classList.remove('open');
                    overlay.classList.remove('open');
                });
            }
        }

        function initImportOptions() {
            const importBoxes = document.querySelectorAll('.chatbliss-import-box');
            const urlInputArea = document.getElementById('chatbliss-url-input-area');
            const contentInputArea = document.getElementById('chatbliss-content-input-area');
            const urlInput = document.getElementById('sitemap_url');
            const importTypeField = document.getElementById('import_type');
            const descriptionText = document.getElementById('url-description-text');

            // Sitemap detection elements
            const sitemapsLoading = document.getElementById('chatbliss-sitemaps-loading');
            const detectedSitemaps = document.getElementById('chatbliss-detected-sitemaps');
            const noSitemaps = document.getElementById('chatbliss-no-sitemaps');

            // Helper to hide all sitemap detection UI
            function hideSitemapDetection() {
                if (sitemapsLoading) sitemapsLoading.style.display = 'none';
                if (detectedSitemaps) detectedSitemaps.style.display = 'none';
                if (noSitemaps) noSitemaps.style.display = 'none';
            }

            importBoxes.forEach(box => {
                box.addEventListener('click', function() {
                    const option = this.dataset.option;
                    const type = this.dataset.type;

                    // Remove active from all boxes
                    importBoxes.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    // Handle different import types
                    if (option === 'wordpress') {
                        // WordPress content selector - handled by existing modal
                        hideSitemapDetection();
                        return;
                    }

                    if (option === 'content') {
                        if (urlInputArea) urlInputArea.style.display = 'none';
                        if (contentInputArea) contentInputArea.style.display = 'block';
                        hideSitemapDetection();
                    } else if (type === 'sitemap' || type === 'url' || type === 'pdf') {
                        if (contentInputArea) contentInputArea.style.display = 'none';
                        if (urlInputArea) urlInputArea.style.display = 'block';

                        if (urlInput) {
                            urlInput.placeholder = this.dataset.placeholder || 'Enter URL here';
                        }
                        if (importTypeField) {
                            importTypeField.value = type;
                        }
                        if (descriptionText) {
                            const descriptions = {
                                'sitemap': '<?php echo esc_js(__('Use a content-specific sub-sitemap (e.g., post-sitemap.xml), not the main sitemap index.', 'chatbliss')); ?>',
                                'url': '<?php echo esc_js(__('Enter the URL of any webpage to import its content.', 'chatbliss')); ?>',
                                'pdf': '<?php echo esc_js(__('Enter the URL of a publicly accessible PDF file.', 'chatbliss')); ?>'
                            };
                            descriptionText.textContent = descriptions[type] || '';
                        }

                        // Only show sitemap detection when Sitemap Import is selected
                        if (type === 'sitemap') {
                            // Initialize sitemap detection (function is defined in knowledge-processing.js)
                            if (typeof window.chatblissInitSitemapDetection === 'function') {
                                window.chatblissInitSitemapDetection();
                            }
                        } else {
                            hideSitemapDetection();
                        }
                    }
                });
            });
        }

        function initCustomPostTypesToggle() {
            const toggleBtn = document.getElementById('chatbliss-custom-post-types-toggle');
            const container = document.getElementById('chatbliss-custom-post-types-container');

            if (toggleBtn && container) {
                toggleBtn.addEventListener('click', function() {
                    const isHidden = container.style.display === 'none';
                    container.style.display = isHidden ? 'block' : 'none';
                    const icon = this.querySelector('span:last-child');
                    if (icon) {
                        icon.textContent = isHidden ? '▲' : '▼';
                    }
                });
            }
        }

        // Sitemap detection is now handled by knowledge-processing.js
        // It will be initialized when user clicks "Sitemap Import" option

        // ─── Edit Entry Modal ────────────────────────────────────
        initEditModal();

        function initEditModal() {
            var modal     = document.getElementById('chatbliss-kb-edit-modal');
            var textarea  = document.getElementById('chatbliss-kb-edit-textarea');
            var saveBtn   = document.getElementById('chatbliss-kb-edit-save');
            var cancelBtn = document.getElementById('chatbliss-kb-edit-cancel');
            var closeBtn  = document.getElementById('chatbliss-kb-edit-close');
            var notice    = document.getElementById('chatbliss-kb-edit-notice');
            var charCount = document.getElementById('chatbliss-kb-edit-charcount');
            var chunkInfo = document.getElementById('chatbliss-kb-edit-chunkinfo');
            var sourceEl  = document.getElementById('chatbliss-kb-edit-source');
            var titleEl   = document.getElementById('chatbliss-kb-edit-title');
            var saveText  = saveBtn ? saveBtn.querySelector('.chatbliss-kb-edit-save-text') : null;
            var saveSpin  = saveBtn ? saveBtn.querySelector('.chatbliss-kb-edit-save-spinner') : null;

            if (!modal) return;

            var currentEntry = {};

            // Bind edit buttons (delegated)
            document.addEventListener('click', function(e) {
                var btn = e.target.closest('.chatbliss-edit-entry-btn');
                if (btn) {
                    e.preventDefault();
                    openEditModal(btn);
                }
            });

            // Close handlers
            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });

            // Character count
            if (textarea) {
                textarea.addEventListener('input', function() {
                    updateCharCount();
                });
            }

            // Save handler
            if (saveBtn) saveBtn.addEventListener('click', saveContent);

            function openEditModal(btn) {
                currentEntry = {
                    sourceUrl:  btn.getAttribute('data-source-url') || '',
                    entryId:    btn.getAttribute('data-entry-id') || '',
                    dataSource: btn.getAttribute('data-data-source') || 'wordpress',
                    botId:      btn.getAttribute('data-bot-id') || 'default',
                    nonce:      btn.getAttribute('data-nonce') || ''
                };

                // Reset state
                textarea.value = '';
                textarea.placeholder = 'Loading content...';
                textarea.disabled = true;
                saveBtn.disabled = true;
                notice.textContent = '';
                notice.className = 'chatbliss-kb-edit-notice';
                charCount.textContent = '';
                chunkInfo.textContent = '';

                // Show source
                if (currentEntry.sourceUrl && currentEntry.sourceUrl.indexOf('chatbliss://') !== 0) {
                    sourceEl.innerHTML = 'Source: <a href="' + escapeHtml(currentEntry.sourceUrl) + '" target="_blank">' + escapeHtml(truncate(currentEntry.sourceUrl, 60)) + '</a>';
                } else {
                    sourceEl.textContent = 'Manual Content';
                }

                // Show modal
                modal.classList.add('active');

                // Fetch content
                var formData = new FormData();
                formData.append('action', 'chatbliss_get_entry_content');
                formData.append('nonce', currentEntry.nonce);
                formData.append('source_url', currentEntry.sourceUrl);
                formData.append('entry_id', currentEntry.entryId);
                formData.append('data_source', currentEntry.dataSource);
                formData.append('bot_id', currentEntry.botId);

                fetch(ajaxurl, { method: 'POST', body: formData })
                    .then(function(r) { return r.json(); })
                    .then(function(resp) {
                        if (resp.success) {
                            textarea.value = resp.data.content || '';
                            textarea.disabled = false;
                            textarea.placeholder = 'Edit your content here...';
                            saveBtn.disabled = false;
                            currentEntry.contentType = resp.data.content_type || 'content';

                            updateCharCount();

                            if (resp.data.is_chunked) {
                                chunkInfo.textContent = resp.data.chunk_count + ' chunks — will be re-chunked on save';
                                titleEl.textContent = 'Edit Knowledge Entry (' + resp.data.chunk_count + ' chunks)';
                            } else {
                                chunkInfo.textContent = '';
                                titleEl.textContent = 'Edit Knowledge Entry';
                            }

                            textarea.focus();
                        } else {
                            textarea.placeholder = '';
                            showNotice((resp.data && resp.data.message) || 'Failed to load content.', 'error');
                        }
                    })
                    .catch(function(err) {
                        textarea.placeholder = '';
                        showNotice('Network error: ' + err.message, 'error');
                    });
            }

            function saveContent() {
                if (!textarea.value.trim()) {
                    showNotice('Content cannot be empty.', 'error');
                    return;
                }

                saveBtn.disabled = true;
                if (saveText) saveText.style.display = 'none';
                if (saveSpin) saveSpin.style.display = '';
                showNotice('Saving and re-embedding...', '');

                var formData = new FormData();
                formData.append('action', 'chatbliss_save_entry_content');
                formData.append('nonce', currentEntry.nonce);
                formData.append('source_url', currentEntry.sourceUrl);
                formData.append('entry_id', currentEntry.entryId);
                formData.append('content', textarea.value);
                formData.append('data_source', currentEntry.dataSource);
                formData.append('bot_id', currentEntry.botId);
                formData.append('content_type', currentEntry.contentType || 'content');

                fetch(ajaxurl, { method: 'POST', body: formData })
                    .then(function(r) { return r.json(); })
                    .then(function(resp) {
                        if (saveText) saveText.style.display = '';
                        if (saveSpin) saveSpin.style.display = 'none';
                        saveBtn.disabled = false;

                        if (resp.success) {
                            showNotice('Saved successfully!', 'success');
                            setTimeout(function() {
                                closeModal();
                                window.location.reload();
                            }, 1000);
                        } else {
                            showNotice((resp.data && resp.data.message) || 'Save failed.', 'error');
                        }
                    })
                    .catch(function(err) {
                        if (saveText) saveText.style.display = '';
                        if (saveSpin) saveSpin.style.display = 'none';
                        saveBtn.disabled = false;
                        showNotice('Network error: ' + err.message, 'error');
                    });
            }

            function closeModal() {
                modal.classList.remove('active');
            }

            function updateCharCount() {
                var len = textarea.value.length;
                charCount.textContent = len.toLocaleString() + ' characters';
            }

            function showNotice(msg, type) {
                notice.textContent = msg;
                notice.className = 'chatbliss-kb-edit-notice' + (type ? ' ' + type : '');
            }

            function escapeHtml(str) {
                var div = document.createElement('div');
                div.textContent = str;
                return div.innerHTML;
            }

            function truncate(str, max) {
                return str.length > max ? str.substring(0, max) + '...' : str;
            }
        }

    })();
    </script>
    <?php
}
