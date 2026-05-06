(function() {
    if (typeof wp !== 'undefined' && wp.editPost && wp.components && wp.element) {
        var PluginDocumentSettingPanel = wp.editPost.PluginDocumentSettingPanel;
        var RadioControl = wp.components.RadioControl;
        var SelectControl = wp.components.SelectControl;
        var PanelRow = wp.components.PanelRow;
        var Notice = wp.components.Notice;
        var useSelect = wp.data.useSelect;
        var useDispatch = wp.data.useDispatch;

        function ChatBlissSettingsPanel() {
            var meta = useSelect(function(select) {
                return select('core/editor').getEditedPostAttribute('meta') || {};
            });

            var editPost = useDispatch('core/editor').editPost;

            // Determine effective visibility with backward compat
            var visibility = meta._chatbliss_page_visibility || '';
            if (!visibility && meta._chatbliss_hide_chatbot === '1') {
                visibility = 'hide';
            }

            var selectedBot = meta._chatbliss_selected_bot || '';

            var elements = [];

            // Visibility radio control
            elements.push(
                wp.element.createElement(
                    PanelRow,
                    null,
                    wp.element.createElement(RadioControl, {
                        label: chatblissMetaBox.strings.visibilityLabel,
                        selected: visibility,
                        options: [
                            { label: chatblissMetaBox.strings.useGlobalSetting, value: '' },
                            { label: chatblissMetaBox.strings.showChatbot, value: 'show' },
                            { label: chatblissMetaBox.strings.hideChatbot, value: 'hide' }
                        ],
                        onChange: function(value) {
                            var newMeta = Object.assign({}, meta, {
                                _chatbliss_page_visibility: value,
                                // Sync legacy field
                                _chatbliss_hide_chatbot: value === 'hide' ? '1' : ''
                            });
                            editPost({ meta: newMeta });
                        }
                    })
                )
            );

            // Info notice about global setting
            elements.push(
                wp.element.createElement(
                    Notice,
                    {
                        status: 'info',
                        isDismissible: false,
                        className: 'chatbliss-info-notice'
                    },
                    chatblissMetaBox.globalAutoshow
                        ? chatblissMetaBox.strings.globalAutoshowOn
                        : chatblissMetaBox.strings.globalAutoshowOff
                )
            );

            // Bot selection if multi-bot is available
            if (chatblissMetaBox.hasMultibot && chatblissMetaBox.availableBots) {
                var botOptions = [
                    { label: chatblissMetaBox.strings.useDefaultBot, value: '' }
                ];

                Object.keys(chatblissMetaBox.availableBots).forEach(function(botId) {
                    botOptions.push({
                        label: chatblissMetaBox.availableBots[botId],
                        value: botId
                    });
                });

                if (botOptions.length > 1) {
                    elements.push(
                        wp.element.createElement(
                            PanelRow,
                            null,
                            wp.element.createElement(SelectControl, {
                                label: chatblissMetaBox.strings.selectBot,
                                value: selectedBot,
                                options: botOptions,
                                onChange: function(value) {
                                    editPost({
                                        meta: Object.assign({}, meta, {
                                            _chatbliss_selected_bot: value
                                        })
                                    });
                                }
                            })
                        )
                    );
                }
            }

            return wp.element.createElement(
                PluginDocumentSettingPanel,
                {
                    name: 'chatbliss-settings',
                    title: chatblissMetaBox.strings.panelTitle,
                    className: 'chatbliss-settings-panel'
                },
                elements
            );
        }

        wp.plugins.registerPlugin('chatbliss-settings', {
            render: ChatBlissSettingsPanel
        });
    }
})();
