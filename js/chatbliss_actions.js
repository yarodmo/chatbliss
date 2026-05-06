/**
 * ChatBliss Actions Page JavaScript - v2.0
 * Split-panel layout with action list and editor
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

        // Also update mobile nav if open
        $('.chatbliss-mobile-nav-link').removeClass('active');
        $('.chatbliss-mobile-nav-link[data-target="' + target + '"]').addClass('active');

        // Load actions when switching to all-actions
        if (target === 'all-actions' && !actionsLoaded) {
            loadActionList(1, '', '');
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

        $('.chatbliss-nav-link').removeClass('active');
        $('.chatbliss-nav-link[data-target="' + target + '"]').addClass('active');

        $('.chatbliss-mobile-menu').removeClass('open');
        $('.chatbliss-mobile-overlay').removeClass('open');
    });

    // Quick action buttons
    $('.chatbliss-quick-action-btn[data-action="view-actions"]').on('click', function() {
        $('.chatbliss-nav-link[data-target="all-actions"]').trigger('click');
    });

    $('#chatbliss-add-action-dashboard-btn').on('click', function() {
        $('.chatbliss-nav-link[data-target="all-actions"]').trigger('click');
        setTimeout(function() {
            openActionEditor();
        }, 100);
    });

    // ==========================================================================
    // Mobile Detection & Panel Management
    // ==========================================================================

    function isMobile() {
        return window.innerWidth <= 782;
    }

    function showMobileDetailPanel() {
        if (isMobile()) {
            $('.chatbliss-action-detail-panel').addClass('mobile-active');
            $('body').addClass('chatbliss-mobile-panel-open');
        }
    }

    function hideMobileDetailPanel() {
        $('.chatbliss-action-detail-panel').removeClass('mobile-active');
        $('body').removeClass('chatbliss-mobile-panel-open');
    }

    // Mobile back button handler
    $(document).on('click', '.chatbliss-mobile-back-btn', function(e) {
        e.preventDefault();
        hideMobileDetailPanel();
        resetEditorPanel();
        $('.chatbliss-action-item').removeClass('active');
        currentActionId = null;
    });

    // ==========================================================================
    // Action List - Split Panel
    // ==========================================================================

    let currentPage = 1;
    const perPage = 50;
    let totalPages = 1;
    let currentActionId = null;
    let actionsLoaded = false;
    let selectedActions = new Set();
    let currentSortOrder = 'desc';
    let currentFilter = '';

    // ==========================================================================
    // Phrase Tag Management
    // ==========================================================================

    let currentPhrases = []; // Array of {id, text, isLegacy}

    function renderPhraseTags() {
        const $container = $('#chatbliss-phrase-tags');
        let html = '';
        currentPhrases.forEach(function(phrase, index) {
            const legacyClass = phrase.isLegacy ? ' chatbliss-phrase-legacy' : '';
            const badge = phrase.isLegacy ? ' <span class="chatbliss-legacy-badge">legacy</span>' : '';
            html += '<span class="chatbliss-phrase-pill' + legacyClass + '" data-index="' + index + '" data-phrase-id="' + (phrase.id || '') + '">'
                + escapeHtml(phrase.text) + badge
                + ' <button type="button" class="chatbliss-phrase-remove" title="Remove">&times;</button>'
                + '</span>';
        });
        $container.html(html);
    }

    function addPhraseFromInput() {
        const $input = $('#chatbliss-phrase-input');
        const text = $input.val().trim();
        if (!text) return;

        const formMode = $('#chatbliss-form-mode').val();
        const intentId = $('#chatbliss-action-id').val();

        if (formMode === 'edit' && intentId) {
            // Edit mode: AJAX add immediately
            const $btn = $('#chatbliss-add-phrase-btn');
            $btn.prop('disabled', true).text('Adding...');

            $.ajax({
                url: chatblissActionsData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'chatbliss_add_phrase',
                    intent_id: intentId,
                    phrase: text,
                    security: chatblissActionsData.addPhraseNonce
                },
                success: function(response) {
                    $btn.prop('disabled', false).text('Add');
                    if (response.success) {
                        currentPhrases.push({id: response.data.id, text: text, isLegacy: false});
                        renderPhraseTags();
                        $input.val('').focus();
                    } else {
                        alert(response.data || 'Failed to add phrase.');
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).text('Add');
                    alert('Failed to add phrase. Please try again.');
                }
            });
        } else {
            // Add mode: just push locally
            currentPhrases.push({id: null, text: text, isLegacy: false});
            renderPhraseTags();
            $input.val('').focus();
        }
    }

    // Add phrase on Enter key
    $(document).on('keydown', '#chatbliss-phrase-input', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addPhraseFromInput();
        }
    });

    // Add phrase on button click
    $(document).on('click', '#chatbliss-add-phrase-btn', function() {
        addPhraseFromInput();
    });

    // Remove phrase on X click
    $(document).on('click', '.chatbliss-phrase-remove', function(e) {
        e.stopPropagation();
        const $pill = $(this).closest('.chatbliss-phrase-pill');
        const index = parseInt($pill.data('index'));
        const phrase = currentPhrases[index];

        if (!phrase) return;

        if (phrase.isLegacy) {
            // Delete legacy phrases from main table
            const intentId = $('#chatbliss-action-id').val();
            if (!intentId) {
                currentPhrases.splice(index, 1);
                renderPhraseTags();
                return;
            }

            if (!confirm('Remove all legacy grouped phrases? You can re-add them individually for better matching.')) return;

            $.ajax({
                url: chatblissActionsData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'chatbliss_delete_legacy_phrases',
                    intent_id: intentId,
                    security: chatblissActionsData.deleteLegacyNonce
                },
                success: function(response) {
                    if (response.success) {
                        currentPhrases.splice(index, 1);
                        renderPhraseTags();
                    } else {
                        alert(response.data || 'Failed to remove legacy phrases.');
                    }
                }
            });
        } else if (phrase.id) {
            // Delete individual phrase via AJAX
            $.ajax({
                url: chatblissActionsData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'chatbliss_delete_phrase',
                    phrase_id: phrase.id,
                    security: chatblissActionsData.deletePhraseNonce
                },
                success: function(response) {
                    if (response.success) {
                        currentPhrases.splice(index, 1);
                        renderPhraseTags();
                    } else {
                        alert(response.data || 'Failed to delete phrase.');
                    }
                }
            });
        } else {
            // Local-only phrase (add mode, not yet saved)
            currentPhrases.splice(index, 1);
            renderPhraseTags();
        }
    });

    function fetchIndividualPhrases(intentId, callback) {
        $.ajax({
            url: chatblissActionsData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'chatbliss_get_phrases',
                intent_id: intentId,
                security: chatblissActionsData.getPhrasesNonce
            },
            success: function(response) {
                if (response.success) {
                    callback(response.data.phrases || []);
                } else {
                    callback([]);
                }
            },
            error: function() {
                callback([]);
            }
        });
    }

    // Load action list on page load
    loadActionList(1, '', '');

    // Search functionality with debounce
    let searchTimeout;
    $('#chatbliss-search-actions').on('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = $(this).val().toLowerCase();

        searchTimeout = setTimeout(function() {
            currentPage = 1;
            loadActionList(currentPage, searchTerm, currentFilter);
        }, 300);
    });

    // Filter by type
    $('#chatbliss-filter-actions').on('change', function() {
        currentFilter = $(this).val();
        currentPage = 1;
        loadActionList(currentPage, $('#chatbliss-search-actions').val(), currentFilter);
    });

    // Refresh button
    $('#chatbliss-refresh-actions').on('click', function() {
        const $btn = $(this);
        $btn.addClass('spinning');
        loadActionList(currentPage, $('#chatbliss-search-actions').val(), currentFilter);
        setTimeout(() => $btn.removeClass('spinning'), 500);
    });

    // ==========================================================================
    // Bulk Selection & Actions
    // ==========================================================================

    // Select all checkbox
    $('#chatbliss-select-all-actions').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.chatbliss-action-checkbox').prop('checked', isChecked);

        if (isChecked) {
            $('.chatbliss-action-item').each(function() {
                selectedActions.add($(this).data('action-id'));
                $(this).addClass('selected');
            });
            $('#chatbliss-action-list').addClass('selection-mode');
        } else {
            selectedActions.clear();
            $('.chatbliss-action-item').removeClass('selected');
            $('#chatbliss-action-list').removeClass('selection-mode');
        }

        updateSelectionUI();
    });

    // Update selection UI
    function updateSelectionUI() {
        const count = selectedActions.size;
        const $countEl = $('#chatbliss-selected-action-count');
        const $deleteBtn = $('#chatbliss-delete-selected-actions');

        if (count > 0) {
            $countEl.text(count + ' selected').addClass('has-selection');
            $deleteBtn.prop('disabled', false);
            $('#chatbliss-action-list').addClass('selection-mode');
        } else {
            $countEl.removeClass('has-selection');
            $deleteBtn.prop('disabled', true);
            $('#chatbliss-action-list').removeClass('selection-mode');
        }

        // Update select all checkbox state
        const totalItems = $('.chatbliss-action-checkbox').length;
        const checkedItems = $('.chatbliss-action-checkbox:checked').length;
        $('#chatbliss-select-all-actions').prop('checked', totalItems > 0 && checkedItems === totalItems);
        $('#chatbliss-select-all-actions').prop('indeterminate', checkedItems > 0 && checkedItems < totalItems);
    }

    // Delete selected button
    $('#chatbliss-delete-selected-actions').on('click', function() {
        const count = selectedActions.size;
        if (count === 0) return;

        if (!confirm(chatblissActionsData.i18n.confirmBulkDelete)) {
            return;
        }

        deleteMultipleActions(Array.from(selectedActions));
    });

    // Delete multiple actions
    function deleteMultipleActions(actionIds) {
        showLoading();

        $.ajax({
            url: chatblissActionsData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'chatbliss_bulk_delete_actions',
                action_ids: actionIds,
                security: chatblissActionsData.deleteNonce
            },
            success: function(response) {
                hideLoading();

                if (response.success) {
                    // Clear selection
                    selectedActions.clear();
                    $('#chatbliss-select-all-actions').prop('checked', false);
                    updateSelectionUI();

                    // If current action was deleted, reset panel
                    if (actionIds.includes(currentActionId)) {
                        currentActionId = null;
                        resetEditorPanel();
                    }

                    // Reload list
                    loadActionList(currentPage, $('#chatbliss-search-actions').val(), currentFilter);
                } else {
                    alert(response.data || chatblissActionsData.i18n.error);
                }
            },
            error: function() {
                hideLoading();
                alert(chatblissActionsData.i18n.error);
            }
        });
    }

    // Load action list function
    function loadActionList(page, searchTerm, filter) {
        const $container = $('#chatbliss-action-list');
        $container.html('<div class="chatbliss-list-loading"><span class="spinner is-active"></span></div>');

        $.ajax({
            url: chatblissActionsData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'chatbliss_fetch_actions_list',
                page: page,
                per_page: perPage,
                search: searchTerm,
                callback_filter: filter,
                sort_order: currentSortOrder,
                security: chatblissActionsData.nonce
            },
            success: function(response) {
                actionsLoaded = true;

                if (response.success && response.data.actions && response.data.actions.length > 0) {
                    renderActionList(response.data.actions);
                    currentPage = response.data.page;
                    totalPages = response.data.total_pages;
                    updateActionCount(response.data.showing_start, response.data.showing_end, response.data.total_actions);
                    renderPagination(response.data.page, response.data.total_pages, searchTerm, filter);
                } else {
                    $container.html('<div class="chatbliss-list-empty"><p>No actions found</p></div>');
                    updateActionCount(0, 0, 0);
                    $('#chatbliss-actions-pagination').html('');
                }
            },
            error: function() {
                $container.html('<div class="chatbliss-list-empty"><p>Error loading actions</p></div>');
            }
        });
    }

    // Render action list items
    function renderActionList(actions) {
        const $container = $('#chatbliss-action-list');
        let html = '';

        actions.forEach(function(action) {
            const isActive = action.id == currentActionId ? ' active' : '';
            const isSelected = selectedActions.has(action.id) ? ' selected' : '';
            const isChecked = selectedActions.has(action.id) ? ' checked' : '';
            const isDisabled = !action.enabled ? ' disabled' : '';
            const statusClass = action.enabled ? 'enabled' : 'disabled';
            const statusText = action.enabled ? 'Enabled' : 'Disabled';

            html += `
                <div class="chatbliss-action-item${isActive}${isSelected}${isDisabled}"
                     data-action-id="${action.id}"
                     data-label="${escapeHtml(action.label)}"
                     data-phrases="${escapeHtml(action.phrases)}"
                     data-threshold="${action.threshold}"
                     data-callback="${escapeHtml(action.callback_function)}"
                     data-enabled="${action.enabled ? '1' : '0'}"
                     data-enabled-bots='${escapeHtml(JSON.stringify(action.enabled_bots))}'
                     data-has-legacy="${action.has_legacy_vector ? '1' : '0'}"
                     data-individual-count="${action.individual_phrase_count || 0}">
                    <input type="checkbox" class="chatbliss-action-checkbox"${isChecked}>
                    <div class="chatbliss-action-icon">
                        <span class="dashicons dashicons-${escapeHtml(action.icon || 'admin-generic')}"></span>
                    </div>
                    <div class="chatbliss-action-info">
                        <div class="chatbliss-action-name">${escapeHtml(action.label)}</div>
                        <div class="chatbliss-action-type-label">${escapeHtml(action.callback_label)}</div>
                    </div>
                    <div class="chatbliss-action-meta">
                        <span class="chatbliss-action-status ${statusClass}">${statusText}</span>
                    </div>
                </div>
            `;
        });

        $container.html(html);

        // Attach checkbox handlers
        $('.chatbliss-action-checkbox').on('click', function(e) {
            e.stopPropagation();
            const $item = $(this).closest('.chatbliss-action-item');
            const actionId = $item.data('action-id');

            if ($(this).is(':checked')) {
                selectedActions.add(actionId);
                $item.addClass('selected');
            } else {
                selectedActions.delete(actionId);
                $item.removeClass('selected');
            }

            updateSelectionUI();
        });

        // Attach click handlers for selecting action
        $('.chatbliss-action-item').on('click', function(e) {
            if ($(e.target).is('.chatbliss-action-checkbox')) return;

            const actionId = $(this).data('action-id');
            selectAction(actionId, $(this));

            // Update active state
            $('.chatbliss-action-item').removeClass('active');
            $(this).addClass('active');
        });

        // Update selection UI after render
        updateSelectionUI();
    }

    // Update action count display
    function updateActionCount(start, end, total) {
        if (total === 0) {
            $('#chatbliss-action-count').text('0 actions');
        } else {
            $('#chatbliss-action-count').text(`${start}-${end} / ${total} actions`);
        }
    }

    // Render pagination
    function renderPagination(currentPage, totalPages, searchTerm, filter) {
        const $container = $('#chatbliss-actions-pagination');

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
            loadActionList(pageNum, searchTerm, filter);
        });
    }

    // ==========================================================================
    // Action Editor Panel
    // ==========================================================================

    // Select and view an action
    function selectAction(actionId, $item) {
        currentActionId = actionId;

        // Get data from item attributes
        const data = {
            id: actionId,
            label: $item.data('label'),
            phrases: $item.data('phrases'),
            threshold: $item.data('threshold'),
            callback_function: $item.data('callback'),
            enabled: $item.data('enabled') == '1',
            enabled_bots: $item.data('enabled-bots') || ['default'],
            has_legacy: $item.data('has-legacy') == '1',
            individualPhrases: []
        };

        // Fetch individual phrases then show view
        fetchIndividualPhrases(actionId, function(phrases) {
            data.individualPhrases = phrases;
            showActionView(data);
        });
    }

    // Show action view (details)
    function showActionView(action) {
        $('#chatbliss-action-empty').hide();
        $('#chatbliss-action-editor').show();

        // Hide editor steps, show view
        $('.chatbliss-editor-step').removeClass('active');
        $('#chatbliss-action-view').addClass('active');

        // Show detail panel on mobile
        showMobileDetailPanel();

        // Populate view
        $('#chatbliss-view-title').text(action.label);
        $('#chatbliss-view-label').text(action.label);

        // Get callback label from filter dropdown
        const callbackLabel = $('#chatbliss-filter-actions option[value="' + action.callback_function + '"]').text() || action.callback_function;
        $('#chatbliss-view-type').text(callbackLabel);

        // Get icon from type grid
        const $typeCard = $('.chatbliss-type-card[data-value="' + action.callback_function + '"]');
        const iconClass = $typeCard.find('.dashicons').attr('class') || 'dashicons dashicons-admin-generic';
        $('#chatbliss-view-icon').html('<span class="' + iconClass + '"></span>');
        $('#chatbliss-detail-icon').html('<span class="' + iconClass + '"></span>');

        // Phrases - show legacy grouped phrases and individual phrases
        let phrasesHtml = '';
        const legacyPhrases = action.phrases ? String(action.phrases).trim() : '';
        if (legacyPhrases) {
            phrasesHtml += '<span class="chatbliss-phrase-tag chatbliss-phrase-legacy">' + escapeHtml(legacyPhrases) + ' <span class="chatbliss-legacy-badge">legacy</span></span>';
        }
        if (action.individualPhrases && action.individualPhrases.length) {
            action.individualPhrases.forEach(function(p) {
                phrasesHtml += '<span class="chatbliss-phrase-tag">' + escapeHtml(p.phrase) + '</span>';
            });
        }
        if (!phrasesHtml) {
            phrasesHtml = '<span class="chatbliss-no-phrases">No trigger phrases configured</span>';
        }
        $('#chatbliss-view-phrases').html(phrasesHtml);

        // Settings
        $('#chatbliss-view-threshold').text(action.threshold + '%');

        const statusText = action.enabled ? 'Enabled' : 'Disabled';
        const statusClass = action.enabled ? 'chatbliss-status-enabled' : 'chatbliss-status-disabled';
        $('#chatbliss-view-status').text(statusText).removeClass('chatbliss-status-enabled chatbliss-status-disabled').addClass(statusClass);

        // Toggle switch
        $('#chatbliss-action-enabled-toggle').prop('checked', action.enabled);

        // Bots
        let botsHtml = '';
        const enabledBots = Array.isArray(action.enabled_bots) ? action.enabled_bots : ['default'];
        enabledBots.forEach(function(bot) {
            const botName = bot === 'default' ? 'Default Bot' : bot;
            botsHtml += '<span class="chatbliss-bot-tag">' + escapeHtml(botName) + '</span>';
        });
        $('#chatbliss-view-bots').html(botsHtml);

        // Store current action data for editing
        $('#chatbliss-action-view').data('current-action', action);
    }

    // Open action editor (for creating new)
    function openActionEditor() {
        currentActionId = null;

        $('#chatbliss-action-empty').hide();
        $('#chatbliss-action-editor').show();

        // Show step 1
        $('.chatbliss-editor-step').removeClass('active');
        $('#chatbliss-editor-step-1').addClass('active');

        // Reset form
        resetForm();

        // Show detail panel on mobile
        showMobileDetailPanel();
    }

    // Open action editor for editing
    function openActionEditorForEdit(action) {
        currentActionId = action.id;

        $('#chatbliss-action-empty').hide();
        $('#chatbliss-action-editor').show();

        // Go directly to step 2
        $('.chatbliss-editor-step').removeClass('active');
        $('#chatbliss-editor-step-2').addClass('active');

        // Populate form
        $('#chatbliss-action-id').val(action.id);
        $('#chatbliss-callback-function').val(action.callback_function);
        $('#chatbliss-form-mode').val('edit');
        $('#chatbliss-action-label').val(action.label);
        $('#chatbliss-action-threshold').val(action.threshold);
        $('#chatbliss-threshold-value').text(action.threshold + '%');

        // Populate phrase tags
        currentPhrases = [];
        const legacyPhrases = action.phrases ? String(action.phrases).trim() : '';
        if (legacyPhrases) {
            currentPhrases.push({id: 'legacy', text: legacyPhrases, isLegacy: true});
        }
        if (action.individualPhrases && action.individualPhrases.length) {
            action.individualPhrases.forEach(function(p) {
                currentPhrases.push({id: p.id, text: p.phrase, isLegacy: false});
            });
        }
        renderPhraseTags();

        // Set selected type display
        const $typeCard = $('.chatbliss-type-card[data-value="' + action.callback_function + '"]');
        const iconHtml = $typeCard.find('.chatbliss-type-icon').html();
        const typeLabel = $typeCard.data('label');
        const typeDesc = $typeCard.find('p').text();

        $('#chatbliss-selected-type-icon').html(iconHtml);
        $('#chatbliss-selected-type-label').text(typeLabel);
        $('#chatbliss-selected-type-desc').text(typeDesc);
        $('#chatbliss-config-title').text('Edit Action');

        // Set enabled bots
        const enabledBots = Array.isArray(action.enabled_bots) ? action.enabled_bots : ['default'];
        $('#chatbliss-bot-selector input[type="checkbox"]').each(function() {
            $(this).prop('checked', enabledBots.includes($(this).val()));
        });

        // Update save button text
        $('#chatbliss-save-action').text('Update Action');
    }

    // Reset form
    function resetForm() {
        $('#chatbliss-action-id').val('');
        $('#chatbliss-callback-function').val('');
        $('#chatbliss-form-mode').val('add');
        $('#chatbliss-action-label').val('');
        $('#chatbliss-action-threshold').val(85);

        // Clear phrase tags
        currentPhrases = [];
        renderPhraseTags();
        $('#chatbliss-threshold-value').text('85%');
        $('#chatbliss-config-title').text('Configure Action');
        $('#chatbliss-save-action').text('Save Action');

        // Reset bot selection
        $('#chatbliss-bot-selector input[type="checkbox"]').prop('checked', false);
        $('#chatbliss-bot-selector input[value="default"]').prop('checked', true);

        // Reset type selection
        $('.chatbliss-type-card').removeClass('selected');
    }

    // Reset editor panel to empty state
    function resetEditorPanel() {
        $('#chatbliss-action-editor').hide();
        $('#chatbliss-action-empty').show();
        $('.chatbliss-editor-step').removeClass('active');

        // Hide mobile panel
        hideMobileDetailPanel();
    }

    // ==========================================================================
    // Editor Event Handlers
    // ==========================================================================

    // Add new action buttons
    $('#chatbliss-add-action-btn, #chatbliss-create-first-action-btn').on('click', function() {
        openActionEditor();
    });

    // Close editor buttons
    $('#chatbliss-close-editor, #chatbliss-close-editor-2').on('click', function() {
        resetEditorPanel();
        $('.chatbliss-action-item').removeClass('active');
        currentActionId = null;
    });

    // Cancel button
    $('#chatbliss-cancel-action').on('click', function() {
        if (currentActionId && $('#chatbliss-form-mode').val() === 'edit') {
            // Go back to view mode
            const action = $('#chatbliss-action-view').data('current-action');
            if (action) {
                showActionView(action);
            }
        } else {
            resetEditorPanel();
        }
    });

    // Back to step 1
    $('#chatbliss-back-to-step-1').on('click', function() {
        if ($('#chatbliss-form-mode').val() === 'edit') {
            // If editing, go back to view
            const action = $('#chatbliss-action-view').data('current-action');
            if (action) {
                showActionView(action);
            }
        } else {
            // If creating, go back to step 1
            $('.chatbliss-editor-step').removeClass('active');
            $('#chatbliss-editor-step-1').addClass('active');
        }
    });

    // Edit action button
    $('#chatbliss-edit-action-btn').on('click', function() {
        const action = $('#chatbliss-action-view').data('current-action');
        if (action) {
            openActionEditorForEdit(action);
        }
    });

    // Toggle enabled status
    $('#chatbliss-action-enabled-toggle').on('change', function() {
        if (!currentActionId) return;

        const isEnabled = $(this).is(':checked');
        toggleActionStatus(currentActionId, isEnabled);
    });

    // Delete action button
    $('#chatbliss-delete-action-btn').on('click', function() {
        if (!currentActionId) return;
        showDeleteModal(currentActionId);
    });

    // ==========================================================================
    // Action Type Selection (Step 1)
    // ==========================================================================

    // Type search
    $('#chatbliss-type-search-input').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        filterTypeCards(searchTerm, 'all');
    });

    // Category buttons
    $('.chatbliss-category-btn').on('click', function() {
        $('.chatbliss-category-btn').removeClass('active');
        $(this).addClass('active');

        const category = $(this).data('category');
        const searchTerm = $('#chatbliss-type-search-input').val().toLowerCase();
        filterTypeCards(searchTerm, category);
    });

    // Filter type cards
    function filterTypeCards(searchTerm, category) {
        $('.chatbliss-type-card').each(function() {
            const $card = $(this);
            const cardCategory = $card.data('category');
            const cardLabel = $card.data('label').toLowerCase();
            const cardDesc = $card.find('p').text().toLowerCase();

            const matchesCategory = category === 'all' || cardCategory === category;
            const matchesSearch = !searchTerm || cardLabel.includes(searchTerm) || cardDesc.includes(searchTerm);

            if (matchesCategory && matchesSearch) {
                $card.show();
            } else {
                $card.hide();
            }
        });
    }

    // Type card click
    $('.chatbliss-type-card').on('click', function() {
        const $card = $(this);

        // Check if pro required
        if ($card.hasClass('chatbliss-type-pro') && !chatblissActionsData.isActivated) {
            alert(chatblissActionsData.i18n.proRequired);
            return;
        }

        // Check if addon required
        if ($card.hasClass('chatbliss-type-addon') && $card.data('installed') !== true) {
            alert(chatblissActionsData.i18n.addonRequired);
            return;
        }

        // Select this card
        $('.chatbliss-type-card').removeClass('selected');
        $card.addClass('selected');

        // Get card data
        const callback = $card.data('value');
        const label = $card.data('label');
        const iconHtml = $card.find('.chatbliss-type-icon').html();
        const desc = $card.find('p').text();

        // Populate step 2
        $('#chatbliss-callback-function').val(callback);
        $('#chatbliss-selected-type-icon').html(iconHtml);
        $('#chatbliss-selected-type-label').text(label);
        $('#chatbliss-selected-type-desc').text(desc);

        // Go to step 2
        $('.chatbliss-editor-step').removeClass('active');
        $('#chatbliss-editor-step-2').addClass('active');
    });

    // ==========================================================================
    // Form Handling
    // ==========================================================================

    // Threshold slider
    $('#chatbliss-action-threshold').on('input', function() {
        $('#chatbliss-threshold-value').text($(this).val() + '%');
    });

    // Form submission
    $('#chatbliss-action-form').on('submit', function(e) {
        e.preventDefault();

        const formMode = $('#chatbliss-form-mode').val();
        const actionId = $('#chatbliss-action-id').val();
        const callbackFunction = $('#chatbliss-callback-function').val();
        const label = $('#chatbliss-action-label').val().trim();
        const threshold = $('#chatbliss-action-threshold').val();

        // Validation
        if (!callbackFunction) {
            alert('Please select an action type.');
            return;
        }

        if (!label) {
            alert('Please enter an action label.');
            $('#chatbliss-action-label').focus();
            return;
        }

        // Check phrases exist (from tag input)
        if (currentPhrases.length === 0) {
            alert('Please add at least one trigger phrase.');
            $('#chatbliss-phrase-input').focus();
            return;
        }

        // Get enabled bots
        const enabledBots = [];
        $('#chatbliss-bot-selector input[type="checkbox"]:checked').each(function() {
            enabledBots.push($(this).val());
        });

        if (enabledBots.length === 0) {
            enabledBots.push('default');
        }

        showLoading();

        const data = {
            action: formMode === 'edit' ? 'chatbliss_edit_intent_ajax' : 'chatbliss_add_intent_ajax',
            intent_label: label,
            similarity_threshold: threshold,
            callback_function: callbackFunction,
            enabled_bots: enabledBots,
            security: formMode === 'edit' ? chatblissActionsData.editNonce : chatblissActionsData.addNonce
        };

        if (formMode === 'edit') {
            data.intent_id = actionId;
            // In edit mode, phrases are managed via individual AJAX calls already
            // Send empty phrases to skip legacy re-embedding
            data.phrases = '';
        } else {
            // Add mode: send individual phrases for per-phrase embedding
            const nonLegacyPhrases = currentPhrases.filter(p => !p.isLegacy).map(p => p.text);
            if (nonLegacyPhrases.length > 0) {
                data.individual_phrases = nonLegacyPhrases;
                data.phrases = '';
            } else {
                data.phrases = '';
            }
        }

        $.ajax({
            url: chatblissActionsData.ajaxUrl,
            type: 'POST',
            data: data,
            success: function(response) {
                hideLoading();

                if (response.success) {
                    // Reload list
                    loadActionList(currentPage, $('#chatbliss-search-actions').val(), currentFilter);

                    // Reset and close editor
                    resetEditorPanel();
                    currentActionId = null;

                    // Show success message (could use a toast notification)
                    // For now, just reload
                } else {
                    alert(response.data || chatblissActionsData.i18n.error);
                }
            },
            error: function() {
                hideLoading();
                alert(chatblissActionsData.i18n.error);
            }
        });
    });

    // ==========================================================================
    // Toggle Action Status
    // ==========================================================================

    function toggleActionStatus(actionId, isEnabled) {
        // Optimistic UI update - update immediately before AJAX completes
        const $item = $('.chatbliss-action-item[data-action-id="' + actionId + '"]');
        const $status = $item.find('.chatbliss-action-status');
        const $toggle = $('#chatbliss-action-enabled-toggle');

        // Immediately update UI
        $item.data('enabled', isEnabled ? '1' : '0');
        if (isEnabled) {
            $status.removeClass('disabled').addClass('enabled').text('Enabled');
            $item.removeClass('disabled');
        } else {
            $status.removeClass('enabled').addClass('disabled').text('Disabled');
            $item.addClass('disabled');
        }

        // Update view status immediately
        const statusText = isEnabled ? 'Enabled' : 'Disabled';
        const statusClass = isEnabled ? 'chatbliss-status-enabled' : 'chatbliss-status-disabled';
        $('#chatbliss-view-status').text(statusText).removeClass('chatbliss-status-enabled chatbliss-status-disabled').addClass(statusClass);

        // Update stored data immediately
        const currentData = $('#chatbliss-action-view').data('current-action');
        if (currentData) {
            currentData.enabled = isEnabled;
            $('#chatbliss-action-view').data('current-action', currentData);
        }

        $.ajax({
            url: chatblissActionsData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'chatbliss_toggle_action_status',
                action_id: actionId,
                enabled: isEnabled ? 1 : 0,
                security: chatblissActionsData.toggleNonce
            },
            success: function(response) {
                if (!response.success) {
                    // Revert optimistic update on failure
                    revertToggleUI(!isEnabled, $item, $status, $toggle);
                    alert(response.data || chatblissActionsData.i18n.error);
                }
            },
            error: function() {
                // Revert optimistic update on error
                revertToggleUI(!isEnabled, $item, $status, $toggle);
                alert(chatblissActionsData.i18n.error);
            }
        });
    }

    // Helper to revert toggle UI on error
    function revertToggleUI(revertEnabled, $item, $status, $toggle) {
        $toggle.prop('checked', revertEnabled);
        $item.data('enabled', revertEnabled ? '1' : '0');
        if (revertEnabled) {
            $status.removeClass('disabled').addClass('enabled').text('Enabled');
            $item.removeClass('disabled');
        } else {
            $status.removeClass('enabled').addClass('disabled').text('Disabled');
            $item.addClass('disabled');
        }
        const statusText = revertEnabled ? 'Enabled' : 'Disabled';
        const statusClass = revertEnabled ? 'chatbliss-status-enabled' : 'chatbliss-status-disabled';
        $('#chatbliss-view-status').text(statusText).removeClass('chatbliss-status-enabled chatbliss-status-disabled').addClass(statusClass);
    }

    // ==========================================================================
    // Delete Modal
    // ==========================================================================

    function showDeleteModal(actionId) {
        $('#chatbliss-delete-modal').show();
        $('#chatbliss-confirm-delete').data('action-id', actionId);
    }

    $('#chatbliss-delete-modal .chatbliss-modal-close, #chatbliss-cancel-delete').on('click', function() {
        $('#chatbliss-delete-modal').hide();
    });

    $('#chatbliss-confirm-delete').on('click', function() {
        const actionId = $(this).data('action-id');
        $('#chatbliss-delete-modal').hide();
        deleteAction(actionId);
    });

    function deleteAction(actionId) {
        showLoading();

        $.ajax({
            url: chatblissActionsData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'chatbliss_delete_intent_ajax',
                intent_id: actionId,
                security: chatblissActionsData.deleteNonce
            },
            success: function(response) {
                hideLoading();

                if (response.success) {
                    currentActionId = null;
                    resetEditorPanel();
                    loadActionList(currentPage, $('#chatbliss-search-actions').val(), currentFilter);
                } else {
                    alert(response.data || chatblissActionsData.i18n.error);
                }
            },
            error: function() {
                hideLoading();
                alert(chatblissActionsData.i18n.error);
            }
        });
    }

    // ==========================================================================
    // Utility Functions
    // ==========================================================================

    function showLoading() {
        $('#chatbliss-action-loading').show();
    }

    function hideLoading() {
        $('#chatbliss-action-loading').hide();
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }
});
