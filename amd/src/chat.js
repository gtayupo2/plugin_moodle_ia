define(['jquery'], function($) {
    const SESSION_STORAGE_KEY = 'moodle_ai_chat_session';
    return {
        init: function(cfg) {
            const input = $('#input-' + cfg.uniqid);
            const send = $('#send-' + cfg.uniqid);
            const history = $('#history-' + cfg.uniqid);
            const saveTeacher = $('#save-teacher-' + cfg.uniqid);
            var $chatContainer = $('.block-ai-chat-container').first();
            $('.block_ai_chat .card-body > h3').hide(); // ocultar el mensaje de "guardando..." al iniciar
             
            // faltantante

             send.on('click', function() {
                const msg = input.val().trim();
                if (!msg) return;

                // ✅ mostrar mensaje del usuario
                history.append(`<div class="user-message">${msg}\n\n<br><br></div>`);
                input.val('');

                fetch(cfg.endpoint, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: new URLSearchParams({
                        action: 'send_message',
                        courseid: cfg.courseid,
                        contextid: cfg.contextid,
                        message: msg,
                        sesskey: cfg.sesskey
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.response) {
                        history.append(`<div class="ai-message">${data.response}\n\n<br><br></div>`);
                       // saveHistory
                       saveHistoryToSession();
                    
                    } else {
                        history.append(`<div class="ai-message">⚠️ Error: ${data.error || 'Sin respuesta de IA'}</div>`);
                        // saveHistory
                        saveHistoryToSession();
                    }
                })
                .catch(err => {
                    history.append(`<div class="ai-message">⚠️ Error de conexión</div>`);
                    // saveHistory
                    saveHistoryToSession();
                    console.error(err);
                });
            });

            // con localstorage

             /**
             * Carga el historial desde sessionStorage al iniciar.
             */
            function loadHistoryFromSession() {
                const savedHistory = sessionStorage.getItem(SESSION_STORAGE_KEY);
                if (savedHistory) {
                    history.html(savedHistory);
                    scrollToBottom();
                }
            }

            /**
             * Guarda el estado actual del historial en sessionStorage.
             */
            function saveHistoryToSession() {
                sessionStorage.setItem(SESSION_STORAGE_KEY, history.html());
            }

            /**
             * Limpia el historial de la sesión (ej. al cerrar sesión).
             * Por ahora, se limpia al cerrar la pestaña.
             */
            function clearHistory() {
                sessionStorage.removeItem(SESSION_STORAGE_KEY);
                history.html('<div class="ai-message">¡Hola! ¿En qué puedo ayudarte?</div>');
            }
             
             // Cargar el historial al iniciar el script.
            
             function loadHistoryFromSession() {
                const savedHistory = sessionStorage.getItem(SESSION_STORAGE_KEY);
                if (savedHistory) {
                    historyContainer.html(savedHistory);
                    scrollToBottom();
                }
            }
            
             function scrollToBottom() {
                history.scrollTop(history[0].scrollHeight);
            }
            

            loadHistoryFromSession();

            // --- FIN DE LA LÓGICA DE SESIÓN ---

            //


            if (!$chatContainer.length) {
                return;
            }

            // Activar modo widget (cerrado por defecto)
            $chatContainer.addClass('widget-mode');

            // Crear botón flotante una sola vez
            if (!$('.chat-toggle-btn').length) {
                $('body').append(
                    '<div class="chat-toggle-btn">💬<div class="chat-badge" style="display:none;"></div></div>'
                );
            }

            // Evitar múltiples bindings si init se ejecuta más de una vez.
            $(document)
                .off('click.block_ai_chat_toggle')
                .on('click.block_ai_chat_toggle', '.chat-toggle-btn', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $chatContainer.toggleClass('widget-active');
                    $('.chat-badge').hide();
                    $('.block_ai_chat .card-body > h3').hide();
                    
                });

            $(document)
                .off('click.block_ai_chat_close')
                .on('click.block_ai_chat_close', '.chat-close', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $chatContainer.removeClass('widget-active');
                });
        }
    };
});