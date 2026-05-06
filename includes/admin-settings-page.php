<?php
/**
 * ChatBliss Admin Settings Page - Redesigned with Sidebar Navigation
 *
 * @package ChatBliss
 * @since 2.7.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render the new sidebar-based admin settings page
 */
function chatbliss_render_settings_page($admin_instance) {
    $is_activated = $admin_instance->is_activated();
    $options = get_option('chatbliss_options', array());
    $plugin_url = plugin_dir_url(dirname(__FILE__));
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
                <span class="chatbliss-mobile-menu-title"><?php esc_html_e('Settings', 'chatbliss'); ?></span>
                <button type="button" class="chatbliss-mobile-menu-close" aria-label="<?php esc_attr_e('Close menu', 'chatbliss'); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <nav class="chatbliss-mobile-menu-nav">
                <!-- Configuration Section -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('Configuration', 'chatbliss'); ?></div>
                    <button class="chatbliss-mobile-nav-link" data-parent="chatbot">
                        <img src="<?php echo esc_url($plugin_url . 'logochat.png'); ?>" alt="ChatBliss Logo" style="width: 18px; height: 18px; object-fit: contain; margin-right: 8px;">
                        <span><?php esc_html_e('ChatBliss', 'chatbliss'); ?></span>
                        <svg class="chatbliss-mobile-nav-arrow" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                    <div class="chatbliss-mobile-nav-sub" data-parent="chatbot">
                        <button class="chatbliss-mobile-nav-sub-link active" data-target="chatbot-ai-models"><?php esc_html_e('AI Models', 'chatbliss'); ?></button>
                        <button class="chatbliss-mobile-nav-sub-link" data-target="chatbot-behavior"><?php esc_html_e('Behavior', 'chatbliss'); ?></button>
                        <button class="chatbliss-mobile-nav-sub-link" data-target="chatbot-display"><?php esc_html_e('Display', 'chatbliss'); ?></button>
                        <button class="chatbliss-mobile-nav-sub-link" data-target="chatbot-lead-capture"><?php esc_html_e('Lead Capture', 'chatbliss'); ?></button>
                        <button class="chatbliss-mobile-nav-sub-link" data-target="chatbot-quick-questions"><?php esc_html_e('Quick Questions', 'chatbliss'); ?></button>
                        <button class="chatbliss-mobile-nav-sub-link" data-target="chatbot-rate-limits"><?php esc_html_e('Rate Limits', 'chatbliss'); ?></button>
                    </div>
                    <button class="chatbliss-mobile-nav-link" data-target="api-keys">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 2-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0 3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
                        <span><?php esc_html_e('API Keys', 'chatbliss'); ?></span>
                    </button>
                    <button class="chatbliss-mobile-nav-link" data-target="optimization">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        <span><?php esc_html_e('Optimization', 'chatbliss'); ?></span>
                    </button>
                    <button class="chatbliss-mobile-nav-link" data-target="testing">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 2v6"/><path d="M15 2v6"/><path d="M12 17v5"/><path d="M5 8h14"/><path d="M6 11v-1a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v1"/><path d="m9 14 3 3 3-3"/></svg>
                        <span><?php esc_html_e('Testing', 'chatbliss'); ?></span>
                    </button>
                </div>
                <!-- Integrations Section -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('Integrations', 'chatbliss'); ?></div>
                    <button class="chatbliss-mobile-nav-link" data-parent="integrations">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                        <span><?php esc_html_e('Integrations', 'chatbliss'); ?></span>
                        <svg class="chatbliss-mobile-nav-arrow" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                    <div class="chatbliss-mobile-nav-sub" data-parent="integrations">
                        <button class="chatbliss-mobile-nav-sub-link" data-target="integrations-toolbar"><?php esc_html_e('Toolbar', 'chatbliss'); ?></button>
                        <button class="chatbliss-mobile-nav-sub-link" data-target="integrations-loops"><?php esc_html_e('Loops', 'chatbliss'); ?></button>
                        <button class="chatbliss-mobile-nav-sub-link" data-target="integrations-brave"><?php esc_html_e('Brave Search', 'chatbliss'); ?></button>
                        <button class="chatbliss-mobile-nav-sub-link" data-target="integrations-slack"><?php esc_html_e('Slack', 'chatbliss'); ?></button>
                        <button class="chatbliss-mobile-nav-sub-link" data-target="integrations-telegram"><?php esc_html_e('Telegram', 'chatbliss'); ?></button>
                    </div>
                </div>
                <!-- CSS Customization (Mobile) -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('Customization', 'chatbliss'); ?></div>
                    <button class="chatbliss-mobile-nav-link" data-target="theme-designer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9.06 11.9 8.07-8.06a2.85 2.85 0 1 1 4.03 4.03l-8.06 8.08"/><path d="M7.07 14.94c-1.66 0-3 1.35-3 3.02 0 1.33-2.5 1.52-2 2.02 1.08 1.35 2.49 2.02 4 2.02 2.2 0 4-1.8 4-4.04a3.01 3.01 0 0 0-3-3.02z"/></svg>
                        <span><?php esc_html_e('Theme Designer', 'chatbliss'); ?></span>
                    </button>
                    <button class="chatbliss-mobile-nav-link" data-target="css-customization">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                        <span><?php esc_html_e('CSS Customization', 'chatbliss'); ?></span>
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
                <!-- Chatbot Section -->
                <div class="chatbliss-nav-section">
                    <div class="chatbliss-nav-section-title"><?php esc_html_e('Configuration', 'chatbliss'); ?></div>

                    <div class="chatbliss-nav-item expanded" data-section="chatbot">
                        <button class="chatbliss-nav-link active">
                            <span class="chatbliss-nav-link-icon">
                                <img src="<?php echo esc_url($plugin_url . 'logochat.png'); ?>" alt="ChatBliss Logo" style="width: 24px; height: 24px; object-fit: contain;">
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('ChatBliss', 'chatbliss'); ?></span>
                            <svg class="chatbliss-nav-link-arrow" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                        <div class="chatbliss-nav-sub">
                            <button class="chatbliss-nav-sub-link active" data-target="chatbot-ai-models"><?php esc_html_e('AI Models', 'chatbliss'); ?></button>
                            <button class="chatbliss-nav-sub-link" data-target="chatbot-behavior"><?php esc_html_e('Behavior', 'chatbliss'); ?></button>
                            <button class="chatbliss-nav-sub-link" data-target="chatbot-display"><?php esc_html_e('Display', 'chatbliss'); ?></button>
                            <button class="chatbliss-nav-sub-link" data-target="chatbot-lead-capture"><?php esc_html_e('Lead Capture', 'chatbliss'); ?></button>
                            <button class="chatbliss-nav-sub-link" data-target="chatbot-quick-questions"><?php esc_html_e('Quick Questions', 'chatbliss'); ?></button>
                            <button class="chatbliss-nav-sub-link" data-target="chatbot-rate-limits"><?php esc_html_e('Rate Limits', 'chatbliss'); ?></button>
                        </div>
                    </div>

                    <div class="chatbliss-nav-item" data-section="api-keys">
                        <button class="chatbliss-nav-link" data-target="api-keys">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 2-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0 3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('API Keys', 'chatbliss'); ?></span>
                        </button>
                    </div>

                    <div class="chatbliss-nav-item" data-section="optimization">
                        <button class="chatbliss-nav-link" data-target="optimization">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Optimization', 'chatbliss'); ?></span>
                        </button>
                    </div>

                    <div class="chatbliss-nav-item" data-section="testing">
                        <button class="chatbliss-nav-link" data-target="testing">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 2v6"/><path d="M15 2v6"/><path d="M12 17v5"/><path d="M5 8h14"/><path d="M6 11v-1a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v1"/><path d="m9 14 3 3 3-3"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Testing', 'chatbliss'); ?></span>
                        </button>
                    </div>
                </div>

                <!-- Integrations Section -->
                <div class="chatbliss-nav-section">
                    <div class="chatbliss-nav-section-title"><?php esc_html_e('Integrations', 'chatbliss'); ?></div>

                    <div class="chatbliss-nav-item" data-section="integrations">
                        <button class="chatbliss-nav-link">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Integrations', 'chatbliss'); ?></span>
                            <svg class="chatbliss-nav-link-arrow" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                        <div class="chatbliss-nav-sub">
                            <button class="chatbliss-nav-sub-link" data-target="integrations-toolbar"><?php esc_html_e('Toolbar', 'chatbliss'); ?></button>
                            <button class="chatbliss-nav-sub-link" data-target="integrations-loops"><?php esc_html_e('Loops', 'chatbliss'); ?></button>
                            <button class="chatbliss-nav-sub-link" data-target="integrations-brave"><?php esc_html_e('Brave Search', 'chatbliss'); ?></button>
                            <button class="chatbliss-nav-sub-link" data-target="integrations-slack"><?php esc_html_e('Slack', 'chatbliss'); ?></button>
                            <button class="chatbliss-nav-sub-link" data-target="integrations-telegram"><?php esc_html_e('Telegram', 'chatbliss'); ?></button>
                        </div>
                    </div>
                </div>

                <!-- CSS Customization Section -->
                <div class="chatbliss-nav-section">
                    <div class="chatbliss-nav-section-title"><?php esc_html_e('Customization', 'chatbliss'); ?></div>

                    <div class="chatbliss-nav-item" data-section="theme-designer">
                        <button class="chatbliss-nav-link" data-target="theme-designer">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9.06 11.9 8.07-8.06a2.85 2.85 0 1 1 4.03 4.03l-8.06 8.08"/><path d="M7.07 14.94c-1.66 0-3 1.35-3 3.02 0 1.33-2.5 1.52-2 2.02 1.08 1.35 2.49 2.02 4 2.02 2.2 0 4-1.8 4-4.04a3.01 3.01 0 0 0-3-3.02z"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Theme Designer', 'chatbliss'); ?></span>
                        </button>
                    </div>

                    <div class="chatbliss-nav-item" data-section="css-customization">
                        <button class="chatbliss-nav-link" data-target="css-customization">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('CSS Customization', 'chatbliss'); ?></span>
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
            <?php if (!$is_activated): ?>
            <div class="chatbliss-pro-banner">
                <div class="chatbliss-pro-banner-content">
                    <h3 class="chatbliss-pro-banner-title"><?php esc_html_e('Stop paying $50–200/month for AI chatbot tools.', 'chatbliss'); ?></h3>
                    <p class="chatbliss-pro-banner-text"><?php esc_html_e('One payment unlocks every ChatBliss Pro add-on for life — WooCommerce sales, Google Search Console insights, AI-generated chatbot themes, lead-capture forms, unlimited bots, image analysis, and more. No renewals. No surprise bills.', 'chatbliss'); ?></p>
                </div>
                <a href="https://chatbliss.ai/" target="_blank" class="chatbliss-pro-banner-btn"><span><?php esc_html_e('Get Lifetime Access →', 'chatbliss'); ?></span></a>
            </div>
            <?php endif; ?>

            <?php
            // Show theme migration notice for Pro users
            $admin_instance->show_theme_migration_banner();
            ?>

            <!-- ========================================
                 CHATBOT - AI MODELS
                 ======================================== -->
            <div id="chatbot-ai-models" class="chatbliss-section active">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('AI Models', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Configure the AI models your chatbot will use for conversations and embeddings.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <?php
                        // Chat Model
                        chatbliss_render_field_wrapper('model', __('Chat Model', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_model_callback();
                        }, __('Select the AI model your chatbot will use for conversations.', 'chatbliss'));

                        // Embedding Model
                        chatbliss_render_field_wrapper('embedding_model', __('Embedding Model', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->embedding_model_callback();
                        }, __('Vector embedding model for knowledge base matching. Changing models requires reconfiguring knowledge data.', 'chatbliss'));

                        // Enable Streaming
                        chatbliss_render_field_wrapper('enable_streaming', __('Enable Streaming', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->enable_streaming_toggle_callback();
                        }, __('Enable real-time streaming responses for supported models (OpenAI, Claude, DeepSeek, Grok).', 'chatbliss'));

                        // Enable Web Search (OpenAI only)
                        chatbliss_render_field_wrapper('enable_web_search', __('Enable Web Search', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->enable_web_search_toggle_callback();
                        }, __('Allow the chatbot to search the web for current information (OpenAI models only).', 'chatbliss'));
                        ?>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 CHATBOT - BEHAVIOR
                 ======================================== -->
            <div id="chatbot-behavior" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Behavior', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Control how your AI chatbot responds and processes queries.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <?php
                        // AI Instructions
                        chatbliss_render_field_wrapper('system_prompt_instructions', __('AI Instructions (Behavior)', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->system_prompt_instructions_callback();
                        }, __('Provide system-level instructions to guide the AI\'s behavior and responses.', 'chatbliss'));

                        // Similarity Threshold
                        chatbliss_render_field_wrapper('similarity_threshold', __('Similarity Threshold', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_similarity_threshold_callback();
                        }, __('Adjust threshold for content matching. Lower values = more matches, higher values = stricter matching.', 'chatbliss'));

                        // RAG Sources Limit
                        chatbliss_render_field_wrapper('rag_sources_limit', __('RAG Sources Limit', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_rag_sources_limit_callback();
                        }, __('Number of knowledge base sources (pages/documents) to include in AI context. Higher values provide more context but use more tokens.', 'chatbliss'));

                        // RAG Chunks Limit
                        chatbliss_render_field_wrapper('rag_chunks_limit', __('RAG Chunks Limit', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_rag_chunks_limit_callback();
                        }, __('Maximum total content chunks sent to the AI across all sources. Higher values provide more context but increase token usage and cost.', 'chatbliss'));

                        // Contextual Awareness
                        chatbliss_render_field_wrapper('contextual_awareness', __('Contextual Awareness', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_contextual_awareness_callback();
                        }, __('Allow the chatbot to understand and reference the current page content for more relevant responses.', 'chatbliss'));

                        // Citation Links
                        chatbliss_render_field_wrapper('citation_links', __('Citation Links', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_citation_links_toggle_callback();
                        }, __('Allow the AI to include citation links from your knowledge database in responses. If disabled, ensure your AI Behavior settings do not mention links or the AI may fabricate URLs.', 'chatbliss'));

                        ?>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 CHATBOT - DISPLAY
                 ======================================== -->
            <div id="chatbot-display" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Display Settings', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Customize how and where your chatbot appears on your website.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                            <?php esc_html_e('Visibility', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <?php
                        // Auto-Display
                        chatbliss_render_field_wrapper('auto_display', __('Auto-Display Chatbot', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_append_to_body_callback();
                        }, __('Show chatbot automatically on all pages. Disable to use shortcode [chatbliss_chatbot floating="yes"] for floating widget or [chatbliss_chatbot floating="no"] for embedded chat.', 'chatbliss'));

                        // Open Links in New Tab
                        chatbliss_render_field_wrapper('link_target', __('Open Links in New Tab', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_link_target_toggle_callback();
                        }, __('Open links clicked in chat responses in a new browser tab.', 'chatbliss'));

                        // Chat Persistence
                        chatbliss_render_field_wrapper('chat_persistence', __('Chat Persistence', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_chat_persistence_toggle_callback();
                        }, __('Keep chat history when users navigate or return within 24 hours.', 'chatbliss'));
                        ?>
                    </div>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            <?php esc_html_e('Text & Labels', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <?php
                        // Top Bar Title
                        chatbliss_render_field_wrapper('top_bar_title', __('Top Bar Title', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_top_bar_title_callback();
                        }, __('Title text shown in the chatbot header.', 'chatbliss'));

                        // AI Agent Text
                        chatbliss_render_field_wrapper('ai_agent_text', __('AI Agent Text', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_ai_agent_text_callback();
                        }, __('Text shown for AI agents in the status indicator.', 'chatbliss'));

                        // Intro Message
                        chatbliss_render_field_wrapper('intro_message', __('Introductory Message', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_intro_message_callback();
                        }, __('First message shown when chat opens. HTML allowed.', 'chatbliss'));

                        // Input Placeholder
                        chatbliss_render_field_wrapper('input_copy', __('Input Placeholder', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_input_copy_callback();
                        }, __('Placeholder text in the chat input field.', 'chatbliss'));

                        // Chat Teaser
                        chatbliss_render_field_wrapper('pre_chat_message', __('Chat Teaser Pop-up', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_pre_chat_message_callback();
                        }, __('Message shown before users start chatting.', 'chatbliss'));
                        ?>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 CHATBOT - LEAD CAPTURE
                 ======================================== -->
            <div id="chatbot-lead-capture" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Lead Capture', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Collect user information and manage privacy settings.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            <?php esc_html_e('Email Capture', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <?php
                        // Require Email
                        chatbliss_render_field_wrapper('enable_email_block', __('Require Email to Chat', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->enable_email_block_callback();
                        }, __('Require users to enter their email before chatting. Shows for non-logged-in users.', 'chatbliss'));

                        // Email Form Content
                        chatbliss_render_field_wrapper('email_blocker_header', __('Email Form Content', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->email_blocker_header_content_callback();
                        }, __('HTML content shown above the email form.', 'chatbliss'));

                        // Email Button Text
                        chatbliss_render_field_wrapper('email_blocker_button', __('Submit Button Text', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->email_blocker_button_text_callback();
                        }, __('Text for the email form submit button.', 'chatbliss'));

                        // Require Name
                        chatbliss_render_field_wrapper('enable_name_field', __('Also Require Name', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->enable_name_field_callback();
                        }, __('Also require users to enter their name with email.', 'chatbliss'));

                        // Name Placeholder
                        chatbliss_render_field_wrapper('name_placeholder', __('Name Field Placeholder', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->name_field_placeholder_callback();
                        }, __('Placeholder text for the name input field.', 'chatbliss'));
                        ?>
                    </div>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <?php esc_html_e('Privacy & Compliance', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <?php
                        // Privacy Notice
                        chatbliss_render_field_wrapper('privacy_toggle', __('Privacy Notice', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_privacy_toggle_callback();
                        }, __('Show privacy notice below the chat widget.', 'chatbliss'));

                        // Complianz
                        chatbliss_render_field_wrapper('complianz_toggle', __('Complianz Integration', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_complianz_toggle_callback();
                        }, __('Apply Complianz consent logic to the chatbot (requires Complianz plugin).', 'chatbliss'));
                        ?>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 CHATBOT - QUICK QUESTIONS
                 ======================================== -->
            <div id="chatbot-quick-questions" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Quick Questions', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Pre-defined questions displayed above the chat input to help users get started.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <?php
                        // Quick Question 1
                        chatbliss_render_field_wrapper('popular_question_1', __('Quick Question 1', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_popular_question_1_callback();
                        });

                        // Quick Question 2
                        chatbliss_render_field_wrapper('popular_question_2', __('Quick Question 2', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_popular_question_2_callback();
                        });

                        // Quick Question 3
                        chatbliss_render_field_wrapper('popular_question_3', __('Quick Question 3', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_popular_question_3_callback();
                        });

                        // Additional Questions
                        chatbliss_render_field_wrapper('additional_questions', __('Additional Questions', 'chatbliss'), function() use ($admin_instance) {
                            $admin_instance->chatbliss_additional_popular_questions_callback();
                        }, __('Add as many quick questions as you need.', 'chatbliss'));
                        ?>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 CHATBOT - RATE LIMITS
                 ======================================== -->
            <div id="chatbot-rate-limits" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Rate Limits', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Set message limits for each user role to manage API usage.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-notice chatbliss-notice-info" style="margin-bottom: 24px;">
                    <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <div>
                        <strong><?php esc_html_e('Placeholders available:', 'chatbliss'); ?></strong>
                        <code>{limit}</code>, <code>{timeframe}</code>, <code>{count}</code>, <code>{remaining}</code>
                        <br>
                        <strong><?php esc_html_e('Markdown links supported:', 'chatbliss'); ?></strong>
                        <code>[Link text](https://example.com)</code>
                    </div>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <?php
                        // Render rate limits with accordion
                        chatbliss_render_rate_limits_accordion($admin_instance);
                        ?>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 API KEYS
                 ======================================== -->
            <div id="api-keys" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('API Keys', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Manage API keys for AI providers and integrations.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"/><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M2 14h2"/><path d="M20 14h2"/><path d="M15 13v2"/><path d="M9 13v2"/></svg>
                            <?php esc_html_e('AI Providers', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <table class="form-table">
                            <?php do_settings_fields('chatbliss-api-keys', 'chatbliss_api_keys_section'); ?>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 OPTIMIZATION
                 ======================================== -->
            <div id="optimization" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Optimization & Diagnostics', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Optimize performance, debug issues, and manage plugin settings.', 'chatbliss'); ?></p>
                </div>

                <!-- Script Loading Card -->
                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                            <?php esc_html_e('Script Loading', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <?php
                        $script_loading_strategy = isset($options['script_loading_strategy']) ? $options['script_loading_strategy'] : 'default';
                        ?>
                        <div class="chatbliss-field">
                            <label class="chatbliss-field-label"><?php esc_html_e('Script Loading Strategy', 'chatbliss'); ?></label>
                            <div class="chatbliss-field-control">
                                <select name="chatbliss_options[script_loading_strategy]" id="script_loading_strategy" class="chatbliss-select chatbliss-autosave-field">
                                    <option value="default" <?php selected($script_loading_strategy, 'default'); ?>><?php esc_html_e('Default (Immediate)', 'chatbliss'); ?></option>
                                    <option value="defer" <?php selected($script_loading_strategy, 'defer'); ?>><?php esc_html_e('Deferred', 'chatbliss'); ?></option>
                                    <option value="delay_1s" <?php selected($script_loading_strategy, 'delay_1s'); ?>><?php esc_html_e('Delay 1 Second', 'chatbliss'); ?></option>
                                    <option value="delay_3s" <?php selected($script_loading_strategy, 'delay_3s'); ?>><?php esc_html_e('Delay 3 Seconds', 'chatbliss'); ?></option>
                                    <option value="delay_5s" <?php selected($script_loading_strategy, 'delay_5s'); ?>><?php esc_html_e('Delay 5 Seconds', 'chatbliss'); ?></option>
                                    <option value="on_interaction" <?php selected($script_loading_strategy, 'on_interaction'); ?>><?php esc_html_e('On User Interaction', 'chatbliss'); ?></option>
                                </select>
                            </div>
                            <p class="chatbliss-field-description"><?php esc_html_e('Control when the chatbot script loads to improve page performance.', 'chatbliss'); ?></p>
                        </div>

                        <div class="chatbliss-notice chatbliss-notice-info" style="margin-top: 16px;">
                            <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <div>
                                <strong><?php esc_html_e('Loading Strategies:', 'chatbliss'); ?></strong>
                                <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                                    <li><strong><?php esc_html_e('Default:', 'chatbliss'); ?></strong> <?php esc_html_e('Script loads immediately in the footer. Best for sites where chat is critical.', 'chatbliss'); ?></li>
                                    <li><strong><?php esc_html_e('Deferred:', 'chatbliss'); ?></strong> <?php esc_html_e('Script loads after HTML parsing completes. Good balance of performance and availability.', 'chatbliss'); ?></li>
                                    <li><strong><?php esc_html_e('Delay:', 'chatbliss'); ?></strong> <?php esc_html_e('Script loads after a set delay. Helps improve LCP scores.', 'chatbliss'); ?></li>
                                    <li><strong><?php esc_html_e('On User Interaction:', 'chatbliss'); ?></strong> <?php esc_html_e('Script loads when user scrolls, moves mouse, or touches screen. Best for Core Web Vitals but chat appears with slight delay.', 'chatbliss'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Debug Mode Card -->
                <?php
                $debug_mode = isset($options['debug_mode']) ? $options['debug_mode'] : 'off';
                $debug_active = ($debug_mode === 'on');
                ?>
                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>
                            <?php esc_html_e('Debug Mode', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body">
                        <div class="chatbliss-field">
                            <label class="chatbliss-toggle">
                                <input type="checkbox" class="chatbliss-toggle-input" id="chatbliss_debug_mode" name="chatbliss_options[debug_mode]" value="on" <?php checked($debug_active); ?>>
                                <span class="chatbliss-toggle-switch"></span>
                                <span class="chatbliss-toggle-label"><?php esc_html_e('Enable Debug Logging', 'chatbliss'); ?></span>
                            </label>
                            <p class="chatbliss-field-description"><?php esc_html_e('Tracks settings changes, knowledge base errors, API issues, and embedding failures. Enable only when troubleshooting. Max 100 entries stored.', 'chatbliss'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Debug Log Viewer Card -->
                <div class="chatbliss-card">
                    <div class="chatbliss-card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            <?php esc_html_e('Debug Log', 'chatbliss'); ?>
                        </h3>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <span id="chatbliss-log-count" class="chatbliss-badge" style="display: none;"></span>
                            <button type="button" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm" id="chatbliss-refresh-log">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 12.5a10 10 0 0 1-18.8 4.2"/></svg>
                                <?php esc_html_e('Refresh', 'chatbliss'); ?>
                            </button>
                            <button type="button" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm" id="chatbliss-clear-log">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                <?php esc_html_e('Clear', 'chatbliss'); ?>
                            </button>
                        </div>
                    </div>
                    <div class="chatbliss-card-body">
                        <div id="chatbliss-debug-log" class="chatbliss-debug-log-viewer">
                            <div class="chatbliss-debug-log-empty">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.3;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                <p><?php esc_html_e('No log entries yet. Enable debug mode to start logging.', 'chatbliss'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Settings Tools Card -->
                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                            <?php esc_html_e('Settings Tools', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body">
                        <div class="chatbliss-tools-grid">
                            <!-- Export Settings -->
                            <div class="chatbliss-tool-item">
                                <div class="chatbliss-tool-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                </div>
                                <div class="chatbliss-tool-content">
                                    <h4><?php esc_html_e('Export Settings', 'chatbliss'); ?></h4>
                                    <p><?php esc_html_e('Download a JSON file of your current settings for backup or support. API keys are masked for security.', 'chatbliss'); ?></p>
                                    <button type="button" class="chatbliss-btn chatbliss-btn-secondary" id="chatbliss-export-settings">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                        <?php esc_html_e('Export Settings', 'chatbliss'); ?>
                                    </button>
                                </div>
                            </div>

                            <!-- Reset All Settings -->
                            <div class="chatbliss-tool-item chatbliss-tool-item-danger">
                                <div class="chatbliss-tool-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                </div>
                                <div class="chatbliss-tool-content">
                                    <h4><?php esc_html_e('Reset All Settings', 'chatbliss'); ?></h4>
                                    <p><?php esc_html_e('Reset all ChatBliss settings to their default values. This action cannot be undone.', 'chatbliss'); ?></p>
                                    <button type="button" class="chatbliss-btn chatbliss-btn-danger" id="chatbliss-reset-settings">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/></svg>
                                        <?php esc_html_e('Reset All Settings', 'chatbliss'); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reset Confirmation Modal -->
                <div id="chatbliss-reset-modal" class="chatbliss-modal" style="display: none;">
                    <div class="chatbliss-modal-backdrop"></div>
                    <div class="chatbliss-modal-content">
                        <div class="chatbliss-modal-header">
                            <h3><?php esc_html_e('Reset All Settings', 'chatbliss'); ?></h3>
                            <button type="button" class="chatbliss-modal-close" id="chatbliss-reset-modal-close">&times;</button>
                        </div>
                        <div class="chatbliss-modal-body">
                            <div class="chatbliss-notice chatbliss-notice-warning">
                                <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                <div>
                                    <strong><?php esc_html_e('Warning: This action cannot be undone!', 'chatbliss'); ?></strong>
                                    <p><?php esc_html_e('All your ChatBliss settings including API keys, customizations, and configurations will be permanently deleted.', 'chatbliss'); ?></p>
                                </div>
                            </div>
                            <div class="chatbliss-field" style="margin-top: 20px;">
                                <label class="chatbliss-field-label"><?php esc_html_e('Type RESET to confirm:', 'chatbliss'); ?></label>
                                <input type="text" id="chatbliss-reset-confirmation" class="chatbliss-input" placeholder="RESET" autocomplete="off">
                            </div>
                        </div>
                        <div class="chatbliss-modal-footer">
                            <button type="button" class="chatbliss-btn chatbliss-btn-secondary" id="chatbliss-reset-cancel"><?php esc_html_e('Cancel', 'chatbliss'); ?></button>
                            <button type="button" class="chatbliss-btn chatbliss-btn-danger" id="chatbliss-reset-confirm" disabled><?php esc_html_e('Reset All Settings', 'chatbliss'); ?></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 INTEGRATIONS - TOOLBAR
                 ======================================== -->
            <div id="integrations-toolbar" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Toolbar Settings', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Configure the chat toolbar and document upload features.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <table class="form-table">
                            <?php do_settings_fields('chatbliss-embed', 'chatbliss_pdf_intent_section'); ?>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 INTEGRATIONS - LOOPS
                 ======================================== -->
            <div id="integrations-loops" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Loops Integration', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Configure email capture with Loops for mailing list growth.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <table class="form-table">
                            <?php do_settings_fields('chatbliss-embed', 'chatbliss_loops_section'); ?>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 INTEGRATIONS - BRAVE SEARCH
                 ======================================== -->
            <div id="integrations-brave" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Brave Search', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Configure Brave Search API for web search capabilities.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <table class="form-table">
                            <?php do_settings_fields('chatbliss-embed', 'chatbliss_brave_section'); ?>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 INTEGRATIONS - SLACK
                 ======================================== -->
            <div id="integrations-slack" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Slack', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Connect your chatbot to Slack for live human support.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-notice chatbliss-notice-info" style="margin-bottom: 24px;">
                    <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <div>
                        <?php printf(
                            esc_html__('Visit our %s for setup instructions.', 'chatbliss'),
                            '<a href="https://chatbliss.ai/documentation/#slack_integration" target="_blank">' . esc_html__('documentation page', 'chatbliss') . '</a>'
                        ); ?>
                    </div>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <table class="form-table">
                            <?php do_settings_fields('chatbliss-embed', 'chatbliss_live_agent_section'); ?>
                        </table>
                    </div>
                </div>

                <div class="chatbliss-card" style="margin-top: 24px;">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            <?php esc_html_e('Test Connection', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body">
                        <p class="chatbliss-field-description" style="margin-bottom: 16px;">
                            <?php esc_html_e('Test your Slack bot token to verify it has the required permissions. This will check if the bot can authenticate and create channels.', 'chatbliss'); ?>
                        </p>
                        <button type="button" id="chatbliss-test-slack-connection" class="chatbliss-btn chatbliss-btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            <?php esc_html_e('Test Slack Connection', 'chatbliss'); ?>
                        </button>
                        <div id="chatbliss-slack-test-result" style="margin-top: 16px; display: none;"></div>
                    </div>
                </div>

                <div class="chatbliss-card" style="margin-top: 24px;">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <?php esc_html_e('Required OAuth Scopes', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body">
                        <p class="chatbliss-field-description" style="margin-bottom: 12px;">
                            <?php esc_html_e('Your Slack app needs these Bot Token Scopes (OAuth & Permissions > Scopes):', 'chatbliss'); ?>
                        </p>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 8px; background: #f8f9fa; padding: 16px; border-radius: 8px; font-family: monospace; font-size: 13px;">
                            <code style="background: #e9ecef; padding: 4px 8px; border-radius: 4px;">channels:manage</code>
                            <code style="background: #e9ecef; padding: 4px 8px; border-radius: 4px;">channels:read</code>
                            <code style="background: #e9ecef; padding: 4px 8px; border-radius: 4px;">chat:write</code>
                            <code style="background: #e9ecef; padding: 4px 8px; border-radius: 4px;">chat:write.public</code>
                            <code style="background: #e9ecef; padding: 4px 8px; border-radius: 4px;">groups:write</code>
                            <code style="background: #e9ecef; padding: 4px 8px; border-radius: 4px;">users:read</code>
                        </div>
                        <p class="chatbliss-field-description" style="margin-top: 12px;">
                            <?php esc_html_e('After adding scopes, reinstall the app to your workspace.', 'chatbliss'); ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 INTEGRATIONS - TELEGRAM
                 ======================================== -->
            <div id="integrations-telegram" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Telegram', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Connect your chatbot to Telegram for live human support.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-notice chatbliss-notice-info" style="margin-bottom: 24px;">
                    <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <div>
                        <?php esc_html_e('Telegram Live Agent requires a Telegram bot and a supergroup with forum topics enabled.', 'chatbliss'); ?>
                        <a href="https://chatbliss.ai/documentation-bot/" target="_blank" style="margin-left: 5px;"><?php esc_html_e('Chat with our advanced doc bot for assistance setting up.', 'chatbliss'); ?></a>
                    </div>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <table class="form-table">
                            <?php do_settings_fields('chatbliss-embed', 'chatbliss_telegram_section'); ?>
                        </table>
                    </div>
                </div>

                <div class="chatbliss-card" style="margin-top: 24px;">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                            <?php esc_html_e('Webhook Setup', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body">
                        <?php
                        $telegram_bot_token = $options['telegram_bot_token'] ?? '';
                        $telegram_webhook_secret = $options['telegram_webhook_secret'] ?? '';
                        $webhook_url = rest_url('chatbliss/v1/telegram-webhook');
                        ?>

                        <p class="chatbliss-field-description" style="margin-bottom: 8px;">
                            <strong><?php esc_html_e('Your Webhook URL:', 'chatbliss'); ?></strong>
                        </p>
                        <div class="chatbliss-webhook-url-display" style="margin-bottom: 20px;">
                            <code id="chatbliss-telegram-webhook-url"><?php echo esc_url($webhook_url); ?></code>
                            <button type="button" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm" onclick="navigator.clipboard.writeText(document.getElementById('chatbliss-telegram-webhook-url').textContent); this.textContent='Copied!'; setTimeout(() => this.textContent='Copy', 2000);">
                                <?php esc_html_e('Copy', 'chatbliss'); ?>
                            </button>
                        </div>

                        <?php if (!empty($telegram_bot_token)) : ?>
                            <p class="chatbliss-field-description" style="margin-bottom: 8px;">
                                <strong><?php esc_html_e('Register Webhook URL:', 'chatbliss'); ?></strong><br>
                                <?php esc_html_e('Copy and paste this URL into your browser to register the webhook with Telegram:', 'chatbliss'); ?>
                            </p>
                            <?php
                            $registration_url = 'https://api.telegram.org/bot' . $telegram_bot_token . '/setWebhook?url=' . urlencode($webhook_url);
                            if (!empty($telegram_webhook_secret)) {
                                $registration_url .= '&secret_token=' . urlencode($telegram_webhook_secret);
                            }
                            ?>
                            <div class="chatbliss-webhook-url-display" style="margin-bottom: 12px;">
                                <code id="chatbliss-telegram-registration-url" style="word-break: break-all; font-size: 12px;"><?php echo esc_url($registration_url); ?></code>
                                <button type="button" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm" onclick="navigator.clipboard.writeText(document.getElementById('chatbliss-telegram-registration-url').textContent); this.textContent='Copied!'; setTimeout(() => this.textContent='Copy', 2000);">
                                    <?php esc_html_e('Copy', 'chatbliss'); ?>
                                </button>
                            </div>
                            <p class="chatbliss-field-description" style="color: #22c55e;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                <?php esc_html_e('You should see {"ok":true,"result":true,"description":"Webhook was set"} after visiting the URL.', 'chatbliss'); ?>
                            </p>
                        <?php else : ?>
                            <p class="chatbliss-field-description" style="color: #f59e0b;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                                <?php esc_html_e('Enter your Bot Token above and save to generate the registration URL.', 'chatbliss'); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 THEME DESIGNER
                 ======================================== -->
            <div id="theme-designer" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Theme Designer', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Customize the visual appearance of your chatbot easily without code.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9.06 11.9 8.07-8.06a2.85 2.85 0 1 1 4.03 4.03l-8.06 8.08"/><path d="M7.07 14.94c-1.66 0-3 1.35-3 3.02 0 1.33-2.5 1.52-2 2.02 1.08 1.35 2.49 2.02 4 2.02 2.2 0 4-1.8 4-4.04a3.01 3.01 0 0 0-3-3.02z"/></svg>
                            <?php esc_html_e('Visual Settings', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body chatbliss-autosave-section">
                        <table class="form-table">
                            <tr class="chatbliss-field">
                                <th><label class="chatbliss-field-label" for="theme_primary_color"><?php esc_html_e('Primary Color', 'chatbliss'); ?></label></th>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <input type="color" id="theme_primary_color" name="chatbliss_options[theme_primary_color]" value="<?php echo esc_attr($options['theme_primary_color'] ?? '#212121'); ?>" class="chatbliss-color-picker chatbliss-autosave-field" style="width: 50px; height: 35px; padding: 0; border: none; cursor: pointer;">
                                        <span class="chatbliss-field-description" style="margin: 0;"><?php esc_html_e('Used for headers, bot messages, and primary buttons.', 'chatbliss'); ?></span>
                                    </div>
                                </td>
                            </tr>
                            <tr class="chatbliss-field">
                                <th><label class="chatbliss-field-label" for="theme_text_color"><?php esc_html_e('User Message Text', 'chatbliss'); ?></label></th>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <input type="color" id="theme_text_color" name="chatbliss_options[theme_text_color]" value="<?php echo esc_attr($options['theme_text_color'] ?? '#212121'); ?>" class="chatbliss-color-picker chatbliss-autosave-field" style="width: 50px; height: 35px; padding: 0; border: none; cursor: pointer;">
                                        <span class="chatbliss-field-description" style="margin: 0;"><?php esc_html_e('Used for user message text and borders.', 'chatbliss'); ?></span>
                                    </div>
                                </td>
                            </tr>
                            <tr class="chatbliss-field">
                                <th><label class="chatbliss-field-label" for="theme_font_family"><?php esc_html_e('Font Family', 'chatbliss'); ?></label></th>
                                <td>
                                    <select name="chatbliss_options[theme_font_family]" id="theme_font_family" class="chatbliss-select chatbliss-autosave-field">
                                        <option value="" <?php selected($options['theme_font_family'] ?? '', ''); ?>><?php esc_html_e('System Default', 'chatbliss'); ?></option>
                                        <option value="'Inter', sans-serif" <?php selected($options['theme_font_family'] ?? '', "'Inter', sans-serif"); ?>>Inter</option>
                                        <option value="'Roboto', sans-serif" <?php selected($options['theme_font_family'] ?? '', "'Roboto', sans-serif"); ?>>Roboto</option>
                                        <option value="'Montserrat', sans-serif" <?php selected($options['theme_font_family'] ?? '', "'Montserrat', sans-serif"); ?>>Montserrat</option>
                                        <option value="'Open Sans', sans-serif" <?php selected($options['theme_font_family'] ?? '', "'Open Sans', sans-serif"); ?>>Open Sans</option>
                                        <option value="'Lato', sans-serif" <?php selected($options['theme_font_family'] ?? '', "'Lato', sans-serif"); ?>>Lato</option>
                                    </select>
                                </td>
                            </tr>
                            <tr class="chatbliss-field">
                                <th><label class="chatbliss-field-label" for="theme_border_radius"><?php esc_html_e('Border Radius', 'chatbliss'); ?></label></th>
                                <td>
                                    <input type="number" id="theme_border_radius" name="chatbliss_options[theme_border_radius]" value="<?php echo esc_attr($options['theme_border_radius'] ?? '18'); ?>" class="chatbliss-input chatbliss-autosave-field" style="width: 80px;" min="0" max="40"> px
                                    <p class="chatbliss-field-description"><?php esc_html_e('Adjust the roundness of chat bubbles (Default: 18px).', 'chatbliss'); ?></p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 CSS CUSTOMIZATION
                 ======================================== -->
            <div id="css-customization" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('CSS Customization', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Add custom CSS to style the ChatBliss widget without editing core files. Changes apply instantly to the frontend.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            <?php esc_html_e('Custom CSS', 'chatbliss'); ?>
                        </h3>
                    </div>
                    <div class="chatbliss-card-body">
                        <div class="chatbliss-notice chatbliss-notice-info" style="margin-bottom: 20px;">
                            <svg class="chatbliss-notice-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <div>
                                <strong><?php esc_html_e('Target classes:', 'chatbliss'); ?></strong>
                                <code>.chatbliss-chatbot-wrapper</code>, <code>.floating-chatbot</code>, <code>.chatbot-top-bar</code>, <code>.chat-box</code>, <code>.bot-message</code>, <code>.chat-input</code>
                            </div>
                        </div>

                        <div class="chatbliss-field">
                            <label class="chatbliss-field-label" for="chatbliss_custom_css"><?php esc_html_e('Your Custom CSS', 'chatbliss'); ?></label>
                            <div class="chatbliss-field-control">
                                <textarea
                                    id="chatbliss_custom_css"
                                    name="chatbliss_options[custom_css]"
                                    rows="18"
                                    class="chatbliss-input"
                                    style="font-family: 'Courier New', Courier, monospace; font-size: 13px; line-height: 1.6; resize: vertical; width: 100%; background: #0f1117; color: #e2e8f0; border: 1px solid var(--chatbliss-border); border-radius: var(--chatbliss-radius); padding: 14px;"
                                    placeholder="/* Example: Change top bar color */&#10;.chatbot-top-bar {&#10;  background: #1a1a2e !important;&#10;}&#10;&#10;/* Example: Bot bubble style */&#10;.bot-message {&#10;  border-radius: 12px !important;&#10;}"
                                    spellcheck="false"
                                ><?php echo esc_textarea($options['custom_css'] ?? ''); ?></textarea>
                            </div>
                            <p class="chatbliss-field-description"><?php esc_html_e('CSS is injected in <style> tags on the frontend. Use !important when overriding existing rules.', 'chatbliss'); ?></p>
                        </div>

                        <div style="display: flex; gap: 12px; margin-top: 20px; align-items: center;">
                            <button type="button" id="chatbliss-save-custom-css" class="chatbliss-btn chatbliss-btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                <?php esc_html_e('Save CSS', 'chatbliss'); ?>
                            </button>
                            <span id="chatbliss-css-save-status" style="font-size: 13px; color: var(--chatbliss-success); display: none; align-items: center; gap: 6px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                <?php esc_html_e('Saved successfully', 'chatbliss'); ?>
                            </span>
                        </div>

                        <script>
                        (function($){
                            $('#chatbliss-save-custom-css').on('click', function(){
                                var $btn = $(this);
                                var $status = $('#chatbliss-css-save-status');
                                var css = $('#chatbliss_custom_css').val();

                                $btn.prop('disabled', true);
                                $btn.find('span.btn-text').text('<?php esc_html_e('Saving...', 'chatbliss'); ?>');

                                $.post(ajaxurl, {
                                    action: 'chatbliss_save_custom_css',
                                    nonce: '<?php echo esc_js(wp_create_nonce('chatbliss_save_custom_css')); ?>',
                                    custom_css: css
                                }, function(response){
                                    $btn.prop('disabled', false);
                                    $btn.find('span.btn-text').text('<?php esc_html_e('Save CSS', 'chatbliss'); ?>');
                                    if (response && response.success) {
                                        $status.css('display','inline-flex').show();
                                        setTimeout(function(){ $status.fadeOut(); }, 3000);
                                    }
                                });
                            });
                        })(jQuery);
                        </script>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 TUTORIALS
                 ======================================== -->
            <div id="tutorials" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Video Tutorials', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Learn how to get the most out of ChatBliss with our video guides.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-card" style="margin-bottom: 24px;">
                    <div class="chatbliss-card-body">
                        <div style="display: flex; align-items: flex-start; gap: 16px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--chatbliss-warning); flex-shrink: 0;"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                            <div>
                                <h3 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 600;"><?php esc_html_e('Need Help?', 'chatbliss'); ?></h3>
                                <p style="margin: 0 0 12px 0; color: var(--chatbliss-text-secondary);"><?php esc_html_e('If you\'re having trouble or believe something is not working as expected, please submit a support ticket.', 'chatbliss'); ?></p>
                                <a href="https://wordpress.org/support/plugin/chatbliss-basic/" target="_blank" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 9a2 2 0 0 1-2 2H6l-4 4V4c0-1.1.9-2 2-2h8a2 2 0 0 1 2 2v5Z"/><path d="M18 9h2a2 2 0 0 1 2 2v11l-4-4h-6a2 2 0 0 1-2-2v-1"/></svg>
                                    <?php esc_html_e('Submit Support Ticket', 'chatbliss'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="chatbliss-tutorials-grid">
                    <?php
                    $tutorials = array(
                        array(
                            'title' => __('Quick Setup with ChatBliss', 'chatbliss'),
                            'description' => __('Learn how to quickly setup and understand how your chatbot works.', 'chatbliss'),
                            'url' => 'https://www.youtube.com/watch?v=3BqoiyWaQiM&t'
                        ),
                        array(
                            'title' => __('AI Content Generation', 'chatbliss'),
                            'description' => __('Generate full blog posts and landing pages with AI—from prompt to publish in minutes.', 'chatbliss'),
                            'url' => 'https://www.youtube.com/watch?v=n8TeEeHpxs4'
                        ),
                        array(
                            'title' => __('Chat With Your GSC Data', 'chatbliss'),
                            'description' => __('Find content gaps, quick win keywords, and SEO opportunities by chatting with your Google Search Console data using the Admin Assistant add-on.', 'chatbliss'),
                            'url' => 'https://www.youtube.com/watch?v=ytgMou_7SZA&t=2s'
                        ),
                        array(
                            'title' => __('AI Theme Generator', 'chatbliss'),
                            'description' => __('Learn how to instantly restyle your chatbot using plain English prompts with real-time previews.', 'chatbliss'),
                            'url' => 'https://www.youtube.com/watch?v=rSQDW2qbtRU&t'
                        ),
                        array(
                            'title' => __('ChatBliss Forms', 'chatbliss'),
                            'description' => __('Create and manage smart forms that automatically trigger during chat conversations.', 'chatbliss'),
                            'url' => 'https://www.youtube.com/watch?v=3MrWy5dRalA'
                        ),
                        array(
                            'title' => __('Admin Assistant Add-on', 'chatbliss'),
                            'description' => __('Bring a ChatGPT-like experience directly inside your WordPress dashboard.', 'chatbliss'),
                            'url' => 'https://youtu.be/AdEA1k-UCFM'
                        ),
                        array(
                            'title' => __('Chat Themes', 'chatbliss'),
                            'description' => __('Customize appearance with real-time previews to match your brand.', 'chatbliss'),
                            'url' => 'https://youtu.be/MfbB9mZi6ag'
                        ),
                        array(
                            'title' => __('WooCommerce Integration', 'chatbliss'),
                            'description' => __('Provide product recommendations and shopping assistance to customers.', 'chatbliss'),
                            'url' => 'https://www.youtube.com/watch?v=WsqAppHRGdA'
                        ),
                        array(
                            'title' => __('Knowledge Base Setup', 'chatbliss'),
                            'description' => __('Set up your knowledge base using PDFs, sitemaps, and manual entries.', 'chatbliss'),
                            'url' => 'https://www.youtube.com/watch?v=8Ztjs66-VTo'
                        ),
                        array(
                            'title' => __('Document Chat', 'chatbliss'),
                            'description' => __('Chat with PDF and Word documents for enhanced document analysis.', 'chatbliss'),
                            'url' => 'https://www.youtube.com/watch?v=j_c45WWCTG0'
                        ),
                        array(
                            'title' => __('Perplexity Integration', 'chatbliss'),
                            'description' => __('Enable real-time web search capabilities for your chatbot.', 'chatbliss'),
                            'url' => 'https://youtu.be/wpKkbt24-bo'
                        ),
                        array(
                            'title' => __('Brave Search Intent', 'chatbliss'),
                            'description' => __('Leverage Brave Search for improved query understanding.', 'chatbliss'),
                            'url' => 'https://www.youtube.com/watch?v=7vDL5H7vToc'
                        ),
                        array(
                            'title' => __('Loops Email Capture', 'chatbliss'),
                            'description' => __('Set up email capture with Loops to grow your mailing list.', 'chatbliss'),
                            'url' => 'https://www.youtube.com/watch?v=CNgm5TYDyTc'
                        ),
                        array(
                            'title' => __('AI Agent Testing', 'chatbliss'),
                            'description' => __('Evaluate and improve your chatbot\'s performance and accuracy.', 'chatbliss'),
                            'url' => 'https://www.youtube.com/watch?v=A0jowbpyX54'
                        ),
                    );

                    foreach ($tutorials as $tutorial): ?>
                    <div class="chatbliss-tutorial-card">
                        <div class="chatbliss-tutorial-content">
                            <h3 class="chatbliss-tutorial-title"><?php echo esc_html($tutorial['title']); ?></h3>
                            <p class="chatbliss-tutorial-description"><?php echo esc_html($tutorial['description']); ?></p>
                            <a href="<?php echo esc_url($tutorial['url']); ?>" target="_blank" rel="noopener" class="chatbliss-tutorial-link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                <?php esc_html_e('Watch Tutorial', 'chatbliss'); ?>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- =====================================================
                 TESTING SECTION
                 ===================================================== -->
            <div id="testing" class="chatbliss-section">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Testing', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Test your chatbot and inspect debug data in real time.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-testing-layout">
                    <!-- Left Column: Debug Panel -->
                    <div class="chatbliss-testing-debug-panel">
                        <!-- Quick Actions -->
                        <div class="chatbliss-card">
                            <div class="chatbliss-card-body">
                                <h3 class="chatbliss-testing-section-title"><?php esc_html_e('Quick Actions', 'chatbliss'); ?></h3>
                                <div class="chatbliss-testing-actions-row">
                                    <button type="button" class="chatbliss-testing-btn chatbliss-testing-btn-danger" id="chatbliss-testing-clear-session">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        <?php esc_html_e('Clear Chat Session', 'chatbliss'); ?>
                                    </button>
                                    <button type="button" class="chatbliss-testing-btn chatbliss-testing-btn-secondary" id="chatbliss-testing-clear-debug">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M2 12h20"/></svg>
                                        <?php esc_html_e('Clear Debug Log', 'chatbliss'); ?>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Last Query Analysis -->
                        <div class="chatbliss-card">
                            <div class="chatbliss-card-body">
                                <h3 class="chatbliss-testing-section-title"><?php esc_html_e('Last Query Analysis', 'chatbliss'); ?></h3>

                                <div class="chatbliss-testing-field">
                                    <label><?php esc_html_e('Similarity Threshold', 'chatbliss'); ?></label>
                                    <span id="chatbliss-testing-threshold"><?php esc_html_e('Loading...', 'chatbliss'); ?></span>
                                </div>

                                <div class="chatbliss-testing-field">
                                    <label><?php esc_html_e('User Query', 'chatbliss'); ?></label>
                                    <div id="chatbliss-testing-last-query" class="chatbliss-testing-query-display"><?php esc_html_e('Waiting for next query...', 'chatbliss'); ?></div>
                                </div>

                                <div class="chatbliss-testing-field">
                                    <label><?php esc_html_e('Approved URLs for Citations', 'chatbliss'); ?></label>
                                    <div id="chatbliss-testing-approved-urls" class="chatbliss-testing-results">
                                        <div class="chatbliss-testing-no-data"><?php esc_html_e('No URL data yet', 'chatbliss'); ?></div>
                                    </div>
                                </div>

                                <div class="chatbliss-testing-field">
                                    <label><?php esc_html_e('Document Matches', 'chatbliss'); ?></label>
                                    <div id="chatbliss-testing-similarity-scores" class="chatbliss-testing-results">
                                        <div class="chatbliss-testing-no-data"><?php esc_html_e('No query data yet', 'chatbliss'); ?></div>
                                    </div>
                                </div>

                                <div class="chatbliss-testing-field">
                                    <label><?php esc_html_e('Actions Triggered', 'chatbliss'); ?></label>
                                    <div id="chatbliss-testing-action-scores" class="chatbliss-testing-results">
                                        <div class="chatbliss-testing-no-data"><?php esc_html_e('No action data yet', 'chatbliss'); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- System Information -->
                        <div class="chatbliss-card">
                            <div class="chatbliss-card-body">
                                <h3 class="chatbliss-testing-section-title"><?php esc_html_e('System Information', 'chatbliss'); ?></h3>

                                <div class="chatbliss-testing-field">
                                    <label><?php esc_html_e('System Prompt', 'chatbliss'); ?></label>
                                    <div id="chatbliss-testing-system-prompt" class="chatbliss-testing-system-prompt"><?php esc_html_e('Loading...', 'chatbliss'); ?></div>
                                </div>

                                <div class="chatbliss-testing-field">
                                    <label><?php esc_html_e('Knowledge Base', 'chatbliss'); ?></label>
                                    <span id="chatbliss-testing-kb-status"><?php esc_html_e('Checking...', 'chatbliss'); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Debug Log -->
                        <div class="chatbliss-card">
                            <div class="chatbliss-card-body">
                                <h3 class="chatbliss-testing-section-title"><?php esc_html_e('Debug Log', 'chatbliss'); ?></h3>
                                <div id="chatbliss-testing-debug-console" class="chatbliss-testing-debug-console">
                                    <div class="chatbliss-testing-debug-entry"><?php esc_html_e('Debug panel ready - send a message to begin...', 'chatbliss'); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Chatbot Replica -->
                    <div class="chatbliss-testing-chatbot-column">
                        <div class="chatbliss-testing-chatbot-scope">
                            <?php
                            // Render the chatbot inline for testing
                            echo do_shortcode('[chatbliss_chatbot floating="no" bot_id="testing"]');
                            ?>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sidebar navigation
        const navLinks = document.querySelectorAll('.chatbliss-nav-link, .chatbliss-nav-sub-link');
        const sections = document.querySelectorAll('.chatbliss-section');
        const navItems = document.querySelectorAll('.chatbliss-nav-item');

        function showSection(target) {
            // Show target section
            sections.forEach(section => {
                section.classList.remove('active');
                if (section.id === target) {
                    section.classList.add('active');
                }
            });

            // Scroll content area to top
            const contentArea = document.querySelector('.chatbliss-content');
            if (contentArea) {
                contentArea.scrollTop = 0;
            }
        }

        function setActiveNav(clickedLink) {
            // Remove active from all links
            navLinks.forEach(l => l.classList.remove('active'));

            // Add active to clicked link
            clickedLink.classList.add('active');

            // If clicking a sub-link, also highlight parent
            if (clickedLink.classList.contains('chatbliss-nav-sub-link')) {
                const parent = clickedLink.closest('.chatbliss-nav-item');
                if (parent) {
                    parent.querySelector('.chatbliss-nav-link').classList.add('active');
                }
            }
        }

        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const target = this.dataset.target;
                const parentItem = this.closest('.chatbliss-nav-item');
                const hasSubmenu = parentItem && parentItem.querySelector('.chatbliss-nav-sub');

                // If this is a parent nav link WITH children (expandable menu)
                if (this.classList.contains('chatbliss-nav-link') && hasSubmenu) {
                    const wasExpanded = parentItem.classList.contains('expanded');

                    // Collapse all other expandable items
                    navItems.forEach(item => {
                        if (item !== parentItem && item.querySelector('.chatbliss-nav-sub')) {
                            item.classList.remove('expanded');
                        }
                    });

                    // Toggle this item
                    parentItem.classList.toggle('expanded');

                    // If expanding, show the first sub-item's content and mark it active
                    if (!wasExpanded) {
                        const firstSubLink = parentItem.querySelector('.chatbliss-nav-sub-link');
                        if (firstSubLink) {
                            const firstTarget = firstSubLink.dataset.target;
                            showSection(firstTarget);
                            setActiveNav(firstSubLink);
                            // Also mark parent as active
                            this.classList.add('active');
                            history.replaceState(null, null, '#' + firstTarget);
                        }
                    }
                }
                // If this is a nav link WITHOUT children (like API Keys, Tutorials)
                else if (this.classList.contains('chatbliss-nav-link') && !hasSubmenu && target) {
                    // Collapse all expandable items
                    navItems.forEach(item => {
                        if (item.querySelector('.chatbliss-nav-sub')) {
                            item.classList.remove('expanded');
                        }
                    });

                    // Show the section
                    showSection(target);
                    setActiveNav(this);
                    history.replaceState(null, null, '#' + target);
                }
                // If this is a sub-link
                else if (this.classList.contains('chatbliss-nav-sub-link') && target) {
                    // Ensure parent stays expanded
                    if (parentItem) {
                        parentItem.classList.add('expanded');
                    }
                    showSection(target);
                    setActiveNav(this);
                    history.replaceState(null, null, '#' + target);
                }
            });
        });

        // Handle initial hash
        const hash = window.location.hash.slice(1);
        if (hash) {
            const targetLink = document.querySelector('[data-target="' + hash + '"]');
            if (targetLink) {
                // Expand parent if it's a sub-link
                const parentItem = targetLink.closest('.chatbliss-nav-item');
                if (parentItem && targetLink.classList.contains('chatbliss-nav-sub-link')) {
                    parentItem.classList.add('expanded');
                }
                showSection(hash);
                setActiveNav(targetLink);
            }
        }

        // Rate limit accordion
        const rateLimitHeaders = document.querySelectorAll('.chatbliss-rate-limit-header');
        rateLimitHeaders.forEach(header => {
            header.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const item = this.closest('.chatbliss-rate-limit-item');
                item.classList.toggle('expanded');
            });
        });

        // =====================================================
        // Mobile Menu Functionality
        // =====================================================
        const mobileMenuBtn = document.querySelector('.chatbliss-mobile-menu-btn');
        const mobileMenuClose = document.querySelector('.chatbliss-mobile-menu-close');
        const mobileMenu = document.querySelector('.chatbliss-mobile-menu');
        const mobileOverlay = document.querySelector('.chatbliss-mobile-overlay');
        const mobileNavLinks = document.querySelectorAll('.chatbliss-mobile-nav-link, .chatbliss-mobile-nav-sub-link');

        function openMobileMenu() {
            mobileMenu.classList.add('open');
            mobileOverlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobileMenu.classList.remove('open');
            mobileOverlay.classList.remove('open');
            document.body.style.overflow = '';
        }

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', openMobileMenu);
        }

        if (mobileMenuClose) {
            mobileMenuClose.addEventListener('click', closeMobileMenu);
        }

        if (mobileOverlay) {
            mobileOverlay.addEventListener('click', closeMobileMenu);
        }

        // Mobile navigation links
        mobileNavLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const target = this.dataset.target;
                const parentId = this.dataset.parent;

                // If this is an expandable parent link
                if (parentId && !target) {
                    const subNav = document.querySelector('.chatbliss-mobile-nav-sub[data-parent="' + parentId + '"]');
                    if (subNav) {
                        const isExpanded = subNav.classList.contains('expanded');
                        // Collapse all sub navs
                        document.querySelectorAll('.chatbliss-mobile-nav-sub').forEach(nav => {
                            nav.classList.remove('expanded');
                        });
                        document.querySelectorAll('.chatbliss-mobile-nav-link').forEach(l => {
                            l.classList.remove('expanded');
                        });
                        // Toggle this one
                        if (!isExpanded) {
                            subNav.classList.add('expanded');
                            this.classList.add('expanded');
                        }
                    }
                }
                // If this is a direct link or sub-link with a target
                else if (target) {
                    // Update mobile nav active state
                    document.querySelectorAll('.chatbliss-mobile-nav-link, .chatbliss-mobile-nav-sub-link').forEach(l => {
                        l.classList.remove('active');
                    });
                    this.classList.add('active');

                    // Also update desktop sidebar nav
                    const desktopLink = document.querySelector('.chatbliss-sidebar [data-target="' + target + '"]');
                    if (desktopLink) {
                        setActiveNav(desktopLink);
                        const parentItem = desktopLink.closest('.chatbliss-nav-item');
                        if (parentItem && desktopLink.classList.contains('chatbliss-nav-sub-link')) {
                            parentItem.classList.add('expanded');
                        }
                    }

                    // Show section and close menu
                    showSection(target);
                    history.replaceState(null, null, '#' + target);
                    closeMobileMenu();
                }
            });
        });

        // Close mobile menu on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && mobileMenu && mobileMenu.classList.contains('open')) {
                closeMobileMenu();
            }
        });
    });
    </script>
    <?php
}

/**
 * Helper function to render a field with consistent wrapper
 */
function chatbliss_render_field_wrapper($id, $label, $callback, $description = '') {
    ?>
    <div class="chatbliss-field">
        <label class="chatbliss-field-label"><?php echo esc_html($label); ?></label>
        <div class="chatbliss-field-control">
            <?php $callback(); ?>
        </div>
        <?php if ($description): ?>
        <p class="chatbliss-field-description"><?php echo esc_html($description); ?></p>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Render rate limits as collapsible accordion
 */
function chatbliss_render_rate_limits_accordion($admin_instance) {
    $all_options = get_option('chatbliss_options', []);
    $rate_limits = array('1', '3', '5', '10', '15', '20', '50', '100', 'unlimited');
    $timeframes = array(
        'hourly' => __('Per Hour', 'chatbliss'),
        'daily' => __('Per Day', 'chatbliss'),
        'weekly' => __('Per Week', 'chatbliss'),
        'monthly' => __('Per Month', 'chatbliss')
    );

    $roles = wp_roles()->get_names();
    $roles['logged_out'] = __('Logged Out Users', 'chatbliss');

    echo '<div class="chatbliss-rate-limits">';

    foreach ($roles as $role_id => $role_name) {
        $default_limit = ($role_id === 'logged_out') ? '10' : '100';
        $default_timeframe = 'daily';
        $default_message = __('Rate limit exceeded. Please try again later.', 'chatbliss');

        $selected_limit = isset($all_options['rate_limits'][$role_id]['limit'])
            ? $all_options['rate_limits'][$role_id]['limit']
            : $default_limit;

        $selected_timeframe = isset($all_options['rate_limits'][$role_id]['timeframe'])
            ? $all_options['rate_limits'][$role_id]['timeframe']
            : $default_timeframe;

        $custom_message = isset($all_options['rate_limits'][$role_id]['message'])
            ? $all_options['rate_limits'][$role_id]['message']
            : $default_message;

        $timeframe_label = isset($timeframes[$selected_timeframe]) ? $timeframes[$selected_timeframe] : $selected_timeframe;
        ?>
        <div class="chatbliss-rate-limit-item">
            <div class="chatbliss-rate-limit-header">
                <span class="chatbliss-rate-limit-role"><?php echo esc_html($role_name); ?></span>
                <div class="chatbliss-rate-limit-summary">
                    <span class="chatbliss-rate-limit-badge"><?php echo esc_html($selected_limit . ' / ' . $timeframe_label); ?></span>
                    <svg class="chatbliss-rate-limit-arrow" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
            </div>
            <div class="chatbliss-rate-limit-body chatbliss-autosave-section">
                <div class="chatbliss-rate-limit-controls">
                    <div class="chatbliss-field">
                        <label class="chatbliss-field-label" for="rate_limits_<?php echo esc_attr($role_id); ?>_limit"><?php esc_html_e('Limit', 'chatbliss'); ?></label>
                        <select id="rate_limits_<?php echo esc_attr($role_id); ?>_limit"
                                name="chatbliss_options[rate_limits][<?php echo esc_attr($role_id); ?>][limit]"
                                class="chatbliss-select chatbliss-autosave-field">
                            <?php foreach ($rate_limits as $limit): ?>
                            <option value="<?php echo esc_attr($limit); ?>" <?php selected($selected_limit, $limit); ?>><?php echo esc_html($limit); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="chatbliss-field">
                        <label class="chatbliss-field-label" for="rate_limits_<?php echo esc_attr($role_id); ?>_timeframe"><?php esc_html_e('Timeframe', 'chatbliss'); ?></label>
                        <select id="rate_limits_<?php echo esc_attr($role_id); ?>_timeframe"
                                name="chatbliss_options[rate_limits][<?php echo esc_attr($role_id); ?>][timeframe]"
                                class="chatbliss-select chatbliss-autosave-field">
                            <?php foreach ($timeframes as $value => $label): ?>
                            <option value="<?php echo esc_attr($value); ?>" <?php selected($selected_timeframe, $value); ?>><?php echo esc_html($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="chatbliss-field">
                    <label class="chatbliss-field-label" for="rate_limits_<?php echo esc_attr($role_id); ?>_message"><?php esc_html_e('Custom Message', 'chatbliss'); ?></label>
                    <textarea id="rate_limits_<?php echo esc_attr($role_id); ?>_message"
                              name="chatbliss_options[rate_limits][<?php echo esc_attr($role_id); ?>][message]"
                              class="chatbliss-textarea chatbliss-autosave-field"
                              rows="2"
                              placeholder="<?php esc_attr_e('Message shown when rate limit is reached', 'chatbliss'); ?>"><?php echo esc_textarea($custom_message); ?></textarea>
                </div>
            </div>
        </div>
        <?php
    }

    echo '</div>';
}
