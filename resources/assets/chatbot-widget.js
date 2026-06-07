(function () {
    function initChatbotWidget(root) {
        if (!root) {
            return;
        }

        var config = parseJson(root.dataset.config || '{}');
        var endpoint = root.dataset.endpoint || '';
        var sessionKey = 'laravel_chatbot_session_id';
        var openStateKey = 'laravel_chatbot_open';
        var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        var sessionId = window.localStorage.getItem(sessionKey) || '';
        var open = window.localStorage.getItem(openStateKey) === '1';
        var pending = false;
        var isDragging = false;
        var fullscreen = false;
        var dragOffsetX = 0;
        var dragOffsetY = 0;
        var positionClass = (config.widget_position || 'bottom-right') === 'bottom-left' ? 'left' : 'right';
        var chatbotName = config.chatbot_name || 'Support Bot';
        var welcomeMessage = config.welcome_message || 'Hello! How can I help you today?';
        var fallbackMessage = config.fallback_message || 'Sorry, I could not understand your question.';
        var primaryColor = config.primary_color || '#2563eb';
        var starterPrompts = [
            { text: 'How long does claim settlement take?', icon: iconClaim(), short: 'Claims' },
            { text: 'What is covered under motor insurance?', icon: iconCar(), short: 'Motor' },
            { text: 'How do I make an online payment?', icon: iconCard(), short: 'Payments' },
            { text: 'How can I find the nearest branch?', icon: iconBranch(), short: 'Branches' }
        ];

        root.innerHTML =
            '<div class="laravel-chatbot-widget ' + positionClass + '">' +
                '<div class="laravel-chatbot-launcher">' +
                    '<div class="laravel-chatbot-launcher-wrap">' +
                        '<button class="laravel-chatbot-toggle" type="button" aria-expanded="' + (open ? 'true' : 'false') + '" aria-label="Open chatbot">' +
                            '<span class="laravel-chatbot-toggle-pulse"></span>' +
                            '<span class="laravel-chatbot-toggle-icon">' + iconShield() + '</span>' +
                            '<span class="laravel-chatbot-toggle-text">' +
                                '<span class="laravel-chatbot-toggle-label">Insurance Help</span>' +
                                '<span class="laravel-chatbot-toggle-caption">Claims, renewals, branches, and payment support</span>' +
                            '</span>' +
                        '</button>' +
                        '<div class="laravel-chatbot-panel">' +
                            '<div class="laravel-chatbot-header">' +
                                '<span class="laravel-chatbot-drag-handle"></span>' +
                                '<div class="laravel-chatbot-header-top">' +
                                    '<div class="laravel-chatbot-header-title">' +
                                        '<span class="laravel-chatbot-avatar">' + iconBot() + '</span>' +
                                        '<div class="laravel-chatbot-title-copy">' +
                                            '<strong>' + escapeHtml(chatbotName) + '</strong>' +
                                            '<span class="laravel-chatbot-status">' +
                                                '<span class="laravel-chatbot-status-dot"></span>' +
                                                'Online support' +
                                            '</span>' +
                                        '</div>' +
                                    '</div>' +
                                    '<div class="laravel-chatbot-panel-actions">' +
                                        '<button class="laravel-chatbot-panel-action laravel-chatbot-expand" type="button" aria-label="Toggle fullscreen">' + iconExpand() + '</button>' +
                                        '<button class="laravel-chatbot-panel-action laravel-chatbot-clear" type="button" aria-label="Clear chat">' + iconRefresh() + '</button>' +
                                        '<button class="laravel-chatbot-panel-action laravel-chatbot-close" type="button" aria-label="Close chatbot">' + iconClose() + '</button>' +
                                    '</div>' +
                                '</div>' +
                                '<div class="laravel-chatbot-subtitle">' + escapeHtml(welcomeMessage) + '</div>' +
                                '<div class="laravel-chatbot-header-highlights">' +
                                    '<span>' + iconClaim() + ' Claims</span>' +
                                    '<span>' + iconCard() + ' Payments</span>' +
                                    '<span>' + iconBranch() + ' Branches</span>' +
                                '</div>' +
                            '</div>' +
                            '<div class="laravel-chatbot-body">' +
                                '<div class="laravel-chatbot-starters"></div>' +
                                '<div class="laravel-chatbot-messages"></div>' +
                            '</div>' +
                            '<div class="laravel-chatbot-footer">' +
                                '<form class="laravel-chatbot-form">' +
                                    '<div class="laravel-chatbot-input-wrap">' +
                                        '<textarea class="laravel-chatbot-input" rows="1" placeholder="Type your message..."></textarea>' +
                                    '</div>' +
                                    '<button class="laravel-chatbot-submit" type="submit" aria-label="Send message">' + iconSend() + '</button>' +
                                '</form>' +
                                '<div class="laravel-chatbot-footer-note">Tip: Ask in full sentences for more accurate answers.</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
            '</div>';

        var toggle = root.querySelector('.laravel-chatbot-toggle');
        var panel = root.querySelector('.laravel-chatbot-panel');
        var header = root.querySelector('.laravel-chatbot-header');
        var form = root.querySelector('.laravel-chatbot-form');
        var input = root.querySelector('.laravel-chatbot-input');
        var submit = root.querySelector('.laravel-chatbot-submit');
        var messages = root.querySelector('.laravel-chatbot-messages');
        var starters = root.querySelector('.laravel-chatbot-starters');
        var closeButton = root.querySelector('.laravel-chatbot-close');
        var clearButton = root.querySelector('.laravel-chatbot-clear');
        var expandButton = root.querySelector('.laravel-chatbot-expand');
        var widget = root.querySelector('.laravel-chatbot-widget');
        var headerTop = root.querySelector('.laravel-chatbot-header-top');

        root.style.setProperty('--chatbot-primary', primaryColor);
        root.style.setProperty('--chatbot-primary-dark', darkenColor(primaryColor, 0.22));
        header.style.background = 'linear-gradient(135deg, ' + primaryColor + ' 0%, ' + darkenColor(primaryColor, 0.22) + ' 100%)';

        starterPrompts.forEach(function (prompt) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'laravel-chatbot-chip';
            button.innerHTML = '<span class="laravel-chatbot-chip-icon">' + prompt.icon + '</span><span>' + escapeHtml(prompt.short) + '</span>';
            button.title = prompt.text;
            button.addEventListener('click', function () {
                if (pending) {
                    return;
                }

                openPanel();
                sendMessage(prompt.text);
            });
            starters.appendChild(button);
        });

        function shouldUseFullscreen() {
            return fullscreen || window.innerWidth <= 768 || window.innerHeight <= 720;
        }

        function syncViewportMode() {
            var useFullscreen = shouldUseFullscreen();
            widget.classList.toggle('is-mobile-open', useFullscreen);
            panel.classList.toggle('is-fullscreen', useFullscreen);
            expandButton.setAttribute('aria-pressed', useFullscreen ? 'true' : 'false');
            expandButton.innerHTML = useFullscreen ? iconCompress() : iconExpand();

            if (useFullscreen) {
                panel.style.left = '';
                panel.style.top = '';
                panel.style.right = '';
                panel.style.bottom = '';
                panel.style.position = '';
            }
        }

        function openPanel() {
            open = true;
            toggle.setAttribute('aria-expanded', 'true');
            panel.classList.add('is-open');
            widget.classList.add('is-open');
            syncViewportMode();
            window.localStorage.setItem(openStateKey, '1');

            if (messages.childElementCount === 0) {
                addEmptyState();
                addMessage('bot', welcomeMessage, { label: chatbotName });
            }

            window.setTimeout(function () {
                input.focus();
            }, 60);
        }

        function closePanel() {
            open = false;
            toggle.setAttribute('aria-expanded', 'false');
            panel.classList.remove('is-open');
            widget.classList.remove('is-open');
            widget.classList.remove('is-mobile-open');
            panel.classList.remove('is-fullscreen');
            window.localStorage.setItem(openStateKey, '0');
        }

        function clearConversation() {
            messages.innerHTML = '';
            sessionId = '';
            window.localStorage.removeItem(sessionKey);
            addEmptyState();
            addMessage('bot', welcomeMessage, { label: chatbotName });
        }

        function addEmptyState() {
            var existing = messages.querySelector('.laravel-chatbot-empty');
            if (existing) {
                existing.remove();
            }

            var state = document.createElement('div');
            state.className = 'laravel-chatbot-empty';
            state.innerHTML =
                '<div class="laravel-chatbot-empty-hero">' +
                    '<span class="laravel-chatbot-empty-badge">' + iconShield() + '</span>' +
                    '<div class="laravel-chatbot-empty-copy">' +
                        '<strong>Insurance Help Desk</strong>' +
                        '<p>Get instant answers about claims, products, payments, and branch support.</p>' +
                    '</div>' +
                '</div>' +
                '<ul class="laravel-chatbot-empty-list">' +
                    '<li>Ask about motor, fire, and marine insurance.</li>' +
                    '<li>Check claim documents and settlement guidance.</li>' +
                    '<li>Find branch and payment support quickly.</li>' +
                '</ul>' +
                '<div class="laravel-chatbot-empty-grid">' +
                    '<div><span>' + iconCar() + '</span><strong>Motor Cover</strong><p>Coverage, quotation, and renewal guidance.</p></div>' +
                    '<div><span>' + iconClaim() + '</span><strong>Claims Help</strong><p>Required documents and claim timelines.</p></div>' +
                    '<div><span>' + iconCard() + '</span><strong>Payments</strong><p>Online payment and policy service support.</p></div>' +
                '</div>';
            messages.appendChild(state);
        }

        function addMessage(sender, text, options) {
            var metaLabel = options?.label || (sender === 'user' ? 'You' : chatbotName);
            var row = document.createElement('div');
            row.className = 'laravel-chatbot-bubble-row ' + sender;

            var wrap = document.createElement('div');
            wrap.className = 'laravel-chatbot-bubble-wrap';

            var meta = document.createElement('div');
            meta.className = 'laravel-chatbot-bubble-meta';
            meta.innerHTML = '<strong>' + escapeHtml(metaLabel) + '</strong><span>' + timeLabel() + '</span>';

            var bubble = document.createElement('div');
            bubble.className = 'laravel-chatbot-bubble';
            bubble.textContent = text;

            if (sender === 'user') {
                bubble.style.background = 'linear-gradient(135deg, ' + primaryColor + ' 0%, ' + darkenColor(primaryColor, 0.2) + ' 100%)';
                bubble.style.color = '#fff';
                bubble.style.border = 'none';
            } else if (sender === 'system') {
                bubble.style.background = '#fff6ea';
                bubble.style.color = '#8a4b13';
                bubble.style.border = '1px solid rgba(245, 158, 11, 0.18)';
            } else {
                bubble.style.background = '#fff';
                bubble.style.color = '#132238';
                bubble.style.border = '1px solid rgba(148, 163, 184, 0.18)';
            }

            wrap.appendChild(meta);
            wrap.appendChild(bubble);
            row.appendChild(wrap);
            messages.appendChild(row);
            scrollMessagesToBottom();

            return row;
        }

        function addTypingIndicator() {
            var row = document.createElement('div');
            row.className = 'laravel-chatbot-bubble-row bot';

            var wrap = document.createElement('div');
            wrap.className = 'laravel-chatbot-bubble-wrap';

            var meta = document.createElement('div');
            meta.className = 'laravel-chatbot-bubble-meta';
            meta.innerHTML = '<strong>' + escapeHtml(chatbotName) + '</strong><span>Typing...</span>';

            var bubble = document.createElement('div');
            bubble.className = 'laravel-chatbot-bubble';
            bubble.innerHTML = '<span class="laravel-chatbot-typing"><span></span><span></span><span></span></span>';
            bubble.style.background = '#fff';
            bubble.style.border = '1px solid rgba(148, 163, 184, 0.18)';

            wrap.appendChild(meta);
            wrap.appendChild(bubble);
            row.appendChild(wrap);
            messages.appendChild(row);
            scrollMessagesToBottom();

            return row;
        }

        function scrollMessagesToBottom() {
            messages.scrollTop = messages.scrollHeight;
        }

        function setPending(state) {
            pending = state;
            input.disabled = state;
            submit.disabled = state;
            root.querySelectorAll('.laravel-chatbot-chip').forEach(function (chip) {
                chip.disabled = state;
            });
        }

        function resizeInput() {
            input.style.height = 'auto';
            input.style.height = Math.min(input.scrollHeight, 110) + 'px';
        }

        async function sendMessage(rawMessage) {
            var message = String(rawMessage || '').trim();

            if (!message || pending) {
                return;
            }

            setPending(true);
            addMessage('user', message);
            input.value = '';
            resizeInput();

            var typingRow = addTypingIndicator();

            try {
                var response = await fetch(endpoint, {
                    method: 'POST',
                    headers: Object.assign({
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }, csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                    body: JSON.stringify({ message: message, session_id: sessionId })
                });

                if (!response.ok) {
                    throw new Error('Request failed with status ' + response.status);
                }

                var data = await response.json();
                sessionId = data.session_id || sessionId;

                if (sessionId) {
                    window.localStorage.setItem(sessionKey, sessionId);
                }

                typingRow.remove();
                addMessage('bot', data.reply || fallbackMessage, { label: chatbotName });
            } catch (error) {
                typingRow.remove();
                addMessage('system', 'Something went wrong while contacting support. Please try again in a moment.', {
                    label: 'System'
                });
            } finally {
                setPending(false);
                input.focus();
            }
        }

        function beginDrag(event) {
            if (shouldUseFullscreen()) {
                return;
            }

            var pointer = event.touches ? event.touches[0] : event;
            var rect = panel.getBoundingClientRect();
            isDragging = true;
            dragOffsetX = pointer.clientX - rect.left;
            dragOffsetY = pointer.clientY - rect.top;
            panel.style.position = 'fixed';
            panel.style.marginTop = '0';
            panel.style.left = rect.left + 'px';
            panel.style.top = rect.top + 'px';
            panel.style.right = 'auto';
            panel.style.bottom = 'auto';
            panel.style.cursor = 'grabbing';
            document.body.style.userSelect = 'none';
        }

        function duringDrag(event) {
            if (!isDragging || window.innerWidth <= 640) {
                return;
            }

            var pointer = event.touches ? event.touches[0] : event;
            var nextLeft = Math.min(Math.max(12, pointer.clientX - dragOffsetX), window.innerWidth - panel.offsetWidth - 12);
            var nextTop = Math.min(Math.max(12, pointer.clientY - dragOffsetY), window.innerHeight - panel.offsetHeight - 12);
            panel.style.left = nextLeft + 'px';
            panel.style.top = nextTop + 'px';
        }

        function endDrag() {
            if (!isDragging) {
                return;
            }

            isDragging = false;
            panel.style.cursor = '';
            document.body.style.userSelect = '';
        }

        toggle.addEventListener('click', function () {
            if (open) {
                closePanel();
            } else {
                openPanel();
            }
        });

        closeButton.addEventListener('click', closePanel);
        clearButton.addEventListener('click', clearConversation);
        expandButton.addEventListener('click', function () {
            fullscreen = !fullscreen;
            syncViewportMode();
        });
        headerTop.addEventListener('mousedown', beginDrag);
        headerTop.addEventListener('touchstart', beginDrag, { passive: true });
        window.addEventListener('mousemove', duringDrag);
        window.addEventListener('touchmove', duringDrag, { passive: true });
        window.addEventListener('mouseup', endDrag);
        window.addEventListener('touchend', endDrag);

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            sendMessage(input.value);
        });

        input.addEventListener('input', resizeInput);
        input.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                sendMessage(input.value);
            }
        });

        window.addEventListener('resize', function () {
            if (shouldUseFullscreen()) {
                panel.style.left = '';
                panel.style.top = '';
                panel.style.position = '';
            }

            if (open) {
                syncViewportMode();
            }
        });

        resizeInput();

        if (open) {
            openPanel();
        }
    }

    function parseJson(value) {
        try {
            return JSON.parse(value || '{}');
        } catch (error) {
            return {};
        }
    }

    function darkenColor(hex, amount) {
        var normalized = String(hex || '').replace('#', '');

        if (normalized.length === 3) {
            normalized = normalized.split('').map(function (char) {
                return char + char;
            }).join('');
        }

        if (normalized.length !== 6) {
            return '#1746b3';
        }

        var num = parseInt(normalized, 16);
        var r = Math.max(0, Math.min(255, Math.round(((num >> 16) & 255) * (1 - amount))));
        var g = Math.max(0, Math.min(255, Math.round(((num >> 8) & 255) * (1 - amount))));
        var b = Math.max(0, Math.min(255, Math.round((num & 255) * (1 - amount))));

        return '#' + [r, g, b].map(function (value) {
            return value.toString(16).padStart(2, '0');
        }).join('');
    }

    function timeLabel() {
        return new Date().toLocaleTimeString([], {
            hour: 'numeric',
            minute: '2-digit'
        });
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function iconMessage() {
        return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 10.5h10M7 14h6m-7.8 5.2c-.9 0-1.7-.7-1.7-1.7V6.5c0-.9.8-1.7 1.7-1.7h13.6c.9 0 1.7.8 1.7 1.7v11c0 .9-.8 1.7-1.7 1.7H9l-3.8 3v-3H5.2Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }

    function iconBot() {
        return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 3h6M12 3v3M8 9h8a3 3 0 0 1 3 3v4a4 4 0 0 1-4 4H9a4 4 0 0 1-4-4v-4a3 3 0 0 1 3-3Zm1.5 4.5h.01m4.99 0h.01M9 17h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }

    function iconShield() {
        return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 5.5 5.4v5.9c0 4.1 2.7 7.8 6.5 9.2 3.8-1.4 6.5-5.1 6.5-9.2V5.4L12 3Zm0 4.3a2.2 2.2 0 1 1 0 4.4 2.2 2.2 0 0 1 0-4.4Zm3.5 8.1h-7a3.5 3.5 0 0 1 7 0Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }

    function iconSend() {
        return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 3 3 10.5l8 1.5L12.5 20 21 3Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }

    function iconClose() {
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
    }

    function iconRefresh() {
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 11a8 8 0 1 0 2 5.3M20 4v7h-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }

    function iconExpand() {
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 3H3v5M16 3h5v5M21 16v5h-5M8 21H3v-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }

    function iconCompress() {
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 3H3v6M15 3h6v6M21 15v6h-6M9 21H3v-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }

    function iconCar() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 16h14M7 16l1-5h8l1 5M8 11l1.3-3h5.4L16 11M7 19a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Zm10 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }

    function iconClaim() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 3.5h6l4 4V20a1 1 0 0 1-1 1H8a2 2 0 0 1-2-2V5.5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 3.5V8h4M9 12h6M9 16h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }

    function iconCard() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M3 10h18M7 14h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>';
    }

    function iconBranch() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 20h16M6 20V10l6-4 6 4v10M9 20v-4h6v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-laravel-chatbot-widget]').forEach(initChatbotWidget);
    });
})();
