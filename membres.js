/**
 * OMUTASS — Module Membres
 * Gestion des membres d'organisation
 * Version 1.0.0
 */

/**
 * Charge la liste des membres d'une organisation
 * @param {string} orgCode
 * @param {object} filters - { search, statut, sexe, type_membre, fonction }
 * @param {number} page
 * @returns {Promise<object>}
 */
async function loadMembres(orgCode, filters, page) {
  filters = filters || {};
  page    = page || 1;
  try {
    const resp = await api.get('/membres', {
      organisation: orgCode || '',
      page,
      per_page: 20,
      ...filters
    });
    return resp?.data || { items: [], pagination: { current_page: 1, total_pages: 1, total: 0 } };
  } catch (err) {
    console.error('[Membres] Erreur :', err);
    return { items: [], pagination: { current_page: 1, total_pages: 1, total: 0 } };
  }
}

/**
 * Charge le détail d'un membre
 * @param {string} code
 * @returns {Promise<object|null>}
 */
async function loadMembre(code) {
  if (!code) return null;
  try {
    const resp = await api.get(`/membres/${code}`);
    return resp?.success ? resp.data : null;
  } catch { return null; }
}

/**
 * Affiche le formulaire d'ajout/édition d'un membre
 * @param {string|null} code
 * @param {string} orgCode - Code de l'organisation
 */
async function showMembreForm(code, orgCode) {
  const form = document.getElementById('membreForm');
  if (!form) return;

  form.reset();
  if (document.getElementById('membreCode'))    document.getElementById('membreCode').value    = code || '';
  if (document.getElementById('membreOrgCode')) document.getElementById('membreOrgCode').value = orgCode || '';

  const titleEl = document.getElementById('modalMembreTitle');
  if (titleEl) titleEl.textContent = code ? '✏️ Modifier le membre' : '➕ Ajouter un membre';

  if (code) {
    const data = await loadMembre(code);
    if (data) fillForm('membreForm', data);
  }

  showModal('modalMembre');
}

/**
 * Enregistre un membre (création ou modification)
 * @param {object} data
 * @returns {Promise<object>}
 */
async function saveMembre(data) {
  const code = data.code;
  if (code) {
    return await api.put(`/membres/${code}`, data);
  } else {
    return await api.post('/membres', data);
  }
}

/**
 * Change le statut d'un membre
 * @param {string} code
 * @param {string} statut - 'actif' | 'suspendu' | 'exclu' | 'inactif'
 * @param {string} motif
 * @returns {Promise<object>}
 */
async function changeStatutMembre(code, statut, motif) {
  return await api.put(`/membres/${code}/statut`, { statut, motif });
}

/**
 * Charge les bénéficiaires d'un membre
 * @param {string} codeMembre
 * @returns {Promise<Array>}
 */
async function loadBeneficiaires(codeMembre) {
  if (!codeMembre) return [];
  try {
    const resp = await api.get(`/membres/${codeMembre}/beneficiaires`);
    return resp?.data || [];
  } catch { return []; }
}

/**
 * Ajoute un bénéficiaire à un membre
 * @param {string} codeMembre
 * @param {object} data - Données du bénéficiaire
 * @returns {Promise<object>}
 */
async function addBeneficiaire(codeMembre, data) {
  return await api.post(`/membres/${codeMembre}/beneficiaires`, data);
}

/**
 * Charge les pièces d'identité d'un membre
 * @param {string} codeMembre
 * @returns {Promise<Array>}
 */
async function loadPieces(codeMembre) {
  if (!codeMembre) return [];
  try {
    const resp = await api.get(`/membres/${codeMembre}/pieces`);
    return resp?.data || [];
  } catch { return []; }
}

/**
 * Upload une pièce d'identité
 * @param {string} codeMembre
 * @param {File} file
 * @param {object} metadata - { type_piece, numero, date_expiration }
 * @returns {Promise<object>}
 */
async function uploadPiece(codeMembre, file, metadata) {
  const formData = new FormData();
  formData.append('fichier', file);
  if (metadata) {
    Object.entries(metadata).forEach(([k, v]) => { if (v) formData.append(k, v); });
  }
  return await api.upload(`/membres/${codeMembre}/pieces`, formData);
}

/**
 * Charge les cotisations d'un membre
 * @param {string} codeMembre
 * @returns {Promise<Array>}
 */
async function loadCotisationsMembre(codeMembre) {
  if (!codeMembre) return [];
  try {
    const resp = await api.get('/cotisations', { membre: codeMembre });
    return resp?.data?.items || resp?.data || [];
  } catch { return []; }
}

/**
 * Génère le HTML de la carte membre (pour la vue cards)
 * @param {object} membre
 * @returns {string} HTML
 */
function renderMembreCard(membre) {
  const badgeMap = {
    actif:   'badge-success',
    inactif: 'badge-secondary',
    suspendu:'badge-warning',
    exclu:   'badge-danger'
  };

  const initials = `${(membre.prenom||'').charAt(0)}${(membre.nom||'').charAt(0)}`;

  return `
    <div class="member-card" style="flex-direction:column;cursor:pointer"
      onclick="window.location.href='membre-detail.html?code=${membre.code}'">
      <div class="d-flex align-center gap-3">
        <div class="member-avatar">
          ${membre.photo
            ? `<img src="${membre.photo}" alt="${membre.prenom}" style="width:100%;height:100%;object-fit:cover;border-radius:50%">`
            : initials
          }
        </div>
        <div style="flex:1;min-width:0">
          <div class="fw-medium text-truncate">${membre.prenom || ''} ${membre.nom || ''}</div>
          <div class="text-xs text-muted">${membre.fonction || membre.type_membre || 'Membre'}</div>
        </div>
        <span class="badge ${badgeMap[membre.statut] || 'badge-secondary'}">${membre.statut || '—'}</span>
      </div>
      <div class="d-flex gap-3 mt-3" style="font-size:var(--font-size-xs);color:var(--color-text-muted)">
        ${membre.telephone ? `<span>📞 ${formatPhone(membre.telephone)}</span>` : ''}
        ${membre.date_adhesion ? `<span>📅 ${formatDate(membre.date_adhesion)}</span>` : ''}
      </div>
    </div>
  `;
}

/**
 * Génère le HTML de la ligne tableau pour un membre
 * @param {object} membre
 * @returns {string} HTML
 */
function renderMembreRow(membre) {
  const badgeMap = {
    actif:   'badge-success',
    inactif: 'badge-secondary',
    suspendu:'badge-warning',
    exclu:   'badge-danger'
  };

  return `
    <tr>
      <td>
        <div class="d-flex align-center gap-3">
          <div class="member-avatar" style="width:36px;height:36px;font-size:13px">
            ${(membre.prenom||'').charAt(0)}${(membre.nom||'').charAt(0)}
          </div>
          <div>
            <div class="text-sm fw-medium">${membre.prenom} ${membre.nom}</div>
            <div class="text-xs text-muted">${membre.num_membre || membre.code || ''}</div>
          </div>
        </div>
      </td>
      <td class="text-sm">${formatPhone(membre.telephone)}</td>
      <td class="text-sm">${membre.fonction || '—'}</td>
      <td class="text-sm text-muted">${formatDate(membre.date_adhesion)}</td>
      <td><span class="badge ${badgeMap[membre.statut]||'badge-secondary'}">${membre.statut||'—'}</span></td>
      <td class="actions-col">
        <div class="d-flex gap-1 justify-end">
          <a href="membre-detail.html?code=${membre.code}" class="btn btn-sm btn-outline-primary btn-icon" title="Voir">👁️</a>
          <button class="btn btn-sm btn-outline-secondary btn-icon" title="Modifier" onclick="showMembreForm('${membre.code}')">✏️</button>
          <button class="btn btn-sm btn-outline-warning btn-icon" title="Statut" onclick="ouvrirStatut('${membre.code}')">🔄</button>
        </div>
      </td>
    </tr>
  `;
}
