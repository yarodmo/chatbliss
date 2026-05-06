<?php
/**
 * ChatBliss Pro & Extensions Page - Consolidated Sidebar Navigation
 *
 * @package ChatBliss
 * @since 2.7.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render the consolidated Pro & Extensions page
 */
function chatbliss_render_pro_page($admin_instance, $addons_config) {
    $is_activated = $admin_instance->is_activated();
    $plugin_url = plugin_dir_url(dirname(__FILE__));

    // License data
    $license_status = get_option('chatbliss_license_status', 'inactive');
    $license_email = get_option('chatbliss_pro_email', '');
    $license_key = get_option('chatbliss_activation_key', '');
    $current_domain = parse_url(home_url(), PHP_URL_HOST);
    $is_domain_linked = $admin_instance->is_current_activation_linked($current_domain);
    $license_management_url = 'https://chatbliss.ai/my-account/orders/';

    // Mask the license key for display
    $masked_key = '';
    if (!empty($license_key)) {
        $masked_key = str_repeat('•', max(0, strlen($license_key) - 4)) . substr($license_key, -4);
    }

    // Count addon statuses
    $active_count = 0;
    $installed_count = 0;
    foreach ($addons_config as $slug => $addon) {
        $status = chatbliss_get_addon_status_info($addon['plugin_file'], $addon['config_page']);
        if ($status['status'] === 'active') {
            $active_count++;
            $installed_count++;
        } elseif ($status['status'] === 'inactive') {
            $installed_count++;
        }
    }
    ?>
    <div class="chatbliss-admin-wrapper chatbliss-pro-wrapper">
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
                <span class="chatbliss-mobile-menu-title"><?php esc_html_e('Pro & Extensions', 'chatbliss'); ?></span>
                <button type="button" class="chatbliss-mobile-menu-close" aria-label="<?php esc_attr_e('Close menu', 'chatbliss'); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <nav class="chatbliss-mobile-menu-nav">
                <!-- License Status (Mobile) -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('License', 'chatbliss'); ?></div>
                    <div class="chatbliss-mobile-license-status">
                        <span class="chatbliss-license-badge <?php echo $license_status === 'active' ? 'active' : 'inactive'; ?>">
                            <?php echo $license_status === 'active' ? esc_html__('Active', 'chatbliss') : esc_html__('Inactive', 'chatbliss'); ?>
                        </span>
                    </div>
                </div>

                <!-- Extensions Section (Mobile) -->
                <div class="chatbliss-mobile-nav-section">
                    <div class="chatbliss-mobile-nav-section-title"><?php esc_html_e('Extensions', 'chatbliss'); ?></div>
                    <button class="chatbliss-mobile-nav-link active" data-target="overview">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                        <span><?php esc_html_e('Overview', 'chatbliss'); ?></span>
                    </button>
                    <?php foreach ($addons_config as $slug => $addon):
                        $status = chatbliss_get_addon_status_info($addon['plugin_file'], $addon['config_page']);
                    ?>
                    <button class="chatbliss-mobile-nav-link chatbliss-addon-nav-link" data-target="addon-<?php echo esc_attr($slug); ?>">
                        <span class="chatbliss-addon-status-dot <?php echo esc_attr($status['status']); ?>"></span>
                        <span><?php echo esc_html(!empty($addon['sidebar_title']) ? $addon['sidebar_title'] : str_replace('ChatBliss ', '', $addon['title'])); ?></span>
                    </button>
                    <?php endforeach; ?>
                </div>
            </nav>
        </div>

        <!-- Sidebar Navigation -->
        <aside class="chatbliss-sidebar chatbliss-pro-sidebar">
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
                <!-- License Status - Simple Badge -->
                <div class="chatbliss-nav-section chatbliss-license-section">
                    <div class="chatbliss-nav-section-title"><?php esc_html_e('License', 'chatbliss'); ?></div>
                    <div class="chatbliss-sidebar-license-status">
                        <span class="chatbliss-license-badge <?php echo $license_status === 'active' ? 'active' : 'inactive'; ?>">
                            <?php echo $license_status === 'active' ? esc_html__('Active', 'chatbliss') : esc_html__('Inactive', 'chatbliss'); ?>
                        </span>
                    </div>
                </div>

                <!-- Extensions Section -->
                <div class="chatbliss-nav-section chatbliss-extensions-section">
                    <div class="chatbliss-nav-section-title">
                        <?php esc_html_e('Extensions', 'chatbliss'); ?>
                        <span class="chatbliss-nav-section-count"><?php echo esc_html(count($addons_config)); ?></span>
                    </div>

                    <div class="chatbliss-nav-item" data-section="overview">
                        <button class="chatbliss-nav-link active" data-target="overview">
                            <span class="chatbliss-nav-link-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                            </span>
                            <span class="chatbliss-nav-link-text"><?php esc_html_e('Overview', 'chatbliss'); ?></span>
                        </button>
                    </div>

                    <?php foreach ($addons_config as $slug => $addon):
                        $status = chatbliss_get_addon_status_info($addon['plugin_file'], $addon['config_page']);
                    ?>
                    <div class="chatbliss-nav-item chatbliss-addon-item" data-section="addon-<?php echo esc_attr($slug); ?>">
                        <button class="chatbliss-nav-link chatbliss-addon-nav-link" data-target="addon-<?php echo esc_attr($slug); ?>">
                            <span class="chatbliss-addon-status-dot <?php echo esc_attr($status['status']); ?>"></span>
                            <span class="chatbliss-nav-link-text"><?php echo esc_html(!empty($addon['sidebar_title']) ? $addon['sidebar_title'] : str_replace('ChatBliss ', '', $addon['title'])); ?></span>
                        </button>
                    </div>
                    <?php endforeach; ?>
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
        <main class="chatbliss-content chatbliss-pro-content">
            <?php if (!$is_activated): ?>
            <div class="chatbliss-pro-banner">
                <div class="chatbliss-pro-banner-content">
                    <h3 class="chatbliss-pro-banner-title"><?php esc_html_e('Stop paying $50–200/month for AI chatbot tools.', 'chatbliss'); ?></h3>
                    <p class="chatbliss-pro-banner-text"><?php esc_html_e('One payment unlocks every ChatBliss Pro add-on for life — WooCommerce sales, Google Search Console insights, AI-generated chatbot themes, lead-capture forms, unlimited bots, image analysis, and more. No renewals. No surprise bills.', 'chatbliss'); ?></p>
                </div>
                <a href="https://chatbliss.ai/" target="_blank" class="chatbliss-pro-banner-btn"><span><?php esc_html_e('Get Lifetime Access →', 'chatbliss'); ?></span></a>
            </div>
            <?php endif; ?>

            <!-- Overview Section -->
            <div id="overview" class="chatbliss-section active">
                <div class="chatbliss-content-header">
                    <h1 class="chatbliss-content-title"><?php esc_html_e('Pro & Extensions', 'chatbliss'); ?></h1>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Manage your license and extend ChatBliss with powerful add-ons. All add-ons are available for download from the Downloads page in your ChatBliss account.', 'chatbliss'); ?></p>
                </div>

                <!-- License Management Card -->
                <div class="chatbliss-card chatbliss-license-mgmt-card">
                    <div class="chatbliss-card-header">
                        <h3 class="chatbliss-card-title">
                            <svg class="chatbliss-card-title-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
                            <?php esc_html_e('License Management', 'chatbliss'); ?>
                        </h3>
                        <span class="chatbliss-license-main-badge <?php echo $license_status === 'active' ? 'active' : 'inactive'; ?>">
                            <?php echo $license_status === 'active' ? esc_html__('Active', 'chatbliss') : esc_html__('Inactive', 'chatbliss'); ?>
                        </span>
                    </div>
                    <div class="chatbliss-card-body">
                        <?php if ($license_status === 'active'): ?>
                            <!-- Active License Display -->
                            <div class="chatbliss-license-info-grid">
                                <div class="chatbliss-license-info-item">
                                    <span class="chatbliss-license-info-label"><?php esc_html_e('Domain', 'chatbliss'); ?></span>
                                    <span class="chatbliss-license-info-value">
                                        <?php echo esc_html($current_domain); ?>
                                        <?php if ($is_domain_linked): ?>
                                            <span class="chatbliss-domain-linked"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> <?php esc_html_e('Linked', 'chatbliss'); ?></span>
                                        <?php else: ?>
                                            <button type="button" id="link-domain-button" class="chatbliss-link-domain-btn"><?php esc_html_e('Link Domain', 'chatbliss'); ?></button>
                                            <span id="domain-link-status"></span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <div class="chatbliss-license-info-item">
                                    <span class="chatbliss-license-info-label"><?php esc_html_e('Email', 'chatbliss'); ?></span>
                                    <span class="chatbliss-license-info-value"><?php echo esc_html($license_email); ?></span>
                                </div>
                                <div class="chatbliss-license-info-item">
                                    <span class="chatbliss-license-info-label"><?php esc_html_e('License Key', 'chatbliss'); ?></span>
                                    <span class="chatbliss-license-info-value">
                                        <code class="chatbliss-license-key-code"><?php echo esc_html($license_key); ?></code>
                                    </span>
                                </div>
                            </div>

                            <div class="chatbliss-license-footer-actions">
                                <a href="<?php echo esc_url($license_management_url); ?>" target="_blank" class="chatbliss-btn chatbliss-btn-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                    <?php esc_html_e('Manage Account', 'chatbliss'); ?>
                                </a>
                                <button type="button" id="deactivate-license-button" class="chatbliss-btn chatbliss-btn-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    <?php esc_html_e('Deactivate License', 'chatbliss'); ?>
                                </button>
                                <span id="deactivate-status"></span>
                            </div>
                        <?php else: ?>
                            <!-- Activation Form -->
                            <form id="chatbliss-activation-form" class="chatbliss-activation-form">
                                <div class="chatbliss-form-row">
                                    <div class="chatbliss-field">
                                        <label class="chatbliss-field-label" for="chatbliss_pro_email"><?php esc_html_e('Email Address', 'chatbliss'); ?></label>
                                        <input type="email" id="chatbliss_pro_email" name="chatbliss_pro_email" value="<?php echo esc_attr(get_option('chatbliss_pro_email')); ?>" class="chatbliss-input" required placeholder="your@email.com" />
                                    </div>
                                    <div class="chatbliss-field">
                                        <label class="chatbliss-field-label" for="chatbliss_activation_key"><?php esc_html_e('Activation Key', 'chatbliss'); ?></label>
                                        <input type="text" id="chatbliss_activation_key" name="chatbliss_activation_key" value="<?php echo esc_attr(get_option('chatbliss_activation_key')); ?>" class="chatbliss-input" required placeholder="XXXX-XXXX-XXXX-XXXX" />
                                    </div>
                                </div>
                                <input type="hidden" id="chatbliss_domain" name="domain" value="<?php echo esc_attr($current_domain); ?>" />
                                <!-- Hidden license status element required by activation-script.js -->
                                <span id="chatbliss-license-status" class="<?php echo $license_status; ?>" style="display: none;"><?php echo $license_status === 'active' ? esc_html__('Active', 'chatbliss') : esc_html__('Inactive', 'chatbliss'); ?></span>
                                <div class="chatbliss-form-actions">
                                    <button type="submit" id="activate_license_button" class="chatbliss-btn chatbliss-btn-primary chatbliss-btn-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
                                        <?php esc_html_e('Activate License', 'chatbliss'); ?>
                                    </button>
                                    <div id="chatbliss-activation-spinner" class="chatbliss-spinner" style="display: none;"></div>
                                </div>
                                <p class="chatbliss-field-hint">
                                    <?php esc_html_e("Don't have a license?", 'chatbliss'); ?>
                                    <a href="https://chatbliss.ai/" target="_blank"><?php esc_html_e('Get ChatBliss Pro', 'chatbliss'); ?></a>
                                </p>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Extensions Overview Grid -->
                <div class="chatbliss-content-header chatbliss-mt-xl">
                    <h2 class="chatbliss-content-title chatbliss-h2"><?php esc_html_e('Available Extensions', 'chatbliss'); ?></h2>
                    <p class="chatbliss-content-subtitle"><?php esc_html_e('Click on any extension to learn more and get started.', 'chatbliss'); ?></p>
                </div>

                <div class="chatbliss-extensions-grid">
                    <?php foreach ($addons_config as $slug => $addon):
                        $status = chatbliss_get_addon_status_info($addon['plugin_file'], $addon['config_page']);
                    ?>
                    <div class="chatbliss-extension-card" data-addon="<?php echo esc_attr($slug); ?>" style="--card-accent: <?php echo esc_attr($addon['accent']); ?>">
                        <div class="chatbliss-extension-card-header">
                            <h3 class="chatbliss-extension-title"><?php echo esc_html($addon['title']); ?></h3>
                            <span class="chatbliss-extension-status <?php echo esc_attr($status['status']); ?>">
                                <?php echo esc_html(ucfirst(str_replace('-', ' ', $status['status']))); ?>
                            </span>
                        </div>
                        <p class="chatbliss-extension-desc"><?php echo esc_html($addon['description']); ?></p>
                        <div class="chatbliss-extension-card-footer">
                            <?php if ($status['status'] === 'active'): ?>
                                <a href="<?php echo esc_url($status['action_url']); ?>" class="chatbliss-btn chatbliss-btn-primary chatbliss-btn-sm">
                                    <?php esc_html_e('Configure', 'chatbliss'); ?>
                                </a>
                            <?php elseif ($status['status'] === 'inactive'): ?>
                                <a href="<?php echo esc_url($status['action_url']); ?>" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm">
                                    <?php esc_html_e('Activate', 'chatbliss'); ?>
                                </a>
                            <?php else: ?>
                                <a href="<?php echo esc_url($addon['url']); ?>" target="_blank" class="chatbliss-btn chatbliss-btn-secondary chatbliss-btn-sm">
                                    <?php esc_html_e('Get Extension', 'chatbliss'); ?>
                                </a>
                            <?php endif; ?>
                            <button type="button" class="chatbliss-btn chatbliss-btn-ghost chatbliss-btn-sm chatbliss-view-addon-btn" data-target="addon-<?php echo esc_attr($slug); ?>">
                                <?php esc_html_e('Learn More', 'chatbliss'); ?>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Individual Addon Detail Sections (Hero Style) -->
            <?php foreach ($addons_config as $slug => $addon):
                $status = chatbliss_get_addon_status_info($addon['plugin_file'], $addon['config_page']);
                // Hero features are rendered via SVG showcase (no image files needed)
            ?>
            <div id="addon-<?php echo esc_attr($slug); ?>" class="chatbliss-section chatbliss-addon-detail">
                <!-- Back Link -->
                <div class="chatbliss-addon-page-header">
                    <button type="button" class="chatbliss-back-link" data-target="overview">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                        <?php esc_html_e('Back to Extensions', 'chatbliss'); ?>
                    </button>
                </div>

                <!-- Hero Section -->
                <div class="chatbliss-addon-hero-section">
                    <!-- Left: Content -->
                    <div class="chatbliss-addon-hero-content">
                        <h1 class="chatbliss-addon-hero-title"><?php echo esc_html($addon['title']); ?></h1>
                        <p class="chatbliss-addon-hero-desc"><?php echo esc_html($addon['description']); ?></p>

                        <!-- Feature highlights -->
                        <?php if (!empty($addon['key_benefits'])): ?>
                        <div class="chatbliss-addon-hero-features">
                            <?php foreach ($addon['key_benefits'] as $benefit): ?>
                            <div class="chatbliss-addon-hero-feature">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                <span><?php echo esc_html($benefit); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Action Buttons - Context aware -->
                        <div class="chatbliss-addon-hero-actions">
                            <?php if ($status['status'] === 'active'): ?>
                                <!-- Already active - Configure button -->
                                <a href="<?php echo esc_url($status['action_url']); ?>" class="chatbliss-btn chatbliss-btn-primary chatbliss-btn-lg">
                                    <?php esc_html_e('Configure Extension', 'chatbliss'); ?>
                                </a>
                            <?php elseif ($status['status'] === 'inactive'): ?>
                                <!-- Installed but inactive - Activate button -->
                                <a href="<?php echo esc_url($status['action_url']); ?>" class="chatbliss-btn chatbliss-btn-primary chatbliss-btn-lg">
                                    <?php esc_html_e('Activate Extension', 'chatbliss'); ?>
                                </a>
                            <?php elseif ($is_activated): ?>
                                <!-- Has Pro license but extension not installed - Download -->
                                <?php $download_link = !empty($addon['download_url']) ? $addon['download_url'] : $addon['url']; ?>
                                <a href="<?php echo esc_url($download_link); ?>" target="_blank" class="chatbliss-btn chatbliss-btn-primary chatbliss-btn-lg">
                                    <?php esc_html_e('Download Add-on', 'chatbliss'); ?>
                                </a>
                            <?php else: ?>
                                <!-- No Pro license - Purchase -->
                                <a href="https://chatbliss.ai/" target="_blank" class="chatbliss-btn chatbliss-btn-primary chatbliss-btn-lg">
                                    <?php esc_html_e('Purchase ChatBliss', 'chatbliss'); ?>
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo esc_url($addon['url']); ?>" target="_blank" class="chatbliss-btn chatbliss-btn-outline chatbliss-btn-lg">
                                <?php esc_html_e('Documentation', 'chatbliss'); ?>
                            </a>
                        </div>
                    </div>

                    <!-- Right: Feature Visual -->
                    <div class="chatbliss-addon-hero-image">
                        <div class="chatbliss-addon-feature-showcase" style="--showcase-accent: <?php echo esc_attr($addon['accent']); ?>">
                            <?php foreach ($addon['hero_features'] as $hf): ?>
                            <div class="chatbliss-addon-showcase-item">
                                <div class="chatbliss-addon-showcase-icon"><?php echo $hf['icon']; ?></div>
                                <div class="chatbliss-addon-showcase-text">
                                    <strong><?php echo esc_html($hf['title']); ?></strong>
                                    <span><?php echo esc_html($hf['desc']); ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </main>
    </div>

    <!-- Hidden fields for JavaScript -->
    <input type="hidden" id="chatbliss-ajax-url" value="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" />
    <input type="hidden" id="chatbliss-nonce" value="<?php echo esc_attr(wp_create_nonce('chatbliss_activate_license_nonce')); ?>" />
    <input type="hidden" id="chatbliss-api-url" value="https://chatbliss.ai" />
    <?php
}

/**
 * Get addon status information
 */
function chatbliss_get_addon_status_info($plugin_file, $config_page) {
    if (!function_exists('get_plugins')) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }

    $all_plugins = get_plugins();
    $active_plugins = get_option('active_plugins', array());

    if (isset($all_plugins[$plugin_file])) {
        if (in_array($plugin_file, $active_plugins)) {
            return array(
                'status' => 'active',
                'action_url' => admin_url('admin.php?page=' . $config_page),
                'action_text' => __('Configure', 'chatbliss')
            );
        } else {
            return array(
                'status' => 'inactive',
                'action_url' => wp_nonce_url(
                    admin_url('plugins.php?action=activate&plugin=' . $plugin_file),
                    'activate-plugin_' . $plugin_file
                ),
                'action_text' => __('Activate', 'chatbliss')
            );
        }
    }

    return array(
        'status' => 'not-installed',
        'action_url' => '',
        'action_text' => __('Get Extension', 'chatbliss')
    );
}
