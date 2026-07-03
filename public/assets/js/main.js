document.addEventListener('DOMContentLoaded', function () {
    // Basic Carousel Scroll functionality
    const carousels = document.querySelectorAll('.card-carousel');

    carousels.forEach(carousel => {
        const leftBtn = carousel.querySelector('.btn-scroll.left');
        const rightBtn = carousel.querySelector('.btn-scroll.right');

        // Find the first card to determine scroll amount
        const firstCard = carousel.querySelector('.spec-card, .doc-card');

        if (leftBtn && rightBtn && firstCard) {
            // Because our current layout uses flex with wrap or hidden overflow,
            // we should make the carousel scrollable
            carousel.style.overflowX = 'auto';
            carousel.style.scrollBehavior = 'smooth';
            // Hide scrollbar for aesthetics
            carousel.style.scrollbarWidth = 'none'; // Firefox
            carousel.style.msOverflowStyle = 'none';  // IE and Edge

            // Add custom webkit scrollbar hiding
            const style = document.createElement('style');
            style.textContent = `
                .card-carousel::-webkit-scrollbar {
                    display: none;
                }
            `;
            document.head.appendChild(style);

            // Set buttons absolute relative to the section, not the scrolling div
            // This is a basic implementation. Ideally, wrap cards in a track div.

            rightBtn.addEventListener('click', () => {
                carousel.scrollBy({ left: firstCard.offsetWidth + 20, behavior: 'smooth' });
            });

            leftBtn.addEventListener('click', () => {
                carousel.scrollBy({ left: -(firstCard.offsetWidth + 20), behavior: 'smooth' });
            });
        }
    });

    // Header sticky effect
    const header = document.querySelector('.header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.boxShadow = '0 4px 10px rgba(0,0,0,0.1)';
        } else {
            header.style.boxShadow = 'var(--shadow-sm)';
        }
    });

    // Specialties Slider Logic
    const specSlider = document.querySelector('.specialties-slider');
    const specPrev = document.querySelector('.slider-nav-btn.prev-btn');
    const specNext = document.querySelector('.slider-nav-btn.next-btn');

    if (specSlider && specPrev && specNext) {
        specNext.addEventListener('click', () => {
            const firstCard = specSlider.querySelector('.spec-card');
            if (firstCard) {
                specSlider.scrollBy({ left: firstCard.offsetWidth + 20, behavior: 'smooth' });
            }
        });

        specPrev.addEventListener('click', () => {
            const firstCard = specSlider.querySelector('.spec-card');
            if (firstCard) {
                specSlider.scrollBy({ left: -(firstCard.offsetWidth + 20), behavior: 'smooth' });
            }
        });
    }

    // Doctors Slider Logic
    const docSlider = document.querySelector('.doctors-slider');
    const docPrev = document.querySelector('.slider-nav-btn.prev-btn-doc');
    const docNext = document.querySelector('.slider-nav-btn.next-btn-doc');

    if (docSlider && docPrev && docNext) {
        docNext.addEventListener('click', () => {
            const firstCard = docSlider.querySelector('.doctor-card');
            if (firstCard) {
                docSlider.scrollBy({ left: firstCard.offsetWidth + 20, behavior: 'smooth' });
            }
        });

        docPrev.addEventListener('click', () => {
            const firstCard = docSlider.querySelector('.doctor-card');
            if (firstCard) {
                docSlider.scrollBy({ left: -(firstCard.offsetWidth + 20), behavior: 'smooth' });
            }
        });
    }
    // Chat Widget Logic
    const chatToggleBtn = document.getElementById('chatToggleBtn');
    const chatWindow = document.getElementById('chatWindow');
    const chatCloseBtn = document.getElementById('chatCloseBtn');

    if (chatToggleBtn && chatWindow && chatCloseBtn) {
        const iconMain = chatToggleBtn.querySelector('.chat-icon-main');
        const iconClose = chatToggleBtn.querySelector('.chat-icon-close');

        function toggleChat() {
            const isActive = chatWindow.classList.contains('active');
            if (isActive) {
                chatWindow.classList.remove('active');
                iconMain.style.display = 'block';
                iconClose.style.display = 'none';
            } else {
                chatWindow.classList.add('active');
                iconMain.style.display = 'none';
                iconClose.style.display = 'block';
            }
        }

        chatToggleBtn.addEventListener('click', toggleChat);
        chatCloseBtn.addEventListener('click', toggleChat);

        // Gemini API Integration
        const chatInput = document.querySelector('.chat-input');
        const chatSendBtn = document.querySelector('.chat-send');
        const chatBody = document.querySelector('.chat-body');
        
        // Estado conversacional para Historia Clínica
        let chatState = 'idle';
        let hcDni = '';
        let hcFecha = '';

        function scrollToBottom() {
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        function appendMessage(text, type = 'sent') {
            const timeString = new Date().toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit' });
            let msgHtml = '';

            if (type === 'sent') {
                msgHtml = `
                    <div class="chat-message user-sent" style="display: flex; flex-direction: row; justify-content: flex-end; align-items: flex-end; margin-bottom: 15px; width: 100%;">
                        <div class="chat-msg-content" style="display: flex; flex-direction: column; align-items: flex-end; margin-right: 10px; max-width: 80%;">
                            <div class="chat-msg-bubble" style="background: var(--primary-blue, #0d6efd); color: white; border-radius: 15px 15px 0 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); font-weight: 400; padding: 12px 18px;">${text}</div>
                            <span class="chat-time" style="width: 100%; text-align: right; margin-top: 4px; font-size: 11px; color: #888;">${timeString}</span>
                        </div>
                        <div class="chat-msg-avatar" style="background: transparent; display: flex; align-items: center; justify-content: center; border-radius: 50%; width: 40px; height: 40px; min-width: 40px; margin-bottom: 15px;">
                            <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/chatbots/chatboxazul.png" alt="User" style="width: 100%; height: 100%; object-fit: contain; border-radius: 50%;">
                        </div>
                    </div>
                `;
            } else {
                msgHtml = `
                    <div class="chat-message received">
                        <div class="chat-msg-avatar" style="background: transparent;">
                            <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/chatbots/chatbox.png" alt="Bot" style="width: 100%; height: 100%; object-fit: contain; border-radius: 50%;">
                        </div>
                        <div class="chat-msg-content">
                            <div class="chat-msg-bubble">${text}</div>
                            <span class="chat-time">${timeString}</span>
                        </div>
                    </div>
                `;
            }
            chatBody.insertAdjacentHTML('beforeend', msgHtml);
            scrollToBottom();
        }

        async function sendMessage() {
            const text = chatInput.value.trim();
            if (!text) return;

            // Add user message
            appendMessage(text, 'sent');
            chatInput.value = '';

            // Handle HC flow
            if (chatState === 'waiting_dni') {
                if (text.length !== 8 || isNaN(text)) {
                    appendMessage('⚠️ El DNI debe tener 8 dígitos numéricos. Por favor, inténtalo de nuevo.', 'received');
                } else {
                    hcDni = text;
                    chatState = 'waiting_fecha';
                    appendMessage('✅ DNI registrado. Ahora, por favor ingresa tu fecha de nacimiento en el formato <b>DD/MM/AAAA</b> (ejemplo: 24/05/1990):', 'received');
                }
                scrollToBottom();
                return;
            }

            if (chatState === 'waiting_fecha') {
                const dateRegex = /^(\d{2})\/(\d{2})\/(\d{4})$/;
                const match = text.match(dateRegex);
                if (!match) {
                    appendMessage('⚠️ El formato de la fecha es incorrecto. Debe ser <b>DD/MM/AAAA</b> (ejemplo: 24/05/1990).', 'received');
                    scrollToBottom();
                    return;
                }
                
                const dd = match[1];
                const mm = match[2];
                const yyyy = match[3];
                hcFecha = `${yyyy}-${mm}-${dd}`; // Convierte a YYYY-MM-DD para la API
                chatState = 'idle'; // reset state
                
                // Add typing indicator
                const typingId = 'typing-' + Date.now();
                const typingHtml = `
                    <div class="chat-message received" id="${typingId}">
                        <div class="chat-msg-avatar" style="background: transparent;">
                            <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/chatbots/chatbox.png" alt="Bot" style="width: 100%; height: 100%; object-fit: contain; border-radius: 50%;">
                        </div>
                        <div class="chat-msg-content">
                            <div class="chat-msg-bubble">
                                <div class="chat-typing"><div class="dot"></div><div class="dot"></div><div class="dot"></div></div>
                            </div>
                        </div>
                    </div>
                `;
                chatBody.insertAdjacentHTML('beforeend', typingHtml);
                scrollToBottom();
                
                try {
                    const formData = new FormData();
                    formData.append('search_type', 'dni');
                    formData.append('dni', hcDni);
                    formData.append('fecha_nac', hcFecha);
                    
                    const response = await fetch('/Nueva_Pagina_HCaleta_2026/public/api/hclinica/buscar', {
                        method: 'POST',
                        body: formData
                    });
                    
                    document.getElementById(typingId).remove();
                    
                    const data = await response.json();
                    const resetBtnHtml = `<div style="margin-top: 12px;"><button class="chat-reset-btn"><i class="fa-solid fa-rotate-left"></i> Empezar de nuevo</button></div>`;
                    
                    if (data.success && data.data && data.data.length > 0) {
                        const paciente = data.data[0];
                        
                        const nacParts = paciente.nacimiento.split('/'); // DD/MM/YYYY
                        let edadText = '';
                        if (nacParts.length === 3) {
                            const birthDate = new Date(nacParts[2], nacParts[1] - 1, nacParts[0]);
                            const today = new Date();
                            let age = today.getFullYear() - birthDate.getFullYear();
                            const m = today.getMonth() - birthDate.getMonth();
                            if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                                age--;
                            }
                            edadText = age + ' años';
                        } else {
                            edadText = 'Desconocida';
                        }
                        
                        const resultReply = `
                            <div style="font-size: 13.5px; line-height: 1.6; color: #334155; text-align: left;">
                                <div style="background: #f0fdf4; padding: 12px 15px; border-radius: 8px; border: 1px solid #bbf7d0; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                                    <strong style="color: #166534; display: block; margin-bottom: 8px; font-size: 14px;"><i class="fa-solid fa-check-circle"></i> Historia Clínica Encontrada</strong>
                                    <div style="margin-bottom: 5px;"><strong>Nombres y Apellidos:</strong> ${paciente.Datos}</div>
                                    <div style="margin-bottom: 5px;"><strong>Nro. Historia Clínica:</strong> <span style="font-size: 15px; font-weight: bold; color: #0d6efd;">${paciente.hc}</span></div>
                                    <div><strong>Edad:</strong> ${edadText}</div>
                                </div>
                            </div>
                            ${resetBtnHtml}
                        `;
                        appendMessage(resultReply, 'received');
                    } else {
                        appendMessage('❌ No se encontraron resultados con los datos ingresados.<br>' + resetBtnHtml, 'received');
                    }
                } catch (error) {
                    const typingEl = document.getElementById(typingId);
                    if (typingEl) typingEl.remove();
                    const resetBtnHtml = `<div style="margin-top: 12px;"><button class="chat-reset-btn"><i class="fa-solid fa-rotate-left"></i> Empezar de nuevo</button></div>`;
                    appendMessage('⚠️ Ocurrió un error al realizar la búsqueda. Inténtalo de nuevo más tarde.<br>' + resetBtnHtml, 'received');
                }
                
                return;
            }

            // Add typing indicator
            const typingId = 'typing-' + Date.now();
            const typingHtml = `
                <div class="chat-message received" id="${typingId}">
                    <div class="chat-msg-avatar" style="background: transparent;">
                        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/chatbots/chatbox.png" alt="Bot" style="width: 100%; height: 100%; object-fit: contain; border-radius: 50%;">
                    </div>
                    <div class="chat-msg-content">
                        <div class="chat-msg-bubble">
                            <div class="chat-typing"><div class="dot"></div><div class="dot"></div><div class="dot"></div></div>
                        </div>
                    </div>
                </div>
            `;
            chatBody.insertAdjacentHTML('beforeend', typingHtml);
            scrollToBottom();

            // Fetch Gemini API via PHP Proxy
            try {
                const response = await fetch('/Nueva_Pagina_HCaleta_2026/public/api/chat', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: text })
                });

                document.getElementById(typingId).remove();

                if (response.ok) {
                    const data = await response.json();
                    if (data.reply) {
                        const formattedReply = data.reply.replace(/\n/g, '<br>');
                        appendMessage(formattedReply, 'received');
                    } else if (data.error) {
                        appendMessage(data.error, 'received');
                    }
                } else {
                    const errorText = await response.text();
                    try {
                        const errData = JSON.parse(errorText);
                        const mensaje = errData.error ? errData.error : 'Error desconocido del servidor.';
                        appendMessage('⚠️ ' + mensaje, 'received');
                    } catch (e) {
                        appendMessage('⚠️ Error Servidor (' + response.status + '): No se pudo conectar.', 'received');
                    }
                }
            } catch (error) {
                const typingEl = document.getElementById(typingId);
                if (typingEl) typingEl.remove();
                appendMessage('Error de conexión. Inténtalo de nuevo más tarde.', 'received');
            }
        }

        if (chatSendBtn && chatInput) {
            chatSendBtn.addEventListener('click', sendMessage);
            chatInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') sendMessage();
            });
        }

        // Opciones predefinidas del chat y botón "Empezar de nuevo"
        const initialChatHTML = chatBody.innerHTML;

        chatBody.addEventListener('click', async (e) => {
            // Manejar click en "Empezar de nuevo"
            const resetBtn = e.target.closest('.chat-reset-btn');
            if (resetBtn) {
                chatState = 'idle';
                hcDni = '';
                hcFecha = '';
                chatBody.innerHTML = initialChatHTML;
                scrollToBottom();
                return;
            }

            // Manejar clicks en las opciones y sub-opciones
            const btn = e.target.closest('.chat-option-btn, .chat-sub-option-btn');
            if (!btn) return;

            const spanEl = btn.querySelector('span');
            const optionText = spanEl ? spanEl.textContent.trim() : btn.textContent.trim();

            // Mostrar el mensaje del usuario
            appendMessage(optionText, 'sent');

            // Mostrar indicador de "Escribiendo..."
            const typingId = 'typing-' + Date.now();
            const typingHtml = `
                <div class="chat-message received" id="${typingId}">
                    <div class="chat-msg-avatar" style="background: transparent;">
                        <img src="/Nueva_Pagina_HCaleta_2026/public/assets/img/chatbots/chatbox.png" alt="Bot" style="width: 100%; height: 100%; object-fit: contain; border-radius: 50%;">
                    </div>
                    <div class="chat-msg-content">
                        <div class="chat-msg-bubble">
                            <div class="chat-typing"><div class="dot"></div><div class="dot"></div><div class="dot"></div></div>
                        </div>
                    </div>
                </div>
            `;
            chatBody.insertAdjacentHTML('beforeend', typingHtml);
            scrollToBottom();

            // Simular pequeño retraso del bot
            setTimeout(() => {
                const typingEl = document.getElementById(typingId);
                if (typingEl) typingEl.remove();

                // HTML del botón regresar
                const resetBtnHtml = `<div style="margin-top: 12px;"><button class="chat-reset-btn"><i class="fa-solid fa-rotate-left"></i> Empezar de nuevo</button></div>`;

                if (optionText === 'Información General') {
                    const reply = `
                        <p style="margin-bottom: 12px; line-height: 1.4;">¡Claro! En el Hospital La Caleta estamos para ayudarte. ¿Sobre qué tema necesitas información específica?</p>
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <button class="chat-sub-option-btn">🕒 Horarios de Atención</button>
                            <button class="chat-sub-option-btn">📍 Cómo Llegar</button>
                            <button class="chat-sub-option-btn">📞 Canales de atencion</button>
                            <button class="chat-sub-option-btn">📋 Requisitos de Atención</button>
                        </div>
                        ${resetBtnHtml}
                    `;
                    appendMessage(reply, 'received');
                } else if (optionText.includes('Saber Mi Historia')) {
                    chatState = 'waiting_dni';
                    const reply = `
                        <p style="margin-bottom: 10px; line-height: 1.4;">Para buscar tu Historia Clínica, por favor ingresa tu <b>número de DNI (8 dígitos)</b>:</p>
                    `;
                    appendMessage(reply, 'received');
                } else if (optionText === '🕒 Horarios de Atención') {
                    const reply = `
                        <div style="font-size: 13.5px; line-height: 1.6; color: #334155;">
                            <div style="margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0;">
                                <strong style="color: #2563eb; font-size: 14px; display: block; margin-bottom: 4px;">🚨 Emergencia:</strong>
                                <span style="display: block; color: #475569;">24 Horas (Todos los días)</span>
                            </div>
                            <div style="margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0;">
                                <strong style="color: #2563eb; font-size: 14px; display: block; margin-bottom: 4px;">🩺 Consulta Externa:</strong>
                                <ul style="list-style: none; padding: 0; margin: 0; color: #475569;">
                                    <li style="margin-bottom: 3px;">• Lun – Vier, <span style="white-space: nowrap;">8:00 AM – 7:00 PM</span></li>
                                    <li>• Sábados, <span style="white-space: nowrap;">8:00 AM – 1:00 PM</span></li>
                                </ul>
                            </div>
                            <div style="margin-bottom: 10px;">
                                <strong style="color: #2563eb; font-size: 14px; display: block; margin-bottom: 4px;">📅 Atención al Usuario:</strong>
                                <span style="display: block; color: #475569;">Lun – Vier, <span style="white-space: nowrap;">8:00 AM – 3:45 PM</span></span>
                            </div>
                        </div>
                        ${resetBtnHtml}
                    `;
                    appendMessage(reply, 'received');
                } else if (optionText === '📍 Cómo Llegar') {
                    const reply = `
                        <div style="font-size: 13.5px; line-height: 1.5; color: #334155;">
                            <p style="margin-bottom: 12px;">El Hospital La Caleta está ubicado en la <strong>Av. Malecón Grau s/n</strong> (a la altura de la cuadra 9 de la Av. Francisco Bolognesi), en la ciudad de Chimbote.</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=Hospital+La+Caleta+Chimbote" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 8px; background: #e0e7ff; color: #4338ca; border: 1px solid #c7d2fe; padding: 10px 15px; border-radius: 20px; text-decoration: none; font-weight: 600; transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                <i class="fa-solid fa-map-location-dot"></i> Ver Google Maps
                            </a>
                        </div>
                        ${resetBtnHtml}
                    `;
                    appendMessage(reply, 'received');
                } else if (optionText === '📞 Canales de atencion') {
                    const reply = `
                        <div style="font-size: 13.5px; line-height: 1.5; color: #334155;">
                            <div style="margin-bottom: 10px;">
                                <strong style="color: #0d6efd;">📞 Central Principal:</strong><br>
                                (043) 327589
                            </div>
                            <div style="margin-bottom: 10px;">
                                <strong style="color: #0d6efd;">🚑 Correo Mesa de Partes:</strong><br>
                                mesa_partes@hcaleta.gob.pe
                            </div>
                            <div style="margin-bottom: 10px;">
                                <strong style="color: #0d6efd;">☎️ Citas Whatsapp:</strong><br>
                                938533242 / 938534172
                            </div>
                            <div style="margin-top: 12px; padding: 12px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; font-size: 12px;">
                                <strong style="color: #b45309;">Requisitos para citas:</strong><br>
                                1) Foto de la Referencia<br>
                                2) Foto de DNI<br>
                                3) Especialidad Médica<br>
                                4) Número de Celular de Contacto
                            </div>
                        </div>
                        ${resetBtnHtml}
                    `;
                    appendMessage(reply, 'received');
                } else if (optionText === '📋 Requisitos de Atención') {
                    const reply = `
                        <div style="font-size: 13.5px; line-height: 1.6; color: #334155; text-align: left;">
                            <p style="margin-bottom: 15px;">El proceso y requisitos varían según tu situación:</p>
                            
                            <strong style="color: #0d6efd; display: block; margin-bottom: 12px; font-size: 14px;">🏥 Requisitos por tipo de paciente</strong>
                            
                            <div style="background: #f8fafc; padding: 12px 15px; margin-bottom: 12px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                                <strong style="display: block; margin-bottom: 8px; color: #1e293b;">Asegurados SIS (Primera vez o por referencia):</strong>
                                <ul style="margin: 0; padding-left: 5px; list-style: none;">
                                    <li style="margin-bottom: 8px;">1) DNI vigente.</li>
                                    <li style="margin-bottom: 8px;">2) Hoja de referencia autorizada y aceptada, tramitada en tu posta.</li>
                                    <li style="font-size: 12px; color: #64748b; margin-top: 8px; padding-top: 8px; border-top: 1px dashed #cbd5e1;"><em>Nota: Verifica tu afiliación en el SIS en Línea antes de acudir.</em></li>
                                </ul>
                            </div>

                            <div style="background: #f8fafc; padding: 12px 15px; margin-bottom: 12px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                                <strong style="display: block; margin-bottom: 8px; color: #1e293b;">Pacientes SIS (Continuadores):</strong>
                                <ul style="margin: 0; padding-left: 5px; list-style: none;">
                                    <li style="margin-bottom: 8px;">1) DNI vigente.</li>
                                    <li style="margin-bottom: 8px;">2) Si ya te atendiste en la misma especialidad, solicita cita en la central o plataforma virtual.</li>
                                    <li style="font-size: 12px; color: #64748b; margin-top: 8px; padding-top: 8px; border-top: 1px dashed #cbd5e1;"><em>Nota: Verifica tu afiliación en el SIS en Línea antes de acudir.</em></li>
                                </ul>
                            </div>

                            <div style="background: #f8fafc; padding: 12px 15px; margin-bottom: 12px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                                <strong style="display: block; margin-bottom: 8px; color: #1e293b;">Pacientes Particulares:</strong>
                                <ul style="margin: 0; padding-left: 5px; list-style: none;">
                                    <li style="margin-bottom: 8px;">1) DNI vigente.</li>
                                   <li style="margin-bottom: 8px;">2) El pago se realiza en caja antes de la atención.</li>
                                </ul>
                            </div>

                            <div style="background: #f8fafc; padding: 12px 15px; margin-bottom: 18px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                                <strong style="display: block; margin-bottom: 8px; color: #1e293b;">Casos por Accidente (SOAT / AFOCAT):</strong>
                                <ul style="margin: 0; padding-left: 5px; list-style: none;">
                                    <li style="margin-bottom: 4px;">1) DNI, copia del SOAT vigente y parte policial (si corresponde).</li>
                                </ul>
                            </div>

                            <strong style="color: #0d6efd; display: block; margin-bottom: 10px; font-size: 14px;">💡 Recomendaciones antes de ir</strong>
                            <ul style="margin: 0 0 12px 0; padding-left: 5px; list-style: none;">
                                <li style="margin-bottom: 8px;">1) Si no tienes referencia formal, atiéndete primero en tu posta de salud más cercana.</li>
                                <li>2) Para emergencias graves, la atención es inmediata y solo requiere DNI para regularizar luego.</li>
                            </ul>
                        </div>
                        ${resetBtnHtml}
                    `;
                    appendMessage(reply, 'received');
                } else {
                    // Mensaje por defecto para otras opciones
                    appendMessage('Estamos procesando tu consulta sobre <b>' + optionText + '</b>...<br>' + resetBtnHtml, 'received');
                }
            }, 800);
        });
    }    // Hero Slider Logic
    const heroSection = document.querySelector('.hero');
    const heroPrev = document.querySelector('.hero-nav-btn.prev');
    const heroNext = document.querySelector('.hero-nav-btn.next');
    const heroPagination = document.querySelector('.hero-pagination');

    if (heroSection && heroPrev && heroNext && heroPagination) {
        const heroTitle = heroSection.querySelector('.hero-content h1');
        const heroDesc = heroSection.querySelector('.hero-content p');

        let slides = [];
        if (window.sliderData && window.sliderData.length > 0) {
            slides = window.sliderData.map(slide => ({
                image: '/Nueva_Pagina_HCaleta_2026/public/assets/img/slider/' + slide.imagen_nombre,
                title: slide.titulo,
                desc: slide.descripcion
            }));
        } else {
            // Fallback en caso falle la carga dinámica
            slides = [
                {
                    image: '/Nueva_Pagina_HCaleta_2026/public/assets/img/slider/hero-bg.jpg',
                    title: 'Reserva tu cita<br><span>médica</span> en línea',
                    desc: 'Conoce nuestros especialistas y reserva tu cita médica<br>de manera rápida y segura.'
                }
            ];
        }
        let currentIndex = 0;

        // Generate dots
        heroPagination.innerHTML = '';
        slides.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.classList.add('hero-dot');
            if (index === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(index));
            heroPagination.appendChild(dot);
        });

        const dots = document.querySelectorAll('.hero-dot');

        function updateSlider() {
            heroSection.style.backgroundImage = `url('${slides[currentIndex].image}')`;
            if (heroTitle) heroTitle.innerHTML = slides[currentIndex].title;
            if (heroDesc) heroDesc.innerHTML = slides[currentIndex].desc;

            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentIndex);
            });
        }

        function nextSlide() {
            currentIndex = (currentIndex + 1) % slides.length;
            updateSlider();
        }

        function prevSlide() {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            updateSlider();
        }

        heroNext.addEventListener('click', () => {
            nextSlide();
            resetInterval();
        });

        heroPrev.addEventListener('click', () => {
            prevSlide();
            resetInterval();
        });

        function goToSlide(index) {
            currentIndex = index;
            updateSlider();
            resetInterval();
        }

        let slideInterval = setInterval(nextSlide, 5000);

        function resetInterval() {
            clearInterval(slideInterval);
            slideInterval = setInterval(nextSlide, 5000);
        }

        // Preload images for smoother transitions
        slides.forEach(slide => {
            const preloader = new Image();
            preloader.src = slide.image;
        });
    }

    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mainNav = document.querySelector('.main-nav');
    if (mobileMenuBtn && mainNav) {
        mobileMenuBtn.addEventListener('click', () => {
            mainNav.classList.toggle('active');
        });
    }

    // Mobile Submenu Toggle
    const hasSubmenuLinks = document.querySelectorAll('.has-submenu > a');
    hasSubmenuLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            if (window.innerWidth <= 991) {
                e.preventDefault();
                const submenu = link.nextElementSibling;
                if (submenu) {
                    submenu.classList.toggle('active');
                }
            }
        });
    });
});

// Preloader Logic
window.addEventListener('load', () => {
    // Service Worker Registration
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/Nueva_Pagina_HCaleta_2026/public/sw.js')
            .then(reg => console.log('Service Worker Registrado'))
            .catch(err => console.error('Error registrando Service Worker', err));
    }

    // Offline status detection
    const updateOnlineStatus = () => {
        const offlineOverlay = document.getElementById('offline-overlay');
        if (offlineOverlay) {
            if (navigator.onLine) {
                offlineOverlay.style.display = 'none';
            } else {
                offlineOverlay.style.display = 'flex';
            }
        }
    };
    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    updateOnlineStatus();

    const preloader = document.getElementById('preloader');
    if (preloader) {
        preloader.classList.add('preloader-fade-out');
        setTimeout(() => {
            preloader.style.display = 'none';
        }, 500);
    }
});

// Anti-click / Anti-inspect Protection
document.addEventListener('contextmenu', function (e) {
    e.preventDefault();
});

document.addEventListener('keydown', function (e) {
    // Disable F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+Shift+C, Ctrl+U
    if (e.key === 'F12' ||
        (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'i' || e.key === 'J' || e.key === 'j' || e.key === 'C' || e.key === 'c')) ||
        (e.ctrlKey && (e.key === 'U' || e.key === 'u'))) {
        e.preventDefault();
    }
});

// Lógica de Suscripción al Boletín
document.addEventListener('DOMContentLoaded', () => {
    const formNewsletter = document.getElementById('form-newsletter');
    const inputEmail = document.getElementById('newsletter-email');
    const btnSubscribe = document.getElementById('btn-subscribe');

    // Elementos del Modal Tailwind (Strict Compliance)
    const twModal = document.getElementById('newsletter-modal');
    const twModalContent = document.getElementById('newsletter-modal-content');
    const twModalIcon = document.getElementById('newsletter-modal-icon');
    const twModalIconI = document.getElementById('newsletter-modal-icon-i');
    const twModalTitle = document.getElementById('newsletter-modal-title');
    const twModalText = document.getElementById('newsletter-modal-text');
    const twModalCloseBtn = document.getElementById('newsletter-modal-close');

    // Función para mostrar el modal
    const showModal = (type, title, text) => {
        if (!twModal) return;

        // Limpiar estilos previos
        twModalIcon.className = 'global-modal-icon-container';
        twModalIcon.style = '';
        twModalIconI.style = '';
        twModalCloseBtn.className = 'global-btn-modal';
        twModalCloseBtn.style = '';
        const btnIcon = document.getElementById('newsletter-modal-btn-icon');
        const btnText = document.getElementById('newsletter-modal-btn-text');

        if (type === 'success') {
            twModalIcon.style.backgroundColor = '#dcfce7'; // green-100
            twModalIconI.className = 'fa-solid fa-check global-modal-icon';
            twModalIconI.style.color = '#166534'; // green-800
            twModalCloseBtn.style.backgroundColor = '#16a34a'; // green-600
            if (btnIcon) btnIcon.className = 'fa-solid fa-check';
            if (btnText) btnText.textContent = 'Aceptar';
        } else if (type === 'error') {
            twModalIcon.style.backgroundColor = '#fee2e2'; // red-100
            twModalIconI.className = 'fa-solid fa-triangle-exclamation global-modal-icon';
            twModalIconI.style.color = '#dc2626'; // red-600
            twModalCloseBtn.style.backgroundColor = '#dc2626'; // red-600
            if (btnIcon) btnIcon.className = 'fa-solid fa-check';
            if (btnText) btnText.textContent = 'Entendido';
        } else {
            // Info
            twModalIcon.style.backgroundColor = '#dbeafe'; // blue-100
            twModalIconI.className = 'fa-solid fa-info global-modal-icon';
            twModalIconI.style.color = '#2563eb'; // blue-600
            twModalCloseBtn.style.backgroundColor = '#2563eb'; // blue-600
            if (btnIcon) btnIcon.className = 'fa-solid fa-check';
            if (btnText) btnText.textContent = 'Entendido';
        }

        twModalTitle.textContent = title;
        twModalText.textContent = text;

        // Mostrar usando display (la animación CSS globalModalFadeIn se encargará del efecto)
        twModal.style.display = 'block';
    };

    // Función para cerrar el modal
    const hideModal = () => {
        if (!twModal) return;
        // Ocultar usando display
        twModal.style.display = 'none';
    };

    if (twModalCloseBtn) {
        twModalCloseBtn.addEventListener('click', hideModal);
    }
    
    const overlay = document.getElementById('newsletter-modal-overlay');
    if (overlay) {
        overlay.addEventListener('click', hideModal);
    }

    // Restaurar borde al escribir
    if (inputEmail) {
        inputEmail.addEventListener('input', () => {
            inputEmail.style.borderColor = '';
            const errorElement = document.getElementById('newsletter-error');
            if (errorElement) {
                errorElement.style.display = 'none';
            }
        });
    }

    if (formNewsletter) {
        formNewsletter.addEventListener('submit', async (e) => {
            e.preventDefault();

            const email = inputEmail.value.trim();

            // Validación de correo electrónico (Regex)
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            const errorElement = document.getElementById('newsletter-error');

            if (!email || !emailRegex.test(email)) {
                inputEmail.style.borderColor = '#f87171';
                if(errorElement) {
                    errorElement.textContent = !email ? 'Ingresa tu correo electrónico.' : 'El formato del correo no es válido.';
                    errorElement.style.display = 'block';
                }
                // showModal('error', 'Validación', !email ? 'Ingresa tu correo electrónico.' : 'El formato del correo no es válido.');
                return;
            } else {
                if(errorElement) errorElement.style.display = 'none';
            }

            // Cambiar estado del botón
            const originalText = btnSubscribe.innerHTML;
            btnSubscribe.innerHTML = 'Suscribiendo... <i class="fa-solid fa-circle-notch fa-spin"></i>';
            btnSubscribe.disabled = true;

            try {
                const response = await fetch('/Nueva_Pagina_HCaleta_2026/public/api/subscribe', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ email: email })
                });

                const data = await response.json();

                if (data.success) {
                    showModal('success', '¡Suscripción Exitosa!', data.message);
                    inputEmail.value = '';
                } else {
                    showModal('info', 'Aviso', data.message);
                }
            } catch (error) {
                console.error("Error al suscribirse:", error);
                showModal('error', 'Error de conexión', 'No pudimos procesar tu solicitud en este momento. Intenta nuevamente.');
            } finally {
                // Restaurar botón
                btnSubscribe.innerHTML = originalText;
                btnSubscribe.disabled = false;
            }
        });
    }

    // Modal de Privacidad
    const privacyBtn = document.getElementById('btn-privacy-policy');
    const privacyModal = document.getElementById('privacy-modal');
    const privacyModalContent = document.getElementById('privacy-modal-content');
    const privacyCloseBtn = document.getElementById('privacy-modal-close-btn');
    const privacyCloseIcon = document.getElementById('privacy-modal-close-icon');

    if (privacyBtn && privacyModal) {
        function openPrivacyModal() {
            privacyModal.classList.remove('tw-hidden');
            setTimeout(() => {
                privacyModal.classList.remove('tw-opacity-0');
                if (privacyModalContent) {
                    privacyModalContent.classList.remove('tw-scale-95');
                    privacyModalContent.classList.add('tw-scale-100');
                }
            }, 10);
            document.body.style.overflow = 'hidden';
        }

        function closePrivacyModal() {
            privacyModal.classList.add('tw-opacity-0');
            if (privacyModalContent) {
                privacyModalContent.classList.remove('tw-scale-100');
                privacyModalContent.classList.add('tw-scale-95');
            }

            setTimeout(() => {
                privacyModal.classList.add('tw-hidden');
                document.body.style.overflow = '';
            }, 300);
        }

        privacyBtn.addEventListener('click', (e) => {
            e.preventDefault();
            openPrivacyModal();
        });

        if (privacyCloseBtn) privacyCloseBtn.addEventListener('click', closePrivacyModal);
        if (privacyCloseIcon) privacyCloseIcon.addEventListener('click', closePrivacyModal);

        privacyModal.addEventListener('click', (e) => {
            if (e.target === privacyModal) {
                closePrivacyModal();
            }
        });
    }

    // Modal de Cookies
    const cookiesBtn = document.getElementById('btn-cookies-policy');
    const cookiesModal = document.getElementById('cookies-modal');
    const cookiesModalContent = document.getElementById('cookies-modal-content');
    const cookiesCloseBtn = document.getElementById('cookies-modal-close-btn');
    const cookiesCloseIcon = document.getElementById('cookies-modal-close-icon');

    if (cookiesBtn && cookiesModal) {
        function openCookiesModal() {
            cookiesModal.classList.remove('tw-hidden');
            setTimeout(() => {
                cookiesModal.classList.remove('tw-opacity-0');
                if (cookiesModalContent) {
                    cookiesModalContent.classList.remove('tw-scale-95');
                    cookiesModalContent.classList.add('tw-scale-100');
                }
            }, 10);
            document.body.style.overflow = 'hidden';
        }

        function closeCookiesModal() {
            cookiesModal.classList.add('tw-opacity-0');
            if (cookiesModalContent) {
                cookiesModalContent.classList.remove('tw-scale-100');
                cookiesModalContent.classList.add('tw-scale-95');
            }

            setTimeout(() => {
                cookiesModal.classList.add('tw-hidden');
                document.body.style.overflow = '';
            }, 300);
        }

        cookiesBtn.addEventListener('click', (e) => {
            e.preventDefault();
            openCookiesModal();
        });

        if (cookiesCloseBtn) cookiesCloseBtn.addEventListener('click', closeCookiesModal);
        if (cookiesCloseIcon) cookiesCloseIcon.addEventListener('click', closeCookiesModal);

        cookiesModal.addEventListener('click', (e) => {
            if (e.target === cookiesModal) {
                closeCookiesModal();
            }
        });
    }

    // Modal de Términos y Condiciones
    const termsBtn = document.getElementById('btn-terms-conditions');
    const termsModal = document.getElementById('terms-modal');
    const termsModalContent = document.getElementById('terms-modal-content');
    const termsCloseBtn = document.getElementById('terms-modal-close-btn');
    const termsCloseIcon = document.getElementById('terms-modal-close-icon');

    if (termsBtn && termsModal) {
        function openTermsModal() {
            termsModal.classList.remove('tw-hidden');
            setTimeout(() => {
                termsModal.classList.remove('tw-opacity-0');
                if (termsModalContent) {
                    termsModalContent.classList.remove('tw-scale-95');
                    termsModalContent.classList.add('tw-scale-100');
                }
            }, 10);
            document.body.style.overflow = 'hidden';
        }

        function closeTermsModal() {
            termsModal.classList.add('tw-opacity-0');
            if (termsModalContent) {
                termsModalContent.classList.remove('tw-scale-100');
                termsModalContent.classList.add('tw-scale-95');
            }

            setTimeout(() => {
                termsModal.classList.add('tw-hidden');
                document.body.style.overflow = '';
            }, 300);
        }

        termsBtn.addEventListener('click', (e) => {
            e.preventDefault();
            openTermsModal();
        });

        if (termsCloseBtn) termsCloseBtn.addEventListener('click', closeTermsModal);
        if (termsCloseIcon) termsCloseIcon.addEventListener('click', closeTermsModal);

        termsModal.addEventListener('click', (e) => {
            if (e.target === termsModal) {
                closeTermsModal();
            }
        });
    }

    // Cookie Consent Banner Logic
    const cookieBanner = document.getElementById('cookie-consent-banner');
    const btnCookieAccept = document.getElementById('btn-cookie-accept');
    const btnCookieConfig = document.getElementById('btn-cookie-config');

    if (cookieBanner && btnCookieAccept) {
        // Verificar si ya aceptó las cookies previamente
        const cookiesAccepted = localStorage.getItem('cookies_aceptadas');

        if (!cookiesAccepted) {
            // Mostrar banner con retraso para que la animación se note
            setTimeout(() => {
                cookieBanner.classList.remove('tw-hidden');
                setTimeout(() => {
                    cookieBanner.classList.remove('tw-translate-y-10', 'tw-opacity-0');
                }, 50);
            }, 1000); // Aparece 1 segundo después de cargar la página
        }

        // Accionar botón aceptar
        btnCookieAccept.addEventListener('click', () => {
            // Guardar en localStorage
            localStorage.setItem('cookies_aceptadas', 'true');

            // Animación de salida
            cookieBanner.classList.add('tw-translate-y-10', 'tw-opacity-0');
            setTimeout(() => {
                cookieBanner.classList.add('tw-hidden');
            }, 500); // Esperar que termine la transición
        });

        // Accionar botón configurar (Abre el modal de cookies)
        if (btnCookieConfig && typeof openCookiesModal !== 'undefined') {
            btnCookieConfig.addEventListener('click', () => {
                openCookiesModal();
            });
        }
    }
});

// Modal Cronograma Logic
document.addEventListener('DOMContentLoaded', () => {
    const btnCronograma = document.getElementById('btn-cronograma');
    const modal = document.getElementById('cronograma-modal');
    const modalContent = document.getElementById('cronograma-modal-content');
    const closeBtn = document.getElementById('cronograma-modal-close-btn');
    const closeIcon = document.getElementById('cronograma-modal-close-icon');
    const imgElement = document.getElementById('cronograma-img');
    const loader = document.getElementById('cronograma-loader');
    const errorMsg = document.getElementById('cronograma-error');

    if (btnCronograma && modal) {
        const openModal = async () => {
            // Show modal
            modal.classList.remove('tw-hidden');
            setTimeout(() => {
                modal.classList.remove('tw-opacity-0');
                if (modalContent) {
                    modalContent.classList.remove('tw-scale-95');
                    modalContent.classList.add('tw-scale-100');
                }
            }, 10);
            document.body.style.overflow = 'hidden';

            // Reset state
            imgElement.classList.add('tw-hidden');
            imgElement.src = '';
            errorMsg.classList.add('tw-hidden');
            loader.classList.remove('tw-hidden');

            try {
                // Fetch image name from API
                const response = await fetch('/Nueva_Pagina_HCaleta_2026/public/api/cronograma');
                const data = await response.json();

                if (data.success || data.imagen) {
                    const imagePath = `/Nueva_Pagina_HCaleta_2026/public/assets/img/cronograma_citas/${data.imagen}`;

                    // Preload image
                    const img = new Image();
                    img.onload = () => {
                        imgElement.src = imagePath;
                        loader.classList.add('tw-hidden');
                        imgElement.classList.remove('tw-hidden');
                    };
                    img.onerror = () => {
                        loader.classList.add('tw-hidden');
                        errorMsg.textContent = 'Error al cargar la imagen del cronograma.';
                        errorMsg.classList.remove('tw-hidden');
                    };
                    img.src = imagePath;
                } else {
                    throw new Error(data.message || 'No se pudo obtener el cronograma.');
                }
            } catch (err) {
                console.error(err);
                loader.classList.add('tw-hidden');
                errorMsg.textContent = 'Error al conectar con el servidor.';
                errorMsg.classList.remove('tw-hidden');
            }
        };

        const closeModal = () => {
            modal.classList.add('tw-opacity-0');
            if (modalContent) {
                modalContent.classList.remove('tw-scale-100');
                modalContent.classList.add('tw-scale-95');
            }
            setTimeout(() => {
                modal.classList.add('tw-hidden');
                document.body.style.overflow = '';
            }, 300);
        };

        btnCronograma.addEventListener('click', (e) => {
            e.preventDefault();
            openModal();
        });

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (closeIcon) closeIcon.addEventListener('click', closeModal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });
    }
});

// Modal Horario Logic
document.addEventListener('DOMContentLoaded', () => {
    const btnHorario = document.getElementById('btn-horario');
    const modal = document.getElementById('horario-modal');

    if (btnHorario && modal) {
        const modalContent = document.getElementById('horario-modal-content');
        const closeBtn = document.getElementById('horario-modal-close-btn');
        const closeIcon = document.getElementById('horario-modal-close-icon');
        const img = document.getElementById('horario-img');
        const loader = document.getElementById('horario-loader');
        const errorDiv = document.getElementById('horario-error');
        let imageLoaded = false;

        const openModal = async () => {
            modal.classList.remove('tw-hidden');
            document.body.style.overflow = 'hidden';

            // Trigger animation
            setTimeout(() => {
                modal.classList.remove('tw-opacity-0');
                modalContent.classList.remove('tw-scale-95');
                modalContent.classList.add('tw-scale-100');
            }, 10);

            if (!imageLoaded) {
                try {
                    const response = await fetch('/Nueva_Pagina_HCaleta_2026/api/horario');
                    const data = await response.json();

                    if (data.success) {
                        img.onload = () => {
                            loader.classList.add('tw-hidden');
                            img.classList.remove('tw-hidden');
                            imageLoaded = true;
                        };
                        img.onerror = () => {
                            loader.classList.add('tw-hidden');
                            errorDiv.textContent = 'Error al cargar la imagen.';
                            errorDiv.classList.remove('tw-hidden');
                        };
                        img.src = data.imagen_url;
                    } else {
                        throw new Error(data.message);
                    }
                } catch (error) {
                    loader.classList.add('tw-hidden');
                    errorDiv.textContent = 'Error de conexión. Intente más tarde.';
                    errorDiv.classList.remove('tw-hidden');
                }
            }
        };

        const closeModal = () => {
            modal.classList.add('tw-opacity-0');
            modalContent.classList.remove('tw-scale-100');
            modalContent.classList.add('tw-scale-95');

            setTimeout(() => {
                modal.classList.add('tw-hidden');
                document.body.style.overflow = '';
            }, 300);
        };

        btnHorario.addEventListener('click', (e) => {
            e.preventDefault();
            openModal();
        });

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (closeIcon) closeIcon.addEventListener('click', closeModal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });
    }
});

// Modal Mapa Logic
document.addEventListener('DOMContentLoaded', () => {
    const btnUbicanos = document.getElementById('btn-ubicanos');
    const modalMapa = document.getElementById('mapa-modal');

    if (btnUbicanos && modalMapa) {
        const modalContent = document.getElementById('mapa-modal-content');
        const closeBtn = document.getElementById('mapa-modal-close-btn');
        const closeIcon = document.getElementById('mapa-modal-close-icon');

        const openModal = () => {
            modalMapa.classList.remove('tw-hidden');
            document.body.style.overflow = 'hidden';

            // Trigger animation
            setTimeout(() => {
                modalMapa.classList.remove('tw-opacity-0');
                modalContent.classList.remove('tw-scale-95');
                modalContent.classList.add('tw-scale-100');
            }, 10);
        };

        const closeModal = () => {
            modalMapa.classList.add('tw-opacity-0');
            modalContent.classList.remove('tw-scale-100');
            modalContent.classList.add('tw-scale-95');

            setTimeout(() => {
                modalMapa.classList.add('tw-hidden');
                document.body.style.overflow = '';
            }, 300);
        };

        btnUbicanos.addEventListener('click', (e) => {
            e.preventDefault();
            openModal();
        });

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (closeIcon) closeIcon.addEventListener('click', closeModal);

        modalMapa.addEventListener('click', (e) => {
            if (e.target === modalMapa) {
                closeModal();
            }
        });
    }
});
