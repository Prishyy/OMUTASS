/**
 * OMUTASS — Module Opportunités
 * Gestion des opportunités et des candidatures
 * Version 1.0.0
 */

/**
 * Charge la liste des opportunités avec filtres
 * @param {object} filters - { search, pays, type, domaine, statut }
 * @param {number} page
 * @returns {Promise<object>}
 */
async function loadOpportunites(filters, page) {
  filters = filters || {};
  page    = page || 1;
  try {
    const resp = await api.get('/opportunites', { ...filters, page, per_page: 12 });
    return resp?.data || { items: [], pagination: { current_page: 1, total_pages: 1, total: 0 } };
  } catch (err) {
    console.error('[Opportunités] Erreur :', err);
    return { items: [], pagination: { current_page: 1, total_pages: 1, total: 0 } };
  }
}

/**
 * Charge le détail d'une opportunité
 * @param {string} code
 * @returns {Promise<object|null>}
 */
async function loadOpportunite(code) {
  if (!code) return null;
  try {
    const resp = await api.get(`/opportunites/${code}`);
    return resp?.success ? resp.data : null;
  } catch { return null; }
}

/**
 * Affiche le formulaire de création/édition d'une opportunité
 * @param {string|null} code
 */
async function showOpportuniteForm(code) {
  const form = document.getElementById('oppForm');
  if (!form) return;

  form.reset();
  if (document.getElementById('oppCode')) document.getElementById('oppCode').value = code || '';

  if (code) {
    const data = await loadOpportunite(code);
    if (data) fillForm('oppForm', data);
  } else {
    // Valeur par défaut : statut ouvert, date limite dans 30 jours
    const dateLimit = new Date(Date.now() + 30 * 86400000).toISOString().split('T')[0];
    const dateLimEl = form.querySelector('[name="date_limite"]');
    if (dateLimEl) dateLimEl.value = dateLimit;
    const statutEl  = form.querySelector('[name="statut"]');
    if (statutEl) statutEl.value = 'ouvert';
  }

  showModal('modalNewOpp');
}

/**
 * Enregistre une opportunité
 * @param {object} data
 * @returns {Promise<object>}
 */
async function saveOpportunite(data) {
  const code = data.code;
  if (code) {
    return await api.put(`/opportunites/${code}`, data);
  } else {
    return await api.post('/opportunites', data);
  }
}

/**
 * Change le statut d'une opportunité
 * @param {string} code
 * @param {string} statut - 'ouvert' | 'ferme' | 'archive'
 * @returns {Promise<object>}
 */
async function changerStatutOpportunite(code, statut) {
  return await api.put(`/opportunites/${code}/statut`, { statut });
}

/**
 * Soumet une candidature à une opportunité
 * @param {string} codeOpp
 * @param {object} data - { message, document? }
 * @returns {Promise<object>}
 */
async function postuler(codeOpp, data) {
  return await api.post(`/opportunites/${codeOpp}/candidatures`, data);
}

/**
 * Charge les candidatures d'une opportunité
 * @param {string} codeOpp
 * @returns {Promise<Array>}
 */
async function loadCandidatures(codeOpp) {
  if (!codeOpp) return [];
  try {
    const resp = await api.get(`/opportunites/${codeOpp}/candidatures`);
    return resp?.data || [];
  } catch { return []; }
}

/**
 * Statue sur une candidature (accepter/rejeter)
 * @param {string} codeOpp
 * @param {string} codeCandidature
 * @param {string} statut - 'accepte' | 'rejete'
 * @returns {Promise<object>}
 */
async function statuerCandidature(codeOpp, codeCandidature, statut) {
  return await api.put(`/opportunites/${codeOpp}/candidatures/${codeCandidature}`, { statut });
}

/**
 * Génère le HTML d'une card d'opportunité
 * @param {object} opp
 * @returns {string} HTML
 */
function renderOpportuniteCard(opp) {
  const flags = { ML:'🇲🇱', BF:'🇧🇫', BJ:'🇧🇯', CI:'🇨🇮', NG:'🇳🇬', MG:'🇲🇬' };
  const typeIcons = { emploi:'💼', formation:'🎓', financement:'💰', marche:'📋', stage:'🏢', autre:'📌' };
  const badgeMap  = { ouvert:'badge-success', ferme:'badge-secondary', brouillon:'badge-warning' };

  const paysCode = (opp.pays_code || '').toUpperCase();

  return `
    <div class="opp-card" style="background:white;border:1px solid var(--color-gray-200);border-radius:var(--radius-lg);padding:var(--space-5);transition:var(--transition)">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px">
        <div style="flex:1;min-width:0">
          <h4 style="font-size:var(--font-size-md);font-weight:600;color:var(--color-gray-900);margin-bottom:4px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
            ${typeIcons[opp.type_code] || '📌'} ${opp.titre || '—'}
          </h4>
          <div style="font-size:11px;color:var(--color-text-muted)">${opp.organisation_nom || 'Organisation'}</div>
        </div>
        <span class="badge ${badgeMap[opp.statut] || 'badge-secondary'}">
          ${opp.statut === 'ouvert' ? 'Ouvert' : opp.statut === 'ferme' ? 'Fermé' : opp.statut || '—'}
        </span>
      </div>
      <p style="font-size:13px;color:var(--color-gray-600);margin-bottom:12px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden">
        ${opp.description || '—'}
      </p>
      <div style="display:flex;gap:12px;flex-wrap:wrap;font-size:11px;color:var(--color-text-muted);margin-bottom:12px">
        <span>${flags[paysCode] || '🌍'} ${opp.pays_libelle || opp.lieu || '—'}</span>
        <span>📂 ${opp.type_libelle || '—'}</span>
        ${opp.date_limite ? `<span>⏰ Limite : ${formatDate(opp.date_limite)}</span>` : ''}
        ${opp.nb_candidatures !== undefined ? `<span>👥 ${opp.nb_candidatures} candidature(s)</span>` : ''}
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;padding-top:12px;border-top:1px solid var(--color-gray-100)">
        <span style="font-size:11px;color:var(--color-text-muted)">${timeAgo(opp.date_publication || opp.created_at)}</span>
        <div class="d-flex gap-2">
          ${opp.statut === 'ouvert' ? `
            <button class="btn btn-sm btn-primary" onclick="ouvrirPostuler('${opp.code}','${(opp.titre||'').replace(/'/g,"\\'")}')">📝 Postuler</button>
          ` : `<button class="btn btn-sm btn-outline-secondary" disabled>Fermé</button>`}
        </div>
      </div>
    </div>
  `;
}
