/**
 * OMUTASS — Module Messagerie
 * Gestion des messages, notifications et annonces
 * Version 1.0.0
 */

let _pollingInterval   = null;
let _currentMsgCode    = null;
let _messagesCache     = [];
let _currentMsgType    = 'prive';

/**
 * Charge la liste des messages selon le type
 * @param {string} type - 'prive' | 'notification' | 'annonce'
 * @returns {Promise<Array>}
 */
async function loadMessages(type) {
  type = type || _currentMsgType;
  _currentMsgType = type;
  try {
    const resp = await api.get('/messages', { type });
    _messagesCache = resp?.data?.items || resp?.data || [];
    return _messagesCache;
  } catch (err) {
    console.error('[Messagerie] Erreur chargement :', err);
    return [];
  }
}

/**
 * Ouvre et affiche un message
 * @param {string} code - Code du message
 * @returns {Promise<object|null>}
 */
async function openMessage(code) {
  if (!code) return null;
  _currentMsgCode = code;

  try {
    const resp = await api.get(`/messages/${code}`);
    const msg  = resp?.data || _messagesCache.find(m => m.code === code);
    if (!msg) return null;

    // Marquer comme lu automatiquement
    if (!msg.lu) {
      api.put(`/messages/${code}/lire`, {}).catch(() => {});
      msg.lu = true;
    }

    return msg;
  } catch { return null; }
}

/**
 * Envoie un message
 * @param {string} destinataireCode
 * @param {string} sujet
 * @param {string} contenu
 * @param {string} type - 'prive' | 'annonce' | 'notification'
 * @returns {Promise<object>}
 */
async function sendMessage(destinataireCode, sujet, contenu, type) {
  return await api.post('/messages', {
    destinataire_code: destinataireCode,
    sujet,
    contenu,
    type: type || 'prive'
  });
}

/**
 * Supprime un message
 * @param {string} code
 * @returns {Promise<object>}
 */
async function deleteMessage(code) {
  return await api.delete(`/messages/${code}`);
}

/**
 * Marque tous les messages d'un type comme lus
 * @param {string} type
 * @returns {Promise<object>}
 */
async function markAllRead(type) {
  return await api.put('/messages/lire-tous', { type: type || _currentMsgType });
}

/**
 * Charge les notifications de l'utilisateur
 * @returns {Promise<Array>}
 */
async function loadNotifications() {
  try {
    const resp = await api.get('/notifications');
    return resp?.data?.items || resp?.data || [];
  } catch { return []; }
}

/**
 * Marque une notification comme lue
 * @param {string} code
 * @returns {Promise<object>}
 */
async function markNotificationRead(code) {
  return await api.put(`/notifications/${code}/lire`, {});
}

/**
 * Charge les annonces d'une organisation
 * @param {string} orgCode
 * @returns {Promise<Array>}
 */
async function loadAnnonces(orgCode) {
  try {
    const resp = await api.get('/messages', { type: 'annonce', organisation: orgCode || '' });
    return resp?.data?.items || resp?.data || [];
  } catch { return []; }
}

/**
 * Démarre le polling des notifications (toutes les 30 secondes)
 * @param {Function} callback - Appelée avec le nombre de non-lus
 */
function startPolling(callback) {
  if (_pollingInterval) clearInterval(_pollingInterval);

  const checkNotifs = async () => {
    try {
      const resp  = await api.get('/notifications/unread-count');
      const count = resp?.data?.count || resp?.data || 0;
      if (typeof callback === 'function') callback(count);

      // Mettre à jour le badge dans le topbar
      const badge = document.getElementById('notifBadge');
      if (badge) {
        badge.textContent = count > 99 ? '99+' : count;
        badge.classList.toggle('visible', count > 0);
      }
    } catch { /* Silencieux */ }
  };

  checkNotifs(); // Appel immédiat
  _pollingInterval = setInterval(checkNotifs, 30000);
}

/**
 * Arrête le polling des notifications
 */
function stopPolling() {
  if (_pollingInterval) {
    clearInterval(_pollingInterval);
    _pollingInterval = null;
  }
}

/**
 * Génère le HTML d'un item de message dans la liste
 * @param {object} msg
 * @returns {string} HTML
 */
function renderMessageItem(msg) {
  const isActive = _currentMsgCode === msg.code;
  const colors   = ['#1B4F72', '#28B463', '#F39C12', '#E74C3C', '#17A589', '#8E44AD'];
  const colorIdx = (msg.expediteur_nom || '').charCodeAt(0) % colors.length;
  const bgColor  = colors[colorIdx];

  return `
    <div class="msg-item ${msg.lu ? '' : 'unread'} ${isActive ? 'active' : ''}"
      onclick="openMessageUI('${msg.code}')">
      <div class="msg-item-avatar" style="background:${bgColor}">
        ${(msg.expediteur_prenom||'?').charAt(0)}${(msg.expediteur_nom||'?').charAt(0)}
      </div>
      <div class="msg-item-body">
        <div class="msg-item-from">${msg.expediteur_prenom||''} ${msg.expediteur_nom||''}</div>
        <div class="msg-item-subject">${msg.sujet || '(sans sujet)'}</div>
        <div class="msg-item-preview">${(msg.contenu_court || (msg.contenu||'').substring(0, 60)) + (msg.contenu?.length > 60 ? '...' : '')}</div>
      </div>
      <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px">
        <div class="msg-item-date">${timeAgo(msg.date_envoi)}</div>
        ${!msg.lu ? '<div class="unread-dot"></div>' : ''}
      </div>
    </div>
  `;
}

/**
 * Affiche le contenu d'un message dans le panneau de droite
 * @param {object} msg
 */
function renderMessageContent(msg) {
  const emptyEl   = document.getElementById('msgViewEmpty');
  const contentEl = document.getElementById('msgViewContent');
  if (!contentEl) return;

  if (emptyEl) emptyEl.style.display = 'none';
  contentEl.style.display = 'flex';

  const subjectEl = document.getElementById('msgViewSubject');
  const fromEl    = document.getElementById('msgViewFrom');
  const toEl      = document.getElementById('msgViewTo');
  const dateEl    = document.getElementById('msgViewDate');
  const bodyEl    = document.getElementById('msgViewBody');

  if (subjectEl) subjectEl.textContent = msg.sujet || '(sans sujet)';
  if (fromEl)    fromEl.textContent    = `${msg.expediteur_prenom||''} ${msg.expediteur_nom||''}`.trim();
  if (toEl)      toEl.textContent      = `${msg.destinataire_prenom||''} ${msg.destinataire_nom||'Moi'}`.trim();
  if (dateEl)    dateEl.textContent    = formatDateTime(msg.date_envoi);
  if (bodyEl)    bodyEl.innerHTML      = `<p style="white-space:pre-wrap">${msg.contenu || ''}</p>`;
}

/**
 * Filtre les messages affichés selon une recherche textuelle
 * @param {string} query
 */
function filterMessages(query) {
  const q       = (query || '').toLowerCase();
  const msgList = document.getElementById('msgList');
  if (!msgList) return;

  const filtered = q
    ? _messagesCache.filter(m =>
        (m.sujet      || '').toLowerCase().includes(q) ||
        (m.expediteur_nom || '').toLowerCase().includes(q) ||
        (m.contenu    || '').toLowerCase().includes(q)
      )
    : _messagesCache;

  if (!filtered.length) {
    msgList.innerHTML = `<div class="empty-state" style="padding:20px"><p>Aucun message correspondant</p></div>`;
    return;
  }

  msgList.innerHTML = filtered.map(renderMessageItem).join('');
}

/**
 * Nombre de messages non lus dans le cache
 * @returns {number}
 */
function getUnreadCount() {
  return _messagesCache.filter(m => !m.lu).length;
}
