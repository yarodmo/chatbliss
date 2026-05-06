<?php
/**
 * The admin-specific functionality for the Add Ons page.
 *
 * @package    ChatBliss
 * @subpackage ChatBliss/admin
 */
class ChatBliss_Addons {
    /**
     * Store add-on configuration data
     *
     * @var array
     */
    private $addons_config;

    /**
     * Initialize the class and set its properties.
     */
    public function __construct() {
        $this->addons_config = array(

            'chatbliss-advanced-content' => array(
                'title' => __('ChatBliss Advanced Content Editor', 'chatbliss'),
                'sidebar_title' => __('Content Gen.', 'chatbliss'),
                'description' => __('Supercharge your AI content generation workflow. Add advanced editing tools, image management, SEO meta controls, and internal linking to the ChatBliss Content Generator—turning simple prompts into publish-ready posts and landing pages.', 'chatbliss'),
                'key_benefits' => array(
                    __('AI-powered image regeneration & uploads', 'chatbliss'),
                    __('SEO meta title, description & excerpt editor', 'chatbliss'),
                    __('Automatic internal linking between posts', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#6366f1',
                'url' => 'https://chatbliss.ai/documentation-bot/',
                'download_url' => 'https://chatbliss.ai/advanced-content-editor/',
                'plugin_file' => 'chatbliss-advanced-content/chatbliss-advanced-content.php',
                'config_page' => 'chatbliss-content',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>',
                        'title' => __('Image Management', 'chatbliss'),
                        'desc' => __('Regenerate, upload, and swap AI images', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
                        'title' => __('SEO Meta Editor', 'chatbliss'),
                        'desc' => __('Title, description & excerpt controls', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>',
                        'title' => __('Internal Linking', 'chatbliss'),
                        'desc' => __('Auto-link to related posts & pages', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/></svg>',
                        'title' => __('Chat-Based Editing', 'chatbliss'),
                        'desc' => __('Refine content through conversation', 'chatbliss'),
                    ),
                ),
            ),

            'chatbliss-theme' => array(
                'title' => __('ChatBliss Chat Themes', 'chatbliss'),
                'description' => __('Make your chatbot uniquely yours. Generate beautiful themes instantly using simple descriptions or customize manually with precise color controls—zero coding required. Perfect for matching your brand identity.', 'chatbliss'),
                'key_benefits' => array(
                    __('AI-powered theme generator', 'chatbliss'),
                    __('Live preview customizer', 'chatbliss'),
                    __('One-click theme application', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#fa73e6',
                'url' => 'https://chatbliss.ai/ai-theme-customizer/',
                'plugin_file' => 'chatbliss-theme/chatbliss-theme.php',
                'config_page' => 'chatbliss-theme-settings',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r="2.5"/><path d="M17.5 10.5l4-4"/><circle cx="6" cy="12" r="2"/><path d="M2 14l2-2"/><circle cx="10.5" cy="17.5" r="2.5"/><path d="M14 21l-1-3"/></svg>',
                        'title' => __('AI Theme Generator', 'chatbliss'),
                        'desc' => __('Describe your style, AI creates it', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>',
                        'title' => __('Live Preview', 'chatbliss'),
                        'desc' => __('See changes in real-time', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4"/><path d="m16.2 7.8 2.9-2.9"/><path d="M18 12h4"/><path d="m16.2 16.2 2.9 2.9"/><path d="M12 18v4"/><path d="m4.9 19.1 2.9-2.9"/><path d="M2 12h4"/><path d="m4.9 4.9 2.9 2.9"/></svg>',
                        'title' => __('Color Controls', 'chatbliss'),
                        'desc' => __('Fine-tune every color precisely', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
                        'title' => __('One-Click Apply', 'chatbliss'),
                        'desc' => __('Apply themes instantly', 'chatbliss'),
                    ),
                ),
            ),

            'chatbliss-admin-assistant' => array(
                'title' => __('ChatBliss Admin Assistant', 'chatbliss'),
                'description' => __('Your AI powerhouse inside WordPress. Chat with multiple AI models, generate images, research the web, and boost productivity—all without leaving your dashboard.', 'chatbliss'),
                'key_benefits' => array(
                    __('ChatGPT-like admin interface', 'chatbliss'),
                    __('Generate images & research web', 'chatbliss'),
                    __('Searchable chat history', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#fa73e6',
                'url' => 'https://chatbliss.ai/ai-admin-assistant/',
                'plugin_file' => 'chatbliss-admin-chat/chatbliss-admin-chat.php',
                'config_page' => 'chatbliss-admin-chat',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
                        'title' => __('Admin Chat UI', 'chatbliss'),
                        'desc' => __('ChatGPT-like dashboard interface', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>',
                        'title' => __('Image Generation', 'chatbliss'),
                        'desc' => __('Create images with AI prompts', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
                        'title' => __('Web Research', 'chatbliss'),
                        'desc' => __('Search the web from your dashboard', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 9 8 12 2 12"/></svg>',
                        'title' => __('Chat History', 'chatbliss'),
                        'desc' => __('Searchable conversation archive', 'chatbliss'),
                    ),
                ),
            ),

            'chatbliss-veo' => array(
                'title' => __('ChatBliss Video Generation', 'chatbliss'),
                'description' => __('Generate stunning AI videos using Google Veo 2 and Veo 3 models directly from your WordPress dashboard. Create high-quality videos from text prompts with audio, multiple aspect ratios, and optimized generation speeds.', 'chatbliss'),
                'key_benefits' => array(
                    __('Multiple Veo models (Veo 2, 3, 3 Fast)', 'chatbliss'),
                    __('8-second videos with native audio', 'chatbliss'),
                    __('Media library integration', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#ff6b35',
                'url' => 'https://chatbliss.ai/chatbliss-veo-video-generation/',
                'plugin_file' => 'chatbliss-veo/chatbliss-veo.php',
                'config_page' => 'chatbliss-veo',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>',
                        'title' => __('AI Video Creation', 'chatbliss'),
                        'desc' => __('Generate videos from text prompts', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>',
                        'title' => __('Native Audio', 'chatbliss'),
                        'desc' => __('Videos with built-in audio tracks', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7m0-18H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7m0-18v18"/></svg>',
                        'title' => __('Aspect Ratios', 'chatbliss'),
                        'desc' => __('Multiple size options available', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>',
                        'title' => __('Media Library', 'chatbliss'),
                        'desc' => __('Save directly to WordPress media', 'chatbliss'),
                    ),
                ),
            ),

            'chatbliss-image-analysis' => array(
                'title' => __('ChatBliss Image Analysis', 'chatbliss'),
                'description' => __('Enhance your chatbot with AI-powered image analysis. Users can upload images for intelligent descriptions, OCR text extraction, and get answers about visual content using OpenAI Vision and Grok APIs.', 'chatbliss'),
                'key_benefits' => array(
                    __('Multiple AI vision models', 'chatbliss'),
                    __('Drag & drop image uploads', 'chatbliss'),
                    __('Custom analysis prompts', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#fa73e6',
                'url' => 'https://chatbliss.ai/image-analysis/',
                'plugin_file' => 'chatbliss-vision/chatbliss-vision.php',
                'config_page' => 'chatbliss-vision',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
                        'title' => __('Vision AI Models', 'chatbliss'),
                        'desc' => __('OpenAI Vision & Grok analysis', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>',
                        'title' => __('Drag & Drop', 'chatbliss'),
                        'desc' => __('Easy image upload in chat', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
                        'title' => __('OCR Extraction', 'chatbliss'),
                        'desc' => __('Extract text from images', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>',
                        'title' => __('Custom Prompts', 'chatbliss'),
                        'desc' => __('Tailor analysis instructions', 'chatbliss'),
                    ),
                ),
            ),

            'chatbliss-forms' => array(
                'title' => __('ChatBliss Forms', 'chatbliss'),
                'description' => __('Convert conversations into data collection. Create smart forms that trigger during chats, collect user information, and turn casual visitors into qualified leads.', 'chatbliss'),
                'key_benefits' => array(
                    __('No-code form builder', 'chatbliss'),
                    __('Intent-triggered activation', 'chatbliss'),
                    __('Export lead data easily', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#fa73e6',
                'url' => 'https://chatbliss.ai/forms-action/',
                'plugin_file' => 'chatbliss-forms/chatbliss-forms.php',
                'config_page' => 'chatbliss-forms',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="12" y2="17"/></svg>',
                        'title' => __('Form Builder', 'chatbliss'),
                        'desc' => __('No-code drag & drop builder', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
                        'title' => __('Smart Triggers', 'chatbliss'),
                        'desc' => __('Show forms based on intent', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
                        'title' => __('Lead Capture', 'chatbliss'),
                        'desc' => __('Turn visitors into contacts', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
                        'title' => __('Data Export', 'chatbliss'),
                        'desc' => __('Export leads to CSV easily', 'chatbliss'),
                    ),
                ),
            ),
            
            'chatbliss-multi-bot' => array(
                'title' => __('ChatBliss Multi-Bot Manager', 'chatbliss'),
                'description' => __('Create unlimited specialized chatbots for every purpose. Deploy dedicated bots with separate knowledge bases, custom personalities, and page-specific assignments—perfect for support, sales, and department-specific assistance.', 'chatbliss'),
                'key_benefits' => array(
                    __('Unlimited specialized chatbots', 'chatbliss'),
                    __('Separate Pinecone knowledge bases', 'chatbliss'),
                    __('Page-specific bot assignments', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#8b5cf6',
                'url' => 'https://chatbliss.ai/multi-bot/',
                'plugin_file' => 'chatbliss-multi-bot/chatbliss-multi-bot.php',
                'config_page' => 'chatbliss-multi-bot',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
                        'title' => __('Unlimited Bots', 'chatbliss'),
                        'desc' => __('Create specialized chatbots', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>',
                        'title' => __('Separate Knowledge', 'chatbliss'),
                        'desc' => __('Unique knowledge per bot', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>',
                        'title' => __('Page Assignments', 'chatbliss'),
                        'desc' => __('Assign bots to specific pages', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
                        'title' => __('Custom Personas', 'chatbliss'),
                        'desc' => __('Unique personality per bot', 'chatbliss'),
                    ),
                ),
            ),

            'chatbliss-trigger' => array(
                'title' => __('ChatBliss Trigger', 'chatbliss'),
                'description' => __('Turn any element into a conversation starter. Add chat trigger buttons and links throughout your website that open ChatBliss and send predefined messages—perfect for CTAs, support links, and guided experiences.', 'chatbliss'),
                'key_benefits' => array(
                    __('Simple data attribute triggers', 'chatbliss'),
                    __('Multi-Bot targeting support', 'chatbliss'),
                    __('Built-in button styles & animations', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#3ac9d1',
                'url' => 'https://chatbliss.ai/triggers/',
                'plugin_file' => 'chatbliss-trigger/chatbliss-trigger.php',
                'config_page' => 'chatbliss-triggers',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>',
                        'title' => __('Element Triggers', 'chatbliss'),
                        'desc' => __('Turn any element into a trigger', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
                        'title' => __('Preset Messages', 'chatbliss'),
                        'desc' => __('Auto-send predefined prompts', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
                        'title' => __('Multi-Bot Targeting', 'chatbliss'),
                        'desc' => __('Route to specific bots', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>',
                        'title' => __('Button Styles', 'chatbliss'),
                        'desc' => __('Built-in styles & animations', 'chatbliss'),
                    ),
                ),
            ),

            'chatbliss-anywhere' => array(
                'title' => __('ChatBliss Anywhere', 'chatbliss'),
                'sidebar_title' => __('ChatBliss Anywhere', 'chatbliss'),
                'description' => __('Deploy your AI chatbot on any website with a single script tag. Works on static HTML, Shopify, Squarespace, Wix, and custom web apps — no WordPress required on the target site. Full feature parity with Shadow DOM style isolation.', 'chatbliss'),
                'key_benefits' => array(
                    __('One script tag — works on any website', 'chatbliss'),
                    __('Shadow DOM prevents CSS conflicts', 'chatbliss'),
                    __('Domain-validated security keys', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#10b981',
                'url' => 'https://chatbliss.ai/chatbliss-anywhere-deploy-your-ai-chatbot-on-any-website-with-one-script-tag/',
                'download_url' => 'https://chatbliss.ai/chatbliss-anywhere-deploy-your-ai-chatbot-on-any-website-with-one-script-tag/',
                'plugin_file' => 'chatbliss-embed/chatbliss-embed.php',
                'config_page' => 'chatbliss-embed',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
                        'title' => __('Universal Embed', 'chatbliss'),
                        'desc' => __('One script tag on any website', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
                        'title' => __('Style Isolation', 'chatbliss'),
                        'desc' => __('Shadow DOM prevents CSS conflicts', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
                        'title' => __('Domain Security', 'chatbliss'),
                        'desc' => __('Validated keys per domain', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
                        'title' => __('Zero Dependencies', 'chatbliss'),
                        'desc' => __('Vanilla JS, no impact on Core Web Vitals', 'chatbliss'),
                    ),
                ),
            ),

            'chatbliss-woo' => array(
                'title' => __('ChatBliss WooCommerce', 'chatbliss'),
                'description' => __('Boost sales with AI-powered shopping assistance. Help customers find products, manage carts, and complete purchases—all through natural conversation.', 'chatbliss'),
                'key_benefits' => array(
                    __('Smart product recommendations', 'chatbliss'),
                    __('Cart & checkout assistance', 'chatbliss'),
                    __('Order history access', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#fa73e6',
                'url' => 'https://chatbliss.ai/woocommerce/',
                'plugin_file' => 'chatbliss-woo/chatbliss-woo.php',
                'config_page' => 'chatbliss-woo',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>',
                        'title' => __('Cart Assistant', 'chatbliss'),
                        'desc' => __('Manage cart through conversation', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>',
                        'title' => __('Product Search', 'chatbliss'),
                        'desc' => __('Smart product recommendations', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',
                        'title' => __('Checkout Help', 'chatbliss'),
                        'desc' => __('Guide customers to purchase', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>',
                        'title' => __('Order History', 'chatbliss'),
                        'desc' => __('Look up past orders in chat', 'chatbliss'),
                    ),
                ),
            ),

            'chatbliss-assistant-api' => array(
                'title' => __('ChatBliss Assistant API', 'chatbliss'),
                'description' => __('Unlock the full power of OpenAI Assistants. Bypass ChatBliss\'s knowledge base and connect directly to your custom OpenAI Assistant for advanced AI capabilities and specialized responses.', 'chatbliss'),
                'key_benefits' => array(
                    __('Custom OpenAI Assistant integration', 'chatbliss'),
                    __('Advanced AI capabilities', 'chatbliss'),
                    __('24-hour conversation persistence', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#00d4aa',
                'url' => 'https://chatbliss.ai/openai-assistants-api/',
                'plugin_file' => 'chatbliss-assistant-api/chatbliss-assistant-api.php',
                'config_page' => 'chatbliss-assistant-api',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
                        'title' => __('OpenAI Assistants', 'chatbliss'),
                        'desc' => __('Connect your custom Assistant', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
                        'title' => __('Advanced AI', 'chatbliss'),
                        'desc' => __('Full Assistant API capabilities', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
                        'title' => __('24hr Persistence', 'chatbliss'),
                        'desc' => __('Conversations persist all day', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>',
                        'title' => __('Direct Connect', 'chatbliss'),
                        'desc' => __('Bypass ChatBliss knowledge base', 'chatbliss'),
                    ),
                ),
            ),

            'chatbliss-perplexity' => array(
                'title' => __('ChatBliss Perplexity', 'chatbliss'),
                'description' => __('Give your chatbot real-time knowledge. Add powerful web search capabilities so your bot can answer questions about current events and time-sensitive information.', 'chatbliss'),
                'key_benefits' => array(
                    __('Real-time web search', 'chatbliss'),
                    __('Intent-triggered research', 'chatbliss'),
                    __('Up-to-date information', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#fa73e6',
                'url' => 'https://quickdeploywp.com/plugin/chatbliss-perplexity/',
                'plugin_file' => 'chatbliss-perplexity/chatbliss-perplexity.php',
                'config_page' => 'chatbliss-perplexity',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
                        'title' => __('Web Search', 'chatbliss'),
                        'desc' => __('Real-time internet searching', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
                        'title' => __('Intent Triggers', 'chatbliss'),
                        'desc' => __('Auto-search when needed', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
                        'title' => __('Live Data', 'chatbliss'),
                        'desc' => __('Up-to-date information always', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
                        'title' => __('Seamless Chat', 'chatbliss'),
                        'desc' => __('Results blend into conversation', 'chatbliss'),
                    ),
                ),
            ),

            'chatbliss-moderation' => array(
                'title' => __('ChatBliss Moderation', 'chatbliss'),
                'description' => __('Keep your chat clean and professional. Block unwanted users, filter inappropriate content, and ensure your chatbot represents your brand properly.', 'chatbliss'),
                'key_benefits' => array(
                    __('IP & email-based blocking', 'chatbliss'),
                    __('Content filtering', 'chatbliss'),
                    __('Spam protection', 'chatbliss')
                ),
                'license' => 'ChatBliss PRO',
                'accent' => '#fa73e6',
                'url' => 'https://quickdeploywp.com/plugin/chatbliss-moderation/',
                'plugin_file' => 'chatbliss-moderation/mx-chat-moderation.php',
                'config_page' => 'mx-chat-moderation',
                'hero_features' => array(
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
                        'title' => __('Content Filter', 'chatbliss'),
                        'desc' => __('Block inappropriate content', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>',
                        'title' => __('User Blocking', 'chatbliss'),
                        'desc' => __('IP & email-based bans', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
                        'title' => __('Spam Protection', 'chatbliss'),
                        'desc' => __('Detect and prevent spam', 'chatbliss'),
                    ),
                    array(
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>',
                        'title' => __('Brand Safety', 'chatbliss'),
                        'desc' => __('Keep chat professional', 'chatbliss'),
                    ),
                ),
            ),

        );
    }

    /**
     * Get the addons configuration array
     *
     * @return array The addons configuration
     */
    public function get_addons_config() {
        return $this->addons_config;
    }

    /**
     * Register the stylesheets for the admin area.
     */
    public function enqueue_styles() {
        wp_enqueue_style(
            'chatbliss-addons',
            plugin_dir_url(__FILE__) . '../css/admin-add-ons.css',
            array(),
            CHATBLISS_VERSION,
            'all'
        );
    }

    /**
     * Check if an addon is installed and active
     *
     * @param string $plugin_file The plugin's main file path
     * @return array Status information
     */
    private function get_addon_status($plugin_file) {
        if (!function_exists('get_plugins')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $all_plugins = get_plugins();
        $active_plugins = get_option('active_plugins', array());

        // Find the addon by iterating through configs
        $config_page = '';
        foreach ($this->addons_config as $slug => $addon) {
            if ($addon['plugin_file'] === $plugin_file) {
                $config_page = $addon['config_page'];
                break;
            }
        }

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

    /**
     * Render the Add Ons page content.
     */
    public function render_page() {
        $this->enqueue_styles();
        // Remove the sorting logic and just use the original order
        $sorted_addons = $this->addons_config;
        
        ?>
        <div class="wrap chatbliss-addons-wrapper">
                <div class="chatbliss-addons-hero">
                    <h1 class="chatbliss-main-title">
                        <span class="chatbliss-gradient-text">Power Up</span> Your Chatbot
                    </h1>
                    <p class="chatbliss-hero-subtitle">
                        <?php esc_html_e('Extend ChatBliss with these powerful extensions and unlock advanced features.', 'chatbliss'); ?>
                    </p>
                </div>
                
                <div class="chatbliss-addons-section">
                    <div class="chatbliss-addons-grid">
                        <?php foreach ($sorted_addons as $slug => $addon): ?>
                            <?php $this->render_addon_card($slug, $addon); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="chatbliss-cta-section">
                    <h2><?php esc_html_e('Ready to take your chatbot to the next level?', 'chatbliss'); ?></h2>
                    <p><?php esc_html_e('Get ChatBliss PRO today and access all premium extensions at one low price.', 'chatbliss'); ?></p>
                    <a href="https://chatbliss.ai/" class="chatbliss-cta-button" target="_blank"><?php esc_html_e('Learn More', 'chatbliss'); ?></a>
                </div>
            </div>
            <?php
        }

    /**
     * Render individual add-on card
     *
     * @param string $slug The addon slug
     * @param array  $addon The addon configuration array
     */
    private function render_addon_card($slug, $addon) {
        $status_info = $this->get_addon_status($addon['plugin_file']);
        $button_url = $status_info['status'] === 'not-installed' ? $addon['url'] : $status_info['action_url'];
        $button_target = $status_info['status'] === 'not-installed' ? '_blank' : '_self';
        
        // Check if addon is deprecated
        $is_deprecated = isset($addon['status']) && $addon['status'] === 'deprecated';
        ?>
        <div class="chatbliss-addon-card <?php echo $is_deprecated ? 'deprecated' : ''; ?>" style="--card-accent: <?php echo esc_attr($addon['accent']); ?>">
            <div class="chatbliss-addon-badge">
                <?php if ($is_deprecated): ?>
                    <?php esc_html_e('Deprecated', 'chatbliss'); ?>
                <?php else: ?>
                    <?php echo esc_html(ucfirst($addon['license'])); ?>
                <?php endif; ?>
            </div>
            <div class="chatbliss-addon-content">
                <h3 class="chatbliss-addon-title"><?php echo esc_html($addon['title']); ?></h3>
                <p class="chatbliss-addon-description"><?php echo esc_html($addon['description']); ?></p>
                
                <?php if (!empty($addon['key_benefits'])): ?>
                <div class="chatbliss-benefits-list">
                    <?php foreach ($addon['key_benefits'] as $benefit): ?>
                        <div class="chatbliss-benefit-item">
                            <span class="chatbliss-benefit-icon">✓</span>
                            <?php echo esc_html($benefit); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <div class="chatbliss-addon-footer">
                    <?php if ($is_deprecated): ?>
                        <div class="chatbliss-status-indicator deprecated">
                            <?php esc_html_e('Now Built-in', 'chatbliss'); ?>
                        </div>
                        <a href="<?php echo esc_url(admin_url('admin.php?page=chatbliss-prompts')); ?>"
                           class="chatbliss-action-button deprecated"
                           target="_self">
                            <?php esc_html_e('Go to Knowledge Tab', 'chatbliss'); ?>
                        </a>
                    <?php else: ?>
                        <div class="chatbliss-status-indicator <?php echo esc_attr($status_info['status']); ?>">
                            <?php echo esc_html(ucfirst(str_replace('-', ' ', $status_info['status']))); ?>
                        </div>
                        <a href="<?php echo esc_url($button_url); ?>"
                           class="chatbliss-action-button"
                           target="<?php echo esc_attr($button_target); ?>"
                           data-action="<?php echo esc_attr($status_info['status']); ?>">
                            <?php echo esc_html($status_info['action_text']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }

}