/**
 * ChatBliss Transcripts Page JavaScript - v3.0
 * Split-panel layout with chat list and conversation view
 */
jQuery(document).ready(function($) {
    // ==========================================================================
    // Sidebar Navigation
    // ==========================================================================

    // Desktop sidebar navigation
    $('.chatbliss-nav-link').on('click', function(e) {
        e.preventDefault();
        const target = $(this).data('target');

        // Update active states
        $('.chatbliss-nav-link').removeClass('active');
        $(this).addClass('active');

        // Show target section
        $('.chatbliss-section').removeClass('active');
        $('#' + target).addClass('active');

        // Reset scroll position of content area
        $('.chatbliss-content').scrollTop(0);

        // Also update mobile nav if open
        $('.chatbliss-mobile-nav-link').removeClass('active');
        $('.chatbliss-mobile-nav-link[data-target="' + target + '"]').addClass('active');

        // Load transcripts when switching to all-chats
        if (target === 'all-chats' && !transcriptsLoaded) {
            loadChatList(1, '');
        }
    });

    // Mobile menu toggle
    $('.chatbliss-mobile-menu-btn').on('click', function() {
        $('.chatbliss-mobile-menu').addClass('open');
        $('.chatbliss-mobile-overlay').addClass('open');
    });

    // Close mobile menu
    $('.chatbliss-mobile-menu-close, .chatbliss-mobile-overlay').on('click', function() {
        $('.chatbliss-mobile-menu').removeClass('open');
        $('.chatbliss-mobile-overlay').removeClass('open');
    });

    // Mobile navigation
    $('.chatbliss-mobile-nav-link').on('click', function(e) {
        e.preventDefault();
        const target = $(this).data('target');

        $('.chatbliss-mobile-nav-link').removeClass('active');
        $(this).addClass('active');

        $('.chatbliss-section').removeClass('active');
        $('#' + target).addClass('active');

        // Reset scroll position of content area
        $('.chatbliss-content').scrollTop(0);

        $('.chatbliss-nav-link').removeClass('active');
        $('.chatbliss-nav-link[data-target="' + target + '"]').addClass('active');

        $('.chatbliss-mobile-menu').removeClass('open');
        $('.chatbliss-mobile-overlay').removeClass('open');
    });

    // Quick action buttons
    $('.chatbliss-quick-action-btn[data-action="view-chats"]').on('click', function() {
        $('.chatbliss-nav-link[data-target="all-chats"]').trigger('click');
    });

    $('.chatbliss-quick-action-btn[data-action="settings"]').on('click', function() {
        $('.chatbliss-nav-link[data-target="notifications"]').trigger('click');
    });

    // ==========================================================================
    // Mobile Panel Management
    // ==========================================================================

    function isMobile() {
        return window.innerWidth <= 782;
    }

    function showMobileConversationPanel() {
        if (isMobile()) {
            $('.chatbliss-chat-list-panel').addClass('panel-hidden');
            $('#chatbliss-conversation-panel').addClass('panel-active');
            $('#chatbliss-transcript-back-btn').show();
        }
    }

    function hideMobileConversationPanel() {
        if (isMobile()) {
            $('#chatbliss-conversation-panel').removeClass('panel-active');
            $('.chatbliss-chat-list-panel').removeClass('panel-hidden');
            $('#chatbliss-transcript-back-btn').hide();
        }
    }

    // Mobile back button handler
    $('#chatbliss-transcript-back-btn').on('click', function(e) {
        e.preventDefault();
        hideMobileConversationPanel();
        $('.chatbliss-chat-item').removeClass('active');
        currentSessionId = null;
    });

    // Handle window resize
    $(window).on('resize', function() {
        if (!isMobile()) {
            // Reset panel states when switching to desktop
            $('.chatbliss-chat-list-panel').removeClass('panel-hidden');
            $('#chatbliss-conversation-panel').removeClass('panel-active');
            $('#chatbliss-transcript-back-btn').hide();
        }
        updateMobileViewportHeight();
    });

    // Fix for mobile browser address bar - sets CSS custom property for accurate viewport height
    function updateMobileViewportHeight() {
        if (isMobile()) {
            // Use visualViewport if available (most reliable for mobile)
            const vh = window.visualViewport ? window.visualViewport.height : window.innerHeight;
            document.documentElement.style.setProperty('--chatbliss-mobile-vh', vh + 'px');
        }
    }

    // Update on load and viewport changes
    updateMobileViewportHeight();
    if (window.visualViewport) {
        window.visualViewport.addEventListener('resize', updateMobileViewportHeight);
    }

    // ==========================================================================
    // Chat List - Split Panel
    // ==========================================================================

    let currentPage = 1;
    const perPage = 50;
    let totalPages = 1;
    let currentSessionId = null;
    let transcriptsLoaded = false;
    let selectedSessions = new Set();
    let currentSortOrder = 'desc'; // newest first

    // Load chat list on page load
    loadChatList(1, '');

    // Search functionality with debounce
    let searchTimeout;
    $('#chatbliss-search-transcripts').on('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = $(this).val().toLowerCase();

        searchTimeout = setTimeout(function() {
            currentPage = 1;
            loadChatList(currentPage, searchTerm);
        }, 300);
    });

    // Refresh button
    $('#chatbliss-refresh-list').on('click', function() {
        const $btn = $(this);
        $btn.addClass('spinning');
        loadChatList(currentPage, $('#chatbliss-search-transcripts').val());
        setTimeout(() => $btn.removeClass('spinning'), 500);
    });

    // ==========================================================================
    // Bulk Selection & Actions
    // ==========================================================================

    // Select all checkbox
    $('#chatbliss-select-all').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.chatbliss-chat-checkbox').prop('checked', isChecked);

        if (isChecked) {
            $('.chatbliss-chat-item').each(function() {
                // Use .attr() — jQuery's .data() coerces "null"/"true"/numeric strings to JS types,
                // which causes fetch/delete of those sessions to silently fail.
                selectedSessions.add($(this).attr('data-session-id'));
                $(this).addClass('selected');
            });
            $('#chatbliss-chat-list').addClass('selection-mode');
        } else {
            selectedSessions.clear();
            $('.chatbliss-chat-item').removeClass('selected');
            $('#chatbliss-chat-list').removeClass('selection-mode');
        }

        updateSelectionUI();
    });

    // Update selection UI
    function updateSelectionUI() {
        const count = selectedSessions.size;
        const $countEl = $('#chatbliss-selected-count');
        const $deleteBtn = $('#chatbliss-delete-selected');

        if (count > 0) {
            $countEl.text(count + ' selected').addClass('has-selection');
            $deleteBtn.prop('disabled', false);
            $('#chatbliss-chat-list').addClass('selection-mode');
        } else {
            $countEl.removeClass('has-selection');
            $deleteBtn.prop('disabled', true);
            $('#chatbliss-chat-list').removeClass('selection-mode');
        }

        // Update select all checkbox state
        const totalItems = $('.chatbliss-chat-checkbox').length;
        const checkedItems = $('.chatbliss-chat-checkbox:checked').length;
        $('#chatbliss-select-all').prop('checked', totalItems > 0 && checkedItems === totalItems);
        $('#chatbliss-select-all').prop('indeterminate', checkedItems > 0 && checkedItems < totalItems);
    }

    // Sort button
    $('#chatbliss-sort-btn').on('click', function() {
        currentSortOrder = currentSortOrder === 'desc' ? 'asc' : 'desc';
        $(this).find('svg').css('transform', currentSortOrder === 'asc' ? 'rotate(180deg)' : 'rotate(0deg)');
        loadChatList(currentPage, $('#chatbliss-search-transcripts').val());
    });

    // Delete selected button — opens the shared confirm modal with the "also delete lead" checkbox.
    $('#chatbliss-delete-selected').on('click', function() {
        const count = selectedSessions.size;
        if (count === 0) return;
        openTranscriptConfirm(Array.from(selectedSessions), count);
    });

    // Transcript delete confirm (shared by bulk + individual) ---------------------------
    let transcriptConfirmSessionIds = [];

    function openTranscriptConfirm(sessionIds, count) {
        transcriptConfirmSessionIds = sessionIds.slice();
        const n = count || sessionIds.length;
        $('#chatbliss-transcript-confirm-title').text(n === 1 ? 'Delete conversation?' : 'Delete ' + n + ' conversations?');
        $('#chatbliss-transcript-confirm-body').text(
            n === 1
                ? 'This removes the conversation and its messages.'
                : 'This removes ' + n + ' conversations and their messages.'
        );
        $('#chatbliss-transcript-also-delete-lead').prop('checked', false);
        $('#chatbliss-transcript-confirm').fadeIn(120);
    }

    function closeTranscriptConfirm() {
        $('#chatbliss-transcript-confirm').fadeOut(120);
        transcriptConfirmSessionIds = [];
    }

    $(document).on('click', '[data-chatbliss-transcript-close]', closeTranscriptConfirm);

    $('#chatbliss-transcript-confirm-go').on('click', function() {
        const ids = transcriptConfirmSessionIds.slice();
        if (!ids.length) { closeTranscriptConfirm(); return; }
        const alsoDeleteLead = $('#chatbliss-transcript-also-delete-lead').is(':checked');
        closeTranscriptConfirm();
        deleteMultipleSessions(ids, alsoDeleteLead);
    });

    // Delete multiple sessions
    function deleteMultipleSessions(sessionIds, alsoDeleteLead) {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'chatbliss_delete_chat_history',
                delete_session_ids: sessionIds,
                also_delete_lead: alsoDeleteLead ? '1' : '0',
                security: $('#chatbliss_delete_chat_nonce').val()
            },
            success: function(response) {
                try {
                    const jsonResponse = typeof response === 'object' ? response : JSON.parse(response);

                    if (jsonResponse.success) {
                        // Clear selection
                        selectedSessions.clear();
                        $('#chatbliss-select-all').prop('checked', false);
                        updateSelectionUI();

                        // If current conversation was deleted, reset panel
                        if (sessionIds.includes(currentSessionId)) {
                            currentSessionId = null;
                            $('#chatbliss-conversation-content').hide();
                            $('#chatbliss-conversation-empty').show();
                            $('#chatbliss-details-drawer').hide();
                        }

                        // Reload list
                        loadChatList(currentPage, $('#chatbliss-search-transcripts').val());

                        // The Leads tab shares this data (Chat deleted pill, nav badge,
                        // stats) — invalidate it so switching tabs re-fetches instead of
                        // showing stale "active lead" rows.
                        invalidateLeadsData();
                    } else if (jsonResponse.error) {
                        alert('Error: ' + jsonResponse.error);
                    }
                } catch (e) {
                    alert('An error occurred while processing the response.');
                }
            },
            error: function() {
                alert('An error occurred while deleting conversations.');
            }
        });
    }

    // Load chat list function
    function loadChatList(page, searchTerm) {
        const $container = $('#chatbliss-chat-list');
        $container.html('<div class="chatbliss-list-loading"><span class="spinner is-active"></span></div>');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'chatbliss_fetch_chat_history',
                page: page,
                per_page: perPage,
                search: searchTerm,
                sort_order: currentSortOrder
            },
            success: function(response) {
                transcriptsLoaded = true;

                if (response.success && response.sessions && response.sessions.length > 0) {
                    renderChatList(response.sessions);
                    currentPage = response.page;
                    totalPages = response.total_pages;
                    updateChatCount(response.showing_start, response.showing_end, response.total_sessions);
                    renderPagination(response.page, response.total_pages, searchTerm);
                } else {
                    $container.html('<div class="chatbliss-list-empty"><p>No chats found</p></div>');
                    updateChatCount(0, 0, 0);
                    $('#chatbliss-pagination').html('');
                }
            },
            error: function() {
                $container.html('<div class="chatbliss-list-empty"><p>Error loading chats</p></div>');
            }
        });
    }

    // Render chat list items
    function renderChatList(sessions) {
        const $container = $('#chatbliss-chat-list');
        let html = '';

        sessions.forEach(function(session) {
            const isActive = session.session_id === currentSessionId ? ' active' : '';
            const isSelected = selectedSessions.has(session.session_id) ? ' selected' : '';
            const isChecked = selectedSessions.has(session.session_id) ? ' checked' : '';
            html += `
                <div class="chatbliss-chat-item${isActive}${isSelected}" data-session-id="${escapeHtml(session.session_id)}">
                    <input type="checkbox" class="chatbliss-chat-checkbox"${isChecked}>
                    <div class="chatbliss-chat-avatar">
                        <span>${escapeHtml(session.initials)}</span>
                    </div>
                    <div class="chatbliss-chat-info">
                        <div class="chatbliss-chat-name">${escapeHtml(session.display_name)}</div>
                        <div class="chatbliss-chat-preview">${escapeHtml(session.preview)}</div>
                    </div>
                    <div class="chatbliss-chat-meta">
                        <span class="chatbliss-chat-time">${escapeHtml(session.time_display)}</span>
                        <span class="chatbliss-chat-count">${session.message_count}</span>
                    </div>
                </div>
            `;
        });

        $container.html(html);

        // Attach checkbox handlers
        $('.chatbliss-chat-checkbox').on('click', function(e) {
            e.stopPropagation(); // Prevent triggering chat item click
            const $item = $(this).closest('.chatbliss-chat-item');
            const sessionId = $item.attr('data-session-id');

            if ($(this).is(':checked')) {
                selectedSessions.add(sessionId);
                $item.addClass('selected');
            } else {
                selectedSessions.delete(sessionId);
                $item.removeClass('selected');
            }

            updateSelectionUI();
        });

        // Attach click handlers for selecting chat
        $('.chatbliss-chat-item').on('click', function(e) {
            // Don't trigger if clicking on checkbox
            if ($(e.target).is('.chatbliss-chat-checkbox')) return;

            const sessionId = $(this).attr('data-session-id');
            selectChat(sessionId);

            // Update active state
            $('.chatbliss-chat-item').removeClass('active');
            $(this).addClass('active');

            // Show conversation panel on mobile
            showMobileConversationPanel();
        });

        // Update selection UI after render
        updateSelectionUI();
    }

    // Update chat count display
    function updateChatCount(start, end, total) {
        if (total === 0) {
            $('#chatbliss-chat-count').text('0 chats');
        } else {
            $('#chatbliss-chat-count').text(`${start}-${end} / ${total} chats`);
        }
    }

    // Render pagination
    function renderPagination(currentPage, totalPages, searchTerm) {
        const $container = $('#chatbliss-pagination');

        if (totalPages <= 1) {
            $container.html('');
            return;
        }

        let html = '<div class="chatbliss-pagination-btns">';

        if (currentPage > 1) {
            html += `<button class="chatbliss-page-btn" data-page="${currentPage - 1}">&laquo;</button>`;
        }

        html += `<span class="chatbliss-page-info">${currentPage} / ${totalPages}</span>`;

        if (currentPage < totalPages) {
            html += `<button class="chatbliss-page-btn" data-page="${currentPage + 1}">&raquo;</button>`;
        }

        html += '</div>';
        $container.html(html);

        // Pagination click handlers
        $('.chatbliss-page-btn').on('click', function() {
            const pageNum = $(this).data('page');
            loadChatList(pageNum, searchTerm);
        });
    }

    // ==========================================================================
    // Conversation Panel
    // ==========================================================================

    // Select and load a chat conversation
    function selectChat(sessionId) {
        currentSessionId = sessionId;

        // Reset translation state when selecting new chat
        if (typeof resetTranslationState === 'function') {
            resetTranslationState();
        }

        // Show loading in conversation panel
        $('#chatbliss-conversation-empty').hide();
        $('#chatbliss-conversation-content').show();
        $('#chatbliss-messages-area').html('<div class="chatbliss-messages-loading"><span class="spinner is-active"></span> Loading conversation...</div>');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'chatbliss_fetch_conversation',
                session_id: sessionId
            },
            success: function(response) {
                if (response.success) {
                    renderConversation(response);
                    // Load saved translation after rendering
                    if (typeof loadSavedTranslation === 'function') {
                        setTimeout(function() {
                            loadSavedTranslation(sessionId);
                        }, 100);
                    }
                } else {
                    $('#chatbliss-messages-area').html('<div class="chatbliss-messages-error">Failed to load conversation</div>');
                }
            },
            error: function() {
                $('#chatbliss-messages-area').html('<div class="chatbliss-messages-error">Error loading conversation</div>');
            }
        });
    }

    // Render conversation content
    function renderConversation(data) {
        // Update header
        $('#chatbliss-user-avatar span').text(data.user.initials);
        $('#chatbliss-user-name').text(data.user.name);
        $('#chatbliss-user-meta').text(data.user.sub);

        // Update details drawer
        $('#chatbliss-detail-messages').text(data.message_count);
        $('#chatbliss-detail-started').text(data.started);

        if (data.page.url) {
            $('#chatbliss-detail-page').html(`<a href="${escapeHtml(data.page.url)}" target="_blank">${escapeHtml(data.page.title || data.page.url)}</a>`);
        } else {
            $('#chatbliss-detail-page').text('-');
        }

        if (data.user.email) {
            $('#chatbliss-detail-email').text(data.user.email);
            $('#chatbliss-detail-email-row').show();
        } else {
            $('#chatbliss-detail-email-row').hide();
        }

        // Clicked links
        if (data.clicked_urls && data.clicked_urls.length > 0) {
            let linksHtml = '';
            data.clicked_urls.forEach(function(url) {
                linksHtml += `<a href="${escapeHtml(url)}" target="_blank" class="chatbliss-clicked-link">${escapeHtml(url)}</a>`;
            });
            $('#chatbliss-clicked-links').html(linksHtml);
            $('#chatbliss-clicked-section').show();
        } else {
            $('#chatbliss-clicked-section').hide();
        }

        // Render messages
        let messagesHtml = '';
        data.messages.forEach(function(msg) {
            if (msg.is_user) {
                messagesHtml += `
                    <div class="chatbliss-message chatbliss-message-user" data-message-id="${msg.id}">
                        <div class="chatbliss-message-row">
                            <div class="chatbliss-message-bubble">
                                ${msg.content}
                            </div>
                        </div>
                        <div class="chatbliss-message-time">${escapeHtml(msg.timestamp)}</div>
                    </div>
                `;
            } else {
                const ragLink = msg.has_rag ? `<a href="#" class="chatbliss-rag-link" data-message-id="${msg.id}">Sources</a>` : '';
                messagesHtml += `
                    <div class="chatbliss-message chatbliss-message-bot" data-message-id="${msg.id}">
                        <div class="chatbliss-message-header">
                            <span class="chatbliss-bot-label">AI Assistant</span>
                            ${ragLink}
                        </div>
                        <div class="chatbliss-message-row">
                            <div class="chatbliss-message-bubble">
                                ${msg.content}
                            </div>
                        </div>
                        <div class="chatbliss-message-time">${escapeHtml(msg.timestamp)}</div>
                    </div>
                `;
            }
        });

        $('#chatbliss-messages-area').html(messagesHtml);

        // Scroll to bottom
        const $area = $('#chatbliss-messages-area');
        $area.scrollTop($area[0].scrollHeight);

        // Attach RAG link handlers
        $('.chatbliss-rag-link').on('click', function(e) {
            e.preventDefault();
            const messageId = $(this).data('message-id');
            if (messageId) {
                openRagContextModal(messageId);
            }
        });
    }

    // Toggle details drawer
    $('#chatbliss-toggle-details').on('click', function() {
        const $drawer = $('#chatbliss-details-drawer');
        const $btn = $(this);

        if ($drawer.is(':visible')) {
            $drawer.slideUp(200);
            $btn.removeClass('active');
        } else {
            $drawer.slideDown(200);
            $btn.addClass('active');
        }
    });

    // Delete current chat — opens the shared confirm modal.
    $('#chatbliss-delete-current').on('click', function() {
        if (!currentSessionId) return;
        openTranscriptConfirm([currentSessionId], 1);
    });

    // Delete session function
    function deleteSession(sessionId, alsoDeleteLead) {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'chatbliss_delete_chat_history',
                delete_session_ids: [sessionId],
                also_delete_lead: alsoDeleteLead ? '1' : '0',
                security: $('#chatbliss_delete_chat_nonce').val()
            },
            success: function(response) {
                try {
                    const jsonResponse = typeof response === 'object' ? response : JSON.parse(response);

                    if (jsonResponse.success) {
                        // Reset conversation panel
                        currentSessionId = null;
                        $('#chatbliss-conversation-content').hide();
                        $('#chatbliss-conversation-empty').show();
                        $('#chatbliss-details-drawer').hide();

                        // Reload list
                        loadChatList(currentPage, $('#chatbliss-search-transcripts').val());
                    } else if (jsonResponse.error) {
                        alert('Error: ' + jsonResponse.error);
                    }
                } catch (e) {
                    alert('An error occurred while processing the response.');
                }
            },
            error: function() {
                alert('An error occurred while deleting the conversation.');
            }
        });
    }

    // ==========================================================================
    // Export Functionality
    // ==========================================================================

    $('#chatbliss-export-btn, #chatbliss-export-current').on('click', function() {
        const $button = $(this);
        $button.prop('disabled', true).addClass('loading');

        const $form = $('<form>', {
            method: 'post',
            action: ajaxurl
        });

        $form.append($('<input>', {
            type: 'hidden',
            name: 'action',
            value: 'chatbliss_export_transcripts'
        }));

        $form.append($('<input>', {
            type: 'hidden',
            name: 'security',
            value: chatblissAdmin.export_nonce
        }));

        $form.appendTo('body').submit();

        setTimeout(function() {
            $button.prop('disabled', false).removeClass('loading');
        }, 2000);
    });

    // ==========================================================================
    // Translation Functionality
    // ==========================================================================

    // Store original messages for reverting
    let originalMessages = null;
    let isTranslated = false;
    let currentTranslationLang = null;

    // Load saved language preference from localStorage
    const savedLang = localStorage.getItem('chatbliss_translate_lang');
    if (savedLang) {
        $('#chatbliss-translate-lang').val(savedLang);
    }

    // Save language preference when changed
    $('#chatbliss-translate-lang').on('change', function() {
        localStorage.setItem('chatbliss_translate_lang', $(this).val());
    });

    // Apply translations to messages
    function applyTranslations(translations) {
        // Store original messages if not already stored
        if (!originalMessages) {
            originalMessages = [];
            $('#chatbliss-messages-area .chatbliss-message-bubble').each(function() {
                originalMessages.push($(this).html());
            });
        }

        // Apply translations
        translations.forEach(function(item) {
            const $bubble = $('#chatbliss-messages-area .chatbliss-message-bubble').eq(item.index);
            if ($bubble.length) {
                $bubble.html(item.translated);
                $bubble.addClass('translated');
            }
        });

        isTranslated = true;
        $('#chatbliss-show-original-btn').show();
    }

    // Load saved translation for current session
    function loadSavedTranslation(sessionId) {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'chatbliss_get_transcript_translation',
                session_id: sessionId
            },
            success: function(response) {
                if (response.success && response.has_translation) {
                    currentTranslationLang = response.language;
                    applyTranslations(response.translations);
                    // Update language selector to show saved language
                    $('#chatbliss-translate-lang').val(response.language);
                }
            }
        });
    }

    // Translate button click handler
    $('#chatbliss-translate-btn').on('click', function() {
        if (!currentSessionId) return;

        const $btn = $(this);
        const targetLang = $('#chatbliss-translate-lang').val();

        // Disable button and show loading state
        $btn.prop('disabled', true);
        $btn.find('.chatbliss-translate-text').text('Translating...');
        $btn.find('svg').addClass('chatbliss-translate-spinner');

        // Store original messages before translation
        if (!originalMessages) {
            originalMessages = [];
            $('#chatbliss-messages-area .chatbliss-message-bubble').each(function() {
                originalMessages.push($(this).html());
            });
        }

        // If already translated, restore originals first before re-translating
        if (isTranslated) {
            $('#chatbliss-messages-area .chatbliss-message-bubble').each(function(index) {
                if (originalMessages[index]) {
                    $(this).html(originalMessages[index]);
                    $(this).removeClass('translated');
                }
            });
        }

        // Collect all message content (from originals)
        const messages = [];
        originalMessages.forEach(function(html, index) {
            // Create temp element to get text content
            const $temp = $('<div>').html(html);
            messages.push({
                index: index,
                content: $temp.text().trim()
            });
        });

        // Send translation request
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'chatbliss_translate_messages',
                session_id: currentSessionId,
                target_lang: targetLang,
                messages: JSON.stringify(messages),
                security: chatblissAdmin.translate_nonce || ''
            },
            success: function(response) {
                if (response.success && response.translations) {
                    currentTranslationLang = response.language;
                    applyTranslations(response.translations);
                    $btn.find('.chatbliss-translate-text').text('Translate');
                } else {
                    alert(response.error || 'Translation failed. Please try again.');
                    $btn.find('.chatbliss-translate-text').text('Translate');
                }
            },
            error: function() {
                alert('Translation request failed. Please try again.');
                $btn.find('.chatbliss-translate-text').text('Translate');
            },
            complete: function() {
                $btn.prop('disabled', false);
                $btn.find('svg').removeClass('chatbliss-translate-spinner');
            }
        });
    });

    // Show original button click handler
    $('#chatbliss-show-original-btn').on('click', function() {
        if (!originalMessages) return;

        // Restore original messages
        $('#chatbliss-messages-area .chatbliss-message-bubble').each(function(index) {
            if (originalMessages[index]) {
                $(this).html(originalMessages[index]);
                $(this).removeClass('translated');
            }
        });

        isTranslated = false;
        $(this).hide();
    });

    // Reset translation state (called when selecting new chat)
    function resetTranslationState() {
        originalMessages = null;
        isTranslated = false;
        currentTranslationLang = null;
        $('#chatbliss-show-original-btn').hide();
    }

    // Make functions available to selectChat
    window.resetTranslationState = resetTranslationState;
    window.loadSavedTranslation = loadSavedTranslation;

    // ==========================================================================
    // RAG Context Modal (Sources & Actions Tabs)
    // ==========================================================================

    function openRagContextModal(messageId) {
        const $modal = $('#chatbliss-rag-modal');
        const $loading = $modal.find('.chatbliss-rag-loading');
        const $sourcesContent = $modal.find('.chatbliss-rag-content');
        const $actionsContent = $modal.find('.chatbliss-actions-content');

        // Reset to Sources tab
        $modal.find('.chatbliss-context-tab').removeClass('active');
        $modal.find('.chatbliss-context-tab[data-tab="sources"]').addClass('active');
        $('#chatbliss-tab-sources').show();
        $('#chatbliss-tab-actions').hide();

        // Reset badge counts
        $('#chatbliss-sources-count, #chatbliss-actions-count').hide().text('0');

        $modal.fadeIn(200);
        $loading.show();
        $sourcesContent.html('');
        $actionsContent.html('');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'chatbliss_get_rag_context',
                message_id: messageId
            },
            success: function(response) {
                $loading.hide();

                if (response.success && response.data) {
                    // Render sources tab
                    renderRagContext(response.data, $sourcesContent);

                    // Render actions tab
                    renderActionsContext(response.data, $actionsContent);

                    // Update badge counts
                    const sourcesCount = response.data.top_matches ? response.data.top_matches.length : 0;
                    const actionsCount = response.data.action_analysis ? response.data.action_analysis.length : 0;

                    if (sourcesCount > 0) {
                        $('#chatbliss-sources-count').text(sourcesCount).show();
                    }
                    if (actionsCount > 0) {
                        $('#chatbliss-actions-count').text(actionsCount).show();
                    }
                } else {
                    $sourcesContent.html('<div class="chatbliss-rag-error">Unable to load document context.</div>');
                    $actionsContent.html('<div class="chatbliss-rag-error">No action data available.</div>');
                }
            },
            error: function() {
                $loading.hide();
                $sourcesContent.html('<div class="chatbliss-rag-error">Error loading context. Please try again.</div>');
                $actionsContent.html('<div class="chatbliss-rag-error">Error loading context. Please try again.</div>');
            }
        });
    }

    // Tab switching
    $(document).on('click', '.chatbliss-context-tab', function() {
        const $tab = $(this);
        const tabName = $tab.data('tab');

        // Update active tab
        $('.chatbliss-context-tab').removeClass('active');
        $tab.addClass('active');

        // Show/hide content
        $('.chatbliss-tab-content').hide();
        $('#chatbliss-tab-' + tabName).show();
    });

    function renderRagContext(data, $container) {
        let html = '';

        // Check if we have any source data
        if (!data.top_matches || data.top_matches.length === 0) {
            html += '<div class="chatbliss-no-results"><p>No document matches found for this response.</p></div>';
            $container.html(html);
            return;
        }

        html += '<div class="chatbliss-rag-summary">';
        html += '<div class="chatbliss-rag-summary-item"><span class="chatbliss-rag-label">Knowledge Base:</span> <span class="chatbliss-rag-value">' + escapeHtml(data.knowledge_base_type || 'WordPress Database') + '</span></div>';
        html += '<div class="chatbliss-rag-summary-item"><span class="chatbliss-rag-label">Similarity Threshold:</span> <span class="chatbliss-rag-value">' + Math.round((data.similarity_threshold || 0.35) * 100) + '%</span></div>';
        html += '<div class="chatbliss-rag-summary-item"><span class="chatbliss-rag-label">Documents Checked:</span> <span class="chatbliss-rag-value">' + (data.total_documents_checked || 0) + '</span></div>';
        html += '</div>';

        const groupedByUrl = {};

        data.top_matches.forEach(function(match) {
            const url = match.source_display || 'Unknown';
            if (!groupedByUrl[url]) {
                groupedByUrl[url] = {
                    url: url,
                    isUrl: url.startsWith('http'),
                    bestScore: 0,
                    usedForContext: false,
                    matchedChunks: []
                };
            }

            if (match.similarity_percentage > groupedByUrl[url].bestScore) {
                groupedByUrl[url].bestScore = match.similarity_percentage;
            }

            if (match.used_for_context) {
                groupedByUrl[url].usedForContext = true;
            }

            groupedByUrl[url].matchedChunks.push({
                chunkIndex: match.chunk_index,
                score: match.similarity_percentage,
                usedForContext: match.used_for_context
            });
        });

        const urlGroups = Object.values(groupedByUrl).sort((a, b) => b.bestScore - a.bestScore);
        const usedUrlCount = data.sources_used > 0 ? data.sources_used : urlGroups.filter(g => g.usedForContext).length;
        const chunksInfo = data.total_chunks_used > 0 ? data.total_chunks_used + ' chunks sent to AI' : '';

        html += '<div class="chatbliss-rag-matches">';
        html += '<h3>Retrieved Documents</h3>';
        html += '<p style="color: var(--chatbliss-text-secondary); font-size: 13px; margin-bottom: 16px;">' + usedUrlCount + ' source' + (usedUrlCount === 1 ? '' : 's') + ' used for response' + (chunksInfo ? ' &middot; ' + chunksInfo : '') + '</p>';

        urlGroups.forEach(function(group) {
            const cardClass = group.usedForContext ? 'chatbliss-rag-match-used' : 'chatbliss-rag-match-below';
            const statusIcon = group.usedForContext ? '&#10003;' : '&#10007;';
            const statusLabel = group.usedForContext ? 'Used' : 'Not Used';

            html += '<div class="chatbliss-rag-match-card ' + cardClass + '">';
            html += '<div class="chatbliss-rag-match-header">';
            html += '<span class="chatbliss-rag-match-score">' + group.bestScore + '%</span>';

            if (group.matchedChunks.length > 1) {
                html += '<span class="chatbliss-rag-chunk-badge">' + group.matchedChunks.length + ' chunks</span>';
            }

            html += '<span class="chatbliss-rag-match-status ' + (group.usedForContext ? 'status-used' : 'status-below') + '">' + statusIcon + ' ' + statusLabel + '</span>';
            html += '</div>';

            html += '<div class="chatbliss-rag-match-source">';
            if (group.isUrl) {
                html += '<a href="' + escapeHtml(group.url) + '" target="_blank">' + escapeHtml(group.url) + '</a>';
            } else {
                html += escapeHtml(group.url);
            }
            html += '</div>';
            html += '</div>';
        });

        html += '</div>';
        $container.html(html);
    }

    function renderActionsContext(data, $container) {
        let html = '';

        // Check if we have action analysis data
        if (!data.action_analysis || data.action_analysis.length === 0) {
            html += '<div class="chatbliss-no-results"><p>No action analysis available for this message.</p><p style="color: var(--chatbliss-text-secondary); font-size: 13px; margin-top: 8px;">Actions are only evaluated when enabled in your bot configuration.</p></div>';
            $container.html(html);
            return;
        }

        const actions = data.action_analysis;
        const triggeredAction = actions.find(a => a.triggered);
        const actionsAboveThreshold = actions.filter(a => a.above_threshold).length;

        // Summary section
        html += '<div class="chatbliss-rag-summary">';
        html += '<div class="chatbliss-rag-summary-item"><span class="chatbliss-rag-label">Actions Evaluated:</span> <span class="chatbliss-rag-value">' + actions.length + '</span></div>';
        html += '<div class="chatbliss-rag-summary-item"><span class="chatbliss-rag-label">Above Threshold:</span> <span class="chatbliss-rag-value">' + actionsAboveThreshold + '</span></div>';
        if (triggeredAction) {
            html += '<div class="chatbliss-rag-summary-item"><span class="chatbliss-rag-label">Triggered:</span> <span class="chatbliss-rag-value" style="color: #10b981; font-weight: 600;">' + escapeHtml(triggeredAction.intent_label) + '</span></div>';
        }
        html += '</div>';

        // Actions list
        html += '<div class="chatbliss-rag-matches">';
        html += '<h3>Action Scores</h3>';
        html += '<p style="color: var(--chatbliss-text-secondary); font-size: 13px; margin-bottom: 16px;">Showing all evaluated actions sorted by similarity score</p>';

        actions.forEach(function(action) {
            let cardClass = 'chatbliss-rag-match-below';
            let statusIcon = '&#10007;';
            let statusLabel = 'Below Threshold';

            if (action.triggered) {
                cardClass = 'chatbliss-action-triggered';
                statusIcon = '&#9889;';
                statusLabel = 'Triggered';
            } else if (action.above_threshold) {
                cardClass = 'chatbliss-rag-match-used';
                statusIcon = '&#10003;';
                statusLabel = 'Above Threshold';
            }

            html += '<div class="chatbliss-rag-match-card ' + cardClass + '">';
            html += '<div class="chatbliss-rag-match-header">';
            html += '<span class="chatbliss-rag-match-score">' + action.similarity_percentage + '%</span>';
            html += '<span class="chatbliss-action-threshold-badge">Threshold: ' + action.threshold_percentage + '%</span>';
            html += '<span class="chatbliss-rag-match-status ' + (action.triggered ? 'status-triggered' : (action.above_threshold ? 'status-used' : 'status-below')) + '">' + statusIcon + ' ' + statusLabel + '</span>';
            html += '</div>';

            html += '<div class="chatbliss-action-details">';
            html += '<div class="chatbliss-action-label">' + escapeHtml(action.intent_label) + '</div>';
            html += '<div class="chatbliss-action-callback"><span class="chatbliss-action-callback-label">Callback:</span> ' + escapeHtml(action.callback_function) + '</div>';
            html += '</div>';

            // Score bar visualization
            const scoreBarWidth = Math.min(action.similarity_percentage, 100);
            const thresholdPos = Math.min(action.threshold_percentage, 100);
            html += '<div class="chatbliss-action-score-bar">';
            html += '<div class="chatbliss-action-score-fill" style="width: ' + scoreBarWidth + '%;"></div>';
            html += '<div class="chatbliss-action-threshold-marker" style="left: ' + thresholdPos + '%;"></div>';
            html += '</div>';

            html += '</div>';
        });

        html += '</div>';
        $container.html(html);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Close RAG modal
    $('.chatbliss-modal-close').on('click', function() {
        $(this).closest('.chatbliss-modal-overlay').fadeOut(200);
    });

    $('.chatbliss-modal-overlay').on('click', function(e) {
        if ($(e.target).is('.chatbliss-modal-overlay')) {
            $(this).fadeOut(200);
        }
    });

    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') {
            $('.chatbliss-modal-overlay').fadeOut(200);
        }
    });

    // ==========================================================================
    // Activity Chart
    // ==========================================================================

    // Simple chart implementation (no external dependencies)
    class SimpleChart {
        constructor(canvas, config) {
            this.canvas = canvas;
            this.ctx = canvas.getContext('2d');
            this.config = config;
            this.padding = { top: 20, right: 20, bottom: 40, left: 50 };
            this.render();
        }

        destroy() {
            this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
        }

        render() {
            const dpr = window.devicePixelRatio || 1;
            const rect = this.canvas.getBoundingClientRect();

            this.canvas.width = rect.width * dpr;
            this.canvas.height = rect.height * dpr;
            this.ctx.scale(dpr, dpr);

            this.canvas.style.width = rect.width + 'px';
            this.canvas.style.height = rect.height + 'px';

            const width = rect.width - this.padding.left - this.padding.right;
            const height = rect.height - this.padding.top - this.padding.bottom;

            // Find max value
            let maxValue = 0;
            this.config.datasets.forEach(dataset => {
                const max = Math.max(...dataset.data);
                if (max > maxValue) maxValue = max;
            });

            // Add some padding to max value
            maxValue = Math.ceil(maxValue * 1.1);
            if (maxValue === 0) maxValue = 10;

            // Draw grid lines
            this.ctx.strokeStyle = '#e5e7eb';
            this.ctx.lineWidth = 1;
            const gridLines = 5;

            for (let i = 0; i <= gridLines; i++) {
                const y = this.padding.top + (height / gridLines) * i;
                this.ctx.beginPath();
                this.ctx.moveTo(this.padding.left, y);
                this.ctx.lineTo(this.padding.left + width, y);
                this.ctx.stroke();

                // Draw y-axis labels
                const value = maxValue - (maxValue / gridLines) * i;
                this.ctx.fillStyle = '#6b7280';
                this.ctx.font = '12px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
                this.ctx.textAlign = 'right';
                this.ctx.fillText(Math.round(value), this.padding.left - 10, y + 4);
            }

            // Draw datasets
            this.config.datasets.forEach(dataset => {
                const points = [];
                const xStep = width / (this.config.labels.length - 1 || 1);

                dataset.data.forEach((value, index) => {
                    const x = this.padding.left + (xStep * index);
                    const y = this.padding.top + height - (value / maxValue * height);
                    points.push({ x, y, value });
                });

                // Draw filled area
                if (dataset.fill && dataset.backgroundColor) {
                    this.ctx.fillStyle = dataset.backgroundColor;
                    this.ctx.beginPath();
                    this.ctx.moveTo(points[0].x, this.padding.top + height);
                    points.forEach(point => {
                        this.ctx.lineTo(point.x, point.y);
                    });
                    this.ctx.lineTo(points[points.length - 1].x, this.padding.top + height);
                    this.ctx.closePath();
                    this.ctx.fill();
                }

                // Draw line
                this.ctx.strokeStyle = dataset.borderColor;
                this.ctx.lineWidth = 3;
                this.ctx.lineCap = 'round';
                this.ctx.lineJoin = 'round';

                this.ctx.beginPath();
                points.forEach((point, index) => {
                    if (index === 0) {
                        this.ctx.moveTo(point.x, point.y);
                    } else {
                        this.ctx.lineTo(point.x, point.y);
                    }
                });
                this.ctx.stroke();

                // Draw points
                points.forEach(point => {
                    this.ctx.fillStyle = '#ffffff';
                    this.ctx.beginPath();
                    this.ctx.arc(point.x, point.y, 5, 0, Math.PI * 2);
                    this.ctx.fill();
                    this.ctx.strokeStyle = dataset.borderColor;
                    this.ctx.lineWidth = 2;
                    this.ctx.stroke();
                });
            });

            // Draw x-axis labels
            const xStep = width / (this.config.labels.length - 1 || 1);
            this.ctx.fillStyle = '#6b7280';
            this.ctx.font = '12px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            this.ctx.textAlign = 'center';

            this.config.labels.forEach((label, index) => {
                const x = this.padding.left + (xStep * index);
                this.ctx.fillText(label, x, this.padding.top + height + 20);
            });
        }
    }

    // Initialize activity chart
    function initActivityChart() {
        console.log('[ChatBliss Chart] initActivityChart called');

        const canvas = document.getElementById('chatbliss-activity-chart');
        console.log('[ChatBliss Chart] Canvas element:', canvas);

        if (!canvas) {
            console.log('[ChatBliss Chart] Canvas not found, aborting');
            return;
        }

        console.log('[ChatBliss Chart] chatblissChartData exists:', typeof chatblissChartData !== 'undefined');
        if (typeof chatblissChartData === 'undefined') {
            console.log('[ChatBliss Chart] chatblissChartData is undefined, aborting');
            return;
        }

        console.log('[ChatBliss Chart] Raw chatblissChartData:', chatblissChartData);

        // Check if chart already exists and destroy it
        if (canvas.chartInstance) {
            canvas.chartInstance.destroy();
        }

        const ctx = canvas.getContext('2d');
        console.log('[ChatBliss Chart] Canvas context:', ctx);
        console.log('[ChatBliss Chart] Canvas dimensions:', canvas.getBoundingClientRect());

        // Create gradient for chats line
        const chatsGradient = ctx.createLinearGradient(0, 0, 0, 300);
        chatsGradient.addColorStop(0, 'rgba(102, 126, 234, 0.3)');
        chatsGradient.addColorStop(1, 'rgba(102, 126, 234, 0.05)');

        // Create gradient for messages line
        const messagesGradient = ctx.createLinearGradient(0, 0, 0, 300);
        messagesGradient.addColorStop(0, 'rgba(118, 75, 162, 0.3)');
        messagesGradient.addColorStop(1, 'rgba(118, 75, 162, 0.05)');

        // Convert wp_localize_script objects to arrays (WordPress converts indexed arrays to objects)
        const labels = Object.values(chatblissChartData.labels);
        const chatsData = Object.values(chatblissChartData.chats).map(Number);
        const messagesData = Object.values(chatblissChartData.messages).map(Number);

        console.log('[ChatBliss Chart] Processed labels:', labels);
        console.log('[ChatBliss Chart] Processed chatsData:', chatsData);
        console.log('[ChatBliss Chart] Processed messagesData:', messagesData);

        // Create chart
        try {
            canvas.chartInstance = new SimpleChart(canvas, {
                labels: labels,
                datasets: [
                    {
                        label: 'Chats',
                        data: chatsData,
                        borderColor: '#667eea',
                        backgroundColor: chatsGradient,
                        fill: true
                    },
                    {
                        label: 'Messages',
                        data: messagesData,
                        borderColor: '#764ba2',
                        backgroundColor: messagesGradient,
                        fill: true
                    }
                ]
            });
            console.log('[ChatBliss Chart] Chart created successfully');
        } catch (error) {
            console.error('[ChatBliss Chart] Error creating chart:', error);
        }
    }

    // Initialize chart on page load (dashboard is shown by default)
    setTimeout(function() {
        initActivityChart();
    }, 100);

    // Reinitialize chart on window resize
    let resizeTimeout;
    $(window).on('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            initActivityChart();
        }, 250);
    });

    // ==========================================================================
    // Leads Tab
    // ==========================================================================

    const leadsState = {
        loaded: false,
        page: 1,
        perPage: 25,
        totalPages: 1,
        totalCount: 0,
        selected: new Set(),
        filters: {
            search: '',
            dateRange: 'all',
            status: 'all',
            pageUrl: '',
            pageTitle: ''
        },
        pendingDelete: [],
        leadsRows: [] // last-rendered rows for quick lookup
    };

    function $leads() { return $('#leads'); }

    // Called after a transcript delete from the All Chats side. Marks the Leads tab
    // data stale so the next tab visit re-fetches, and refreshes immediately if the
    // Leads tab happens to already be visible.
    function invalidateLeadsData() {
        leadsState.loaded = false;
        if ($('#leads').hasClass('active')) {
            loadLeads(1);
        }
    }

    function escapeHtmlLeads(s) {
        if (s === null || typeof s === 'undefined') return '';
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function leadsFiltersActive() {
        const f = leadsState.filters;
        return f.search !== '' || f.dateRange !== 'all' || f.status !== 'all' || f.pageUrl !== '';
    }

    function updateClearFiltersButton() {
        if (leadsFiltersActive()) {
            $('#chatbliss-leads-clear-filters').show();
        } else {
            $('#chatbliss-leads-clear-filters').hide();
        }
    }

    function setPageFilterChip(url, title) {
        leadsState.filters.pageUrl = url || '';
        leadsState.filters.pageTitle = title || url || '';
        const $chip = $('#chatbliss-leads-active-page-filter');
        if (url) {
            $chip.find('.chatbliss-leads-page-chip-label').text('Page: ' + (title || url));
            $chip.show();
        } else {
            $chip.hide();
        }
        updateClearFiltersButton();
    }

    function loadLeads(page) {
        if (typeof page === 'number') leadsState.page = page;

        const $tbody = $('#chatbliss-leads-tbody');
        $tbody.html('<tr><td colspan="6" class="chatbliss-leads-loading"><span class="spinner is-active"></span></td></tr>');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'chatbliss_fetch_leads',
                page: leadsState.page,
                per_page: leadsState.perPage,
                search: leadsState.filters.search,
                date_range: leadsState.filters.dateRange,
                status: leadsState.filters.status,
                page_url: leadsState.filters.pageUrl
            },
            success: function(response) {
                leadsState.loaded = true;
                if (!response || !response.success) {
                    $tbody.html('<tr><td colspan="7" class="chatbliss-leads-empty">Error loading leads</td></tr>');
                    return;
                }
                leadsState.totalPages = response.total_pages || 1;
                leadsState.totalCount = response.total_count || 0;
                leadsState.leadsRows = response.leads || [];

                renderLeadsStats(response.stats || {});
                renderLeadsTopPages(response.top_pages || []);
                renderLeadsTable(response.leads || []);
                renderLeadsCount(response.showing_start, response.showing_end, response.total_count);
                renderLeadsPagination(response.page, response.total_pages);

                // Nav badge
                if (response.stats && typeof response.stats.total_leads === 'number') {
                    const $badge = $('#chatbliss-leads-nav-badge');
                    if (response.stats.total_leads > 0) {
                        $badge.text(response.stats.total_leads).show();
                    } else {
                        $badge.hide();
                    }
                }
            },
            error: function() {
                $tbody.html('<tr><td colspan="7" class="chatbliss-leads-empty">Error loading leads</td></tr>');
            }
        });
    }

    function renderLeadsStats(stats) {
        $('#chatbliss-leads-stat-total').text(stats.total_leads || 0);
        $('#chatbliss-leads-stat-new').text(stats.new_this_week || 0);
        $('#chatbliss-leads-stat-avg').text(stats.avg_convos || 0);
        const pct = stats.orphan_pct || 0;
        $('#chatbliss-leads-stat-orphan').text(pct + '%');
        const orphanCount = stats.orphan_count || 0;
        $('#chatbliss-leads-stat-orphan-sub').text(orphanCount + (orphanCount === 1 ? ' lead captured but never chatted' : ' leads captured but never chatted'));
    }

    function renderLeadsTopPages(pages) {
        const $wrap = $('#chatbliss-leads-toppages-list');
        if (!pages || pages.length === 0) {
            $wrap.html('<div class="chatbliss-leads-empty-mini">No page data yet.</div>');
            return;
        }
        let html = '';
        pages.forEach(function(p) {
            const isActive = leadsState.filters.pageUrl === p.url ? ' is-active' : '';
            html += `
                <button type="button" class="chatbliss-leads-toppage-row${isActive}" data-url="${escapeHtmlLeads(p.url)}" data-title="${escapeHtmlLeads(p.title)}">
                    <span class="chatbliss-leads-toppage-title">${escapeHtmlLeads(p.title || p.url)}</span>
                    <span class="chatbliss-leads-toppage-count">${p.lead_count}</span>
                </button>
            `;
        });
        $wrap.html(html);
    }

    function renderLeadsTable(rows) {
        const $tbody = $('#chatbliss-leads-tbody');
        if (!rows || rows.length === 0) {
            $tbody.html(`
                <tr><td colspan="6" class="chatbliss-leads-empty">
                    <div class="chatbliss-leads-empty-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                        <p>No leads match the current filters.</p>
                    </div>
                </td></tr>
            `);
            return;
        }

        let html = '';
        rows.forEach(function(r) {
            const emailKey = (r.email || '').toLowerCase();
            const isChecked = leadsState.selected.has(emailKey) ? ' checked' : '';
            // Status: 'active' (has conversations), 'chat_deleted' (admin removed the chat), 'orphan' (no chat ever).
            const status = r.status || (r.is_orphan ? 'orphan' : 'active');
            const isOrphan = (status === 'orphan');
            const isChatDeleted = (status === 'chat_deleted');
            const nameLine = r.name
                ? `<span class="chatbliss-leads-lead-name">${escapeHtmlLeads(r.name)}</span>`
                : '';
            const leadCell = `
                <div class="chatbliss-leads-lead-cell">
                    <span class="chatbliss-leads-lead-email" title="${escapeHtmlLeads(r.email)}">${escapeHtmlLeads(r.email)}</span>
                    ${nameLine}
                </div>`;
            let countCell;
            if (isOrphan) {
                countCell = `<span class="chatbliss-leads-pill chatbliss-leads-pill-orphan">Orphan</span>`;
            } else if (isChatDeleted) {
                countCell = `<span class="chatbliss-leads-pill chatbliss-leads-pill-deleted" title="Chat was deleted by an admin">Chat deleted</span>`;
            } else {
                countCell = `<span class="chatbliss-leads-pill">${r.conversation_count}</span>`;
            }
            const lastCell = escapeHtmlLeads(r.last_seen_display || (isOrphan ? 'No conversation yet' : ''));
            const pageCell = r.top_page_url
                ? `<a href="${escapeHtmlLeads(r.top_page_url)}" target="_blank" rel="noopener" class="chatbliss-leads-page-link" title="${escapeHtmlLeads(r.top_page_url)}">${escapeHtmlLeads(r.top_page_title || r.top_page_url)}</a>`
                : '<span class="chatbliss-leads-muted">—</span>';
            // View Convo only for active leads (orphans and chat_deleted have no viewable session).
            const viewBtn = (status === 'active' && r.latest_session_id)
                ? `<button type="button" class="chatbliss-btn chatbliss-btn-ghost chatbliss-btn-sm chatbliss-leads-view" data-session-id="${escapeHtmlLeads(r.latest_session_id)}" title="View latest conversation">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        <span>View convo</span>
                    </button>`
                : '';
            const deleteBtn = `<button type="button" class="chatbliss-btn chatbliss-btn-ghost chatbliss-btn-sm chatbliss-btn-danger-ghost chatbliss-leads-delete-row" data-email="${escapeHtmlLeads(r.email)}" title="Delete lead">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                </button>`;

            const rowStateClass = isOrphan ? ' is-orphan' : (isChatDeleted ? ' is-chat-deleted' : '');
            html += `
                <tr class="chatbliss-leads-row${rowStateClass}" data-email="${escapeHtmlLeads(r.email)}">
                    <td class="chatbliss-leads-col-check"><input type="checkbox" class="chatbliss-leads-rowcheck"${isChecked}></td>
                    <td class="chatbliss-leads-col-lead">${leadCell}</td>
                    <td class="chatbliss-leads-col-count">${countCell}</td>
                    <td class="chatbliss-leads-col-last">${lastCell}</td>
                    <td class="chatbliss-leads-col-page">${pageCell}</td>
                    <td class="chatbliss-leads-col-actions">${viewBtn}${deleteBtn}</td>
                </tr>
            `;
        });

        $tbody.html(html);
        updateLeadsSelectionUI();
    }

    function renderLeadsCount(start, end, total) {
        if (!total) {
            $('#chatbliss-leads-count').text('0 leads');
        } else {
            $('#chatbliss-leads-count').text(start + '-' + end + ' / ' + total + ' leads');
        }
    }

    function renderLeadsPagination(currentPage, totalPages) {
        const $c = $('#chatbliss-leads-pagination');
        if (!totalPages || totalPages <= 1) { $c.html(''); return; }
        let html = '<div class="chatbliss-pagination-btns">';
        if (currentPage > 1) {
            html += `<button class="chatbliss-page-btn" data-page="${currentPage - 1}">&laquo;</button>`;
        }
        html += `<span class="chatbliss-page-info">${currentPage} / ${totalPages}</span>`;
        if (currentPage < totalPages) {
            html += `<button class="chatbliss-page-btn" data-page="${currentPage + 1}">&raquo;</button>`;
        }
        html += '</div>';
        $c.html(html);
    }

    function updateLeadsSelectionUI() {
        const count = leadsState.selected.size;
        const $countEl = $('#chatbliss-leads-selected-count');
        const $del = $('#chatbliss-leads-delete-selected');
        if (count > 0) {
            $countEl.text(count + ' selected').addClass('has-selection');
            $del.prop('disabled', false);
        } else {
            $countEl.text('0').removeClass('has-selection');
            $del.prop('disabled', true);
        }
        // Selected-scope export menu items
        $('#chatbliss-leads-export-menu button[data-scope="selected"]').prop('disabled', count === 0);

        // Select-all checkbox state
        const $checks = $('.chatbliss-leads-rowcheck');
        const checked = $checks.filter(':checked').length;
        const total = $checks.length;
        $('#chatbliss-leads-select-all').prop('checked', total > 0 && checked === total);
        $('#chatbliss-leads-select-all').prop('indeterminate', checked > 0 && checked < total);
    }

    // Trigger leads load when switching to the tab (works alongside the main nav handler above).
    $('.chatbliss-nav-link[data-target="leads"], .chatbliss-mobile-nav-link[data-target="leads"]').on('click', function() {
        if (!leadsState.loaded) {
            loadLeads(1);
        }
    });

    // Filter: search (debounced)
    let leadsSearchTimer;
    $('#chatbliss-leads-search').on('input', function() {
        clearTimeout(leadsSearchTimer);
        const val = $(this).val();
        leadsSearchTimer = setTimeout(function() {
            leadsState.filters.search = (val || '').trim();
            updateClearFiltersButton();
            loadLeads(1);
        }, 300);
    });

    // Filter: date range
    $('#chatbliss-leads-date-range').on('change', function() {
        leadsState.filters.dateRange = $(this).val();
        updateClearFiltersButton();
        loadLeads(1);
    });

    // Filter: status
    $('#chatbliss-leads-status').on('change', function() {
        leadsState.filters.status = $(this).val();
        updateClearFiltersButton();
        loadLeads(1);
    });

    // Clear filters
    $('#chatbliss-leads-clear-filters').on('click', function() {
        leadsState.filters = { search: '', dateRange: 'all', status: 'all', pageUrl: '', pageTitle: '' };
        $('#chatbliss-leads-search').val('');
        $('#chatbliss-leads-date-range').val('all');
        $('#chatbliss-leads-status').val('all');
        setPageFilterChip('', '');
        loadLeads(1);
    });

    // Remove page chip
    $leads().on('click', '.chatbliss-leads-page-chip-remove', function() {
        setPageFilterChip('', '');
        loadLeads(1);
    });

    // Top Pages click -> set filter
    $leads().on('click', '.chatbliss-leads-toppage-row', function() {
        const url = $(this).data('url') || '';
        const title = $(this).data('title') || '';
        setPageFilterChip(url, title);
        loadLeads(1);
    });

    // Pagination click
    $leads().on('click', '#chatbliss-leads-pagination .chatbliss-page-btn', function() {
        const p = parseInt($(this).data('page'), 10);
        if (p > 0) loadLeads(p);
    });

    // Select-all
    $('#chatbliss-leads-select-all').on('change', function() {
        const on = $(this).is(':checked');
        $('.chatbliss-leads-rowcheck').prop('checked', on);
        $('.chatbliss-leads-row').each(function() {
            const email = ($(this).data('email') || '').toString().toLowerCase();
            if (on) {
                leadsState.selected.add(email);
            } else {
                leadsState.selected.delete(email);
            }
        });
        updateLeadsSelectionUI();
    });

    // Row checkbox
    $leads().on('change', '.chatbliss-leads-rowcheck', function() {
        const email = ($(this).closest('.chatbliss-leads-row').data('email') || '').toString().toLowerCase();
        if ($(this).is(':checked')) {
            leadsState.selected.add(email);
        } else {
            leadsState.selected.delete(email);
        }
        updateLeadsSelectionUI();
    });

    // View convo -> jump to All Chats tab and open the session
    $leads().on('click', '.chatbliss-leads-view', function() {
        const sid = $(this).attr('data-session-id');
        if (!sid) return;
        $('.chatbliss-nav-link[data-target="all-chats"]').trigger('click');
        // selectChat is defined earlier in this closure
        if (typeof selectChat === 'function') {
            setTimeout(function() { selectChat(sid); }, 30);
        }
    });

    // Row delete -> confirm for one
    $leads().on('click', '.chatbliss-leads-delete-row', function() {
        const email = $(this).data('email');
        if (!email) return;
        openLeadsConfirm([String(email)]);
    });

    // Bulk delete -> confirm for N
    $('#chatbliss-leads-delete-selected').on('click', function() {
        if (leadsState.selected.size === 0) return;
        openLeadsConfirm(Array.from(leadsState.selected));
    });

    function openLeadsConfirm(emails) {
        leadsState.pendingDelete = emails;
        const count = emails.length;
        const msg = count === 1
            ? 'Delete lead "' + emails[0] + '" and all of their conversations?'
            : 'Delete ' + count + ' leads and all of their conversations?';
        $('#chatbliss-leads-confirm-body').text(msg);
        $('#chatbliss-leads-confirm').fadeIn(120);
    }

    function closeLeadsConfirm() {
        $('#chatbliss-leads-confirm').fadeOut(120);
        leadsState.pendingDelete = [];
    }

    $leads().on('click', '[data-chatbliss-leads-close]', closeLeadsConfirm);

    $('#chatbliss-leads-confirm-go').on('click', function() {
        const emails = leadsState.pendingDelete.slice();
        if (!emails.length) { closeLeadsConfirm(); return; }

        const $btn = $(this).prop('disabled', true).text('Deleting...');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'chatbliss_delete_leads',
                security: $('#chatbliss_leads_delete_nonce').val(),
                emails: emails
            },
            success: function(response) {
                $btn.prop('disabled', false).text('Delete permanently');
                closeLeadsConfirm();
                if (response && response.success) {
                    emails.forEach(function(e) { leadsState.selected.delete(e.toLowerCase()); });
                    loadLeads(leadsState.page);
                } else {
                    alert((response && response.data && response.data.message) || 'Failed to delete leads.');
                }
            },
            error: function() {
                $btn.prop('disabled', false).text('Delete permanently');
                alert('Network error while deleting.');
            }
        });
    });

    // Export dropdown
    $('#chatbliss-leads-export-btn').on('click', function(e) {
        e.stopPropagation();
        $('#chatbliss-leads-export-menu').toggleClass('is-open');
    });

    $(document).on('click', function() {
        $('#chatbliss-leads-export-menu').removeClass('is-open');
    });

    $('#chatbliss-leads-export-menu').on('click', function(e) { e.stopPropagation(); });

    $('#chatbliss-leads-export-menu button').on('click', function() {
        if ($(this).prop('disabled')) return;
        const scope = $(this).data('scope') || 'all';
        const fields = $(this).data('fields') || 'email_and_name';
        submitLeadsExport(scope, fields);
        $('#chatbliss-leads-export-menu').removeClass('is-open');
    });

    function submitLeadsExport(scope, fields) {
        const $form = $('<form>', { method: 'POST', action: ajaxurl, style: 'display:none;' });
        $form.append($('<input>', { type: 'hidden', name: 'action', value: 'chatbliss_export_leads' }));
        $form.append($('<input>', { type: 'hidden', name: 'security', value: $('#chatbliss_leads_export_nonce').val() }));
        $form.append($('<input>', { type: 'hidden', name: 'scope', value: scope }));
        $form.append($('<input>', { type: 'hidden', name: 'fields', value: fields }));
        if (scope === 'selected') {
            Array.from(leadsState.selected).forEach(function(e) {
                $form.append($('<input>', { type: 'hidden', name: 'emails[]', value: e }));
            });
        }
        $form.appendTo('body').submit().remove();
    }

    // Preload leads metadata on page load (for the nav badge count only) without rendering.
    // We keep this light — the full fetch only runs when the tab is clicked.
    $.ajax({
        url: ajaxurl,
        type: 'POST',
        data: { action: 'chatbliss_fetch_leads', page: 1, per_page: 1 },
        success: function(response) {
            if (response && response.success && response.stats) {
                const total = response.stats.total_leads || 0;
                const $badge = $('#chatbliss-leads-nav-badge');
                if (total > 0) $badge.text(total).show();
            }
        }
    });
});
