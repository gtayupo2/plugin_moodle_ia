define(['jquery'], function($) {
    return {
        init: function() {
            var $chatContainer = $('.block-ai-chat-container').first();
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

            // Toggle abrir/cerrar widget
            $(document)
                .off('click.block_ai_chat_toggle')
                .on('click.block_ai_chat_toggle', '.chat-toggle-btn', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $chatContainer.toggleClass('widget-active');
                    $('.chat-badge').hide();
                });

            // Cerrar widget desde botón X
            $(document)
                .off('click.block_ai_chat_close')
                .on('click.block_ai_chat_close', '.chat-close', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $chatContainer.removeClass('widget-active');
                });

            // Maximizar / restaurar (solo escritorio)
            $(document)
                .off('click.block_ai_chat_max')
                .on('click.block_ai_chat_max', '.chat-max-toggle', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    // En móvil no aplicar (mantener comportamiento responsive actual)
                    if (window.matchMedia('(max-width: 600px)').matches) {
                        return;
                    }

                    var $btn = $(this);
                    $chatContainer.toggleClass('widget-maximized');

                    if ($chatContainer.hasClass('widget-maximized')) {
                        $btn.attr('aria-label', 'Restaurar chat')
                            .attr('title', 'Restaurar chat')
                            .text('🗗');
                    } else {
                        $btn.attr('aria-label', 'Maximizar chat')
                            .attr('title', 'Maximizar chat')
                            .text('⛶');
                    }
                });

            // Si cambia a móvil, quitar maximizado para evitar estados raros
            $(window)
                .off('resize.block_ai_chat_max')
                .on('resize.block_ai_chat_max', function() {
                    if (window.matchMedia('(max-width: 600px)').matches) {
                        $chatContainer.removeClass('widget-maximized');
                        $('.chat-max-toggle')
                            .attr('aria-label', 'Maximizar chat')
                            .attr('title', 'Maximizar chat')
                            .text('⛶');
                    }
                });
        }
    };
});