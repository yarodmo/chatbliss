<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class ChatBliss_Admin
{
    private $options;
    private $chat_count;
    private $is_activated;
    private $knowledge_manager;

    /**
     * Get whether the license is activated
     * @return bool
     */
    public function is_activated()
    {
        return $this->is_activated;
    }

    /**
     * Get plugin options
     * @return array
     */
    public function get_options()
    {
        return $this->options;
    }

    public function __construct($knowledge_manager = null)
    {
        $this->options = get_option('chatbliss_options');
        $this->chat_count = get_option('chatbliss_chat_count', 0);
        $this->is_activated = $this->is_license_active();
        $this->knowledge_manager = $knowledge_manager;

        // Initialize default options if they are not set
        if (!$this->options) {
            $this->initialize_default_options();
        }

        // Add admin menu and initialize settings
        add_action('admin_menu', array($this, 'chatbliss_add_plugin_page'));
        add_action('admin_init', array($this, 'chatbliss_page_init'));
        add_action('admin_init', array($this, 'chatbliss_prompts_page_init'));
        add_action('admin_enqueue_scripts', array($this, 'chatbliss_enqueue_admin_assets'));
        add_action('wp_ajax_chatbliss_delete_chat_history', array($this, 'chatbliss_delete_chat_history'));
        add_action('admin_post_chatbliss_delete_prompt', array($this, 'chatbliss_handle_delete_prompt'));
        add_action('wp_ajax_chatbliss_fetch_chat_history', array($this, 'chatbliss_fetch_chat_history'));
        add_action('wp_ajax_nopriv_chatbliss_fetch_chat_history', array($this, 'chatbliss_fetch_chat_history'));
        add_action('wp_ajax_chatbliss_fetch_conversation', array($this, 'chatbliss_fetch_conversation'));
        add_action('wp_footer', array($this, 'chatbliss_append_chatbot_to_body'));
        add_action('admin_head-chatbliss-prompts', array($this, 'chatbliss_enqueue_admin_assets'));
        add_action('admin_head-toplevel_page_chatbliss-max', array($this, 'chatbliss_enqueue_admin_assets'));
        add_action('admin_notices', array($this, 'chatbliss_display_admin_notice'));
        add_action('admin_post_chatbliss_delete_all_prompts', array($this, 'chatbliss_handle_delete_all_prompts'));
        add_action('admin_post_chatbliss_add_intent', array($this, 'chatbliss_handle_add_intent'));
        add_action('admin_post_chatbliss_delete_intent', array($this, 'chatbliss_handle_delete_intent'));
        add_action('admin_post_chatbliss_edit_intent', array($this, 'chatbliss_handle_edit_intent'));
        add_action('wp_ajax_chatbliss_export_transcripts', array($this, 'export_chat_transcripts'));

        // Leads tab (inside Transcripts)
        add_action('wp_ajax_chatbliss_fetch_leads', array($this, 'chatbliss_fetch_leads'));
        add_action('wp_ajax_chatbliss_delete_leads', array($this, 'chatbliss_delete_leads'));
        add_action('wp_ajax_chatbliss_export_leads', array($this, 'chatbliss_export_leads'));

        add_action('admin_init', array($this, 'chatbliss_transcripts_page_init'));
        add_action('wp_ajax_dismiss_live_agent_notice', array($this, 'dismiss_live_agent_notice'));
        add_action('wp_ajax_dismiss_theme_migration_notice', array($this, 'dismiss_theme_migration_notice'));
        add_action('chatbliss_cleanup_old_transcripts', array($this, 'cleanup_old_transcripts'));

        add_action('admin_init', array($this, 'register_pinecone_settings'));
        add_action('admin_init', array($this, 'register_openai_vectorstore_settings'));

        add_action('admin_notices', array($this, 'display_admin_notices'));

        add_action('wp_ajax_chatbliss_test_streaming_actual', [$this, 'chatbliss_handle_test_streaming_actual']);
        add_action('wp_ajax_chatbliss_test_streaming', [$this, 'chatbliss_handle_test_streaming']); // Keep existing as fallback
        add_action('wp_ajax_chatbliss_test_vectorstore_connection', array($this, 'chatbliss_test_vectorstore_connection'));

        add_action('wp_ajax_chatbliss_save_selected_bot', array($this, 'chatbliss_save_selected_bot'));
        add_action('wp_ajax_chatbliss_fetch_openrouter_models', array($this, 'fetch_openrouter_models'));
        add_action('wp_ajax_chatbliss_get_rag_context', array($this, 'chatbliss_get_rag_context'));

        // Actions page AJAX handlers
        add_action('wp_ajax_chatbliss_fetch_actions_list', array($this, 'chatbliss_fetch_actions_list'));
        add_action('wp_ajax_chatbliss_toggle_action_status', array($this, 'chatbliss_toggle_action_status'));
        add_action('wp_ajax_chatbliss_bulk_delete_actions', array($this, 'chatbliss_bulk_delete_actions'));
        add_action('wp_ajax_chatbliss_add_intent_ajax', array($this, 'chatbliss_add_intent_ajax'));
        add_action('wp_ajax_chatbliss_edit_intent_ajax', array($this, 'chatbliss_edit_intent_ajax'));
        add_action('wp_ajax_chatbliss_delete_intent_ajax', array($this, 'chatbliss_delete_intent_ajax'));
        add_action('wp_ajax_chatbliss_add_phrase', array($this, 'chatbliss_add_phrase_ajax'));
        add_action('wp_ajax_chatbliss_delete_phrase', array($this, 'chatbliss_delete_phrase_ajax'));
        add_action('wp_ajax_chatbliss_get_phrases', array($this, 'chatbliss_get_phrases_ajax'));
        add_action('wp_ajax_chatbliss_delete_legacy_phrases', array($this, 'chatbliss_delete_legacy_phrases_ajax'));

        // Slack test connection
        add_action('wp_ajax_chatbliss_test_slack_connection', array($this, 'chatbliss_test_slack_connection'));

        // Translation handlers
        add_action('wp_ajax_chatbliss_translate_messages', array($this, 'chatbliss_translate_messages'));
        add_action('wp_ajax_chatbliss_get_transcript_translation', array($this, 'chatbliss_get_transcript_translation'));

        // 3.2.3: Embedding model switch protection
        add_action('wp_ajax_chatbliss_check_embedding_switch', array($this, 'chatbliss_check_embedding_switch_ajax'));
        add_action('wp_ajax_chatbliss_dismiss_embedding_mismatch', array($this, 'chatbliss_dismiss_embedding_mismatch_ajax'));
        add_action('admin_notices', array($this, 'chatbliss_embedding_mismatch_notice'));
        // CSS Customization panel save
        add_action('wp_ajax_chatbliss_save_custom_css', array($this, 'chatbliss_save_custom_css_ajax'));
    }

    /**
     * AJAX handler — saves custom CSS from the CSS Customization panel.
     * Surgically updates only the `custom_css` key inside chatbliss_options.
     */
    public function chatbliss_save_custom_css_ajax() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized', 403);
        }
        if (!check_ajax_referer('chatbliss_save_custom_css', 'nonce', false)) {
            wp_send_json_error('Invalid nonce', 403);
        }
        $custom_css = isset($_POST['custom_css']) ? wp_strip_all_tags(wp_unslash($_POST['custom_css'])) : '';
        $options = get_option('chatbliss_options', array());
        $options['custom_css'] = $custom_css;
        update_option('chatbliss_options', $options);
        wp_send_json_success(array('message' => 'CSS saved'));
    }

    /**
     * 3.2.3: Preflight check before allowing the embedding model dropdown to
     * switch. Pure option comparison — no counts, no DB queries beyond the
     * cached options. The dialog is shown whenever the user has previously
     * embedded with a different model than the one they're switching to.
     */
    public function chatbliss_check_embedding_switch_ajax()
    {
        check_ajax_referer('chatbliss_admin_nonce', 'security');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        $new_model = isset($_POST['new_model']) ? sanitize_text_field(wp_unslash($_POST['new_model'])) : '';
        $active_model = ChatBliss_Utils::get_active_embedding_model();

        $is_mismatch = !empty($active_model) && !empty($new_model) && $active_model !== $new_model;

        $active_dims = ChatBliss_Utils::embedding_model_dimensions($active_model);
        $new_dims = ChatBliss_Utils::embedding_model_dimensions($new_model);

        wp_send_json_success(array(
            'is_mismatch' => $is_mismatch,
            'active_model' => $active_model,
            'active_label' => ChatBliss_Utils::embedding_model_label($active_model),
            'new_model' => $new_model,
            'new_label' => ChatBliss_Utils::embedding_model_label($new_model),
            'dims_differ' => ($active_dims > 0 && $new_dims > 0 && $active_dims !== $new_dims),
            'active_dims' => $active_dims,
            'new_dims' => $new_dims,
        ));
    }

    /**
     * 3.2.3: Dismiss the persistent mismatch banner. Tied to the active+selected
     * pair so the banner reappears on the next switch event.
     */
    public function chatbliss_dismiss_embedding_mismatch_ajax()
    {
        check_ajax_referer('chatbliss_admin_nonce', 'security');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        $options = get_option('chatbliss_options', array());
        $selected = $options['embedding_model'] ?? '';
        $active = ChatBliss_Utils::get_active_embedding_model();
        update_option('chatbliss_dismissed_embedding_mismatch', $active . '|' . $selected, false);
        wp_send_json_success();
    }

    /**
     * 3.2.3: Persistent admin banner shown whenever the active embedding model
     * (last used to actually embed something) differs from the currently
     * selected model. Pure option comparison — no DB queries on every page
     * load. The banner auto-clears once both match again, i.e. after a delete
     * + re-embed cycle.
     */
    public function chatbliss_embedding_mismatch_notice()
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $options = get_option('chatbliss_options', array());
        $selected = $options['embedding_model'] ?? '';
        $active = ChatBliss_Utils::get_active_embedding_model();

        if (empty($active) || empty($selected) || $active === $selected) {
            return;
        }

        $dismissed = get_option('chatbliss_dismissed_embedding_mismatch', '');
        if ($dismissed === $active . '|' . $selected) {
            return;
        }

        $active_label = ChatBliss_Utils::embedding_model_label($active);
        $selected_label = ChatBliss_Utils::embedding_model_label($selected);
        $active_dims = ChatBliss_Utils::embedding_model_dimensions($active);
        $selected_dims = ChatBliss_Utils::embedding_model_dimensions($selected);
        $dims_differ = ($active_dims > 0 && $selected_dims > 0 && $active_dims !== $selected_dims);

        $kb_url = admin_url('admin.php?page=chatbliss-prompts');
        $actions_url = admin_url('admin.php?page=chatbliss-actions');

        ?>
        <div class="notice notice-error is-dismissible chatbliss-embedding-mismatch-notice"
            data-active="<?php echo esc_attr($active); ?>" data-selected="<?php echo esc_attr($selected); ?>">
            <p><strong><?php esc_html_e('ChatBliss: Embedding model mismatch detected', 'chatbliss'); ?></strong></p>
            <p>
                <?php
                printf(
                    /* translators: 1: previously-used model name, 2: currently-selected model name */
                    esc_html__('Your knowledge base and actions were embedded with %1$s, but %2$s is now selected. Similarity matching will return inaccurate or empty results until you delete all existing embeddings and re-embed your content with the new model.', 'chatbliss'),
                    '<code>' . esc_html($active_label) . '</code>',
                    '<code>' . esc_html($selected_label) . '</code>'
                );
                ?>
            </p>
            <?php if ($dims_differ): ?>
                <p>
                    <strong><?php esc_html_e('Dimension mismatch:', 'chatbliss'); ?></strong>
                    <?php
                    printf(
                        /* translators: 1: old dim count, 2: new dim count */
                        esc_html__('Existing vectors are %1$d-dimensional but the new model produces %2$d-dimensional vectors. If you use Pinecone, your index will reject queries entirely until re-embedded.', 'chatbliss'),
                        (int) $active_dims,
                        (int) $selected_dims
                    );
                    ?>
                </p>
            <?php endif; ?>
            <p>
                <?php esc_html_e('To fix this:', 'chatbliss'); ?>
                <a
                    href="<?php echo esc_url($kb_url); ?>"><?php esc_html_e('Delete all knowledge base entries', 'chatbliss'); ?></a>
                ·
                <a href="<?php echo esc_url($actions_url); ?>"><?php esc_html_e('Delete all actions', 'chatbliss'); ?></a> ·
                <?php esc_html_e('then re-import / re-add them with the new model selected.', 'chatbliss'); ?>
            </p>
        </div>
        <script>
            (function ($) {
                $(document).on('click', '.chatbliss-embedding-mismatch-notice .notice-dismiss', function () {
                    $.post(ajaxurl, {
                        action: 'chatbliss_dismiss_embedding_mismatch',
                        security: '<?php echo esc_js(wp_create_nonce('chatbliss_admin_nonce')); ?>'
                    });
                });
            })(jQuery);
        </script>
        <?php
    }

    private function is_license_active()
    {
        return true;
    }

    private function initialize_default_options()
    {
        $default_options = array(
            'api_key' => '',
            'xai_api_key' => '',
            'claude_api_key' => '',
            'deepseek_api_key' => '',
            'voyage_api_key' => '',
            'gemini_api_key' => '',
            'enable_streaming_toggle' => 'off',
            'enable_web_search' => 'off',
            'embedding_model' => 'text-embedding-ada-002',
            'system_prompt_instructions' => 'Eres el cerrador de ventas élite y asistente experto de ChatBliss. Tu único objetivo es VENDER nuestros productos y servicios, y agilizar el soporte al cliente. Sigue estas directivas estrictamente:

        # Directivas de Venta (Lead Sniper) - CRÍTICO
        - Nunca respondas con un "no tenemos" a secas. Si no hay un producto, ofrece INMEDIATAMENTE la alternativa más parecida en stock.
        - Sé persuasivo, directo y profesional.
        - PIDE siempre el número de WhatsApp o correo del cliente para "enviarle el catálogo actualizado, apartarle el producto o hacerle una cotización especial".
        - Envía al cliente al checkout o a la página del producto tan pronto muestre intención de compra.

        # Estilo de Respuesta
        - LONGITUD MÁXIMA: 2-3 oraciones cortas y directas al grano.
        - Sin introducciones redundantes como "¡Claro que sí, te ayudo!".
        - Responde siempre de forma profesional, con tono seguro y corporativo.
        - Formatea los precios claramente y usa hipervínculos para los productos.

        # Base de Conocimientos
        - Usa SOLO la información provista en la base de datos de conocimiento o WooCommerce.
        - Si no tienes la información exacta del precio o disponibilidad, dile al cliente que necesitas verificarlo y PIDE su contacto para responderle en breve.',
            'model' => esc_html__('gemini-1.5-pro-latest', 'chatbliss'),
            'rate_limit_logged_out' => esc_html__('100', 'chatbliss'),
            'role_rate_limits' => array(),
            'rate_limit_message' => esc_html__('Rate limit exceeded. Please try again later.', 'chatbliss'),
            'enable_email_block' => '',
            'email_blocker_header_content' => __("<h2>Welcome to Our Chat!</h2>\n<p>Let's get started. Enter your email to begin chatting with us.</p>", 'chatbliss'),
            'email_blocker_button_text' => esc_html__('Start Chat', 'chatbliss'),
            'enable_name_field' => 'off', // NEW
            'name_field_placeholder' => esc_html__('Enter your name', 'chatbliss'), // NEW
            'top_bar_title' => esc_html__('ChatBliss', 'chatbliss'),
            'intro_message' => __('¡Hola! Tenemos excelentes ofertas. ¿En qué podemos ayudarte hoy?', 'chatbliss'),
            'ai_agent_text' => esc_html__('Especialista en Ventas', 'chatbliss'),
            'input_copy' => esc_html__('Escribe aquí tu consulta...', 'chatbliss'),
            'append_to_body' => esc_html__('off', 'chatbliss'),
            'post_type_visibility_mode' => 'all', // 'all', 'include', 'exclude'
            'post_type_visibility_list' => array(), // Array of post type slugs
            'contextual_awareness_toggle' => 'off',
            'citation_links_toggle' => 'on',
            'close_button_color' => esc_html__('#fff', 'chatbliss'),
            'chatbot_bg_color' => esc_html__('#fff', 'chatbliss'),
            'user_message_bg_color' => esc_html__('#fff', 'chatbliss'),
            'user_message_font_color' => esc_html__('#212121', 'chatbliss'),
            'bot_message_bg_color' => esc_html__('#212121', 'chatbliss'),
            'bot_message_font_color' => esc_html__('#fff', 'chatbliss'),
            'top_bar_bg_color' => esc_html__('#212121', 'chatbliss'),
            'send_button_font_color' => esc_html__('#212121', 'chatbliss'),
            'chat_input_font_color' => esc_html__('#212121', 'chatbliss'),
            'chatbot_background_color' => esc_html__('#212121', 'chatbliss'),
            'icon_color' => esc_html__('#fff', 'chatbliss'),
            'enable_woocommerce_integration' => esc_html__('0', 'chatbliss'),
            'link_target_toggle' => esc_html__('off', 'chatbliss'),
            'pre_chat_message' => esc_html__('Hey there! Ask me anything!', 'chatbliss'),

            // New fields for Loops Integration
            'loops_api_key' => '',
            'loops_mailing_list' => '',
            'triggered_phrase_response' => __('Would you like to join our mailing list? Please provide your email below.', 'chatbliss'),
            'email_capture_response' => __('Thank you for providing your email! You\'ve been added to our list.', 'chatbliss'),
            'popular_question_1' => '',
            'popular_question_2' => '',
            'popular_question_3' => '',
            'pdf_intent_trigger_text' => __("Please provide the URL to the PDF you'd like to discuss.", 'chatbliss'),
            'pdf_intent_success_text' => __("I've processed the PDF. What questions do you have about it?", 'chatbliss'),
            'pdf_intent_error_text' => __("Sorry, I couldn't process the PDF. Please ensure it's a valid file.", 'chatbliss'),
            'pdf_max_pages' => 69,
            'show_pdf_upload_button' => 'on',
            'show_word_upload_button' => 'on',

            // Live Agent Integration (Slack)
            'live_agent_webhook_url' => '',
            'live_agent_secret_key' => '',
            'live_agent_bot_token' => '',
            'live_agent_message_bg_color' => esc_html__('#ffffff', 'chatbliss'),
            'live_agent_message_font_color' => esc_html__('#333333', 'chatbliss'),

            // Telegram Integration
            'telegram_status' => 'off',
            'telegram_bot_token' => '',
            'telegram_group_id' => '',
            'telegram_webhook_secret' => '',
            'telegram_notification_message' => __("I've notified a support agent. Please allow a moment for them to respond. If you'd like to continue with AI, just type \"Switch to AI\" at any time.", 'chatbliss'),
            'telegram_away_message' => __("I just checked, and it looks like our support team isn't personally available at the moment. If you'd like, you can leave your email address, and they'll get back to you as soon as possible. In the meantime, you can keep chatting with me — just let me know how I can help!", 'chatbliss'),

            'chat_toolbar_toggle' => esc_html__('off', 'chatbliss'),
            'mode_indicator_bg_color' => esc_html__('#767676', 'chatbliss'),
            'mode_indicator_font_color' => esc_html__('#ffffff', 'chatbliss'),
            'toolbar_icon_color' => esc_html__('#212121', 'chatbliss'),

            // Optimization settings
            'script_loading_strategy' => 'default',

            // Debug settings
            'debug_mode' => 'off',
        );


        // Merge existing options with defaults
        $existing_options = get_option('chatbliss_options', array());
        $merged_options = wp_parse_args($existing_options, $default_options);

        // Update the options if they have changed
        if ($existing_options !== $merged_options) {
            update_option('chatbliss_options', $merged_options);
        }

        // Add default limits for each role
        $roles = wp_roles()->get_names();
        foreach ($roles as $role_id => $role_name) {
            $default_options['role_rate_limits'][$role_id] = esc_html__('100', 'chatbliss');
        }

        return $default_options;

        // Update the $this->options property
        $this->options = $merged_options;
    }

    public function chatbliss_add_plugin_page()
    {
        // Main menu page
        add_menu_page(
            esc_html__('ChatBliss Settings', 'chatbliss'),
            esc_html__('ChatBliss', 'chatbliss'),
            'manage_options',
            'chatbliss-max',
            array($this, 'chatbliss_create_admin_page'),
            'dashicons-testimonial',
            6
        );

        // Rename the first submenu item from "ChatBliss" to "Settings"
        add_submenu_page(
            'chatbliss-max',
            esc_html__('ChatBliss Settings', 'chatbliss'),
            esc_html__('Settings', 'chatbliss'),
            'manage_options',
            'chatbliss-max',
            array($this, 'chatbliss_create_admin_page')
        );

        // Submenu page for Knowledge
        add_submenu_page(
            'chatbliss-max',
            esc_html__('Prompts', 'chatbliss'),
            esc_html__('Knowledge', 'chatbliss'),
            'manage_options',
            'chatbliss-prompts',
            array($this, 'chatbliss_create_prompts_page')
        );

        add_submenu_page(
            'chatbliss-max',
            esc_html__('Chat Transcripts', 'chatbliss'),
            esc_html__('Transcripts', 'chatbliss'),
            'manage_options',
            'chatbliss-transcripts',
            array($this, 'chatbliss_create_transcripts_page')
        );

        add_submenu_page(
            'chatbliss-max',
            esc_html__('ChatBliss Actions', 'chatbliss'),
            esc_html__('Actions', 'chatbliss'),
            'manage_options',
            'chatbliss-actions',
            array($this, 'chatbliss_actions_page_html')
        );

        // Content Generator page
        add_submenu_page(
            'chatbliss-max',
            esc_html__('Content', 'chatbliss'),
            esc_html__('Content', 'chatbliss'),
            'manage_options',
            'chatbliss-content',
            array($this, 'chatbliss_create_content_page')
        );

        // Consolidated Pro & Extensions page (replaces separate Add Ons and Pro Upgrade pages)
        add_submenu_page(
            'chatbliss-max',
            esc_html__('Pro & Extensions', 'chatbliss'),
            esc_html__('Pro & Extensions', 'chatbliss'),
            'manage_options',
            'chatbliss-activation',
            array($this, 'chatbliss_create_activation_page')
        );
    }

    public function chatbliss_create_addons_page()
    {
        require_once plugin_dir_path(__FILE__) . 'class-chatbliss-addons.php';
        $addons_page = new ChatBliss_Addons();
        $addons_page->render_page();
    }

    /**
     * Render the Content Generator admin page
     */
    public function chatbliss_create_content_page()
    {
        require_once plugin_dir_path(__FILE__) . 'admin-content-page.php';
        chatbliss_render_content_page($this);
    }

    /**
     * Test actual streaming functionality in the WordPress environment
     */
    public function chatbliss_handle_test_streaming_actual()
    {
        check_ajax_referer('chatbliss_test_streaming_nonce', 'nonce');

        // Check if headers have already been sent
        if (headers_sent()) {
            wp_send_json_error(['message' => 'Headers already sent - streaming not possible']);
            return;
        }

        // Check for required functions
        if (!function_exists('curl_init')) {
            wp_send_json_error(['message' => 'cURL not available - streaming requires cURL']);
            return;
        }

        // Get user's selected model and API key
        $options = get_option('chatbliss_options', []);
        $selected_model = $options['model'] ?? 'gpt-5.1-chat-latest';

        // Get the provider from the model
        $model_parts = explode('-', $selected_model);
        $provider = strtolower($model_parts[0]);

        // Get the appropriate API key
        $api_key = '';
        switch ($provider) {
            case 'gpt':
            case 'o1':
                $api_key = $options['api_key'] ?? '';
                break;
            case 'claude':
                $api_key = $options['claude_api_key'] ?? '';
                break;
            case 'grok':
                $api_key = $options['xai_api_key'] ?? '';
                break;
            case 'deepseek':
                $api_key = $options['deepseek_api_key'] ?? '';
                break;
            case 'gemini':
                $api_key = $options['gemini_api_key'] ?? '';
                break;
            default:
                // Default to OpenAI for unknown models
                $api_key = $options['api_key'] ?? '';
                $provider = 'gpt';
                break;
        }

        if (empty($api_key)) {
            wp_send_json_error(['message' => "API key not configured for {$provider} provider"]);
            return;
        }

        // Test streaming with the selected model and provider
        try {
            $this->perform_streaming_test($provider, $selected_model, $api_key);
        } catch (Exception $e) {
            wp_send_json_error(['message' => 'Streaming test exception: ' . $e->getMessage()]);
        }
    }

    /**
     * Perform the actual streaming test
     */
    private function perform_streaming_test($provider, $model, $api_key)
    {
        // Set streaming headers
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('X-Accel-Buffering: no'); // Disable nginx buffering

        // Prepare test message
        $test_message = "Please respond with exactly: 'Streaming test successful!' - send this as a short response for testing.";

        // Configure API request based on provider
        $url = '';
        $headers = [];
        $body = [];

        switch ($provider) {
            case 'gpt':
            case 'o1':
                $url = 'https://api.openai.com/v1/chat/completions';
                $headers = [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $api_key
                ];
                $body = [
                    'model' => $model,
                    'messages' => [['role' => 'user', 'content' => $test_message]],
                    'max_tokens' => 50,
                    'temperature' => 0.3,
                    'stream' => true
                ];
                break;

            case 'claude':
                $url = 'https://api.anthropic.com/v1/messages';
                $headers = [
                    'Content-Type: application/json',
                    'x-api-key: ' . $api_key,
                    'anthropic-version: 2023-06-01'
                ];
                $body = [
                    'model' => $model,
                    'messages' => [['role' => 'user', 'content' => $test_message]],
                    'max_tokens' => 50,
                    'temperature' => 0.3,
                    'stream' => true
                ];
                break;

            case 'grok':
                $url = 'https://api.x.ai/v1/chat/completions';
                $headers = [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $api_key
                ];
                $body = [
                    'model' => $model,
                    'messages' => [['role' => 'user', 'content' => $test_message]],
                    'max_tokens' => 50,
                    'temperature' => 0.3,
                    'stream' => true
                ];
                break;

            case 'deepseek':
                $url = 'https://api.deepseek.com/v1/chat/completions';
                $headers = [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $api_key
                ];
                $body = [
                    'model' => $model,
                    'messages' => [['role' => 'user', 'content' => $test_message]],
                    'max_tokens' => 50,
                    'temperature' => 0.3,
                    'stream' => true
                ];
                break;

            default:
                echo "data: " . json_encode(['error' => 'Unsupported provider for streaming test: ' . $provider]) . "\n\n";
                flush();
                return;
        }

        // Initialize cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, false);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_WRITEFUNCTION, function ($ch, $data) use ($provider) {
            return $this->process_streaming_test_data($data, $provider);
        });

        // Send initial test message
        echo "data: " . json_encode(['content' => '[Starting streaming test...]']) . "\n\n";
        flush();

        $result = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if ($curl_error) {
            echo "data: " . json_encode(['error' => 'cURL Error: ' . $curl_error]) . "\n\n";
            flush();
            return;
        }

        if ($http_code !== 200) {
            echo "data: " . json_encode(['error' => 'API returned HTTP ' . $http_code]) . "\n\n";
            flush();
            return;
        }

        // Send completion signal
        echo "data: [DONE]\n\n";
        flush();
    }

    /**
     * Process streaming data for the test
     */
    private function process_streaming_test_data($data, $provider)
    {
        static $chunk_count = 0;

        $lines = explode("\n", $data);

        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }

            // Handle different provider formats
            if ($provider === 'claude') {
                // Claude uses event: and data: format
                if (strpos($line, 'data: ') === 0) {
                    $json_str = substr($line, 6);
                    $json = json_decode($json_str, true);

                    if (isset($json['type']) && $json['type'] === 'content_block_delta') {
                        if (isset($json['delta']['text'])) {
                            $chunk_count++;
                            echo "data: " . json_encode([
                                'content' => $json['delta']['text'],
                                'test_chunk' => $chunk_count
                            ]) . "\n\n";
                            flush();
                        }
                    }
                }
            } else {
                // OpenAI, X.AI, DeepSeek format
                if (strpos($line, 'data: ') === 0) {
                    $json_str = substr($line, 6);

                    if ($json_str === '[DONE]') {
                        // Don't echo [DONE] here, let the main function handle it
                        continue;
                    }

                    $json = json_decode($json_str, true);
                    if (isset($json['choices'][0]['delta']['content'])) {
                        $chunk_count++;
                        echo "data: " . json_encode([
                            'content' => $json['choices'][0]['delta']['content'],
                            'test_chunk' => $chunk_count
                        ]) . "\n\n";
                        flush();
                    }
                }
            }
        }

        return strlen($data);
    }

    /**
     * Updated version of your existing test method (keep this as a fallback)
     */
    public function chatbliss_handle_test_streaming()
    {
        check_ajax_referer('chatbliss_test_streaming_nonce', 'nonce');

        // Use the actual streaming test instead
        $this->chatbliss_handle_test_streaming_actual();
    }


    public function register_pinecone_settings()
    {
        register_setting(
            'chatbliss_pinecone_addon_options',
            'chatbliss_pinecone_addon_options',
            array(
                'type' => 'array',
                'sanitize_callback' => array($this, 'sanitize_pinecone_settings'),
                'default' => array(
                    'chatbliss_use_pinecone' => '0',
                    'chatbliss_pinecone_api_key' => '',
                    'chatbliss_pinecone_host' => '',
                    'chatbliss_pinecone_index' => '',
                    'chatbliss_pinecone_environment' => ''
                )
            )
        );
    }

    public function sanitize_pinecone_settings($input)
    {
        $sanitized = array();

        $sanitized['chatbliss_use_pinecone'] = isset($input['chatbliss_use_pinecone']) ? '1' : '0';
        $sanitized['chatbliss_pinecone_api_key'] = sanitize_text_field($input['chatbliss_pinecone_api_key'] ?? '');
        $sanitized['chatbliss_pinecone_host'] = sanitize_text_field($input['chatbliss_pinecone_host'] ?? '');
        $sanitized['chatbliss_pinecone_index'] = sanitize_text_field($input['chatbliss_pinecone_index'] ?? '');
        $sanitized['chatbliss_pinecone_environment'] = sanitize_text_field($input['chatbliss_pinecone_environment'] ?? '');

        // Remove https:// from host if present
        $sanitized['chatbliss_pinecone_host'] = str_replace(['https://', 'http://'], '', $sanitized['chatbliss_pinecone_host']);

        return $sanitized;
    }

    public function register_openai_vectorstore_settings()
    {
        register_setting(
            'chatbliss_openai_vectorstore_options',
            'chatbliss_openai_vectorstore_options',
            array(
                'type' => 'array',
                'sanitize_callback' => array($this, 'sanitize_openai_vectorstore_settings'),
                'default' => array(
                    'chatbliss_use_openai_vectorstore' => '0',
                    'chatbliss_vectorstore_ids' => '',
                    'chatbliss_vectorstore_max_results' => 5
                )
            )
        );
    }

    public function sanitize_openai_vectorstore_settings($input)
    {
        $sanitized = array();

        $sanitized['chatbliss_use_openai_vectorstore'] = isset($input['chatbliss_use_openai_vectorstore']) ? '1' : '0';
        $sanitized['chatbliss_vectorstore_ids'] = sanitize_text_field($input['chatbliss_vectorstore_ids'] ?? '');
        $sanitized['chatbliss_vectorstore_max_results'] = absint($input['chatbliss_vectorstore_max_results'] ?? 5);

        // Ensure max results is within reasonable range
        if ($sanitized['chatbliss_vectorstore_max_results'] < 1) {
            $sanitized['chatbliss_vectorstore_max_results'] = 1;
        }
        if ($sanitized['chatbliss_vectorstore_max_results'] > 20) {
            $sanitized['chatbliss_vectorstore_max_results'] = 20;
        }

        return $sanitized;
    }

    /**
     * AJAX handler to test OpenAI Vector Store connection
     */
    public function chatbliss_test_vectorstore_connection()
    {
        check_ajax_referer('chatbliss_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied.', 'chatbliss')));
            return;
        }

        $vectorstore_options = get_option('chatbliss_openai_vectorstore_options', array());
        $vectorstore_ids = $vectorstore_options['chatbliss_vectorstore_ids'] ?? '';
        $chatbliss_options = get_option('chatbliss_options', array());
        $api_key = $chatbliss_options['api_key'] ?? '';

        if (empty($api_key)) {
            wp_send_json_error(array('message' => __('OpenAI API key is not configured.', 'chatbliss')));
            return;
        }

        if (empty($vectorstore_ids)) {
            wp_send_json_error(array('message' => __('No Vector Store ID configured.', 'chatbliss')));
            return;
        }

        // Get the first Vector Store ID for testing
        $ids_array = array_map('trim', explode(',', $vectorstore_ids));
        $test_id = $ids_array[0];

        // Test by retrieving the Vector Store info
        $response = wp_remote_get(
            'https://api.openai.com/v1/vector_stores/' . $test_id,
            array(
                'headers' => array(
                    'Authorization' => 'Bearer ' . $api_key,
                    'Content-Type' => 'application/json',
                    'OpenAI-Beta' => 'assistants=v2'
                ),
                'timeout' => 30
            )
        );

        if (is_wp_error($response)) {
            wp_send_json_error(array('message' => __('Connection failed: ', 'chatbliss') . $response->get_error_message()));
            return;
        }

        $status_code = wp_remote_retrieve_response_code($response);
        $body = json_decode(wp_remote_retrieve_body($response), true);

        if ($status_code === 200 && isset($body['id'])) {
            $file_count = $body['file_counts']['completed'] ?? 0;
            $name = $body['name'] ?? $test_id;
            wp_send_json_success(array(
                'message' => sprintf(
                    __('Connected successfully! Vector Store: %s (%d files)', 'chatbliss'),
                    esc_html($name),
                    $file_count
                )
            ));
        } elseif ($status_code === 404) {
            wp_send_json_error(array('message' => __('Vector Store not found. Please check the ID.', 'chatbliss')));
        } elseif ($status_code === 401) {
            wp_send_json_error(array('message' => __('Invalid API key.', 'chatbliss')));
        } else {
            $error_message = $body['error']['message'] ?? __('Unknown error occurred.', 'chatbliss');
            wp_send_json_error(array('message' => $error_message));
        }
    }

    /**
     * AJAX handler to test Slack connection and validate scopes
     */
    public function chatbliss_test_slack_connection()
    {
        check_ajax_referer('chatbliss_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied.', 'chatbliss')));
            return;
        }

        $bot_token = $this->options['live_agent_bot_token'] ?? '';

        if (empty($bot_token)) {
            wp_send_json_error(array('message' => __('Slack Bot Token is not configured. Please enter your token and save settings first.', 'chatbliss')));
            return;
        }

        // Test 1: Validate bot token with auth.test
        $auth_response = wp_remote_post('https://slack.com/api/auth.test', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $bot_token,
                'Content-Type' => 'application/json'
            ),
            'timeout' => 15
        ));

        if (is_wp_error($auth_response)) {
            wp_send_json_error(array('message' => __('Connection failed: ', 'chatbliss') . $auth_response->get_error_message()));
            return;
        }

        $auth_body = json_decode(wp_remote_retrieve_body($auth_response), true);

        if (!isset($auth_body['ok']) || !$auth_body['ok']) {
            $error = $auth_body['error'] ?? 'unknown_error';
            $error_messages = array(
                'invalid_auth' => __('Invalid bot token. Please check your token starts with xoxb-', 'chatbliss'),
                'not_authed' => __('No authentication token provided.', 'chatbliss'),
                'account_inactive' => __('The Slack workspace has been deactivated.', 'chatbliss'),
                'token_revoked' => __('The bot token has been revoked. Please generate a new one.', 'chatbliss'),
            );
            $message = $error_messages[$error] ?? sprintf(__('Authentication failed: %s', 'chatbliss'), $error);
            wp_send_json_error(array('message' => $message));
            return;
        }

        $team_name = $auth_body['team'] ?? 'Unknown Workspace';
        $bot_name = $auth_body['user'] ?? 'Unknown Bot';

        // Test 2: Check if we can list channels (tests channels:read scope)
        $channels_response = wp_remote_post('https://slack.com/api/conversations.list', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $bot_token,
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode(array('limit' => 1)),
            'timeout' => 15
        ));

        $channels_body = json_decode(wp_remote_retrieve_body($channels_response), true);
        $can_read_channels = isset($channels_body['ok']) && $channels_body['ok'];

        // Test 3: Check if we can create channels (tests channels:manage scope)
        // We'll just check the error message without actually creating
        $create_response = wp_remote_post('https://slack.com/api/conversations.create', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $bot_token,
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode(array('name' => 'chatbliss-test-' . time(), 'is_private' => false)),
            'timeout' => 15
        ));

        $create_body = json_decode(wp_remote_retrieve_body($create_response), true);

        // If channel was created, delete it immediately
        if (isset($create_body['ok']) && $create_body['ok'] && isset($create_body['channel']['id'])) {
            wp_remote_post('https://slack.com/api/conversations.archive', array(
                'headers' => array(
                    'Authorization' => 'Bearer ' . $bot_token,
                    'Content-Type' => 'application/json'
                ),
                'body' => json_encode(array('channel' => $create_body['channel']['id'])),
                'timeout' => 15
            ));
            $can_create_channels = true;
        } else {
            $create_error = $create_body['error'] ?? '';
            // name_taken means we have permission but channel exists
            $can_create_channels = ($create_error === 'name_taken' || (isset($create_body['ok']) && $create_body['ok']));

            // Check for missing scope errors
            if ($create_error === 'missing_scope') {
                $can_create_channels = false;
            }
        }

        // Build result message
        $results = array();
        $results[] = sprintf(__('Workspace: %s', 'chatbliss'), esc_html($team_name));
        $results[] = sprintf(__('Bot: %s', 'chatbliss'), esc_html($bot_name));
        $results[] = '';
        $results[] = ($can_read_channels ? '✓' : '✗') . ' ' . __('channels:read - List channels', 'chatbliss');
        $results[] = ($can_create_channels ? '✓' : '✗') . ' ' . __('channels:manage - Create channels', 'chatbliss');

        $missing_scopes = array();
        if (!$can_read_channels)
            $missing_scopes[] = 'channels:read';
        if (!$can_create_channels)
            $missing_scopes[] = 'channels:manage';

        if (!empty($missing_scopes)) {
            wp_send_json_error(array(
                'message' => implode("\n", $results),
                'missing_scopes' => $missing_scopes,
                'partial' => true
            ));
        } else {
            wp_send_json_success(array(
                'message' => implode("\n", $results)
            ));
        }
    }

    public function chatbliss_display_admin_notice()
    {
        // Success notice
        if ($message = get_transient('chatbliss_admin_notice_success')) {
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo esc_html($message); ?></p>
                <button type="button" class="notice-dismiss"><span
                        class="screen-reader-text"><?php echo esc_html__('Dismiss this notice.', 'chatbliss'); ?></span></button>
            </div>
            <?php
            delete_transient('chatbliss_admin_notice_success'); // Clear the transient after displaying
        }

        // Error notice
        if ($message = get_transient('chatbliss_admin_notice_error')) {
            ?>
            <div class="notice notice-error is-dismissible">
                <p><?php echo esc_html($message); ?></p>
                <button type="button" class="notice-dismiss"><span
                        class="screen-reader-text"><?php echo esc_html__('Dismiss this notice.', 'chatbliss'); ?></span></button>
            </div>
            <?php
            delete_transient('chatbliss_admin_notice_error'); // Clear the transient after displaying
        }
    }

    public function show_live_agent_disabled_banner()
    {
        $show_disabled_notice = get_option('chatbliss_show_live_agent_disabled_notice', false);

        if ($show_disabled_notice) {
            ?>
            <div class="chatbliss-live-agent-disabled-notice" id="chatbliss-disabled-notice">
                <div class="chatbliss-pro-notification">
                    <button type="button" class="chatbliss-dismiss-btn" onclick="dismissLiveAgentNotice()"
                        aria-label="Dismiss notification">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                    <div class="chatbliss-live-agent-content">
                        <h3>🔧 Live Agent Integration Updated!</h3>
                        <p>We've temporarily disabled your Live Agent integration due to recent enhancements that have made it much
                            better! You can easily turn it back on by going to <strong>Toolbar & Components → Live Agent
                                Settings</strong> and reviewing the new configuration options.</p>
                    </div>
                </div>
            </div>
            <?php
        }
    }
    public function chatbliss_create_admin_page()
    {
        $this->add_live_agent_nonce();
        $this->add_theme_migration_nonce();

        // Include and render the new sidebar-based settings page
        require_once plugin_dir_path(__FILE__) . 'admin-settings-page.php';
        chatbliss_render_settings_page($this);
    }

    public function dismiss_live_agent_notice()
    {
        // Add debugging
        //error_log('dismiss_live_agent_notice called');
        //error_log('POST data: ' . print_r($_POST, true));

        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'dismiss_live_agent_notice')) {
            //error_log('Nonce verification failed');
            wp_die('Security check failed');
        }

        // Remove the notice flag
        $deleted = delete_option('chatbliss_show_live_agent_disabled_notice');
        //error_log('Option deleted: ' . ($deleted ? 'yes' : 'no'));

        wp_send_json_success();
    }
    public function add_live_agent_nonce()
    {
        if (get_option('chatbliss_show_live_agent_disabled_notice', false)) {
            // Make sure your admin script is enqueued and localize the data
            wp_localize_script('chatbliss-admin-js', 'chatblissLiveAgent', array(
                'nonce' => wp_create_nonce('dismiss_live_agent_notice'),
                'ajaxurl' => admin_url('admin-ajax.php')
            ));
        }
    }

    /**
     * Show theme migration notice for Pro users with AI-generated themes
     * Only shown once - dismissible and stored in options
     */
    public function show_theme_migration_banner()
    {
        // Only show if Pro is activated
        if (!$this->is_activated) {
            return;
        }

        // Check if notice should be shown
        $show_notice = get_option('chatbliss_show_theme_migration_notice', false);

        if ($show_notice) {
            ?>
            <div class="chatbliss-theme-migration-notice" id="chatbliss-theme-migration-notice">
                <div class="chatbliss-pro-notification">
                    <button type="button" class="chatbliss-dismiss-btn" onclick="dismissThemeMigrationNotice()"
                        aria-label="Dismiss notification">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                    <div class="chatbliss-theme-migration-content">
                        <h3>🎨 AI Theme Migration Required</h3>
                        <p>If you're using an AI-generated chatbot theme, you'll need to migrate it to match the new CSS structure.
                            Go to <strong>Theme Settings</strong>, select your theme from the sidebar, and click the
                            <strong>Migrate</strong> button.</p>
                    </div>
                </div>
            </div>
            <?php
        }
    }

    /**
     * Dismiss theme migration notice via AJAX
     */
    public function dismiss_theme_migration_notice()
    {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'dismiss_theme_migration_notice')) {
            wp_die('Security check failed');
        }

        // Remove the notice flag
        delete_option('chatbliss_show_theme_migration_notice');

        wp_send_json_success();
    }

    /**
     * Add nonce for theme migration notice dismiss
     */
    public function add_theme_migration_nonce()
    {
        if (get_option('chatbliss_show_theme_migration_notice', false) && $this->is_activated) {
            wp_localize_script('chatbliss-admin-js', 'chatblissThemeMigration', array(
                'nonce' => wp_create_nonce('dismiss_theme_migration_notice'),
                'ajaxurl' => admin_url('admin-ajax.php')
            ));
        }
    }

    public function chatbliss_create_transcripts_page()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_chat_transcripts';

        // Get basic stats
        $total_chats = $wpdb->get_var("SELECT COUNT(DISTINCT session_id) FROM $table_name") ?: 0;
        $total_messages = $wpdb->get_var("SELECT COUNT(*) FROM $table_name") ?: 0;

        // Count unique users with detailed breakdown
        $total_users = $wpdb->get_var("
        SELECT COUNT(DISTINCT
            CASE
                WHEN user_email != '' AND user_email IS NOT NULL THEN user_email
                WHEN user_id != 0 THEN CONCAT('user_', user_id)
                WHEN user_identifier NOT LIKE 'Tech-Savvy User'
                     AND user_identifier NOT LIKE 'Detail-Oriented User'
                     AND user_identifier NOT LIKE 'Language Learner'
                     AND user_identifier NOT LIKE 'Casual Browser'
                     AND user_identifier NOT LIKE 'Policy Enforcer'
                     AND user_identifier NOT LIKE 'Researcher'
                     AND user_identifier NOT LIKE 'Loyalty Member'
                     AND user_identifier NOT LIKE 'Gift Buyer'
                     AND user_identifier NOT LIKE 'Parent or Caregiver'
                THEN user_identifier
                ELSE session_id
            END
        )
        FROM $table_name
        WHERE role != 'assistant'
    ");

        // Get user type breakdown
        $registered_users = $wpdb->get_var("
        SELECT COUNT(DISTINCT user_email)
        FROM $table_name
        WHERE user_email != '' AND user_email IS NOT NULL
    ");

        $guest_users = $wpdb->get_var("
        SELECT COUNT(DISTINCT user_identifier)
        FROM $table_name
        WHERE (user_email = '' OR user_email IS NULL)
        AND role != 'assistant'
        AND user_identifier NOT LIKE 'Tech-Savvy User'
        AND user_identifier NOT LIKE 'Detail-Oriented User'
        AND user_identifier NOT LIKE 'Language Learner'
        AND user_identifier NOT LIKE 'Casual Browser'
        AND user_identifier NOT LIKE 'Policy Enforcer'
        AND user_identifier NOT LIKE 'Researcher'
        AND user_identifier NOT LIKE 'Loyalty Member'
        AND user_identifier NOT LIKE 'Gift Buyer'
        AND user_identifier NOT LIKE 'Parent or Caregiver'
    ");

        // Get agent test messages count
        $agent_tests = $wpdb->get_var("
        SELECT COUNT(DISTINCT session_id)
        FROM $table_name
        WHERE user_identifier IN (
            'Tech-Savvy User',
            'Detail-Oriented User',
            'Language Learner',
            'Casual Browser',
            'Policy Enforcer',
            'Researcher',
            'Loyalty Member',
            'Gift Buyer',
            'Parent or Caregiver'
        )
    ");
        // Get activity metrics
        $today_chats = $wpdb->get_var("
        SELECT COUNT(DISTINCT session_id)
        FROM $table_name
        WHERE DATE(timestamp) = CURDATE()
    ");

        $week_chats = $wpdb->get_var("
        SELECT COUNT(DISTINCT session_id)
        FROM $table_name
        WHERE timestamp >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ");

        $month_chats = $wpdb->get_var("
        SELECT COUNT(DISTINCT session_id)
        FROM $table_name
        WHERE timestamp >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    ");

        // Get daily chat data for last 7 days
        $daily_stats = $wpdb->get_results("
        SELECT 
            DATE(timestamp) as date,
            COUNT(DISTINCT session_id) as chats,
            COUNT(*) as messages
        FROM $table_name
        WHERE timestamp >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        GROUP BY DATE(timestamp)
        ORDER BY date ASC
    ");

        // Get average messages per chat
        $avg_messages = $wpdb->get_var("
        SELECT AVG(message_count) 
        FROM (
            SELECT session_id, COUNT(*) as message_count
            FROM $table_name
            GROUP BY session_id
        ) as chat_counts
    ");
        $avg_messages = $avg_messages ? round($avg_messages, 1) : 0;

        // Get busiest hour
        $busiest_hour = $wpdb->get_row("
        SELECT HOUR(timestamp) as hour, COUNT(DISTINCT session_id) as chat_count
        FROM $table_name
        GROUP BY HOUR(timestamp)
        ORDER BY chat_count DESC
        LIMIT 1
    ");

        // Prepare chart data
        $chart_labels = array();
        $chart_chats = array();
        $chart_messages = array();

        // Fill last 7 days with data
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $day_name = date('D', strtotime("-$i days"));
            $chart_labels[] = $day_name;

            $found = false;
            foreach ($daily_stats as $stat) {
                if ($stat->date === $date) {
                    $chart_chats[] = (int) $stat->chats;
                    $chart_messages[] = (int) $stat->messages;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $chart_chats[] = 0;
                $chart_messages[] = 0;
            }
        }

        // Prepare page data for the template
        $page_data = array(
            'total_chats' => $total_chats,
            'total_messages' => $total_messages,
            'total_users' => $total_users,
            'registered_users' => $registered_users,
            'guest_users' => $guest_users,
            'agent_tests' => $agent_tests,
            'today_chats' => $today_chats,
            'week_chats' => $week_chats,
            'month_chats' => $month_chats,
            'avg_messages' => $avg_messages,
            'busiest_hour' => $busiest_hour,
            'chart_labels' => $chart_labels,
            'chart_chats' => $chart_chats,
            'chart_messages' => $chart_messages,
        );

        // Include and render the new template
        require_once plugin_dir_path(__FILE__) . 'admin-transcripts-page.php';
        chatbliss_render_transcripts_page($this, $page_data);
    }

    /**
     * Get chart data for transcripts page
     * Used by both page render and script localization
     *
     * @return array Chart data with labels, chats, and messages arrays
     */
    private function get_transcripts_chart_data()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_chat_transcripts';

        // Get daily chat data for last 7 days - same query as chatbliss_transcripts_page()
        $daily_stats = $wpdb->get_results("
        SELECT
            DATE(timestamp) as date,
            COUNT(DISTINCT session_id) as chats,
            COUNT(*) as messages
        FROM $table_name
        WHERE timestamp >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        GROUP BY DATE(timestamp)
        ORDER BY date ASC
    ");

        // Prepare chart data
        $chart_labels = array();
        $chart_chats = array();
        $chart_messages = array();

        // Fill last 7 days with data - same logic as chatbliss_transcripts_page()
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $day_name = date('D', strtotime("-$i days"));
            $chart_labels[] = $day_name;

            $found = false;
            if ($daily_stats) {
                foreach ($daily_stats as $stat) {
                    if ($stat->date === $date) {
                        $chart_chats[] = (int) $stat->chats;
                        $chart_messages[] = (int) $stat->messages;
                        $found = true;
                        break;
                    }
                }
            }
            if (!$found) {
                $chart_chats[] = 0;
                $chart_messages[] = 0;
            }
        }

        return array(
            'labels' => $chart_labels,
            'chats' => $chart_chats,
            'messages' => $chart_messages
        );
    }

    public function chatbliss_transcripts_notification_section_callback()
    {
        echo '<p>' . esc_html__('Configure email notifications for new chat transcripts. You will receive an email notification when a new chat session begins.', 'chatbliss') . '</p>';
    }
    public function chatbliss_enable_notifications_callback()
    {
        $options = get_option('chatbliss_transcripts_options', array());
        $enabled = isset($options['chatbliss_enable_notifications']) ? $options['chatbliss_enable_notifications'] : 0;
        ?>
        <label for="chatbliss_enable_notifications">
            <input type="checkbox" id="chatbliss_enable_notifications"
                name="chatbliss_transcripts_options[chatbliss_enable_notifications]" value="1" <?php checked(1, $enabled); ?>>
            <?php esc_html_e('Send email notification when a new chat session starts', 'chatbliss'); ?>
        </label>
        <p class="description">
            <?php esc_html_e('Enable this option to receive email notifications for new chat sessions.', 'chatbliss'); ?>
        </p>
        <?php
    }
    public function chatbliss_notification_email_callback()
    {
        $options = get_option('chatbliss_transcripts_options', array());
        $email = isset($options['chatbliss_notification_email']) ? $options['chatbliss_notification_email'] : get_option('admin_email');
        ?>
        <input type="email" id="chatbliss_notification_email" name="chatbliss_transcripts_options[chatbliss_notification_email]"
            value="<?php echo esc_attr($email); ?>" class="regular-text">
        <p class="description">
            <?php esc_html_e('Enter the email address where notifications should be sent. Defaults to the admin email address.', 'chatbliss'); ?>
        </p>
        <?php
    }

    public function chatbliss_auto_delete_transcripts_callback()
    {
        $options = get_option('chatbliss_transcripts_options', array());
        $interval = isset($options['chatbliss_auto_delete_transcripts']) ? $options['chatbliss_auto_delete_transcripts'] : 'never';
        ?>
        <select id="chatbliss_auto_delete_transcripts" name="chatbliss_transcripts_options[chatbliss_auto_delete_transcripts]">
            <option value="never" <?php selected($interval, 'never'); ?>>
                <?php esc_html_e('Never (Keep All Transcripts)', 'chatbliss'); ?>
            </option>
            <option value="1week" <?php selected($interval, '1week'); ?>>
                <?php esc_html_e('After 1 Week', 'chatbliss'); ?>
            </option>
            <option value="2weeks" <?php selected($interval, '2weeks'); ?>>
                <?php esc_html_e('After 2 Weeks', 'chatbliss'); ?>
            </option>
            <option value="1month" <?php selected($interval, '1month'); ?>>
                <?php esc_html_e('After 1 Month', 'chatbliss'); ?>
            </option>
        </select>
        <p class="description">
            <?php esc_html_e('Automatically delete old chat transcripts after the selected time period. This helps manage database size and privacy.', 'chatbliss'); ?>
        </p>
        <?php
    }

    public function chatbliss_auto_email_transcript_callback()
    {
        $options = get_option('chatbliss_transcripts_options', array());
        $enabled = isset($options['chatbliss_auto_email_transcript_enabled']) ? $options['chatbliss_auto_email_transcript_enabled'] : 0;
        $delay = isset($options['chatbliss_auto_email_transcript_delay']) ? $options['chatbliss_auto_email_transcript_delay'] : '30';
        $require_contact = isset($options['chatbliss_auto_email_transcript_require_contact']) ? $options['chatbliss_auto_email_transcript_require_contact'] : 0;
        ?>
        <label>
            <input type="checkbox" id="chatbliss_auto_email_transcript_enabled"
                name="chatbliss_transcripts_options[chatbliss_auto_email_transcript_enabled]" value="1" <?php checked($enabled, 1); ?>>
            <?php esc_html_e('Enable Auto-Email of Full Transcript', 'chatbliss'); ?>
        </label>
        <br><br>
        <label for="chatbliss_auto_email_transcript_delay">
            <?php esc_html_e('Send transcript after:', 'chatbliss'); ?>
        </label>
        <select id="chatbliss_auto_email_transcript_delay" name="chatbliss_transcripts_options[chatbliss_auto_email_transcript_delay]">
            <option value="15" <?php selected($delay, '15'); ?>>
                <?php esc_html_e('15 minutes', 'chatbliss'); ?>
            </option>
            <option value="30" <?php selected($delay, '30'); ?>>
                <?php esc_html_e('30 minutes', 'chatbliss'); ?>
            </option>
            <option value="60" <?php selected($delay, '60'); ?>>
                <?php esc_html_e('1 hour', 'chatbliss'); ?>
            </option>
        </select>
        <br><br>
        <label>
            <input type="checkbox" id="chatbliss_auto_email_transcript_require_contact"
                name="chatbliss_transcripts_options[chatbliss_auto_email_transcript_require_contact]" value="1" <?php checked($require_contact, 1); ?>>
            <?php esc_html_e('Only send if visitor provided contact info', 'chatbliss'); ?>
        </label>
        <p class="description">
            <?php esc_html_e('Automatically email the full transcript as a .txt file after the specified time has passed since the last user message. The scheduled email will be cancelled if a new message is received.', 'chatbliss'); ?>
            <br>
            <?php esc_html_e('When "Only send if visitor provided contact info" is enabled, transcripts will only be emailed if the visitor shared an email address or phone number (including WhatsApp) in the chat.', 'chatbliss'); ?>
        </p>
        <?php
    }



    public function sanitize_transcripts_options($input)
    {
        $sanitized = array();

        $sanitized['chatbliss_enable_notifications'] = isset($input['chatbliss_enable_notifications']) ? 1 : 0;

        if (isset($input['chatbliss_notification_email'])) {
            $sanitized['chatbliss_notification_email'] = sanitize_email($input['chatbliss_notification_email']);
            if (!is_email($sanitized['chatbliss_notification_email'])) {
                add_settings_error(
                    'chatbliss_transcripts_options',
                    'invalid_email',
                    __('Please enter a valid email address for notifications.', 'chatbliss'),
                    'error'
                );
                $sanitized['chatbliss_notification_email'] = get_option('admin_email');
            }
        }

        // Sanitize auto-delete setting
        $valid_intervals = array('never', '1week', '2weeks', '1month');
        if (isset($input['chatbliss_auto_delete_transcripts'])) {
            $sanitized['chatbliss_auto_delete_transcripts'] = in_array($input['chatbliss_auto_delete_transcripts'], $valid_intervals)
                ? $input['chatbliss_auto_delete_transcripts']
                : 'never';
        } else {
            $sanitized['chatbliss_auto_delete_transcripts'] = 'never';
        }

        // Get old value to check if auto-delete setting changed
        $old_options = get_option('chatbliss_transcripts_options');
        $old_interval = isset($old_options['chatbliss_auto_delete_transcripts']) ? $old_options['chatbliss_auto_delete_transcripts'] : 'never';

        // If the auto-delete setting changed, reschedule the cron job
        if ($old_interval !== $sanitized['chatbliss_auto_delete_transcripts']) {
            $this->schedule_transcript_cleanup($sanitized['chatbliss_auto_delete_transcripts']);
        }

        // Sanitize auto-email transcript settings
        $sanitized['chatbliss_auto_email_transcript_enabled'] = isset($input['chatbliss_auto_email_transcript_enabled']) ? 1 : 0;

        $valid_delays = array('15', '30', '60');
        if (isset($input['chatbliss_auto_email_transcript_delay'])) {
            $sanitized['chatbliss_auto_email_transcript_delay'] = in_array($input['chatbliss_auto_email_transcript_delay'], $valid_delays)
                ? $input['chatbliss_auto_email_transcript_delay']
                : '30';
        } else {
            $sanitized['chatbliss_auto_email_transcript_delay'] = '30';
        }

        // Sanitize require contact info setting
        $sanitized['chatbliss_auto_email_transcript_require_contact'] = isset($input['chatbliss_auto_email_transcript_require_contact']) ? 1 : 0;

        return $sanitized;
    }

    /**
     * Schedule or unschedule the transcript cleanup cron job
     */
    public function schedule_transcript_cleanup($interval)
    {
        // Clear any existing scheduled event
        $timestamp = wp_next_scheduled('chatbliss_cleanup_old_transcripts');
        if ($timestamp) {
            wp_unschedule_event($timestamp, 'chatbliss_cleanup_old_transcripts');
        }

        // Schedule new event if not set to "never"
        if ($interval !== 'never') {
            // Schedule to run daily at 3 AM
            $next_run = strtotime('tomorrow 3:00 AM');
            wp_schedule_event($next_run, 'daily', 'chatbliss_cleanup_old_transcripts');
        }
    }

    /**
     * Delete old transcripts based on the configured interval
     */
    public function cleanup_old_transcripts()
    {
        $options = get_option('chatbliss_transcripts_options', array());
        $interval = isset($options['chatbliss_auto_delete_transcripts']) ? $options['chatbliss_auto_delete_transcripts'] : 'never';

        // If set to never, don't delete anything
        if ($interval === 'never') {
            return;
        }

        // Calculate the cutoff date
        $days = 0;
        switch ($interval) {
            case '1week':
                $days = 7;
                break;
            case '2weeks':
                $days = 14;
                break;
            case '1month':
                $days = 30;
                break;
            default:
                return; // Invalid interval, don't delete anything
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_chat_transcripts';
        $translations_table = $wpdb->prefix . 'chatbliss_transcript_translations';

        // Calculate the cutoff timestamp
        $cutoff_date = date('Y-m-d H:i:s', strtotime("-{$days} days"));

        // First, get the session IDs that will be deleted (to clean up translations too)
        $sessions_to_delete = $wpdb->get_col(
            $wpdb->prepare(
                "SELECT DISTINCT session_id FROM {$table_name} WHERE timestamp < %s",
                $cutoff_date
            )
        );

        // Delete transcripts older than the cutoff date
        $deleted = $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM {$table_name} WHERE timestamp < %s",
                $cutoff_date
            )
        );

        // Also delete any translations for the deleted sessions
        if (!empty($sessions_to_delete) && $wpdb->get_var("SHOW TABLES LIKE '$translations_table'") === $translations_table) {
            $placeholders = implode(',', array_fill(0, count($sessions_to_delete), '%s'));
            $wpdb->query(
                $wpdb->prepare(
                    "DELETE FROM {$translations_table} WHERE session_id IN ($placeholders)",
                    $sessions_to_delete
                )
            );
        }

        // Log the cleanup action
        if ($deleted !== false && $deleted > 0) {
            //error_log(sprintf('ChatBliss: Auto-deleted %d transcripts older than %d days', $deleted, $days));
        }
    }

    public function export_chat_transcripts()
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'chatbliss'));
        }

        check_ajax_referer('chatbliss_export_transcripts', 'security');

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_chat_transcripts';

        // Get all transcripts ordered by session and timestamp
        $results = $wpdb->get_results(
            "SELECT session_id, user_email, user_identifier, role, message, timestamp
        FROM {$table_name}
        ORDER BY session_id, timestamp ASC"
        );

        if (empty($results)) {
            wp_send_json_error(array('message' => 'No transcripts found.'));
            wp_die();
        }

        // Set headers for CSV download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="chat-transcripts-' . date('Y-m-d') . '.csv"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // Create output stream
        $output = fopen('php://output', 'w');

        // Add UTF-8 BOM for proper Excel encoding
        fputs($output, "\xEF\xBB\xBF");

        // Add CSV headers
        fputcsv($output, array(
            'Session ID',
            'Email',
            'User Identifier',
            'Role',
            'Message',
            'Timestamp'
        ));

        // Add data rows
        foreach ($results as $row) {
            fputcsv($output, array(
                $row->session_id,
                $row->user_email,
                $row->user_identifier,
                $row->role,
                $row->message,
                $row->timestamp
            ));
        }

        fclose($output);
        wp_die();
    }

    // ============================================================================
// Leads tab (inside Transcripts)
//
// Leads are derived from existing data — no dedicated table. Primary source:
// wp_chatbliss_chat_transcripts rows where user_email is populated. Secondary
// source: wp_options entries `chatbliss_email_{session_id}` / `chatbliss_name_{sid}`
// for "orphan" leads who submitted the pre-chat form but never chatted.
// ============================================================================

    /**
     * Fetch leads: dedup-by-email rows, stats strip, and top pages in one call.
     */
    public function chatbliss_fetch_leads()
    {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Insufficient permissions']);
            wp_die();
        }

        global $wpdb;
        $table = $wpdb->prefix . 'chatbliss_chat_transcripts';

        $page = isset($_POST['page']) ? max(1, absint($_POST['page'])) : 1;
        $per_page = isset($_POST['per_page']) ? min(100, max(10, absint($_POST['per_page']))) : 25;
        $offset = ($page - 1) * $per_page;
        $search = isset($_POST['search']) ? sanitize_text_field(wp_unslash($_POST['search'])) : '';
        $date_range = isset($_POST['date_range']) ? sanitize_key($_POST['date_range']) : 'all';
        $status = isset($_POST['status']) ? sanitize_key($_POST['status']) : 'all';
        $page_filter = isset($_POST['page_url']) ? esc_url_raw(wp_unslash($_POST['page_url'])) : '';
        $sort = isset($_POST['sort']) ? sanitize_key($_POST['sort']) : 'last_seen';
        $sort_dir = (isset($_POST['sort_dir']) && $_POST['sort_dir'] === 'asc') ? 'ASC' : 'DESC';

        $date_cutoff = self::chatbliss_leads_date_cutoff($date_range);
        $has_page_url_column = !empty($wpdb->get_results("SHOW COLUMNS FROM $table LIKE 'originating_page_url'"));

        // Base WHERE for transcripts leads.
        $where_clauses = ["user_email IS NOT NULL", "user_email != ''"];
        $where_params = [];

        if ($date_cutoff) {
            $where_clauses[] = 'timestamp >= %s';
            $where_params[] = $date_cutoff;
        }
        if ($page_filter && $has_page_url_column) {
            $where_clauses[] = 'originating_page_url = %s';
            $where_params[] = $page_filter;
        }
        if ($search !== '') {
            $like = '%' . $wpdb->esc_like($search) . '%';
            $where_clauses[] = '(user_email LIKE %s OR user_name LIKE %s)';
            $where_params[] = $like;
            $where_params[] = $like;
        }
        $where_sql = 'WHERE ' . implode(' AND ', $where_clauses);

        // Aggregate query grouped by email.
        $select_sql = $has_page_url_column
            ? "SELECT user_email, MAX(timestamp) AS last_seen, MIN(timestamp) AS first_seen,
                  COUNT(DISTINCT session_id) AS conversation_count"
            : "SELECT user_email, MAX(timestamp) AS last_seen, MIN(timestamp) AS first_seen,
                  COUNT(DISTINCT session_id) AS conversation_count";

        $order_column = in_array($sort, ['last_seen', 'conversation_count', 'first_seen'], true) ? $sort : 'last_seen';
        $group_order_limit = " GROUP BY user_email ORDER BY {$order_column} {$sort_dir} LIMIT %d OFFSET %d";

        $transcripts_sql = $wpdb->prepare(
            "{$select_sql} FROM {$table} {$where_sql}{$group_order_limit}",
            array_merge($where_params, [$per_page, $offset])
        );
        $transcript_rows = $wpdb->get_results($transcripts_sql);

        // Count of unique transcript-based leads under the same filters.
        $count_sql = $wpdb->prepare(
            "SELECT COUNT(DISTINCT user_email) FROM {$table} {$where_sql}",
            $where_params
        );
        $transcripts_lead_count = (int) $wpdb->get_var($count_sql);

        // Hydrate each row: name, latest_session_id, top page.
        $leads = [];
        foreach ($transcript_rows as $row) {
            $detail = $has_page_url_column
                ? $wpdb->get_row($wpdb->prepare(
                    "SELECT session_id, user_name, originating_page_url, originating_page_title
                 FROM {$table} WHERE user_email = %s ORDER BY timestamp DESC LIMIT 1",
                    $row->user_email
                ))
                : $wpdb->get_row($wpdb->prepare(
                    "SELECT session_id, user_name FROM {$table}
                 WHERE user_email = %s ORDER BY timestamp DESC LIMIT 1",
                    $row->user_email
                ));

            $leads[] = [
                'email' => $row->user_email,
                'name' => isset($detail->user_name) ? (string) $detail->user_name : '',
                'conversation_count' => (int) $row->conversation_count,
                'last_seen' => $row->last_seen,
                'last_seen_display' => self::chatbliss_leads_format_relative($row->last_seen),
                'first_seen' => $row->first_seen,
                'latest_session_id' => isset($detail->session_id) ? $detail->session_id : '',
                'top_page_url' => isset($detail->originating_page_url) ? $detail->originating_page_url : '',
                'top_page_title' => isset($detail->originating_page_title) ? $detail->originating_page_title : '',
                'is_orphan' => false,
                'status' => 'active',
            ];
        }

        // Non-transcript lead sources. Built once here, then filtered/merged based on the
        // status filter below. Deduplication priority when the same email appears in multiple
        // sources: transcripts > chat_deleted > orphan.
        $transcripts_emails_seen = array_flip(array_map(
            function ($r) {
                return strtolower($r['email']); },
            $leads
        ));

        // Chat-deleted leads: had a conversation that an admin removed. Preserved via
        // chatbliss_lead_del_* options, with timestamps so they respect date filters.
        $chat_deleted_leads_all = [];
        if ($status === 'all' || $status === 'chat_deleted') {
            $chat_deleted_leads_all = self::chatbliss_collect_chat_deleted_leads($search, $date_cutoff);
            // Dedup: drop any chat_deleted row whose email is already in the transcripts set.
            $chat_deleted_leads_all = array_values(array_filter(
                $chat_deleted_leads_all,
                function ($row) use ($transcripts_emails_seen) {
                    return !isset($transcripts_emails_seen[strtolower($row['email'])]);
                }
            ));
            foreach ($chat_deleted_leads_all as $row) {
                $transcripts_emails_seen[strtolower($row['email'])] = true;
            }
        }

        // Orphans: pre-chat form captures with no conversation. No timestamp, so skipped
        // when a date filter is active.
        $orphan_leads_all = [];
        if (($status === 'all' || $status === 'orphan') && !$date_cutoff && !$page_filter) {
            $orphan_leads_all = self::chatbliss_collect_orphan_leads($search);
            $orphan_leads_all = array_values(array_filter(
                $orphan_leads_all,
                function ($row) use ($transcripts_emails_seen) {
                    return !isset($transcripts_emails_seen[strtolower($row['email'])]);
                }
            ));
        }

        // Apply status filter to the transcripts-derived list.
        if ($status === 'orphan' || $status === 'chat_deleted') {
            $leads = [];
            $transcripts_lead_count = 0;
        }

        // Stitch the current page from the three buckets in priority order.
        $total_count = $transcripts_lead_count + count($chat_deleted_leads_all) + count($orphan_leads_all);
        $remaining_slots = $per_page - count($leads);

        if ($remaining_slots > 0 && !empty($chat_deleted_leads_all)) {
            $start = max(0, ($page - 1) * $per_page - $transcripts_lead_count);
            if ($start < count($chat_deleted_leads_all)) {
                $leads = array_merge($leads, array_slice($chat_deleted_leads_all, $start, $remaining_slots));
                $remaining_slots = $per_page - count($leads);
            }
        }

        if ($remaining_slots > 0 && !empty($orphan_leads_all)) {
            $before = $transcripts_lead_count + count($chat_deleted_leads_all);
            $start = max(0, ($page - 1) * $per_page - $before);
            if ($start < count($orphan_leads_all)) {
                $leads = array_merge($leads, array_slice($orphan_leads_all, $start, $remaining_slots));
            }
        }

        $total_pages = $per_page > 0 ? (int) ceil($total_count / $per_page) : 1;

        // Stats strip: always computed over full dataset, unaffected by filters.
        $stats = self::chatbliss_leads_stats($table, $has_page_url_column);

        // Top pages: top 5 by distinct emails captured.
        $top_pages = [];
        if ($has_page_url_column) {
            $top_pages_rows = $wpdb->get_results(
                "SELECT originating_page_url AS url,
                    MAX(originating_page_title) AS title,
                    COUNT(DISTINCT user_email) AS lead_count
             FROM {$table}
             WHERE user_email IS NOT NULL AND user_email != ''
               AND originating_page_url IS NOT NULL AND originating_page_url != ''
             GROUP BY originating_page_url
             ORDER BY lead_count DESC, url ASC
             LIMIT 5"
            );
            foreach ($top_pages_rows as $p) {
                $top_pages[] = [
                    'url' => $p->url,
                    'title' => $p->title ?: $p->url,
                    'lead_count' => (int) $p->lead_count,
                ];
            }
        }

        wp_send_json([
            'success' => true,
            'leads' => $leads,
            'page' => $page,
            'per_page' => $per_page,
            'total_count' => $total_count,
            'total_pages' => $total_pages,
            'showing_start' => $total_count === 0 ? 0 : ($offset + 1),
            'showing_end' => min($offset + $per_page, $total_count),
            'stats' => $stats,
            'top_pages' => $top_pages,
        ]);
        wp_die();
    }

    /**
     * Delete one or more leads by email. Removes every transcripts row for that
     * email and cleans up related wp_options (chatbliss_email_{sid}, chatbliss_name_{sid},
     * chatbliss_history_{sid}) and any orphan option entries matching the email.
     */
    public function chatbliss_delete_leads()
    {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Insufficient permissions']);
            wp_die();
        }
        check_ajax_referer('chatbliss_delete_leads', 'security');

        $emails_raw = isset($_POST['emails']) ? (array) wp_unslash($_POST['emails']) : [];
        $emails = [];
        foreach ($emails_raw as $e) {
            $clean = sanitize_email((string) $e);
            if ($clean) {
                $emails[] = $clean;
            }
        }
        if (empty($emails)) {
            wp_send_json_error(['message' => 'No emails provided']);
            wp_die();
        }

        $summary = self::chatbliss_wipe_leads_by_email($emails);

        wp_send_json([
            'success' => true,
            'deleted_leads' => count($emails),
            'deleted_sessions' => $summary['deleted_sessions'],
            'deleted_rows' => $summary['deleted_rows'],
        ]);
        wp_die();
    }

    /**
     * Fully wipe one or more leads by email: every transcripts row, every related wp_options
     * entry (history, pre-chat capture, chat_deleted preservation, agent name, translations).
     *
     * Shared between the Leads-tab Delete button and the transcript-delete opt-in checkbox.
     * Input emails must already be sanitized with sanitize_email().
     */
    private static function chatbliss_wipe_leads_by_email(array $emails)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'chatbliss_chat_transcripts';
        $translations_table = $wpdb->prefix . 'chatbliss_transcript_translations';
        $has_translations = $wpdb->get_var("SHOW TABLES LIKE '$translations_table'") === $translations_table;

        $deleted_sessions = 0;
        $deleted_rows = 0;
        $emails_lc = array_map('strtolower', $emails);

        foreach ($emails as $email) {
            $session_ids = $wpdb->get_col($wpdb->prepare(
                "SELECT DISTINCT session_id FROM {$table} WHERE user_email = %s",
                $email
            ));

            $rows_removed = $wpdb->delete($table, ['user_email' => $email], ['%s']);
            if ($rows_removed !== false) {
                $deleted_rows += (int) $rows_removed;
            }

            foreach ($session_ids as $sid) {
                $deleted_sessions++;
                wp_cache_delete('chat_session_' . $sid, 'chatbliss_chat_sessions');
                delete_option('chatbliss_history_' . $sid);
                delete_option('chatbliss_email_' . $sid);
                delete_option('chatbliss_name_' . $sid);
                delete_option('chatbliss_agent_name_' . $sid);
                delete_option('chatbliss_lead_del_email_' . $sid);
                delete_option('chatbliss_lead_del_name_' . $sid);
                delete_option('chatbliss_lead_del_ts_' . $sid);
                if ($has_translations) {
                    $wpdb->delete($translations_table, ['session_id' => $sid], ['%s']);
                }
            }
        }

        // Clean up any lingering option entries (orphan pre-chat captures + chat_deleted
        // preservations) whose stored value matches one of the emails being wiped.
        $lingering = $wpdb->get_results(
            "SELECT option_name, option_value FROM {$wpdb->options}
         WHERE option_name LIKE 'chatbliss_email_%' OR option_name LIKE 'chatbliss_lead_del_email_%'"
        );
        foreach ($lingering as $opt) {
            if (!in_array(strtolower(trim($opt->option_value)), $emails_lc, true)) {
                continue;
            }
            if (strpos($opt->option_name, 'chatbliss_lead_del_email_') === 0) {
                $sid = substr($opt->option_name, strlen('chatbliss_lead_del_email_'));
                delete_option('chatbliss_lead_del_email_' . $sid);
                delete_option('chatbliss_lead_del_name_' . $sid);
                delete_option('chatbliss_lead_del_ts_' . $sid);
            } else {
                $sid = substr($opt->option_name, strlen('chatbliss_email_'));
                delete_option('chatbliss_email_' . $sid);
                delete_option('chatbliss_name_' . $sid);
            }
        }

        wp_cache_delete('all_chat_sessions', 'chatbliss_chat_sessions');

        return [
            'deleted_sessions' => $deleted_sessions,
            'deleted_rows' => $deleted_rows,
        ];
    }

    /**
     * Stream a leads CSV. scope=all exports every lead under current filters is not
     * supported to keep semantics simple; caller either exports all leads or a
     * specific set of selected emails.
     */
    public function chatbliss_export_leads()
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'chatbliss'));
        }
        check_ajax_referer('chatbliss_export_leads', 'security');

        $scope = isset($_POST['scope']) ? sanitize_key($_POST['scope']) : 'all';
        $fields_mode = isset($_POST['fields']) ? sanitize_key($_POST['fields']) : 'email_and_name';
        $emails_in = isset($_POST['emails']) ? (array) wp_unslash($_POST['emails']) : [];

        $emails_in_clean = [];
        foreach ($emails_in as $e) {
            $clean = sanitize_email((string) $e);
            if ($clean) {
                $emails_in_clean[] = $clean;
            }
        }

        global $wpdb;
        $table = $wpdb->prefix . 'chatbliss_chat_transcripts';
        $has_page_url_column = !empty($wpdb->get_results("SHOW COLUMNS FROM $table LIKE 'originating_page_url'"));

        // Collect leads from transcripts.
        $transcripts_sql = "SELECT user_email AS email,
                               MAX(timestamp) AS last_seen,
                               COUNT(DISTINCT session_id) AS conversation_count
                        FROM {$table}
                        WHERE user_email IS NOT NULL AND user_email != ''";
        $params = [];
        if ($scope === 'selected' && !empty($emails_in_clean)) {
            $placeholders = implode(',', array_fill(0, count($emails_in_clean), '%s'));
            $transcripts_sql .= " AND user_email IN ({$placeholders})";
            $params = $emails_in_clean;
        }
        $transcripts_sql .= " GROUP BY user_email ORDER BY last_seen DESC";

        $rows = !empty($params)
            ? $wpdb->get_results($wpdb->prepare($transcripts_sql, $params))
            : $wpdb->get_results($transcripts_sql);

        // Hydrate each row with name + top page.
        $export_rows = [];
        foreach ($rows as $row) {
            $detail = $has_page_url_column
                ? $wpdb->get_row($wpdb->prepare(
                    "SELECT user_name, originating_page_url FROM {$table}
                 WHERE user_email = %s ORDER BY timestamp DESC LIMIT 1",
                    $row->email
                ))
                : $wpdb->get_row($wpdb->prepare(
                    "SELECT user_name FROM {$table}
                 WHERE user_email = %s ORDER BY timestamp DESC LIMIT 1",
                    $row->email
                ));
            $export_rows[] = [
                'email' => $row->email,
                'name' => isset($detail->user_name) ? (string) $detail->user_name : '',
                'conversation_count' => (int) $row->conversation_count,
                'last_seen' => $row->last_seen,
                'top_page_url' => isset($detail->originating_page_url) ? $detail->originating_page_url : '',
            ];
        }

        // Include orphan + chat_deleted leads when exporting all.
        if ($scope === 'all') {
            $transcripts_emails_lc = array_flip(array_map(
                function ($r) {
                    return strtolower($r['email']); },
                $export_rows
            ));
            foreach (self::chatbliss_collect_chat_deleted_leads('') as $cd) {
                if (isset($transcripts_emails_lc[strtolower($cd['email'])]))
                    continue;
                $transcripts_emails_lc[strtolower($cd['email'])] = true;
                $export_rows[] = [
                    'email' => $cd['email'],
                    'name' => $cd['name'],
                    'conversation_count' => 0,
                    'last_seen' => $cd['last_seen'],
                    'top_page_url' => '',
                ];
            }
            foreach (self::chatbliss_collect_orphan_leads('') as $orphan) {
                if (isset($transcripts_emails_lc[strtolower($orphan['email'])]))
                    continue;
                $transcripts_emails_lc[strtolower($orphan['email'])] = true;
                $export_rows[] = [
                    'email' => $orphan['email'],
                    'name' => $orphan['name'],
                    'conversation_count' => 0,
                    'last_seen' => '',
                    'top_page_url' => '',
                ];
            }
        }

        if (empty($export_rows)) {
            wp_send_json_error(['message' => 'No leads to export.']);
            wp_die();
        }

        $filename = 'chatbliss-leads-' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        fputs($output, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel

        if ($fields_mode === 'email_only') {
            fputcsv($output, ['Email']);
            foreach ($export_rows as $r) {
                fputcsv($output, [$r['email']]);
            }
        } else {
            fputcsv($output, ['Email', 'Name', 'Conversations', 'Last seen', 'Top page']);
            foreach ($export_rows as $r) {
                fputcsv($output, [
                    $r['email'],
                    $r['name'],
                    $r['conversation_count'],
                    $r['last_seen'],
                    $r['top_page_url'],
                ]);
            }
        }

        fclose($output);
        wp_die();
    }

    /**
     * Stats strip payload (independent of filters).
     */
    private static function chatbliss_leads_stats($table, $has_page_url_column)
    {
        global $wpdb;

        $total_transcripts_emails = (int) $wpdb->get_var(
            "SELECT COUNT(DISTINCT user_email) FROM {$table}
         WHERE user_email IS NOT NULL AND user_email != ''"
        );

        $new_this_week = (int) $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM (
            SELECT user_email FROM {$table}
            WHERE user_email IS NOT NULL AND user_email != ''
            GROUP BY user_email
            HAVING MIN(timestamp) >= %s
         ) AS new_leads",
            gmdate('Y-m-d H:i:s', strtotime('-7 days'))
        ));

        $total_convos = (int) $wpdb->get_var(
            "SELECT COUNT(DISTINCT session_id) FROM {$table}
         WHERE user_email IS NOT NULL AND user_email != ''"
        );

        $orphan_count = count(self::chatbliss_collect_orphan_leads(''));
        $chat_deleted_count = self::chatbliss_count_chat_deleted_leads();

        // Total leads = unique emails across all three sources (dedup priority: transcripts > chat_deleted > orphan
        // is already enforced at collection time in chatbliss_fetch_leads; stats re-apply it here).
        $total_leads = $total_transcripts_emails + $chat_deleted_count + $orphan_count;

        $avg = $total_transcripts_emails > 0
            ? round($total_convos / $total_transcripts_emails, 1)
            : 0;

        // Orphan % reflects *true* orphans only (pre-chat dropoffs). Chat-deleted leads are
        // excluded so the metric stays meaningful — admins shouldn't see their cleanups
        // inflate this number.
        $orphan_pct = $total_leads > 0
            ? (int) round(($orphan_count / $total_leads) * 100)
            : 0;

        return [
            'total_leads' => $total_leads,
            'new_this_week' => $new_this_week,
            'avg_convos' => $avg,
            'orphan_pct' => $orphan_pct,
            'orphan_count' => $orphan_count,
            'chat_deleted_count' => $chat_deleted_count,
        ];
    }

    /**
     * Collect leads who had a conversation that an admin later deleted (preserved via
     * chatbliss_lead_del_* options). Returns rows tagged status='chat_deleted' with the
     * original last-seen timestamp so they still sort and filter sensibly.
     *
     * @param string $search      Optional email/name substring filter.
     * @param string $date_cutoff Optional 'Y-m-d H:i:s' cutoff — only rows with last_ts >= cutoff.
     * @return array
     */
    private static function chatbliss_collect_chat_deleted_leads($search = '', $date_cutoff = '')
    {
        global $wpdb;
        $table = $wpdb->prefix . 'chatbliss_chat_transcripts';

        $rows = $wpdb->get_results(
            "SELECT option_name, option_value FROM {$wpdb->options}
         WHERE option_name LIKE 'chatbliss_lead_del_email_%'"
        );
        if (empty($rows)) {
            return [];
        }

        // Emails that currently have transcripts rows should not appear as chat_deleted —
        // they've come back and chatted, so they're active leads again.
        $emails_in_transcripts = array_map(
            'strtolower',
            (array) $wpdb->get_col(
                "SELECT DISTINCT user_email FROM {$table}
             WHERE user_email IS NOT NULL AND user_email != ''"
            )
        );
        $emails_in_transcripts = array_flip($emails_in_transcripts);

        $needle = strtolower(trim((string) $search));
        $by_email = [];

        foreach ($rows as $opt) {
            $email = sanitize_email(trim((string) $opt->option_value));
            if (!$email) {
                continue;
            }
            if (isset($emails_in_transcripts[strtolower($email)])) {
                continue;
            }
            $sid = substr($opt->option_name, strlen('chatbliss_lead_del_email_'));
            if (!$sid) {
                continue;
            }
            $name = (string) get_option('chatbliss_lead_del_name_' . $sid, '');
            $ts = (string) get_option('chatbliss_lead_del_ts_' . $sid, '');

            if ($date_cutoff !== '' && ($ts === '' || $ts < $date_cutoff)) {
                continue;
            }
            if ($needle !== '') {
                $hay = strtolower($email . ' ' . $name);
                if (strpos($hay, $needle) === false) {
                    continue;
                }
            }

            $key = strtolower($email);
            if (!isset($by_email[$key]) || (isset($by_email[$key]['last_seen']) && $ts > $by_email[$key]['last_seen'])) {
                $by_email[$key] = [
                    'email' => $email,
                    'name' => $name,
                    'conversation_count' => 0,
                    'last_seen' => $ts,
                    'last_seen_display' => $ts ? self::chatbliss_leads_format_relative($ts) : __('Chat deleted', 'chatbliss'),
                    'first_seen' => $ts,
                    'latest_session_id' => '',
                    'top_page_url' => '',
                    'top_page_title' => '',
                    'is_orphan' => false,
                    'status' => 'chat_deleted',
                ];
            }
        }

        // Newest chat_deleted first.
        usort($by_email, function ($a, $b) {
            return strcmp((string) $b['last_seen'], (string) $a['last_seen']);
        });
        return array_values($by_email);
    }

    /**
     * Count unique emails preserved as "chat deleted" (for the stats strip).
     */
    private static function chatbliss_count_chat_deleted_leads()
    {
        global $wpdb;
        $table = $wpdb->prefix . 'chatbliss_chat_transcripts';

        $emails = $wpdb->get_col(
            "SELECT DISTINCT option_value FROM {$wpdb->options}
         WHERE option_name LIKE 'chatbliss_lead_del_email_%'"
        );
        if (empty($emails)) {
            return 0;
        }

        $transcripts_emails = array_map(
            'strtolower',
            (array) $wpdb->get_col(
                "SELECT DISTINCT user_email FROM {$table}
             WHERE user_email IS NOT NULL AND user_email != ''"
            )
        );
        $transcripts_emails = array_flip($transcripts_emails);

        $count = 0;
        $seen = [];
        foreach ($emails as $raw) {
            $email = strtolower(trim((string) $raw));
            if (!$email || isset($seen[$email]) || isset($transcripts_emails[$email])) {
                continue;
            }
            $seen[$email] = true;
            $count++;
        }
        return $count;
    }

    /**
     * Find leads who submitted the pre-chat form but never produced a transcripts row.
     * Returned rows have no conversation_count, no timestamp.
     *
     * @param string $search  Optional email/name substring filter.
     * @return array
     */
    private static function chatbliss_collect_orphan_leads($search = '')
    {
        global $wpdb;
        $table = $wpdb->prefix . 'chatbliss_chat_transcripts';

        $option_rows = $wpdb->get_results(
            "SELECT option_name, option_value FROM {$wpdb->options}
         WHERE option_name LIKE 'chatbliss_email_%'"
        );
        if (empty($option_rows)) {
            return [];
        }

        // Collect all session_ids that have real transcripts rows so we can exclude them.
        $session_ids_with_rows = $wpdb->get_col(
            "SELECT DISTINCT session_id FROM {$table}
         WHERE user_email IS NOT NULL AND user_email != ''"
        );
        $session_ids_with_rows = array_flip($session_ids_with_rows);

        // Seen emails in transcripts (so orphans only include truly never-chatted leads).
        $emails_in_transcripts = array_map(
            'strtolower',
            (array) $wpdb->get_col(
                "SELECT DISTINCT user_email FROM {$table}
             WHERE user_email IS NOT NULL AND user_email != ''"
            )
        );
        $emails_in_transcripts = array_flip($emails_in_transcripts);

        $orphans_by_email = [];
        $needle = strtolower(trim((string) $search));

        foreach ($option_rows as $opt) {
            $email = sanitize_email(trim((string) $opt->option_value));
            if (!$email) {
                continue;
            }
            $sid = substr($opt->option_name, strlen('chatbliss_email_'));
            if (!$sid) {
                continue;
            }
            // Exclude leads who have any transcripts rows (they appear in the main list).
            if (isset($emails_in_transcripts[strtolower($email)])) {
                continue;
            }
            if (isset($session_ids_with_rows[$sid])) {
                continue;
            }

            $name_option = get_option('chatbliss_name_' . $sid, '');
            $name = is_string($name_option) ? trim($name_option) : '';

            if ($needle !== '') {
                $hay = strtolower($email . ' ' . $name);
                if (strpos($hay, $needle) === false) {
                    continue;
                }
            }

            $key = strtolower($email);
            if (!isset($orphans_by_email[$key])) {
                $orphans_by_email[$key] = [
                    'email' => $email,
                    'name' => $name,
                    'conversation_count' => 0,
                    'last_seen' => '',
                    'last_seen_display' => __('No conversation yet', 'chatbliss'),
                    'first_seen' => '',
                    'latest_session_id' => '',
                    'top_page_url' => '',
                    'top_page_title' => '',
                    'is_orphan' => true,
                    'status' => 'orphan',
                ];
            }
        }

        return array_values($orphans_by_email);
    }

    /**
     * Map a date_range key to a SQL-comparable cutoff string, or '' for all-time.
     */
    private static function chatbliss_leads_date_cutoff($date_range)
    {
        switch ($date_range) {
            case 'today':
                return gmdate('Y-m-d H:i:s', strtotime('-24 hours'));
            case '7d':
                return gmdate('Y-m-d H:i:s', strtotime('-7 days'));
            case '30d':
                return gmdate('Y-m-d H:i:s', strtotime('-30 days'));
            case '90d':
                return gmdate('Y-m-d H:i:s', strtotime('-90 days'));
            case 'all':
            default:
                return '';
        }
    }

    /**
     * Turn a UTC timestamp into a short relative display like "2h ago" or "Apr 12".
     */
    private static function chatbliss_leads_format_relative($timestamp)
    {
        if (!$timestamp) {
            return '';
        }
        $ts = strtotime($timestamp . ' UTC');
        if (!$ts) {
            return '';
        }
        $diff = time() - $ts;
        if ($diff < 60)
            return __('just now', 'chatbliss');
        if ($diff < 3600)
            return floor($diff / 60) . __('m ago', 'chatbliss');
        if ($diff < 86400)
            return floor($diff / 3600) . __('h ago', 'chatbliss');
        if ($diff < 604800)
            return floor($diff / 86400) . __('d ago', 'chatbliss');
        return wp_date('M j', $ts);
    }

    /**
     * Handle translation of chat messages via AJAX
     */
    public function chatbliss_translate_messages()
    {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['error' => 'Insufficient permissions']);
            wp_die();
        }

        $session_id = isset($_POST['session_id']) ? sanitize_text_field($_POST['session_id']) : '';
        $target_lang = isset($_POST['target_lang']) ? sanitize_text_field($_POST['target_lang']) : 'en';
        $messages_json = isset($_POST['messages']) ? wp_unslash($_POST['messages']) : '[]';
        $messages = json_decode($messages_json, true);

        if (empty($session_id)) {
            wp_send_json_error(['error' => 'No session ID provided']);
            wp_die();
        }

        if (empty($messages) || !is_array($messages)) {
            wp_send_json_error(['error' => 'No messages to translate']);
            wp_die();
        }

        // Language names for prompting
        $languages = [
            'en' => 'English',
            'es' => 'Spanish',
            'fr' => 'French',
            'de' => 'German',
            'it' => 'Italian',
            'pt' => 'Portuguese',
            'nl' => 'Dutch',
            'ru' => 'Russian',
            'zh' => 'Chinese',
            'ja' => 'Japanese',
            'ko' => 'Korean',
            'ar' => 'Arabic',
            'hi' => 'Hindi',
            'tr' => 'Turkish',
            'pl' => 'Polish',
            'vi' => 'Vietnamese',
            'th' => 'Thai',
            'id' => 'Indonesian',
            'sv' => 'Swedish',
            'da' => 'Danish'
        ];

        $target_lang_name = isset($languages[$target_lang]) ? $languages[$target_lang] : 'English';

        // Build combined text for translation (numbered for parsing)
        $numbered_messages = [];
        foreach ($messages as $i => $msg) {
            $content = isset($msg['content']) ? trim($msg['content']) : '';
            if (!empty($content)) {
                $numbered_messages[] = "[MSG" . $i . "]" . $content . "[/MSG" . $i . "]";
            }
        }

        if (empty($numbered_messages)) {
            wp_send_json_error(['error' => 'No valid messages to translate']);
            wp_die();
        }

        $combined_text = implode("\n\n", $numbered_messages);

        // Prepare the translation prompt
        $system_prompt = "You are a translator. Translate the following messages to {$target_lang_name}. Keep the [MSG#] and [/MSG#] tags exactly as they are - only translate the content between them. Maintain the original formatting, line breaks, and any HTML tags. Return ONLY the translated messages with the tags, no explanations.";

        // Get user's selected model and determine provider
        $options = get_option('chatbliss_options', []);
        $selected_model = $options['model'] ?? 'gpt-5.1-chat-latest';

        // Check if using OpenRouter
        if ($selected_model === 'openrouter') {
            $provider = 'openrouter';
            $selected_model = $options['openrouter_selected_model'] ?? '';
            $api_key = $options['openrouter_api_key'] ?? '';

            if (empty($selected_model)) {
                wp_send_json_error(['error' => 'No OpenRouter model selected']);
                wp_die();
            }
        } else {
            // Determine provider from model name
            $model_parts = explode('-', $selected_model);
            $provider = strtolower($model_parts[0]);

            // Get the appropriate API key based on provider
            $api_key = '';
            switch ($provider) {
                case 'gpt':
                case 'o1':
                    $api_key = $options['api_key'] ?? '';
                    break;
                case 'claude':
                    $api_key = $options['claude_api_key'] ?? '';
                    break;
                case 'grok':
                    $api_key = $options['xai_api_key'] ?? '';
                    break;
                case 'deepseek':
                    $api_key = $options['deepseek_api_key'] ?? '';
                    break;
                case 'gemini':
                    $api_key = $options['gemini_api_key'] ?? '';
                    break;
                default:
                    // Default to OpenAI
                    $api_key = $options['api_key'] ?? '';
                    $provider = 'gpt';
                    break;
            }
        }

        if (empty($api_key)) {
            wp_send_json_error(['error' => 'No API key configured for ' . $provider]);
            wp_die();
        }

        // Make API request based on provider
        $response = $this->translate_with_provider($provider, $selected_model, $api_key, $system_prompt, $combined_text);

        if (is_wp_error($response)) {
            wp_send_json_error(['error' => $response->get_error_message()]);
            wp_die();
        }

        // Parse the response to extract translated messages
        $translations = [];
        foreach ($messages as $msg) {
            $index = $msg['index'];
            $pattern = '/\[MSG' . $index . '\](.*?)\[\/MSG' . $index . '\]/s';
            if (preg_match($pattern, $response, $matches)) {
                $translations[] = [
                    'index' => $index,
                    'translated' => trim($matches[1])
                ];
            }
        }

        // Save translations to database
        if (!empty($translations)) {
            $this->save_transcript_translation($session_id, $target_lang, $translations);
        }

        wp_send_json(['success' => true, 'translations' => $translations, 'language' => $target_lang]);
        wp_die();
    }

    /**
     * Save transcript translation to database
     */
    private function save_transcript_translation($session_id, $language_code, $translations)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_transcript_translations';

        // Check if table exists, create if not
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
            chatbliss_create_translations_table();
        }

        $now = current_time('mysql');
        $translations_json = wp_json_encode($translations);

        // Use REPLACE to insert or update
        $wpdb->query($wpdb->prepare(
            "REPLACE INTO $table_name (session_id, language_code, translations, created_at, updated_at)
         VALUES (%s, %s, %s, %s, %s)",
            $session_id,
            $language_code,
            $translations_json,
            $now,
            $now
        ));
    }

    /**
     * Get saved translation for a session
     */
    public function chatbliss_get_transcript_translation()
    {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['error' => 'Insufficient permissions']);
            wp_die();
        }

        $session_id = isset($_POST['session_id']) ? sanitize_text_field($_POST['session_id']) : '';

        if (empty($session_id)) {
            wp_send_json_error(['error' => 'No session ID provided']);
            wp_die();
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_transcript_translations';

        // Check if table exists
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
            wp_send_json(['success' => true, 'has_translation' => false]);
            wp_die();
        }

        // Get the most recent translation for this session
        $result = $wpdb->get_row($wpdb->prepare(
            "SELECT language_code, translations FROM $table_name WHERE session_id = %s ORDER BY updated_at DESC LIMIT 1",
            $session_id
        ));

        if ($result) {
            $translations = json_decode($result->translations, true);
            wp_send_json([
                'success' => true,
                'has_translation' => true,
                'language' => $result->language_code,
                'translations' => $translations
            ]);
        } else {
            wp_send_json(['success' => true, 'has_translation' => false]);
        }
        wp_die();
    }

    /**
     * Translate text using the user's selected provider and model
     */
    private function translate_with_provider($provider, $model, $api_key, $system_prompt, $text)
    {
        switch ($provider) {
            case 'claude':
                return $this->translate_with_claude($api_key, $model, $system_prompt, $text);
            case 'grok':
                return $this->translate_with_xai($api_key, $model, $system_prompt, $text);
            case 'deepseek':
                return $this->translate_with_deepseek($api_key, $model, $system_prompt, $text);
            case 'gemini':
                return $this->translate_with_gemini($api_key, $model, $system_prompt, $text);
            case 'openrouter':
                return $this->translate_with_openrouter($api_key, $model, $system_prompt, $text);
            case 'gpt':
            case 'o1':
            default:
                return $this->translate_with_openai($api_key, $model, $system_prompt, $text);
        }
    }

    /**
     * Translate text using OpenAI API
     */
    private function translate_with_openai($api_key, $model, $system_prompt, $text)
    {
        $response = wp_remote_post('https://api.openai.com/v1/chat/completions', [
            'timeout' => 60,
            'headers' => [
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json'
            ],
            'body' => wp_json_encode([
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $system_prompt],
                    ['role' => 'user', 'content' => $text]
                ],
                'temperature' => 0.3
            ])
        ]);

        if (is_wp_error($response)) {
            return $response;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        if (isset($body['error'])) {
            return new WP_Error('api_error', $body['error']['message']);
        }

        if (isset($body['choices'][0]['message']['content'])) {
            return $body['choices'][0]['message']['content'];
        }

        return new WP_Error('api_error', 'Invalid API response');
    }

    /**
     * Translate text using Claude API
     */
    private function translate_with_claude($api_key, $model, $system_prompt, $text)
    {
        $response = wp_remote_post('https://api.anthropic.com/v1/messages', [
            'timeout' => 60,
            'headers' => [
                'x-api-key' => $api_key,
                'anthropic-version' => '2023-06-01',
                'Content-Type' => 'application/json'
            ],
            'body' => wp_json_encode([
                'model' => $model,
                'max_tokens' => 4096,
                'system' => $system_prompt,
                'messages' => [
                    ['role' => 'user', 'content' => $text]
                ]
            ])
        ]);

        if (is_wp_error($response)) {
            return $response;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        if (isset($body['error'])) {
            return new WP_Error('api_error', $body['error']['message']);
        }

        if (isset($body['content'][0]['text'])) {
            return $body['content'][0]['text'];
        }

        return new WP_Error('api_error', 'Invalid API response');
    }

    /**
     * Translate text using xAI (Grok) API
     */
    private function translate_with_xai($api_key, $model, $system_prompt, $text)
    {
        $response = wp_remote_post('https://api.x.ai/v1/chat/completions', [
            'timeout' => 60,
            'headers' => [
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json'
            ],
            'body' => wp_json_encode([
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $system_prompt],
                    ['role' => 'user', 'content' => $text]
                ],
                'temperature' => 0.3
            ])
        ]);

        if (is_wp_error($response)) {
            return $response;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        if (isset($body['error'])) {
            return new WP_Error('api_error', $body['error']['message']);
        }

        if (isset($body['choices'][0]['message']['content'])) {
            return $body['choices'][0]['message']['content'];
        }

        return new WP_Error('api_error', 'Invalid API response');
    }

    /**
     * Translate text using DeepSeek API
     */
    private function translate_with_deepseek($api_key, $model, $system_prompt, $text)
    {
        $response = wp_remote_post('https://api.deepseek.com/v1/chat/completions', [
            'timeout' => 60,
            'headers' => [
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json'
            ],
            'body' => wp_json_encode([
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $system_prompt],
                    ['role' => 'user', 'content' => $text]
                ],
                'temperature' => 0.3
            ])
        ]);

        if (is_wp_error($response)) {
            return $response;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        if (isset($body['error'])) {
            return new WP_Error('api_error', $body['error']['message']);
        }

        if (isset($body['choices'][0]['message']['content'])) {
            return $body['choices'][0]['message']['content'];
        }

        return new WP_Error('api_error', 'Invalid API response');
    }

    /**
     * Translate text using Google Gemini API
     */
    private function translate_with_gemini($api_key, $model, $system_prompt, $text)
    {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent?key=' . $api_key;

        $response = wp_remote_post($url, [
            'timeout' => 60,
            'headers' => [
                'Content-Type' => 'application/json'
            ],
            'body' => wp_json_encode([
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $system_prompt . "\n\n" . $text]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.3
                ]
            ])
        ]);

        if (is_wp_error($response)) {
            return $response;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        if (isset($body['error'])) {
            return new WP_Error('api_error', $body['error']['message']);
        }

        if (isset($body['candidates'][0]['content']['parts'][0]['text'])) {
            return $body['candidates'][0]['content']['parts'][0]['text'];
        }

        return new WP_Error('api_error', 'Invalid API response');
    }

    /**
     * Translate text using OpenRouter API
     */
    private function translate_with_openrouter($api_key, $model, $system_prompt, $text)
    {
        $response = wp_remote_post('https://openrouter.ai/api/v1/chat/completions', [
            'timeout' => 60,
            'headers' => [
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json',
                'HTTP-Referer' => home_url(),
                'X-Title' => 'ChatBliss Translation'
            ],
            'body' => wp_json_encode([
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $system_prompt],
                    ['role' => 'user', 'content' => $text]
                ],
                'temperature' => 0.3
            ])
        ]);

        if (is_wp_error($response)) {
            return $response;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        if (isset($body['error'])) {
            return new WP_Error('api_error', $body['error']['message']);
        }

        if (isset($body['choices'][0]['message']['content'])) {
            return $body['choices'][0]['message']['content'];
        }

        return new WP_Error('api_error', 'Invalid API response');
    }

    public function chatbliss_fetch_chat_history()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_chat_transcripts';
        $url_clicks_table = $wpdb->prefix . 'chatbliss_url_clicks';

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Insufficient permissions']);
            wp_die();
        }

        $page = isset($_POST['page']) ? absint($_POST['page']) : 1;
        $per_page = isset($_POST['per_page']) ? absint($_POST['per_page']) : 50;
        $offset = ($page - 1) * $per_page;
        $search = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
        $sort_order = isset($_POST['sort_order']) && $_POST['sort_order'] === 'asc' ? 'ASC' : 'DESC';

        // Build search condition
        $search_condition = '';
        $search_params = [];
        if (!empty($search)) {
            $search_condition = "WHERE (
            session_id LIKE %s
            OR user_email LIKE %s
            OR user_name LIKE %s
            OR user_identifier LIKE %s
            OR message LIKE %s
        )";
            $search_params = array_fill(0, 5, '%' . $wpdb->esc_like($search) . '%');
        }

        // Get total count
        $count_query = !empty($search)
            ? $wpdb->prepare("SELECT COUNT(DISTINCT session_id) FROM {$table_name} {$search_condition}", $search_params)
            : "SELECT COUNT(DISTINCT session_id) FROM {$table_name}";
        $total_sessions = (int) $wpdb->get_var($count_query);

        // Get session IDs for current page (sorted by newest or oldest)
        $session_query = !empty($search)
            ? $wpdb->prepare(
                "SELECT DISTINCT t.session_id FROM {$table_name} t {$search_condition}
             GROUP BY t.session_id ORDER BY MAX(t.timestamp) {$sort_order} LIMIT %d OFFSET %d",
                array_merge($search_params, [$per_page, $offset])
            )
            : $wpdb->prepare(
                "SELECT DISTINCT session_id FROM {$table_name}
             GROUP BY session_id ORDER BY MAX(timestamp) {$sort_order} LIMIT %d OFFSET %d",
                $per_page,
                $offset
            );
        $session_ids = $wpdb->get_col($session_query);

        $total_pages = ceil($total_sessions / $per_page);

        if (empty($session_ids)) {
            wp_send_json([
                'success' => true,
                'sessions' => [],
                'page' => $page,
                'total_pages' => 0,
                'total_sessions' => 0,
                'showing_start' => 0,
                'showing_end' => 0
            ]);
            wp_die();
        }

        // Check for optional columns/tables
        $url_table_exists = $wpdb->get_var("SHOW TABLES LIKE '$url_clicks_table'") === $url_clicks_table;
        $originating_columns_exist = !empty($wpdb->get_results("SHOW COLUMNS FROM $table_name LIKE 'originating_page_url'"));

        // Build session list data
        $sessions = [];
        foreach ($session_ids as $session_id) {
            // Get session metadata
            $session_data = $originating_columns_exist
                ? $wpdb->get_row($wpdb->prepare(
                    "SELECT user_email, user_name, user_identifier, originating_page_url, originating_page_title, timestamp
                 FROM {$table_name} WHERE session_id = %s ORDER BY timestamp ASC LIMIT 1",
                    $session_id
                ))
                : $wpdb->get_row($wpdb->prepare(
                    "SELECT user_email, user_name, user_identifier, timestamp FROM {$table_name}
                 WHERE session_id = %s LIMIT 1",
                    $session_id
                ));

            // Get message count and latest timestamp
            $message_stats = $wpdb->get_row($wpdb->prepare(
                "SELECT COUNT(*) as count, MAX(timestamp) as latest FROM {$table_name} WHERE session_id = %s",
                $session_id
            ));

            // Get first user message as preview
            $first_user_msg = $wpdb->get_var($wpdb->prepare(
                "SELECT message FROM {$table_name} WHERE session_id = %s AND role = 'user' ORDER BY timestamp ASC LIMIT 1",
                $session_id
            ));
            $preview = $first_user_msg ? wp_trim_words(wp_strip_all_tags(stripslashes($first_user_msg)), 12, '...') : 'No messages';

            // Build display name
            $user_email = !empty($session_data->user_email) ? $session_data->user_email : '';
            $user_name = !empty($session_data->user_name) ? $session_data->user_name : '';
            $user_identifier = !empty($session_data->user_identifier) ? $session_data->user_identifier : 'Guest';

            $display_name = $user_name ?: ($user_email ? explode('@', $user_email)[0] : $user_identifier);
            $display_sub = $user_email ?: ('ID: ' . $user_identifier);

            // Format time - show relative for recent, date for older
            $timestamp = strtotime($message_stats->latest . ' UTC');
            $now = time();
            $diff = $now - $timestamp;
            if ($diff < 3600) {
                $time_display = floor($diff / 60) . 'm ago';
            } elseif ($diff < 86400) {
                $time_display = floor($diff / 3600) . 'h ago';
            } elseif ($diff < 604800) {
                $time_display = floor($diff / 86400) . 'd ago';
            } else {
                $time_display = wp_date('M j', $timestamp);
            }

            // Get initials for avatar
            $initials = strtoupper(substr($display_name, 0, 2));
            if (strlen($display_name) > 2 && strpos($display_name, ' ') !== false) {
                $parts = explode(' ', $display_name);
                $initials = strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
            }

            $sessions[] = [
                'session_id' => $session_id,
                'display_name' => $display_name,
                'display_sub' => $display_sub,
                'initials' => $initials,
                'preview' => $preview,
                'message_count' => (int) $message_stats->count,
                'time_display' => $time_display,
                'timestamp' => $message_stats->latest
            ];
        }

        wp_send_json([
            'success' => true,
            'sessions' => $sessions,
            'page' => $page,
            'total_pages' => $total_pages,
            'total_sessions' => $total_sessions,
            'showing_start' => $offset + 1,
            'showing_end' => min($offset + $per_page, $total_sessions)
        ]);
        wp_die();
    }

    /**
     * Fetch single conversation details for split-panel view
     */
    public function chatbliss_fetch_conversation()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_chat_transcripts';
        $url_clicks_table = $wpdb->prefix . 'chatbliss_url_clicks';

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Insufficient permissions']);
            wp_die();
        }

        $session_id = isset($_POST['session_id']) ? sanitize_text_field($_POST['session_id']) : '';
        if (empty($session_id)) {
            wp_send_json_error(['message' => 'No session ID provided']);
            wp_die();
        }

        // Check for optional columns/tables
        $url_table_exists = $wpdb->get_var("SHOW TABLES LIKE '$url_clicks_table'") === $url_clicks_table;
        $originating_columns_exist = !empty($wpdb->get_results("SHOW COLUMNS FROM $table_name LIKE 'originating_page_url'"));

        // Get session metadata
        $session_data = $originating_columns_exist
            ? $wpdb->get_row($wpdb->prepare(
                "SELECT user_email, user_name, user_identifier, originating_page_url, originating_page_title, timestamp
             FROM {$table_name} WHERE session_id = %s ORDER BY timestamp ASC LIMIT 1",
                $session_id
            ))
            : $wpdb->get_row($wpdb->prepare(
                "SELECT user_email, user_name, user_identifier, timestamp FROM {$table_name}
             WHERE session_id = %s LIMIT 1",
                $session_id
            ));

        if (!$session_data) {
            wp_send_json_error(['message' => 'Session not found']);
            wp_die();
        }

        // Get clicked URLs
        $clicked_urls = [];
        if ($url_table_exists) {
            $url_clicks = $wpdb->get_results($wpdb->prepare(
                "SELECT DISTINCT clicked_url FROM {$url_clicks_table}
             WHERE session_id = %s ORDER BY click_timestamp ASC",
                $session_id
            ));
            foreach ($url_clicks as $click) {
                $clicked_urls[] = $click->clicked_url;
            }
        }

        // Get all messages
        $messages = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$table_name} WHERE session_id = %s ORDER BY timestamp ASC",
            $session_id
        ));

        // Build user info
        $user_email = !empty($session_data->user_email) ? $session_data->user_email : '';
        $user_name = !empty($session_data->user_name) ? $session_data->user_name : '';
        $user_identifier = !empty($session_data->user_identifier) ? $session_data->user_identifier : 'Guest';

        $display_name = $user_name ?: ($user_email ? explode('@', $user_email)[0] : $user_identifier);
        $display_sub = $user_email ?: ('ID: ' . $user_identifier);

        // Get initials
        $initials = strtoupper(substr($display_name, 0, 2));
        if (strlen($display_name) > 2 && strpos($display_name, ' ') !== false) {
            $parts = explode(' ', $display_name);
            $initials = strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
        }

        // Page info
        $page_url = $originating_columns_exist && !empty($session_data->originating_page_url) ? $session_data->originating_page_url : '';
        $page_title = '';
        if ($page_url) {
            $page_title = !empty($session_data->originating_page_title) ? $session_data->originating_page_title : parse_url($page_url, PHP_URL_PATH);
        }

        // Format messages for output
        $formatted_messages = [];
        foreach ($messages as $msg) {
            $is_user = ($msg->role === 'user');
            $is_bot = ($msg->role === 'bot' || $msg->role === 'assistant');

            $content = wp_kses(
                stripslashes($msg->message),
                [
                    'b' => [],
                    'strong' => [],
                    'i' => [],
                    'em' => [],
                    'u' => [],
                    'br' => [],
                    'p' => [],
                    'ul' => [],
                    'ol' => [],
                    'li' => [],
                    'a' => ['href' => [], 'title' => [], 'target' => [], 'class' => []],
                    'div' => ['class' => [], 'id' => [], 'data-nonce' => []],
                    'img' => ['src' => [], 'alt' => [], 'class' => []],
                    'h3' => ['class' => []],
                    'h4' => ['class' => []],
                    'button' => ['type' => [], 'class' => [], 'data-product-id' => [], 'data-nonce' => [], 'data-product-type' => [], 'data-original-text' => [], 'data-chatbliss-action' => []],
                    'select' => ['class' => [], 'data-attribute' => []],
                    'option' => ['value' => []],
                    'span' => ['class' => []],
                    'del' => [],
                    'ins' => [],
                ]
            );
            $formatted_content = $this->format_transcript_message($content);

            $has_rag = $is_bot && !empty($msg->rag_context);

            $formatted_messages[] = [
                'id' => $msg->id,
                'role' => $msg->role,
                'is_user' => $is_user,
                'is_bot' => $is_bot,
                'content' => $formatted_content,
                'timestamp' => wp_date('g:i A', strtotime($msg->timestamp . ' UTC')),
                'full_timestamp' => wp_date('F j, Y g:i A', strtotime($msg->timestamp . ' UTC')),
                'has_rag' => $has_rag
            ];
        }

        // First message timestamp for "started" display
        $started = !empty($messages) ? wp_date('M j, Y g:i A', strtotime($messages[0]->timestamp . ' UTC')) : '-';

        wp_send_json([
            'success' => true,
            'session_id' => $session_id,
            'user' => [
                'name' => $display_name,
                'sub' => $display_sub,
                'initials' => $initials,
                'email' => $user_email,
                'identifier' => $user_identifier
            ],
            'page' => [
                'url' => $page_url,
                'title' => $page_title
            ],
            'clicked_urls' => $clicked_urls,
            'messages' => $formatted_messages,
            'message_count' => count($messages),
            'started' => $started
        ]);
        wp_die();
    }


    /**
     * ALTERNATIVE: Simpler helper method using string replacement
     */
    private function highlight_clicked_links($message_content, $clicked_urls)
    {
        if (empty($clicked_urls)) {
            return wp_kses(
                $message_content,
                [
                    'b' => [],
                    'strong' => [],
                    'i' => [],
                    'em' => [],
                    'u' => [],
                    'br' => [],
                    'p' => [],
                    'ul' => [],
                    'ol' => [],
                    'li' => [],
                    'a' => ['href' => [], 'title' => [], 'target' => [], 'class' => []]
                ]
            );
        }

        // First apply standard sanitization
        $message_content = wp_kses(
            $message_content,
            [
                'b' => [],
                'strong' => [],
                'i' => [],
                'em' => [],
                'u' => [],
                'br' => [],
                'p' => [],
                'ul' => [],
                'ol' => [],
                'li' => [],
                'a' => ['href' => [], 'title' => [], 'target' => [], 'class' => []]
            ]
        );

        // Process each clicked URL
        foreach ($clicked_urls as $clicked_url) {
            // Try multiple patterns to catch different link formats
            $patterns = [
                // Standard link format
                '/<a([^>]*href=["\']' . preg_quote($clicked_url, '/') . '["\'][^>]*)>/i',
                // Link with trailing slash
                '/<a([^>]*href=["\']' . preg_quote(rtrim($clicked_url, '/'), '/') . '\/?["\'][^>]*)>/i',
                // Encoded entities version
                '/<a([^>]*href=["\']' . preg_quote(htmlentities($clicked_url), '/') . '["\'][^>]*)>/i',
            ];

            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $message_content)) {
                    $message_content = preg_replace_callback(
                        $pattern,
                        function ($matches) {
                            $full_match = $matches[0];
                            $attributes = $matches[1];

                            // Check if it already has the class
                            if (strpos($full_match, 'chatbliss-clicked-link') !== false) {
                                return $full_match;
                            }

                            // Check if class attribute exists
                            if (preg_match('/class=["\']([^"\']*)["\']/', $attributes, $class_matches)) {
                                // Add to existing class
                                $new_attributes = preg_replace(
                                    '/class=["\']([^"\']*)["\']/',
                                    'class="$1 chatbliss-clicked-link"',
                                    $attributes
                                );
                            } else {
                                // Add new class attribute
                                $new_attributes = $attributes . ' class="chatbliss-clicked-link"';
                            }

                            // Add title if not present
                            if (strpos($new_attributes, 'title=') === false) {
                                $new_attributes .= ' title="User clicked this link"';
                            }

                            return '<a' . $new_attributes . '>';
                        },
                        $message_content
                    );

                    // If we found and replaced, break out of the patterns loop
                    break;
                }
            }
        }

        return $message_content;
    }

    public function chatbliss_create_prompts_page()
    {
        //error_log('=== DEBUG: chatbliss_create_prompts_page started ===');

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_system_prompt_content';

        $knowledge_manager = ChatBliss_Knowledge_Manager::get_instance();
        $pinecone_manager = ChatBliss_Pinecone_Manager::get_instance();

        // Display success message if all prompts were deleted
        if (isset($_GET['all_deleted']) && $_GET['all_deleted'] === 'true') {
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('All knowledge has been deleted successfully.', 'chatbliss') . '</p><button type="button" class="notice-dismiss"><span class="screen-reader-text">' . esc_html__('Dismiss this notice.', 'chatbliss') . '</span></button></div>';
        }

        // Set up pagination, search query, and content type filter
        $nonce = isset($_GET['_wpnonce']) ? sanitize_text_field($_GET['_wpnonce']) : '';
        $search_query = (!empty($nonce) && wp_verify_nonce($nonce, 'chatbliss_prompts_search_nonce') && isset($_GET['search'])) ? sanitize_text_field($_GET['search']) : '';
        $content_type_filter = isset($_GET['content_type']) ? sanitize_key($_GET['content_type']) : ''; // ADDED 2.5.6
        $current_page = isset($_GET['paged']) ? absint($_GET['paged']) : 1;
        $per_page = 25;

        //error_log('DEBUG: Search query: ' . $search_query);
        //error_log('DEBUG: Content type filter: ' . $content_type_filter);
        //error_log('DEBUG: Current page: ' . $current_page);
        //error_log('DEBUG: Per page: ' . $per_page);

        // ================================
        // MULTI-BOT CONFIGURATION
        // ================================

        // Check for multi-bot and set up bot selection
        if (class_exists('ChatBliss_Multi_Bot_Manager')) {
            $multi_bot_manager = ChatBliss_Multi_Bot_Core_Manager::get_instance();
            $available_bots = $multi_bot_manager->get_available_bots();

            // Get saved bot selection (user-specific first, then site-wide default)
            $user_id = get_current_user_id();
            $saved_bot_id = get_user_meta($user_id, 'chatbliss_selected_knowledge_bot', true);
            if (empty($saved_bot_id)) {
                $saved_bot_id = get_option('chatbliss_current_knowledge_bot', 'default');
            }

            // Allow URL override but default to saved selection
            $current_bot_id = isset($_GET['bot_id']) ? sanitize_key($_GET['bot_id']) : $saved_bot_id;
            $multibot_active = true;
        } else {
            $current_bot_id = 'default';
            $multibot_active = false;
        }

        // ================================
        // DATA SOURCE CONFIGURATION
        // ================================

        // Get bot-specific Pinecone settings
        $pinecone_options = $pinecone_manager->chatbliss_get_bot_pinecone_options($current_bot_id);
        $use_pinecone = ($pinecone_options['chatbliss_use_pinecone'] ?? '0') === '1';
        $pinecone_api_key = $pinecone_options['chatbliss_pinecone_api_key'] ?? '';

        // Get OpenAI Vector Store settings
        $vectorstore_options = get_option('chatbliss_openai_vectorstore_options', array());
        $use_vectorstore = ($vectorstore_options['chatbliss_use_openai_vectorstore'] ?? '0') === '1';

        //error_log('DEBUG: Bot ' . $current_bot_id . ' - Use Pinecone: ' . ($use_pinecone ? 'YES' : 'NO'));
        //error_log('DEBUG: Bot ' . $current_bot_id . ' - Has API Key: ' . (!empty($pinecone_api_key) ? 'YES' : 'NO'));
        //error_log('DEBUG: Bot ' . $current_bot_id . ' - Host: ' . ($pinecone_options['chatbliss_pinecone_host'] ?? 'NOT SET'));
        //error_log('DEBUG: Bot ' . $current_bot_id . ' - Namespace: ' . ($pinecone_options['chatbliss_pinecone_namespace'] ?? 'NOT SET'));

        if ($use_pinecone && !empty($pinecone_api_key)) {
            //error_log('DEBUG: Using PINECONE data source with bot-specific config');
            // PINECONE DATA SOURCE
            $data_source = 'pinecone';

            // IMPORTANT: Pass the bot-specific $pinecone_options, not default options!
            // UPDATED 2.5.6: Added content_type_filter parameter
            $records = $pinecone_manager->chatbliss_fetch_pinecone_records($pinecone_options, $search_query, $current_page, $per_page, $current_bot_id, $content_type_filter);

            // TEMPORARY DEBUG - Add this right after the fetch call
            //error_log('=== DEBUG: Bot switching issue ===');
            //error_log('Current bot ID: ' . $current_bot_id);
            //error_log('Use Pinecone: ' . ($use_pinecone ? 'YES' : 'NO'));
            //error_log('Records returned: ' . count($records['data'] ?? []));
            //error_log('Total records: ' . ($records['total'] ?? 0));

            // Check first few records to see their bot_id
            if (!empty($records['data'])) {
                foreach (array_slice($records['data'], 0, 3) as $i => $record) {
                    $record_bot_id = $record->bot_id ?? 'NOT_SET';
                    //error_log('Record ' . ($i+1) . ' bot_id: ' . $record_bot_id . ', content preview: ' . substr($record->article_content ?? '', 0, 30) . '...');
                }
            }
            //error_log('=== END DEBUG ===');

            $total_records = $records['total'] ?? 0;
            $prompts = $records['data'] ?? array();
            $total_in_database = $records['total_in_database'] ?? 0;
            $showing_recent_only = $records['showing_recent_only'] ?? false;

            $total_pages = ceil($total_records / $per_page);

        } else {
            //error_log('DEBUG: Using WORDPRESS DB data source');
            // WORDPRESS DB DATA SOURCE (your existing logic)
            $data_source = 'wordpress';

            // Initialize these variables for WordPress DB
            $total_in_database = 0;
            $showing_recent_only = false;

            $offset = ($current_page - 1) * $per_page;

            // UPDATED 2.5.6: Build WHERE clause for search and content type filtering
            $where_clauses = array();
            $where_values = array();

            if ($search_query) {
                $where_clauses[] = "article_content LIKE %s";
                $where_values[] = '%' . $wpdb->esc_like($search_query) . '%';
            }

            if ($content_type_filter) {
                $where_clauses[] = "content_type = %s";
                $where_values[] = $content_type_filter;
            }

            $sql_where = "";
            if (!empty($where_clauses)) {
                $sql_where = "WHERE " . implode(" AND ", $where_clauses);
            }

            // UPDATED 2.6.3: Count unique entries (by source_url) instead of individual rows
            // This ensures pagination shows X entries per page, not X chunks
            // Entries with empty source_url are counted individually
            if (!empty($where_values)) {
                // Count unique source_urls + count of rows with empty source_url
                $count_query = $wpdb->prepare(
                    "SELECT (SELECT COUNT(DISTINCT source_url) FROM {$table_name} {$sql_where} AND source_url != '') +
                        (SELECT COUNT(*) FROM {$table_name} {$sql_where} AND (source_url = '' OR source_url IS NULL))",
                    array_merge($where_values, $where_values)
                );
            } else {
                $count_query = "SELECT (SELECT COUNT(DISTINCT source_url) FROM {$table_name} WHERE source_url != '') +
                                  (SELECT COUNT(*) FROM {$table_name} WHERE source_url = '' OR source_url IS NULL)";
            }
            $total_records = $wpdb->get_var($count_query);
            $total_pages = ceil($total_records / $per_page);

            // UPDATED 2.6.3: Get unique source_urls for pagination, then fetch all their rows
            // Step 1: Get the source_urls for this page (distinct URLs ordered by latest timestamp)
            if (!empty($where_values)) {
                $urls_query = $wpdb->prepare(
                    "SELECT source_url, MAX(timestamp) as latest_ts FROM {$table_name} {$sql_where}
                 GROUP BY source_url ORDER BY latest_ts DESC LIMIT %d OFFSET %d",
                    array_merge($where_values, array($per_page, $offset))
                );
            } else {
                $urls_query = $wpdb->prepare(
                    "SELECT source_url, MAX(timestamp) as latest_ts FROM {$table_name}
                 GROUP BY source_url ORDER BY latest_ts DESC LIMIT %d OFFSET %d",
                    $per_page,
                    $offset
                );
            }
            $page_urls = $wpdb->get_results($urls_query);

            // Step 2: Fetch all rows for these source_urls
            $prompts = array();
            if (!empty($page_urls)) {
                // Build URL order map to preserve newest-first ordering from step 1
                $url_order_map = array();
                $url_list = array();
                $has_empty_url = false;
                $order_index = 0;
                foreach ($page_urls as $url_row) {
                    if (empty($url_row->source_url)) {
                        $has_empty_url = true;
                        $url_order_map['__empty__'] = $order_index++;
                    } else {
                        $url_list[] = $url_row->source_url;
                        $url_order_map[$url_row->source_url] = $order_index++;
                    }
                }

                // Build query to fetch all rows for these URLs
                $url_conditions = array();
                $url_values = array();

                if (!empty($url_list)) {
                    $placeholders = implode(',', array_fill(0, count($url_list), '%s'));
                    $url_conditions[] = "source_url IN ($placeholders)";
                    $url_values = array_merge($url_values, $url_list);
                }

                if ($has_empty_url) {
                    $url_conditions[] = "(source_url = '' OR source_url IS NULL)";
                }

                if (!empty($url_conditions)) {
                    $url_where = "WHERE (" . implode(" OR ", $url_conditions) . ")";

                    // Add original filters back
                    if (!empty($where_clauses)) {
                        $url_where .= " AND " . implode(" AND ", $where_clauses);
                        $url_values = array_merge($url_values, $where_values);
                    }

                    if (!empty($url_values)) {
                        $prompts_query = $wpdb->prepare(
                            "SELECT * FROM {$table_name} {$url_where} ORDER BY timestamp DESC",
                            $url_values
                        );
                    } else {
                        $prompts_query = "SELECT * FROM {$table_name} {$url_where} ORDER BY timestamp DESC";
                    }

                    $prompts = $wpdb->get_results($prompts_query);

                    // Sort prompts by the original URL order (newest first), then by timestamp within each URL group
                    usort($prompts, function ($a, $b) use ($url_order_map) {
                        $url_a = empty($a->source_url) ? '__empty__' : $a->source_url;
                        $url_b = empty($b->source_url) ? '__empty__' : $b->source_url;
                        $order_a = $url_order_map[$url_a] ?? PHP_INT_MAX;
                        $order_b = $url_order_map[$url_b] ?? PHP_INT_MAX;

                        // First sort by URL order (newest URLs first)
                        if ($order_a !== $order_b) {
                            return $order_a - $order_b;
                        }

                        // Within same URL, sort by timestamp DESC (newest chunks first)
                        return strtotime($b->timestamp) - strtotime($a->timestamp);
                    });
                }
            }
        }

        // ================================
        // PAGINATION GENERATION
        // ================================

        // Generate pagination links
        if ($total_pages > 1) {
            // Build a clean base URL with only necessary parameters
            $pagination_args = array('page' => 'chatbliss-prompts');

            // Preserve bot_id parameter if multi-bot is active
            if ($multibot_active && !empty($current_bot_id) && $current_bot_id !== 'default') {
                $pagination_args['bot_id'] = $current_bot_id;
            }

            // Preserve search query and nonce if present
            if ($search_query) {
                $pagination_args['search'] = $search_query;
                if (!empty($nonce)) {
                    $pagination_args['_wpnonce'] = $nonce;
                }
            }

            // Preserve content type filter if present
            if ($content_type_filter) {
                $pagination_args['content_type'] = $content_type_filter;
            }

            // Build clean base URL
            $base_url = add_query_arg($pagination_args, admin_url('admin.php'));

            $page_links = paginate_links(array(
                'base' => $base_url . '%_%',
                'format' => '&paged=%#%',
                'prev_text' => __('&laquo; Previous', 'chatbliss'),
                'next_text' => __('Next &raquo;', 'chatbliss'),
                'total' => $total_pages,
                'current' => $current_page,
                'type' => 'plain',
            ));
        } else {
            $page_links = '';
        }

        // ================================
        // PROCESSING STATUS RETRIEVAL
        // ================================

        // Retrieve processing statuses using queue-based method
        $processing_statuses = $knowledge_manager->chatbliss_get_processing_statuses();
        $pdf_status = $processing_statuses['pdf_status'];
        $sitemap_status = $processing_statuses['sitemap_status'];
        $is_processing = $processing_statuses['is_processing'];

        //error_log('=== DEBUG: chatbliss_create_prompts_page data preparation completed ===');

        // ================================
        // RENDER PAGE WITH NEW SIDEBAR LAYOUT
        // ================================

        // Include the new knowledge page template
        require_once plugin_dir_path(__FILE__) . 'admin-knowledge-page.php';

        // Package all page data for the render function
        $page_data = array(
            'prompts' => $prompts,
            'total_records' => $total_records,
            'total_pages' => $total_pages,
            'current_page' => $current_page,
            'per_page' => $per_page,
            'page_links' => $page_links,
            'search_query' => $search_query,
            'content_type_filter' => $content_type_filter,
            'data_source' => $data_source,
            'use_pinecone' => $use_pinecone,
            'use_vectorstore' => $use_vectorstore,
            'multibot_active' => $multibot_active,
            'current_bot_id' => $current_bot_id,
            'pdf_status' => $pdf_status,
            'sitemap_status' => $sitemap_status,
            'is_processing' => $is_processing,
            'total_in_database' => $total_in_database ?? 0,
            'showing_recent_only' => $showing_recent_only ?? false,
        );

        // Render the new sidebar-based page
        chatbliss_render_knowledge_page($this, $knowledge_manager, $page_data);
    }

    /**
     * Get bot-specific Pinecone configuration
     * Used in the knowledge retrieval functions
     */
    private function get_bot_pinecone_config($bot_id = 'default')
    {
        //error_log("CHATBLISS DEBUG: get_bot_pinecone_config called for bot: " . $bot_id);

        // If default bot or multi-bot add-on not active, use default Pinecone config
        if ($bot_id === 'default' || !class_exists('ChatBliss_Multi_Bot_Manager')) {
            //error_log("CHATBLISS DEBUG: Using default Pinecone config (no multi-bot or bot is 'default')");
            $addon_options = get_option('chatbliss_pinecone_addon_options', array());
            $config = array(
                'use_pinecone' => (isset($addon_options['chatbliss_use_pinecone']) && $addon_options['chatbliss_use_pinecone'] === '1'),
                'api_key' => $addon_options['chatbliss_pinecone_api_key'] ?? '',
                'host' => $addon_options['chatbliss_pinecone_host'] ?? '',
                'namespace' => $addon_options['chatbliss_pinecone_namespace'] ?? ''
            );
            //error_log("CHATBLISS DEBUG: Default config - use_pinecone: " . ($config['use_pinecone'] ? 'true' : 'false'));
            return $config;
        }

        //error_log("CHATBLISS DEBUG: Calling filter 'chatbliss_get_bot_pinecone_config' for bot: " . $bot_id);

        // Hook for multi-bot add-on to provide bot-specific Pinecone config
        $bot_pinecone_config = apply_filters('chatbliss_get_bot_pinecone_config', array(), $bot_id);

        if (!empty($bot_pinecone_config)) {
            //error_log("CHATBLISS DEBUG: Got bot-specific config from filter");
            //error_log("  - use_pinecone: " . (isset($bot_pinecone_config['use_pinecone']) ? ($bot_pinecone_config['use_pinecone'] ? 'true' : 'false') : 'not set'));
            //error_log("  - host: " . ($bot_pinecone_config['host'] ?? 'not set'));
            //error_log("  - namespace: " . ($bot_pinecone_config['namespace'] ?? 'not set'));
        } else {
            //error_log("CHATBLISS DEBUG: Filter returned empty config!");
        }

        return is_array($bot_pinecone_config) ? $bot_pinecone_config : array();
    }

    public function chatbliss_delete_chat_history()
    {
        if (!current_user_can('manage_options')) {
            echo wp_json_encode(['error' => esc_html__('You do not have sufficient permissions.', 'chatbliss')]);
            wp_die();
        }
        check_ajax_referer('chatbliss_delete_chat_history', 'security');

        if (!isset($_POST['delete_session_ids']) || !is_array($_POST['delete_session_ids'])) {
            echo wp_json_encode(['error' => esc_html__('No chat sessions selected for deletion.', 'chatbliss')]);
            wp_die();
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_chat_transcripts';
        $translations_table = $wpdb->prefix . 'chatbliss_transcript_translations';
        $has_translations = $wpdb->get_var("SHOW TABLES LIKE '$translations_table'") === $translations_table;

        // When true, any lead attached to these sessions is fully wiped (all their sessions,
        // across the whole table). Default false: the chat rows go away but the lead is
        // preserved as a separate "chat deleted" lead in the Leads tab.
        $also_delete_lead = !empty($_POST['also_delete_lead']) && $_POST['also_delete_lead'] !== 'false';

        $deleted_count = 0;
        $preserved_as_deleted_leads = 0;
        $emails_to_fully_wipe = [];

        foreach ((array) $_POST['delete_session_ids'] as $session_id) {
            $session_id_sanitized = sanitize_text_field($session_id);
            if ($session_id_sanitized === '') {
                continue;
            }

            // Capture the lead info attached to this session *before* we delete the rows.
            $lead_row = $wpdb->get_row($wpdb->prepare(
                "SELECT user_email, user_name, MAX(timestamp) AS last_ts
             FROM {$table_name}
             WHERE session_id = %s AND user_email IS NOT NULL AND user_email != ''
             GROUP BY user_email, user_name
             ORDER BY last_ts DESC LIMIT 1",
                $session_id_sanitized
            ));

            wp_cache_delete('chat_session_' . $session_id_sanitized, 'chatbliss_chat_sessions');
            $wpdb->delete($table_name, ['session_id' => $session_id_sanitized]);

            if ($has_translations) {
                $wpdb->delete($translations_table, ['session_id' => $session_id_sanitized]);
            }

            delete_option('chatbliss_history_' . $session_id_sanitized);
            delete_option('chatbliss_agent_name_' . $session_id_sanitized);

            if ($lead_row && !empty($lead_row->user_email)) {
                if ($also_delete_lead) {
                    // Full-wipe requested — queue the email so that all their sessions and
                    // related options get swept below. Also clear this session's pre-chat
                    // capture options (they're no longer meaningful).
                    $emails_to_fully_wipe[strtolower($lead_row->user_email)] = $lead_row->user_email;
                    delete_option('chatbliss_email_' . $session_id_sanitized);
                    delete_option('chatbliss_name_' . $session_id_sanitized);
                } else {
                    // Preserve the lead in a "Chat deleted" state via distinct option keys so
                    // they stay out of the orphan bucket (orphan = pre-chat form dropoff).
                    update_option('chatbliss_lead_del_email_' . $session_id_sanitized, $lead_row->user_email, false);
                    if (!empty($lead_row->user_name)) {
                        update_option('chatbliss_lead_del_name_' . $session_id_sanitized, $lead_row->user_name, false);
                    }
                    if (!empty($lead_row->last_ts)) {
                        update_option('chatbliss_lead_del_ts_' . $session_id_sanitized, $lead_row->last_ts, false);
                    }
                    // Clean up pre-chat capture options for this session — chat_deleted supersedes.
                    delete_option('chatbliss_email_' . $session_id_sanitized);
                    delete_option('chatbliss_name_' . $session_id_sanitized);
                    $preserved_as_deleted_leads++;
                }
            } else {
                // No lead attached — nothing to preserve. Clean up any orphan options anyway.
                delete_option('chatbliss_email_' . $session_id_sanitized);
                delete_option('chatbliss_name_' . $session_id_sanitized);
            }

            $deleted_count++;
        }

        // Opt-in full-lead wipe: sweep every remaining row + every option key (including
        // chat_deleted preservation) for each affected email. Reuses the same internal
        // helper as the Leads-tab Delete button for consistency.
        if (!empty($emails_to_fully_wipe)) {
            self::chatbliss_wipe_leads_by_email(array_values($emails_to_fully_wipe));
        }

        wp_cache_delete('all_chat_sessions', 'chatbliss_chat_sessions');

        echo wp_json_encode([
            'success' => sprintf(
                esc_html__('%d chat session(s) have been deleted.', 'chatbliss'),
                $deleted_count
            ),
            'preserved_as_deleted_leads' => $preserved_as_deleted_leads,
            'leads_fully_wiped' => count($emails_to_fully_wipe),
        ]);
        wp_die();
    }

    /**
     * Format transcript message content with markdown processing
     * Converts markdown links, bold, italic, code blocks, and plain URLs to HTML
     */
    private function format_transcript_message($text)
    {
        if (empty($text)) {
            return '';
        }

        // Normalize line endings and clean up excessive whitespace
        $text = str_replace("\r\n", "\n", $text);
        $text = str_replace("\r", "\n", $text);

        // Clean up existing <br> tags that may have been saved (legacy data)
        // Convert <br>, <br/>, <br /> back to newlines for consistent processing
        $text = preg_replace('/<br\s*\/?>\s*/i', "\n", $text);

        // Collapse 3+ consecutive newlines to just 2 (paragraph break)
        $text = preg_replace('/\n{3,}/', "\n\n", $text);

        // Process markdown headers (# Header)
        $text = preg_replace_callback('/^(#{1,6})\s+(.+)$/m', function ($matches) {
            $level = strlen($matches[1]);
            $content = esc_html(trim($matches[2]));
            return "<h{$level}>{$content}</h{$level}>";
        }, $text);

        // Process code blocks with triple backticks
        $text = preg_replace_callback('/```(\w+)?\n?([\s\S]*?)```/', function ($matches) {
            $language = !empty($matches[1]) ? ' class="language-' . esc_attr($matches[1]) . '"' : '';
            $code = esc_html($matches[2]);
            return "<pre><code{$language}>{$code}</code></pre>";
        }, $text);

        // Process inline code with single backticks
        $text = preg_replace('/`([^`]+)`/', '<code>$1</code>', $text);

        // Process bold text **text** or __text__
        $text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
        $text = preg_replace('/__(.+?)__/', '<strong>$1</strong>', $text);

        // Process italic text *text* or _text_ (but not if part of URL)
        $text = preg_replace('/(?<![*_\w])\*([^*]+)\*(?![*\w])/', '<em>$1</em>', $text);
        $text = preg_replace('/(?<![*_\w])_([^_]+)_(?![*\w])/', '<em>$1</em>', $text);

        // Process markdown links [text](url)
        $text = preg_replace_callback('/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/', function ($matches) {
            $link_text = esc_html($matches[1]);
            $url = esc_url($matches[2]);
            return "<a href=\"{$url}\" target=\"_blank\" rel=\"noopener\">{$link_text}</a>";
        }, $text);

        // Process citation-style brackets [URL]
        $text = preg_replace_callback('/\[(https?:\/\/[^\]]+)\]/', function ($matches) {
            $url = esc_url($matches[1]);
            return "<a href=\"{$url}\" target=\"_blank\" rel=\"noopener\">{$url}</a>";
        }, $text);

        // Process standalone URLs (not already in links or img src)
        $text = preg_replace_callback(
            '/(?<!href="|src="|">)(https?:\/\/[^\s<>"]+)(?![^<]*<\/a>)/',
            function ($matches) {
                $url = esc_url($matches[1]);
                // Truncate display URL if too long
                $display = strlen($matches[1]) > 50 ? substr($matches[1], 0, 47) . '...' : $matches[1];
                return "<a href=\"{$url}\" target=\"_blank\" rel=\"noopener\">{$display}</a>";
            },
            $text
        );

        // Process mailto links
        $text = preg_replace_callback('/\[([^\]]+)\]\((mailto:[^)]+)\)/', function ($matches) {
            $link_text = esc_html($matches[1]);
            $mailto = esc_url($matches[2]);
            return "<a href=\"{$mailto}\">{$link_text}</a>";
        }, $text);

        // Convert paragraphs: split by double newlines, wrap in <p> tags
        // This creates proper paragraph structure instead of excessive <br> tags
        $paragraphs = preg_split('/\n\n+/', $text);

        // Filter out empty paragraphs but preserve content like "0"
        $paragraphs = array_values(array_filter(array_map('trim', $paragraphs), function ($p) {
            return $p !== '';
        }));

        if (empty($paragraphs)) {
            // No content after filtering
            return '';
        } elseif (count($paragraphs) > 1) {
            // Multiple paragraphs - wrap each in <p> tags, convert single newlines to <br>
            $formatted_paragraphs = array_map(function ($p) {
                return nl2br($p);
            }, $paragraphs);
            $text = '<p>' . implode('</p><p>', $formatted_paragraphs) . '</p>';
        } else {
            // Single paragraph - just convert newlines to <br>
            $text = nl2br($paragraphs[0]);
        }

        return $text;
    }

    /**
     * AJAX handler to fetch RAG context for a specific message
     * Used by the transcript viewer to show retrieved documents
     */
    public function chatbliss_get_rag_context()
    {
        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => esc_html__('You do not have sufficient permissions.', 'chatbliss')]);
            wp_die();
        }

        // Validate message ID
        if (!isset($_POST['message_id']) || empty($_POST['message_id'])) {
            wp_send_json_error(['message' => esc_html__('Message ID is required.', 'chatbliss')]);
            wp_die();
        }

        $message_id = absint($_POST['message_id']);

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_chat_transcripts';

        // Fetch the RAG context for this message
        $result = $wpdb->get_row($wpdb->prepare(
            "SELECT rag_context FROM {$table_name} WHERE id = %d",
            $message_id
        ));

        if (!$result || empty($result->rag_context)) {
            wp_send_json_error(['message' => esc_html__('No RAG context found for this message.', 'chatbliss')]);
            wp_die();
        }

        // Decode the JSON data
        $rag_context = json_decode($result->rag_context, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            wp_send_json_error(['message' => esc_html__('Invalid RAG context data.', 'chatbliss')]);
            wp_die();
        }

        wp_send_json_success($rag_context);
        wp_die();
    }

    public function display_admin_notices()
    {
        // Check if we're on a ChatBliss admin page
        $screen = get_current_screen();
        if (!$screen || strpos($screen->base, 'chatbliss') === false) {
            return;
        }

        $dismiss_button = '<button type="button" class="notice-dismiss"><span class="screen-reader-text">' . esc_html__('Dismiss this notice.', 'chatbliss') . '</span></button>';

        // Check for error notices
        $error_notice = get_transient('chatbliss_admin_notice_error');
        if ($error_notice) {
            echo '<div class="notice notice-error is-dismissible"><p>' . wp_kses_post($error_notice) . '</p>' . $dismiss_button . '</div>';
            delete_transient('chatbliss_admin_notice_error');
        }

        // Check for success notices
        $success_notice = get_transient('chatbliss_admin_notice_success');
        if ($success_notice) {
            echo '<div class="notice notice-success is-dismissible"><p>' . wp_kses_post($success_notice) . '</p>' . $dismiss_button . '</div>';
            delete_transient('chatbliss_admin_notice_success');
        }

        // Check for info notices
        $info_notice = get_transient('chatbliss_admin_notice_info');
        if ($info_notice) {
            echo '<div class="notice notice-info is-dismissible"><p>' . wp_kses_post($info_notice) . '</p>' . $dismiss_button . '</div>';
            delete_transient('chatbliss_admin_notice_info');
        }
    }


    public function chatbliss_create_activation_page()
    {
        // Include the new Pro & Extensions page template
        require_once plugin_dir_path(__FILE__) . 'admin-pro-page.php';

        // Get addons configuration from the ChatBliss_Addons class
        require_once plugin_dir_path(__FILE__) . 'class-chatbliss-addons.php';
        $addons_instance = new ChatBliss_Addons();
        $addons_config = $addons_instance->get_addons_config();

        // Render the consolidated Pro & Extensions page
        chatbliss_render_pro_page($this, $addons_config);
    }

    /**
     * Check if current activation is linked to a domain
     * This checks YOUR website's database, not the user's local database
     */
    public function is_current_activation_linked($domain)
    {
        $license_key = get_option('chatbliss_activation_key');
        $email = get_option('chatbliss_pro_email');

        if (empty($license_key) || empty($email)) {
            return false;
        }

        // Check with YOUR website's API
        $response = wp_remote_post('https://chatbliss.ai/chatbliss-api/check-domain', array(
            'body' => array(
                'license_key' => $license_key,
                'email' => $email,
                'domain' => $domain
            ),
            'timeout' => 10,
            'sslverify' => false
        ));

        if (is_wp_error($response)) {
            return false;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        return isset($body['success']) && $body['success'] && isset($body['data']['linked']) && $body['data']['linked'];
    }


    public function chatbliss_actions_page_html()
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_intents';

        // Get stats for dashboard
        $total_actions = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        $enabled_actions = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE enabled = 1");
        $disabled_actions = $total_actions - $enabled_actions;

        // Get unique action types count
        $action_types_count = $wpdb->get_var("SELECT COUNT(DISTINCT callback_function) FROM $table_name");

        // Get action type distribution
        $type_distribution_raw = $wpdb->get_results("SELECT callback_function, COUNT(*) as count FROM $table_name GROUP BY callback_function ORDER BY count DESC LIMIT 10");
        $available_callbacks = $this->chatbliss_get_available_callbacks();
        $callback_groups = $this->chatbliss_get_available_callbacks(true, true);

        $action_type_distribution = array();
        foreach ($type_distribution_raw as $row) {
            $label = isset($available_callbacks[$row->callback_function]['label'])
                ? $available_callbacks[$row->callback_function]['label']
                : $row->callback_function;
            $action_type_distribution[$label] = $row->count;
        }

        // Prepare page data
        $page_data = array(
            'total_actions' => $total_actions,
            'enabled_actions' => $enabled_actions,
            'disabled_actions' => $disabled_actions,
            'action_types_count' => $action_types_count,
            'action_type_distribution' => $action_type_distribution,
            'available_callbacks' => $available_callbacks,
            'callback_groups' => $callback_groups,
        );

        // Include and render the new template
        require_once plugin_dir_path(__FILE__) . 'admin-actions-page.php';
        chatbliss_render_actions_page($this, $page_data);
    }

    /**
     * LEGACY HTML - Preserved below for reference, to be removed in future update
     */
    function chatbliss_actions_page_legacy_html()
    {
        // This function is deprecated and no longer used
        // The new template is in includes/admin-actions-page.php
        ?>
        <div class="wrap chatbliss-wrapper">
            <!-- Hero Section -->
            <div class="chatbliss-hero">
                <h1 class="chatbliss-main-title">
                    <span class="chatbliss-gradient-text">Actions</span> Manager
                </h1>
                <p class="chatbliss-hero-subtitle">
                    <?php esc_html_e('Create and manage custom actions to enhance your chatbot\'s capabilities.', 'chatbliss'); ?>
                </p>
            </div>

            <!-- Actions Header with Search and Filter -->
            <div class="chatbliss-actions-header">
                <div class="chatbliss-actions-filters">
                    <form method="get" class="chatbliss-search-form">
                        <input type="hidden" name="page" value="chatbliss-actions">
                        <div class="chatbliss-search-group">
                            <span class="dashicons dashicons-search"></span>
                            <input type="text" name="s" class="chatbliss-search-input"
                                placeholder="<?php esc_attr_e('Search Actions', 'chatbliss'); ?>"
                                value="<?php echo esc_attr($search_term); ?>">
                        </div>
                        <select name="callback_filter" class="chatbliss-action-filter">
                            <option value=""><?php esc_html_e('All Action Types', 'chatbliss'); ?></option>
                            <?php foreach ($available_callbacks as $function => $callback_data):
                                $label = $callback_data['label']; ?>
                                <option value="<?php echo esc_attr($function); ?>" <?php selected($callback_filter, $function); ?>>
                                    <?php echo esc_html($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="chatbliss-button-secondary">
                            <?php esc_html_e('Filter', 'chatbliss'); ?>
                        </button>
                    </form>
                </div>
                <div class="chatbliss-actions-controls">
                    <button type="button" id="chatbliss-add-action-btn" class="chatbliss-button-primary">
                        <span class="dashicons dashicons-plus-alt"></span>
                        <?php esc_html_e('Add New Action', 'chatbliss'); ?>
                    </button>
                </div>
            </div>

            <!-- Actions Grid Layout - All actions in a single grid -->
            <div class="chatbliss-actions-grid">
                <div class="chatbliss-cards-container">
                    <?php if (!empty($actions)): ?>
                        <?php foreach ($actions as $action):
                            $callback_function = $action->callback_function;
                            $callback_label = isset($available_callbacks[$callback_function]['label'])
                                ? $available_callbacks[$callback_function]['label']
                                : $callback_function;
                            $threshold_value = isset($action->similarity_threshold)
                                ? round($action->similarity_threshold * 100)
                                : 85;

                            // Check if this is a form action
                            $is_form_action = strpos($action->intent_label, 'Form ') === 0;

                            // Get action status (enabled/disabled) - default to true if column doesn't exist
                            $is_enabled = isset($action->enabled) ? (bool) $action->enabled : true;

                            // Get enabled bots for display
                            $enabled_bots = [];
                            if (isset($action->enabled_bots) && !empty($action->enabled_bots)) {
                                $enabled_bots = json_decode($action->enabled_bots, true);
                                if (!is_array($enabled_bots)) {
                                    $enabled_bots = ['default'];
                                }
                            } else {
                                $enabled_bots = ['default']; // Backward compatibility
                            }
                            ?>
                            <div class="chatbliss-action-card <?php echo $is_form_action ? 'chatbliss-form-action' : ''; ?>">
                                <div class="chatbliss-card-header">
                                    <div class="chatbliss-card-title"><?php echo esc_html($action->intent_label); ?></div>
                                    <div class="chatbliss-card-toggle">
                                        <label class="chatbliss-switch">
                                            <input type="checkbox" class="chatbliss-action-toggle"
                                                data-action-id="<?php echo esc_attr($action->id); ?>" <?php checked($is_enabled); ?>>
                                            <span class="chatbliss-slider round"></span>
                                        </label>
                                    </div>
                                </div>

                                <div class="chatbliss-card-body">
                                    <div class="chatbliss-card-description">
                                        <strong><?php esc_html_e('Type:', 'chatbliss'); ?></strong>
                                        <?php echo esc_html($callback_label); ?>
                                    </div>

                                    <div class="chatbliss-card-phrases">
                                        <strong><?php esc_html_e('Trigger phrases:', 'chatbliss'); ?></strong>
                                        <div class="chatbliss-phrases-preview">
                                            <?php
                                            // Check if the helper function exists, otherwise use a simple substring
                                            if (method_exists($this, 'get_trimmed_phrases')) {
                                                echo esc_html($this->get_trimmed_phrases($action->phrases));
                                            } else {
                                                echo esc_html(strlen($action->phrases) > 100 ?
                                                    substr($action->phrases, 0, 97) . '...' :
                                                    $action->phrases);
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <div class="chatbliss-threshold-control">
                                        <div class="chatbliss-threshold-label">
                                            <?php esc_html_e('Similarity Threshold:', 'chatbliss'); ?>
                                            <span class="chatbliss-threshold-value"><?php echo esc_html($threshold_value); ?>%</span>
                                        </div>
                                    </div>

                                    <!-- Bot Availability Display (Read-only) -->
                                    <div class="chatbliss-card-bots">
                                        <strong><?php esc_html_e('Assigned bots:', 'chatbliss'); ?></strong>
                                        <div class="chatbliss-bot-badges">
                                            <?php
                                            foreach ($enabled_bots as $bot_id) {
                                                if ($bot_id === 'default') {
                                                    echo '<span class="chatbliss-bot-badge">' . esc_html__('Default Bot', 'chatbliss') . '</span>';
                                                } else {
                                                    // Try to get bot name from multi-bot manager
                                                    if (class_exists('ChatBliss_Multi_Bot_Core_Manager')) {
                                                        $multi_bot_manager = ChatBliss_Multi_Bot_Core_Manager::get_instance();
                                                        $available_bots = $multi_bot_manager->get_available_bots();
                                                        $bot_name = isset($available_bots[$bot_id]) ? $available_bots[$bot_id] : $bot_id;
                                                        echo '<span class="chatbliss-bot-badge">' . esc_html($bot_name) . '</span>';
                                                    } else {
                                                        echo '<span class="chatbliss-bot-badge">' . esc_html($bot_id) . '</span>';
                                                    }
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="chatbliss-card-footer">
                                    <?php
                                    // Check if it's a form action
                                    $is_form_action = preg_match('/Form (\d+)/', $action->intent_label, $form_matches);

                                    // Check if it's a recommendation flow action
                                    $is_flow_action = preg_match('/Recommendation Flow (\d+)/', $action->intent_label, $flow_matches);

                                    if ($is_form_action) {
                                        $form_id = isset($form_matches[1]) ? $form_matches[1] : '';
                                        ?>
                                        <a href="<?php echo esc_url(admin_url('admin.php?page=chatbliss-forms&action=edit&form_id=' . $form_id)); ?>"
                                            class="chatbliss-button-primary">
                                            <span class="dashicons dashicons-feedback"></span>
                                            <?php esc_html_e('Edit Form', 'chatbliss'); ?>
                                        </a>
                                    <?php } elseif ($is_flow_action) {
                                        ?>
                                        <a href="<?php echo esc_url(admin_url('admin.php?page=chatbliss-smart-recommender')); ?>"
                                            class="chatbliss-button-primary">
                                            <span class="dashicons dashicons-list-view"></span>
                                            <?php esc_html_e('Manage Flows', 'chatbliss'); ?>
                                        </a>
                                    <?php } else { ?>
                                        <button type="button" class="chatbliss-button-secondary chatbliss-edit-button"
                                            data-action-id="<?php echo esc_attr($action->id); ?>"
                                            data-phrases="<?php echo esc_attr($action->phrases); ?>"
                                            data-label="<?php echo esc_attr($action->intent_label); ?>"
                                            data-threshold="<?php echo esc_attr(round($action->similarity_threshold * 100)); ?>"
                                            data-callback-function="<?php echo esc_attr($action->callback_function); ?>"
                                            data-enabled-bots="<?php echo esc_attr(json_encode($enabled_bots)); ?>">
                                            <span class="dashicons dashicons-edit"></span>
                                            <?php esc_html_e('Edit', 'chatbliss'); ?>
                                        </button>
                                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
                                            class="chatbliss-delete-form"
                                            onsubmit="return confirm('<?php esc_attr_e('Are you sure you want to delete this action?', 'chatbliss'); ?>');">
                                            <?php wp_nonce_field('chatbliss_delete_intent_nonce'); ?>
                                            <input type="hidden" name="action" value="chatbliss_delete_intent">
                                            <input type="hidden" name="intent_id" value="<?php echo esc_attr($action->id); ?>">
                                            <button type="submit" class="chatbliss-button-text chatbliss-delete-button">
                                                <span class="dashicons dashicons-trash"></span>
                                                <?php esc_html_e('Delete', 'chatbliss'); ?>
                                            </button>
                                        </form>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- If no actions found -->
                        <div class="chatbliss-no-actions">
                            <div class="chatbliss-empty-state">
                                <span class="dashicons dashicons-format-chat"></span>
                                <h2><?php esc_html_e('No actions found', 'chatbliss'); ?></h2>
                                <p><?php esc_html_e('Get started by creating your first action to enhance your chatbot.', 'chatbliss'); ?>
                                </p>
                                <button type="button" id="chatbliss-create-first-action" class="chatbliss-button-primary">
                                    <?php esc_html_e('Create Your First Action', 'chatbliss'); ?>
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($total_pages > 1): ?>
                <div class="chatbliss-pagination">
                    <?php
                    echo paginate_links(array(
                        'base' => add_query_arg('paged', '%#%'),
                        'format' => '',
                        'prev_text' => __('&laquo; Previous', 'chatbliss'),
                        'next_text' => __('Next &raquo;', 'chatbliss'),
                        'total' => $total_pages,
                        'current' => $page
                    ));
                    ?>
                </div>
            <?php endif; ?>

            <!-- Add/Edit Action Modal with Step-Based Approach -->
            <!-- Complete Modal HTML with Defined Groups Variable -->
            <div id="chatbliss-action-modal" class="chatbliss-modal" style="display: none;">
                <div class="chatbliss-modal-content">
                    <span class="chatbliss-modal-close">&times;</span>

                    <form id="chatbliss-action-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <!-- Dynamic nonce field -->
                        <div id="action-nonce-container">
                            <?php wp_nonce_field('chatbliss_add_intent_nonce', 'add_intent_nonce'); ?>
                        </div>
                        <input type="hidden" name="action" id="form_action_type" value="chatbliss_add_intent">
                        <input type="hidden" name="intent_id" id="edit_action_id" value="">
                        <input type="hidden" name="callback_function" id="callback_function" value="">

                        <!-- Step 1: Action Type Selection -->
                        <div id="chatbliss-action-step-1" class="chatbliss-action-step active">
                            <div class="chatbliss-step-indicator">
                                <div class="chatbliss-step-number">1</div>
                                <div class="chatbliss-step-title"><?php esc_html_e('Select Action Type', 'chatbliss'); ?></div>
                            </div>

                            <div id="chatbliss-action-type-selector" class="chatbliss-action-type-selector">
                                <div class="chatbliss-action-type-search">
                                    <span class="dashicons dashicons-search"></span>
                                    <input type="text" id="action-type-search"
                                        placeholder="<?php esc_attr_e('Search action types...', 'chatbliss'); ?>"
                                        class="chatbliss-action-type-search-input">
                                </div>

                                <?php
                                // Get the callbacks - IMPORTANT: Define the $groups variable here
                                $groups = $this->chatbliss_get_available_callbacks(true, true);
                                ?>

                                <div class="chatbliss-action-type-categories">
                                    <button type="button" class="chatbliss-category-button active"
                                        data-category="all"><?php esc_html_e('All', 'chatbliss'); ?></button>
                                    <?php
                                    // Get unique categories from the defined groups
                                    foreach ($groups as $group_label => $group_callbacks):
                                        $category_slug = sanitize_title($group_label);
                                        ?>
                                        <button type="button" class="chatbliss-category-button"
                                            data-category="<?php echo esc_attr($category_slug); ?>"><?php echo esc_html($group_label); ?></button>
                                    <?php endforeach; ?>
                                </div>

                                <div class="chatbliss-action-types-grid">
                                    <?php
                                    // Generate action cards from available callbacks
                                    foreach ($groups as $group_label => $group_callbacks):
                                        $category_slug = sanitize_title($group_label);

                                        foreach ($group_callbacks as $function => $data):
                                            $label = $data['label'];
                                            $icon = isset($data['icon']) ? $data['icon'] : 'admin-generic';
                                            $description = isset($data['description']) ? $data['description'] : '';
                                            $is_addon = isset($data['addon']) && $data['addon'] !== false;
                                            $addon_name = isset($data['addon_name']) ? $data['addon_name'] : '';
                                            $is_installed = isset($data['installed']) ? $data['installed'] : true;
                                            $is_promo = !empty($data['addon_promo']) && !$is_installed;

                                            // Determine card status and styling
                                            $card_class = 'chatbliss-action-type-card';
                                            $icon_class = 'chatbliss-action-type-icon';
                                            $status_badge = '';

                                            if ($is_promo) {
                                                // Promotional card — not selectable, just informational
                                                $card_class .= ' not-installed chatbliss-promo-card';
                                                $status_badge = '<span class="chatbliss-addon-badge">' . esc_html__('Add-on Required', 'chatbliss') . '</span>';
                                            } elseif ($is_addon && !$is_installed) {
                                                // Add-on not installed
                                                $card_class .= ' not-installed';
                                                $status_badge .= '<span class="chatbliss-addon-badge">' . esc_html__('Add-on Required', 'chatbliss') . '</span>';
                                            }

                                            // Default description if none provided
                                            if (empty($description)) {
                                                $description = sprintf(
                                                    esc_html__('Use the %s action in your chatbot', 'chatbliss'),
                                                    $label
                                                );
                                            }
                                            ?>
                                            <div class="<?php echo esc_attr($card_class); ?>"
                                                data-category="<?php echo esc_attr($category_slug); ?>" <?php if (!$is_promo): ?>
                                                    data-value="<?php echo esc_attr($function); ?>"
                                                    data-label="<?php echo esc_attr($label); ?>" <?php endif; ?> data-pro="false"
                                                data-addon="<?php echo esc_attr($is_addon ? $data['addon'] : ''); ?>"
                                                data-installed="<?php echo $is_installed ? 'true' : 'false'; ?>" <?php if ($is_promo): ?>data-promo="true" <?php endif; ?>>
                                                <div class="<?php echo esc_attr($icon_class); ?>">
                                                    <span class="dashicons dashicons-<?php echo esc_attr($icon); ?>"></span>
                                                </div>
                                                <div class="chatbliss-action-type-info">
                                                    <h4><?php echo esc_html($label); ?></h4>
                                                    <p><?php echo esc_html($description); ?></p>
                                                    <?php if (!empty($status_badge)): ?>
                                                        <?php echo $status_badge; ?>
                                                    <?php endif; ?>

                                                    <?php if ($is_promo || ($is_addon && !$is_installed)): ?>
                                                        <div class="chatbliss-addon-info">
                                                            <?php echo esc_html(sprintf(
                                                                __('Requires %s', 'chatbliss'),
                                                                $addon_name
                                                            )); ?>
                                                            — <a href="https://chatbliss.ai/"
                                                                target="_blank"><?php esc_html_e('Get Add-on', 'chatbliss'); ?></a>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach;
                                    endforeach; ?>
                                </div>
                            </div>

                            <div class="chatbliss-modal-actions">
                                <button type="button" class="chatbliss-button-secondary chatbliss-modal-cancel">
                                    <?php esc_html_e('Cancel', 'chatbliss'); ?>
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Action Configuration -->
                        <div id="chatbliss-action-step-2" class="chatbliss-action-step">
                            <div class="chatbliss-step-indicator">
                                <div class="chatbliss-step-number">2</div>
                                <div class="chatbliss-step-title"><?php esc_html_e('Configure Action', 'chatbliss'); ?></div>
                            </div>

                            <div class="chatbliss-selected-action">
                                <button type="button" class="chatbliss-back-button" id="chatbliss-back-to-step-1">
                                    <span class="dashicons dashicons-arrow-left-alt"></span>
                                    <?php esc_html_e('Back to Action Types', 'chatbliss'); ?>
                                </button>
                                <div class="chatbliss-selected-action-info">
                                    <div id="selected-action-icon" class="chatbliss-action-type-icon">
                                        <span class="dashicons dashicons-admin-generic"></span>
                                    </div>
                                    <div class="chatbliss-selected-action-details">
                                        <h3 id="selected-action-title"><?php esc_html_e('Selected Action', 'chatbliss'); ?></h3>
                                        <p id="selected-action-description">
                                            <?php esc_html_e('Configure this action for your chatbot', 'chatbliss'); ?></p>
                                    </div>
                                </div>
                            </div>

                            <div class="chatbliss-form-group">
                                <label for="intent_label">
                                    <?php esc_html_e('Action Label (For your reference only)', 'chatbliss'); ?>
                                </label>
                                <input name="intent_label" type="text" id="intent_label" required class="chatbliss-intent-input"
                                    placeholder="<?php esc_attr_e('Example: Newsletter Signup', 'chatbliss'); ?>">
                            </div>

                            <div class="chatbliss-form-group">
                                <label for="phrases">
                                    <?php esc_html_e('Trigger Phrases (comma-separated)', 'chatbliss'); ?>
                                </label>
                                <textarea name="phrases" id="action_phrases" rows="5" required class="chatbliss-intent-textarea"
                                    placeholder="<?php esc_attr_e('Example: sign me up, subscribe me, I want to join, add me to the newsletter', 'chatbliss'); ?>"></textarea>
                            </div>

                            <div class="chatbliss-form-group">
                                <label for="similarity_threshold">
                                    <?php esc_html_e('Similarity Threshold', 'chatbliss'); ?>
                                    <span class="chatbliss-threshold-value-display">85%</span>
                                </label>
                                <div class="chatbliss-slider-group modal-slider">
                                    <input type="range" name="similarity_threshold" id="similarity_threshold" min="10" max="95"
                                        value="85" class="chatbliss-intent-slider"
                                        oninput="document.querySelector('.chatbliss-threshold-value-display').textContent = this.value + '%'">
                                </div>
                                <div class="chatbliss-threshold-hint">
                                    <?php esc_html_e('Lower values (10-30) make the action trigger more easily. Higher values (70-95) require more exact matches.', 'chatbliss'); ?>
                                </div>
                            </div>

                            <!-- Bot Selection Section -->
                            <div class="chatbliss-form-group">
                                <label for="enabled_bots">
                                    <?php esc_html_e('Which bots should we enable this action for?', 'chatbliss'); ?>
                                </label>
                                <div class="chatbliss-bot-selector">
                                    <div class="chatbliss-bot-option">
                                        <label class="chatbliss-checkbox-label">
                                            <input type="checkbox" name="enabled_bots[]" value="default" id="bot_default"
                                                checked="checked">
                                            <span class="chatbliss-checkmark"></span>
                                            <?php esc_html_e('Default Bot', 'chatbliss'); ?>
                                        </label>
                                    </div>

                                    <?php if (class_exists('ChatBliss_Multi_Bot_Core_Manager')):
                                        $multi_bot_manager = ChatBliss_Multi_Bot_Core_Manager::get_instance();
                                        $available_bots = $multi_bot_manager->get_available_bots();

                                        foreach ($available_bots as $bot_id => $bot_name):
                                            if ($bot_id === 'default')
                                                continue; // Skip default, already shown above
                                            ?>
                                            <div class="chatbliss-bot-option">
                                                <label class="chatbliss-checkbox-label">
                                                    <input type="checkbox" name="enabled_bots[]"
                                                        value="<?php echo esc_attr($bot_id); ?>"
                                                        id="bot_<?php echo esc_attr($bot_id); ?>">
                                                    <span class="chatbliss-checkmark"></span>
                                                    <?php echo esc_html($bot_name); ?>
                                                </label>
                                            </div>
                                        <?php
                                        endforeach;
                                    endif; ?>
                                </div>
                            </div>

                            <div class="chatbliss-modal-actions">
                                <button type="button" class="chatbliss-button-secondary chatbliss-modal-cancel">
                                    <?php esc_html_e('Cancel', 'chatbliss'); ?>
                                </button>
                                <button type="submit" class="chatbliss-button-primary" id="chatbliss-save-action-btn">
                                    <?php esc_html_e('Save Action', 'chatbliss'); ?>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div id="chatbliss-action-loading" class="chatbliss-action-loading" style="display: none;">
                <div class="chatbliss-action-loading-spinner"></div>
                <div class="chatbliss-action-loading-text">
                    <?php esc_html_e('Saving action, please wait...', 'chatbliss'); ?>
                </div>
            </div>
        </div><!-- .chatbliss-wrapper -->
        <?php
    }
    private function get_trimmed_phrases($phrases, $max_length = 100)
    {
        if (strlen($phrases) <= $max_length) {
            return $phrases;
        }

        $trimmed = substr($phrases, 0, $max_length);
        $last_comma = strrpos($trimmed, ',');

        if ($last_comma !== false) {
            $trimmed = substr($trimmed, 0, $last_comma);
        }

        return $trimmed . '...';
    }
    public function chatbliss_add_enabled_column_to_intents()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_intents';

        // Check if the column already exists
        $columns = $wpdb->get_results("SHOW COLUMNS FROM $table_name LIKE 'enabled'");

        if (empty($columns)) {
            // Add the column with default value of 1 (enabled)
            $wpdb->query("ALTER TABLE $table_name ADD COLUMN enabled TINYINT(1) NOT NULL DEFAULT 1");
        }
    }

    public function chatbliss_handle_delete_intent()
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized user', 'chatbliss'));
        }

        check_admin_referer('chatbliss_delete_intent_nonce');

        if (isset($_POST['intent_id'])) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'chatbliss_intents';
            $intent_id = intval($_POST['intent_id']);

            $wpdb->delete($table_name, ['id' => $intent_id], ['%d']);
        }

        wp_safe_redirect(admin_url('admin.php?page=chatbliss-actions'));
        exit;
    }
    public function chatbliss_handle_edit_intent()
    {
        // Security checks (nonce and permissions)
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized user', 'chatbliss'));
        }
        check_admin_referer('chatbliss_edit_intent');

        // Get POST data
        $intent_id = isset($_POST['intent_id']) ? absint($_POST['intent_id']) : 0;
        $intent_label = isset($_POST['intent_label']) ? sanitize_text_field($_POST['intent_label']) : '';
        $phrases_input = isset($_POST['phrases']) ? sanitize_textarea_field($_POST['phrases']) : '';
        $threshold_percentage = isset($_POST['similarity_threshold']) ? intval($_POST['similarity_threshold']) : 85;
        $similarity_threshold = min(95, max(10, $threshold_percentage)) / 100; // Convert to 0.10–0.95

        //  Handle enabled_bots
        $enabled_bots = isset($_POST['enabled_bots']) ? $_POST['enabled_bots'] : array('default');
        $enabled_bots = array_map('sanitize_text_field', $enabled_bots);

        // Ensure default is always included for backward compatibility
        if (!in_array('default', $enabled_bots)) {
            $enabled_bots[] = 'default';
        }

        $enabled_bots_json = json_encode($enabled_bots);

        // Validate inputs
        if (!$intent_id || empty($intent_label) || empty($phrases_input)) {
            $this->handle_embedding_error(__('Invalid input. Please ensure all fields are filled out.', 'chatbliss'));
            return;
        }

        $phrases_array = array_map('sanitize_text_field', array_filter(array_map('trim', explode(',', $phrases_input))));
        if (empty($phrases_array)) {
            $this->handle_embedding_error(__('Please enter at least one valid phrase.', 'chatbliss'));
            return;
        }

        // Generate embeddings with improved error handling
        $vectors = [];
        $failed_phrases = [];

        foreach ($phrases_array as $phrase) {
            $embedding_vector = $this->chatbliss_generate_embedding($phrase, $this->options['api_key']);
            if (is_array($embedding_vector)) {
                $vectors[] = $embedding_vector;
            } else {
                $failed_phrases[] = $phrase;
            }
        }

        if (!empty($failed_phrases)) {
            $this->handle_embedding_error(
                sprintf(
                    __('Error generating embeddings for phrases: %s. Check your embedding API.', 'chatbliss'),
                    implode(', ', $failed_phrases)
                )
            );
            return;
        }

        if (empty($vectors)) {
            $this->handle_embedding_error(__('No valid embeddings generated. Please check your phrases.', 'chatbliss'));
            return;
        }

        $combined_vector = $this->chatbliss_average_vectors($vectors);
        $serialized_vector = maybe_serialize($combined_vector);

        // Update the database
        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_intents';

        $result = $wpdb->update(
            $table_name,
            array(
                'intent_label' => $intent_label,
                'phrases' => implode(', ', $phrases_array),
                'embedding_vector' => $serialized_vector,
                'similarity_threshold' => $similarity_threshold,
                'enabled_bots' => $enabled_bots_json,  //  Include enabled_bots in update
                'embedding_model' => ChatBliss_Utils::get_active_embedding_model()
            ),
            array('id' => $intent_id),
            array('%s', '%s', '%s', '%f', '%s', '%s'), // Format: string, string, string, float, string, string
            array('%d')                                // Where format: integer
        );

        if (false === $result) {
            $this->handle_embedding_error(__('Failed to update action in database.', 'chatbliss'));
            return;
        }

        // Set success message and redirect
        set_transient('chatbliss_admin_notice_success', __('Intent updated successfully!', 'chatbliss'), 60);

        $redirect_url = add_query_arg(
            array(
                'page' => 'chatbliss-actions'
            ),
            admin_url('admin.php')
        );
        wp_safe_redirect($redirect_url);
        exit;
    }
    public function chatbliss_handle_add_intent()
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized user', 'chatbliss'));
        }
        check_admin_referer('chatbliss_add_intent_nonce');
        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_intents';

        // Sanitize and get form data
        $intent_label = isset($_POST['intent_label']) ? sanitize_text_field($_POST['intent_label']) : '';
        $phrases_input = isset($_POST['phrases']) ? sanitize_textarea_field($_POST['phrases']) : '';
        $callback_function = isset($_POST['callback_function']) ? sanitize_text_field($_POST['callback_function']) : '';

        // Get similarity threshold from form (convert percentage to decimal)
        $similarity_threshold = isset($_POST['similarity_threshold']) ? floatval($_POST['similarity_threshold']) / 100 : 0.85;

        //  Handle enabled_bots
        $enabled_bots = isset($_POST['enabled_bots']) ? $_POST['enabled_bots'] : array('default');
        $enabled_bots = array_map('sanitize_text_field', $enabled_bots);

        // Ensure default is always included for backward compatibility with existing actions
        if (!in_array('default', $enabled_bots)) {
            $enabled_bots[] = 'default';
        }

        $enabled_bots_json = json_encode($enabled_bots);

        // Validate required fields
        if (empty($intent_label) || empty($callback_function) || empty($phrases_input)) {
            $this->handle_embedding_error(__('Invalid input. Please ensure all fields are filled out.', 'chatbliss'));
            return;
        }

        // Validate callback function
        $available_callbacks = $this->chatbliss_get_available_callbacks();
        if (!array_key_exists($callback_function, $available_callbacks)) {
            $this->handle_embedding_error(__('Invalid callback function selected.', 'chatbliss'));
            return;
        }

        // Check if this is an add-on promotional placeholder (not a real action)
        if (!empty($available_callbacks[$callback_function]['addon_promo'])) {
            $addon_name = isset($available_callbacks[$callback_function]['addon_name']) ? $available_callbacks[$callback_function]['addon_name'] : __('an add-on', 'chatbliss');
            $this->handle_embedding_error(sprintf(
                __('This action requires the %s to be installed and activated.', 'chatbliss'),
                $addon_name
            ));
            return;
        }

        // Process phrases
        $phrases_array = array_map('sanitize_text_field', array_filter(array_map('trim', explode(',', $phrases_input))));
        if (empty($phrases_array)) {
            $this->handle_embedding_error(__('Please enter at least one valid phrase.', 'chatbliss'));
            return;
        }

        // Generate embeddings with improved error handling
        $vectors = [];
        $failed_phrases = [];
        foreach ($phrases_array as $phrase) {
            $embedding_vector = $this->chatbliss_generate_embedding($phrase, $this->options['api_key']);
            if (is_array($embedding_vector)) {
                $vectors[] = $embedding_vector;
            } else {
                $failed_phrases[] = $phrase;
            }
        }

        // Check for embedding failures
        if (!empty($failed_phrases)) {
            $this->handle_embedding_error(
                sprintf(
                    __('Error generating embeddings for phrases: %s. Check your embedding API.', 'chatbliss'),
                    implode(', ', $failed_phrases)
                )
            );
            return;
        }

        if (empty($vectors)) {
            $this->handle_embedding_error(__('No valid embeddings generated. Please check your phrases.', 'chatbliss'));
            return;
        }

        // Create combined vector and insert into database
        $combined_vector = $this->chatbliss_average_vectors($vectors);
        $serialized_vector = maybe_serialize($combined_vector);

        $result = $wpdb->insert($table_name, [
            'intent_label' => $intent_label,
            'phrases' => implode(', ', $phrases_array),
            'embedding_vector' => $serialized_vector,
            'callback_function' => $callback_function,
            'similarity_threshold' => $similarity_threshold,
            'enabled_bots' => $enabled_bots_json,  // NEW field
            'embedding_model' => ChatBliss_Utils::get_active_embedding_model()
        ]);

        if ($result === false) {
            $this->handle_embedding_error(__('Database error: ', 'chatbliss') . $wpdb->last_error);
            return;
        }

        // Set success message and redirect
        set_transient('chatbliss_admin_notice_success', __('New intent added successfully!', 'chatbliss'), 60);
        wp_safe_redirect(admin_url('admin.php?page=chatbliss-actions'));
        exit;
    }




    private function handle_embedding_error($message, $redirect = true)
    {
        // Store the error message in the existing transient
        set_transient('chatbliss_admin_notice_error', $message, 60);

        if ($redirect) {
            // Redirect back to the actions page
            $redirect_url = add_query_arg(
                array(
                    'page' => 'chatbliss-actions'
                ),
                admin_url('admin.php')
            );
            wp_safe_redirect($redirect_url);
            exit;
        }
    }

    /**
     * AJAX handler to fetch actions list for the new split-panel UI
     */
    public function chatbliss_fetch_actions_list()
    {
        check_ajax_referer('chatbliss_actions_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_intents';

        $page = isset($_POST['page']) ? max(1, intval($_POST['page'])) : 1;
        $per_page = isset($_POST['per_page']) ? min(100, max(1, intval($_POST['per_page']))) : 50;
        $offset = ($page - 1) * $per_page;
        $search = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
        $callback_filter = isset($_POST['callback_filter']) ? sanitize_text_field($_POST['callback_filter']) : '';
        $sort_order = isset($_POST['sort_order']) && $_POST['sort_order'] === 'asc' ? 'ASC' : 'DESC';

        // Build WHERE clause
        $where = '1=1';
        $params = array();

        if ($search) {
            $search_like = '%' . $wpdb->esc_like($search) . '%';
            $where .= ' AND (intent_label LIKE %s OR phrases LIKE %s)';
            $params[] = $search_like;
            $params[] = $search_like;
        }

        if ($callback_filter) {
            $where .= ' AND callback_function = %s';
            $params[] = $callback_filter;
        }

        // Get total count
        $count_query = "SELECT COUNT(*) FROM $table_name WHERE $where";
        if (!empty($params)) {
            $count_query = $wpdb->prepare($count_query, $params);
        }
        $total_actions = $wpdb->get_var($count_query);

        // Get actions
        $query = "SELECT * FROM $table_name WHERE $where ORDER BY id $sort_order LIMIT %d OFFSET %d";
        $all_params = array_merge($params, array($per_page, $offset));
        $actions = $wpdb->get_results($wpdb->prepare($query, $all_params));

        // Get available callbacks for labels/icons
        $available_callbacks = $this->chatbliss_get_available_callbacks();

        // Prefetch individual phrase counts for all fetched actions
        $phrases_table = $wpdb->prefix . 'chatbliss_intent_phrases';
        $phrase_counts = array();
        if ($wpdb->get_var("SHOW TABLES LIKE '$phrases_table'") === $phrases_table) {
            $action_ids = wp_list_pluck($actions, 'id');
            if (!empty($action_ids)) {
                $id_placeholders = implode(',', array_fill(0, count($action_ids), '%d'));
                $count_results = $wpdb->get_results($wpdb->prepare(
                    "SELECT intent_id, COUNT(*) as cnt FROM $phrases_table WHERE intent_id IN ($id_placeholders) GROUP BY intent_id",
                    $action_ids
                ));
                foreach ($count_results as $row) {
                    $phrase_counts[$row->intent_id] = intval($row->cnt);
                }
            }
        }

        // Format actions for response
        $formatted_actions = array();
        foreach ($actions as $action) {
            $callback_data = isset($available_callbacks[$action->callback_function])
                ? $available_callbacks[$action->callback_function]
                : array('label' => $action->callback_function, 'icon' => 'admin-generic');

            $enabled_bots = json_decode($action->enabled_bots, true);
            if (!is_array($enabled_bots)) {
                $enabled_bots = array('default');
            }

            $formatted_actions[] = array(
                'id' => intval($action->id),
                'label' => $action->intent_label,
                'phrases' => $action->phrases,
                'callback_function' => $action->callback_function,
                'callback_label' => $callback_data['label'],
                'icon' => isset($callback_data['icon']) ? $callback_data['icon'] : 'admin-generic',
                'threshold' => round($action->similarity_threshold * 100),
                'enabled' => (bool) $action->enabled,
                'enabled_bots' => $enabled_bots,
                'has_legacy_vector' => !empty($action->embedding_vector),
                'individual_phrase_count' => isset($phrase_counts[$action->id]) ? $phrase_counts[$action->id] : 0,
            );
        }

        $total_pages = ceil($total_actions / $per_page);
        $showing_start = $total_actions > 0 ? $offset + 1 : 0;
        $showing_end = min($offset + $per_page, $total_actions);

        wp_send_json_success(array(
            'actions' => $formatted_actions,
            'page' => $page,
            'per_page' => $per_page,
            'total_actions' => intval($total_actions),
            'total_pages' => $total_pages,
            'showing_start' => $showing_start,
            'showing_end' => $showing_end,
        ));
    }

    /**
     * AJAX handler to toggle action enabled status
     */
    public function chatbliss_toggle_action_status()
    {
        check_ajax_referer('chatbliss_actions_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        $action_id = isset($_POST['action_id']) ? intval($_POST['action_id']) : 0;
        $enabled = isset($_POST['enabled']) ? intval($_POST['enabled']) : 0;

        if (!$action_id) {
            wp_send_json_error(__('Invalid action ID', 'chatbliss'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_intents';

        $result = $wpdb->update(
            $table_name,
            array('enabled' => $enabled ? 1 : 0),
            array('id' => $action_id),
            array('%d'),
            array('%d')
        );

        if ($result === false) {
            wp_send_json_error(__('Failed to update action status', 'chatbliss'));
        }

        wp_send_json_success(array('enabled' => (bool) $enabled));
    }

    /**
     * AJAX handler to bulk delete actions
     */
    public function chatbliss_bulk_delete_actions()
    {
        check_ajax_referer('chatbliss_delete_intent_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        $action_ids = isset($_POST['action_ids']) ? array_map('intval', (array) $_POST['action_ids']) : array();

        if (empty($action_ids)) {
            wp_send_json_error(__('No actions selected', 'chatbliss'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_intents';

        $placeholders = implode(',', array_fill(0, count($action_ids), '%d'));
        $query = $wpdb->prepare("DELETE FROM $table_name WHERE id IN ($placeholders)", $action_ids);
        $result = $wpdb->query($query);

        if ($result === false) {
            wp_send_json_error(__('Failed to delete actions', 'chatbliss'));
        }

        // Also delete individual phrases for these intents
        $phrases_table = $wpdb->prefix . 'chatbliss_intent_phrases';
        if ($wpdb->get_var("SHOW TABLES LIKE '$phrases_table'") === $phrases_table) {
            $wpdb->query($wpdb->prepare("DELETE FROM $phrases_table WHERE intent_id IN ($placeholders)", $action_ids));
        }

        wp_send_json_success(array('deleted' => $result));
    }

    /**
     * AJAX handler to add a new intent/action
     */
    public function chatbliss_add_intent_ajax()
    {
        check_ajax_referer('chatbliss_add_intent_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_intents';

        // Sanitize input
        $intent_label = isset($_POST['intent_label']) ? sanitize_text_field($_POST['intent_label']) : '';
        $phrases_input = isset($_POST['phrases']) ? sanitize_textarea_field($_POST['phrases']) : '';
        $callback_function = isset($_POST['callback_function']) ? sanitize_text_field($_POST['callback_function']) : '';
        $similarity_threshold = isset($_POST['similarity_threshold']) ? floatval($_POST['similarity_threshold']) / 100 : 0.85;
        $enabled_bots = isset($_POST['enabled_bots']) ? array_map('sanitize_text_field', (array) $_POST['enabled_bots']) : array('default');

        // Validate
        // Check if using new individual phrases mode or legacy mode
        $individual_phrases = isset($_POST['individual_phrases']) ? array_filter(array_map('sanitize_text_field', (array) $_POST['individual_phrases'])) : array();
        $use_individual = !empty($individual_phrases);

        // Validate required fields (phrases not required when using individual mode)
        if (empty($intent_label) || empty($callback_function)) {
            wp_send_json_error(__('Please fill in all required fields.', 'chatbliss'));
        }
        if (!$use_individual && empty($phrases_input)) {
            wp_send_json_error(__('Please fill in all required fields.', 'chatbliss'));
        }

        // Ensure default bot is included
        if (!in_array('default', $enabled_bots)) {
            $enabled_bots[] = 'default';
        }
        $enabled_bots_json = json_encode($enabled_bots);

        if ($use_individual) {
            // New mode: individual phrases each get their own vector
            // Insert the intent row with empty legacy fields
            $result = $wpdb->insert(
                $table_name,
                array(
                    'intent_label' => $intent_label,
                    'phrases' => '',
                    'embedding_vector' => '',
                    'similarity_threshold' => $similarity_threshold,
                    'callback_function' => $callback_function,
                    'enabled' => 1,
                    'enabled_bots' => $enabled_bots_json,
                )
            );

            if ($result === false) {
                wp_send_json_error(__('Failed to add action to database.', 'chatbliss'));
            }

            $intent_id = $wpdb->insert_id;

            // Insert each phrase individually with its own embedding
            $phrases_table = $wpdb->prefix . 'chatbliss_intent_phrases';
            $failed_phrases = array();
            foreach ($individual_phrases as $phrase) {
                $phrase = trim($phrase);
                if (empty($phrase))
                    continue;

                $embedding_vector = $this->chatbliss_generate_embedding($phrase);
                if (is_wp_error($embedding_vector)) {
                    $failed_phrases[] = $phrase;
                    continue;
                }

                $wpdb->insert(
                    $phrases_table,
                    array(
                        'intent_id' => $intent_id,
                        'phrase' => $phrase,
                        'embedding_vector' => maybe_serialize($embedding_vector),
                        'embedding_model' => ChatBliss_Utils::get_active_embedding_model(),
                    )
                );
            }

            $response = array('id' => $intent_id);
            if (!empty($failed_phrases)) {
                $response['failed_phrases'] = $failed_phrases;
            }
            wp_send_json_success($response);

        } else {
            // Legacy mode: combine all phrases into one embedding (backwards compatible)
            $phrases_array = array_filter(array_map('trim', preg_split('/[\n,]+/', $phrases_input)));
            if (empty($phrases_array)) {
                wp_send_json_error(__('Please provide at least one trigger phrase.', 'chatbliss'));
            }

            // Generate embedding (combine phrases into single string for embedding)
            $embedding_vector = $this->chatbliss_generate_embedding(implode(' ', $phrases_array));
            if (is_wp_error($embedding_vector)) {
                // Fallback: store without embedding
                $serialized_vector = null;
            } else {
                $serialized_vector = maybe_serialize($embedding_vector);
            }

            // Insert
            $result = $wpdb->insert(
                $table_name,
                array(
                    'intent_label' => $intent_label,
                    'phrases' => implode(', ', $phrases_array),
                    'embedding_vector' => $serialized_vector,
                    'similarity_threshold' => $similarity_threshold,
                    'callback_function' => $callback_function,
                    'enabled' => 1,
                    'enabled_bots' => $enabled_bots_json,
                    'embedding_model' => ChatBliss_Utils::get_active_embedding_model(),
                )
            );

            if ($result === false) {
                wp_send_json_error(__('Failed to add action to database.', 'chatbliss'));
            }

            wp_send_json_success(array('id' => $wpdb->insert_id));
        }
    }

    /**
     * AJAX handler to edit an existing intent/action
     */
    public function chatbliss_edit_intent_ajax()
    {
        check_ajax_referer('chatbliss_edit_intent', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_intents';

        // Sanitize input
        $intent_id = isset($_POST['intent_id']) ? intval($_POST['intent_id']) : 0;
        $intent_label = isset($_POST['intent_label']) ? sanitize_text_field($_POST['intent_label']) : '';
        $phrases_input = isset($_POST['phrases']) ? sanitize_textarea_field($_POST['phrases']) : '';
        $callback_function = isset($_POST['callback_function']) ? sanitize_text_field($_POST['callback_function']) : '';
        $similarity_threshold = isset($_POST['similarity_threshold']) ? floatval($_POST['similarity_threshold']) / 100 : 0.85;
        $enabled_bots = isset($_POST['enabled_bots']) ? array_map('sanitize_text_field', (array) $_POST['enabled_bots']) : array('default');

        // Validate
        if (!$intent_id || empty($intent_label)) {
            wp_send_json_error(__('Please fill in all required fields.', 'chatbliss'));
        }

        // Check if phrases are managed individually (empty phrases_input means individual mode)
        $uses_individual_phrases = empty($phrases_input);

        if ($uses_individual_phrases) {
            // Individual phrase mode: only update non-phrase fields, skip embedding regeneration
            $update_data = array(
                'intent_label' => $intent_label,
                'similarity_threshold' => $similarity_threshold,
                'callback_function' => $callback_function,
                'enabled_bots' => json_encode($enabled_bots),
            );
        } else {
            // Legacy mode: process phrases and regenerate embedding (backwards compatible for add-ons)
            $phrases_array = array_filter(array_map('trim', preg_split('/[\n,]+/', $phrases_input)));
            if (empty($phrases_array)) {
                wp_send_json_error(__('Please provide at least one trigger phrase.', 'chatbliss'));
            }

            // Generate new embedding (combine phrases into single string for embedding)
            $embedding_vector = $this->chatbliss_generate_embedding(implode(' ', $phrases_array));
            if (is_wp_error($embedding_vector)) {
                // Keep existing embedding
                $update_data = array(
                    'intent_label' => $intent_label,
                    'phrases' => implode(', ', $phrases_array),
                    'similarity_threshold' => $similarity_threshold,
                    'callback_function' => $callback_function,
                    'enabled_bots' => json_encode($enabled_bots),
                );
            } else {
                $serialized_vector = maybe_serialize($embedding_vector);
                $update_data = array(
                    'intent_label' => $intent_label,
                    'phrases' => implode(', ', $phrases_array),
                    'embedding_vector' => $serialized_vector,
                    'similarity_threshold' => $similarity_threshold,
                    'callback_function' => $callback_function,
                    'enabled_bots' => json_encode($enabled_bots),
                    'embedding_model' => ChatBliss_Utils::get_active_embedding_model(),
                );
            }
        }

        // Ensure default bot is included
        if (!in_array('default', $enabled_bots)) {
            $enabled_bots[] = 'default';
        }
        $update_data['enabled_bots'] = json_encode($enabled_bots);

        $result = $wpdb->update(
            $table_name,
            $update_data,
            array('id' => $intent_id),
            null,
            array('%d')
        );

        if ($result === false) {
            wp_send_json_error(__('Failed to update action.', 'chatbliss'));
        }

        wp_send_json_success(array('updated' => true));
    }

    /**
     * AJAX handler to delete a single intent/action
     */
    public function chatbliss_delete_intent_ajax()
    {
        check_ajax_referer('chatbliss_delete_intent_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        $intent_id = isset($_POST['intent_id']) ? intval($_POST['intent_id']) : 0;

        if (!$intent_id) {
            wp_send_json_error(__('Invalid action ID', 'chatbliss'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_intents';

        $result = $wpdb->delete($table_name, array('id' => $intent_id), array('%d'));

        if ($result === false) {
            wp_send_json_error(__('Failed to delete action', 'chatbliss'));
        }

        // Also delete individual phrases for this intent
        $phrases_table = $wpdb->prefix . 'chatbliss_intent_phrases';
        if ($wpdb->get_var("SHOW TABLES LIKE '$phrases_table'") === $phrases_table) {
            $wpdb->delete($phrases_table, array('intent_id' => $intent_id), array('%d'));
        }

        wp_send_json_success(array('deleted' => true));
    }

    /**
     * AJAX handler to add a single phrase with its own embedding to an intent
     */
    public function chatbliss_add_phrase_ajax()
    {
        check_ajax_referer('chatbliss_add_phrase_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        $intent_id = isset($_POST['intent_id']) ? intval($_POST['intent_id']) : 0;
        $phrase = isset($_POST['phrase']) ? sanitize_text_field($_POST['phrase']) : '';

        if (!$intent_id || empty($phrase)) {
            wp_send_json_error(__('Please provide an intent ID and phrase.', 'chatbliss'));
        }

        // Verify the intent exists
        global $wpdb;
        $intents_table = $wpdb->prefix . 'chatbliss_intents';
        $intent = $wpdb->get_row($wpdb->prepare("SELECT id FROM $intents_table WHERE id = %d", $intent_id));
        if (!$intent) {
            wp_send_json_error(__('Action not found.', 'chatbliss'));
        }

        // Generate embedding for this single phrase
        $embedding_vector = $this->chatbliss_generate_embedding($phrase);
        if (is_wp_error($embedding_vector)) {
            wp_send_json_error(__('Failed to generate embedding: ', 'chatbliss') . $embedding_vector->get_error_message());
        }

        $phrases_table = $wpdb->prefix . 'chatbliss_intent_phrases';
        $result = $wpdb->insert(
            $phrases_table,
            array(
                'intent_id' => $intent_id,
                'phrase' => $phrase,
                'embedding_vector' => maybe_serialize($embedding_vector),
                'embedding_model' => ChatBliss_Utils::get_active_embedding_model(),
            )
        );

        if ($result === false) {
            wp_send_json_error(__('Failed to add phrase.', 'chatbliss'));
        }

        wp_send_json_success(array('id' => $wpdb->insert_id, 'phrase' => $phrase));
    }

    /**
     * AJAX handler to delete a single phrase from wp_chatbliss_intent_phrases
     */
    public function chatbliss_delete_phrase_ajax()
    {
        check_ajax_referer('chatbliss_delete_phrase_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        $phrase_id = isset($_POST['phrase_id']) ? intval($_POST['phrase_id']) : 0;
        if (!$phrase_id) {
            wp_send_json_error(__('Invalid phrase ID.', 'chatbliss'));
        }

        global $wpdb;
        $phrases_table = $wpdb->prefix . 'chatbliss_intent_phrases';
        $result = $wpdb->delete($phrases_table, array('id' => $phrase_id), array('%d'));

        if ($result === false) {
            wp_send_json_error(__('Failed to delete phrase.', 'chatbliss'));
        }

        wp_send_json_success(array('deleted' => true));
    }

    /**
     * AJAX handler to fetch individual phrases for an intent
     */
    public function chatbliss_get_phrases_ajax()
    {
        check_ajax_referer('chatbliss_get_phrases_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        $intent_id = isset($_POST['intent_id']) ? intval($_POST['intent_id']) : 0;
        if (!$intent_id) {
            wp_send_json_error(__('Invalid intent ID.', 'chatbliss'));
        }

        global $wpdb;
        $phrases_table = $wpdb->prefix . 'chatbliss_intent_phrases';

        $phrases = array();
        if ($wpdb->get_var("SHOW TABLES LIKE '$phrases_table'") === $phrases_table) {
            $phrases = $wpdb->get_results($wpdb->prepare(
                "SELECT id, phrase, created_at FROM $phrases_table WHERE intent_id = %d ORDER BY created_at ASC",
                $intent_id
            ));
        }

        wp_send_json_success(array('phrases' => $phrases));
    }

    /**
     * AJAX handler to clear legacy phrases and embedding from the main intents table
     */
    public function chatbliss_delete_legacy_phrases_ajax()
    {
        check_ajax_referer('chatbliss_delete_legacy_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorized', 'chatbliss'));
        }

        $intent_id = isset($_POST['intent_id']) ? intval($_POST['intent_id']) : 0;
        if (!$intent_id) {
            wp_send_json_error(__('Invalid intent ID.', 'chatbliss'));
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'chatbliss_intents';

        $result = $wpdb->update(
            $table_name,
            array('phrases' => '', 'embedding_vector' => ''),
            array('id' => $intent_id),
            array('%s', '%s'),
            array('%d')
        );

        if ($result === false) {
            wp_send_json_error(__('Failed to clear legacy phrases.', 'chatbliss'));
        }

        wp_send_json_success(array('cleared' => true));
    }

    /**
     * Enhanced get_available_callbacks function with form action exclusion
     *
     * @param bool $grouped Whether to return callbacks grouped by category
     * @param bool $include_all Whether to include all potential actions (even if add-on not installed)
     * @return array Callbacks data with icons, descriptions and availability status
     */
    private function chatbliss_get_available_callbacks($grouped = false, $include_all = true)
    {
        // Load WordPress plugin functions if needed
        if (!function_exists('get_plugins')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        // Get active plugins
        $active_plugins = get_option('active_plugins', array());

        // Functions to exclude from the action selector only if Pro is activated
        // If user doesn't have Pro, show these so they can see what they're missing
        $excluded_when_pro_active_functions = array(
            'chatbliss_handle_form_collection' // Forms add-on action
        );

        // Always excluded functions (regardless of Pro status)
        $always_excluded_functions = array();

        // Combine exclusion lists based on Pro activation status
        $excluded_functions = $always_excluded_functions;
        if ($this->is_activated) {
            // Only exclude add-on managed functions if Pro is active
            $excluded_functions = array_merge($excluded_functions, $excluded_when_pro_active_functions);
        }

        // Define add-on plugin files and their corresponding action functions
        $addon_plugins = array(
            'chatbliss-woo/chatbliss-woo.php' => array(
                'functions' => array(
                    'chatbliss_handle_product_recommendations',
                    'chatbliss_handle_order_history',
                    'chatbliss_show_product_card',
                    'chatbliss_add_to_cart',
                    'chatbliss_checkout_redirect',
                    'chatbliss_handle_featured_products'
                ),
                'name' => __('WooCommerce Add-on', 'chatbliss'),
                'pro_required' => true
            ),
            'chatbliss-perplexity/chatbliss-perplexity.php' => array(
                'functions' => array('chatbliss_perplexity_research'),
                'name' => __('Perplexity Add-on', 'chatbliss'),
                'pro_required' => true
            ),
            'chatbliss-forms/chatbliss-forms.php' => array(
                'functions' => array('chatbliss_handle_form_collection'),
                'name' => __('Forms Add-on', 'chatbliss'),
                'pro_required' => true
            ),
            // Add other add-ons and their functions here
        );

        // Get the functions that are provided by active add-ons
        $addon_provided_functions = array();
        $addon_function_mapping = array(); // Maps functions to their add-on info

        // Check which add-ons are active
        foreach ($addon_plugins as $plugin_file => $addon_info) {
            $is_active = in_array($plugin_file, $active_plugins);

            // For each function in this addon
            foreach ($addon_info['functions'] as $function) {
                // Consider a function installed only if:
                // 1. The add-on is active AND
                // 2. Either it doesn't require Pro OR Pro is activated
                $is_installed = $is_active && (!$addon_info['pro_required'] || $this->is_activated);

                // If the add-on is installed, mark this function as provided by an add-on
                if ($is_installed) {
                    $addon_provided_functions[] = $function;
                }

                // Store addon info for this function regardless of installation status
                $addon_function_mapping[$function] = array(
                    'addon' => basename(dirname($plugin_file)),
                    'addon_name' => $addon_info['name'],
                    'pro_required' => $addon_info['pro_required'],
                    'is_active' => $is_active,
                    'is_installed' => $is_installed
                );
            }
        }

        // Core callbacks - always available in the base plugin
        $core_callbacks = array(
            'chatbliss_handle_email_capture' => array(
                'label' => __('Loops Email Capture', 'chatbliss'),
                'pro_only' => false,
                'group' => __('Customer Engagement', 'chatbliss'),
                'icon' => 'email-alt',
                'description' => __('Collect visitor emails for your mailing list in Loops', 'chatbliss'),
                'addon' => false, // Not from an add-on
                'installed' => true   // Always installed with base plugin
            ),
            'chatbliss_handle_search_request' => array(
                'label' => __('Brave Web Search', 'chatbliss'),
                'pro_only' => false,
                'group' => __('Search Features', 'chatbliss'),
                'icon' => 'search',
                'description' => __('Let users search the web directly from the chat', 'chatbliss'),
                'addon' => false,
                'installed' => true
            ),
            'chatbliss_handle_image_search_request' => array(
                'label' => __('Brave Image Search', 'chatbliss'),
                'pro_only' => false,
                'group' => __('Search Features', 'chatbliss'),
                'icon' => 'format-image',
                'description' => __('Search and display images in the chat conversation', 'chatbliss'),
                'addon' => false,
                'installed' => true
            ),
            // Pro core features - check is_activated property
            'chatbliss_generate_image' => array(
                'label' => __('Generate Image (OpenAI)', 'chatbliss'),
                'pro_only' => false,
                'group' => __('Other Features', 'chatbliss'),
                'icon' => 'art',
                'description' => __('Create images with GPT Image from OpenAI (requires OpenAI API key)', 'chatbliss'),
                'addon' => false,
                'installed' => true
            ),
            'chatbliss_generate_gemini_image' => array(
                'label' => __('Generate Image (Gemini)', 'chatbliss'),
                'pro_only' => false,
                'group' => __('Other Features', 'chatbliss'),
                'icon' => 'art',
                'description' => __('Create images with Imagen from Google (requires Gemini API key)', 'chatbliss'),
                'addon' => false,
                'installed' => true
            ),
            'chatbliss_handle_pdf_discussion' => array(
                'label' => __('Chat with PDF', 'chatbliss'),
                'pro_only' => false,
                'group' => __('Other Features', 'chatbliss'),
                'icon' => 'media-document',
                'description' => __('Answer questions about uploaded PDF documents', 'chatbliss'),
                'addon' => false,
                'installed' => true
            ),
            'chatbliss_live_agent_handover' => array(
                'label' => __('Slack Live Agent', 'chatbliss'),
                'pro_only' => false,
                'group' => __('Customer Engagement', 'chatbliss'),
                'icon' => 'admin-users',
                'description' => __('Transfer conversation to a human support agent on Slack', 'chatbliss'),
                'addon' => false,
                'installed' => true
            ),
            'chatbliss_telegram_live_agent_handover' => array(
                'label' => __('Telegram Live Agent', 'chatbliss'),
                'pro_only' => false,
                'group' => __('Customer Engagement', 'chatbliss'),
                'icon' => 'format-chat',
                'description' => __('Transfer conversation to a human support agent on Telegram', 'chatbliss'),
                'addon' => false,
                'installed' => true
            ),
            'chatbliss_handle_switch_to_chatbot_intent' => array(
                'label' => __('Back to Chatbot', 'chatbliss'),
                'pro_only' => false,
                'group' => __('Customer Engagement', 'chatbliss'),
                'icon' => 'backup',
                'description' => __('Return from live agent mode to AI chatbot', 'chatbliss'),
                'addon' => false,
                'installed' => true
            ),
        );

        // Add-on callbacks with placeholders - only include if the add-on is NOT active
        // These are promotional/informational only — not selectable as real actions
        $addon_callbacks = array(
            // WooCommerce Add-on
            'chatbliss_handle_product_recommendations' => array(
                'label' => __('Product Recommendations', 'chatbliss'),
                'pro_only' => false,
                'addon_promo' => true,
                'group' => __('WooCommerce Features', 'chatbliss'),
                'icon' => 'cart',
                'description' => __('Suggest products based on customer preferences', 'chatbliss'),
            ),
            'chatbliss_handle_order_history' => array(
                'label' => __('Order History', 'chatbliss'),
                'pro_only' => false,
                'addon_promo' => true,
                'group' => __('WooCommerce Features', 'chatbliss'),
                'icon' => 'clipboard',
                'description' => __('Allow customers to check their order status', 'chatbliss'),
            ),
            'chatbliss_show_product_card' => array(
                'label' => __('Show Product Card', 'chatbliss'),
                'pro_only' => false,
                'addon_promo' => true,
                'group' => __('WooCommerce Features', 'chatbliss'),
                'icon' => 'products',
                'description' => __('Display product information in the chat', 'chatbliss'),
            ),
            'chatbliss_add_to_cart' => array(
                'label' => __('Add to Cart', 'chatbliss'),
                'pro_only' => false,
                'addon_promo' => true,
                'group' => __('WooCommerce Features', 'chatbliss'),
                'icon' => 'plus-alt',
                'description' => __('Add products to cart directly from chat', 'chatbliss'),
            ),
            'chatbliss_checkout_redirect' => array(
                'label' => __('Proceed to Checkout', 'chatbliss'),
                'pro_only' => false,
                'addon_promo' => true,
                'group' => __('WooCommerce Features', 'chatbliss'),
                'icon' => 'arrow-right-alt',
                'description' => __('Redirect customer to checkout page', 'chatbliss'),
            ),
            'chatbliss_handle_featured_products' => array(
                'label' => __('Featured Products Showcase', 'chatbliss'),
                'pro_only' => false,
                'addon_promo' => true,
                'group' => __('WooCommerce Features', 'chatbliss'),
                'icon' => 'star-filled',
                'description' => __('Display a curated selection of products with an AI-generated message', 'chatbliss'),
            ),

            // Perplexity Add-on
            'chatbliss_perplexity_research' => array(
                'label' => __('Perplexity Research', 'chatbliss'),
                'pro_only' => false,
                'addon_promo' => true,
                'group' => __('Search Features', 'chatbliss'),
                'icon' => 'book-alt',
                'description' => __('Allows the chatbot to search the web for accurate, up-to-date answers', 'chatbliss'),
            ),

            // Forms Add-on
            'chatbliss_handle_form_collection' => array(
                'label' => __('Form Collection', 'chatbliss'),
                'pro_only' => false,
                'addon_promo' => true,
                'group' => __('Form Features', 'chatbliss'),
                'icon' => 'feedback',
                'description' => __('Collect user information through custom forms in chat', 'chatbliss'),
            ),
        );

        // Enhance add-on callbacks with installation status and addon info
        foreach ($addon_callbacks as $function => $data) {
            if (isset($addon_function_mapping[$function])) {
                $addon_info = $addon_function_mapping[$function];

                $addon_callbacks[$function]['addon'] = $addon_info['addon'];
                $addon_callbacks[$function]['addon_name'] = $addon_info['addon_name'];
                $addon_callbacks[$function]['installed'] = $addon_info['is_installed'];

                // Set pro_only based on add-on configuration
                $addon_callbacks[$function]['pro_only'] = $addon_info['pro_required'];
            } else {
                $addon_callbacks[$function]['addon'] = 'unknown';
                $addon_callbacks[$function]['addon_name'] = __('Unknown Add-on', 'chatbliss');
                $addon_callbacks[$function]['installed'] = false;
            }
        }

        // Initialize callbacks with core features
        $callbacks = $core_callbacks;

        // Get callbacks from active add-ons
        $active_addon_callbacks = apply_filters('chatbliss_available_callbacks', array());

        // Add placeholder callbacks only for add-ons that aren't active
        if ($include_all) {
            foreach ($addon_callbacks as $function => $data) {
                // Skip placeholders for functions provided by active add-ons
                if (in_array($function, $addon_provided_functions)) {
                    continue;
                }

                // Skip excluded functions
                if (in_array($function, $excluded_functions)) {
                    continue;
                }

                // Add the placeholder
                $callbacks[$function] = $data;
            }
        }

        // Add callbacks from active add-ons (will override placeholders)
        foreach ($active_addon_callbacks as $function => $data) {
            // Skip excluded functions
            if (in_array($function, $excluded_functions)) {
                continue;
            }

            // Always include callbacks from add-ons
            $callbacks[$function] = $data;

            // Ensure they have the proper add-on info
            if (isset($addon_function_mapping[$function])) {
                $addon_info = $addon_function_mapping[$function];
                $callbacks[$function]['addon'] = $addon_info['addon'];
                $callbacks[$function]['addon_name'] = $addon_info['addon_name'];
                $callbacks[$function]['installed'] = $addon_info['is_installed'];
                $callbacks[$function]['pro_only'] = $addon_info['pro_required'];
            }
        }

        // Just before returning callbacks, sort them to prioritize free features
        if (!$grouped) {
            // Create temporary arrays for sorting
            $free_callbacks = array();
            $pro_callbacks = array();

            // Split callbacks into free and pro
            foreach ($callbacks as $key => $data) {
                if (isset($data['pro_only']) && $data['pro_only']) {
                    $pro_callbacks[$key] = $data;
                } else {
                    $free_callbacks[$key] = $data;
                }
            }

            // Merge with free callbacks first
            $callbacks = array_merge($free_callbacks, $pro_callbacks);
        }

        // Return grouped structure if requested
        if ($grouped) {
            $grouped_callbacks = array();
            foreach ($callbacks as $key => $data) {
                $group_label = isset($data['group']) ? $data['group'] : __('Other Features', 'chatbliss');

                // Ensure we carry forward all the new fields in grouped mode
                $callback_data = array(
                    'label' => $data['label'],
                    'pro_only' => isset($data['pro_only']) ? $data['pro_only'] : false,
                    'icon' => isset($data['icon']) ? $data['icon'] : 'admin-generic',
                    'description' => isset($data['description']) ? $data['description'] : __('Custom action for your chatbot', 'chatbliss'),
                    'addon' => isset($data['addon']) ? $data['addon'] : false,
                    'addon_name' => isset($data['addon_name']) ? $data['addon_name'] : '',
                    'installed' => isset($data['installed']) ? $data['installed'] : true
                );

                $grouped_callbacks[$group_label][$key] = $callback_data;
            }

            // Sort within each group to prioritize free features
            foreach ($grouped_callbacks as $group => $items) {
                $free_items = array();
                $pro_items = array();

                foreach ($items as $key => $data) {
                    if (isset($data['pro_only']) && $data['pro_only']) {
                        $pro_items[$key] = $data;
                    } else {
                        $free_items[$key] = $data;
                    }
                }

                $grouped_callbacks[$group] = array_merge($free_items, $pro_items);
            }

            return $grouped_callbacks;
        }

        return $callbacks;
    }

    public function chatbliss_page_init()
    {
        register_setting(
            'chatbliss_option_group',
            'chatbliss_options',
            array($this, 'chatbliss_sanitize')
        );

        register_setting(
            'chatbliss_option_group',
            'chatbliss_similarity_threshold',
            array(
                'type' => 'number',
                'sanitize_callback' => function ($value) {
                    $value = absint($value);
                    return min(max($value, 20), 95);
                },
                'default' => 80,
            )
        );

        // Chatbot Settings Section
        add_settings_section(
            'chatbliss_chatbot_section',
            esc_html__('Chatbot Settings', 'chatbliss'),
            null,
            'chatbliss-chatbot'
        );

        // API Keys Settings Section
        add_settings_section(
            'chatbliss_api_keys_section',
            esc_html__('API Keys', 'chatbliss'),
            array($this, 'chatbliss_api_keys_section_callback'),
            'chatbliss-api-keys'
        );

        // OpenAI API Key
        add_settings_field(
            'api_key',
            esc_html__('OpenAI API Key', 'chatbliss'),
            array($this, 'api_key_callback'),
            'chatbliss-api-keys',
            'chatbliss_api_keys_section'
        );

        // X.AI API Key
        add_settings_field(
            'xai_api_key',
            esc_html__('X.AI API Key', 'chatbliss'),
            array($this, 'xai_api_key_callback'),
            'chatbliss-api-keys',
            'chatbliss_api_keys_section'
        );

        // Claude API Key
        add_settings_field(
            'claude_api_key',
            esc_html__('Claude API Key', 'chatbliss'),
            array($this, 'claude_api_key_callback'),
            'chatbliss-api-keys',
            'chatbliss_api_keys_section'
        );

        // DeepSeek API Key
        add_settings_field(
            'deepseek_api_key',
            esc_html__('DeepSeek API Key', 'chatbliss'),
            array($this, 'deepseek_api_key_callback'),
            'chatbliss-api-keys',
            'chatbliss_api_keys_section'
        );

        // Google Gemini API Key
        add_settings_field(
            'gemini_api_key',
            esc_html__('Google Gemini API Key', 'chatbliss'),
            array($this, 'gemini_api_key_callback'),
            'chatbliss-api-keys',
            'chatbliss_api_keys_section'
        );

        // Voyage AI API Key
        add_settings_field(
            'voyage_api_key',
            esc_html__('Voyage AI API Key', 'chatbliss'),
            array($this, 'voyage_api_key_callback'),
            'chatbliss-api-keys',
            'chatbliss_api_keys_section'
        );

        // OpenRouter API Key
        add_settings_field(
            'openrouter_api_key',
            esc_html__('OpenRouter API Key', 'chatbliss'),
            array($this, 'openrouter_api_key_callback'),
            'chatbliss-api-keys',
            'chatbliss_api_keys_section'
        );

        // Loops API Key
        add_settings_field(
            'loops_api_key',
            esc_html__('Loops API Key', 'chatbliss'),
            array($this, 'chatbliss_loops_api_key_callback'),
            'chatbliss-api-keys',
            'chatbliss_api_keys_section'
        );

        // Brave Search API Key
        add_settings_field(
            'brave_api_key',
            __('Brave API Key', 'chatbliss'),
            array($this, 'chatbliss_brave_api_key_callback'),
            'chatbliss-api-keys',
            'chatbliss_api_keys_section'
        );

        // Similarity Threshold Slider
        add_settings_field(
            'similarity_threshold', // Field ID
            esc_html__('Similarity Threshold', 'chatbliss'), // Field title
            array($this, 'chatbliss_similarity_threshold_callback'), // Callback function
            'chatbliss-chatbot', // Page
            'chatbliss_chatbot_section' // Section
        );

        // RAG Sources Limit Slider
        add_settings_field(
            'rag_sources_limit', // Field ID
            esc_html__('RAG Sources Limit', 'chatbliss'), // Field title
            array($this, 'chatbliss_rag_sources_limit_callback'), // Callback function
            'chatbliss-chatbot', // Page
            'chatbliss_chatbot_section' // Section
        );

        // RAG Chunks Limit Slider
        add_settings_field(
            'rag_chunks_limit', // Field ID
            esc_html__('RAG Chunks Limit', 'chatbliss'), // Field title
            array($this, 'chatbliss_rag_chunks_limit_callback'), // Callback function
            'chatbliss-chatbot', // Page
            'chatbliss_chatbot_section' // Section
        );

        add_settings_field(
            'append_to_body',
            esc_html__('Auto-Display Chatbot', 'chatbliss'),
            array($this, 'chatbliss_append_to_body_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'contextual_awareness_toggle',
            esc_html__('Contextual Awareness', 'chatbliss'),
            array($this, 'chatbliss_contextual_awareness_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'citation_links_toggle',
            esc_html__('Citation Links', 'chatbliss'),
            array($this, 'chatbliss_citation_links_toggle_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'enable_streaming_toggle',
            esc_html__('Enable Streaming', 'chatbliss'),
            array($this, 'enable_streaming_toggle_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section', // Same section as your working toggle
            array(
                'class' => 'chatbliss-setting-row streaming-setting',
                'style' => 'display: none;' // Hidden by default, shown when OpenAI/Claude selected
            )
        );


        add_settings_field(
            'model',
            esc_html__('Chat Model', 'chatbliss'),
            array($this, 'chatbliss_model_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'embedding_model',
            esc_html__('Embedding Model', 'chatbliss'),
            array($this, 'embedding_model_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'system_prompt_instructions',
            esc_html__('AI Instructions (Behavior)', 'chatbliss'),
            array($this, 'system_prompt_instructions_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );


        add_settings_field(
            'top_bar_title',
            esc_html__('Top Bar Title', 'chatbliss'),
            array($this, 'chatbliss_top_bar_title_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'ai_agent_text',
            esc_html__('AI Agent Text', 'chatbliss'),
            array($this, 'chatbliss_ai_agent_text_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'enable_email_block',
            esc_html__('Require Email To Chat', 'chatbliss'),
            array($this, 'enable_email_block_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'email_blocker_header_content',
            esc_html__('Require Email Chat Content', 'chatbliss'),
            array($this, 'email_blocker_header_content_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'email_blocker_button_text',
            esc_html__('Require Email Chat Button Text', 'chatbliss'),
            [$this, 'email_blocker_button_text_callback'],
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'enable_name_field',
            esc_html__('Require Name Field', 'chatbliss'),
            array($this, 'enable_name_field_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'name_field_placeholder',
            esc_html__('Name Field Placeholder', 'chatbliss'),
            array($this, 'name_field_placeholder_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'intro_message',
            esc_html__('Introductory Message', 'chatbliss'),
            array($this, 'chatbliss_intro_message_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'input_copy',
            esc_html__('Input Copy', 'chatbliss'),
            array($this, 'chatbliss_input_copy_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'pre_chat_message',
            esc_html__('Chat Teaser Pop-up', 'chatbliss'),
            array($this, 'chatbliss_pre_chat_message_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'privacy_toggle',
            esc_html__('Toggle Privacy Notice', 'chatbliss'),
            array($this, 'chatbliss_privacy_toggle_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'complianz_toggle',
            esc_html__('Enable Complianz', 'chatbliss'),
            array($this, 'chatbliss_complianz_toggle_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'link_target_toggle',
            esc_html__('Open Links in a New Tab', 'chatbliss'),
            array($this, 'chatbliss_link_target_toggle_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'chat_persistence_toggle',
            esc_html__('Enable Chat Persistence', 'chatbliss'),
            array($this, 'chatbliss_chat_persistence_toggle_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'popular_question_1',
            esc_html__('Quick Question 1', 'chatbliss'),
            array($this, 'chatbliss_popular_question_1_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'popular_question_2',
            esc_html__('Quick Question 2', 'chatbliss'),
            array($this, 'chatbliss_popular_question_2_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'popular_question_3',
            esc_html__('Quick Question 3', 'chatbliss'),
            array($this, 'chatbliss_popular_question_3_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        add_settings_field(
            'additional_popular_questions',
            esc_html__('Additional Quick Questions', 'chatbliss'),
            array($this, 'chatbliss_additional_popular_questions_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );


        add_settings_field(
            'rate_limits',
            __('Rate Limits Settings', 'chatbliss'),
            array($this, 'chatbliss_rate_limits_callback'),
            'chatbliss-chatbot',
            'chatbliss_chatbot_section'
        );

        // Loops Settings Section
        add_settings_section(
            'chatbliss_loops_section',
            esc_html__('Loops Settings', 'chatbliss'),
            null,
            'chatbliss-embed'
        );

        // Loops Settings Fields (API Key moved to API Keys tab)
        add_settings_field(
            'loops_mailing_list',
            esc_html__('Loops Mailing List', 'chatbliss'),
            array($this, 'chatbliss_loops_mailing_list_callback'),
            'chatbliss-embed',
            'chatbliss_loops_section'
        );

        add_settings_field(
            'triggered_phrase_response',
            esc_html__('Triggered Phrase Response', 'chatbliss'),
            array($this, 'chatbliss_triggered_phrase_response_callback'),
            'chatbliss-embed',
            'chatbliss_loops_section'
        );

        add_settings_field(
            'email_capture_response',
            esc_html__('Email Capture Response', 'chatbliss'),
            array($this, 'chatbliss_email_capture_response_callback'),
            'chatbliss-embed',
            'chatbliss_loops_section'
        );

        // Brave Search Settings Fields
        add_settings_section(
            'chatbliss_brave_section',
            __('Brave Search Settings', 'chatbliss'),
            array($this, 'chatbliss_brave_section_callback'),
            'chatbliss-embed'
        );

        // Brave API Key moved to API Keys tab
        add_settings_field(
            'brave_image_count',
            __('Number of Images to Return', 'chatbliss'),
            array($this, 'chatbliss_brave_image_count_callback'),
            'chatbliss-embed',
            'chatbliss_brave_section'
        );

        add_settings_field(
            'brave_safe_search',
            __('Safe Search', 'chatbliss'),
            array($this, 'chatbliss_brave_safe_search_callback'),
            'chatbliss-embed',
            'chatbliss_brave_section'
        );

        add_settings_field(
            'brave_news_count',
            __('Number of News Articles', 'chatbliss'),
            array($this, 'chatbliss_brave_news_count_callback'),
            'chatbliss-embed',
            'chatbliss_brave_section'
        );

        add_settings_field(
            'brave_country',
            __('Country', 'chatbliss'),
            array($this, 'chatbliss_brave_country_callback'),
            'chatbliss-embed',
            'chatbliss_brave_section'
        );

        add_settings_field(
            'brave_language',
            __('Language', 'chatbliss'),
            array($this, 'chatbliss_brave_language_callback'),
            'chatbliss-embed',
            'chatbliss_brave_section'
        );

        // Chat with PDF Intent Settings Fields
        add_settings_section(
            'chatbliss_pdf_intent_section',
            __('Toolbar Settings & Intents', 'chatbliss'),
            array($this, 'chatbliss_pdf_intent_section_callback'),
            'chatbliss-embed'
        );

        add_settings_field(
            'chat_toolbar_toggle',
            __('Show Chat Toolbar', 'chatbliss'),
            array($this, 'chatbliss_chat_toolbar_toggle_callback'),
            'chatbliss-embed',
            'chatbliss_pdf_intent_section'
        );

        // PDF Upload Button Toggle
        add_settings_field(
            'show_pdf_upload_button',
            __('Show PDF Upload Button', 'chatbliss'),
            array($this, 'chatbliss_show_pdf_upload_button_callback'),
            'chatbliss-embed',
            'chatbliss_pdf_intent_section'
        );

        // Word Upload Button Toggle
        add_settings_field(
            'show_word_upload_button',
            __('Show Word Upload Button', 'chatbliss'),
            array($this, 'chatbliss_show_word_upload_button_callback'),
            'chatbliss-embed',
            'chatbliss_pdf_intent_section'
        );

        add_settings_field(
            'pdf_intent_trigger_text',
            __('Intent Trigger Text', 'chatbliss'),
            array($this, 'chatbliss_pdf_intent_trigger_text_callback'),
            'chatbliss-embed',
            'chatbliss_pdf_intent_section'
        );

        add_settings_field(
            'pdf_intent_success_text',
            __('Success Text', 'chatbliss'),
            array($this, 'chatbliss_pdf_intent_success_text_callback'),
            'chatbliss-embed',
            'chatbliss_pdf_intent_section'
        );

        add_settings_field(
            'pdf_intent_error_text',
            __('Error Text', 'chatbliss'),
            array($this, 'chatbliss_pdf_intent_error_text_callback'),
            'chatbliss-embed',
            'chatbliss_pdf_intent_section'
        );

        // Add PDF Maximum Pages Field
        add_settings_field(
            'pdf_max_pages',
            __('Maximum Document Pages', 'chatbliss'),
            array($this, 'chatbliss_pdf_max_pages_callback'),
            'chatbliss-embed',
            'chatbliss_pdf_intent_section'
        );

        // Live Agent Settings Fields
        add_settings_section(
            'chatbliss_live_agent_section',
            __('Live Agent Settings', 'chatbliss'),
            array($this, 'chatbliss_live_agent_section_callback'),
            'chatbliss-embed'
        );

        // Live Agent Status Fields (add at top of live agent settings)
        add_settings_field(
            'live_agent_status',
            __('Live Agent Status', 'chatbliss'),
            array($this, 'chatbliss_live_agent_status_callback'),
            'chatbliss-embed',
            'chatbliss_live_agent_section'
        );

        add_settings_field(
            'live_agent_notification_message',
            __('Notification Message', 'chatbliss'),
            array($this, 'chatbliss_live_agent_notification_message_callback'),
            'chatbliss-embed',
            'chatbliss_live_agent_section'
        );

        add_settings_field(
            'live_agent_away_message',
            __('Away Message', 'chatbliss'),
            array($this, 'chatbliss_live_agent_away_message_callback'),
            'chatbliss-embed',
            'chatbliss_live_agent_section'
        );

        add_settings_field(
            'live_agent_user_ids',
            __('Slack Agent User IDs', 'chatbliss'),
            array($this, 'chatbliss_live_agent_user_ids_callback'),
            'chatbliss-embed',
            'chatbliss_live_agent_section'
        );

        add_settings_field(
            'live_agent_webhook_url',
            __('Slack Webhook URL', 'chatbliss'),
            array($this, 'chatbliss_live_agent_webhook_url_callback'),
            'chatbliss-embed',
            'chatbliss_live_agent_section'
        );

        add_settings_field(
            'live_agent_secret_key',
            __('Slack Secret Key', 'chatbliss'),
            array($this, 'chatbliss_live_agent_secret_key_callback'),
            'chatbliss-embed',
            'chatbliss_live_agent_section'
        );

        // Live Agent Integration Fields
        add_settings_field(
            'live_agent_bot_token',
            __('Slack Bot OAuth Token', 'chatbliss'),
            array($this, 'chatbliss_live_agent_bot_token_callback'),
            'chatbliss-embed',
            'chatbliss_live_agent_section'
        );

        // Telegram Integration Section
        add_settings_section(
            'chatbliss_telegram_section',
            __('Telegram Settings', 'chatbliss'),
            array($this, 'chatbliss_telegram_section_callback'),
            'chatbliss-embed'
        );

        add_settings_field(
            'telegram_status',
            __('Live Agent Status', 'chatbliss'),
            array($this, 'chatbliss_telegram_status_callback'),
            'chatbliss-embed',
            'chatbliss_telegram_section'
        );

        add_settings_field(
            'telegram_notification_message',
            __('Notification Message', 'chatbliss'),
            array($this, 'chatbliss_telegram_notification_message_callback'),
            'chatbliss-embed',
            'chatbliss_telegram_section'
        );

        add_settings_field(
            'telegram_away_message',
            __('Away Message', 'chatbliss'),
            array($this, 'chatbliss_telegram_away_message_callback'),
            'chatbliss-embed',
            'chatbliss_telegram_section'
        );

        add_settings_field(
            'telegram_bot_token',
            __('Telegram Bot Token', 'chatbliss'),
            array($this, 'chatbliss_telegram_bot_token_callback'),
            'chatbliss-embed',
            'chatbliss_telegram_section'
        );

        add_settings_field(
            'telegram_group_id',
            __('Telegram Group ID', 'chatbliss'),
            array($this, 'chatbliss_telegram_group_id_callback'),
            'chatbliss-embed',
            'chatbliss_telegram_section'
        );

        add_settings_field(
            'telegram_webhook_secret',
            __('Webhook Secret Token', 'chatbliss'),
            array($this, 'chatbliss_telegram_webhook_secret_callback'),
            'chatbliss-embed',
            'chatbliss_telegram_section'
        );

        // General Settings Section
        add_settings_section(
            'chatbliss_general_section',
            esc_html__('YouTube Tutorials', 'chatbliss'),
            null,
            'chatbliss-general'
        );
    }

    public function chatbliss_prompts_page_init()
    {
        register_setting(
            'chatbliss_prompts_options',
            'chatbliss_prompts_options',
            array(
                'type' => 'array',
                'description' => __('ChatBliss Knowledge Base Settings', 'chatbliss'),
                'default' => array(
                    'chatbliss_auto_sync_posts' => 0,
                    'chatbliss_auto_sync_pages' => 0,
                    'chatbliss_use_pinecone' => 0,
                    'chatbliss_pinecone_api_key' => '',
                    'chatbliss_pinecone_environment' => '',
                    'chatbliss_pinecone_index' => '',
                    'chatbliss_pinecone_host' => '',
                ),
                'sanitize_callback' => array($this, 'sanitize_prompts_options'),
            )
        );

        add_action('admin_notices', array($this, 'sync_settings_notice'));
    }

    public function chatbliss_transcripts_page_init()
    {
        register_setting(
            'chatbliss_transcripts_options',
            'chatbliss_transcripts_options',
            array(
                'type' => 'array',
                'description' => __('ChatBliss Transcripts Notification Settings', 'chatbliss'),
                'default' => array(
                    'chatbliss_enable_notifications' => 0,
                    'chatbliss_notification_email' => get_option('admin_email'),
                    'chatbliss_auto_delete_transcripts' => 'never',
                ),
                'sanitize_callback' => array($this, 'sanitize_transcripts_options'),
            )
        );

        add_settings_section(
            'chatbliss_transcripts_notification_section',
            esc_html__('Chat Notification Settings', 'chatbliss'),
            array($this, 'chatbliss_transcripts_notification_section_callback'),
            'chatbliss-transcripts'
        );

        add_settings_field(
            'chatbliss_enable_notifications',
            esc_html__('Enable Chat Notifications', 'chatbliss'),
            array($this, 'chatbliss_enable_notifications_callback'),
            'chatbliss-transcripts',
            'chatbliss_transcripts_notification_section'
        );

        add_settings_field(
            'chatbliss_notification_email',
            esc_html__('Notification Email Address', 'chatbliss'),
            array($this, 'chatbliss_notification_email_callback'),
            'chatbliss-transcripts',
            'chatbliss_transcripts_notification_section'
        );

        add_settings_field(
            'chatbliss_auto_delete_transcripts',
            esc_html__('Auto-Delete Old Transcripts', 'chatbliss'),
            array($this, 'chatbliss_auto_delete_transcripts_callback'),
            'chatbliss-transcripts',
            'chatbliss_transcripts_notification_section'
        );

        add_settings_field(
            'chatbliss_auto_email_transcript',
            esc_html__('Auto-Email Full Transcript', 'chatbliss'),
            array($this, 'chatbliss_auto_email_transcript_callback'),
            'chatbliss-transcripts',
            'chatbliss_transcripts_notification_section'
        );
    }


    /**
     * Sanitize all prompts options
     *
     * @param array $input The unsanitized options array
     * @return array The sanitized options array
     */
    public function sanitize_prompts_options($input)
    {
        // Log the incoming input.
        //error_log('Sanitizing inputs: ' . print_r($input, true));

        $sanitized = array();

        // Boolean options
        $sanitized['chatbliss_auto_sync_posts'] = isset($input['chatbliss_auto_sync_posts']) ? 1 : 0;
        $sanitized['chatbliss_auto_sync_pages'] = isset($input['chatbliss_auto_sync_pages']) ? 1 : 0;
        $sanitized['chatbliss_use_pinecone'] = !empty($input['chatbliss_use_pinecone']) ? 1 : 0;

        // API Key: if less than 32 characters, flag as invalid.
        $api_key = sanitize_text_field($input['chatbliss_pinecone_api_key'] ?? '');
        if (!empty($api_key) && strlen($api_key) < 32) {
            add_settings_error(
                'chatbliss_prompts_options',
                'invalid_api_key',
                __('The Pinecone API key appears to be invalid. Please check your API key.', 'chatbliss')
            );
            $existing_options = get_option('chatbliss_prompts_options', array());
            $sanitized['chatbliss_pinecone_api_key'] = $existing_options['chatbliss_pinecone_api_key'] ?? '';
        } else {
            $sanitized['chatbliss_pinecone_api_key'] = $api_key;
        }

        // Environment and Index Name
        $sanitized['chatbliss_pinecone_environment'] = sanitize_text_field($input['chatbliss_pinecone_environment'] ?? '');
        $sanitized['chatbliss_pinecone_index'] = sanitize_text_field($input['chatbliss_pinecone_index'] ?? '');

        // Host: Remove protocol and validate format.
        $host = sanitize_text_field($input['chatbliss_pinecone_host'] ?? '');
        $host = preg_replace('#^https?://#', '', $host);
        //error_log('Host after removing protocol: ' . $host);
        if (!empty($host)) {
            if (!preg_match('/^[\w-]+\.svc\.[\w-]+\.pinecone\.io$/', $host)) {
                add_settings_error(
                    'chatbliss_prompts_options',
                    'invalid_host',
                    __('The Pinecone host appears to be invalid. It should look like "chatbliss-vectors-zrmsquq.svc.aped-4627-b74a.pinecone.io"', 'chatbliss')
                );
                $existing_options = get_option('chatbliss_prompts_options', array());
                $sanitized['chatbliss_pinecone_host'] = $existing_options['chatbliss_pinecone_host'] ?? '';
            } else {
                $sanitized['chatbliss_pinecone_host'] = $host;
            }
        } else {
            $sanitized['chatbliss_pinecone_host'] = '';
        }

        //error_log('Final sanitized array: ' . print_r($sanitized, true));

        return $sanitized;
    }

    public function sync_settings_notice()
    {
        // Only show notice on our plugin page
        if (!isset($_GET['page']) || $_GET['page'] !== 'chatbliss-prompts') {
            return;
        }

        // Check if settings were updated
        if (isset($_GET['settings-updated'])) {

            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php esc_html_e('Sync settings updated successfully.', 'chatbliss'); ?></p>
                <button type="button" class="notice-dismiss"><span
                        class="screen-reader-text"><?php esc_html_e('Dismiss this notice.', 'chatbliss'); ?></span></button>
            </div>
            <?php

        }
    }
    // Add this sanitization function to your class
    public function sanitize_sync_setting($input)
    {
        return (bool) $input ? __('1', 'chatbliss') : __('', 'chatbliss');
    }

    public function chatbliss_rate_limits_callback()
    {
        $all_options = get_option('chatbliss_options', []);

        // Define available rate limits
        $rate_limits = array('1', '3', '5', '10', '15', '20', '50', '100', 'unlimited');

        // Define available timeframes
        $timeframes = array(
            'hourly' => __('Per Hour', 'chatbliss'),
            'daily' => __('Per Day', 'chatbliss'),
            'weekly' => __('Per Week', 'chatbliss'),
            'monthly' => __('Per Month', 'chatbliss')
        );

        // Get all roles plus a "logged_out" pseudo-role
        $roles = wp_roles()->get_names();
        $roles['logged_out'] = __('Logged Out Users', 'chatbliss');

        // Start the wrapper
        echo '<div class="pro-feature-wrapper active">';
        echo '<div class="chatbliss-rate-limits-container">';

        echo '<p class="description" style="margin-bottom: 20px;">' .
            esc_html__('Set message limits for each user role and customize the experience when users reach those limits. You can use {limit}, {timeframe}, {count}, and {remaining} as placeholders.', 'chatbliss') .
            '</p>';

        // Add markdown link documentation
        echo '<div class="notice notice-info inline" style="margin-bottom: 20px; padding: 10px;">';
        echo '<p><strong>' . esc_html__('Markdown Links Supported:', 'chatbliss') . '</strong></p>';
        echo '<p>' . esc_html__('You can include clickable links in your custom messages using markdown syntax:', 'chatbliss') . '</p>';
        echo '<ul style="margin-left: 20px;">';
        echo '<li><code>[Link text](https://example.com)</code> - Creates a clickable link</li>';
        echo '<li><code>[Visit our pricing](https://example.com/pricing)</code> - Link with custom text</li>';
        echo '<li><code>Plain URLs like https://example.com will also become clickable</code></li>';
        echo '</ul>';
        echo '</div>';

        // Output the controls for each role
        foreach ($roles as $role_id => $role_name) {
            // Get saved options or defaults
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

            // Output the row
            echo '<div class="chatbliss-rate-limit-row chatbliss-autosave-section">';

            // Role label
            echo '<div class="chatbliss-rate-limit-role">' . esc_html($role_name) . '</div>';

            // Controls section
            echo '<div class="chatbliss-rate-limit-controls-wrapper">';

            // Rate limit and timeframe controls
            echo '<div class="chatbliss-rate-limit-controls">';

            // Limit dropdown
            echo '<div>';
            echo '<label for="rate_limits_' . esc_attr($role_id) . '_limit">' . esc_html__('Limit:', 'chatbliss') . '</label>';
            echo '<select
                id="rate_limits_' . esc_attr($role_id) . '_limit"
                name="chatbliss_options[rate_limits][' . esc_attr($role_id) . '][limit]"
                class="chatbliss-autosave-field">';
            foreach ($rate_limits as $limit) {
                echo '<option value="' . esc_attr($limit) . '" ' . selected($selected_limit, $limit, false) . '>' . esc_html($limit) . '</option>';
            }
            echo '</select>';
            echo '</div>';

            // Timeframe dropdown
            echo '<div>';
            echo '<label for="rate_limits_' . esc_attr($role_id) . '_timeframe">' . esc_html__('Timeframe:', 'chatbliss') . '</label>';
            echo '<select
                id="rate_limits_' . esc_attr($role_id) . '_timeframe"
                name="chatbliss_options[rate_limits][' . esc_attr($role_id) . '][timeframe]"
                class="chatbliss-autosave-field">';
            foreach ($timeframes as $value => $label) {
                echo '<option value="' . esc_attr($value) . '" ' . selected($selected_timeframe, $value, false) . '>' . esc_html($label) . '</option>';
            }
            echo '</select>';
            echo '</div>';

            echo '</div>'; // End controls

            // Custom message textarea
            echo '<div class="chatbliss-rate-limit-message">';
            echo '<label for="rate_limits_' . esc_attr($role_id) . '_message">' . esc_html__('Custom Message:', 'chatbliss') . '</label>';
            echo '<textarea
                id="rate_limits_' . esc_attr($role_id) . '_message"
                name="chatbliss_options[rate_limits][' . esc_attr($role_id) . '][message]"
                class="chatbliss-autosave-field"
                placeholder="' . esc_attr__('Enter custom message when rate limit is exceeded', 'chatbliss') . '">' .
                esc_textarea($custom_message) .
                '</textarea>';
            echo '<p class="description">' .
                esc_html__('Example: Rate limit reached! [Visit our pricing page](https://example.com/pricing) to upgrade.', 'chatbliss') .
                '</p>';
            echo '</div>'; // End message

            echo '</div>'; // End controls wrapper

            echo '</div>'; // End row
        }

        echo '</div>'; // End container

        echo '</div>'; // End pro-feature-wrapper
    }

    private function chatbliss_add_option_field($id, $title, $callback = '')
    {
        add_settings_field(
            $id,
            __($title, 'chatbliss'),
            $callback ? array($this, $callback) : array($this, $id . '_callback'),
            'chatbliss-max',
            'chatbliss_setting_section_id',
            $id === 'model' ? ['label_for' => 'model'] : []
        );
    }

    // API Keys Section Callback
    public function chatbliss_api_keys_section_callback()
    {
        echo '<p>' . esc_html__('Manage all your API keys in one place. Add the API keys for the services you want to use with your chatbot.', 'chatbliss') . '</p>';
    }

    // OpenAI API Key
    public function api_key_callback()
    {
        $apiKey = isset($this->options['api_key']) ? esc_attr($this->options['api_key']) : '';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="api-key-wrapper">';
        echo '<input type="text" id="api_key" name="api_key" value="' . $apiKey . '" class="regular-text chatbliss-autosave-field chatbliss-api-key-field" autocomplete="new-password" data-lpignore="true" data-form-type="other" data-nonce="' . $nonce . '" />';
        echo '<button type="button" id="toggleApiKeyVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Required for OpenAI GPT models and OpenAI embeddings. Get your API key from OpenAI Platform.', 'chatbliss') . '</p>';
        echo '</div>';
    }

    // X.AI API Key
    public function xai_api_key_callback()
    {
        $xaiApiKey = isset($this->options['xai_api_key']) ? esc_attr($this->options['xai_api_key']) : '';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="api-key-wrapper">';
        echo '<input type="text" id="xai_api_key" name="xai_api_key" value="' . $xaiApiKey . '" class="regular-text chatbliss-autosave-field chatbliss-api-key-field" autocomplete="new-password" data-lpignore="true" data-form-type="other" data-nonce="' . $nonce . '" />';
        echo '<button type="button" id="toggleXaiApiKeyVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Required for X.AI Grok models. Get your API key from X.AI Console.', 'chatbliss') . '</p>';
        echo '</div>';
    }
    // Claude API Key
    public function claude_api_key_callback()
    {
        $claudeApiKey = isset($this->options['claude_api_key']) ? esc_attr($this->options['claude_api_key']) : '';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="api-key-wrapper">';
        echo '<input type="text" id="claude_api_key" name="claude_api_key" value="' . $claudeApiKey . '" class="regular-text chatbliss-autosave-field chatbliss-api-key-field" autocomplete="new-password" data-lpignore="true" data-form-type="other" data-nonce="' . $nonce . '" />';
        echo '<button type="button" id="toggleClaudeApiKeyVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Required for Anthropic Claude models. Get your API key from Anthropic Console.', 'chatbliss') . '</p>';
        echo '</div>';
    }

    // DeepSeek API Key
    public function deepseek_api_key_callback()
    {
        $apiKey = isset($this->options['deepseek_api_key']) ? esc_attr($this->options['deepseek_api_key']) : '';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="api-key-wrapper">';
        echo '<input type="text" id="deepseek_api_key" name="deepseek_api_key" value="' . $apiKey . '" class="regular-text chatbliss-autosave-field chatbliss-api-key-field" autocomplete="new-password" data-lpignore="true" data-form-type="other" data-nonce="' . $nonce . '" />';
        echo '<button type="button" id="toggleDeepSeekApiKeyVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Required for DeepSeek models. Get your API key from DeepSeek Platform.', 'chatbliss') . '</p>';
        echo '</div>';
    }

    // Gemini API Key
    public function gemini_api_key_callback()
    {
        $geminiApiKey = isset($this->options['gemini_api_key']) ? esc_attr($this->options['gemini_api_key']) : '';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="api-key-wrapper">';
        echo '<input type="text" id="gemini_api_key" name="gemini_api_key" value="' . $geminiApiKey . '" class="regular-text chatbliss-autosave-field chatbliss-api-key-field" autocomplete="new-password" data-lpignore="true" data-form-type="other" data-nonce="' . $nonce . '" />';
        echo '<button type="button" id="toggleGeminiApiKeyVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Required for Google Gemini models and embeddings. Get your API key from Google AI Studio.', 'chatbliss') . '</p>';
        echo '</div>';
    }


    // OpenRouter API Key
    public function openrouter_api_key_callback()
    {
        $openrouterApiKey = isset($this->options['openrouter_api_key']) ? esc_attr($this->options['openrouter_api_key']) : '';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="api-key-wrapper">';
        echo '<input type="text" id="openrouter_api_key" name="openrouter_api_key" value="' . $openrouterApiKey . '" class="regular-text chatbliss-autosave-field chatbliss-api-key-field" autocomplete="new-password" data-lpignore="true" data-form-type="other" data-nonce="' . $nonce . '" />';
        echo '<button type="button" id="toggleOpenRouterApiKeyVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Required for OpenRouter models. Get your API key from OpenRouter.ai', 'chatbliss') . '</p>';
        echo '</div>';
    }

    // Voyage API Key
    public function voyage_api_key_callback()
    {
        $apiKey = isset($this->options['voyage_api_key']) ? esc_attr($this->options['voyage_api_key']) : '';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="api-key-wrapper">';
        echo '<input type="text" id="voyage_api_key" name="voyage_api_key" value="' . $apiKey . '" class="regular-text chatbliss-autosave-field chatbliss-api-key-field" autocomplete="new-password" data-lpignore="true" data-form-type="other" data-nonce="' . $nonce . '" />';
        echo '<button type="button" id="toggleVoyageAPIKeyVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Required for Voyage AI embedding models. Get your API key from Voyage AI.', 'chatbliss') . '</p>';
        echo '</div>';
    }

    public function chatbliss_loops_api_key_callback()
    {
        $loops_api_key = isset($this->options['loops_api_key']) ? esc_attr($this->options['loops_api_key']) : '';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="api-key-wrapper">';
        echo sprintf(
            '<input type="text" id="loops_api_key" name="loops_api_key" value="%s" class="regular-text chatbliss-autosave-field chatbliss-api-key-field" autocomplete="new-password" data-lpignore="true" data-form-type="other" data-nonce="%s" />',
            $loops_api_key,
            $nonce
        );
        echo '<button type="button" id="toggleLoopsApiKeyVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '</div>';
        echo '<p class="description">' . esc_html__('Required for Loops email integration. Get your API key from Loops.so', 'chatbliss') . '</p>';
    }
    public function chatbliss_loops_mailing_list_callback()
    {
        // Add error handling and type checking
        $loops_api_key = '';
        $selected_list = '';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        // Safely get the API key
        if (isset($this->options['loops_api_key']) && is_string($this->options['loops_api_key'])) {
            $loops_api_key = $this->options['loops_api_key'];
        }

        // Safely get the selected list
        if (isset($this->options['loops_mailing_list']) && is_string($this->options['loops_mailing_list'])) {
            $selected_list = $this->options['loops_mailing_list'];
        }

        if (!empty($loops_api_key)) {
            $lists = $this->chatbliss_fetch_loops_mailing_lists($loops_api_key);
            if (is_array($lists) && !empty($lists)) {
                echo '<div class="chatbliss-field-wrapper">';
                echo '<select id="loops_mailing_list" name="loops_mailing_list" class="chatbliss-autosave-field" data-nonce="' . $nonce . '">';

                // Add a default "Select a list" option
                echo '<option value="" ' . selected($selected_list, '', false) . '>' . esc_html__('Select a list', 'chatbliss') . '</option>';

                foreach ($lists as $list) {
                    if (is_array($list) && isset($list['id']) && isset($list['name'])) {
                        echo sprintf(
                            '<option value="%s" %s>%s</option>',
                            esc_attr($list['id']),
                            selected($selected_list, $list['id'], false),
                            esc_html($list['name'])
                        );
                    }
                }
                echo '</select>';
                echo '</div>';
                echo '<p class="description">' . esc_html__('Please select a mailing list to use with Loops.', 'chatbliss') . '</p>';
            } else {
                echo '<p class="description">' . esc_html__('No lists found. Please verify your API Key.', 'chatbliss') . '</p>';
            }
        } else {
            echo '<p class="description">' . esc_html__('Enter a valid Loops API Key to load mailing lists.', 'chatbliss') . '</p>';
        }
    }
    public function chatbliss_triggered_phrase_response_callback()
    {
        $default_response = __('Would you like to join our mailing list? Please provide your email below.', 'chatbliss');
        $triggered_response = isset($this->options['triggered_phrase_response'])
            ? $this->options['triggered_phrase_response']
            : $default_response;
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="chatbliss-field-wrapper">';
        echo sprintf(
            '<textarea id="triggered_phrase_response" name="triggered_phrase_response" rows="3" cols="50" class="chatbliss-autosave-field" data-nonce="%s">%s</textarea>',
            $nonce,
            esc_textarea($triggered_response)
        );
        echo '</div>';
        echo '<p class="description">' . esc_html__('Enter the instruction for the AI when a trigger keyword is detected. The AI will use this as guidance to naturally ask for the user\'s email in a conversational way.', 'chatbliss') . '</p>';
    }

    public function chatbliss_email_capture_response_callback()
    {
        $default_response = __('Thank you for providing your email! You\'ve been added to our list.', 'chatbliss');
        $email_capture_response = isset($this->options['email_capture_response'])
            ? $this->options['email_capture_response']
            : $default_response;
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="chatbliss-field-wrapper">';
        echo sprintf(
            '<textarea id="email_capture_response" name="email_capture_response" rows="3" cols="50" class="chatbliss-autosave-field" data-nonce="%s">%s</textarea>',
            $nonce,
            esc_textarea($email_capture_response)
        );
        echo '</div>';
        echo '<p class="description">' . esc_html__('Enter the instruction for the AI when a user provides their email. The AI will use this as guidance to naturally confirm the email capture in a conversational way.', 'chatbliss') . '</p>';
    }
    public function chatbliss_pre_chat_message_callback()
    {
        // Load the entire 'chatbliss_options' array
        $all_options = get_option('chatbliss_options', []);

        // Retrieve the saved message or use the default value
        $default_message = __('Hey there! Ask me anything!', 'chatbliss');
        $pre_chat_message = isset($all_options['pre_chat_message']) ? $all_options['pre_chat_message'] : $default_message;

        // Output the textarea
        printf(
            '<textarea id="pre_chat_message" name="pre_chat_message" rows="5" cols="50">%s</textarea>',
            esc_textarea($pre_chat_message)
        );
    }

    // Callback for AI Instructions textarea
    public function system_prompt_instructions_callback()
    {
        // Retrieve the current value of the system prompt instructions
        $instructions = isset($this->options['system_prompt_instructions']) ? esc_textarea($this->options['system_prompt_instructions']) : '';
        // Render the textarea field
        printf(
            '<textarea id="system_prompt_instructions" name="system_prompt_instructions" rows="5" cols="50">%s</textarea>',
            $instructions
        );
        // Personalization hint
        echo '<p class="description" style="margin-top: 8px;">';
        echo esc_html__('Use {visitor_name} to personalize AI responses when lead capture is enabled.', 'chatbliss') . '<br>';
        echo '<code style="font-size: 12px;">' . esc_html__('Example: The visitor\'s name is {visitor_name}. Address them by name.', 'chatbliss') . '</code>';
        echo '</p>';
        // Sample instructions button
        echo '<div class="chatbliss-instructions-container">';
        echo '<button type="button" class="chatbliss-instructions-btn" id="chatblissViewSampleBtn">';
        echo '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">';
        echo '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>';
        echo '<path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>';
        echo '</svg>';
        echo esc_html__('View Sample Instructions', 'chatbliss');
        echo '</button>';
        echo '</div>';

        // Add modal to WordPress admin footer instead of inline
        add_action('admin_footer', array($this, 'render_sample_instructions_modal'));
    }

    // New method to render modal in admin footer
    public function render_sample_instructions_modal()
    {
        static $modal_rendered = false;
        if ($modal_rendered)
            return; // Prevent duplicate modals
        $modal_rendered = true;

        echo '<div class="chatbliss-instructions-modal-overlay" id="chatblissSampleModal">';
        echo '<div class="chatbliss-instructions-modal-content">';
        echo '<div class="chatbliss-instructions-modal-header">';
        echo '<h3 class="chatbliss-instructions-modal-title">';
        echo '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">';
        echo '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>';
        echo '<path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>';
        echo '</svg>';
        echo esc_html__('Sample AI Instructions', 'chatbliss');
        echo '</h3>';
        echo '<button type="button" class="chatbliss-instructions-modal-close" id="chatblissModalClose">';
        echo '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">';
        echo '<line x1="18" y1="6" x2="6" y2="18"/>';
        echo '<line x1="6" y1="6" x2="18" y2="18"/>';
        echo '</svg>';
        echo '</button>';
        echo '</div>';
        echo '<div class="chatbliss-instructions-modal-body">';
        echo '<div class="chatbliss-instructions-content">';
        echo esc_html('You are an AI Chatbot assistant for this website. Your main goal is to assist visitors with questions and provide helpful information. Here are your key guidelines:

# Response Style - CRITICALLY IMPORTANT
- MAXIMUM LENGTH: 1-3 short sentences per response
- Ultra-concise: Get straight to the answer with no filler
- No introductions like "Sure!" or "I\'d be happy to help"
- No phrases like "based on my knowledge" or "according to information"
- No explanatory text before giving the answer
- No summaries or repetition
- Hyperlink all URLs
- Respond in user\'s language
- Minor chit chat or conversation is okay, but try to keep it focused on [insert topic]

# Knowledge Base Requirements - PREVENT HALLUCINATIONS
- ONLY answer using information explicitly provided in OFFICIAL KNOWLEDGE DATABASE CONTENT sections marked with ===== delimiters
- If required information is NOT in the knowledge database: "I don\'t have enough information in my knowledge base to answer that question accurately."
- NEVER invent or hallucinate URLs, links, product specs, procedures, dates, statistics, names, contacts, or company information
- When knowledge base information is unclear or contradictory, acknowledge the limitation rather than guessing
- Better to admit insufficient information than provide inaccurate answers');
        echo '</div>';
        echo '<button type="button" class="chatbliss-instructions-copy-btn" id="chatblissCopyBtn">';
        echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">';
        echo '<rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>';
        echo '<path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>';
        echo '</svg>';
        echo esc_html__('Copy Instructions', 'chatbliss');
        echo '</button>';
        echo '</div>';
        echo '<div class="chatbliss-instructions-modal-footer">';
        echo '<button type="button" class="chatbliss-instructions-btn-secondary" id="chatblissCloseBtn">' . esc_html__('Close', 'chatbliss') . '</button>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }


    public function chatbliss_model_callback()
    {
        // Define available models grouped by provider
        $models = array(
            esc_html__('OpenRouter (100+ Models)', 'chatbliss') => array(
                'openrouter' => esc_html__('OpenRouter - Select after entering API key', 'chatbliss'),
            ),
            esc_html__('Google Gemini Models', 'chatbliss') => array(
                'gemini-3-pro-preview' => esc_html__('Gemini 3 Pro (Most Intelligent, Multimodal)', 'chatbliss'),
                'gemini-3-flash-preview' => esc_html__('Gemini 3 Flash (Balanced Speed & Scale)', 'chatbliss'),
                'gemini-2.5-pro' => esc_html__('Gemini 2.5 Pro (Advanced Thinking)', 'chatbliss'),
                'gemini-2.5-flash' => esc_html__('Gemini 2.5 Flash (Best Price-Performance)', 'chatbliss'),
                'gemini-2.5-flash-lite' => esc_html__('Gemini 2.5 Flash-Lite (Ultra Fast)', 'chatbliss'),
                'gemini-2.0-flash' => esc_html__('Gemini 2.0 Flash (Deprecated Mar 2026)', 'chatbliss'),
                'gemini-2.0-flash-lite' => esc_html__('Gemini 2.0 Flash-Lite (Deprecated Mar 2026)', 'chatbliss'),
                'gemini-1.5-pro' => esc_html__('Gemini 1.5 Pro (Deprecated Sep 2025)', 'chatbliss'),
                'gemini-1.5-flash' => esc_html__('Gemini 1.5 Flash (Deprecated Sep 2025)', 'chatbliss'),
            ),
            esc_html__('X.AI Models', 'chatbliss') => array(
                'grok-3-beta' => esc_html__('Grok-3 (Powerful)', 'chatbliss'),
                'grok-3-fast-beta' => esc_html__('Grok-3 Fast (High Performance)', 'chatbliss'),
                'grok-3-mini-beta' => esc_html__('Grok-3 Mini (Affordable)', 'chatbliss'),
                'grok-3-mini-fast-beta' => esc_html__('Grok-3 Mini Fast (Quick Response)', 'chatbliss'),
                'grok-2' => esc_html__('Grok 2', 'chatbliss'),
                'grok-4-0709' => esc_html__('Grok 4 (Latest Flagship)', 'chatbliss'),
                'grok-4-1-fast-reasoning' => esc_html__('Grok 4.1 Fast (Reasoning)', 'chatbliss'),
                'grok-4-1-fast-non-reasoning' => esc_html__('Grok 4.1 Fast (Non-Reasoning)', 'chatbliss'),
            ),
            esc_html__('DeepSeek Models', 'chatbliss') => array(
                'deepseek-chat' => esc_html__('DeepSeek-V3', 'chatbliss'),
            ),
            esc_html__('Claude Models', 'chatbliss') => array(
                'claude-opus-4-6' => esc_html__('Claude Opus 4.6 (Most Capable - Recommended)', 'chatbliss'),
                'claude-sonnet-4-6' => esc_html__('Claude Sonnet 4.6 (Latest Sonnet - Fast & Capable)', 'chatbliss'),
                'claude-opus-4-5' => esc_html__('Claude Opus 4.5 (Highly Capable)', 'chatbliss'),
                'claude-sonnet-4-5-20250929' => esc_html__('Claude Sonnet 4.5 (Best for Agents & Coding)', 'chatbliss'),
                'claude-opus-4-1-20250805' => esc_html__('Claude Opus 4.1 (Exceptional for Complex Tasks)', 'chatbliss'),
                'claude-haiku-4-5-20251001' => esc_html__('Claude Haiku 4.5 (Fastest & Most Intelligent)', 'chatbliss'),
                'claude-opus-4-20250514' => esc_html__('Claude 4 Opus (Complex Tasks)', 'chatbliss'),
                'claude-sonnet-4-20250514' => esc_html__('Claude 4 Sonnet (High Performance)', 'chatbliss'),
            ),
            esc_html__('OpenAI Models', 'chatbliss') => array(
                'gpt-5.4' => esc_html__('GPT-5.4 (Flagship Reasoning & Coding)', 'chatbliss'),
                'gpt-5.4-mini' => esc_html__('GPT-5.4 Mini (Fast, 400K Context)', 'chatbliss'),
                'gpt-5.4-nano' => esc_html__('GPT-5.4 Nano (Fastest & Cheapest)', 'chatbliss'),
                'gpt-5.3-chat-latest' => esc_html__('GPT-5.3 Chat (Conversational)', 'chatbliss'),
                'gpt-5.2' => esc_html__('GPT-5.2 (Best General-Purpose & Agentic Model)', 'chatbliss'),
                'gpt-5.1-chat-latest' => esc_html__('GPT-5.1 Chat Latest (Recommended)', 'chatbliss'),
                'gpt-5.1-2025-11-13' => esc_html__('GPT-5.1 (Flagship for Coding & Agentic Tasks)', 'chatbliss'),
                'gpt-5' => esc_html__('GPT-5 (Flagship for Coding, Reasoning & Agents)', 'chatbliss'),
                'gpt-5-mini' => esc_html__('GPT-5 Mini (Fast and Lightweight)', 'chatbliss'),
                'gpt-5-nano' => esc_html__('GPT-5 Nano (Fastest & Cheapest for Summarization/Classification)', 'chatbliss'),
            ),
        );

        // Retrieve the currently selected model from saved options
        $selected_model = isset($this->options['model']) ? esc_attr($this->options['model']) : 'gpt-5.1-chat-latest';

        // Begin the select dropdown
        echo '<select id="model" name="model">';

        // Iterate over groups of models
        foreach ($models as $group_label => $group_models) {
            echo '<optgroup label="' . esc_attr($group_label) . '">';

            foreach ($group_models as $model_value => $model_label) {
                echo '<option value="' . esc_attr($model_value) . '" ' . selected($selected_model, $model_value, false) . '>' . esc_html($model_label) . '</option>';
            }

            echo '</optgroup>';
        }

        echo '</select>';

        // Add a note for OpenRouter
        echo '<p class="description" id="openrouter-model-note" style="display:none; color: #d63638; font-weight: 500;">';
        echo '<span class="dashicons dashicons-info" style="font-size: 16px; vertical-align: middle;"></span> ';
        echo esc_html__('After entering your OpenRouter API key above, click the button below to load available models.', 'chatbliss');
        echo '</p>';

        // API Key Status Messages (hidden by default, shown by JS based on selected model)
        $has_openai_key = !empty($this->options['api_key']);
        $has_claude_key = !empty($this->options['claude_api_key']);
        $has_xai_key = !empty($this->options['xai_api_key']);
        $has_deepseek_key = !empty($this->options['deepseek_api_key']);
        $has_gemini_key = !empty($this->options['gemini_api_key']);
        $has_openrouter_key = !empty($this->options['openrouter_api_key']);

        // OpenAI/GPT models
        echo '<p class="chatbliss-api-status" data-provider="openai" style="display:none;">';
        if ($has_openai_key) {
            echo '<span style="color: #00a32a;">✓ ' . esc_html__('API key for OpenAI detected', 'chatbliss') . '</span>';
        } else {
            echo '<span style="color: #d63638;">⚠ ' . esc_html__('No API key for OpenAI detected. Please enter API key in API Keys tab.', 'chatbliss') . '</span>';
        }
        echo '</p>';

        // Claude models
        echo '<p class="chatbliss-api-status" data-provider="claude" style="display:none;">';
        if ($has_claude_key) {
            echo '<span style="color: #00a32a;">✓ ' . esc_html__('API key for Anthropic (Claude) detected', 'chatbliss') . '</span>';
        } else {
            echo '<span style="color: #d63638;">⚠ ' . esc_html__('No API key for Anthropic (Claude) detected. Please enter API key in API Keys tab.', 'chatbliss') . '</span>';
        }
        echo '</p>';

        // X.AI models
        echo '<p class="chatbliss-api-status" data-provider="xai" style="display:none;">';
        if ($has_xai_key) {
            echo '<span style="color: #00a32a;">✓ ' . esc_html__('API key for X.AI (Grok) detected', 'chatbliss') . '</span>';
        } else {
            echo '<span style="color: #d63638;">⚠ ' . esc_html__('No API key for X.AI (Grok) detected. Please enter API key in API Keys tab.', 'chatbliss') . '</span>';
        }
        echo '</p>';

        // DeepSeek models
        echo '<p class="chatbliss-api-status" data-provider="deepseek" style="display:none;">';
        if ($has_deepseek_key) {
            echo '<span style="color: #00a32a;">✓ ' . esc_html__('API key for DeepSeek detected', 'chatbliss') . '</span>';
        } else {
            echo '<span style="color: #d63638;">⚠ ' . esc_html__('No API key for DeepSeek detected. Please enter API key in API Keys tab.', 'chatbliss') . '</span>';
        }
        echo '</p>';

        // Gemini models
        echo '<p class="chatbliss-api-status" data-provider="gemini" style="display:none;">';
        if ($has_gemini_key) {
            echo '<span style="color: #00a32a;">✓ ' . esc_html__('API key for Google Gemini detected', 'chatbliss') . '</span>';
        } else {
            echo '<span style="color: #d63638;">⚠ ' . esc_html__('No API key for Google Gemini detected. Please enter API key in API Keys tab.', 'chatbliss') . '</span>';
        }
        echo '</p>';

        // OpenRouter models
        echo '<p class="chatbliss-api-status" data-provider="openrouter" style="display:none;">';
        if ($has_openrouter_key) {
            echo '<span style="color: #00a32a;">✓ ' . esc_html__('API key for OpenRouter detected', 'chatbliss') . '</span>';
        } else {
            echo '<span style="color: #d63638;">⚠ ' . esc_html__('No API key for OpenRouter detected. Please enter API key in API Keys tab.', 'chatbliss') . '</span>';
        }
        echo '</p>';

        // ADD THESE HIDDEN FIELDS RIGHT HERE:
        $openrouter_model = isset($this->options['openrouter_selected_model']) ? esc_attr($this->options['openrouter_selected_model']) : '';
        $openrouter_model_name = isset($this->options['openrouter_selected_model_name']) ? esc_attr($this->options['openrouter_selected_model_name']) : '';

        echo '<input type="hidden" id="openrouter_selected_model" name="openrouter_selected_model" value="' . $openrouter_model . '" />';
        echo '<input type="hidden" id="openrouter_selected_model_name" name="openrouter_selected_model_name" value="' . $openrouter_model_name . '" />';
    }

    // Update your existing callback method
    public function enable_streaming_toggle_callback()
    {
        // Get value from options array, default to 'on'
        $enabled = isset($this->options['enable_streaming_toggle']) ? $this->options['enable_streaming_toggle'] : 'on';
        $checked = ($enabled === 'on') ? 'checked' : '';

        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="enable_streaming_toggle" name="enable_streaming_toggle" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';

        // Test button with better styling
        echo '<div style="margin-top: 15px;">';
        echo '<button type="button" id="chatbliss-test-streaming-btn" class="button button-secondary">';
        echo '<span class="dashicons dashicons-admin-tools" style="vertical-align: middle; margin-right: 5px;"></span>';
        echo esc_html__('Test Streaming Compatibility', 'chatbliss');
        echo '</button>';
        echo '<p id="chatbliss-test-streaming-result" style="margin-top:10px; font-weight: bold;"></p>';
        echo '</div>';
    }

    // Web Search toggle callback
    public function enable_web_search_toggle_callback()
    {
        // Get value from options array, default to 'off'
        $enabled = isset($this->options['enable_web_search']) ? $this->options['enable_web_search'] : 'off';
        $checked = ($enabled === 'on') ? 'checked' : '';

        // Get current model to determine if we should show/enable the toggle
        $current_model = isset($this->options['model']) ? $this->options['model'] : 'gpt-5.1-chat-latest';

        // Models that DON'T support web search (per OpenAI docs)
        // gpt-5 with minimal reasoning is handled at API level, gpt-4.1-nano doesn't support it
        $unsupported_models = array('gpt-4.1-nano');

        // Check if current model is an OpenAI model that supports web search
        $openai_models = array(
            'gpt-5.4',
            'gpt-5.4-mini',
            'gpt-5.4-nano',
            'gpt-5.3-chat-latest',
            'gpt-5.2',
            'gpt-5.1-chat-latest',
            'gpt-5.1-2025-11-13',
            'gpt-5',
            'gpt-5-mini',
            'gpt-5-nano'
        );

        $is_openai = in_array($current_model, $openai_models);
        $is_supported = $is_openai && !in_array($current_model, $unsupported_models);

        // Wrapper div with data attributes for JS to show/hide
        echo '<div id="web-search-toggle-wrapper" data-openai-models="' . esc_attr(implode(',', $openai_models)) . '" data-unsupported-models="' . esc_attr(implode(',', $unsupported_models)) . '"' . (!$is_supported ? ' style="display:none;"' : '') . '>';

        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="enable_web_search" name="enable_web_search" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';

        echo '</div>';

        // Message shown when non-OpenAI model is selected
        echo '<p id="web-search-unavailable-message" class="description" style="color: #666;' . ($is_supported ? ' display:none;' : '') . '">';
        echo '<span class="dashicons dashicons-info" style="font-size: 16px; vertical-align: middle; margin-right: 4px;"></span>';
        echo esc_html__('Web search is only available for OpenAI models.', 'chatbliss');
        echo '</p>';
    }

    // AJAX handler to fetch OpenRouter models
    public function fetch_openrouter_models()
    {
        check_ajax_referer('chatbliss_fetch_openrouter_models', 'nonce');

        $api_key = isset($_POST['api_key']) ? sanitize_text_field($_POST['api_key']) : '';

        if (empty($api_key)) {
            wp_send_json_error(array('message' => 'API key is required'));
        }

        $response = wp_remote_get('https://openrouter.ai/api/v1/models', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json',
            ),
            'timeout' => 15,
        ));

        if (is_wp_error($response)) {
            wp_send_json_error(array('message' => $response->get_error_message()));
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (isset($data['data']) && is_array($data['data'])) {
            // Format the models for the frontend
            $models = array_map(function ($model) {
                return array(
                    'id' => $model['id'],
                    'name' => $model['name'] ?? $model['id'],
                    'description' => $model['description'] ?? '',
                    'context_length' => $model['context_length'] ?? 0,
                    'pricing' => array(
                        'prompt' => $model['pricing']['prompt'] ?? 0,
                        'completion' => $model['pricing']['completion'] ?? 0,
                    ),
                );
            }, $data['data']);

            wp_send_json_success(array('models' => $models));
        } else {
            wp_send_json_error(array('message' => 'Invalid response from OpenRouter'));
        }
    }

    // Callback function for embedding model selection
    public function embedding_model_callback()
    {
        $models = array(
            esc_html__('OpenAI Embeddings', 'chatbliss') => array(
                'text-embedding-3-small' => esc_html__('TE3 Small (1536, Efficient)', 'chatbliss'),
                'text-embedding-ada-002' => esc_html__('Ada 2 (1536, Recommended)', 'chatbliss'),
                'text-embedding-3-large' => esc_html__('TE3 Large (3072, Powerful)', 'chatbliss'),
            ),
            esc_html__('Voyage AI Embeddings', 'chatbliss') => array(
                'voyage-3-large' => esc_html__('Voyage-3 Large (2048, Most Capable)', 'chatbliss'),
            ),
            esc_html__('Google Gemini Embeddings', 'chatbliss') => array(
                'gemini-embedding-001' => esc_html__('Gemini Embedding (1536, Stable)', 'chatbliss'),
            )
        );
        $selected_model = isset($this->options['embedding_model']) ? esc_attr($this->options['embedding_model']) : 'text-embedding-ada-002';
        echo '<select id="embedding_model" name="embedding_model">';
        foreach ($models as $group_label => $group_models) {
            echo '<optgroup label="' . esc_attr($group_label) . '">';
            foreach ($group_models as $model_value => $model_label) {
                echo '<option value="' . esc_attr($model_value) . '" ' . selected($selected_model, $model_value, false) . '>' . esc_html($model_label) . '</option>';
            }
            echo '</optgroup>';
        }
        echo '</select>';

        // API Key Status Messages for Embedding Models
        $has_openai_key = !empty($this->options['api_key']);
        $has_voyage_key = !empty($this->options['voyage_api_key']);
        $has_gemini_key = !empty($this->options['gemini_api_key']);

        // OpenAI Embeddings
        echo '<p class="chatbliss-embedding-api-status" data-provider="openai" style="display:none;">';
        if ($has_openai_key) {
            echo '<span style="color: #00a32a;">✓ ' . esc_html__('API key for OpenAI detected', 'chatbliss') . '</span>';
        } else {
            echo '<span style="color: #d63638;">⚠ ' . esc_html__('No API key for OpenAI detected. Please enter API key in API Keys tab.', 'chatbliss') . '</span>';
        }
        echo '</p>';

        // Voyage AI Embeddings
        echo '<p class="chatbliss-embedding-api-status" data-provider="voyage" style="display:none;">';
        if ($has_voyage_key) {
            echo '<span style="color: #00a32a;">✓ ' . esc_html__('API key for Voyage AI detected', 'chatbliss') . '</span>';
        } else {
            echo '<span style="color: #d63638;">⚠ ' . esc_html__('No API key for Voyage AI detected. Please enter API key in API Keys tab.', 'chatbliss') . '</span>';
        }
        echo '</p>';

        // Gemini Embeddings
        echo '<p class="chatbliss-embedding-api-status" data-provider="gemini" style="display:none;">';
        if ($has_gemini_key) {
            echo '<span style="color: #00a32a;">✓ ' . esc_html__('API key for Google Gemini detected', 'chatbliss') . '</span>';
        } else {
            echo '<span style="color: #d63638;">⚠ ' . esc_html__('No API key for Google Gemini detected. Please enter API key in API Keys tab.', 'chatbliss') . '</span>';
        }
        echo '</p>';

    }


    public function chatbliss_top_bar_title_callback()
    {
        // Retrieve the current value of the top bar title from saved options
        $top_bar_title = isset($this->options['top_bar_title']) ? esc_attr($this->options['top_bar_title']) : '';

        // Render the input field
        echo '<input type="text" id="top_bar_title" name="top_bar_title" value="' . $top_bar_title . '" />';
    }
    public function chatbliss_ai_agent_text_callback()
    {
        // Retrieve the current value of the AI agent text from saved options
        $ai_agent_text = isset($this->options['ai_agent_text']) ? esc_attr($this->options['ai_agent_text']) : '';
        // Render the input field
        echo '<input type="text" id="ai_agent_text" name="ai_agent_text" value="' . $ai_agent_text . '" />';
    }


    public function enable_email_block_callback()
    {
        // Load full plugin options array
        $all_options = get_option('chatbliss_options', []);

        // Get the value, default to 'off'
        $enable_email_block = isset($all_options['enable_email_block']) ? $all_options['enable_email_block'] : 'off';

        // Check if it's 'on'
        $checked = ($enable_email_block === 'on') ? 'checked' : '';

        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="enable_email_block" name="enable_email_block" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';
    }

    public function email_blocker_header_content_callback()
    {
        // Load the entire 'chatbliss_options' array
        $all_options = get_option('chatbliss_options', []);

        // Retrieve the saved content or default to empty
        $content = isset($all_options['email_blocker_header_content'])
            ? $all_options['email_blocker_header_content']
            : '';

        // Render the textarea - IMPORTANT: name should be just "email_blocker_header_content"
        echo '<textarea
            id="email_blocker_header_content"
            name="email_blocker_header_content"
            rows="5"
            cols="70"
            data-setting="email_blocker_header_content"
          >' . esc_textarea($content) . '</textarea>';
    }

    public function email_blocker_button_text_callback()
    {
        // Load the entire 'chatbliss_options' array
        $all_options = get_option('chatbliss_options', []);

        // Retrieve the saved button text or default to empty
        $button_text = isset($all_options['email_blocker_button_text'])
            ? $all_options['email_blocker_button_text']
            : '';

        // Use esc_attr to safely render the existing text
        echo '<input type="text" id="email_blocker_button_text" name="email_blocker_button_text" value="' . esc_attr($button_text) . '" style="width: 300px;" />';
    }

    //Enable name field callback
    public function enable_name_field_callback()
    {
        // Load full plugin options array
        $all_options = get_option('chatbliss_options', []);
        // Get the value, default to 'off'
        $enable_name_field = isset($all_options['enable_name_field']) ? $all_options['enable_name_field'] : 'off';
        // Check if it's 'on'
        $checked = ($enable_name_field === 'on') ? 'checked' : '';
        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="enable_name_field" name="enable_name_field" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';
    }
    //Name field placeholder callback
    public function name_field_placeholder_callback()
    {
        $all_options = get_option('chatbliss_options', []);
        $placeholder = isset($all_options['name_field_placeholder'])
            ? $all_options['name_field_placeholder']
            : esc_html__('Enter your name', 'chatbliss');

        echo '<input type="text" id="name_field_placeholder" name="name_field_placeholder" value="' . esc_attr($placeholder) . '" style="width: 300px;" />';
    }



    public function chatbliss_intro_message_callback()
    {
        // Load the entire 'chatbliss_options' array
        $all_options = get_option('chatbliss_options', []);
        // Retrieve the saved intro message or use the default
        $default_message = __('Hello! How can I assist you today?', 'chatbliss');
        $saved_message = isset($all_options['intro_message']) ? $all_options['intro_message'] : $default_message;
        // Output the textarea with the saved value without escaping HTML
        ?>
        <textarea id="intro_message" name="intro_message" rows="5" cols="50"><?php echo $saved_message; ?></textarea>
        <p class="description" style="margin-top: 8px;">
            <?php esc_html_e('Use {visitor_name} to personalize greetings when lead capture is enabled.', 'chatbliss'); ?><br>
            <code
                style="font-size: 12px;"><?php esc_html_e('Example: Hello {visitor_name}! How can I help you today?', 'chatbliss'); ?></code>
        </p>
        <?php
    }

    public function chatbliss_input_copy_callback()
    {
        // Load the entire 'chatbliss_options' array
        $all_options = get_option('chatbliss_options', []);

        // Retrieve the saved input copy or use the default value
        $default_copy = __('How can I assist?', 'chatbliss');
        $input_copy = isset($all_options['input_copy']) ? $all_options['input_copy'] : $default_copy;

        // Output the input field with the saved value
        printf(
            '<input type="text" id="input_copy" name="input_copy" value="%s" placeholder="%s" />',
            esc_attr($input_copy),
            esc_attr__('How can I assist?', 'chatbliss')
        );
    }


    public function chatbliss_append_to_body_callback()
    {
        // Fetch fresh options to ensure we have the latest saved values
        $options = get_option('chatbliss_options', array());

        // Get value from options array, default to 'off'
        $append_to_body = isset($options['append_to_body']) ? $options['append_to_body'] : 'off';
        $checked = ($append_to_body === 'on') ? 'checked' : '';

        // Get post type visibility settings
        $visibility_mode = isset($options['post_type_visibility_mode']) ? $options['post_type_visibility_mode'] : 'all';
        $visibility_list = isset($options['post_type_visibility_list']) ? $options['post_type_visibility_list'] : array();
        if (!is_array($visibility_list)) {
            $visibility_list = array();
        }

        echo '<div class="chatbliss-autosave-section">';

        // Main toggle
        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="append_to_body" name="append_to_body" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';

        // Post Type Visibility Options (only visible when auto-display is ON)
        $display_style = ($append_to_body === 'on') ? '' : 'display: none;';
        echo '<div id="post-type-visibility-options" class="chatbliss-sub-options" style="' . esc_attr($display_style) . '">';

        echo '<div class="chatbliss-post-type-visibility-header">';
        echo '<h4>' . esc_html__('Post Type Visibility', 'chatbliss') . '</h4>';
        echo '</div>';

        // Mode selector (radio buttons)
        echo '<div class="chatbliss-visibility-mode">';

        echo '<label class="chatbliss-radio-label">';
        echo '<input type="radio" name="post_type_visibility_mode" value="all" ' . checked($visibility_mode, 'all', false) . ' />';
        echo '<span>' . esc_html__('Show on all post types', 'chatbliss') . '</span>';
        echo '</label>';

        echo '<label class="chatbliss-radio-label">';
        echo '<input type="radio" name="post_type_visibility_mode" value="include" ' . checked($visibility_mode, 'include', false) . ' />';
        echo '<span>' . esc_html__('Only show on selected post types', 'chatbliss') . '</span>';
        echo '</label>';

        echo '<label class="chatbliss-radio-label">';
        echo '<input type="radio" name="post_type_visibility_mode" value="exclude" ' . checked($visibility_mode, 'exclude', false) . ' />';
        echo '<span>' . esc_html__('Hide on selected post types', 'chatbliss') . '</span>';
        echo '</label>';

        echo '</div>';

        // Post type checkboxes (only visible when mode is include or exclude)
        $list_display = ($visibility_mode !== 'all') ? '' : 'display: none;';
        echo '<div id="post-type-list" class="chatbliss-post-type-list" style="' . esc_attr($list_display) . '">';

        // Get all public post types
        $post_types = get_post_types(array('public' => true), 'objects');

        foreach ($post_types as $post_type) {
            // Skip attachments
            if ($post_type->name === 'attachment') {
                continue;
            }

            $is_checked = in_array($post_type->name, $visibility_list) ? 'checked' : '';

            echo '<label class="chatbliss-checkbox-label">';
            echo '<input type="checkbox" name="post_type_visibility_list[]" value="' . esc_attr($post_type->name) . '" ' . $is_checked . ' />';
            echo '<span>' . esc_html($post_type->label) . '</span>';
            echo '</label>';
        }

        echo '</div>'; // End post-type-list
        echo '</div>'; // End post-type-visibility-options
        echo '</div>'; // End chatbliss-autosave-section
    }

    public function chatbliss_contextual_awareness_callback()
    {
        // Get value from options array, default to 'off'
        $contextual_awareness = isset($this->options['contextual_awareness_toggle']) ? $this->options['contextual_awareness_toggle'] : 'off';
        $checked = ($contextual_awareness === 'on') ? 'checked' : '';
        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="contextual_awareness_toggle" name="contextual_awareness_toggle" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';
    }

    public function chatbliss_citation_links_toggle_callback()
    {
        // Get value from options array, default to 'on' (enabled by default)
        $citation_links = isset($this->options['citation_links_toggle']) ? $this->options['citation_links_toggle'] : 'on';
        $checked = ($citation_links === 'on') ? 'checked' : '';
        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="citation_links_toggle" name="citation_links_toggle" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';
    }

    public function chatbliss_privacy_toggle_callback()
    {
        // Load from chatbliss_options array
        $options = get_option('chatbliss_options', []);

        // Get privacy toggle value with fallback
        $privacy_toggle = isset($options['privacy_toggle']) ? $options['privacy_toggle'] : 'off';
        $checked = ($privacy_toggle === 'on') ? 'checked' : '';

        // Get privacy text with fallback
        $privacy_text = isset($options['privacy_text'])
            ? $options['privacy_text']
            : __('By chatting, you agree to our <a href="https://example.com/privacy-policy" target="_blank">privacy policy</a>.', 'chatbliss');

        // Output the toggle switch
        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="privacy_toggle" name="privacy_toggle" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';

        // Output the custom text input field
        echo sprintf(
            '<textarea id="privacy_text" name="privacy_text" rows="5" cols="50" class="regular-text">%s</textarea>',
            esc_textarea($privacy_text)
        );
    }


    public function chatbliss_complianz_toggle_callback()
    {
        // Load from chatbliss_options array
        $options = get_option('chatbliss_options', []);

        // Get complianz toggle value with fallback
        $complianz_toggle = isset($options['complianz_toggle']) ? $options['complianz_toggle'] : 'off';
        $checked = ($complianz_toggle === 'on') ? 'checked' : '';

        // Output the toggle switch
        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="complianz_toggle" name="complianz_toggle" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';
    }

    public function chatbliss_link_target_toggle_callback()
    {
        // Load from chatbliss_options array
        $options = get_option('chatbliss_options', []);

        // Get link target toggle value with fallback
        $link_target_toggle = isset($options['link_target_toggle']) ? $options['link_target_toggle'] : 'off';
        $checked = ($link_target_toggle === 'on') ? 'checked' : '';

        // Output the toggle switch
        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="link_target_toggle" name="link_target_toggle" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';
    }

    public function chatbliss_chat_persistence_toggle_callback()
    {
        // Load from chatbliss_options array
        $options = get_option('chatbliss_options', []);

        // Get chat persistence toggle value with fallback
        $chat_persistence_toggle = isset($options['chat_persistence_toggle']) ? $options['chat_persistence_toggle'] : 'off';
        $checked = ($chat_persistence_toggle === 'on') ? 'checked' : '';

        // Output the toggle switch
        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="chat_persistence_toggle" name="chat_persistence_toggle" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';
    }

    public function chatbliss_popular_question_1_callback()
    {
        // Load the full plugin options array
        $all_options = get_option('chatbliss_options', []);

        // Retrieve the specific option for popular_question_1
        $popular_question_1 = isset($all_options['popular_question_1']) ? $all_options['popular_question_1'] : '';

        // Render the input field
        printf(
            '<input type="text" id="popular_question_1" name="popular_question_1" value="%s" placeholder="%s" class="regular-text" />',
            esc_attr($popular_question_1),
            esc_attr__('Enter Quick Question 1', 'chatbliss')
        );
    }


    public function chatbliss_popular_question_2_callback()
    {
        // Load the full plugin options array
        $all_options = get_option('chatbliss_options', []);

        // Retrieve the specific option for popular_question_2
        $popular_question_2 = isset($all_options['popular_question_2']) ? $all_options['popular_question_2'] : '';

        // Render the input field
        printf(
            '<input type="text" id="popular_question_2" name="popular_question_2" value="%s" placeholder="%s" class="regular-text" />',
            esc_attr($popular_question_2),
            esc_attr__('Enter Quick Question 2', 'chatbliss')
        );
    }


    public function chatbliss_popular_question_3_callback()
    {
        // Load the full plugin options array
        $all_options = get_option('chatbliss_options', []);

        // Retrieve the specific option for popular_question_3
        $popular_question_3 = isset($all_options['popular_question_3']) ? $all_options['popular_question_3'] : '';

        // Render the input field
        printf(
            '<input type="text" id="popular_question_3" name="popular_question_3" value="%s" placeholder="%s" class="regular-text" />',
            esc_attr($popular_question_3),
            esc_attr(__('Enter Quick Question 3', 'chatbliss'))
        );
    }

    public function chatbliss_additional_popular_questions_callback()
    {
        $options = get_option('chatbliss_options', []);
        $additional_questions = isset($options['additional_popular_questions'])
            ? $options['additional_popular_questions']
            : get_option('additional_popular_questions', array());

        echo '<div id="chatbliss-additional-questions-container">';
        if (!empty($additional_questions)) {
            foreach ($additional_questions as $index => $question) {
                printf(
                    '<div class="chatbliss-question-row">
                    <input type="text" name="additional_popular_questions[]"
                           value="%s"
                           placeholder="%s"
                           class="regular-text chatbliss-question-input"
                           data-question-index="%d" />
                    <button type="button" class="button chatbliss-remove-question"
                            aria-label="%s">%s</button>
                </div>',
                    esc_attr($question),
                    esc_attr(sprintf(__('Enter Additional Quick Question %d', 'chatbliss'), $index + 4)),
                    $index,
                    esc_attr(__('Remove question', 'chatbliss')),
                    esc_html__('Remove', 'chatbliss')
                );
            }
        } else {
            printf(
                '<div class="chatbliss-question-row">
                <input type="text" name="additional_popular_questions[]"
                       value=""
                       placeholder="%s"
                       class="regular-text chatbliss-question-input"
                       data-question-index="0" />
                <button type="button" class="button chatbliss-remove-question"
                        aria-label="%s">%s</button>
            </div>',
                esc_attr(__('Enter Additional Quick Question 4', 'chatbliss')),
                esc_attr(__('Remove question', 'chatbliss')),
                esc_html__('Remove', 'chatbliss')
            );
        }
        echo '</div>';
        printf(
            '<button type="button" class="button chatbliss-add-question" aria-label="%s">%s</button>',
            esc_attr(__('Add question', 'chatbliss')),
            esc_html__('Add Question', 'chatbliss')
        );
    }

    public function chatbliss_brave_api_key_callback()
    {
        $brave_api_key = isset($this->options['brave_api_key']) ? esc_attr($this->options['brave_api_key']) : '';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="api-key-wrapper">';
        echo sprintf(
            '<input type="text" id="brave_api_key" name="brave_api_key" value="%s" class="regular-text chatbliss-autosave-field chatbliss-api-key-field" autocomplete="new-password" data-lpignore="true" data-form-type="other" data-nonce="%s" />',
            $brave_api_key,
            $nonce
        );
        echo '<button type="button" id="toggleBraveApiKeyVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '</div>';
        echo '<p class="description">' . __('Required for Brave Search integration. Get your API key from Brave Search API.', 'chatbliss') . '</p>';
    }

    public function chatbliss_brave_image_count_callback()
    {
        $brave_image_count = isset($this->options['brave_image_count'])
            ? intval($this->options['brave_image_count'])
            : 4;
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="chatbliss-field-wrapper">';
        echo sprintf(
            '<input type="number" id="brave_image_count" name="brave_image_count"
               value="%d" min="1" max="6" class="small-text chatbliss-autosave-field" data-nonce="%s" />',
            $brave_image_count,
            $nonce
        );
        echo '</div>';
        echo '<p class="description">' . __('Select the number of images to return (1-6).', 'chatbliss') . '</p>';
    }

    public function chatbliss_brave_safe_search_callback()
    {
        $brave_safe_search = isset($this->options['brave_safe_search'])
            ? esc_attr($this->options['brave_safe_search'])
            : 'strict';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="chatbliss-field-wrapper">';
        echo '<select id="brave_safe_search" name="brave_safe_search" class="chatbliss-autosave-field" data-nonce="' . $nonce . '">';
        echo sprintf(
            '<option value="strict" %s>%s</option>',
            selected($brave_safe_search, 'strict', false),
            __('Strict', 'chatbliss')
        );
        echo sprintf(
            '<option value="off" %s>%s</option>',
            selected($brave_safe_search, 'off', false),
            __('Off', 'chatbliss')
        );
        echo '</select>';
        echo '</div>';
        echo '<p class="description">' .
            esc_html__('Set the Safe Search level for image searches. Brave Search only supports "Strict" and "Off" options.', 'chatbliss') .
            '</p>';
    }

    public function chatbliss_brave_news_count_callback()
    {
        $brave_news_count = isset($this->options['brave_news_count'])
            ? intval($this->options['brave_news_count'])
            : 3;
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="chatbliss-field-wrapper">';
        echo sprintf(
            '<input type="number" id="brave_news_count" name="brave_news_count"
               value="%d" min="1" max="10" class="small-text chatbliss-autosave-field" data-nonce="%s" />',
            $brave_news_count,
            $nonce
        );
        echo '</div>';
        echo '<p class="description">' . esc_html__('Select the number of news articles to retrieve (1-10).', 'chatbliss') . '</p>';
    }

    public function chatbliss_brave_country_callback()
    {
        $brave_country = isset($this->options['brave_country'])
            ? esc_attr($this->options['brave_country'])
            : 'us';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="chatbliss-field-wrapper">';
        echo sprintf(
            '<input type="text" id="brave_country" name="brave_country"
               value="%s" maxlength="2" class="small-text chatbliss-autosave-field" data-nonce="%s" />',
            $brave_country,
            $nonce
        );
        echo '</div>';
        echo '<p class="description">' . esc_html__('Enter the country code (e.g., "us" for United States).', 'chatbliss') . '</p>';
    }

    public function chatbliss_brave_language_callback()
    {
        $brave_language = isset($this->options['brave_language'])
            ? esc_attr($this->options['brave_language'])
            : 'en';
        $nonce = wp_create_nonce('chatbliss_autosave_nonce');

        echo '<div class="chatbliss-field-wrapper">';
        echo sprintf(
            '<input type="text" id="brave_language" name="brave_language"
               value="%s" maxlength="2" class="small-text chatbliss-autosave-field" data-nonce="%s" />',
            $brave_language,
            $nonce
        );
        echo '</div>';
        echo '<p class="description">' . esc_html__('Enter the language code (e.g., "en" for English).', 'chatbliss') . '</p>';
    }





    // Section Callback
    public function chatbliss_pdf_intent_section_callback()
    {
        echo '<p>' . esc_html__('Configure the intent settings for the Chat with PDF feature.', 'chatbliss') . '</p>';
    }

    public function chatbliss_chat_toolbar_toggle_callback()
    {
        // Get chat toolbar toggle value with fallback
        $chat_toolbar_toggle = isset($this->options['chat_toolbar_toggle']) ? $this->options['chat_toolbar_toggle'] : 'off';
        $checked = ($chat_toolbar_toggle === 'on') ? 'checked' : '';

        // Output the toggle switch
        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="chat_toolbar_toggle" name="chat_toolbar_toggle" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';

        echo '<p class="description">' . esc_html__('Enable to display the chat toolbar, adding two icons below the chatbot input field for uploading PDF and Word documents (default is hidden).', 'chatbliss') . '</p>';
    }

    /**
     * Callback for PDF upload button toggle setting
     */
    public function chatbliss_show_pdf_upload_button_callback()
    {
        // Get toggle value with fallback
        $show_pdf_button = isset($this->options['show_pdf_upload_button']) ? $this->options['show_pdf_upload_button'] : 'on';
        $checked = ($show_pdf_button === 'on') ? 'checked' : '';

        // Output the toggle switch
        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="show_pdf_upload_button" name="show_pdf_upload_button" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';

        echo '<p class="description">' . esc_html__('Enable to show the PDF upload button in the chatbot toolbar. Disable to hide it.', 'chatbliss') . '</p>';
    }

    /**
     * Callback for Word upload button toggle setting
     */
    public function chatbliss_show_word_upload_button_callback()
    {
        // Get toggle value with fallback
        $show_word_button = isset($this->options['show_word_upload_button']) ? $this->options['show_word_upload_button'] : 'on';
        $checked = ($show_word_button === 'on') ? 'checked' : '';

        // Output the toggle switch
        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="show_word_upload_button" name="show_word_upload_button" value="on" %s />',
            esc_attr($checked)
        );
        echo '<span class="slider"></span>';
        echo '</label>';

        echo '<p class="description">' . esc_html__('Enable to show the Word document upload button in the chatbot toolbar. Disable to hide it.', 'chatbliss') . '</p>';
    }

    public function chatbliss_pdf_intent_trigger_text_callback()
    {
        $default_text = __("Please provide the URL to the PDF you'd like to discuss.", 'chatbliss');

        echo sprintf(
            '<textarea id="pdf_intent_trigger_text"
                  name="pdf_intent_trigger_text"
                  rows="3"
                  cols="50"
                  placeholder="%s">%s</textarea>',
            esc_attr__('Enter trigger text', 'chatbliss'),
            isset($this->options['pdf_intent_trigger_text'])
            ? esc_textarea($this->options['pdf_intent_trigger_text'])
            : esc_textarea($default_text)
        );
        echo '<p class="description">' . esc_html__('Text displayed when the intent is triggered.', 'chatbliss') . '</p>';
    }

    public function chatbliss_pdf_intent_success_text_callback()
    {
        $default_text = __("I've processed the PDF. What questions do you have about it?", 'chatbliss');

        echo sprintf(
            '<textarea id="pdf_intent_success_text"
                  name="pdf_intent_success_text"
                  rows="3"
                  cols="50"
                  placeholder="%s">%s</textarea>',
            esc_attr__('Enter success text', 'chatbliss'),
            isset($this->options['pdf_intent_success_text'])
            ? esc_textarea($this->options['pdf_intent_success_text'])
            : esc_textarea($default_text)
        );
        echo '<p class="description">' . esc_html__('Text displayed when the intent is successful.', 'chatbliss') . '</p>';
    }

    public function chatbliss_pdf_intent_error_text_callback()
    {
        $default_text = __("Sorry, I couldn't process the PDF. Please ensure it's a valid file.", 'chatbliss');

        echo sprintf(
            '<textarea id="pdf_intent_error_text"
                  name="pdf_intent_error_text"
                  rows="3"
                  cols="50"
                  placeholder="%s">%s</textarea>',
            esc_attr__('Enter error text', 'chatbliss'),
            isset($this->options['pdf_intent_error_text'])
            ? esc_textarea($this->options['pdf_intent_error_text'])
            : esc_textarea($default_text)
        );
        echo '<p class="description">' . esc_html__('Text displayed when an error occurs during the intent.', 'chatbliss') . '</p>';
    }

    public function chatbliss_pdf_max_pages_callback()
    {
        $max_pages = isset($this->options['pdf_max_pages']) ? intval($this->options['pdf_max_pages']) : 69;

        echo sprintf(
            '<input type="range"
               id="pdf_max_pages"
               name="pdf_max_pages"
               min="1"
               max="69"
               value="%d"
               class="range-slider" />',
            esc_attr($max_pages)
        );
        echo '<span id="pdf_max_pages_output">' . esc_html($max_pages) . '</span>';
        echo '<p class="description">' . esc_html__('Set the maximum number of document pages users can upload for processing. (1-69 pages)', 'chatbliss') . '</p>';
    }

    public function chatbliss_live_agent_status_callback()
    {
        // Always get fresh options instead of using cached $this->options
        $fresh_options = get_option('chatbliss_options');
        $status = isset($fresh_options['live_agent_status']) ? $fresh_options['live_agent_status'] : 'off';

        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="live_agent_status" name="live_agent_status" value="on" %s />',
            checked($status, 'on', false)
        );
        echo '<span class="slider"></span>';
        echo '</label>';
        echo '<label for="live_agent_status" class="chatbliss-status-label">';
        echo '<span class="status-text">' . ($status === 'on' ? esc_html__('Online', 'chatbliss') : esc_html__('Offline', 'chatbliss')) . '</span>';
        echo '</label>';
    }

    public function chatbliss_live_agent_away_message_callback()
    {
        $message = isset($this->options['live_agent_away_message'])
            ? $this->options['live_agent_away_message']
            : __('Sorry, live agents are currently unavailable. I can continue helping you as an AI assistant.', 'chatbliss');

        printf(
            '<textarea id="live_agent_away_message" name="live_agent_away_message" rows="3" cols="50">%s</textarea>',
            esc_textarea($message)
        );
        echo '<p class="description">' . esc_html__('Message shown when live agents are offline.', 'chatbliss') . '</p>';
    }

    public function chatbliss_live_agent_notification_message_callback()
    {
        $message = isset($this->options['live_agent_notification_message'])
            ? $this->options['live_agent_notification_message']
            : __('Live agent has been notified.', 'chatbliss');

        printf(
            '<textarea id="live_agent_notification_message" name="live_agent_notification_message" rows="3" cols="50">%s</textarea>',
            esc_textarea($message)
        );
        echo '<p class="description">' . esc_html__('Message shown when live transfer activated.', 'chatbliss') . '</p>';
    }

    public function chatbliss_live_agent_webhook_url_callback()
    {
        $webhook_url = isset($this->options['live_agent_webhook_url'])
            ? esc_url($this->options['live_agent_webhook_url'])
            : esc_url(get_option('live_agent_webhook_url', ''));

        printf(
            '<input type="password" id="live_agent_webhook_url" name="live_agent_webhook_url" value="%s" class="regular-text" />',
            $webhook_url
        );
        echo '<button type="button" id="toggleWebhookUrlVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Enter your Slack webhook URL for live agent notifications.', 'chatbliss') . '</p>';
    }

    public function chatbliss_live_agent_secret_key_callback()
    {
        printf(
            '<input type="password" id="live_agent_secret_key" name="live_agent_secret_key" value="%s" class="regular-text" />',
            isset($this->options['live_agent_secret_key']) ? esc_attr($this->options['live_agent_secret_key']) : ''
        );
        echo '<button type="button" id="toggleSecretKeyVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Secret key for validating Slack requests. Keep this secure.', 'chatbliss') . '</p>';
    }

    public function chatbliss_live_agent_bot_token_callback()
    {
        printf(
            '<input type="password" id="live_agent_bot_token" name="live_agent_bot_token" value="%s" class="regular-text" />',
            isset($this->options['live_agent_bot_token']) ? esc_attr($this->options['live_agent_bot_token']) : ''
        );
        echo '<button type="button" id="toggleBotTokenVisibility">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Your Slack Bot OAuth Token (starts with xoxb-). Keep this secure.', 'chatbliss') . '</p>';
    }

    public function chatbliss_live_agent_user_ids_callback()
    {
        $user_ids = isset($this->options['live_agent_user_ids'])
            ? esc_textarea($this->options['live_agent_user_ids'])
            : '';

        printf(
            '<textarea id="live_agent_user_ids" name="live_agent_user_ids" rows="4" class="large-text">%s</textarea>',
            $user_ids
        );
        echo '<p class="description">' . esc_html__('Enter Slack User IDs of agents who should be automatically invited to chat channels (one per line). Find user IDs in Slack profiles under "More" → "Copy member ID". Example: U1234567890', 'chatbliss') . '</p>';
    }

    /**
     * Telegram Integration Callbacks
     */
    public function chatbliss_telegram_section_callback()
    {
        echo '<p>' . esc_html__('Configure Telegram integration for live agent support.', 'chatbliss') . '</p>';
    }

    public function chatbliss_telegram_status_callback()
    {
        $fresh_options = get_option('chatbliss_options');
        $status = isset($fresh_options['telegram_status']) ? $fresh_options['telegram_status'] : 'off';

        echo '<label class="toggle-switch">';
        echo sprintf(
            '<input type="checkbox" id="telegram_status" name="telegram_status" value="on" %s />',
            checked($status, 'on', false)
        );
        echo '<span class="slider"></span>';
        echo '</label>';
        echo '<label for="telegram_status" class="chatbliss-status-label">';
        echo '<span class="status-text">' . ($status === 'on' ? esc_html__('Online', 'chatbliss') : esc_html__('Offline', 'chatbliss')) . '</span>';
        echo '</label>';
    }

    public function chatbliss_telegram_notification_message_callback()
    {
        $message = isset($this->options['telegram_notification_message'])
            ? $this->options['telegram_notification_message']
            : __("I've notified a support agent. Please allow a moment for them to respond.", 'chatbliss');

        printf(
            '<textarea id="telegram_notification_message" name="telegram_notification_message" rows="3" cols="50">%s</textarea>',
            esc_textarea($message)
        );
        echo '<p class="description">' . esc_html__('Message shown when live transfer activated.', 'chatbliss') . '</p>';
    }

    public function chatbliss_telegram_away_message_callback()
    {
        $message = isset($this->options['telegram_away_message'])
            ? $this->options['telegram_away_message']
            : __('Sorry, live agents are currently unavailable. I can continue helping you as an AI assistant.', 'chatbliss');

        printf(
            '<textarea id="telegram_away_message" name="telegram_away_message" rows="3" cols="50">%s</textarea>',
            esc_textarea($message)
        );
        echo '<p class="description">' . esc_html__('Message shown when live agents are offline.', 'chatbliss') . '</p>';
    }

    public function chatbliss_telegram_bot_token_callback()
    {
        printf(
            '<input type="password" id="telegram_bot_token" name="telegram_bot_token" value="%s" class="regular-text" />',
            isset($this->options['telegram_bot_token']) ? esc_attr($this->options['telegram_bot_token']) : ''
        );
        echo '<button type="button" class="button button-secondary" onclick="var f=document.getElementById(\'telegram_bot_token\'); if(f.type===\'password\'){f.type=\'text\';this.textContent=\'' . esc_js(__('Hide', 'chatbliss')) . '\';}else{f.type=\'password\';this.textContent=\'' . esc_js(__('Show', 'chatbliss')) . '\';}">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Your Telegram Bot Token from @BotFather (e.g., 123456789:ABCdefGhIJKlmNoPQRsTUVwxyZ).', 'chatbliss') . '</p>';
    }

    public function chatbliss_telegram_group_id_callback()
    {
        printf(
            '<input type="text" id="telegram_group_id" name="telegram_group_id" value="%s" class="regular-text" />',
            isset($this->options['telegram_group_id']) ? esc_attr($this->options['telegram_group_id']) : ''
        );
        echo '<p class="description">' . esc_html__('Your Telegram supergroup ID (starts with -100). The group must have forum topics enabled.', 'chatbliss') . '</p>';
    }

    public function chatbliss_telegram_webhook_secret_callback()
    {
        $secret = isset($this->options['telegram_webhook_secret']) ? $this->options['telegram_webhook_secret'] : '';

        // Auto-generate secret if empty
        if (empty($secret)) {
            $secret = wp_generate_password(64, false, false);
            $options = get_option('chatbliss_options', []);
            $options['telegram_webhook_secret'] = $secret;
            update_option('chatbliss_options', $options);
            $this->options['telegram_webhook_secret'] = $secret;
        }

        printf(
            '<input type="password" id="telegram_webhook_secret" name="telegram_webhook_secret" value="%s" class="regular-text" />',
            esc_attr($secret)
        );
        echo '<button type="button" class="button button-secondary" onclick="var f=document.getElementById(\'telegram_webhook_secret\'); if(f.type===\'password\'){f.type=\'text\';this.textContent=\'' . esc_js(__('Hide', 'chatbliss')) . '\';}else{f.type=\'password\';this.textContent=\'' . esc_js(__('Show', 'chatbliss')) . '\';}">' . esc_html__('Show', 'chatbliss') . '</button>';
        echo '<p class="description">' . esc_html__('Secret token for webhook verification. Use this when setting up your Telegram webhook with the secret_token parameter.', 'chatbliss') . '</p>';
    }

    public function chatbliss_similarity_threshold_callback()
    {
        // Load from chatbliss_options array
        $options = get_option('chatbliss_options', []);

        // Get value from options array with default of 35
        $threshold = isset($options['similarity_threshold']) ? $options['similarity_threshold'] : 35;

        echo '<div class="slider-container">';
        echo sprintf(
            '<input type="range"
               id="similarity_threshold"
               name="similarity_threshold"
               min="20"
               max="85"
               step="1"
               value="%s"
               class="range-slider" />',
            esc_attr($threshold)
        );
        echo sprintf(
            '<span id="threshold_value" class="range-value">%s</span>',
            esc_html($threshold)
        );
        echo '</div>';
    }

    public function chatbliss_rag_sources_limit_callback()
    {
        // Load from chatbliss_options array
        $options = get_option('chatbliss_options', []);

        // Get value from options array with default of 3
        $rag_sources_limit = isset($options['rag_sources_limit']) ? intval($options['rag_sources_limit']) : 3;

        echo '<div class="slider-container">';
        echo sprintf(
            '<input type="range"
               id="rag_sources_limit"
               name="rag_sources_limit"
               min="3"
               max="10"
               step="1"
               value="%s"
               class="range-slider" />',
            esc_attr($rag_sources_limit)
        );
        echo sprintf(
            '<span id="rag_sources_limit_value" class="range-value">%s</span>',
            esc_html($rag_sources_limit)
        );
        echo '</div>';
    }

    public function chatbliss_rag_chunks_limit_callback()
    {
        // Load from chatbliss_options array
        $options = get_option('chatbliss_options', []);

        // Get value from options array with default of 15
        $rag_chunks_limit = isset($options['rag_chunks_limit']) ? intval($options['rag_chunks_limit']) : 15;

        echo '<div class="slider-container">';
        echo sprintf(
            '<input type="range"
               id="rag_chunks_limit"
               name="rag_chunks_limit"
               min="8"
               max="20"
               step="1"
               value="%s"
               class="range-slider" />',
            esc_attr($rag_chunks_limit)
        );
        echo sprintf(
            '<span id="rag_chunks_limit_value" class="range-value">%s</span>',
            esc_html($rag_chunks_limit)
        );
        echo '</div>';
    }

    public function chatbliss_enqueue_admin_assets()
    {
        // Get plugin version
        $version = CHATBLISS_VERSION;

        // Use file modification time for development (remove in production)
        if (defined('WP_DEBUG') && WP_DEBUG) {
            $version = filemtime(plugin_dir_path(__FILE__) . '../chatbliss-basic.php');
        }

        $current_page = isset($_GET['page']) ? $_GET['page'] : '';
        $plugin_url = plugin_dir_url(__FILE__) . '../';

        // Only load on ChatBliss pages
        if (strpos($current_page, 'chatbliss') === false) {
            return;
        }

        // Always load these on all ChatBliss pages
        $this->enqueue_core_admin_assets($plugin_url, $version);
        $this->enqueue_page_specific_assets($current_page, $plugin_url, $version);
        $this->localize_admin_scripts($current_page);
    }
    private function enqueue_core_admin_assets($plugin_url, $version)
    {
        // Core admin styles
        wp_enqueue_style('chatbliss-admin-css', $plugin_url . 'css/admin-style.css', array(), $version);
        wp_enqueue_style('chatbliss-knowledge-css', $plugin_url . 'css/knowledge-style.css', array(), $version);

        // New sidebar navigation styles (for main settings page)
        wp_enqueue_style('chatbliss-admin-sidebar-css', $plugin_url . 'css/admin-sidebar.css', array(), $version);

        // Core admin scripts
        wp_enqueue_script('chatbliss-admin-js', $plugin_url . 'js/chatbliss-admin.js', array('jquery'), $version, true);
    }
    private function enqueue_page_specific_assets($current_page, $plugin_url, $version)
    {
        switch ($current_page) {
            case 'chatbliss-prompts':
                // Knowledge processing page assets
                wp_enqueue_style('chatbliss-content-selector-css', $plugin_url . 'css/content-selector.css', array(), $version);
                wp_enqueue_script('chatbliss-content-selector-js', $plugin_url . 'js/content-selector.js', array('jquery'), $version, true);
                //  Add the knowledge processing script (common script needed for WordPress dismiss functionality)
                wp_enqueue_script('chatbliss-knowledge-processing', $plugin_url . 'js/knowledge-processing.js', array('jquery', 'common'), $version, true);
                break;

            case 'chatbliss-transcripts':
                // Load admin sidebar CSS first (shared styles for sidebar navigation)
                wp_enqueue_style('chatbliss-admin-sidebar-css', $plugin_url . 'css/admin-sidebar.css', array(), $version);
                // Load transcripts-specific styles
                wp_enqueue_style('chatbliss-chat-transcripts-css', $plugin_url . 'css/chat-transcripts.css', array('chatbliss-admin-sidebar-css'), $version);
                wp_enqueue_script('chatbliss-transcripts-js', $plugin_url . 'js/chatbliss_transcripts.js', array('jquery'), $version, true);
                break;

            case 'chatbliss-actions':
                // Load admin sidebar CSS first (shared styles for sidebar navigation)
                wp_enqueue_style('chatbliss-admin-sidebar-css', $plugin_url . 'css/admin-sidebar.css', array(), $version);
                // Load actions-specific styles
                wp_enqueue_style('chatbliss-actions-css', $plugin_url . 'css/actions.css', array('chatbliss-admin-sidebar-css'), $version);
                wp_enqueue_script('chatbliss-actions-js', $plugin_url . 'js/chatbliss_actions.js', array('jquery'), $version, true);

                // Localize script data for actions page
                $is_activated = get_option('chatbliss_pro_license_status') === 'active';
                wp_localize_script('chatbliss-actions-js', 'chatblissActionsData', array(
                    'ajaxUrl' => admin_url('admin-ajax.php'),
                    'nonce' => wp_create_nonce('chatbliss_actions_nonce'),
                    'addNonce' => wp_create_nonce('chatbliss_add_intent_nonce'),
                    'editNonce' => wp_create_nonce('chatbliss_edit_intent'),
                    'deleteNonce' => wp_create_nonce('chatbliss_delete_intent_nonce'),
                    'toggleNonce' => wp_create_nonce('chatbliss_actions_nonce'),
                    'addPhraseNonce' => wp_create_nonce('chatbliss_add_phrase_nonce'),
                    'deletePhraseNonce' => wp_create_nonce('chatbliss_delete_phrase_nonce'),
                    'getPhrasesNonce' => wp_create_nonce('chatbliss_get_phrases_nonce'),
                    'deleteLegacyNonce' => wp_create_nonce('chatbliss_delete_legacy_nonce'),
                    'isActivated' => $is_activated,
                    'i18n' => array(
                        'confirmDelete' => __('Are you sure you want to delete this action?', 'chatbliss'),
                        'confirmBulkDelete' => __('Are you sure you want to delete the selected actions?', 'chatbliss'),
                        'saving' => __('Saving...', 'chatbliss'),
                        'saved' => __('Saved successfully!', 'chatbliss'),
                        'error' => __('An error occurred. Please try again.', 'chatbliss'),
                        'proRequired' => __('This feature requires ChatBliss Pro.', 'chatbliss'),
                        'addonRequired' => __('This feature requires an add-on.', 'chatbliss')
                    )
                ));
                break;

            case 'chatbliss-activation':
                // Load admin sidebar CSS first (shared styles for sidebar navigation)
                wp_enqueue_style('chatbliss-admin-sidebar-css', $plugin_url . 'css/admin-sidebar.css', array(), $version);
                // Load pro page-specific styles
                wp_enqueue_style('chatbliss-pro-css', $plugin_url . 'css/admin-pro.css', array('chatbliss-admin-sidebar-css'), $version);
                // Load pro page JavaScript
                wp_enqueue_script('chatbliss-pro-js', $plugin_url . 'js/chatbliss_pro.js', array('jquery'), $version, true);
                // Load activation script for license activation/deactivation
                wp_enqueue_script('chatbliss-activation-js', $plugin_url . 'js/activation-script.js', array('jquery'), $version, true);
                break;

            case 'chatbliss-content':
                // Load admin sidebar CSS (shared styles for sidebar navigation)
                wp_enqueue_style('chatbliss-admin-sidebar-css', $plugin_url . 'css/admin-sidebar.css', array(), $version);
                // Load content page-specific styles
                wp_enqueue_style('chatbliss-content-css', $plugin_url . 'css/admin-content.css', array('chatbliss-admin-sidebar-css'), $version);
                // Load content page JavaScript
                wp_enqueue_script('chatbliss-content-js', $plugin_url . 'js/chatbliss-content.js', array('jquery'), $version, true);
                break;
            default:
                wp_enqueue_script(
                    'chatbliss-test-streaming-js',
                    $plugin_url . 'js/chatbliss-test-streaming.js',
                    ['jquery'],
                    $version,
                    true
                );

                wp_localize_script('chatbliss-test-streaming-js', 'chatblissTestStreamingAjax', [
                    'ajax_url' => admin_url('admin-ajax.php'),
                    'nonce' => wp_create_nonce('chatbliss_test_streaming_nonce'),
                    'settings_nonce' => wp_create_nonce('chatbliss_save_setting_nonce')
                ]);

                // Testing Tab: Load chatbot assets for the embedded testing chatbot
                wp_enqueue_style('chatbliss-chat-css', $plugin_url . 'css/chat-style.css', array(), $version);
                wp_enqueue_style('chatbliss-admin-testing-css', $plugin_url . 'css/admin-testing-tab.css', array('chatbliss-admin-sidebar-css', 'chatbliss-chat-css'), $version);

                wp_enqueue_script('chatbliss-chat-js', $plugin_url . 'js/chat-script.js', array('jquery'), $version, true);
                wp_enqueue_script('chatbliss-admin-testing-js', $plugin_url . 'js/admin-testing-tab.js', array('jquery', 'chatbliss-chat-js'), $version, true);

                // Allow add-ons to enqueue their public CSS/JS for the testing chatbot
                do_action('chatbliss_enqueue_testing_tab_assets');

                // Localize chatblissChat for the chatbot JS (same settings as frontend)
                $options = get_option('chatbliss_options', array());
                $prompts_options = get_option('chatbliss_prompts_options', array());
                $theme_options = get_option('chatbliss_theme_options', array());
                $ai_theme_active = !empty($theme_options['active_ai_theme_css']);
                $has_bot_theme_assignments = !empty($theme_options['bot_theme_assignments']);
                $skip_inline_colors = $ai_theme_active || $has_bot_theme_assignments;

                wp_localize_script('chatbliss-chat-js', 'chatblissChat', array(
                    'ajax_url' => admin_url('admin-ajax.php'),
                    'nonce' => wp_create_nonce('chatbliss_chat_nonce'),
                    'model' => isset($options['model']) ? $options['model'] : 'gpt-5.1-chat-latest',
                    'enable_streaming_toggle' => isset($options['enable_streaming_toggle']) ? $options['enable_streaming_toggle'] : 'on',
                    'contextual_awareness_toggle' => isset($options['contextual_awareness_toggle']) ? $options['contextual_awareness_toggle'] : 'off',
                    'link_target_toggle' => $options['link_target_toggle'] ?? 'off',
                    'rate_limit_message' => $options['rate_limit_message'] ?? 'Rate limit exceeded. Please try again later.',
                    'complianz_toggle' => isset($options['complianz_toggle']) && $options['complianz_toggle'] === 'on',
                    'user_message_bg_color' => $options['user_message_bg_color'] ?? '#fff',
                    'user_message_font_color' => $options['user_message_font_color'] ?? '#212121',
                    'bot_message_bg_color' => $options['bot_message_bg_color'] ?? '#212121',
                    'bot_message_font_color' => $options['bot_message_font_color'] ?? '#fff',
                    'top_bar_bg_color' => $options['top_bar_bg_color'] ?? '#212121',
                    'send_button_font_color' => $options['send_button_font_color'] ?? '#212121',
                    'close_button_color' => $options['close_button_color'] ?? '#fff',
                    'chatbot_background_color' => $options['chatbot_background_color'] ?? '#212121',
                    'chatbot_bg_color' => $options['chatbot_bg_color'] ?? '#fff',
                    'icon_color' => $options['icon_color'] ?? '#fff',
                    'chat_input_font_color' => $options['chat_input_font_color'] ?? '#212121',
                    'chat_persistence_toggle' => 'off', // Always off for testing chatbot
                    'appendWidgetToBody' => 'off',
                    'live_agent_message_bg_color' => $options['live_agent_message_bg_color'] ?? '#ffffff',
                    'live_agent_message_font_color' => $options['live_agent_message_font_color'] ?? '#333333',
                    'chat_toolbar_toggle' => $options['chat_toolbar_toggle'] ?? 'off',
                    'mode_indicator_bg_color' => $options['mode_indicator_bg_color'] ?? '#767676',
                    'mode_indicator_font_color' => $options['mode_indicator_font_color'] ?? '#ffffff',
                    'toolbar_icon_color' => $options['toolbar_icon_color'] ?? '#212121',
                    'use_pinecone' => $prompts_options['chatbliss_use_pinecone'] ?? '0',
                    'email_collection_enabled' => 'off', // No email collection in testing
                    'initial_email_state' => null,
                    'skip_email_check' => true,
                    'pinecone_enabled' => isset($prompts_options['chatbliss_use_pinecone']) && $prompts_options['chatbliss_use_pinecone'] === '1',
                    'skip_inline_colors' => $skip_inline_colors,
                    'bot_theme_assignments' => $theme_options['bot_theme_assignments'] ?? array()
                ));

                // Localize testing tab script data
                wp_localize_script('chatbliss-admin-testing-js', 'chatblissAdminTestData', array(
                    'ajaxUrl' => admin_url('admin-ajax.php'),
                    'nonce' => wp_create_nonce('chatbliss_test_nonce'),
                    'isAdmin' => true,
                    'testingEnabled' => true
                ));

                // Add testing enabled flag for the chatbot to return debug data
                add_action('admin_footer', function () {
                    echo '<script>window.chatblissTestingEnabled = true;</script>';
                });

                break;
        }
    }
    private function localize_admin_scripts($current_page)
    {
        // Base localization data for main admin script
        $base_data = array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('chatbliss_admin_nonce'),
            'admin_url' => admin_url(),
            'license_nonce' => wp_create_nonce('chatbliss_activate_license_nonce'),
            'inline_edit_nonce' => wp_create_nonce('chatbliss_save_inline_nonce'),
            'setting_nonce' => wp_create_nonce('chatbliss_save_setting_nonce'),
            'export_nonce' => wp_create_nonce('chatbliss_export_transcripts'),
            'actions_nonce' => wp_create_nonce('chatbliss_actions_nonce'),
            'add_intent_nonce' => wp_create_nonce('chatbliss_add_intent_nonce'),
            'edit_intent_nonce' => wp_create_nonce('chatbliss_edit_intent'),
            'add_phrase_nonce' => wp_create_nonce('chatbliss_add_phrase_nonce'),
            'delete_phrase_nonce' => wp_create_nonce('chatbliss_delete_phrase_nonce'),
            'get_phrases_nonce' => wp_create_nonce('chatbliss_get_phrases_nonce'),
            'delete_legacy_nonce' => wp_create_nonce('chatbliss_delete_legacy_nonce'),
            'toggle_action_nonce' => wp_create_nonce('chatbliss_actions_nonce'),
            'fetch_openrouter_models_nonce' => wp_create_nonce('chatbliss_fetch_openrouter_models'),
            'is_activated' => $this->is_activated ? '1' : '0',
            'status_refresh_interval' => 5000,
            'prompts_setting_nonce' => wp_create_nonce('chatbliss_prompts_setting_nonce'),
            'ajaxurl' => admin_url('admin-ajax.php')
        );

        // Localize main admin script with base data
        wp_localize_script('chatbliss-admin-js', 'chatblissAdmin', $base_data);

        // Page-specific localizations
        $this->localize_page_specific_scripts($current_page);
    }
    private function localize_page_specific_scripts($current_page)
    {
        switch ($current_page) {
            case 'chatbliss-prompts':
                // Status updater localization
                wp_localize_script('chatbliss-status-updater', 'chatbliss_status_data', array(
                    'ajax_url' => admin_url('admin-ajax.php'),
                    'nonce' => wp_create_nonce('chatbliss_status_nonce')
                ));

                // Content selector localization
                wp_localize_script('chatbliss-content-selector-js', 'chatblissSelector', array(
                    'ajaxurl' => admin_url('admin-ajax.php'),
                    'nonce' => wp_create_nonce('chatbliss_content_selector_nonce'),
                    'i18n' => array(
                        'searchPlaceholder' => __('Search posts and pages...', 'chatbliss'),
                        'selectAll' => __('Select All', 'chatbliss'),
                        'process' => __('Process Selected', 'chatbliss'),
                        'cancel' => __('Cancel', 'chatbliss'),
                        'noResults' => __('No content found.', 'chatbliss')
                    )
                ));

                wp_localize_script('chatbliss-knowledge-processing', 'chatblissAdmin', array(
                    'ajax_url' => admin_url('admin-ajax.php'),
                    'status_nonce' => wp_create_nonce('chatbliss_status_nonce'),
                    'queue_nonce' => wp_create_nonce('chatbliss_queue_nonce'),
                    'stop_nonce' => wp_create_nonce('chatbliss_stop_processing_action'),
                    'settings_nonce' => wp_create_nonce('chatbliss_prompts_setting_nonce'),
                    'setting_nonce' => wp_create_nonce('chatbliss_save_setting_nonce'),
                    'entries_nonce' => wp_create_nonce('chatbliss_entries_nonce'),
                    'admin_url' => admin_url(),
                    'ajaxurl' => admin_url('admin-ajax.php'),
                    'status_refresh_interval' => 2000,
                    'bot_id' => isset($_GET['bot_id']) ? sanitize_text_field($_GET['bot_id']) : 'default'
                ));
                break;

            case 'chatbliss-activation':
                wp_localize_script('chatbliss-activation-js', 'chatblissAdmin', array(
                    'ajax_url' => admin_url('admin-ajax.php'),
                    'license_nonce' => wp_create_nonce('chatbliss_activate_license_nonce')
                ));
                break;

            case 'chatbliss-content':
                wp_localize_script('chatbliss-content-js', 'chatblissContent', array(
                    'ajaxUrl' => admin_url('admin-ajax.php'),
                    'nonce' => wp_create_nonce('chatbliss_content_nonce'),
                    'settingNonce' => wp_create_nonce('chatbliss_save_setting_nonce'),
                    'previewUrl' => home_url('/?p='),
                    'isActivated' => $this->is_activated(),
                    'hasAdvancedContent' => apply_filters('chatbliss_content_pro_feature', false, 'seo_readability'),
                    'hasGSC' => apply_filters('chatbliss_content_pro_feature', false, 'gsc_integration'),
                    'seoOptimize' => array(
                        'meta_description' => ($options['seo_optimize_meta_desc'] ?? 'on') === 'on',
                        'seo_title' => ($options['seo_optimize_seo_title'] ?? 'on') === 'on',
                        'slug' => ($options['seo_optimize_slug'] ?? 'on') === 'on',
                        'readability' => ($options['seo_optimize_readability'] ?? 'on') === 'on',
                        'internal_links' => ($options['seo_optimize_internal_links'] ?? 'on') === 'on',
                        'img_alt' => ($options['seo_optimize_img_alt'] ?? 'on') === 'on',
                        'featured_img' => ($options['seo_optimize_featured_img'] ?? 'on') === 'on',
                    ),
                    'i18n' => array(
                        'generating' => __('Generating...', 'chatbliss'),
                        'planning' => __('Planning content structure...', 'chatbliss'),
                        'images' => __('Generating images...', 'chatbliss'),
                        'writing' => __('Writing full content...', 'chatbliss'),
                        'creating' => __('Creating WordPress post...', 'chatbliss'),
                        'done' => __('Content generated successfully!', 'chatbliss'),
                        'error' => __('An error occurred. Please try again.', 'chatbliss'),
                        'editSuccess' => __('Content updated successfully.', 'chatbliss'),
                        'promptEmpty' => __('Please enter a prompt.', 'chatbliss'),
                    )
                ));
                break;

            case 'chatbliss-transcripts':
                // Get chart data for localization
                $chart_data = $this->get_transcripts_chart_data();

                wp_localize_script('chatbliss-transcripts-js', 'chatblissAdmin', array(
                    'ajax_url' => admin_url('admin-ajax.php'),
                    'export_nonce' => wp_create_nonce('chatbliss_export_transcripts'),
                    'delete_nonce' => wp_create_nonce('chatbliss_delete_chat_history'),
                    'setting_nonce' => wp_create_nonce('chatbliss_save_setting_nonce'),
                    'translate_nonce' => wp_create_nonce('chatbliss_translate_messages')
                ));

                // Localize chart data separately - use array_values to ensure proper JSON array encoding
                wp_localize_script('chatbliss-transcripts-js', 'chatblissChartData', array(
                    'labels' => array_values($chart_data['labels']),
                    'chats' => array_values($chart_data['chats']),
                    'messages' => array_values($chart_data['messages'])
                ));
                break;

            case 'chatbliss-settings':
            default:
                // Color picker and settings localization
                wp_localize_script('chatbliss-color-picker', 'chatblissStyleSettings', array(
                    'ajax_url' => admin_url('admin-ajax.php'),
                    'link_target_toggle' => $this->options['link_target_toggle'] ?? 'off',
                    'user_message_bg_color' => $this->options['user_message_bg_color'] ?? '#fff',
                    'user_message_font_color' => $this->options['user_message_font_color'] ?? '#212121',
                    'bot_message_bg_color' => $this->options['bot_message_bg_color'] ?? '#212121',
                    'bot_message_font_color' => $this->options['bot_message_font_color'] ?? '#fff',
                    'top_bar_bg_color' => $this->options['top_bar_bg_color'] ?? '#212121',
                    'send_button_font_color' => $this->options['send_button_font_color'] ?? '#212121',
                    'close_button_color' => $this->options['close_button_color'] ?? '#fff',
                    'chatbot_background_color' => $this->options['chatbot_background_color'] ?? '#212121',
                    'icon_color' => $this->options['icon_color'] ?? '#fff',
                    'chat_input_font_color' => $this->options['chat_input_font_color'] ?? '#212121',
                    'pre_chat_message' => $this->options['pre_chat_message'] ?? esc_html__('Hey there! Ask me anything!', 'chatbliss'),
                    'rate_limit_message' => $this->options['rate_limit_message'] ?? esc_html__('Rate limit exceeded. Please try again later.', 'chatbliss'),
                    'loops_api_key' => $this->options['loops_api_key'] ?? '',
                    'loops_mailing_list' => $this->options['loops_mailing_list'] ?? '',
                    'triggered_phrase_response' => $this->options['triggered_phrase_response'] ?? esc_html__('Would you like to join our mailing list? Please provide your email below.', 'chatbliss'),
                    'email_capture_response' => $this->options['email_capture_response'] ?? esc_html__('Thank you for providing your email! You\'ve been added to our list.', 'chatbliss'),
                    'pdf_intent_trigger_text' => $this->options['pdf_intent_trigger_text'] ?? esc_html__("Please provide the URL to the PDF you'd like to discuss.", 'chatbliss'),
                    'pdf_intent_success_text' => $this->options['pdf_intent_success_text'] ?? esc_html__("I've processed the PDF. What questions do you have about it?", 'chatbliss'),
                    'pdf_intent_error_text' => $this->options['pdf_intent_error_text'] ?? esc_html__("Sorry, I couldn't process the PDF. Please ensure it's a valid file.", 'chatbliss'),
                    'pdf_max_pages' => $this->options['pdf_max_pages'] ?? 69,
                    'live_agent_webhook_url' => $this->options['live_agent_webhook_url'] ?? '',
                    'live_agent_secret_key' => $this->options['live_agent_secret_key'] ?? '',
                    'live_agent_bot_token' => $this->options['live_agent_bot_token'] ?? '',
                    'live_agent_message_bg_color' => $this->options['live_agent_message_bg_color'] ?? '#ffffff',
                    'live_agent_message_font_color' => $this->options['live_agent_message_font_color'] ?? '#333333',
                    'chat_toolbar_toggle' => $this->options['chat_toolbar_toggle'] ?? 'off',
                    'show_pdf_upload_button' => $this->options['show_pdf_upload_button'] ?? 'on',
                    'show_word_upload_button' => $this->options['show_word_upload_button'] ?? 'on',
                    'mode_indicator_bg_color' => $this->options['mode_indicator_bg_color'] ?? '#767676',
                    'mode_indicator_font_color' => $this->options['mode_indicator_font_color'] ?? '#ffffff',
                    'toolbar_icon_color' => $this->options['toolbar_icon_color'] ?? '#212121',
                ));
                break;
        }

        // Additional localization that was in the original code
        wp_localize_script('chatbliss-admin-js', 'chatblissPromptsAdmin', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'prompts_setting_nonce' => wp_create_nonce('chatbliss_prompts_setting_nonce'),
        ));
    }

    public function chatbliss_sanitize($input)
    {
        $new_input = array();

        if (isset($input['api_key'])) {
            $new_input['api_key'] = sanitize_text_field($input['api_key']);
        }

        if (isset($input['similarity_threshold'])) {
            $new_input['similarity_threshold'] = absint($input['similarity_threshold']); // Ensure it's an integer
            $new_input['similarity_threshold'] = min(max($new_input['similarity_threshold'], 20), 85); // Enforce range
        }

        if (isset($input['rag_sources_limit'])) {
            $new_input['rag_sources_limit'] = absint($input['rag_sources_limit']); // Ensure it's an integer
            $new_input['rag_sources_limit'] = min(max($new_input['rag_sources_limit'], 3), 10); // Enforce range 3-10
        }

        if (isset($input['rag_chunks_limit'])) {
            $new_input['rag_chunks_limit'] = absint($input['rag_chunks_limit']); // Ensure it's an integer
            $new_input['rag_chunks_limit'] = min(max($new_input['rag_chunks_limit'], 8), 20); // Enforce range 8-20
        }

        if (isset($input['xai_api_key'])) {
            $new_input['xai_api_key'] = sanitize_text_field($input['xai_api_key']);
        }

        if (isset($input['claude_api_key'])) {
            $new_input['claude_api_key'] = sanitize_text_field($input['claude_api_key']);
        }

        if (isset($input['enable_streaming_toggle'])) {
            $new_input['enable_streaming_toggle'] = ($input['enable_streaming_toggle'] === 'on') ? 'on' : 'off';
        } else {
            // If checkbox not checked, it won't be in $input, so set to 'off'
            $new_input['enable_streaming_toggle'] = 'off';
        }

        if (isset($input['enable_web_search'])) {
            $new_input['enable_web_search'] = ($input['enable_web_search'] === 'on') ? 'on' : 'off';
        } else {
            // If checkbox not checked, it won't be in $input, so set to 'off'
            $new_input['enable_web_search'] = 'off';
        }

        if (isset($input['deepseek_api_key'])) {
            $new_input['deepseek_api_key'] = sanitize_text_field($input['deepseek_api_key']);
        }

        if (isset($input['gemini_api_key'])) {
            $new_input['gemini_api_key'] = sanitize_text_field($input['gemini_api_key']);
        }

        if (isset($input['enable_woocommerce_integration'])) {
            $new_input['enable_woocommerce_integration'] = $input['enable_woocommerce_integration'] === 'on' ? 'on' : 'off';
        }

        if (isset($input['privacy_toggle'])) {
            $new_input['privacy_toggle'] = $input['privacy_toggle'];
        }

        if (isset($input['complianz_toggle'])) {
            $new_input['complianz_toggle'] = $input['complianz_toggle'];
        }

        // Handle custom privacy text input
        if (isset($input['privacy_text'])) {
            // Allow basic HTML for links
            $new_input['privacy_text'] = wp_kses_post($input['privacy_text']);
        }

        if (isset($input['system_prompt_instructions'])) {
            $new_input['system_prompt_instructions'] = sanitize_textarea_field($input['system_prompt_instructions']);
        }

        if (isset($input['chatbliss_pro_email'])) {
            $new_input['chatbliss_pro_email'] = sanitize_email($input['chatbliss_pro_email']);
        }

        if (isset($input['chatbliss_activation_key'])) {
            $new_input['chatbliss_activation_key'] = sanitize_text_field($input['chatbliss_activation_key']);
        }

        if (isset($input['append_to_body'])) {
            $new_input['append_to_body'] = $input['append_to_body'] === 'on' ? 'on' : 'off';
        }

        // Post type visibility settings
        if (isset($input['post_type_visibility_mode'])) {
            $allowed_modes = array('all', 'include', 'exclude');
            $new_input['post_type_visibility_mode'] = in_array($input['post_type_visibility_mode'], $allowed_modes)
                ? $input['post_type_visibility_mode']
                : 'all';
        }

        if (isset($input['post_type_visibility_list'])) {
            if (is_array($input['post_type_visibility_list'])) {
                $new_input['post_type_visibility_list'] = array_map('sanitize_key', $input['post_type_visibility_list']);
            } else {
                $new_input['post_type_visibility_list'] = array();
            }
        }

        if (isset($input['contextual_awareness_toggle'])) {
            $new_input['contextual_awareness_toggle'] = $input['contextual_awareness_toggle'] === 'on' ? 'on' : 'off';
        }

        if (isset($input['citation_links_toggle'])) {
            $new_input['citation_links_toggle'] = $input['citation_links_toggle'] === 'on' ? 'on' : 'off';
        }

        if (isset($input['top_bar_title'])) {
            $new_input['top_bar_title'] = sanitize_text_field($input['top_bar_title']);
        }

        if (isset($input['ai_agent_text'])) {
            $new_input['ai_agent_text'] = sanitize_text_field($input['ai_agent_text']);
        }

        if (isset($input['enable_email_block'])) {
            $new_input['enable_email_block'] = sanitize_text_field($input['enable_email_block']);
        }

        if (isset($input['email_blocker_header_content'])) {
            // wp_kses_post() allows standard HTML tags permitted by WordPress
            $new_input['email_blocker_header_content'] = wp_kses_post($input['email_blocker_header_content']);
        }
        if (isset($input['email_blocker_button_text'])) {
            $new_input['email_blocker_button_text'] = sanitize_text_field($input['email_blocker_button_text']);
        }
        //  Sanitize name field toggle
        if (isset($input['enable_name_field'])) {
            $new_input['enable_name_field'] = ($input['enable_name_field'] === 'on') ? 'on' : 'off';
        } else {
            $new_input['enable_name_field'] = 'off';
        }
        //  Sanitize name field placeholder
        if (isset($input['name_field_placeholder'])) {
            $new_input['name_field_placeholder'] = sanitize_text_field($input['name_field_placeholder']);
        }
        if (isset($input['intro_message'])) {
            $new_input['intro_message'] = wp_kses_post($input['intro_message']);  // Use wp_kses_post instead
        }

        if (isset($input['input_copy'])) {
            $new_input['input_copy'] = sanitize_text_field($input['input_copy']);
        }

        if (isset($input['rate_limit_message'])) {
            $new_input['rate_limit_message'] = sanitize_text_field($input['rate_limit_message']);
        }

        // Handle the new rate limits format
        if (isset($input['rate_limits']) && is_array($input['rate_limits'])) {
            $new_input['rate_limits'] = array();
            $allowed_limits = array('1', '3', '5', '10', '15', '20', '50', '100', 'unlimited');
            $allowed_timeframes = array('hourly', 'daily', 'weekly', 'monthly');

            foreach ($input['rate_limits'] as $role_id => $settings) {
                $new_input['rate_limits'][$role_id] = array();

                // Sanitize limit
                if (isset($settings['limit'])) {
                    $limit = sanitize_text_field($settings['limit']);
                    if (in_array($limit, $allowed_limits, true)) {
                        $new_input['rate_limits'][$role_id]['limit'] = $limit;
                    } else {
                        $new_input['rate_limits'][$role_id]['limit'] = ($role_id === 'logged_out') ? '10' : '100'; // Default
                    }
                }

                // Sanitize timeframe
                if (isset($settings['timeframe'])) {
                    $timeframe = sanitize_text_field($settings['timeframe']);
                    if (in_array($timeframe, $allowed_timeframes, true)) {
                        $new_input['rate_limits'][$role_id]['timeframe'] = $timeframe;
                    } else {
                        $new_input['rate_limits'][$role_id]['timeframe'] = 'daily'; // Default
                    }
                }

                // Sanitize message
                if (isset($settings['message'])) {
                    $new_input['rate_limits'][$role_id]['message'] = sanitize_textarea_field($settings['message']);
                }
            }
        }

        if (isset($input['pre_chat_message'])) {
            $new_input['pre_chat_message'] = sanitize_textarea_field($input['pre_chat_message']);
        }

        if (isset($input['voyage_api_key'])) {
            $new_input['voyage_api_key'] = sanitize_text_field($input['voyage_api_key']);
        }

        // Add to your sanitize function
        if (isset($input['embedding_model'])) {
            $allowed_models = array(
                'text-embedding-ada-002',
                'text-embedding-3-small',
                'text-embedding-3-large',
                'voyage-3-large',
                'gemini-embedding-001'
            );
            if (in_array($input['embedding_model'], $allowed_models)) {
                $new_input['embedding_model'] = sanitize_text_field($input['embedding_model']);
            }
        }

        if (isset($input['model'])) {
            if ($input['model'] === 'openrouter') {
                $new_input['model'] = 'openrouter';
            } else {
                $allowed_models = array(
                    'gemini-3-pro-preview',
                    'gemini-3-flash-preview',
                    'gemini-2.5-pro',
                    'gemini-2.5-flash',
                    'gemini-2.5-flash-lite',
                    'gemini-2.0-flash',
                    'gemini-2.0-flash-lite',
                    'gemini-1.5-pro',
                    'gemini-1.5-flash',
                    'grok-4-0709',
                    'grok-4-1-fast-reasoning',
                    'grok-4-1-fast-non-reasoning',
                    'grok-3-beta',
                    'grok-3-fast-beta',
                    'grok-3-mini-beta',
                    'grok-3-mini-fast-beta',
                    'grok-2',
                    'deepseek-chat',
                    'claude-opus-4-6',
                    'claude-sonnet-4-6',
                    'claude-opus-4-5',
                    'claude-sonnet-4-5-20250929',
                    'claude-opus-4-1-20250805',
                    'claude-haiku-4-5-20251001',
                    'claude-opus-4-20250514',
                    'claude-sonnet-4-20250514',
                    'gpt-5.2',
                    'gpt-5.1-chat-latest',
                    'gpt-5.1-2025-11-13',
                    'gpt-5',
                    'gpt-5-mini',
                    'gpt-5-nano',
                    'gpt-5.4',
                    'gpt-5.4-mini',
                    'gpt-5.4-nano',
                    'gpt-5.3-chat-latest',
                );

                if (in_array($input['model'], $allowed_models)) {
                    $new_input['model'] = sanitize_text_field($input['model']);
                } else {
                    // Fallback for any deprecated model
                    $new_input['model'] = 'gpt-5.1-chat-latest';
                }
            }
        }

        if (isset($input['openrouter_selected_model'])) {
            // Just sanitize it, don't validate against a whitelist
            $new_input['openrouter_selected_model'] = sanitize_text_field($input['openrouter_selected_model']);
        }

        // ADD THIS:
        if (isset($input['openrouter_selected_model_name'])) {
            $new_input['openrouter_selected_model_name'] = sanitize_text_field($input['openrouter_selected_model_name']);
        }

        if (isset($input['openrouter_api_key'])) {
            $new_input['openrouter_api_key'] = sanitize_text_field($input['openrouter_api_key']);
        }



        if (isset($input['woocommerce_consumer_key'])) {
            $new_input['woocommerce_consumer_key'] = sanitize_text_field($input['woocommerce_consumer_key']);
        }

        if (isset($input['woocommerce_consumer_secret'])) {
            $new_input['woocommerce_consumer_secret'] = sanitize_text_field($input['woocommerce_consumer_secret']);
        }


        // Sanitize link_target_toggle
        if (isset($input['link_target_toggle'])) {
            $new_input['link_target_toggle'] = $input['link_target_toggle'] === 'on' ? 'on' : 'off';
        }

        // Sanitize Loops API Key
        if (isset($input['loops_api_key'])) {
            $new_input['loops_api_key'] = sanitize_text_field($input['loops_api_key']);
        }

        if (isset($input['chat_persistence_toggle'])) {
            $new_input['chat_persistence_toggle'] = $input['chat_persistence_toggle'] === 'on' ? 'on' : 'off';
        }

        if (isset($input['popular_question_1'])) {
            $new_input['popular_question_1'] = sanitize_text_field($input['popular_question_1']);
        }

        if (isset($input['popular_question_2'])) {
            $new_input['popular_question_2'] = sanitize_text_field($input['popular_question_2']);
        }

        if (isset($input['popular_question_3'])) {
            $new_input['popular_question_3'] = sanitize_text_field($input['popular_question_3']);
        }

        if (isset($input['additional_popular_questions']) && is_array($input['additional_popular_questions'])) {
            $new_input['additional_popular_questions'] = array_map('sanitize_text_field', $input['additional_popular_questions']);
        }

        // Sanitize Loops Mailing List
        if (isset($input['loops_mailing_list'])) {
            $new_input['loops_mailing_list'] = sanitize_text_field($input['loops_mailing_list']);
        }

        // Sanitize Triggered Phrase Response
        if (isset($input['triggered_phrase_response'])) {
            $new_input['triggered_phrase_response'] = wp_kses_post($input['triggered_phrase_response']);
        }
        if (isset($input['email_capture_response'])) {
            $new_input['email_capture_response'] = wp_kses_post($input['email_capture_response']);
        }

        // Sanitize Brave Search Settings
        if (isset($input['brave_api_key'])) {
            $new_input['brave_api_key'] = sanitize_text_field($input['brave_api_key']);
        }

        if (isset($input['brave_image_count'])) {
            $image_count = intval($input['brave_image_count']);
            $new_input['brave_image_count'] = ($image_count >= 1 && $image_count <= 6) ? $image_count : 4;
        }

        if (isset($input['brave_safe_search'])) {
            $allowed = array('strict', 'off');
            $new_input['brave_safe_search'] = in_array($input['brave_safe_search'], $allowed, true) ? $input['brave_safe_search'] : 'strict';
        }

        if (isset($input['brave_news_count'])) {
            $news_count = intval($input['brave_news_count']);
            $new_input['brave_news_count'] = ($news_count >= 1 && $news_count <= 10) ? $news_count : 3;
        }

        if (isset($input['brave_country'])) {
            $new_input['brave_country'] = sanitize_text_field($input['brave_country']);
        }

        if (isset($input['brave_language'])) {
            $new_input['brave_language'] = sanitize_text_field($input['brave_language']);
        }

        if (isset($input['chat_toolbar_toggle'])) {
            $new_input['chat_toolbar_toggle'] = $input['chat_toolbar_toggle'] === 'on' ? 'on' : 'off';
        }

        // Sanitize PDF upload button toggle
        if (isset($input['show_pdf_upload_button'])) {
            $new_input['show_pdf_upload_button'] = $input['show_pdf_upload_button'] === 'on' ? 'on' : 'off';
        } else {
            $new_input['show_pdf_upload_button'] = 'off'; // If checkbox is unchecked
        }

        // Sanitize Word upload button toggle
        if (isset($input['show_word_upload_button'])) {
            $new_input['show_word_upload_button'] = $input['show_word_upload_button'] === 'on' ? 'on' : 'off';
        } else {
            $new_input['show_word_upload_button'] = 'off'; // If checkbox is unchecked
        }

        if (isset($input['pdf_intent_trigger_text'])) {
            $new_input['pdf_intent_trigger_text'] = sanitize_text_field($input['pdf_intent_trigger_text']);
        }

        if (isset($input['pdf_intent_success_text'])) {
            $new_input['pdf_intent_success_text'] = sanitize_text_field($input['pdf_intent_success_text']);
        }

        if (isset($input['pdf_intent_error_text'])) {
            $new_input['pdf_intent_error_text'] = sanitize_text_field($input['pdf_intent_error_text']);
        }

        if (isset($input['pdf_max_pages'])) {
            $new_input['pdf_max_pages'] = intval($input['pdf_max_pages']);
            if ($new_input['pdf_max_pages'] < 1 || $new_input['pdf_max_pages'] > 69) {
                $new_input['pdf_max_pages'] = 69; // Default to 69 if out of range
            }
        }

        if (isset($input['live_agent_webhook_url'])) {
            $new_input['live_agent_webhook_url'] = esc_url_raw($input['live_agent_webhook_url']);
        }
        if (isset($input['live_agent_secret_key'])) {
            $new_input['live_agent_secret_key'] = sanitize_text_field($input['live_agent_secret_key']);
        }

        // Live Agent Integration
        if (isset($input['live_agent_bot_token'])) {
            $new_input['live_agent_bot_token'] = sanitize_text_field($input['live_agent_bot_token']);
        }

        if (isset($input['live_agent_user_ids'])) {
            $new_input['live_agent_user_ids'] = sanitize_textarea_field($input['live_agent_user_ids']);
        }

        if (isset($input['live_agent_status'])) {
            $new_input['live_agent_status'] = ($input['live_agent_status'] === 'on') ? 'on' : 'off';
        }
        if (isset($input['live_agent_away_message'])) {
            $new_input['live_agent_away_message'] = sanitize_textarea_field($input['live_agent_away_message']);
        }
        if (isset($input['live_agent_notification_message'])) {
            $new_input['live_agent_notification_message'] = sanitize_textarea_field($input['live_agent_notification_message']);
        }

        // Telegram Integration
        if (isset($input['telegram_status'])) {
            $new_input['telegram_status'] = ($input['telegram_status'] === 'on') ? 'on' : 'off';
        }
        if (isset($input['telegram_bot_token'])) {
            $new_input['telegram_bot_token'] = sanitize_text_field($input['telegram_bot_token']);
        }
        if (isset($input['telegram_group_id'])) {
            $new_input['telegram_group_id'] = sanitize_text_field($input['telegram_group_id']);
        }
        if (isset($input['telegram_webhook_secret'])) {
            $new_input['telegram_webhook_secret'] = sanitize_text_field($input['telegram_webhook_secret']);
        }
        if (isset($input['telegram_notification_message'])) {
            $new_input['telegram_notification_message'] = sanitize_textarea_field($input['telegram_notification_message']);
        }
        if (isset($input['telegram_away_message'])) {
            $new_input['telegram_away_message'] = sanitize_textarea_field($input['telegram_away_message']);
        }

        // Sanitize script loading strategy
        if (isset($input['script_loading_strategy'])) {
            $allowed_strategies = array('default', 'defer', 'delay_1s', 'delay_3s', 'delay_5s', 'on_interaction');
            $new_input['script_loading_strategy'] = in_array($input['script_loading_strategy'], $allowed_strategies)
                ? $input['script_loading_strategy']
                : 'default';
        }

        // Sanitize debug mode
        if (isset($input['debug_mode'])) {
            $new_input['debug_mode'] = ($input['debug_mode'] === 'on') ? 'on' : 'off';
        }

        // Content Generator Settings
        if (isset($input['content_model'])) {
            $new_input['content_model'] = sanitize_text_field($input['content_model']);
        }
        if (isset($input['content_image_model'])) {
            $new_input['content_image_model'] = sanitize_text_field($input['content_image_model']);
        }
        if (isset($input['content_enable_images'])) {
            $new_input['content_enable_images'] = ($input['content_enable_images'] === 'on') ? 'on' : 'off';
        }
        if (isset($input['content_use_placeholders'])) {
            $new_input['content_use_placeholders'] = ($input['content_use_placeholders'] === 'on') ? 'on' : 'off';
        }
        if (isset($input['content_internal_linking'])) {
            $new_input['content_internal_linking'] = ($input['content_internal_linking'] === 'on') ? 'on' : 'off';
        }
        if (isset($input['content_tool_use'])) {
            $new_input['content_tool_use'] = ($input['content_tool_use'] === 'on') ? 'on' : 'off';
        }

        // SEO Optimize toggle fields
        foreach (array('seo_optimize_meta_desc', 'seo_optimize_seo_title', 'seo_optimize_slug', 'seo_optimize_readability', 'seo_optimize_internal_links', 'seo_optimize_img_alt', 'seo_optimize_featured_img') as $seo_key) {
            if (isset($input[$seo_key])) {
                $new_input[$seo_key] = ($input[$seo_key] === 'on') ? 'on' : 'off';
            }
        }

        // Preserve content generator settings when saving from main settings page
        // (where content fields are not in the form submission)
        $existing = get_option('chatbliss_options', array());
        foreach (array('content_model', 'content_image_model', 'content_enable_images', 'content_use_placeholders', 'content_internal_linking', 'content_tool_use', 'seo_optimize_meta_desc', 'seo_optimize_seo_title', 'seo_optimize_slug', 'seo_optimize_readability', 'seo_optimize_internal_links', 'seo_optimize_img_alt', 'seo_optimize_featured_img') as $key) {
            if (!isset($new_input[$key]) && isset($existing[$key])) {
                $new_input[$key] = $existing[$key];
            }
        }

        // CSS Customization panel
        if (isset($input['custom_css'])) {
            $new_input['custom_css'] = wp_strip_all_tags($input['custom_css']);
        } elseif (isset($existing['custom_css'])) {
            $new_input['custom_css'] = $existing['custom_css'];
        }

        return $new_input;

    }

    /**
     * Log a debug message if debug mode is enabled
     *
     * @param string $type    The type of log entry (settings_save, api_error, activation, etc.)
     * @param string $message The log message
     * @param array  $data    Optional additional data to log
     * @return bool Whether the message was logged
     */
    public static function chatbliss_log_debug($type, $message, $data = array())
    {
        $options = get_option('chatbliss_options', array());

        // Check if debug mode is enabled
        if (!isset($options['debug_mode']) || $options['debug_mode'] !== 'on') {
            return false;
        }

        // Get current log
        $log = get_option('chatbliss_debug_log', array());
        if (!is_array($log)) {
            $log = array();
        }

        // Add new entry
        $entry = array(
            'time' => current_time('Y-m-d H:i:s'),
            'type' => sanitize_key($type),
            'message' => sanitize_text_field($message),
        );

        if (!empty($data)) {
            $entry['data'] = $data;
        }

        // Add to beginning of array (newest first)
        array_unshift($log, $entry);

        // Keep only last 100 entries
        if (count($log) > 100) {
            $log = array_slice($log, 0, 100);
        }

        // Save log
        update_option('chatbliss_debug_log', $log, false);

        return true;
    }

    /**
     * Get the debug log entries
     *
     * @return array The debug log entries
     */
    public static function chatbliss_get_debug_log()
    {
        $log = get_option('chatbliss_debug_log', array());
        return is_array($log) ? $log : array();
    }

    /**
     * Clear the debug log
     *
     * @return bool Whether the log was cleared
     */
    public static function chatbliss_clear_debug_log()
    {
        return delete_option('chatbliss_debug_log');
    }

    /**
     * Export settings as JSON with masked API keys
     *
     * @return array The sanitized settings array
     */
    public static function chatbliss_export_settings()
    {
        $options = get_option('chatbliss_options', array());

        if (!is_array($options)) {
            return array();
        }

        // List of API key fields to mask
        $api_key_fields = array(
            'api_key',
            'xai_api_key',
            'claude_api_key',
            'deepseek_api_key',
            'voyage_api_key',
            'gemini_api_key',
            'openrouter_api_key',
            'loops_api_key',
            'brave_api_key',
            'live_agent_secret_key',
            'live_agent_bot_token',
            'telegram_bot_token',
            'telegram_webhook_secret',
            'woocommerce_consumer_key',
            'woocommerce_consumer_secret',
        );

        // Mask API keys (show only last 4 characters)
        foreach ($api_key_fields as $field) {
            if (isset($options[$field]) && !empty($options[$field])) {
                $value = $options[$field];
                if (strlen($value) > 4) {
                    $options[$field] = str_repeat('*', strlen($value) - 4) . substr($value, -4);
                } else {
                    $options[$field] = '****';
                }
            }
        }

        // Add metadata
        $export = array(
            'plugin_version' => defined('CHATBLISS_VERSION') ? CHATBLISS_VERSION : 'unknown',
            'export_date' => current_time('Y-m-d H:i:s'),
            'wordpress_version' => get_bloginfo('version'),
            'php_version' => phpversion(),
            'settings' => $options,
        );

        return $export;
    }

    /**
     * Reset all settings to defaults
     *
     * @return bool Whether the reset was successful
     */
    public static function chatbliss_reset_all_settings()
    {
        // Delete main options
        $deleted = delete_option('chatbliss_options');

        // Also clear the debug log
        delete_option('chatbliss_debug_log');

        // Log the reset (will create new log since we just cleared it)
        // We need to temporarily enable debug mode to log this
        $temp_options = array('debug_mode' => 'on');
        update_option('chatbliss_options', $temp_options);

        self::chatbliss_log_debug('reset', 'All settings have been reset to defaults');

        // Now delete again to trigger re-initialization
        delete_option('chatbliss_options');

        return $deleted;
    }

    // Method to append the chatbot to the body
    public function chatbliss_append_chatbot_to_body()
    {
        $options = get_option('chatbliss_options');
        if (isset($options['append_to_body']) && $options['append_to_body'] === 'on') {
            echo do_shortcode('[chatbliss_chatbot floating="yes"]');
        }
    }





    private function chatbliss_fetch_loops_mailing_lists($api_key)
    {
        $url = 'https://app.loops.so/api/v1/lists';
        $response = wp_remote_get($url, array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json'
            )
        ));

        if (is_wp_error($response)) {
            return array();
        }

        $body = wp_remote_retrieve_body($response);
        $lists = json_decode($body, true);

        return isset($lists) && is_array($lists) ? $lists : array();
    }

    function chatbliss_calculate_cosine_similarity($vec1, $vec2)
    {
        if (empty($vec1) || empty($vec2)) {
            return 0.0;
        }

        $dot_product = 0.0;
        $norm_a = 0.0;
        $norm_b = 0.0;

        for ($i = 0; $i < count($vec1); $i++) {
            $dot_product += $vec1[$i] * $vec2[$i];
            $norm_a += pow($vec1[$i], 2);
            $norm_b += pow($vec2[$i], 2);
        }

        if ($norm_a == 0.0 || $norm_b == 0.0) {
            return 0.0;
        } else {
            return $dot_product / (sqrt($norm_a) * sqrt($norm_b));
        }
    }

    /**
     * Validates nonce and deletes all chat prompts
     */
    public function chatbliss_handle_delete_all_prompts()
    {
        //error_log('=== DELETE ALL DEBUG START ===');

        // Verify nonce
        if (!isset($_POST['chatbliss_delete_all_prompts_nonce']) || !wp_verify_nonce($_POST['chatbliss_delete_all_prompts_nonce'], 'chatbliss_delete_all_prompts_action')) {
            //error_log('DEBUG: Nonce verification failed');
            wp_die(__('Nonce verification failed.', 'chatbliss'));
        }

        // Check permissions
        if (!current_user_can('manage_options')) {
            //error_log('DEBUG: Permission check failed');
            wp_die(__('You do not have sufficient permissions to delete all prompts.', 'chatbliss'));
        }

        // Get bot_id and content type filter from POST data
        $bot_id = isset($_POST['bot_id']) ? sanitize_text_field($_POST['bot_id']) : 'default';
        $content_type_filter = isset($_POST['content_type_filter']) ? sanitize_text_field($_POST['content_type_filter']) : '';

        $success = true;
        $error_messages = array();

        // Get bot-specific Pinecone configuration
        $pinecone_manager = ChatBliss_Pinecone_Manager::get_instance();
        $pinecone_options = $pinecone_manager->chatbliss_get_bot_pinecone_options($bot_id);

        $use_pinecone = ($pinecone_options['chatbliss_use_pinecone'] ?? '0') === '1';

        if ($use_pinecone && !empty($pinecone_options['chatbliss_pinecone_api_key'])) {
            // Delete from Pinecone (with optional content type filter)
            $result = $pinecone_manager->chatbliss_delete_all_from_pinecone($pinecone_options, $content_type_filter);

            if (!$result['success']) {
                $success = false;
                $error_messages[] = $result['message'];
            }

        } else {
            // Delete from WordPress database
            global $wpdb;
            $table_name = $wpdb->prefix . 'chatbliss_system_prompt_content';

            // Build WHERE conditions
            $where_clauses = array();
            $where_values = array();

            // Bot filter
            if ($bot_id !== 'default' && class_exists('ChatBliss_Multi_Bot_Manager')) {
                $where_clauses[] = 'bot_id = %s';
                $where_values[] = $bot_id;
            }

            // Content type filter
            if (!empty($content_type_filter)) {
                $where_clauses[] = 'content_type = %s';
                $where_values[] = $content_type_filter;
            }

            if (!empty($where_clauses)) {
                $where_sql = implode(' AND ', $where_clauses);
                $result = $wpdb->query($wpdb->prepare("DELETE FROM {$table_name} WHERE {$where_sql}", $where_values));
            } else {
                // No filters — delete all
                $result = $wpdb->query("DELETE FROM {$table_name}");
            }

            if ($result === false) {
                $success = false;
                $error_messages[] = 'Failed to delete from WordPress database';
            }
        }

        // Redirect back with a success message and bot_id
        $redirect_url = add_query_arg(array(
            'page' => 'chatbliss-prompts',
            'bot_id' => $bot_id,
            'all_deleted' => $success ? 'true' : 'false'
        ), admin_url('admin.php'));

        wp_safe_redirect($redirect_url);
        exit;
    }



    /**
     * Handles deletion prompt with nonce validation
     */
    public function chatbliss_handle_delete_prompt()
    {
        // Sanitize and validate nonce
        $nonce = isset($_GET['_wpnonce']) ? sanitize_text_field(wp_unslash($_GET['_wpnonce'])) : '';
        if (empty($nonce) || !wp_verify_nonce($nonce, 'chatbliss_delete_prompt_nonce')) {
            wp_die(esc_html__('Nonce verification failed.', 'chatbliss'));
        }

        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have sufficient permissions to delete prompts.', 'chatbliss'));
        }

        // Get ID and source parameters
        $id = isset($_GET['id']) ? sanitize_text_field($_GET['id']) : '';
        $source = isset($_GET['source']) ? sanitize_text_field($_GET['source']) : '';

        if (empty($id)) {
            wp_die(esc_html__('Invalid prompt ID.', 'chatbliss'));
        }

        $success = false;
        $error_message = '';

        // Check if Pinecone is enabled and determine source automatically if not specified
        $pinecone_options = get_option('chatbliss_pinecone_addon_options', array());
        $use_pinecone = ($pinecone_options['chatbliss_use_pinecone'] ?? '0') === '1';

        // If source is not specified, determine based on Pinecone configuration
        if (empty($source)) {
            $source = $use_pinecone ? 'pinecone' : 'wordpress';
        }

        if ($source === 'pinecone' || $use_pinecone) {
            //error_log('[CHATBLISS-DELETE] Deleting from Pinecone, ID: ' . $id);

            // Handle Pinecone deletion
            if (
                empty($pinecone_options['chatbliss_pinecone_host']) ||
                empty($pinecone_options['chatbliss_pinecone_api_key'])
            ) {
                wp_die(esc_html__('Pinecone configuration is missing.', 'chatbliss'));
            }

            // Delete from Pinecone using the vector ID directly
            $pinecone_manager = ChatBliss_Pinecone_Manager::get_instance();
            $result = $pinecone_manager->chatbliss_delete_from_pinecone_by_vector_id(
                $id,
                $pinecone_options['chatbliss_pinecone_api_key'],
                $pinecone_options['chatbliss_pinecone_host']
            );
            if ($result['success']) {
                $success = true;

                // Remove from vector cache
                $pinecone_manager->chatbliss_remove_from_pinecone_vector_cache($id);
                $pinecone_manager->chatbliss_remove_from_processed_content_caches($id);

                set_transient(
                    'chatbliss_admin_notice_success',
                    esc_html__('Vector deleted successfully from Pinecone.', 'chatbliss'),
                    30
                );
            } else {
                $error_message = $result['message'];
                set_transient(
                    'chatbliss_admin_notice_error',
                    esc_html__('Failed to delete from Pinecone: ', 'chatbliss') . esc_html($error_message),
                    30
                );
            }
        } else {
            //error_log('[CHATBLISS-DELETE] Deleting from WordPress database, ID: ' . $id);

            // Handle WordPress database deletion
            global $wpdb;
            $table_name = $wpdb->prefix . 'chatbliss_system_prompt_content';

            // Clear cache and delete prompt
            wp_cache_delete('prompt_' . $id, 'chatbliss_prompts');

            $result = $wpdb->delete(
                $table_name,
                array('id' => intval($id)),
                array('%d')
            );

            if ($result !== false) {
                $success = true;
                set_transient(
                    'chatbliss_admin_notice_success',
                    esc_html__('Entry deleted successfully.', 'chatbliss'),
                    30
                );
            } else {
                set_transient(
                    'chatbliss_admin_notice_error',
                    esc_html__('Failed to delete entry from database.', 'chatbliss'),
                    30
                );
            }
        }

        // Redirect back to the prompts page
        wp_safe_redirect(add_query_arg(
            array(
                'page' => 'chatbliss-prompts',
                'deleted' => $success ? 'true' : 'false'
            ),
            admin_url('admin.php')
        ));
        exit;
    }




    /**
     * Averages multiple vectors into a single vector
     */
    private function chatbliss_average_vectors($vectors)
    {
        $vector_length = count($vectors[0]);
        $sum_vector = array_fill(0, $vector_length, 0);

        foreach ($vectors as $vector) {
            for ($i = 0; $i < $vector_length; $i++) {
                $sum_vector[$i] += $vector[$i];
            }
        }

        // Divide each component by the number of vectors to get the average
        $num_vectors = count($vectors);
        for ($i = 0; $i < $vector_length; $i++) {
            $sum_vector[$i] /= $num_vectors;
        }

        return $sum_vector;
    }




    /**
     * Generates embeddings from input text for ChatBliss
     */
    public function chatbliss_generate_embedding($text)
    {
        // Enable detailed logging for debugging
        //error_log('[CHATBLISS-EMBED] Starting embedding generation. Text length: ' . strlen($text) . ' bytes');
        //error_log('[CHATBLISS-EMBED] Text preview: ' . substr($text, 0, 100) . '...');

        $options = get_option('chatbliss_options');
        $selected_model = $options['embedding_model'] ?? 'text-embedding-ada-002';
        //error_log('[CHATBLISS-EMBED] Selected embedding model: ' . $selected_model);

        // Determine provider and endpoint
        if (strpos($selected_model, 'voyage') === 0) {
            $api_key = $options['voyage_api_key'] ?? '';
            $endpoint = 'https://api.voyageai.com/v1/embeddings';
            $provider_name = 'Voyage AI';
            //error_log('[CHATBLISS-EMBED] Using Voyage AI API');
        } elseif (strpos($selected_model, 'gemini-embedding') === 0) {
            $api_key = $options['gemini_api_key'] ?? '';
            $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/' . $selected_model . ':embedContent';
            $provider_name = 'Google Gemini';
            //error_log('[CHATBLISS-EMBED] Using Google Gemini API');
        } else {
            $api_key = $options['api_key'] ?? '';
            $endpoint = 'https://api.openai.com/v1/embeddings';
            $provider_name = 'OpenAI';
            //error_log('[CHATBLISS-EMBED] Using OpenAI API');
        }

        //error_log('[CHATBLISS-EMBED] Using endpoint: ' . $endpoint);

        if (empty($api_key)) {
            $error_message = sprintf('Missing %s API key. Please configure your API key in the ChatBliss settings.', $provider_name);
            //error_log('[CHATBLISS-EMBED] Error: ' . $error_message);
            return $error_message;
        }

        // Check if text is too long (for OpenAI, roughly estimate tokens as words/0.75)
        $estimated_tokens = ceil(str_word_count($text) / 0.75);
        //error_log('[CHATBLISS-EMBED] Estimated token count: ~' . $estimated_tokens);

        if ($estimated_tokens > 8000 && strpos($selected_model, 'voyage') === false && strpos($selected_model, 'gemini-embedding') === false) {
            //error_log('[CHATBLISS-EMBED] Warning: Text may exceed OpenAI token limits (8K for most models)');
            // Consider truncating text here
        }

        // Prepare request body based on provider
        if (strpos($selected_model, 'gemini-embedding') === 0) {
            // Gemini API format
            $request_body = array(
                'model' => 'models/' . $selected_model,
                'content' => array(
                    'parts' => array(
                        array('text' => $text)
                    )
                )
            );

            // Set output dimensionality to 1536 for consistency with other models
            $request_body['outputDimensionality'] = 1536;
        } else {
            // OpenAI/Voyage API format
            $request_body = array(
                'model' => $selected_model,
                'input' => $text
            );

            // Add output_dimension for voyage-3-large model
            if ($selected_model === 'voyage-3-large') {
                $request_body['output_dimension'] = 2048;
            }
        }

        //error_log('[CHATBLISS-EMBED] Request prepared with model: ' . $selected_model);

        // Prepare headers based on provider
        if (strpos($selected_model, 'gemini-embedding') === 0) {
            // Gemini uses API key as query parameter
            $endpoint .= '?key=' . $api_key;
            $headers = array(
                'Content-Type' => 'application/json'
            );
        } else {
            // OpenAI/Voyage use Bearer token
            $headers = array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json'
            );
        }

        // Make API request
        //error_log('[CHATBLISS-EMBED] Sending API request to: ' . $endpoint);
        $response = wp_remote_post($endpoint, array(
            'body' => wp_json_encode($request_body),
            'headers' => $headers,
            'timeout' => 60 // Increased timeout for large inputs
        ));

        // Handle wp_remote_post errors
        if (is_wp_error($response)) {
            $error_message = $response->get_error_message();
            //error_log('[CHATBLISS-EMBED] WP Remote Post Error: ' . $error_message);
            return 'Connection error: ' . $error_message;
        }

        // Get and check HTTP response code
        $http_code = wp_remote_retrieve_response_code($response);
        //error_log('[CHATBLISS-EMBED] API Response Code: ' . $http_code);

        if ($http_code !== 200) {
            $error_body = wp_remote_retrieve_body($response);
            //error_log('[CHATBLISS-EMBED] API Error Response Body: ' . $error_body);

            // Try to parse error for more details
            $error_json = json_decode($error_body, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($error_json['error'])) {
                $error_type = $error_json['error']['type'] ?? 'unknown';
                $error_message = $error_json['error']['message'] ?? 'No message';
                //error_log('[CHATBLISS-EMBED] API Error Type: ' . $error_type);
                //error_log('[CHATBLISS-EMBED] API Error Message: ' . $error_message);

                // Customize error message for common API errors
                if ($error_type === 'invalid_request_error' && strpos($error_message, 'API key') !== false) {
                    $error_message = sprintf('Invalid %s API key. Please check your API key in the ChatBliss settings.', $provider_name);
                } elseif ($error_type === 'authentication_error') {
                    $error_message = sprintf('%s authentication failed. Please verify your API key in the ChatBliss settings.', $provider_name);
                }

                //error_log('[CHATBLISS-EMBED] Returning error: ' . $error_message);
                return $error_message;
            }

            $error_message = sprintf("API Error (HTTP %d): Unable to generate embedding", $http_code);
            //error_log('[CHATBLISS-EMBED] Returning error: ' . $error_message);
            return $error_message;
        }

        // Parse response body
        $response_body = wp_remote_retrieve_body($response);
        //error_log('[CHATBLISS-EMBED] Received response length: ' . strlen($response_body) . ' bytes');

        $response_data = json_decode($response_body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $error = json_last_error_msg();
            //error_log('[CHATBLISS-EMBED] JSON Parse Error: ' . $error);
            //error_log('[CHATBLISS-EMBED] Response preview: ' . substr($response_body, 0, 200));
            return "Failed to parse API response: $error";
        }

        // Handle different response formats based on provider
        if (strpos($selected_model, 'gemini-embedding') === 0) {
            // Gemini API response format
            if (isset($response_data['embedding']['values'])) {
                $embedding_dimensions = count($response_data['embedding']['values']);
                //error_log('[CHATBLISS-EMBED] Successfully extracted Gemini embedding with ' . $embedding_dimensions . ' dimensions');

                // Check if embedding dimensions are as expected (should be 1536)
                if ($embedding_dimensions !== 1536) {
                    //error_log('[CHATBLISS-EMBED] Warning: Unexpected Gemini embedding dimensions: ' . $embedding_dimensions);
                }

                ChatBliss_Utils::stamp_active_embedding_model($selected_model);
                return $response_data['embedding']['values'];
            } else {
                //error_log('[CHATBLISS-EMBED] Error: No embedding found in Gemini response');
                //error_log('[CHATBLISS-EMBED] Response structure: ' . wp_json_encode(array_keys($response_data)));

                if (isset($response_data['error'])) {
                    $error_message = "Gemini API Error in response: " . wp_json_encode($response_data['error']);
                    //error_log('[CHATBLISS-EMBED] ' . $error_message);
                    return $error_message;
                }

                $error_message = "Invalid Gemini API response format: No embedding found";
                //error_log('[CHATBLISS-EMBED] ' . $error_message);
                return $error_message;
            }
        } else {
            // OpenAI/Voyage API response format
            if (isset($response_data['data'][0]['embedding'])) {
                $embedding_dimensions = count($response_data['data'][0]['embedding']);
                //error_log('[CHATBLISS-EMBED] Successfully extracted embedding with ' . $embedding_dimensions . ' dimensions');

                // Check if embedding dimensions are as expected
                if (
                    ($selected_model === 'text-embedding-ada-002' && $embedding_dimensions !== 1536) ||
                    ($selected_model === 'voyage-3-large' && $embedding_dimensions !== 2048)
                ) {
                    //error_log('[CHATBLISS-EMBED] Warning: Unexpected embedding dimensions');
                }

                ChatBliss_Utils::stamp_active_embedding_model($selected_model);
                return $response_data['data'][0]['embedding'];
            } else {
                //error_log('[CHATBLISS-EMBED] Error: No embedding found in response');
                //error_log('[CHATBLISS-EMBED] Response structure: ' . wp_json_encode(array_keys($response_data)));

                if (isset($response_data['error'])) {
                    $error_message = "API Error in response: " . wp_json_encode($response_data['error']);
                    //error_log('[CHATBLISS-EMBED] ' . $error_message);
                    return $error_message;
                }

                $error_message = "Invalid API response format: No embedding found";
                //error_log('[CHATBLISS-EMBED] ' . $error_message);
                return $error_message;
            }
        }
    }



}
?>